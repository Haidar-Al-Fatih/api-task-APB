<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // REGISTER[cite: 1]
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'npm' => 'required|unique:users', // Sesuai penugasan[cite: 1]
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'npm' => $request->npm,
        ]);

        return response()->json(['message' => 'Register berhasil'], 201);
    }

    // LOGIN[cite: 1]
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah' // Pesan error sesuai tugas[cite: 1]
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user // Mengirim data user lengkap termasuk NPM[cite: 1]
        ]);
    }

    // GET USER (Protected)[cite: 1]
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    // LOGOUT[cite: 1]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete(); // Menghapus token Sanctum[cite: 1]
        return response()->json(['message' => 'Logout berhasil']);
    }
}