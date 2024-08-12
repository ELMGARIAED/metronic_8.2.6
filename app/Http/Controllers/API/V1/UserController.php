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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * my details function
     * @return JsonResponse
     */
    public function my_details(): JsonResponse
    {
        $data = Auth::guard('api')->user();
        return $this->sendResponseApi(new UserResource($data), api('Data Returned Successfully'));
    }

    /**
     * update user function
     * @param UpdateInformationRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function update_information(UpdateInformationRequest $request): JsonResponse
    {
        $data = Auth::guard('api')->user();
        $inputs = $request->only(['first_name', 'last_name', 'phone_code_id', 'email', 'mobile']);
        $inputs['email'] = $request['email'];
        if ($data->email !== $request['email']) {
            $inputs['email_verified'] = 0;
        }
        if ($data->mobile !== $request['mobile']) {
            $inputs['mobile_verified'] = 0;
        }
        $inputs['currency_id'] = currentApiCurrency();
        $inputs['country_id'] = CountryPhoneCode::query()->where('id', $request['phone_code_id'])->firstOrFail()->country_id;
        $inputs['main_language'] = currentApiLanguage();
        if ($request->file('profile_image', false)) {
            $profile_image = $request->file('profile_image');
            $inputs['profile_image'] = uploadFileImage($profile_image, 'users/members');
        }
        $password = $request->get('password', false);
        if ($password) {
            $inputs['password'] = bcrypt($password);
        }
        $data->update($inputs);
        $data->refresh();
        return $this->sendResponseApi(new UserResource($data), api('Account Updated Successfully'));
    }

    /**
     * send mobile activation function
     * @return JsonResponse
     * @throws Exception
     */
    public function send_mobile_activation(): JsonResponse
    {
        $user = Auth::guard('api')->user();
        if ($user->mobile_verified === 1) {
            return $this->sendResponseApi(null, api('Mobile activated previously'), 200);
        }
        $token = generateRandomVerificationCode();
        $user_mobile_verification = UserMobileVerification::query()->where('user_id', $user->id)->first();
        if ($user_mobile_verification) {
            $lastRequest = $user_mobile_verification->token_request_at;
            if ($lastRequest !== null) {
                $to = Carbon::parse($lastRequest);
                $from = Carbon::now();
                $diff_in_minutes = (int)$to->diffInMinutes($from);
                if ($diff_in_minutes < 20) {
                    return $this->sendErrorApi(api('Sorry, you you must wait') . ' ' . (20 - $diff_in_minutes) . ' ' . api('minutes before resend code'), 422);
                }
                if ($user_mobile_verification->token_request_count === 3) {
                    $user_mobile_verification->token_request_count = 1;
                } else {
                    $user_mobile_verification->token_request_count++;
                }
            } else {
                $user_mobile_verification->code_request_count = 1;
            }
            $user_mobile_verification->token = $token;
            $user_mobile_verification->token_request_at = Carbon::now();
            $user_mobile_verification->save();
        } else {
            UserMobileVerification::query()->create([
                'user_id' => $user->id,
                'token' => $token,
                'token_request_at' => Carbon::now(),
                'token_request_count' => 1,
            ]);
        }
        $user->refresh();
        // email send
        event(new UserMobileVerifiedEvent($user));
        return $this->sendResponseApi(null, api('Activation Key Information Sent'), 200);

    }

    /**
     * check mobile activation function
     * @param CheckMobileActivationRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function check_mobile_activation(CheckMobileActivationRequest $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        if ($user->mobile_verified === 1) {
            return $this->sendResponseApi(null, api('Mobile activated previously'), 200);
        }
        $user_mobile_verification = UserMobileVerification::query()->where('user_id', $user->id)->first();
        if ($user_mobile_verification) {
            if ($user_mobile_verification->token === $request['code']) {
                $user->update([
                    'mobile_verified' => 1,
                ]);
                return $this->sendResponseApi(null, api('Mobile activation successfully'));
            }
        }
        return $this->sendErrorApi(api('Sorry, your entered code is invalid, please enter the sent code'), 422);
    }


    /**
     * send email activation function
     * @return JsonResponse
     * @throws Exception
     */
    public function send_email_activation(): JsonResponse
    {
        $user = Auth::guard('api')->user();
        if ($user->email_verified === 1) {
            return $this->sendResponseApi(null, api('Email activated previously'), 200);
        }
        $token = generateRandomVerificationCode();
        $user_email_verification = UserEmailVerification::query()->where('user_id', $user->id)->first();
        if ($user_email_verification) {
            $lastRequest = $user_email_verification->token_request_at;
            if ($lastRequest !== null) {
                $to = Carbon::parse($lastRequest);
                $from = Carbon::now();
                $diff_in_minutes = (int)$to->diffInMinutes($from);
                if ($diff_in_minutes < 20) {
                    return $this->sendErrorApi(api('Sorry, you you must wait') . ' ' . (20 - $diff_in_minutes) . ' ' . api('minutes before resend code'), 422);
                }
                if ($user_email_verification->token_request_count === 3) {
                    $user_email_verification->token_request_count = 1;
                } else {
                    $user_email_verification->token_request_count++;
                }
            } else {
                $user_email_verification->code_request_count = 1;
            }
            $user_email_verification->token = $token;
            $user_email_verification->token_request_at = Carbon::now();
            $user_email_verification->save();
        } else {
            UserEmailVerification::query()->create([
                'user_id' => $user->id,
                'token' => $token,
                'token_request_at' => Carbon::now(),
                'token_request_count' => 1,
            ]);
        }
        $user->refresh();
        // email send
        event(new UserEmailVerifiedEvent($user));
        return $this->sendResponseApi(null, api('Activation Key Information Sent'), 200);

    }

    /**
     * check email activation function
     * @param CheckEmailActivationRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function check_email_activation(CheckEmailActivationRequest $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        if ($user->email_verified === 1) {
            return $this->sendResponseApi(null, api('Email activated previously'), 200);
        }
        $user_email_verification = UserEmailVerification::query()->where('user_id', $user->id)->first();
        if ($user_email_verification) {
            if ($user_email_verification->token === $request['code']) {
                $user->update([
                    'email_verified' => 1,
                ]);
                return $this->sendResponseApi(null, api('Email activation successfully'));
            }
        }
        return $this->sendErrorApi(api('Sorry, your entered code is invalid, please enter the sent code'), 422);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->token()->revoke();
        return $this->sendResponseApi(null, api('Logout Successfully'));
    }


}
