<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Paket;
use App\Models\WaLog;
use App\Models\Retur;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppSimulatorController extends Controller
{
    protected FonnteService $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->fonnte = $fonnte;
    }

    /**
     * Show simulator panel listing active customers
     */
    public function index(Request $request)
    {
        $customers = Customer::whereHas('pakets')
            ->with(['pakets' => function($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->get();

        $activeCustomerId = $request->input('customer_id') ?: ($customers->first()->id ?? null);
        $activeCustomer = null;
        $chatLogs = collect();
        $activePaket = null;

        if ($activeCustomerId) {
            $activeCustomer = Customer::find($activeCustomerId);
            if ($activeCustomer) {
                $chatLogs = WaLog::where('customer_id', $activeCustomerId)
                    ->orderBy('created_at', 'asc')
                    ->get();
                
                // Get the most recent unresolved package for chat context
                $activePaket = Paket::where('customer_id', $activeCustomerId)
                    ->orderBy('created_at', 'desc')
                    ->first();
            }
        }

        return view('simulator', compact('customers', 'activeCustomer', 'chatLogs', 'activePaket'));
    }

    /**
     * Process webhook input (simulate message from customer)
     * This acts as Fonnte incoming webhook endpoint!
     */
    public function webhook(Request $request)
    {
        // Fonnte sends payload: 'sender' (phone number) and 'message' (content)
        $noWa = $request->input('sender');
        $msgText = trim($request->input('message'));

        if (empty($noWa) || empty($msgText)) {
            return response()->json(['status' => false, 'reason' => 'Sender and message required'], 400);
        }

        // Find customer by phone number
        $customer = Customer::where('no_wa', $noWa)->first();
        if (!$customer) {
            // Check if phone number starts with 08 instead of 628 or vice versa
            $altWa = str_starts_with($noWa, '62') ? '0' . substr($noWa, 2) : '62' . substr($noWa, 1);
            $customer = Customer::where('no_wa', $altWa)->first();
        }

        if (!$customer) {
            return response()->json(['status' => false, 'reason' => 'Customer not found'], 404);
        }

        // Get their latest package that is not yet completed/retur/etc (DITERIMA is active confirmation state)
        $paket = Paket::where('customer_id', $customer->id)
            ->whereIn('status', ['DITERIMA', 'PENDING_WA'])
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$paket) {
            // Log a general chatbot interaction log without package reference
            $generalPaket = Paket::where('customer_id', $customer->id)
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($generalPaket) {
                $this->saveInboundAndReply(
                    $generalPaket,
                    $customer,
                    $msgText,
                    "Halo Kak, saat ini tidak ada paket aktif Anda yang sedang membutuhkan konfirmasi di sistem kami. Terima kasih!"
                );
                return response()->json(['status' => true, 'message' => 'Chatbot general reply sent']);
            }

            return response()->json(['status' => false, 'reason' => 'No active package found'], 404);
        }

        // Handle customer choices
        if ($msgText === '1') {
            // Choice 1: Teruskan ke customer
            $paket->update([
                'status' => 'SIAP_KIRIM',
                'wa_status' => 'replied'
            ]);

            $this->saveInboundAndReply(
                $paket,
                $customer,
                $msgText,
                "✅ *Konfirmasi Diterima*\n\nTerima kasih Kak. Paket Anda dengan nomor resi *{$paket->no_resi}* akan segera dimasukkan ke manifest pengiriman kurir lokal kami untuk dikirim ke alamat Anda.\n\n_Estimasi pengiriman 1-2 hari kerja._"
            );

            return response()->json(['status' => true, 'message' => 'Status updated to SIAP_KIRIM']);
            
        } elseif ($msgText === '2') {
            // Choice 2: Retur ke seller
            $paket->update([
                'status' => 'RETUR',
                'wa_status' => 'replied'
            ]);

            // Create return ticket
            Retur::create([
                'paket_id' => $paket->id,
                'alasan' => 'Dibatalkan/diretur oleh customer via WhatsApp',
                'label_dicetak' => false,
                'tgl_retur' => now(),
                'no_resi_retur' => 'RTN-' . $paket->no_resi,
                'status' => 'MENUNGGU'
            ]);

            $this->saveInboundAndReply(
                $paket,
                $customer,
                $msgText,
                "↩️ *Konfirmasi Retur Diterima*\n\nBaik Kak, paket Anda dengan nomor resi *{$paket->no_resi}* akan diproses untuk *DIRETUR* kembali ke ekspedisi asal / seller.\n\n_Label retur telah dicetak dan paket sedang menunggu pengambilan ekspedisi._"
            );

            return response()->json(['status' => true, 'message' => 'Status updated to RETUR']);

        } else {
            // Invalid command, reply with instructions
            $this->saveInboundAndReply(
                $paket,
                $customer,
                $msgText,
                "⚠️ *Format Pilihan Salah*\n\nSilakan balas chat ini hanya dengan angka:\n" .
                "👉 Balas *1* untuk *DITERUSKAN* (dikirim ke rumah Anda)\n" .
                "👉 Balas *2* untuk *DIRETUR* (dikembalikan ke Seller)"
            );

            return response()->json(['status' => true, 'message' => 'Invalid choice instruction sent']);
        }
    }

    /**
     * Helper to log inbound customer chat and send automated chatbot response
     */
    private function saveInboundAndReply(Paket $paket, Customer $customer, string $inboundMsg, string $replyMsg)
    {
        // 1. Log inbound message from customer
        WaLog::create([
            'paket_id' => $paket->id,
            'customer_id' => $customer->id,
            'tipe' => 'chatbot',
            'pesan' => $inboundMsg,
            'status' => 'read',
            'respons' => $inboundMsg,
            'waktu_kirim' => now(),
            'waktu_baca' => now(),
        ]);

        // 2. Send chatbot response (Simulated WhatsApp outbound)
        $this->fonnte->sendMessage($customer->no_wa, $replyMsg, 'chatbot', $paket);
    }

    /**
     * Simulator trigger: Fast-forward 2 Hours and send reminder
     */
    public function triggerReminder(Request $request, Paket $paket)
    {
        // Only allow reminder if status is DITERIMA (still waiting reply)
        if ($paket->status === 'DITERIMA' && $paket->wa_status !== 'replied') {
            $this->fonnte->sendReminder($paket);
            return back()->with('success', "Simulasi waktu dipercepat 2 Jam: Reminder WA otomatis telah dikirim!");
        }

        return back()->with('error', "Gagal mengirim reminder: Paket sudah dikonfirmasi atau status tidak valid.");
    }
}
