<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Finds the user by email and compares the password with the stored hash
        if (! Auth::guard('web')->attempt($credentials)) {
            throw ValidationException::withMessages(['email' => 'Wrong email or password.']); // 422
        }

        // FR-A3: only approved users may log in
        if ($request->user()->approved_at === null) {
            Auth::guard('web')->logout();
            abort(403, 'Account waiting for approval.');
        }

        // New session ID after login, so an old one can't be reused
        $request->session()->regenerate();

        return response()->noContent(); // 204: success, no body
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    // The exact shape the front end expects
    public function user(Request $request)
    {
        $user = $request->user();
        $name = $user->organization?->name;

        return [
            'id' => $user->id,
            'role' => $user->role,
            'organization' => $name ? ['en' => $name, 'ar' => $name] : null,
        ];
    }
}
