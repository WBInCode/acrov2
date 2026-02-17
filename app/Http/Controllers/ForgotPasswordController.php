<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

class ForgotPasswordController extends Controller
{
    /**
     * Send a reset link to the given user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        // We will just verify the user exists for this custom implementation
        // independent of Laravel's built-in broker for simplicity/custom JSON response compliance
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Return success even if user doesn't exist to prevent enumeration, 
            // or return error if specific UX is requested (User said "Nie wysyla" - likely wants it to work)
            // auth.js expects: feedback(out, (r && r.message) || 'Jeśli adres istnieje – wysłano link.', 'ok');
            return response()->json(['message' => 'Jeśli adres istnieje – wysłano link.']);
        }

        // Generate a token
        $token = Str::random(60);
        
        // Store in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        // Construct reset link and send via email
        $link = url("/?login={$request->email}&key={$token}&msc-reset=1");
        
        // Send reset email
        $userName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        
        try {
            Mail::to($request->email)->send(new ResetPasswordMail($link, $userName));
        } catch (\Exception $e) {
            \Log::error("Failed to send password reset email to {$request->email}: " . $e->getMessage());
            return response()->json([
                'message' => 'Nie udało się wysłać wiadomości e-mail. Spróbuj ponownie później.'
            ], 500);
        }
        
        return response()->json(['message' => 'Jeśli adres istnieje w systemie – wysłaliśmy link na e-mail.']);
    }

    /**
     * Validate the password reset token.
     */
    public function validateToken(Request $request)
    {
        $request->validate([
            'login' => 'required|email',
            'key' => 'required'
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->login)->first();

        if ($record && Hash::check($request->key, $record->token)) {
            // Token valid
             // Check expiry (e.g. 60 mins)
             if (now()->diffInMinutes($record->created_at) > 60) {
                 return response()->json(['success' => false, 'message' => 'Link wygasł.']);
             }
             return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Link nieważny.']);
    }

    /**
     * Reset the user's password.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'login' => 'required|email',
            'key' => 'required',
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->login)->first();

        if (!$record || !Hash::check($request->key, $record->token)) {
            return response()->json(['success' => false, 'message' => 'Nieprawidłowy token.']);
        }
        
        $user = User::where('email', $request->login)->first();
        if (!$user) {
             return response()->json(['success' => false, 'message' => 'Użytkownik nie istnieje.']);
        }

        // Update password
        $user->forceFill([
            'password' => Hash::make($request->password)
        ])->setRememberToken(Str::random(60));

        $user->save();

        // Delete token
        DB::table('password_reset_tokens')->where('email', $request->login)->delete();

        return response()->json(['success' => true, 'message' => 'Hasło zostało zmienione.']);
    }
}
