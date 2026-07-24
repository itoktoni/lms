<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Http\Requests\GeneralRequest;
use App\Models\ContentType;
use App\Models\CustomField;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    use ControllerTrait;

    public function __construct(CustomField $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $default = [
            "model" => $this->model,
            "typeOptions" => CustomField::getTypeOptions(),
            "modeOptions" => CustomField::getContainerModes(),
            "contentTypes" => ContentType::pluck("name", "id"),
        ];

        return array_merge($default, $data);
    }

    public function getTable(GeneralRequest $request)
    {
        $data = $this->getData()->whereNull("parent_id")->cursorPaginate($request->input("per_page", 25))->withQueryString();

        return $this->views($this->template(), [
            "data" => $data,
            "fields" => $this->getFields(),
        ]);
    }

    // Override getUpdate to eager-load children for container fields.
    public function getUpdate(GeneralRequest $request, $id)
    {
        $data = $this->model->with("children.children.children")->findOrFail($id);

        return $this->views($this->template(), [
            "model" => $data,
        ]);
    }

    // Override create to handle child fields, config, and rules.
    public function postCreate(GeneralRequest $request)
    {
        $data = $request->validate($this->model->rules());
        $config = $this->buildConfig($request);
        $rules = $this->buildRules($request);
        $data["is_required"] = !empty($data["is_required"]);

        try {
            $field = $this->model->create(array_merge($data, [
                "config" => $config,
                "rules" => $rules,
            ]));

            $this->syncChildren($field, $request);

            flash()->success("Created successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    // Override update to handle child fields, config, and rules.
    public function postUpdate(GeneralRequest $request, $id)
    {
        try {
            $field = $this->model->findOrFail($id);
            $data = $request->validate($this->model->rules());
            $config = $this->buildConfig($request);
            $rules = $this->buildRules($request);
            $data["is_required"] = !empty($data["is_required"]);

            $field->update(array_merge($data, [
                "config" => $config,
                "rules" => $rules,
            ]));

            $this->syncChildren($field, $request);

            flash()->success("Updated successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    /**
     * Build config array from request.
     * Supports both flat options and database source.
     */
    protected function buildConfig(Request $request): ?array
    {
        $config = [];

        // Options for select, radio, checkbox, button_group
        $options = trim($request->input("config_options", ""));
        if ($options !== "") {
            $config["options"] = $options;
            $config["source"] = "flat";
        }

        // Database source for select fields
        $dbSource = $request->input("select_database_source");
        if ($dbSource && $dbSource !== "" && $request->input("type") === "select") {
            $config["source"] = "database";
            $config["database_source"] = [
                "model" => $dbSource,
                "label_column" => $request->input("select_label_column", "name"),
                "value_column" => $request->input("select_value_column", "id"),
            ];
        }

        return count($config) > 0 ? $config : null;
    }

    /**
     * Build validation rules from request.
     */
    protected function buildRules(Request $request): ?array
    {
        $rules = [];

        $required = $request->input("is_required");
        if ($required) {
            $rules[] = "required";
        }

        $max = trim($request->input("rule_max", ""));
        if ($max !== "") {
            $rules[] = "max:" . $max;
        }

        $min = trim($request->input("rule_min", ""));
        if ($min !== "") {
            $rules[] = "min:" . $min;
        }

        $regex = trim($request->input("rule_regex", ""));
        if ($regex !== "") {
            $rules[] = "regex:" . $regex;
        }

        return count($rules) > 0 ? $rules : null;
    }

    // Sync child fields for container type (recursive for nested containers).
    protected function syncChildren(CustomField $parent, Request $request): void
    {
        if ($parent->type !== "container") {
            $parent->children()->delete();
            return;
        }

        $childrenData = $request->input("children", []);
        $this->syncChildrenRecursive($parent, $childrenData);
    }

    // Recursively sync children at any nesting depth.
    protected function syncChildrenRecursive(CustomField $parent, array $childrenData): void
    {
        $existingChildIds = [];

        foreach ($childrenData as $index => $childData) {
            // Skip empty rows
            if (empty($childData["label"]) || empty($childData["name"])) {
                continue;
            }

            $childAttributes = [
                "label" => $childData["label"],
                "name" => $childData["name"],
                "type" => $childData["type"] ?? "text",
                "is_required" => !empty($childData["is_required"]),
                "sort_order" => $childData["sort_order"] ?? $index,
                "content_type_id" => $parent->content_type_id,
                "parent_id" => $parent->id,
                "mode" => $childData["mode"] ?? null,
                "min" => $childData["min"] ?? null,
                "max" => $childData["max"] ?? null,
                "config" => $childData["config"] ?? null,
                "rules" => $childData["rules"] ?? null,
            ];

            if (!empty($childData["id"])) {
                // Update existing child
                $child = CustomField::find($childData["id"]);
                if ($child) {
                    $child->update($childAttributes);
                    $existingChildIds[] = $child->id;
                }
            } else {
                // Create new child
                $child = CustomField::create($childAttributes);
                $existingChildIds[] = $child->id;
            }

            // If this child is a container and has nested children, recurse
            if (isset($child) && ($childData["type"] ?? "") === "container" && !empty($childData["children"])) {
                $this->syncChildrenRecursive($child, $childData["children"]);
            } elseif (isset($child) && ($childData["type"] ?? "") !== "container") {
                // If type changed from container, delete nested children
                $child->children()->delete();
            }
        }

        // Delete children that were removed from the form
        $parent->children()
            ->whereNotIn("id", $existingChildIds)
            ->delete();
    }
}