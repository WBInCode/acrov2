<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Group;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Pobierz sesje treningowe w zakresie dat
     */
    public function getSessions(Request $request)
    {
        $from = $request->query('from', now()->startOfWeek()->format('Y-m-d'));
        $to = $request->query('to', now()->endOfWeek()->format('Y-m-d'));
        
        $sessions = TrainingSession::with(['group.classType', 'coach'])
            ->whereBetween('start_time', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->orderBy('start_time')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'title' => $session->group->classType->name ?? 'Zajęcia',
                    'class_type_name' => $session->group->classType->name ?? 'Zajęcia',
                    'group_name' => $session->group->name ?? '',
                    'group_code' => $session->group->code ?? '',
                    // Format dates without timezone to avoid frontend confusion
                    'start' => $session->start_time->format('Y-m-d H:i:s'),
                    'end' => $session->end_time->format('Y-m-d H:i:s'),
                    'color' => $session->group->color ?? '#D4AF37',
                    'coach' => $session->coach ? $session->coach->first_name . ' ' . $session->coach->last_name : null,
                    'status' => $session->status,
                    'group_id' => $session->group_id,
                ];
            });
        
        return response()->json($sessions);
    }

    /**
     * Pobierz sesje treningowe użytkownika (tylko grupy w których jest zapisany)
     */
    public function getMySessions(Request $request)
    {
        $user = auth()->user();
        $from = $request->query('from', now()->startOfWeek()->format('Y-m-d'));
        $to = $request->query('to', now()->endOfWeek()->format('Y-m-d'));
        
        // Pobierz grupy użytkownika
        $userGroupIds = $user->enrollments()->pluck('group_id')->toArray();
        
        if (empty($userGroupIds)) {
            return response()->json([]);
        }
        
        $sessions = TrainingSession::with(['group.classType', 'coach'])
            ->whereIn('group_id', $userGroupIds)
            ->whereBetween('start_time', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('status', 'scheduled')
            ->orderBy('start_time')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'title' => $session->group->classType->name ?? 'Zajęcia',
                    'class_type_name' => $session->group->classType->name ?? 'Zajęcia',
                    'group_name' => $session->group->name ?? '',
                    'group_code' => $session->group->code ?? '',
                    'start' => $session->start_time->format('Y-m-d H:i:s'),
                    'end' => $session->end_time->format('Y-m-d H:i:s'),
                    'color' => $session->group->color ?? '#D4AF37',
                    'coach' => $session->coach ? $session->coach->first_name . ' ' . $session->coach->last_name : null,
                    'status' => $session->status,
                    'group_id' => $session->group_id,
                ];
            });
        
        return response()->json($sessions);
    }

    /**
     * Dodaj nową sesję treningową (tylko admin/moderator)
     */
    public function store(Request $request)
    {
        // Autoryzacja - tylko admin i moderator mogą tworzyć sesje
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień do tworzenia sesji.'], 403);
        }
        
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);
        
        $session = TrainingSession::create([
            'group_id' => $validated['group_id'],
            'coach_id' => auth()->id(),
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'scheduled',
        ]);
        
        return response()->json($session, 201);
    }

    /**
     * Usuń sesję (tylko admin/moderator)
     */
    public function destroy($id)
    {
        // Autoryzacja - tylko admin i moderator mogą usuwać sesje
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień do usuwania sesji.'], 403);
        }
        
        $session = TrainingSession::findOrFail($id);
        $session->delete();
        
        return response()->json(['success' => true]);
    }
}
