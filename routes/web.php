<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use Illuminate\Support\Facades\Route;

// Public routes (guest can access)
Route::get('/', function() {
    $posts = \App\Models\Post::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->with(['category', 'user'])
        ->latest('published_at')
        ->limit(6)
        ->get();
    
    $categories = \App\Models\Category::has('posts')->get();
    
    return view('welcome', compact('posts', 'categories'));
})->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/category/{slug}', [PostController::class, 'category'])->name('posts.category');

// Protected routes (require authentication)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin CMS Routes (only authenticated users can create/edit/delete)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('posts', AdminPostController::class);
    });
});

require __DIR__.'/auth.php';
