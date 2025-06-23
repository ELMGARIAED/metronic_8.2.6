<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsMobileActivation
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param  \Closure(Request): Response  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('api')->user();
        if ($user && !$user->mobile_verified) {
            return response()->json([
                'success' => false,
                'message' => api('Sorry, your mobile is not verified'),
                'status' => 422,
            ], 422);
        }
        return $next($request);
    }
}
