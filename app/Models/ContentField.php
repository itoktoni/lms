<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentField extends BaseModel
{
    protected $table = "content_fields";

    protected $fillable = [
        "content_entry_id",
        "custom_field_id",
        "value",
    ];

    public static $sortColumns = ["id"];
    public static $filterColumns = [];
    public static function field_name(): string { return "value"; }

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(Content::class, "content_entry_id");
    }

    public function customField(): BelongsTo
    {
        return $this->belongsTo(Field::class, "custom_field_id");
    }

    public function getValueAttribute($value)
    {
        $field = $this->field;
        if (!$field) {
            return $value;
        }
        if (in_array($field->type, ["select", "checkbox", "container"])) {
            $decoded = json_decode($value, true);
            return $decoded !== null ? $decoded : $value;
        }
        return $value;
    }

    public function setValueAttribute($value)
    {
        $field = $this->field;
        if ($field && in_array($field->type, ["select", "checkbox", "container"])) {
            $this->attributes["value"] = is_array($value) ? json_encode($value) : $value;
        } else {
            $this->attributes["value"] = $value;
        }
    }
}

