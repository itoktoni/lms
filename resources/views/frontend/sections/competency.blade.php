@php
    $title = $data['title'] ?? 'Kompetensi Teknis';
    $subtitle = $data['subtitle'] ?? '';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 bg-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                @if($subtitle)
                    <span class="font-label-md text-primary tracking-[0.2em] uppercase mb-4 block">{{ $subtitle }}</span>
                @endif
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-8">{{ $title }}</h2>
                <div class="space-y-4">
                    @foreach($items as $item)
                        <div class="flex items-start p-4 rounded-xl hover:bg-surface-container-low transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center mr-4 shrink-0 group-hover:scale-110 transition-transform">
                                @if(!empty($item['icon']))
                                    <img src="{{ $item['icon'] }}" alt="" class="w-6 h-6" />
                                @else
                                    <svg class="w-6 h-6 text-on-primary-container" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-headline-sm text-headline-sm mb-1">{{ $item['title'] ?? '' }}</h3>
                                <p class="text-on-surface-variant font-body-sm">{{ $item['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="relative">
                @if(!empty($data['image']))
                    <img class="w-full rounded-xl shadow-2xl relative z-10" src="{{ $data['image'] }}" alt="{{ $title }}" />
                @endif
                <div class="absolute -bottom-8 -right-8 w-full h-full border-2 border-primary/20 rounded-xl z-0"></div>
            </div>
        </div>
    </div>
</section>