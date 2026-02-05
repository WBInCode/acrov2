<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class ClassTypesController extends Controller
{
    /**
     * Pobierz wszystkie grupy/typy zajęć
     */
    public function index(Request $request)
    {
        $query = ClassType::query();
        
        $groups = $query->get()->map(function ($type) {
            return [
                'id' => $type->id,
                'name' => $type->name,
                'code' => $type->code,
                'color' => $type->color,
                'capacity' => $type->capacity,
                'description' => $type->description,
            ];
        });
        
        return response()->json($groups);
    }

    /**
     * Dodaj nowy typ zajęć
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:40|unique:class_types',
            'name' => 'required|string|max:160',
            'color' => 'nullable|string|max:20',
            'capacity' => 'nullable|integer|min:1|max:60',
            'description' => 'nullable|string|max:1000',
        ]);
        
        $validated['color'] = $validated['color'] ?? '#f59e0b';
        $validated['capacity'] = $validated['capacity'] ?? 15;
        
        $classType = ClassType::create($validated);
        
        return response()->json($classType, 201);
    }

    /**
     * Aktualizuj typ zajęć
     */
    public function update(Request $request, $id)
    {
        $classType = ClassType::findOrFail($id);
        
        $validated = $request->validate([
            'code' => 'sometimes|string|max:40',
            'name' => 'sometimes|string|max:160',
            'color' => 'sometimes|string|max:20',
            'capacity' => 'sometimes|integer|min:1|max:60',
            'description' => 'sometimes|nullable|string|max:1000',
        ]);
        
        $classType->update($validated);
        
        return response()->json($classType);
    }

    /**
     * Usuń typ zajęć
     */
    public function destroy($id)
    {
        $classType = ClassType::findOrFail($id);
        $classType->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Pobierz trenerów przypisanych do grupy
     */
    public function getCoaches($groupId)
    {
        $coaches = \DB::table('group_coaches')
            ->join('users', 'group_coaches.user_id', '=', 'users.id')
            ->where('group_coaches.class_type_id', $groupId)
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
     * Dodaj trenera do grupy
     */
    public function addCoach(Request $request, $groupId)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        // Sprawdź czy już przypisany
        $exists = \DB::table('group_coaches')
            ->where('class_type_id', $groupId)
            ->where('user_id', $validated['user_id'])
            ->exists();
        
        if (!$exists) {
            \DB::table('group_coaches')->insert([
                'class_type_id' => $groupId,
                'user_id' => $validated['user_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    /**
     * Usuń trenera z grupy
     */
    public function removeCoach($groupId, $userId)
    {
        \DB::table('group_coaches')
            ->where('class_type_id', $groupId)
            ->where('user_id', $userId)
            ->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Pobierz członków (uczestników) grupy
     */
    public function getMembers($groupId)
    {
        $enrollments = Enrollment::where('class_type_id', $groupId)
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
     * Dodaj uczestnika do grupy
     */
    public function addMember(Request $request, $groupId)
    {
        $validated = $request->validate([
            'athlete_id' => 'required|exists:users,id',
        ]);

        Enrollment::updateOrCreate(
            [
                'user_id' => $validated['athlete_id'],
                'class_type_id' => $groupId,
            ],
            [
                'is_active' => true,
                'enrolled_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Usuń uczestnika z grupy
     */
    public function removeMember($groupId, $athleteId)
    {
        Enrollment::where('class_type_id', $groupId)
            ->where('user_id', $athleteId)
            ->delete();

        return response()->json(['success' => true]);
    }
}
