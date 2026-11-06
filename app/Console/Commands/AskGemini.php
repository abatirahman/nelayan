<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class AskGemini extends Command
{
    protected $signature = 'gemini:ask {prompt : Pertanyaan atau instruksi untuk Gemini}';

    protected $description = 'Tanya atau minta bantuan analisis kode langsung ke Gemini via API';

    public function handle()
    {
        $apiKey = env('GEMINI_API_KEY');

        if (! $apiKey) {
            $this->error('GEMINI_API_KEY belum dikonfigurasi di file .env');

            return Command::FAILURE;
        }

        $prompt = $this->argument('prompt');

        // Daftar model prioritas jika salah satu overload (503) atau 404
        $models = [
            'gemini-flash-latest',
            'gemini-flash-lite-latest',
            'gemini-pro-latest',
            'gemini-3-flash-preview',
        ];

        $response = null;
        $successModel = null;

        foreach ($models as $model) {
            $this->info("Mencoba menghubungi model [{$model}]...");

            $res = Http::timeout(45)->withHeaders([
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
