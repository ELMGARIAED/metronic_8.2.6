<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Page extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'key','en_name', 'ar_name', 'ar_value', 'en_value', 'status',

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
        'name', 'value', 'status_name',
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
     * Value attribute refactor value
     * @return string|null
     */
    public function getValueAttribute(): ?string
    {
        return $this->{App::getLocale() . '_value'};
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
}
