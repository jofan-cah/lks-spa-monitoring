<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index()
    {
        $bantuan = Bantuan::latest()->get();

        return response()->json(['success' => true, 'data' => $bantuan]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bantuan'  => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'max_pinjaman'  => 'required|numeric|min:0',
            'min_pinjaman'  => 'required|numeric|min:0',
            'bunga_persen'  => 'required|numeric|min:0',
            'max_tenor'     => 'required|integer|min:1',
            'syarat'        => 'nullable|string',
            'status'        => 'in:active,inactive',
        ]);

        $bantuan = Bantuan::create($data);

        return response()->json(['success' => true, 'message' => 'Bantuan berhasil ditambahkan.', 'data' => $bantuan], 201);
    }

    public function show(string $id)
    {
        $bantuan = Bantuan::findOrFail($id);

        return response()->json(['success' => true, 'data' => $bantuan]);
    }

    public function update(Request $request, string $id)
    {
        $bantuan = Bantuan::findOrFail($id);

        $data = $request->validate([
            'nama_bantuan'  => 'sometimes|required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'max_pinjaman'  => 'sometimes|required|numeric|min:0',
            'min_pinjaman'  => 'sometimes|required|numeric|min:0',
            'bunga_persen'  => 'sometimes|required|numeric|min:0',
            'max_tenor'     => 'sometimes|required|integer|min:1',
            'syarat'        => 'nullable|string',
            'status'        => 'in:active,inactive',
        ]);

        $bantuan->update($data);

        return response()->json(['success' => true, 'message' => 'Bantuan berhasil diperbarui.', 'data' => $bantuan]);
    }

    public function destroy(string $id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->delete();

        return response()->json(['success' => true, 'message' => 'Bantuan berhasil dihapus.']);
    }
}
