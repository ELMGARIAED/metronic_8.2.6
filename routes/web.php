<?php

use App\Http\Controllers\AdminAuth\LoginController;
use App\Http\Controllers\AdminAuth\ResetController;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// Locale switcher route
Route::get('/locale/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ar'])) {
        abort(400);
    }

    App::setLocale($locale);
    Session::put('locale', $locale);

    if (Session::has('user_id')) {
        User::query()->where('id', Session::get('user_id'))->update(['main_language' => $locale]);
    }

    return redirect()->back();
})->name('locale');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('doLogin');

    // Forget Password
    Route::get('/forget', [ResetController::class, 'showForgetForm'])->name('forget');
    Route::post('/forget', [ResetController::class, 'forget'])->name('doForget');

    // Reset Password
    Route::get('/reset/{base_64_id}', [ResetController::class, 'showResetForm'])->name('reset');
    Route::post('/reset', [ResetController::class, 'reset'])->name('doReset');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Public Pages
Route::view('/', 'welcome');
Route::view('/login', 'welcome')->name('login');
Route::view('/home', 'welcome');
