<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\NewMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MessagesController extends Controller
{
    /**
     * Pobierz wiadomości (skrzynka)
     */
    public function index(Request $request)
    {
        $box = $request->query('box', 'inbox');
        $userId = auth()->id();
        
        if ($box === 'sent') {
            // Wysłane wiadomości
            $messages = DB::table('messages')
                ->join('users', 'messages.recipient_id', '=', 'users.id')
                ->where('messages.sender_id', $userId)
                ->select(
                    'messages.*',
                    DB::raw("COALESCE(users.first_name, '') || ' ' || COALESCE(users.last_name, '') as recipient_name")
                )
                ->orderBy('messages.created_at', 'desc')
                ->limit(50)
                ->get();
        } else {
            // Odebrane wiadomości
            $messages = DB::table('messages')
                ->leftJoin('users', 'messages.sender_id', '=', 'users.id')
                ->where('messages.recipient_id', $userId)
                ->select(
                    'messages.*',
                    DB::raw("COALESCE(users.first_name || ' ' || users.last_name, 'System') as sender_name")
                )
                ->orderBy('messages.created_at', 'desc')
                ->limit(50)
                ->get();
        }
        
        return response()->json($messages);
    }

    /**
     * Wyślij wiadomość
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
        ]);
        
        $id = DB::table('messages')->insertGetId([
            'sender_id' => auth()->id(),
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'] ?? '(bez tematu)',
            'body' => $validated['body'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Email notification to recipient
        try {
            $recipient = User::find($validated['recipient_id']);
            $sender = auth()->user();
            if ($recipient && $recipient->email) {
                $senderName = trim(($sender->first_name ?? '') . ' ' . ($sender->last_name ?? '')) ?: $sender->email;
                $url = url('/messages');
                Mail::to($recipient->email)->send(new NewMessageMail(
                    $senderName,
                    $validated['subject'] ?? '(bez tematu)',
                    $validated['body'],
                    $url
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (new message): ' . $e->getMessage());
        }

        return response()->json(['success' => true, 'id' => $id]);
    }

    /**
     * Wyślij wiadomość do wielu (broadcast)
     */
    public function broadcast(Request $request)
    {
        // Tylko admin/moderator może wysyłać broadcast
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $validated = $request->validate([
            'recipient_ids' => 'required|array',
            'recipient_ids.*' => 'exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
        ]);
        
        $senderId = auth()->id();
        $now = now();
        $count = 0;
        
        foreach ($validated['recipient_ids'] as $recipientId) {
            DB::table('messages')->insert([
                'sender_id' => $senderId,
                'recipient_id' => $recipientId,
                'subject' => $validated['subject'] ?? '(bez tematu)',
                'body' => $validated['body'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $count++;
        }

        // Email notifications to all recipients
        $sender = auth()->user();
        $senderName = trim(($sender->first_name ?? '') . ' ' . ($sender->last_name ?? '')) ?: $sender->email;
        $url = url('/messages');
        $recipients = User::whereIn('id', $validated['recipient_ids'])->get();
        foreach ($recipients as $recipient) {
            try {
                if ($recipient->email) {
                    Mail::to($recipient->email)->send(new NewMessageMail(
                        $senderName,
                        $validated['subject'] ?? '(bez tematu)',
                        $validated['body'],
                        $url
                    ));
                }
            } catch (\Throwable $e) {
                \Log::error('Email notification failed (broadcast to ' . $recipient->email . '): ' . $e->getMessage());
            }
        }

        return response()->json(['success' => true, 'count' => $count]);
    }

    /**
     * Pobierz listę odbiorców (do compose)
     * Zwraca:
     * - Dla zwykłych użytkowników: trenerzy z ich grup + 1 administrator
     * - Dla adminów: wszyscy uczestnicy
     */
    public function getRecipients(Request $request)
    {
        $user = auth()->user();
        $search = $request->query('s', '');
        
        // Sprawdź czy użytkownik jest adminem/trenerem
        $isAdmin = $user->isModerator();
        
        if ($isAdmin) {
            // Admini widzą wszystkich użytkowników
            $query = User::where('id', '!=', $user->id);
            
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            $users = $query->limit(50)->get();
        } else {
            // Zwykli użytkownicy/rodzice widzą:
            // 1. Trenerzy z ich grup (przez enrollments i training_sessions)
            // 2. Trenerzy z grup ich dzieci (przez child_enrollments)
            // 3. Wszyscy administratorzy i moderatorzy
            
            // Pobierz ID trenerów z grup, do których należy użytkownik
            $coachIds = \DB::table('enrollments')
                ->join('group_coaches', 'enrollments.group_id', '=', 'group_coaches.group_id')
                ->where('enrollments.user_id', $user->id)
                ->where('enrollments.is_active', true)
                ->distinct()
                ->pluck('group_coaches.user_id')
                ->unique()
                ->toArray();

            // Pobierz ID trenerów z grup dzieci (dla rodziców)
            $childCoachIds = \DB::table('child_enrollments')
                ->join('children', 'child_enrollments.child_id', '=', 'children.id')
                ->join('group_coaches', 'child_enrollments.group_id', '=', 'group_coaches.group_id')
                ->where('children.parent_id', $user->id)
                ->where('child_enrollments.is_active', true)
                ->distinct()
                ->pluck('group_coaches.user_id')
                ->unique()
                ->toArray();

            $allCoachIds = array_unique(array_merge($coachIds, $childCoachIds));
            
            // Zawsze pokaż trenerów z grup + wszystkich adminów/moderatorów
            $query = User::where('id', '!=', $user->id)
                ->where(function ($q) use ($allCoachIds) {
                    $q->whereIn('id', $allCoachIds)
                      ->orWhereIn('role', ['msc_admin', 'msc_moderator']);
                });
            
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            $users = $query->limit(20)->get();
        }
        
        return response()->json($users->map(function ($u) {
            $displayName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
            $roleLabel = match($u->role) {
                'msc_admin' => 'Administrator',
                'msc_moderator' => 'Trener',
                default => 'Zawodnik',
            };
            
            return [
                'id' => $u->id,
                'display_name' => $displayName ?: $u->email,
                'user_login' => $u->email,
                'email' => $u->email,
                'role' => $u->role,
                'role_label' => $roleLabel,
            ];
        }));
    }

    /**
     * Pobierz pojedynczą wiadomość (do odpowiedzi)
     */
    public function show($id)
    {
        $userId = auth()->id();
        
        // Pobierz wiadomość z danymi nadawcy
        $message = DB::table('messages')
            ->leftJoin('users', 'messages.sender_id', '=', 'users.id')
            ->where('messages.id', $id)
            ->where(function ($q) use ($userId) {
                $q->where('messages.sender_id', $userId)
                  ->orWhere('messages.recipient_id', $userId);
            })
            ->select(
                'messages.*',
                DB::raw("COALESCE(users.first_name || ' ' || users.last_name, 'System') as sender_name")
            )
            ->first();
        
        if (!$message) {
            return response()->json(['error' => 'Wiadomość nie znaleziona'], 404);
        }
        
        return response()->json($message);
    }

    /**
     * Oznacz wiadomość jako przeczytaną
     */
    public function markAsRead($id)
    {
        $userId = auth()->id();
        
        // Tylko odbiorca może oznaczyć jako przeczytaną
        $message = DB::table('messages')
            ->where('id', $id)
            ->where('recipient_id', $userId)
            ->first();
        
        if (!$message) {
            return response()->json(['error' => 'Brak uprawnień'], 403);
        }
        
        DB::table('messages')
            ->where('id', $id)
            ->update(['read_at' => now()]);
        
        return response()->json(['success' => true]);
    }

    /**
     * Usuń wiadomość
     */
    public function destroy($id)
    {
        $userId = auth()->id();
        
        // Sprawdź czy użytkownik jest nadawcą lub odbiorcą
        $message = DB::table('messages')
            ->where('id', $id)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->orWhere('recipient_id', $userId);
            })
            ->first();
        
        if (!$message) {
            return response()->json(['error' => 'Brak uprawnień'], 403);
        }
        
        DB::table('messages')->where('id', $id)->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Pobierz grupy z członkami (do wysyłki masowej)
     * Tylko admin/moderator
     */
    public function getGroups()
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $groups = DB::table('groups')
            ->leftJoin('class_types', 'groups.class_type_id', '=', 'class_types.id')
            ->select('groups.id', 'groups.name', 'class_types.name as class_type_name')
            ->orderBy('class_types.name')
            ->orderBy('groups.name')
            ->get();

        foreach ($groups as $group) {
            // Get enrolled users (direct enrollments)
            $userIds = DB::table('enrollments')
                ->where('group_id', $group->id)
                ->where('is_active', true)
                ->pluck('user_id')
                ->toArray();

            // Get parents of enrolled children
            $parentIds = DB::table('child_enrollments')
                ->join('children', 'child_enrollments.child_id', '=', 'children.id')
                ->where('child_enrollments.group_id', $group->id)
                ->where('child_enrollments.is_active', true)
                ->whereNotNull('children.parent_id')
                ->pluck('children.parent_id')
                ->toArray();

            // Get coaches
            $coachIds = DB::table('group_coaches')
                ->where('group_id', $group->id)
                ->pluck('user_id')
                ->toArray();

            $allIds = array_values(array_unique(array_merge($userIds, $parentIds, $coachIds)));

            // Remove current user from list
            $allIds = array_filter($allIds, fn($id) => $id !== auth()->id());

            $members = DB::table('users')
                ->whereIn('id', $allIds)
                ->select('id', 'first_name', 'last_name', 'email', 'role')
                ->get()
                ->map(function ($u) {
                    return [
                        'id' => $u->id,
                        'display_name' => trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? '')) ?: $u->email,
                        'email' => $u->email,
                        'role_label' => match($u->role) {
                            'msc_admin' => 'Administrator',
                            'msc_moderator' => 'Trener',
                            default => 'Zawodnik',
                        },
                    ];
                });

            $group->member_count = count($members);
            $group->members = $members->values();
        }

        return response()->json($groups);
    }
}
