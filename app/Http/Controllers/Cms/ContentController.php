<?php

namespace App\Http\Controllers\Cms;

use App\Actions\CreateAction;
use App\Actions\UpdateAction;
use App\Concerns\ControllerTrait;
use App\Models\Content;
use App\Models\Field;
use App\Models\Section;
use App\Models\Type;
use App\Http\Requests\GeneralRequest;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    use ControllerTrait;

    public function __construct(Content $model)
    {
        $this->model = $model;
    }

    // ponytail: duplicates ContentEntryController meta logic.
    // Merge into a shared trait when a third controller needs it.
    public function postCreate(GeneralRequest $request)
    {
        $metaData = $request->input("meta", []);
        $categoryIds = $request->input("category_ids", []);
        $tagIds = $request->input("tag_ids", []);
        // ponytail: form sends active_sections[], contententry sends active_field_groups[]
        // Consolidate when only content/form survives.
        $activeFieldGroups = $request->input("active_field_groups", $request->input("active_sections", []));

        $contentTypeId = $request->input("content_type_id");
        if ($contentTypeId) {
            $contentType = Type::find($contentTypeId);
            if ($contentType) {
                $errors = $this->validateMetaData($metaData, $contentType);
                if (!empty($errors)) return redirect()->back()->withErrors($errors)->withInput();
            }
        }

        $request->request->remove("meta");
        $response = CreateAction::run($request, $this->model);

        if (($response["status"] ?? false) && isset($response["data"])) {
            $entry = $response["data"];
            if ($entry instanceof Content) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }
        return $this->response($response);
    }

    public function postUpdate(GeneralRequest $request, $id)
    {
        $metaData = $request->input("meta", []);
        $categoryIds = $request->input("category_ids", []);
        $tagIds = $request->input("tag_ids", []);
        $activeFieldGroups = $request->input("active_field_groups", $request->input("active_sections", []));

        $entry = Content::find($id);
        if ($entry && $entry->content_type_id) {
            $contentType = $entry->type;
            if ($contentType) {
                $errors = $this->validateMetaData($metaData, $contentType);
                if (!empty($errors)) return redirect()->back()->withErrors($errors)->withInput();
            }
        }

        $request->request->remove("meta");
        $response = UpdateAction::run($request, $id, $this->model);

        if (($response["status"] ?? false) && isset($response["data"])) {
            $entry = $response["data"];
            if ($entry instanceof Content) {
                $this->saveMeta($entry, $metaData);
                $this->syncRelations($entry, $categoryIds, $tagIds);
                $this->saveActiveFieldGroups($entry, $activeFieldGroups);
            }
        }
        return $this->response($response);
    }

    protected function validateMetaData(array $metaData, Type $contentType): array
    {
        $errors = [];
        foreach ($contentType->sections()->where("is_active", true)->get() as $section) {
            foreach ($section->fields as $field) {
                $fieldValue = $metaData[$field->name] ?? null;
                if ($field->is_required && (empty($fieldValue) && $fieldValue !== "0")) {
                    $errors["meta.{$field->name}"] = "The {$field->label} field is required.";
                }
                if (!empty($field->rules)) {
                    foreach ($field->rules as $rule) {
                        if ($rule === "required" && (empty($fieldValue) && $fieldValue !== "0")) {
                            $errors["meta.{$field->name}"] = "The {$field->label} field is required.";
                        }
                        if (str_starts_with($rule, "max:") && is_string($fieldValue) && strlen($fieldValue) > (int) str_replace("max:", "", $rule)) {
                            $errors["meta.{$field->name}"] = "The {$field->label} must not exceed " . str_replace("max:", "", $rule) . " characters.";
                        }
                        if (str_starts_with($rule, "min:") && is_string($fieldValue) && strlen($fieldValue) < (int) str_replace("min:", "", $rule)) {
                            $errors["meta.{$field->name}"] = "The {$field->label} must be at least " . str_replace("min:", "", $rule) . " characters.";
                        }
                        if (str_starts_with($rule, "regex:") && is_string($fieldValue) && !preg_match(str_replace("regex:", "", $rule), $fieldValue)) {
                            $errors["meta.{$field->name}"] = "The {$field->label} format is invalid.";
                        }
                    }
                }
            }
        }
        return $errors;
    }

    protected function saveMeta(Content $entry, array $metaData): void
    {
        if (empty($metaData)) return;
        $fields = Field::whereIn("name", array_keys($metaData))->get()->keyBy("name");
        foreach ($metaData as $fieldName => $value) {
            $field = $fields->get($fieldName);
            if (!$field) continue;
            DB::table('content_fields')->updateOrInsert(
                ["content_entry_id" => $entry->id, "custom_field_id" => $field->id],
                ["value" => is_array($value) ? json_encode($value) : (string) $value, "updated_at" => now()]
            );
        }
    }

    protected function saveActiveFieldGroups(Content $entry, array $activeFieldGroups): void
    {
        $meta = $entry->meta ?? [];
        $meta["_active_field_groups"] = array_values(array_filter(array_map("intval", $activeFieldGroups)));
        $entry->update(["meta" => $meta]);
    }

    protected function syncRelations(Content $entry, array $categoryIds, array $tagIds): void
    {
        $entry->categories()->sync($categoryIds);
        $entry->tags()->sync($tagIds);
    }

    public function getSectionHtml(Section $section)
    {
        $group = $section;
        $isNewSection = true;
        $html = view('pages.content.partials.section-card', [
            'group' => $group,
            'isNewSection' => $isNewSection,
        ])->render();

        return response()->json([
            'html' => $html,
            'section' => $section->only(['id', 'name', 'description']),
        ]);
    }
}