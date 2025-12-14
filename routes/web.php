<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request; // ✅ import Request

// Homepage
Route::get('/', function () {
    return Inertia::render('Home');
});

// Products and Services page
Route::get('/products', function () {
    return Inertia::render('Products');
});

// About Us page
Route::get('/about', function () {
    return Inertia::render('About');
});

// Contact Us page - show the form
Route::get('/contact', function () {
    return Inertia::render('Contact');
});

// Contact Us - handle form submission
Route::post('/contact', function (Request $_request) {
    // The request parameter is unused, prefix with _ to avoid warning
    return back()->with('message', 'Thanks for contacting us!');
});
