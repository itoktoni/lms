<?php

namespace App\Http\Controllers\Cms;

use App\Actions\CreateAction;
use App\Actions\UpdateAction;
use App\Concerns\ControllerTrait;
use App\Models\ContentEntry;
use App\Models\ContentMeta;
use App\Models\CustomField;
use App\Models\FieldGroup;
use App\Http\Requests\GeneralRequest;

class ContentEntryController extends Controller
{
    use ControllerTrait;

    protected function share($data = [])
    {
        $default = [
            'model' => $this->model,
            'contentTypes' => \App\Models\ContentType::pluck('name', 'id'),
        ];

        return array_merge($default, $data);
    }

    public function __construct(ContentEntry $model)
    {
        $this->model = $model;
    }

    /**
     * Override create to save meta data after entry creation
     */
    public function postCreate(GeneralRequest $request)
    {
        // Extract meta data from request before create action processes it
        $metaData = $request->input('meta', []);
        $categoryIds = $request->input('category_ids', []);
        $tagIds = $request->input('tag_ids', []);
        $activeFieldGroups = $request->input('active_field_groups', []);

        // Remove meta from request to avoid it being saved to content_entries.meta column
        $request->request->remove('meta');

        // Run standard create action
        $response = CreateAction::run($request, $this->model);

        // If successful, save meta data to content_meta table
        if (($response['status'] ?? false) && isset($response['data'])) {
            $entry = $response['data'];
            if ($entry instanceof ContentEntry) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }

        return $this->response($response);
    }

    /**
     * Override update to save meta data after entry update
     */
    public function postUpdate(GeneralRequest $request, $id)
    {
        // Extract meta data from request
        $metaData = $request->input('meta', []);
        $categoryIds = $request->input('category_ids', []);
        $tagIds = $request->input('tag_ids', []);
        $activeFieldGroups = $request->input('active_field_groups', []);

        // Remove meta from request to avoid it being saved to content_entries.meta column
        $request->request->remove('meta');

        // Run standard update action
        $response = UpdateAction::run($request, $id, $this->model);

        // If successful, save meta data
        if (($response['status'] ?? false) && isset($response['data'])) {
            $entry = $response['data'];
            if ($entry instanceof ContentEntry) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }

        return $this->response($response);
    }

    /**
     * Save meta data to content_meta table
     */
    protected function saveActiveFieldGroups(ContentEntry $entry, array $activeFieldGroups): void
    {
        $activeFieldGroups = array_values(array_filter(array_map('intval', $activeFieldGroups)));
        $meta = $entry->meta ?? [];
        $meta['_active_field_groups'] = $activeFieldGroups;
        $entry->update(['meta' => $meta]);
    }

    protected function saveMeta(ContentEntry $entry, array $metaData): void
    {
        if (empty($metaData)) {
            return;
        }

        // Get all custom fields indexed by name for efficient lookup
        $fieldNames = array_keys($metaData);
        $customFields = CustomField::whereIn('name', $fieldNames)->get()->keyBy('name');

        foreach ($metaData as $fieldName => $value) {
            $customField = $customFields->get($fieldName);

            if (!$customField) {
                continue;
            }

            // For container fields, encode the entire section array as JSON
            $storedValue = is_array($value) ? json_encode($value) : (string) $value;

            ContentMeta::updateOrCreate(
                [
                    'content_entry_id' => $entry->id,
                    'custom_field_id' => $customField->id,
                ],
                ['value' => $storedValue]
            );
        }
    }

    /**
     * Return field group HTML for AJAX section loading
     */
    public function getFieldGroupHtml(FieldGroup $fieldGroup)
    {
        $html = view('pages.contententry.partials.section-card', [
            'group' => $fieldGroup,
            'isNewSection' => true,
        ])->render();

        return response()->json([
            'html' => $html,
            'groupId' => $fieldGroup->id,
            'groupName' => $fieldGroup->name,
        ]);
    }

    /**
     * Sync categories and tags
     */
    protected function syncRelations(ContentEntry $entry, array $categoryIds, array $tagIds): void
    {
        $entry->categories()->sync($categoryIds);
        $entry->tags()->sync($tagIds);
    }
}