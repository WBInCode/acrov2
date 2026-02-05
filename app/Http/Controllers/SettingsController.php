<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Pobierz aktualne ustawienia użytkownika
     */
    public function get(Request $request)
    {
        $user = Auth::user();
        
        return response()->json([
            'email' => $user->email,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'phone' => $user->phone ?? '',
            'notifications_email' => $user->notifications_email ?? true,
            'notifications_sms' => $user->notifications_sms ?? false,
            'language' => $user->language ?? 'pl',
        ]);
    }

    /**
     * Zaktualizuj ustawienia użytkownika
     */
    public function save(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'phone' => 'sometimes|nullable|string|max:20',
            'notifications_email' => 'sometimes|boolean',
            'notifications_sms' => 'sometimes|boolean',
            'language' => 'sometimes|string|in:pl,en',
        ]);
        
        $user->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Ustawienia zostały zapisane',
        ]);
    }

    /**
     * Zmień hasło
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Nieprawidłowe obecne hasło',
            ], 422);
        }
        
        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Hasło zostało zmienione',
        ]);
    }
}
