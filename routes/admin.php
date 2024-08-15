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
    Route::get('/profile/{user_id}', 'ProfileController@edit')->name('profile.edit')->middleware('permission:show_profile');
    Route::post('/profile/update', 'ProfileController@update')->name('profile.update')->middleware('permission:edit_profile');;

    //common
    Route::group(['prefix' => 'common'], function () {
        Route::get('/loadCurrencies', 'CommonController@loadCurrencies')->name('loadCurrencies');
        Route::get('/loadContinents', 'CommonController@loadContinents')->name('loadContinents');
        Route::get('/loadCountries', 'CommonController@loadCountries')->name('loadCountries');
        Route::get('/loadCountriesAll', 'CommonController@loadCountriesAll')->name('loadCountriesAll');
        Route::get('/loadPhoneCodes', 'CommonController@loadPhoneCodes')->name('loadPhoneCodes');
        Route::get('/loadPhoneCodesAll', 'CommonController@loadPhoneCodes')->name('loadPhoneCodesAll');
        Route::get('/loadAdminRoles', 'CommonController@loadAdminRoles')->name('loadAdminRoles');
    });

    // settings
    Route::group(['prefix' => 'settings'], function () {

        // general
        Route::group(['prefix' => 'general'], function () {
            Route::get('/', 'GeneralSettingsController@edit')->name('settings.general.edit')->middleware('permission:show_general_settings');
            Route::post('/update', 'GeneralSettingsController@update')->name('settings.general.update')->middleware('permission:edit_general_settings');
        });

        //pages
        Route::group(['prefix' => 'pages'], function () {
            Route::get('/edit/{id}', 'PagesController@edit')->name('settings.pages.edit')->middleware('permission:show_pages');
            Route::post('/pages/update', 'PagesController@update')->name('settings.pages.update')->middleware('permission:edit_pages');
        });

        // currencies
        Route::group(['prefix' => 'currencies'], function () {
            Route::get('/', 'CurrenciesController@index')->name('settings.currencies.index')->middleware('permission:show_currencies');
            Route::get('/load', 'CurrenciesController@load')->name('settings.currencies.load')->middleware('permission:show_currencies');
            Route::post('/delete', 'CurrenciesController@destroy')->name('settings.currencies.destroy')->middleware('permission:delete_currencies');
            Route::post('/disable', 'CurrenciesController@disable')->name('settings.currencies.disable')->middleware('permission:disable_currencies');
            Route::post('/activate', 'CurrenciesController@activate')->name('settings.currencies.activate')->middleware('permission:activate_currencies');
            Route::get('/create', 'CurrenciesController@create')->name('settings.currencies.create')->middleware('permission:add_currencies');
            Route::post('/store', 'CurrenciesController@store')->name('settings.currencies.store')->middleware('permission:add_currencies');
            Route::get('/edit/{id}', 'CurrenciesController@edit')->name('settings.currencies.edit')->middleware('permission:edit_currencies');
            Route::post('/update', 'CurrenciesController@update')->name('settings.currencies.update')->middleware('permission:edit_currencies');
        });

        // faqs
        Route::group(['prefix' => 'faqs'], function () {
            Route::get('/', 'FaqsController@index')->name('settings.faqs.index')->middleware('permission:show_faqs');
            Route::get('/load', 'FaqsController@load')->name('settings.faqs.load')->middleware('permission:show_faqs');
            Route::post('/delete', 'FaqsController@destroy')->name('settings.faqs.destroy')->middleware('permission:delete_faqs');
            Route::post('/disable', 'FaqsController@disable')->name('settings.faqs.disable')->middleware('permission:disable_faqs');
            Route::post('/activate', 'FaqsController@activate')->name('settings.faqs.activate')->middleware('permission:activate_faqs');
            Route::get('/create', 'FaqsController@create')->name('settings.faqs.create')->middleware('permission:add_faqs');
            Route::post('/store', 'FaqsController@store')->name('settings.faqs.store')->middleware('permission:add_faqs');
            Route::get('/edit/{id}', 'FaqsController@edit')->name('settings.faqs.edit')->middleware('permission:edit_faqs');
            Route::post('/update', 'FaqsController@update')->name('settings.faqs.update')->middleware('permission:edit_faqs');
        });

        // walkthroughs
        Route::group(['prefix' => 'walkthroughs'], function () {
            Route::get('/', 'WalkthroughsController@index')->name('settings.walkthroughs.index')->middleware('permission:show_walkthroughs');
            Route::get('/load', 'WalkthroughsController@load')->name('settings.walkthroughs.load')->middleware('permission:show_walkthroughs');
            Route::post('/delete', 'WalkthroughsController@destroy')->name('settings.walkthroughs.destroy')->middleware('permission:delete_walkthroughs');
            Route::post('/disable', 'WalkthroughsController@disable')->name('settings.walkthroughs.disable')->middleware('permission:disable_walkthroughs');
            Route::post('/activate', 'WalkthroughsController@activate')->name('settings.walkthroughs.activate')->middleware('permission:activate_walkthroughs');
            Route::get('/create', 'WalkthroughsController@create')->name('settings.walkthroughs.create')->middleware('permission:add_walkthroughs');
            Route::post('/store', 'WalkthroughsController@store')->name('settings.walkthroughs.store')->middleware('permission:add_walkthroughs');
            Route::get('/edit/{id}', 'WalkthroughsController@edit')->name('settings.walkthroughs.edit')->middleware('permission:edit_walkthroughs');
            Route::post('/update', 'WalkthroughsController@update')->name('settings.walkthroughs.update')->middleware('permission:edit_walkthroughs');
        });

    });

    // countries
    Route::group(['prefix' => 'countries'], function () {
        Route::get('/', 'CountriesController@index')->name('countries.index')->middleware('permission:show_countries');
        Route::get('/load', 'CountriesController@load')->name('countries.load')->middleware('permission:show_countries');
        Route::post('/delete', 'CountriesController@destroy')->name('countries.destroy')->middleware('permission:delete_countries');
        Route::post('/phoneCode/delete', 'CountriesController@destroyPhoneCode')->name('countries.destroyPhoneCode');
        Route::post('/disable', 'CountriesController@disable')->name('countries.disable')->middleware('permission:disable_countries');
        Route::post('/activate', 'CountriesController@activate')->name('countries.activate')->middleware('permission:activate_countries');
        Route::get('/create', 'CountriesController@create')->name('countries.create')->middleware('permission:add_countries');
        Route::post('/store', 'CountriesController@store')->name('countries.store')->middleware('permission:add_countries');
        Route::get('/edit/{id}', 'CountriesController@edit')->name('countries.edit')->middleware('permission:edit_countries');
        Route::post('/update', 'CountriesController@update')->name('countries.update')->middleware('permission:edit_countries');
    });

    // cities
    Route::group(['prefix' => 'cities'], function () {
        Route::get('/{country_id}', 'CitiesController@index')->name('cities.index')->middleware('permission:show_cities');
        Route::get('/{country_id}/load', 'CitiesController@load')->name('cities.load')->middleware('permission:show_cities');
        Route::post('/{country_id}/delete', 'CitiesController@destroy')->name('cities.destroy')->middleware('permission:delete_cities');
        Route::post('/{country_id}/disable', 'CitiesController@disable')->name('cities.disable')->middleware('permission:disable_cities');
        Route::post('/{country_id}/activate', 'CitiesController@activate')->name('cities.activate')->middleware('permission:activate_cities');
        Route::get('/{country_id}/create', 'CitiesController@create')->name('cities.create')->middleware('permission:add_cities');
        Route::post('/{country_id}/store', 'CitiesController@store')->name('cities.store')->middleware('permission:add_cities');
        Route::get('/{country_id}/edit/{id}', 'CitiesController@edit')->name('cities.edit')->middleware('permission:edit_cities');
        Route::post('/{country_id}/update', 'CitiesController@update')->name('cities.update')->middleware('permission:edit_cities');
    });

    // categories
    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', 'CategoriesController@index')->name('categories.index')->middleware('permission:show_categories');
        Route::get('/load', 'CategoriesController@load')->name('categories.load')->middleware('permission:show_categories');
        Route::post('/delete', 'CategoriesController@destroy')->name('categories.destroy')->middleware('permission:delete_categories');
        Route::post('/disable', 'CategoriesController@disable')->name('categories.disable')->middleware('permission:disable_categories');
        Route::post('/activate', 'CategoriesController@activate')->name('categories.activate')->middleware('permission:activate_categories');
        Route::get('/create', 'CategoriesController@create')->name('categories.create')->middleware('permission:add_categories');
        Route::post('/store', 'CategoriesController@store')->name('categories.store')->middleware('permission:add_categories');
        Route::get('/edit/{id}', 'CategoriesController@edit')->name('categories.edit')->middleware('permission:edit_categories');
        Route::post('/update', 'CategoriesController@update')->name('categories.update')->middleware('permission:edit_categories');
    });

    // sub_categories
    Route::group(['prefix' => 'sub_categories'], function () {
        Route::get('/{category_id}', 'SubCategoriesController@index')->name('sub_categories.index')->middleware('permission:show_sub_categories');
        Route::get('/{category_id}/load', 'SubCategoriesController@load')->name('sub_categories.load')->middleware('permission:show_sub_categories');
        Route::post('/{category_id}/delete', 'SubCategoriesController@destroy')->name('sub_categories.destroy')->middleware('permission:delete_sub_categories');
        Route::post('/{category_id}/disable', 'SubCategoriesController@disable')->name('sub_categories.disable')->middleware('permission:disable_sub_categories');
        Route::post('/{category_id}/activate', 'SubCategoriesController@activate')->name('sub_categories.activate')->middleware('permission:activate_sub_categories');
        Route::get('/{category_id}/create', 'SubCategoriesController@create')->name('sub_categories.create')->middleware('permission:add_sub_categories');
        Route::post('/{category_id}/store', 'SubCategoriesController@store')->name('sub_categories.store')->middleware('permission:add_sub_categories');
        Route::get('/{category_id}/edit/{id}', 'SubCategoriesController@edit')->name('sub_categories.edit')->middleware('permission:edit_sub_categories');
        Route::post('/{category_id}/update', 'SubCategoriesController@update')->name('sub_categories.update')->middleware('permission:edit_sub_categories');
    });

    // extra_sub_categories
    Route::group(['prefix' => 'extra_sub_categories'], function () {
        Route::get('/{category_id}/{sub_category_id}', 'ExtraSubCategoriesController@index')->name('extra_sub_categories.index')->middleware('permission:show_extra_sub_categories');
        Route::get('/{category_id}/{sub_category_id}/load', 'ExtraSubCategoriesController@load')->name('extra_sub_categories.load')->middleware('permission:show_extra_sub_categories');
        Route::post('/{category_id}/{sub_category_id}/delete', 'ExtraSubCategoriesController@destroy')->name('extra_sub_categories.destroy')->middleware('permission:delete_extra_sub_categories');
        Route::post('/{category_id}/{sub_category_id}/disable', 'ExtraSubCategoriesController@disable')->name('extra_sub_categories.disable')->middleware('permission:disable_extra_sub_categories');
        Route::post('/{category_id}/{sub_category_id}/activate', 'ExtraSubCategoriesController@activate')->name('extra_sub_categories.activate')->middleware('permission:activate_extra_sub_categories');
        Route::get('/{category_id}/{sub_category_id}/create', 'ExtraSubCategoriesController@create')->name('extra_sub_categories.create')->middleware('permission:add_extra_sub_categories');
        Route::post('/{category_id}/{sub_category_id}/store', 'ExtraSubCategoriesController@store')->name('extra_sub_categories.store')->middleware('permission:add_extra_sub_categories');
        Route::get('/{category_id}/{sub_category_id}/edit/{id}', 'ExtraSubCategoriesController@edit')->name('extra_sub_categories.edit')->middleware('permission:edit_extra_sub_categories');
        Route::post('/{category_id}/{sub_category_id}/update', 'ExtraSubCategoriesController@update')->name('extra_sub_categories.update')->middleware('permission:edit_extra_sub_categories');
    });

    // admin_contacts
    Route::group(['prefix' => 'admin_contacts'], function () {
        Route::get('/', 'AdminContactsController@index')->name('admin_contacts.index')->middleware('permission:show_admin_contacts');
        Route::get('/load', 'AdminContactsController@load')->name('admin_contacts.load')->middleware('permission:show_admin_contacts');
        Route::get('/details/{id}', 'AdminContactsController@show')->name('admin_contacts.show')->middleware('permission:show_extra_sub_categories');
        Route::post('/delete', 'AdminContactsController@destroy')->name('admin_contacts.destroy')->middleware('permission:delete_admin_contacts');
        Route::post('/disable', 'AdminContactsController@disable')->name('admin_contacts.disable')->middleware('permission:disable_admin_contacts');
        Route::post('/activate', 'AdminContactsController@activate')->name('admin_contacts.activate')->middleware('permission:activate_admin_contacts');
    });

    // users
    Route::group(['prefix' => 'users'], function () {

        // permissions
        Route::group(['prefix' => 'permissions'], function () {
            Route::get('/', 'PermissionsController@index')->name('users.permissions.index')->middleware('permission:show_permissions');
            Route::get('/load', 'PermissionsController@load')->name('users.permissions.load')->middleware('permission:show_permissions');
            Route::post('/delete', 'PermissionsController@destroy')->name('users.permissions.destroy')->middleware('permission:delete_permissions');
            Route::post('/disable', 'PermissionsController@disable')->name('users.permissions.disable')->middleware('permission:disable_permissions');
            Route::post('/activate', 'PermissionsController@activate')->name('users.permissions.activate')->middleware('permission:activate_permissions');
            Route::get('/create', 'PermissionsController@create')->name('users.permissions.create')->middleware('permission:add_permissions');
            Route::post('/store', 'PermissionsController@store')->name('users.permissions.store')->middleware('permission:add_permissions');
            Route::get('/edit/{id}', 'PermissionsController@edit')->name('users.permissions.edit')->middleware('permission:edit_permissions');
            Route::post('/update', 'PermissionsController@update')->name('users.permissions.update')->middleware('permission:edit_permissions');
        });

        // roles
        Route::group(['prefix' => 'roles'], function () {
            Route::get('/', 'RolesController@index')->name('users.roles.index')->middleware('permission:show_roles');
            Route::get('/load', 'RolesController@load')->name('users.roles.load')->middleware('permission:show_roles');
            Route::post('/delete', 'RolesController@destroy')->name('users.roles.destroy')->middleware('permission:delete_roles');
            Route::post('/disable', 'RolesController@disable')->name('users.roles.disable')->middleware('permission:disable_roles');
            Route::post('/activate', 'RolesController@activate')->name('users.roles.activate')->middleware('permission:activate_roles');
            Route::get('/create', 'RolesController@create')->name('users.roles.create')->middleware('permission:add_roles');
            Route::post('/store', 'RolesController@store')->name('users.roles.store')->middleware('permission:add_roles');
            Route::get('/edit/{id}', 'RolesController@edit')->name('users.roles.edit')->middleware('permission:edit_roles');
            Route::post('/update', 'RolesController@update')->name('users.roles.update')->middleware('permission:edit_roles');
        });

        // admins
        Route::group(['prefix' => 'admins'], function () {
            Route::get('/', 'AdminUsersController@index')->name('users.admins.index')->middleware('permission:show_admin_users');
            Route::get('/load', 'AdminUsersController@load')->name('users.admins.load')->middleware('permission:show_admin_users');
            Route::post('/delete', 'AdminUsersController@destroy')->name('users.admins.destroy')->middleware('permission:delete_admin_users');
            Route::post('/disable', 'AdminUsersController@disable')->name('users.admins.disable')->middleware('permission:disable_admin_users');
            Route::post('/activate', 'AdminUsersController@activate')->name('users.admins.activate')->middleware('permission:activate_admin_users');
            Route::get('/create', 'AdminUsersController@create')->name('users.admins.create')->middleware('permission:add_admin_users');
            Route::post('/store', 'AdminUsersController@store')->name('users.admins.store')->middleware('permission:add_admin_users');
            Route::get('/edit/{id}', 'AdminUsersController@edit')->name('users.admins.edit')->middleware('permission:edit_admin_users');
            Route::post('/update', 'AdminUsersController@update')->name('users.admins.update')->middleware('permission:edit_admin_users');
        });

        // members
        Route::group(['prefix' => 'members'], function () {
            Route::get('/', 'MemberController@index')->name('users.members.index')->middleware('permission:show_members');
            Route::get('/load', 'MemberController@load')->name('users.members.load')->middleware('permission:show_members');
            Route::post('/delete', 'MemberController@destroy')->name('users.members.destroy')->middleware('permission:delete_members');
            Route::post('/disable', 'MemberController@disable')->name('users.members.disable')->middleware('permission:disable_members');
            Route::post('/activate', 'MemberController@activate')->name('users.members.activate')->middleware('permission:activate_members');
            Route::get('/create', 'MemberController@create')->name('users.members.create')->middleware('permission:add_members');
            Route::post('/store', 'MemberController@store')->name('users.members.store')->middleware('permission:add_members');
            Route::get('/edit/{id}', 'MemberController@edit')->name('users.members.edit')->middleware('permission:edit_members');
            Route::post('/update', 'MemberController@update')->name('users.members.update')->middleware('permission:edit_members');
        });

    });

});
