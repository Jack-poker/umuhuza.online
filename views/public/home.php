<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php
$heroSlides = !empty($heroSlides) ? $heroSlides : [
  [
    'title' => 'Rwanda’s Verified Marketplace & Services Hub',
    'location' => 'Kigali & All Provinces',
    'badge' => 'UMUHUZA VERIFIED',
    'category' => 'Official Marketplace',
    'phone' => '',
    'whatsapp' => '',
    'image' => 'public/assets/logo_wide.png'
  ]
];
$nearbyListings = $nearbyListings ?? [];
$featuredListings = $featuredListings ?? [];
$topProviders = $topProviders ?? [];
$recentListings = $recentListings ?? [];
$requests = $requests ?? [];
?>

<div class="um-marketplace" id="um-marketplace">

  <!-- =========================================================================
       1. THE SINGLE UNIFIED SEARCH INTERFACE
       ========================================================================= -->
  <?php 
  if (empty($provinces) && isset($pdo) && $pdo) {
      if (!class_exists('LocationModel')) {
          require_once __DIR__ . '/../../app/models/Location.php';
      }
      $provinces = LocationModel::provinces($pdo);
  }
  ?>
  <section class="um-search" id="mainSearchArea">
    <form class="um-search__form" id="mainSearchForm" action="?route=listings" method="GET">
      <input type="hidden" name="route" value="listings" />
      <input type="hidden" name="auto_location" value="" />

      <!-- Keyword Field -->
      <div class="um-search__field um-search__field--keyword">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="keyword" id="mainSearchKeyword" data-i18n-placeholder="keyword_placeholder" placeholder="Search property, plumber, electrician..." value="<?= e($_GET['keyword'] ?? '') ?>" />
      </div>

      <!-- Category Selector -->
      <div class="um-search__field um-search__field--category">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <select name="category" id="mainSearchCategory" aria-label="Select category">
          <option value="">All Categories</option>
          <option value="Real Estate" <?= ($_GET['category'] ?? '') === 'Real Estate' ? 'selected' : '' ?>>Real Estate & Properties</option>
          <option value="Services" <?= ($_GET['category'] ?? '') === 'Services' ? 'selected' : '' ?>>Service Providers</option>
          <option value="Plumbing" <?= ($_GET['category'] ?? '') === 'Plumbing' ? 'selected' : '' ?>>Plumbing & Drainage</option>
          <option value="Electrical" <?= ($_GET['category'] ?? '') === 'Electrical' ? 'selected' : '' ?>>Electrical & Power</option>
          <option value="Technical" <?= ($_GET['category'] ?? '') === 'Technical' ? 'selected' : '' ?>>Technical Repairs</option>
          <option value="Logistics" <?= ($_GET['category'] ?? '') === 'Logistics' ? 'selected' : '' ?>>Transport & Logistics</option>
          <option value="Construction" <?= ($_GET['category'] ?? '') === 'Construction' ? 'selected' : '' ?>>Construction & Building</option>
        </select>
      </div>

      <!-- Province Selector -->
      <div class="um-search__field um-search__field--province">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
        <select name="province" id="searchProvince" aria-label="Select province">
          <option value="">Any Province</option>
          <?php 
          $seenProvs = [];
          foreach (($provinces ?? []) as $p): 
            if (in_array($p['name'], $seenProvs)) continue;
            $seenProvs[] = $p['name'];
            $selected = (($_GET['province'] ?? '') === $p['name']) ? 'selected' : '';
          ?>
            <option value="<?= e($p['name']) ?>" data-id="<?= (int)$p['id'] ?>" <?= $selected ?>><?= e($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- District Selector (dynamic based on Province) -->
      <div class="um-search__field um-search__field--district">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/></svg>
        <select name="district" id="searchDistrict" aria-label="Select district">
          <option value="">Any District</option>
          <?php if (!empty($_GET['district'])): ?>
            <option value="<?= e($_GET['district']) ?>" selected><?= e($_GET['district']) ?></option>
          <?php endif; ?>
        </select>
      </div>

      <!-- Price / Budget Field -->
      <div class="um-search__field um-search__field--price">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        <input type="text" name="price" id="mainSearchPrice" data-i18n-placeholder="price_placeholder" placeholder="Max budget (RWF)" value="<?= e($_GET['price'] ?? '') ?>" />
      </div>

      <!-- Clear Filters Action -->
      <button class="um-button um-button--outline um-search__clear" type="button" id="clearSearchFilters" title="Reset all search filters">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        <span>Clear</span>
      </button>

      <!-- Submit Action -->
      <button class="um-button um-button--primary um-search__submit" type="submit" data-i18n="search_button">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <span>Search</span>
      </button>
    </form>
    <div id="locationHint" class="um-search__hint" data-i18n="location_hint">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Auto-detecting your location for closest listings...
    </div>
  </section>

  <!-- =========================================================================
       2. FLAGSHIP CATEGORY CARDS (Immediately below search area)
       ========================================================================= -->
  <section class="um-categories" id="categoriesSection">
    <div class="um-category-grid">
      <!-- Flagship A: REAL ESTATE & PROPERTIES -->
      <div class="um-category-card flagship-card active" id="cardRealEstate" data-category-type="realestate" role="button" tabindex="0" aria-expanded="true" aria-controls="realEstateFiltersWrap">
        <div class="um-category-card__icon um-category-card__icon--realestate">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div class="um-category-card__body">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <h3 class="mb-0" data-i18n="real_estate_title"><?= __('real_estate_title') ?></h3>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" style="font-size:0.75rem;" data-i18n="verified_properties"><?= __('verified_properties') ?></span>
          </div>
          <p data-i18n="real_estate_desc"><?= __('real_estate_desc') ?></p>
        </div>
        <div class="um-category-card__arrow">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </div>
      </div>

      <!-- Flagship B: SERVICE PROVIDERS & PROFESSIONALS -->
      <div class="um-category-card flagship-card" id="cardServices" data-category-type="services" role="button" tabindex="0" aria-expanded="false" aria-controls="servicesFiltersWrap">
        <div class="um-category-card__icon um-category-card__icon--services">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 0-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 0-3-3l6.91-6.91a6 6 0 0 0 7.94-7.94l-3.76 3.76z"/></svg>
        </div>
        <div class="um-category-card__body">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <h3 class="mb-0" data-i18n="services_title"><?= __('services_title') ?></h3>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" style="font-size:0.75rem;" data-i18n="instant_matching"><?= __('instant_matching') ?></span>
          </div>
          <p data-i18n="services_desc"><?= __('services_desc') ?></p>
        </div>
        <div class="um-category-card__arrow">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </div>
      </div>

      <!-- Flagship C: TRANSPORT & LOGISTICS -->
      <div class="um-category-card flagship-card" id="cardTransport" data-category-type="transport" role="button" tabindex="0" aria-expanded="false" aria-controls="transportFiltersWrap">
        <div class="um-category-card__icon um-category-card__icon--transport">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div class="um-category-card__body">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <h3 class="mb-0">Transport &amp; Logistics</h3>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" style="font-size:0.75rem;">Moto &amp; Cargo</span>
          </div>
          <p>Find motorcycle taxis, car taxis, courier delivery, cargo transport, and moving services near you.</p>
        </div>
        <div class="um-category-card__arrow">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </div>
      </div>
    </div>

    <!-- Real Estate Exposed Sub-Pills (SVG icons only, NO EMOJIS) -->
    <div class="um-category-pills" id="realEstateFiltersWrap">
      <button type="button" class="um-category-pill active" data-subfilter="all_realestate" aria-label="Show all properties">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>All Properties</span>
      </button>
      <a href="?route=listings&category=Real+Estate&property_type=House" class="um-category-pill" data-subfilter="house">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        <span data-i18n="houses"><?= __('houses') ?></span>
      </a>
      <a href="?route=listings&category=Real+Estate&property_type=Apartment" class="um-category-pill" data-subfilter="apartment">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><line x1="8" y1="6" x2="10" y2="6"/><line x1="14" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/></svg>
        <span data-i18n="apartments"><?= __('apartments') ?></span>
      </a>
      <a href="?route=listings&category=Real+Estate&property_type=Land" class="um-category-pill" data-subfilter="land">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
        <span data-i18n="land_plots"><?= __('land_plots') ?></span>
      </a>
      <a href="?route=listings&category=Real+Estate&property_type=Commercial" class="um-category-pill" data-subfilter="commercial">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span data-i18n="commercial"><?= __('commercial') ?></span>
      </a>
      <a href="?route=listings&category=Real+Estate&listing_purpose=Rent" class="um-category-pill" data-subfilter="rent">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 2l-2 2m-1.5 1.5L4 19l-2 3 3-2 13.5-13.5M16 5l3 3"/></svg>
        <span data-i18n="for_rent"><?= __('for_rent') ?></span>
      </a>
      <a href="?route=listings&category=Real+Estate&listing_purpose=Buy" class="um-category-pill" data-subfilter="buy">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        <span data-i18n="for_buy"><?= __('for_buy') ?></span>
      </a>
    </div>

    <!-- Service Providers Exposed Sub-Pills (SVG icons only, NO EMOJIS) -->
    <div class="um-category-pills" id="servicesFiltersWrap" style="display: none;">
      <button type="button" class="um-category-pill active" data-subfilter="all_services" aria-label="Show all services">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>All Services</span>
      </button>
      <a href="?route=listings&category=Plumbing" class="um-category-pill" data-subfilter="plumbing">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
        <span data-i18n="plumbing"><?= __('plumbing') ?></span>
      </a>
      <a href="?route=listings&category=Electrical" class="um-category-pill" data-subfilter="electrical">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        <span data-i18n="electrical"><?= __('electrical') ?></span>
      </a>
      <a href="?route=listings&category=Construction" class="um-category-pill" data-subfilter="construction">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 22h20"/><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        <span data-i18n="construction"><?= __('construction') ?></span>
      </a>
      <a href="?route=listings&category=Technical" class="um-category-pill" data-subfilter="technical">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        <span data-i18n="technical_repairs"><?= __('technical_repairs') ?></span>
      </a>
      <a href="?route=listings&category=Logistics" class="um-category-pill" data-subfilter="logistics">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        <span data-i18n="transport_logistics"><?= __('transport_logistics') ?></span>
      </a>
      <a href="?route=listings&category=Services" class="um-category-pill" data-subfilter="general">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        <span data-i18n="general_services"><?= __('general_services') ?></span>
      </a>
    </div>

    <!-- Transport Sub-Pills (SVG icons only, NO EMOJIS) -->
    <div class="um-category-pills" id="transportFiltersWrap" style="display: none;">
      <button type="button" class="um-category-pill active" data-subfilter="all_transport" aria-label="Show all transport">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>All Transport</span>
      </button>
      <a href="?route=listings&amp;category=Transport+%26+Logistics&amp;service_category=moto_taxi" class="um-category-pill" data-subfilter="moto_taxi">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6h-2.5L9 11H4l-1 3h1"/><path d="M15 6l3 5h1l1 3h-4"/></svg>
        <span>Motorcycle Taxi</span>
      </a>
      <a href="?route=listings&amp;category=Transport+%26+Logistics&amp;service_category=cab_taxi" class="um-category-pill" data-subfilter="cab_taxi">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3"/><rect x="9" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="21" r="1"/><circle cx="20" cy="21" r="1"/></svg>
        <span>Car Taxi / Private Hire</span>
      </a>
      <a href="?route=listings&amp;category=Transport+%26+Logistics&amp;service_category=courier_delivery" class="um-category-pill" data-subfilter="courier_delivery">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span>Parcel &amp; Courier</span>
      </a>
      <a href="?route=listings&amp;category=Transport+%26+Logistics&amp;service_category=goods_transport" class="um-category-pill" data-subfilter="goods_transport">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        <span>Goods &amp; Cargo</span>
      </a>
      <a href="?route=listings&amp;category=Transport+%26+Logistics&amp;service_category=moving" class="um-category-pill" data-subfilter="moving">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>House / Office Moving</span>
      </a>
    </div>
  </section>

  <!-- =========================================================================
       3. HERO CAROUSEL
       ========================================================================= -->
  <section class="um-hero" id="umHeroSlider">
    <div class="um-hero__slider">
      <?php foreach ($heroSlides as $index => $slide): 
        $bgStyle = '';
        $bgValue = $slide['image'] ?? '';
        if (strpos($bgValue, '#') === 0) {
          $bgStyle = 'background-color: ' . $bgValue . ';';
        } elseif (!empty($bgValue)) {
          $bgStyle = 'background-image: url(' . $bgValue . ');';
        } else {
          $bgStyle = 'background-image: url(https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1400&q=80);';
        }
      ?>
        <article class="um-hero__slide <?= $index === 0 ? 'active' : '' ?>" style="<?= e($bgStyle) ?>">
          <div class="um-hero__overlay"></div>
          <div class="um-hero__content">
            <div class="um-hero__eyebrow">
              <span class="dot"></span>
              <span><?= e($slide['badge'] ?? 'VERIFIED') ?> • <?= e($slide['category'] ?? 'OFFICIAL MARKETPLACE') ?></span>
            </div>
            <h1>Your Needs. <span>Your Location.</span> Your Connection.</h1>
            <p class="um-hero__desc">
              <?= e($slide['title'] ?? 'Find trusted houses, commercial properties, and skilled local service providers across Rwanda.') ?>
            </p>
            <div class="um-hero__actions">
              <a class="um-button um-button--primary" href="?route=listings">Browse All Listings</a>
              <button class="um-button um-button--outline" type="button" data-bs-toggle="modal" data-bs-target="#requestModal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                Post Request
              </button>
            </div>
            <div class="um-hero__trust">
              <a href="?route=listings&category=Real+Estate" class="um-hero__trust-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                <span data-i18n="hero_verified_agents">Verified Agents</span>
              </a>
              <a href="?route=listings&category=Services" class="um-hero__trust-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                <span data-i18n="hero_verified_providers">Verified Service Providers</span>
              </a>
              <span class="um-hero__trust-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span data-i18n="hero_secure_marketplace">Secure & Direct</span>
              </span>
              <a href="#requestModal" data-bs-toggle="modal" class="um-hero__trust-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                <span data-i18n="hero_fast_requests">Instant Matching</span>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="um-hero__dots" aria-label="Hero slider pagination"></div>
  </section>

  <!-- =========================================================================
       4. FEATURED & MIXED LISTINGS (Clean, Compact Cards, NO Large Call/WhatsApp)
       ========================================================================= -->
  <section class="um-listing-section" id="listingsSection" data-section="nearby">
    <div class="um-section-heading">
      <div class="um-section-heading__title-wrap">
        <h2 data-i18n="nearby_section_title"><?= __('nearby_section_title') ?></h2>
        <p data-i18n="nearby_section_sub"><?= __('nearby_section_sub') ?></p>
      </div>
      <a href="?route=listings" class="um-section-heading__link">
        <span>View all listings</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </div>

    <div class="um-listing-grid" id="mainListingGrid">
      <?php 
      $displayItems = !empty($nearbyListings) ? array_slice($nearbyListings, 0, 8) : array_slice($featuredListings, 0, 8);
      foreach ($displayItems as $index => $item):
        echo renderListingCardHtml($item, $pdo ?? null);
      endforeach; ?>
    </div>
  </section>

  <!-- =========================================================================
       5. TOP RATED SERVICE PROVIDERS (Clean, Compact Cards)
       ========================================================================= -->
  <section class="um-listing-section" data-section="providers">
    <div class="um-section-heading">
      <div class="um-section-heading__title-wrap">
        <h2 data-i18n="top_rated_providers_title"><?= __('top_rated_providers_title') ?></h2>
        <p data-i18n="top_rated_providers_sub"><?= __('top_rated_providers_sub') ?></p>
      </div>
      <a href="?route=listings&category=Services" class="um-section-heading__link">
        <span>Find more pros</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </div>

    <div class="um-listing-grid">
      <?php foreach (array_slice($topProviders, 0, 8) as $provider): 
        $isAgent = stripos($provider['service_category'] ?? '', 'Real Estate') !== false || stripos($provider['service_category'] ?? '', 'Property') !== false;
        $name = $provider['full_name'] ?? $provider['username'] ?? 'Verified Provider';
        $initials = strtoupper(substr($name, 0, 2));
        $providerId = (int)($provider['id'] ?? 0);
        $providerProfileUrl = '?route=provider-profile&provider_id=' . $providerId;
      ?>
        <article class="um-provider-card" 
                 data-listing-kind="<?= $isAgent ? 'agent' : 'service' ?>" 
                 data-provider-type="<?= $isAgent ? 'agent' : 'service' ?>"
                 data-service-category="<?= strtolower(e($provider['service_category'] ?? '')) ?>"
                 data-province="<?= e($provider['province'] ?? '') ?>"
                 data-district="<?= e($provider['district'] ?? '') ?>"
                 data-latitude="<?= !empty($provider['latitude']) ? (float)$provider['latitude'] : '' ?>"
                 data-longitude="<?= !empty($provider['longitude']) ? (float)$provider['longitude'] : '' ?>">
          <div class="um-provider-card__head">
            <?php if (!empty($provider['profile_image'])): ?>
              <img class="um-provider-card__avatar" src="<?= e($provider['profile_image']) ?>" alt="<?= e($name) ?>" loading="lazy" />
            <?php else: ?>
              <div class="um-provider-card__avatar"><?= e($initials) ?></div>
            <?php endif; ?>
            <div class="um-provider-card__meta">
              <h3 class="um-provider-card__title" title="<?= e($name) ?>"><?= e($name) ?></h3>
              <p><?= e($provider['service_category'] ?? 'General Services') ?></p>
            </div>
          </div>

          <div class="um-provider-card__pills">
            <span class="um-badge um-badge--verified">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
              Verified Pro
            </span>
            <?php if (!empty($provider['rating'])): ?>
              <span class="um-badge um-badge--premium">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?= e($provider['rating']) ?>
              </span>
            <?php endif; ?>
            <span class="um-badge um-badge--category badge-near-you" data-provider-id="<?= $providerId ?>">
              <?= !empty($provider['distance']) ? e($provider['distance']) : 'Distance unavailable' ?>
            </span>
          </div>

          <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="font-size:0.82rem;">
            <span class="text-muted"><?= e($provider['district'] ?? 'Rwanda') ?></span>
            <a href="<?= $providerProfileUrl ?>" class="um-listing-card__detail-link fw-semibold d-inline-flex align-items-center gap-1" title="View profile for <?= e($name) ?>">
              <span>View Profile</span>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- =========================================================================
       6. RECENT ACTIVITY & COMMUNITY LISTINGS
       ========================================================================= -->
  <?php if (!empty($recentListings)): ?>
  <section class="um-listing-section" data-section="activity">
    <div class="um-section-heading">
      <div class="um-section-heading__title-wrap">
        <h2 data-i18n="recent_activity_title">Recently Added on UMUHUZA</h2>
        <p data-i18n="recent_activity_sub">New listings and verified updates from agents and providers across Rwanda</p>
      </div>
      <a href="?route=listings" class="um-section-heading__link">
        <span>View all updates</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </div>

    <div class="um-listing-grid">
      <?php foreach (array_slice($recentListings, 0, 4) as $item): 
        $isAgent = stripos($item['category_name'] ?? '', 'Real Estate') !== false || stripos($item['category_name'] ?? '', 'Property') !== false;
        $detailUrl = '?route=listing&id=' . (int)$item['id'];
        $fullLocation = trim(($item['province'] ?? 'Rwanda') . ' / ' . ($item['district'] ?? 'Nationwide'));
        $rViews = (isset($pdo) && $pdo) ? (int)Listing::getViewCount($pdo, (int)$item['id']) : (int)($item['views'] ?? 0);
        $rLikes = (isset($pdo) && $pdo) ? (int)Listing::getLikeCount($pdo, (int)$item['id']) : 0;
      ?>
        <article class="um-listing-card" data-listing-kind="<?= $isAgent ? 'agent' : 'service' ?>"
                 data-province="<?= e($item['province'] ?? '') ?>"
                 data-district="<?= e($item['district'] ?? '') ?>"
                 data-category="<?= strtolower(e($item['category_name'] ?? '')) ?>"
                 data-service-category="<?= strtolower(e($item['service_category'] ?? '')) ?>"
                 data-property-type="<?= strtolower(e($item['property_type'] ?? '')) ?>"
                 data-listing-purpose="<?= strtolower(e($item['listing_purpose'] ?? '')) ?>"
                 data-title="<?= strtolower(e($item['title'] ?? '')) ?>"
                 data-description="<?= strtolower(e($item['description'] ?? '')) ?>">
          <a href="<?= $detailUrl ?>" class="um-listing-card__media" aria-label="<?= e($item['title'] ?? 'Listing') ?>">
            <img src="<?= e(listingCoverUrl($item)) ?>" alt="<?= e($item['title'] ?? 'Listing') ?>" loading="lazy" />
            <div class="um-listing-card__badges">
              <span class="um-badge um-badge--verified">New</span>
              <?php if (!empty($item['category_name'])): ?>
                <span class="um-badge um-badge--category"><?= e($item['category_name']) ?></span>
              <?php endif; ?>
            </div>
          </a>
          <div class="um-listing-card__top-actions">
            <button type="button" class="um-icon-btn um-like-btn" data-id="<?= (int)$item['id'] ?>" title="Save to favorites" aria-label="Like listing">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              <span class="like-count-value ms-1" style="font-size: 0.76rem; font-weight: 600;"><?= $rLikes ?></span>
            </button>
            <button type="button" class="um-icon-btn um-share-btn" data-url="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>" data-title="<?= e($item['title'] ?? 'Listing') ?>" title="Share listing" aria-label="Share listing">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            </button>
          </div>
          <div class="um-listing-card__body">
            <div class="um-listing-card__price-row">
              <div class="um-listing-card__price"><?= formatPrice($item['price'] ?? 0) ?></div>
            </div>
            <h3 class="um-listing-card__title">
              <a href="<?= $detailUrl ?>"><?= e($item['title'] ?? 'Verified Listing') ?></a>
            </h3>
            <div class="um-listing-card__location">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
              <span><?= e($fullLocation) ?></span>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="font-size:0.82rem;">
              <span class="text-muted"><?= e($item['provider_name'] ?? 'Marketplace') ?></span>
              <div class="d-flex align-items-center gap-2">
                <span class="text-muted d-flex align-items-center gap-1" title="<?= $rViews ?> views">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  <span><?= $rViews ?></span>
                </span>
                <span class="text-muted d-flex align-items-center gap-1" title="<?= $rLikes ?> likes">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                  <span class="like-count-value"><?= $rLikes ?></span>
                </span>
                <a href="<?= $detailUrl ?>" class="um-listing-card__detail-link fw-semibold d-inline-flex align-items-center gap-1">
                  <span>Details</span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- =========================================================================
       7. HOW IT WORKS (SVG Icons, NO EMOJIS)
       ========================================================================= -->
  <section id="how-it-works" class="um-how-it-works">
    <div style="text-align: center; max-width: 620px; margin: 0 auto 28px;">
      <span class="um-badge um-badge--super mb-2" data-i18n="how_it_works_badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        SIMPLE & INSTANT
      </span>
      <h2 style="font-size: 1.85rem; font-weight: 800; color: var(--um-dark); margin: 8px 0;" data-i18n="how_it_works_title">How UMUHUZA Works</h2>
      <p style="color: var(--um-muted); font-size: 0.95rem; margin: 0;" data-i18n="how_it_works_sub">Connecting service providers, real estate agents, and clients fast and reliably across Rwanda.</p>
    </div>

    <div class="um-steps-grid">
      <!-- Step 1 -->
      <div class="um-step-card">
        <div class="um-step-card__icon" style="background: rgba(249, 115, 22, 0.12); color: var(--um-orange);">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </div>
        <h4 data-i18n="step1_title">1. Search or Request</h4>
        <p data-i18n="step1_desc">Browse properties and services or submit an instant request in seconds with zero login required.</p>
      </div>

      <!-- Step 2 -->
      <div class="um-step-card">
        <div class="um-step-card__icon" style="background: rgba(34, 197, 94, 0.12); color: #16a34a;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h4 data-i18n="step2_title">2. Proximity Matching</h4>
        <p data-i18n="step2_desc">Our system instantly matches your location to verified agents and certified technicians nearby.</p>
      </div>

      <!-- Step 3 -->
      <div class="um-step-card">
        <div class="um-step-card__icon" style="background: rgba(59, 130, 246, 0.12); color: #2563eb;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.79.63 2.65a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.43-1.18a2 2 0 0 1 2.11-.45c.86.3 1.75.51 2.65.63A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <h4 data-i18n="step3_title">3. Direct Contact</h4>
        <p data-i18n="step3_desc">Call or message via WhatsApp directly from the listing detail page. Zero commissions.</p>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       8. SUBSCRIPTION PLANS (Accurate to real DB schema)
       ========================================================================= -->
  <section id="subscriptions" class="container py-4">
    <div class="text-center mb-5" style="max-width: 650px; margin: 0 auto;">
      <span class="um-badge um-badge--super mb-2" data-i18n="pricing_badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        SUBSCRIPTIONS & PLANS
      </span>
      <h2 class="fw-bold fs-2" data-i18n="pricing_title">Service Provider & Agent Subscriptions</h2>
      <p class="text-muted fs-6" data-i18n="pricing_sub">Choose the right plan to boost your visibility and get more clients across Rwanda.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- Free Plan (0 RWF) -->
      <div class="col-lg-4 col-md-6">
        <div class="panel p-4 h-100 d-flex flex-column border rounded-4 bg-white shadow-sm">
          <div class="mb-3">
            <span class="badge bg-secondary mb-2" data-i18n="free_plan_tag">BASIC</span>
            <h3 class="fw-bold" data-i18n="free_plan_name">Free Plan</h3>
            <div class="display-6 fw-bold text-dark my-2">0 <small class="fs-6 text-muted">RWF / mo</small></div>
            <p class="text-muted small" data-i18n="free_plan_desc">Ideal for new users getting started on the platform.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small space-y-2">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="free_feat_1">Up to 5 listings per week</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="free_feat_2">Standard search visibility</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="free_feat_3">5 free instant leads monthly</span></li>
            <li class="d-flex align-items-center gap-2 mb-2 text-muted"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> <span data-i18n="free_feat_4">Delayed leads throttling</span></li>
          </ul>
          <a href="?route=register" class="um-button um-button--outline w-100" data-i18n="start_free">Start Free</a>
        </div>
      </div>

      <!-- Premium Plan (3,000 RWF) -->
      <div class="col-lg-4 col-md-6">
        <div class="panel p-4 h-100 d-flex flex-column border-2 rounded-4 shadow position-relative" style="border: 2px solid var(--um-orange); background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);">
          <div class="position-absolute top-0 end-0 m-3"><span class="badge badge-super-premium" data-i18n="popular">MOST POPULAR</span></div>
          <div class="mb-3">
            <span class="badge mb-2" style="background: var(--um-orange); color: #fff;" data-i18n="premium_plan_tag">GROWTH</span>
            <h3 class="fw-bold" style="color: var(--um-orange);" data-i18n="premium_plan_name">Premium Plan</h3>
            <div class="display-6 fw-bold text-dark my-2">3,000 <small class="fs-6 text-muted">RWF / mo</small></div>
            <p class="text-muted small" data-i18n="premium_plan_desc">Designed for agents and providers who want more client leads.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small space-y-2">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <strong data-i18n="prem_feat_1">Up to 20 listings per week</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="prem_feat_2">Priority search ranking</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <strong data-i18n="prem_feat_3">Instant lead notifications</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="prem_feat_4">Verified Provider Badge</span></li>
          </ul>
          <a href="?route=register" class="um-button um-button--primary w-100" data-i18n="get_premium">Upgrade to Premium</a>
        </div>
      </div>

      <!-- Super Premium Plan (5,000 RWF) -->
      <div class="col-lg-4 col-md-6">
        <div class="panel p-4 h-100 d-flex flex-column border rounded-4 bg-white shadow-sm position-relative">
          <div class="mb-3">
            <span class="badge bg-warning text-dark mb-2" data-i18n="super_plan_tag">VIP EXECUTIVE</span>
            <h3 class="fw-bold text-dark" data-i18n="super_plan_name">Super VIP Plan</h3>
            <div class="display-6 fw-bold text-dark my-2">5,000 <small class="fs-6 text-muted">RWF / mo</small></div>
            <p class="text-muted small" data-i18n="super_plan_desc">Get #1 top placement among agents and service providers in Rwanda.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small space-y-2">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <strong data-i18n="super_feat_1">Unlimited listings</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <strong data-i18n="super_feat_2">#1 Top Placement in search</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="super_feat_3">Instant lead delivery & SMS</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span data-i18n="super_feat_4">VIP Featured Badge & Dedicated Support</span></li>
          </ul>
          <a href="?route=register" class="um-button um-button--outline w-100" data-i18n="get_super">Get Super VIP</a>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       9. CONVERSION CARDS
       ========================================================================= -->
  <section class="conversion-section py-4">
    <div class="container">
      <div style="text-align: center; margin-bottom: 32px;">
        <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; color: var(--um-dark);" data-i18n="join_title">Ready to join UMUHUZA.ONLINE?</h2>
        <p style="color: var(--um-muted); font-size: 0.98rem; max-width: 520px; margin: 0 auto;" data-i18n="join_sub">Choose your role and start connecting with buyers, renters, or service seekers today.</p>
      </div>
      <div class="conversion-cards-grid">
        <div class="conversion-card agent-card">
          <div class="conversion-card-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--um-orange);" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          </div>
          <h3 data-i18n="become_agent">Become an Agent</h3>
          <p data-i18n="become_agent_desc">Sell or rent properties and reach verified buyers and renters across Rwanda</p>
          <a href="?route=register" class="um-button um-button--outline um-button--sm" data-i18n="get_started">Get started</a>
        </div>
        <div class="conversion-card">
          <div class="conversion-card-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--um-orange);" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 0-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 0-3-3l6.91-6.91a6 6 0 0 0 7.94-7.94l-3.76 3.76z"/></svg>
          </div>
          <h3 data-i18n="become_provider">Become a Service Provider</h3>
          <p data-i18n="become_provider_desc">Offer your services and receive direct requests from clients who need your expertise</p>
          <a href="?route=register" class="um-button um-button--outline um-button--sm" data-i18n="get_started">Get started</a>
        </div>
        <div class="conversion-card">
          <div class="conversion-card-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--um-orange);" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3 data-i18n="browse_connect">Browse & Connect</h3>
          <p data-i18n="browse_connect_desc">Find trusted agents, service providers, and post requests for the services you need</p>
          <a href="?route=listings" class="um-button um-button--outline um-button--sm" data-i18n="explore_now">Explore now</a>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       10. CALLOUT BANNER (Submit Request)
       ========================================================================= -->
  <section class="um-callout">
    <div>
      <h3 data-i18n="request_callout_title">Need a specific property or service right now?</h3>
      <p data-i18n="request_callout_sub">Submit your request and verified local providers and agents in Rwanda will contact you directly. No login required.</p>
    </div>
    <div>
      <button class="um-button um-button--primary" data-bs-toggle="modal" data-bs-target="#requestModal" data-i18n="submit_request_button">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        Post Request Free
      </button>
    </div>
  </section>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>