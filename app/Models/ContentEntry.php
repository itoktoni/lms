<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentEntry extends BaseModel
{
    // use SoftDeletes;

    protected $fillable = [
        'content_type_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'status',
        'published_at',
        'author_id',
        'featured_image',
        'menu_order',
        'meta',
    ];

    public static $sortColumns = ['title', 'slug', 'status', 'published_at'];

    public static $filterColumns = ['title', 'slug', 'status'];

    public static function field_name(): string
    {
        return 'title';
    }

    public function rules(): array
    {
        return [
            'content_type_id' => ['required', 'exists:content_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:draft,published,archived'],
            'published_at' => ['nullable'],
            'featured_image' => ['nullable', 'string'],
            'menu_order' => ['nullable', 'integer'],
        ];
    }

    protected $attributes = [
        'status' => 'draft',
        'menu_order' => 0,
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'meta' => 'array',
    ];

    protected $dates = [
        'published_at',
    ];

    public function contentType(): BelongsTo
    {
        return $this->belongsTo(ContentType::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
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
        $field = CustomField::where('name', $fieldName)->first();

        if (!$field) {
            return null;
        }

        $meta = $this->contentMeta()->where('custom_field_id', $field->id)->first();

        return $meta ? $meta->value : $field->default_value;
    }

    public function setMeta($fieldName, $value)
    {
        $field = CustomField::where('name', $fieldName)->first();

        if (!$field) {
            return false;
        }

        return $this->contentMeta()->updateOrCreate(
            ['custom_field_id' => $field->id],
            ['value' => $value]
        );
    }

    public function getAllMeta(): array
    {
        $meta = [];
        $fieldGroups = $this->contentType->fieldGroups()->where('is_active', true)->get();

        foreach ($fieldGroups as $group) {
            foreach ($group->fields as $field) {
                $meta[$field->name] = $this->getMeta($field->name);
            }
        }

        return $meta;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->status === 'published' &&
               $this->published_at !== null &&
               $this->published_at <= now();
    }
}