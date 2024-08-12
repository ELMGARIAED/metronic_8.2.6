<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $id
 * @property mixed $first_name
 * @property mixed $last_name
 * @property mixed $full_name
 * @property mixed $email
 * @property mixed $mobile
 * @property mixed $profile_image
 * @property mixed $phone_code
 * @property mixed $country
 * @property mixed $currency
 * @property mixed $main_language
 * @property mixed $access_token
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'profile_image' => $this->profile_image,
            'phone_code' => new CountryPhoneCodeResource($this->phone_code),
            'country' => new CountryResource($this->country),
            'currency' => new CurrencyResource($this->currency),
            'main_language' => $this->main_language,
            'access_token' => $this->when($this->access_token, $this->access_token),
        ];
    }
}
