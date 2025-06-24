<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Category extends Model
{
    protected $fillable = [
        'en_name',
        'ar_name',
        'image',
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
     * Accessor: Get localized name based on current locale.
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
     * Accessor: Get full asset path for image.
     */
    public function getImageAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }

    /**
     * Relationship: Subcategories of this category.
     */
    public function sub_categories(): HasMany
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }
}
