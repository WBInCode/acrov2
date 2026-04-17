<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\AccountApprovedMail;
use App\Mail\AccountRejectedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ApprovalsController extends Controller
{
    /**
     * Sprawdź czy użytkownik jest administratorem
     */
    private function authorizeAdmin()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Brak uprawnień administratora.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();
        return view('approvals');
    }

    public function getPending()
    {
        $this->authorizeAdmin();
        $users = User::where('is_active', false)->get();
        return response()->json($users);
    }

    public function getActive()
    {
        $this->authorizeAdmin();
        $users = User::where('is_active', true)->get();
        return response()->json($users);
    }

    public function approve($id)
    {
        $this->authorizeAdmin();
        
        $user = User::findOrFail($id);
        $user->is_active = true;
        $user->save();

        // Email notification to user
        try {
            $userName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->email;
            Mail::to($user->email)->send(new AccountApprovedMail(
                $userName,
                url('/login')
            ));
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (account approved): ' . $e->getMessage());
        }

        return response()->json(['success' => true]);
    }

    public function reject($id)
    {
        $this->authorizeAdmin();
        
        $user = User::findOrFail($id);

        // Email notification to user before deletion
        try {
            $userName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->email;
            Mail::to($user->email)->send(new AccountRejectedMail($userName));
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (account rejected): ' . $e->getMessage());
        }

        $user->delete();

        return response()->json(['success' => true]);
    }
    
    public function updateRole(Request $request, $id)
    {
        $this->authorizeAdmin();
        
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Nie możesz zmienić własnej roli.'], 403);
        }

        $request->validate([
            'role' => 'required|in:msc_admin,msc_moderator,msc_user'
        ]);

        $user->role = $request->role;
        $user->save();
        
        return response()->json(['success' => true]);
    }

    public function createUser(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'role'       => 'required|in:msc_admin,msc_moderator,msc_user',
            'phone'      => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'phone'      => $request->phone,
            'is_active'  => true,
        ]);

        return response()->json(['success' => true, 'message' => 'Konto utworzone.', 'id' => $user->id]);
    }
}
