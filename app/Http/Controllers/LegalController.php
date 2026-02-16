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
    /**
     * Wyświetl stronę regulaminu (publiczna)
     */
    public function terms()
    {
        return view('legal.terms');
    }

    /**
     * Wyświetl politykę prywatności (publiczna)
     */
    public function privacy()
    {
        return view('legal.privacy');
    }

    /**
     * API: Pobierz zawartość strony (dla kompatybilności, jeśli coś tego używa)
     */
    public function getPage(string $slug)
    {
        $defaults = $this->getDefaultTemplates();
        
        return response()->json([
            'slug' => $slug,
            'title' => $defaults[$slug]['title'] ?? 'Strona prawna',
            'content' => $defaults[$slug]['content'] ?? '',
            'is_default' => true,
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

    private function getTermsTemplate()
    {
        return view('legal.terms-content')->render();
    }

    private function getPrivacyTemplate()
    {
        return view('legal.privacy-content')->render();
    }
}
