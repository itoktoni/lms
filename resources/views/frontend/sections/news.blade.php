@php
    $title = $data['title'] ?? 'Berita & Aktivitas';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <span class="font-label-md text-primary tracking-[0.2em] uppercase mb-4 block">Update Terkini</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">{{ $title }}</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($items as $item)
                <a href="{{ $item['url'] ?? '#' }}" class="glass-card rounded-xl overflow-hidden group hover:-translate-y-2 transition-all duration-300 block">
                    @if(!empty($item['image']))
                        <div class="h-48 overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" />
                        </div>
                    @endif
                    <div class="p-8">
                        @if(!empty($item['date']))
                            <span class="text-on-surface-variant font-body-sm mb-3 block">{{ $item['date'] }}</span>
                        @endif
                        <h3 class="font-headline-sm text-headline-sm mb-3">{{ $item['title'] ?? '' }}</h3>
                        @if(!empty($item['description']))
                            <p class="text-on-surface-variant font-body-sm line-clamp-3">{{ $item['description'] }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>