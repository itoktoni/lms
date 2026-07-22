@php
    $title = $data['title'] ?? 'Tingkatkan Keandalan Fasilitas Anda';
    $description = $data['description'] ?? '';
    $button_text = $data['button_text'] ?? '';
    $button_url = $data['button_url'] ?? '#';
    $button2_text = $data['button2_text'] ?? '';
    $button2_url = $data['button2_url'] ?? '#';
@endphp

<section class="py-24 relative overflow-hidden bg-white">
    <div class="absolute top-0 right-0 w-1/3 h-full emerald-gradient clip-path-slant opacity-10"></div>
    <div class="max-w-7xl mx-auto px-8 relative z-10 flex flex-col md:flex-row items-center gap-16">
        <div class="flex-grow">
            <h2 class="font-headline-xl text-headline-xl mb-6">{!! $title !!}</h2>
            @if($description)
                <p class="text-body-lg text-on-surface-variant max-w-xl mb-10">{{ $description }}</p>
            @endif
            <div class="flex flex-wrap gap-4">
                @if($button_text)
                    <a href="{{ $button_url }}" class="bg-primary text-on-primary px-10 py-5 rounded-xl font-headline-md text-lg shadow-xl shadow-primary/20 hover:scale-105 transition-all">{{ $button_text }}</a>
                @endif
                @if($button2_text)
                    <a href="{{ $button2_url }}" class="bg-white border-2 border-primary text-primary px-10 py-5 rounded-xl font-headline-md text-lg hover:bg-surface-container transition-all">{{ $button2_text }}</a>
                @endif
            </div>
        </div>
    </div>
</section>