<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\HigherOrderCollectionProxy;
use Laravel\Passport\HasApiTokens;

/**
 * @property mixed $main_language
 * @property mixed $status
 * @property HigherOrderCollectionProxy|mixed $is_admin
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Fillable array
     * @var string[]
     */
    protected $fillable = [
        'role_id', 'currency_id', 'country_id', 'phone_code_id',
        'first_name', 'last_name', 'email', 'email_verified', 'profile_image', 'password', 'is_admin',
        'mobile','mobile_verified', 'main_language', 'time_zone', 'status',
    ];

    /**
     * Hidden array
     * @var string[]
     */
    protected $hidden = [
        'password', 'remember_token', 'created_at', 'updated_at', 'deleted_at',
    ];

    /**
     * Append array
     * @var string[]
     */
    protected $appends = [
        'full_name', 'full_mobile_number', 'status_name',
    ];

    public function hasPermission($permissionKey): bool
    {
        if ($this->role_id === 1) return true;
        return $this->role()
            ->whereHas('permissions', function ($query) use ($permissionKey) {
                $query->where('key', $permissionKey);
            })
            ->exists();
    }

    /**
     * set language function
     * @return void
     */
    public function setLanguage(): void
    {
        $locale = $this->main_language ?? config("app.fallback_locale");
        App::setLocale($locale);
    }

    /**
     * Full Name attribute refactor value
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Full Mobile Number attribute refactor value
     * @return string
     */
    public function getFullMobileNumberAttribute(): string
    {
        if ($this->mobile == null || $this->mobile == 0 || trim($this->mobile) == '') {
            $this->mobile = '-';
        } else if ($this->phone_code == null) {
            return $this->mobile;
        } else {
            return $this->phone_code->code . '' . $this->mobile;
        }
        return '-';
    }

    /**
     * Profile image attribute refactor value
     * @param $value
     * @return string|null
     */
    public function getProfileImageAttribute($value): ?string
    {
        return !is_null($value) ? asset($value) : null;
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
     * Role related to user
     * @return BelongsTo
     */
    public function role(): belongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Currency related to user
     * @return BelongsTo
     */
    public function currency(): belongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Country related to user
     * @return BelongsTo
     */
    public function country(): belongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Phone code related to user
     * @return BelongsTo
     */
    public function phone_code(): belongsTo
    {
        return $this->belongsTo(CountryPhoneCode::class);
    }

    /**
     * Password Reset Token related to user
     * @return HasOne
     */
    public function passwordResetToken(): HasOne
    {
        return $this->hasOne(PasswordResetToken::class, 'user_id', 'id');
    }
}
