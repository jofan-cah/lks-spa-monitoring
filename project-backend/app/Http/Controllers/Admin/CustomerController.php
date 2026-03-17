<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('umkm')->latest()->get();

        return response()->json(['success' => true, 'data' => $customers]);
    }

    public function show(string $id)
    {
        $customer = Customer::with(['umkm', 'umkm.ticketings'])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $customer]);
    }

    public function verifikasi(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $data = $request->validate([
            'status_verifikasi' => 'required|in:verified,rejected',
        ]);

        $customer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Status verifikasi customer berhasil diperbarui.',
            'data'    => $customer,
        ]);
    }
}
