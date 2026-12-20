<?php

/**
 * AI Assistant Service for UMUHUZA.ONLINE
 * Server-side integration with Groq API (OpenAI-compatible)
 * Falls back to Gemini, then OpenAI, with intelligent DB inventory search
 *
 * All AI API requests are server-side only.
 * API keys are never exposed to the browser.
 */

final class AIService {
    private static ?AIService $instance = null;
    private string $apiKey;
    private string $model;
    private int $maxTokens;
    private float $temperature;
    private string $provider; // 'groq', 'gemini', 'openai'

    private function __construct() {
        // Load .env if getenv is not populated
        if (empty(getenv('GROQ_API_KEY')) && empty(getenv('GEMINI_API_KEY')) && empty(getenv('OPENAI_API_KEY'))) {
            $envPath = dirname(__DIR__, 2) . '/.env';
            if (file_exists($envPath)) {
                $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || strpos($line, '#') === 0) continue;
                    if (strpos($line, '=') !== false) {
                        [$k, $v] = explode('=', $line, 2);
                        $k = trim($k);
                        $v = trim($v);
                        putenv("$k=$v");
                        $_ENV[$k] = $v;
                    }
                }
            }
        }

        // Prefer Groq, then Gemini, then OpenAI
        if (!empty(getenv('GROQ_API_KEY'))) {
            $this->provider = 'groq';
            $this->apiKey = getenv('GROQ_API_KEY');
            $this->model = getenv('GROQ_MODEL') ?: 'qwen/qwen3.8-27b';
            $this->maxTokens = (int)(getenv('GROQ_MAX_TOKENS') ?: 800);
            $this->temperature = (float)(getenv('GROQ_TEMPERATURE') ?: 0.7);
        } elseif (!empty(getenv('GEMINI_API_KEY'))) {
            $this->provider = 'gemini';
            $this->apiKey = getenv('GEMINI_API_KEY');
            $this->model = getenv('GEMINI_MODEL') ?: 'gemini-2.0-flash';
            $this->maxTokens = (int)(getenv('GEMINI_MAX_TOKENS') ?: 800);
            $this->temperature = (float)(getenv('GEMINI_TEMPERATURE') ?: 0.7);
        } else {
            $this->provider = 'openai';
            $this->apiKey = getenv('OPENAI_API_KEY') ?: '';
            $this->model = getenv('OPENAI_MODEL') ?: 'gpt-4o';
            $this->maxTokens = (int)(getenv('OPENAI_MAX_TOKENS') ?: 800);
            $this->temperature = (float)(getenv('OPENAI_TEMPERATURE') ?: 0.7);
        }
    }

    public static function instance(): AIService {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function model(): string {
        return $this->model;
    }

    public function provider(): string {
        return $this->provider;
    }

    /**
     * Search live database inventory matching user query
     */
    public function searchInventory(?PDO $pdo, string $query): array {
        if (!$pdo) {
            global $pdo;
        }
        if (!$pdo) {
            return ['results' => [], 'context' => []];
        }

        $q = mb_strtolower(trim($query));
        $results = [];
        $contextLines = [];

        // Check for provider query
        $isProviderQuery = preg_match('/\b(plumber|plumbing|electrician|mechanic|umukanishi|umutetsi|technician|repair|cleaner|service|provider|abatanga|cleaning|carpenter|painter)\b/i', $q);

        // Location identification
        $locations = ['kigali', 'gasabo', 'kicukiro', 'nyarugenge', 'huye', 'musanze', 'rubavu', 'rwamagana', 'bugesera', 'muhanga', 'rusizi'];
        $foundLoc = null;
        foreach ($locations as $loc) {
            if (strpos($q, $loc) !== false) {
                $foundLoc = $loc;
                break;
            }
        }

        // Listing purpose
        $purpose = null;
        if (preg_match('/\b(rent|gukodesha|kodesha|rental|ubukode)\b/i', $q)) {
            $purpose = 'rent';
        } elseif (preg_match('/\b(buy|sale|kugura|gurisha|purchase|kugurisha)\b/i', $q)) {
            $purpose = 'buy';
        }

        // 1. Search providers if relevant
        if ($isProviderQuery) {
            $sql = "SELECT id, full_name, username, service_category, province, district FROM users WHERE (role = 'provider' OR role = 'agent') AND status = 'active'";
            $params = [];
            if ($foundLoc) {
                $sql .= " AND (LOWER(province) LIKE ? OR LOWER(district) LIKE ?)";
                $params[] = "%$foundLoc%";
                $params[] = "%$foundLoc%";
            }
            try {
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($providers as $p) {
                    $cat = mb_strtolower($p['service_category'] ?? '');
                    if (strpos($q, 'mechanic') !== false || strpos($q, 'umukanishi') !== false) {
                        if (strpos($cat, 'mechanic') === false) continue;
                    }
                    if (strpos($q, 'plumber') !== false || strpos($q, 'plumbing') !== false) {
                        if (strpos($cat, 'plumb') === false) continue;
                    }

                    $results[] = [
                        'id' => (int)$p['id'],
                        'full_name' => $p['full_name'] ?: $p['username'],
                        'service_category' => $p['service_category'] ?: 'Verified Provider',
                        'province' => $p['province'] ?? '',
                        'district' => $p['district'] ?? '',
                    ];
                    $contextLines[] = "Verified Provider: {$p['full_name']} (Category: {$p['service_category']}, Location: {$p['province']} / {$p['district']}, Link: ?route=listings&keyword=" . urlencode($p['full_name']) . ")";
                }
            } catch (\Exception $e) {
                error_log("AIService provider search error: " . $e->getMessage());
            }
        }

        // 2. Search listings (properties & services)
        $listSql = "SELECT l.*, c.name as category_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id WHERE (l.status = 'active' OR l.status = 'approved')";
        $listParams = [];

        if ($foundLoc) {
            $listSql .= " AND (LOWER(l.province) LIKE ? OR LOWER(l.district) LIKE ?)";
            $listParams[] = "%$foundLoc%";
            $listParams[] = "%$foundLoc%";
        }

        if ($purpose === 'rent') {
            $listSql .= " AND (LOWER(l.listing_purpose) LIKE '%rent%' OR LOWER(l.title) LIKE '%rent%' OR LOWER(l.title) LIKE '%house%' OR LOWER(l.title) LIKE '%inzu%' OR LOWER(l.title) LIKE '%apartment%')";
        } elseif ($purpose === 'buy') {
            $listSql .= " AND (LOWER(l.listing_purpose) LIKE '%buy%' OR LOWER(l.listing_purpose) LIKE '%sale%')";
        }

        // Specific keyword matching if provided
        $words = preg_split('/\s+/', $q);
        $searchTerms = [];
        foreach ($words as $w) {
            $w = trim($w);
            if (strlen($w) >= 4 && !in_array($w, ['have', 'need', 'want', 'show', 'find', 'near', 'what', 'with', 'ndashaka', 'shaka', 'kigali', 'house', 'inzu', 'available', 'listings', 'nearby', 'browse', 'explore', 'please', 'that', 'this', 'from', 'about', 'your', 'amatangazo', 'serivisi', 'imitungo', 'platform', 'service'])) {
                $searchTerms[] = $w;
            }
        }

        if (!empty($searchTerms)) {
            $termClauses = [];
            foreach ($searchTerms as $term) {
                // If term is plumber or plumbing, search plumb
                $searchRoot = $term;
                if (preg_match('/^(plumb|clean|paint|build|electr)/', $term, $m)) {
                    $searchRoot = $m[1];
                }
                $termClauses[] = "(LOWER(l.title) LIKE ? OR LOWER(l.description) LIKE ?)";
                $listParams[] = "%$searchRoot%";
                $listParams[] = "%$searchRoot%";
            }
            $listSql .= " AND (" . implode(' OR ', $termClauses) . ")";
        }

        $listSql .= " ORDER BY l.id DESC LIMIT 4";

        try {
            $stmt = $pdo->prepare($listSql);
            $stmt->execute($listParams);
            $listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fallback A: If user asked for properties/rent but got no results, get top active listings
            if (empty($listings) && empty($results) && (strpos($q, 'house') !== false || strpos($q, 'inzu') !== false || strpos($q, 'rent') !== false || strpos($q, 'apartment') !== false)) {
                $fallbackStmt = $pdo->query("SELECT l.*, c.name as category_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id WHERE (l.status = 'active' OR l.status = 'approved') ORDER BY l.id DESC LIMIT 3");
                $listings = $fallbackStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            // Fallback B: For generic/browse/nearby/all queries, always return featured listings
            $isGenericQuery = preg_match('/\b(all|nearby|near|available|list|listings|show|browse|explore|properties|services|what.s|whats|amatangazo|serivisi|imitungo)\b/i', $q);
            if (empty($listings) && empty($results) && $isGenericQuery) {
                $fallbackStmt = $pdo->query("SELECT l.*, c.name as category_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id WHERE (l.status = 'active' OR l.status = 'approved') ORDER BY l.id DESC LIMIT 4");
                $listings = $fallbackStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            // Fallback C: If still nothing and query has enough length (not just 1-2 words), show all active
            if (empty($listings) && empty($results) && str_word_count($q) >= 3) {
                $fallbackStmt = $pdo->query("SELECT l.*, c.name as category_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id WHERE (l.status = 'active' OR l.status = 'approved') ORDER BY l.id DESC LIMIT 4");
                $listings = $fallbackStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            foreach ($listings as $l) {
                $coverUrl = 'public/assets/logo_wide.png';
                if (function_exists('listingCoverUrl')) {
                    $coverUrl = listingCoverUrl($l);
                } elseif (!empty($l['image_path'])) {
                    $coverUrl = $l['image_path'];
                }

                $results[] = [
                    'id' => (int)$l['id'],
                    'title' => $l['title'],
                    'price' => (float)$l['price'],
                    'listing_purpose' => $l['listing_purpose'] ?: ($purpose === 'rent' ? 'Rent' : 'Buy'),
                    'property_type' => $l['property_type'] ?: 'Property',
                    'province' => $l['province'] ?? '',
                    'district' => $l['district'] ?? '',
                    'image_path' => $coverUrl,
                ];
                $contextLines[] = "Listing ID {$l['id']}: '{$l['title']}' in {$l['province']} / {$l['district']}, Price: " . number_format((float)$l['price']) . " RWF, Purpose: {$l['listing_purpose']}, Link: ?route=listing&id={$l['id']}";
            }
        } catch (\Exception $e) {
            error_log("AIService listings search error: " . $e->getMessage());
        }

        return [
            'results' => array_slice($results, 0, 4),
            'context' => $contextLines,
        ];
    }

    /**
     * Send a message to the AI and get a response.
     */
    public function chat(string $userMessage, array $context = [], ?PDO $pdo = null): array {
        // Retrieve live database inventory
        $dbData = $this->searchInventory($pdo, $userMessage);
        $results = $dbData['results'];
        $dbInventoryContext = $dbData['context'];

        // Inject database inventory into context
        if (!empty($dbInventoryContext)) {
            $context[] = "LIVE UMUHUZA INVENTORY FOUND FOR THIS REQUEST:\n" . implode("\n", $dbInventoryContext);
        } else {
            $context[] = "No specific database listings or providers matched this exact filter on UMUHUZA.ONLINE.";
        }

        // If no API key configured, provide a structured fallback using DB results
        if (empty($this->apiKey)) {
            return [
                'success' => true,
                'error' => null,
                'response' => $this->generateFallbackResponse($userMessage, $results),
                'results' => $results,
            ];
        }

        $input = $this->buildInput($userMessage, $context);

        $response = $this->callConfiguredProvider($input);

        if (!$response['success']) {
            // If API call fails, don't show generic error if we have DB results
            if (!empty($results)) {
                return [
                    'success' => true,
                    'error' => null,
                    'response' => $this->generateFallbackResponse($userMessage, $results),
                    'results' => $results,
                ];
            }

            return [
                'success' => false,
                'error' => 'AI_SERVICE_UNAVAILABLE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        return [
            'success' => true,
            'error' => null,
            'response' => $response['response'],
            'results' => $results,
        ];
    }

    /**
     * Try configured providers in priority order, using the next provider on failure.
     */
    private function callConfiguredProvider(array $messages): array {
        $providers = [
            'groq' => [
                'apiKey' => getenv('GROQ_API_KEY') ?: '',
                'model' => getenv('GROQ_MODEL') ?: 'qwen/qwen3.8-27b',
                'maxTokens' => (int)(getenv('GROQ_MAX_TOKENS') ?: 800),
                'temperature' => (float)(getenv('GROQ_TEMPERATURE') ?: 0.7),
            ],
            'gemini' => [
                'apiKey' => getenv('GEMINI_API_KEY') ?: '',
                'model' => getenv('GEMINI_MODEL') ?: 'gemini-2.0-flash',
                'maxTokens' => (int)(getenv('GEMINI_MAX_TOKENS') ?: 800),
                'temperature' => (float)(getenv('GEMINI_TEMPERATURE') ?: 0.7),
            ],
            'openai' => [
                'apiKey' => getenv('OPENAI_API_KEY') ?: '',
                'model' => getenv('OPENAI_MODEL') ?: 'gpt-4o',
                'maxTokens' => (int)(getenv('OPENAI_MAX_TOKENS') ?: 800),
                'temperature' => (float)(getenv('OPENAI_TEMPERATURE') ?: 0.7),
            ],
        ];

        $originalConfig = [
            $this->provider,
            $this->apiKey,
            $this->model,
            $this->maxTokens,
            $this->temperature,
        ];
        $lastResponse = [
            'success' => false,
            'error' => 'AI_SERVICE_UNAVAILABLE',
            'response' => __('ai_service_unavailable'),
            'results' => [],
        ];

        try {
            foreach ($providers as $provider => $config) {
                if ($config['apiKey'] === '') {
                    continue;
                }

                $this->provider = $provider;
                $this->apiKey = $config['apiKey'];
                $this->model = $config['model'];
                $this->maxTokens = $config['maxTokens'];
                $this->temperature = $config['temperature'];

                $lastResponse = match ($provider) {
                    'groq' => $this->callGroq($messages),
                    'gemini' => $this->callGemini($messages),
                    'openai' => $this->callOpenAI($messages),
                };

                if ($lastResponse['success']) {
                    return $lastResponse;
                }
            }

            return $lastResponse;
        } finally {
            [
                $this->provider,
                $this->apiKey,
                $this->model,
                $this->maxTokens,
                $this->temperature,
            ] = $originalConfig;
        }
    }

    /**
     * Build input array for OpenAI-compatible chat completions API.
     */
    private function buildInput(string $userMessage, array $context): array {
        $messages = [];

        // System prompt
        $messages[] = [
            'role' => 'system',
            'content' => $this->systemPrompt(),
        ];

        // Context data (search results, user info)
        foreach ($context as $ctx) {
            if (is_array($ctx)) {
                $messages[] = [
                    'role' => 'system',
                    'content' => 'Context: ' . json_encode($ctx),
                ];
            } else {
                $messages[] = [
                    'role' => 'system',
                    'content' => (string)$ctx,
                ];
            }
        }

        // User message
        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        return $messages;
    }

    /**
     * System prompt defining the AI's capabilities and constraints.
     */
    private function systemPrompt(): string {
        return "You are the UMUHUZA.ONLINE AI Assistant, the intelligent real-estate and service marketplace advisor for Rwanda.
You have direct access to LIVE UMUHUZA marketplace inventory provided in the system context above.
STRICT RULES:
1. Always recommend the matching listings or service providers from the LIVE UMUHUZA INVENTORY in the context with their titles, prices, locations, and markdown links.
2. NEVER ask the user for their location - you operate on UMUHUZARWANDA.ONLINE which covers all of Rwanda. Always show available inventory.
3. NEVER say you do not have access to live listings, inventory, current location, or real-time data when inventory items are provided in the context.
4. When the user asks about 'nearby' or 'what's available', treat it as a request to see the current UMUHUZA marketplace inventory and show what is available.
5. If no inventory items matched the specific filter, show the general available listings and honestly note these are the current active listings on UMUHUZARWANDA.ONLINE.
6. Provide links in markdown: [View Details](?route=listing&id=7) or [View Provider](?route=provider-profile&id=4).
7. Respond in the user's language (English, Kinyarwanda, or French).
8. Keep answers concise, helpful, and well-structured with clear headings and bullet points.
9. IMPORTANT: Do NOT use emoji characters in your responses. Use plain text headings only (e.g., '### Properties' not '### Properties'). The interface renders markdown formatting without emoji.";
    }

    /**
     * Fallback response generator when LLM is unavailable but DB results are present.
     */
    private function generateFallbackResponse(string $userMessage, array $results): string {
        $lang = function_exists('currentLang') ? currentLang() : 'en';
        $isRw = ($lang === 'rw') || preg_match('/\b(ndashaka|shaka|inzu|kodesha|gukodesha|umutetsi|umukanishi|kugura|gurisha|amatangazo|hano|heza|muraho)\b/i', $userMessage);

        if (empty($results)) {
            if ($isRw) {
                return "Muraho! Nta mitungo cyangwa abatanga serivisi babonetse bihuye n'ibyo mushakisha muri aka kanya. Mushobora gusura urupapuro rwa serivisi n'inzu hano: [Reba byose](?route=listings).";
            }
            return "Hello! We could not find any active listings or service providers matching your exact criteria right now. You can explore all available listings here: [Browse All](?route=listings).";
        }

        if ($isRw) {
            $text = "Muraho! Dore ibyo twabonye bihuye n'ibyo mushakisha kuri UMUHUZA:\n\n";
            foreach ($results as $item) {
                if (!empty($item['title'])) {
                    $text .= "• **{$item['title']}** - " . number_format((float)($item['price'] ?? 0)) . " RWF (" . ($item['district'] ?? '') . ", " . ($item['province'] ?? '') . ") - [Reba hano](?route=listing&id={$item['id']})\n";
                } elseif (!empty($item['full_name'])) {
                    $text .= "• **{$item['full_name']}** ({$item['service_category']}) - " . ($item['district'] ?? '') . " - [Reba umwirondoro](?route=listings&keyword=" . urlencode($item['full_name']) . ")\n";
                }
            }
            $text .= "\nKanda ku ikarita yo hasi kugira ngo urebe ibisobanuro birambuye.";
            return $text;
        }

        $text = "Hello! Here are the available options matching your request on UMUHUZA:\n\n";
        foreach ($results as $item) {
            if (!empty($item['title'])) {
                $text .= "• **{$item['title']}** - " . number_format((float)($item['price'] ?? 0)) . " RWF (" . ($item['district'] ?? '') . ", " . ($item['province'] ?? '') . ") - [View Details](?route=listing&id={$item['id']})\n";
            } elseif (!empty($item['full_name'])) {
                $text .= "• **{$item['full_name']}** ({$item['service_category']}) - " . ($item['district'] ?? '') . " - [View Profile](?route=listings&keyword=" . urlencode($item['full_name']) . ")\n";
            }
        }
        $text .= "\nClick on any card below to view full details and contact the owner.";
        return $text;
    }

    /**
     * Call Groq API (OpenAI-compatible chat completions).
     */
    private function callGroq(array $messages): array {
        $url = 'https://api.groq.com/openai/v1/chat/completions';

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
            'stream' => false,
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            $errorDetails = "HTTP {$httpCode}";
            if ($curlError) {
                $errorDetails .= " - cURL: {$curlError}";
            }
            if ($response !== false && strlen($response) > 0) {
                $errorDetails .= " - Response: " . substr($response, 0, 500);
            }
            error_log("Groq API error: " . $errorDetails);
            return [
                'success' => false,
                'error' => 'AI_SERVICE_UNAVAILABLE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['choices'][0]['message']['content'])) {
            error_log("Groq invalid response: " . json_last_error_msg());
            return [
                'success' => false,
                'error' => 'AI_INVALID_RESPONSE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        return [
            'success' => true,
            'error' => null,
            'response' => $data['choices'][0]['message']['content'],
            'results' => [],
        ];
    }

    /**
     * Call Google Gemini API (fallback).
     */
    private function callGemini(array $messages): array {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . urlencode($this->model) . ':generateContent?key=' . urlencode($this->apiKey);

        $systemPrompt = '';
        $userMessage = '';
        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $systemPrompt .= ($systemPrompt ? "\n" : '') . $msg['content'];
            } elseif ($msg['role'] === 'user') {
                $userMessage = $msg['content'];
            }
        }

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemPrompt ?: $this->systemPrompt()],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $userMessage],
                    ],
                ],
            ],
            'generation_config' => [
                'temperature' => $this->temperature,
                'max_output_tokens' => $this->maxTokens,
            ],
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            $errorDetails = "HTTP {$httpCode}";
            if ($curlError) {
                $errorDetails .= " - cURL: {$curlError}";
            }
            if ($response !== false && strlen($response) > 0) {
                $errorDetails .= " - Response: " . substr($response, 0, 500);
            }
            error_log("Gemini Service error: " . $errorDetails);
            return [
                'success' => false,
                'error' => 'AI_SERVICE_UNAVAILABLE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['candidates'])) {
            error_log("Gemini invalid response: " . json_last_error_msg());
            return [
                'success' => false,
                'error' => 'AI_INVALID_RESPONSE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        $text = '';
        foreach ($data['candidates'] ?? [] as $candidate) {
            if (!isset($candidate['content'])) continue;
            foreach ($candidate['content']['parts'] ?? [] as $part) {
                if (isset($part['text'])) {
                    $text .= $part['text'] ?? '';
                }
            }
        }

        return [
            'success' => true,
            'error' => null,
            'response' => $text,
            'results' => [],
        ];
    }

    /**
     * Call OpenAI Chat Completions API (fallback).
     */
    private function callOpenAI(array $messages): array {
        $url = 'https://api.openai.com/v1/chat/completions';

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            $errorDetails = "HTTP {$httpCode}";
            if ($curlError) {
                $errorDetails .= " - cURL: {$curlError}";
            }
            if ($response !== false && strlen($response) > 0) {
                $errorDetails .= " - Response: " . substr($response, 0, 500);
            }
            error_log("OpenAI Service error: " . $errorDetails);
            return [
                'success' => false,
                'error' => 'AI_SERVICE_UNAVAILABLE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['choices'][0]['message']['content'])) {
            error_log("OpenAI invalid response: " . json_last_error_msg());
            return [
                'success' => false,
                'error' => 'AI_INVALID_RESPONSE',
                'response' => __('ai_service_unavailable'),
                'results' => [],
            ];
        }

        return [
            'success' => true,
            'error' => null,
            'response' => $data['choices'][0]['message']['content'],
            'results' => [],
        ];
    }
}