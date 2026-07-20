<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentType extends BaseModel
{
    use SoftDeletes;

    protected $table = 'content_types';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'supports',
        'is_active',
        'menu_position',
        'menu_icon',
    ];

    protected $casts = [
        'supports' => 'array',
        'is_active' => 'boolean',
    ];

    public static $sortColumns = ['name', 'slug', 'is_active', 'menu_position'];

    public static $filterColumns = ['name', 'slug', 'is_active'];

    public static function field_name(): string
    {
        return 'name';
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

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:content_types,slug,' . ($this->id ?? '')],
            'description' => ['nullable', 'string'],
            'supports' => ['nullable', 'array', 'in:container'],
            'is_active' => ['boolean'],
            'menu_position' => ['nullable', 'integer'],
            'menu_icon' => ['nullable', 'string', 'max:50'],
        ];
    }
}
