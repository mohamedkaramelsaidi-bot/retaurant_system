<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public restaurant menu with all meals and their categories.
     */
    public function index(): View
    {
        $meals = Meal::with('category')->latest()->get();

        return view('home', compact('meals'));
    }
}
