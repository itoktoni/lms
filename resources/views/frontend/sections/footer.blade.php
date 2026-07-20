<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            {{-- Company Info --}}
            <div>
                @if(!empty($section['company_name']))
                    <h3 class="text-xl font-bold mb-4">{{ $section['company_name'] }}</h3>
                @endif
                @if(!empty($section['description']))
                    <p class="text-gray-400 leading-relaxed">{{ $section['description'] }}</p>
                @endif
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact</h4>
                <ul class="space-y-3 text-gray-400">
                    @if(!empty($section['email']))
                        <li>
                            <a href="mailto:{{ $section['email'] }}" class="hover:text-white transition-colors">
                                <i class="fas fa-envelope mr-2"></i>{{ $section['email'] }}
                            </a>
                        </li>
                    @endif
                    @if(!empty($section['phone']))
                        <li>
                            <a href="tel:{{ $section['phone'] }}" class="hover:text-white transition-colors">
                                <i class="fas fa-phone mr-2"></i>{{ $section['phone'] }}
                            </a>
                        </li>
                    @endif
                    @if(!empty($section['address']))
                        <li>
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $section['address'] }}
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Social --}}
            <div>
                <h4 class="text-lg font-semibold mb-4">Follow Us</h4>
                <div class="flex gap-4">
                    @if(!empty($section['facebook']))
                        <a href="{{ $section['facebook'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(!empty($section['instagram']))
                        <a href="{{ $section['instagram'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if(!empty($section['twitter']))
                        <a href="{{ $section['twitter'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
            {{ $section['copyright'] ?? '&copy; ' . date('Y') . ' All rights reserved.' }}
        </div>
    </div>
</footer>