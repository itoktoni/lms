<?php

namespace App\Http\Controllers\Cms;

use App\Concerns\ControllerTrait;
use App\Models\Content;
use App\Models\Section;

class ContentController extends Controller
{
    use ControllerTrait;

    public function __construct(Content $model)
    {
        $this->model = $model;
    }

    public function getSectionHtml(Section $section)
    {
        $html = view('frontend.sections.' . strtolower($section->name), [
            'section' => $section,
        ])->render();

        return response()->json([
            'html' => $html,
            'section' => $section->only(['id', 'name', 'description']),
        ]);
    }
}