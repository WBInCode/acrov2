<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\ClassType;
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
        
        $sessions = TrainingSession::with(['classType', 'coach'])
            ->whereBetween('start_time', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->orderBy('start_time')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'title' => $session->classType->name ?? 'Zajęcia',
                    // Format dates without timezone to avoid frontend confusion
                    'start' => $session->start_time->format('Y-m-d H:i:s'),
                    'end' => $session->end_time->format('Y-m-d H:i:s'),
                    'color' => $session->classType->color ?? '#D4AF37',
                    'coach' => $session->coach ? $session->coach->first_name . ' ' . $session->coach->last_name : null,
                    'status' => $session->status,
                    'class_type_id' => $session->class_type_id,
                ];
            });
        
        return response()->json($sessions);
    }

    /**
     * Dodaj nową sesję treningową
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_type_id' => 'required|exists:class_types,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);
        
        $session = TrainingSession::create([
            'class_type_id' => $validated['class_type_id'],
            'coach_id' => auth()->id(),
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'scheduled',
        ]);
        
        return response()->json($session, 201);
    }

    /**
     * Usuń sesję
     */
    public function destroy($id)
    {
        $session = TrainingSession::findOrFail($id);
        $session->delete();
        
        return response()->json(['success' => true]);
    }
}
