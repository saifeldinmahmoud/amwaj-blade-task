<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Home route
Route::get('/', function () {
    // بيانات وهمية للبوستات
    $posts = [
        (object)['title' => 'First Post', 'category' => 'News', 'featured' => true],
        (object)['title' => 'Tech Update', 'category' => 'Tech', 'featured' => false],
        (object)['title' => 'Sports Today', 'category' => 'Sports', 'featured' => false],
    ];

    $categories = ['News', 'Tech', 'Sports', 'Entertainment'];

    return view('home', compact('posts', 'categories'));
});

// Show form to create new post
Route::get('/create', function () {
    $categories = ['News', 'Tech', 'Sports', 'Entertainment'];
    return view('create', compact('categories'));
})->name('posts.create'); // اسم Route رسمي

// Handle post submission
Route::post('/create', function(Request $request) {
    $title = $request->input('title');
    $category = $request->input('category');

    // Redirect مع رسالة نجاح
    return redirect('/')->with('success', "Post '$title' in category '$category' added successfully!");
})->name('posts.store'); // Route اللي الفورم هيرجع عليه
