<?php

function formatPrice($amount) {
    return 'RWF ' . number_format((float) $amount, 0, '.', ',');
}

function activeRoute($route) {
    return ($_GET['route'] ?? 'home') === $route ? 'active' : '';
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return true;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function listingCoverUrl($item) {
    // First priority: local uploaded image (highest quality available)
    if (!empty($item['image_path'])) {
        return $item['image_path'];
    }
    if (!empty($item['image_url'])) {
        return $item['image_url'];
    }

    // Second priority: Unsplash fallback based on category for consistency
    $category = strtolower($item['category_name'] ?? '');
    if (strpos($category, 'real') !== false) {
        return 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=900&q=80';
    }
    if (strpos($category, 'tech') !== false || strpos($category, 'repair') !== false || strpos($category, 'plumb') !== false) {
        return 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80';
    }

    // Third priority: Generic Unsplash image as final fallback
    return 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80';
}

function renderCategoryIcon($name) {
    $icons = [
        'home' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5L12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-5H9v5H4a1 1 0 0 1-1-1v-8.5z"/></svg>',
        'tv' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="M9 18h6"/></svg>',
        'droplet' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3c3 4 6 7 6 10a6 6 0 1 1-12 0c0-3 3-6 6-10z"/></svg>',
        'bolt' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>',
        'sparkles' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l1.7 4.3L18 9l-4.3 1.7L12 15l-1.7-4.3L6 9l4.3-1.7L12 3z"/><path d="M19 14l.9 2.1L22 17l-2.1.9L19 20l-.9-2.1L16 17l2.1-.9L19 14z"/></svg>',
        'grid' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>',
    ];

    return $icons[$name] ?? $icons['grid'];
}

/**
 * Normalizes phone numbers to WhatsApp international format.
 * - For Rwanda (+250):
 *   078XXXXXXX -> 25078XXXXXXX
 *   +25078XXXXXXX -> 25078XXXXXXX
 *   25078XXXXXXX -> 25078XXXXXXX
 *   78XXXXXXX -> 25078XXXXXXX
 * - For other international numbers:
 *   +1XXXXXXXXXX -> 1XXXXXXXXXX
 * Returns numeric string without leading zeros or +, or null if invalid.
 */
function normalizeWhatsAppNumber($raw) {
    if (empty($raw)) {
        return null;
    }
    $cleaned = trim((string)$raw);
    $digits = preg_replace('/[^0-9]/', '', $cleaned);
    if (empty($digits)) {
        return null;
    }
    if (strpos($digits, '00') === 0) {
        $digits = substr($digits, 2);
    }
    if (strpos($digits, '250') === 0 && strlen($digits) >= 11 && strlen($digits) <= 12) {
        return $digits;
    }
    if (strpos($digits, '0') === 0 && strlen($digits) >= 8 && strlen($digits) <= 10) {
        return '250' . substr($digits, 1);
    }
    if (strpos($digits, '7') === 0 && strlen($digits) >= 8 && strlen($digits) <= 9) {
        return '250' . $digits;
    }
    if (strlen($digits) >= 8 && strlen($digits) <= 15 && strpos($digits, '0') !== 0) {
        return $digits;
    }
    return null;
}

/**
 * Builds a verified, safe WhatsApp conversation URL.
 */
function buildWhatsAppUrl($rawPhone, $text = '') {
    $normalized = normalizeWhatsAppNumber($rawPhone);
    if (!$normalized) {
        return null;
    }
    $url = 'https://wa.me/' . $normalized;
    if ($text !== '') {
        $url .= '?text=' . urlencode($text);
    }
    return $url;
}


function renderListingCardHtml($item, $pdo = null) {
    $planRaw = trim($item['plan_name'] ?? '');
    $planLower = strtolower($planRaw);
    $isAgent = stripos($item['category_name'] ?? '', 'Real Estate') !== false || stripos($item['category_name'] ?? '', 'Property') !== false;
    
    $badgeClass = 'um-badge--standard';
    $badgeText = 'Free';
    if (strpos($planLower, 'super') !== false) {
      $badgeClass = 'um-badge--super';
      $badgeText = 'Super VIP';
    } elseif (strpos($planLower, 'premium') !== false) {
      $badgeClass = 'um-badge--premium';
      $badgeText = 'Premium';
    } elseif (!empty($planRaw) && $planLower !== 'free') {
      $badgeClass = 'um-badge--standard';
      $badgeText = $planRaw;
    }

    $detailUrl = '?route=listing&id=' . (int)$item['id'];
    $fullLocation = trim(($item['province'] ?? 'Rwanda') . ' / ' . ($item['district'] ?? 'Nationwide'));
    $cardViews = ($pdo && class_exists('Listing')) ? (int)Listing::getViewCount($pdo, (int)$item['id']) : (int)($item['views'] ?? 0);
    $cardLikes = ($pdo && class_exists('Listing')) ? (int)Listing::getLikeCount($pdo, (int)$item['id']) : (int)($item['likes'] ?? 0);
    $planTier = strpos($planLower, 'super') !== false ? 'super-premium' : (strpos($planLower, 'premium') !== false ? 'premium' : 'standard');
    $coverUrl = listingCoverUrl($item);
    $formattedPrice = formatPrice($item['price'] ?? 0);

    ob_start();
    ?>
    <article class="um-listing-card" 
             data-id="<?= (int)$item['id'] ?>"
             data-listing-kind="<?= $isAgent ? 'agent' : 'service' ?>" 
             data-plan-tier="<?= $planTier ?>"
             data-province="<?= e($item['province'] ?? '') ?>"
             data-district="<?= e($item['district'] ?? '') ?>"
             data-category="<?= strtolower(e($item['category_name'] ?? '')) ?>"
             data-service-category="<?= strtolower(e($item['service_category'] ?? '')) ?>"
             data-property-type="<?= strtolower(e($item['property_type'] ?? '')) ?>"
             data-listing-purpose="<?= strtolower(e($item['listing_purpose'] ?? '')) ?>"
             data-title="<?= strtolower(e($item['title'] ?? '')) ?>"
             data-description="<?= strtolower(e($item['description'] ?? '')) ?>">
      
      <!-- Media Cover (Clicking opens listing-detail page) -->
      <a href="<?= $detailUrl ?>" class="um-listing-card__media" aria-label="<?= e($item['title'] ?? 'Listing') ?>">
        <img src="<?= e($coverUrl) ?>" alt="<?= e($item['title'] ?? 'Marketplace listing') ?>" loading="lazy" />

        <!-- Plan & Status Badges -->
        <div class="um-listing-card__badges">
          <span class="um-badge <?= $badgeClass ?>">
            <?php if (strpos($planLower, 'super') !== false || strpos($planLower, 'premium') !== false): ?>
              <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <?php endif; ?>
            <?= e($badgeText) ?>
          </span>
          <?php if (!empty($item['category_name'])): ?>
            <span class="um-badge um-badge--category"><?= e($item['category_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($item['distance'])): ?>
            <span class="um-badge um-badge--verified badge-near-you"><?= e($item['distance']) ?></span>
          <?php endif; ?>
        </div>
      </a>

      <!-- Top Action Overlay (Like & Share) -->
      <div class="um-listing-card__top-actions">
        <button type="button" class="um-icon-btn um-like-btn" data-id="<?= (int)$item['id'] ?>" title="Save to favorites" aria-label="Like listing">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          <span class="like-count-value ms-1" style="font-size: 0.76rem; font-weight: 600;"><?= $cardLikes ?></span>
        </button>
        <button type="button" class="um-icon-btn um-share-btn" data-url="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>" data-title="<?= e($item['title'] ?? 'Listing') ?>" title="Share listing" aria-label="Share listing">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
        </button>
      </div>

      <!-- Body -->
      <div class="um-listing-card__body">
        <!-- Price Row -->
        <div class="um-listing-card__price-row">
          <div class="um-listing-card__price">
            <?= $formattedPrice ?>
            <?php if (!empty($item['listing_purpose']) && strtolower($item['listing_purpose']) === 'rent'): ?>
              <small>/ mo</small>
            <?php endif; ?>
          </div>
          <?php if (!empty($item['rating'])): ?>
            <div class="small fw-semibold text-warning d-flex align-items-center gap-1">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <?= e($item['rating']) ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Title (Opens listing-detail page) -->
        <h3 class="um-listing-card__title">
          <a href="<?= $detailUrl ?>"><?= e($item['title'] ?? 'Verified Listing') ?></a>
        </h3>

        <!-- Location -->
        <div class="um-listing-card__location">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
          <span><?= e($fullLocation) ?></span>
        </div>

        <!-- Property details (if bedrooms/bathrooms available) -->
        <?php if (!empty($item['bedrooms']) || !empty($item['bathrooms']) || !empty($item['listing_purpose'])): ?>
          <div class="um-listing-card__details">
            <?php if (!empty($item['bedrooms'])): ?>
              <div class="um-listing-card__detail-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>
                <span><?= (int)$item['bedrooms'] ?> Beds</span>
              </div>
            <?php endif; ?>
            <?php if (!empty($item['bathrooms'])): ?>
              <div class="um-listing-card__detail-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1z"/><path d="M6 12V5a2 2 0 0 1 2-2h3v9"/></svg>
                <span><?= (int)$item['bathrooms'] ?> Baths</span>
              </div>
            <?php endif; ?>
            <?php if (!empty($item['listing_purpose'])): ?>
              <div class="um-listing-card__detail-item">
                <span>For <?= e($item['listing_purpose']) ?></span>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <!-- Card Footer: Provider info, View Count & Like Count & Details link -->
        <div class="um-listing-card__footer d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
          <div class="d-flex align-items-center gap-1 text-muted" style="font-size: 0.8rem;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span class="text-truncate" style="max-width: 105px;"><?= e($item['provider_name'] ?? 'Verified Provider') ?></span>
          </div>

          <div class="d-flex align-items-center gap-2" style="font-size: 0.8rem;">
            <span class="text-muted d-flex align-items-center gap-1" title="<?= $cardViews ?> views">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              <span><?= $cardViews ?></span>
            </span>
            <span class="text-muted d-flex align-items-center gap-1" title="<?= $cardLikes ?> likes">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              <span class="like-count-value"><?= $cardLikes ?></span>
            </span>

            <a href="<?= $detailUrl ?>" class="um-listing-card__detail-link fw-semibold d-inline-flex align-items-center gap-1">
              <span>Details</span>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </div>
      </div>
    </article>
    <?php
    return ob_get_clean();
}