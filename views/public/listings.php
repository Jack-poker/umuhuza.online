<?php include __DIR__ . '/../layouts/header.php'; ?>
<section class="container py-5 mb-5 pb-5">
  <div class="d-flex flex-column flex-lg-row gap-4">
    <aside class="col-lg-3">
      <div class="panel p-4 sticky-top" style="top:90px;">
        <h4 class="fw-bold mb-3" data-i18n="listings_filter_title">Filter marketplace</h4>
        <form class="row g-3" method="GET" action="?route=listings">
          <input type="hidden" name="route" value="listings" />
          <input type="hidden" name="auto_location" value="" />
          <div class="col-12"><input class="form-control" type="text" name="keyword" data-i18n-placeholder="listings_keyword_placeholder" placeholder="Keyword" value="<?= e($_GET['keyword'] ?? '') ?>" /></div>
          <div class="col-12"><input class="form-control" type="text" name="category" data-i18n-placeholder="listings_category_placeholder" placeholder="Category" value="<?= e($_GET['category'] ?? '') ?>" /></div>
          <div class="col-12"><input class="form-control" type="text" name="location" data-i18n-placeholder="listings_location_placeholder" placeholder="Province / District" value="<?= e($_GET['location'] ?? '') ?>" /></div>
          <div class="col-12"><input class="form-control" type="text" name="price" data-i18n-placeholder="listings_price_placeholder" placeholder="Max price" value="<?= e($_GET['budget'] ?? '') ?>" /></div>
          <div class="col-12"><button class="btn btn-primary w-100" type="submit" data-i18n="listings_filter_submit">Apply filters</button></div>
        </form>
        <div class="mt-4 small text-muted-custom" data-i18n="listings_sort_notice">Premium listings appear first, followed by verified providers and newest posts.</div>
      </div>
    </aside>
    <div class="flex-fill">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3 mb-3">
        <div>
          <h2 class="section-title mb-1" data-i18n="listings_page_title">Marketplace listings</h2>
          <p class="text-muted-custom mb-0" data-i18n="listings_page_intro">Real properties, professional services, and verified providers.</p>
        </div>
        <span class="badge badge-super" data-i18n="listings_sorted_by_priority">Sorted by priority</span>
      </div>

      <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php foreach (($listings ?? []) as $item):
            $viewCount = $pdo ? Listing::getViewCount($pdo, (int)$item['id']) : 0;
            $likeCount = $pdo ? Listing::getLikeCount($pdo, (int)$item['id']) : 0;
            $waMsg = 'Hello, I found your listing on UMUHUZA.ONLINE: ' . ($item['title'] ?? '') . ' (Ref: #' . (int)$item['id'] . '). Is it still available?';
            $waContactUrl = buildWhatsAppUrl($item['whatsapp'] ?: ($item['phone'] ?? ''), $waMsg);
            $shareText = 'Check out this listing on UMUHUZA.ONLINE: ' . ($item['title'] ?? '') . ' - ' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/index.php?route=listing&id=' . (int)$item['id'];
        ?>
          <article class="col">
            <div class="listing-card card-hover h-100 d-flex flex-column text-dark" data-listing-kind="<?= stripos($item['category_name'] ?? '', 'Real Estate') !== false || stripos($item['category_name'] ?? '', 'Property') !== false ? 'agent' : 'service' ?>">
              <a href="?route=listing&id=<?= (int)$item['id'] ?>" class="d-block overflow-hidden text-decoration-none">
                <img class="listing-visual" src="<?= e(listingCoverUrl($item)) ?>" alt="<?= e($item['title']) ?>" loading="lazy" />
              </a>
              <div class="listing-content p-3 d-flex flex-column flex-fill">
                <div class="d-flex flex-wrap gap-2 mb-2">
                  <span class="badge badge-super"><?= e($item['plan_name'] ?? 'Free') ?></span>
                  <span class="badge badge-premium"><?= e($item['category_name'] ?? 'General') ?></span>
                  <span class="badge badge-verified" data-i18n="listing_verified">Verified</span>
                </div>
                <h5 class="fw-bold mb-2">
                  <a href="?route=listing&id=<?= (int)$item['id'] ?>" class="text-dark text-decoration-none"><?= e($item['title']) ?></a>
                </h5>
                <p class="text-muted-custom small mb-3"><?= !empty($item['description']) ? e($item['description']) : '<span data-i18n="listing_no_description">No description available yet.</span>' ?></p>
                <div class="fw-bold text-primary mb-2"><?= formatPrice($item['price']) ?></div>
                <div class="small text-muted-custom d-flex align-items-center gap-2 mb-2">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                  <?= e($item['province']) ?> / <?= e($item['district']) ?>
                </div>
                <div class="small text-muted-custom mb-2"><strong><?= $item['listing_purpose'] ?: '' ?></strong> <?= $item['property_type'] ?: '' ?></div>
                <?php if (!is_null($item['bedrooms']) || !is_null($item['bathrooms'])): ?>
                <div class="small text-muted-custom mb-2">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l9 8-1 9-8 1 9-8z"/><path d="M12 3l9 8-1 9-8 1 9-8z"/><path d="M12 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                  <?= $item['bedrooms'] !== null ? ($item['bedrooms'] > 0 ? $item['bedrooms'] . ' bd' : '') : '' ?> <?= $item['bathrooms'] !== null ? ($item['bathrooms'] > 0 ? $item['bathrooms'] . ' ba' : '') : '' ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($item['rating'])): ?>
                  <div class="small text-warning d-flex align-items-center gap-1 mb-2">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span><?= e($item['rating']) ?> <span data-i18n="listing_rating_label">rating</span></span>
                  </div>
                <?php endif; ?>
                <div class="d-flex flex-wrap gap-2 mt-auto mb-3 small text-muted-custom">
                  <span class="d-flex align-items-center gap-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></path></svg><span data-i18n="listing_views_label">Views:</span> <?= (int)$viewCount ?></span>
                  <span class="d-flex align-items-center gap-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg><span data-i18n="listing_likes_label">Likes:</span> <?= (int)$likeCount ?></span>
                </div>
                <div class="listing-actions d-flex flex-wrap gap-2 pt-2 border-top">
                  <?php if (!empty($item['phone'])): ?>
                    <a class="btn btn-call btn-sm" href="tel:<?= e($item['phone']) ?>">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                      <span data-i18n="listing_call">Call</span>
                    </a>
                  <?php endif; ?>
                  <?php if ($waContactUrl): ?>
                    <a class="btn btn-whatsapp btn-sm" href="<?= e($waContactUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with provider on WhatsApp" data-i18n-aria-label="listing_aria_chat_whatsapp">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                      <span data-i18n="whatsapp">WhatsApp</span>
                    </a>
                  <?php else: ?>
                    <span class="btn btn-whatsapp btn-sm disabled" style="opacity: 0.55; cursor: not-allowed;" title="WhatsApp not available" data-i18n-title="listing_whatsapp_unavailable" aria-disabled="true">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                      <span data-i18n="whatsapp">WhatsApp</span>
                    </span>
                  <?php endif; ?>
                  <a class="btn btn-outline-primary btn-sm" href="?route=listing&id=<?= (int)$item['id'] ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span data-i18n="listing_details">Details</span>
                  </a>
                  <a class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener noreferrer" href="https://api.whatsapp.com/send?text=<?= urlencode($shareText) ?>" aria-label="Share listing via WhatsApp" data-i18n-aria-label="listing_aria_share_whatsapp">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                    <span data-i18n="listing_share">Share</span>
                  </a>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
