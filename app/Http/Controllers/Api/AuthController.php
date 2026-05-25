<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users',

            'password' => 'required|min:6',

        ]);

        $validated['password'] =
            Hash::make($validated['password']);

        $user = User::create($validated);

        $token = $user
            ->createToken('api-token')
            ->plainTextToken;

        return response()->json([

            'token' => $token,

            'user' => $user

        ]);
    }
}

