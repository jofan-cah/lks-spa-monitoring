<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'success' => true,
            'data'    => $request->user('customer'),
        ]);
    }

    public function update(Request $request)
    {
        $customer = $request->user('customer');

        $data = $request->validate([
            'name'      => 'sometimes|required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'nik'       => 'nullable|string|max:20',
            'alamat'    => 'nullable|string',
            'tgl_lahir' => 'nullable|date',
            'foto_ktp'  => 'nullable|image|max:2048',
            'foto_rumah'=> 'nullable|image|max:2048',
            'foto_selfie'=> 'nullable|image|max:2048',
        ]);

        foreach (['foto_ktp', 'foto_rumah', 'foto_selfie'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('customers', 'public');
            }
        }

        $customer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data'    => $customer->fresh(),
        ]);
    }
}
