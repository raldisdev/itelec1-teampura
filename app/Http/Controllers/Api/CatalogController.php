<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ulam;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // JSON web service: GET /api/catalog  (optional filter: /api/catalog?category=1)
    public function index(Request $request)
    {
        $ulams = Ulam::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', (int) $request->category))
            ->orderBy('name')
            ->get();

        $data = $ulams->map(fn ($ulam) => [
            'id'            => $ulam->id,
            'name'          => $ulam->name,
            'category'      => $ulam->category->name,
            'description'   => $ulam->description,
            'price'         => (float) $ulam->price,
            'servings_left' => $ulam->servings_left,
            'is_available'  => (bool) $ulam->is_available,
        ]);

        return response()->json(['count' => $data->count(), 'data' => $data], 200, [], JSON_PRETTY_PRINT);
    }
}
