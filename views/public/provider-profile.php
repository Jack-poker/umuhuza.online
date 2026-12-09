<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php
$pData = $provider ?? $listing ?? [];
$pName = $pData['full_name'] ?? $pData['provider_name'] ?? 'Verified Provider';
$pCategory = $pData['service_category'] ?? 'General Services';
$pPhone = $pData['phone'] ?? '';
$pWhatsapp = $pData['whatsapp'] ?? $pPhone;
$pPlan = $pData['plan_name'] ?? 'Free';
$pRating = !empty($pData['rating']) ? $pData['rating'] : null;
$pLocation = trim(($pData['district'] ?? '') . ', ' . ($pData['province'] ?? 'Rwanda'), ', ');
if (empty($pLocation)) $pLocation = 'Rwanda';
$initials = strtoupper(substr($pName, 0, 2));
$hasGps = !empty($pData['latitude']) && !empty($pData['longitude']);
$isAvailable = !empty($pData['is_available']);
?>
<section class="container py-4">
  <!-- Breadcrumb navigation -->
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="?route=home" class="text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="?route=listings" class="text-decoration-none">Marketplace</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($pName) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <!-- Provider Info Sidebar -->
    <aside class="col-lg-4">
      <div class="panel p-4 border rounded-4 bg-white shadow-sm">
        <div class="d-flex align-items-center gap-3 mb-3">
          <?php if (!empty($pData['profile_image'])): ?>
            <img src="<?= e($pData['profile_image']) ?>" alt="<?= e($pName) ?>" class="rounded-circle border" style="width:72px;height:72px;object-fit:cover;" />
          <?php else: ?>
            <div class="rounded-circle text-white d-grid place-items-center fw-bold" style="width:72px;height:72px;font-size:1.3rem;background:linear-gradient(135deg,var(--um-orange, #f97316),#ea580c);"><?= e($initials) ?></div>
          <?php endif; ?>
          <div>
            <h2 class="fw-bold fs-4 mb-1"><?= e($pName) ?></h2>
            <div class="d-flex flex-wrap gap-1 align-items-center">
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small"><?= e(ucwords(str_replace('_', ' ', $pCategory))) ?></span>
              <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">Verified Pro</span>
            </div>
          </div>
        </div>

        <hr class="my-3" />

        <div class="mb-3 space-y-2" style="font-size:0.9rem;">
          <div class="d-flex align-items-center gap-2 mb-2 text-muted">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-secondary" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span><strong>Operating Zone:</strong> <?= e($pLocation) ?></span>
          </div>

          <?php if (!empty($pRating)): ?>
          <div class="d-flex align-items-center gap-2 mb-2 text-muted">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" class="text-warning" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span><strong>Rating:</strong> <?= e($pRating) ?> / 5.0</span>
          </div>
          <?php endif; ?>

          <div class="d-flex align-items-center gap-2 mb-2 text-muted">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-secondary" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><strong>Member Tier:</strong> <?= e(strtoupper($pPlan)) ?></span>
          </div>

          <div class="d-flex align-items-center gap-2 mb-2">
            <?php if ($isAvailable): ?>
              <span class="badge bg-success text-white">● Available for Work</span>
            <?php else: ?>
              <span class="badge bg-secondary text-white">⏸ Busy / Offline</span>
            <?php endif; ?>
            <?php if ($hasGps): ?>
              <span class="badge bg-primary text-white" title="Device coordinates verified">GPS Active</span>
            <?php endif; ?>
          </div>
        </div>

        <hr class="my-3" />

        <div class="d-grid gap-2">
          <?php if (!empty($pPhone)): ?>
            <a class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2 py-2" href="tel:<?= e($pPhone) ?>">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span>Call <?= e($pPhone) ?></span>
            </a>
          <?php endif; ?>

          <?php 
          $waMsg = 'Hello ' . $pName . ', I found your profile on UMUHUZA.ONLINE and would like to inquire about your services.';
          $waProviderUrl = buildWhatsAppUrl($pWhatsapp ?: $pPhone, $waMsg); 
          ?>
          <?php if ($waProviderUrl): ?>
            <a class="btn btn-success d-inline-flex align-items-center justify-content-center gap-2 py-2" target="_blank" rel="noopener noreferrer" href="<?= e($waProviderUrl) ?>">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
              <span>WhatsApp Provider</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </aside>

    <!-- Provider Listings Grid -->
    <main class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="fw-bold fs-4 mb-0">Listings by <?= e($pName) ?></h3>
          <p class="text-muted small mb-0">Official inventory and published services from this verified provider.</p>
        </div>
        <span class="badge bg-secondary-subtle text-dark border px-3 py-2 rounded-pill"><?= count($providerListings ?? []) ?> published</span>
      </div>

      <?php if (!empty($providerListings)): ?>
        <div class="row g-3">
          <?php foreach ($providerListings as $item): 
            $detailUrl = '?route=listing&id=' . (int)$item['id'];
          ?>
            <article class="col-md-6">
              <a href="<?= $detailUrl ?>" class="panel border rounded-4 p-3 h-100 d-flex flex-column text-decoration-none text-dark bg-white shadow-sm hover-shadow transition">
                <img class="rounded-3 w-100 mb-3" style="height:180px;object-fit:cover;" src="<?= e(listingCoverUrl($item)) ?>" alt="<?= e($item['title'] ?? 'Listing') ?>" loading="lazy" />
                <div class="d-flex gap-2 mb-2">
                  <span class="badge bg-secondary-subtle text-dark"><?= e($item['plan_name'] ?? 'Free') ?></span>
                  <span class="badge bg-primary-subtle text-primary"><?= e($item['category_name'] ?? 'General') ?></span>
                </div>
                <h5 class="fw-bold mb-1 fs-6"><?= e($item['title']) ?></h5>
                <p class="small text-muted mb-2 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= e($item['description']) ?></p>
                <div class="fw-bold text-primary mb-1"><?= formatPrice($item['price']) ?></div>
                <div class="small text-muted d-flex align-items-center gap-1 mt-auto pt-2 border-top">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                  <span><?= e($item['province'] ?? 'Rwanda') ?> / <?= e($item['district'] ?? '') ?></span>
                </div>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="panel border rounded-4 p-5 text-center bg-white shadow-sm">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-muted mb-3" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
          <h4 class="fw-bold fs-5 mb-1">No Active Listings Published Yet</h4>
          <p class="text-muted small mb-3">This provider has not published property or service listings yet. You can contact them directly using the Call or WhatsApp buttons.</p>
          <?php if (!empty($pPhone)): ?>
            <a href="tel:<?= e($pPhone) ?>" class="btn btn-primary btn-sm">Direct Phone Inquiry</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</section>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
