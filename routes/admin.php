<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    HomeController,
    ProfileController,
    CommonController,
    GeneralSettingsController,
    PagesController,
    CurrenciesController,
    FaqsController,
    WalkthroughsController,
    CountriesController,
    CitiesController,
    CategoriesController,
    SubCategoriesController,
    ExtraSubCategoriesController,
    AdminContactsController,
    PermissionsController,
    RolesController,
    AdminUsersController,
    MemberController,
    LogsController,
};

Route::name('admin.')->group(function () {

    // Home
    Route::get('/', [HomeController::class, 'home'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'home'])->name('home');

    // 404
    Route::view('/404', 'admin.errors.404')->name('404');

    // Profile
    Route::middleware('permission:show_profile')->get('/profile/{user_id}', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::middleware('permission:edit_profile')->post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Common
    Route::prefix('common')->controller(CommonController::class)->group(function () {
        Route::get('/loadCurrencies', 'loadCurrencies')->name('loadCurrencies');
        Route::get('/loadContinents', 'loadContinents')->name('loadContinents');
        Route::get('/loadCountries', 'loadCountries')->name('loadCountries');
        Route::get('/loadCountriesAll', 'loadCountriesAll')->name('loadCountriesAll');
        Route::get('/loadPhoneCodes', 'loadPhoneCodes')->name('loadPhoneCodes');
        Route::get('/loadPhoneCodesAll', 'loadPhoneCodesAll')->name('loadPhoneCodesAll');
        Route::get('/loadAdminRoles', 'loadAdminRoles')->name('loadAdminRoles');
        Route::get('/loadAdminsWithEditors', 'loadAdminsWithEditors')->name('loadAdminsWithEditors');
        Route::get('/loadModelTypes', 'loadModelTypes')->name('loadModelTypes');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {

        // General Settings
        Route::prefix('general')->name('general.')->controller(GeneralSettingsController::class)->group(function () {
            Route::middleware('permission:show_general_settings')->get('/', 'edit')->name('edit');
            Route::middleware('permission:edit_general_settings')->post('/update', 'update')->name('update');
        });

        // Pages
        Route::prefix('pages')->name('pages.')->controller(PagesController::class)->group(function () {
            Route::middleware('permission:show_pages')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_pages')->post('/update', 'update')->name('update');
        });

        // Currencies
        Route::prefix('currencies')->name('currencies.')->controller(CurrenciesController::class)->group(function () {
            Route::middleware('permission:show_currencies')->get('/', 'index')->name('index');
            Route::middleware('permission:show_currencies')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_currencies')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_currencies')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_currencies')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_currencies')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_currencies')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_currencies')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_currencies')->post('/update', 'update')->name('update');
        });

        // FAQs
        Route::prefix('faqs')->name('faqs.')->controller(FaqsController::class)->group(function () {
            Route::middleware('permission:show_faqs')->get('/', 'index')->name('index');
            Route::middleware('permission:show_faqs')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_faqs')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_faqs')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_faqs')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_faqs')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_faqs')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_faqs')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_faqs')->post('/update', 'update')->name('update');
        });

        // Walkthroughs
        Route::prefix('walkthroughs')->name('walkthroughs.')->controller(WalkthroughsController::class)->group(function () {
            Route::middleware('permission:show_walkthroughs')->get('/', 'index')->name('index');
            Route::middleware('permission:show_walkthroughs')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_walkthroughs')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_walkthroughs')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_walkthroughs')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_walkthroughs')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_walkthroughs')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_walkthroughs')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_walkthroughs')->post('/update', 'update')->name('update');
        });
    });

    // Countries
    Route::prefix('countries')->name('countries.')->controller(CountriesController::class)->group(function () {
        Route::middleware('permission:show_countries')->get('/', 'index')->name('index');
        Route::middleware('permission:show_countries')->get('/load', 'load')->name('load');
        Route::middleware('permission:delete_countries')->post('/delete', 'destroy')->name('destroy');
        Route::post('/phoneCode/delete', 'destroyPhoneCode')->name('destroyPhoneCode');
        Route::middleware('permission:disable_countries')->post('/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_countries')->post('/activate', 'activate')->name('activate');
        Route::middleware('permission:add_countries')->get('/create', 'create')->name('create');
        Route::middleware('permission:add_countries')->post('/store', 'store')->name('store');
        Route::middleware('permission:edit_countries')->get('/edit/{id}', 'edit')->name('edit');
        Route::middleware('permission:edit_countries')->post('/update', 'update')->name('update');
    });

    // Cities
    Route::prefix('cities')->name('cities.')->controller(CitiesController::class)->group(function () {
        Route::middleware('permission:show_cities')->get('/{country_id}', 'index')->name('index');
        Route::middleware('permission:show_cities')->get('/{country_id}/load', 'load')->name('load');
        Route::middleware('permission:delete_cities')->post('/{country_id}/delete', 'destroy')->name('destroy');
        Route::middleware('permission:disable_cities')->post('/{country_id}/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_cities')->post('/{country_id}/activate', 'activate')->name('activate');
        Route::middleware('permission:add_cities')->get('/{country_id}/create', 'create')->name('create');
        Route::middleware('permission:add_cities')->post('/{country_id}/store', 'store')->name('store');
        Route::middleware('permission:edit_cities')->get('/{country_id}/edit/{id}', function ($country_id, $id) {
            return app(CitiesController::class)->edit($id);
        })->name('edit');
        Route::middleware('permission:edit_cities')->post('/{country_id}/update', 'update')->name('update');
    });

    // Categories
    Route::prefix('categories')->name('categories.')->controller(CategoriesController::class)->group(function () {
        Route::middleware('permission:show_categories')->get('/', 'index')->name('index');
        Route::middleware('permission:show_categories')->get('/load', 'load')->name('load');
        Route::middleware('permission:delete_categories')->post('/delete', 'destroy')->name('destroy');
        Route::middleware('permission:disable_categories')->post('/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_categories')->post('/activate', 'activate')->name('activate');
        Route::middleware('permission:add_categories')->get('/create', 'create')->name('create');
        Route::middleware('permission:add_categories')->post('/store', 'store')->name('store');
        Route::middleware('permission:edit_categories')->get('/edit/{id}', 'edit')->name('edit');
        Route::middleware('permission:edit_categories')->post('/update', 'update')->name('update');
    });

    // Sub Categories
    Route::prefix('sub_categories')->name('sub_categories.')->controller(SubCategoriesController::class)->group(function () {
        Route::middleware('permission:show_sub_categories')->get('/{category_id}', 'index')->name('index');
        Route::middleware('permission:show_sub_categories')->get('/{category_id}/load', 'load')->name('load');
        Route::middleware('permission:delete_sub_categories')->post('/{category_id}/delete', 'destroy')->name('destroy');
        Route::middleware('permission:disable_sub_categories')->post('/{category_id}/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_sub_categories')->post('/{category_id}/activate', 'activate')->name('activate');
        Route::middleware('permission:add_sub_categories')->get('/{category_id}/create', 'create')->name('create');
        Route::middleware('permission:add_sub_categories')->post('/{category_id}/store', 'store')->name('store');
        Route::middleware('permission:edit_sub_categories')->get('/{category_id}/edit/{id}', function ($category_id, $id) {
            return app(SubCategoriesController::class)->edit($id);
        })->name('edit');
        Route::middleware('permission:edit_sub_categories')->post('/{category_id}/update', 'update')->name('update');
    });

    // Extra Sub Categories
    Route::prefix('extra_sub_categories')->name('extra_sub_categories.')->controller(ExtraSubCategoriesController::class)->group(function () {
        Route::middleware('permission:show_extra_sub_categories')->get('/{category_id}/{sub_category_id}', 'index')->name('index');
        Route::middleware('permission:show_extra_sub_categories')->get('/{category_id}/{sub_category_id}/load', 'load')->name('load');
        Route::middleware('permission:delete_extra_sub_categories')->post('/{category_id}/{sub_category_id}/delete', 'destroy')->name('destroy');
        Route::middleware('permission:disable_extra_sub_categories')->post('/{category_id}/{sub_category_id}/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_extra_sub_categories')->post('/{category_id}/{sub_category_id}/activate', 'activate')->name('activate');
        Route::middleware('permission:add_extra_sub_categories')->get('/{category_id}/{sub_category_id}/create', 'create')->name('create');
        Route::middleware('permission:add_extra_sub_categories')->post('/{category_id}/{sub_category_id}/store', 'store')->name('store');
        Route::middleware('permission:edit_extra_sub_categories')->get('/{category_id}/{sub_category_id}/edit/{id}', function ($category_id,$sub_category_id, $id) {
            return app(ExtraSubCategoriesController::class)->edit($id);
        })->name('edit');
        Route::middleware('permission:edit_extra_sub_categories')->post('/{category_id}/{sub_category_id}/update', 'update')->name('update');
    });

    // Admin Contacts
    Route::prefix('admin_contacts')->name('admin_contacts.')->controller(AdminContactsController::class)->group(function () {
        Route::middleware('permission:show_admin_contacts')->get('/', 'index')->name('index');
        Route::middleware('permission:show_admin_contacts')->get('/load', 'load')->name('load');
        Route::middleware('permission:show_extra_sub_categories')->get('/details/{id}', 'show')->name('show');
        Route::middleware('permission:delete_admin_contacts')->post('/delete', 'destroy')->name('destroy');
        Route::middleware('permission:disable_admin_contacts')->post('/disable', 'disable')->name('disable');
        Route::middleware('permission:activate_admin_contacts')->post('/activate', 'activate')->name('activate');
    });

    // Users
    Route::prefix('users')->name('users.')->group(function () {

        // Permissions
        Route::prefix('permissions')->name('permissions.')->controller(PermissionsController::class)->group(function () {
            Route::middleware('permission:show_permissions')->get('/', 'index')->name('index');
            Route::middleware('permission:show_permissions')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_permissions')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_permissions')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_permissions')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_permissions')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_permissions')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_permissions')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_permissions')->post('/update', 'update')->name('update');
        });

        // Roles
        Route::prefix('roles')->name('roles.')->controller(RolesController::class)->group(function () {
            Route::middleware('permission:show_roles')->get('/', 'index')->name('index');
            Route::middleware('permission:show_roles')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_roles')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_roles')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_roles')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_roles')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_roles')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_roles')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_roles')->post('/update', 'update')->name('update');
        });

        // Admins
        Route::prefix('admins')->name('admins.')->controller(AdminUsersController::class)->group(function () {
            Route::middleware('permission:show_admin_users')->get('/', 'index')->name('index');
            Route::middleware('permission:show_admin_users')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_admin_users')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_admin_users')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_admin_users')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_admin_users')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_admin_users')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_admin_users')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_admin_users')->post('/update', 'update')->name('update');
        });

        // Members
        Route::prefix('members')->name('members.')->controller(MemberController::class)->group(function () {
            Route::middleware('permission:show_members')->get('/', 'index')->name('index');
            Route::middleware('permission:show_members')->get('/load', 'load')->name('load');
            Route::middleware('permission:delete_members')->post('/delete', 'destroy')->name('destroy');
            Route::middleware('permission:disable_members')->post('/disable', 'disable')->name('disable');
            Route::middleware('permission:activate_members')->post('/activate', 'activate')->name('activate');
            Route::middleware('permission:add_members')->get('/create', 'create')->name('create');
            Route::middleware('permission:add_members')->post('/store', 'store')->name('store');
            Route::middleware('permission:edit_members')->get('/edit/{id}', 'edit')->name('edit');
            Route::middleware('permission:edit_members')->post('/update', 'update')->name('update');
        });

    });

    // Logs
    Route::prefix('logs')->name('logs.')->controller(LogsController::class)->group(function () {
        Route::middleware('permission:show_logs')->get('/', 'index')->name('index');
        Route::middleware('permission:show_logs')->get('/load', 'load')->name('load');
        Route::middleware('permission:show_logs')->get('/view/{id}', 'view')->name('view');
        Route::middleware('permission:delete_logs')->post('/delete', 'destroy')->name('destroy');
        Route::middleware('permission:show_login_logs')->get('/logins', 'logins')->name('logins');
        Route::middleware('permission:show_login_logs')->get('/load_logins', 'load_logins')->name('load_logins');
    });
});
