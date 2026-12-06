<?php

use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminContactMessageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminProgramController;
use App\Http\Controllers\Admin\AdminProgramReportController;
use App\Http\Controllers\Admin\AdminSiteProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProgramController;
use App\Models\Article;
use App\Models\SiteProfile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

Route::get('/', function () {
    return view('beranda', [
        'profile' => Schema::hasTable('site_profiles') ? SiteProfile::query()->first() : null,
        'articles' => Schema::hasTable('articles')
            ? Article::query()
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->limit(3)
                ->get()
            : collect(),
    ]);
})->name('beranda');

Route::get('/profil', function () {
    return view('profil', [
        'profile' => Schema::hasTable('site_profiles') ? SiteProfile::query()->first() : null,
    ]);
})->name('profil');

Route::get('/program-detail/{program}', [ProgramController::class, 'show'])->name('program.show');
Route::get('/program', [ProgramController::class, 'index'])->name('program');
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{article:slug}', [NewsController::class, 'show'])->name('berita.show');
Route::get('/media/{path}', function (string $path): StreamedResponse {
    $disk = Storage::disk('public');

    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*')->name('media.show');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('kontak.send');

Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])
    ->middleware('admin')
    ->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/reports/programs', AdminProgramReportController::class)->name('reports.programs');
    Route::resource('programs', AdminProgramController::class)->except(['show']);
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::get('/profile', [AdminSiteProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminSiteProfileController::class, 'update'])->name('profile.update');
});
