<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\PaymentConfirmation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nextSession = null;
        $stats = [];
        
        if ($user->isModerator()) {
            $stats['pending_approvals'] = User::where('is_active', false)->count();
            $stats['pending_payments'] = PaymentConfirmation::where('status', 'pending')->count();
            $stats['today_sessions'] = TrainingSession::whereDate('start_time', today())
                ->where('status', 'scheduled')->count();
        } else {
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
            'stats' => $stats,
        ]);
    }
}
