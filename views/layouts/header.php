<?php 
$headerRoute = $_GET['route'] ?? 'home';
$pageTitle = $pageTitle ?? 'UMUHUZA.ONLINE';
$pageTitle = $pageTitle ?? 'UMUHUZA.ONLINE';
$pageDescription = $pageDescription ?? 'UMUHUZA.ONLINE - Rwanda Verified Marketplace & Services Hub';
$pageImage = $pageImage ?? 'public/assets/logo_wide.png';
$pageUrl = $pageUrl ?? ('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI'] ?? '');
?>
<!DOCTYPE html>

<html lang="<?= e(currentLang()) ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDescription) ?>" />
  <meta property="og:image" content="<?= e($pageImage) ?>" />
  <meta property="og:url" content="<?= e($pageUrl) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="UMUHUZA.ONLINE" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($pageTitle) ?>" />
  <meta name="twitter:description" content="<?= e($pageDescription) ?>" />
  <meta name="twitter:image" content="<?= e($pageImage) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="public/assets/css/style.css?v=<?= urlencode(md5_file(__DIR__ . '/../../public/assets/css/style.css')) ?>" />
  <link rel="stylesheet" href="public/assets/css/design-system.css?v=<?= urlencode(md5_file(__DIR__ . '/../../public/assets/css/design-system.css')) ?>" />
  <link rel="stylesheet" href="public/assets/css/onboarding-premium.css?v=<?= filemtime(__DIR__ . '/../../public/assets/css/onboarding-premium.css') ?>" />
  <link rel="stylesheet" href="public/assets/css/wizard-ui.css?v=<?= filemtime(__DIR__ . '/../../public/assets/css/wizard-ui.css') ?>" />
  <link rel="stylesheet" href="public/assets/css/marketplace-ui.css?v=<?= filemtime(__DIR__ . '/../../public/assets/css/marketplace-ui.css') ?>" />
  <link rel="stylesheet" href="public/assets/css/theme-mode.css?v=<?= filemtime(__DIR__ . '/../../public/assets/css/theme-mode.css') ?>" />
  <link rel="manifest" href="/public/manifest.json" />
  <script>
    (function () {
      var theme = 'light';
      try {
        var savedTheme = localStorage.getItem('umuhuza-theme');
        if (savedTheme === 'dark' || savedTheme === 'light') {
          theme = savedTheme;
        }
      } catch (error) {
        console.warn('Unable to read the saved theme preference.', error);
      }
      document.documentElement.setAttribute('data-theme', theme);
      document.documentElement.setAttribute('data-bs-theme', theme);
    })();
  </script>
  <!-- Google tag (gtag.js) --><script async src="https://www.googletagmanager.com/gtag/js?id=G-T6ZWR5QNQ9"></script><script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-T6ZWR5QNQ9');
</script>
</head>
<body class="marketplace-body">
<header class="marketplace-header fixed-top shadow-sm">
  <nav class="navbar navbar-expand-lg container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="?route=home">
      <img src="public/assets/logo_wide.png?v=<?= filemtime(__DIR__ . '/../../public/assets/logo_wide.png') ?>" alt="UMUHUZA.ONLINE" class="um-logo" style="max-height: 38px; max-width: 200px; width: auto; height: auto; object-fit: contain; flex-shrink: 0;" />
      <span class="d-none d-xl-block text-muted-custom" style="font-size: 0.82rem; border-left: 1px solid rgba(15, 23, 42, 0.12); padding-left: 12px; font-weight: 500; letter-spacing: 0.02em; white-space: nowrap;">
        <span data-i18n="tagline"><?php echo __('tagline'); ?></span>
      </span>
    </a>

    <div class="d-flex align-items-center gap-2 order-lg-last">
      <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; min-width: 70px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/></svg>
          <span id="currentLangLabel"><?= strtoupper(currentLang()) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 140px; border-radius: 12px; margin-top: 8px;">
          <li><button type="button" class="dropdown-item lang-switch-btn fw-medium py-2 d-flex align-items-center gap-2" data-lang="en"><span class="badge bg-light text-dark border" style="font-size: 0.72rem; padding: 2px 6px;">EN</span> English</button></li>
          <li><button type="button" class="dropdown-item lang-switch-btn fw-medium py-2 d-flex align-items-center gap-2" data-lang="rw"><span class="badge bg-light text-dark border" style="font-size: 0.72rem; padding: 2px 6px;">RW</span> Kinyarwanda</button></li>
        </ul>
      </div>
      <button class="theme-toggle btn btn-light btn-sm" type="button" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
        <svg class="theme-toggle-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
        <svg class="theme-toggle-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
      </button>
      <button class="navbar-toggler border-0 ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <div class="collapse navbar-collapse" id="mainNav">
      <?php if (($headerRoute ?? 'home') !== 'home' && ($headerRoute ?? '') !== 'about'): ?>
      <!-- On Non-Homepage: Compact search input submitting directly to ?route=listings -->
      <div class="header-search-compact mx-auto d-none d-lg-flex align-items-center my-1">
        <form action="?route=listings" method="GET" class="d-flex align-items-center">
          <input type="hidden" name="route" value="listings" />
          <div class="input-group input-group-sm" style="min-width: 260px; max-width: 340px;">
            <span class="input-group-text bg-white border-end-0" style="border-radius: 999px 0 0 999px; border-color: #e2e8f0;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </span>
            <input type="text" name="keyword" class="form-control border-start-0" placeholder="Search marketplace..." style="border-radius: 0 999px 999px 0; border-color: #e2e8f0; font-size: 0.88rem;" value="<?= e($_GET['keyword'] ?? '') ?>" />
          </div>
        </form>
      </div>
      <?php endif; ?>

      <div class="header-nav d-flex flex-wrap align-items-center gap-2 ms-auto mt-3 mt-lg-0">
        <?php if (isLoggedIn()): 
          $notificationCount = $pdo ? NotificationModel::unreadCount($pdo, (int) ($_SESSION['user_id'] ?? 0)) : 0; 
          $userDashRoute = '?route=provider-dashboard';
          if (isAdmin()) {
              $userDashRoute = '?route=admin-dashboard';
          } elseif (($currentUser['account_type'] ?? '') === 'agent') {
              $userDashRoute = '?route=agent-dashboard';
          }
        ?>
          <a class="btn btn-sm btn-primary" href="<?= $userDashRoute ?>">Dashboard</a>
          <a id="notificationBell" class="btn btn-light btn-sm position-relative" href="<?= $userDashRoute ?>" data-notification-count="<?= (int) $notificationCount ?>">
            <span data-i18n="alerts">Alerts</span>
            <?php if ($notificationCount > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= (int) $notificationCount ?></span><?php endif; ?>
          </a>
          <a class="profile-avatar-wrapper" href="<?= $userDashRoute ?>" title="Your profile">
            <?php if (!empty($currentUser['profile_image'])): ?>
              <img class="profile-avatar" src="<?= e($currentUser['profile_image']) ?>" alt="Profile photo" loading="lazy" />
            <?php else: ?>
              <span class="profile-avatar profile-avatar-fallback"><?= strtoupper(substr(($currentUser['full_name'] ?? $currentUser['username'] ?? 'PR'), 0, 2)) ?></span>
            <?php endif; ?>
          </a>
          <a class="btn btn-outline-danger btn-sm" href="?route=logout" data-i18n="logout">Logout</a>
        <?php else: ?>
          <!-- Authentication CTA links are available via homepage conversion cards -->
        <?php endif; ?>
      </div>
    </div>
  </nav>
</header>

<?php 
$headerRoute = $_GET['route'] ?? 'home';
$isExecDashboard = in_array($headerRoute, ['agent-dashboard', 'provider-dashboard', 'admin-dashboard']);
$errorMsg = $isExecDashboard ? null : flash('error');
$successMsg = $isExecDashboard ? null : flash('success');
?>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11; top: 80px;">
  <?php if ($errorMsg): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="min-width: 300px;">
      <?= e($errorMsg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if ($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="min-width: 300px;">
      <?= e($successMsg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
      (function() {
        const msg = <?= json_encode(strtolower($successMsg)) ?>;
        let sound = null;
        if (msg.includes('payment') || msg.includes('subscription') || msg.includes('activated')) {
          sound = 'success.wav';
        } else if (msg.includes('listing')) {
          sound = 'listing.wav';
        } else if (msg.includes('request') || msg.includes('lead')) {
          sound = 'request.wav';
        }
        if (sound) {
          try {
            const audio = new Audio('public/assets/audio/' + sound);
            audio.play().catch(e => console.log('Audio autoplay blocked or failed:', e));
          } catch(err) {
            console.error('Audio play error:', err);
          }
        }
      })();
    </script>
  <?php endif; ?>
</div>

<script>
(function() {
  const toggle = document.querySelector('.header-search-toggle');
  const menu = document.querySelector('.header-search-menu');
  const chevron = document.querySelector('.header-search-chevron');
  const keywordInput = document.querySelector('.header-search-input');
  const realKeywordInput = document.getElementById('searchKeyword');
  const categoryButtons = document.querySelectorAll('.header-filter-chip[data-search-category]');
  const realEstateFilters = document.getElementById('realEstateFilters');
  const serviceFilters = document.getElementById('serviceFilters');
  const searchCategoryInput = document.getElementById('searchCategory');
  const clearBtn = document.getElementById('clearSearchFilters');
  const searchForm = document.getElementById('headerSearchForm');
  const provinceSelects = document.querySelectorAll('#searchProvince, #locationProvince');
  const districtSelects = document.querySelectorAll('#searchDistrict, #locationDistrict');

  if (!toggle || !menu || !chevron || !keywordInput || !realKeywordInput || !realEstateFilters || !serviceFilters || !searchCategoryInput || !clearBtn || !searchForm) return;

  let open = false;
  let activeCategory = 'all';

  function openMenu() {
    open = true;
    menu.style.display = 'block';
    menu.style.animation = 'fadeInDown 0.2s ease';
    toggle.setAttribute('aria-expanded', 'true');
    chevron.style.transform = 'rotate(180deg)';
    toggle.style.borderColor = '#F97316';
    toggle.style.boxShadow = '0 0 0 3px rgba(249, 115, 22, 0.15)';
    realKeywordInput.focus();
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    open = false;
    menu.style.display = 'none';
    toggle.setAttribute('aria-expanded', 'false');
    chevron.style.transform = 'rotate(0deg)';
    toggle.style.borderColor = '';
    toggle.style.boxShadow = '';
    document.body.style.overflow = '';
  }

  function toggleMenu() {
    if (open) closeMenu();
    else openMenu();
  }

  function setCategory(cat) {
    activeCategory = cat;
    searchCategoryInput.value = cat === 'all' ? '' : cat;
    
    categoryButtons.forEach(btn => {
      const isActive = btn.dataset.searchCategory === cat;
      btn.classList.toggle('active', isActive);
      btn.setAttribute('aria-selected', isActive);
    });

    realEstateFilters.style.display = cat === 'realestate' ? 'block' : 'none';
    serviceFilters.style.display = cat === 'service' ? 'block' : 'none';
    
    if (cat !== 'realestate') {
      realEstateFilters.querySelectorAll('select, input').forEach(el => el.disabled = true);
    } else {
      realEstateFilters.querySelectorAll('select, input').forEach(el => el.disabled = false);
    }
    if (cat !== 'service') {
      serviceFilters.querySelectorAll('select, input').forEach(el => el.disabled = true);
    } else {
      serviceFilters.querySelectorAll('select, input').forEach(el => el.disabled = false);
    }
  }

  function clearFilters() {
    searchForm.reset();
    setCategory('all');
    keywordInput.value = '';
    realKeywordInput.value = '';
    districtSelects.forEach(sel => {
      sel.innerHTML = '<option value="">Any District</option>';
      sel.disabled = true;
    });
    // Re-enable after reset
    setTimeout(() => {
      if (activeCategory === 'realestate') {
        realEstateFilters.querySelectorAll('select, input').forEach(el => el.disabled = false);
      }
      if (activeCategory === 'service') {
        serviceFilters.querySelectorAll('select, input').forEach(el => el.disabled = false);
      }
      realEstateFilters.style.display = 'none';
      serviceFilters.style.display = 'none';
    }, 0);
  }

  toggle.addEventListener('click', function(e) {
    e.stopPropagation();
    toggleMenu();
  });

  keywordInput.addEventListener('click', function(e) {
    e.stopPropagation();
    if (!open) openMenu();
  });

  document.addEventListener('click', function(e) {
    if (open && !menu.contains(e.target) && !toggle.contains(e.target)) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && open) {
      closeMenu();
      toggle.focus();
    }
  });

  categoryButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      setCategory(this.dataset.searchCategory);
    });
    btn.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        setCategory(this.dataset.searchCategory);
      }
    });
  });

  clearBtn.addEventListener('click', clearFilters);

  realKeywordInput.addEventListener('input', function() {
    keywordInput.value = this.value;
  });

  provinceSelects.forEach(provSel => {
    provSel.addEventListener('change', function() {
      const provId = this.value;
      districtSelects.forEach(distSel => {
        distSel.innerHTML = '<option value="">Any District</option>';
        distSel.disabled = !provId;
        if (!provId) return;
      });
      if (!provId) return;
      
      fetch('?route=api-locations&type=districts&parent_id=' + provId)
        .then(r => r.json())
        .then(data => {
          districtSelects.forEach(distSel => {
            distSel.disabled = false;
            data.forEach(d => {
              const opt = document.createElement('option');
              opt.value = d.id;
              opt.textContent = d.name;
              distSel.appendChild(opt);
            });
          });
        });
    });
  });

  // Sync keyword inputs
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('category') === 'Real+Estate' || urlParams.get('category') === 'Real Estate') {
    setCategory('realestate');
    if (urlParams.get('listing_purpose')) realEstateFilters.querySelector('[name="listing_purpose"]').value = urlParams.get('listing_purpose');
    if (urlParams.get('property_type')) realEstateFilters.querySelector('[name="property_type"]').value = urlParams.get('property_type');
    if (urlParams.get('min_price')) realEstateFilters.querySelector('[name="min_price"]').value = urlParams.get('min_price');
    if (urlParams.get('max_price')) realEstateFilters.querySelector('[name="max_price"]').value = urlParams.get('max_price');
    if (urlParams.get('bedrooms')) realEstateFilters.querySelector('[name="bedrooms"]').value = urlParams.get('bedrooms');
    if (urlParams.get('bathrooms')) realEstateFilters.querySelector('[name="bathrooms"]').value = urlParams.get('bathrooms');
  }
  if (urlParams.get('service_category')) {
    setCategory('service');
    serviceFilters.querySelector('[name="service_category"]').value = urlParams.get('service_category');
  }
  if (urlParams.get('province')) {
    provinceSelects.forEach(sel => sel.value = urlParams.get('province'));
    // We can't easily trigger district fetch from URL params without more complex logic
  }
})();
</script>

<main class="pb-5">