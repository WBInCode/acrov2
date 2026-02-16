<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use Illuminate\Http\Request;

class ClassTypesController extends Controller
{
    /**
     * Pobierz wszystkie typy zajęć
     */
    public function index()
    {
        $classTypes = ClassType::withCount('groups')->get();
        
        return response()->json($classTypes);
    }

    /**
     * Dodaj nowy typ zajęć (tylko admin/moderator)
     */
    public function store(Request $request)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:160|unique:class_types',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:20',
        ]);
        
        $classType = ClassType::create($validated);
        
        return response()->json($classType, 201);
    }

    /**
     * Aktualizuj typ zajęć (tylko admin/moderator)
     */
    public function update(Request $request, $id)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator() && auth()->user()->role !== 'coach') {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $classType = ClassType::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:160',
            'description' => 'sometimes|nullable|string|max:1000',
            'color' => 'sometimes|nullable|string|max:20',
        ]);
        
        $classType->update($validated);
        
        return response()->json($classType);
    }

    /**
     * Usuń typ zajęć (tylko admin/moderator)
     */
    public function destroy($id)
    {
        // Autoryzacja
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $classType = ClassType::findOrFail($id);
        $classType->delete();
        
        return response()->json(['success' => true]);
    }
}
