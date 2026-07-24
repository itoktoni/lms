<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Http\Requests\GeneralRequest;
use App\Models\Type;
use App\Models\Field;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    use ControllerTrait;

    public function __construct(Type $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $default = [
            "model" => $this->model,
            "typeOptions" => Type::getTypeOptions(),
            "supportsOptions" => Type::getSupportsOptions(),
        ];

        return array_merge($default, $data);
    }

    public function postCreate(Request $request)
    {
        $data = $request->validate($this->model->rules());
        $supports = $request->input("supports", []);
        $data["supports"] = array_values(array_intersect(
            $supports,
            array_keys(Type::getSupportsOptions())
        ));

        try {
            $this->model->create($data);
            flash()->success("Created successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    public function postUpdate(Request $request, $id)
    {
        try {
            $model = $this->model->findOrFail($id);
            $data = $request->validate($model->rules());
            $supports = $request->input("supports", []);
            $data["supports"] = array_values(array_intersect(
                $supports,
                array_keys(Type::getSupportsOptions())
            ));

            $model->update($data);
            flash()->success("Updated successfully");
        } catch (\Throwable $th) {
            flash()->error($th->getMessage());
        }

        return redirect()->back();
    }

    public function getDelete(Request $request, $id)
    {
        $model = $this->model->findOrFail($id);

        if ($model->hasContents()) {
            flash()->error("Cannot delete type that has contents. Please delete the contents first.");
            return redirect()->back();
        }

        return parent::getDelete($request, $id);
    }
}

