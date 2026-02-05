<?php

namespace App\Http\Controllers;

use App\Models\LegalPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LegalController extends Controller
{
    /**
     * Wyświetl stronę regulaminu (publiczna)
     */
    public function terms()
    {
        $page = LegalPage::getBySlug('terms');
        
        if ($page) {
            return view('legal.dynamic', [
                'title' => $page->title,
                'content' => $page->content,
                'pageType' => 'terms',
            ]);
        }
        
        // Fallback do statycznej strony
        return view('legal.terms');
    }

    /**
     * Wyświetl politykę prywatności (publiczna)
     */
    public function privacy()
    {
        $page = LegalPage::getBySlug('privacy');
        
        if ($page) {
            return view('legal.dynamic', [
                'title' => $page->title,
                'content' => $page->content,
                'pageType' => 'privacy',
            ]);
        }
        
        // Fallback do statycznej strony
        return view('legal.privacy');
    }

    /**
     * Panel edycji dla admina
     */
    public function editIndex()
    {
        $terms = LegalPage::getBySlug('terms');
        $privacy = LegalPage::getBySlug('privacy');
        
        return view('legal-edit', [
            'terms' => $terms,
            'privacy' => $privacy,
        ]);
    }

    /**
     * API: Pobierz zawartość strony
     */
    public function getPage(string $slug)
    {
        $page = LegalPage::getBySlug($slug);
        
        if (!$page) {
            // Zwróć szablon z pełną treścią
            $defaults = $this->getDefaultTemplates();
            
            return response()->json([
                'slug' => $slug,
                'title' => $defaults[$slug]['title'] ?? 'Strona prawna',
                'content' => $defaults[$slug]['content'] ?? '',
                'is_default' => true,
            ]);
        }
        
        return response()->json([
            'id' => $page->id,
            'slug' => $page->slug,
            'title' => $page->title,
            'content' => $page->content,
            'updated_at' => $page->updated_at->format('Y-m-d H:i'),
            'is_default' => false,
        ]);
    }

    /**
     * Pobierz domyślne szablony z pełną treścią
     */
    private function getDefaultTemplates()
    {
        return [
            'terms' => [
                'title' => 'Regulamin Serwisu',
                'content' => $this->getTermsTemplate(),
            ],
            'privacy' => [
                'title' => 'Polityka Prywatności',
                'content' => $this->getPrivacyTemplate(),
            ],
        ];
    }

    /**
     * Szablon regulaminu
     */
    private function getTermsTemplate()
    {
        return view('legal.terms-content')->render();
    }

    /**
     * Szablon polityki prywatności
     */
    private function getPrivacyTemplate()
    {
        return view('legal.privacy-content')->render();
    }

    /**
     * API: Zapisz stronę
     */
    public function savePage(Request $request, string $slug)
    {
        // Tylko admin może edytować strony prawne
        if (!auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Brak uprawnień.'], 403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
        ]);
        
        $page = LegalPage::updateOrCreate(
            ['slug' => $slug],
            [
                'title' => $validated['title'],
                'content' => $validated['content'],
                'updated_by' => Auth::id(),
            ]
        );
        
        return response()->json([
            'success' => true,
            'id' => $page->id,
            'updated_at' => $page->updated_at->format('Y-m-d H:i'),
        ]);
    }
}
