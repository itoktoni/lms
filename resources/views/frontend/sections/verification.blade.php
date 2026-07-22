@php
    $title = $data['title'] ?? 'Verifikasi Sertifikat';
    $description = $data['description'] ?? '';
    $button_text = $data['button_text'] ?? 'Verifikasi Sekarang';
    $button_url = $data['button_url'] ?? '#';
@endphp

<section class="py-24 bg-surface" id="sertifikat">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">{{ $title }}</h2>
            @if($description)
                <p class="font-body-lg text-on-surface-variant max-w-2xl mx-auto">{{ $description }}</p>
            @endif
        </div>
        <div class="flex justify-center">
            @if($button_url && $button_text)
                <a href="{{ $button_url }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-on-primary font-label-lg hover:bg-primary-hover transition-colors">
                    {{ $button_text }}
                </a>
            @endif
        </div>
    </div>
</section>