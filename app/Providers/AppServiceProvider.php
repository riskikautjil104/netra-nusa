<?php

namespace App\Providers;

use App\Models\AboutSection;
use App\Models\AuditLog;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Infographic;
use App\Models\MediaAsset;
use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Person;
use App\Models\Position;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use App\Policies\AboutSectionPolicy;
use App\Policies\AuditLogPolicy;
use App\Policies\BannerPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ContactMessagePolicy;
use App\Policies\FaqPolicy;
use App\Policies\InfographicPolicy;
use App\Policies\MediaAssetPolicy;
use App\Policies\OrganizationPolicy;
use App\Policies\PagePolicy;
use App\Policies\PartnerPolicy;
use App\Policies\PostPolicy;
use App\Policies\ProgramPolicy;
use App\Policies\PublicationPolicy;
use App\Policies\SettingPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(MediaAsset::class, MediaAssetPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Tag::class, TagPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(OrganizationPeriod::class, OrganizationPolicy::class);
        Gate::policy(OrganizationUnit::class, OrganizationPolicy::class);
        Gate::policy(Position::class, OrganizationPolicy::class);
        Gate::policy(Person::class, OrganizationPolicy::class);
        Gate::policy(OrganizationMembership::class, OrganizationPolicy::class);
        Gate::policy(Program::class, ProgramPolicy::class);
        Gate::policy(Infographic::class, InfographicPolicy::class);
        Gate::policy(Publication::class, PublicationPolicy::class);
        Gate::policy(Partner::class, PartnerPolicy::class);
        Gate::policy(AboutSection::class, AboutSectionPolicy::class);
        Gate::policy(ContactMessage::class, ContactMessagePolicy::class);
        Gate::policy(Faq::class, FaqPolicy::class);
        Gate::policy(Banner::class, BannerPolicy::class);

        Password::defaults(function () {
            $rule = Password::min(12)
                ->letters()
                ->mixedCase()
                ->numbers();

            return $this->app->environment('testing')
                ? $rule
                : $rule->uncompromised();
        });
    }
}
