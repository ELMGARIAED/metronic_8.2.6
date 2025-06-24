<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Walkthrough extends Model
{
    protected $fillable = [
        'en_title',
        'ar_title',
        'en_description',
        'ar_description',
        'image',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'title',
        'description',
        'status_name',
    ];

    /**
     * Accessor: Get localized title.
     */
    public function getTitleAttribute(): mixed
    {
        return $this->{App::getLocale() . '_title'};
    }

    /**
     * Accessor: Get localized description.
     */
    public function getDescriptionAttribute(): ?string
    {
        return $this->{App::getLocale() . '_description'};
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
     * Accessor: Get full URL for image.
     */
    public function getImageAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }
}
