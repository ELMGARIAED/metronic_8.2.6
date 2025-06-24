<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\App;

class Currency extends Model
{
    protected $fillable = [
        'en_name',
        'ar_name',
        'iso',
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
     * Accessor: Get localized currency name.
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
     * Relationship: Current rate for the currency.
     */
    public function rate(): HasOne
    {
        return $this->hasOne(CurrencyRate::class, 'currency_id');
    }

    /**
     * Relationship: Users associated with this currency.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'currency_id');
    }
}
