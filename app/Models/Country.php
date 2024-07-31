<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Country extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'continent_id', 'en_name', 'ar_name', 'flag_image', 'native_name', 'iso_code', 'status',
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
        'name', 'status_name',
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
     * Flag image attribute refactor value
     * @param $value
     * @return string|null
     */
    public function getFlagImageAttribute($value): ?string
    {
        return !is_null($value) ? asset($value) : null;
    }

    /**
     * Continent related to country
     * @return BelongsTo
     */
    public function continent(): belongsTo
    {
        return $this->belongsTo(Continent::class);
    }

    /**
     * All phone codes related to country
     * @return HasMany
     */
    public function phone_codes(): HasMany
    {
        return $this->hasMany(CountryPhoneCode::class, 'country_id', 'id');
    }

    /**
     * All cities related to country
     * @return HasMany
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class, 'country_id', 'id');
    }

    /**
     * All users related to country
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'country_id', 'id');
    }
}
