<?php

namespace App\Http\Controllers;

use App\Models\ContentEntry;
use App\Models\ContentType;
use App\Models\Menu;
use App\Services\ContentEntryExtractor;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $menu = Menu::getByLocation('main');
        $contentTypes = ContentType::where('is_active', true)->get();

        $homeEntry = ContentEntry::with(['contentMeta.customField', 'contentType'])->whereHas('contentType', function ($q) {
            $q->where('slug', 'page');
        })
            ->where('slug', 'homepage')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->first();

        $homeData = $homeEntry ? ContentEntryExtractor::extract($homeEntry) : null;

        return view('frontend.index', [
            'menu' => $menu,
            'contentTypes' => $contentTypes,
            'homeEntry' => $homeEntry,
            'homeData' => $homeData,
        ]);
    }

    public function page($slug)
    {
        $entry = ContentEntry::with('contentType')->whereHas('contentType', function ($q) {
            $q->where('slug', 'page');
        })
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('frontend.page', ['entry' => $entry]);
    }

    public function blog()
    {
        $posts = ContentEntry::with('contentType')->whereHas('contentType', function ($q) {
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
        $post = ContentEntry::with('contentType')->whereHas('contentType', function ($q) {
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

        $posts = ContentEntry::with('contentType')->whereHas('contentType', function ($q) {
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

        $posts = ContentEntry::with('contentType')->whereHas('contentType', function ($q) {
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
