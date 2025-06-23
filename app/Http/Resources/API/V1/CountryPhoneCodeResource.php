<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryPhoneCodeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $country = $this->resource->country;
        return [
            'id'            => $this->resource->id,
            'code'          => $this->resource->code,
            'country_id'    => $country?->id,
            'country_name'  => $country?->name,
            'country_flag'  => $country?->flag_image,
        ];
    }
}
