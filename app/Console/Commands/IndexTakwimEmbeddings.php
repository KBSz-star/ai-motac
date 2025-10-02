<?php

namespace App\Console\Commands;

use App\Models\Takwim;
use App\Services\EmbeddingsClient;
use Illuminate\Console\Command;

class IndexTakwimEmbeddings extends Command
{
    protected $signature = 'takwim:index-embeddings {--force : Recompute all embeddings}';
    protected $description = 'Compute and store embeddings for takwim records';

    public function handle(EmbeddingsClient $client): int
    {
        $force = (bool) $this->option('force');
        $count = 0;
        Takwim::query()->chunkById(200, function ($chunk) use ($client, $force, &$count) {
            foreach ($chunk as $row) {
                if (!$force && !empty($row->embedding)) {
                    continue;
                }
                $text = trim(implode(' | ', array_filter([
                    (string) $row->bil,
                    (string) $row->tarikh,
                    (string) $row->promosi,
                    (string) $row->anjuran,
                ])));
                $embedding = $client->embed($text);
                if ($embedding) {
                    $row->embedding = $embedding;
                    $row->save();
                    $count++;
                }
            }
        });
        $this->info('Indexed rows: ' . $count);
        return self::SUCCESS;
    }
}



