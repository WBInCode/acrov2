<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentSubmission;
use App\Models\User;
use App\Mail\NewDocumentMail;
use App\Mail\DocumentReviewedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class DocumentsController extends Controller
{
    /**
     * Page view.
     */
    public function index()
    {
        return view('documents');
    }

    /**
     * List documents (with user's submission status).
     */
    public function list(Request $request)
    {
        $user = Auth::user();
        $query = Document::active()->orderBy('sort_order')->orderBy('title');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $documents = $query->get()->map(function ($doc) use ($user) {
            $submission = $doc->submissions()->where('user_id', $user->id)->first();
            return [
                'id'          => $doc->id,
                'title'       => $doc->title,
                'description' => $doc->description,
                'category'    => $doc->category,
                'file_path'   => $doc->file_path,
                'has_template' => !empty($doc->file_path),
                'submission'  => $submission ? [
                    'id'         => $submission->id,
                    'status'     => $submission->status,
                    'file_path'  => $submission->file_path,
                    'note'       => $submission->note,
                    'created_at' => $submission->created_at->format('Y-m-d H:i'),
                ] : null,
            ];
        });

        return response()->json($documents);
    }

    /**
     * Download document template.
     */
    public function download($id)
    {
        $doc = Document::findOrFail($id);

        if (!$doc->file_path || !Storage::disk('local')->exists($doc->file_path)) {
            return response()->json(['message' => 'Plik nie istnieje.'], 404);
        }

        return Storage::disk('local')->download($doc->file_path, $doc->title . '.' . pathinfo($doc->file_path, PATHINFO_EXTENSION));
    }

    /**
     * Submit a signed/filled document (user uploads).
     */
    public function submit(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png',
        ]);

        $doc = Document::findOrFail($id);
        $user = Auth::user();

        $path = $request->file('file')->store('document_submissions/' . $user->id, 'local');

        $submission = DocumentSubmission::updateOrCreate(
            ['document_id' => $doc->id, 'user_id' => $user->id],
            ['file_path' => $path, 'status' => 'submitted', 'reviewed_by' => null, 'reviewed_at' => null, 'note' => null]
        );

        return response()->json([
            'success' => true,
            'message' => 'Dokument przesłany pomyślnie.',
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'created_at' => $submission->created_at->format('Y-m-d H:i'),
            ],
        ]);
    }

    /**
     * Withdraw (cancel) a submitted document.
     */
    public function withdraw($id)
    {
        $user = Auth::user();
        $doc = Document::findOrFail($id);
        $submission = DocumentSubmission::where('document_id', $doc->id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['submitted', 'pending'])
            ->first();

        if (!$submission) {
            return response()->json(['message' => 'Nie znaleziono zgłoszenia do wycofania.'], 404);
        }

        if ($submission->file_path) {
            Storage::disk('local')->delete($submission->file_path);
        }

        $submission->delete();

        return response()->json(['success' => true, 'message' => 'Deklaracja wycofana.']);
    }

    // ========== ADMIN ==========

    /**
     * Admin: list all documents (including inactive).
     */
    public function adminList(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $docs = Document::orderBy('sort_order')->orderBy('title')->get()->map(function ($doc) {
            return [
                'id'          => $doc->id,
                'title'       => $doc->title,
                'description' => $doc->description,
                'category'    => $doc->category,
                'file_path'   => $doc->file_path,
                'is_active'   => $doc->is_active,
                'sort_order'  => $doc->sort_order,
                'submissions_count' => $doc->submissions()->count(),
                'pending_count'     => $doc->submissions()->where('status', 'submitted')->count(),
            ];
        });

        return response()->json($docs);
    }

    /**
     * Admin: create document.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:declaration,form,info',
            'file'        => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);

        $data = $request->only(['title', 'description', 'category']);
        $data['created_by'] = $user->id;

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('document_templates', 'local');
        }

        $doc = Document::create($data);

        // Email notification to all active users
        try {
            $activeUsers = User::where('is_active', true)->where('id', '!=', $user->id)->get();
            foreach ($activeUsers as $activeUser) {
                try {
                    Mail::to($activeUser->email)->send(new NewDocumentMail(
                        $request->title,
                        url('/documents')
                    ));
                } catch (\Throwable $e) {
                    \Log::error('Email notification failed (new document to ' . $activeUser->email . '): ' . $e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (new document): ' . $e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Dokument utworzony.', 'id' => $doc->id]);
    }

    /**
     * Admin: update document.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $doc = Document::findOrFail($id);

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'sometimes|in:declaration,form,info',
            'is_active'   => 'sometimes|boolean',
            'file'        => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);

        $doc->fill($request->only(['title', 'description', 'category', 'is_active']));

        if ($request->hasFile('file')) {
            if ($doc->file_path) {
                Storage::disk('local')->delete($doc->file_path);
            }
            $doc->file_path = $request->file('file')->store('document_templates', 'local');
        }

        $doc->save();

        return response()->json(['success' => true, 'message' => 'Dokument zaktualizowany.']);
    }

    /**
     * Admin: delete document.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $doc = Document::findOrFail($id);

        if ($doc->file_path) {
            Storage::disk('local')->delete($doc->file_path);
        }

        $doc->delete();

        return response()->json(['success' => true, 'message' => 'Dokument usunięty.']);
    }

    /**
     * Admin: list submissions for a document.
     */
    public function submissions($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isModerator()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $submissions = DocumentSubmission::where('document_id', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($s) {
                return [
                    'id'          => $s->id,
                    'user_id'     => $s->user_id,
                    'user_name'   => $s->user->full_name ?? $s->user->email,
                    'user_email'  => $s->user->email,
                    'status'      => $s->status,
                    'file_path'   => $s->file_path,
                    'note'        => $s->note,
                    'created_at'  => $s->created_at->format('Y-m-d H:i'),
                    'reviewed_at' => $s->reviewed_at?->format('Y-m-d H:i'),
                ];
            });

        return response()->json($submissions);
    }

    /**
     * Admin: approve/reject a submission.
     */
    public function reviewSubmission(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'note'   => 'nullable|string',
        ]);

        $sub = DocumentSubmission::findOrFail($id);
        $sub->update([
            'status'      => $request->status,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'note'        => $request->note,
        ]);

        // Email notification to document submitter
        try {
            $submitter = User::find($sub->user_id);
            $document = Document::find($sub->document_id);
            if ($submitter && $submitter->email) {
                Mail::to($submitter->email)->send(new DocumentReviewedMail(
                    $document->title ?? 'Dokument',
                    $request->status,
                    $request->note,
                    url('/documents')
                ));
            }
        } catch (\Throwable $e) {
            \Log::error('Email notification failed (document reviewed): ' . $e->getMessage());
        }

        return response()->json(['success' => true, 'message' => $request->status === 'approved' ? 'Zaakceptowano.' : 'Odrzucono.']);
    }

    /**
     * Admin: download a submission file.
     */
    public function downloadSubmission($id)
    {
        $user = Auth::user();
        $sub = DocumentSubmission::with('document', 'user')->findOrFail($id);

        if (!$user->isAdmin() && $sub->user_id !== $user->id) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }

        if (!$sub->file_path || !Storage::disk('local')->exists($sub->file_path)) {
            return response()->json(['message' => 'Plik nie istnieje.'], 404);
        }

        $name = $sub->document->title . '_' . ($sub->user->last_name ?? $sub->user_id);
        return Storage::disk('local')->download($sub->file_path, $name . '.' . pathinfo($sub->file_path, PATHINFO_EXTENSION));
    }
}
