<?php

namespace App\Http\Controllers\AdminAuth;

use App\Events\AdminAuth\ForgetPasswordEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAuth\ForgetRequest;
use App\Http\Requests\AdminAuth\LoginRequest;
use App\Http\Requests\AdminAuth\ResetRequest;
use App\Models\PasswordResetToken;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Session;

class ResetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */
    /**
     * Show the application's forget form.
     *
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function showForgetForm()
    {
        return view('admin.auth.forget');
    }

    /**
     * forget action
     * @throws Exception
     */
    public function forget(ForgetRequest $request)
    {
        $count = User::query()
            ->where('email', $request->email)
            ->where('status', 'active')
            ->where('is_admin', 1)
            ->count();
        if ($count > 0) {
            $token = generateRandomVerificationCode();
            $user = User::query()->where('email', $request->email)->where('is_admin', 1)->first();
            $user_password_reset = PasswordResetToken::query()->where('user_id', $user->id)->first();
            if ($user_password_reset) {
                $lastRequest = $user_password_reset->token_request_at;
                if ($lastRequest !== null) {
                    $to = Carbon::parse($lastRequest);
                    $from = Carbon::now();
                    $diff_in_minutes = (int)$to->diffInMinutes($from);
                    if ($diff_in_minutes < 20) {
                        return ["result" => "error", "message" => admin('Sorry, you you must wait') . ' ' . (20 - $diff_in_minutes) . ' ' . admin('minutes before resend code')];
                    }
                    if ($user_password_reset->token_request_count === 3) {
                        $user_password_reset->token_request_count = 1;
                    } else {
                        $user_password_reset->token_request_count++;
                    }
                } else {
                    $user_password_reset->code_request_count = 1;
                }
                $user_password_reset->token = $token;
                $user_password_reset->token_request_at = Carbon::now();
                $user_password_reset->save();
            } else {
                PasswordResetToken::query()->create([
                    'user_id' => $user->id,
                    'token' => $token,
                    'token_request_at' => Carbon::now(),
                    'token_request_count' => 1,
                ]);
            }
            $user->refresh();
            // email send
//            event(new ForgetPasswordEvent($user));
            return ["result" => "ok", "message" => admin("Code Sent Successfully"), "url" => route('admin.reset', base64_encode($user->id))];
        } else {
            $return = ["result" => "error", "message" => admin("Account is not active")];
        }
        return $return;

    }

    /**
     * Show the application's reset form.
     * @param $base_64_id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function showResetForm($base_64_id)
    {
        return view('admin.auth.reset', ['id' => base64_decode($base_64_id)]);
    }

    /**
     * reset action
     * @throws Exception
     */
    public function reset(ResetRequest $request)
    {
        $user_password_reset = PasswordResetToken::query()
            ->where('user_id', $request->id)->first();
        if ($user_password_reset) {
            if ($user_password_reset->token === $request->token) {
                User::query()->where('id', $request->id)->update([
                    'password' => bcrypt($request->password),
                ]);
                return ["result" => "ok", "message" => admin("Reset Password Successfully"), "url" => route('admin.login')];
            } else {
                $return = ["result" => "error", "message" => admin("Code is wrong")];
            }
        } else {
            $return = ["result" => "error", "message" => admin("You don`t have access to this page")];
        }
        return $return;

    }

}
