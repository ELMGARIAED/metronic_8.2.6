<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class City extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'country_id', 'en_name', 'ar_name', 'status',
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
     * Country related to City
     * @return BelongsTo
     */
    public function Country(): belongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
