<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Models\ContentType;

class ContentTypeController extends Controller
{
    use ControllerTrait;

    public function __construct(ContentType $model)
    {
        $this->model = $model::getModel();
    }

    public static function boot()
    {
        parent::boot();
    }
}
