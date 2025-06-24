<?php

namespace App\Http\Controllers\API\V1;

use App\Events\API\ForgetPasswordEvent;
use App\Events\API\UserWelcomeEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\CheckForgetCodeRequest;
use App\Http\Requests\API\V1\ForgetRequest;
use App\Http\Requests\API\V1\LoginRequest;
use App\Http\Requests\API\V1\RegisterRequest;
use App\Http\Requests\API\V1\ResetPasswordRequest;
use App\Http\Resources\API\V1\UserResource;
use App\Models\CountryPhoneCode;
use App\Models\PasswordResetToken;
use App\Models\User;
use App\Models\UserEmailVerification;
use App\Models\UserMobileVerification;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Random\RandomException;

class AuthController extends Controller
{
    /**
     * Register a new user.
     * @throws Exception
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $inputs = $request->only(['first_name', 'last_name', 'phone_code_id', 'email', 'mobile']);
        $inputs['role_id'] = 2;
        $inputs['currency_id'] = currentApiCurrency();
        $inputs['country_id'] = CountryPhoneCode::query()->findOrFail($inputs['phone_code_id'])->country_id;
        $inputs['main_language'] = currentApiLanguage();
        $inputs['password'] = bcrypt($request['password']);
        $inputs['is_admin'] = 0;
        $inputs['email_verified'] = 0;
        $inputs['mobile_verified'] = 0;
        $user = User::query()->create($inputs);
        $this->createVerificationTokens($user->id);
        $user['access_token'] = $user->createToken('application')->accessToken;
        event(new UserWelcomeEvent($user));
        return $this->sendResponseApi(new UserResource($user), api('Register Successfully'));
    }

    /**
     * User login.
     * @throws Exception
     */
    public function login(LoginRequest $request): JsonResponse
    {
        if (auth()->attempt(['email' => $request->email, 'password' => $request->password, 'role_id' => 2])) {
            $user = Auth::user();
            if ($user->main_language !== currentApiLanguage()) {
                $user->update(['main_language' => currentApiLanguage()]);
            }
            if ($user->status === "inactive") {
                return $this->sendErrorApi(api('Account suspended'), 424);
            }
            $user['access_token'] = $user->createToken('application')->accessToken;
            return $this->sendResponseApi(new UserResource($user), api('Login Successfully'));
        }
        return $this->sendErrorApi(api('Password is not correct'), 422);
    }

    /**
     * Handle forget password request.
     * @throws Exception
     */
    public function forget_password(ForgetRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->email)
            ->where('status', 'active')
            ->where('role_id', 2)
            ->first();
        if (!$user) {
            return $this->sendErrorApi(api('Account suspended'), 424);
        }
        $token = generateRandomVerificationCode();
        $this->updateOrCreatePasswordResetToken($user->id, $token);
        event(new ForgetPasswordEvent($user));
        return $this->sendResponseApi(null, api('Recover Auth Key Information Sent'), 200);
    }

    /**
     * Check the forget password code.
     * @throws Exception
     */
    public function check_forget_code(CheckForgetCodeRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request['email'])->firstOrFail();
        $resetToken = PasswordResetToken::query()->where('user_id', $user->id)->first();
        if ($resetToken && $resetToken->token === $request['code']) {
            return $this->sendResponseApi(null, api('Authentication code is valid, you can reset your password'));
        }
        return $this->sendErrorApi(api('Sorry, your entered authentication code is invalid, please check you email and copy the sent code'), 422);
    }

    /**
     * Reset user password.
     * @throws Exception
     */
    public function reset_password(ResetPasswordRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request['email'])->firstOrFail();
        $resetToken = PasswordResetToken::query()->where('user_id', $user->id)->first();
        if ($resetToken && $resetToken->token === $request['code']) {
            $user->update(['password' => bcrypt($request['password'])]);
            return $this->sendResponseApi(null, api('Reset Password Successfully'));
        }
        return $this->sendErrorApi(api('Sorry, your entered authentication code is invalid, please check you email and copy the sent code'), 422);
    }

    /**
     * Create initial email and mobile verification tokens for new user.
     * @throws RandomException
     */
    protected function createVerificationTokens(int $userId): void
    {
        UserEmailVerification::query()->create([
            'user_id' => $userId,
            'token' => generateRandomVerificationCode(),
            'token_request_at' => Carbon::now(),
            'token_request_count' => 1,
        ]);

        UserMobileVerification::query()->create([
            'user_id' => $userId,
            'token' => generateRandomVerificationCode(),
            'token_request_at' => Carbon::now(),
            'token_request_count' => 1,
        ]);
    }

    /**
     * Update or create password reset token with cooldown.
     * @throws Exception
     */
    protected function updateOrCreatePasswordResetToken(int $userId, string $token): void
    {
        $resetToken = PasswordResetToken::query()->where('user_id', $userId)->first();
        if ($resetToken) {
            if ($resetToken->token_request_at !== null) {
                $minutesPassed = Carbon::parse($resetToken->token_request_at)->diffInMinutes(Carbon::now());
                if ($minutesPassed < 20) {
                    throw new Exception(api('Sorry, you you must wait') . ' ' . (20 - $minutesPassed) . ' ' . api('minutes before resend code'));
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
    }
}
