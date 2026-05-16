<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlastController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UrlController;
use App\Http\Controllers\MailketingController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 2. Halaman Admin (Protected by Session Auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama (Redirect ke artikel saja untuk simpelnya)
    Route::get('/', function () {
        return redirect()->route('admin.articles.index');
    });

    // CRUD Artikel (Resource Controller)
    // Menggunakan prefix 'admin' agar URL jadi /admin/articles
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('articles', AdminArticleController::class);
        Route::patch('/articles/{article}/toggle-publish', [AdminArticleController::class, 'togglePublish'])
         ->name('articles.toggle-publish');
    });
    Route::get('/blasts', [BlastController::class, 'index'])->name('blasts.index');
    Route::post('/blasts/send', [BlastController::class, 'sendSingle'])->name('blasts.send');
    Route::resource('clients', ClientController::class);
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');

    Route::post('/blast/getAll', [BlastController::class, 'getAllList'])->name('blast.get');
    Route::post('/blasts/upload', [BlastController::class, 'uploadMedia'])->name('blasts.upload');

    Route::get('/blasts-logs', [MailketingController::class, 'logs'])->name('blasts.logs');

    Route::resource('urls', UrlController::class);
    Route::get('/urls/create', [UrlController::class, 'create'])->name('urls.create');
    Route::resource('trainings', TrainingController::class);

});
    Route::get('/redirect/{code}', [UrlController::class, 'redirect']);
