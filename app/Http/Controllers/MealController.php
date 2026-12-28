<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealController extends Controller
{
    /**
     * Display all meals with their related categories.
     */
    public function index(): View
    {
        $meals = Meal::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();

        return view('meals.index', compact('meals', 'categories'));
    }

    /**
     * Store a newly created meal.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        Meal::create($validated);

        return redirect()
            ->route('meals.index')
            ->with('success', 'Meal added successfully.');
    }

    /**
     * Remove the specified meal.
     */
    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()
            ->route('meals.index')
            ->with('success', 'Meal deleted successfully.');
    }
}
