<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Controller;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsEmailActivation
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('api')->check() ){
            $user = Auth::guard('api')->user();
            if ($user->email_verified === 0) {
                return response()->json([
                    'success' => false,
                    'message' => api('Sorry, your email is not verified'),
                    'status' => 422,
                ], 422);
            }
        }

        return $next($request);
    }
}
