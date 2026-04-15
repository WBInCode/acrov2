<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\ChildEnrollment;
use App\Models\ChildAttendance;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Pobierz sesje na dany dzień (do listy obecności)
     * Format zgodny z attendance.js
     */
    public function getSessions(Request $request)
    {
        $date = $request->query('date', now()->format('Y-m-d'));
        
        $sessions = TrainingSession::with(['group.classType', 'coach'])
            ->whereDate('start_time', $date)
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_time')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'group_id' => $session->group_id,
                    'group_code' => $session->group->code ?? null,
                    'group_name' => $session->group->name ?? 'Zajęcia',
                    'starts_at' => $session->start_time->format('Y-m-d H:i:s'),
                    'ends_at' => $session->end_time->format('Y-m-d H:i:s'),
                    'coach_name' => $session->coach ? $session->coach->full_name : null,
                    'status' => $session->status,
                ];
            });
        
        return response()->json($sessions);
    }

    /**
     * Pobierz uczestników sesji z ich statusami obecności
     * Format zgodny z attendance.js
     */
    public function getParticipants($sessionId)
    {
        $session = TrainingSession::with('group')->findOrFail($sessionId);
        
        // Adult enrollments
        $enrollments = Enrollment::where('group_id', $session->group_id)
            ->where('is_active', true)
            ->with('user')
            ->get();
        
        $attendances = Attendance::where('training_session_id', $sessionId)
            ->pluck('status', 'user_id')
            ->toArray();
        
        // Children enrollments
        $childEnrollments = ChildEnrollment::where('group_id', $session->group_id)
            ->where('is_active', true)
            ->with('child.parent')
            ->get();

        // Exclude parents whose only role is being a parent of an enrolled child
        $parentIdsInGroup = $childEnrollments
            ->pluck('child.parent_id')
            ->filter()
            ->unique()
            ->toArray();

        $participants = $enrollments
            ->reject(fn($enrollment) => in_array($enrollment->user_id, $parentIdsInGroup))
            ->map(function ($enrollment) use ($attendances) {
            $userId = $enrollment->user_id;
            return [
                'athlete_id'   => $userId,
                'display_name' => $enrollment->user->full_name,
                'status'       => $attendances[$userId] ?? null,
                'type'         => 'user',
                'child_id'     => null,
                'parent_name'  => null,
            ];
        });

        $childAttendances = ChildAttendance::where('training_session_id', $sessionId)
            ->pluck('status', 'child_id')
            ->toArray();

        $childParticipants = $childEnrollments->map(function ($ce) use ($childAttendances) {
            $child = $ce->child;
            if (!$child) return null;
            return [
                'athlete_id'   => null,
                'display_name' => $child->full_name,
                'status'       => $childAttendances[$child->id] ?? null,
                'type'         => 'child',
                'child_id'     => $child->id,
                'parent_name'  => $child->parent?->full_name,
            ];
        })->filter();

        $all = $participants->concat($childParticipants)
            ->sortBy('display_name')
            ->values();
        
        return response()->json($all);
    }

    /**
     * Zapisz/aktualizuj status obecności
     * Endpoint: POST /api/attendance/checkins/set
     */
    public function setAttendance(Request $request)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $validated = $request->validate([
            'session_id' => 'required|exists:training_sessions,id',
            'athlete_id' => 'nullable|exists:users,id',
            'child_id'   => 'nullable|exists:children,id',
            'status'     => 'nullable|in:present,absent,excused',
        ]);

        $sessionId = $validated['session_id'];
        $status = $validated['status'] ?? null;
        $childId = $validated['child_id'] ?? null;
        $athleteId = $validated['athlete_id'] ?? null;

        // Child attendance
        if ($childId) {
            if (empty($status)) {
                ChildAttendance::where('training_session_id', $sessionId)
                    ->where('child_id', $childId)
                    ->delete();
            } else {
                ChildAttendance::updateOrCreate(
                    ['training_session_id' => $sessionId, 'child_id' => $childId],
                    ['status' => $status]
                );
            }
            return response()->json(['success' => true, 'status' => $status]);
        }

        // Adult attendance
        if (!$athleteId) {
            return response()->json(['message' => 'Brak athlete_id lub child_id.'], 422);
        }

        if (empty($status)) {
            Attendance::where('training_session_id', $sessionId)
                ->where('user_id', $athleteId)
                ->delete();
            return response()->json(['success' => true, 'status' => null]);
        }

        Attendance::updateOrCreate(
            ['training_session_id' => $sessionId, 'user_id' => $athleteId],
            ['status' => $status]
        );

        return response()->json(['success' => true, 'status' => $status]);
    }

    /**
     * Legacy endpoint dla kompatybilności
     * POST /api/attendance/sessions/{id}
     */
    public function saveAttendance(Request $request, $sessionId)
    {
        // Tylko admin/moderator może zapisywać obecności
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:present,absent,excused,none',
        ]);
        
        $status = $validated['status'] === 'none' ? null : $validated['status'];
        
        if (empty($status)) {
            Attendance::where('training_session_id', $sessionId)
                ->where('user_id', $validated['user_id'])
                ->delete();
        } else {
            Attendance::updateOrCreate(
                [
                    'training_session_id' => $sessionId,
                    'user_id' => $validated['user_id'],
                ],
                [
                    'status' => $status,
                ]
            );
        }

        return response()->json(['success' => true]);
    }

    /**
     * Pobierz statystyki obecności dla zalogowanego użytkownika
     * GET /api/attendance/my-stats
     */
    public function getMyStats(Request $request)
    {
        $userId = auth()->id();
        $children = Child::where('parent_id', $userId)->where('is_active', true)->get();

        // Parent with children → return per-child stats
        if ($children->isNotEmpty()) {
            return $this->getChildrenStats($children);
        }

        // Regular user (no children) → return own stats
        return $this->getOwnStats($userId);
    }

    private function getChildrenStats($children)
    {
        $result = [];

        foreach ($children as $child) {
            $enrollments = ChildEnrollment::where('child_id', $child->id)
                ->where('is_active', true)
                ->with('group.classType')
                ->get();

            $groupIds = $enrollments->pluck('group.id')->filter()->unique()->values();

            $sessionCounts = TrainingSession::whereIn('group_id', $groupIds)
                ->where('start_time', '<', now())
                ->where('status', '!=', 'cancelled')
                ->selectRaw('group_id, COUNT(*) as cnt')
                ->groupBy('group_id')
                ->pluck('cnt', 'group_id');

            $allAttendances = ChildAttendance::where('child_id', $child->id)
                ->whereHas('session', function($q) use ($groupIds) {
                    $q->whereIn('group_id', $groupIds)
                      ->where('start_time', '<', now())
                      ->where('status', '!=', 'cancelled');
                })
                ->join('training_sessions', 'child_attendances.training_session_id', '=', 'training_sessions.id')
                ->select('child_attendances.status', 'training_sessions.group_id')
                ->get()
                ->groupBy('group_id');

            $stats = [];
            $overallPresent = 0;
            $overallTotal = 0;

            foreach ($enrollments as $enrollment) {
                $group = $enrollment->group;
                if (!$group) continue;

                $sessions = $sessionCounts[$group->id] ?? 0;
                $groupAtt = $allAttendances[$group->id] ?? collect();

                $present = $groupAtt->where('status', 'present')->count();
                $absent = $groupAtt->where('status', 'absent')->count();
                $excused = $groupAtt->where('status', 'excused')->count();
                $percentage = $sessions > 0 ? round(($present / $sessions) * 100) : 0;

                $stats[] = [
                    'group_id' => $group->id,
                    'group_name' => $group->name,
                    'class_type' => $group->classType->name ?? 'Zajęcia',
                    'total_sessions' => $sessions,
                    'present' => $present,
                    'absent' => $absent,
                    'excused' => $excused,
                    'percentage' => $percentage,
                ];

                $overallPresent += $present;
                $overallTotal += $sessions;
            }

            $overallPercentage = $overallTotal > 0 ? round(($overallPresent / $overallTotal) * 100) : 0;

            $result[] = [
                'child_id' => $child->id,
                'child_name' => $child->full_name,
                'stats' => $stats,
                'overall' => [
                    'present' => $overallPresent,
                    'total' => $overallTotal,
                    'percentage' => $overallPercentage,
                ],
            ];
        }

        return response()->json(['children' => $result]);
    }

    private function getOwnStats($userId)
    {
        $enrollments = Enrollment::where('user_id', $userId)
            ->where('is_active', true)
            ->with('group.classType')
            ->get();
        
        $groupIds = $enrollments->pluck('group.id')->filter()->unique()->values();
        
        $sessionCounts = TrainingSession::whereIn('group_id', $groupIds)
            ->where('start_time', '<', now())
            ->where('status', '!=', 'cancelled')
            ->selectRaw('group_id, COUNT(*) as cnt')
            ->groupBy('group_id')
            ->pluck('cnt', 'group_id');
        
        $allAttendances = Attendance::where('user_id', $userId)
            ->whereHas('trainingSession', function($q) use ($groupIds) {
                $q->whereIn('group_id', $groupIds)
                  ->where('start_time', '<', now())
                  ->where('status', '!=', 'cancelled');
            })
            ->join('training_sessions', 'attendances.training_session_id', '=', 'training_sessions.id')
            ->select('attendances.status', 'training_sessions.group_id')
            ->get()
            ->groupBy('group_id');
        
        $stats = [];
        $overallPresent = 0;
        $overallTotal = 0;
        
        foreach ($enrollments as $enrollment) {
            $group = $enrollment->group;
            if (!$group) continue;
            
            $sessions = $sessionCounts[$group->id] ?? 0;
            $groupAttendances = $allAttendances[$group->id] ?? collect();
            
            $present = $groupAttendances->where('status', 'present')->count();
            $absent = $groupAttendances->where('status', 'absent')->count();
            $excused = $groupAttendances->where('status', 'excused')->count();
            
            $percentage = $sessions > 0 ? round(($present / $sessions) * 100) : 0;
            
            $stats[] = [
                'group_id' => $group->id,
                'group_name' => $group->name,
                'class_type' => $group->classType->name ?? 'Zajęcia',
                'total_sessions' => $sessions,
                'present' => $present,
                'absent' => $absent,
                'excused' => $excused,
                'percentage' => $percentage,
            ];
            
            $overallPresent += $present;
            $overallTotal += $sessions;
        }
        
        $overallPercentage = $overallTotal > 0 ? round(($overallPresent / $overallTotal) * 100) : 0;
        
        return response()->json([
            'stats' => $stats,
            'overall' => [
                'present' => $overallPresent,
                'total' => $overallTotal,
                'percentage' => $overallPercentage,
            ],
        ]);
    }

    /**
     * Pobierz szczegółową listę obecności użytkownika dla danej grupy
     * GET /api/attendance/my-history/{groupId}
     * Accepts optional ?child_id= for parent view
     */
    public function getMyHistory(Request $request, $groupId)
    {
        $userId = auth()->id();
        $childId = $request->input('child_id');

        if ($childId) {
            // Parent requesting child's history
            $child = Child::where('id', $childId)->where('parent_id', $userId)->first();
            if (!$child) {
                return response()->json(['error' => 'Brak dostępu'], 403);
            }
            $enrollment = ChildEnrollment::where('child_id', $childId)
                ->where('group_id', $groupId)
                ->where('is_active', true)
                ->first();
            if (!$enrollment) {
                return response()->json(['error' => 'Brak dostępu'], 403);
            }
            return $this->buildHistory($groupId, null, $childId);
        }

        // Regular user's own history
        $enrollment = Enrollment::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->where('is_active', true)
            ->first();
        
        if (!$enrollment) {
            return response()->json(['error' => 'Brak dostępu'], 403);
        }

        return $this->buildHistory($groupId, $userId, null);
    }

    private function buildHistory($groupId, $userId, $childId)
    {
        $sessions = TrainingSession::where('group_id', $groupId)
            ->where('start_time', '<', now())
            ->where('start_time', '>', now()->subMonths(3))
            ->where('status', '!=', 'cancelled')
            ->with('coach')
            ->orderBy('start_time', 'desc')
            ->get();

        $groupCoaches = DB::table('group_coaches')
            ->join('users', 'group_coaches.user_id', '=', 'users.id')
            ->where('group_coaches.group_id', $groupId)
            ->get()
            ->map(fn($u) => trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? '')))
            ->filter()
            ->implode(', ');

        if ($childId) {
            $attendanceMap = ChildAttendance::where('child_id', $childId)
                ->whereIn('training_session_id', $sessions->pluck('id'))
                ->pluck('status', 'training_session_id');
        } else {
            $attendanceMap = Attendance::where('user_id', $userId)
                ->whereIn('training_session_id', $sessions->pluck('id'))
                ->pluck('status', 'training_session_id');
        }

        $history = [];
        foreach ($sessions as $session) {
            $coachName = $session->coach ? $session->coach->full_name : null;
            if ((!$session->coach_id || $session->coach_id == 1) && !empty($groupCoaches)) {
                $coachName = $groupCoaches;
            }

            $history[] = [
                'session_id' => $session->id,
                'date' => $session->start_time->format('Y-m-d'),
                'time' => $session->start_time->format('H:i') . ' - ' . $session->end_time->format('H:i'),
                'coach_name' => $coachName,
                'coach_id' => $session->coach_id,
                'status' => $attendanceMap[$session->id] ?? 'unknown',
            ];
        }

        return response()->json($history);
    }}