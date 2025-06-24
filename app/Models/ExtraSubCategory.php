<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\App;

class ExtraSubCategory extends Model
{
    protected $fillable = [
        'sub_category_id',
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
     * Accessor: Get full URL for image attribute.
     */
    public function getImageAttribute($value): ?string
    {
        return $value ? asset($value) : null;
    }

    /**
     * Relationship: Belongs to sub category.
     */
    public function sub_category(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }
}
