@extends('layouts.app')

@section('title', $entry->title)

@section('content')
    {{-- Page Builder Sections --}}
    {!! \App\Services\ContainerRenderer::render($entry, 'page_builder') !!}

    {{-- Fallback: render page content if no page_builder data --}}
    @if(empty($entry->getMeta('page_builder')))
        <section class="py-16 px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl font-bold mb-8">{{ $entry->title }}</h1>
                @if(!empty($entry->featured_image))
                    <img src="{{ $entry->featured_image }}" alt="{{ $entry->title }}" class="w-full h-auto rounded-lg mb-8" />
                @endif
                <div class="prose prose-lg max-w-none">{!! $entry->content !!}</div>
            </div>
        </section>
    @endif
@endsection