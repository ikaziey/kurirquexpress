<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Paket;
use App\Models\MasterResi;
use App\Services\FonnteService;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    protected FonnteService $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->fonnte = $fonnte;
    }

    /**
     * Dashboard with package stats and logs
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        
        $query = Paket::with(['customer', 'manifest']);

        if ($search) {
            $query->where('no_resi', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_wa', 'like', "%{$search}%");
                  });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $pakets = $query->orderBy('created_at', 'desc')->paginate(10);

        // Stats counts
        $stats = [
            'total' => Paket::count(),
            'diterima' => Paket::where('status', 'DITERIMA')->count(),
            'pending_wa' => Paket::where('status', 'PENDING_WA')->count(),
            'siap_kirim' => Paket::where('status', 'SIAP_KIRIM')->count(),
            'sedang_dikirim' => Paket::where('status', 'SEDANG_DIKIRIM')->count(),
            'terkirim' => Paket::where('status', 'TERKIRIM')->count(),
            'retur' => Paket::where('status', 'RETUR')->count(),
        ];

        return view('dashboard', compact('pakets', 'stats', 'search', 'status'));
    }

    /**
     * Generate Code 128 Barcode Image
     */
    public function barcode($no_resi)
    {
        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($no_resi, $generator::TYPE_CODE_128, 2, 60);
        
        return response($barcode)->header('Content-type', 'image/png');
    }

    /**
     * Store new scanned package (can be camera scanner, usb scanner, or manual form)
     */
    public function store(Request $request)
    {
        $request->validate([
            'scan_metode' => 'required|in:kamera,usb_scanner,manual',
            'no_resi' => 'required|string|max:50',
            'ekspedisi' => 'nullable|string',
            'nilai_cod' => 'nullable|numeric|min:0',
            'customer_nama' => 'nullable|string|max:150',
            'customer_wa' => 'nullable|string|max:20',
            'customer_alamat' => 'nullable|string',
            'customer_kecamatan' => 'nullable|string|max:100',
        ]);

        $data = [
            'no_resi' => $request->input('no_resi'),
            'ekspedisi' => $request->input('ekspedisi') ?: 'JNT',
            'nilai_cod' => $request->input('nilai_cod') ?: 0,
            'nama' => $request->input('customer_nama'),
            'no_wa' => $request->input('customer_wa'),
            'alamat' => $request->input('customer_alamat'),
            'kecamatan' => $request->input('customer_kecamatan'),
        ];

        // Validate data presence
        if (empty($data['no_resi']) || empty($data['nama']) || empty($data['no_wa'])) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'error' => 'Data kurang lengkap. Silakan coba lagi atau input manual.'], 400);
            }
            return back()->withErrors(['error' => 'Data kurang lengkap. Silakan coba lagi atau input manual.']);
        }

        // Find or create customer
        $customer = Customer::where('no_wa', $data['no_wa'])->first();
        if (!$customer) {
            $customer = Customer::create([
                'nama' => $data['nama'],
                'no_wa' => $data['no_wa'],
                'alamat' => $data['alamat'] ?? '',
                'kecamatan' => $data['kecamatan'] ?? 'Sumenep',
                'total_paket' => 0
            ]);
        }
        $customer->increment('total_paket');

        // Check if package already exists
        $existing = Paket::where('no_resi', $data['no_resi'])->first();
        if ($existing) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'error' => "Paket dengan nomor resi {$data['no_resi']} sudah terdaftar."], 400);
            }
            return back()->withErrors(['error' => "Paket dengan nomor resi {$data['no_resi']} sudah ada di database."]);
        }

        // Compute local shipping cost based on kecamatan
        $ongkir = $this->calculateLocalOngkir($data['kecamatan'] ?? '');

        // Create Paket
        $paket = Paket::create([
            'no_resi' => $data['no_resi'],
            'ekspedisi' => $data['ekspedisi'] ?: 'JNT',
            'nilai_cod' => $data['nilai_cod'] ?: 0,
            'status' => 'PENDING_WA', // Start as PENDING_WA since we are dispatching notification
            'customer_id' => $customer->id,
            'wa_status' => 'pending',
            'tgl_diterima' => now(),
            'scan_metode' => $request->input('scan_metode'),
            'ongkir_lokal' => $ongkir,
        ]);

        // Send WhatsApp Notification (Simulated/Fonnte API)
        $this->fonnte->sendNotification($paket);

        // Update status to DITERIMA after notification is sent
        $paket->update(['status' => 'DITERIMA']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => "Paket resi {$paket->no_resi} berhasil didaftarkan dan notifikasi WA otomatis terkirim!"
            ]);
        }
        return redirect()->route('dashboard')->with('success', "Paket resi {$paket->no_resi} berhasil didaftarkan dan notifikasi WA otomatis terkirim!");
    }

    /**
     * Compute local shipping fee (ongkir) inside Sumenep
     */
    private function calculateLocalOngkir(string $kecamatan): float
    {
        $kec = strtolower(trim($kecamatan));
        
        if (str_contains($kec, 'sumenep') || str_contains($kec, 'kota') || str_contains($kec, 'kolor') || str_contains($kec, 'karangduak')) {
            return 5000;
        }
        if (str_contains($kec, 'kalianget') || str_contains($kec, 'batuan') || str_contains($kec, 'talango')) {
            return 10000;
        }
        if (str_contains($kec, 'saronggi') || str_contains($kec, 'lenteng') || str_contains($kec, 'manding')) {
            return 15000;
        }
        if (str_contains($kec, 'bluto') || str_contains($kec, 'gapura') || str_contains($kec, 'rubaru')) {
            return 20000;
        }
        if (str_contains($kec, 'ganding') || str_contains($kec, 'pragaan') || str_contains($kec, 'dasuk') || str_contains($kec, 'ambunten') || str_contains($kec, 'batuputih')) {
            return 25000;
        }
        if (str_contains($kec, 'pasongsongan') || str_contains($kec, 'dungkek')) {
            return 30000;
        }

        return 20000; // Default flat rate
    }
}
