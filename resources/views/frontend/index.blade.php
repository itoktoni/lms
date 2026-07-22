@extends('frontend.layouts.public')

@section('title', $homeEntry?->title ?? 'ECM - PT. Elsyahfi Calibratech Mandiri')

@section('content')
    @php
        // Extract slider slides from page_builder data and separate other sections
        $sliderItems = [];
        $otherSectionsHtml = '';
        if ($homeEntry) {
            $pbMeta = $homeEntry->getMeta('page_builder');
            if (is_array($pbMeta)) {
                $otherSections = [];
                foreach ($pbMeta as $section) {
                    if (($section['_layout'] ?? '') === 'slider') {
                        $sliderItems = $section['slider'] ?? [];
                    } else {
                        $otherSections[] = $section;
                    }
                }
                // Render non-slider sections via ContainerRenderer
                if (!empty($otherSections)) {
                    $containerField = \App\Models\CustomField::where('name', 'page_builder')->first();
                    if ($containerField && $containerField->isContainerType()) {
                        foreach ($otherSections as $idx => $section) {
                            $otherSectionsHtml .= \App\Services\ContainerRenderer::renderSection($containerField, $section['_layout'] ?? '', $section, $idx);
                        }
                    }
                }
            }
        }
    @endphp

    @if(!empty($sliderItems))
    <!-- Hero Section Fullscreen Slider -->
    <div class="hero-main-slider">
        <div class="hs-track">
            @foreach($sliderItems as $slide)
            <div class="hs-slide">
                <div class="absolute inset-0 z-0">
                    @if(!empty($slide['image']))
                        <img data-alt="{{ $slide['text'] ?? '' }}" src="{{ $slide['image'] }}" />
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-background/95 via-background/60 to-transparent z-10"></div>
                </div>
                <div class="relative z-20 max-w-7xl mx-auto px-4 md:px-8 w-full">
                    <div class="hs-content max-w-2xl glass-card p-6 md:p-12 rounded-xl">
                        @if(!empty($slide['text']))
                            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10">{!! $slide['text'] !!}</p>
                        @endif
                        <div class="flex flex-wrap gap-4">
                            @if(!empty($slide['button_text']))
                                <a href="{{ $slide['button_url'] ?? '#order' }}" class="bg-primary text-on-primary px-6 md:px-8 py-3 md:py-4 rounded-lg font-label-md text-base md:text-lg flex items-center gap-2 hover:shadow-lg transition-all group">{{ $slide['button_text'] }} <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span></a>
                            @endif
                            <a href="#services" class="border border-outline px-6 md:px-8 py-3 md:py-4 rounded-lg font-label-md text-base md:text-lg hover:bg-surface-container transition-all">Layanan Kami</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="hs-arrow hs-prev" aria-label="Prev"><span class="material-symbols-outlined text-on-surface">chevron_left</span></button>
        <button class="hs-arrow hs-next" aria-label="Next"><span class="material-symbols-outlined text-on-surface">chevron_right</span></button>
        <div class="hs-dots">
            @foreach($sliderItems as $i => $slide)
                <span class="hs-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Render CMS page_builder sections (non-slider) via ContainerRenderer --}}
    {!! $otherSectionsHtml !!}
@endsection
