<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocalLanguage
{
    /**
     * Handle an incoming request and set the application locale.
     *
     * @param Request $request
     * @param Closure(Request): Response $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $locale = $user->main_language;
            if ($user->main_language !== $locale) {
                $user->update(['main_language' => $locale]);
            }
        } elseif (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $headerLocale = $request->header('Accept-Language');
            $locale = isAPI() ? ($headerLocale ?: $user->main_language) : $user->main_language;
            if ($user->main_language !== $locale) {
                $user->update(['main_language' => $locale]);
            }
        } else {
            $sessionLocale = session('locale');
            $headerLocale = $request->header('Accept-Language');
            $locale = isAPI() ? ($headerLocale ?: 'en') : ($sessionLocale ?: 'en');
        }
        if (!in_array($locale, ['ar', 'en'])) {
            $locale = 'en';
        }
        App::setLocale($locale);
        return $next($request);
    }
}
