<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()
            ->visible()
            ->with(['category', 'author', 'featuredMedia'])
            ->latest('published_at');

        if ($request->filled('kategori')) {
            $categorySlug = $request->string('kategori')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($request->filled('tag')) {
            $tagSlug = $request->string('tag')->toString();
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        return view('public.posts.index', [
            'posts' => $query->paginate(12)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $post = Post::query()
            ->visible()
            ->with(['category', 'tags', 'author', 'featuredMedia'])
            ->where('slug', $slug)
            ->first();

        if (! $post) {
            $redirect = Redirect::query()->where('from_path', "/berita/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        $sessionKey = "viewed_post_{$post->getKey()}";
        if (! session()->has($sessionKey)) {
            $post->increment('views_count');
            session()->put($sessionKey, true);
        }

        return view('public.posts.show', [
            'post' => $post,
            'isPreview' => false,
        ]);
    }
}
