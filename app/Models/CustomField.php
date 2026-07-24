<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomField extends BaseModel
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $model->sort_order = $model->sort_order ?? 0;
        });
    }

    protected $table = "fields";
    protected $fillable = ["name","label","type","config","rules","is_required","default_value","sort_order","parent_id","mode","min","max","collapsed","sortable","cloneable","layouts","content_type_id"];
    protected $casts = ["config" => "array","rules" => "array","is_required" => "boolean","layouts" => "array"];
    protected $attributes = ["sort_order" => 0, "is_required" => false];
    public static $sortColumns = ["name", "label", "type", "is_required", "mode"];
    public static $filterColumns = ["name", "label", "type", "mode"];
    public static function field_name(): string { return "label"; }
    public function meta(): HasMany { return $this->hasMany(ContentMeta::class); }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(CustomField::class, "parent_id");
    }

    public function children(): HasMany
    {
        return $this->hasMany(CustomField::class, "parent_id");
    }

    public function contentType(): BelongsTo
    {
        return $this->belongsTo(Type::class, "content_type_id");
    }

    public function rules(): array
    {
        return [
            "label" => ["required", "string", "max:255"],
            "name" => ["required", "string", "max:255"],
            "type" => ["required", "string", "max:255"],
            "content_type_id" => ["nullable", "integer", "exists:types,id"],
            "default_value" => ["nullable", "string"],
            "is_required" => ["nullable", "boolean"],
            "sort_order" => ["nullable", "integer"],
            "mode" => ["nullable", "string", "in:single,multiple,flexible"],
            "min" => ["nullable", "integer", "min:0"],
            "max" => ["nullable", "integer", "min:1"],
            "rules" => ["nullable", "array"],
        ];
    }

    /**
     * Get available field types.
     */
    public static function getTypeOptions(): array
    {
        return [
            "text" => "Text",
            "textarea" => "Textarea",
            "wysiwyg" => "WYSIWYG (Bard)",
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

    /**
     * Get the modes that use child fields.
     */
    public static function getContainerModes(): array
    {
        return ["single", "multiple", "flexible"];
    }

    /**
     * Check if this field is a container type (has child fields).
     */
    public function isContainerType(): bool
    {
        return !empty($this->mode) && in_array($this->mode, self::getContainerModes());
    }

    /**
     * Get the layouts defined in config for flexible mode.
     */
    public function getLayouts(): array
    {
        return $this->layouts ?: [];
    }

    /**
     * Get the fields for a specific layout.
     */
    public function getLayoutFields($layoutName)
    {
        $layouts = $this->getLayouts();
        foreach ($layouts as $layout) {
            if ($layout["name"] === $layoutName) {
                return $layout["fields"] ?? [];
            }
        }
        return [];
    }

    /**
     * Get all container fields (including nested) for a content type.
     */
    public static function getContainerFieldsForContentType($contentType)
    {
        if ($contentType instanceof ContentType) {
            $contentType = $contentType;
        }
        return self::where("content_type_id", $contentType->id)
                   ->whereNotNull("mode")
                   ->where("parent_id", null)
                   ->with("children")
                   ->get();
    }

    /**
     * Get the JSON schema for this field (AI-friendly).
     */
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

        // Add options for select/radio/checkbox types
        if ($this->type === "select" && !empty($this->config["options"])) {
            $schema["options"] = $this->config["options"];
        }

        // Add layouts for flexible container mode
        if ($this->mode === "flexible") {
            $schema["mode"] = "flexible";
            $schema["layouts"] = $this->getLayouts();
        }

        // Add min/max for multiple/flexible modes
        if (in_array($this->mode, ["multiple", "flexible"])) {
            $schema["min"] = $this->min;
            $schema["max"] = $this->max;
        }

        // Add children for container types
        if ($this->isContainerType() && $this->children->isNotEmpty()) {
            $schema["fields"] = $this->children->map(fn($child) => $child->getJsonSchema())->toArray();
        }

        return $schema;
    }

    /**
     * Get select options - supports both flat and database sources.
     */
    public function getSelectOptions(): array
    {
        $options = [];
        
        // Flat options (static JSON)
        $flatOptions = $this->config["options"] ?? [];
        if (!empty($flatOptions)) {
            foreach ($flatOptions as $value => $label) {
                $options[] = ["value" => $value, "label" => $label];
            }
            return $options;
        }

        // Database source
        $dbSource = $this->config["database_source"] ?? null;
        if ($dbSource) {
            $modelClass = $dbSource["model"] ?? null;
            $labelColumn = $dbSource["label_column"] ?? "name";
            $valueColumn = $dbSource["value_column"] ?? "id";
            
            if ($modelClass && class_exists($modelClass)) {
                $records = $modelClass::all();
                foreach ($records as $record) {
                    $options[] = [
                        "value" => $record->{$valueColumn},
                        "label" => $record->{$labelColumn},
                    ];
                }
            }
        }

        return $options;
    }
}



