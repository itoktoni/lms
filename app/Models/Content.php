<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends BaseModel
{
    use SoftDeletes;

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
    public static function field_name(): string { return "title"; }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, "content_type_id");
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, "author_id");
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_content_entry', 'content_entry_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'content_entry_tag', 'content_entry_id', 'tag_id');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
            'content_type_id' => ['nullable', 'integer'],
            'author_id' => ['nullable', 'integer'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'menu_order' => ['nullable', 'integer'],
            'meta' => ['nullable', 'array'],
        ];
    }

    // ponytail: ContentField model deleted — querying content_fields table directly.
    // If a proper ContentField model is recreated later, swap back to Eloquent.
    public function getMeta($fieldName)
    {
        $field = Field::where("name", $fieldName)->first();

        if (!$field) {
            return null;
        }

        $meta = \Illuminate\Support\Facades\DB::table('content_fields')
            ->where('content_entry_id', $this->id)
            ->where('custom_field_id', $field->id)
            ->first();

        return $meta ? $meta->value : $field->default_value;
    }

    public function getAllMeta(): array
    {
        $meta = [];
        $sections = $this->type?->sections()->where("is_active", true)->get() ?? collect();

        foreach ($sections as $section) {
            foreach ($section->fields as $field) {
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
            "type" => $this->type->slug ?? null,
        ];

        $meta = $this->meta ?? [];
        if (!empty($meta)) {
            $data["sections"] = $this->normalizeContainerMeta($meta);
        }

        return $data;
    }

    protected function normalizeContainerMeta(array $meta): array
    {
        $normalized = [];
        foreach ($meta as $key => $value) {
            if (str_starts_with($key, "_")) {
                continue;
            }
            if (is_array($value)) {
                $normalized[$key] = $this->addTypeToContainer($value);
            } else {
                $normalized[$key] = $value;
            }
        }
        return $normalized;
    }

    protected function addTypeToContainer(array $items): array
    {
        if (isset($items["_layout"])) {
            $items["_type"] = $items["_layout"];
            unset($items["_layout"]);
            return $items;
        }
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

    public function getBlueprintSchema(): array
    {
        $contentType = $this->type;
        if (!$contentType) {
            return [];
        }

        $sections = [];
        $fieldGroups = $contentType->sections()->where("is_active", true)->get();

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
}

