<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Http\Requests\GeneralRequest;
use App\Models\Type;
use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    use ControllerTrait;

    public function __construct(Field $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $default = [
            "model" => $this->model,
            "typeOptions" => Field::getTypeOptions(),
            "modeOptions" => Field::getContainerModes(),
            "types" => Type::pluck("name", "id"),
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

    public function getUpdate(GeneralRequest $request, $id)
    {
        $data = $this->model->with("children.children.children")->findOrFail($id);

        return $this->views($this->template(), [
            "model" => $data,
        ]);
    }
}

