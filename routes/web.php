<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommunityBookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OfficialBookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest-only Routes (Landing Page & Authentication)
Route::middleware('guest')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Real-time Database Validation
    Route::get('/auth/check-username', [AuthController::class, 'checkUsername'])->name('auth.check-username');
    Route::get('/auth/check-email', [AuthController::class, 'checkEmail'])->name('auth.check-email');
});

// Convenient URL Redirections
Route::get('/home', fn () => redirect()->route('home'));
Route::get('/feed', fn () => redirect()->route('home'));

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Main Feed / Beranda & Search
    Route::get('/beranda', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [HomeController::class, 'search'])->name('search');

    // Book Detail & Reader View
    Route::get('/book/{slug}', [BookController::class, 'show'])->name('books.show');
    Route::get('/read/{book}/{chapter_number}', [ReaderController::class, 'show'])->name('reader.show');

    // Author Public Profile
    Route::get('/author/{username}', [SocialController::class, 'authorProfile'])->name('author.profile');
    Route::get('/@{username}', fn ($username) => redirect()->route('author.profile', $username));

    // Social & Library
    Route::get('/following', [SocialController::class, 'following'])->name('following');
    Route::get('/library', [SocialController::class, 'library'])->name('library');
    Route::post('/author/{username}/follow', [SocialController::class, 'toggleFollow'])->name('author.follow');
    Route::post('/books/{slug}/bookmark', [SocialController::class, 'toggleBookmark'])->name('books.bookmark');
    Route::post('/chapters/{chapter}/comments', [SocialController::class, 'storeComment'])->name('chapters.comment.store');
    Route::delete('/comments/{comment}', [SocialController::class, 'destroyComment'])->name('comments.destroy');

    // Studio Penulis (Karya Saya)
    Route::prefix('my-books')->name('studio.')->group(function () {
        Route::get('/', [StudioController::class, 'index'])->name('index');
        Route::get('/create', [StudioController::class, 'create'])->name('create');
        Route::post('/', [StudioController::class, 'store'])->name('store');
        Route::get('/{slug}/edit', [StudioController::class, 'edit'])->name('edit');
        Route::put('/{slug}', [StudioController::class, 'update'])->name('update');
        Route::delete('/{slug}', [StudioController::class, 'destroy'])->name('destroy');

        // Chapters inside Studio
        Route::get('/{slug}/chapters', [StudioController::class, 'chapters'])->name('chapters.index');
        Route::get('/{slug}/chapters/create', [StudioController::class, 'createChapter'])->name('chapters.create');
        Route::post('/{slug}/chapters', [StudioController::class, 'storeChapter'])->name('chapters.store');
        Route::get('/{slug}/chapters/{chapter}/edit', [StudioController::class, 'editChapter'])->name('chapters.edit');
        Route::put('/{slug}/chapters/{chapter}', [StudioController::class, 'updateChapter'])->name('chapters.update');
        Route::delete('/{slug}/chapters/{chapter}', [StudioController::class, 'destroyChapter'])->name('chapters.destroy');
    });

    // Account Settings
    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
});

// Admin Control Panel Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Official Books CRUD
    Route::prefix('books-official')->name('books-official.')->group(function () {
        Route::get('/', [OfficialBookController::class, 'index'])->name('index');
        Route::get('/create', [OfficialBookController::class, 'create'])->name('create');
        Route::post('/', [OfficialBookController::class, 'store'])->name('store');
        Route::get('/{slug}/edit', [OfficialBookController::class, 'edit'])->name('edit');
        Route::put('/{slug}', [OfficialBookController::class, 'update'])->name('update');
        Route::delete('/{slug}', [OfficialBookController::class, 'destroy'])->name('destroy');

        // Chapters for official books
        Route::get('/{slug}/chapters', [OfficialBookController::class, 'chapters'])->name('chapters.index');
        Route::get('/{slug}/chapters/create', [OfficialBookController::class, 'createChapter'])->name('chapters.create');
        Route::post('/{slug}/chapters', [OfficialBookController::class, 'storeChapter'])->name('chapters.store');
        Route::get('/{slug}/chapters/{chapter}/edit', [OfficialBookController::class, 'editChapter'])->name('chapters.edit');
        Route::put('/{slug}/chapters/{chapter}', [OfficialBookController::class, 'updateChapter'])->name('chapters.update');
        Route::delete('/{slug}/chapters/{chapter}', [OfficialBookController::class, 'destroyChapter'])->name('chapters.destroy');
    });

    // Community Books Moderation
    Route::prefix('books-community')->name('books-community.')->group(function () {
        Route::get('/', [CommunityBookController::class, 'index'])->name('index');
        Route::post('/{slug}/suspend', [CommunityBookController::class, 'suspend'])->name('suspend');
        Route::post('/{slug}/restore', [CommunityBookController::class, 'restore'])->name('restore');
        Route::delete('/{slug}', [CommunityBookController::class, 'destroy'])->name('destroy');
    });

    // Master Categories CRUD
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Users Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{user}/toggle-role', [UserController::class, 'toggleRole'])->name('toggle-role');
    });
});
