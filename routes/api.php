<?php

use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\API\V1\CountryController;
use App\Http\Controllers\API\V1\CurrencyController;
use App\Http\Controllers\API\V1\FaqController;
use App\Http\Controllers\API\V1\PageController;
use App\Http\Controllers\API\V1\SettingController;
use App\Http\Controllers\API\V1\WalkthroughController;
use App\Http\Controllers\API\V1\ContactUsController;
use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Pages
    Route::get('pages/{key}', [PageController::class, 'page']);

    // Settings
    Route::get('settings', [SettingController::class, 'settings']);

    // FAQs
    Route::get('faqs', [FaqController::class, 'faqs']);

    // Walkthroughs
    Route::get('walkthroughs', [WalkthroughController::class, 'walkthroughs']);

    // Countries
    Route::get('countries', [CountryController::class, 'countries']);
    Route::get('phone_codes', [CountryController::class, 'phone_codes']);
    Route::get('cities/{country_id}', [CountryController::class, 'cities']);

    // Currencies
    Route::get('currencies', [CurrencyController::class, 'currencies']);

    // Categories
    Route::get('categories', [CategoryController::class, 'categories']);
    Route::get('sub_categories/{category_id}', [CategoryController::class, 'subCategories']);
    Route::get('extra_sub_categories/{sub_category_id}', [CategoryController::class, 'extraSubCategories']);

    // Contact Us
    Route::post('contact_us', [ContactUsController::class, 'contactUs']);

    // Authentication APIs
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('forget_password', [AuthController::class, 'forgetPassword']);
        Route::post('check_forget_code', [AuthController::class, 'checkForgetCode']);
        Route::post('reset_password', [AuthController::class, 'resetPassword']);
    });

    // Routes requiring authenticated user and locale set
    Route::middleware(['auth:api', 'setLocalLanguage'])->group(function () {

        // User APIs
        Route::prefix('user')->group(function () {
            Route::get('my_details', [UserController::class, 'myDetails']);
            Route::post('update_information', [UserController::class, 'updateInformation']);
            Route::get('send_mobile_activation', [UserController::class, 'sendMobileActivation']);
            Route::post('check_mobile_activation', [UserController::class, 'checkMobileActivation']);
            Route::get('send_email_activation', [UserController::class, 'sendEmailActivation']);
            Route::post('check_email_activation', [UserController::class, 'checkEmailActivation']);
            Route::post('logout', [UserController::class, 'logout']);
        });
    });
});
