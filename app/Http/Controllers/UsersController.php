<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Lista użytkowników (do wyboru w dropdownach)
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Opcjonalne filtrowanie po roli
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }
        
        // Filtrowanie po typie (coach = admin/coach, participant = reszta)
        if ($request->has('type')) {
            if ($request->type === 'coach') {
                $query->whereIn('role', ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator']);
            } else {
                $query->whereNotIn('role', ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator']);
            }
        }
        
        // Wyszukiwanie po nazwie
        if ($request->has('search') || $request->has('s')) {
            $search = $request->search ?? $request->s;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Limit wyników
        if ($request->has('limit')) {
            $query->limit((int) $request->limit);
        }
        
        $users = $query->orderBy('first_name')->get();
        
        return response()->json($users->map(function ($user) {
            $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            return [
                'id' => $user->id,
                'display_name' => $displayName ?: $user->email,
                'user_login' => $user->email,
                'email' => $user->email,
                'role' => $user->role ?? 'participant',
                'is_admin' => in_array($user->role ?? '', ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator']),
            ];
        }));
    }
}
