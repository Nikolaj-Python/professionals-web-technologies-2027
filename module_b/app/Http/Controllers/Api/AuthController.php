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
     * POST /recipe-api/register
     * 201 {"success": true}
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
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
        ], [
            'email.required' => 'The email field is required',
            'email.email' => 'The email must be a valid email address',
            'email.unique' => 'The email has already been taken',
            'password.required' => 'The password field is required',
            'password.min' => 'The password must be at least 5 characters',
            'password.regex' => 'The password must contain lowercase, uppercase and special character (#, _, -, $)',
        ]);

        User::create([
            'name' => $validated['name'] ?? 'User',
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return response()->json(['success' => true], 201);
    }

    /**
     * POST /recipe-api/auth
     * 200 {"token": "..."}
     * Администратору токен не выдаётся.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'The email field is required',
            'password.required' => 'The password field is required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->role === 'admin' || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        // Удаляем старые токены (опционально — один активный)
        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);
    }
}
