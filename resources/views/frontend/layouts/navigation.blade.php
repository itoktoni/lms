<nav class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md border-b border-outline-variant/30 shadow-sm transition-all duration-300" id="main-nav">
    <div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img alt="ECM Logo" class="h-10 w-auto" src="https://ecm.co.id/assets/img/ecm.png" />
                <span class="font-headline-md text-headline-md font-bold text-primary hidden">ECM</span>
            </a>
        </div>
        <div class="hidden md:flex items-center space-x-8">
            <a class="font-label-md text-label-md {{ request()->routeIs('home') ? 'text-secondary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-300" href="{{ route('home') }}">Home</a>
            @if($menu && $menu->items)
                @foreach($menu->getItemsCollection()->where('location', 'main')->sortBy('sort_order') as $item)
                    @if(isset($item['url']) && $item['url'])
                        <a class="font-label-md text-label-md {{ request()->is($item['url']) ? 'text-secondary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors duration-300" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    @endif
                @endforeach
            @endif
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors duration-300" href="#services">Pelayanan</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors duration-300" href="#contact">Hubungi Kami</a>
        </div>
        <div class="flex items-center gap-6">
            <button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors">search</button>
            <a href="#order" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all">Order Sekarang</a>
        </div>
    </div>
</nav>
