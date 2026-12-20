<?php include __DIR__ . '/../layouts/header.php'; ?>
<section class="container py-5">
  <div class="row g-4">
    <article class="col-lg-8 panel p-4">
      <?php
        $coverUrl = listingCoverUrl($listing ?? []);
        $galleryImages = [];
        $allImageUrls = [];
        if (!empty($images)) {
            foreach ($images as $img) {
                $url = !empty($img['image_path']) ? $img['image_path'] : '';
                if ($url && file_exists(__DIR__ . '/../../' . $url)) {
                    $allImageUrls[] = $url;
                }
            }
        }
        if (empty($allImageUrls)) {
            $allImageUrls[] = $coverUrl;
        }
        $primaryImage = $allImageUrls[0] ?? $coverUrl;
      ?>
      <!-- Professional Image Gallery -->
      <div class="property-gallery position-relative mb-3">
        <div class="main-image-wrapper text-center border rounded-3 overflow-hidden" style="aspect-ratio: 4/3; background:#f8fafc;">
          <img class="listing-visual main-image" src="<?= e($primaryImage) ?>" alt="<?= e(($listing['title'] ?? 'Listing')) ?>" id="mainPropertyImage" style="width:100%; height:100%; object-fit:contain;" />
        </div>
        <div class="gallery-nav mt-2 d-flex justify-content-between">
          <button class="btn btn-outline-secondary btn-sm gallery-btn gallery-prev" aria-label="Previous image" disabled>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <span class="gallery-counter small text-muted-custom" id="galleryCounter">1 / <?= count($allImageUrls) ?></span>
          <button class="btn btn-outline-secondary btn-sm gallery-btn gallery-next" aria-label="Next image" <?= count($allImageUrls) <= 1 ? 'disabled' : '' ?>>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
        <?php if (count($allImageUrls) > 1): ?>
          <div class="thumbnail-gallery d-flex flex-wrap gap-2 mt-3 overflow-auto" style="max-height: 120px;">
            <?php foreach ($allImageUrls as $idx => $imgUrl): ?>
              <img class="gallery-thumb<?= $idx === 0 ? ' selected' : '' ?>" src="<?= e($imgUrl) ?>" alt="<?= e(($listing['title'] ?? 'Listing')) ?> photo <?= $idx + 1 ?>" data-index="<?= $idx ?>" aria-label="Image <?= $idx + 1 ?>" style="width:70px; height:56px; object-fit:cover; cursor:pointer; border:2px solid<?= $idx === 0 ? ' var(--primary)' : ' transparent' ?>; border-radius:6px; opacity:<?= $idx === 0 ? '1' : '0.7' ?>;" />
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <!-- Lightbox -->
        <div id="lightbox" class="lightbox" style="display:none;">
          <div class="lightbox-content">
            <button class="lightbox-close" aria-label="Close lightbox">&times;</button>
            <button class="lightbox-prev lightbox-nav" aria-label="Previous image">&lt;</button>
            <img class="lightbox-image" src="" alt="" id="lightboxImage" style="width:100%; height:auto; object-fit:contain;" />
            <button class="lightbox-next lightbox-nav" aria-label="Next image">&gt;</button>
          </div>
        </div>
        <!-- Fallback message -->
        <?php if (empty($allImageUrls) || strpos($primaryImage, 'images.unsplash.com') !== false): ?>
          <div class="gallery-message text-muted-custom small mt-2">
            <?php if (strpos($primaryImage, 'images.unsplash.com') !== false): ?>
              * This property image is a representative stock photo.
            <?php else: ?>
              No image available for this listing.
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Listing Metadata Badges -->
      <div class="d-flex flex-wrap gap-2 mt-3 mb-2">
        <span class="badge badge-verified">Views: <span id="viewCount"><?= (int)$viewCount ?></span></span>
        <span class="badge badge-premium">Likes: <span id="likeCount"><?= (int)$likeCount ?></span></span>
        <span class="badge badge-super"><?= e(($listing['plan_name'] ?? 'Free')) ?></span>
        <span class="badge badge-verified">Status: <?= ucfirst(e(($listing['status'] ?? 'active'))) ?></span>
        <span class="badge badge-premium"><?= e(($listing['category_name'] ?? 'General')) ?></span>
        <?php if (!empty($listing['created_at'])): ?>
        <span class="badge text-muted-custom small">Posted: <?= e(date('M j, Y', strtotime($listing['created_at']))) ?></span>
        <?php endif; ?>
      </div>

      <!-- Prominent Contact Actions with Clean SVGs -->
      <div class="d-flex flex-wrap align-items-center gap-2 mt-3" id="likeButtonContainer">
        <?php if (!empty($listing['phone'])): ?>
        <a class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold px-3 py-2 shadow-sm" href="tel:<?= e($listing['phone']) ?>" aria-label="Call owner">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>Call <?= e($listing['phone']) ?></span>
        </a>
        <?php endif; ?>
        <?php
          $waTitle = $listing['title'] ?? 'this listing';
          $waPageUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/index.php?route=listing&id=' . (int)($listing['id'] ?? 0);
          $waMsg = 'Hello, I found your listing on UMUHUZARWANDA.ONLINE and would like to know more about ' . $waTitle . '. Could you please provide more information? Listing URL: ' . $waPageUrl;
          $waNumber = normalizeWhatsAppNumber($listing['whatsapp'] ?: ($listing['phone'] ?? ''));
          $waContactUrl = buildWhatsAppUrl($listing['whatsapp'] ?: ($listing['phone'] ?? ''), $waMsg);
        ?>
        <?php if ($waContactUrl): ?>
        <a class="btn btn-success d-inline-flex align-items-center gap-2 fw-semibold px-3 py-2 shadow-sm text-white" target="_blank" rel="noopener noreferrer" href="<?= e($waContactUrl) ?>" aria-label="WhatsApp owner" style="background-color: #22c55e; border-color: #22c55e;">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          <span>Chat on WhatsApp</span>
        </a>
        <?php else: ?>
        <button class="btn btn-secondary d-inline-flex align-items-center gap-2 fw-semibold px-3 py-2 text-white" disabled style="opacity: 0.6; cursor: not-allowed;" title="WhatsApp not available" aria-disabled="true">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          <span>WhatsApp Unavailable</span>
        </button>
        <?php endif; ?>
        <button class="btn-like btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 py-2 px-3" data-listing-id="<?= (int)($listing['id'] ?? 0) ?>" aria-label="Like this listing">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
          <span>Like</span>
        </button>
        <div class="dropdown d-inline-block">
          <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Share listing">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="5" cy="5" r="3"/><circle cx="18" cy="19" r="3"/><circle cx="5" cy="19" r="3"/></svg>
            Share
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="shareTo('facebook'); return false;">Facebook</a></li>
            <li><a class="dropdown-item" href="#" onclick="shareTo('twitter'); return false;">Twitter</a></li>
            <li><a class="dropdown-item" href="#" onclick="shareTo('whatsapp'); return false;">WhatsApp</a></li>
            <li><a class="dropdown-item" href="#" onclick="shareTo('copy'); return false;">Copy link</a></li>
          </ul>
        </div>
      </div>

      <h1 class="fw-bold mb-2"><?= e(($listing['title'] ?? 'Listing not found')) ?></h1>
      <p class="text-muted-custom"><?= e(($listing['description'] ?? '')) ?></p>
      <p class="mb-1"><strong>Location:</strong> <?= e(($listing['province'] ?? '')) ?> / <?= e(($listing['district'] ?? '')) ?> / <?= e(($listing['sector'] ?? '')) ?> / <?= e(($listing['cell'] ?? '')) ?></p>
      <p class="mb-1"><strong>Category:</strong> <?= e(($listing['category_name'] ?? '')) ?></p>
      <p class="mb-1"><strong>Purpose:</strong> <?= e(($listing['listing_purpose'] ?? '')) ?></p>
      <p class="mb-1"><strong>Property Type:</strong> <?= e(($listing['property_type'] ?? '')) ?></p>
      <p class="mb-1"><strong>Bedrooms:</strong> <?= $listing['bedrooms'] !== null ? (int)$listing['bedrooms'] . ' bd' : '' ?></p>
      <p class="mb-1"><strong>Bathrooms:</strong> <?= $listing['bathrooms'] !== null ? (int)$listing['bathrooms'] . ' ba' : '' ?></p>
      <p class="mb-1"><strong>Property Size:</strong> <?= $listing['property_size'] !== null ? number_format((float)$listing['property_size'], 1) . ' m²' : '' ?></p>
      <p class="mb-1"><strong>Furnished:</strong> <?= ($listing['furnished'] ?? null) === 1 ? 'Yes' : (($listing['furnished'] ?? null) === 0 ? 'No' : '') ?></p>
      <p class="fw-bold text-primary fs-5 mb-3"><?= formatPrice(($listing['price'] ?? 0)) ?></p>

      <script>(function(){
        var galleryImages = <?= json_encode($allImageUrls) ?>;
        var currentIdx = 0;
        var mainImg = document.getElementById('mainPropertyImage');
        var counter = document.getElementById('galleryCounter');
        var prevBtn = document.querySelector('.gallery-prev');
        var nextBtn = document.querySelector('.gallery-next');
        var thumbnails = document.querySelectorAll('.gallery-thumb');
        var lightbox = document.getElementById('lightbox');
        var lightboxImg = document.getElementById('lightboxImage');
        var lightboxClose = document.querySelector('.lightbox-close');
        var lightboxPrev = document.querySelector('.lightbox-prev');
        var lightboxNext = document.querySelector('.lightbox-next');

        function updateGallery() {
          if (!mainImg) return;
          mainImg.src = galleryImages[currentIdx];
          counter.textContent = (currentIdx + 1) + ' / ' + galleryImages.length;
          prevBtn.disabled = currentIdx === 0;
          nextBtn.disabled = currentIdx === galleryImages.length - 1;
          thumbnails.forEach(function(thumb, idx) {
            if (idx === currentIdx) {
              thumb.classList.add('selected');
              thumb.style.borderColor = 'var(--primary)';
              thumb.style.opacity = '1';
            } else {
              thumb.classList.remove('selected');
              thumb.style.borderColor = 'transparent';
              thumb.style.opacity = '0.7';
            }
          });
        }

        thumbnails.forEach(function(thumb, idx) {
          thumb.addEventListener('click', function() {
            currentIdx = idx;
            updateGallery();
          });
        });

        prevBtn.addEventListener('click', function() {
          if (currentIdx > 0) { currentIdx--; updateGallery(); }
        });

        nextBtn.addEventListener('click', function() {
          if (currentIdx < galleryImages.length - 1) { currentIdx++; updateGallery(); }
        });

        mainImg.addEventListener('click', function() {
          if (galleryImages.length > 0) {
            lightboxImg.src = galleryImages[currentIdx];
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
          }
        });

        lightboxClose.addEventListener('click', function() {
          lightbox.style.display = 'none';
          document.body.style.overflow = '';
        });

        lightboxPrev.addEventListener('click', function() {
          if (currentIdx > 0) { currentIdx--; lightboxImg.src = galleryImages[currentIdx]; }
        });

        lightboxNext.addEventListener('click', function() {
          if (currentIdx < galleryImages.length - 1) { currentIdx++; lightboxImg.src = galleryImages[currentIdx]; }
        });

        lightbox.addEventListener('click', function(e) {
          if (e.target === lightbox) {
            lightbox.style.display = 'none';
            document.body.style.overflow = '';
          }
        });

        document.addEventListener('keydown', function(e) {
          if (lightbox.style.display === 'flex') {
            if (e.key === 'Escape') { lightbox.style.display = 'none'; document.body.style.overflow = ''; }
            if (e.key === 'ArrowLeft' && currentIdx > 0) { currentIdx--; lightboxImg.src = galleryImages[currentIdx]; }
            if (e.key === 'ArrowRight' && currentIdx < galleryImages.length - 1) { currentIdx++; lightboxImg.src = galleryImages[currentIdx]; }
          }
        });
      })();</script>
      <script>(function(){function s(t){try{if(navigator.share)navigator.share({title:document.title,url:location.href}).then(()=>console.log('shared')).catch(()=>t());else t();}}catch(e){t();}}function t(){if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(location.href).then(()=>{alert('Link copied!')}):(document.execCommand('copy')&&alert('Link copied!'));}window.shareTo=function(p){var url=location.href;switch(p){case'facebook':window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(url),'_blank','width=600,height=400');break;case'twitter':window.open('https://twitter.com/intent/tweet?text='+encodeURIComponent(document.title)+'&url='+encodeURIComponent(url),'_blank','width=600,height=400');break;case'whatsapp':var phone='<?= $waNumber ?>';var msg='Hello, I found your listing on UMUHUZARWANDA.ONLINE and would like to know more about <?= e($waTitle) ?>. Listing URL: '+url;if(phone){window.open('https://wa.me/'+phone+'?text='+encodeURIComponent(msg),'_blank');}else{alert('WhatsApp number not available for this listing.');}break;case'copy':s(t);break;}};})();</script>
    </article>
    <aside class="col-lg-4 panel p-4">
      <h4 class="fw-bold mb-3">Provider profile</h4>
      <div class="d-flex align-items-center gap-3 mb-3"><div class="rounded-circle bg-primary text-white d-grid place-items-center" style="width:56px;height:56px"><?= strtoupper(substr(e(($listing['provider_name'] ?? 'Provider')),0,2)) ?></div><div><h5 class="mb-1"><?= e(($listing['provider_name'] ?? 'Provider')) ?></h5><p class="text-muted-custom small mb-0">Verified provider • <?= !empty($listing['rating']) ? e($listing['rating']) . ' rating' : 'No ratings yet' ?></p></div></div>
      <p class="small text-muted-custom">Phone: <?= e(($listing['phone'] ?? '')) ?></p>
      <p class="small text-muted-custom">WhatsApp: <?= e(($listing['whatsapp'] ?? '')) ?></p>
      <a class="btn btn-outline-primary w-100 mt-2" href="?route=provider-profile&id=<?= (int)($listing['id'] ?? 0) ?>">View all listings by this provider</a>
      <form class="row g-3 mt-3" method="POST" action="?route=submit-request"><input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>"><input class="form-control" name="name" placeholder="Name" required /><input class="form-control" name="phone" placeholder="Phone" required /><input class="form-control" name="whatsapp" placeholder="WhatsApp" /><textarea class="form-control" name="description" rows="4" placeholder="Describe your request" required></textarea><button class="btn btn-primary w-100" type="submit">Submit request</button></form>
    </aside>
  </div>
</section>

<script>
(function() {
  const likeBtn = document.querySelector('.btn-like');
  const likeCountEl = document.getElementById('likeCount');
  if (!likeBtn) return;
  
  likeBtn.addEventListener('click', function(e) {
    e.preventDefault();
    const listingId = this.dataset.listingId;
    if (!listingId) return;
    
    const csrfToken = '<?= e(generateCsrfToken()) ?>';
    const formData = new FormData();
    formData.append('listing_id', listingId);
    formData.append('csrf_token', csrfToken);
    
    fetch('?route=api-like-toggle', {
      method: 'POST',
      body: formData
    })
    .then(r => r.json())
    .then(data => {
      if (data.success && likeCountEl) {
        likeCountEl.textContent = data.count;
        if (data.liked) {
          likeBtn.classList.remove('btn-outline-primary');
          likeBtn.classList.add('btn-primary');
          likeBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg> Liked';
        } else {
          likeBtn.classList.add('btn-outline-primary');
          likeBtn.classList.remove('btn-primary');
          likeBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg> Like';
        }
      }
    })
    .catch(err => console.error('Like toggle failed:', err));
  });
})();
</script>

<?php
$style = '
<style>
.property-gallery { max-width: 100%; }
.main-image-wrapper { margin: 0 auto; }
.gallery-thumb { transition: all 0.2s ease; }
.gallery-thumb:hover { opacity: 1 !important; transform: scale(1.05); }
.gallery-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.lightbox { position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 20px; }
.lightbox-content { position: relative; max-width: 90vw; max-height: 90vh; display: flex; align-items: center; justify-content: center; }
.lightbox-image { max-width: 100%; max-height: 80vh; object-fit: contain; border-radius: 8px; }
.lightbox-close { position: absolute; top: -50px; right: 0; background: none; border: none; font-size: 40px; color: white; cursor: pointer; padding: 0; }
.lightbox-nav { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.1); border: none; color: white; width: 50px; height: 80px; font-size: 30px; cursor: pointer; border-radius: 4px; }
.lightbox-prev { left: 10px; }
.lightbox-next { right: 10px; }
.lightbox-nav:hover { background: rgba(255,255,255,0.2); }
.gallery-counter { min-width: 60px; text-align: center; }
:root { --primary: #0d6efd; }
</style>
';
echo $style;
include __DIR__ . '/../layouts/footer.php';