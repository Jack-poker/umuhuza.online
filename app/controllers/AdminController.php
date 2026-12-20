<?php

class AdminController {
    private function activatePlanForUser($pdo, $userId, $planId) {
        $planStmt = $pdo->prepare('SELECT * FROM plans WHERE id = ?');
        $planStmt->execute([(int) $planId]);
        $plan = $planStmt->fetch();

        $duration = max((int) ($plan['duration_months'] ?? 1), 1);
        $pdo->prepare('UPDATE user_plans SET status = "expired" WHERE user_id = ? AND status = "active"')->execute([$userId]);
        $pdo->prepare('INSERT INTO user_plans (user_id, plan_id, starts_at, ends_at, status) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? MONTH), "active")')->execute([$userId, (int) $planId, $duration]);
        $pdo->prepare('UPDATE listings SET plan_id = ? WHERE user_id = ?')->execute([(int) $planId, $userId]);
        $planName = $plan['name'] ?? 'Subscription';
        NotificationModel::create($pdo, (int) $userId, "Your {$planName} Plan has been approved and activated for {$duration} month(s)!");
    }

    public function dashboard($pdo) {
        requireAdmin();
        $listings = Listing::all($pdo);
        $requests = RequestModel::all($pdo);
        $users = $pdo ? $pdo->query('SELECT * FROM users')->fetchAll() : [];
        $payments = Payment::all($pdo);

        $activePlans = $pdo ? $pdo->query("SELECT DISTINCT up.user_id, up.plan_id, up.status, pl.name AS plan_name FROM user_plans up JOIN plans pl ON pl.id = up.plan_id JOIN users u ON u.id = up.user_id WHERE up.status = 'active' AND (up.ends_at IS NULL OR up.ends_at > NOW()) AND pl.price > 0 AND u.role = 'provider' AND u.status = 'active'")->fetchAll() : [];
        $activeUsers = count(array_filter($users, fn($user) => ($user['status'] ?? '') === 'active'));
        $premiumUsers = count(array_filter($activePlans, fn($plan) => (int)($plan['plan_id'] ?? 0) === 2));
        $superUsers = count(array_filter($activePlans, fn($plan) => (int)($plan['plan_id'] ?? 0) === 3));
        $approvedRevenue = array_sum(array_map(fn($payment) => (($payment['status'] ?? '') === 'approved') ? (float)($payment['amount'] ?? 0) : 0, $payments));

        $analytics = [
            'approvedPayments' => count(array_filter($payments, fn($payment) => ($payment['status'] ?? '') === 'approved')),
            'pendingPayments' => count(array_filter($payments, fn($payment) => ($payment['status'] ?? '') === 'pending')),
            'revenue' => $approvedRevenue,
            'activeProviders' => count(array_filter($users, fn($user) => ($user['role'] ?? '') === 'provider')),
            'totalUsers' => count($users),
            'activeUsers' => $activeUsers,
            'premiumUsers' => $premiumUsers,
            'superUsers' => $superUsers,
            'totalListings' => count($listings),
            'publishedListings' => count(array_filter($listings, fn($item) => in_array(($item['status'] ?? ''), ['active', 'approved']))),
            'pendingListings' => count(array_filter($listings, fn($item) => ($item['status'] ?? '') === 'pending')),
            'pendingUsers' => count(array_filter($users, fn($u) => ($u['status'] ?? '') === 'pending')),
            'rejectedListings' => count(array_filter($listings, fn($item) => ($item['status'] ?? '') === 'rejected')),
            'draftListings' => count(array_filter($listings, fn($item) => ($item['status'] ?? '') === 'draft')),
            'totalRequests' => count($requests),
        ];

        // Real system metrics
        $systemHealth = calculatePlatformHealth($pdo);
        $growthMetrics = getGrowthMetrics($pdo);
        $apiUsage = getApiUsageStats($pdo);
        $databaseStats = getDatabaseStats($pdo);
        $serverMetrics = getServerMetrics();

        $databaseResponseMs = null;
        if ($pdo) {
            $queryStartedAt = microtime(true);
            $pdo->query('SELECT 1')->closeCursor();
            $databaseResponseMs = round((microtime(true) - $queryStartedAt) * 1000, 1);
        }

        $chartYear = (int) date('Y');
        $chartMonthCount = (int) date('n');
        $monthLabels = [];
        $monthlyRevenue = array_fill(0, 12, 0);
        $monthlyPendingRevenue = array_fill(0, 12, 0);
        $monthlyUsers = array_fill(0, 12, 0);
        $monthlyProviders = array_fill(0, 12, 0);

        for ($month = 1; $month <= $chartMonthCount; $month++) {
            $monthLabels[] = date('M', mktime(0, 0, 0, $month, 1, $chartYear));
        }

        foreach ($payments as $payment) {
            $createdAt = strtotime((string) ($payment['created_at'] ?? ''));
            if ($createdAt === false || (int) date('Y', $createdAt) !== $chartYear) {
                continue;
            }

            $monthIndex = (int) date('n', $createdAt) - 1;
            if (($payment['status'] ?? '') === 'approved') {
                $monthlyRevenue[$monthIndex] += (float) ($payment['amount'] ?? 0);
            } elseif (($payment['status'] ?? '') === 'pending') {
                $monthlyPendingRevenue[$monthIndex] += (float) ($payment['amount'] ?? 0);
            }
        }

        foreach ($users as $user) {
            $createdAt = strtotime((string) ($user['created_at'] ?? ''));
            if ($createdAt === false || (int) date('Y', $createdAt) !== $chartYear) {
                continue;
            }

            $monthIndex = (int) date('n', $createdAt) - 1;
            if (($user['role'] ?? '') === 'provider') {
                $monthlyProviders[$monthIndex]++;
            } else {
                $monthlyUsers[$monthIndex]++;
            }
        }

        $requestStatuses = [];
        foreach ($requests as $request) {
            $status = trim((string) ($request['status'] ?? 'unknown'));
            $status = $status !== '' ? ucfirst(str_replace('_', ' ', $status)) : 'Unknown';
            $requestStatuses[$status] = ($requestStatuses[$status] ?? 0) + 1;
        }

        $dashboardCharts = [
            'year' => $chartYear,
            'months' => $monthLabels,
            'monthlyRevenue' => array_slice($monthlyRevenue, 0, $chartMonthCount),
            'monthlyPendingRevenue' => array_slice($monthlyPendingRevenue, 0, $chartMonthCount),
            'monthlyUsers' => array_slice($monthlyUsers, 0, $chartMonthCount),
            'monthlyProviders' => array_slice($monthlyProviders, 0, $chartMonthCount),
            'requestStatusLabels' => array_keys($requestStatuses),
            'requestStatusCounts' => array_values($requestStatuses),
            'apiTelemetryAvailable' => isset($apiUsage['api']),
            'apiSuccessful' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['successful'] ?? 0) : null,
            'apiFailed' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['failed'] ?? 0) : null,
        ];

        // Parse storage metrics
        $diskUsage = $serverMetrics['disk_usage'];
        $availableStorage = $serverMetrics['disk_free'];
        $totalStorage = $serverMetrics['disk_total'];
        $databaseSize = null;
        if (isset($databaseStats['total'])) {
            $databaseSize = $databaseStats['total'];
        }
        
        $totalUsers = count($users);
        $totalProviders = count(array_filter($users, fn($user) => ($user['role'] ?? '') === 'provider' && ($user['status'] ?? '') === 'active'));
        
        $systemOverview = [
            'platformHealthScore' => $systemHealth,
            'diskUsagePct' => $diskUsage,
            'availableStorage' => $availableStorage,
            'totalStorage' => $totalStorage,
            'databaseSize' => $databaseSize,
            'databaseResponseMs' => $databaseResponseMs,
            'growthUserGrowth' => $growthMetrics['user_growth'] ?? null,
            'growthRevenueGrowth' => $growthMetrics['revenue_growth'] ?? null,
            'growthListingGrowth' => $growthMetrics['listing_weekly_growth'] ?? null,
            'completionRate' => $growthMetrics['completion_rate'] ?? null,
            'apiTelemetryAvailable' => isset($apiUsage['api']),
            'apiTotalRequests' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['total_requests'] ?? 0) : null,
            'apiSuccessful' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['successful'] ?? 0) : null,
            'apiFailed' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['failed'] ?? 0) : null,
            'apiLast24Hours' => isset($apiUsage['api']) ? (int) ($apiUsage['api']['last_24h'] ?? 0) : null,
            'userAcquisitionPct' => $this->calculateActiveUserRate($activeUsers, $totalUsers),
            'providerRetentionPct' => $this->calculateProviderRetention($activePlans, $totalProviders),
        ];
        
        // Also extract individual systemOverview values for easier view access
        $healthScore = $systemOverview['platformHealthScore'];
        $userGrowth = $systemOverview['growthUserGrowth'];
        $revenueGrowth = $systemOverview['growthRevenueGrowth'];
        $listingGrowth = $systemOverview['growthListingGrowth'];
        $completionRate = $systemOverview['completionRate'];
        $notifications = NotificationModel::all($pdo, $_SESSION['user_id']);

        // 11 Required Admin Analytics
        $totalRequests = count($requests);
        
        $requestsByProvince = [];
        foreach ($requests as $req) {
            $prov = $req['province'] ?: 'Unknown';
            $requestsByProvince[$prov] = ($requestsByProvince[$prov] ?? 0) + 1;
        }

        $requestsByCategory = [];
        foreach ($requests as $req) {
            $cat = $req['type'] ?: 'General';
            $requestsByCategory[$cat] = ($requestsByCategory[$cat] ?? 0) + 1;
        }

        $requestsDelivered = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE status = 'delivered'")->fetchColumn() : 0;
        $requestsPending = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE status = 'pending'")->fetchColumn() : 0;
        $requestsExpired = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'expired' OR created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn() : 0;
        
        $freePlanLeadsSent = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE priority_score = 1 AND status = 'delivered'")->fetchColumn() : 0;
        $premiumLeadsSent = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE priority_score = 2 AND status = 'delivered'")->fetchColumn() : 0;
        $superPremiumLeadsSent = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE priority_score = 3 AND status = 'delivered'")->fetchColumn() : 0;
        
        $topDemandAreas = $pdo ? $pdo->query("SELECT CONCAT(COALESCE(province, 'Rwanda'), ' > ', COALESCE(district, 'Nationwide')) AS area, COUNT(*) AS count FROM requests GROUP BY province, district ORDER BY count DESC LIMIT 5")->fetchAll() : [];
        $topDemandServices = $pdo ? $pdo->query("SELECT type AS service, COUNT(*) AS count FROM requests GROUP BY type ORDER BY count DESC LIMIT 5")->fetchAll() : [];

        // Calculate average rating from actual listings
        $avgRating = 0.0;
        if ($pdo) {
            try {
                $ratingStmt = $pdo->query("SELECT AVG(rating) AS avg_rating, COUNT(*) AS rated_count FROM listings WHERE rating IS NOT NULL AND rating > 0");
                $ratingData = $ratingStmt->fetch();
                if ($ratingData) {
                    $avgRating = (float)($ratingData['avg_rating'] ?? 0);
                }
            } catch (\Throwable $e) {
                // Rating calculation failed
            }
        }
        $averageTrustScore = $avgRating > 0 ? round($avgRating, 1) : 0;

        $adminAnalytics = [
            'totalRequests' => $totalRequests,
            'requestsByProvince' => $requestsByProvince,
            'requestsByCategory' => $requestsByCategory,
            'requestsDelivered' => $requestsDelivered,
            'requestsPending' => $requestsPending,
            'requestsExpired' => $requestsExpired,
            'freePlanLeadsSent' => $freePlanLeadsSent,
            'premiumLeadsSent' => $premiumLeadsSent,
            'superPremiumLeadsSent' => $superPremiumLeadsSent,
            'topDemandAreas' => $topDemandAreas,
            'topDemandServices' => $topDemandServices,
        ];

        $verifications = $pdo ? $pdo->query('SELECT vr.*, u.full_name, u.role, u.email FROM verification_requests vr JOIN users u ON u.id = vr.user_id ORDER BY vr.created_at DESC')->fetchAll() : [];

        require_once __DIR__ . '/../models/AdminLog.php';
        $auditLogs = AdminLog::getAllLogs($pdo, null, 25);

        $failedLogins = 0;
        if ($pdo) {
            try {
                $failedLogins = (int)$pdo->query("SELECT COALESCE(SUM(failed_count), 0) FROM login_attempts")->fetchColumn();
            } catch (\Exception $e) {}
        }

        return compact('listings', 'requests', 'users', 'payments', 'analytics', 'adminAnalytics', 'verifications', 'notifications', 'auditLogs', 'failedLogins', 'systemOverview', 'databaseStats', 'averageTrustScore', 'serverMetrics', 'dashboardCharts');
    }

    public function approvePayment($pdo, $paymentId) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }

        $payment = Payment::find($pdo, $paymentId);
        if (!$payment) {
            flash('error', 'Payment not found.');
            header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
            exit;
        }

        if ($payment['status'] !== 'pending') {
            flash('error', 'This payment has already been processed.');
            header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
            exit;
        }

        Payment::updateStatus($pdo, $paymentId, 'approved');
        $this->activatePlanForUser($pdo, (int) $payment['user_id'], (int) $payment['plan_id']);

        // Audit log (Fix 3)
        AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'APPROVE_PAYMENT', 'payment', (int)$paymentId,
            ['status' => 'pending'], ['status' => 'approved'], 'Manual payment verification approved');

        $planLabel = $payment['plan_name'] ?? 'Plan';
        flash('success', "Payment #{$paymentId} ({$planLabel}) approved and subscription activated.");
        header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
        exit;
    }

    public function rejectPayment($pdo, $paymentId) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }

        $payment = Payment::find($pdo, $paymentId);
        if (!$payment) {
            flash('error', 'Payment not found.');
            header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
            exit;
        }

        if ($payment['status'] !== 'pending') {
            flash('error', 'This payment has already been processed.');
            header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
            exit;
        }

        Payment::updateStatus($pdo, $paymentId, 'rejected');
        NotificationModel::create($pdo, (int) $payment['user_id'], 'Your plan upgrade request was rejected. Please contact support for details.');

        // Audit log (Fix 3)
        AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'REJECT_PAYMENT', 'payment', (int)$paymentId,
            ['status' => 'pending'], ['status' => 'rejected'], 'Manual payment verification rejected');

        flash('success', "Payment #{$paymentId} rejected.");
        header('Location: ?route=admin-dashboard&view=finance&tab=fin-payments');
        exit;
    }

    public function approveListing($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            Listing::updateStatus($pdo, $id, 'active');
            $listing = Listing::find($pdo, $id);
            if ($listing) {
                NotificationModel::create($pdo, (int)$listing['user_id'], "Your listing '" . $listing['title'] . "' was approved and is now active.");
            }
            // Audit log (Fix 3)
            AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'APPROVE_LISTING', 'listing', (int)$id,
                ['status' => 'pending'], ['status' => 'active'], 'Listing approved for marketplace');
        }
        flash('success', 'Listing approved successfully.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    public function rejectListing($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            Listing::updateStatus($pdo, $id, 'rejected');
            $listing = Listing::find($pdo, $id);
            if ($listing) {
                NotificationModel::create($pdo, (int)$listing['user_id'], "Your listing '" . $listing['title'] . "' was rejected. Please review our guidelines.");
            }
            // Audit log (Fix 3)
            AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'REJECT_LISTING', 'listing', (int)$id,
                ['status' => 'pending'], ['status' => 'rejected'], 'Listing rejected - violates guidelines');
        }
        flash('success', 'Listing rejected.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    public function toggleListingFeatured($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            $listing = Listing::find($pdo, $id);
            if ($listing) {
                $newPlanId = ((int)$listing['plan_id'] <= 1) ? 2 : 1;
                Listing::toggleFeatured($pdo, $id, $newPlanId);
            }
        }
        flash('success', 'Listing featured status toggled.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    public function approveVerification($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            $stmt = $pdo->prepare('SELECT * FROM verification_requests WHERE id = ?');
            $stmt->execute([(int)$id]);
            $req = $stmt->fetch();
            if ($req) {
                $pdo->prepare('UPDATE verification_requests SET status = "approved" WHERE id = ?')->execute([(int)$id]);
                User::updateStatus($pdo, $req['user_id'], 'active');
                NotificationModel::create($pdo, (int)$req['user_id'], 'Your provider profile was verified successfully.');
                // Audit log (Fix 3)
                AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'APPROVE_VERIFICATION', 'user', (int)$req['user_id'],
                    ['verified' => false], ['verified' => true], 'Provider verification approved');
            }
        }
        flash('success', 'Provider verified successfully.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    public function rejectVerification($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            $stmt = $pdo->prepare('SELECT * FROM verification_requests WHERE id = ?');
            $stmt->execute([(int)$id]);
            $req = $stmt->fetch();
            if ($req) {
                $pdo->prepare('UPDATE verification_requests SET status = "rejected" WHERE id = ?')->execute([(int)$id]);
                NotificationModel::create($pdo, (int)$req['user_id'], 'Your verification request was rejected. Please upload valid documents.');
                // Audit log (Fix 3)
                AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'REJECT_VERIFICATION', 'user', (int)$req['user_id'],
                    ['verified' => false], ['verified' => false], 'Provider verification rejected - invalid documents');
            }
        }
        flash('success', 'Verification rejected.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    public function toggleUserStatus($pdo, $id) {
        requireLogin();
        if (!isAdmin()) {
            flash('error', 'Admin access required.');
            header('Location: ?route=home');
            exit;
        }
        if ($pdo) {
            $user = User::findById($pdo, $id);
            if ($user) {
                $oldStatus = $user['status'];
                $newStatus = ($user['status'] === 'active') ? 'suspended' : 'active';
                User::updateStatus($pdo, $id, $newStatus);
                // Audit log (Fix 3)
                AdminLog::log($pdo, (int)($_SESSION['user_id'] ?? 0), 'TOGGLE_USER_STATUS', 'user', (int)$id,
                    ['status' => $oldStatus], ['status' => $newStatus], 'User status changed by admin');
            }
        }
        flash('success', 'User status updated.');
        header('Location: ?route=admin-dashboard');
        exit;
    }

    private function calculateActiveUserRate(int $activeUsers, int $totalUsers): ?float {
        if ($totalUsers <= 0) return null;
        return round(($activeUsers / $totalUsers) * 100, 1);
    }

    private function calculateProviderRetention(array $activePlans, int $totalProviders): ?float {
        if ($totalProviders <= 0) return null;
        $activeProviderIds = [];
        foreach ($activePlans as $plan) {
            $activeProviderIds[(int) $plan['user_id']] = true;
        }
        return round((count($activeProviderIds) / $totalProviders) * 100, 1);
    }
}
