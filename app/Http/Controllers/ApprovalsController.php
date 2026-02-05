<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ApprovalsController extends Controller
{
    public function index()
    {
        return view('approvals');
    }

    public function getPending()
    {
        $users = User::where('is_active', false)->get();
        return response()->json($users);
    }

    public function getActive()
    {
        $users = User::where('is_active', true)->get();
        return response()->json($users);
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = true;
        // Optionally assign role if needed, currently defaults to msc_user on register
        $user->save();

        return response()->json(['success' => true]);
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['success' => true]);
    }
    
    // Role management methods (taken from mock api logic)
    public function updateRole(Request $request, $id) {
        $user = User::findOrFail($id);
        
        // Prevent changing own role for safety if you are the only admin
        if ($user->id === Auth::id()) {
             return response()->json(['success' => false, 'message' => 'Cannot change your own role.'], 403);
        }

        $request->validate([
            'role' => 'required|in:msc_admin,msc_moderator,msc_user'
        ]);

        $user->role = $request->role;
        $user->save();
        
        return response()->json(['success' => true]);
    }
}
