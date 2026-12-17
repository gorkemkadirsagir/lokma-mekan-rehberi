<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $restaurants = Restaurant::query()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            }))
            ->orderByDesc('reviews_avg_rating')
            ->orderBy('name')
            ->get();

        return view('restaurants.index', compact('restaurants', 'search'));
    }

    public function show(Restaurant $restaurant): View
    {
        $restaurant->load(['reviews' => fn ($query) => $query->latest()]);
        $restaurant->loadAvg('reviews', 'rating');

        return view('restaurants.show', compact('restaurant'));
    }

    public function review(Request $request, Restaurant $restaurant): RedirectResponse
    {
        $validated = $request->validate([
            'author' => ['required', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'author.required' => 'Adını yazman gerekiyor.',
            'rating.required' => 'Bir puan seç.',
            'rating.between' => 'Puan 1 ile 5 arasında olmalı.',
            'comment.required' => 'Yorumunu yaz.',
            'comment.min' => 'Yorum en az 5 karakter olmalı.',
        ]);

        $restaurant->reviews()->create($validated);

        return redirect()->route('restaurants.show', $restaurant)->with('success', 'Yorumun eklendi, teşekkürler!');
    }
}
