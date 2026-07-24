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
            "model" => $this->model,
            "contentTypes" => \App\Models\ContentType::pluck("name", "id"),
        ];

        return array_merge($default, $data);
    }

    public function __construct(ContentEntry $model)
    {
        $this->model = $model;
    }

    /**
     * Override create to save meta data after entry creation with validation.
     */
    public function postCreate(GeneralRequest $request)
    {
        $metaData = $request->input("meta", []);
        $categoryIds = $request->input("category_ids", []);
        $tagIds = $request->input("tag_ids", []);
        $activeFieldGroups = $request->input("active_field_groups", []);

        // Validate meta data against field rules
        $contentTypeId = $request->input("content_type_id");
        $validationErrors = [];
        if ($contentTypeId) {
            $contentType = \App\Models\ContentType::find($contentTypeId);
            if ($contentType) {
                $validationErrors = $this->validateMetaData($metaData, $contentType);
            }
        }

        if (!empty($validationErrors)) {
            return redirect()->back()->withErrors($validationErrors)->withInput();
        }

        $request->request->remove("meta");

        $response = CreateAction::run($request, $this->model);

        if (($response["status"] ?? false) && isset($response["data"])) {
            $entry = $response["data"];
            if ($entry instanceof ContentEntry) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }

        return $this->response($response);
    }

    /**
     * Override update to save meta data after entry update with validation.
     */
    public function postUpdate(GeneralRequest $request, $id)
    {
        $metaData = $request->input("meta", []);
        $categoryIds = $request->input("category_ids", []);
        $tagIds = $request->input("tag_ids", []);
        $activeFieldGroups = $request->input("active_field_groups", []);

        // Validate meta data against field rules
        $entry = ContentEntry::find($id);
        $validationErrors = [];
        if ($entry && $entry->content_type_id) {
            $contentType = $entry->contentType;
            if ($contentType) {
                $validationErrors = $this->validateMetaData($metaData, $contentType);
            }
        }

        if (!empty($validationErrors)) {
            return redirect()->back()->withErrors($validationErrors)->withInput();
        }

        $request->request->remove("meta");

        $response = UpdateAction::run($request, $id, $this->model);

        if (($response["status"] ?? false) && isset($response["data"])) {
            $entry = $response["data"];
            if ($entry instanceof ContentEntry) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }

        return $this->response($response);
    }

    /**
     * Validate meta data against field rules.
     */
    protected function validateMetaData(array $metaData, \App\Models\ContentType $contentType): array
    {
        $errors = [];
        $fieldGroups = $contentType->fieldGroups()->with("fields")->where("is_active", true)->get();

        foreach ($fieldGroups as $group) {
            foreach ($group->fields as $field) {
                $fieldName = $field->name;
                $fieldValue = $metaData[$fieldName] ?? null;

                // Required validation
                if ($field->is_required && (empty($fieldValue) && $fieldValue !== "0")) {
                    $errors["meta.{$fieldName}"] = "The {$field->label} field is required.";
                }

                // Custom rules validation
                if (!empty($field->rules)) {
                    $fieldErrors = $this->validateFieldRules($field, $fieldValue);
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

    protected function saveActiveFieldGroups(ContentEntry $entry, array $activeFieldGroups): void
    {
        $activeFieldGroups = array_values(array_filter(array_map("intval", $activeFieldGroups)));
        $meta = $entry->meta ?? [];
        $meta["_active_field_groups"] = $activeFieldGroups;
        $entry->update(["meta" => $meta]);
    }

    protected function saveMeta(ContentEntry $entry, array $metaData): void
    {
        if (empty($metaData)) {
            return;
        }

        $fieldNames = array_keys($metaData);
        $customFields = CustomField::whereIn("name", $fieldNames)->get()->keyBy("name");

        foreach ($metaData as $fieldName => $value) {
            $customField = $customFields->get($fieldName);

            if (!$customField) {
                continue;
            }

            $storedValue = is_array($value) ? json_encode($value) : (string) $value;

            ContentMeta::updateOrCreate(
                [
                    "content_entry_id" => $entry->id,
                    "custom_field_id" => $customField->id,
                ],
                ["value" => $storedValue]
            );
        }
    }

    public function getFieldGroupHtml(FieldGroup $fieldGroup)
    {
        $html = view("pages.contententry.partials.section-card", [
            "group" => $fieldGroup,
            "isNewSection" => true,
        ])->render();

        return response()->json([
            "html" => $html,
            "groupId" => $fieldGroup->id,
            "groupName" => $fieldGroup->name,
        ]);
    }

    protected function syncRelations(ContentEntry $entry, array $categoryIds, array $tagIds): void
    {
        $entry->categories()->sync($categoryIds);
        $entry->tags()->sync($tagIds);
    }
}