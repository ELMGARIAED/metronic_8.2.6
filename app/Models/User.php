<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Laravel\Passport\HasApiTokens;

/**
 * @property mixed $main_language
 * @property mixed $role
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'role_id',
        'currency_id',
        'country_id',
        'phone_code_id',
        'first_name',
        'last_name',
        'email',
        'email_verified',
        'profile_image',
        'password',
        'is_admin',
        'mobile',
        'mobile_verified',
        'main_language',
        'time_zone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'full_name',
        'full_mobile_number',
        'status_name',
    ];

    /**
     * Check if user has a specific permission by key.
     */
    public function hasPermission(string $permissionKey): bool
    {
        if ($this->role_id === 1) {
            return true; // Admin role has all permissions
        }

        return $this->role()
            ->whereHas('permissions', fn($query) => $query->where('key', $permissionKey))
            ->exists();
    }

    /**
     * Set the application locale to the user's main language or fallback.
     */
    public function setLanguage(): void
    {
        $locale = $this->main_language ?? config('app.fallback_locale');
        App::setLocale($locale);
    }

    /**
     * Get user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Get full mobile number with phone code prefix.
     */
    public function getFullMobileNumberAttribute(): string
    {
        if (empty(trim($this->mobile))) {
            return '-';
        }
        return ($this->phone_code?->code ?? '') . $this->mobile;
    }

    /**
     * Get full URL for profile image.
     */
    public function getProfileImageAttribute(?string $value): ?string
    {
        return $value ? asset($value) : null;
    }

    /**
     * Get human-readable status name.
     */
    public function getStatusNameAttribute(): string
    {
        return match ($this->status) {
            'active' => admin('active'),
            'inactive' => admin('inactive'),
            default => admin('Unknown Status'),
        };
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function phone_code(): BelongsTo
    {
        return $this->belongsTo(CountryPhoneCode::class);
    }

    public function passwordResetToken(): HasOne
    {
        return $this->hasOne(PasswordResetToken::class);
    }
}
