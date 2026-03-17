<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user('customer');
        $umkm = $customer->umkm()->latest()->get();

        return response()->json(['success' => true, 'data' => $umkm]);
    }

    public function store(Request $request)
    {
        $customer = $request->user('customer');

        $data = $request->validate([
            'nama_usaha'      => 'required|string|max:255',
            'jenis_usaha'     => 'required|string|max:255',
            'sektor_usaha'    => 'nullable|string|max:255',
            'alamat_usaha'    => 'nullable|string',
            'omzet_perbulan'  => 'required|numeric|min:0',
            'foto_usaha'      => 'nullable|image|max:2048',
            'foto_ijin_usaha' => 'nullable|image|max:2048',
            'foto_dalam_usaha'=> 'nullable|image|max:2048',
        ]);

        foreach (['foto_usaha', 'foto_ijin_usaha', 'foto_dalam_usaha'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('umkm', 'public');
            }
        }

        $data['customer_id'] = $customer->id;
        $umkm = Umkm::create($data);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil didaftarkan.',
            'data'    => $umkm,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $customer = $request->user('customer');
        $umkm = Umkm::where('customer_id', $customer->id)->findOrFail($id);

        $data = $request->validate([
            'nama_usaha'      => 'sometimes|required|string|max:255',
            'jenis_usaha'     => 'sometimes|required|string|max:255',
            'sektor_usaha'    => 'nullable|string|max:255',
            'alamat_usaha'    => 'nullable|string',
            'omzet_perbulan'  => 'sometimes|required|numeric|min:0',
            'foto_usaha'      => 'nullable|image|max:2048',
            'foto_ijin_usaha' => 'nullable|image|max:2048',
            'foto_dalam_usaha'=> 'nullable|image|max:2048',
            'status'          => 'in:active,inactive',
        ]);

        foreach (['foto_usaha', 'foto_ijin_usaha', 'foto_dalam_usaha'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('umkm', 'public');
            }
        }

        $umkm->update($data);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil diperbarui.',
            'data'    => $umkm->fresh(),
        ]);
    }
}
