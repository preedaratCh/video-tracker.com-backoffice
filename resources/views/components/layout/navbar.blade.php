{{-- Modern Responsive Navbar --}}
<style>
    /* Logo width responsive scaling */
    /* Logo width responsive scaling */
    .w-logo {
        width: 100%;
        max-width: 300px;
        transition: all 0.3s ease;
    }
    @media (min-width: 640px) { .w-logo { width: 80%; max-width: 280px; } }
    @media (min-width: 768px) { .w-logo { width: 60%; max-width: 260px; } }
    @media (min-width: 1024px) { .w-logo { width: 20%; max-width: 240px; } }
    @media (min-width: 1280px) { .w-logo { width: 21%; max-width: 250px; } }
    @media (min-width: 1536px) { .w-logo { width: 30%; max-width: 350px; } }

    /* Menu text size responsive scaling */
    .text-menu-size {
        font-size: 0.875rem; /* 14px base */
        transition: font-size 0.3s ease;
        line-height: 1.5;
    }
    @media (min-width: 640px) { .text-menu-size { font-size: 0.9375rem !important; } } /* 15px */
    @media (min-width: 768px) { .text-menu-size { font-size: 1rem !important; } } /* 16px */
    @media (min-width: 1024px) { .text-menu-size { font-size: 1.125rem !important; } } /* 18px */
    @media (min-width: 1280px) { .text-menu-size { font-size: 0.7rem !important; } } /* 20px */
    @media (min-width: 1536px) { .text-menu-size { font-size: 1rem !important; } }
</style>
<nav class="bg-white shadow-lg relative" x-data="{ mobileMenuOpen: false, activeDropdown: null }">
    <div class="px-6 py-4">
        <!-- Main navbar content -->
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center w-logo">
                {{-- <img src="{{ asset('images/logo-01.png') }}" alt="Hub Of Flowers" class="h-20"> --}}
                <img src="{{ asset('images/logo.png') }}" alt="Hub Of Flowers" style="width: 20%">
                <a href="{{ url('/') }}" class="ml-2 text-menu-size font-bold uppercase text-gray-800 hover:text-gray-600 transition-colors">
                    {{ __('ui.hub_of_flowers_logo') }}
                    {{-- {{ __('ui.hub_of_flowers_logo') }} --}}
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-6">
                @php
                    $menu = App\Helpers\AppHelper::getMenuForGuest();
                @endphp
                
                @foreach ($menu as $index => $item)
                    @php
                        $hasSubMenu = count($item['sub_pages']) > 0;
                        $url = $hasSubMenu ? '#' : $item['url'];
                        $isActive = request()->fullUrlIs($item['url'] . '*');
                    @endphp
                    
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button 
                            @if($hasSubMenu) @click="open = !open" @else onclick="window.location.href='{{ $url }}'" @endif
                            class="flex items-center px-2 py-2 text-gray-700 hover:text-gray-900 font-medium transition-colors duration-200 text-menu-size {{ $isActive ? 'text-blue-600 border-b-2 border-blue-600' : '' }}"
                        >
                            {{ $item['name'] }}
                            @if($hasSubMenu)
                                <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            @endif
                        </button>

                        @if($hasSubMenu)
                            <!-- Desktop Dropdown -->
                            <div 
                                x-show="open" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-1 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-1 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50"
                                style="display: none;"
                            >
                                @foreach($item['sub_pages'] as $subItem)
                                    <a href="{{ $subItem['url'] }}" 
                                       class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors duration-150">
                                        {{ $subItem['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <!-- Language Switcher -->
                <x-layout.language-switcher />
            </div>

            <!-- Mobile Menu Button -->
            <button 
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="md:hidden p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors duration-200"
            >
                <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div 
        x-show="mobileMenuOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden"
        style="display: none;"
        @click="mobileMenuOpen = false"
    ></div>

    <!-- Mobile Menu -->
    <div 
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform -translate-x-full"
        x-transition:enter-end="opacity-100 transform translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-x-0"
        x-transition:leave-end="opacity-0 transform -translate-x-full"
        class="fixed top-0 left-0 h-full w-80 bg-white shadow-2xl z-50 md:hidden overflow-y-auto"
        style="display: none;"
    >
        <!-- Mobile Menu Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Hub Of Flowers" class="w-12 h-12">
                <span class="ml-2 text-lg font-bold text-gray-800">Hub Of Flowers</span>
            </div>
            <button @click="mobileMenuOpen = false" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Items -->
        <div class="py-4">
            @foreach ($menu as $index => $item)
                @php
                    $hasSubMenu = count($item['sub_pages']) > 0;
                    $url = $hasSubMenu ? '#' : $item['url'];
                    $isActive = request()->fullUrlIs($item['url'] . '*');
                @endphp
                
                <div class="border-b border-gray-100 last:border-b-0">
                    @if($hasSubMenu)
                        <!-- Menu item with submenu -->
                        <button 
                            @click="activeDropdown = activeDropdown === {{ $index }} ? null : {{ $index }}"
                            class="w-full flex items-center justify-between px-6 py-4 text-left text-gray-700 hover:bg-gray-50 transition-colors duration-200 {{ $isActive ? 'text-blue-600 bg-blue-50' : '' }}"
                        >
                            <span class="font-medium">{{ $item['name'] }}</span>
                            <svg 
                                class="h-5 w-5 transition-transform duration-200" 
                                :class="{ 'rotate-180': activeDropdown === {{ $index }} }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Submenu -->
                        <div 
                            x-show="activeDropdown === {{ $index }}"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 max-h-0"
                            x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 max-h-96"
                            x-transition:leave-end="opacity-0 max-h-0"
                            class="bg-gray-50 overflow-hidden"
                            style="display: none;"
                        >
                            @foreach($item['sub_pages'] as $subItem)
                                <a href="{{ $subItem['url'] }}" 
                                   class="block px-8 py-3 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors duration-150"
                                   @click="mobileMenuOpen = false">
                                    {{ $subItem['name'] }}
                                </a>
                            @endforeach
                        </div>
                    @else
                        <!-- Simple menu item -->
                        <a href="{{ $url }}" 
                           class="block px-6 py-4 text-gray-700 hover:bg-gray-50 transition-colors duration-200 {{ $isActive ? 'text-blue-600 bg-blue-50 border-r-4 border-blue-600' : '' }}"
                           @click="mobileMenuOpen = false">
                            <span class="font-medium">{{ $item['name'] }}</span>
                        </a>
                    @endif
                </div>
            @endforeach
            
            <!-- Mobile Language Switcher -->
            <div class="px-6 py-4 border-t border-gray-200">
                <x-layout.language-switcher />
            </div>
        </div>
    </div>
</nav>

<script>
    // Close mobile menu when clicking outside
    document.addEventListener('alpine:init', () => {
        Alpine.data('navbar', () => ({
            mobileMenuOpen: false,
            activeDropdown: null,
            
            closeMobileMenu() {
                this.mobileMenuOpen = false;
                this.activeDropdown = null;
            }
        }));
    });
</script>