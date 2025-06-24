<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminContact extends Model
{
    protected $fillable = [
        'email',
        'subject',
        'content',
        'reply',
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
     * Accessor: Get human-readable status name.
     */
    public function getStatusNameAttribute(): string
    {
        return match ($this->status) {
            'active' => admin('active'),
            'inactive' => admin('inactive'),
            default => admin('Unknown Status'),
        };
    }
}
