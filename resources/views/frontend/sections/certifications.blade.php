@php
    $title = $data['title'] ?? 'Standar Kualitas Kami';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="font-headline-lg text-headline-lg text-on-surface">{{ $title }}</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($items as $item)
                <div class="glass-card p-8 rounded-xl flex flex-col items-center text-center group hover:-translate-y-2 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 gold-shimmer opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-24 h-24 mb-6 relative">
                        <img class="w-full h-full object-contain" src="{{ $item['image'] ?? '' }}" alt="{{ $item['title'] ?? '' }}" />
                    </div>
                    <h3 class="font-headline-md text-headline-md mb-2">{{ $item['title'] ?? '' }}</h3>
                    <p class="text-on-surface-variant font-body-md">{{ $item['description'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>