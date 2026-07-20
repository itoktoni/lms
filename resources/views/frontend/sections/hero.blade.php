<section class="hero-section relative bg-gray-900 text-white py-24 px-4"
    @if(!empty($data['image'])) style="background-image: url('{{ $data['image'] }}'); background-size: cover; background-position: center;" @endif>
    @if(!empty($data['image']))
        <div class="absolute inset-0 bg-black/50"></div>
    @endif
    <div class="relative max-w-7xl mx-auto text-center">
        @if(!empty($data['title']))
            <h1 class="text-5xl font-bold mb-4">{{ $data['title'] }}</h1>
        @endif
        @if(!empty($data['subtitle']))
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">{{ $data['subtitle'] }}</p>
        @endif
        @if(!empty($data['button_text']) && !empty($data['button_url']))
            <a href="{{ $data['button_url'] }}" class="btn btn-primary btn-lg">
                {{ $data['button_text'] }}
            </a>
        @endif
    </div>
</section>