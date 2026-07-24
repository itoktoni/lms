<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Field extends BaseModel
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $model->sort_order = $model->sort_order ?? 0;
        });
    }

    protected $fillable = [
        "name", "label", "type", "config", "rules", "is_required",
        "default_value", "sort_order", "parent_id", "mode", "min", "max",
        "collapsed", "sortable", "cloneable", "layouts", "type_id"
    ];

    protected $casts = [
        "config" => "array",
        "rules" => "array",
        "is_required" => "boolean",
        "layouts" => "array",
    ];

    protected $attributes = [
        "sort_order" => 0,
        "is_required" => false,
    ];

    public static $sortColumns = ["name", "label", "type", "is_required", "mode"];
    public static $filterColumns = ["name", "label", "type", "mode"];
    public static function field_name(): string { return "label"; }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Field::class, "parent_id");
    }

    public function children(): HasMany
    {
        return $this->hasMany(Field::class, "parent_id");
    }

    public static function getTypeOptions(): array
    {
        return [
            "text" => "Text",
            "textarea" => "Textarea",
            "wysiwyg" => "WYSIWYG",
            "number" => "Number",
            "email" => "Email",
            "url" => "URL",
            "date" => "Date",
            "boolean" => "Boolean",
            "select" => "Select",
            "radio" => "Radio",
            "checkbox" => "Checkbox",
            "image" => "Image",
            "gallery" => "Gallery",
            "file" => "File",
            "video" => "Video",
            "color" => "Color",
            "container" => "Container",
        ];
    }

    public static function getContainerModes(): array
    {
        return ["single", "multiple", "flexible"];
    }

    public function isContainerType(): bool
    {
        return !empty($this->mode) && in_array($this->mode, self::getContainerModes());
    }

    public function getLayouts(): array
    {
        return $this->layouts ?: [];
    }

    public function getJsonSchema(): array
    {
        $schema = [
            "name" => $this->name,
            "label" => $this->label,
            "type" => $this->type,
        ];

        if ($this->is_required) {
            $schema["required"] = true;
        }

        if (!empty($this->rules)) {
            $schema["rules"] = $this->rules;
        }

        if ($this->type === "select" && !empty($this->config["options"])) {
            $schema["options"] = $this->config["options"];
        }

        if ($this->mode === "flexible") {
            $schema["mode"] = "flexible";
            $schema["layouts"] = $this->getLayouts();
        }

        if (in_array($this->mode, ["multiple", "flexible"])) {
            $schema["min"] = $this->min;
            $schema["max"] = $this->max;
        }

        if ($this->isContainerType() && $this->children->isNotEmpty()) {
            $schema["fields"] = $this->children->map(fn($child) => $child->getJsonSchema())->toArray();
        }

        return $schema;
    }
}
