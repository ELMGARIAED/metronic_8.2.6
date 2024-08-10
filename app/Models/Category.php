<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Category extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'en_name','ar_name', 'image', 'status',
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
     * Title attribute refactor value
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
     * Image attribute refactor value
     * @param $value
     * @return string|null
     */
    public function getImageAttribute($value): ?string
    {
        return !is_null($value) ? asset($value) : null;
    }

    /**
     * All sub categories related to category
     * @return HasMany
     */
    public function sub_categories(): HasMany
    {
        return $this->hasMany(SubCategory::class, 'category_id', 'id');
    }
}
