<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\TransitionContentRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Post;
use App\Models\Tag;
use App\Services\AuditLogger;
use App\Services\PublishingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        private readonly PublishingService $publishingService,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $user = $request->user();
        $query = Post::query()->with(['category', 'author', 'editor'])->latest();

        if ($user->hasRole(UserRole::Writer) && ! $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor)) {
            $query->where('author_id', $user->getKey());
        }

        if ($request->filled('status') && ContentStatus::tryFrom($request->string('status')->toString())) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.posts.index', [
            'posts' => $query->paginate(20)->withQueryString(),
            'statuses' => ContentStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'types' => PostType::cases(),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = $this->publishingService->createPost($request->validated(), $request->user());

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Draf tulisan berhasil dibuat.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('view', $post);

        $post->load(['tags', 'revisions.user', 'featuredMedia']);

        return view('admin.posts.edit', [
            'post' => $post,
            'types' => PostType::cases(),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
            'statuses' => ContentStatus::cases(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->publishingService->updatePost($post, $request->validated(), $request->user());

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Tulisan berhasil diperbarui.');
    }

    public function transition(TransitionContentRequest $request, Post $post): RedirectResponse
    {
        $targetStatus = ContentStatus::from($request->validated('status'));
        $publishedAt = $request->filled('published_at')
            ? Carbon::parse($request->validated('published_at'))
            : null;

        $this->publishingService->transition(
            $post,
            $targetStatus,
            $request->user(),
            $publishedAt,
            $request->validated('note')
        );

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', "Status tulisan diubah menjadi {$targetStatus->label()}.");
    }

    public function preview(Post $post): View
    {
        $this->authorize('view', $post);

        $post->load(['category', 'tags', 'author', 'featuredMedia']);

        return view('public.posts.show', [
            'post' => $post,
            'isPreview' => true,
        ]);
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->delete();
        $this->auditLogger->log('post.deleted', $request->user(), $post, ['slug' => $post->slug]);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Tulisan berhasil dihapus.');
    }
}
