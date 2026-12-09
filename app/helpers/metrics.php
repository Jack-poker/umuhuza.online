<?php

/**
 * Server and System Metrics Helper
 * Provides real infrastructure metrics where available
 * Gracefully degrades when metrics are unavailable
 */

function getServerMetrics(): array {
    $metrics = [
        'cpu_usage' => null,
        'ram_usage' => null,
        'disk_usage' => null,
        'disk_total' => null,
        'disk_free' => null,
        'disk_used' => null,
        'network_rx' => null,
        'network_tx' => null,
        'uptime' => null,
        'load_average' => null,
    ];

    // Try to get disk usage for the application directory
    $appDir = __DIR__ . '/../../';
    if (function_exists('disk_total_space') && function_exists('disk_free_space')) {
        try {
            $total = @disk_total_space($appDir);
            $free = @disk_free_space($appDir);
            
            if ($total !== false && $free !== false && $total > 0) {
                $used = $total - $free;
                $metrics['disk_total'] = formatBytes($total);
                $metrics['disk_free'] = formatBytes($free);
                $metrics['disk_used'] = formatBytes($used);
                $metrics['disk_usage'] = round(($used / $total) * 100, 1);
            }
        } catch (\Throwable $e) {
            // Disk metrics unavailable
        }
    }

    // Try to get memory usage
    if (function_exists('memory_get_usage')) {
        $memUsed = memory_get_usage(true);
        $memPeak = memory_get_peak_usage(true);
        $metrics['ram_usage'] = formatBytes($memUsed);
        $metrics['ram_peak'] = formatBytes($memPeak);
    }

    // Try to get uptime
    if (function_exists('sys_getloadavg')) {
        try {
            $load = @sys_getloadavg();
            if ($load !== false) {
                $metrics['load_average'] = implode(', ', array_map(fn($v) => round($v, 2), $load));
            }
        } catch (\Throwable $e) {
            // Load average unavailable
        }
    }

    // Try to get uptime from /proc/uptime (Linux)
    if (file_exists('/proc/uptime')) {
        try {
            $uptimeSec = (float) explode(' ', file_get_contents('/proc/uptime'))[0];
            $metrics['uptime'] = formatUptime($uptimeSec);
        } catch (\Throwable $e) {
            // Uptime unavailable
        }
    } elseif (PHP_OS_FAMILY === 'Windows') {
        // Windows uptime via WMI is complex, use process start time as proxy
        try {
            $cmd = 'wmic os get lastbootuptime /value';
            $output = @shell_exec($cmd);
            if ($output && preg_match('/LastBootUpTime=(\d{14})/', $output, $matches)) {
                $bootTime = DateTime::createFromFormat('YmdHis', $matches[1]);
                $diff = time() - $bootTime->getTimestamp();
                $metrics['uptime'] = formatUptime($diff);
            }
        } catch (\Throwable $e) {
            // Uptime unavailable
        }
    }

    return $metrics;
}

function formatBytes(int $bytes, int $precision = 2): string {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}

function formatUptime(int $seconds): string {
    $days = floor($seconds / 86400);
    $hours = floor(($seconds % 86400) / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    
    $parts = [];
    if ($days > 0) $parts[] = "{$days}d";
    if ($hours > 0) $parts[] = "{$hours}h";
    if ($minutes > 0) $parts[] = "{$minutes}m";
    if ($secs > 0 || empty($parts)) $parts[] = "{$secs}s";
    
    return implode(' ', $parts);
}

/**
 * Calculate platform health score based on real metrics
 * Returns a score 0-100
 */
function calculatePlatformHealth(PDO $pdo): int {
    $score = 100;
    
    try {
        // Check database connectivity (mandatory)
        $pdo->query('SELECT 1');
    } catch (\Throwable $e) {
        return 0; // DB down = 0 health
    }
    
    // Check disk space (if we can measure it)
    $appDir = __DIR__ . '/../../';
    if (function_exists('disk_total_space') && function_exists('disk_free_space')) {
        $total = @disk_total_space($appDir);
        $free = @disk_free_space($appDir);
        if ($total > 0) {
            $usagePct = (($total - $free) / $total) * 100;
            if ($usagePct > 95) $score -= 30;
            elseif ($usagePct > 85) $score -= 15;
            elseif ($usagePct > 70) $score -= 5;
        }
    }
    
    // Check for recent errors in logs (last hour)
    $errorLog = __DIR__ . '/../../../apache/logs/error.log';
    if (file_exists($errorLog)) {
        try {
            $recentErrors = 0;
            $lines = file($errorLog);
            $cutoff = time() - 3600; // 1 hour ago
            foreach (array_reverse($lines) as $line) {
                if (preg_match('/\[(.*?)\]/', $line, $matches)) {
                    $logTime = strtotime($matches[1]);
                    if ($logTime < $cutoff) break;
                    if (stripos($line, 'error') !== false || stripos($line, 'fatal') !== false) {
                        $recentErrors++;
                    }
                }
            }
            if ($recentErrors > 50) $score -= 20;
            elseif ($recentErrors > 10) $score -= 10;
            elseif ($recentErrors > 5) $score -= 5;
        } catch (\Throwable $e) {
            // Log analysis failed
        }
    }
    
    // Check failed login attempts
    try {
        $stmt = $pdo->query("SELECT COALESCE(SUM(failed_count), 0) FROM login_attempts WHERE locked_until > NOW()");
        $lockedCount = (int)$stmt->fetchColumn();
        if ($lockedCount > 100) $score -= 10;
        elseif ($lockedCount > 20) $score -= 5;
    } catch (\Throwable $e) {
        // Query failed
    }
    
    // Check pending approvals backlog
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM listings WHERE status = 'pending'");
        $pendingListings = (int)$stmt->fetchColumn();
        $stmt = $pdo->query("SELECT COUNT(*) FROM payments WHERE status = 'pending'");
        $pendingPayments = (int)$stmt->fetchColumn();
        $stmt = $pdo->query("SELECT COUNT(*) FROM verification_requests WHERE status = 'pending'");
        $pendingVerifications = (int)$stmt->fetchColumn();
        
        $totalPending = $pendingListings + $pendingPayments + $pendingVerifications;
        if ($totalPending > 100) $score -= 15;
        elseif ($totalPending > 50) $score -= 10;
        elseif ($totalPending > 20) $score -= 5;
    } catch (\Throwable $e) {
        // Query failed
    }
    
    return max(0, min(100, $score));
}

/**
 * Get storage usage breakdown
 */
function getStorageBreakdown(PDO $pdo): array {
    $breakdown = [
        'database_size' => null,
        'uploads_size' => null,
        'total_app_size' => null,
        'available_space' => null,
    ];
    
    $appDir = __DIR__ . '/../../';
    $uploadsDir = $appDir . 'public/uploads';
    
    // Uploads directory size
    if (is_dir($uploadsDir)) {
        $breakdown['uploads_size'] = getDirectorySize($uploadsDir);
    }
    
    // Database size
    try {
        $stmt = $pdo->query("
            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS db_size_mb
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
        ");
        $result = $stmt->fetch();
        if ($result && $result['db_size_mb']) {
            $breakdown['database_size'] = $result['db_size_mb'] . ' MB';
        }
    } catch (\Throwable $e) {
        // DB size query failed
    }
    
    // Total app directory
    $breakdown['total_app_size'] = getDirectorySize($appDir);
    
    // Available space
    if (function_exists('disk_free_space')) {
        $free = @disk_free_space($appDir);
        if ($free !== false) {
            $breakdown['available_space'] = formatBytes($free);
        }
    }
    
    return $breakdown;
}

function getDirectorySize(string $dir): string {
    $size = 0;
    try {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }
    } catch (\Throwable $e) {
        // Size calculation failed
    }
    return formatBytes($size);
}

/**
 * Get database statistics for admin dashboard
 */
function getDatabaseStats(PDO $pdo): array {
    $stats = [];
    
    try {
        // Table sizes
        $stmt = $pdo->query("
            SELECT 
                table_name,
                ROUND((data_length + index_length) / 1024 / 1024, 2) AS size_mb,
                table_rows
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
            ORDER BY (data_length + index_length) DESC
        ");
        $stats['table_sizes'] = $stmt->fetchAll();
        
        // Total size
        $stmt = $pdo->query("
            SELECT 
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS total_mb,
                SUM(table_rows) AS total_rows
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
        ");
        $stats['total'] = $stmt->fetch();
        
    } catch (\Throwable $e) {
        $stats['error'] = $e->getMessage();
    }
    
    return $stats;
}

/**
 * Get growth metrics comparing current period to previous
 */
function getGrowthMetrics(PDO $pdo): array {
    $metrics = [];
    
    try {
        // Users growth (last 30 days vs previous 30 days)
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) AS current_period,
                COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) AS previous_period
            FROM users
        ");
        $stmt->execute();
        $usersGrowth = $stmt->fetch();
        $metrics['user_growth'] = calculateGrowthRate(
            (int)($usersGrowth['current_period'] ?? 0),
            (int)($usersGrowth['previous_period'] ?? 0)
        );
        
        // Revenue growth
        $stmt = $pdo->prepare("
            SELECT 
                COALESCE(SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN amount END), 0) AS current_revenue,
                COALESCE(SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN amount END), 0) AS previous_revenue
            FROM payments
            WHERE status = 'approved'
        ");
        $stmt->execute();
        $revenueGrowth = $stmt->fetch();
        $metrics['revenue_growth'] = calculateGrowthRate(
            (float)($revenueGrowth['current_revenue'] ?? 0),
            (float)($revenueGrowth['previous_revenue'] ?? 0)
        );
        
        // Listings growth
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) AS current_week,
                COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) AS previous_week
            FROM listings
        ");
        $stmt->execute();
        $listingsGrowth = $stmt->fetch();
        $metrics['listing_weekly_growth'] = calculateGrowthRate(
            (int)($listingsGrowth['current_week'] ?? 0),
            (int)($listingsGrowth['previous_week'] ?? 0)
        );
        
        // Requests completion rate
        $stmt = $pdo->query("
            SELECT 
                COUNT(*) AS total,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) AS completed
            FROM requests
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $reqStats = $stmt->fetch();
        $total = (int)($reqStats['total'] ?? 0);
        $completed = (int)($reqStats['completed'] ?? 0);
        $metrics['completion_rate'] = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        
    } catch (\Throwable $e) {
        // Growth metrics failed
    }
    
    return $metrics;
}

function calculateGrowthRate(float $current, float $previous): float {
    if ($previous <= 0) {
        return $current > 0 ? 100.0 : 0.0;
    }
    return round((($current - $previous) / $previous) * 100, 1);
}

/**
 * Get API usage stats (AI requests, etc.)
 */
function getApiUsageStats(PDO $pdo): array {
    $stats = [];
    
    try {
        // Check if we have an api_logs table or similar
        $stmt = $pdo->query("SHOW TABLES LIKE 'api_logs'");
        if ($stmt->rowCount() > 0) {
            // AI requests
            $stmt = $pdo->query("
                SELECT 
                    COUNT(*) AS total_requests,
                    COUNT(CASE WHEN status = 'success' THEN 1 END) AS successful,
                    COUNT(CASE WHEN status = 'error' THEN 1 END) AS failed,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 END) AS last_24h
                FROM api_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ");
            $stats['api'] = $stmt->fetch();
        }
        
        // AI usage from notifications or a dedicated table
        $stmt = $pdo->query("SHOW TABLES LIKE 'ai_usage'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("
                SELECT 
                    COUNT(*) AS total_requests,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 END) AS last_24h,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) AS last_7d
                FROM ai_usage
            ");
            $stats['ai'] = $stmt->fetch();
        }
    } catch (\Throwable $e) {
        // Stats unavailable
    }
    
    return $stats;
}