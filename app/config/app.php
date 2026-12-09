<?php

// Load OpenAI configuration if available
$openaiConfig = [];
if (getenv('OPENAI_API_KEY')) {
    $openaiConfig = [
        'api_key' => getenv('OPENAI_API_KEY'),
        'model' => getenv('OPENAI_MODEL') ?: 'gpt-6-astra',
        'max_tokens' => (int)(getenv('OPENAI_MAX_TOKENS') ?: 1200),
        'temperature' => (float)(getenv('OPENAI_TEMPERATURE') ?: 0.7),
    ];
}

return [
    'site_name' => 'UMUHUZA.ONLINE',
    'default_role' => 'client',
    'plans' => ['Free', 'Premium', 'Super'],
    'openai' => $openaiConfig,
];
