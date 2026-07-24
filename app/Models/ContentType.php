<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ContentType extends BaseModel
{
    use SoftDeletes;

    protected $table = "types";

    protected $fillable = [
        "name",
        "slug",
        "type",
        "description",
        "supports",
        "is_active",
        "menu_position",
        "menu_icon",
    ];

    protected $casts = [
        "supports" => "array",
        "is_active" => "boolean",
    ];

    protected $attributes = [
        "type" => "custom",
    ];

    public static $sortColumns = ["name", "slug", "type", "is_active", "menu_position"];

    public static $filterColumns = ["name", "slug", "type", "is_active"];

    public static function field_name(): string
    {
        return "name";
    }

    public function field_name_column(): string
    {
        return $this->name;
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ContentEntry::class);
    }

    public function fieldGroups(): HasMany
    {
        return $this->hasMany(FieldGroup::class);
    }

    /**
     * Get available content type options.
     */
    public static function getTypeOptions(): array
    {
        return [
            "page" => "Page",
            "blog" => "Blog",
            "product" => "Product",
            "ecommerce" => "Ecommerce",
            "custom" => "Custom",
        ];
    }

    /**
     * Get available supports options.
     */
    public static function getSupportsOptions(): array
    {
        return [
            "title" => "Title",
            "slug" => "Slug",
            "excerpt" => "Excerpt",
            "featured_image" => "Featured Image",
            "status" => "Status",
            "author" => "Author",
        ];
    }

    /**
     * Boot method to auto-generate slug.
     */
    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlug($model->name, $model->id);
            }
        });

        static::updating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlug($model->name, $model->id);
            }
        });
    }

    /**
     * Generate unique slug from name.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where("slug", $slug)
            ->when($ignoreId, fn($q) => $q->where("id", "!=", $ignoreId))
            ->exists()) {
            $slug = $originalSlug . "-" . $counter++;
        }

        return $slug;
    }

    /**
     * Check if this content type has entries.
     */
    public function hasEntries(): bool
    {
        return $this->entries()->exists();
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255"],
            "slug" => ["nullable", "string", "max:255", "unique:types,slug," . ($this->id ?? "")],
            "type" => ["required", "string", "in:page,blog,product,ecommerce,custom"],
            "description" => ["nullable", "string"],
            "supports" => ["nullable", "array"],
            "supports.*" => ["string", "in:title,slug,excerpt,featured_image,status,author"],
            "is_active" => ["boolean"],
            "menu_position" => ["nullable", "integer"],
            "menu_icon" => ["nullable", "string", "max:50"],
        ];
    }
}

