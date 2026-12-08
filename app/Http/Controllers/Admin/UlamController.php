<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ulam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UlamController extends Controller
{
    // LIST: show every ulam with Edit and Delete buttons.
    public function index()
    {
        $ulams = Ulam::with('category')->orderBy('name')->get();

        return view('admin.ulams.index', compact('ulams'));
    }

    // CREATE: show the empty form.
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.ulams.create', compact('categories'));
    }

    // CREATE: validate, then save the new ulam.
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_available'] = $request->boolean('is_available');

        Ulam::create($data);

        return redirect()->route('admin.ulams.index')->with('success', 'Ulam added.');
    }

    // EDIT: show the form filled with the saved values.
    public function edit(Ulam $ulam)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.ulams.edit', compact('ulam', 'categories'));
    }

    // EDIT: validate, then update the ulam.
    public function update(Request $request, Ulam $ulam)
    {
        $data = $request->validate($this->rules($ulam));
        $data['is_available'] = $request->boolean('is_available');

        $ulam->update($data);

        return redirect()->route('admin.ulams.index')->with('success', 'Ulam updated.');
    }

    // DELETE: refuse if the ulam is already part of an order, otherwise delete it.
    public function destroy(Ulam $ulam)
    {
        if ($ulam->orderItems()->exists()) {
            return redirect()->route('admin.ulams.index')->withErrors([
                'delete' => "Cannot delete {$ulam->name}: it is part of existing orders. Mark it unavailable instead.",
            ]);
        }

        $ulam->delete();

        return redirect()->route('admin.ulams.index')->with('success', 'Ulam deleted.');
    }

    // Validation rules shared by store() and update().
    private function rules(?Ulam $ulam = null): array
    {
        return [
            'category_id'   => ['required', 'integer', 'exists:categories,id'],
            'name'          => ['required', 'string', 'max:100', Rule::unique('ulams', 'name')->ignore($ulam?->id)],
            'description'   => ['nullable', 'string', 'max:500'],
            'price'         => ['required', 'numeric', 'min:1', 'max:9999.99'],
            'servings_left' => ['required', 'integer', 'min:0', 'max:500'],
            'is_available'  => ['nullable', 'boolean'],
        ];
    }
}
