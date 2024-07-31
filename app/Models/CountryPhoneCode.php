<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CountryPhoneCode extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'country_id', 'code', 'status',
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
       'status_name',
    ];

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
     * Country related to Phone Code
     * @return BelongsTo
     */
    public function Country(): belongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * All users related to Phone Code
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'phone_code_id', 'id');
    }
}
