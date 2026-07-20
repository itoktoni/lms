<?php

namespace App\Services;

use App\Models\ContentEntry;
use App\Models\CustomField;
use App\Models\FieldGroup;
use Illuminate\Support\Collection;

class ContentEntryExtractor
{
    public static function extract(ContentEntry $entry): array
    {
        $entry->loadMissing([
            'contentMeta.customField',
            'categories',
            'tags',
            'contentType',
            'contentType.fieldGroups',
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

        $metaByFieldId = [];
        foreach ($entry->contentMeta as $meta) {
            if ($meta->custom_field_id) {
                $metaByFieldId[$meta->custom_field_id] = $meta;
            }
        }

        $fieldById = [];
        foreach ($entry->contentMeta as $meta) {
            if ($meta->customField && $meta->customField->id) {
                $fieldById[$meta->customField->id] = $meta->customField;
            }
        }

        $activeFieldGroupIds = $entry->meta['_active_field_groups'] ?? [];

        $fieldGroupMap = [];
        $fieldIdsByGroup = [];
        if ($entry->contentType && $entry->contentType->fieldGroups->isNotEmpty()) {
            foreach ($entry->contentType->fieldGroups as $group) {
                $fieldGroupMap[$group->id] = $group->name;
                $fieldIdsByGroup[$group->id] = $group->field_ids ?? [];
            }
        }

        $sections = [];
        $activeGroups = array_values(array_intersect($activeFieldGroupIds, array_keys($fieldGroupMap)));
        foreach ($activeGroups as $groupId) {
            $groupName = $fieldGroupMap[$groupId];
            $orderedFieldIds = $fieldIdsByGroup[$groupId];
            $sections[$groupName] = [];

            foreach ($orderedFieldIds as $fieldId) {
                $meta = $metaByFieldId[$fieldId] ?? null;
                if (!$meta) {
                    continue;
                }

                $field = $fieldById[$fieldId] ?? null;
                if (!$field) {
                    continue;
                }

                $value = $meta->value;

                if (in_array($field->type, ['container', 'flexible']) && is_string($value)) {
                    $value = json_decode($value, true) ?: [];
                }

                $sections[$groupName][$field->name] = $value;
            }
        }

        return [
            'id' => $entry->id,
            'title' => $entry->title,
            'slug' => $entry->slug,
            'status' => $entry->status,
            'content_type_id' => $entry->content_type_id,
            'content_type' => $entry->contentType ? [
                'id' => $entry->contentType->id,
                'name' => $entry->contentType->name,
                'slug' => $entry->contentType->slug,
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
