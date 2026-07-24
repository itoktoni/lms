<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentEntry extends BaseModel
{
    use SoftDeletes;

    protected $table = "contents";

    protected $fillable = [
        "content_type_id",
        "title",
        "slug",
        "content",
        "excerpt",
        "status",
        "published_at",
        "author_id",
        "featured_image",
        "menu_order",
        "meta",
    ];

    protected $attributes = [
        "status" => "draft",
        "menu_order" => 0,
    ];

    protected $casts = [
        "published_at" => "datetime",
        "meta" => "array",
    ];

    protected $dates = [
        "published_at",
    ];

    public static $sortColumns = ["title", "slug", "status", "published_at"];

    public static $filterColumns = ["title", "slug", "status"];

    public static function field_name(): string
    {
        return "title";
    }

    public function contentType(): BelongsTo
    {
        return $this->belongsTo(ContentType::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, "author_id");
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function contentMeta(): HasMany
    {
        return $this->hasMany(ContentMeta::class);
    }

    public function getMeta($fieldName)
    {
        $field = CustomField::where("name", $fieldName)->first();

        if (!$field) {
            return null;
        }

        $meta = $this->contentMeta()->where("custom_field_id", $field->id)->first();

        return $meta ? $meta->value : $field->default_value;
    }

    public function setMeta($fieldName, $value)
    {
        $field = CustomField::where("name", $fieldName)->first();

        if (!$field) {
            return false;
        }

        return $this->contentMeta()->updateOrCreate(
            ["custom_field_id" => $field->id],
            ["value" => $value]
        );
    }

    public function getAllMeta(): array
    {
        $meta = [];
        $fieldGroups = $this->contentType->fieldGroups()->where("is_active", true)->get();

        foreach ($fieldGroups as $group) {
            foreach ($group->fields as $field) {
                $meta[$field->name] = $this->getMeta($field->name);
            }
        }

        return $meta;
    }

    public function scopePublished($query)
    {
        return $query->where("status", "published")
            ->whereNotNull("published_at")
            ->where("published_at", "<=", now());
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->status === "published" &&
               $this->published_at !== null &&
               $this->published_at <= now();
    }

    /**
     * Get normalized data including _type key for containers.
     */
    public function getNormalizedData(): array
    {
        $data = [
            "id" => $this->id,
            "title" => $this->title,
            "slug" => $this->slug,
            "content" => $this->content,
            "excerpt" => $this->excerpt,
            "status" => $this->status,
            "published_at" => $this->published_at?->toIso8601String(),
            "author_id" => $this->author_id,
            "featured_image" => $this->featured_image,
            "type" => $this->contentType->slug ?? null,
        ];

        // Normalize container fields with _type key
        $meta = $this->meta ?? [];
        if (!empty($meta)) {
            $data["sections"] = $this->normalizeContainerMeta($meta);
        }

        return $data;
    }

    /**
     * Normalize container meta with _type key for each item.
     */
    protected function normalizeContainerMeta(array $meta): array
    {
        $normalized = [];
        
        foreach ($meta as $key => $value) {
            // Skip internal keys
            if (str_starts_with($key, "_")) {
                continue;
            }

            if (is_array($value)) {
                // This is a container field - add _type key
                $normalized[$key] = $this->addTypeToContainer($value);
            } else {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }

    /**
     * Add _type key to container items recursively.
     */
    protected function addTypeToContainer(array $items): array
    {
        if (isset($items["_layout"])) {
            // Single flexible item with layout
            $items["_type"] = $items["_layout"];
            unset($items["_layout"]);
            return $items;
        }

        // Multiple items - add _type to each
        foreach ($items as &$item) {
            if (is_array($item)) {
                if (isset($item["_layout"])) {
                    $item["_type"] = $item["_layout"];
                    unset($item["_layout"]);
                }
                $item = $this->addTypeToContainer($item);
            }
        }

        return $items;
    }

    /**
     * Get the JSON schema blueprint for AI context.
     */
    public function getBlueprintSchema(): array
    {
        $contentType = $this->contentType;
        
        if (!$contentType) {
            return [];
        }

        $sections = [];
        $fieldGroups = $contentType->fieldGroups()->where("is_active", true)->get();

        foreach ($fieldGroups as $group) {
            $sections[$group->name] = $group->getJsonSchema();
        }

        return [
            "content_type" => $contentType->slug,
            "type" => $contentType->type,
            "supports" => $contentType->supports,
            "sections" => $sections,
        ];
    }

    /**
     * Validate meta data against field rules.
     */
    public function validateMeta(array $meta): array
    {
        $errors = [];
        
        $fieldGroups = $this->contentType->fieldGroups()->with("fields")->where("is_active", true)->get();
        
        foreach ($fieldGroups as $group) {
            foreach ($group->fields as $field) {
                $fieldName = $field->name;
                
                if ($field->is_required && (!isset($meta[$fieldName]) || $meta[$fieldName] === "")) {
                    $errors["meta.{$fieldName}"] = "The {$field->label} field is required.";
                }

                // Validate against custom rules
                if (!empty($field->rules) && isset($meta[$fieldName])) {
                    $fieldErrors = $this->validateFieldRules($field, $meta[$fieldName]);
                    $errors = array_merge($errors, $fieldErrors);
                }
            }
        }

        return $errors;
    }

    /**
     * Validate field value against custom rules.
     */
    protected function validateFieldRules(CustomField $field, $value): array
    {
        $errors = [];
        $rules = $field->rules;

        foreach ($rules as $rule) {
            if ($rule === "required" && (empty($value) && $value !== "0")) {
                $errors["meta.{$field->name}"] = "The {$field->label} field is required.";
            }

            if (str_starts_with($rule, "max:")) {
                $maxLength = (int) str_replace("max:", "", $rule);
                if (is_string($value) && strlen($value) > $maxLength) {
                    $errors["meta.{$field->name}"] = "The {$field->label} must not exceed {$maxLength} characters.";
                }
            }

            if (str_starts_with($rule, "min:")) {
                $minLength = (int) str_replace("min:", "", $rule);
                if (is_string($value) && strlen($value) < $minLength) {
                    $errors["meta.{$field->name}"] = "The {$field->label} must be at least {$minLength} characters.";
                }
            }

            if (str_starts_with($rule, "regex:")) {
                $pattern = str_replace("regex:", "", $rule);
                if (is_string($value) && !preg_match($pattern, $value)) {
                    $errors["meta.{$field->name}"] = "The {$field->label} format is invalid.";
                }
            }
        }

        return $errors;
    }
}

