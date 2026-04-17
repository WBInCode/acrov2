<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ChildEnrollment;
use App\Models\ChildAttendance;
use App\Models\User;
use App\Models\Group;
use App\Models\TrainingSession;
use App\Mail\ChildEnrolledMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ChildrenController extends Controller
{
    // ===== Parent-facing =====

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

    // ===== Admin/Trener views =====

    public function adminIndex()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            abort(403);
        }
        return view('admin.children-list', ['isAdmin' => $user->isAdmin()]);
    }

    public function adminShow($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            abort(403);
        }
        return view('admin.child-profile', ['childId' => $id, 'isAdmin' => $user->isAdmin()]);
    }

    // ===== Admin/Trener API =====

    public function adminList(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $query = Child::with(['parent', 'enrollments.group.classType']);

        // Search by child name or parent name
        if ($request->filled('s')) {
            $s = $request->s;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhereHas('parent', function ($pq) use ($s) {
                      $pq->where('first_name', 'like', "%{$s}%")
                         ->orWhere('last_name', 'like', "%{$s}%");
                  });
            });
        }

        // Filter by group
        if ($request->filled('group_id')) {
            $query->whereHas('enrollments', function ($eq) use ($request) {
                $eq->where('group_id', $request->group_id)->where('is_active', true);
            });
        }

        // Filter by active status
        if ($request->filled('active')) {
            $query->where('is_active', (bool) $request->active);
        }

        $children = $query->orderBy('last_name')->get()->map(fn($c) => [
            'id'          => $c->id,
            'first_name'  => $c->first_name,
            'last_name'   => $c->last_name,
            'birth_date'  => $c->birth_date?->format('Y-m-d'),
            'age'         => $c->age,
            'is_active'   => $c->is_active,
            'notes'       => $c->notes,
            'parent_id'   => $c->parent_id,
            'parent_name' => $c->parent?->full_name,
            'parent_email'=> $c->parent?->email,
            'groups'      => $c->enrollments->where('is_active', true)->map(fn($e) => [
                'enrollment_id' => $e->id,
                'group_id'      => $e->group_id,
                'group_name'    => $e->group?->name,
                'class_type'    => $e->group?->classType?->name,
                'color'         => $e->group?->color,
            ])->values()->toArray(),
        ]);

        return response()->json($children);
    }

    public function adminGetChild($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $child = Child::with(['parent', 'enrollments.group.classType'])->findOrFail($id);

        return response()->json([
            'child' => [
                'id'         => $child->id,
                'first_name' => $child->first_name,
                'last_name'  => $child->last_name,
                'birth_date' => $child->birth_date?->format('Y-m-d'),
                'age'        => $child->age,
                'notes'      => $child->notes,
                'is_active'  => $child->is_active,
                'created_at' => $child->created_at?->format('Y-m-d'),
            ],
            'parent' => $child->parent ? [
                'id'         => $child->parent->id,
                'first_name' => $child->parent->first_name,
                'last_name'  => $child->parent->last_name,
                'email'      => $child->parent->email,
                'phone'      => $child->parent->phone,
            ] : null,
            'groups'     => $this->getChildGroups($child),
            'attendance' => $this->getChildAttendance($child),
        ]);
    }

    public function adminStore(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $request->validate([
            'parent_id'  => 'required|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);

        $child = Child::create($request->only(['parent_id', 'first_name', 'last_name', 'birth_date', 'notes']));

        return response()->json(['success' => true, 'message' => 'Dziecko dodane.', 'id' => $child->id]);
    }

    public function adminUpdate(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $child = Child::findOrFail($id);

        $request->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name'  => 'sometimes|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'notes'      => 'nullable|string|max:500',
        ]);

        $child->update($request->only(['first_name', 'last_name', 'birth_date', 'notes']));

        return response()->json(['success' => true, 'message' => 'Zaktualizowano.']);
    }

    public function deactivate($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $child = Child::findOrFail($id);
        $child->update(['is_active' => !$child->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $child->is_active,
            'message'   => $child->is_active ? 'Aktywowano.' : 'Dezaktywowano.',
        ]);
    }

    public function adminDestroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $child = Child::findOrFail($id);
        ChildEnrollment::where('child_id', $child->id)->delete();
        ChildAttendance::where('child_id', $child->id)->delete();
        $child->delete();

        return response()->json(['success' => true, 'message' => 'Zawodnik został trwale usunięty.']);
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

        // Email notification to parent
        try {
            $group = Group::with('classType')->find($request->group_id);
            $parent = $child->parent;
            if ($parent && $parent->email) {
                Mail::to($parent->email)->send(new ChildEnrolledMail(
                    $child->full_name ?? ($child->first_name . ' ' . $child->last_name),
                    $group->name ?? 'Grupa',
                    $group->classType->name ?? '',
                    url('/schedule')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (enroll child): ' . $e->getMessage());
        }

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

    // ===== Private helpers =====

    private function getChildGroups(Child $child): array
    {
        return $child->enrollments->where('is_active', true)->map(fn($e) => [
            'enrollment_id' => $e->id,
            'group_id'      => $e->group_id,
            'group_name'    => $e->group?->name,
            'class_type'    => $e->group?->classType?->name,
            'color'         => $e->group?->color,
            'enrolled_at'   => $e->enrolled_at?->format('Y-m-d'),
            'valid_until'   => $e->valid_until?->format('Y-m-d'),
        ])->values()->toArray();
    }

    private function getChildAttendance(Child $child): array
    {
        $attendances = ChildAttendance::where('child_id', $child->id)
            ->with('session.group')
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        $total = $attendances->count();
        $present = $attendances->where('status', 'present')->count();
        $absent = $attendances->where('status', 'absent')->count();
        $excused = $attendances->where('status', 'excused')->count();

        $byGroup = $attendances->groupBy(fn($a) => $a->session?->group_id);
        $groupStats = [];
        foreach ($byGroup as $gid => $items) {
            $gName = $items->first()->session?->group?->name ?? '—';
            $groupStats[] = [
                'group_id'   => $gid,
                'group_name' => $gName,
                'total'      => $items->count(),
                'present'    => $items->where('status', 'present')->count(),
                'absent'     => $items->where('status', 'absent')->count(),
                'excused'    => $items->where('status', 'excused')->count(),
            ];
        }

        $recent = $attendances->take(20)->map(fn($a) => [
            'date'   => $a->session?->start_time?->format('Y-m-d H:i'),
            'group'  => $a->session?->group?->name,
            'status' => $a->status,
        ])->toArray();

        return [
            'total'    => $total,
            'present'  => $present,
            'absent'   => $absent,
            'excused'  => $excused,
            'rate'     => $total > 0 ? round($present / $total * 100) : 0,
            'by_group' => $groupStats,
            'recent'   => $recent,
        ];
    }
}
