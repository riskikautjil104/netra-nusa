<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Public\AboutController as PublicAboutController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Http\Controllers\Public\FaqController as PublicFaqController;
use App\Http\Controllers\Public\GalleryController as PublicGalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InfographicController as PublicInfographicController;
use App\Http\Controllers\Public\MediaController as PublicMediaController;
use App\Http\Controllers\Public\OrganizationController as PublicOrganizationController;
use App\Http\Controllers\Public\PageController as PublicPageController;
use App\Http\Controllers\Public\PartnerController as PublicPartnerController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Public\ProgramController as PublicProgramController;
use App\Http\Controllers\Public\PublicationController as PublicPublicationController;
use App\Http\Controllers\Public\SearchController as PublicSearchController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang/struktur-organisasi', [PublicOrganizationController::class, 'index'])->name('organization.index');
Route::get('/tentang/{slug}', [PublicAboutController::class, 'show'])->name('about.show');
Route::get('/mitra', [PublicPartnerController::class, 'index'])->name('partners.index');
Route::get('/program', [PublicProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{slug}', [PublicProgramController::class, 'show'])->name('programs.show');
Route::get('/infografis', [PublicInfographicController::class, 'index'])->name('infographics.index');
Route::get('/infografis/{slug}', [PublicInfographicController::class, 'show'])->name('infographics.show');
Route::get('/publikasi', [PublicPublicationController::class, 'index'])->name('publications.index');
Route::get('/publikasi/{slug}', [PublicPublicationController::class, 'show'])->name('publications.show');
Route::get('/publikasi/{slug}/unduh', [PublicPublicationController::class, 'download'])->name('publications.download');
Route::get('/berita', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PublicPostController::class, 'show'])->name('posts.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/halaman/{slug}', [PublicPageController::class, 'show'])->name('pages.show');
Route::get('/media/{media:uuid}', [PublicMediaController::class, 'show'])->name('media.show');
Route::get('/kontak', [PublicContactController::class, 'create'])->name('contact.create');
Route::post('/kontak', [PublicContactController::class, 'store'])->name('contact.store');
Route::get('/faq', [PublicFaqController::class, 'index'])->name('faq.index');
Route::get('/kebijakan-privasi', [PublicContactController::class, 'privacy'])->name('privacy');
Route::get('/pencarian', [PublicSearchController::class, 'index'])->name('search');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
