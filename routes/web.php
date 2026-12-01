<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Public catalog (PRD §2.2: catalog read-only public)
Route::get('/', [DocumentController::class, 'index'])->name('home');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

// Language switcher (FR-07)
Route::get('/locale/{locale}', [LocaleController::class, 'set'])->name('locale.set');

// Auth (FR-01)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Registered users (FR-02, FR-03, FR-10, FR-11, FR-13)
Route::middleware('auth')->group(function () {
    Route::get('/my-documents', [DocumentController::class, 'myIndex'])->name('my-documents.index');
    Route::get('/my-documents/create', [DocumentController::class, 'create'])->name('my-documents.create');
    Route::post('/my-documents', [DocumentController::class, 'store'])->name('my-documents.store');
    Route::get('/my-documents/{document}/edit', [DocumentController::class, 'edit'])->name('my-documents.edit');
    Route::put('/my-documents/{document}', [DocumentController::class, 'update'])->name('my-documents.update');
    Route::delete('/my-documents/{document}', [DocumentController::class, 'destroy'])->name('my-documents.destroy');

    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/documents/{document}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::post('/documents/{document}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::delete('/history/{history}', [HistoryController::class, 'destroy'])->name('history.destroy');
    Route::delete('/history', [HistoryController::class, 'clear'])->name('history.clear');

    // Public dashboard summary + admin area (FR-06, FR-08)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
    Route::delete('/documents/{document}', [AdminController::class, 'destroyDocument'])->name('documents.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::post('/users/{user}/active', [AdminController::class, 'toggleUserActive'])->name('users.active');
    Route::get('/master-data', [AdminController::class, 'masterData'])->name('master-data');
    Route::post('/master-data/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/master-data/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/master-data/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/master-data/study-programs', [AdminController::class, 'storeStudyProgram'])->name('study-programs.store');
    Route::put('/master-data/study-programs/{studyProgram}', [AdminController::class, 'updateStudyProgram'])->name('study-programs.update');
    Route::delete('/master-data/study-programs/{studyProgram}', [AdminController::class, 'destroyStudyProgram'])->name('study-programs.destroy');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.destroy');
});
