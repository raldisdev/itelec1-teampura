<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ulam;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search'   => 'nullable|string|max:50',
            'category' => 'nullable|integer|exists:categories,id',
        ]);

        $ulams = Ulam::with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('menu', compact('ulams', 'categories'));
    }
}
