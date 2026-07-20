<section class="slider-section py-16 px-4" data-autoplay="{{ $data['autoplay'] ?? false }}" data-dots="{{ $data['dots'] ?? true }}">
    <div class="max-w-7xl mx-auto">
        <div class="swiper">
            <div class="swiper-wrapper">
                @if(!empty($data['slides']))
                    @foreach($data['slides'] as $slide)
                    <div class="swiper-slide">
                        <div class="relative">
                            @if(!empty($slide['image']))
                                <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] ?? '' }}" class="w-full h-96 object-cover rounded-lg" />
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-lg">
                                <div class="text-center text-white px-4">
                                    @if(!empty($slide['title']))
                                        <h2 class="text-4xl font-bold mb-4">{{ $slide['title'] }}</h2>
                                    @endif
                                    @if(!empty($slide['description']))
                                        <p class="text-lg mb-6">{{ $slide['description'] }}</p>
                                    @endif
                                    @if(!empty($slide['button_text']) && !empty($slide['button_url']))
                                        <a href="{{ $slide['button_url'] }}" class="btn btn-primary">{{ $slide['button_text'] }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            @if($data['dots'] ?? true)
                <div class="swiper-pagination"></div>
            @endif
        </div>
    </div>
</section>