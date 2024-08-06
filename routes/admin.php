<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['namespace' => 'Admin'], function () {
    Route::get('/', 'HomeController@home')->name('admin');
    Route::get('/home', 'HomeController@home')->name('home');

    // abort
    Route::get('/404', function () {
        return view('admin.errors.404');
    })->name('404');

    //profile
    Route::get('/profile/{user_id}', 'ProfileController@edit')->name('profile.edit');
    Route::post('/profile/update', 'ProfileController@update')->name('profile.update');

    //common
    Route::group(['prefix' => 'common'], function () {
        Route::get('/loadCurrencies', 'CommonController@loadCurrencies')->name('loadCurrencies');
        Route::get('/loadContinents', 'CommonController@loadCurrencies')->name('loadContinents');
        Route::get('/loadCountries', 'CommonController@loadCountries')->name('loadCountries');
        Route::get('/loadCountriesAll', 'CommonController@loadCountriesAll')->name('loadCountriesAll');
        Route::get('/loadPhoneCodes', 'CommonController@loadPhoneCodes')->name('loadPhoneCodes');
        Route::get('/loadPhoneCodesAll', 'CommonController@loadPhoneCodes')->name('loadPhoneCodesAll');
    });

});
