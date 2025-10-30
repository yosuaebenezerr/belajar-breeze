<?php
// npm install -D flowbite flowbite-typography
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BlogControllers;
use App\Models\BlogModel;
use App\Models\Category;
use App\Models\User;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/', 'homepage');

Route::get('posts', action: [BlogControllers::class, 'view']);

Route::get('post/{post:slug}', [BlogControllers::class, 'show']);

Route::get('authors/{user:name}', function (User $user) {
    $posts = $user->posts()->with(['author', 'category'])->paginate(15);

    return view('blog.posts', [
        'title' => 'Articles by ' . $user->name,
        'posts' => $posts
    ]);
});

Route::get('categories/{category:slug}', function (Category $category) {
    $posts = $category->blogs()->with(['author', 'category'])->paginate(15);
    return view('blog.posts', ['title' => 'Category in ' . $category->name, 'posts' => $posts]);
});

require __DIR__ . '/auth.php';
