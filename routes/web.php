<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $clientFeedbacks = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('interest_submissions')) {
            $clientFeedbacks = \Illuminate\Support\Facades\DB::table('interest_submissions')
                ->where('is_featured', true)
                ->orderByDesc('id')
                ->limit(6)
                ->get();
        }
    } catch (\Throwable $e) {
        // Graceful fallback when database is unavailable
    }

    return view('welcome', compact('clientFeedbacks'));
})->name('home');

Route::get('/insights', function () {
    return redirect('/#insights');
});

Route::get('/events', function () {
    return redirect()->away('https://marketech-apac.com/featured-events/');
});

// Company Profile & Narrative Pages
Route::get('/our-story', function () {
    return view('pages.story');
})->name('our-story');

Route::get('/vision-mission', function () {
    return view('pages.vision-mission');
})->name('vision-mission');

Route::get('/our-vision-and-mission', function () {
    return redirect()->route('vision-mission');
});

Route::get('/story', function () {
    return redirect()->route('our-story');
});

// Brand Ecosystem Showcase Directory & Dedicated Pages
Route::get('/brands', function () {
    return redirect('/#about');
})->name('brands.index');

Route::get('/marketech-apac', function () {
    return view('brands.marketech');
})->name('brands.marketech');

Route::get('/uptech-media', function () {
    return view('brands.uptech');
})->name('brands.uptech');

Route::get('/hr-forward-asia', function () {
    return view('brands.hrforward');
})->name('brands.hrforward');

// Brand URL Aliases
Route::get('/brands/marketech-apac', function () {
    return redirect()->route('brands.marketech');
});
Route::get('/brands/uptech-media', function () {
    return redirect()->route('brands.uptech');
});
Route::get('/brands/hr-forward-asia', function () {
    return redirect()->route('brands.hrforward');
});

// Public Form Submissions
Route::post('/contact/submit', [ContactController::class, 'submitContact'])->name('contact.submit');
Route::post('/newsletter/subscribe', [ContactController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::post('/interest/submit', [ContactController::class, 'submitInterest'])->name('interest.submit');
Route::post('/storytelling-kit/submit', [ContactController::class, 'submitStorytellingKit'])->name('storytelling.submit');
Route::post('/sponsorship/submit', [ContactController::class, 'submitSponsorship'])->name('sponsorship.submit');

// Graceful redirects for legacy auth/admin endpoints
Route::any('/login', function () {
    return redirect('/');
})->name('login');

Route::any('/admin/{any?}', function () {
    return redirect('/');
})->where('any', '.*')->name('admin.dashboard');
