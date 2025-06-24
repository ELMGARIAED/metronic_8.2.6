<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class GeneralSetting extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'ar_description',
        'en_description',
        'ar_company_name',
        'en_company_name',
        'ar_address',
        'en_address',
        'mobile',
        'email',
        'fax',
        'telephone',
        'whatsapp',
        'viber',
        'snapchat',
        'facebook',
        'twitter',
        'instagram',
        'google',
        'linkedin',
        'application_commission',
        'app_logo',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'name',
        'description',
        'company_name',
        'address',
        'status_name',
    ];

    /**
     * Accessor: Get localized name.
     */
    public function getNameAttribute(): mixed
    {
        return $this->{App::getLocale() . '_name'};
    }

    /**
     * Accessor: Get localized description.
     */
    public function getDescriptionAttribute(): ?string
    {
        return $this->{App::getLocale() . '_description'};
    }

    /**
     * Accessor: Get localized company name.
     */
    public function getCompanyNameAttribute(): ?string
    {
        return $this->{App::getLocale() . '_company_name'};
    }

    /**
     * Accessor: Get localized address.
     */
    public function getAddressAttribute(): ?string
    {
        return $this->{App::getLocale() . '_address'};
    }

    /**
     * Accessor: Get human-readable status label.
     */
    public function getStatusNameAttribute(): string
    {
        return match ($this->status) {
            'active' => admin('active'),
            'inactive' => admin('inactive'),
            default => admin('Unknown Status'),
        };
    }

    /**
     * Accessor: Get full URL for app logo.
     */
    public function getAppLogoAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }
}
