<?php

use App\Http\Controllers\API\TestController;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'API\V1', 'prefix' => '/v1/'], static function () {

    //pages
    Route::get('/pages/{key}', 'PageController@page');

    //settings
    Route::get('/settings', 'SettingController@settings');

    //faqs
    Route::get('/faqs', 'FaqController@faqs');

    //walkthroughs
    Route::get('/walkthroughs', 'WalkthroughController@walkthroughs');

    //countries
    Route::get('/countries', 'CountryController@countries');
    Route::get('/phone_codes', 'CountryController@phone_codes');
    Route::get('/cities/{country_id}', 'CountryController@cities');

    //currencies
    Route::get('/currencies', 'CurrencyController@currencies');

    //categories
    Route::get('/categories', 'CategoryController@categories');
    Route::get('/sub_categories/{category_id}', 'CategoryController@sub_categories');
    Route::get('/extra_sub_categories/{sub_category_id}', 'CategoryController@extra_sub_categories');

    //contact_us
    Route::post('/contact_us', 'ContactUsController@contact_us');

    // Authentication APIs
    Route::prefix('auth')->group(function () {
        Route::post('/register', 'AuthController@register');
        Route::post('/login', 'AuthController@login');
        Route::post('/forget_password', 'AuthController@forget_password');
        Route::post('/check_forget_code', 'AuthController@check_forget_code');
        Route::post('/reset_password', 'AuthController@reset_password');
    });
});
