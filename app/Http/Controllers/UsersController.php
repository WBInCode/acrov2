<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Child;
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
                $query->whereIn('role', ['msc_admin', 'msc_moderator']);
            } else {
                $query->whereNotIn('role', ['msc_admin', 'msc_moderator']);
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
        
        $result = [];

        foreach ($users as $user) {
            $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

            // For participants, list their children as separate entries
            if ($request->type === 'participant') {
                $children = Child::where('parent_id', $user->id)->where('is_active', true)->get();
                if ($children->isNotEmpty()) {
                    foreach ($children as $child) {
                        $result[] = [
                            'id' => $user->id,
                            'child_id' => $child->id,
                            'display_name' => $child->full_name,
                            'parent_name' => $displayName ?: $user->email,
                            'email' => $user->email,
                            'role' => $user->role ?? 'participant',
                            'is_admin' => false,
                            'is_child' => true,
                        ];
                    }
                    continue; // skip parent-level entry if they have children
                }
            }

            $result[] = [
                'id' => $user->id,
                'child_id' => null,
                'display_name' => $displayName ?: $user->email,
                'parent_name' => null,
                'email' => $user->email,
                'role' => $user->role ?? 'participant',
                'is_admin' => in_array($user->role ?? '', ['msc_admin', 'msc_moderator']),
                'is_child' => false,
            ];
        }

        return response()->json($result);
    }
}
