<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class GeneralSetting extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'ar_name', 'en_name', 'ar_description', 'en_description', 'ar_company_name', 'en_company_name', 'ar_address', 'en_address',
        'mobile', 'email', 'fax', 'telephone', 'whatsapp', 'viber', 'snapchat', 'facebook', 'twitter', 'instagram', 'google', 'linkedin',
        'application_commission', 'app_logo', 'status',
    ];

    /**
     * Hidden array
     * @var string[]
     */
    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at',
    ];

    /**
     * Append array
     * @var string[]
     */
    protected $appends = [
        'name', 'description', 'company_name', 'address', 'status_name',
    ];

    /**
     * Name attribute refactor value
     * @return string|null
     */
    public function getNameAttribute(): mixed
    {
        return $this->{App::getLocale() . '_name'};
    }

    /**
     * Description attribute refactor value
     * @return string|null
     */
    public function getDescriptionAttribute(): ?string
    {
        return $this->{App::getLocale() . '_description'};
    }

    /**
     * Company name attribute refactor value
     * @return string|null
     */
    public function getCompanyNameAttribute(): ?string
    {
        return $this->{App::getLocale() . '_company_name'};
    }

    /**
     * Address attribute refactor value
     * @return string|null
     */
    public function getAddressAttribute(): ?string
    {
        return $this->{app()->getLocale() . '_address'};
    }

    /**
     * Status Name attribute refactor value
     * @return mixed
     */
    public function getStatusNameAttribute(): mixed
    {
        return match ($this->status) {
            'inactive' => admin('inactive'),
            'active' => admin('active'),
            default => admin('Unknown Status'),
        };
    }

    /**
     * App Logo attribute refactor value
     * @param $value
     * @return string|null
     */
    public function getAppLogoAttribute($value): ?string
    {
        return !is_null($value) ? asset($value) : null;
    }
}
