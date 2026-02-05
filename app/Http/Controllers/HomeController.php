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
        // Get all class types (activity types like "Akrobatyka", "Balet")
        $classTypes = ClassType::all();
        
        return view('landing', compact('classTypes'));
    }
}
