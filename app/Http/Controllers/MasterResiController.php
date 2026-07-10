<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class MasterResiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Customer::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_wa', 'like', "%{$search}%");
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('master-resi.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'no_wa' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:100',
        ]);

        $customer = Customer::where('no_wa', $request->no_wa)->first();
        if ($customer) {
            $customer->update($request->only(['nama', 'alamat', 'kecamatan']));
            $msg = "Data Pelanggan {$request->nama} berhasil diperbarui!";
        } else {
            Customer::create([
                'nama' => $request->nama,
                'no_wa' => $request->no_wa,
                'alamat' => $request->alamat ?? '',
                'kecamatan' => $request->kecamatan ?? 'Sumenep',
                'total_paket' => 0
            ]);
            $msg = "Data Pelanggan {$request->nama} berhasil ditambahkan!";
        }

        return redirect()->route('master-resi.index')->with('success', $msg);
    }
}
