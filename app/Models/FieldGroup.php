<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldGroup extends BaseModel
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $model->sort_order = $model->sort_order ?? 0;
        });
    }

    protected $table = "sections";

    protected $fillable = [
        "name",
        "description",
        "icon",
        "content_type_id",
        "field_ids",
        "sort_order",
        "is_active",
    ];

    protected $casts = [
        "field_ids" => "array",
        "is_active" => "boolean",
    ];

    public static $sortColumns = ["name", "content_type_id", "sort_order", "is_active"];

    public static $filterColumns = ["name"];

    public static function field_name(): string
    {
        return "name";
    }

    public function contentType(): BelongsTo
    {
        return $this->belongsTo(ContentType::class);
    }

    public function getFieldsAttribute()
    {
        if (empty($this->field_ids)) {
            return collect();
        }

        return CustomField::with("children.children.children")
            ->whereIn("id", $this->field_ids)
            ->orderByRaw("FIELD(id, " . implode(",", $this->field_ids) . ")")
            ->get();
    }

    public function getJsonSchema(): array
    {
        return [
            "name" => $this->name,
            "label" => $this->name,
            "description" => $this->description,
            "icon" => $this->icon,
            "fields" => $this->fields->map(fn($field) => $field->getJsonSchema())->toArray(),
        ];
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255"],
            "description" => ["nullable", "string"],
            "icon" => ["nullable", "string", "max:50"],
            "content_type_id" => ["required", "exists:content_types,id"],
            "field_ids" => ["nullable", "array"],
            "sort_order" => ["nullable", "integer"],
            "is_active" => ["boolean"],
        ];
    }
}
