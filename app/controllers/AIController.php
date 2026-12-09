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
