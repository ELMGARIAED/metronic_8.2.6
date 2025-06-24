<?php

namespace App\Http\Controllers\AdminAuth;

use App\Events\AdminAuth\ForgetPasswordEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAuth\ForgetRequest;
use App\Http\Requests\AdminAuth\ResetRequest;
use App\Models\PasswordResetToken;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

class ResetController extends Controller
{
    /**
     * Show the application's forget password form.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function showForgetForm()
    {
        return view('admin.auth.forget');
    }

    /**
     * Handle forget password request.
     * @throws Exception
     */
    public function forget(ForgetRequest $request): array
    {
        $user = User::query()
            ->where('email', $request->email)
            ->where('status', 'active')
            ->where('is_admin', 1)
            ->first();
        if (!$user) {
            return [
                "result" => "error",
                "message" => admin("Account is not active"),
            ];
        }
        $token = generateRandomVerificationCode();
        $response = $this->updateOrCreatePasswordResetToken($user->id, $token);
        if ($response !== true) {
            // response contains error message about cooldown
            return ["result" => "error", "message" => $response];
        }
        $user->refresh();
        // event(new ForgetPasswordEvent($user));
        return ["result" => "ok", "message" => admin("Code Sent Successfully"), "url" => route('admin.reset', base64_encode($user->id))];
    }

    /**
     * Show the application's reset password form.
     * @param string $base64Id
     * @return Factory|View|Application
     */
    public function showResetForm(string $base64Id)
    {
        return view('admin.auth.reset', ['id' => base64_decode($base64Id)]);
    }

    /**
     * Handle reset password action.
     * @throws Exception
     */
    public function reset(ResetRequest $request): array
    {
        $userPasswordReset = PasswordResetToken::query()->where('user_id', $request->id)->first();
        if (!$userPasswordReset) {
            return ["result" => "error", "message" => admin("You don`t have access to this page")];
        }
        if ($userPasswordReset->token !== $request->token) {
            return ["result" => "error", "message" => admin("Code is wrong")];
        }
        User::query()->where('id', $request->id)->update([
            'password' => bcrypt($request->password),
        ]);
        return ["result" => "ok", "message" => admin("Reset Password Successfully"), "url" => route('admin.login'),];
    }

    /**
     * Update or create password reset token with cooldown check.
     * Returns true on success or error message string on cooldown.
     */
    private function updateOrCreatePasswordResetToken(int $userId, string $token): bool|string
    {
        $resetToken = PasswordResetToken::query()->where('user_id', $userId)->first();
        if ($resetToken) {
            if ($resetToken->token_request_at !== null) {
                $minutesPassed = Carbon::parse($resetToken->token_request_at)->diffInMinutes(Carbon::now());
                if ($minutesPassed < 20) {
                    return admin('Sorry, you you must wait') . ' ' . (20 - $minutesPassed) . ' ' . admin('minutes before resend code');
                }
            }
            $resetToken->token_request_count = ($resetToken->token_request_count === 3) ? 1 : $resetToken->token_request_count + 1;
            $resetToken->token = $token;
            $resetToken->token_request_at = Carbon::now();
            $resetToken->save();
        } else {
            PasswordResetToken::query()->create([
                'user_id' => $userId,
                'token' => $token,
                'token_request_at' => Carbon::now(),
                'token_request_count' => 1,
            ]);
        }
        return true;
    }
}
