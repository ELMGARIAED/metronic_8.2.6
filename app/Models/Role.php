<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Role extends Model
{
    protected $fillable = [
        'en_name',
        'ar_name',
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
     * Accessor: Get localized role name.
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
     * Relationship: Permissions related to this role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    /**
     * Relationship: Users assigned to this role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
