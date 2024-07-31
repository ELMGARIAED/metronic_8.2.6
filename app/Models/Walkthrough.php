<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Walkthrough extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'en_title','ar_title', 'en_description', 'ar_description',  'image', 'status',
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
        'title', 'description', 'status_name',
    ];

    /**
     * Title attribute refactor value
     * @return string|null
     */
    public function getTitleAttribute(): mixed
    {
        return $this->{App::getLocale() . '_title'};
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
     * Image attribute refactor value
     * @param $value
     * @return string|null
     */
    public function getImageAttribute($value): ?string
    {
        return !is_null($value) ? asset($value) : null;
    }
}
