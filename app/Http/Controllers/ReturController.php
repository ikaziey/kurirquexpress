<?php

namespace App\Http\Controllers;

use App\Models\Retur;
use Illuminate\Http\Request;

class ReturController extends Controller
{
    public function index()
    {
        $returs = Retur::with(['paket.customer'])->orderBy('created_at', 'desc')->paginate(10);
        return view('returs.index', compact('returs'));
    }

    /**
     * Display printable shipping label for returns (choice 2)
     */
    public function printLabel(Retur $retur)
    {
        $retur->update(['label_dicetak' => true]);
        $retur->load('paket.customer');

        return view('returs.print', compact('retur'));
    }

    /**
     * Update return status and return receipt
     */
    public function updateStatus(Request $request, Retur $retur)
    {
        $request->validate([
            'status' => 'required|in:MENUNGGU,DIKIRIM,SELESAI',
            'no_resi_retur' => 'nullable|string|max:50',
        ]);

        $retur->update([
            'status' => $request->input('status'),
            'no_resi_retur' => $request->input('no_resi_retur') ?: $retur->no_resi_retur,
        ]);

        return back()->with('success', "Status retur paket {$retur->paket->no_resi} berhasil diperbarui menjadi {$retur->status}!");
    }
}
