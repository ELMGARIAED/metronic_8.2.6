<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class RolePermission extends Model
{
    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'role_id', 'permission_id', 'status',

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
        'status_name',
    ];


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
     * role related to Role Permission
     * @return BelongsTo
     */
    public function role(): belongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * permission related to Role Permission
     * @return BelongsTo
     */
    public function permission(): belongsTo
    {
        return $this->belongsTo(Permission::class);
    }
}
