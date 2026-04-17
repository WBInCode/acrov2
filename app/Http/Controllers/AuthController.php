<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\NewRegistrationMail;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    // Login Action
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is pending approval.'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'redirect' => route('dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'The provided credentials do not match our records.',
        ], 401);
    }

    // Register Action
    public function register(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'msc_user',
            'is_active' => false, // Require approval
        ]);

        // Email notification to admins
        try {
            $admins = User::where('role', 'msc_admin')->where('is_active', true)->get();
            $registeredName = trim($request->first_name . ' ' . $request->last_name);
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new NewRegistrationMail(
                    $registeredName,
                    $request->email,
                    url('/approvals')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (new registration): ' . $e->getMessage());
        }

        // We don't auto-login pending users
        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Please wait for administrator approval.'
        ]);
    }

    // Logout Action
    public function logout(Request $request)
    {
        // Sprawdź czy użytkownik jest zalogowany
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        
        // Jeśli to żądanie AJAX, zwróć JSON
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'redirect' => '/login']);
        }
        
        return redirect('/login');
    }
}
