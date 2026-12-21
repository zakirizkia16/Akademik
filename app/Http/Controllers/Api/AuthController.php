<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
            'akses' => ['nullable', 'in:penuh,baca'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'device_name.required' => 'device_name wajib diisi.',
            'akses.in' => 'akses harus penuh atau baca.',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['Email atau password salah.']]);
        }

        // Token abilities: token akses baca tidak bisa menulis walaupun pemiliknya admin
        $abilities = ($data['akses'] ?? 'penuh') === 'baca'
            ? ['mahasiswa:baca']
            : ['mahasiswa:baca', 'mahasiswa:tulis'];

        $token = $user->createToken($data['device_name'], $abilities);

        return response()->json([
            'token' => $token->plainTextToken,
            'type' => 'Bearer',
            'abilities' => $abilities,
            'user' => $user->only(['id', 'name', 'email', 'role']),
        ], 201);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                ...$user->only(['id', 'name', 'email', 'role']),
                'prodi' => $user->prodi,
                'abilities' => $user->currentAccessToken()->abilities,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil. Token tidak berlaku lagi.']);
    }
}
