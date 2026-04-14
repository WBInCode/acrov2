<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Child;
use App\Models\Attendance;
use App\Models\DocumentSubmission;
use App\Models\PaymentConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Profile page (view).
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator() && $user->id != $id) {
            abort(403);
        }

        return view('profile', ['profileId' => $id]);
    }

    /**
     * API: get full profile data for a user.
     */
    public function getData($id)
    {
        $authUser = Auth::user();
        if (!$authUser->isAdmin() && !$authUser->isModerator() && $authUser->id != $id) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $user = User::findOrFail($id);

        $hasChildren = $user->children()->exists();
        $hasOwnGroups = $user->enrollments()->where('is_active', true)->exists();

        $data = [
            'user' => [
                'id'         => $user->id,
                'first_name' => $user->first_name,
                'last_name'  => $user->last_name,
                'email'      => $user->email,
                'phone'      => $user->phone,
                'role'       => $user->role,
                'is_active'  => $user->is_active,
                'created_at' => $user->created_at->format('Y-m-d'),
            ],
            'groups'     => $this->getGroups($user),
            'payments'   => $this->getPayments($user),
            'documents'  => $this->getDocuments($user),
            'children'   => $this->getChildren($user),
            'is_parent'  => $hasChildren && !$hasOwnGroups,
        ];

        // If user is a participant, show their own attendance
        if ($hasOwnGroups) {
            $data['attendance'] = $this->getAttendance($user);
        } else {
            $data['attendance'] = ['total' => 0, 'present' => 0, 'absent' => 0, 'excused' => 0, 'rate' => 0, 'by_group' => [], 'recent' => []];
        }

        // If user has children, add children attendance
        if ($hasChildren) {
            $data['children_attendance'] = $this->getChildrenAttendance($user);
        }

        return response()->json($data);
    }

    private function getGroups(User $user): array
    {
        return $user->enrollments()
            ->where('is_active', true)
            ->with('group.classType')
            ->get()
            ->map(fn($e) => [
                'group_id'   => $e->group_id,
                'group_name' => $e->group?->name,
                'class_type' => $e->group?->classType?->name,
                'color'      => $e->group?->color ?? $e->group?->classType?->color,
                'enrolled_at' => $e->enrolled_at?->format('Y-m-d'),
                'valid_until' => $e->valid_until?->format('Y-m-d'),
            ])->toArray();
    }

    private function getAttendance(User $user): array
    {
        $attendances = Attendance::where('user_id', $user->id)
            ->with('trainingSession.group')
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        $total = $attendances->count();
        $present = $attendances->where('status', 'present')->count();
        $absent = $attendances->where('status', 'absent')->count();
        $excused = $attendances->where('status', 'excused')->count();

        // Per-group stats
        $byGroup = $attendances->groupBy(fn($a) => $a->trainingSession?->group_id);
        $groupStats = [];
        foreach ($byGroup as $gid => $items) {
            $gName = $items->first()->trainingSession?->group?->name ?? '—';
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
            'date'   => $a->trainingSession?->start_time?->format('Y-m-d H:i'),
            'group'  => $a->trainingSession?->group?->name,
            'status' => $a->status,
        ])->toArray();

        return [
            'total'      => $total,
            'present'    => $present,
            'absent'     => $absent,
            'excused'    => $excused,
            'rate'       => $total > 0 ? round($present / $total * 100) : 0,
            'by_group'   => $groupStats,
            'recent'     => $recent,
        ];
    }

    private function getPayments(User $user): array
    {
        $payments = PaymentConfirmation::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(fn($p) => [
                'id'          => $p->id,
                'amount'      => $p->amount,
                'description' => $p->description,
                'status'      => $p->status,
                'created_at'  => $p->created_at->format('Y-m-d'),
                'reviewed_at' => $p->reviewed_at?->format('Y-m-d'),
            ])->toArray();

        $approved = PaymentConfirmation::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $pending = PaymentConfirmation::where('user_id', $user->id)->where('status', 'pending')->sum('amount');

        return [
            'items'         => $payments,
            'total_approved' => (float) $approved,
            'total_pending'  => (float) $pending,
        ];
    }

    private function getDocuments(User $user): array
    {
        return DocumentSubmission::where('user_id', $user->id)
            ->with('document')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($s) => [
                'id'            => $s->id,
                'document_name' => $s->document?->title,
                'category'      => $s->document?->category,
                'status'        => $s->status,
                'created_at'    => $s->created_at->format('Y-m-d'),
                'reviewed_at'   => $s->reviewed_at?->format('Y-m-d'),
                'note'          => $s->note,
            ])->toArray();
    }

    private function getChildren(User $user): array
    {
        return $user->children()->with('enrollments.group.classType')->get()->map(fn($c) => [
            'id'         => $c->id,
            'first_name' => $c->first_name,
            'last_name'  => $c->last_name,
            'birth_date' => $c->birth_date?->format('Y-m-d'),
            'age'        => $c->age,
            'groups'     => $c->enrollments->where('is_active', true)->map(fn($e) => [
                'group_name' => $e->group?->name,
                'class_type' => $e->group?->classType?->name,
            ])->values()->toArray(),
        ])->toArray();
    }

    private function getChildrenAttendance(User $user): array
    {
        $result = [];
        foreach ($user->children()->with('enrollments.group')->get() as $child) {
            $attendances = \App\Models\ChildAttendance::where('child_id', $child->id)
                ->with('session.group')
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();

            $total = $attendances->count();
            $present = $attendances->where('status', 'present')->count();
            $absent = $attendances->where('status', 'absent')->count();
            $excused = $attendances->where('status', 'excused')->count();

            $byGroup = [];
            foreach ($attendances->groupBy(fn($a) => $a->session?->group_id) as $gid => $items) {
                $byGroup[] = [
                    'group_name' => $items->first()->session?->group?->name ?? '—',
                    'total'      => $items->count(),
                    'present'    => $items->where('status', 'present')->count(),
                    'absent'     => $items->where('status', 'absent')->count(),
                    'excused'    => $items->where('status', 'excused')->count(),
                ];
            }

            $recent = $attendances->take(10)->map(fn($a) => [
                'date'   => $a->session?->start_time?->format('Y-m-d H:i'),
                'group'  => $a->session?->group?->name,
                'status' => $a->status,
            ])->toArray();

            $result[] = [
                'child_id'   => $child->id,
                'child_name' => $child->full_name,
                'total'      => $total,
                'present'    => $present,
                'absent'     => $absent,
                'excused'    => $excused,
                'rate'       => $total > 0 ? round($present / $total * 100) : 0,
                'by_group'   => $byGroup,
                'recent'     => $recent,
            ];
        }
        return $result;
    }
}
