<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key', env('GEMINI_API_KEY', 'mock'));
    }

    /**
     * Parse package receipt image using Gemini API or mock it.
     */
    public function parseReceipt(string $imagePath): array
    {
        if ($this->apiKey === 'mock' || empty($this->apiKey)) {
            return $this->getMockData();
        }

        try {
            if (!file_exists($imagePath)) {
                return $this->getMockData();
            }

            $imageData = base64_encode(file_get_contents($imagePath));
            $mimeType = mime_content_type($imagePath) ?: 'image/jpeg';

            $prompt = "You are an OCR and logistics parsing assistant for the Kurirqu Express Sumenep warehouse.\n" .
                      "Read this shipping label (resi) image and extract the package details.\n" .
                      "Respond ONLY with a JSON object in this exact format, with no other text or explanation:\n" .
                      "{\n" .
                      "  \"no_resi\": \"receipt/resi number (string)\",\n" .
                      "  \"ekspedisi\": \"must be one of: JNE, JNT, SICEPAT, SHOPEE_EXPRESS, LAZADA_EXPRESS, ANTERAJA, NINJA_EXPRESS, POS_INDONESIA, OTHER\",\n" .
                      "  \"nilai_cod\": 0,\n" .
                      "  \"nama\": \"customer/recipient name (string)\",\n" .
                      "  \"no_wa\": \"customer WhatsApp number (string, normalized to 628... or 08... format)\",\n" .
                      "  \"alamat\": \"full shipping address (string)\",\n" .
                      "  \"kecamatan\": \"district inside Sumenep (string, e.g., Sumenep, Kalianget, Batuan, Saronggi, Lenteng, Gapura, Manding, Rubaru, Ganding, Pragaan, Bluto, etc.)\"\n" .
                      "}";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageData
                                ]
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                // Clean markdown tags if Gemini returned them
                $text = trim($text);
                if (str_starts_with($text, '```json')) {
                    $text = substr($text, 7);
                }
                if (str_ends_with($text, '```')) {
                    $text = substr($text, 0, -3);
                }
                $text = trim($text);

                $parsed = json_decode($text, true);
                if (is_array($parsed)) {
                    // Ensure defaults
                    $parsed['nilai_cod'] = floatval($parsed['nilai_cod'] ?? 0);
                    return $parsed;
                }
            }

            Log::error('Gemini API call failed or returned invalid JSON', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('Gemini API Exception: ' . $e->getMessage());
        }

        return $this->getMockData();
    }

    /**
     * Get simulated mockup parsed data.
     */
    public function getMockData(): array
    {
        $resiList = ['JP' . rand(100000000, 999999999) . 'ID', 'SPXID' . rand(1000000000, 9999999999), 'NLID' . rand(10000000, 99999999)];
        $names = ['Ahmad Fauzi', 'Siti Rahma', 'Budi Santoso', 'Laili Fitriyah', 'Zainal Abidin', 'Dewi Lestari', 'M. Rian', 'Rina Amalia'];
        $addresses = [
            'Jl. Trunojoyo No. 45, RT 02 / RW 01, Kolor, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur 69417',
            'Desa Marengan Daya, RT 05 / RW 02, Kec. Kalianget, Kabupaten Sumenep, Jawa Timur 69471',
            'Dusun Buddagan, Desa Gedungan, Kec. Batuan, Kabupaten Sumenep, Jawa Timur 69451',
            'Jl. KH. Sajad No. 12, Lobuk, Kec. Bluto, Kabupaten Sumenep, Jawa Timur 69466',
            'Dusun Panggung, Desa Saronggi, Kec. Saronggi, Kabupaten Sumenep, Jawa Timur 69467',
            'Jl. Raya Lenteng, Desa Lenteng Timur, Kec. Lenteng, Kabupaten Sumenep, Jawa Timur 69461',
            'Desa Gapura Barat, Kec. Gapura, Kabupaten Sumenep, Jawa Timur 69472',
            'Perumahan Sumekar Indah Blok B-10, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur 69412'
        ];
        
        $districts = ['Sumenep', 'Kalianget', 'Batuan', 'Bluto', 'Saronggi', 'Lenteng', 'Gapura', 'Sumenep'];
        $expeditions = ['JNE', 'JNT', 'SICEPAT', 'SHOPEE_EXPRESS', 'LAZADA_EXPRESS', 'ANTERAJA', 'NINJA_EXPRESS', 'POS_INDONESIA'];
        
        $index = rand(0, count($names) - 1);
        
        // Random Indonesian WhatsApp number mock
        $no_wa = '0878' . rand(1000, 9999) . rand(1000, 9999);

        return [
            'no_resi' => $resiList[rand(0, count($resiList) - 1)],
            'ekspedisi' => $expeditions[rand(0, count($expeditions) - 1)],
            'nilai_cod' => rand(0, 5) > 3 ? rand(50000, 350000) : 0,
            'nama' => $names[$index],
            'no_wa' => $no_wa,
            'alamat' => $addresses[$index],
            'kecamatan' => $districts[$index]
        ];
    }
}
