@extends('layouts.app')

@section('title', $entry->title)

@section('content')
    <article class="max-w-4xl mx-auto px-4 py-12">
        {{-- Post Header --}}
        <header class="mb-8">
            @if($entry->categories->count() > 0)
                <div class="flex gap-2 mb-4">
                    @foreach($entry->categories as $category)
                        <a href="/blog?category={{ $category->slug }}" class="badge badge-primary">{{ $category->name }}</a>
                    @endforeach
                </div>
            @endif

            <h1 class="text-4xl font-bold mb-4">{{ $entry->title }}</h1>

            <div class="flex items-center gap-4 text-gray-500 text-sm">
                @if($entry->author)
                    <span>By {{ $entry->author->name }}</span>
                @endif
                @if($entry->published_at)
                    <span>{{ $entry->published_at->format('M d, Y') }}</span>
                @endif
            </div>
        </header>

        {{-- Featured Image --}}
        @if(!empty($entry->featured_image))
            <figure class="mb-8">
                <img src="{{ $entry->featured_image }}" alt="{{ $entry->title }}" class="w-full h-auto rounded-lg shadow-lg" />
            </figure>
        @endif

        {{-- Excerpt --}}
        @if(!empty($entry->excerpt))
            <div class="text-lg text-gray-600 italic mb-8 border-l-4 border-primary pl-4">
                {{ $entry->excerpt }}
            </div>
        @endif

        {{-- Content Builder Sections --}}
        {!! \App\Services\ContainerRenderer::render($entry, 'content_builder') !!}

        {{-- Fallback: render plain content if no content_builder --}}
        @if(empty($entry->getMeta('content_builder')))
            <div class="prose prose-lg max-w-none mb-12">
                {!! $entry->content !!}
            </div>
        @endif

        {{-- Tags --}}
        @if($entry->tags->count() > 0)
            <div class="flex gap-2 flex-wrap mb-8 pt-8 border-t border-base-300">
                @foreach($entry->tags as $tag)
                    <a href="/blog?tag={{ $tag->slug }}" class="badge badge-outline">{{ $tag->name }}</a>
                @endforeach
            </div>
        @endif
    </article>
@endsection