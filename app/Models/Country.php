<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Country extends Model
{
    protected $fillable = [
        'continent_id',
        'en_name',
        'ar_name',
        'flag_image',
        'native_name',
        'iso_code',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'name',
        'status_name',
    ];

    /**
     * Accessor: Get localized country name.
     */
    public function getNameAttribute(): mixed
    {
        return $this->{App::getLocale() . '_name'};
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
     * Accessor: Get full asset path for flag image.
     */
    public function getFlagImageAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }

    /**
     * Relationship: Continent this country belongs to.
     */
    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class);
    }

    /**
     * Relationship: Phone codes for this country.
     */
    public function phone_codes(): HasMany
    {
        return $this->hasMany(CountryPhoneCode::class, 'country_id');
    }

    /**
     * Relationship: Cities within this country.
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class, 'country_id');
    }

    /**
     * Relationship: Users associated with this country.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'country_id');
    }
}
