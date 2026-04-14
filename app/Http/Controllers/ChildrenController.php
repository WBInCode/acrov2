<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ChildEnrollment;
use App\Models\ChildAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildrenController extends Controller
{
    public function index()
    {
        return view('children');
    }

    public function list()
    {
        $children = Auth::user()->children()
            ->with('enrollments.group.classType')
            ->orderBy('first_name')
            ->get()
            ->map(fn($c) => [
                'id'         => $c->id,
                'first_name' => $c->first_name,
                'last_name'  => $c->last_name,
                'birth_date' => $c->birth_date?->format('Y-m-d'),
                'age'        => $c->age,
                'notes'      => $c->notes,
                'is_active'  => $c->is_active,
                'groups'     => $c->enrollments->where('is_active', true)->map(fn($e) => [
                    'enrollment_id' => $e->id,
                    'group_id'      => $e->group_id,
                    'group_name'    => $e->group?->name,
                    'class_type'    => $e->group?->classType?->name,
                    'color'         => $e->group?->color,
                    'enrolled_at'   => $e->enrolled_at?->format('Y-m-d'),
                    'valid_until'   => $e->valid_until?->format('Y-m-d'),
                ])->values()->toArray(),
            ]);
        return response()->json($children);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);
        $child = Auth::user()->children()->create($request->only(['first_name', 'last_name', 'birth_date', 'notes']));
        return response()->json(['success' => true, 'message' => 'Dziecko dodane.', 'id' => $child->id]);
    }

    public function update(Request $request, $id)
    {
        $child = Auth::user()->children()->findOrFail($id);
        $request->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name'  => 'sometimes|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);
        $child->update($request->only(['first_name', 'last_name', 'birth_date', 'notes']));
        return response()->json(['success' => true, 'message' => 'Zaktualizowano.']);
    }

    public function destroy($id)
    {
        $child = Auth::user()->children()->findOrFail($id);
        $child->delete();
        return response()->json(['success' => true, 'message' => 'Usunięto.']);
    }

    public function adminList(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        $query = Child::with(['parent', 'enrollments.group.classType']);
        if ($request->filled('s')) {
            $s = $request->s;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', '%' . $s . '%')
                  ->orWhere('last_name', 'like', '%' . $s . '%');
            });
        }
        $children = $query->orderBy('last_name')->get()->map(fn($c) => [
            'id'          => $c->id,
            'first_name'  => $c->first_name,
            'last_name'   => $c->last_name,
            'birth_date'  => $c->birth_date?->format('Y-m-d'),
            'age'         => $c->age,
            'parent_name' => $c->parent?->full_name,
            'parent_id'   => $c->parent_id,
            'groups'      => $c->enrollments->where('is_active', true)->map(fn($e) => [
                'enrollment_id' => $e->id,
                'group_id'      => $e->group_id,
                'group_name'    => $e->group?->name,
                'class_type'    => $e->group?->classType?->name,
            ])->values()->toArray(),
        ]);
        return response()->json($children);
    }

    public function enroll(Request $request, $childId)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        $request->validate(['group_id' => 'required|exists:groups,id']);
        $child = Child::findOrFail($childId);
        ChildEnrollment::updateOrCreate(
            ['child_id' => $child->id, 'group_id' => $request->group_id],
            ['is_active' => true, 'enrolled_at' => now()->toDateString()]
        );
        return response()->json(['success' => true, 'message' => 'Zapisano do grupy.']);
    }

    public function unenroll($childId, $enrollmentId)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        ChildEnrollment::where('child_id', $childId)->where('id', $enrollmentId)->delete();
        return response()->json(['success' => true, 'message' => 'Usunięto z grupy.']);
    }
}
