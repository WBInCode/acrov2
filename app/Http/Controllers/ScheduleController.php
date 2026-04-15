<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Group;
use App\Models\Child;
use App\Models\ChildEnrollment;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $children = Child::where('parent_id', $user->id)->where('is_active', true)->get(['id', 'first_name', 'last_name']);
        return view('schedule', ['children' => $children]);
    }

    private function mapSession($session, $childName = null)
    {
        $data = [
            'id' => $session->id,
            'title' => $session->group->classType->name ?? 'Zajęcia',
            'class_type_name' => $session->group->classType->name ?? 'Zajęcia',
            'group_name' => $session->group->name ?? '',
            'group_code' => $session->group->code ?? '',
            'start' => $session->start_time->format('Y-m-d H:i:s'),
            'end' => $session->end_time->format('Y-m-d H:i:s'),
            'color' => $session->group->classType->color ?? $session->group->color ?? '#D4AF37',
            'coach' => $session->coach ? $session->coach->first_name . ' ' . $session->coach->last_name : null,
            'status' => $session->status,
            'group_id' => $session->group_id,
        ];
        if ($childName !== null) {
            $data['child_name'] = $childName;
        }
        return $data;
    }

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
            ->map(fn($s) => $this->mapSession($s));
        
        return response()->json($sessions);
    }

    /**
     * Pobierz sesje treningowe użytkownika (tylko grupy w których jest zapisany)
     * For parents: also includes children's enrolled group sessions
     */
    public function getMySessions(Request $request)
    {
        $user = auth()->user();
        $from = $request->query('from', now()->startOfWeek()->format('Y-m-d'));
        $to = $request->query('to', now()->endOfWeek()->format('Y-m-d'));
        $filterChild = $request->query('child_id');
        
        $result = collect();

        // User's own enrollments (exclude child-linked ones to avoid duplicates)
        $userGroupIds = $user->enrollments()->whereNull('child_id')->pluck('group_id')->toArray();
        if (!empty($userGroupIds) && !$filterChild) {
            $own = TrainingSession::with(['group.classType', 'coach'])
                ->whereIn('group_id', $userGroupIds)
                ->whereBetween('start_time', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->where('status', 'scheduled')
                ->orderBy('start_time')
                ->get()
                ->map(fn($s) => $this->mapSession($s));
            $result = $result->merge($own);
        }

        // Children's enrollments
        $children = Child::where('parent_id', $user->id)->where('is_active', true)->get();
        if ($children->isNotEmpty()) {
            foreach ($children as $child) {
                if ($filterChild && $filterChild != $child->id) continue;

                $childGroupIds = ChildEnrollment::where('child_id', $child->id)
                    ->where('is_active', true)
                    ->pluck('group_id')
                    ->toArray();
                if (empty($childGroupIds)) continue;

                $childSessions = TrainingSession::with(['group.classType', 'coach'])
                    ->whereIn('group_id', $childGroupIds)
                    ->whereBetween('start_time', [$from . ' 00:00:00', $to . ' 23:59:59'])
                    ->where('status', 'scheduled')
                    ->orderBy('start_time')
                    ->get()
                    ->map(fn($s) => $this->mapSession($s, $child->first_name));
                $result = $result->merge($childSessions);
            }
        }

        // Merge events with the same session id — combine child names into one tile
        $merged = collect();
        foreach ($result as $item) {
            $key = $item['id'];
            if ($merged->has($key)) {
                $existing = $merged[$key];
                if (!empty($item['child_name']) && !empty($existing['child_name'])) {
                    $names = explode(', ', $existing['child_name']);
                    if (!in_array($item['child_name'], $names)) {
                        $existing['child_name'] .= ', ' . $item['child_name'];
                    }
                } elseif (!empty($item['child_name'])) {
                    $existing['child_name'] = $item['child_name'];
                }
                $merged[$key] = $existing;
            } else {
                $merged[$key] = $item;
            }
        }

        return response()->json($merged->sortBy('start')->values());
    }

    /**
     * Dodaj nową sesję treningową (tylko admin/moderator)
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień do tworzenia sesji.'], 403);
        }
        
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'repeat' => 'nullable|in:none,weekly,biweekly',
            'repeat_weeks' => 'nullable|integer|min:1|max:24',
        ]);
        
        $repeat = $validated['repeat'] ?? 'none';
        $weeks = min((int) ($validated['repeat_weeks'] ?? 12), 24);
        $interval = $repeat === 'biweekly' ? 2 : 1;
        $count = $repeat === 'none' ? 1 : (int) ceil($weeks / $interval);
        
        $created = [];
        $start = new \DateTime($validated['start_time']);
        $end = new \DateTime($validated['end_time']);
        
        for ($i = 0; $i < $count; $i++) {
            $s = (clone $start)->modify('+' . ($i * $interval * 7) . ' days');
            $e = (clone $end)->modify('+' . ($i * $interval * 7) . ' days');
            
            $created[] = TrainingSession::create([
                'group_id' => $validated['group_id'],
                'coach_id' => auth()->id(),
                'start_time' => $s->format('Y-m-d H:i:s'),
                'end_time' => $e->format('Y-m-d H:i:s'),
                'status' => 'scheduled',
            ]);
        }
        
        return response()->json([
            'created' => count($created),
            'session' => $created[0] ?? null,
        ], 201);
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
