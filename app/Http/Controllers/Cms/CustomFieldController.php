<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Http\Requests\GeneralRequest;
use App\Models\CustomField;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    use ControllerTrait;

    public function __construct(CustomField $model)
    {
        $this->model = $model::getModel();
    }

    public function getTable(GeneralRequest $request)
    {
        $data = $this->getData()->whereNull('parent_id')->cursorPaginate($request->input('per_page', 25))->withQueryString();

        return $this->views($this->template(), [
            'data' => $data,
            'fields' => $this->getFields(),
        ]);
    }

    // Override getUpdate to eager-load children for container fields.
    public function getUpdate(GeneralRequest $request, $id)
    {
        $data = $this->model->with('children.children.children')->findOrFail($id);

        return $this->views($this->template(), [
            'model' => $data,
        ]);
    }

    // Override create to handle child fields and config.
    public function postCreate(GeneralRequest $request)
    {
        $data = $request->validate($this->model->rules());
        $config = $this->buildConfig($request);
        $data['is_required'] = !empty($data['is_required']);

        try {
            $field = $this->model->create(array_merge($data, [
                'config' => $config,
            ]));

            $this->syncChildren($field, $request);

            flash()->success('Created successfully');
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    // Override update to handle child fields and config.
    public function postUpdate(GeneralRequest $request, $id)
    {
        try {
            $field = $this->model->findOrFail($id);
            $data = $request->validate($this->model->rules());
            $config = $this->buildConfig($request);
            $data['is_required'] = !empty($data['is_required']);

            $field->update(array_merge($data, [
                'config' => $config,
            ]));

            $this->syncChildren($field, $request);

            flash()->success('Updated successfully');
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    // Build config array from request.
    protected function buildConfig(Request $request): ?array
    {
        $config = [];

        // Options for select, radio, checkbox, button_group
        $options = trim($request->input('config_options', ''));
        if ($options !== '') {
            $config['options'] = $options;
        }

        return count($config) > 0 ? $config : null;
    }

    // Sync child fields for container type (recursive for nested containers).
    protected function syncChildren(CustomField $parent, Request $request): void
    {
        if ($parent->type !== 'container') {
            // If type changed from container to something else, delete all children
            $parent->children()->delete();
            return;
        }

        $childrenData = $request->input('children', []);
        $this->syncChildrenRecursive($parent, $childrenData);
    }

    // Recursively sync children at any nesting depth.
    protected function syncChildrenRecursive(CustomField $parent, array $childrenData): void
    {
        $existingChildIds = [];

        foreach ($childrenData as $index => $childData) {
            // Skip empty rows
            if (empty($childData['label']) || empty($childData['name'])) {
                continue;
            }

            $childAttributes = [
                'label' => $childData['label'],
                'name' => $childData['name'],
                'type' => $childData['type'] ?? 'text',
                'is_required' => !empty($childData['is_required']),
                'sort_order' => $childData['sort_order'] ?? $index,
                'content_type_id' => $parent->content_type_id,
                'parent_id' => $parent->id,
            ];

            if (!empty($childData['id'])) {
                // Update existing child
                $child = CustomField::find($childData['id']);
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
            if (isset($child) && ($childData['type'] ?? '') === 'container' && !empty($childData['children'])) {
                $this->syncChildrenRecursive($child, $childData['children']);
            } elseif (isset($child) && ($childData['type'] ?? '') !== 'container') {
                // If type changed from container, delete nested children
                $child->children()->delete();
            }
        }

        // Delete children that were removed from the form
        $parent->children()
            ->whereNotIn('id', $existingChildIds)
            ->delete();
    }
}