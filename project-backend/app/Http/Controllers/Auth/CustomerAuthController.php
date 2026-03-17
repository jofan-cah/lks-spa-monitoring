<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CustomerAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:customers,email',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $roleCustomer = Role::where('name', 'customer')->firstOrFail();

        $customer = Customer::create([
            'role_id'  => $roleCustomer->id,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'phone'    => $request->phone,
        ]);

        $token = $customer->createToken('customer-token', ['*'])->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil.',
            'data'    => [
                'token'    => $token,
                'customer' => [
                    'id'                 => $customer->id,
                    'name'               => $customer->name,
                    'email'              => $customer->email,
                    'status_verifikasi'  => $customer->status_verifikasi,
                ],
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $token = $customer->createToken('customer-token', ['*'])->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token'    => $token,
                'customer' => [
                    'id'                => $customer->id,
                    'name'              => $customer->name,
                    'email'             => $customer->email,
                    'status_verifikasi' => $customer->status_verifikasi,
                    'role'              => 'customer',
                ],
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('customer')->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public function me(Request $request)
    {
        $customer = $request->user('customer');

        return response()->json([
            'success' => true,
            'data'    => $customer,
        ]);
    }
}
