<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->latest()->get();

        return response()->json(['success' => true, 'data' => $users]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone'    => 'nullable|string|max:20',
        ]);

        // Pastikan role bukan customer
        $role = Role::findOrFail($data['role_id']);
        if ($role->name === 'customer') {
            return response()->json(['success' => false, 'message' => 'Role customer tidak dapat ditambahkan di sini.'], 422);
        }

        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        $user->load('role');

        return response()->json(['success' => true, 'message' => 'User berhasil ditambahkan.', 'data' => $user], 201);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'role_id'  => 'sometimes|required|exists:roles,id',
            'name'     => 'sometimes|required|string|max:255',
            'email'    => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|nullable|string|min:8',
            'phone'    => 'nullable|string|max:20',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        $user->load('role');

        return response()->json(['success' => true, 'message' => 'User berhasil diperbarui.', 'data' => $user]);
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Jangan hapus diri sendiri
        if ($user->id === request()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri.'], 422);
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'User berhasil dihapus.']);
    }
}
