<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Takwim;
use App\Services\EmbeddingsClient;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function message(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string'],
        ]);

        $userMessage = $request->input('message');
        $context = $this->buildTakwimContext($userMessage);
        if ($context === '') {
            $context = $this->buildEmbeddingContext($userMessage);
        }

        $history = (array) session()->get('chat_history', []);
        $prompt = $this->buildPrompt($userMessage, $context, $history);

        $answer = app(\App\Services\OllamaClient::class)->chat($prompt);

        // Persist turn in session
        $history[] = ['role' => 'user', 'content' => $userMessage];
        $history[] = ['role' => 'assistant', 'content' => $answer];
        session()->put('chat_history', $history);

        return response()->json([
            'ok' => true,
            'answer' => $answer,
        ], Response::HTTP_OK);
    }

    // Excel-related methods removed for simplified chatbot

    public function reset(): \Illuminate\Http\JsonResponse
    {
        session()->forget('chat_history');
        return response()->json(['ok' => true]);
    }

    private function buildPrompt(string $message, string $context, array $history = []): string
    {
        $system = implode("\n", [
            'You are a helpful FAQ assistant.',
            'Answer immediately and directly in clear, concise English.',
            'Use short sentences and bullet points when useful.',
            'If information is missing, make reasonable minimal assumptions and proceed.',
            'Do not ask clarifying questions unless absolutely necessary.',
        ]);

        $ctx = $context ? ("\nContext:\n" . $context) : '';
        $chat = '';
        $maxTurns = 8; // include last 8 messages (~4 exchanges)
        $recent = array_slice($history, -$maxTurns);
        foreach ($recent as $turn) {
            $role = $turn['role'] ?? 'user';
            $content = $turn['content'] ?? '';
            $chat .= "\n" . ucfirst($role) . ": " . $content;
        }

        return $system . $ctx . $chat . "\nUser: " . $message . "\nAssistant:";
    }

    private function buildTakwimContext(string $query): string
    {
        try {
            $q = trim($query);
            $rows = Takwim::query()
                ->when($q !== '', function ($builder) use ($q) {
                    $like = '%' . $q . '%';
                    $builder->where(function ($w) use ($like) {
                        $w->where('bil', 'like', $like)
                          ->orWhere('tarikh', 'like', $like)
                          ->orWhere('promosi', 'like', $like)
                          ->orWhere('anjuran', 'like', $like);
                    });
                })
                ->orderByDesc('id')
                ->limit(25)
                ->get(['bil','tarikh','promosi','anjuran']);

            if ($rows->isEmpty()) {
                // fallback: provide a short sample of latest entries so the model has something to reference
                $rows = Takwim::query()->orderByDesc('id')->limit(10)->get(['bil','tarikh','promosi','anjuran']);
            }

            if ($rows->isEmpty()) {
                return '';
            }

            $lines = ["Takwim entries (filtered):"]; 
            foreach ($rows as $r) {
                $lines[] = '- BIL ' . (string)($r->bil ?? '-') . ': ' . trim((string)$r->tarikh) . ' | ' . trim((string)$r->promosi) . ' | ' . trim((string)$r->anjuran);
            }
            return implode("\n", $lines);
        } catch (\Throwable $e) {
            Log::warning('Failed to build takwim context', ['error' => $e->getMessage()]);
            return '';
        }
    }

    private function buildEmbeddingContext(string $query): string
    {
        try {
            $embedClient = app(EmbeddingsClient::class);
            $queryVec = $embedClient->embed($query);
            if (!$queryVec) return '';

            $rows = Takwim::query()->whereNotNull('embedding')->get(['bil','tarikh','promosi','anjuran','embedding']);
            if ($rows->isEmpty()) return '';

            $scored = [];
            foreach ($rows as $r) {
                $vec = is_array($r->embedding) ? $r->embedding : null;
                if (!$vec) continue;
                $sim = $this->cosineSimilarity($queryVec, $vec);
                $scored[] = ['row' => $r, 'score' => $sim];
            }
            usort($scored, function ($a, $b) { return $b['score'] <=> $a['score']; });
            $top = array_slice($scored, 0, 10);
            if (empty($top)) return '';

            $lines = ["Takwim entries (semantic):"]; 
            foreach ($top as $item) {
                $r = $item['row'];
                $lines[] = '- BIL ' . (string)($r->bil ?? '-') . ': ' . trim((string)$r->tarikh) . ' | ' . trim((string)$r->promosi) . ' | ' . trim((string)$r->anjuran);
            }
            return implode("\n", $lines);
        } catch (\Throwable $e) {
            Log::warning('Failed to build embedding context', ['error' => $e->getMessage()]);
            return '';
        }
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        $len = min(count($a), count($b));
        if ($len === 0) return 0.0;
        $dot = 0.0; $na = 0.0; $nb = 0.0;
        for ($i = 0; $i < $len; $i++) {
            $x = (float) $a[$i];
            $y = (float) $b[$i];
            $dot += $x * $y;
            $na += $x * $x;
            $nb += $y * $y;
        }
        $den = (sqrt($na) * sqrt($nb));
        return $den > 0 ? $dot / $den : 0.0;
    }
}


