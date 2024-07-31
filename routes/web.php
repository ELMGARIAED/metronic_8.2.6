<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    App::setLocale($locale);
//    Session::put('locale', $locale);
//    if (Session::get('user_id')) {
//        \App\Model\User::where('id', Session::get('user_id'))->update(['main_language' => $locale]);
//    }
    return redirect()->back();
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test','TestController@index');
