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
         = Auth::user()->children()
            ->with('enrollments.group.classType')
            ->orderBy('first_name')
            ->get()
            ->map(fn() => [
                'id'         => ->id,
                'first_name' => ->first_name,
                'last_name'  => ->last_name,
                'birth_date' => ->birth_date?->format('Y-m-d'),
                'age'        => ->age,
                'notes'      => ->notes,
                'is_active'  => ->is_active,
                'groups'     => ->enrollments->where('is_active', true)->map(fn() => [
                    'enrollment_id' => ->id,
                    'group_id'      => ->group_id,
                    'group_name'    => ->group?->name,
                    'class_type'    => ->group?->classType?->name,
                    'color'         => ->group?->color,
                    'enrolled_at'   => ->enrolled_at?->format('Y-m-d'),
                    'valid_until'   => ->valid_until?->format('Y-m-d'),
                ])->values()->toArray(),
            ]);
        return response()->json();
    }

    public function store(Request )
    {
        ->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);
         = Auth::user()->children()->create(->only(['first_name', 'last_name', 'birth_date', 'notes']));
        return response()->json(['success' => true, 'message' => 'Dziecko dodane.', 'id' => ->id]);
    }

    public function update(Request , )
    {
         = Auth::user()->children()->findOrFail();
        ->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name'  => 'sometimes|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);
        ->update(->only(['first_name', 'last_name', 'birth_date', 'notes']));
        return response()->json(['success' => true, 'message' => 'Zaktualizowano.']);
    }

    public function destroy()
    {
         = Auth::user()->children()->findOrFail();
        ->delete();
        return response()->json(['success' => true, 'message' => 'Usuni\u0119to.']);
    }

    public function adminList(Request )
    {
         = Auth::user();
        if (!->isAdmin() && !->isModerator()) {
            return response()->json(['message' => 'Brak uprawnie\u0144.'], 403);
        }
         = Child::with(['parent', 'enrollments.group.classType']);
        if (->filled('s')) {
             = ->s;
            ->where(function () use () {
                ->where('first_name', 'like', '%' .  . '%')
                  ->orWhere('last_name', 'like', '%' .  . '%');
            });
        }
         = ->orderBy('last_name')->get()->map(fn() => [
            'id'          => ->id,
            'first_name'  => ->first_name,
            'last_name'   => ->last_name,
            'birth_date'  => ->birth_date?->format('Y-m-d'),
            'age'         => ->age,
            'parent_name' => ->parent?->full_name,
            'parent_id'   => ->parent_id,
            'groups'      => ->enrollments->where('is_active', true)->map(fn() => [
                'enrollment_id' => ->id,
                'group_id'      => ->group_id,
                'group_name'    => ->group?->name,
                'class_type'    => ->group?->classType?->name,
            ])->values()->toArray(),
        ]);
        return response()->json();
    }

    public function enroll(Request , )
    {
         = Auth::user();
        if (!->isAdmin() && !->isModerator()) {
            return response()->json(['message' => 'Brak uprawnie\u0144.'], 403);
        }
        ->validate(['group_id' => 'required|exists:groups,id']);
         = Child::findOrFail();
        ChildEnrollment::updateOrCreate(
            ['child_id' => ->id, 'group_id' => ->group_id],
            ['is_active' => true, 'enrolled_at' => now()->toDateString()]
        );
        return response()->json(['success' => true, 'message' => 'Zapisano do grupy.']);
    }

    public function unenroll(, )
    {
         = Auth::user();
        if (!->isAdmin() && !->isModerator()) {
            return response()->json(['message' => 'Brak uprawnie\u0144.'], 403);
        }
        ChildEnrollment::where('child_id', )->where('id', )->delete();
        return response()->json(['success' => true, 'message' => 'Usuni\u0119to z grupy.']);
    }
}
