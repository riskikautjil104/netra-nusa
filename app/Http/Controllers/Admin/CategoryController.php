<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Category::class);

        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('posts')->orderBy('name')->paginate(25),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $name = $request->validated('name');
        $slug = Str::slug($name) ?: 'kategori';

        Category::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'description' => $request->validated('description'),
            ]
        );

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori berhasil dihapus.');
    }
}
