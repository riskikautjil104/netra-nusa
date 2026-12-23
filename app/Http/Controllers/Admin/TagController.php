<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Tag::class);

        return view('admin.tags.index', [
            'tags' => Tag::query()->withCount('posts')->orderBy('name')->paginate(30),
        ]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $name = $request->validated('name');
        $slug = Str::slug($name) ?: 'tag';

        Tag::query()->firstOrCreate(
            ['slug' => $slug],
            ['name' => $name]
        );

        return redirect()
            ->route('admin.tags.index')
            ->with('status', 'Tag berhasil ditambahkan.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);

        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('status', 'Tag berhasil dihapus.');
    }
}
