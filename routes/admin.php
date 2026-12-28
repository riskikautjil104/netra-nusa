<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InfographicController;
use App\Http\Controllers\Admin\MediaAssetController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('users', UserController::class)->except(['show', 'destroy']);
Route::resource('banners', BannerController::class)->except(['show']);
Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

Route::resource('media', MediaAssetController::class)
    ->parameters(['media' => 'media'])
    ->except(['show']);
Route::get('/media/{media}/file', [MediaAssetController::class, 'file'])->name('media.file');

Route::resource('posts', PostController::class)->except(['show']);
Route::post('/posts/{post}/transition', [PostController::class, 'transition'])->name('posts.transition');
Route::get('/posts/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');

Route::resource('pages', PageController::class)->except(['show']);
Route::post('/pages/{page}/transition', [PageController::class, 'transition'])->name('pages.transition');
Route::get('/pages/{page}/preview', [PageController::class, 'preview'])->name('pages.preview');

Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
Route::resource('tags', TagController::class)->only(['index', 'store', 'destroy']);
Route::resource('programs', ProgramController::class)->except(['show']);
Route::resource('infographics', InfographicController::class)->except(['show']);
Route::resource('publications', PublicationController::class)->except(['show']);
Route::resource('partners', PartnerController::class)->except(['show']);
Route::resource('about', AboutSectionController::class)->except(['show']);
Route::resource('faqs', FaqController::class)->except(['show']);

Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
Route::post('/contact-messages/{contactMessage}/handle', [ContactMessageController::class, 'markHandled'])->name('contact-messages.handle');
Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

Route::prefix('organization')->name('organization.')->group(function (): void {
    Route::get('/', [OrganizationController::class, 'index'])->name('index');
    Route::post('/periods', [OrganizationController::class, 'storePeriod'])->name('periods.store');
    Route::post('/periods/{period}/current', [OrganizationController::class, 'setCurrentPeriod'])->name('periods.current');
    Route::post('/periods/{period}/publish', [OrganizationController::class, 'togglePublishPeriod'])->name('periods.publish');
    Route::post('/units', [OrganizationController::class, 'storeUnit'])->name('units.store');
    Route::post('/positions', [OrganizationController::class, 'storePosition'])->name('positions.store');
    Route::post('/people', [OrganizationController::class, 'storePerson'])->name('people.store');
    Route::put('/people/{person}', [OrganizationController::class, 'updatePerson'])->name('people.update');
    Route::post('/people/{person}/consent', [OrganizationController::class, 'togglePersonConsent'])->name('people.consent');
    Route::post('/memberships', [OrganizationController::class, 'storeMembership'])->name('memberships.store');
    Route::delete('/memberships/{membership}', [OrganizationController::class, 'destroyMembership'])->name('memberships.destroy');
});
