<section class="cta-section py-16 px-4"
    @if(!empty($data['background_color'])) style="background-color: {{ $data['background_color'] }}" @endif>
    <div class="max-w-4xl mx-auto text-center">
        @if(!empty($data['title']))
            <h2 class="text-4xl font-bold mb-4">{{ $data['title'] }}</h2>
        @endif
        @if(!empty($data['description']))
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">{{ $data['description'] }}</p>
        @endif
        @if(!empty($data['button_text']) && !empty($data['button_url']))
            <a href="{{ $data['button_url'] }}" class="btn btn-primary btn-lg">
                {{ $data['button_text'] }}
            </a>
        @endif
    </div>
</section>