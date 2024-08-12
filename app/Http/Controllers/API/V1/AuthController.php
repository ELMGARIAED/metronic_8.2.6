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
use JsonException;

class AuthController extends Controller
{
    /**
     * register new user function
     * @param RegisterRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $inputs = $request->only(['first_name', 'last_name', 'phone_code_id', 'email', 'mobile']);
        $inputs['role_id'] = 2;
        $inputs['currency_id'] = currentApiCurrency();
        $inputs['country_id'] = CountryPhoneCode::query()->where('id', $request['phone_code_id'])->firstOrFail()->country_id;
        $inputs['main_language'] = currentApiLanguage();
        $inputs['password'] = bcrypt($request['password']);
        $inputs['is_admin'] = 0;
        $inputs['email_verified'] = 0;
        $inputs['mobile_verified'] = 0;
        $user = User::query()->create($inputs);
        UserEmailVerification::query()->create([
            'user_id' => $user->id,
            'token' => generateRandomVerificationCode(4),
            'token_request_at' => Carbon::now(),
            'token_request_count' => 1,
        ]);
        UserMobileVerification::query()->create([
            'user_id' => $user->id,
            'token' => generateRandomVerificationCode(4),
            'token_request_at' => Carbon::now(),
            'token_request_count' => 1,
        ]);
        $user['access_token'] = $user->createToken('application')->accessToken;
        // email send
        event(new UserWelcomeEvent($user));
        return $this->sendResponseApi(new UserResource($user), api('Register Successfully'));
    }

    /**
     * user login function
     * @param LoginRequest $request
     * @return JsonResponse
     * @throws JsonException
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
     * forget password function
     * @param ForgetRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function forget_password(ForgetRequest $request): JsonResponse
    {
        $count = User::query()
            ->where('email', $request->email)
            ->where('status', 'active')
            ->where('role_id', 2)
            ->count();
        if ($count > 0) {
            $token = generateRandomVerificationCode();
            $user = User::query()->where('email', $request->email)->where('role_id', 2)->first();
            $user_password_reset = PasswordResetToken::query()->where('user_id', $user->id)->first();
            if ($user_password_reset) {
                $lastRequest = $user_password_reset->token_request_at;
                if ($lastRequest !== null) {
                    $to = Carbon::parse($lastRequest);
                    $from = Carbon::now();
                    $diff_in_minutes = (int)$to->diffInMinutes($from);
                    if ($diff_in_minutes < 20) {
                        return $this->sendErrorApi(api('Sorry, you you must wait') . ' ' . (20 - $diff_in_minutes) . ' ' . api('minutes before resend code'), 422);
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
            event(new ForgetPasswordEvent($user));
            return $this->sendResponseApi(null, api('Recover Auth Key Information Sent'), 200);
        }
        return $this->sendErrorApi(api('Account suspended'), 424);

    }

    /**
     * check forget code function
     * @param CheckForgetCodeRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function check_forget_code(CheckForgetCodeRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request['email'])->firstOrFail();
        $user_password_reset = PasswordResetToken::query()
            ->where('user_id', $user->id)->first();
        if ($user_password_reset) {
            if ($user_password_reset->token === $request['code']) {
                return $this->sendResponseApi(null, api('Authentication code is valid, you can reset your password'));
            }
        }
        return $this->sendErrorApi(api('Sorry, your entered authentication code is invalid, please check you email and copy the sent code'), 422);
    }

    /**
     * reset password function
     * @param ResetPasswordRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function reset_password(ResetPasswordRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request['email'])->firstOrFail();
        $user_password_reset = PasswordResetToken::query()
            ->where('user_id', $user->id)->first();
        if ($user_password_reset) {
            if ($user_password_reset->token === $request['code']) {
                $user->update(['password' => bcrypt($request['password'])]);
                return $this->sendResponseApi(null, api('Reset Password Successfully'));
            }
        }
        return $this->sendErrorApi(api('Sorry, your entered authentication code is invalid, please check you email and copy the sent code'), 422);
    }

}
