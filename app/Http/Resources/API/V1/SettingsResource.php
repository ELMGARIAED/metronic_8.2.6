<?php

namespace App\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $name
 * @property mixed $value
 * @property mixed $description
 * @property mixed $company_name
 * @property mixed $address
 * @property mixed $mobile
 * @property mixed $email
 * @property mixed $fax
 * @property mixed $telephone
 * @property mixed $whatsapp
 * @property mixed $viber
 * @property mixed $snapchat
 * @property mixed $facebook
 * @property mixed $twitter
 * @property mixed $instagram
 * @property mixed $google
 * @property mixed $linkedin
 * @property mixed $application_commission
 * @property mixed $app_logo
 */
class SettingsResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'company_name' => $this->company_name,
            'address' => $this->address,
            'mobile' => $this->mobile,
            'email' => $this->email,
//            'fax' => $this->fax,
//            'telephone' => $this->telephone,
//            'whatsapp' => $this->whatsapp,
//            'viber' => $this->viber,
//            'snapchat' => $this->snapchat,
//            'facebook' => $this->facebook,
//            'twitter' => $this->twitter,
//            'instagram' => $this->instagram,
//            'google' => $this->google,
//            'linkedin' => $this->linkedin,
            'app_logo' => $this->app_logo,
//            'app_commission' => $this->application_commission,
        ];
    }
}
