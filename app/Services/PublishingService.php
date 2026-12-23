<?php

namespace App\Services;

use App\Enums\ContentStatus;
use App\Enums\PostType;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Revision;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublishingService
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_TRANSITIONS = [
        ContentStatus::Draft->value => [
            ContentStatus::InReview->value,
            ContentStatus::Approved->value,
            ContentStatus::Scheduled->value,
            ContentStatus::Published->value,
        ],
        ContentStatus::InReview->value => [
            ContentStatus::Revision->value,
            ContentStatus::Approved->value,
            ContentStatus::Scheduled->value,
            ContentStatus::Published->value,
        ],
        ContentStatus::Revision->value => [
            ContentStatus::InReview->value,
            ContentStatus::Approved->value,
            ContentStatus::Scheduled->value,
            ContentStatus::Published->value,
        ],
        ContentStatus::Approved->value => [
            ContentStatus::Revision->value,
            ContentStatus::Scheduled->value,
            ContentStatus::Published->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::Scheduled->value => [
            ContentStatus::Revision->value,
            ContentStatus::Published->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::Published->value => [
            ContentStatus::Revision->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::Archived->value => [
            ContentStatus::Draft->value,
            ContentStatus::Published->value,
        ],
    ];

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPost(array $data, User $author): Post
    {
        return DB::transaction(function () use ($data, $author): Post {
            $slug = $this->resolveUniqueSlug(Post::class, $data['slug'] ?? $data['title']);

            $post = new Post([
                'type' => PostType::from($data['type'] ?? PostType::News->value),
                'title' => $data['title'],
                'slug' => $slug,
                'excerpt' => $data['excerpt'] ?? null,
                'body' => $this->sanitizer->sanitize($data['body']),
                'category_id' => $data['category_id'] ?? null,
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
            ]);

            $post->status = ContentStatus::Draft;
            $post->author_id = $author->getKey();
            $post->save();

            if (! empty($data['tag_ids']) && is_array($data['tag_ids'])) {
                $post->tags()->sync($data['tag_ids']);
            }

            $this->recordRevision($post, $author, 'Draf awal dibuat');
            $this->auditLogger->log('post.created', $author, $post, ['slug' => $post->slug]);

            return $post;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePost(Post $post, array $data, User $actor): Post
    {
        return DB::transaction(function () use ($post, $data, $actor): Post {
            $oldSlug = $post->slug;
            $newSlug = $this->resolveUniqueSlug(Post::class, $data['slug'] ?? $data['title'], $post->getKey());

            $post->fill([
                'type' => PostType::from($data['type'] ?? $post->type->value),
                'title' => $data['title'],
                'slug' => $newSlug,
                'excerpt' => $data['excerpt'] ?? null,
                'body' => $this->sanitizer->sanitize($data['body']),
                'category_id' => $data['category_id'] ?? null,
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
            ]);
            $post->save();

            if (array_key_exists('tag_ids', $data)) {
                $post->tags()->sync($data['tag_ids'] ?? []);
            }

            if ($oldSlug !== $newSlug) {
                $this->recordSlugRedirect('/berita', $oldSlug, $newSlug);
            }

            $this->recordRevision($post, $actor, 'Konten diperbarui');
            $this->auditLogger->log('post.updated', $actor, $post, ['slug' => $post->slug]);

            return $post;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPage(array $data, User $author): Page
    {
        return DB::transaction(function () use ($data, $author): Page {
            $slug = $this->resolveUniqueSlug(Page::class, $data['slug'] ?? $data['title']);

            $page = new Page([
                'title' => $data['title'],
                'slug' => $slug,
                'body' => $this->sanitizer->sanitize($data['body']),
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
            ]);

            $page->status = ContentStatus::Draft;
            $page->author_id = $author->getKey();
            $page->save();

            $this->recordRevision($page, $author, 'Draf halaman dibuat');
            $this->auditLogger->log('page.created', $author, $page, ['slug' => $page->slug]);

            return $page;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePage(Page $page, array $data, User $actor): Page
    {
        return DB::transaction(function () use ($page, $data, $actor): Page {
            $oldSlug = $page->slug;
            $newSlug = $this->resolveUniqueSlug(Page::class, $data['slug'] ?? $data['title'], $page->getKey());

            $page->fill([
                'title' => $data['title'],
                'slug' => $newSlug,
                'body' => $this->sanitizer->sanitize($data['body']),
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
            ]);
            $page->save();

            if ($oldSlug !== $newSlug) {
                $this->recordSlugRedirect('/halaman', $oldSlug, $newSlug);
            }

            $this->recordRevision($page, $actor, 'Halaman diperbarui');
            $this->auditLogger->log('page.updated', $actor, $page, ['slug' => $page->slug]);

            return $page;
        });
    }

    public function transition(
        Post|Page $content,
        ContentStatus $targetStatus,
        User $actor,
        ?CarbonInterface $publishedAt = null,
        ?string $note = null,
    ): Post|Page {
        $ability = $targetStatus === ContentStatus::InReview ? 'submitForReview' : 'publish';
        Gate::forUser($actor)->authorize($ability, $content);

        $currentStatus = $content->status;
        $allowedTargets = self::ALLOWED_TRANSITIONS[$currentStatus->value] ?? [];

        if (! in_array($targetStatus->value, $allowedTargets, true)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status dari {$currentStatus->label()} ke {$targetStatus->label()} tidak diizinkan.",
            ]);
        }

        if ($targetStatus === ContentStatus::Scheduled && ($publishedAt === null || $publishedAt->isPast())) {
            throw ValidationException::withMessages([
                'published_at' => 'Jadwal terbit harus diisi dengan waktu di masa depan.',
            ]);
        }

        return DB::transaction(function () use ($content, $currentStatus, $targetStatus, $actor, $publishedAt, $note): Post|Page {
            $content->status = $targetStatus;

            if ($targetStatus !== ContentStatus::InReview) {
                $content->editor_id = $actor->getKey();
            }

            if ($note !== null && $note !== '') {
                $content->review_note = $note;
            }

            if ($targetStatus === ContentStatus::Published) {
                $content->published_at = $publishedAt ?? $content->published_at ?? now();
            } elseif ($targetStatus === ContentStatus::Scheduled) {
                $content->published_at = $publishedAt;
            }

            $content->save();

            $this->recordRevision($content, $actor, $note ?? "Status diubah ke {$targetStatus->label()}");

            $this->auditLogger->log('content.transitioned', $actor, $content, [
                'from' => $currentStatus->value,
                'to' => $targetStatus->value,
                'published_at' => $content->published_at?->toIso8601String(),
            ]);

            return $content;
        });
    }

    private function recordRevision(Post|Page $content, User $actor, ?string $note = null): void
    {
        Revision::query()->create([
            'revisionable_type' => $content->getMorphClass(),
            'revisionable_id' => $content->getKey(),
            'user_id' => $actor->getKey(),
            'title' => $content->title,
            'slug' => $content->slug,
            'excerpt' => $content instanceof Post ? $content->excerpt : null,
            'body' => $content->body,
            'status' => $content->status,
            'note' => $note,
            'created_at' => now(),
        ]);
    }

    private function recordSlugRedirect(string $prefix, string $oldSlug, string $newSlug): void
    {
        $fromPath = "{$prefix}/{$oldSlug}";
        $toPath = "{$prefix}/{$newSlug}";

        Redirect::query()->where('to_path', $fromPath)->update(['to_path' => $toPath]);

        Redirect::query()->updateOrCreate(
            ['from_path' => $fromPath],
            ['to_path' => $toPath, 'status_code' => 301]
        );
    }

    /**
     * @param  class-string<Post|Page>  $modelClass
     */
    private function resolveUniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'konten';
        }

        $slug = $base;
        $counter = 2;

        while ($modelClass::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
