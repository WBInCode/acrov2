<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $isAdmin = in_array($user->role, ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator']);
        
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
            // Zwykli użytkownicy widzą:
            // 1. Trenerzy z ich grup (przez enrollments i training_sessions)
            // 2. 1 główny administrator
            
            // Pobierz ID trenerów z grup, do których należy użytkownik
            $coachIds = \DB::table('enrollments')
                ->join('group_coaches', 'enrollments.group_id', '=', 'group_coaches.group_id')
                ->where('enrollments.user_id', $user->id)
                ->where('enrollments.is_active', true)
                ->distinct()
                ->pluck('group_coaches.user_id')
                ->unique()
                ->toArray();
            
            $query = User::where(function ($q) use ($coachIds) {
                $q->whereIn('id', $coachIds);
            })->where('id', '!=', $user->id);
            
            // Jeśli nie ma żadnych trenerów, pokaż tylko administratorów
            if (empty($coachIds)) {
                $query = User::whereIn('role', ['admin', 'msc_admin'])
                    ->where('id', '!=', $user->id);
            }
            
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
                'admin', 'msc_admin' => 'Administrator',
                'coach' => 'Trener',
                'moderator', 'msc_moderator' => 'Trener',
                default => 'Uczestnik',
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
}
