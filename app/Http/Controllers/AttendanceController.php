<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Attendance;
use App\Models\Enrollment;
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
        
        $sessions = TrainingSession::with(['classType', 'coach'])
            ->whereDate('start_time', $date)
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_time')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'group_id' => $session->class_type_id,
                    'group_code' => $session->classType->code ?? null,
                    'group_name' => $session->classType->name ?? 'Zajęcia',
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
        $session = TrainingSession::with('classType')->findOrFail($sessionId);
        
        // Pobierz wszystkich zapisanych do grupy tej sesji
        $enrollments = Enrollment::where('class_type_id', $session->class_type_id)
            ->where('is_active', true)
            ->with('user')
            ->get();
        
        // Pobierz istniejące wpisy obecności dla tej sesji
        $attendances = Attendance::where('training_session_id', $sessionId)
            ->pluck('status', 'user_id')
            ->toArray();
        
        $participants = $enrollments->map(function ($enrollment) use ($attendances) {
            $userId = $enrollment->user_id;
            return [
                'athlete_id' => $userId,
                'display_name' => $enrollment->user->full_name,
                'status' => $attendances[$userId] ?? null, // null = brak decyzji
            ];
        })->sortBy('display_name')->values();
        
        return response()->json($participants);
    }

    /**
     * Zapisz/aktualizuj status obecności
     * Endpoint: POST /api/attendance/checkins/set
     */
    public function setAttendance(Request $request)
    {
        $validated = $request->validate([
            'session_id' => 'required|exists:training_sessions,id',
            'athlete_id' => 'required|exists:users,id',
            'status' => 'nullable|in:present,absent,excused',
        ]);

        $sessionId = $validated['session_id'];
        $athleteId = $validated['athlete_id'];
        $status = $validated['status'] ?? null;

        // Jeśli status pusty - usuń wpis (neutral)
        if (empty($status)) {
            Attendance::where('training_session_id', $sessionId)
                ->where('user_id', $athleteId)
                ->delete();
            
            return response()->json(['success' => true, 'status' => null]);
        }

        // Upsert - wstaw lub zaktualizuj
        Attendance::updateOrCreate(
            [
                'training_session_id' => $sessionId,
                'user_id' => $athleteId,
            ],
            [
                'status' => $status,
            ]
        );

        return response()->json(['success' => true, 'status' => $status]);
    }

    /**
     * Legacy endpoint dla kompatybilności
     * POST /api/attendance/sessions/{id}
     */
    public function saveAttendance(Request $request, $sessionId)
    {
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
}
