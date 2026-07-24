<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Models\ContentType;
use Illuminate\Http\Request;

class ContentTypeController extends Controller
{
    use ControllerTrait;

    public function __construct(ContentType $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $default = [
            "model" => $this->model,
            "typeOptions" => ContentType::getTypeOptions(),
            "supportsOptions" => ContentType::getSupportsOptions(),
        ];

        return array_merge($default, $data);
    }

    /**
     * Override create to handle supports array.
     */
    public function postCreate(Request $request)
    {
        $data = $request->validate($this->model->rules());
        
        // Handle supports array
        $supports = $request->input("supports", []);
        $data["supports"] = array_values(array_intersect(
            $supports,
            array_keys(ContentType::getSupportsOptions())
        ));

        try {
            $this->model->create($data);
            flash()->success("Created successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    /**
     * Override update to handle supports array.
     */
    public function postUpdate(Request $request, $id)
    {
        try {
            $model = $this->model->findOrFail($id);
            $data = $request->validate($model->rules());
            
            // Handle supports array
            $supports = $request->input("supports", []);
            $data["supports"] = array_values(array_intersect(
                $supports,
                array_keys(ContentType::getSupportsOptions())
            ));

            $model->update($data);
            flash()->success("Updated successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    /**
     * Override delete to prevent deletion if entries exist.
     */
    public function getDelete(Request $request, $id)
    {
        $model = $this->model->findOrFail($id);

        if ($model->hasEntries()) {
            flash()->error("Cannot delete content type that has entries. Please delete the entries first.");
            return redirect()->back();
        }

        return parent::getDelete($request, $id);
    }
}