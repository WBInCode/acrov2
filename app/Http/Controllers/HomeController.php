<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassType;

class HomeController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index()
    {
        // Get class types for the "Offer" section
        $classTypes = ClassType::all();
        
        return view('landing', compact('classTypes'));
    }
}
