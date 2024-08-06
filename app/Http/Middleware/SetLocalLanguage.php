<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocalLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('admin')->check() ){
            $user = Auth::guard('admin')->user();
            $locale = $user->main_language ;
            User::query()->where('id',$user->id)->firstOrFail()->update([
                'main_language' => $locale
            ]);
        }elseif(Auth::guard('api')->check() ){
            $user = Auth::guard('api')->user();
            $locale = isAPI()? request()->header('Accept-Language') : $user->main_language ;
            User::query()->where('id',$user->id)->firstOrFail()->update([
                'main_language' => $locale
            ]);
        }else{
            $locale = isAPI()? request()->header('Accept-Language') : (session('locale') ?  session('locale'): 'en') ;
        }

        if(!in_array($locale,['ar','en'])) $locale = 'en';
        App::setLocale($locale);
        return $next($request);
    }
}
