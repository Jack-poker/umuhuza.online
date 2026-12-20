</main>
<nav class="bottom-nav" aria-label="Primary">
  <div class="bottom-nav-content">
    <a class="nav-pill active" href="?route=home"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5L12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-5H9v5H4a1 1 0 0 1-1-1v-8.5z"/></svg><small data-i18n="home">Home</small></a>
    <a class="nav-pill" href="?route=listings"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg><small data-i18n="listings">Listings</small></a>
    <a class="nav-pill" href="#requestModal" data-bs-toggle="modal"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg><small data-i18n="request">Requests</small></a>
    <a class="nav-pill" href="?route=<?= isLoggedIn() ? ((currentUser() && (currentUser()['account_type'] ?? '') === 'agent') ? 'agent-dashboard' : 'provider-dashboard') : 'login' ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/><path d="M5 20a7 7 0 0 1 14 0"/></svg><small data-i18n="profile">Profile</small></a>
    <a class="nav-pill" href="?route=about"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg><small data-i18n="about">About</small></a>
  </div>
</nav>
<div class="modal fade" id="requestModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content request-modal-card">
      <div class="modal-header border-0"><h5 class="modal-title fw-bold" data-i18n="request_form_title">Submit request</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body"><form method="POST" action="?route=submit-request" class="row g-3"><input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>"><div class="col-12"><label class="form-label small text-muted-custom" data-i18n="full_name">Name</label><div class="input-group"><span class="input-group-text"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/><path d="M5 20a7 7 0 0 1 14 0"/></svg></span><input class="form-control" name="name" data-i18n-placeholder="full_name" placeholder="Full name" required /></div></div><div class="col-md-6"><label class="form-label small text-muted-custom" data-i18n="phone_number">Phone</label><div class="input-group"><span class="input-group-text"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.79.63 2.65a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.43-1.18a2 2 0 0 1 2.11-.45c.86.3 1.75.51 2.65.63A2 2 0 0 1 22 16.92z"/></svg></span><input class="form-control" name="phone" data-i18n-placeholder="phone_number" placeholder="Phone" required /></div></div><div class="col-md-6"><label class="form-label small text-muted-custom" data-i18n="whatsapp">WhatsApp</label><div class="input-group"><span class="input-group-text"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 3H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h4l3 3 3-3h5a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1z"/><path d="M8 10h8M8 13h5"/></svg></span><input class="form-control" name="whatsapp" data-i18n-placeholder="whatsapp" placeholder="WhatsApp" /></div></div><div class="col-md-6"><label class="form-label small text-muted-custom" data-i18n="province">Location</label><div class="input-group"><span class="input-group-text"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><input class="form-control" name="province" data-i18n-placeholder="province" placeholder="Location" /></div></div><div class="col-md-6"><label class="form-label small text-muted-custom" data-i18n="request_type">Request type</label><select class="form-control" name="type" required><option value="">Select type...</option><optgroup label="Real Estate"><option value="real_estate">Property / Real Estate</option></optgroup><optgroup label="Home &amp; Building"><option value="electrician">Electrician</option><option value="plumber">Plumber</option><option value="painter">Painter</option><option value="welder">Welder</option><option value="cleaner">Cleaner</option><option value="security">Security Service</option></optgroup><optgroup label="Technical"><option value="mechanic">Mechanic (Vehicle Repair)</option><option value="technician">Technician (Electronics)</option><option value="it_support">IT Support</option><option value="freelancer">Freelancer / Consultant</option></optgroup><optgroup label="Transport &amp; Logistics"><option value="moto_taxi">Motorcycle Taxi (Moto)</option><option value="cab_taxi">Car Taxi / Private Hire</option><option value="courier_delivery">Parcel &amp; Courier Delivery</option><option value="goods_transport">Goods &amp; Cargo Transport</option><option value="moving">House / Office Moving</option></optgroup><optgroup label="Other"><option value="general">General / Other</option></optgroup></select></div><div class="col-12"><label class="form-label small text-muted-custom" data-i18n="budget">Budget</label><input class="form-control" name="budget" data-i18n-placeholder="budget" placeholder="Budget" /></div><div class="col-12"><label class="form-label small text-muted-custom" data-i18n="describe_need">Description</label><textarea class="form-control" name="description" rows="4" data-i18n-placeholder="describe_need" placeholder="Describe what you need" required></textarea></div><div class="col-12"><button class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2" type="submit" data-i18n="send_request"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>Send request</button></div></form></div>
    </div>
  </div>
</div>
<?php if (($_GET['route'] ?? '') !== 'admin-dashboard' && ($headerRoute ?? '') !== 'about'): ?>
<?php $hideFooterAbout = in_array($headerRoute ?? 'home', ['home', 'provider-dashboard', 'agent-dashboard'], true); ?>
<?php $hideFooterInfo = ($headerRoute ?? 'home') === 'home'; ?>
<footer class="footer text-white py-5 mt-5<?= ($headerRoute ?? '') === 'about' ? ' footer--about' : '' ?><?= ($headerRoute ?? '') === 'home' ? ' footer--home' : '' ?>">
  <div class="container row g-4">
    <?php if (!$hideFooterAbout): ?>
    <div class="col-md-4">
      <h5 data-i18n="footer_about_title">About UMUHUZA.ONLINE</h5>
      <p class="text-light" data-i18n="footer_about_desc">UMUHUZA.ONLINE is a local property and service platform that helps buyers, renters, agents, and service providers discover trusted opportunities, request help, and connect faster in Rwanda.</p>
    </div>
    <?php endif; ?>
    <?php if (!$hideFooterInfo): ?>
    <div class="<?= $hideFooterAbout ? 'col-md-6' : 'col-md-4' ?>">
      <h5 data-i18n="quick_links">Quick Links</h5>
      <a href="?route=home" class="d-block text-light mb-2" data-i18n="home">Home</a>
      <a href="?route=listings" class="d-block text-light mb-2" data-i18n="listings">Listings</a>
      <a href="?route=register" class="d-block text-light mb-2" data-i18n="provider_registration_link">Provider Registration</a>
      <a href="?route=about" class="d-block text-light mb-2" data-i18n="about">About</a>
    </div>
    <div class="<?= $hideFooterAbout ? 'col-md-6' : 'col-md-4' ?>">
      <h5 data-i18n="contact">Contact</h5>
      <p class="mb-1 text-light"><span data-i18n="footer_call_label">Call:</span> <a href="tel:+250788367073" class="text-light text-decoration-none fw-semibold">+250 788 367 073</a></p>
      <p class="mb-1 text-light"><span data-i18n="footer_whatsapp_label">WhatsApp:</span> <a href="https://wa.me/250788367073" class="text-light text-decoration-none fw-semibold" target="_blank">+250 788 367 073</a></p>
      <p class="mb-0 text-light" data-i18n="terms_privacy">Terms & Privacy</p>
    </div>
    <?php endif; ?>
    <?php if (($headerRoute ?? 'home') === 'home'): ?>
    <div class="col-12 footer-copyright">
      <small>© 2026 UMUHUZA. All rights reserved.</small>
    </div>
    <?php endif; ?>
  </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="public/assets/js/app.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/app.js') ?>"></script>
<script src="public/assets/js/theme-mode.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/theme-mode.js') ?>"></script>
<script src="public/assets/js/onboarding-premium.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/onboarding-premium.js') ?>"></script>
<script src="public/assets/js/wizard.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/wizard.js') ?>"></script>
<script src="public/assets/js/marketplace-ui.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/marketplace-ui.js') ?>"></script>
<?php if (isLoggedIn()): ?>
<script>
    window.VAPID_PUBLIC_KEY = '<?= defined('VAPID_PUBLIC_KEY') ? VAPID_PUBLIC_KEY : '' ?>';
</script>
<script src="public/assets/js/push.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/push.js') ?>"></script>
<?php endif; ?>

<!-- AI Assistant Chat Interface -->
<button id="aiChatToggle" class="floating-ai-btn" type="button" aria-label="AI Assistant" aria-expanded="false" aria-controls="aiChatContainer">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true"><path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/></svg>
  <span class="ai-btn-label">AI Assistant</span>
</button>
<div id="aiChatContainer" style="display:none; position:fixed; inset:0; z-index:1050; background:rgba(0,0,0,0); pointer-events:none;">
  <div id="aiChatPanel" class="ai-chat-panel" style="pointer-events:auto;">
    <div class="ai-chat-header">
      <div class="ai-chat-header-left">
        <div class="ai-chat-avatar" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="5"/>
            <path d="M12 1L12 21M5.5 7l1.5 14 6-2 5 5"/>
            <path d="M19.5 7l-1.5 14-6-2-5 5"/>
          </svg>
        </div>
        <div>
          <h3 class="ai-chat-title">UMUHUZA AI</h3>
          <p class="ai-chat-subtitle">Your intelligent property &amp; service assistant</p>
        </div>
      </div>
      <div class="ai-chat-header-actions">
        <button id="aiChatClear" class="ai-chat-icon-btn" type="button" aria-label="Clear conversation">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V3a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"/><path d="M5 6h14v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z"/></svg>
        </button>
        <button id="aiChatNew" class="ai-chat-icon-btn" type="button" aria-label="New conversation">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 5v14M5 12h14"/>
          </svg>
        </button>
        <button id="aiChatClose" class="ai-chat-icon-btn" type="button" aria-label="Close AI Assistant">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6L6 18M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>
    <div id="aiChatMessages" class="ai-chat-messages" role="log" aria-live="polite" aria-label="Conversation messages"></div>
    <div class="ai-chat-composer">
      <form id="aiChatForm" class="ai-chat-form">
        <textarea id="aiChatInput" name="message" class="ai-chat-input" placeholder="Ask about properties, services, or locations..." rows="1" maxlength="1000" aria-label="Type a message" autocomplete="off"></textarea>
        <button id="aiChatSend" type="submit" class="ai-chat-send-btn" aria-label="Send message" disabled>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2L15 22L11 13L2 9L22 2Z"/></svg>
          <span>Send</span>
        </button>
      </form>
      <button id="aiChatClearBottom" class="ai-chat-clear" type="button" aria-label="Clear conversation">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V3a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"/><path d="M5 6h14v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z"/></svg>
        <span>Clear</span>
      </button>
    </div>
  </div>
</div>

<script>
(function() {
  const toggle = document.getElementById('aiChatToggle');
  const panel = document.getElementById('aiChatPanel');
  const closeBtn = document.getElementById('aiChatClose');
  const newBtn = document.getElementById('aiChatNew');
  const chatContainer = document.getElementById('aiChatContainer');
  const messagesDiv = document.getElementById('aiChatMessages');
  const chatForm = document.getElementById('aiChatForm');
  const input = document.getElementById('aiChatInput');
  const sendBtn = document.getElementById('aiChatSend');
  const clearBtn = document.getElementById('aiChatClear');

  let conversationOpen = false;
  let isSending = false;
  let lastMessage = '';
  let closeTimer = null;

  // Store user location hint globally for AI context
  window._umLocation = '';
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      function(pos) {
        // We can't reverse-geocode without API, so just mark that user is in Rwanda scope
        window._umLocation = 'Rwanda (GPS detected)';
      },
      function() { /* denied or unavailable - no action needed */ },
      { timeout: 3000, maximumAge: 300000 }
    );
  }
  // Also read from PHP session if available
  var _phpLoc = '<?= htmlspecialchars(($_SESSION['current_province'] ?? '') . (isset($_SESSION['current_district']) ? ' / ' . $_SESSION['current_district'] : ''), ENT_QUOTES, 'UTF-8') ?>';
  if (_phpLoc.trim()) { window._umLocation = _phpLoc; }

  const AI_STRINGS = {
    lng: '<?= currentLang() ?>',
    welcome: <?= json_encode(__('ai_welcome')) ?>,
    welcome_body: <?= json_encode(__('ai_welcome_body')) ?>,
    subtitle: <?= json_encode(__('ai_subtitle')) ?>,
    retry: <?= json_encode(__('ai_retry')) ?>,
    clear: <?= json_encode(__('ai_clear')) ?>,
    send: <?= json_encode(__('ai_send')) ?>,
    placeholder: <?= json_encode(__('ai_placeholder')) ?>,
    typing: <?= json_encode(__('ai_typing')) ?>,
    error_generic: <?= json_encode(__('ai_error_generic')) ?>,
    error_unavailable: <?= json_encode(__('ai_error_unavailable')) ?>,
    suggest_find_house: <?= json_encode(__('ai_suggest_find_house')) ?>,
    suggest_rent: <?= json_encode(__('ai_suggest_rent')) ?>,
    suggest_buy: <?= json_encode(__('ai_suggest_buy')) ?>,
    suggest_provider: <?= json_encode(__('ai_suggest_provider')) ?>,
    suggest_nearby: <?= json_encode(__('ai_suggest_nearby')) ?>,
    suggest_question: <?= json_encode(__('ai_suggest_question')) ?>,
    ai_no_results: <?= json_encode(__('ai_no_results')) ?>,
    ai_results_found: <?= json_encode(__('ai_results_found')) ?>,
  };

  function t(key, ...args) {
    let text = AI_STRINGS[key] || key;
    args.forEach(arg => { text = text.replace('%d', arg); });
    return text;
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(String(text)));
    return div.innerHTML;
  }

  function formatBold(text) {
    return String(text).replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
  }

  function formatRichText(text) {
    const escaped = escapeHtml(text);
    const lines = escaped.split('\n');
    const htmlParts = [];
    let inList = false;
    lines.forEach(line => {
      const trimmed = line.trim();
      const listMatch = trimmed.match(/^[-•]\s+(.+)$/);
      if (listMatch) {
        if (!inList) { htmlParts.push('<ul>'); inList = true; }
        htmlParts.push('<li>' + formatBold(listMatch[1]) + '</li>');
      } else {
        if (inList) { htmlParts.push('</ul>'); inList = false; }
        const content = formatBold(line);
        if (trimmed.length > 0) {
          htmlParts.push('<p>' + content + '</p>');
        }
      }
    });
    if (inList) htmlParts.push('</ul>');
    return htmlParts.join('');
  }

  function openChat() {
    if (closeTimer !== null) {
      window.clearTimeout(closeTimer);
      closeTimer = null;
    }
    conversationOpen = true;
    chatContainer.classList.remove('is-open');
    chatContainer.style.display = 'block';
    chatContainer.style.pointerEvents = 'auto';
    panel.getBoundingClientRect();
    chatContainer.classList.add('is-open');
    // Dim backdrop
    chatContainer.style.background = 'rgba(15,23,42,0.32)';
    const hasConversation = Boolean(messagesDiv.querySelector('.ai-chat-message, .ai-result-card, .ai-chat-typing'));
    const hasWelcome = Boolean(messagesDiv.querySelector('.ai-chat-welcome'));
    if (!hasConversation && !hasWelcome) {
      renderWelcome();
    }
    input.focus();
    toggle.setAttribute('aria-expanded', 'true');
    if (hasConversation) {
      setTimeout(() => { messagesDiv.scrollTop = messagesDiv.scrollHeight; }, 50);
    }
  }

  function closeChat() {
    conversationOpen = false;
    chatContainer.classList.remove('is-open');
    chatContainer.style.background = 'rgba(0,0,0,0)';
    toggle.setAttribute('aria-expanded', 'false');
    if (closeTimer !== null) window.clearTimeout(closeTimer);
    const hideDelay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 360;
    closeTimer = window.setTimeout(() => {
      chatContainer.style.display = 'none';
      chatContainer.style.pointerEvents = 'none';
      closeTimer = null;
    }, hideDelay);
  }

  function clearChat() {
    lastMessage = '';
    isSending = false;
    messagesDiv.innerHTML = '';
    chatForm.reset();
    sendBtn.disabled = true;
    input.style.height = 'auto';
    renderWelcome();
    input.focus();
  }

  toggle.addEventListener('click', () => {
    if (conversationOpen) closeChat();
    else openChat();
  });

  closeBtn.addEventListener('click', closeChat);

  newBtn.addEventListener('click', clearChat);

  clearBtn.addEventListener('click', clearChat);
  const clearBottomBtn = document.getElementById('aiChatClearBottom');
  if (clearBottomBtn) clearBottomBtn.addEventListener('click', clearChat);

  // Deep-linking / URL trigger
  if (window.location.hash === '#ai-chat' || new URLSearchParams(window.location.search).get('chat') === 'open') {
    setTimeout(openChat, 200);
  }

  chatContainer.addEventListener('click', (e) => {
    if (e.target === chatContainer) closeChat();
  });

  function updateSendButton() {
    sendBtn.disabled = isSending || input.value.trim().length === 0;
  }

  function autoResize() {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 120) + 'px';
  }

  input.addEventListener('input', () => {
    autoResize();
    updateSendButton();
  });

  function createTypingIndicator() {
    const div = document.createElement('div');
    div.className = 'ai-chat-message ai-chat-message-assistant';
    const bubble = document.createElement('div');
    bubble.className = 'ai-chat-message-bubble';
    const typing = document.createElement('div');
    typing.className = 'ai-chat-typing';
    typing.setAttribute('aria-label', 'AI is processing');
    typing.innerHTML = '<span class="ai-chat-typing-dot"></span><span class="ai-chat-typing-dot"></span><span class="ai-chat-typing-dot"></span>';
    bubble.appendChild(typing);
    div.appendChild(bubble);
    messagesDiv.appendChild(div);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }

  function addMessage(text, sender) {
    const div = document.createElement('div');
    div.className = 'ai-chat-message ' + (sender === 'user' ? 'ai-chat-message-user' : 'ai-chat-message-assistant');

    const bubble = document.createElement('div');
    bubble.className = 'ai-chat-message-bubble';
    if (sender === 'user') {
      bubble.textContent = String(text);
    } else {
      bubble.innerHTML = formatRichText(stripEmoji(String(text)));
    }

    div.appendChild(bubble);
    messagesDiv.appendChild(div);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }

  const SUGGESTION_ICONS = {
    home: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5V21a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg>',
    key: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7" cy="15" r="4"/><path d="m21 3-9.6 9.6"/></svg>',
    tag: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><circle cx="8" cy="8" r="6"/></svg>',
    tool: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    location: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    question: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
  };

  function renderWelcome() {
    const welcomeDiv = document.createElement('div');
    welcomeDiv.className = 'ai-chat-welcome';

    const iconDiv = document.createElement('div');
    iconDiv.className = 'ai-chat-welcome-icon';
    iconDiv.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1L12 21M5.5 7l1.5 14 6-2 5 5"/><path d="M19.5 7l-1.5 14-6-2-5 5"/></svg>';
    welcomeDiv.appendChild(iconDiv);

    const textDiv = document.createElement('div');
    textDiv.className = 'ai-chat-welcome-text';
    textDiv.innerHTML = '<p class="ai-chat-welcome-title">' + AI_STRINGS.welcome + '</p>' +
      '<p class="ai-chat-welcome-body">' + AI_STRINGS.welcome_body + '</p>';
    welcomeDiv.appendChild(textDiv);

    const suggestionsDiv = document.createElement('div');
    suggestionsDiv.className = 'ai-chat-suggestions';

    const suggestions = [
      { iconKey: 'home', labelKey: 'ai_suggest_find_house' },
      { iconKey: 'key', labelKey: 'ai_suggest_rent' },
      { iconKey: 'tag', labelKey: 'ai_suggest_buy' },
      { iconKey: 'tool', labelKey: 'ai_suggest_provider' },
      { iconKey: 'location', labelKey: 'ai_suggest_nearby' },
      { iconKey: 'question', labelKey: 'ai_suggest_question' },
    ];

suggestions.forEach(s => {
      const card = document.createElement('button');
      card.type = 'button';
      card.className = 'ai-chat-suggestion-card';

      // Map iconKey to the corresponding AI_STRINGS key first
      const labelKeys = {
        home: 'suggest_find_house',
        key: 'suggest_rent',
        tag: 'suggest_buy',
        tool: 'suggest_provider',
        location: 'suggest_nearby',
        question: 'suggest_question'
      };
      const displayKey = labelKeys[s.iconKey] || s.labelKey;

      card.setAttribute('aria-label', t(displayKey));

      const icon = document.createElement('span');
      icon.className = 'ai-chat-suggestion-icon';
      icon.setAttribute('aria-hidden', 'true');
      icon.innerHTML = SUGGESTION_ICONS[s.iconKey];

      const label = document.createElement('span');
      label.className = 'ai-chat-suggestion-label';
      label.textContent = t(displayKey);

      card.appendChild(icon);
      card.appendChild(label);
      suggestionsDiv.appendChild(card);

      card.addEventListener('click', () => {
        const prompts = {
          home: "Show me available houses to buy",
          key: "Show me houses for rent in Kigali",
          tag: "Show me properties available for sale",
          tool: "Find me a plumber or electrician in Kigali",
          location: "Show me all available listings and properties in Kigali",
          question: "What services are available on UMUHUZARWANDA.ONLINE?"
        };
        input.value = prompts[s.iconKey] || '';
        chatForm.dispatchEvent(new Event('submit'));
      });
    });

    welcomeDiv.appendChild(suggestionsDiv);
    messagesDiv.appendChild(welcomeDiv);
  }

  function stripEmoji(str) {
    return String(str).replace(/[\u{1F1E6}-\u{1F1FF}\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{FE0F}\u{200D}\u{20E3}\u{E0020}-\u{E007F}]/gu, '').replace(/[ \t]{2,}/g, ' ').trim();
  }

  function renderResults(results) {
    if (!results || !results.length) {
      return; // No results from DB — AI text response already handles this case
    }

    const wrapper = document.createElement('div');
    wrapper.className = 'ai-result-list';
    wrapper.setAttribute('role', 'list');
    wrapper.setAttribute('aria-label', 'Matching listings');

    const countEl = document.createElement('p');
    countEl.className = 'ai-results-count';
    countEl.style.cssText = 'font-weight: 600; margin: 0 0 10px; font-size: 0.82rem; color: var(--muted-foreground); text-transform: uppercase; letter-spacing: 0.03em;';
    countEl.textContent = results.length + ' result' + (results.length !== 1 ? 's' : '') + ' found';
    wrapper.appendChild(countEl);

    results.slice(0, 4).forEach(function(item) {
      const isProvider = !item.title && (item.full_name || item.service_category);
      const card = document.createElement('a');
      card.className = 'ai-result-card';
      card.setAttribute('role', 'listitem');

      if (isProvider) {
        // Provider card
        card.href = item.id ? '?route=listings&keyword=' + encodeURIComponent(item.full_name || '') : '#';
        card.setAttribute('aria-label', 'View provider: ' + (item.full_name || 'Provider'));

        const initial = (item.full_name || item.service_category || 'P').charAt(0).toUpperCase();
        card.innerHTML =
          '<div style="display:flex;align-items:center;gap:12px;">' +
            '<div style="width:44px;height:44px;border-radius:50%;background:rgba(249,115,22,0.12);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.1rem;color:#F97316;flex-shrink:0;">' + initial + '</div>' +
            '<div style="flex:1;min-width:0;">' +
              '<div style="font-weight:700;font-size:0.9rem;color:var(--foreground);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + (item.full_name || 'Verified Provider') + '</div>' +
              '<div style="font-size:0.75rem;color:var(--muted-foreground);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:2px;">' + (item.service_category || '') + (item.district ? ' &bull; ' + item.district + (item.province ? ', ' + item.province : '') : '') + '</div>' +
            '</div>' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;color:var(--muted-foreground)" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>' +
          '</div>';

      } else {
        // Property/listing card
        card.href = item.id ? '?route=listing&id=' + item.id : '#';
        card.setAttribute('aria-label', 'View listing: ' + (item.title || 'Property'));

        const purpose = (item.listing_purpose || '').toLowerCase();
        const purposeLabel = purpose.indexOf('rent') !== -1 ? 'For Rent' : (purpose.indexOf('buy') !== -1 || purpose.indexOf('sale') !== -1 ? 'For Sale' : '');
        const badgeBg = purpose.indexOf('rent') !== -1 ? 'rgba(249,115,22,0.12)' : 'rgba(59,130,246,0.12)';
        const badgeColor = purpose.indexOf('rent') !== -1 ? '#EA580C' : '#1D4ED8';
        const locationStr = [item.district, item.province].filter(Boolean).join(', ');
        const imgSrc = item.image_path || 'public/assets/logo_wide.png';
        const price = item.price ? 'RWF ' + Number(item.price).toLocaleString() : '';

        card.innerHTML =
          '<div style="display:flex;align-items:flex-start;gap:10px;">' +
            '<img src="' + imgSrc + '" alt="' + (item.title || 'Listing') + '" style="width:52px;height:52px;border-radius:8px;object-fit:cover;flex-shrink:0;background:#f1f5f9;" loading="lazy" onerror="this.src=\'public/assets/logo_wide.png\'">' +
            '<div style="flex:1;min-width:0;">' +
              '<div style="font-weight:700;font-size:0.9rem;color:var(--foreground);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + (item.title || 'Listing') + '</div>' +
              (locationStr ? '<div style="font-size:0.75rem;color:var(--muted-foreground);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' +
                '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;margin-right:2px;" aria-hidden="true"><path d="M12 21s6-5.2 6-11a6 6 0 1 0-12 0c0 5.8 6 11 6 11z"/><circle cx="12" cy="10" r="2.5"/></svg>' +
                locationStr + '</div>' : '') +
              '<div style="display:flex;align-items:center;gap:6px;margin-top:5px;">' +
                (price ? '<span style="font-weight:700;font-size:0.85rem;color:#F97316;">' + price + '</span>' : '') +
                (purposeLabel ? '<span style="padding:1px 6px;border-radius:4px;font-size:0.7rem;font-weight:600;background:' + badgeBg + ';color:' + badgeColor + ';">' + purposeLabel + '</span>' : '') +
              '</div>' +
            '</div>' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:3px;color:var(--muted-foreground)" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>' +
          '</div>';
      }

      wrapper.appendChild(card);
    });

    messagesDiv.appendChild(wrapper);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }

  function showError(messageKey, onRetry) {
    const existingError = messagesDiv.querySelector('.ai-chat-error');
    if (existingError) existingError.remove();

    const errorDiv = document.createElement('div');
    errorDiv.className = 'ai-chat-error';
    errorDiv.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg><span class="ai-chat-error-message"></span>';
    const errorMessage = Object.prototype.hasOwnProperty.call(AI_STRINGS, messageKey)
      ? t(messageKey)
      : String(messageKey || t('error_generic'));
    errorDiv.querySelector('.ai-chat-error-message').textContent = errorMessage;

    if (typeof onRetry === 'function') {
      const retryBtn = document.createElement('button');
      retryBtn.className = 'ai-chat-retry';
      retryBtn.type = 'button';
      retryBtn.textContent = t('retry');
      retryBtn.setAttribute('aria-label', 'Retry');
      retryBtn.addEventListener('click', onRetry);
      errorDiv.appendChild(retryBtn);
    }
    messagesDiv.appendChild(errorDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && conversationOpen) {
      closeChat();
      toggle.focus();
    }
  });

  chatForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = input.value.trim();
    if (!message || isSending) return;

    if (message.length > 1000) {
      showError('error_generic');
      return;
    }

    isSending = true;
    lastMessage = message;
    updateSendButton();

    addMessage(message, 'user');

    const typingDiv = createTypingIndicator();

    try {
      const response = await fetch('?route=api-ai-chat', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: message, location_hint: window._umLocation || '' })
      });
      const data = await response.json();

      const typingIndicator = messagesDiv.querySelector('.ai-chat-typing');
      if (typingIndicator) typingIndicator.remove();

      if (data.success) {
        addMessage(data.response || '', 'assistant');
        if (data.results && data.results.length > 0) {
          renderResults(data.results);
        }
      } else {
        const failureMessage = typeof data.response === 'string' && data.response.trim()
          ? data.response.trim().slice(0, 300)
          : 'error_generic';
        showError(failureMessage, () => {
          messagesDiv.querySelector('.ai-chat-error')?.remove();
          if (lastMessage) {
            input.value = lastMessage;
            chatForm.dispatchEvent(new Event('submit'));
          }
        });
      }
    } catch (err) {
      const typingIndicator = messagesDiv.querySelector('.ai-chat-typing');
      if (typingIndicator) typingIndicator.remove();
      showError('error_unavailable', () => {
        messagesDiv.querySelector('.ai-chat-error')?.remove();
        if (lastMessage) {
          input.value = lastMessage;
          chatForm.dispatchEvent(new Event('submit'));
        }
      });
    } finally {
      isSending = false;
      updateSendButton();
      input.focus();
    }
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      chatForm.dispatchEvent(new Event('submit'));
    }
  });

  if (new URLSearchParams(window.location.search).has('ai-chat')) {
    openChat();
  }
})();
</script>
</body>
</html>
