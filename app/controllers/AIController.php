<?php

require_once __DIR__ . '/../services/AIService.php';

/**
 * AI Assistant Controller - handles all AI-related requests.
 * Routes are handled in index.php with the 'api-ai-chat' route.
 */

class AIController {
    /**
     * Handle AI chat requests.
     * Called from index.php route 'api-ai-chat'.
     */
    public static function chat(?PDO $pdo = null): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        header('Content-Type: application/json');

        // Rate limiting - 20 requests per minute per IP
        if (!checkRateLimit('ai_chat', 20, 60)) {
            http_response_code(429);
            echo json_encode([
                'success' => false,
                'error' => 'rate_limit',
                'response' => __('ai_rate_limited'),
                'results' => [],
            ]);
            return;
        }

        // Get user message from POST body
        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody, true);

        if (empty($data) || !isset($data['message'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'invalid_request',
                'response' => __('ai_invalid_message'),
                'results' => [],
            ]);
            return;
        }

        $message = sanitize($data['message'] ?? '');
        if (strlen($message) > 1000) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'message_too_long',
                'response' => __('ai_message_too_long'),
                'results' => [],
            ]);
            return;
        }

        // Get conversation context from session
        $context = [];
        if (isset($_SESSION['ai_context'])) {
            $context = $_SESSION['ai_context'];
        }

        $context[] = <<<'SITE_CONTEXT'
PUBLIC UMUHUZA.ONLINE INFORMATION:
- UMUHUZA.ONLINE connects property buyers and renters with real estate agents and local service providers across Rwanda.
- How it works: users browse property and service listings or submit a request without an account. Requests are matched with nearby providers by location and need. Clients contact providers directly by phone or WhatsApp, with no commission.
- Plans: Free is 0 RWF/month and includes up to 5 listings per week, standard search visibility, 5 free instant leads monthly, and delayed lead throttling. Premium is 3,000 RWF/month and includes up to 20 listings per week, priority search ranking, instant lead notifications, and a Verified Provider Badge. Super VIP is 5,000 RWF/month and includes unlimited listings, #1 search placement, instant lead delivery and SMS, a VIP Featured Badge, and dedicated support.
- Posting: providers and agents register, then use the Provider Dashboard's Post Listing option to add a title, price, location, description, and photos.
- Requests: a client can submit a request without an account by providing a name, contact phone, location, request type, and brief description.
- Verification: platform administrators check account registration and phone numbers; verified accounts receive a Verified badge.
- Mobile: the marketplace works on smartphones, tablets, and desktop computers.
- Public contact: call or WhatsApp +250 788 367 073 at https://wa.me/250788367073.
- Public pages: About is ?route=about, listings are ?route=listings, and provider registration is ?route=register.
Use these public facts to answer questions about UMUHUZA.ONLINE. Do not invent plan features, prices, policies, or contact details. Do not claim access to a person's private account, payment status, admin tools, passwords, or internal system records; direct account-specific questions to the relevant dashboard without requesting passwords.
SITE_CONTEXT;

        // Build location context from multiple sources
        $locationParts = [];
        
        // 1. PHP session province/district (set on login or location detection)
        $sessionProvince = $_SESSION['current_province'] ?? null;
        $sessionDistrict = $_SESSION['current_district'] ?? null;
        if ($sessionProvince) {
            $locationParts[] = $sessionProvince . ($sessionDistrict ? ' / ' . $sessionDistrict : '');
        }
        
        // 2. Client-supplied location hint (from JS navigator.geolocation or reverse lookup)
        $clientLocationHint = sanitize($data['location_hint'] ?? '');
        if (!empty($clientLocationHint) && strlen($clientLocationHint) < 200) {
            $locationParts[] = $clientLocationHint;
        }

        // 3. Fall back to Rwanda as default marketplace context
        if (empty($locationParts)) {
            $locationParts[] = 'Rwanda (UMUHUZARWANDA.ONLINE marketplace)';
        }

        $context[] = "User location context: " . implode(' | ', $locationParts);
        $context[] = "IMPORTANT: You are operating on UMUHUZARWANDA.ONLINE, a Rwanda real-estate and service marketplace. When the user asks about 'nearby' properties or services, always respond with listings from the LIVE UMUHUZA INVENTORY provided in your context. Never ask the user for their location — just show available listings from Rwanda. If no listings match a specific location, show general listings and inform the user what's currently available.";

        // Call AI service
        $ai = AIService::instance();
        $result = $ai->chat($message, $context, $pdo);

        // Update conversation context
        if ($result['success']) {
            $context[] = "User: " . $message;
            $context[] = "Assistant: " . substr($result['response'], 0, 300);
            // Keep only last 10 context entries
            if (count($context) > 10) {
                $context = array_slice($context, -10);
            }
            $_SESSION['ai_context'] = $context;
        }

        echo json_encode($result);
    }
}
