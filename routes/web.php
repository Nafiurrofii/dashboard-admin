<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/dashboard-jwt', function () {
    return view('dashboard');
})->name('dashboard.jwt');

Route::get('/', function () {
    return view('dashboard.reports.home');
});

Route::get('/dashboard', function () {
    return view('dashboard.dashboard');
});

// brands
Route::get('/dashboard/ecommerce/brands', function () {
    return view('dashboard.ecommerce.brands.index');
});

Route::get('/dashboard/ecommerce/brands/create', function () {
    return view('dashboard.ecommerce.brands.create');
});

// categories
Route::get('/dashboard/ecommerce/categories', function () {
    return view('dashboard.ecommerce.categories.index');
});

// products
Route::get('/dashboard/ecommerce/products', function () {
    return view('dashboard.ecommerce.products.index');
});

Route::get('/dashboard/ecommerce/products/create', function () {
    return view('dashboard.ecommerce.products.create');
});

// tags
Route::get('/dashboard/ecommerce/tags', function () {
    return view('dashboard.ecommerce.tags.index');
});

// blogs
Route::get('/dashboard/blogs', function () {
    return view('dashboard.blogs.index');
});

Route::get('/dashboard/blogs/category', function () {
    return view('dashboard.blogs.categoryBlog');
});

// Pages
Route::get('/dashboard/pages', function () {
    return view('dashboard.pages.index');
});

Route::get('/dashboard/pages/create', function () {
    return view('dashboard.pages.create');
});


// Settings
Route::get('/dashboard/settings/sliders', function () {
    return view('dashboard.settings.sliders');
});

Route::get('/dashboard/settings/profile', function () {
    return view('dashboard.settings.profile');
});

Route::get('/dashboard/settings/recommended-products', function () {
    return view('dashboard.settings.recommendedProducts');
});