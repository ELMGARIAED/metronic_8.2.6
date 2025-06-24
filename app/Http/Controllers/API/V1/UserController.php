<?php

namespace App\Http\Controllers\API\V1;

use App\Events\API\UserEmailVerifiedEvent;
use App\Events\API\UserMobileVerifiedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\CheckEmailActivationRequest;
use App\Http\Requests\API\V1\CheckMobileActivationRequest;
use App\Http\Requests\API\V1\UpdateInformationRequest;
use App\Http\Resources\API\V1\UserResource;
use App\Models\CountryPhoneCode;
use App\Models\UserEmailVerification;
use App\Models\UserMobileVerification;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Show current authenticated user details.
     */
    public function my_details(): JsonResponse
    {
        $user = Auth::guard('api')->user();
        return $this->sendResponseApi(new UserResource($user), api('Data Returned Successfully'));
    }

    /**
     * Update authenticated user information.
     * @throws Exception
     */
    public function update_information(UpdateInformationRequest $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        $inputs = $request->only(['first_name', 'last_name', 'phone_code_id', 'email', 'mobile']);
        // Reset verification if email or mobile changed
        if ($user->email !== $inputs['email']) {
            $inputs['email_verified'] = 0;
        }
        if ($user->mobile !== $inputs['mobile']) {
            $inputs['mobile_verified'] = 0;
        }
        $inputs['currency_id'] = currentApiCurrency();
        $inputs['country_id'] = CountryPhoneCode::query()->findOrFail($inputs['phone_code_id'])->country_id;
        $inputs['main_language'] = currentApiLanguage();
        if ($request->hasFile('profile_image')) {
            $inputs['profile_image'] = uploadFileImage($request->file('profile_image'), 'users/members');
        }
        if ($password = $request->get('password')) {
            $inputs['password'] = bcrypt($password);
        }
        $user->update($inputs);
        $user->refresh();
        return $this->sendResponseApi(new UserResource($user), api('Account Updated Successfully'));
    }

    /**
     * Send mobile activation code.
     * @throws Exception
     */
    public function send_mobile_activation(): JsonResponse
    {
        return $this->sendVerificationCode(
            'mobile',
            UserMobileVerification::class,
            UserMobileVerifiedEvent::class,
            api('Mobile activated previously'),
            api('Activation Key Information Sent')
        );
    }

    /**
     * Check mobile activation code.
     * @throws Exception
     */
    public function check_mobile_activation(CheckMobileActivationRequest $request): JsonResponse
    {
        return $this->checkVerificationCode(
            'mobile',
            UserMobileVerification::class,
            $request['code'],
            api('Mobile activated previously'),
            api('Mobile activation successfully'),
            api('Sorry, your entered code is invalid, please enter the sent code')
        );
    }

    /**
     * Send email activation code.
     * @throws Exception
     */
    public function send_email_activation(): JsonResponse
    {
        return $this->sendVerificationCode(
            'email',
            UserEmailVerification::class,
            UserEmailVerifiedEvent::class,
            api('Email activated previously'),
            api('Activation Key Information Sent')
        );
    }

    /**
     * Check email activation code.
     * @throws Exception
     */
    public function check_email_activation(CheckEmailActivationRequest $request): JsonResponse
    {
        return $this->checkVerificationCode(
            'email',
            UserEmailVerification::class,
            $request['code'],
            api('Email activated previously'),
            api('Email activation successfully'),
            api('Sorry, your entered code is invalid, please enter the sent code')
        );
    }

    /**
     * Logout user by revoking their token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->token()->revoke();
        return $this->sendResponseApi(null, api('Logout Successfully'));
    }

    /**
     * General method to send verification code for mobile or email.
     *
     * @param string $type 'mobile' or 'email'
     * @param string $verificationModelClass Verification model class
     * @param string $eventClass Event class to trigger notification
     * @param string $alreadyVerifiedMessage Message if already verified
     * @param string $sentMessage Message after sending code
     * @return JsonResponse
     * @throws Exception
     */
    protected function sendVerificationCode(
        string $type,
        string $verificationModelClass,
        string $eventClass,
        string $alreadyVerifiedMessage,
        string $sentMessage
    ): JsonResponse {
        $user = Auth::guard('api')->user();
        $verifiedField = "{$type}_verified";
        if ($user->$verifiedField === 1) {
            return $this->sendResponseApi(null, $alreadyVerifiedMessage, 200);
        }
        $token = generateRandomVerificationCode();
        /** @var Model|null $verification */
        $verification = $verificationModelClass::where('user_id', $user->id)->first();
        if ($verification) {
            $lastRequest = $verification->token_request_at;
            if ($lastRequest !== null) {
                $minutesSinceLastRequest = Carbon::parse($lastRequest)->diffInMinutes(Carbon::now());
                if ($minutesSinceLastRequest < 20) {
                    return $this->sendErrorApi(
                        api('Sorry, you you must wait') . ' ' . (20 - $minutesSinceLastRequest) . ' ' . api('minutes before resend code'),
                        422
                    );
                }
                $verification->token_request_count = $verification->token_request_count === 3 ? 1 : $verification->token_request_count + 1;
            } else {
                $verification->token_request_count = 1;
            }
            $verification->token = $token;
            $verification->token_request_at = Carbon::now();
            $verification->save();
        } else {
            $verificationModelClass::create([
                'user_id' => $user->id,
                'token' => $token,
                'token_request_at' => Carbon::now(),
                'token_request_count' => 1,
            ]);
        }
        $user->refresh();
        event(new $eventClass($user));
        return $this->sendResponseApi(null, $sentMessage, 200);
    }

    /**
     * General method to check verification code for mobile or email.
     *
     * @param string $type 'mobile' or 'email'
     * @param string $verificationModelClass Verification model class
     * @param string $code Code to verify
     * @param string $alreadyVerifiedMessage Message if already verified
     * @param string $successMessage Message on success
     * @param string $errorMessage Message on failure
     * @return JsonResponse
     */
    protected function checkVerificationCode(
        string $type,
        string $verificationModelClass,
        string $code,
        string $alreadyVerifiedMessage,
        string $successMessage,
        string $errorMessage
    ): JsonResponse {
        $user = Auth::guard('api')->user();
        $verifiedField = "{$type}_verified";
        if ($user->$verifiedField === 1) {
            return $this->sendResponseApi(null, $alreadyVerifiedMessage, 200);
        }
        $verification = $verificationModelClass::where('user_id', $user->id)->first();
        if ($verification && $verification->token === $code) {
            $user->update([
                $verifiedField => 1,
            ]);
            return $this->sendResponseApi(null, $successMessage);
        }
        return $this->sendErrorApi($errorMessage, 422);
    }
}
