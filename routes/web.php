<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageVersionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SlugController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HeaderTemplateController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\FooterTemplateController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

Route::get('/install', [InstallController::class, 'index'])->name('install.index');
Route::post('/install', [InstallController::class, 'store'])->name('install.store');

Route::redirect('/dashboard', '/admin/dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'admin.auth'])
    ->prefix('admin')
    ->name('admin.')
    ->middleware('activity')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

        Route::get('posts', [PostController::class, 'index'])->middleware('permission:posts.view')->name('posts.index');
        Route::get('posts/create', [PostController::class, 'create'])->middleware('permission:posts.create')->name('posts.create');
        Route::post('posts', [PostController::class, 'store'])->middleware('permission:posts.create')->name('posts.store');
        Route::get('posts/{post}/edit', [PostController::class, 'edit'])->middleware('permission:posts.update')->name('posts.edit');
        Route::put('posts/{post}', [PostController::class, 'update'])->middleware('permission:posts.update')->name('posts.update');
        Route::delete('posts/{post}', [PostController::class, 'destroy'])->middleware('permission:posts.delete')->name('posts.destroy');

        Route::get('pages', [PageController::class, 'index'])->middleware('permission:pages.view')->name('pages.index');
        Route::get('pages/create', [PageController::class, 'create'])->middleware('permission:pages.create')->name('pages.create');
        Route::post('pages', [PageController::class, 'store'])->middleware('permission:pages.create')->name('pages.store');
        Route::get('pages/{page}/edit', [PageController::class, 'edit'])->middleware('permission:pages.update')->name('pages.edit');
        Route::put('pages/{page}', [PageController::class, 'update'])->middleware('permission:pages.update')->name('pages.update');
        Route::delete('pages/{page}', [PageController::class, 'destroy'])->middleware('permission:pages.delete')->name('pages.destroy');

        Route::get('headers', [HeaderTemplateController::class, 'index'])->middleware('permission:headers.manage')->name('headers.index');
        Route::get('headers/create', [HeaderTemplateController::class, 'create'])->middleware('permission:headers.manage')->name('headers.create');
        Route::post('headers', [HeaderTemplateController::class, 'store'])->middleware('permission:headers.manage')->name('headers.store');
        Route::get('headers/{headerTemplate}/edit', [HeaderTemplateController::class, 'edit'])->middleware('permission:headers.manage')->name('headers.edit');
        Route::put('headers/{headerTemplate}', [HeaderTemplateController::class, 'update'])->middleware('permission:headers.manage')->name('headers.update');
        Route::delete('headers/{headerTemplate}', [HeaderTemplateController::class, 'destroy'])->middleware('permission:headers.manage')->name('headers.destroy');
        Route::post('headers/{headerTemplate}/set-default', [HeaderTemplateController::class, 'setDefault'])->middleware('permission:headers.manage')->name('headers.set-default');

        Route::get('footers', [FooterTemplateController::class, 'index'])->middleware('permission:footers.manage')->name('footers.index');
        Route::get('footers/create', [FooterTemplateController::class, 'create'])->middleware('permission:footers.manage')->name('footers.create');
        Route::post('footers', [FooterTemplateController::class, 'store'])->middleware('permission:footers.manage')->name('footers.store');
        Route::get('footers/{footerTemplate}/edit', [FooterTemplateController::class, 'edit'])->middleware('permission:footers.manage')->name('footers.edit');
        Route::put('footers/{footerTemplate}', [FooterTemplateController::class, 'update'])->middleware('permission:footers.manage')->name('footers.update');
        Route::delete('footers/{footerTemplate}', [FooterTemplateController::class, 'destroy'])->middleware('permission:footers.manage')->name('footers.destroy');
        Route::post('footers/{footerTemplate}/set-default', [FooterTemplateController::class, 'setDefault'])->middleware('permission:footers.manage')->name('footers.set-default');

        Route::get('media', [MediaController::class, 'index'])->middleware('permission:media.view')->name('media.index');
        Route::delete('media/{medium}', [MediaController::class, 'destroy'])->middleware('permission:media.delete')->name('media.destroy');
        Route::post('/media/upload', [MediaController::class, 'upload'])->middleware('permission:media.upload')->name('media.upload');

        Route::get('categories', [CategoryController::class, 'index'])->middleware('permission:categories.view')->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->middleware('permission:categories.create')->name('categories.store');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:categories.create')->name('categories.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->middleware('permission:settings.manage')->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->middleware('permission:settings.manage')->name('settings.update');
        Route::get('/settings/sections/{section}', [SettingController::class, 'editSection'])->middleware('permission:settings.manage')->name('settings.sections.edit');

        Route::get('/backup', [BackupController::class, 'index'])->middleware('permission:settings.manage')->name('backup.index');
        Route::post('/backup/create', [BackupController::class, 'create'])->middleware('permission:settings.manage')->name('backup.create');
        Route::post('/backup/restore', [BackupController::class, 'restore'])->middleware('permission:settings.manage')->name('backup.restore');

        Route::get('/sessions', [SessionController::class, 'index'])->middleware('permission:users.manage')->name('sessions.index');
        Route::delete('/sessions/{sessionId}', [SessionController::class, 'destroy'])->middleware('permission:users.manage')->name('sessions.destroy');
        Route::delete('/sessions', [SessionController::class, 'destroyAll'])->middleware('permission:users.manage')->name('sessions.destroy-all');

        Route::get('users', [UserManagementController::class, 'index'])->middleware('permission:users.manage')->name('users.index');
        Route::get('users/create', [UserManagementController::class, 'create'])->middleware('permission:users.manage')->name('users.create');
        Route::post('users', [UserManagementController::class, 'store'])->middleware('permission:users.manage')->name('users.store');
        Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->middleware('permission:users.manage')->name('users.edit');
        Route::put('users/{user}', [UserManagementController::class, 'update'])->middleware('permission:users.manage')->name('users.update');
        Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->middleware('permission:users.manage')->name('users.destroy');
        Route::patch('users/{user}/role', [UserManagementController::class, 'updateRole'])->middleware('permission:users.manage')->name('users.role.update');

        Route::get('roles', [RoleManagementController::class, 'index'])->middleware('permission:users.manage')->name('roles.index');
        Route::get('roles/{role}', [RoleManagementController::class, 'show'])->middleware('permission:users.manage')->name('roles.show');

        Route::get('activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity.view')->name('activity-logs.index');

        Route::match(['get', 'post'], '/slug', [SlugController::class, 'generate'])->middleware('permission:pages.create')->name('slug.generate');

        // ============================================================
        // ========== MENU ROUTES (PHASE 2) ==========================
        // ============================================================
        Route::get('/menus', [MenuController::class, 'index'])->middleware('permission:menus.manage')->name('menus.index');
        Route::get('/menus/create', [MenuController::class, 'create'])->middleware('permission:menus.manage')->name('menus.create');
        Route::post('/menus', [MenuController::class, 'store'])->middleware('permission:menus.manage')->name('menus.store');
        Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->middleware('permission:menus.manage')->name('menus.edit');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->middleware('permission:menus.manage')->name('menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->middleware('permission:menus.manage')->name('menus.destroy');
        Route::post('/menus/{menu}/set-default', [MenuController::class, 'setDefault'])->middleware('permission:menus.manage')->name('menus.set-default');

                // ============================================================
        // ========== HEADER TEMPLATE ROUTES ==========================
        // ============================================================
        Route::get('/headers', [HeaderTemplateController::class, 'index'])->name('headers.index');
        Route::get('/headers/create', [HeaderTemplateController::class, 'create'])->name('headers.create');
        Route::post('/headers', [HeaderTemplateController::class, 'store'])->name('headers.store');
        Route::get('/headers/{headerTemplate}/edit', [HeaderTemplateController::class, 'edit'])->name('headers.edit');
        Route::put('/headers/{headerTemplate}', [HeaderTemplateController::class, 'update'])->name('headers.update');
        Route::delete('/headers/{headerTemplate}', [HeaderTemplateController::class, 'destroy'])->name('headers.destroy');
        Route::post('/headers/{headerTemplate}/set-default', [HeaderTemplateController::class, 'setDefault'])->name('headers.set-default');

        // ============================================================
        // ========== FOOTER TEMPLATE ROUTES ==========================
        // ============================================================
        Route::get('/footers', [FooterTemplateController::class, 'index'])->name('footers.index');
        Route::get('/footers/create', [FooterTemplateController::class, 'create'])->name('footers.create');
        Route::post('/footers', [FooterTemplateController::class, 'store'])->name('footers.store');
        Route::get('/footers/{footerTemplate}/edit', [FooterTemplateController::class, 'edit'])->name('footers.edit');
        Route::put('/footers/{footerTemplate}', [FooterTemplateController::class, 'update'])->name('footers.update');
        Route::delete('/footers/{footerTemplate}', [FooterTemplateController::class, 'destroy'])->name('footers.destroy');
        Route::post('/footers/{footerTemplate}/set-default', [FooterTemplateController::class, 'setDefault'])->name('footers.set-default');

        // ============================================================
        // ========== THEME ROUTES (THEME SYSTEM) ======================
        // ============================================================
        Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::get('/themes/create', [ThemeController::class, 'create'])->name('themes.create');
        Route::post('/themes/import', [ThemeController::class, 'store'])->name('themes.store');
        Route::post('/themes', [ThemeController::class, 'store'])->name('themes.store.legacy');
        Route::get('/themes/{theme}', [ThemeController::class, 'show'])->name('themes.show');
        Route::put('/themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
        Route::delete('/themes/{theme}', [ThemeController::class, 'destroy'])->name('themes.destroy');
        Route::post('/themes/{theme}/activate', [ThemeController::class, 'activate'])->name('themes.activate');
        Route::get('/themes/{theme}/preview', [ThemeController::class, 'preview'])->name('themes.preview');
        Route::get('/themes/{theme}/customize', [ThemeController::class, 'customize'])->name('themes.customize');
        Route::post('/themes/{theme}/save-draft', [ThemeController::class, 'saveDraft'])->name('themes.saveDraft');
        Route::post('/themes/{theme}/publish', [ThemeController::class, 'publish'])->name('themes.publish');
        Route::get('/themes/{theme}/export', [ThemeController::class, 'export'])->name('themes.export');
        Route::get('/themes/{theme}/versions', [ThemeController::class, 'versions'])->name('themes.versions');
        Route::post('/themes/{theme}/versions/{version}/restore', [ThemeController::class, 'restore'])->name('themes.restore');
        Route::post('/themes/{theme}/settings', [ThemeController::class, 'updateSettings'])->name('themes.updateSettings');
        Route::post('/themes/{theme}/save-content', [ThemeController::class, 'saveThemeContent'])->name('themes.saveContent');
        // ============================================================
        // ========== PAGE VERSIONING ROUTES (PHASE 2) ================
        // ============================================================
        Route::prefix('pages/{page}')->group(function () {
            Route::get('/versions', [PageVersionController::class, 'index'])
                ->middleware('permission:pages.view')
                ->name('pages.versions.index');

            Route::get('/versions/{version}', [PageVersionController::class, 'show'])
                ->middleware('permission:pages.view')
                ->name('pages.versions.show');

            Route::post('/versions/{version}/restore', [PageVersionController::class, 'restore'])
                ->middleware('permission:pages.update')
                ->name('pages.versions.restore');
        });
    });

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/', [PublicController::class, 'home'])->name('public.home');
    Route::get('/blog', [PublicController::class, 'blog'])->name('public.blog');
    Route::get('/media/{path}', [PublicController::class, 'serveMedia'])->where('path', '.*')->name('public.media');
    Route::get('/blog/{slug}', [PublicController::class, 'showPost'])->name('public.post');
    Route::get('/pages/{slug}', [PublicController::class, 'showPage'])->name('public.page');
});



Route::middleware(['auth', 'activity'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
