<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    final public function index(): Application|Factory|View
    {
        return view('welcome');
    }
}
