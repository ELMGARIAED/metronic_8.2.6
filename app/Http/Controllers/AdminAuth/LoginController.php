<?php

namespace App\Http\Controllers\AdminAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAuth\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */
    protected string $guard = 'admin';

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    public string $redirectTo = '/admin';

    /**
     * Show the application's login form.
     *
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }


    public function login(UpdateProfileRequest $request)
    {
        $count = User::query()
            ->where('email', $request->email)
            ->where('status',  'active')
            ->where('is_admin', 1)
            ->count();
        if ($count > 0) {
            if (auth()->guard('admin')->attempt(['email' => $request->email, 'password' => $request->password, 'status' => 'active', 'is_admin' => 1])) {
                $user = User::query()->where('email', $request->email)->where('is_admin' , 1)->first();
                $language = $user->main_language;
                $id = $user->id;
                Session::put('user_id', $id);
                Session::put('locale', $language);
                return ["result" => "ok", "message" => admin("Welcome back , Login Successfully"), "url" => route('admin.home')];
            }
            $return = ["result" => "error", "message" => admin("Password is not correct")];
        } else {
            $return = ["result" => "error", "message" => admin("Account is not active")];
        }
        return $return;

    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->guest(route('admin.login'));
    }

}
