<?php

namespace App\Services;

class GeminiService
{
    private array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: require BASE_PATH . '/config/gemini.php';
    }

    public function isEnabled(): bool
    {
        return !empty($this->config['enabled']) && !empty($this->config['api_key']);
    }

    public function generateResponse(string $prompt, ?string $systemPrompt = null): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'AI coach is unavailable right now.',
            ];
        }

        $payload = [
            'contents' => [[
                'parts' => [[
                    'text' => $this->buildPrompt($prompt, $systemPrompt),
                ]],
            ]],
            'generationConfig' => [
                'temperature' => 0.7,
                'topP' => 0.9,
                'maxOutputTokens' => 700,
            ],
        ];

        $headers = [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $this->config['api_key'],
        ];

        $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($this->config['model'] ?? 'gemini-2.0-flash') . ':generateContent';

        $attempts = 0;
        $lastError = null;
        $lastResponse = null;

        while ($attempts < (int)($this->config['max_retries'] ?? 2)) {
            $attempts++;
            $ch = curl_init($endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_TIMEOUT, (int)($this->config['timeout'] ?? 45));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            $response = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            $lastResponse = $response;

            $this->logGeminiRequest($endpoint, $payload, $response, $httpCode, $curlError, $attempts);

            if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
                $decoded = json_decode($response, true);
                if (!empty($decoded['candidates'][0]['content']['parts'][0]['text'])) {
                    return [
                        'success' => true,
                        'answer' => trim((string)$decoded['candidates'][0]['content']['parts'][0]['text']),
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'The AI coach returned an empty response.',
                ];
            }

            if ($httpCode === 429) {
                return [
                    'success' => false,
                    'message' => 'The AI coach quota has been exceeded. Please upgrade your Gemini API plan or wait for the quota to reset.',
                ];
            }

            $lastError = $curlError !== '' ? $curlError : 'HTTP ' . $httpCode;
            if ($attempts >= (int)($this->config['max_retries'] ?? 2)) {
                break;
            }
            usleep(500000);
        }

        return [
            'success' => false,
            'message' => 'AI coach request failed: ' . $lastError,
        ];
    }

    private function logGeminiRequest(string $endpoint, array $payload, ?string $response, int $httpCode, string $curlError, int $attempt): void
    {
        $logDir = \BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/gemini_api_debug.log';
        $entry = [
            'timestamp' => date('c'),
            'attempt' => $attempt,
            'endpoint' => $endpoint,
            'http_code' => $httpCode,
            'curl_error' => $curlError ?: null,
            'prompt_preview' => substr($payload['contents'][0]['parts'][0]['text'] ?? '', 0, 200),
            'response_preview' => $response ? substr((string)$response, 0, 500) : null,
            'response_length' => $response ? strlen($response) : 0,
            'decoded_response' => $response ? json_decode($response, true) : null,
        ];

        file_put_contents(
            $logFile,
            json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) . PHP_EOL,
            FILE_APPEND
        );
    }

    private function buildPrompt(string $userMessage, ?string $systemPrompt = null): string
    {
        $instruction = $systemPrompt ?: "You are Blackburn Business Academy AI Tutor. Teach professionally, stay focused on the current lesson, and answer business education questions clearly and concisely.";

        return $instruction . "\n\nUser question: " . $userMessage;
    }
}
