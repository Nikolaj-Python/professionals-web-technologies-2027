<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /register
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:5',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[#\_\-\$]/',
            ],
            'name' => ['sometimes', 'string', 'max:255'],
        ], [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter and one special character (#, _, -, $)',
        ]);

        $user = User::create([
            'name' => $validated['name'] ?? 'User',
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return response()->json(['success' => true], 201);
    }

    /**
     * POST /auth
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Администратору через API токен выдавать нельзя
        if (!$user || $user->role === 'admin' || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }
}
