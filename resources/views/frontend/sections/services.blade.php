@php
    $title = $data['title'] ?? 'Layanan';
    $description = $data['description'] ?? '';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <span class="font-label-md text-primary tracking-[0.2em] uppercase mb-4 block">Layanan Kami</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">{{ $title }}</h2>
            @if($description)
                <p class="font-body-lg text-on-surface-variant max-w-2xl mx-auto">{{ $description }}</p>
            @endif
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($items as $index => $item)
                @if($index % 2 == 0)
                    <div class="glass-card p-10 rounded-xl flex flex-col justify-center group hover:-translate-y-2 transition-all duration-300">
                        <h3 class="font-headline-md text-headline-md mb-4">{{ $item['title'] ?? '' }}</h3>
                        <p class="text-on-surface-variant font-body-md mb-6 leading-relaxed">{{ $item['description'] ?? '' }}</p>
                        <a href="{{ $item['button_url'] ?? '#' }}" class="inline-flex items-center text-primary font-label-lg group-hover:translate-x-1 transition-transform">
                            {{ $item['button_text'] ?? 'Pelajari Lebih Lanjut' }}
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                @else
                    <div class="flex justify-center items-center p-10 relative">
                        <div class="w-full aspect-square rounded-xl overflow-hidden shadow-2xl relative">
                            <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" src="{{ $item['image'] ?? '' }}" alt="{{ $item['title'] ?? '' }}" />
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>