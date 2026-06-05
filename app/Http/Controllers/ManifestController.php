<?php

namespace App\Http\Controllers;

use App\Models\Manifest;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ManifestController extends Controller
{
    public function index()
    {
        $manifests = Manifest::with('creator')->orderBy('created_at', 'desc')->paginate(10);
        return view('manifests.index', compact('manifests'));
    }

    public function create()
    {
        // Get all packages ready for delivery that aren't in a manifest yet
        $readyPakets = Paket::with('customer')
            ->where('status', 'SIAP_KIRIM')
            ->whereNull('manifest_id')
            ->get();

        return view('manifests.create', compact('readyPakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kurir_nama' => 'required|string|max:100',
            'paket_ids' => 'required|array|min:1',
            'paket_ids.*' => 'exists:pakets,id',
        ]);

        $paketIds = $request->input('paket_ids');
        $totalPaket = count($paketIds);

        // Generate CUID / Unique code for manifest
        $nomorManifest = 'MNF-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $manifest = Manifest::create([
            'nomor_manifest' => $nomorManifest,
            'kurir_nama' => $request->input('kurir_nama'),
            'tanggal' => now(),
            'total_paket' => $totalPaket,
            'status' => 'dibuat',
            'created_by' => Auth::id() ?: '00000000-0000-0000-0000-000000000000', // fallback if mock auth
        ]);

        // Update all selected pakets to SEDANG_DIKIRIM and attach manifest ID
        Paket::whereIn('id', $paketIds)->update([
            'manifest_id' => $manifest->id,
            'status' => 'SEDANG_DIKIRIM',
        ]);

        return redirect()->route('manifests.index')->with('success', "Manifest {$nomorManifest} berhasil dibuat dan {$totalPaket} paket telah diserahkan ke kurir!");
    }

    public function show(Manifest $manifest)
    {
        $manifest->load(['pakets.customer', 'creator']);
        return view('manifests.show', compact('manifest'));
    }

    /**
     * Start manifest route
     */
    public function startDelivery(Manifest $manifest)
    {
        $manifest->update(['status' => 'jalan']);
        return back()->with('success', "Manifest {$manifest->nomor_manifest} sekarang berstatus DI JALAN!");
    }

    /**
     * Complete manifest deliveries
     */
    public function completeDelivery(Manifest $manifest)
    {
        $manifest->update(['status' => 'selesai']);

        // Update all packages in this manifest to TERKIRIM
        $manifest->pakets()->update(['status' => 'TERKIRIM']);

        return back()->with('success', "Manifest {$manifest->nomor_manifest} selesai dikirim! Semua paket berstatus TERKIRIM.");
    }
}
