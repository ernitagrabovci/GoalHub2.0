<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class DeepSeekService
{
    private string $apiKey;
    private string $baseUrl;
    private string $model;
    private int    $timeout;

    public function __construct()
    {
        $this->apiKey  = config('services.deepseek.api_key');
        $this->baseUrl = config('services.deepseek.base_url');
        $this->model   = config('services.deepseek.model');
        $this->timeout = config('services.deepseek.timeout');
    }

    /**
     * Send a prompt and get a text response.
     *
     * @param  string       $prompt         User message
     * @param  string|null  $system         Optional system prompt
     * @param  int          $maxTokens
     * @param  float        $temperature    Sampling temperature (0–2)
     * @param  array|null   $responseFormat e.g. ['type' => 'json_object']
     * @return string
     * @throws Exception
     */
    public function chat(string $prompt, ?string $system = null, int $maxTokens = 1024, float $temperature = 0.7, ?array $responseFormat = null): string
    {
        $messages = [];

        if ($system) {
            $messages[] = ['role' => 'system', 'content' => $system];
        }

        $messages[] = ['role' => 'user', 'content' => $prompt];

        $body = [
            'model'       => $this->model,
            'messages'    => $messages,
            'max_tokens'  => $maxTokens,
            'temperature' => $temperature,
            'top_p'       => 0.9,
        ];

        if ($responseFormat !== null) {
            $body['response_format'] = $responseFormat;
        }

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout($this->timeout)
                ->post("{$this->baseUrl}/chat/completions", $body);

            if ($response->failed()) {
                $error = $response->json('error.message') ?? $response->body();
                Log::error('DeepSeek API error', [
                    'status'  => $response->status(),
                    'message' => $error,
                ]);
                throw new Exception("DeepSeek API error ({$response->status()}): {$error}");
            }

            $message = $response->json('choices.0.message');

            Log::info('DeepSeek message fields', ['keys' => array_keys($message ?? [])]);

            // Reasoning models: final answer in content, thinking in reasoning_content
            $content = $message['content'] ?? null;

            // Fallback: extract from reasoning_content if content is empty
            if (empty($content)) {
                $content = $message['reasoning_content'] ?? null;
            }

            if (empty($content)) {
                throw new Exception('DeepSeek returned an empty response. Message: ' . json_encode($message));
            }

            Log::info('DeepSeek request', [
                'model'       => $this->model,
                'prompt_len'  => strlen($prompt),
                'tokens_used' => $response->json('usage.total_tokens'),
            ]);

            return trim($content);

        } catch (Exception $e) {
            Log::error('DeepSeekService::chat failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Send a prompt and get a JSON-decoded response.
     * Forces JSON output via response_format when supported.
     *
     * @throws Exception
     */
    public function chatJson(string $prompt, ?string $system = null, int $maxTokens = 1024, float $temperature = 0.7): array
    {
        $text = $this->chat($prompt, $system, $maxTokens, $temperature, ['type' => 'json_object']);

        Log::info('DeepSeek raw response', ['raw' => $text]);

        // Extract JSON object — find first { and last }
        $start = strpos($text, '{');
        $end   = strrpos($text, '}');

        if ($start === false || $end === false || $end <= $start) {
            throw new Exception('DeepSeek response does not contain a JSON object. Raw: ' . $text);
        }

        $jsonStr = substr($text, $start, $end - $start + 1);
        $decoded = json_decode($jsonStr, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('DeepSeek response is not valid JSON. Raw: ' . $jsonStr);
        }

        return $decoded;
    }
}
