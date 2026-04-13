<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildrenController extends Controller
{
    /**
     * Pobierz dzieci zalogowanego rodzica
     */
    public function index()
    {
        $children = Child::where('parent_id', Auth::id())
            ->orderBy('first_name')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'first_name' => $c->first_name,
                    'last_name' => $c->last_name,
                    'birth_date' => $c->birth_date?->format('Y-m-d'),
                    'age' => $c->age,
                    'notes' => $c->notes,
                    'is_active' => $c->is_active,
                ];
            });

        return response()->json($children);
    }

    /**
     * Dodaj dziecko
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $child = Child::create([
            'parent_id' => Auth::id(),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'birth_date' => $validated['birth_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'id' => $child->id,
            'message' => 'Dziecko dodane.',
        ], 201);
    }

    /**
     * Aktualizuj dziecko
     */
    public function update(Request $request, $id)
    {
        $child = Child::where('parent_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $child->update($validated);

        return response()->json(['success' => true, 'message' => 'Zaktualizowano.']);
    }

    /**
     * Usuń dziecko
     */
    public function destroy($id)
    {
        $child = Child::where('parent_id', Auth::id())->findOrFail($id);
        $child->delete();

        return response()->json(['success' => true, 'message' => 'Usunięto.']);
    }

    /**
     * Admin: pobierz wszystkie dzieci z danymi rodzica
     */
    public function adminIndex()
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $children = Child::with('parent:id,first_name,last_name,email')
            ->where('is_active', true)
            ->orderBy('last_name')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'first_name' => $c->first_name,
                    'last_name' => $c->last_name,
                    'full_name' => $c->full_name,
                    'birth_date' => $c->birth_date?->format('Y-m-d'),
                    'age' => $c->age,
                    'parent_id' => $c->parent_id,
                    'parent_name' => $c->parent ? $c->parent->full_name : '?',
                    'parent_email' => $c->parent->email ?? '',
                ];
            });

        return response()->json($children);
    }

    /**
     * Pobierz grupy dziecka
     */
    public function getGroups($id)
    {
        $child = $this->resolveChild($id);

        $enrollments = Enrollment::where('child_id', $child->id)
            ->where('is_active', true)
            ->with('group:id,name,code,color')
            ->get()
            ->map(fn($e) => [
                'enrollment_id' => $e->id,
                'group_id' => $e->group_id,
                'group_name' => $e->group->name ?? '',
                'group_code' => $e->group->code ?? '',
                'group_color' => $e->group->color ?? '#D4AF37',
            ]);

        return response()->json($enrollments);
    }

    /**
     * Resolve child - parent sees own children, admin sees all
     */
    private function resolveChild($id): Child
    {
        $user = Auth::user();
        if ($user->isModerator()) {
            return Child::findOrFail($id);
        }
        return Child::where('parent_id', $user->id)->findOrFail($id);
    }
}
