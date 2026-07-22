@php
    $title = $section['title'] ?? 'Dipercaya Oleh';
    $logos = $section['logos'] ?? [];
@endphp

<section class="py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-12">
            <span class="font-label-sm text-primary tracking-[0.25em] uppercase mb-2 block">Daftar Klien Kami</span>
            <h2 class="font-headline-md text-headline-md text-on-surface">{{ $title }}</h2>
        </div>
        @if(!empty($logos))
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                @foreach($logos as $logo)
                    <div class="flex items-center justify-center p-6 bg-white rounded-xl border border-outline-variant/30 hover:shadow-lg hover:-translate-y-1 transition-all">
                        @if(!empty($logo['image']))
                            <img src="{{ $logo['image'] }}" alt="{{ $logo['name'] ?? '' }}" class="max-h-12 w-auto object-contain" />
                        @else
                            <span class="font-label-md text-on-surface-variant text-center">{{ $logo['name'] ?? '' }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>