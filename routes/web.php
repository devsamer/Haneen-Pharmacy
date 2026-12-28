
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MedicineController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/offers', "offers")->name('offers');

Route::resource('medicines', MedicineController::class)
    ->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('404', [], 404);
});
