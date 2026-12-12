<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    // List + create form + (optional) edit form share one view
    public function index()
    {
        return view('admin.categories.index', ['categories' => $this->list(), 'category' => new Category(['is_active' => true])]);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.index', ['categories' => $this->list(), 'category' => $category]);
    }

    public function store(Request $request)
    {
        Category::create($this->payload($request));

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی اضافه شد.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->payload($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی ذخیره شد.');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete(); // products keep existing (category_id → null)

        return back()->with('success', 'دسته‌بندی حذف شد.');
    }

    private function list()
    {
        return Category::with('parent')->withCount('products')->orderBy('sort')->get();
    }

    private function payload(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'exists:categories,id', $category ? 'not_in:'.$category->id : 'nullable'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ]);
        $data['slug'] = unique_slug(Category::class, $data['name'], $category?->id);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort'] = $data['sort'] ?? 0;
        if ($request->hasFile('image')) {
            if ($category?->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        return $data;
    }
}
