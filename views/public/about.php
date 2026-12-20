<?php include __DIR__ . '/../layouts/header.php'; ?>

<section class="container py-4 py-lg-5 about-page">
  <section class="about-intro panel p-4 p-lg-5 mb-5 bg-white rounded-4 border shadow-sm">
    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold mb-3" data-i18n="about_page_badge">ABOUT UMUHUZA.ONLINE</span>
        <h1 class="about-title fw-bold text-dark mb-3" data-i18n="about_page_title">A marketplace for property and local services in Rwanda</h1>
        <p class="text-muted-custom mb-4" data-i18n="about_page_intro">
          UMUHUZA.ONLINE connects property buyers and renters with real estate agents and local service providers across Rwanda.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="?route=listings" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold" data-i18n="about_explore_marketplace">Explore Marketplace</a>
          <a href="?route=register" class="btn btn-outline-primary px-4 py-2 rounded-3 fw-semibold" data-i18n="about_join_provider_agent">Join as Provider / Agent</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="about-mission p-4 rounded-4 bg-light border text-dark">
          <h2 class="h5 fw-bold mb-3">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2 text-primary" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span data-i18n="about_mission_title">Our mission</span>
          </h2>
          <p class="small text-muted-custom mb-0" data-i18n="about_mission_text">
            To make finding property and hiring skilled professionals in Rwanda transparent, reliable, and accessible by bringing local listings and service providers together.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="about-section mb-5" aria-labelledby="about-how-heading">
    <div class="section-header text-center mb-4">
      <span class="text-primary small fw-semibold text-uppercase" data-i18n="about_steps_badge">Simple steps</span>
      <h2 class="about-section-title fw-bold text-dark" id="about-how-heading" data-i18n="about_how_title">How UMUHUZA.ONLINE works</h2>
      <p class="text-muted-custom mb-0" data-i18n="about_how_intro">A local marketplace connecting clients, real estate agents, and service providers across Rwanda.</p>
    </div>
    <div class="row g-3">
      <div class="col-md-4">
        <article class="about-step p-4 h-100 bg-white rounded-4 border">
          <div class="about-step-number">01</div>
          <div class="about-step-icon bg-primary-subtle text-primary">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          </div>
          <h3 class="about-step-title fw-semibold mb-2 text-dark" data-i18n="about_step1_title">Search or submit a request</h3>
          <p class="text-muted-custom small mb-0" data-i18n="about_step1_text">Browse property and service listings, or send a request for what you need. Clients can submit requests without an account.</p>
        </article>
      </div>
      <div class="col-md-4">
        <article class="about-step p-4 h-100 bg-white rounded-4 border">
          <div class="about-step-number">02</div>
          <div class="about-step-icon bg-success-subtle text-success">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3 class="about-step-title fw-semibold mb-2 text-dark" data-i18n="about_step2_title">Get matched nearby</h3>
          <p class="text-muted-custom small mb-0" data-i18n="about_step2_text">Requests are matched with nearby agents and service providers based on location and the type of help needed.</p>
        </article>
      </div>
      <div class="col-md-4">
        <article class="about-step p-4 h-100 bg-white rounded-4 border">
          <div class="about-step-number">03</div>
          <div class="about-step-icon bg-warning-subtle text-warning">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.79.63 2.65a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.43-1.18a2 2 0 0 1 2.11-.45c.86.3 1.75.51 2.65.63A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <h3 class="about-step-title fw-semibold mb-2 text-dark" data-i18n="about_step3_title">Contact the provider</h3>
          <p class="text-muted-custom small mb-0" data-i18n="about_step3_text">Call or WhatsApp the agent or service provider directly from the listing, with no commission.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="about-section mb-5" aria-labelledby="about-plans-heading">
    <div class="section-header text-center mb-4">
      <span class="text-primary small fw-semibold text-uppercase" data-i18n="about_plans_badge">For providers and agents</span>
      <h2 class="about-section-title fw-bold text-dark" id="about-plans-heading" data-i18n="pricing_title">Subscription plans</h2>
      <p class="text-muted-custom mb-0" data-i18n="pricing_sub">Compare the available monthly plans. You can start with the free plan and choose an upgrade when you need it.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-lg-4 col-md-6">
        <article class="about-plan-card p-4 h-100 d-flex flex-column bg-white rounded-4 border">
          <div class="mb-3">
            <span class="badge bg-secondary mb-2" data-i18n="free_plan_tag">BASIC</span>
            <h3 class="h4 fw-bold text-dark" data-i18n="free_plan_name">Free Plan</h3>
            <div class="about-plan-price fw-bold text-dark my-2">0 <small class="fs-6 text-muted-custom" data-i18n="subscription_month">RWF / mo</small></div>
            <p class="text-muted-custom small" data-i18n="free_plan_desc">Ideal for new users getting started on the platform.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="free_feat_1">Up to 5 listings per week</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="free_feat_2">Standard search visibility</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="free_feat_3">5 free instant leads monthly</span></li>
            <li class="d-flex align-items-center gap-2 mb-2 text-muted"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg><span data-i18n="free_feat_4">Delayed leads throttling</span></li>
          </ul>
          <a href="?route=register" class="btn btn-outline-primary w-100" data-i18n="start_free">Start Free</a>
        </article>
      </div>
      <div class="col-lg-4 col-md-6">
        <article class="about-plan-card about-plan-card--featured p-4 h-100 d-flex flex-column bg-white rounded-4 border border-2 border-primary position-relative">
          <div class="position-absolute top-0 end-0 m-3"><span class="badge badge-super-premium" data-i18n="popular">MOST POPULAR</span></div>
          <div class="mb-3">
            <span class="badge bg-primary mb-2" data-i18n="premium_plan_tag">GROWTH</span>
            <h3 class="h4 fw-bold text-primary" data-i18n="premium_plan_name">Premium Plan</h3>
            <div class="about-plan-price fw-bold text-dark my-2">3,000 <small class="fs-6 text-muted-custom" data-i18n="subscription_month">RWF / mo</small></div>
            <p class="text-muted-custom small" data-i18n="premium_plan_desc">Designed for agents and providers who want more client leads.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><strong data-i18n="prem_feat_1">Up to 20 listings per week</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="prem_feat_2">Priority search ranking</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><strong data-i18n="prem_feat_3">Instant lead notifications</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="prem_feat_4">Verified Provider Badge</span></li>
          </ul>
          <a href="?route=register" class="btn btn-primary w-100 fw-semibold" data-i18n="get_premium">Upgrade to Premium</a>
        </article>
      </div>
      <div class="col-lg-4 col-md-6">
        <article class="about-plan-card p-4 h-100 d-flex flex-column bg-white rounded-4 border">
          <div class="mb-3">
            <span class="badge bg-warning text-dark mb-2" data-i18n="super_plan_tag">VIP EXECUTIVE</span>
            <h3 class="h4 fw-bold text-dark" data-i18n="super_plan_name">Super VIP Plan</h3>
            <div class="about-plan-price fw-bold text-dark my-2">5,000 <small class="fs-6 text-muted-custom" data-i18n="subscription_month">RWF / mo</small></div>
            <p class="text-muted-custom small" data-i18n="super_plan_desc">Get #1 top placement among agents and service providers in Rwanda.</p>
          </div>
          <hr />
          <ul class="list-unstyled flex-fill mb-4 small">
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><strong data-i18n="super_feat_1">Unlimited listings</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><strong data-i18n="super_feat_2">#1 Top Placement in search</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="super_feat_3">Instant lead delivery & SMS</span></li>
            <li class="d-flex align-items-center gap-2 mb-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-success" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span data-i18n="super_feat_4">VIP Featured Badge & Dedicated Support</span></li>
          </ul>
          <a href="?route=register" class="btn btn-outline-primary w-100 fw-semibold" data-i18n="get_super">Get Super VIP</a>
        </article>
      </div>
    </div>
  </section>

  <section class="about-section mb-5" aria-labelledby="about-faq-heading">
    <div class="panel p-4 p-lg-5 bg-white rounded-4 border shadow-sm">
      <div class="mb-4 border-bottom pb-3">
        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-semibold mb-1" data-i18n="about_faq_badge">HELP & KNOWLEDGE BASE</span>
        <h2 class="about-section-title fw-bold text-dark mb-1" id="about-faq-heading" data-i18n="about_faq_title">Frequently asked questions</h2>
        <p class="text-muted-custom small mb-0" data-i18n="about_faq_intro">Practical help for using the marketplace.</p>
      </div>
      <div class="accordion accordion-flush" id="faqAccordion">
        <div class="accordion-item border-bottom py-2">
          <h3 class="accordion-header" id="faqHeading1">
            <button class="accordion-button collapsed fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1" data-i18n="about_faq_q1">
              How can property owners and service providers post listings?
            </button>
          </h3>
          <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted-custom small" data-i18n="about_faq_a1">
              Register as a provider or agent, then open the Provider Dashboard and choose Post Listing. Add a title, price, province, district and sector, description, and photos. The listing is published on the marketplace.
            </div>
          </div>
        </div>
        <div class="accordion-item border-bottom py-2">
          <h3 class="accordion-header" id="faqHeading2">
            <button class="accordion-button collapsed fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2" data-i18n="about_faq_q2">
              How do I update my profile or contact details?
            </button>
          </h3>
          <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted-custom small" data-i18n="about_faq_a2">
              Sign in and open Profile Settings in your dashboard. You can update your business name, phone and WhatsApp numbers, email, location, profile photo, and password. Save your changes to update your profile and listings.
            </div>
          </div>
        </div>
        <div class="accordion-item border-bottom py-2">
          <h3 class="accordion-header" id="faqHeading3">
            <button class="accordion-button collapsed fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3" data-i18n="about_faq_q3">
              What details should I include in a request?
            </button>
          </h3>
          <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted-custom small" data-i18n="about_faq_a3">
              Select Submit Request and include your name, contact phone, location, request type, and a short description of what you need. A client account is not required.
            </div>
          </div>
        </div>
        <div class="accordion-item border-bottom py-2">
          <h3 class="accordion-header" id="faqHeading4">
            <button class="accordion-button collapsed fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4" data-i18n="about_faq_q4">
              Are providers and agents verified?
            </button>
          </h3>
          <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted-custom small" data-i18n="about_faq_a4">
              Platform administrators check account registration and phone numbers. Accounts that complete verification receive a Verified badge on their profile.
            </div>
          </div>
        </div>
        <div class="accordion-item py-2">
          <h3 class="accordion-header" id="faqHeading5">
            <button class="accordion-button collapsed fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5" data-i18n="about_faq_q5">
              Can I use UMUHUZA.ONLINE on a smartphone?
            </button>
          </h3>
          <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted-custom small" data-i18n="about_faq_a5">
              Yes. The marketplace is responsive and works on smartphones, tablets, and desktop computers.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</section>

<script src="public/assets/js/about-page.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/about-page.js') ?>"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
