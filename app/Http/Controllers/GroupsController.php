<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class GroupsController extends Controller
{
    /**
     * Pobierz wszystkie grupy
     */
    public function index(Request $request)
    {
        $query = Group::with('classType');
        
        $groups = $query->get()->map(function ($group) {
            return [
                'id' => $group->id,
                'name' => $group->name,
                'code' => $group->code,
                'color' => $group->color,
                'capacity' => $group->capacity,
                'description' => $group->description,
                'class_type_id' => $group->class_type_id,
                'class_type_name' => $group->classType ? $group->classType->name : null,
            ];
        });
        
        return response()->json($groups);
    }

    /**
     * Dodaj nową grupę (tylko admin/moderator)
     */
    public function store(Request $request)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'color' => 'nullable|string|max:20',
            'capacity' => 'nullable|integer|min:1|max:60',
            'description' => 'nullable|string|max:1000',
            'class_type_id' => 'required|exists:class_types,id',
        ]);
        
        $validated['color'] = $validated['color'] ?? '#f59e0b';
        $validated['capacity'] = $validated['capacity'] ?? 15;
        // Auto-generate code from name
        $validated['code'] = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $validated['name']), 0, 10)) . '-' . time() % 10000;
        
        $group = Group::create($validated);
        
        return response()->json($group, 201);
    }

    /**
     * Aktualizuj grupę (tylko admin/moderator)
     */
    public function update(Request $request, $id)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $group = Group::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:160',
            'color' => 'sometimes|string|max:20',
            'capacity' => 'sometimes|integer|min:1|max:60',
            'description' => 'sometimes|nullable|string|max:1000',
            'class_type_id' => 'sometimes|exists:class_types,id',
        ]);
        
        $group->update($validated);
        
        return response()->json($group);
    }

    /**
     * Usuń grupę (tylko admin/moderator)
     */
    public function destroy($id)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $group = Group::findOrFail($id);
        $group->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Pobierz trenerów przypisanych do grupy
     */
    public function getCoaches($groupId)
    {
        $coaches = \DB::table('group_coaches')
            ->join('users', 'group_coaches.user_id', '=', 'users.id')
            ->where('group_coaches.group_id', $groupId)
            ->select('users.id as user_id', 'users.first_name', 'users.last_name', 'users.email')
            ->get();
        
        return response()->json($coaches->map(function ($c) {
            $displayName = trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? ''));
            return [
                'user_id' => $c->user_id,
                'display_name' => $displayName ?: $c->email,
                'user_login' => $c->email,
            ];
        }));
    }

    /**
     * Dodaj trenera do grupy (tylko admin/moderator)
     */
    public function addCoach(Request $request, $groupId)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        // Sprawdź czy już przypisany
        $exists = \DB::table('group_coaches')
            ->where('group_id', $groupId)
            ->where('user_id', $validated['user_id'])
            ->exists();
        
        if (!$exists) {
            \DB::table('group_coaches')->insert([
                'group_id' => $groupId,
                'user_id' => $validated['user_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    /**
     * Usuń trenera z grupy (tylko admin/moderator)
     */
    public function removeCoach($groupId, $userId)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        \DB::table('group_coaches')
            ->where('group_id', $groupId)
            ->where('user_id', $userId)
            ->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Pobierz członków (uczestników) grupy
     */
    public function getMembers($groupId)
    {
        $enrollments = Enrollment::where('group_id', $groupId)
            ->where('is_active', true)
            ->with('user')
            ->get();

        $members = $enrollments->map(function ($e) {
            return [
                'athlete_id' => $e->user_id,
                'display_name' => $e->user->full_name ?? $e->user->email,
            ];
        });

        return response()->json($members);
    }

    /**
     * Dodaj uczestnika do grupy (tylko admin/moderator)
     */
    public function addMember(Request $request, $groupId)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $validated = $request->validate([
            'athlete_id' => 'required|exists:users,id',
        ]);

        Enrollment::updateOrCreate(
            [
                'user_id' => $validated['athlete_id'],
                'group_id' => $groupId,
            ],
            [
                'is_active' => true,
                'enrolled_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Usuń uczestnika z grupy (tylko admin/moderator)
     */
    public function removeMember($groupId, $athleteId)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        Enrollment::where('group_id', $groupId)
            ->where('user_id', $athleteId)
            ->delete();

        return response()->json(['success' => true]);
    }
}
