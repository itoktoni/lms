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

    protected $table = 'custom_fields';
    protected $fillable = ['name','label','type','config','is_required','default_value','sort_order','parent_id','mode','min','max','collapsed','sortable','cloneable','layouts','content_type_id'];
    protected $casts = ['config' => 'array','is_required' => 'boolean','layouts' => 'array'];
    protected $attributes = ['sort_order' => 0, 'is_required' => false];
    public static $sortColumns = ['name', 'label', 'type', 'is_required', 'mode'];
    public static $filterColumns = ['name', 'label', 'type', 'mode'];
    public static function field_name(): string { return 'label'; }
    public function meta(): HasMany { return $this->hasMany(ContentMeta::class); }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(CustomField::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(CustomField::class, 'parent_id');
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'content_type_id' => ['nullable', 'integer'],
            'default_value' => ['nullable', 'string'],
            'is_required' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    public static function getTypeOptions(): array
    {
        return [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'wysiwyg' => 'WYSIWYG (Bard)',
            'markdown' => 'Markdown',
            'code' => 'Code',
            'select' => 'Select',
            'radio' => 'Radio',
            'checkbox' => 'Checkbox',
            'toggle' => 'Toggle',
            'button_group' => 'Button Group',
            'color' => 'Color',
            'date' => 'Date',
            'date_time' => 'DateTime',
            'time' => 'Time',
            'email' => 'Email',
            'url' => 'URL',
            'link' => 'Link',
            'file' => 'File',
            'image' => 'Image',
            'assets' => 'Assets',
            'integer' => 'Integer',
            'float' => 'Float',
            'range' => 'Range',
            'video' => 'Video',
            'slug' => 'Slug',
            'tags' => 'Tags',
            'list' => 'List',
            'grid' => 'Grid',
            'container' => 'Container',
            'table' => 'Table',
            'key_value' => 'Key-Value',
            'entries' => 'Entries',
            'taxonomy' => 'Taxonomy',
            'user' => 'User',
            'yaml' => 'YAML',
        ];
    }

    /**
     * Get the modes that use child fields.
     */
    public static function getContainerModes(): array
    {
        return ['single', 'multiple', 'flexible'];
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
     * Each layout: ['name' => '...', 'label' => '...', 'fields' => [...field definitions...]]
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
            if ($layout['name'] === $layoutName) {
                return $layout['fields'];
            }
        }
        return [];
    }

    /**
     * Get all container fields (including nested) for a content type.
     */
    public static function getContainerFieldsForContentType($contentType)
    {
        return self::where('content_type_id', $contentType->id)
                   ->whereNotNull('mode')
                   ->where('parent_id', null)
                   ->with('children')
                   ->get();
    }
}
