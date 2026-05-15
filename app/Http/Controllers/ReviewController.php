<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = \App\Models\Review::with('user')->latest()->paginate(12);
        $allReviews = \App\Models\Review::with('user')->latest()->get();
        return view('reviews.index', compact('reviews', 'allReviews'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'company' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
        ]);

        $colors = ['bg-blue-600', 'bg-lime-500', 'bg-slate-800', 'bg-blue-500', 'bg-lime-600'];
        $validated['color'] = $colors[array_rand($colors)];
        
        $request->user()->reviews()->create($validated);

        return back()->with('success', 'Thank you for your review!');
    }
}
