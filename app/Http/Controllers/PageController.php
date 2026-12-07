<?php

namespace App\Http\Controllers;

use App\Models\Ulam;

class PageController extends Controller
{
    public function home()
    {
        $featured = Ulam::with('category')
            ->where('is_available', true)
            ->where('servings_left', '>', 0)
            ->orderByDesc('servings_left')
            ->take(3)
            ->get();

        return view('home', compact('featured'));
    }

    public function about()
    {
        return view('about');
    }
}
