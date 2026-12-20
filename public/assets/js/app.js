document.addEventListener('DOMContentLoaded', function () {
  const translations = {
    en: {
      register_intro: 'Start as an agent or service provider and manage listings professionally.',
      welcome_back: 'Welcome back',
      provider_workspace: 'Provider workspace',
      dashboard_title: 'Your marketplace dashboard',
      dashboard_sub: 'Track your plan, publish fresh listings, and respond to new leads faster.',
      view_marketplace: 'View marketplace',
      real_estate: 'Real Estate',
      services: 'Services',
      requests: 'Requests',
      post_listing: 'Post Listing',
      alerts: 'Alerts',
      logout: 'Logout',
      home: 'Home',
      listings: 'Listings',
      request: 'Request',
      profile: 'Profile',
      about: 'About',
      admin: 'Admin',
      submit_request: 'Submit request',
      provider_registration: 'Provider Registration',
      login_title: 'Welcome back to UMUHUZA.ONLINE',
      login_intro: 'Find verified agents, premium listings, and fresh leads in one bright, trusted marketplace.',
      login_chip_verified: 'Verified agents',
      login_chip_fast: 'Fast matching',
      login_chip_premium: 'Premium visibility',
      login_heading: 'Login to your marketplace account',
      login_sub: 'Use your phone number or email and continue where you left off.',
      login_badge: 'Secure',
      login_identifier: 'Phone or email',
      login_password: 'Password',
      login_remember: 'Remember me',
      login_forgot: 'Forgot password?',
      login_cta: 'Login & explore marketplace',
      login_no_account: 'No account yet?',
      login_create: 'Create one here',
      find_fast: 'Find fast',
      search_heading: 'Search properties and trusted services',
      search_subtitle: 'Compact filters designed for quick marketplace discovery.',
      quick_filters: 'Quick filters',
      location_label: 'Location',
      location_placeholder: 'Kigali, Southern...',
      category_label: 'Category',
      category_placeholder: 'Real Estate, Services...',
      price_label: 'Price',
      price_placeholder: 'Under 50M, 100M+',
      keyword_label: 'Keyword',
      keyword_placeholder: 'House, repair, agent...',
      search_button: 'Search',
      search_placeholder: 'Search homes, services, providers',
      location_hint: 'Auto-detecting your location for nearby listings...',
      about_heading: 'About UMUHUZA.ONLINE',
      about_title: 'A trusted marketplace for homes, services, and verified providers in Rwanda.',
      about_text_1: 'UMUHUZA.ONLINE helps buyers, renters, agents, and service providers discover trusted properties and local services in one clean digital space. From home listings to repair and business support, everything is organized for quick, reliable discovery.',
      about_text_2: 'Our goal is simple: make local finding easier, faster, and more trustworthy for everyone in Rwanda.',
      verified_providers: 'Verified providers',
      verified_providers_text: 'Reliable agents and service teams ready to respond.',
      nearby_results: 'Nearby results',
      nearby_results_text: 'Location-aware suggestions help you reach the right people faster.',
      simple_flow: 'Simple flow',
      simple_flow_text: 'Browse, request, and connect without confusing steps.',
      nearby_section_title: 'Nearby results',
      nearby_section_sub: 'Closest agents and listings sorted by proximity.',
      live_location_suggestions: 'Live location suggestions',
      featured_listings_title: 'Featured listings',
      featured_listings_sub: 'Premium and boosted picks prioritized for visibility.',
      browse_all: 'Browse all',
      top_rated_providers_title: 'Top rated providers',
      top_rated_providers_sub: 'Verified profiles ranked by local rating and activity.',
      fresh_provider_suggestions: 'Fresh provider suggestions',
      recent_activity_title: 'Recent activity feed',
      recent_activity_sub: 'New listings and live requests from the marketplace.',
      infinite_feed_ready: 'Infinite feed ready',
      trending_services_title: 'Trending services',
      trending_services_sub: 'Auto-generated from request demand and market activity.',
      request_callout_title: 'Request a service or property',
      request_callout_sub: 'No login required. Submit your request and trusted providers in Rwanda will contact you directly.',
      submit_request_button: 'Submit request',
      request_form_title: 'Request form',
      request_form_sub: 'Fast, public, and no login required',
      full_name: 'Full name',
      phone_number: 'Phone number',
      whatsapp: 'WhatsApp',
      request_type: 'Request type',
      province: 'Province',
      district: 'District',
      budget: 'Budget',
      describe_need: 'Describe your need',
      send_request: 'Send request',
      call: 'Call',
      view_details: 'View details',
      tagline: 'Connecting People & Services',
      filter_all: 'All',
      filter_agents: 'Agents',
      filter_services: 'Service Providers',
      about_eyebrow: 'About our system',
      about_main_title: 'A simple marketplace that keeps Rwanda connected',
      about_main_desc: 'Our platform brings property listings, trusted service providers, and request submissions into one clear flow so buyers, renters, agents, and local businesses can find what they need faster.',
      about_card1_title: 'Fast discovery',
      about_card1_desc: 'Search by location, category, price, or keyword without complicated steps.',
      about_card2_title: 'Trusted local providers',
      about_card2_desc: 'See verified profiles, ratings, and direct contact options for quick follow-up.',
      about_card3_title: 'Simple request flow',
      about_card3_desc: 'Submit a request in seconds and connect with the right people around Rwanda.',
      about_why_title: 'Why it works well',
      about_why_1: 'Responsive layout for desktop, tablet, and mobile.',
      about_why_2: 'Clear sections for listings, requests, and provider discovery.',
      about_why_3: 'Designed to keep the system easy to scan and use.',
      hero_verified_agents: 'Verified Agents',
      hero_verified_providers: 'Verified Service Providers',
      hero_secure_marketplace: 'Secure Marketplace',
      hero_fast_requests: 'Fast Requests',
      badge_verified: 'Verified',
      premium_visibility: 'Premium visibility',
      marketplace_trusted: 'Marketplace trusted',
      recent_activity_sub: 'New listings and live requests from the community.',
      join_title: 'Ready to join UMUHUZA.ONLINE?',
      join_sub: 'Choose your role and start connecting with buyers, renters, or service seekers today.',
      become_agent: 'Become an Agent',
      become_agent_desc: 'Sell or rent properties and reach verified buyers and renters across Rwanda',
      get_started: 'Get started',
      become_provider: 'Become a Service Provider',
      become_provider_desc: 'Offer your services and receive direct requests from clients who need your expertise',
      browse_connect: 'Browse & Connect',
      browse_connect_desc: 'Find trusted agents, service providers, and post requests for the services you need',
      explore_now: 'Explore now',
      footer_about_title: 'About UMUHUZA.ONLINE',
      footer_about_desc: 'UMUHUZA.ONLINE is a local property and service platform that helps buyers, renters, agents, and service providers discover trusted opportunities, request help, and connect faster in Rwanda.',
      quick_links: 'Quick Links',
      provider_registration_link: 'Provider Registration',
      contact: 'Contact',
      terms_privacy: 'Terms & Privacy',
      badge_new: 'New',
      how_it_works_badge: 'SIMPLE & INSTANT',
      how_it_works_title: 'How UMUHUZA.ONLINE Works',
      how_it_works_sub: 'Connecting service providers, real estate agents, and clients fast and reliably across Rwanda.',
      step1_title: '1. Submit request or search',
      step1_desc: 'Search properties or submit a service request in seconds. No login required.',
      step2_title: '2. Instant local matching',
      step2_desc: 'Our system routes your request directly to verified providers and agents in your sector or district.',
      step3_title: '3. Direct contact',
      step3_desc: 'Call or message property owners or service providers on WhatsApp directly with zero commission.',
      pricing_badge: 'SUBSCRIPTIONS & PLANS',
      pricing_title: 'Subscription plans for providers and agents',
      pricing_sub: 'Choose the right plan to boost your visibility and get more clients across Rwanda.',
      free_plan_tag: 'BASIC',
      free_plan_name: 'Free Plan',
      free_plan_desc: 'Ideal for new users getting started on the platform.',
      free_feat_1: 'Up to 5 listings per week',
      free_feat_2: 'Standard search visibility',
      free_feat_3: '5 free instant leads monthly',
      free_feat_4: 'Delayed leads throttling',
      start_free: 'Start Free',
      popular: 'MOST POPULAR',
      premium_plan_tag: 'GROWTH',
      premium_plan_name: 'Premium Plan',
      premium_plan_desc: 'Designed for agents and providers who want more client leads.',
      prem_feat_1: 'Up to 20 listings per week',
      prem_feat_2: 'Priority search ranking',
      prem_feat_3: 'Instant lead notifications',
      prem_feat_4: 'Verified Provider Badge',
      get_premium: 'Upgrade to Premium',
      super_plan_tag: 'VIP EXECUTIVE',
      super_plan_name: 'Super VIP Plan',
      super_plan_desc: 'Get #1 top placement among agents and service providers in Rwanda.',
      super_feat_1: 'Unlimited listings',
      super_feat_2: '#1 Top Placement in search',
      super_feat_3: 'Instant lead delivery & SMS',
      super_feat_4: 'VIP Featured Badge & Dedicated Support',
      get_super: 'Get Super VIP',
      flagship_real_estate: 'Real Estate & Properties',
      flagship_real_estate_badge: 'Verified Properties',
      flagship_real_estate_desc: 'Houses, apartments, land/plots & commercial properties for rent and buy across Rwanda.',
      flagship_services: 'Service Providers & Pros',
      flagship_services_badge: 'Instant Matching',
      flagship_services_desc: 'Plumbers, electricians, construction, technical repairs, logistics & trusted specialists.',
      pill_houses: 'Houses',
      pill_apartments: 'Apartments',
      pill_land: 'Land / Plots',
      pill_commercial: 'Commercial',
      pill_rent: 'For Rent',
      pill_buy: 'For Buy',
      pill_plumbing: 'Plumbing',
      pill_electrical: 'Electrical',
      pill_construction: 'Construction',
      pill_technical: 'Technical Repairs',
      pill_logistics: 'Transport & Logistics',
      pill_general: 'General Services',
      keyword_placeholder: 'Search property, plumber, electrician...',
      price_placeholder: 'Max budget (RWF)',
      search_button: 'Search',
      clear_button: 'Clear',
      details_button: 'Details',
      hero_browse_all: 'Browse All Listings',
      hero_post_request: 'Post Request',
      post_request_free: 'Post Request Free',
      view_all_listings: 'View all listings',
      find_more_pros: 'Find more pros',
      view_all_updates: 'View all updates',
      verified_pro: 'Verified Pro',
      view_listings: 'View Listings',
      real_estate_title: 'Real Estate & Properties',
      verified_properties: 'Verified Properties',
      real_estate_desc: 'Houses, apartments, land/plots, and commercial properties for rent or sale across Rwanda.',
      services_title: 'Service Providers & Professionals',
      instant_matching: 'Instant matching',
      services_desc: 'Plumbers, electricians, builders, repair technicians, transport providers, and other trusted professionals.',
      houses: 'Houses',
      apartments: 'Apartments',
      land_plots: 'Land / Plots',
      commercial: 'Commercial',
      for_rent: 'For Rent',
      for_buy: 'For Sale',
      plumbing: 'Plumbing',
      electrical: 'Electrical',
      construction: 'Construction',
      technical_repairs: 'Technical Repairs',
      transport_logistics: 'Transport & Logistics',
      general_services: 'General Services',
      transport_title: 'Transport & Logistics',
      transport_badge: 'Motos & Cargo',
      transport_desc: 'Find motorcycle and car taxis, delivery, cargo, and moving services near you.',
      all_categories: 'All Categories',
      category_real_estate: 'Real Estate & Properties',
      category_services: 'Service Providers',
      category_plumbing: 'Plumbing & Drainage',
      category_electrical: 'Electrical & Power',
      category_technical: 'Technical Repairs',
      category_logistics: 'Transport & Logistics',
      category_construction: 'Construction & Building',
      select_category: 'Select category',
      any_province: 'Any Province',
      select_province: 'Select province',
      any_district: 'Any District',
      select_district: 'Select district',
      reset_search_filters: 'Reset all search filters',
      all_properties: 'All Properties',
      all_services: 'All Services',
      all_transport: 'All Transport',
      show_all_properties: 'Show all properties',
      show_all_services: 'Show all services',
      show_all_transport: 'Show all transport',
      transport_motorcycle_taxi: 'Motorcycle Taxi',
      transport_car_taxi: 'Car Taxi / Private Hire',
      transport_parcel_courier: 'Parcel & Courier',
      transport_goods_cargo: 'Goods & Cargo',
      transport_moving: 'House / Office Moving',
      hero_title_start: 'Your Needs.',
      hero_title_location: 'Your Location.',
      hero_title_end: 'Your Connection.',
      hero_tagline: 'Rwanda’s Verified Marketplace & Services Hub',
      hero_eyebrow_default: 'UMUHUZA VERIFIED • Official Marketplace',
      view_profile: 'View profile',
      listing_filter_all: 'All',
      listing_filter_agents: 'Agents',
      listing_filter_services: 'Service Providers',
      distance_unavailable: 'Distance unavailable',
      distance_nearby_under_1km: 'Nearby (< 1 km)',
      distance_km_away: 'About {distance} km away',
      distance_nearby_same_area: 'Nearby (same area)',
      distance_km_estimated: 'About {distance} km (estimated)',
      password_show: 'Show',
      password_hide: 'Hide',
      listings_filter_title: 'Filter marketplace',
      listings_keyword_placeholder: 'Keyword',
      listings_category_placeholder: 'Category',
      listings_location_placeholder: 'Province / District',
      listings_price_placeholder: 'Max price',
      listings_filter_submit: 'Apply filters',
      listings_sort_notice: 'Premium listings appear first, followed by verified providers and newest posts.',
      listings_page_title: 'Marketplace listings',
      listings_page_intro: 'Real properties, professional services, and verified providers.',
      listings_sorted_by_priority: 'Sorted by priority',
      listing_verified: 'Verified',
      listing_no_description: 'No description available yet.',
      listing_views_label: 'Views:',
      listing_likes_label: 'Likes:',
      listing_rating_label: 'rating',
      listing_call: 'Call',
      listing_share: 'Share',
      listing_details: 'Details',
      listing_chat_whatsapp: 'Chat on WhatsApp',
      listing_whatsapp_unavailable: 'WhatsApp unavailable',
      listing_aria_chat_whatsapp: 'Chat with provider on WhatsApp',
      listing_aria_share_whatsapp: 'Share listing via WhatsApp',
      footer_call_label: 'Call:',
      footer_whatsapp_label: 'WhatsApp:',
      province_eastern: 'Eastern Province',
      province_kigali: 'Kigali',
      province_northern: 'Northern Province',
      province_southern: 'Southern Province',
      province_western: 'Western Province',
      auth_login_title: 'Welcome back',
      auth_login_subtitle: 'Sign in to UMUHUZA.ONLINE',
      auth_login_identifier: 'Phone Number or Email',
      auth_login_identifier_placeholder: '077... or you@example.com',
      auth_login_password: 'Password',
      auth_login_password_placeholder: 'Enter your password',
      auth_login_remember: 'Remember me',
      auth_login_forgot: 'Forgot password?',
      auth_login_submit: 'Login',
      auth_login_no_account: 'Don’t have an account?',
      auth_login_create_account: 'Create one',
      auth_login_verified_agents: 'Verified agents',
      auth_login_secure_payments: 'Secure payments',
      auth_login_fast_matching: 'Fast matching',
      request_type_select: 'Select type...',
      request_group_real_estate: 'Real Estate',
      request_option_property: 'Property / Real Estate',
      request_group_home_building: 'Home & Building',
      request_option_electrician: 'Electrician',
      request_option_plumber: 'Plumber',
      request_option_painter: 'Painter',
      request_option_welder: 'Welder',
      request_option_cleaner: 'Cleaner',
      request_option_security: 'Security Service',
      request_group_technical: 'Technical',
      request_option_mechanic: 'Mechanic (Vehicle Repair)',
      request_option_technician: 'Technician (Electronics)',
      request_option_it_support: 'IT Support',
      request_option_freelancer: 'Freelancer / Consultant',
      request_group_transport: 'Transport & Logistics',
      request_option_moto_taxi: 'Motorcycle Taxi (Moto)',
      request_option_car_taxi: 'Car Taxi / Private Hire',
      request_option_courier: 'Parcel & Courier Delivery',
      request_option_goods_transport: 'Goods & Cargo Transport',
      request_option_moving: 'House / Office Moving',
      request_group_other: 'Other',
      request_option_general: 'General / Other',
      location_browsing_near: 'You are browsing listings near:',
      location_nearest_first: 'Showing nearest results first',
      location_enable_prompt: 'Enable location for better recommendations',
      enable_now: 'Enable now',
      showing_results_near: 'Showing results near',
      location_detection_failed: 'Unable to detect location automatically. Please enter your area.',
      agents_available_area: 'There are {count} verified real estate agents available in your area.',
      providers_available_area: 'There are {count} verified service providers available in your area.',
      about_page_badge: 'ABOUT UMUHUZA.ONLINE',
      about_page_title: 'A marketplace for property and local services in Rwanda',
      about_page_intro: 'UMUHUZA.ONLINE connects property buyers and renters with real estate agents and local service providers across Rwanda.',
      about_explore_marketplace: 'Explore Marketplace',
      about_join_provider_agent: 'Join as Provider / Agent',
      about_mission_title: 'Our mission',
      about_mission_text: 'To make finding property and hiring skilled professionals in Rwanda transparent, reliable, and accessible by bringing local listings and service providers together.',
      about_steps_badge: 'Simple steps',
      about_how_title: 'How UMUHUZA.ONLINE works',
      about_how_intro: 'A local marketplace connecting clients, real estate agents, and service providers across Rwanda.',
      about_step1_title: 'Search or submit a request',
      about_step1_text: 'Browse property and service listings, or send a request for what you need. Clients can submit requests without an account.',
      about_step2_title: 'Get matched nearby',
      about_step2_text: 'Requests are matched with nearby agents and service providers based on location and the type of help needed.',
      about_step3_title: 'Contact the provider',
      about_step3_text: 'Call or WhatsApp the agent or service provider directly from the listing, with no commission.',
      about_plans_badge: 'For providers and agents',
      subscription_month: 'RWF / mo',
      about_faq_badge: 'HELP & KNOWLEDGE BASE',
      about_faq_title: 'Frequently asked questions',
      about_faq_intro: 'Practical help for using the marketplace.',
      about_faq_q1: 'How can property owners and service providers post listings?',
      about_faq_a1: 'Register as a provider or agent, then open the Provider Dashboard and choose Post Listing. Add a title, price, province, district and sector, description, and photos. The listing is published on the marketplace.',
      about_faq_q2: 'How do I update my profile or contact details?',
      about_faq_a2: 'Sign in and open Profile Settings in your dashboard. You can update your business name, phone and WhatsApp numbers, email, location, profile photo, and password. Save your changes to update your profile and listings.',
      about_faq_q3: 'What details should I include in a request?',
      about_faq_a3: 'Select Submit Request and include your name, contact phone, location, request type, and a short description of what you need. A client account is not required.',
      about_faq_q4: 'Are providers and agents verified?',
      about_faq_a4: 'Platform administrators check account registration and phone numbers. Accounts that complete verification receive a Verified badge on their profile.',
      about_faq_q5: 'Can I use UMUHUZA.ONLINE on a smartphone?',
      about_faq_a5: 'Yes. The marketplace is responsive and works on smartphones, tablets, and desktop computers.',
      simple_instant: 'SIMPLE & INSTANT'
    },
    rw: {
      register_intro: 'Tangira nka umukozi wa marketplace cyangwa umuhanga kandi ukore ibiranga neza.',
      welcome_back: 'Murakaza neza',
      provider_workspace: 'Ahantu h’akazi ka provider',
      dashboard_title: 'Ikibaho cya marketplace cyawe',
      dashboard_sub: 'Komeza igenzura rya plan, ushyireho ibyatangaza, kandi usubize abashaka ku bwihuse.',
      view_marketplace: 'Reba marketplace',
      real_estate: 'Ubutaka n’imitungo',
      services: 'Serivisi',
      requests: 'Ibisabwa',
      post_listing: 'Oshyiraho icyatangaza',
      alerts: 'Amatangazo',
      logout: 'Gusohoka',
      home: 'Ahabanza',
      listings: 'Ibyatangaza',
      request: 'Icyifuzo',
      profile: 'Umwirondoro',
      about: 'Ibyerekeye',
      admin: 'Admin',
      submit_request: 'Ohereza icyifuzo',
      provider_registration: 'Kwiyandikisha nka Provider',
      login_title: 'Murakaza neza kuri UMUHUZA.ONLINE',
      login_intro: 'Shaka abakozi bemewe, ibyatangaza byiza, n’amasoko mashya mu isoko imwe yizewe.',
      login_chip_verified: 'Abahuza b\'imitungo bemewe',
      login_chip_fast: 'Guhita guhuza',
      login_chip_premium: 'Kugaragara kw’icyiciro cyiza',
      login_heading: 'Injira muri konte ya marketplace yawe',
      login_sub: 'Koresha nimero ya telefone cyangwa email yawe ukomeze aho wasize.',
      login_badge: 'Byizewe',
      login_identifier: 'Telefone cyangwa email',
      login_password: 'Ijambobanga',
      login_remember: 'Unyibuke',
      login_forgot: 'Wibagiwe ijambobanga?',
      login_cta: 'Injira ukore ishoramari rya marketplace',
      login_no_account: 'Nta konti ufite?',
      login_create: 'Iyandikishe hano',
      find_fast: 'Shaka vuba',
      search_heading: 'Shakisha amazu n’ibikorwa byizewe',
      search_subtitle: 'Amasaha yihuse yateguwe kugirango ubone ibyifuzo byoroshye.',
      quick_filters: 'Amasiba yihuse',
      location_label: 'Ahantu',
      location_placeholder: 'Kigali, Amajyepfo...',
      category_label: 'Uburyo',
      category_placeholder: 'Ubutaka, Serivisi...',
      price_label: 'Igiciro',
      price_placeholder: 'Munsi ya 50M, 100M+',
      keyword_label: 'Ijambo ry’ingenzi',
      keyword_placeholder: 'Inzu, gukosora, umukozi...',
      search_button: 'Shakisha',
      search_placeholder: 'Shakisha amazu, serivisi, n’abatanga serivisi',
      location_hint: 'Turashakisha aho uri kugira ngo tubone ibyatangaza biri hafi yawe...',
      about_heading: 'Ibyerekeye UMUHUZA.ONLINE',
      about_title: 'Isoko yizewe y’amazu, serivisi, n’abahanga bemewe mu Rwanda.',
      about_text_1: 'UMUHUZA.ONLINE ifasha abaguzi, abashaka gutura, abakozi, n’abatanga serivisi kubona amazu n’ibikorwa byizewe mu mwanya umwe. Uhereye ku byatangazo by’amazu kugeza ku buhuzabwonerabubata, byose byateguwe kugirango ubone byoroshye kandi ukize.',
      about_text_2: 'Intego yacu yoroshye: gufasha abantu kubona ibintu hafi yawe, vuba, kandi bakizera.',
      verified_providers: 'Abatanga serivisi bemewe',
      verified_providers_text: 'Abahuza b\'imitungo n\'amakipe ya serivisi bizewe kandi yiteguye gusubiza vuba.',
      nearby_results: 'Ibyegeranyo biri hafi',
      nearby_results_text: 'Ibyifuzo biri hafi yawe bikuraho abantu bakwiriye vuba.',
      simple_flow: 'Uburyo bworoshye',
      simple_flow_text: 'Reba, usabe, uhuzwe nta bintu byoroshye byatangiye.',
      nearby_section_title: 'Amatangazo ari hafi yawe',
      nearby_section_sub: "Abahuza n'amatangazo byo hafi yawe bitondekanye hakurikijwe intera.",
      live_location_suggestions: 'Ibyifuzo by’ahantu biriho',
      featured_listings_title: 'Ibyatangaza byihariye',
      featured_listings_sub: 'Ibyatangaza byatejwe imbere kugira byagaragare neza.',
      browse_all: 'Reba byose',
      top_rated_providers_title: 'Abatanga serivisi bafite amanota menshi',
      top_rated_providers_sub: "Abatanga serivisi bemejwe bashyirwa ku rutonde hakurikijwe amanota y'abakiriya n'ibikorwa byabo.",
      fresh_provider_suggestions: 'Ibyifuzo bishya by’abatanga serivisi',
      recent_activity_title: 'Ibyabaye vuba',
      recent_activity_sub: 'Ibyatangaza bishya n’ibisabwa biri kubaho mu isoko.',
      infinite_feed_ready: 'Itangira ryuzuye',
      trending_services_title: 'Serivisi zikwiriye',
      trending_services_sub: 'Byakozwe ku isoko no ku bintu abantu basaba.',
      request_callout_title: 'Saba serivisi cyangwa umutungo',
      request_callout_sub: 'Nta konti ikenewe. Ohereza icyifuzo, abatanga serivisi bemewe bazaguhamagara.',
      submit_request_button: 'Ohereza icyifuzo',
      request_form_title: 'Ifishi y’icyifuzo',
      request_form_sub: 'Yihuse, irahari, nta konti irakenewe',
      full_name: 'Amazina yuzuye',
      phone_number: 'Numero ya telefone',
      whatsapp: 'WhatsApp',
      request_type: 'Ubwoko bw’icyifuzo',
      province: 'Intara',
      district: 'Akarere',
      budget: 'Ingengo y’imari',
      describe_need: 'Sobanura ibyo ukenera',
      send_request: 'Ohereza icyifuzo',
      call: 'Hamagara',
      view_details: 'Reba ibisobanuro',
      tagline: 'Guhuza Abantu n\'Serivisi',
      filter_all: 'Byose',
      filter_agents: 'Abahuza b\'imitungo',
      filter_services: 'Abatanga Serivisi',
      about_eyebrow: 'Ibyerekeye sisitemu yacu',
      about_main_title: 'Isoko ryoroshye rihuza abanyarwanda',
      about_main_desc: 'Urutonde rwacu ruhuza ibyatangazo by\'imitungo, abatanga serivisi bizewe, n\'ibisabwa mu buryo bumwe bworoheye buri wese.',
      about_card1_title: 'Gushaka vuba',
      about_card1_desc: 'Shakisha ukurikije ahantu, icyiciro, igiciro cyangwa ijambo ry\'ingenzi.',
      about_card2_title: 'Abatanga serivisi bizewe',
      about_card2_desc: 'Reba imyirondoro yemewe, amanota, n\'uburyo bwo guhita ubahamagara.',
      about_card3_title: 'Uburyo bworoshye bwo gusaba',
      about_card3_desc: 'Ohereza icyifuzo mu masaha make uhuzwe n\'abantu bakwiriye mu Rwanda.',
      about_why_title: 'Impamvu ikora neza',
      about_why_1: 'Ikora neza kuri mudasobwa, tabulete, no kuri telefone.',
      about_why_2: 'Ibyiciro bisobanutse by\'ibyatangazo, ibisabwa, n\'abatanga serivisi.',
      about_why_3: 'Yateguwe kugira ngo yorohere buri wese gukoresha.',
      hero_verified_agents: 'Abahuza b\'Imitungo Bemejwe',
      hero_verified_providers: 'Abatanga Serivisi Bemewe',
      hero_secure_marketplace: 'Isoko ryizewe',
      hero_fast_requests: 'Ibisabwa byihuse',
      badge_verified: 'Yemewe',
      premium_visibility: 'Kugaragara neza',
      marketplace_trusted: 'Isoko yizewe',
      recent_activity_sub: 'Ibyatangazwa bishya n\'ibisabwa bishya mu muryango.',
      join_title: 'Witeguye kwinjira muri UMUHUZA.ONLINE?',
      join_sub: 'Hitamo uruhare rwawe uhatangire guhuza n\'abaguzi, abakodesha cyangwa abashaka serivisi.',
      become_agent: 'Ba umuhuza w\'imitungo',
      become_agent_desc: 'Shyira imitungo ku isoko, ufashe abaguzi n\'abakodesha bemejwe mu Rwanda hose.',
      get_started: 'Tangira ubu',
      become_provider: 'Ba Umutanga Serivisi',
      become_provider_desc: 'Tanga serivisi zawe wakire ibisabwa biturutse ku bakiriya bashaka ubuhanga bwawe',
      browse_connect: 'Shakisha & Uhuzwe',
      browse_connect_desc: "Shaka abahuza b'imitungo n'abatanga serivisi bizewe, cyangwa wohereze icyifuzo cyawe.",
      explore_now: 'Shakisha ubu',
      footer_about_title: 'Ibyerekeye UMUHUZA.ONLINE',
      footer_about_desc: 'UMUHUZA.ONLINE ni urutonde rwa serivisi n\'imitungo rufasha abaguzi, abakodesha, abakozi n\'abatanga serivisi kubona amahirwe yizewe no guhuzwa vuba mu Rwanda.',
      quick_links: 'Ibyerekezo',
      provider_registration_link: "Kwiyandikisha nk'utanga serivisi",
      contact: 'Tuvugishe',
      terms_privacy: 'Amategeko n\'ubuzima bwite',
      badge_new: 'Gishya',
      how_it_works_badge: 'BYOROSHYE & AKO KANYA',
      how_it_works_title: 'Uko UMUHUZA.ONLINE akora',
      how_it_works_sub: 'Kwihuza n\'abatanga serivisi n\'abafite inzu mu buryo bwihuse kandi bwizewe mu Rwanda.',
      step1_title: '1. Tangaza icyo ushaka',
      step1_desc: 'Shakisha inzu cyangwa utange icyifuzo cya serivisi ukeneye mu myanya mike. Nta kwinjira biba bikenewe.',
      step2_title: '2. Kwihuza kw\'ako kanya',
      step2_desc: 'Sistemi ituma icyifuzo cyawe kigera ku batanga serivisi n\'aba-agents bari hafi yawe muri ako karere/umurenge.',
      step3_title: '3. Vugana nawe direct',
      step3_desc: 'Hamagara cyangwa wandikire nyir\'inzu cyangwa umutanga serivisi kuri WhatsApp direct nta komisiyo.',
      pricing_badge: 'GAHUNDA Z\'IFATABUGUZI',
      pricing_title: 'Gahunda z\'ifatabuguzi',
      pricing_sub: 'Hitamo gahunda igukwiriye kugira ngo ugaragare imbere kandi ubone abakiriya benshi mu Rwanda.',
      free_plan_tag: 'BASIC',
      free_plan_name: "Gahunda y'ubuntu",
      free_plan_desc: 'Nziza ku bantu batangiye gukoresha urubuga.',
      free_feat_1: 'Bigera kuri 5 mu cyumweru',
      free_feat_2: 'Kugaragara kwasanzwe',
      free_feat_3: 'Ibyifuzo 5 by\'abakiriya ku buntu buri kwezi',
      free_feat_4: 'Ibyifuzo by\'abakiriya bishobora kuza bitinze',
      start_free: 'Tangira Ku Buntu',
      popular: 'IKUNZWE CYANE',
      premium_plan_tag: 'GROWTH',
      premium_plan_name: 'Gahunda ya Premium',
      premium_plan_desc: 'Yagenewe abahuza b\'imitungo n\'abatanga serivisi bashaka kubona abakiriya benshi.',
      prem_feat_1: 'Bigera kuri 20 mu cyumweru',
      prem_feat_2: 'Kugaragara imbere mu bisubizo by\'ishakisha',
      prem_feat_3: 'Kumenyeshwa ako kanya ibyifuzo bishya',
      prem_feat_4: 'Ikirango cy\'utanga serivisi wagenzuwe',
      get_premium: 'Zamura kuri Premium',
      super_plan_tag: 'VIP EXECUTIVE',
      super_plan_name: 'Gahunda ya Super VIP',
      super_plan_desc: 'Bona umwanya wa mbere mu bashakisha abahuza b\'imitungo n\'abatanga serivisi mu Rwanda.',
      super_feat_1: 'Ibyatangazwa bitagira umupaka',
      super_feat_2: 'Umwanya wa #1 mu gushakisha',
      super_feat_3: 'Kwakira ibyifuzo by\'abakiriya ako kanya na SMS',
      super_feat_4: 'Ikirango cya VIP & Ubufasha bwihariye',
      get_super: 'Bona Super VIP',
      flagship_real_estate: 'Imitungo & Amazu',
      flagship_real_estate_badge: 'Imitungo Yemejwe',
      flagship_real_estate_desc: 'Amazu, ibibanza, amaduka n\'ibibanza byo gukodesha no kugura mu Rwanda.',
      flagship_services: 'Abatanga Serivisi n\'Abahanga',
      flagship_services_badge: 'Guhita Uhuzwa',
      flagship_services_desc: 'Abanyamazi, abanyamashanyarazi, abubatsi, abakanishi n\'abandi banyamwuga.',
      pill_houses: 'Amazu',
      pill_apartments: 'Inzu zo gukodesha',
      pill_land: 'Ibibanza / Ubutaka',
      pill_commercial: 'Ubucuruzi',
      pill_rent: 'Gukodesha',
      pill_buy: 'Kugura',
      pill_plumbing: 'Gukora amazi',
      pill_electrical: 'Amashanyarazi',
      pill_construction: 'Ubwubatsi',
      pill_technical: 'Gukora ibyuma',
      pill_logistics: 'Gutwara ibintu',
      pill_general: 'Serivisi muri rusange',
      keyword_placeholder: 'Shakisha inzu, umunyamazi, umukanishi...',
      price_placeholder: 'Ingengo y\'imari (RWF)',
      search_button: 'Shakisha',
      clear_button: 'Siba',
      details_button: 'Ibisobanuro',
      hero_browse_all: 'Reba amatangazo yose',
      hero_post_request: 'Ohereza icyifuzo',
      post_request_free: 'Saba Serivisi Ku Buntu',
      view_all_listings: 'Reba ibyamamaza byose',
      find_more_pros: 'Shaka abandi banyamwuga',
      view_all_updates: 'Reba amakuru mashya',
      verified_pro: 'Umunyamwuga Wemejwe',
      view_listings: 'Reba Ibyamamaza',
      real_estate_title: "Amazu n'imitungo",
      verified_properties: 'Imitungo yagenzuwe',
      real_estate_desc: "Amazu, ibyumba, ibibanza n'imitungo y'ubucuruzi bikodeshwa cyangwa bigurishwa mu Rwanda hose.",
      services_title: "Abatanga serivisi n'abanyamwuga",
      instant_matching: 'Guhuza ako kanya',
      services_desc: "Abafundi b'amazi n'amashanyarazi, abubatsi, abasana ibikoresho, abatwara abantu n'imizigo, n'abandi banyamwuga.",
      houses: 'Amazu',
      apartments: "Inzu zo guturamo",
      land_plots: 'Ibibanza',
      commercial: "Imitungo y'ubucuruzi",
      for_rent: 'Ibikodeshwa',
      for_buy: 'Ibigurishwa',
      plumbing: "Amazi n'imiyoboro",
      electrical: 'Amashanyarazi',
      construction: 'Ubwubatsi',
      technical_repairs: 'Gusana ibikoresho',
      transport_logistics: "Ubwikorezi n'imizigo",
      general_services: 'Serivisi rusange',
      transport_title: "Ubwikorezi n'imizigo",
      transport_badge: "Moto n'imizigo",
      transport_desc: "Shaka moto, tagisi, serivisi zo kugeza ibintu, gutwara imizigo no kwimura ibintu hafi yawe.",
      all_categories: 'Ibyiciro byose',
      category_real_estate: "Amazu n'imitungo",
      category_services: 'Abatanga serivisi',
      category_plumbing: "Amazi n'imiyoboro",
      category_electrical: 'Amashanyarazi',
      category_technical: 'Gusana ibikoresho',
      category_logistics: "Ubwikorezi n'imizigo",
      category_construction: 'Ubwubatsi',
      select_category: 'Hitamo icyiciro',
      any_province: 'Intara iyo ari yo yose',
      select_province: 'Hitamo intara',
      any_district: 'Akarere ako ari ko kose',
      select_district: 'Hitamo akarere',
      reset_search_filters: 'Siba ibyatoranyijwe mu gushakisha',
      all_properties: 'Imitungo yose',
      all_services: 'Serivisi zose',
      all_transport: 'Ubwikorezi bwose',
      show_all_properties: 'Reba imitungo yose',
      show_all_services: 'Reba serivisi zose',
      show_all_transport: 'Reba ubwikorezi bwose',
      transport_motorcycle_taxi: 'Moto',
      transport_car_taxi: "Tagisi y'imodoka",
      transport_parcel_courier: 'Gutanga amabaruwa n\'ibipaki',
      transport_goods_cargo: 'Gutwara imizigo',
      transport_moving: 'Kwimura inzu cyangwa ibiro',
      hero_title_start: 'Ibyo ukeneye.',
      hero_title_location: 'Aho uherereye.',
      hero_title_end: 'Aho uhurira.',
      hero_tagline: "Isoko ryizewe n'ihuriro ry'imitungo na serivisi mu Rwanda",
      hero_eyebrow_default: 'UMUHUZA YAGENZUWE • Isoko ryemewe',
      view_profile: 'Reba umwirondoro',
      listing_filter_all: 'Byose',
      listing_filter_agents: 'Abahuza b\'imitungo',
      listing_filter_services: 'Abatanga serivisi',
      distance_unavailable: 'Ntitwashoboye kumenya intera.',
      distance_nearby_under_1km: 'Hafi yawe (munsi ya km 1)',
      distance_km_away: 'Intera igera kuri km {distance}',
      distance_nearby_same_area: 'Hafi yawe (mu gace kamwe)',
      distance_km_estimated: 'Intera yagereranijwe ni km {distance}',
      password_show: 'Erekana',
      password_hide: 'Hisha',
      listings_filter_title: 'Shungura amatangazo',
      listings_keyword_placeholder: "Ijambo ry'ingenzi",
      listings_category_placeholder: 'Icyiciro',
      listings_location_placeholder: 'Intara / Akarere',
      listings_price_placeholder: 'Igiciro ntarengwa',
      listings_filter_submit: 'Koresha amahitamo',
      listings_sort_notice: "Amatangazo yo mu byiciro byo hejuru agaragara mbere, hagakurikiraho abatanga serivisi bemejwe n'amatangazo mashya.",
      listings_page_title: "Amatangazo yo ku isoko",
      listings_page_intro: "Imitungo nyakuri, serivisi z'umwuga n'abatanga serivisi bemejwe.",
      listings_sorted_by_priority: "Byashyizwe ku murongo w'iby'ingenzi",
      listing_verified: 'Byemejwe',
      listing_no_description: 'Nta bisobanuro birahari ubu.',
      listing_views_label: 'Amarebwa:',
      listing_likes_label: 'Ababikunze:',
      listing_rating_label: 'amanota',
      listing_call: 'Hamagara',
      listing_share: 'Sangiza',
      listing_details: 'Ibisobanuro',
      listing_chat_whatsapp: 'Ganira kuri WhatsApp',
      listing_whatsapp_unavailable: 'WhatsApp ntiboneka',
      listing_aria_chat_whatsapp: "Ganira n'utanga serivisi kuri WhatsApp",
      listing_aria_share_whatsapp: 'Sangiza itangazo kuri WhatsApp',
      footer_call_label: 'Hamagara:',
      footer_whatsapp_label: 'WhatsApp:',
      province_eastern: 'Intara y\'Iburasirazuba',
      province_kigali: 'Umujyi wa Kigali',
      province_northern: 'Intara y\'Amajyaruguru',
      province_southern: 'Intara y\'Amajyepfo',
      province_western: 'Intara y\'Iburengerazuba',
      auth_login_title: 'Wongeye kugaruka',
      auth_login_subtitle: 'Injira muri UMUHUZA.ONLINE',
      auth_login_identifier: 'Nimero ya telefone cyangwa imeyili',
      auth_login_identifier_placeholder: '077... cyangwa wowe@example.com',
      auth_login_password: 'Ijambobanga',
      auth_login_password_placeholder: 'Andika ijambobanga ryawe',
      auth_login_remember: 'Unyibuke',
      auth_login_forgot: 'Wibagiwe ijambobanga?',
      auth_login_submit: 'Injira',
      auth_login_no_account: 'Nta konti ufite?',
      auth_login_create_account: 'Iyandikishe',
      auth_login_verified_agents: 'Abahuza b\'imitungo bemejwe',
      auth_login_secure_payments: 'Kwishyura mu mutekano',
      auth_login_fast_matching: 'Guhuza byihuse',
      request_type_select: 'Hitamo ubwoko bw\'icyifuzo...',
      request_group_real_estate: 'Imitungo itimukanwa',
      request_option_property: 'Umutungo / Imitungo itimukanwa',
      request_group_home_building: 'Inzu n\'ubwubatsi',
      request_option_electrician: 'Umunyamwuga mu mashanyarazi',
      request_option_plumber: 'Umunyamwuga mu miyoboro y\'amazi',
      request_option_painter: 'Umupenteri',
      request_option_welder: 'Umunyasudira ibyuma',
      request_option_cleaner: 'Isuku',
      request_option_security: 'Serivisi z\'umutekano',
      request_group_technical: 'Tekiniki',
      request_option_mechanic: 'Umukanishi w\'ibinyabiziga',
      request_option_technician: 'Umunyatekiniki mu bikoresho by\'ikoranabuhanga',
      request_option_it_support: 'Ubufasha mu ikoranabuhanga (IT)',
      request_option_freelancer: 'Uwigenga / Umujyanama',
      request_group_transport: 'Ubwikorezi n\'imicungire y\'imizigo',
      request_option_moto_taxi: 'Tagisi ya moto',
      request_option_car_taxi: 'Tagisi y\'imodoka / gutwara abantu ku giti cyabo',
      request_option_courier: 'Gutanga amabaruwa n\'ibipaki',
      request_option_goods_transport: 'Gutwara ibicuruzwa n\'imizigo',
      request_option_moving: 'Kwimura inzu / ibiro',
      request_group_other: 'Ibindi',
      request_option_general: 'Rusange / Ibindi',
      location_browsing_near: 'Urimo kureba amatangazo yo hafi ya:',
      location_nearest_first: 'Ibyegereye ni byo bibanza kugaragara',
      location_enable_prompt: 'Emera ahantu uherereye kugira ngo ubone ibyifuzo bikwegereye',
      enable_now: 'Emera ubu',
      showing_results_near: 'Ibyavuye mu gushakisha hafi ya',
      location_detection_failed: 'Ntibishobotse kubona aho uri. Andika agace urimo.',
      agents_available_area: "Hafi yawe hari abahuza b'imitungo bemejwe: {count}.",
      providers_available_area: 'Hafi yawe hari abatanga serivisi bemewe: {count}.',
      about_page_badge: 'IBYEREKEYE UMUHUZA.ONLINE',
      about_page_title: "Isoko rihuza abashaka amazu n'imitungo na serivisi zo mu Rwanda",
      about_page_intro: "UMUHUZA.ONLINE ihuza abaguzi n'abakodesha imitungo n'abahuza b'imitungo hamwe n'abatanga serivisi bo mu Rwanda.",
      about_explore_marketplace: 'Sura isoko',
      about_join_provider_agent: "Iyandikishe nk'utanga serivisi cyangwa umuhuza w'imitungo",
      about_mission_title: 'Intego yacu',
      about_mission_text: "Gufasha abantu kubona imitungo no guha akazi abanyamwuga mu Rwanda mu buryo bunoze, bwizewe kandi buboneye, duhuza amatangazo n'abatanga serivisi bo hafi.",
      about_steps_badge: 'Intambwe zoroshye',
      about_how_title: 'Uko UMUHUZA.ONLINE ikora',
      about_how_intro: "Isoko rihuza abakiriya, abahuza b'imitungo n'abatanga serivisi mu Rwanda.",
      about_step1_title: 'Shakisha cyangwa utange icyifuzo',
      about_step1_text: "Reba amatangazo y'imitungo na serivisi, cyangwa utange icyifuzo cy'ibyo ukeneye. Abakiriya bashobora kohereza ibyifuzo badafite konti.",
      about_step2_title: "Huza n'abatanga serivisi bo hafi",
      about_step2_text: "Ibyifuzo bihuzwa n'abahuza b'imitungo n'abatanga serivisi bo hafi, hakurikijwe aho uherereye n'ubwoko bw'ubufasha ukeneye.",
      about_step3_title: "Vugana n'utanga serivisi",
      about_step3_text: "Hamagara cyangwa wandikire umuhuza w'imitungo cyangwa utanga serivisi kuri WhatsApp uhereye ku tangazo, nta komisiyo.",
      about_plans_badge: "Ku batanga serivisi n'abahuza b'imitungo",
      subscription_month: 'RWF / ukwezi',
      about_faq_badge: 'UBUFASHA N\'IBISUBIZO',
      about_faq_title: 'Ibibazo bikunze kubazwa',
      about_faq_intro: 'Ubufasha bw\'ibanze ku ikoreshwa ry\'isoko.',
      about_faq_q1: 'Ba nyir\'imitungo n\'abatanga serivisi bashyiraho bate amatangazo?',
      about_faq_a1: "Iyandikishe nk'utanga serivisi cyangwa umuhuza w'imitungo, ufungure ikibaho cy'utanga serivisi uhitemo gushyiraho itangazo. Andika umutwe, igiciro, intara, akarere n'umurenge, ibisobanuro n'amafoto. Itangazo rizashyirwa ku isoko.",
      about_faq_q2: 'Nahindura nte umwirondoro cyangwa amakuru yo kungeraho?',
      about_faq_a2: "Injira muri konti yawe ufungure Igenamiterere ry'umwirondoro muri dashboard. Ushobora guhindura izina ry'ubucuruzi, telefone na WhatsApp, imeyili, aho uherereye, ifoto y'umwirondoro n'ijambobanga. Bika impinduka kugira ngo zivugurure umwirondoro n'amatangazo yawe.",
      about_faq_q3: 'Ni ayahe makuru nshyira mu cyifuzo?',
      about_faq_a3: "Hitamo kohereza icyifuzo, wandike izina ryawe, telefone, aho uherereye, ubwoko bw'icyifuzo n'ibisobanuro bigufi by'ibyo ukeneye. Nta konti y'umukiriya isabwa.",
      about_faq_q4: 'Abatanga serivisi n\'abahuza b\'imitungo baragenzurwa?',
      about_faq_a4: "Abayobozi b'urubuga bagenzura iyandikwa rya konti na nimero za telefone. Konti zujuje ibisabwa byo kugenzurwa zihabwa ikirango cy'uwagenzuwe ku mwirondoro wazo.",
      about_faq_q5: 'Nakoresha UMUHUZA.ONLINE kuri telefone igezweho?',
      about_faq_a5: 'Yego. Isoko ryagenewe gukora neza kuri telefone, tablet na mudasobwa.',
      simple_instant: 'BYOROSHYE & AKO KANYA'
    }
  };

  const setTranslatedText = function (node, text) {
    const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    while (walker.nextNode()) {
      const textNode = walker.currentNode;
      if (textNode.textContent.trim() && !textNode.parentElement.closest('svg')) {
        textNodes.push(textNode);
      }
    }

    if (textNodes.length) {
      const target = textNodes[textNodes.length - 1];
      target.textContent = text;
      textNodes.slice(0, -1).forEach(function (textNode) {
        textNode.textContent = '';
      });
    } else {
      node.appendChild(document.createTextNode(text));
    }
  };

  const translationFor = function (lang, key) {
    const dictionary = translations[lang] || translations.en;
    return dictionary[key] ?? translations.en[key];
  };

  const applyTranslations = function (lang) {
    document.querySelectorAll('[data-i18n]').forEach(function (node) {
      const text = translationFor(lang, node.dataset.i18n);
      if (typeof text === 'string') {
        setTranslatedText(node, text);
      }
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach(function (node) {
      const key = node.dataset.i18nPlaceholder;
      const text = translationFor(lang, key);
      if (typeof text === 'string') {
        node.setAttribute('placeholder', text);
      }
    });

    document.querySelectorAll('[data-i18n-label]').forEach(function (node) {
      const key = node.dataset.i18nLabel;
      const text = translationFor(lang, key);
      if (typeof text === 'string') {
        if (node.tagName === 'OPTGROUP') {
          node.setAttribute('label', text);
        } else {
          setTranslatedText(node, text);
        }
      }
    });

    document.querySelectorAll('[data-i18n-aria-label]').forEach(function (node) {
      const key = node.dataset.i18nAriaLabel;
      const text = translationFor(lang, key);
      if (typeof text === 'string') {
        node.setAttribute('aria-label', text);
      }
    });

    document.querySelectorAll('[data-i18n-title]').forEach(function (node) {
      const key = node.dataset.i18nTitle;
      const text = translationFor(lang, key);
      if (typeof text === 'string') {
        node.setAttribute('title', text);
      }
    });

    const currentLangLabel = document.getElementById('currentLangLabel');
    if (currentLangLabel) {
      currentLangLabel.textContent = lang.toUpperCase();
    }
    
    document.documentElement.lang = lang;
    localStorage.setItem('market_lang', lang);
  };

  const requestTypeOptionKeys = {
    '': 'request_type_select',
    real_estate: 'request_option_property',
    electrician: 'request_option_electrician',
    plumber: 'request_option_plumber',
    painter: 'request_option_painter',
    welder: 'request_option_welder',
    cleaner: 'request_option_cleaner',
    security: 'request_option_security',
    mechanic: 'request_option_mechanic',
    technician: 'request_option_technician',
    it_support: 'request_option_it_support',
    freelancer: 'request_option_freelancer',
    moto_taxi: 'request_option_moto_taxi',
    cab_taxi: 'request_option_car_taxi',
    courier_delivery: 'request_option_courier',
    goods_transport: 'request_option_goods_transport',
    moving: 'request_option_moving',
    general: 'request_option_general'
  };
  const requestTypeGroupKeys = {
    'Real Estate': 'request_group_real_estate',
    'Home & Building': 'request_group_home_building',
    Technical: 'request_group_technical',
    'Transport & Logistics': 'request_group_transport',
    Other: 'request_group_other'
  };
  document.querySelectorAll('#requestModal select[name="type"]').forEach(function (select) {
    select.querySelectorAll('option').forEach(function (option) {
      const key = requestTypeOptionKeys[option.value];
      if (key) option.dataset.i18n = key;
    });
    select.querySelectorAll('optgroup').forEach(function (group) {
      const key = requestTypeGroupKeys[group.label];
      if (key) group.dataset.i18nLabel = key;
    });
  });

  window.marketplaceTranslate = function (key) {
    const lang = document.documentElement.lang || localStorage.getItem('market_lang') || 'en';
    return translationFor(lang, key) ?? key;
  };
  window.applyMarketplaceTranslations = applyTranslations;

  const savedLang = localStorage.getItem('market_lang') || 'en';
  
  document.querySelectorAll('.lang-switch-btn').forEach(function(btn) {
    btn.addEventListener('click', function(event) {
        event.preventDefault();
        const selectedLang = this.dataset.lang;
        localStorage.setItem('market_lang', selectedLang);
        applyTranslations(selectedLang);
        // Persist language to backend session without forcing disruptive full page navigation
        fetch('?lang=' + encodeURIComponent(selectedLang)).catch(function() {});
        try {
          const url = new URL(window.location);
          url.searchParams.set('lang', selectedLang);
          window.history.replaceState({}, '', url.toString());
        } catch (e) {}
    });
  });

  const urlLang = (new URLSearchParams(window.location.search)).get('lang');
  const activeLang = urlLang || localStorage.getItem('market_lang') || document.documentElement.lang || 'en';
  applyTranslations(activeLang);

  const forms = document.querySelectorAll('form');
  forms.forEach(function (form) {
    form.addEventListener('submit', function () {
      form.classList.add('is-submitting');
    });
  });

  // Admin Sidebar switching & Drawer toggle
  const adminToggle = document.getElementById('adminMenuToggle');
  if (adminToggle) {
    adminToggle.addEventListener('click', function () {
      if (window.innerWidth < 992) {
        document.body.classList.toggle('mobile-open');
      } else {
        document.body.classList.toggle('sidebar-collapsed');
      }
    });
  }

  document.querySelectorAll('[data-admin-link]').forEach(function (button) {
    button.addEventListener('click', function () {
      const target = button.getAttribute('data-admin-link');
      document.querySelectorAll('.admin-view-panel').forEach(function (panel) {
        panel.classList.toggle('active', panel.getAttribute('data-admin-panel') === target);
      });
      document.querySelectorAll('[data-admin-link]').forEach(function (item) {
        item.classList.toggle('active', item === button);
      });
      document.body.classList.remove('mobile-open');
    });
  });

  // ChartJS Initialization for Analytics
  const userGrowthEl = document.getElementById('userGrowthChart');
  const revenueEl = document.getElementById('revenueChart');
  if (userGrowthEl && typeof Chart !== 'undefined') {
    new Chart(userGrowthEl, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Registered Users',
          data: [120, 150, 180, 220, 260, 310],
          borderColor: '#1E3A8A',
          backgroundColor: 'rgba(30, 58, 138, 0.05)',
          borderWidth: 3,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { grid: { color: 'rgba(15, 23, 42, 0.05)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  if (revenueEl && typeof Chart !== 'undefined') {
    new Chart(revenueEl, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Revenue (RWF)',
          data: [500000, 750000, 1200000, 900000, 1500000, 2100000],
          backgroundColor: '#CFAE00',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { grid: { color: 'rgba(15, 23, 42, 0.05)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }


  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      const targetId = button.getAttribute('data-password-target');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;

      const isPassword = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPassword ? 'text' : 'password');
      const labelKey = isPassword ? 'password_hide' : 'password_show';
      button.dataset.i18n = labelKey;
      setTranslatedText(button, translationFor(document.documentElement.lang || 'en', labelKey));
      button.setAttribute('aria-pressed', String(isPassword));
    });
  });

  const chips = document.querySelectorAll('.chip');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (item) { item.classList.remove('active'); });
      chip.classList.add('active');
    });
  });

  const navPills = document.querySelectorAll('.bottom-nav .nav-pill');
  navPills.forEach(function (pill) {
    pill.addEventListener('click', function () {
      navPills.forEach(function (item) { item.classList.remove('active'); });
      pill.classList.add('active');
    });
  });

  const uploadInput = document.getElementById('profileImage');
  const uploadDropzone = document.getElementById('uploadDropzone');
  const uploadPreview = document.getElementById('uploadPreview');
  if (uploadInput && uploadDropzone && uploadPreview) {
    const showPreview = function (file) {
      if (!file || !file.type.startsWith('image/')) return;
      uploadPreview.innerHTML = '<span class="spinner-border spinner-border-sm text-warning" role="status" aria-label="Loading"></span>';
      const reader = new FileReader();
      reader.onload = function (event) {
        const img = document.createElement('img');
        img.src = event.target.result;
        img.alt = 'Profile preview';
        uploadPreview.innerHTML = '';
        uploadPreview.appendChild(img);
      };
      reader.readAsDataURL(file);
    };
    uploadInput.addEventListener('change', function (event) { showPreview(event.target.files[0]); });
    ['dragenter', 'dragover'].forEach(function (eventName) {
      uploadDropzone.addEventListener(eventName, function (event) { event.preventDefault(); uploadDropzone.classList.add('is-dragging'); });
    });
    ['dragleave', 'drop'].forEach(function (eventName) {
      uploadDropzone.addEventListener(eventName, function (event) { event.preventDefault(); uploadDropzone.classList.remove('is-dragging'); });
    });
    uploadDropzone.addEventListener('drop', function (event) { showPreview(event.dataTransfer.files[0]); });
  }

  const bell = document.getElementById('notificationBell');
  if (bell && Number(bell.dataset.notificationCount || 0) > 0) {
    try {
      const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      const oscillator = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      oscillator.type = 'sine';
      oscillator.frequency.value = 880;
      gain.gain.value = 0.02;
      oscillator.connect(gain);
      gain.connect(audioCtx.destination);
      oscillator.start();
      setTimeout(function () { oscillator.stop(); audioCtx.close(); }, 180);
    } catch (error) { }
  }

  const slider = document.getElementById('heroSlider');
  if (slider) {
    const slides = slider.querySelectorAll('.hero-slide');
    const dots = slider.querySelector('.slider-dots');
    if (slides.length > 1) {
      let current = 0;
      slides.forEach(function (_, index) {
        const dot = document.createElement('span');
        if (index === 0) dot.classList.add('active');
        dots.appendChild(dot);
      });
      const dotItems = dots.querySelectorAll('span');
      setInterval(function () {
        slides[current].classList.remove('active');
        dotItems[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
        dotItems[current].classList.add('active');
      }, 5000);
    }
  }

  const locationHint = document.getElementById('locationHint');
  const locationLabel = document.getElementById('detectedLocationLabel');
  const locationInputs = Array.from(document.querySelectorAll('input[name="location"]'));
  const autoLocationInputs = Array.from(document.querySelectorAll('input[name="auto_location"]'));
  const marketFilterChips = Array.from(document.querySelectorAll('.header-filter-chip'));
  const zoneAwarenessBanner = document.getElementById('zoneAwarenessBanner');

  const applyMarketplaceFilter = function (mode) {
    const normalized = mode || 'all';
    document.querySelectorAll('[data-listing-kind]').forEach(function (item) {
      const shouldShow = normalized === 'all' || item.dataset.listingKind === normalized;
      item.style.display = shouldShow ? '' : 'none';
    });
    marketFilterChips.forEach(function (chip) {
      chip.classList.toggle('active', chip.dataset.marketFilter === normalized);
    });
    localStorage.setItem('market_filter_mode', normalized);
  };

  const updateZoneBanner = function () {
    if (!zoneAwarenessBanner) return;
    const agentCount = Number(zoneAwarenessBanner.dataset.agentCount || 0);
    const serviceCount = Number(zoneAwarenessBanner.dataset.serviceCount || 0);
    if (!agentCount && !serviceCount) {
      zoneAwarenessBanner.classList.add('d-none');
      return;
    }
    const preferredKind = agentCount >= serviceCount ? 'agent' : 'service';
    const count = Math.max(agentCount, serviceCount, 1);
    const messageKey = preferredKind === 'agent' ? 'agents_available_area' : 'providers_available_area';
    const message = window.marketplaceTranslate(messageKey).replace('{count}', String(count));
    setTranslatedText(zoneAwarenessBanner, message);
    zoneAwarenessBanner.classList.remove('d-none');
  };

  const saveDetectedLocation = function (value) {
    if (!value) return;
    localStorage.setItem('market_location', value);
    locationInputs.forEach(function (input) {
      if (!input.value.trim()) {
        input.value = value;
      }
    });
    autoLocationInputs.forEach(function (input) { input.value = value; });
    if (locationLabel) {
      locationLabel.textContent = value;
    }
    if (locationHint) {
      setTranslatedText(locationHint, window.marketplaceTranslate('showing_results_near') + ' ' + value);
    }
    updateZoneBanner();
  };

  const buildLocationString = function (data) {
    if (!data) return '';
    const province = data.region || (data.address && (data.address.state || data.address.region)) || '';
    const district = data.city || data.address?.city || data.address?.town || data.address?.county || data.address?.state_district || '';
    const sector = data.address?.suburb || data.address?.village || data.address?.neighbourhood || '';
    return [province, district, sector].filter(Boolean).slice(0, 3).join(' / ');
  };

  const fetchIpLocation = function () {
    return fetch('https://ipapi.co/json/')
      .then(function (response) {
        if (!response.ok) throw new Error('IP lookup failed');
        return response.json();
      })
      .then(function (data) {
        const value = buildLocationString(data);
        if (value) saveDetectedLocation(value);
      })
      .catch(function () {
        if (locationHint) {
          setTranslatedText(locationHint, window.marketplaceTranslate('location_detection_failed'));
        }
      });
  };

  const reverseGeocode = function (lat, lon) {
    return fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lon)
      .then(function (response) {
        if (!response.ok) throw new Error('Reverse geocode failed');
        return response.json();
      })
      .then(function (data) {
        const value = buildLocationString(data);
        if (value) {
          saveDetectedLocation(value);
        } else {
          fetchIpLocation();
        }
      })
      .catch(fetchIpLocation);
  };

  marketFilterChips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      applyMarketplaceFilter(chip.dataset.marketFilter || 'all');
    });
  });

  const storedFilter = localStorage.getItem('market_filter_mode') || 'all';
  applyMarketplaceFilter(storedFilter);

  const detectLocation = function () {
    const cached = localStorage.getItem('market_location');
    if (cached) {
      saveDetectedLocation(cached);
      updateZoneBanner();
      return;
    }
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function (position) {
        reverseGeocode(position.coords.latitude, position.coords.longitude);
      }, function () {
        fetchIpLocation();
      }, { timeout: 10000, maximumAge: 600000 });
    } else {
      fetchIpLocation();
    }
  };

  // Global File Upload Validation (Count: Min 1, Max 5 | Size: Min 5 KB, Max 5 MB per file)
  document.querySelectorAll('input[type="file"]').forEach(function (input) {
    input.addEventListener('change', function (e) {
      const files = Array.from(e.target.files || []);
      if (!files.length) return;

      const minFiles = Number(input.dataset.minFiles || 0);
      const maxFiles = Number(input.dataset.maxFiles || 5);
      const minBytes = Number(input.dataset.minBytes || 5120);     // Default 5 KB
      const maxBytes = Number(input.dataset.maxBytes || 5242880);  // Default 5 MB

      if (minFiles > 0 && files.length < minFiles) {
        alert('Please select at least ' + minFiles + ' photo for your post.');
        input.value = '';
        return false;
      }

      if (maxFiles > 0 && files.length > maxFiles) {
        alert('You can select a maximum of ' + maxFiles + ' photos per post.');
        input.value = '';
        return false;
      }

      const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        if (file.size < minBytes) {
          alert('Photo "' + file.name + '" is too small (' + (file.size / 1024).toFixed(1) + ' KB). Minimum allowed size is 5 KB.');
          input.value = '';
          return false;
        }

        if (file.size > maxBytes) {
          alert('Photo "' + file.name + '" is too large (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB). Maximum allowed size is 5 MB per photo.');
          input.value = '';
          return false;
        }

        if (file.type && !validTypes.includes(file.type)) {
          alert('Photo "' + file.name + '" is an invalid format. Only JPG, PNG, WEBP, and GIF images are allowed.');
          input.value = '';
          return false;
        }
      }
    });
  });

  detectLocation();
});
