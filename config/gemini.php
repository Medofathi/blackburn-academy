<?php

declare(strict_types=1);

$apiKey = trim((string)(getenv('GEMINI_API_KEY') ?: ''));
$enabledDefault = $apiKey !== '' ? 'true' : 'false';

return [
    'enabled' => filter_var(
        (string)(getenv('GEMINI_ENABLED') ?: $enabledDefault),
        FILTER_VALIDATE_BOOLEAN
    ),
    'api_key' => $apiKey,
    'model' => (string)(getenv('GEMINI_MODEL') ?: 'gemini-2.0-flash'),
    'timeout' => max(5, (int)(getenv('GEMINI_TIMEOUT') ?: 45)),
    'max_retries' => max(0, (int)(getenv('GEMINI_MAX_RETRIES') ?: 2)),
];
