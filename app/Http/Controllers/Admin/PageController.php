<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\TransitionContentRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\AuditLogger;
use App\Services\PublishingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly PublishingService $publishingService,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Page::class);

        return view('admin.pages.index', [
            'pages' => Page::query()->with(['author', 'editor'])->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.create');
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $page = $this->publishingService->createPage($request->validated(), $request->user());

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Draf halaman berhasil dibuat.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('view', $page);

        $page->load(['revisions.user']);

        return view('admin.pages.edit', [
            'page' => $page,
            'statuses' => ContentStatus::cases(),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $this->publishingService->updatePage($page, $request->validated(), $request->user());

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Halaman berhasil diperbarui.');
    }

    public function transition(TransitionContentRequest $request, Page $page): RedirectResponse
    {
        $targetStatus = ContentStatus::from($request->validated('status'));
        $publishedAt = $request->filled('published_at')
            ? Carbon::parse($request->validated('published_at'))
            : null;

        $this->publishingService->transition(
            $page,
            $targetStatus,
            $request->user(),
            $publishedAt,
            $request->validated('note')
        );

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', "Status halaman diubah menjadi {$targetStatus->label()}.");
    }

    public function preview(Page $page): View
    {
        $this->authorize('view', $page);

        return view('public.pages.show', [
            'page' => $page,
            'isPreview' => true,
        ]);
    }

    public function destroy(Request $request, Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        $page->delete();
        $this->auditLogger->log('page.deleted', $request->user(), $page, ['slug' => $page->slug]);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil dihapus.');
    }
}
