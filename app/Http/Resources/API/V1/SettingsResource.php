<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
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
            'name'            => $this->resource->name,
            'description'     => $this->resource->description,
            'company_name'    => $this->resource->company_name,
            'address'         => $this->resource->address,
            'mobile'          => $this->resource->mobile,
            'email'           => $this->resource->email,
            // 'fax'             => $this->resource->fax,
            // 'telephone'       => $this->resource->telephone,
            // 'whatsapp'        => $this->resource->whatsapp,
            // 'viber'           => $this->resource->viber,
            // 'snapchat'        => $this->resource->snapchat,
            // 'facebook'        => $this->resource->facebook,
            // 'twitter'         => $this->resource->twitter,
            // 'instagram'       => $this->resource->instagram,
            // 'google'          => $this->resource->google,
            // 'linkedin'        => $this->resource->linkedin,
            'app_logo'        => $this->resource->app_logo,
            // 'application_commission' => $this->resource->application_commission,
        ];
    }
}
