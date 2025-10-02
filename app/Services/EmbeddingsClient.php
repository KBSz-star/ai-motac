<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class EmbeddingsClient
{
    private string $baseUrl;
    private string $model;

    public function __construct(?string $baseUrl = null, ?string $model = null)
    {
        $this->baseUrl = $baseUrl ?: env('OLLAMA_BASE_URL', 'http://localhost:11434');
        $this->model = $model ?: env('OLLAMA_EMBED_MODEL', 'nomic-embed-text');
    }

    public function embed(string $text): ?array
    {
        $url = rtrim($this->baseUrl, '/') . '/api/embeddings';
        $payload = [
            'model' => $this->model,
            'prompt' => $text,
        ];
        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            if ($response === false) {
                Log::error('Embeddings request failed', ['error' => curl_error($ch)]);
                curl_close($ch);
                return null;
            }
            curl_close($ch);
            $json = json_decode($response, true);
            if (isset($json['embedding']) && is_array($json['embedding'])) {
                return $json['embedding'];
            }
            return null;
        } catch (\Throwable $e) {
            Log::error('Embeddings exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}



