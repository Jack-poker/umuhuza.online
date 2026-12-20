<?php

class ListingController {
    public function create($pdo) {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = currentUser();
            $userAccountType = $user['account_type'] ?? 'agent';
            $dashRoute = ($userAccountType === 'agent') ? '?route=agent-dashboard' : '?route=provider-dashboard';

            // Verify CSRF token
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token invalid. Please try again.');
                header("Location: {$dashRoute}");
                exit;
            }
            
            $province = sanitize($_POST['province'] ?? '') ?: ($user['province'] ?? 'Kigali');
            $district = sanitize($_POST['district'] ?? '') ?: ($user['district'] ?? 'Gasabo');
            $sector = sanitize($_POST['sector'] ?? '') ?: ($user['sector'] ?? '');
            $cell = sanitize($_POST['cell'] ?? '') ?: ($user['cell'] ?? '');
            if ($province === '' || $district === '') {
                flash('error', 'Province and District are required for your listing.');
                header("Location: {$dashRoute}&view=create-listing");
                exit;
            }

            // ---- Role-based Listing Category and Field Validation ----
            $categoryId = (int)($_POST['category_id'] ?? 1);

            if ($userAccountType === 'agent') {
                // Agents are strictly authorized for Real Estate (Category ID 1)
                if ($categoryId !== 1) {
                    flash('error', 'Agents are only permitted to publish Real Estate property listings.');
                    header("Location: {$dashRoute}&view=create-listing");
                    exit;
                }
                $listingPurpose = !empty($_POST['listing_purpose']) ? sanitize($_POST['listing_purpose']) : 'For Rent';
                $propertyType = !empty($_POST['property_type']) ? sanitize($_POST['property_type']) : 'House';
                $bedrooms = (isset($_POST['bedrooms']) && $_POST['bedrooms'] !== '') ? (int)$_POST['bedrooms'] : null;
                $bathrooms = (isset($_POST['bathrooms']) && $_POST['bathrooms'] !== '') ? (int)$_POST['bathrooms'] : null;
                $propertySize = (isset($_POST['property_size']) && $_POST['property_size'] !== '') ? (float)$_POST['property_size'] : null;
                $furnished = (array_key_exists('furnished', $_POST) && $_POST['furnished'] !== '') ? (int)$_POST['furnished'] : null;
            } else {
                // Service providers are strictly authorized for Professional Services (Category ID != 1)
                if ($categoryId === 1 || $categoryId <= 0) {
                    flash('error', 'Service providers cannot publish Real Estate listings. Please select a valid service category.');
                    header("Location: {$dashRoute}&view=create-listing");
                    exit;
                }
                // Verify valid category exists in database
                $catStmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
                $catStmt->execute([$categoryId]);
                if (!$catStmt->fetch()) {
                    flash('error', 'Selected service category is invalid.');
                    header("Location: {$dashRoute}&view=create-listing");
                    exit;
                }
                // Service listings do not have real estate property fields
                $listingPurpose = null;
                $propertyType = null;
                $bedrooms = null;
                $bathrooms = null;
                $propertySize = null;
                $furnished = null;
            }

            // ---- Listing plan quota enforcement ----
            $plan = Plan::currentForUser($pdo, (int) $user['id']);
            $stmtCount = $pdo->prepare('SELECT COUNT(*) FROM listings WHERE user_id = ? AND YEARWEEK(created_at,1) = YEARWEEK(CURDATE(),1)');
            $stmtCount->execute([$user['id']]);
            $weeklyCount = (int) $stmtCount->fetchColumn();
            $limit = $plan['listing_limit'] ?? null;
            if ($limit !== null && $weeklyCount >= $limit) {
                flash('error', 'You have reached your weekly listing limit. Upgrade your plan for more listings.');
                header("Location: {$dashRoute}&view=create-listing");
                exit;
            }

            try {
                // Begin transaction
                $pdo->beginTransaction();

                // Handle image uploads with min/max count (1 to 5 photos) and size validation (5KB - 3MB)
                $uploadedPaths = [];
                $fileInput = $_FILES['images'] ?? $_FILES['image'] ?? null;
                if ($fileInput && (is_array($fileInput['error']) ? !empty(array_filter($fileInput['error'], fn($e) => $e === UPLOAD_ERR_OK)) : ($fileInput['error'] === UPLOAD_ERR_OK))) {
                    $uploadResult = handleMultipleUploads($fileInput, 'public/uploads', 1, 5);
                    if (!$uploadResult['success']) {
                        flash('error', $uploadResult['error']);
                        header("Location: {$dashRoute}&view=create-listing");
                        exit;
                    }
                    $uploadedPaths = $uploadResult['paths'];
                }
                
                // Insert listing record
                $listingId = Listing::create($pdo, [
                    'user_id' => $user['id'],
                    'category_id' => $categoryId,
                    'title' => sanitize($_POST['title'] ?? ''),
                    'description' => sanitize($_POST['description'] ?? ''),
                    'price' => (float) ($_POST['price'] ?? 0),
                    'listing_purpose' => $listingPurpose,
                    'property_type' => $propertyType,
                    'bedrooms' => $bedrooms,
                    'bathrooms' => $bathrooms,
                    'property_size' => $propertySize,
                    'furnished' => $furnished,
                    'province' => $province,
                    'district' => $district,
                    'sector' => $sector,
                    'cell' => $cell,
                    'plan_id' => !empty($plan['id']) ? (int)$plan['id'] : 1,
                ]);
                
                // Associate all uploaded photos with the listing in listing_images
                if ($listingId && !empty($uploadedPaths)) {
                    $stmt = $pdo->prepare('INSERT INTO listing_images (listing_id, image_path) VALUES (?, ?)');
                    foreach ($uploadedPaths as $path) {
                        $stmt->execute([$listingId, $path]);
                    }
                }

                $pdo->commit();

                // Notify admin of new listing
                $listingTitle = sanitize($_POST['title'] ?? 'New listing');
                $providerName = $user['full_name'] ?? 'User';
                NotificationModel::notifyAdmins($pdo, "New listing published: '{$listingTitle}' by {$providerName} ({$district})", null, '?route=admin-dashboard');

                $successMsg = ($userAccountType === 'agent') ? 'Property listing published successfully!' : 'Service listing published successfully!';
                flash('success', $successMsg);
                header("Location: {$dashRoute}&view=recent-listings");
                exit;
            } catch (\Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                flash('error', 'Listing could not be saved: ' . $e->getMessage());
                header("Location: {$dashRoute}&view=create-listing");
                exit;
            }
        }
    }

    public function profile($pdo) {
        $providerId = (int)($_GET['provider_id'] ?? $_GET['user_id'] ?? 0);
        $listingId = (int)($_GET['id'] ?? 0);
        $providerUser = null;
        $listing = null;

        if ($providerId > 0) {
            $providerUser = User::findById($pdo, $providerId);
        } elseif ($listingId > 0) {
            // Check if id is a provider/agent user ID
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND (role IN ('service_provider', 'agent', 'provider') OR account_type IN ('service_provider', 'agent'))");
            $stmt->execute([$listingId]);
            $providerUser = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$providerUser) {
                // Otherwise treat as listing ID
                $listing = Listing::find($pdo, $listingId);
                if ($listing && !empty($listing['user_id'])) {
                    $providerUser = User::findById($pdo, (int)$listing['user_id']);
                }
            }
        }

        // If no provider resolved, fallback to finding by listing if available
        if (!$providerUser && $listingId > 0) {
            $listing = Listing::find($pdo, $listingId);
            if ($listing && !empty($listing['user_id'])) {
                $providerUser = User::findById($pdo, (int)$listing['user_id']);
            }
        }

        $userId = $providerUser ? (int)$providerUser['id'] : 0;
        $providerListings = $userId > 0 ? Listing::byUser($pdo, $userId) : [];

        // Ratings calculation
        $ratings = array_filter(array_column($providerListings, 'rating'));
        $avgRating = count($ratings) > 0 ? round(array_sum($ratings) / count($ratings), 1) : null;

        // Plan name
        $planName = 'Free';
        if ($userId > 0) {
            try {
                $planStmt = $pdo->prepare("SELECT p.name FROM user_subscriptions s JOIN plans p ON p.id = s.plan_id WHERE s.user_id = ? AND s.status = 'active' ORDER BY s.id DESC LIMIT 1");
                $planStmt->execute([$userId]);
                $foundPlan = $planStmt->fetchColumn();
                if ($foundPlan) $planName = $foundPlan;
            } catch (\Throwable $e) {}
        }

        $fullName = $providerUser ? ($providerUser['full_name'] ?: $providerUser['username']) : ($listing['provider_name'] ?? 'Verified Provider');

        $provider = [
            'id' => $userId,
            'full_name' => $fullName,
            'username' => $providerUser['username'] ?? '',
            'phone' => $providerUser['phone'] ?? ($listing['phone'] ?? ''),
            'whatsapp' => $providerUser['whatsapp'] ?? ($providerUser['phone'] ?? ($listing['whatsapp'] ?? '')),
            'email' => $providerUser['email'] ?? '',
            'role' => $providerUser['role'] ?? '',
            'account_type' => $providerUser['account_type'] ?? '',
            'service_category' => !empty($providerUser['service_category']) ? $providerUser['service_category'] : ($providerListings[0]['category_name'] ?? 'General Services'),
            'province' => $providerUser['province'] ?? ($providerListings[0]['province'] ?? 'Rwanda'),
            'district' => $providerUser['district'] ?? ($providerListings[0]['district'] ?? ''),
            'sector' => $providerUser['sector'] ?? '',
            'cell' => $providerUser['cell'] ?? '',
            'village' => $providerUser['village'] ?? '',
            'profile_image' => $providerUser['profile_image'] ?? null,
            'plan_name' => $planName,
            'status' => $providerUser['status'] ?? 'active',
            'rating' => $avgRating,
            'latitude' => !empty($providerUser['latitude']) ? (float)$providerUser['latitude'] : null,
            'longitude' => !empty($providerUser['longitude']) ? (float)$providerUser['longitude'] : null,
            'location_accuracy' => !empty($providerUser['location_accuracy']) ? (float)$providerUser['location_accuracy'] : null,
            'location_updated_at' => $providerUser['location_updated_at'] ?? null,
            'is_available' => (int)($providerUser['is_available'] ?? 1),
        ];

        // Maintain compatibility with existing views expecting $listing
        if (!$listing) {
            $listing = [
                'id' => $providerListings[0]['id'] ?? 0,
                'user_id' => $userId,
                'title' => $fullName . ' - ' . $provider['service_category'],
                'provider_name' => $fullName,
                'phone' => $provider['phone'],
                'whatsapp' => $provider['whatsapp'],
                'plan_name' => $planName,
                'provider_status' => $provider['status'],
                'rating' => $avgRating,
                'service_category' => $provider['service_category'],
                'province' => $provider['province'],
                'district' => $provider['district'],
                'profile_image' => $provider['profile_image'],
            ];
        }

        $images = !empty($listing['id']) ? Listing::images($pdo, (int)$listing['id']) : [];
        $viewCount = !empty($listing['id']) ? Listing::getViewCount($pdo, (int)$listing['id']) : 0;
        $likeCount = !empty($listing['id']) ? Listing::getLikeCount($pdo, (int)$listing['id']) : 0;

        // Record view if valid listing viewed
        if (!empty($listing['id'])) {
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

        return compact('listing', 'provider', 'images', 'providerListings', 'viewCount', 'likeCount');
    }

    public function update($pdo) {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = currentUser();
            $userAccountType = $user['account_type'] ?? 'agent';
            $dashRoute = ($userAccountType === 'agent') ? '?route=agent-dashboard' : '?route=provider-dashboard';

            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token invalid. Please try again.');
                header("Location: {$dashRoute}&view=recent-listings");
                exit;
            }

            $userId = (int)$user['id'];
            $listingId = (int)($_POST['listing_id'] ?? 0);

            if ($listingId <= 0) {
                flash('error', 'Invalid listing ID.');
                header("Location: {$dashRoute}&view=recent-listings");
                exit;
            }

            // Verify listing ownership
            $existing = Listing::find($pdo, $listingId);
            if (!$existing || (int)$existing['user_id'] !== $userId) {
                flash('error', 'You are not authorized to edit this listing.');
                header("Location: {$dashRoute}&view=recent-listings");
                exit;
            }

            $newCategoryId = (int)($_POST['category_id'] ?? $existing['category_id']);

            // Role and category enforcement on update
            if ($userAccountType === 'agent') {
                if ($newCategoryId !== 1) {
                    flash('error', 'Agents are only permitted to publish Real Estate property listings.');
                    header("Location: {$dashRoute}&view=recent-listings");
                    exit;
                }
                $updateData = [
                    'title'           => sanitize($_POST['title'] ?? ''),
                    'category_id'     => 1,
                    'price'           => (float)($_POST['price'] ?? 0),
                    'description'     => sanitize($_POST['description'] ?? ''),
                    'province'        => sanitize($_POST['province'] ?? $existing['province']),
                    'district'        => sanitize($_POST['district'] ?? $existing['district']),
                    'sector'          => sanitize($_POST['sector'] ?? ''),
                    'cell'            => sanitize($_POST['cell'] ?? ''),
                    'listing_purpose' => !empty($_POST['listing_purpose']) ? sanitize($_POST['listing_purpose']) : $existing['listing_purpose'],
                    'property_type'   => !empty($_POST['property_type']) ? sanitize($_POST['property_type']) : $existing['property_type'],
                    'bedrooms'        => (isset($_POST['bedrooms']) && $_POST['bedrooms'] !== '') ? (int)$_POST['bedrooms'] : null,
                    'bathrooms'       => (isset($_POST['bathrooms']) && $_POST['bathrooms'] !== '') ? (int)$_POST['bathrooms'] : null,
                    'property_size'   => (isset($_POST['property_size']) && $_POST['property_size'] !== '') ? (float)$_POST['property_size'] : null,
                    'furnished'       => (array_key_exists('furnished', $_POST) && $_POST['furnished'] !== '') ? (int)$_POST['furnished'] : null,
                ];
            } else {
                if ($newCategoryId === 1) {
                    flash('error', 'Service providers cannot convert listings to Real Estate properties.');
                    header("Location: {$dashRoute}&view=recent-listings");
                    exit;
                }
                $updateData = [
                    'title'           => sanitize($_POST['title'] ?? ''),
                    'category_id'     => $newCategoryId,
                    'price'           => (float)($_POST['price'] ?? 0),
                    'description'     => sanitize($_POST['description'] ?? ''),
                    'province'        => sanitize($_POST['province'] ?? $existing['province']),
                    'district'        => sanitize($_POST['district'] ?? $existing['district']),
                    'sector'          => sanitize($_POST['sector'] ?? ''),
                    'cell'            => sanitize($_POST['cell'] ?? ''),
                    'listing_purpose' => null,
                    'property_type'   => null,
                    'bedrooms'        => null,
                    'bathrooms'       => null,
                    'property_size'   => null,
                    'furnished'       => null,
                ];
            }

            // Handle optional new photographs
            $fileInput = $_FILES['images'] ?? null;
            if ($fileInput && (is_array($fileInput['error']) ? !empty(array_filter($fileInput['error'], fn($e) => $e === UPLOAD_ERR_OK)) : ($fileInput['error'] === UPLOAD_ERR_OK))) {
                $uploadResult = handleMultipleUploads($fileInput, 'public/uploads', 1, 5);
                if ($uploadResult['success'] && !empty($uploadResult['paths'])) {
                    $stmtImg = $pdo->prepare('INSERT INTO listing_images (listing_id, image_path) VALUES (?, ?)');
                    foreach ($uploadResult['paths'] as $path) {
                        $stmtImg->execute([$listingId, $path]);
                    }
                }
            }

            Listing::update($pdo, $listingId, $userId, $updateData);
            flash('success', 'Listing updated successfully!');
            header("Location: {$dashRoute}&view=recent-listings");
            exit;
        }
    }
}