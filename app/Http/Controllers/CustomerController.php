<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Search customers by name or whatsapp number for autocomplete.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }

        $customers = Customer::where('nama', 'like', "%{$query}%")
            ->orWhere('no_wa', 'like', "%{$query}%")
            ->orderBy('nama', 'asc')
            ->limit(10)
            ->get();

        return response()->json($customers);
    }
}
