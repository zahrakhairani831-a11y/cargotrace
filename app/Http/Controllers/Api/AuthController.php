<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string'], 'device_name' => ['nullable', 'string', 'max:100']]);
        $user = User::where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi tidak cocok.'], 401);
        }

        $plainTextToken = Str::random(64);
        ApiToken::create(['user_id' => $user->id, 'name' => $credentials['device_name'] ?? 'Postman', 'token_hash' => hash('sha256', $plainTextToken)]);

        return response()->json(['data' => ['token' => $plainTextToken, 'token_type' => 'Bearer', 'user' => $user->only(['id', 'name', 'email', 'role'])]], 201);
    }

    public function me(Request $request)
    {
        return response()->json(['data' => $request->user()->only(['id', 'name', 'email', 'role'])]);
    }

    public function logout(Request $request)
    {
        $request->attributes->get('api_token')->delete();

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}
