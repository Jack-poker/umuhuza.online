// Marketplace UI Enhancements
document.addEventListener('DOMContentLoaded', function() {
  initMarketplaceTabs();
  initLocationAwareness();
  setupListingFiltering();
  updateNearbyDistances();
  initHeroCarousel();
  initCardActions();
  initFlagshipCategoryCards();
  initUnifiedSearch();
});

/**
 * Initialize marketplace tabs (All / Agents / Service Providers)
 */
function initMarketplaceTabs() {
  const container = document.querySelector('.marketplace-tabs');
  if (!container) return;

  // Check if tabs already initialized
  if (container.querySelector('.marketplace-tab')) return;

  const tabs = [
    { id: 'all', label: 'All', key: 'listing_filter_all', icon: '<svg class="tab-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px; vertical-align:middle;"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>' },
    { id: 'agents', label: 'Agents', key: 'listing_filter_agents', icon: '<svg class="tab-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px; vertical-align:middle;"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>' },
    { id: 'services', label: 'Service Providers', key: 'listing_filter_services', icon: '<svg class="tab-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px; vertical-align:middle;"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>' }
  ];

  tabs.forEach((tab, index) => {
    const tabEl = document.createElement('button');
    tabEl.className = `marketplace-tab ${index === 0 ? 'active' : ''}`;
    tabEl.dataset.filter = tab.id;
    tabEl.innerHTML = `${tab.icon} <span data-i18n="${tab.key}">${tab.label}</span>`;
    tabEl.addEventListener('click', (e) => filterListings(e, tab.id));
    container.appendChild(tabEl);
  });

  if (typeof window.applyMarketplaceTranslations === 'function') {
    window.applyMarketplaceTranslations(document.documentElement.lang || 'en');
  }
}

/**
 * Handle marketplace tab filtering
 */
function filterListings(event, filterType) {
  const tabs = document.querySelectorAll('.marketplace-tab');
  tabs.forEach(tab => tab.classList.remove('active'));
  event.target.closest('.marketplace-tab').classList.add('active');

  // Filter nearby listings
  const nearbyCards = document.querySelectorAll('.nearby-grid .listing-card, .um-listing-grid .um-listing-card');
  nearbyCards.forEach(card => {
    const isAgent = card.dataset.listingKind === 'agent';
    const matches = 
      filterType === 'all' ||
      (filterType === 'agents' && isAgent) ||
      (filterType === 'services' && !isAgent);

    if (matches) {
      card.classList.remove('hide-listing');
      card.style.display = '';
      // Trigger reflow for animation
      card.offsetHeight;
    } else {
      card.classList.add('hide-listing');
      card.style.display = 'none';
    }
  });

  // Filter featured listings
  const featuredCards = document.querySelectorAll('.featured-scroll .featured-card');
  featuredCards.forEach(card => {
    const isAgent = card.dataset.listingKind === 'agent';
    const matches = 
      filterType === 'all' ||
      (filterType === 'agents' && isAgent) ||
      (filterType === 'services' && !isAgent);

    if (matches) {
      card.classList.remove('hide-listing');
      card.style.display = '';
    } else {
      card.classList.add('hide-listing');
      card.style.display = 'none';
    }
  });

  // Filter providers
  const providerCards = document.querySelectorAll('.provider-grid .provider-card, .um-listing-grid .um-provider-card');
  providerCards.forEach(card => {
    const isAgent = card.dataset.listingKind === 'agent';
    const matches = 
      filterType === 'all' ||
      (filterType === 'agents' && isAgent) ||
      (filterType === 'services' && !isAgent);

    if (matches) {
      card.classList.remove('hide-listing');
      card.style.display = '';
    } else {
      card.classList.add('hide-listing');
      card.style.display = 'none';
    }
  });

  // Scroll to filtered results
  setTimeout(() => {
    const nearbySection = document.querySelector('.nearby-grid');
    if (nearbySection) {
      nearbySection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  }, 100);
}

/**
 * Initialize location awareness messaging
 */
function initLocationAwareness() {
  const locationHint = document.getElementById('locationHint');
  if (!locationHint) return;

  // Check if location card already exists
  if (document.querySelector('.location-awareness-card')) return;

  // Try to get user location using HTML5 Geolocation
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude } = position.coords;
        // Estimate location based on coordinates
        estimateRwandaLocation(latitude, longitude);
      },
      (error) => {
        showLocationDisabledMessage();
      },
      {
        enableHighAccuracy: false,
        timeout: 5000,
        maximumAge: 300000 // Cache for 5 min to avoid repeated browser prompts
      }
    );
  } else {
    showLocationDisabledMessage();
  }
}

/**
 * Estimate Rwanda location from coordinates
 */
function estimateRwandaLocation(lat, lng) {
  // Rwanda provinces with approximate centers
  const provinces = [
    { name: 'Kigali', district: 'Gasabo', lat: -1.9536, lng: 30.0605 },
    { name: 'Kigali', district: 'Nyarugenge', lat: -1.9551, lng: 30.0576 },
    { name: 'Kigali', district: 'Nyarugenge', lat: -1.9651, lng: 30.0476 },
    { name: 'Northern Province', district: 'Burera', lat: -1.6558, lng: 29.6328 },
    { name: 'Northern Province', district: 'Gicumbi', lat: -1.4911, lng: 29.7742 },
    { name: 'Southern Province', district: 'Huye', lat: -2.6000, lng: 29.7389 },
    { name: 'Southern Province', district: 'Burundi', lat: -2.3089, lng: 29.9403 },
    { name: 'Western Province', district: 'Rusizi', lat: -2.5089, lng: 29.0461 },
    { name: 'Western Province', district: 'Nyungwe', lat: -2.4520, lng: 29.3067 },
    { name: 'Eastern Province', district: 'Ngoma', lat: -2.0189, lng: 30.8258 },
    { name: 'Eastern Province', district: 'Kayonza', lat: -1.9739, lng: 30.8089 }
  ];

  // Find closest province/district
  let closest = provinces[0];
  let minDistance = calculateDistance(lat, lng, closest.lat, closest.lng);

  for (let i = 1; i < provinces.length; i++) {
    const distance = calculateDistance(lat, lng, provinces[i].lat, provinces[i].lng);
    if (distance < minDistance) {
      minDistance = distance;
      closest = provinces[i];
    }
  }

  showLocationCard(closest.name, closest.district);
  // Store in session
  sessionStorage.setItem('userLocation', JSON.stringify({
    province: closest.name,
    district: closest.district,
    lat: lat,
    lng: lng,
    timestamp: Date.now()
  }));
  updateNearbyDistances();
}

/**
 * Calculate distance between two coordinates (Haversine formula)
 */
function calculateDistance(lat1, lon1, lat2, lon2) {
  const R = 6371; // Earth radius in km
  const dLat = toRad(lat2 - lat1);
  const dLon = toRad(lon2 - lon1);
  const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
    Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

function toRad(degrees) {
  return degrees * (Math.PI / 180);
}

/**
 * Show location card with detected location
 */
function showLocationCard(province, district) {
  const locationHint = document.getElementById('locationHint');
  if (!locationHint) return;

  const card = document.createElement('div');
  card.className = 'location-awareness-card';
  card.innerHTML = `
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
      <circle cx="12" cy="10" r="3"/>
    </svg>
    <span class="location-awareness-text">
      <span data-i18n="location_browsing_near">You are browsing listings near:</span> <span class="location-name">${province} • ${district}</span>
      <br>
      <small style="opacity: 0.8;" data-i18n="location_nearest_first">Showing nearest results first</small>
    </span>
  `;

  locationHint.style.display = 'none';
  locationHint.parentNode.insertBefore(card, locationHint);
  if (typeof window.applyMarketplaceTranslations === 'function') {
    window.applyMarketplaceTranslations(document.documentElement.lang);
  }
  updateNearbyDistances();
}

/**
 * Show location disabled message
 */
function showLocationDisabledMessage() {
  const locationHint = document.getElementById('locationHint');
  if (!locationHint) return;

  const card = document.createElement('div');
  card.className = 'location-awareness-card location-disabled';
  card.innerHTML = `
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
      <path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m3.08 3.08l4.24 4.24M1 12h6m6 0h6M4.22 19.78l4.24-4.24m3.08-3.08l4.24-4.24M19 4.22l-4.24 4.24m-3.08 3.08l-4.24 4.24"/>
      <circle cx="12" cy="12" r="1"/>
    </svg>
    <span class="location-awareness-text">
      <span data-i18n="location_enable_prompt">Enable location for better recommendations</span> • <a href="#" onclick="requestLocationPermission(event)" style="color: #1E40AF; text-decoration: underline; font-weight: 700;" data-i18n="enable_now">Enable now</a>
    </span>
  `;

  locationHint.style.display = 'none';
  locationHint.parentNode.insertBefore(card, locationHint);
  if (typeof window.applyMarketplaceTranslations === 'function') {
    window.applyMarketplaceTranslations(document.documentElement.lang);
  }
  updateNearbyDistances();
}

/**
 * Request location permission
 */
window.requestLocationPermission = function(e) {
  e.preventDefault();
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude } = position.coords;
        estimateRwandaLocation(latitude, longitude);
        const disabledCard = document.querySelector('.location-awareness-card.location-disabled');
        if (disabledCard) disabledCard.remove();
      }
    );
  }
};

/**
 * Setup listing filtering data attributes
 */
function setupListingFiltering() {
  // Mark listing cards with plan tier for future filtering if needed
  const nearbyCards = document.querySelectorAll('.nearby-grid .listing-card, .um-listing-grid .um-listing-card');
  nearbyCards.forEach(card => {
    const badges = card.querySelectorAll('.badge');
    let planTier = 'standard';
    
    badges.forEach(badge => {
      const text = badge.textContent.toLowerCase();
      if (text.includes('super')) planTier = 'super-premium';
      else if (text.includes('premium')) planTier = 'premium';
    });

    card.dataset.planTier = planTier;
  });

  // Mark provider cards with type
  const providerCards = document.querySelectorAll('.provider-grid .provider-card, .um-listing-grid .um-provider-card');
  providerCards.forEach(card => {
    const serviceCategory = card.querySelector('p')?.textContent || '';
    const isAgent = serviceCategory.toLowerCase().includes('real estate') || 
                   serviceCategory.toLowerCase().includes('property');
    card.dataset.providerType = isAgent ? 'agent' : 'service';
  });
}

/**
 * Add smooth scroll behavior for section links
 */
document.addEventListener('click', function(e) {
  if (e.target.matches('.browse-all-link') || e.target.closest('.browse-all-link')) {
    const section = e.target.closest('[data-section]');
    if (section) {
      e.preventDefault();
      const sectionId = section.dataset.section;
      const targetSection = document.querySelector(`[data-section-target="${sectionId}"]`);
      if (targetSection) {
        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }
});

// Rwanda district coordinate mappings for distance estimation
const districtCoords = {
  'gasabo': { lat: -1.9328, lng: 30.1042 },
  'kicukiro': { lat: -1.9897, lng: 30.1224 },
  'nyarugenge': { lat: -1.9689, lng: 30.0607 },
  'nyagatare': { lat: -1.4285, lng: 30.3255 },
  'gatsibo': { lat: -1.6163, lng: 30.4578 },
  'kayonza': { lat: -1.9739, lng: 30.8089 },
  'rwamagana': { lat: -1.9489, lng: 30.4347 },
  'ngoma': { lat: -2.1833, lng: 30.4833 },
  'kirehe': { lat: -2.2694, lng: 30.6506 },
  'bugesera': { lat: -2.2227, lng: 30.1583 },
  'rulindo': { lat: -1.7371, lng: 30.0125 },
  'gakenke': { lat: -1.7161, lng: 29.7892 },
  'musanze': { lat: -1.5039, lng: 29.6303 },
  'burera': { lat: -1.4851, lng: 29.8083 },
  'gicumbi': { lat: -1.6122, lng: 30.1233 },
  'nyanza': { lat: -2.3524, lng: 29.7505 },
  'gisagara': { lat: -2.6174, lng: 29.8517 },
  'nyaruguru': { lat: -2.7169, lng: 29.5303 },
  'huye': { lat: -2.6000, lng: 29.7389 },
  'nyamagabe': { lat: -2.4939, lng: 29.4708 },
  'ruhango': { lat: -2.2289, lng: 29.7850 },
  'muhanga': { lat: -2.0792, lng: 29.7547 },
  'kamonyi': { lat: -1.9961, lng: 29.9867 },
  'karongi': { lat: -2.1611, lng: 29.3394 },
  'rutsiro': { lat: -1.9286, lng: 29.3242 },
  'rubavu': { lat: -1.6917, lng: 29.3514 },
  'nyabihu': { lat: -1.6500, lng: 29.4833 },
  'ngororero': { lat: -1.9792, lng: 29.6253 },
  'rusizi': { lat: -2.4833, lng: 28.9000 },
  'nyamasheke': { lat: -2.3619, lng: 29.1417 }
};

/**
 * Calculate actual distances from user coordinate to listing coordinate
 */
function updateNearbyDistances() {
  const userLocationStr = sessionStorage.getItem('userLocation');
  const targetCards = document.querySelectorAll('.nearby-grid .listing-card, .um-listing-grid .um-listing-card, .um-provider-card');
  const translate = (key, fallback) => (
    typeof window.marketplaceTranslate === 'function' ? window.marketplaceTranslate(key) : fallback
  );
  const distanceText = (key, fallback, distance) => translate(key, fallback).replace('{distance}', distance);

  if (!userLocationStr) {
    targetCards.forEach((card) => {
      let badge = card.querySelector('.badge-near-you');
      if (badge && (!badge.textContent.trim() || badge.textContent.includes('km'))) {
        badge.textContent = translate('distance_unavailable', 'Distance unavailable');
      }
    });
    return;
  }

  try {
    const userLocation = JSON.parse(userLocationStr);
    if (!userLocation || !userLocation.lat || !userLocation.lng) {
      targetCards.forEach((card) => {
        let badge = card.querySelector('.badge-near-you');
        if (badge) badge.textContent = translate('distance_unavailable', 'Distance unavailable');
      });
      return;
    }

    targetCards.forEach((card) => {
      const province = (card.dataset.province || '').trim().toLowerCase();
      const district = (card.dataset.district || '').trim().toLowerCase();

      let destCoords = null;
      let isExact = false;

      // Priority 1: Exact provider / listing GPS coordinates if available
      const exactLat = parseFloat(card.dataset.latitude);
      const exactLng = parseFloat(card.dataset.longitude);
      if (!isNaN(exactLat) && !isNaN(exactLng) && (exactLat !== 0 || exactLng !== 0)) {
        destCoords = { lat: exactLat, lng: exactLng };
        isExact = true;
      }

      // Priority 2: District centroid match
      if (!destCoords && district) {
        for (const [key, coords] of Object.entries(districtCoords)) {
          if (district.includes(key) || key.includes(district)) {
            destCoords = coords;
            break;
          }
        }
      }

      // Priority 3: Fallback to province center
      if (!destCoords && province) {
        if (province.includes('kigali')) {
          destCoords = { lat: -1.9536, lng: 30.0605 };
        } else if (province.includes('north')) {
          destCoords = { lat: -1.5, lng: 30.0 };
        } else if (province.includes('south')) {
          destCoords = { lat: -2.4, lng: 29.7 };
        } else if (province.includes('west')) {
          destCoords = { lat: -2.1, lng: 29.3 };
        } else if (province.includes('east')) {
          destCoords = { lat: -1.9, lng: 30.6 };
        }
      }

      let badge = card.querySelector('.badge-near-you');
      if (!badge) {
        const pills = card.querySelector('.um-provider-card__pills') || card.querySelector('.um-listing-card__pills');
        if (pills) {
          badge = document.createElement('span');
          badge.className = 'um-badge um-badge--category badge-near-you';
          pills.appendChild(badge);
        }
      }

      if (badge) {
        if (destCoords) {
          const distance = calculateDistance(userLocation.lat, userLocation.lng, destCoords.lat, destCoords.lng);
          if (isExact) {
            if (distance < 1.0) {
              badge.textContent = translate('distance_nearby_under_1km', 'Nearby (< 1 km)');
            } else {
              const distanceValue = distance < 10 ? distance.toFixed(1) : Math.round(distance);
              badge.textContent = distanceText('distance_km_away', 'About {distance} km away', distanceValue);
            }
          } else {
            // District centroid estimate
            if (distance < 2) {
              badge.textContent = translate('distance_nearby_same_area', 'Nearby (same area)');
            } else {
              badge.textContent = distanceText('distance_km_estimated', 'About {distance} km (estimated)', Math.round(distance));
            }
          }
        } else {
          badge.textContent = translate('distance_unavailable', 'Distance unavailable');
        }
      }
    });
  } catch (err) {
    console.error('Error updating nearby distances:', err);
  }
}

// Initialize when DOM is ready
console.log('[UMUHUZA] Marketplace UI initialized');


/**
 * Initialize hero slider auto-rotation, keyboard, touch swipe & dots
 */
function initHeroCarousel() {
  const heroEl = document.querySelector('.um-hero') || document.getElementById('umHeroSlider');
  const slides = document.querySelectorAll('.um-hero__slide');
  const dotsContainer = document.querySelector('.um-hero__dots');
  if (!slides.length || !heroEl) return;

  let current = 0;
  let timer = null;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Make hero container keyboard accessible
  heroEl.setAttribute('tabindex', '0');
  heroEl.setAttribute('role', 'region');
  heroEl.setAttribute('aria-label', 'Featured listings carousel');

  if (dotsContainer && !dotsContainer.children.length) {
    slides.forEach((_, idx) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'um-hero__dot' + (idx === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
      dot.addEventListener('click', (e) => {
        e.stopPropagation();
        goToSlide(idx);
        resetTimer();
      });
      dotsContainer.appendChild(dot);
    });
  }

  const dots = dotsContainer ? dotsContainer.querySelectorAll('.um-hero__dot') : [];

  function goToSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle('active', i === index);
    });
    dots.forEach((d, i) => {
      d.classList.toggle('active', i === index);
    });
    current = index;
  }

  function nextSlide() {
    goToSlide((current + 1) % slides.length);
  }

  function prevSlide() {
    goToSlide((current - 1 + slides.length) % slides.length);
  }

  function resetTimer() {
    if (timer) clearInterval(timer);
    // Respect reduced motion preference, tab visibility, and don't auto-rotate if single slide
    if (!prefersReducedMotion && !document.hidden && slides.length > 1) {
      timer = setInterval(nextSlide, 5000);
    }
  }

  // Pause carousel when tab is in background to prevent queued animations
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      if (timer) clearInterval(timer);
    } else {
      resetTimer();
    }
  });

  // Keyboard navigation when hero is focused
  heroEl.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') {
      e.preventDefault();
      nextSlide();
      resetTimer();
    } else if (e.key === 'ArrowLeft') {
      e.preventDefault();
      prevSlide();
      resetTimer();
    }
  });

  // Pause on hover
  heroEl.addEventListener('mouseenter', () => {
    if (timer) clearInterval(timer);
  });
  heroEl.addEventListener('mouseleave', () => {
    resetTimer();
  });

  // Touch swipe support
  let touchStartX = 0;
  let touchEndX = 0;
  heroEl.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });

  heroEl.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    if (touchEndX < touchStartX - 45) {
      // Swipe left -> next
      nextSlide();
      resetTimer();
    } else if (touchEndX > touchStartX + 45) {
      // Swipe right -> prev
      prevSlide();
      resetTimer();
    }
  }, { passive: true });

  resetTimer();
}

/**
 * Initialize Like & Share card action listeners
 */
function initCardActions() {
  document.addEventListener('click', function(e) {
    // Like toggle
    const likeBtn = e.target.closest('.um-like-btn');
    if (likeBtn) {
      e.preventDefault();
      e.stopPropagation();
      likeBtn.classList.toggle('liked');
      const isLiked = likeBtn.classList.contains('liked');
      const svg = likeBtn.querySelector('svg');
      if (svg) {
        svg.setAttribute('fill', isLiked ? '#ef4444' : 'none');
      }
      showToast(isLiked ? 'Saved to your favorites!' : 'Removed from favorites');
      
      const listingId = likeBtn.dataset.id;
      if (listingId && window.fetch) {
        // Send listing_id matching index.php:440
        fetch('?route=api-like-toggle&listing_id=' + encodeURIComponent(listingId) + '&id=' + encodeURIComponent(listingId), {
          method: 'POST',
          credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
          if (data && data.success) {
            if (typeof data.liked === 'boolean') {
              likeBtn.classList.toggle('liked', data.liked);
              const svg = likeBtn.querySelector('svg');
              if (svg) svg.setAttribute('fill', data.liked ? '#ef4444' : 'none');
            }
            if (typeof data.count === 'number') {
              const card = likeBtn.closest('.um-listing-card, .listing-card');
              if (card) {
                card.querySelectorAll('.like-count-value').forEach(el => {
                  el.textContent = data.count;
                });
              }
            }
          }
        })
        .catch(() => {});
      }
    }

    // Share button
    const shareBtn = e.target.closest('.um-share-btn');
    if (shareBtn) {
      e.preventDefault();
      e.stopPropagation();
      const rawUrl = shareBtn.dataset.url || window.location.href;
      // Convert relative URL to full absolute URL
      const shareUrl = rawUrl.startsWith('http') 
        ? rawUrl 
        : (window.location.origin + (rawUrl.startsWith('/') ? '' : '/') + rawUrl);
      const shareTitle = shareBtn.dataset.title || 'UMUHUZA Marketplace';

      if (navigator.share) {
        navigator.share({
          title: shareTitle,
          url: shareUrl
        }).catch(() => {});
      } else if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareUrl).then(() => {
          showToast('Link copied to clipboard!');
        }).catch(() => {
          copyFallback(shareUrl);
        });
      } else {
        copyFallback(shareUrl);
      }
    }
  });
}

function showToast(message) {
  let toast = document.querySelector('.um-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'um-toast';
    document.body.appendChild(toast);
  }
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(toast._timeout);
  toast._timeout = setTimeout(() => {
    toast.classList.remove('show');
  }, 2600);
}

function copyFallback(text) {
  const input = document.createElement('input');
  input.value = text;
  document.body.appendChild(input);
  input.select();
  try {
    document.execCommand('copy');
    showToast('Link copied to clipboard!');
  } catch (err) {
    showToast('Sharing: ' + text);
  }
  document.body.removeChild(input);
}


/**
 * Flagship category cards interactive click and filter
 */
function initFlagshipCategoryCards() {
  const cardRealEstate = document.getElementById('cardRealEstate');
  const cardServices = document.getElementById('cardServices');
  const cardTransport = document.getElementById('cardTransport');
  const realEstateWrap = document.getElementById('realEstateFiltersWrap');
  const servicesWrap = document.getElementById('servicesFiltersWrap');
  const transportWrap = document.getElementById('transportFiltersWrap');
  const categorySelect = document.getElementById('mainSearchCategory');

  if (!cardRealEstate || !cardServices) return;

  const allCards = [cardRealEstate, cardServices, cardTransport].filter(Boolean);
  const allWraps = [realEstateWrap, servicesWrap, transportWrap].filter(Boolean);

  function hideAllWraps() {
    allWraps.forEach(w => { if (w) w.style.display = 'none'; });
  }
  function deactivateAllCards() {
    allCards.forEach(c => { c.classList.remove('active'); c.setAttribute('aria-expanded', 'false'); });
  }

  function selectCategory(type) {
    deactivateAllCards();
    hideAllWraps();
    if (type === 'realestate') {
      cardRealEstate.classList.add('active');
      cardRealEstate.setAttribute('aria-expanded', 'true');
      if (realEstateWrap) realEstateWrap.style.display = 'flex';
      if (categorySelect) categorySelect.value = 'Real Estate';
      filterHomepageCards('agent');
    } else if (type === 'services') {
      cardServices.classList.add('active');
      cardServices.setAttribute('aria-expanded', 'true');
      if (servicesWrap) servicesWrap.style.display = 'flex';
      if (categorySelect) categorySelect.value = 'Services';
      filterHomepageCards('service');
    } else if (type === 'transport') {
      if (cardTransport) {
        cardTransport.classList.add('active');
        cardTransport.setAttribute('aria-expanded', 'true');
      }
      if (transportWrap) transportWrap.style.display = 'flex';
      if (categorySelect) categorySelect.value = 'Logistics';
      filterHomepageCards('transport');
    }
  }

  // Intercept category sub-pills to filter in-place without page navigation
  const subPills = document.querySelectorAll('.um-category-pill');
  subPills.forEach(pill => {
    pill.addEventListener('click', function(e) {
      e.preventDefault();
      const wrap = pill.closest('.um-category-pills');
      if (wrap) {
        wrap.querySelectorAll('.um-category-pill').forEach(p => p.classList.remove('active'));
      }
      pill.classList.add('active');
      const subfilter = pill.dataset.subfilter || 'all';
      applySubfilter(subfilter);
    });
  });

  function applySubfilter(sub) {
    const cards = document.querySelectorAll('.um-listing-card');
    let visibleCount = 0;

    cards.forEach(card => {
      card.classList.add('filter-applied');
      const kind = card.dataset.listingKind || '';
      const cat = (card.dataset.category || '').toLowerCase();
      const sCat = (card.dataset.serviceCategory || '').toLowerCase();
      const propType = (card.dataset.propertyType || '').toLowerCase();
      const purpose = (card.dataset.listingPurpose || '').toLowerCase();
      const title = (card.dataset.title || '').toLowerCase();
      const desc = (card.dataset.description || '').toLowerCase();

      let match = false;

      if (sub === 'all' || sub === 'all_realestate') {
        match = (kind === 'agent' || cat.includes('real estate') || cat.includes('property'));
      } else if (sub === 'all_services') {
        match = (kind === 'service' && !cat.includes('real estate') && !cat.includes('property'));
      } else if (sub === 'all_transport') {
        match = (sCat.includes('taxi') || sCat.includes('courier') || sCat.includes('transport') || sCat.includes('moving') || cat.includes('transport') || cat.includes('logistics'));
      } else if (sub === 'house') {
        // Structured property_type takes absolute priority
        if (propType) {
          match = (propType === 'house');
        } else {
          // Fallback only for unclassified legacy records; reject if title mentions apartment
          match = (title.includes('house') && !title.includes('apartment'));
        }
      } else if (sub === 'apartment') {
        // Structured property_type takes absolute priority
        if (propType) {
          match = (propType === 'apartment');
        } else {
          // Fallback only for unclassified legacy records; reject if title mentions house
          match = (title.includes('apartment') && !title.includes('house'));
        }
      } else if (sub === 'land') {
        if (propType) {
          match = (propType === 'land');
        } else {
          match = (title.includes('land') || title.includes('plot'));
        }
      } else if (sub === 'commercial') {
        if (propType) {
          match = (propType === 'commercial' || propType === 'commercial property');
        } else {
          match = (title.includes('commercial') || title.includes('office'));
        }
      } else if (sub === 'rent') {
        if (purpose) {
          match = (purpose.includes('rent'));
        } else {
          match = (title.includes('for rent') || title.includes('to rent'));
        }
      } else if (sub === 'buy') {
        if (purpose) {
          match = (purpose.includes('sale') || purpose.includes('buy'));
        } else {
          match = (title.includes('for sale') || title.includes('for buy'));
        }
      } else if (sub === 'plumbing') {
        match = (cat.includes('plumb') || sCat.includes('plumb') || title.includes('plumb'));
      } else if (sub === 'electrical') {
        match = (cat.includes('electr') || sCat.includes('electr') || title.includes('electr'));
      } else if (sub === 'construction') {
        match = (cat.includes('construct') || sCat.includes('construct') || title.includes('construct') || title.includes('renovat'));
      } else if (sub === 'technical') {
        match = (cat.includes('tech') || sCat.includes('tech') || cat.includes('repair') || sCat.includes('mechanic'));
      } else if (sub === 'logistics') {
        match = (cat.includes('transport') || cat.includes('logistics') || sCat.includes('transport'));
      } else if (sub === 'general') {
        match = (kind === 'service');
      } else if (sub === 'moto_taxi') {
        match = (sCat === 'moto_taxi' || title.includes('moto'));
      } else if (sub === 'cab_taxi') {
        match = (sCat === 'cab_taxi' || title.includes('taxi') || title.includes('cab'));
      } else if (sub === 'courier_delivery') {
        match = (sCat === 'courier_delivery' || title.includes('delivery') || title.includes('courier'));
      } else if (sub === 'goods_transport') {
        match = (sCat === 'goods_transport' || title.includes('cargo') || title.includes('goods'));
      } else if (sub === 'moving') {
        match = (sCat === 'moving' || title.includes('mov'));
      }

      card.style.display = match ? '' : 'none';
      card.classList.toggle('hide-listing', !match);
      if (match) visibleCount++;
    });

    // Handle empty state
    const grid = document.getElementById('mainListingGrid');
    if (grid) {
      let emptyMsg = grid.querySelector('.um-empty-filter-state');
      if (visibleCount === 0) {
        if (!emptyMsg) {
          emptyMsg = document.createElement('div');
          emptyMsg.className = 'um-empty-filter-state';
          emptyMsg.innerHTML = '<p style="font-weight:600;color:#64748b;margin-bottom:8px;">No listings found for this category filter.</p><button type="button" class="um-button um-button--outline" onclick="document.querySelector(\'[data-subfilter^=all]\')?.click()">Show All Listings</button>';
          grid.appendChild(emptyMsg);
        }
        emptyMsg.style.display = '';
      } else if (emptyMsg) {
        emptyMsg.style.display = 'none';
      }
    }
  }

  cardRealEstate.addEventListener('click', () => selectCategory('realestate'));
  cardRealEstate.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectCategory('realestate'); }
  });

  cardServices.addEventListener('click', () => selectCategory('services'));
  cardServices.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectCategory('services'); }
  });

  if (cardTransport) {
    cardTransport.addEventListener('click', () => selectCategory('transport'));
    cardTransport.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectCategory('transport'); }
    });
  }
}

function filterHomepageCards(kind) {
  // Mark cards to suppress jerky re-animation on filter switch
  document.querySelectorAll('.listing-card, .um-listing-card, .provider-card, .um-provider-card').forEach(function(c) {
    c.classList.add('filter-applied');
  });
  const transportCategories = ['moto_taxi', 'cab_taxi', 'courier_delivery', 'goods_transport', 'moving'];
  const cards = document.querySelectorAll('.um-listing-card');
  cards.forEach(card => {
    const cardKind = card.dataset.listingKind;
    const cardCat  = (card.dataset.serviceCategory || card.dataset.category || '').toLowerCase();
    let show = false;
    if (!kind || kind === 'all') {
      show = true;
    } else if (kind === 'transport') {
      const isTransportCat = transportCategories.includes(cardCat) || 
                             cardCat.includes('transport') || 
                             cardCat.includes('logistics') || 
                             cardCat.includes('moving');
      show = isTransportCat || (cardKind === 'service' && isTransportCat);
    } else if (cardKind === kind) {
      show = true;
    }
    card.style.display = show ? '' : 'none';
    card.classList.toggle('hide-listing', !show);
  });

  // Filter provider cards
  const providerCards = document.querySelectorAll('.um-provider-card');
  providerCards.forEach(pCard => {
    const pKind = pCard.dataset.providerType || pCard.dataset.listingKind;
    const pCat  = (pCard.dataset.serviceCategory || '').toLowerCase();
    let showP = false;
    if (!kind || kind === 'all') {
      showP = true;
    } else if (kind === 'agent') {
      showP = (pKind === 'agent');
    } else if (kind === 'transport') {
      showP = transportCategories.includes(pCat) || 
              pCat.includes('transport') || 
              pCat.includes('moving') || 
              pCat.includes('moto') || 
              pCat.includes('taxi') || 
              pCat.includes('courier');
    } else if (kind === 'services' || kind === 'service') {
      showP = (pKind === 'service');
    }
    pCard.style.display = showP ? '' : 'none';
  });

  const providersSection = document.querySelector('[data-section="providers"]');
  if (providersSection) {
    providersSection.style.display = (kind === 'agent') ? 'none' : '';
  }
}

/**
 * Initialize single unified search interface (Province -> District cascade, live filtering & Clear Filters)
 */
function initUnifiedSearch() {
  const searchForm = document.getElementById('mainSearchForm');
  const provinceSelect = document.getElementById('searchProvince');
  const districtSelect = document.getElementById('searchDistrict');
  const clearBtn = document.getElementById('clearSearchFilters');
  const keywordInput = document.getElementById('mainSearchKeyword');
  const categorySelect = document.getElementById('mainSearchCategory');
  const priceInput = document.getElementById('mainSearchPrice');

  if (provinceSelect && districtSelect) {
    provinceSelect.addEventListener('change', function() {
      const selectedOpt = provinceSelect.options[provinceSelect.selectedIndex];
      const provId = selectedOpt ? selectedOpt.dataset.id : '';
      const provName = provinceSelect.value;

      districtSelect.innerHTML = '<option value="">Any District</option>';

      if (provId) {
        fetch('?route=api-locations&type=districts&parent_id=' + encodeURIComponent(provId))
          .then(res => res.json())
          .then(districts => {
            if (Array.isArray(districts)) {
              districts.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.name;
                opt.textContent = d.name;
                districtSelect.appendChild(opt);
              });
            }
          })
          .catch(() => {});
      }
      applyUnifiedFilter();
    });

    districtSelect.addEventListener('change', applyUnifiedFilter);
  }

  if (keywordInput) keywordInput.addEventListener('input', applyUnifiedFilter);
  if (categorySelect) categorySelect.addEventListener('change', applyUnifiedFilter);
  if (priceInput) priceInput.addEventListener('input', applyUnifiedFilter);

  if (clearBtn) {
    clearBtn.addEventListener('click', function(e) {
      e.preventDefault();
      if (searchForm) {
        searchForm.reset();
      }
      if (keywordInput) keywordInput.value = '';
      if (categorySelect) categorySelect.value = '';
      if (provinceSelect) provinceSelect.value = '';
      if (priceInput) priceInput.value = '';
      if (districtSelect) districtSelect.innerHTML = '<option value="">Any District</option>';
      
      // Unhide all listings and restore normal view
      const cards = document.querySelectorAll('.um-listing-card');
      cards.forEach(c => {
        c.style.display = '';
        c.classList.remove('hide-listing');
      });

      const providerCards = document.querySelectorAll('.um-provider-card');
      providerCards.forEach(c => {
        c.style.display = '';
        c.classList.remove('hide-listing');
      });

      const providersSection = document.querySelector('[data-section="providers"]');
      if (providersSection) {
        providersSection.style.display = '';
      }

      showToast('Filters cleared');
    });
  }

  function applyUnifiedFilter() {
    const keyword = (keywordInput?.value || '').trim().toLowerCase();
    const category = (categorySelect?.value || '').trim().toLowerCase();
    const province = (provinceSelect?.value || '').trim().toLowerCase();
    const district = (districtSelect?.value || '').trim().toLowerCase();
    const maxPrice = parseFloat(priceInput?.value || '0');

    const cards = document.querySelectorAll('.um-listing-card');
    cards.forEach(card => {
      let visible = true;
      const cardText = card.textContent.toLowerCase();
      const cardProv = (card.dataset.province || '').toLowerCase();
      const cardDist = (card.dataset.district || '').toLowerCase();
      const cardKind = card.dataset.listingKind;

      if (keyword && !cardText.includes(keyword)) visible = false;
      if (province && !cardProv.includes(province) && !cardText.includes(province)) visible = false;
      if (district && !cardDist.includes(district) && !cardText.includes(district)) visible = false;
      if (category) {
        if (category.includes('real estate') && cardKind !== 'agent') visible = false;
        if (category.includes('service') && cardKind !== 'service') visible = false;
      }

      if (visible) {
        card.style.display = '';
        card.classList.remove('hide-listing');
      } else {
        card.style.display = 'none';
        card.classList.add('hide-listing');
      }
    });
  }
}


/**
 * Incremental in-place live updates for marketplace feed (no reload required)
 */
function initMarketplaceLiveUpdates() {
  let currentSig = "";
  let liveTimer = null;
  let isFetching = false;

  function getCardListingId(card) {
    if (!card) return null;
    if (card.dataset && card.dataset.id) {
      return parseInt(card.dataset.id, 10);
    }
    const link = card.querySelector('a[href*="route=listing"]');
    if (link) {
      const href = link.href || (typeof link.getAttribute === "function" ? link.getAttribute("href") : "") || "";
      const m = href.match(/id=(\d+)/);
      if (m) return parseInt(m[1], 10);
    }
    return null;
  }

  function updateGridInPlace(newListings) {
    const grid = document.getElementById("mainListingGrid");
    if (!grid || !Array.isArray(newListings)) return;

    const newIds = new Set(newListings.map(item => item.id));
    let hasMutations = false;

    // 1. Remove listings that are no longer eligible / active / approved
    const existingCards = grid.querySelectorAll(".um-listing-card");
    existingCards.forEach(card => {
      const cardId = getCardListingId(card);
      if (cardId && !newIds.has(cardId)) {
        card.remove();
        hasMutations = true;
      }
    });

    // 2. Insert new listings or update changed listings in place
    newListings.forEach(item => {
      let existingCard = null;
      grid.querySelectorAll(".um-listing-card").forEach(c => {
        if (getCardListingId(c) === item.id) {
          existingCard = c;
        }
      });

      const temp = document.createElement("div");
      temp.innerHTML = (item.html || "").trim();
      const freshCard = temp.firstElementChild;
      if (!freshCard) return;

      freshCard.classList.add("filter-applied");

      if (!existingCard) {
        // Newly added / approved listing
        grid.appendChild(freshCard);
        hasMutations = true;
      } else {
        // Check if content, price, title, category, or badges changed
        if (existingCard.innerHTML !== freshCard.innerHTML ||
            existingCard.dataset.title !== freshCard.dataset.title ||
            existingCard.dataset.category !== freshCard.dataset.category ||
            existingCard.dataset.propertyType !== freshCard.dataset.propertyType ||
            existingCard.dataset.listingPurpose !== freshCard.dataset.listingPurpose ||
            existingCard.dataset.planTier !== freshCard.dataset.planTier ||
            existingCard.dataset.province !== freshCard.dataset.province ||
            existingCard.dataset.district !== freshCard.dataset.district) {
          
          existingCard.className = freshCard.className;
          for (const key in freshCard.dataset) {
            existingCard.dataset[key] = freshCard.dataset[key];
          }
          existingCard.innerHTML = freshCard.innerHTML;
          hasMutations = true;
        }
      }
    });

    // 3. Ensure DOM child order strictly matches subscription-ranking order
    newListings.forEach(item => {
      grid.querySelectorAll(".um-listing-card").forEach(card => {
        if (getCardListingId(card) === item.id) {
          grid.appendChild(card); // appendChild moves node without recreation
        }
      });
    });

    // 4. Reapply active filters so newly added/updated cards match active filter
    const activeSubPill = document.querySelector(".um-subfilter-pill.active");
    const activeSub = activeSubPill ? activeSubPill.dataset.subfilter : "all";
    if (typeof applySubfilter === "function") {
      applySubfilter(activeSub);
    }

    // 5. Non-blocking informative toast (zero clicks, zero reloads required)
    if (hasMutations) {
      showLiveToast();
    }
  }

  function showLiveToast() {
    let notice = document.getElementById("umLiveUpdateNotice");
    if (!notice) {
      notice = document.createElement("div");
      notice.id = "umLiveUpdateNotice";
      notice.style.cssText = "position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#0f172a;color:#fff;padding:8px 18px;border-radius:999px;box-shadow:0 8px 24px rgba(0,0,0,0.25);z-index:9999;font-size:0.84rem;display:flex;align-items:center;gap:10px;pointer-events:none;transition:opacity 0.4s ease;opacity:0;";
      document.body.appendChild(notice);
    }
    notice.innerHTML = "<span style=\"display:inline-block;width:8px;height:8px;border-radius:50%;background:#22c55e;\"></span><span>Marketplace updated live</span>";
    notice.style.opacity = "1";
    setTimeout(() => {
      if (notice) notice.style.opacity = "0";
    }, 3500);
  }

  function checkLive() {
    if (document.hidden || isFetching) return;
    isFetching = true;

    const url = "?route=api-marketplace-live" + (currentSig ? "&sig=" + encodeURIComponent(currentSig) : "");
    fetch(url)
      .then(r => {
        if (!r.ok) throw new Error(`Marketplace live update returned ${r.status}`);
        return r.json();
      })
      .then(data => {
        isFetching = false;
        if (!data) return;
        if (!currentSig && data.signature) {
          currentSig = data.signature;
          return;
        }
        if (data.has_changed) {
          currentSig = data.signature;
          if (Array.isArray(data.listings)) {
            updateGridInPlace(data.listings);
          }
        }
      })
      .catch(error => {
        isFetching = false;
        console.error("Marketplace live update failed:", error);
      });
  }

  // Initial signature fetch
  checkLive();
  liveTimer = setInterval(checkLive, 30000);

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
      if (liveTimer) clearInterval(liveTimer);
    } else {
      checkLive();
      liveTimer = setInterval(checkLive, 30000);
    }
  });
}

// Call on DOM ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initMarketplaceLiveUpdates);
} else {
  initMarketplaceLiveUpdates();
}
