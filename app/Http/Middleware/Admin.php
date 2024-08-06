<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isAdmin = User::query()->where('id',Session::get('user_id'))->first()->is_admin;
        if($isAdmin == 1){
            return $next($request);
        }
        return redirect('/');
    }
}
