<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function getFinancialAdvice(array $financialData): string
    {
        if (!$this->apiKey) {
            return "Maaf, sistem AI sedang tidak tersedia untuk saat ini.";
        }

        try {
            $prompt = $this->buildFinancialPrompt($financialData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],
                'systemInstruction' => [
                    'parts' => [
                        [
                            'text' => 'Anda adalah konsultan bisnis profesional untuk UMKM Indonesia. Berikan saran yang jelas, ringkas, dan dapat ditindaklanjuti berdasarkan data yang diberikan.',
                        ],
                    ],
                ],
            ]);

            if ($response->successful() && isset($response['candidates'][0]['content']['parts'][0]['text'])) {
                return $response['candidates'][0]['content']['parts'][0]['text'];
            }

            return "Maaf, sistem AI sedang tidak tersedia untuk saat ini.";
        } catch (\Exception $e) {
            \Log::error('Gemini API Error: ' . $e->getMessage());
            return "Maaf, sistem AI sedang tidak tersedia untuk saat ini.";
        }
    }

    protected function buildFinancialPrompt(array $financialData): string
    {
        $dataStr = '';
        foreach ($financialData as $item) {
            $periode = $item['periode'] ?? '-';
            $pendapatan = $item['total_pendapatan'] ?? 0;
            $pengeluaran = $item['total_pengeluaran'] ?? 0;
            $laba = $item['laba_bersih'] ?? 0;

            $dataStr .= "Periode: {$periode}, Pendapatan: Rp " . number_format($pendapatan, 0, ',', '.') .
                       ", Pengeluaran: Rp " . number_format($pengeluaran, 0, ',', '.') .
                       ", Laba: Rp " . number_format($laba, 0, ',', '.') . "\n";
        }

        return <<<PROMPT
Analisis data keuangan UMKM berikut (Periode, Pendapatan, Pengeluaran, Laba Bersih) dan berikan 3 saran bisnis yang singkat dan dapat ditindaklanjuti dalam bahasa Indonesia.

Data:
{$dataStr}

Berikan saran dalam format:
1. [Saran pertama]
2. [Saran kedua]
3. [Saran ketiga]
PROMPT;
    }
}
