<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentConfirmation;
use App\Models\User;
use App\Models\Group;
use App\Mail\NewPaymentMail;
use App\Mail\PaymentConfirmationMail;
use App\Mail\PaymentStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PaymentsController extends Controller
{
    /**
     * Pobierz potwierdzenia płatności (dla admina - wszystkie oczekujące)
     */
    public function getConfirmations(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status', 'pending');
        
        $query = PaymentConfirmation::with(['user:id,first_name,last_name,email', 'reviewer:id,first_name,last_name,email']);
        
        // Admini widzą wszystkie, użytkownicy tylko swoje
        if ($user->role !== 'msc_admin' && $user->role !== 'msc_moderator') {
            $query->where('user_id', $user->id);
        }
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $confirmations = $query->orderBy('created_at', 'desc')
            ->limit(100)
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'user_id' => $c->user_id,
                    'user_name' => $c->user ? trim($c->user->first_name . ' ' . $c->user->last_name) : 'Nieznany',
                    'user_email' => $c->user->email ?? '',
                    'amount' => $c->amount,
                    'description' => $c->description,
                    'file_path' => $c->file_path,
                    'status' => $c->status,
                    'admin_note' => $c->admin_note,
                    'reviewed_by_name' => $c->reviewer ? trim($c->reviewer->first_name . ' ' . $c->reviewer->last_name) : null,
                    'created_at' => $c->created_at->format('Y-m-d H:i'),
                    'reviewed_at' => $c->reviewed_at?->format('Y-m-d H:i'),
                ];
            });
        
        return response()->json($confirmations);
    }

    /**
     * Wyślij potwierdzenie płatności (użytkownik)
     */
    public function uploadConfirmation(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:99999',
            'description' => 'nullable|string|max:500',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // max 5MB
        ]);
        
        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('payment_confirmations/' . Auth::id(), 'public');
        }
        
        $confirmation = PaymentConfirmation::create([
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'status' => 'pending',
        ]);
        // Email notification to admins
        try {
            $sender = Auth::user();
            $senderName = trim(($sender->first_name ?? '') . ' ' . ($sender->last_name ?? '')) ?: $sender->email;
            $admins = User::where('role', 'msc_admin')->where('is_active', true)->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new PaymentConfirmationMail(
                    $senderName,
                    $sender->email,
                    $validated['amount'],
                    $validated['description'] ?? null,
                    url('/payments')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (uploadConfirmation): ' . $e->getMessage());
        }        
        return response()->json([
            'success' => true,
            'id' => $confirmation->id,
            'message' => 'Potwierdzenie zostało wysłane i oczekuje na weryfikację.',
        ], 201);
    }

    /**
     * Zatwierdź potwierdzenie (admin)
     */
    public function approveConfirmation(Request $request, $id)
    {
        // Tylko admin/moderator może zatwierdzać płatności
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $confirmation = PaymentConfirmation::findOrFail($id);
        
        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);
        
        $confirmation->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_note' => $validated['admin_note'] ?? null,
        ]);
        // Email notification to user
        try {
            $user = User::find($confirmation->user_id);
            if ($user && $user->email) {
                Mail::to($user->email)->send(new PaymentStatusMail(
                    'approved',
                    $confirmation->amount,
                    $validated['admin_note'] ?? null,
                    url('/payments')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (approveConfirmation): ' . $e->getMessage());
        }        
        return response()->json([
            'success' => true,
            'message' => 'Płatność została zatwierdzona.',
        ]);
    }

    /**
     * Odrzuć potwierdzenie (admin)
     */
    public function rejectConfirmation(Request $request, $id)
    {
        // Tylko admin/moderator może odrzucać płatności
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $confirmation = PaymentConfirmation::findOrFail($id);
        
        $validated = $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);
        
        $confirmation->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_note' => $validated['admin_note'],
        ]);
        // Email notification to user
        try {
            $user = User::find($confirmation->user_id);
            if ($user && $user->email) {
                Mail::to($user->email)->send(new PaymentStatusMail(
                    'rejected',
                    $confirmation->amount,
                    $validated['admin_note'],
                    url('/payments')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (rejectConfirmation): ' . $e->getMessage());
        }        
        return response()->json([
            'success' => true,
            'message' => 'Płatność została odrzucona.',
        ]);
    }

    /**
     * Pobierz saldo użytkownika
     */
    public function getBalance()
    {
        // Placeholder - w przyszłości obliczenie z zatwierdzonych płatności
        $approvedTotal = PaymentConfirmation::where('user_id', Auth::id())
            ->approved()
            ->sum('amount');
        
        return response()->json([
            'balance' => (float) $approvedTotal,
            'currency' => 'PLN',
        ]);
    }

    /**
     * Pobierz historię płatności użytkownika
     */
    public function getHistory(Request $request)
    {
        $limit = $request->query('limit', 50);
        
        $history = PaymentConfirmation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'amount' => $c->amount,
                    'description' => $c->description,
                    'status' => $c->status,
                    'admin_note' => $c->admin_note,
                    'created_at' => $c->created_at->format('Y-m-d H:i'),
                    'reviewed_at' => $c->reviewed_at?->format('Y-m-d H:i'),
                ];
            });
        
        return response()->json($history);
    }

    /**
     * Pobierz całą historię płatności (tylko dla admina)
     */
    public function getAllHistory(Request $request)
    {
        $user = Auth::user();
        
        // Tylko admin/moderator
        if ($user->role !== 'msc_admin' && $user->role !== 'msc_moderator') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $limit = $request->query('limit', 200);
        
        $history = PaymentConfirmation::with(['user:id,first_name,last_name,email', 'reviewer:id,first_name,last_name,email'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'user_id' => $c->user_id,
                    'user_name' => $c->user ? trim($c->user->first_name . ' ' . $c->user->last_name) : 'Nieznany',
                    'user_email' => $c->user->email ?? '',
                    'amount' => $c->amount,
                    'description' => $c->description,
                    'file_path' => $c->file_path,
                    'status' => $c->status,
                    'admin_note' => $c->admin_note,
                    'reviewed_by_name' => $c->reviewer ? trim($c->reviewer->first_name . ' ' . $c->reviewer->last_name) : null,
                    'created_at' => $c->created_at->format('Y-m-d H:i'),
                    'reviewed_at' => $c->reviewed_at?->format('Y-m-d H:i'),
                ];
            });
        
        return response()->json($history);
    }

    /**
     * Doładuj konto - redirect do upload
     */
    public function topUp(Request $request)
    {
        // Legacy endpoint - teraz używamy uploadConfirmation
        return $this->uploadConfirmation($request);
    }

    // ====================================================
    // GENERATED PAYMENTS (admin → per user)
    // ====================================================

    /**
     * Wygeneruj płatność dla użytkownika (admin)
     */
    public function generate(Request $request)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:99999',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
            'period_label' => 'nullable|string|max:100',
        ]);

        $payment = Payment::create([
            'user_id' => $validated['user_id'],
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'date' => now(),
            'status' => 'pending',
            'due_date' => $validated['due_date'] ?? null,
            'period_label' => $validated['period_label'] ?? null,
            'generated_by' => Auth::id(),
        ]);
        // Email notification to user
        try {
            $targetUser = User::find($validated['user_id']);
            if ($targetUser && $targetUser->email) {
                Mail::to($targetUser->email)->send(new NewPaymentMail(
                    trim(($targetUser->first_name ?? '') . ' ' . ($targetUser->last_name ?? '')),
                    $validated['amount'],
                    $validated['due_date'] ?? null,
                    $validated['period_label'] ?? null,
                    $validated['description'] ?? null,
                    url('/payments')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (generate payment): ' . $e->getMessage());
        }
        return response()->json([
            'success' => true,
            'id' => $payment->id,
            'message' => 'Płatność wygenerowana.',
        ], 201);
    }

    /**
     * Wygeneruj płatności hurtowo dla wielu użytkowników (admin)
     */
    public function generateBulk(Request $request)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $validated = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:99999',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
            'period_label' => 'nullable|string|max:100',
        ]);

        $created = 0;
        foreach ($validated['user_ids'] as $uid) {
            Payment::create([
                'user_id' => $uid,
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? null,
                'date' => now(),
                'status' => 'pending',
                'due_date' => $validated['due_date'] ?? null,
                'period_label' => $validated['period_label'] ?? null,
                'generated_by' => Auth::id(),
            ]);
            $created++;
        }
        // Email notifications to all users
        $users = User::whereIn('id', $validated['user_ids'])->get();
        foreach ($users as $targetUser) {
            try {
                if ($targetUser->email) {
                    Mail::to($targetUser->email)->send(new NewPaymentMail(
                        trim(($targetUser->first_name ?? '') . ' ' . ($targetUser->last_name ?? '')),
                        $validated['amount'],
                        $validated['due_date'] ?? null,
                        $validated['period_label'] ?? null,
                        $validated['description'] ?? null,
                        url('/payments')
                    ));
                }
            } catch (\Throwable $e) {
                \Log::error('Email notification failed (generateBulk to ' . $targetUser->email . '): ' . $e->getMessage());
            }
        }
        return response()->json([
            'success' => true,
            'count' => $created,
            'message' => "Wygenerowano {$created} płatności.",
        ], 201);
    }

    /**
     * Pobierz wygenerowane płatności (admin: wszystkie, user: swoje)
     */
    public function getGenerated(Request $request)
    {
        $user = Auth::user();
        $query = Payment::with(['user:id,first_name,last_name,email', 'generator:id,first_name,last_name']);

        if ($user->role !== 'msc_admin' && $user->role !== 'msc_moderator') {
            $query->where('user_id', $user->id);
        }

        $status = $request->query('status');
        if ($status && in_array($status, ['pending', 'paid', 'overdue'])) {
            $query->where('status', $status);
        }

        $payments = $query->orderBy('created_at', 'desc')
            ->limit(300)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'user_id' => $p->user_id,
                    'user_name' => $p->user ? trim($p->user->first_name . ' ' . $p->user->last_name) : 'Nieznany',
                    'user_email' => $p->user->email ?? '',
                    'amount' => $p->amount,
                    'description' => $p->description,
                    'status' => $p->status,
                    'due_date' => $p->due_date?->format('Y-m-d'),
                    'period_label' => $p->period_label,
                    'paid_at' => $p->paid_at?->format('Y-m-d H:i'),
                    'generated_by_name' => $p->generator ? trim($p->generator->first_name . ' ' . $p->generator->last_name) : null,
                    'created_at' => $p->created_at->format('Y-m-d H:i'),
                ];
            });

        return response()->json($payments);
    }

    /**
     * Oznacz płatność jako opłaconą (admin)
     */
    public function markPaid(Request $request, $id)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $payment = Payment::findOrFail($id);
        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Oznaczono jako opłacone.']);
    }

    /**
     * Usuń wygenerowaną płatność (admin)
     */
    public function deleteGenerated($id)
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $payment = Payment::findOrFail($id);
        $payment->delete();

        return response()->json(['success' => true, 'message' => 'Płatność usunięta.']);
    }

    /**
     * Pobierz listę użytkowników z grupami i dziećmi (do generowania płatności)
     */
    public function getUsersWithGroups()
    {
        if (!auth()->user()->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $users = User::where('is_active', true)
            ->where('role', '!=', 'msc_admin')
            ->with(['groups' => function ($q) {
                $q->select('groups.id', 'groups.name');
            }, 'children' => function ($q) {
                $q->where('is_active', true)->select('id', 'parent_id', 'first_name', 'last_name', 'birth_date');
            }])
            ->select('id', 'first_name', 'last_name', 'email')
            ->orderBy('last_name')
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => trim($u->first_name . ' ' . $u->last_name),
                    'email' => $u->email,
                    'groups' => $u->groups->map(fn($g) => ['id' => $g->id, 'name' => $g->name]),
                    'children' => $u->children->map(fn($c) => [
                        'id' => $c->id,
                        'name' => trim($c->first_name . ' ' . $c->last_name),
                    ]),
                ];
            });

        $groups = Group::select('id', 'name')->orderBy('name')->get();

        return response()->json([
            'users' => $users,
            'groups' => $groups,
        ]);
    }
}
