<?php
use App\Models\Post;
use App\Models\Page;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Home
Route::get('/', function () {
    $posts = Post::where('published', true)->latest()->take(5)->get();
    return view('home', compact('posts'));
})->name('home');

// Blog listing
Route::get('/blog', function () {
    $posts = Post::where('published', true)->paginate(10);
    return view('blog.index', compact('posts'));
})->name('blog.index');

// Blog details
Route::get('/blog/{slug}', function ($slug) {
    $post = Post::where('slug', $slug)->where('published', true)->firstOrFail();
    return view('blog.show', compact('post'));
})->name('blog.show');

// Dynamic pages (catches /about, /contact, etc.)
// Route::get('/{slug}', function ($slug) {
//     $page = Page::where('slug', $slug)->firstOrFail();
//     return view('page.show', compact('page'));
// })->where('slug', '[a-z0-9\-]+')->name('page.show');  // Updated: Better regex for slugs
// Static Pages (Before dynamic route to avoid conflict)

// ... rest of your routes (blog, etc.)

Route::get('/about', function () {
    return view('pages.about');
})->name('page.about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('page.contact');
