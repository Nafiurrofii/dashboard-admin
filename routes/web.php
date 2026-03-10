<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard.reports.home');
});

Route::get('/dashboard', function () {
    return view('dashboard.dashboard');
});

Route::get('/dashboard/ecommerce/brand', function () {
    return view('dashboard.ecommerce.brand');
});

Route::get('/dashboard/ecommerce/category', function () {
    return view('dashboard.ecommerce.category');
});

Route::get('/dashboard/ecommerce/product', function () {
    return view('dashboard.ecommerce.product');
});

Route::get('/dashboard/ecommerce/tag', function () {
    return view('dashboard.ecommerce.tag');
});

Route::get('/dashboard/blogs', function () {
    return view('dashboard.blogs.index');
});

Route::get('/dashboard/blogs/category', function () {
    return view('dashboard.blogs.categoryBlog');
});

Route::get('/dashboard/pages', function () {
    return view('dashboard.pages.index');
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