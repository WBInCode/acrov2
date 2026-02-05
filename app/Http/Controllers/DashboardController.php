<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Wyświetl dashboard z dynamicznymi danymi
     */
    public function index()
    {
        $user = Auth::user();
        $nextSession = null;
        
        // Dla zwykłych użytkowników - pobierz następną sesję z ich grup
        if (!$user->isModerator()) {
            // Pobierz ID grup do których użytkownik jest zapisany
            $enrolledGroupIds = Enrollment::where('user_id', $user->id)
                ->where('is_active', true)
                ->pluck('group_id')
                ->toArray();
            
            if (!empty($enrolledGroupIds)) {
                $nextSession = TrainingSession::with('group.classType')
                    ->whereIn('group_id', $enrolledGroupIds)
                    ->where('start_time', '>=', now())
                    ->where('status', 'scheduled')
                    ->orderBy('start_time', 'asc')
                    ->first();
            }
        }
        
        return view('dashboard', [
            'nextSession' => $nextSession,
        ]);
    }
}
