<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // get create
    public function getCreate()
    {
        return view('admin.category.create');
    }

    // post create
    public function postCreate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.list')
            ->with('success', 'Category created successfully!');
    }

    // get List
    public function getList(Request $request)
    {
        $query = Category::query();

        // Search by name or ID
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category_id', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('updated_at', 'desc')
                            ->paginate(5)
                            ->appends($request->all());

        return view('admin.category.list', compact('categories'));
    }

    // get delete
    public function getDelete($id)
    {
        $category = Category::where('category_id', $id)->delete();

        return redirect()->route('categories.list')->with('success', 'Category deleted successfully!');
    }

    // get edit
    public function getEdit($id)
    {
        $category = Category::where('category_id', $id)->firstOrFail();
        return view('admin.category.edit', compact('category'));
    }

    // post edit
    public function postEdit(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id . ',category_id',
        ]);

        $category = Category::where('category_id', $id)->update($validated);

        return redirect()
            ->route('categories.list')
            ->with('success', 'Category updated successfully!');
    }
}
