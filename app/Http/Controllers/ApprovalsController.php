<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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

        return response()->json(['success' => true]);
    }

    public function reject($id)
    {
        $this->authorizeAdmin();
        
        $user = User::findOrFail($id);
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
}
