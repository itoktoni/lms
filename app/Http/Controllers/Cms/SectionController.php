<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Models\Section;

class SectionController extends Controller
{
    use ControllerTrait;

    public function __construct(Section $model)
    {
        $this->model = $model::getModel();
    }

    protected function share($data = [])
    {
        $contentTypes = \App\Models\Type::orderBy('name')->pluck('name', 'id')->toArray();

        $default = [
            'model' => $this->model,
            'contentTypes' => $contentTypes,
        ];

        return array_merge($default, $data);
    }

    public function getCreate(\App\Http\Requests\GeneralRequest $request)
    {
        return $this->views($this->template(), $this->share());
    }

    public function getUpdate(\App\Http\Requests\GeneralRequest $request, $id)
    {
        $data = $this->model->findOrFail($id);

        return $this->views($this->template(), $this->share([
            'model' => $data,
        ]));
    }
}
