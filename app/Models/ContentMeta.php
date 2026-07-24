<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentMeta extends BaseModel
{
    protected $table = 'content_fields';

    protected $fillable = [
        'content_entry_id',
        'custom_field_id',
        'value',
    ];

    public static $sortColumns = ['id'];

    public static $filterColumns = [];

    public static function field_name(): string
    {
        return 'value';
    }

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class);
    }

    public function customField(): BelongsTo
    {
        return $this->belongsTo(CustomField::class);
    }

    public function getValueAttribute($value)
    {
        $field = $this->customField;

        if (!$field) {
            return $value;
        }

        // Decode JSON for certain field types
        if (in_array($field->type, ['select', 'checkbox', 'repeater', 'group', 'container'])) {
            $decoded = json_decode($value, true);
            return $decoded !== null ? $decoded : $value;
        }

        return $value;
    }

    public function setValueAttribute($value)
    {
        // Encode to JSON for certain field types
        $field = $this->customField;

        if ($field && in_array($field->type, ['select', 'checkbox', 'repeater', 'group', 'container'])) {
            $this->attributes['value'] = is_array($value) ? json_encode($value) : $value;
        } else {
            $this->attributes['value'] = $value;
        }
    }
}
