<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
}
