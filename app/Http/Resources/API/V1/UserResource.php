<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->resource->id,
            'first_name'    => $this->resource->first_name,
            'last_name'     => $this->resource->last_name,
            'full_name'     => $this->resource->full_name,
            'email'         => $this->resource->email,
            'mobile'        => $this->resource->mobile,
            'profile_image' => $this->resource->profile_image,
            'phone_code'    => new CountryPhoneCodeResource($this->resource->phone_code),
            'country'       => new CountryResource($this->resource->country),
            'currency'      => new CurrencyResource($this->resource->currency),
            'main_language' => $this->resource->main_language,
            'access_token'  => $this->when(isset($this->resource->access_token), $this->resource->access_token),
        ];
    }
}
