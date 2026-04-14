<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassType;
use App\Models\TrainingSession;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index()
    {
        $classTypes = ClassType::all();
        
        return view('landing', compact('classTypes'));
    }

    /**
     * Public API: upcoming week schedule for landing page calendar.
     */
    public function publicSchedule(Request $request)
    {
        $from = Carbon::now()->startOfWeek();
        $to = Carbon::now()->endOfWeek();

        $sessions = TrainingSession::with(['group.classType', 'coach'])
            ->where('start_time', '>=', $from)
            ->where('start_time', '<=', $to)
            ->where('status', 'scheduled')
            ->orderBy('start_time')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'title' => $s->group?->classType?->name ?? $s->group?->name ?? '—',
                    'group' => $s->group?->name ?? '—',
                    'color' => $s->group?->color ?? $s->group?->classType?->color ?? '#D4AF37',
                    'start' => $s->start_time->format('Y-m-d H:i'),
                    'end' => $s->end_time->format('Y-m-d H:i'),
                    'day' => $s->start_time->locale('pl')->dayName,
                    'coach' => $s->coach ? ($s->coach->first_name . ' ' . substr($s->coach->last_name, 0, 1) . '.') : null,
                ];
            });

        return response()->json($sessions);
    }
}
