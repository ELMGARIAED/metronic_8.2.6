<?php

namespace App\Http\Controllers\AdminAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAuth\LoginRequest;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Guard name used for admin authentication.
     */
    protected string $guard = 'admin';

    /**
     * Redirect path after login.
     */
    public string $redirectTo = '/admin';

    /**
     * Show the admin login form.
     *
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an admin login request.
     *
     * @param LoginRequest $request
     * @return array
     */
    public function login(LoginRequest $request): array
    {
        $user = User::query()
            ->where('email', $request->email)
            ->where('status', 'active')
            ->where('is_admin', 1)
            ->first();
        if (!$user) {
            return ["result" => "error", "message" => admin("Account is not active"),];
        }
        if (!Auth::guard($this->guard)->attempt([
            'email' => $request->email, 'password' => $request->password, 'status' => 'active', 'is_admin' => 1
        ])) {
            return ["result" => "error", "message" => admin("Password is not correct")];
        }
        // Store session data
        Session::put('user_id', $user->id);
        Session::put('locale', $user->main_language);
        return ["result" => "ok", "message" => admin("Welcome back, Login Successfully"), "url" => route('admin.home')];
    }

    /**
     * Log the user out and clear the session.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard($this->guard)->logout();
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->guest(route('admin.login'));
    }
}
