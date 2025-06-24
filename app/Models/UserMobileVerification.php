<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMobileVerification extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'token_request_at',
        'token_request_count',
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
     * Relationship: User associated with this mobile verification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
