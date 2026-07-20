<?php

namespace App\Http\Controllers\Cms;

use App\Http\Requests\GeneralRequest;
use App\Concerns\ControllerTrait;
use App\Models\FieldGroup;

class FieldGroupController extends Controller
{
    use ControllerTrait;

    public function __construct(FieldGroup $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $contentTypes = \App\Models\ContentType::orderBy('name')->pluck('name', 'id')->toArray();

        $default = [
            'model' => $this->model,
            'contentTypes' => $contentTypes,
        ];

        return array_merge($default, $data);
    }

    public function getCreate(GeneralRequest $request)
    {
        return $this->views($this->template(), $this->share());
    }

    public function getUpdate(GeneralRequest $request, $id)
    {
        $data = $this->model->findOrFail($id);

        return $this->views($this->template(), $this->share([
            'model' => $data,
        ]));
    }
}
