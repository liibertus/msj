<?php

use App\Http\Controllers\Admin\CommentModerationController;
use App\Http\Controllers\Admin\ActivityNotificationController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\GettingHereController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\JournalInteractionController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/getting-here', GettingHereController::class)->name('getting-here');
Route::get('/stay', [FacilityController::class, 'index'])->name('stay.index');
Route::redirect('/facilities', '/stay', 301)->name('facilities.index');
Route::redirect('/accommodation', '/stay', 301)->name('accommodation.index');
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/load-more', [GalleryController::class, 'loadMore'])->name('gallery.load-more');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/surf-packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/load-more', [DestinationController::class, 'loadMore'])->name('destinations.load-more');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::post('/journal/{post}/share', [JournalInteractionController::class, 'share'])->middleware('throttle:30,1')->name('journal.share');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:8,1')->name('contact.submit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:4,1')->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:guest', 'throttle:30,1'])->group(function () {
    Route::post('/journal/{post}/like', [JournalInteractionController::class, 'like'])->name('journal.like');
});

Route::middleware(['auth', 'role:guest|super-admin', 'throttle:30,1'])->group(function () {
    Route::post('/journal/{post}/comments', [JournalInteractionController::class, 'comment'])->name('journal.comment');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super-admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/activity-notifications/{notification}/read', [ActivityNotificationController::class, 'markRead'])->whereNumber('notification')->name('activity-notifications.read');
    Route::get('/content/{type}/trash', [ContentController::class, 'trash'])->name('content.trash');
    Route::get('/content/{type}/create', [ContentController::class, 'create'])->name('content.create');
    Route::post('/content/{type}', [ContentController::class, 'store'])->name('content.store');
    Route::get('/content/{type}', [ContentController::class, 'index'])->name('content.index');
    Route::get('/content/{type}/{record}/edit', [ContentController::class, 'edit'])->whereNumber('record')->name('content.edit');
    Route::put('/content/{type}/{record}', [ContentController::class, 'update'])->whereNumber('record')->name('content.update');
    Route::delete('/content/{type}/{record}', [ContentController::class, 'destroy'])->whereNumber('record')->name('content.destroy');
    Route::post('/content/{type}/{record}/restore', [ContentController::class, 'restore'])->whereNumber('record')->name('content.restore');
    Route::delete('/content/{type}/{record}/force-delete', [ContentController::class, 'forceDelete'])->whereNumber('record')->name('content.force-delete');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/comments', [CommentModerationController::class, 'index'])->name('comments.index');
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/inquiries/{message}/read', [InquiryController::class, 'markRead'])->whereNumber('message')->name('inquiries.read');
    Route::delete('/inquiries/{message}', [InquiryController::class, 'destroy'])->whereNumber('message')->name('inquiries.destroy');
});

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/robots.txt', fn () => response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nDisallow: /register\nSitemap: ".route('sitemap')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']))->name('robots');
