<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\AppVersionController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SurveyController as AdminSurveyController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\Admin\TrashController;
use App\Http\Controllers\Auth\AlumniAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Portal\CommentController;
use App\Http\Controllers\Portal\FeedController;
use App\Http\Controllers\Portal\ForumController;
use App\Http\Controllers\Portal\MessageController;
use App\Http\Controllers\Portal\NotificationController;
use App\Http\Controllers\Portal\PortalContentController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\SurveyController as PortalSurveyController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/

Route::middleware('track.visitor')->group(function () {
    Route::get('/', [PublicSiteController::class, 'home'])->name('home');
    Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
    Route::get('/courses', [PublicSiteController::class, 'courses'])->name('courses');

    Route::get('/news', [PublicSiteController::class, 'news'])->name('news.index');
    Route::get('/news/{news}', [PublicSiteController::class, 'showNews'])->name('news.show');

    Route::get('/events', [PublicSiteController::class, 'events'])->name('events.index');
    Route::get('/events/{event}', [PublicSiteController::class, 'showEvent'])->name('events.show');

    Route::get('/jobs', [PublicSiteController::class, 'jobs'])->name('jobs.index');
    Route::get('/jobs/{job}', [PublicSiteController::class, 'showJob'])->name('jobs.show');

    Route::get('/gallery', [PublicSiteController::class, 'gallery'])->name('gallery.index');
    Route::get('/gallery/{gallery}', [PublicSiteController::class, 'showGallery'])->name('gallery.show');

    Route::get('/alumni', [PublicSiteController::class, 'directory'])->name('directory.index');
    Route::get('/alumni/{alumni}', [PublicSiteController::class, 'showAlumni'])->name('directory.show');
});

Route::post('/contact', [PublicSiteController::class, 'submitContact'])->name('contact.store');
Route::get('/download-app', [PublicSiteController::class, 'downloadApp'])->name('app.download');

/*
|--------------------------------------------------------------------------
| Alumni authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AlumniAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AlumniAuthController::class, 'login']);

    Route::get('/register', [AlumniAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AlumniAuthController::class, 'register']);

    Route::get('/verify-email', [AlumniAuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::get('/verify/{token}', [AlumniAuthController::class, 'verifyLink'])->name('verification.verify');
    Route::post('/verify-code', [AlumniAuthController::class, 'verifyCode'])->name('verification.code');
    Route::post('/verify/resend', [AlumniAuthController::class, 'resend'])->name('verification.resend');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AlumniAuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Alumni portal
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->name('portal.')->middleware('auth')->group(function () {
    Route::get('/', [FeedController::class, 'index'])->name('feed');
    Route::get('/search', [FeedController::class, 'search'])->name('search');

    // Content detail pages
    Route::get('/news/{news}', [PortalContentController::class, 'showNews'])->name('news.show');
    Route::get('/events/{event}', [PortalContentController::class, 'showEvent'])->name('events.show');
    Route::get('/jobs/{job}', [PortalContentController::class, 'showJob'])->name('jobs.show');
    Route::get('/gallery', [PortalContentController::class, 'gallery'])->name('gallery.index');
    Route::get('/gallery/{gallery}', [PortalContentController::class, 'showGallery'])->name('gallery.show');

    Route::post('/events/{event}/participate', [PortalContentController::class, 'participate'])->name('events.participate');
    Route::post('/jobs/{job}/apply', [PortalContentController::class, 'apply'])->name('jobs.apply');

    // Comments, replies and hearts. {type} is news|event|job|forum.
    Route::post('/{type}/{id}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{type}/{comment}/replies', [CommentController::class, 'reply'])->name('comments.reply');
    Route::post('/comments/{type}/{comment}/react', [CommentController::class, 'reactToComment'])->name('comments.react');
    Route::delete('/comments/{type}/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/{type}/{id}/react', [CommentController::class, 'react'])->name('content.react');

    // Forum
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{forum}', [ForumController::class, 'show'])->name('forum.show');
    Route::delete('/forum/{forum}', [ForumController::class, 'destroy'])->name('forum.destroy');

    // Surveys
    Route::get('/surveys', [PortalSurveyController::class, 'index'])->name('surveys.index');
    Route::get('/surveys/{survey}', [PortalSurveyController::class, 'show'])->name('surveys.show');
    Route::post('/surveys/{survey}', [PortalSurveyController::class, 'submit'])->name('surveys.submit');

    // Messaging
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::get('/messages/{alumni}', [MessageController::class, 'thread'])->name('messages.thread');
    Route::post('/messages/{alumni}', [MessageController::class, 'send'])->name('messages.send');
    Route::post('/messages/{alumni}/read', [MessageController::class, 'markRead'])->name('messages.read');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/complete', [ProfileController::class, 'complete'])->name('profile.complete');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/bio', [ProfileController::class, 'updateBio'])->name('profile.bio');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/cover', [ProfileController::class, 'updateCover'])->name('profile.cover');
    Route::get('/alumni/{alumni}', [ProfileController::class, 'showOther'])->name('profile.other');
});

/*
|--------------------------------------------------------------------------
| Admin console
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Lock screen lives outside the "unlocked" gate.
        Route::post('/lock', [AdminAuthController::class, 'lock'])->name('lock.engage');
        Route::get('/lock', [AdminAuthController::class, 'showLock'])->name('lock.show');
        Route::post('/unlock', [AdminAuthController::class, 'unlock'])->name('lock.release');

        Route::middleware('admin.unlocked')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            // Alumni
            Route::get('/alumni/export', [AlumniController::class, 'export'])->name('alumni.export');
            Route::get('/alumni/print', [AlumniController::class, 'print'])->name('alumni.print');
            Route::post('/alumni/import', [AlumniController::class, 'import'])->name('alumni.import');
            Route::get('/alumni-status', [AlumniController::class, 'status'])->name('alumni.status');
            // Without this Laravel singularises the parameter to {alumnus}.
            Route::resource('alumni', AlumniController::class)->parameters(['alumni' => 'alumni']);

            // Content
            Route::resource('news', AdminNewsController::class)->except('show');
            Route::resource('events', AdminEventController::class)->except('show');
            Route::resource('jobs', AdminJobController::class)->except('show');

            Route::resource('gallery', AdminGalleryController::class)->except('show');
            Route::get('/gallery/{gallery}/images', [AdminGalleryController::class, 'images'])->name('gallery.images');
            Route::post('/gallery/{gallery}/images', [AdminGalleryController::class, 'storeImage'])->name('gallery.images.store');
            Route::delete('/gallery/images/{image}', [AdminGalleryController::class, 'destroyImage'])->name('gallery.images.destroy');

            // Surveys and their questions
            Route::resource('surveys', AdminSurveyController::class);
            Route::post('/surveys/{survey}/questions', [AdminSurveyController::class, 'storeQuestion'])->name('surveys.questions.store');
            Route::put('/questions/{question}', [AdminSurveyController::class, 'updateQuestion'])->name('questions.update');
            Route::delete('/questions/{question}', [AdminSurveyController::class, 'destroyQuestion'])->name('questions.destroy');

            // Taxonomies: courses, departments, batches, categories
            Route::resource('courses', TaxonomyController::class)->parameters(['courses' => 'course'])->only(['index', 'store', 'update', 'destroy']);
            Route::post('/departments', [TaxonomyController::class, 'storeDepartment'])->name('departments.store');
            Route::delete('/departments/{department}', [TaxonomyController::class, 'destroyDepartment'])->name('departments.destroy');
            Route::get('/batches', [TaxonomyController::class, 'batches'])->name('batches.index');
            Route::post('/batches', [TaxonomyController::class, 'storeBatch'])->name('batches.store');
            Route::delete('/batches/{batch}', [TaxonomyController::class, 'destroyBatch'])->name('batches.destroy');
            Route::get('/categories', [TaxonomyController::class, 'categories'])->name('categories.index');
            Route::post('/categories', [TaxonomyController::class, 'storeCategory'])->name('categories.store');
            Route::put('/categories/{category}', [TaxonomyController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/categories/{category}', [TaxonomyController::class, 'destroyCategory'])->name('categories.destroy');

            // Mobile app builds
            Route::resource('app-versions', AppVersionController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['app-versions' => 'appVersion']);

            // Trash — {type} is alumni|news|events|jobs|gallery|surveys
            Route::get('/trash/{type}', [TrashController::class, 'index'])->name('trash.index');
            Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
            Route::delete('/trash/{type}/{id}', [TrashController::class, 'purge'])->name('trash.purge');
            Route::post('/trash/{type}/restore-all', [TrashController::class, 'restoreAll'])->name('trash.restoreAll');
            Route::delete('/trash/{type}', [TrashController::class, 'purgeAll'])->name('trash.purgeAll');

            // Reports
            Route::get('/reports', [ReportController::class, 'dashboard'])->name('reports.dashboard');
            Route::get('/reports/alumni', [ReportController::class, 'alumni'])->name('reports.alumni');
            Route::get('/reports/events', [ReportController::class, 'events'])->name('reports.events');
            Route::get('/reports/surveys', [ReportController::class, 'surveys'])->name('reports.surveys');
            Route::get('/reports/surveys/{survey}', [ReportController::class, 'surveyDetail'])->name('reports.surveys.detail');
            Route::get('/reports/analytics', [ReportController::class, 'analytics'])->name('reports.analytics');
            Route::get('/reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');

            // Operations
            Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
            Route::delete('/logs', [LogController::class, 'clear'])->name('logs.clear');
            Route::get('/blocked-ips', [LogController::class, 'blockedIps'])->name('logs.blocked');
            Route::post('/blocked-ips', [LogController::class, 'blockIp'])->name('logs.block');
            Route::delete('/blocked-ips/{blockedIp}', [LogController::class, 'unblockIp'])->name('logs.unblock');

            Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
            Route::post('/inbox/{query}/read', [InboxController::class, 'markRead'])->name('inbox.read');
            Route::delete('/inbox/{query}', [InboxController::class, 'destroy'])->name('inbox.destroy');

            // Admin's own account
            Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
            Route::post('/profile/sidebar', [AdminProfileController::class, 'toggleSidebar'])->name('profile.sidebar');
        });
    });
});
