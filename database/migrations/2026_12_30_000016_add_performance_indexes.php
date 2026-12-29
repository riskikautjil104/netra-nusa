<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->index(['deleted_at', 'status', 'published_at'], 'posts_public_feed_idx');
            $table->index(['deleted_at', 'status', 'type', 'published_at'], 'posts_public_type_idx');
            $table->index(['deleted_at', 'status', 'category_id', 'published_at'], 'posts_public_category_idx');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->index(['deleted_at', 'status', 'published_at', 'title'], 'pages_public_list_idx');
        });

        Schema::table('infographics', function (Blueprint $table) {
            $table->index(['deleted_at', 'status', 'published_at'], 'infographics_public_feed_idx');
            $table->index(['deleted_at', 'status', 'category', 'published_at'], 'infographics_public_cat_idx');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->index(['deleted_at', 'status', 'published_at', 'year'], 'publications_public_feed_idx');
            $table->index(['deleted_at', 'status', 'type', 'year'], 'publications_public_type_idx');
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->index(['deleted_at', 'is_published', 'mime', 'created_at'], 'media_public_gallery_idx');
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->index(['deleted_at', 'is_published', 'status'], 'programs_public_list_idx');
        });

        Schema::table('about_sections', function (Blueprint $table) {
            $table->index(['is_published', 'sort_order', 'title'], 'about_sections_public_idx');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->index(['is_published', 'sort_order', 'id'], 'faqs_public_list_idx');
            $table->index(['is_published', 'category', 'sort_order'], 'faqs_public_category_idx');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order', 'id'], 'banners_active_list_idx');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->index(['approved_at', 'sort_order', 'name'], 'partners_public_list_idx');
        });

        Schema::table('organization_periods', function (Blueprint $table) {
            $table->index(['is_published', 'starts_on'], 'org_periods_public_idx');
        });

        Schema::table('organization_units', function (Blueprint $table) {
            $table->index(['sort_order', 'name'], 'org_units_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('posts_public_feed_idx');
            $table->dropIndex('posts_public_type_idx');
            $table->dropIndex('posts_public_category_idx');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex('pages_public_list_idx');
        });

        Schema::table('infographics', function (Blueprint $table) {
            $table->dropIndex('infographics_public_feed_idx');
            $table->dropIndex('infographics_public_cat_idx');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex('publications_public_feed_idx');
            $table->dropIndex('publications_public_type_idx');
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->dropIndex('media_public_gallery_idx');
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->dropIndex('programs_public_list_idx');
        });

        Schema::table('about_sections', function (Blueprint $table) {
            $table->dropIndex('about_sections_public_idx');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropIndex('faqs_public_list_idx');
            $table->dropIndex('faqs_public_category_idx');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex('banners_active_list_idx');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->dropIndex('partners_public_list_idx');
        });

        Schema::table('organization_periods', function (Blueprint $table) {
            $table->dropIndex('org_periods_public_idx');
        });

        Schema::table('organization_units', function (Blueprint $table) {
            $table->dropIndex('org_units_sort_idx');
        });
    }
};
