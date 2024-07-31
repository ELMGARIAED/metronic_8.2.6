<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\App;

class Currency extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'en_name', 'ar_name', 'iso', 'status',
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
     * Rate related to Currency
     * @return HasOne
     */
    public function rate(): HasOne
    {
        return $this->hasOne(CurrencyRate::class, 'currency_id', 'id');
    }

    /**
     * All users related to Currency
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'currency_id', 'id');
    }
}
