<?php

use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/locale/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(400);
    }
    App::setLocale($locale);
    Session::put('locale', $locale);
    if (Session::get('user_id')) {
        User::query()->where('id', Session::get('user_id'))->update(['main_language' => $locale]);
    }
    return redirect()->back();
})->name('locale');

Route::group(['prefix' => 'admin'], function () {
    Route::get('/login', 'AdminAuth\LoginController@showLoginForm')->name('admin.login');
    Route::post('/login', 'AdminAuth\LoginController@login')->name('admin.doLogin');
    Route::get('/forget', 'AdminAuth\ResetController@showForgetForm')->name('admin.forget');
    Route::post('/forget', 'AdminAuth\ResetController@forget')->name('admin.doForget');
    Route::get('/reset/{base_64_id}', 'AdminAuth\ResetController@showResetForm')->name('admin.reset');
    Route::post('/reset', 'AdminAuth\ResetController@reset')->name('admin.doReset');
    Route::post('/logout', 'AdminAuth\LoginController@logout')->name('admin.logout');
});
Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('welcome');
})->name('login');

Route::get('/home', function () {
    return view('welcome');
});
