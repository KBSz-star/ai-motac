<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class OllamaClient
{
    private string $baseUrl;
    private string $model;

    public function __construct(?string $baseUrl = null, ?string $model = null)
    {
        $this->baseUrl = $baseUrl ?: env('OLLAMA_BASE_URL', 'http://localhost:11434');
        $this->model = $model ?: env('OLLAMA_MODEL', 'gemma3:1b');
    }

    public function chat(string $prompt): string
    {
        $url = rtrim($this->baseUrl, '/') . '/api/generate';

        $payload = [
            'model' => $this->model,
            'prompt' => $prompt,
            'stream' => false,
        ];

        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            if ($response === false) {
                $error = curl_error($ch);
                curl_close($ch);
                Log::error('Ollama request failed', ['error' => $error]);
                return 'Sorry, I could not reach the local model.';
            }
            curl_close($ch);

            $json = json_decode($response, true);
            if (isset($json['response'])) {
                return (string) $json['response'];
            }
            return 'No response from model.';
        } catch (\Throwable $e) {
            Log::error('Ollama exception', ['error' => $e->getMessage()]);
            return 'Error talking to the model.';
        }
    }
}


