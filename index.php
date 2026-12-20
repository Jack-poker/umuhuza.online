<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.gc_maxlifetime', 86400); // 24-hour session lifetime
    session_start();
}
// Load environment variables from .env file
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments and empty lines
        if (trim($line) === '' || strpos(trim($line), '#') === 0) {
            continue;
        }
        // Handle KEY=VALUE format
        if (preg_match('/^([A-Z_]+)=(.*)$/', trim($line), $matches)) {
            $key = $matches[1];
            $value = $matches[2];
            // Remove surrounding quotes if present
            if (($value === '"' . $value . '"' || $value === "'" . $value . "'") && strlen($value) > 1) {
                $value = substr($value, 1, -1);
            }
            putenv($key . '=' . $value);
        }
    }
}
// Load translation helper early
require_once __DIR__ . '/app/helpers/i18n.php';

require_once __DIR__ . '/app/config/constants.php';

// Ensure public/uploads exists with write permissions on startup
$appUploadsDir = __DIR__ . '/public/uploads';
if (!is_dir($appUploadsDir)) {
    $prevUmask = @umask(0);
    @mkdir($appUploadsDir, 0777, true);
    @chmod($appUploadsDir, 0777);
    @umask($prevUmask);
} elseif (!is_writable($appUploadsDir)) {
    @chmod($appUploadsDir, 0777);
}

require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/helpers/security.php';
generateCsrfToken();
require_once __DIR__ . '/app/helpers/functions.php';
require_once __DIR__ . '/app/helpers/location.php';
require_once __DIR__ . '/app/helpers/metrics.php';
require_once __DIR__ . '/app/helpers/ranking.php';
require_once __DIR__ . '/app/helpers/upload.php';
require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/helpers/subscriptions.php';
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/ServiceArea.php';
require_once __DIR__ . '/app/models/Listing.php';
require_once __DIR__ . '/app/models/Request.php';
require_once __DIR__ . '/app/models/Plan.php';
require_once __DIR__ . '/app/models/Payment.php';
require_once __DIR__ . '/app/models/Notification.php';
require_once __DIR__ . '/app/models/Location.php';
require_once __DIR__ . '/app/models/AdminLog.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/ListingController.php';
require_once __DIR__ . '/app/controllers/RequestController.php';
require_once __DIR__ . '/app/controllers/PaymentController.php';
require_once __DIR__ . '/app/controllers/NotificationController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';
require_once __DIR__ . '/app/controllers/UserController.php';
require_once __DIR__ . '/app/controllers/AIController.php';

$route = $_GET['route'] ?? 'home';
if (!empty($_GET['auto_location'])) {
    $parts = array_values(array_filter(array_map('trim', explode('/', $_GET['auto_location']))));
    $_SESSION['current_province'] = $parts[0] ?? ($_SESSION['current_province'] ?? '');
    $_SESSION['current_district'] = $parts[1] ?? ($_SESSION['current_district'] ?? '');
    $_SESSION['current_sector'] = $parts[2] ?? ($_SESSION['current_sector'] ?? '');
    $_SESSION['current_cell'] = $parts[3] ?? ($_SESSION['current_cell'] ?? '');
}

if ($route === 'logout') {
    logout();
}

if ($route === 'register-submit') {
    if (!checkRateLimit('register', 10, 300)) {
        flash('error', 'Too many registration attempts. Please wait 10 minutes before trying again.');
        header('Location: ?route=register');
        exit;
    }
    (new AuthController())->register($pdo);
}
if ($route === 'login-submit') {
    if (!checkRateLimit('login', 5, 120)) {
        flash('error', 'Too many login attempts. Please wait 2 minutes before trying again.');
        header('Location: ?route=login');
        exit;
    }
    (new AuthController())->login($pdo);
}
if ($route === 'forgot-password-submit') {
    (new AuthController())->forgotPassword($pdo);
}
if ($route === 'update-profile') {
    (new UserController())->updateProfile($pdo);
}
if ($route === 'create-listing') {
    if (!checkRateLimit('create_listing', 10, 3600)) {
        flash('error', 'Listing creation rate limit reached. Please wait before submitting more listings.');
        $u = currentUser();
        $target = ($u && ($u['account_type'] ?? '') === 'agent') ? '?route=agent-dashboard' : '?route=provider-dashboard';
        header("Location: {$target}");
        exit;
    }
    (new ListingController())->create($pdo);
}
if ($route === 'update-listing') {
    (new ListingController())->update($pdo);
}
if ($route === 'submit-request') {
    if (!checkRateLimit('submit_request', 5, 300)) {
        flash('error', 'Too many request submissions. Please wait 5 minutes before submitting another request.');
        header('Location: ?route=home');
        exit;
    }
    (new RequestController())->submit($pdo);
}
if ($route === 'upgrade-plan') {
    if (!checkRateLimit('upgrade_plan', 5, 300)) {
        flash('error', 'Too many payment requests. Please wait a few minutes.');
        $u = currentUser();
        $target = ($u && ($u['account_type'] ?? '') === 'agent') ? '?route=agent-dashboard' : '?route=provider-dashboard';
        header("Location: {$target}");
        exit;
    }
    (new PaymentController())->upgrade($pdo);
}

// Admin Route Guards & RLS
$adminRoutes = [
    'approve-payment', 'reject-payment', 'approve-listing', 'reject-listing',
    'toggle-featured-listing', 'approve-verification', 'reject-verification', 'toggle-user-status'
];
if (in_array($route, $adminRoutes, true)) {
    requireAdmin();
}

if ($route === 'approve-payment') {
    (new AdminController())->approvePayment($pdo, (int) ($_GET['payment_id'] ?? 0));
}
if ($route === 'reject-payment') {
    (new AdminController())->rejectPayment($pdo, (int) ($_GET['payment_id'] ?? 0));
}
if ($route === 'approve-listing') {
    (new AdminController())->approveListing($pdo, (int) ($_GET['id'] ?? 0));
}
if ($route === 'reject-listing') {
    (new AdminController())->rejectListing($pdo, (int) ($_GET['id'] ?? 0));
}
if ($route === 'toggle-featured-listing') {
    (new AdminController())->toggleListingFeatured($pdo, (int) ($_GET['id'] ?? 0));
}
if ($route === 'approve-verification') {
    (new AdminController())->approveVerification($pdo, (int) ($_GET['id'] ?? 0));
}
if ($route === 'reject-verification') {
    (new AdminController())->rejectVerification($pdo, (int) ($_GET['id'] ?? 0));
}
if ($route === 'toggle-user-status') {
    (new AdminController())->toggleUserStatus($pdo, (int) ($_GET['id'] ?? 0));
}

if ($route === 'api-notifications') {
    header('Content-Type: application/json');
    if (!isLoggedIn() || !$pdo) {
        echo json_encode(['unread' => 0, 'notifications' => []]);
        exit;
    }
    $userId = (int) $_SESSION['user_id'];
    $unread = NotificationModel::unreadCount($pdo, $userId);
    
    // Fetch notifications
    $notifications = NotificationModel::all($pdo, $userId);
    echo json_encode(['unread' => $unread, 'notifications' => $notifications]);
    exit;
}

if ($route === 'api-locations') {
    header('Content-Type: application/json');
    if (!$pdo) {
        echo json_encode([]);
        exit;
    }
    require_once __DIR__ . '/app/models/Location.php';
    $type = $_GET['type'] ?? 'provinces';
    $parentId = (int)($_GET['parent_id'] ?? 0);
    $data = [];
    if ($type === 'provinces') {
        $data = LocationModel::provinces($pdo);
    } elseif ($type === 'districts') {
        $data = LocationModel::districts($pdo, $parentId);
    } elseif ($type === 'sectors') {
        $data = LocationModel::sectors($pdo, $parentId);
    } elseif ($type === 'cells') {
        $data = LocationModel::cells($pdo, $parentId);
    }
    echo json_encode($data);
    exit;
}

if ($route === 'api-mark-notifications-read') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && $pdo) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'invalid_csrf']);
            exit;
        }
        NotificationModel::markAllRead($pdo, (int) $_SESSION['user_id']);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

if ($route === 'api-mark-read') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && $pdo) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'invalid_csrf']);
            exit;
        }
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, (int)$_SESSION['user_id']]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

if ($route === 'push-subscribe') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && $pdo) {
        $json = file_get_contents('php://input');
        $sub = json_decode($json, true);
        if ($sub && isset($sub['endpoint'], $sub['keys']['p256dh'], $sub['keys']['auth'])) {
            $stmt = $pdo->prepare("INSERT INTO push_subscriptions (user_id, endpoint, p256dh, auth) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE p256dh = VALUES(p256dh), auth = VALUES(auth), user_id = VALUES(user_id)");
            $stmt->execute([
                $_SESSION['user_id'],
                $sub['endpoint'],
                $sub['keys']['p256dh'],
                $sub['keys']['auth']
            ]);
            echo json_encode(['success' => true]);
            exit;
        }
    }
    echo json_encode(['success' => false]);
    exit;
}

/**
 * Real-time location and presence update API for providers.
 * Validates GPS coordinate bounds, horizontal accuracy, altitude,
 * enforces user-scoped authentication, rate-limiting, and opt-out/revocation.
 */
if ($route === 'api-update-location') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'method_not_allowed']);
        exit;
    }
    if (!isLoggedIn() || !$pdo) {
        echo json_encode(['success' => false, 'error' => 'unauthorized']);
        exit;
    }

    $userId = (int)$_SESSION['user_id'];
    
    // Check for opt-out or revocation
    $optOut = !empty($_POST['opt_out']) || ($_POST['gps_permission'] ?? '') === 'denied';
    if ($optOut) {
        $stmt = $pdo->prepare("UPDATE users SET latitude = NULL, longitude = NULL, altitude = NULL, location_accuracy = NULL, altitude_accuracy = NULL, location_updated_at = NULL, gps_permission = 'denied' WHERE id = ?");
        $stmt->execute([$userId]);
        echo json_encode(['success' => true, 'action' => 'opted_out', 'status' => 'location_cleared']);
        exit;
    }

    $rawLat = $_POST['latitude'] ?? null;
    $rawLng = $_POST['longitude'] ?? null;
    if ($rawLat === null || $rawLng === null || !is_numeric($rawLat) || !is_numeric($rawLng)) {
        echo json_encode(['success' => false, 'error' => 'invalid_coordinates', 'message' => 'Latitude and longitude must be valid numbers']);
        exit;
    }

    $lat = (float)$rawLat;
    $lng = (float)$rawLng;

    // Strict coordinate bounds validation
    if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0) {
        echo json_encode(['success' => false, 'error' => 'out_of_bounds', 'message' => 'Coordinates out of valid range (-90 to 90 lat, -180 to 180 lng)']);
        exit;
    }
    // Strict coordinate bounds validation for Rwanda (-2.9 to -1.0 lat, 28.8 to 30.9 lng)
    if ($lat < -2.9 || $lat > -1.0 || $lng < 28.8 || $lng > 30.9) {
        echo json_encode([
            'success' => false, 
            'error' => 'out_of_bounds', 
            'message' => 'Coordinates must be within Rwanda (-2.9 to -1.0 Latitude, 28.8 to 30.9 Longitude)'
        ]);
        exit;
    }

    // Horizontal accuracy in meters
    $accuracy = isset($_POST['accuracy']) && is_numeric($_POST['accuracy']) ? max(0.0, (float)$_POST['accuracy']) : null;

    // Altitude and Altitude Accuracy (vertical elevation - strictly distinct from horizontal coords)
    $altitude = isset($_POST['altitude']) && is_numeric($_POST['altitude']) ? (float)$_POST['altitude'] : null;
    $altitudeAccuracy = isset($_POST['altitude_accuracy']) && is_numeric($_POST['altitude_accuracy']) ? max(0.0, (float)$_POST['altitude_accuracy']) : null;

    $permission = in_array($_POST['gps_permission'] ?? '', ['granted', 'denied', 'prompt']) ? $_POST['gps_permission'] : 'granted';
    $isAvailable = isset($_POST['is_available']) ? (int)$_POST['is_available'] : 1;

    // Rate-limiting & battery preservation: avoid redundant DB writes if moved < 30m within 10 seconds
    $prevStmt = $pdo->prepare("SELECT latitude, longitude, location_updated_at FROM users WHERE id = ?");
    $prevStmt->execute([$userId]);
    $prev = $prevStmt->fetch(PDO::FETCH_ASSOC);

    if ($prev && !empty($prev['location_updated_at'])) {
        $lastTime = strtotime($prev['location_updated_at']);
        $elapsed = time() - $lastTime;
        if ($elapsed < 10 && $prev['latitude'] !== null && $prev['longitude'] !== null) {
            // Haversine distance from previous coordinate
            $dLat = deg2rad($lat - (float)$prev['latitude']);
            $dLng = deg2rad($lng - (float)$prev['longitude']);
            $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad((float)$prev['latitude'])) * cos(deg2rad($lat)) * sin($dLng / 2) * sin($dLng / 2);
            $distMeters = 6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a));
            if ($distMeters < 30) {
                echo json_encode([
                    'success' => true,
                    'cached' => true,
                    'message' => 'Location unchanged within throttle threshold',
                    'updated_at' => $prev['location_updated_at']
                ]);
                exit;
            }
        }
    }

    // Persist verified coordinates
    $updateStmt = $pdo->prepare("
        UPDATE users SET 
            latitude = :lat,
            longitude = :lng,
            altitude = :alt,
            location_accuracy = :acc,
            altitude_accuracy = :alt_acc,
            location_updated_at = NOW(),
            gps_permission = :perm,
            is_available = :avail
        WHERE id = :id
    ");

    $updateStmt->execute([
        'lat' => $lat,
        'lng' => $lng,
        'alt' => $altitude,
        'acc' => $accuracy,
        'alt_acc' => $altitudeAccuracy,
        'perm' => $permission,
        'avail' => $isAvailable,
        'id' => $userId,
    ]);

    echo json_encode([
        'success' => true,
        'latitude' => $lat,
        'longitude' => $lng,
        'accuracy' => $accuracy,
        'altitude' => $altitude,
        'altitude_accuracy' => $altitudeAccuracy,
        'updated_at' => date('Y-m-d H:i:s'),
        'is_available' => $isAvailable,
        'message' => 'Location updated successfully'
    ]);
    exit;
}

if ($route === 'api-toggle-availability') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isLoggedIn() || !$pdo) {
        echo json_encode(['success' => false, 'error' => 'unauthorized']);
        exit;
    }
    $userId = (int)$_SESSION['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET is_available = CASE WHEN is_available = 1 THEN 0 ELSE 1 END WHERE id = ?");
    $stmt->execute([$userId]);
    $newStatus = (int)$pdo->query("SELECT is_available FROM users WHERE id = $userId")->fetchColumn();
    echo json_encode(['success' => true, 'is_available' => $newStatus]);
    exit;
}

if ($route === 'api-archive') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && $pdo) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'invalid_csrf']);
            exit;
        }
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE notifications SET is_archived = 1 WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, (int)$_SESSION['user_id']]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

/**
 * Server-Sent Events stream for real-time notification delivery.
 * Emits a JSON payload whenever the client's notification state changes,
 * plus periodic keep-alive heartbeats to hold the connection open.
 */
if ($route === 'api-marketplace-live') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    if (!$pdo) {
        echo json_encode(['total_active' => 0, 'latest_id' => 0, 'signature' => '', 'has_changed' => false]);
        exit;
    }
    $lastSig = trim($_GET['sig'] ?? '');
    $listingColumns = $pdo->query("SHOW COLUMNS FROM listings")->fetchAll(PDO::FETCH_COLUMN);
    $propertyTypeSelect = in_array('property_type', $listingColumns, true)
        ? "COALESCE(l.property_type, '')"
        : "''";
    $listingPurposeSelect = in_array('listing_purpose', $listingColumns, true)
        ? "COALESCE(l.listing_purpose, '')"
        : "''";
    $activeRows = $pdo->query("
        SELECT l.id, l.price, l.status, l.category_id, l.plan_id, 
               {$propertyTypeSelect} AS property_type,
               {$listingPurposeSelect} AS listing_purpose,
               COALESCE(l.province, '') AS province, 
               COALESCE(l.district, '') AS district, 
               l.title,
               COALESCE((SELECT MAX(id) FROM listing_images WHERE listing_id = l.id), 0) AS max_img_id
        FROM listings l 
        WHERE l.status IN ('approved', 'active') 
        ORDER BY l.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    $activeCount = count($activeRows);
    $maxId = !empty($activeRows) ? (int)$activeRows[count($activeRows) - 1]['id'] : 0;
    
    // Comprehensive signature covers IDs, price, status, category, plan/tier, classification, location, title, and images
    $sigContent = '';
    foreach ($activeRows as $r) {
        $sigContent .= $r['id'] . ':' . $r['price'] . ':' . $r['status'] . ':' . $r['category_id'] . ':' . $r['plan_id'] . ':' . $r['property_type'] . ':' . $r['listing_purpose'] . ':' . $r['province'] . ':' . $r['district'] . ':' . $r['title'] . ':' . $r['max_img_id'] . '|';
    }
    $signature = md5($sigContent);
    $hasChanged = ($lastSig !== '' && $signature !== $lastSig);

    $listingsData = [];
    if ($hasChanged || !empty($_GET['include_listings'])) {
        expireExpiredSubscriptions($pdo);
        $allActive = Listing::active($pdo);
        $rankedActive = rankListings($allActive);
        foreach ($rankedActive as $item) {
            $listingsData[] = [
                'id' => (int)$item['id'],
                'title' => $item['title'] ?? '',
                'price' => (float)($item['price'] ?? 0),
                'category_name' => $item['category_name'] ?? '',
                'property_type' => $item['property_type'] ?? '',
                'listing_purpose' => $item['listing_purpose'] ?? '',
                'province' => $item['province'] ?? '',
                'district' => $item['district'] ?? '',
                'plan_name' => $item['plan_name'] ?? '',
                'html' => renderListingCardHtml($item, $pdo)
            ];
        }
    }

    echo json_encode([
        'total_active' => $activeCount,
        'latest_id'   => $maxId,
        'signature'   => $signature,
        'has_changed' => $hasChanged,
        'listings'    => $listingsData
    ]);
    exit;
}

if ($route === 'api-notifications-stream') {
    if (!isLoggedIn() || !$pdo) {
        header('Content-Type: application/json');
        echo json_encode(['unread' => 0, 'notifications' => []]);
        exit;
    }

    $userId = (int) $_SESSION['user_id'];

    // Disable output buffering and compression so events flush immediately
    while (ob_get_level() > 0) {
        ob_end_flush();
    }
    @ini_set('zlib.output_compression', '0');
    @ini_set('output_buffering', '0');
    ignore_user_abort(false);
    set_time_limit(0);

    header('Content-Type: text/event-stream; charset=utf-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Connection: keep-alive');
    header('X-Accel-Buffering: no');

    $lastSignature = null;
    $maxSeconds = 300;
    $started = time();

    while (!connection_aborted() && (time() - $started) < $maxSeconds) {
        $unread = NotificationModel::unreadCount($pdo, $userId);
        $notifications = NotificationModel::all($pdo, $userId);
        $matchedLeadsCount = (int)$pdo->query("SELECT COUNT(*) FROM request_matches WHERE provider_id = {$userId} AND status IN ('pending', 'delivered')")->fetchColumn();

        // Only emit when the state actually changed
        $signature = $unread . ':' . count($notifications) . ':' . ($notifications[0]['id'] ?? 0) . ':' . ($notifications[0]['created_at'] ?? '');

        if ($signature !== $lastSignature) {
            $payload = json_encode([
                'unread' => $unread,
                'notifications' => $notifications,
                'leads_count' => $matchedLeadsCount,
            ]);
            echo "event: notifications\n";
            echo "data: {$payload}\n\n";
            flush();
            $lastSignature = $signature;
        } else {
            // Keep-alive heartbeat
            echo ": keep-alive\n\n";
            flush();
        }

        // Poll interval for server-side change detection
        usleep(3000000); // 3 seconds
    }

    exit;
}

$allListings = $pdo ? Listing::active($pdo) : [];
if ($pdo) {
    expireExpiredSubscriptions($pdo);
}
$ranked = rankListings($allListings);
$listings = $ranked;
$requests = $pdo ? RequestModel::all($pdo) : [];
$featuredListings = array_filter($ranked, function ($item) {
    return ((int)($item['plan_id'] ?? 1) >= 2) || !empty($item['featured']);
});
$featuredListings = array_values($featuredListings);
if (empty($featuredListings)) {
    $featuredListings = array_slice($ranked, 0, 6);
}
$nearbyListings = array_slice($ranked, 0, 6);
$recentListings = array_slice($ranked, 0, 8);
$topProviders = [];
$zoneAgentCount = 0;
$zoneServiceCount = 0;
if ($pdo) {
    $providers = User::providers($pdo);
    $providerIds = array_map(fn($p) => (int)$p['id'], $providers);
    if (!empty($providerIds)) {
        $placeholders = implode(',', array_map(fn($i) => '?', $providerIds));
        $stmt = $pdo->prepare("
            SELECT l.*, c.name AS category_name, p.name AS plan_name, u.full_name AS provider_name, u.phone, u.whatsapp,
                   (SELECT image_path FROM listing_images WHERE listing_id = l.id ORDER BY id ASC LIMIT 1) AS image_path
            FROM listings l 
            LEFT JOIN categories c ON c.id = l.category_id 
            LEFT JOIN plans p ON p.id = l.plan_id 
            LEFT JOIN users u ON u.id = l.user_id 
            WHERE l.user_id IN ({$placeholders})
            ORDER BY l.created_at DESC
        ");
        $stmt->execute($providerIds);
        $allProviderListings = $stmt->fetchAll();
    } else {
        $allProviderListings = [];
    }
    $providerListingMap = [];
    foreach ($allProviderListings as $l) {
        $pid = (int)$l['user_id'];
        if (!isset($providerListingMap[$pid])) $providerListingMap[$pid] = [];
        $providerListingMap[$pid][] = $l;
    }
    $topProviders = [];
    $zoneAgentCount = 0;
    $zoneServiceCount = 0;
    foreach ($providers as $provider) {
        $providerListings = $providerListingMap[(int)$provider['id']] ?? [];
        $providerKind = 'service';
        if (!empty($providerListings)) {
            $firstCategory = $providerListings[0]['category_name'] ?? '';
            if (stripos($firstCategory, 'Real Estate') !== false || stripos($firstCategory, 'Property') !== false) {
                $providerKind = 'agent';
            }
        }
        if ($providerKind === 'agent') {
            $zoneAgentCount++;
        } else {
            $zoneServiceCount++;
        }
        $avgRating = count($providerListings) > 0 ? round(array_sum(array_column($providerListings, 'rating')) / count($providerListings), 1) : 0;
        $topProviders[] = [
            'id' => $provider['id'],
            'full_name' => $provider['full_name'],
            'username' => $provider['username'],
            'phone' => $provider['phone'] ?? '',
            'whatsapp' => $provider['whatsapp'] ?? ($provider['phone'] ?? ''),
            'rating' => $avgRating,
            'service_category' => !empty($provider['service_category']) ? $provider['service_category'] : ($providerListings[0]['category_name'] ?? 'General Service'),
            'distance' => null,
            'latitude' => !empty($provider['latitude']) ? (float)$provider['latitude'] : null,
            'longitude' => !empty($provider['longitude']) ? (float)$provider['longitude'] : null,
            'location_accuracy' => !empty($provider['location_accuracy']) ? (float)$provider['location_accuracy'] : null,
            'location_updated_at' => $provider['location_updated_at'] ?? null,
            'is_available' => (int)($provider['is_available'] ?? 1),
            'provider_kind' => $providerKind,
            'province' => $providerListings[0]['province'] ?? $provider['province'] ?? '',
            'district' => $providerListings[0]['district'] ?? $provider['district'] ?? '',
            'profile_image' => $provider['profile_image'] ?? null,
        ];
    }
}

$heroSlides = [];
    if (!empty($featuredListings)) {
        foreach (array_slice($featuredListings, 0, 5) as $item) {
            $heroSlides[] = [
                'title' => $item['title'],
                'location' => trim(($item['province'] ?? '') . ' / ' . ($item['district'] ?? '')),
                'badge' => $item['plan_name'] ?? 'Featured',
                'category' => $item['category_name'] ?? 'Marketplace',
                'phone' => $item['phone'] ?? '',
                'whatsapp' => $item['whatsapp'] ?? ($item['phone'] ?? ''),
                'image' => listingCoverUrl($item),
            ];
        }
    }
    if ($route === 'api-ai-chat') {
        require_once __DIR__ . '/app/controllers/AIController.php';
        AIController::chat($pdo);
        exit;
    }
    
    if ($route === 'api-like-toggle') {
        header('Content-Type: application/json');
        $listingId = (int)($_POST['listing_id'] ?? $_GET['listing_id'] ?? 0);
        if ($listingId <= 0) {
            echo json_encode(['success' => false, 'error' => 'invalid_listing_id']);
            exit;
        }
        if (!$pdo) {
            echo json_encode(['success' => false, 'error' => 'db_unavailable']);
            exit;
        }
        $listing = Listing::find($pdo, $listingId);
        if (!$listing) {
            echo json_encode(['success' => false, 'error' => 'listing_not_found']);
            exit;
        }
        $userIp = $_SERVER['REMOTE_ADDR'] ?? null;
        $userId = isLoggedIn() ? (int) $_SESSION['user_id'] : null;
        $stmt = $pdo->prepare('SELECT id FROM listing_likes WHERE listing_id = ? AND user_ip = ?');
        $stmt->execute([$listingId, $userIp]);
        $existing = $stmt->fetch();
        if ($existing) {
            $stmt = $pdo->prepare('DELETE FROM listing_likes WHERE id = ?');
            $stmt->execute([$existing['id']]);
            $liked = false;
        } else {
            $stmt = $pdo->prepare('INSERT INTO listing_likes (listing_id, user_id, user_ip) VALUES (?, ?, ?)');
            $stmt->execute([$listingId, $userId, $userIp]);
            $liked = true;
        }
        $likeCount = Listing::getLikeCount($pdo, $listingId);
        echo json_encode(['success' => true, 'liked' => $liked, 'count' => $likeCount]);
        exit;
    }
    
    if ($route === 'api-like-count') {
        header('Content-Type: application/json');
        $listingId = (int)($_GET['listing_id'] ?? 0);
        $count = $pdo ? Listing::getLikeCount($pdo, $listingId) : 0;
        echo json_encode(['success' => true, 'count' => $count]);
        exit;
    }
    
    
    switch ($route) {
        case 'listings':
            $listings = $ranked;
            include __DIR__ . '/views/public/listings.php';
            break;
        case 'listing':
            $listing = $pdo ? Listing::find($pdo, (int)($_GET['id'] ?? 0)) : null;
            if (!$listing) { $listing = ['title' => 'Listing not found']; }
            $images = $listing && $pdo ? Listing::images($pdo, (int) ($listing['id'] ?? 0)) : [];
            $providerListings = $listing && $pdo ? Listing::byUser($pdo, (int) $listing['user_id']) : [];
            $viewCount = $listing && $pdo ? Listing::getViewCount($pdo, (int)($listing['id'] ?? 0)) : 0;
            $likeCount = $listing && $pdo ? Listing::getLikeCount($pdo, (int)($listing['id'] ?? 0)) : 0;
            
            // Record view with session deduplication
            if ($listing && $pdo) {
                $sessionKey = 'listing_view_' . (int)$listing['id'];
                $lastView = $_SESSION[$sessionKey] ?? 0;
                $now = time();
                if ($now - $lastView >= 1800) {
                    $_SESSION[$sessionKey] = $now;
                    $userIp = $_SERVER['REMOTE_ADDR'] ?? null;
                    try {
                        $stmt = $pdo->prepare('INSERT INTO listing_views (listing_id, user_ip) VALUES (?, ?)');
                        $stmt->execute([(int)$listing['id'], $userIp]);
                    } catch (\Throwable $e) {}
                }
            }
            include __DIR__ . '/views/public/listing.php';
            break;
    case 'provider-profile':
        $profileData = (new ListingController())->profile($pdo);
        extract($profileData);
        include __DIR__ . '/views/public/provider-profile.php';
        break;
    case 'register':
        include __DIR__ . '/views/auth/register-wizard.php';
        break;
    case 'login':
        include __DIR__ . '/views/auth/login-simple.php';
        break;
    case 'forgot-password':
        include __DIR__ . '/views/auth/forgot-password.php';
        break;
    case 'agent-dashboard':
        $data = (new UserController())->agentDashboard($pdo);
        extract($data);
        include __DIR__ . '/views/agent/dashboard.php';
        break;
    case 'provider-dashboard':
        $data = (new UserController())->providerDashboard($pdo);
        extract($data);
        include __DIR__ . '/views/provider/dashboard.php';
        break;
    case 'admin-dashboard':
        $data = (new AdminController())->dashboard($pdo);
        extract($data);
        include __DIR__ . '/views/admin/dashboard.php';
        break;
    case 'about':
        include __DIR__ . '/views/public/about.php';
        break;
    default:
        $listings = $ranked;
        include __DIR__ . '/views/public/home.php';
}



