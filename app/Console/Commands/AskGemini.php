<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class AskGemini extends Command
{
    protected $signature = 'gemini:ask {prompt : Pertanyaan atau instruksi} {--agent : Sertakan aturan agent_rules.md}';

public function handle()
{
    $apiKey = env('GEMINI_API_KEY');
    if (! $apiKey) {
        $this->error('GEMINI_API_KEY belum dikonfigurasi di file .env');
        return Command::FAILURE;
    }

    $prompt = $this->argument('prompt');

    // Jika memakai flag --agent, gabungkan aturan agent_rules.md ke dalam prompt
    if ($this->option('agent')) {
        $rulesPath = base_path('.gemini/agent_rules.md');
        if (file_exists($rulesPath)) {
            $rules = file_get_contents($rulesPath);
            $prompt = "Berikut adalah panduan dan aturan agen:\n{$rules}\n\nTugas:\n{$prompt}";
            $this->info("Memuat aturan dari .gemini/agent_rules.md...");
        }
    }

    $models = [
        'gemini-flash-latest',
        'gemini-flash-lite-latest',
        'gemini-pro-latest',
    ];

    // ... sisa logika pemanggilan API tetap sama

        $response = null;
        $successModel = null;

        foreach ($models as $model) {
            $this->info("Mencoba menghubungi model [{$model}]...");

            $res = Http::timeout(120)->withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);

            if ($res->successful()) {
                $response = $res;
                $successModel = $model;
                break;
            }

            $statusCode = $res->status();
            $this->warn("Model [{$model}] gagal (HTTP {$statusCode}). Mencoba model berikutnya...");
        }

        if (! $response || $response->failed()) {
            $this->error('Semua model sedang sibuk atau gagal dihubungi:');
            $this->line($res ? $res->body() : 'No response');

            return Command::FAILURE;
        }

        $result = $response->json('candidates.0.content.parts.0.text');

        $this->info("Berhasil dijawab oleh [{$successModel}]:");
        $this->line("\n".$result."\n");

        return Command::SUCCESS;
    }
}
