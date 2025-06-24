<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class SubCategory extends Model
{
    protected $fillable = [
        'category_id',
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
     * Accessor: Get localized name.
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
     * Accessor: Get full URL for image.
     */
    public function getImageAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }

    /**
     * Relationship: All extra sub categories related to this sub category.
     */
    public function extra_sub_categories(): HasMany
    {
        return $this->hasMany(ExtraSubCategory::class, 'sub_category_id');
    }

    /**
     * Relationship: Category related to this sub category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
