<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use JsonException;
use Laravel\Scout\Searchable;

class Log extends Model
{
    use Searchable;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id', 'data_before', 'data_current', 'type',
        'model_type', 'model_id', 'ip',
        'country_id', 'country_code', 'city', 'region'
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'created_at', 'updated_at',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'type_name', 'model_type_name', 'title_before', 'title_current'
    ];

    /**
     * Accessor: Human-readable type name.
     */
    public function getTypeNameAttribute(): ?string
    {
        return match ($this->type) {
            'add'      => admin('Add'),
            'edit'     => admin('Edit'),
            'delete'   => admin('Delete'),
            'activate' => admin('Activate'),
            'disable'  => admin('Disable'),
            'accept'   => admin('Accept'),
            'reject'   => admin('Reject'),
            'reply'    => admin('Reply'),
            'try_login'=> admin('Try login'),
            'login'    => admin('Login'),
            default    => admin('Unknown Type'),
        };
    }

    /**
     * Accessor: Model class name (without namespace).
     */
    public function getModelTypeNameAttribute(): string
    {
        return class_basename($this->model_type);
    }

    /**
     * Relationship: User who triggered the log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Country associated with the log.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Accessor: Title from old data.
     *
     * @throws JsonException
     */
    public function getTitleBeforeAttribute(): ?string
    {
        return $this->data_before
            ? json_decode($this->data_before, false, 512, JSON_THROW_ON_ERROR)->display_name ?? null
            : null;
    }

    /**
     * Accessor: Title from current data.
     *
     * @throws JsonException
     */
    public function getTitleCurrentAttribute(): ?string
    {
        return $this->data_current
            ? json_decode($this->data_current, false, 512, JSON_THROW_ON_ERROR)->display_name ?? null
            : null;
    }

    /**
     * Scout: Define searchable fields.
     */
    public function searchableFields(): array
    {
        return ['title_before', 'title_current'];
    }

    /**
     * Scout: Get the indexable data for the search index.
     */
    public function toSearchableArray(): array
    {
        return [
            'title_before'  => $this->title_before,
            'title_current' => $this->title_current,
        ];
    }
}
