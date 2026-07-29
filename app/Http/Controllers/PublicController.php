<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Type;
use App\Models\Menu;
use App\Services\ContentEntryExtractor;
use Illuminate\Http\Request;


class PublicController extends Controller
{
    public function api($slug = null)
    {
        $query = Content::with('type.sections')->where('status', 'published');

        if ($slug) {
            $entry = (clone $query)->where('slug', $slug)->firstOrFail();
        } else {
            $entry = (clone $query)->whereHas('type', fn($q) => $q->where('slug', 'homepage'))
                ->firstOrFail();
        }

        $parsing = response()->json(ContentEntryExtractor::extract($entry));

        return $parsing;
    }

    public function index()
    {

        if(env('DISABLE_FRONTEND', false))
        {
            return redirect()->route('login');
        }

        $menu = Menu::getByLocation('main');
        $contentTypes = Type::where('is_active', true)->get();

        $homeEntry = Content::with(['type.sections'])
            ->whereHas('type', fn($q) => $q->where('slug', 'homepage'))
            ->where('status', 'published')
            ->first();

        $homeData = null;
        if ($homeEntry) {
            $homeData = ContentEntryExtractor::extract($homeEntry);
        }

        return view('frontend.index', [
            'menu' => $menu,
            'contentTypes' => $contentTypes,
            'homeEntry' => $homeEntry,
            'homeData' => $homeData,
        ]);
    }

    public function page($slug)
    {
        $menu = Menu::getByLocation('main');
        $entry = Content::with('type')->whereHas('type', function ($q) {
            $q->where('slug', 'page');
        })
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('frontend.page', ['entry' => $entry, 'menu' => $menu]);
    }

    public function blog()
    {
        $posts = Content::with('type')->whereHas('type', function ($q) {
            $q->where('slug', 'post');
        })
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('frontend.blog', ['posts' => $posts]);
    }

    public function post($slug)
    {
        $post = Content::with('type')->whereHas('type', function ($q) {
            $q->where('slug', 'post');
        })
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('frontend.post', ['entry' => $post]);
    }

    public function category($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();

        $posts = Content::with('type')->whereHas('type', function ($q) {
            $q->where('slug', 'post');
        })
            ->where('status', 'published')
            ->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('frontend.blog', [
            'posts' => $posts,
            'category' => $category,
        ]);
    }

    public function tag($slug)
    {
        $tag = \App\Models\Tag::where('slug', $slug)->firstOrFail();

        $posts = Content::with('type')->whereHas('type', function ($q) {
            $q->where('slug', 'post');
        })
            ->where('status', 'published')
            ->whereHas('tags', function ($q) use ($tag) {
                $q->where('tags.id', $tag->id);
            })
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('frontend.blog', [
            'posts' => $posts,
            'tag' => $tag,
        ]);
    }
}
