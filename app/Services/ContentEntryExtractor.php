<?php

namespace App\Services;

use App\Models\Content;
use App\Models\CustomField;
use App\Models\Type;
use App\Models\FieldGroup;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ContentEntryExtractor
{
    // ponytail: ContentEntry model deleted — now uses Content model directly.
    // contentMeta relationship replaced with direct DB queries on content_fields.
    public static function extract(Content $entry): array
    {
        $entry->loadMissing([
            'categories',
            'tags',
            'type',
        ]);

        $categories = $entry->categories->map(fn($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'slug' => $c->slug,
        ])->toArray();

        $tags = $entry->tags->map(fn($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'slug' => $t->slug,
        ])->toArray();

        $contentFields = DB::table('content_fields')
            ->where('content_entry_id', $entry->id)
            ->get();

        $metaByFieldId = [];
        foreach ($contentFields as $meta) {
            if ($meta->custom_field_id) {
                $metaByFieldId[$meta->custom_field_id] = $meta;
            }
        }

        $fieldIds = $contentFields->pluck('custom_field_id')->unique()->filter()->toArray();
        $fields = CustomField::whereIn('id', $fieldIds)->get()->keyBy('id');

        $activeSectionIds = $entry->meta['_active_field_groups'] ?? [];

        $sectionMap = [];
        $fieldIdsBySection = [];
        if ($entry->type && $entry->type->sections->isNotEmpty()) {
            foreach ($entry->type->sections as $section) {
                $sectionMap[$section->id] = $section->name;
                $fieldIdsBySection[$section->id] = $section->field_ids ?? [];
            }
        }

        $sections = [];
        $activeSections = array_values(array_intersect($activeSectionIds, array_keys($sectionMap)));
        foreach ($activeSections as $sectionId) {
            $sectionName = $sectionMap[$sectionId];
            $orderedFieldIds = $fieldIdsBySection[$sectionId];
            $sections[$sectionName] = [];

            foreach ($orderedFieldIds as $fieldId) {
                $meta = $metaByFieldId[$fieldId] ?? null;
                if (!$meta) {
                    continue;
                }

                $field = $fields->get($fieldId);
                if (!$field) {
                    continue;
                }

                $value = $meta->value;

                if (in_array($field->type, ['container', 'flexible']) && is_string($value)) {
                    $value = json_decode($value, true) ?: [];
                }

                $sections[$sectionName][$field->name] = $value;
            }
        }

        return [
            'id' => $entry->id,
            'title' => $entry->title,
            'slug' => $entry->slug,
            'status' => $entry->status,
            'content_type_id' => $entry->content_type_id,
            'content_type' => $entry->type ? [
                'id' => $entry->type->id,
                'name' => $entry->type->name,
                'slug' => $entry->type->slug,
            ] : null,
            'excerpt' => $entry->excerpt,
            'content' => $entry->content,
            'featured_image' => $entry->featured_image,
            'published_at' => $entry->published_at,
            'meta' => $entry->meta ?? [],
            'categories' => $categories,
            'tags' => $tags,
            'sections' => $sections,
        ];
    }
}
