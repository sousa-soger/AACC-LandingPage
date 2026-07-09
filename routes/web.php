<?php

use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| The whole site is a single landing page. All of its content (business
| details, services, promotions) comes from config/site.php and
| config/promotions.php — edit those to update the page.
|
*/

// The landing page. No controller needed — it's a static view that reads
// from the config files.
Route::view('/', 'landing')->name('home');

// Contact/booking form submission (validated by StoreInquiryRequest).
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');
