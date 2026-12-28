<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Faq;
use App\Services\AuditLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Faq::class);

        return view('admin.faqs.index', [
            'faqs' => Faq::query()->orderBy('sort_order')->orderBy('id')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Faq::class);

        return view('admin.faqs.create');
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $faq = Faq::query()->create([
            'question' => $data['question'],
            'answer' => $this->sanitizer->sanitize($data['answer']),
            'category' => $data['category'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->auditLogger->log('faq.created', $request->user(), $faq, [
            'is_published' => $faq->is_published,
        ]);

        return redirect()
            ->route('admin.faqs.edit', $faq)
            ->with('status', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        $this->authorize('update', $faq);

        return view('admin.faqs.edit', [
            'faq' => $faq,
        ]);
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $data = $request->validated();

        $faq->update([
            'question' => $data['question'],
            'answer' => $this->sanitizer->sanitize($data['answer']),
            'category' => $data['category'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->auditLogger->log('faq.updated', $request->user(), $faq, [
            'is_published' => $faq->is_published,
        ]);

        return redirect()
            ->route('admin.faqs.edit', $faq)
            ->with('status', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, Faq $faq): RedirectResponse
    {
        $this->authorize('delete', $faq);

        $faq->delete();
        $this->auditLogger->log('faq.deleted', $request->user(), $faq);

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'FAQ berhasil dihapus.');
    }
}
