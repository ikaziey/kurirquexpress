<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\WaLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected string $token;

    public function __construct()
    {
        $this->token = env('FONNTE_API_TOKEN', 'mock');
    }

    /**
     * Send WhatsApp message via Fonnte (or mock it)
     */
    public function sendMessage(string $noWa, string $message, string $type, Paket $paket): WaLog
    {
        $messageId = 'FONNTE-' . strtoupper(bin2hex(random_bytes(8)));
        $status = 'sent';

        if ($this->token !== 'mock' && !empty($this->token)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $this->token
                ])->post('https://api.fonnte.com/send', [
                    'target' => $noWa,
                    'message' => $message,
                ]);

                if ($response->successful()) {
                    $resJson = $response->json();
                    if ($resJson['status'] ?? false) {
                        // Successfully sent
                        // Fonnte returns ids in the response (can be array or string)
                        $messageId = is_array($resJson['id'] ?? null) 
                            ? implode(',', $resJson['id']) 
                            : ($resJson['id'] ?? $messageId);
                        $status = 'sent';
                    } else {
                        $status = 'failed';
                        Log::error('Fonnte API Response status is false', ['response' => $resJson]);
                    }
                } else {
                    $status = 'failed';
                    Log::error('Fonnte API call HTTP error', [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                }
            } catch (\Exception $e) {
                $status = 'failed';
                Log::error('Fonnte Exception: ' . $e->getMessage());
            }
        }

        // Create log record
        $waLog = WaLog::create([
            'paket_id' => $paket->id,
            'customer_id' => $paket->customer_id,
            'tipe' => $type,
            'pesan' => $message,
            'status' => $status,
            'message_id' => $messageId,
            'waktu_kirim' => now(),
        ]);

        // Simulating delivery receipts in mock mode
        if ($this->token === 'mock' && $status === 'sent') {
            // Instantly trigger mock webhook updates or status transitions
            $waLog->update([
                'status' => 'delivered',
                'waktu_baca' => now()->addSeconds(2) // Simulate read after 2 seconds
            ]);
            
            // Trigger wa_status update on Paket only if not a chatbot message
            if ($type !== 'chatbot') {
                $paket->update([
                    'wa_status' => 'delivered'
                ]);
            }
        } else {
            if ($type !== 'chatbot') {
                $paket->update([
                    'wa_status' => $status
                ]);
            }
        }

        return $waLog;
    }

    /**
     * Send primary notification (within 3 seconds of scan)
     */
    public function sendNotification(Paket $paket): WaLog
    {
        $codFormatted = number_format($paket->nilai_cod, 0, ',', '.');
        $message = "Halo Kak *{$paket->customer->nama}*,\n\n" .
                   "Paket Anda dengan nomor resi *{$paket->no_resi}* ({$paket->ekspedisi}) telah tiba di gudang *Kurirqu Express Sumenep*.\n\n" .
                   "💵 Nilai COD: Rp {$codFormatted}\n" .
                   "📍 Alamat: {$paket->customer->alamat}, Kec. {$paket->customer->kecamatan}\n\n" .
                   "Silakan balas chat ini dengan memilih angka:\n" .
                   "👉 *1* - Paket *DITERUSKAN* ke alamat Anda (dikirim oleh kurir lokal kami)\n" .
                   "👉 *2* - Paket *DIRETUR* (dikembalikan ke Seller/pengirim)\n\n" .
                   "_Mohon konfirmasi pilihan Anda segera. Terima kasih!_";

        return $this->sendMessage($paket->customer->no_wa, $message, 'notifikasi', $paket);
    }

    /**
     * Send AI reminder (2 hours after scan if not replied)
     */
    public function sendReminder(Paket $paket): WaLog
    {
        $message = "⚠️ *[REMINDER - KURIRQU EXPRESS]*\n\n" .
                   "Halo Kak *{$paket->customer->nama}*,\n" .
                   "Kami belum menerima balasan untuk paket resi *{$paket->no_resi}*.\n\n" .
                   "Silakan konfirmasi pilihan pengiriman Anda:\n" .
                   "👉 Balas *1* untuk *DITERUSKAN*\n" .
                   "👉 Balas *2* untuk *DIRETUR*\n\n" .
                   "_Jika tidak ada konfirmasi dalam waktu dekat, paket akan kami kembalikan (retur) secara otomatis. Terima kasih!_";

        return $this->sendMessage($paket->customer->no_wa, $message, 'reminder', $paket);
    }
}
