<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolePermission extends Model
{
    protected $fillable = [
        'role_id',
        'permission_id',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'status_name',
    ];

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
     * Relationship: Role related to this role permission.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relationship: Permission related to this role permission.
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }
}
