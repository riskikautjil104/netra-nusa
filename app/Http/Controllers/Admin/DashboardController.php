<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\ProgramStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Infographic;
use App\Models\MediaAsset;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $postsQuery = Post::query();
        if ($user->hasRole(UserRole::Writer) && ! $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor)) {
            $postsQuery->where('author_id', $user->getKey());
        }

        $canViewPosts = $user->can('viewAny', Post::class);
        $canViewMedia = $user->can('viewAny', MediaAsset::class);
        $canViewPrograms = $user->can('viewAny', Program::class);
        $canViewInfographics = $user->can('viewAny', Infographic::class);
        $canViewPublications = $user->can('viewAny', Publication::class);
        $canViewPartners = $user->can('viewAny', Partner::class);
        $canViewContacts = $user->can('viewAny', ContactMessage::class);
        $canViewFaqs = $user->can('viewAny', Faq::class);
        $canViewAuditLogs = $user->can('viewAny', AuditLog::class);

        $mediaQuery = MediaAsset::query();
        if ($user->hasRole(UserRole::Writer) && ! $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor, UserRole::MediaManager)) {
            $mediaQuery->where('uploaded_by', $user->getKey());
        }

        $stats = [
            'posts_total' => $canViewPosts ? (clone $postsQuery)->count() : null,
            'posts_published' => $canViewPosts ? (clone $postsQuery)->where('status', ContentStatus::Published)->count() : null,
            'posts_in_review' => $canViewPosts ? (clone $postsQuery)->where('status', ContentStatus::InReview)->count() : null,
            'posts_views' => $canViewPosts ? (int) (clone $postsQuery)->sum('views_count') : null,
            'media_total' => $canViewMedia ? $mediaQuery->count() : null,
            'programs_total' => $canViewPrograms ? Program::query()->count() : null,
            'programs_ongoing' => $canViewPrograms ? Program::query()->where('status', ProgramStatus::Ongoing)->count() : null,
            'infographics_total' => $canViewInfographics ? Infographic::query()->count() : null,
            'publications_total' => $canViewPublications ? Publication::query()->count() : null,
            'publications_downloads' => $canViewPublications ? (int) Publication::query()->sum('download_count') : null,
            'partners_approved' => $canViewPartners ? Partner::query()->approved()->count() : null,
            'contacts_unhandled' => $canViewContacts ? ContactMessage::query()->whereNull('handled_at')->count() : null,
            'faqs_published' => $canViewFaqs ? Faq::query()->published()->count() : null,
        ];

        $recentPosts = $canViewPosts
            ? (clone $postsQuery)->with(['author', 'category'])->latest()->limit(5)->get()
            : collect();

        $pendingReviewPosts = ($canViewPosts && $user->hasRole(UserRole::Superadmin, UserRole::Editor))
            ? Post::query()->with('author')->where('status', ContentStatus::InReview)->latest()->limit(5)->get()
            : collect();

        $unhandledMessages = $canViewContacts
            ? ContactMessage::query()->whereNull('handled_at')->latest()->limit(5)->get()
            : collect();

        $recentLogs = $canViewAuditLogs
            ? AuditLog::query()->with('user')->latest('created_at')->limit(8)->get()
            : collect();

        return view('admin.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'activeUsersCount' => $user->can('viewAny', User::class)
                ? User::query()->where('is_active', true)->count()
                : null,
            'recentPosts' => $recentPosts,
            'pendingReviewPosts' => $pendingReviewPosts,
            'unhandledMessages' => $unhandledMessages,
            'recentLogs' => $recentLogs,
        ]);
    }
}
