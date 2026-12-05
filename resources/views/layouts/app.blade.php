<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>@yield('title', 'KOOTA SERVICE - Solusi Fasilitas Terintegrasi')</title>
    <meta name="description" content="Solusi terpadu untuk kebutuhan perawatan fasilitas dan manajemen lingkungan yang berkelanjutan di Surabaya, Sidoarjo, Gresik, Bali, Jakarta.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-[#292929] font-sans antialiased flex flex-col min-h-screen" x-data="{ sideDrawer: false }">

    <!-- Header / Navbar with Bubble Gloss Hover & Slide-out Menu -->
    <header x-data="{ openMegaMenu: false, openLang: false }" class="sticky top-0 z-50 bg-[#FFFEFC] border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Brand Logo (Exact Official Image from User) -->
            <a href="{{ route('home') }}" class="flex items-center group py-1">
                <img src="{{ asset('images/logo.png') }}" alt="KOOTA SERVICE" class="h-12 sm:h-14 w-auto object-contain transition-transform group-hover:scale-105">
            </a>

            <!-- Desktop Nav Links with Bubble Gloss Hover Effect -->
            <nav class="hidden lg:flex items-center space-x-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('home') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                    {{ __('Home') }}
                </a>

                <!-- Layanan Item: seluruh trigger membuka menu agar mudah digunakan di semua perangkat -->
                <div class="relative">
                    <button type="button" @click="openMegaMenu = !openMegaMenu" @click.outside="openMegaMenu = false" :aria-expanded="openMegaMenu" class="inline-flex items-center gap-1 px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('services.*') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                        <span>{{ __('Layanan') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 text-[#6F6A63]" :class="{ 'rotate-180 text-[#ac0c0c]': openMegaMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Mega Menu Dropdown — Only 3 Core Services -->
                    <div x-show="openMegaMenu" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 translate-y-2" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 translate-y-2" 
                         class="fixed left-1/2 top-[5.25rem] -translate-x-1/2 w-[min(800px,calc(100vw-2rem))] max-h-[calc(100dvh-6rem)] overflow-y-auto bg-[#FFFEFC] backdrop-blur-xl rounded-2xl shadow-2xl border border-[#E8E2D9] p-4 sm:p-6 lg:p-8 z-[60]"
                         style="display: none;">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4 lg:gap-6 text-left">
                            <!-- Home Cleaning -->
                            <a href="{{ route('services.show', 'home-cleaning') }}" class="group block space-y-1.5 p-4 rounded-xl hover:bg-red-50/50 transition-colors">
                                <h4 class="font-bold text-sm text-[#292929] group-hover:text-[#ac0c0c] transition-colors">{{ __('Pembersihan Rumah') }}</h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">{{ __('Pembersihan harian, pembersihan menyeluruh, sedot tungau kasur & sofa, sterilisasi hunian.') }}</p>
                            </a>

                            <!-- Perbaikan Rumah -->
                            <a href="{{ route('services.show', 'perbaikan-rumah') }}" class="group block space-y-1.5 p-4 rounded-xl hover:bg-red-50/50 transition-colors">
                                <h4 class="font-bold text-sm text-[#292929] group-hover:text-[#ac0c0c] transition-colors">{{ __('Perbaikan Rumah') }}</h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">{{ __('Tukang ahli, perbaikan kebocoran pipa, kelistrikan, servis AC & renovasi hunian.') }}</p>
                            </a>

                            <!-- Pengangkutan Sampah -->
                            <a href="{{ route('services.show', 'pengangkutan-sampah') }}" class="group block space-y-1.5 p-4 rounded-xl hover:bg-red-50/50 transition-colors">
                                <h4 class="font-bold text-sm text-[#292929] group-hover:text-[#ac0c0c] transition-colors">{{ __('Pengangkutan Sampah') }}</h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">{{ __('Pengangkutan rutin terjadwal, sampah komersial/kafe, dan evakuasi puing bangunan.') }}</p>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('about') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                    {{ __('Tentang') }}
                </a>
                <a href="{{ route('portfolio.index') }}" class="px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('portfolio.*') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                    {{ __('Portofolio') }}
                </a>
                <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('blog.*') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                    {{ __('Blog') }}
                </a>
                <a href="{{ route('consultation.index') }}" class="px-4 py-2 rounded-full text-[14px] font-semibold transition-all duration-300 hover:bg-white hover:backdrop-blur-md hover:shadow-[0_4px_16px_rgba(172,12,12,0.10)] hover:border hover:border-red-100/80 {{ request()->routeIs('consultation.*') ? 'text-[#ac0c0c] font-bold bg-red-50/70 border border-red-100/60' : 'text-[#292929] hover:text-[#ac0c0c]' }}">
                    {{ __('Konsultasi & Reservasi') }}
                </a>
            </nav>

            <!-- Actions: Konsultasi + Language Switcher + Hamburger Side Drawer Toggle -->
            <div class="flex items-center space-x-3">
                <!-- Consultation CTA Button with Urgency Green (WhatsApp Fast Response) -->
                <div class="group relative hidden sm:block">
                    <a href="https://wa.me/6281217597109?text=Halo%20KOOTA%20SERVICES,%20saya%20ingin%20berkonsultasi." target="_blank" aria-describedby="header-whatsapp-tooltip" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#16a34a] hover:bg-[#15803d] text-white font-extrabold text-xs sm:text-sm transition-all shadow-md hover:shadow-lg active:scale-95 ring-2 ring-emerald-400/30 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-500/40">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>{{ __('Chat WhatsApp') }}</span>
                    </a>

                    <div id="header-whatsapp-tooltip" role="tooltip" class="pointer-events-none invisible absolute right-0 top-full z-[60] w-[min(20rem,calc(100vw-2rem))] rounded-2xl border border-white/10 bg-black/75 p-4 text-left text-white shadow-[0_18px_40px_rgba(0,0,0,0.4)] backdrop-blur-md opacity-0 transition-opacity duration-200 group-hover:pointer-events-auto group-hover:visible group-hover:opacity-100 group-focus-within:pointer-events-auto group-focus-within:visible group-focus-within:opacity-100">
                        <h2 class="text-sm font-extrabold leading-snug text-white">
                            {{ __('Punya Rencana Perawatan Fasilitas & Proyek?') }}
                        </h2>
                        <p class="mt-2 text-xs leading-relaxed text-white/80">
                            {{ __('Konsultasikan kebutuhan perawatan fasilitas, pengangkutan limbah, atau renovasi Anda di Surabaya, Sidoarjo, Gresik, Bali, atau Jakarta bersama tim ahli kami hari ini.') }}
                        </p>
                    </div>
                </div>

                <!-- Modern Glossy Language Switcher with Flags -->
                <div class="relative" x-data="{ openLang: false }">
                    <button @click="openLang = !openLang" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/80 backdrop-blur-md border border-[#E8E2D9] text-sm font-semibold text-[#292929] hover:bg-white hover:shadow-md focus:outline-none transition-all duration-200">
                        @if(app()->getLocale() === 'en')
                            <img src="https://flagcdn.com/w40/us.png" alt="EN" class="w-5 h-3.5 rounded-sm object-cover shadow-xs">
                            <span class="text-xs font-bold">EN</span>
                        @else
                            <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 rounded-sm object-cover shadow-xs">
                            <span class="text-xs font-bold">ID</span>
                        @endif
                        <svg class="w-3 h-3 text-[#6F6A63] transition-transform duration-200" :class="{ 'rotate-180': openLang }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="openLang" 
                         @click.away="openLang = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-36 bg-[#FFFEFC]/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-[#E8E2D9] py-2 z-50"
                         style="display: none;">
                        <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold transition-colors {{ app()->getLocale() === 'en' ? 'text-[#ac0c0c] bg-red-50/60' : 'text-[#292929] hover:bg-[#EFEBE3]' }}">
                            <img src="https://flagcdn.com/w40/us.png" alt="EN" class="w-5 h-3.5 rounded-sm object-cover shadow-xs">
                            <span>English</span>
                        </a>
                        <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold transition-colors {{ app()->getLocale() === 'id' ? 'text-[#ac0c0c] bg-red-50/60' : 'text-[#292929] hover:bg-[#EFEBE3]' }}">
                            <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 rounded-sm object-cover shadow-xs">
                            <span>Indonesia</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile menu toggle -->
                <button @click="sideDrawer = true" class="lg:hidden px-3 py-2 rounded-xl border border-[#E8E2D9] text-xs font-bold text-[#292929] hover:bg-[#EFEBE3] hover:text-[#ac0c0c] hover:border-red-200 transition-all focus:outline-none" aria-label="{{ __('Buka Menu') }}">
                    {{ __('Menu') }}
                </button>
            </div>
        </div>
    </header>

    <!-- Side Drawer Menu Overlay & Slide-out Drawer Panel (Exact from Image 1) -->
    <div x-show="sideDrawer" 
         class="fixed inset-0 z-[100] flex justify-end" 
         style="display: none;">
        
        <!-- Backdrop -->
        <div x-show="sideDrawer"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sideDrawer = false"
             class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>

        <!-- Slide-out Drawer Container -->
        <div x-show="sideDrawer"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="relative w-full max-w-md bg-white h-full shadow-2xl z-10 flex flex-col justify-between overflow-y-auto">
            
            <div class="p-6 space-y-6">
                <!-- Drawer Header: Red Close Button (Image 1) -->
                <div class="flex items-center justify-between border-b border-[#E8E2D9] pb-4">
                    <a href="{{ route('home') }}" class="flex items-center py-1">
                        <img src="{{ asset('images/logo.png') }}" alt="KOOTA SERVICE" class="h-10 sm:h-12 w-auto object-contain">
                    </a>
                    <button @click="sideDrawer = false" class="w-10 h-10 rounded-full bg-red-50 text-[#ac0c0c] hover:bg-red-100 flex items-center justify-center transition-colors text-lg font-bold" aria-label="{{ __('Tutup Menu') }}">
                        {{ __('Tutup') }}
                    </button>
                </div>

                <!-- Navigation Accordion -->
                <nav class="space-y-4" x-data="{ openLayananMenu: true }">
                    
                    <!-- Layanan Accordion Header & Items (Image 1) -->
                    <div class="border-b border-[#E8E2D9] pb-4">
                        <div class="flex items-center justify-between py-2 text-base font-bold text-[#ac0c0c]">
                            <button type="button" @click="openLayananMenu = !openLayananMenu" class="text-left hover:underline focus:outline-none">
                                {{ __('Layanan') }}
                            </button>
                            <button type="button" @click="openLayananMenu = !openLayananMenu" class="p-1 text-[#ac0c0c] focus:outline-none">
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': !openLayananMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>

                        <!-- 3 Services Sub-Items -->
                        <div x-show="openLayananMenu" x-collapse class="space-y-4 pt-3 pl-2">
                            <!-- Item 1: Pembersihan Rumah -->
                            <a href="{{ route('services.show', 'home-cleaning') }}" @click="sideDrawer = false" class="block group space-y-1">
                                <h4 class="text-sm font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                    {{ __('Pembersihan Rumah') }}
                                </h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">
                                    {{ __('Pembersihan harian, pembersihan menyeluruh, sedot tungau kasur & sofa, sterilisasi hunian.') }}
                                </p>
                            </a>

                            <!-- Item 2: Perbaikan Rumah -->
                            <a href="{{ route('services.show', 'perbaikan-rumah') }}" @click="sideDrawer = false" class="block group space-y-1">
                                <h4 class="text-sm font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                    {{ __('Perbaikan Rumah') }}
                                </h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">
                                    {{ __('Tukang ahli, perbaikan pipa bocor, kelistrikan, servis AC & renovasi ruangan.') }}
                                </p>
                            </a>

                            <!-- Item 3: Pengangkutan Sampah -->
                            <a href="{{ route('services.show', 'pengangkutan-sampah') }}" @click="sideDrawer = false" class="block group space-y-1">
                                <h4 class="text-sm font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                    {{ __('Pengangkutan Sampah') }}
                                </h4>
                                <p class="text-xs text-[#6F6A63] leading-relaxed">
                                    {{ __('Solusi pengangkutan terjadwal residensial, komersial, dan evakuasi puing pascarenovasi.') }}
                                </p>
                            </a>
                        </div>
                    </div>

                    <!-- Tentang -->
                    <div class="border-b border-[#E8E2D9] pb-4">
                        <a href="{{ route('about') }}" @click="sideDrawer = false" class="block py-2 text-base font-bold text-[#292929] hover:text-[#ac0c0c] transition-colors">
                            {{ __('Tentang') }}
                        </a>
                    </div>

                    <!-- Portofolio -->
                    <div class="border-b border-[#E8E2D9] pb-4">
                        <a href="{{ route('portfolio.index') }}" @click="sideDrawer = false" class="block py-2 text-base font-bold text-[#292929] hover:text-[#ac0c0c] transition-colors">
                            {{ __('Portofolio') }}
                        </a>
                    </div>

                    <!-- Blog -->
                    <div class="border-b border-[#E8E2D9] pb-4">
                        <a href="{{ route('blog.index') }}" @click="sideDrawer = false" class="block py-2 text-base font-bold text-[#292929] hover:text-[#ac0c0c] transition-colors">
                            {{ __('Blog') }}
                        </a>
                    </div>

                    <!-- Konsultasi & Reservasi -->
                    <div class="border-b border-[#E8E2D9] pb-4">
                        <a href="{{ route('consultation.index') }}" @click="sideDrawer = false" class="block py-2 text-base font-bold text-[#292929] hover:text-[#ac0c0c] transition-colors">
                            {{ __('Konsultasi & Reservasi') }}
                        </a>
                    </div>

                    <!-- Language Switcher in Mobile Drawer -->
                    <div class="pt-2 flex items-center justify-between text-xs font-bold text-[#6F6A63]">
                        <span>{{ __('Pilihan Bahasa') }}</span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('locale.switch', 'id') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-extrabold transition-all {{ app()->getLocale() === 'id' ? 'bg-[#ac0c0c] text-white border-[#ac0c0c] shadow-xs' : 'bg-white text-[#292929] border-[#E8E2D9]' }}">
                                <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-4 h-3 rounded-xs object-cover">
                                <span>ID</span>
                            </a>
                            <a href="{{ route('locale.switch', 'en') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-extrabold transition-all {{ app()->getLocale() === 'en' ? 'bg-[#ac0c0c] text-white border-[#ac0c0c] shadow-xs' : 'bg-white text-[#292929] border-[#E8E2D9]' }}">
                                <img src="https://flagcdn.com/w40/us.png" alt="EN" class="w-4 h-3 rounded-xs object-cover">
                                <span>EN</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Drawer Bottom Actions (WhatsApp Urgency Green) -->
            <div class="p-6 border-t border-[#E8E2D9] bg-[#FFFEFC] space-y-4">
                <a href="https://wa.me/6281217597109?text=Halo%20KOOTA%20SERVICES,%20saya%20ingin%20berkonsultasi." target="_blank" @click="sideDrawer = false" class="flex items-center justify-center gap-2 w-full py-3.5 text-center rounded-xl bg-[#16a34a] hover:bg-[#15803d] text-white font-extrabold text-sm shadow-md transition-all active:scale-95">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>{{ __('Konsultasi WhatsApp') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating Chatbot Widget -->
    <div x-data="kootaChatbot"
         x-init="
            locale = '{{ app()->getLocale() }}';
            messages = [{ role: 'bot', text: '{{ addslashes(__('Halo! Saya asisten virtual KOOTA Services. Ada yang bisa kami bantu seputar pembersihan rumah (home cleaning), perbaikan & tukang, atau pengangkutan sampah?')) }}' }];
            suggestions = [
                '{{ addslashes(__('Cuci toren air & tandon')) }}',
                '{{ addslashes(__('Sedot tungau kasur & sofa')) }}',
                '{{ addslashes(__('Perbaikan atap bocor')) }}',
                '{{ addslashes(__('Angkut puing renovasi')) }}',
                '{{ addslashes(__('Apakah survei gratis?')) }}'
            ];
         "
         class="fixed bottom-3 right-3 sm:bottom-5 sm:right-6 z-[100] flex flex-col items-end">
        <!-- Chatbot Room Window -->
        <div
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-6 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-6 scale-95"
            x-cloak
            class="mb-2.5 w-[min(94vw,380px)] h-[min(460px,calc(100dvh-7rem))] overflow-hidden rounded-3xl border border-[#E8E2D9] bg-[#FFFEFC] shadow-[0_20px_50px_rgba(0,0,0,0.2)] flex flex-col"
        >
            <!-- Chat Header -->
            <div class="shrink-0 flex items-center justify-between bg-[#ac0c0c] px-4 py-3 text-white shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="relative w-10 h-10 rounded-full bg-white/10 p-0.5 flex items-center justify-center shrink-0 border border-white/20">
                        <img src="{{ asset('images/bot.png') }}" alt="KOOTA Assistant" class="h-full w-full object-contain">
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#ac0c0c]"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-bold leading-tight">KOOTA Assistant</p>
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold uppercase bg-white/20 text-white tracking-wider">AI Bot</span>
                        </div>
                        <p class="text-[11px] text-red-100 font-medium">{{ __('Online • Siap Menjawab 24/7') }}</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="closeChat()"
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition cursor-pointer"
                    aria-label="{{ __('Tutup chat') }}"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Messages Stream -->
            <div x-ref="messageContainer" class="flex-1 min-h-0 overflow-y-auto p-4 space-y-3 bg-[#FFFEFC]">
                <template x-for="(message, index) in messages" :key="index">
                    <div :class="message.role === 'user' ? 'flex justify-end' : 'flex justify-start gap-2.5'">
                        <template x-if="message.role === 'bot'">
                            <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center shrink-0 mt-0.5 border border-red-200">
                                <img src="{{ asset('images/bot.png') }}" class="w-5 h-5 object-contain">
                            </div>
                        </template>

                        <div
                            class="max-w-[85%] rounded-2xl px-4 py-2.5 text-xs sm:text-sm leading-relaxed whitespace-pre-line shadow-[0_2px_10px_rgba(41,41,41,0.04)] font-normal"
                            :class="message.role === 'user'
                                ? 'bg-[#ac0c0c] text-white rounded-br-xs'
                                : 'bg-white text-[#292929] border border-[#E8E2D9] rounded-tl-xs'"
                            x-text="message.text"
                        ></div>
                    </div>
                </template>

                <!-- Loading Bubble -->
                <div x-show="isSending" class="flex items-center gap-2 text-left" x-cloak>
                    <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center shrink-0 border border-red-200">
                        <img src="{{ asset('images/bot.png') }}" class="w-5 h-5 object-contain">
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-2xl bg-[#FFFEFC] border border-[#E8E2D9] px-3.5 py-2 text-xs text-[#6F6A63] shadow-[0_2px_10px_rgba(41,41,41,0.04)]">
                        <span class="flex gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ac0c0c] animate-bounce" style="animation-delay: 0ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ac0c0c] animate-bounce" style="animation-delay: 150ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#ac0c0c] animate-bounce" style="animation-delay: 300ms"></span>
                        </span>
                        <span class="text-[11px] font-medium text-[#6F6A63]">{{ __('Mengetik jawaban...') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Suggestions Pills -->
            <div class="shrink-0 px-3 py-2 bg-white border-t border-[#E8E2D9] flex gap-1.5 overflow-x-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                <template x-for="(sug, sIdx) in suggestions" :key="sIdx">
                    <button
                        type="button"
                        @click="sendSuggestion(sug)"
                        class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#EFEBE3] hover:bg-red-50 text-[#292929] hover:text-[#ac0c0c] hover:border-red-200 border border-transparent transition-colors cursor-pointer"
                        x-text="sug"
                    ></button>
                </template>
            </div>

            <!-- Chat Input Footer -->
            <form @submit.prevent="sendMessage" class="shrink-0 p-3 bg-white border-t border-[#E8E2D9] flex items-center gap-2">
                <input
                    x-ref="chatInput"
                    x-model="draft"
                    type="text"
                    placeholder="{{ __('Tanya harga, layanan, survei...') }}"
                    class="flex-1 rounded-full border border-[#E8E2D9] bg-[#FFFEFC] px-4 py-2 text-xs sm:text-sm text-[#292929] placeholder:text-[#6F6A63] focus:bg-white focus:border-[#ac0c0c] focus:ring-1 focus:ring-[#ac0c0c] focus:outline-none"
                >
                <button
                    type="submit"
                    :disabled="isSending || !draft.trim()"
                    class="h-9 w-9 rounded-full bg-[#ac0c0c] hover:bg-[#8f0a0a] text-white flex items-center justify-center shrink-0 transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer shadow-xs"
                    aria-label="{{ __('Kirim pesan') }}"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Floating Mascot Button Trigger -->
        <div class="flex items-center gap-2.5">
            <!-- Speech Bubble Hint when Closed -->
            <button
                type="button"
                x-show="!isOpen"
                @click="toggleChat()"
                class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-[#FFFEFC] border border-[#E8E2D9] shadow-md text-xs font-bold text-[#292929] hover:border-[#ac0c0c] hover:text-[#ac0c0c] transition-all cursor-pointer"
            >
                <span>{{ __('Ada yang bisa dibantu?') }}</span>
            </button>

            <!-- WhatsApp Contact Button -->
            <a
                href="https://wa.me/6281217597109?text={{ urlencode('Halo KOOTA Production, saya ingin bertanya tentang layanan.') }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="{{ __('Chat WhatsApp KOOTA Production') }}"
                title="{{ __('Chat WhatsApp KOOTA Production') }}"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border-2 border-white bg-[#25d366] text-white shadow-md transition-transform hover:scale-110 hover:bg-[#16a34a] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-300"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.48 0 .13 5.34.12 11.92c0 2.1.55 4.15 1.6 5.96L0 24l6.27-1.64a11.9 11.9 0 0 0 5.78 1.47h.01c6.58 0 11.93-5.35 11.94-11.93a11.86 11.86 0 0 0-3.48-8.42ZM12.06 21.8h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.72.98.99-3.63-.23-.37a9.87 9.87 0 0 1-1.52-5.27c0-5.47 4.46-9.92 9.94-9.92a9.87 9.87 0 0 1 7.03 2.91 9.87 9.87 0 0 1 2.9 7.04c0 5.48-4.45 9.94-9.98 9.94Zm5.45-7.44c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.08-.12-.27-.2-.57-.35Z"/>
                </svg>
            </a>

            <!-- Mascot Button -->
            <button
                type="button"
                @click="toggleChat()"
                class="group relative flex h-14 w-14 items-center justify-center rounded-full bg-[#FFFEFC] p-1 shadow-[0_8px_25px_rgba(172,12,12,0.20)] border-2 border-[#ac0c0c] transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer"
                aria-label="{{ __('Buka Chatbot KOOTA') }}"
            >
                <img
                    src="{{ asset('images/bot.png') }}"
                    alt="KOOTA Assistant Mascot"
                    class="h-full w-full object-contain transition-transform group-hover:scale-105"
                >
                <span class="absolute top-0 right-0 flex h-3.5 w-3.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-white"></span>
                </span>
            </button>
        </div>
    </div>

    <!-- Scroll to Top Floating Button -->
    <div
        x-data="{
            showTopBtn: false,
            chatOpen: false,
            init() {
                const updateVisibility = () => {
                    this.showTopBtn = (window.pageYOffset || document.documentElement.scrollTop || window.scrollY || 0) > 300;
                };
                window.addEventListener('scroll', updateVisibility, { passive: true });
                updateVisibility();
            },
            scrollToTop() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        }"
        @koota-chat-state.window="chatOpen = Boolean($event.detail?.isOpen)"
        x-show="showTopBtn && !chatOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-90"
        class="fixed bottom-[82px] right-[22px] sm:bottom-[102px] sm:right-[32px] z-40"
        x-cloak
    >
        <button
            type="button"
            @click="scrollToTop()"
            class="group flex h-11 w-11 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-white/95 backdrop-blur-md text-[#ac0c0c] border border-[#E8E2D9] shadow-[0_6px_20px_rgba(0,0,0,0.12)] hover:bg-[#ac0c0c] hover:text-white hover:border-[#ac0c0c] hover:shadow-[0_8px_24px_rgba(172,12,12,0.35)] active:scale-95 transition-all duration-300 cursor-pointer"
            aria-label="{{ __('Kembali ke Atas') }}"
            title="{{ __('Kembali ke Atas') }}"
        >
            <svg class="h-5 w-5 transition-transform duration-300 group-hover:-translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </button>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white pt-16 pb-12 border-t border-neutral-800">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                
                <!-- Col 1: Brand Info -->
                <div class="md:col-span-5 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/logo.png') }}" alt="KOOTA SERVICE" class="h-14 w-auto object-contain bg-white/95 p-1 rounded-xl shadow-md">
                    </a>
                    <p class="text-xs text-[#6F6A63] leading-relaxed max-w-sm">
                        {{ __('Solusi terpercaya untuk kebersihan, perbaikan, dan perawatan rumah terpadu di Surabaya, Sidoarjo, Gresik, Bali, dan Jakarta.') }}
                    </p>

                    @php
                        $socialLinks = [
                            [
                                'name' => 'Instagram',
                                'href' => 'https://www.instagram.com/koota.service/',
                                'active' => true,
                                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width: 20px; height: 20px; fill: currentColor"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.25-3.75a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5z"/></svg>'
                            ],
                            [
                                'name' => 'Facebook',
                                'href' => null,
                                'active' => false,
                                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width: 20px; height: 20px; fill: currentColor"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.02 4.388 11.017 10.125 11.927v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.696 4.533-4.696 1.313 0 2.686.236 2.686.236v2.97h-1.513c-1.49 0-1.956.932-1.956 1.887v2.266h3.328l-.532 3.49h-2.796V24C19.612 23.09 24 18.093 24 12.073z"/></svg>'
                            ],
                            [
                                'name' => 'TikTok',
                                'href' => null,
                                'active' => false,
                                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width: 20px; height: 20px; fill: currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>'
                            ],
                            [
                                'name' => 'X (Twitter)',
                                'href' => null,
                                'active' => false,
                                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width: 19px; height: 19px; fill: currentColor"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.634 7.584H.478l8.6-9.83L0 1.154h7.594l5.243 6.932zm-1.291 19.49h2.039L6.486 3.24H4.298z"/></svg>'
                            ],
                            [
                                'name' => 'LinkedIn',
                                'href' => null,
                                'active' => false,
                                'svg' => '<svg viewBox="0 0 24 24" aria-hidden="true" style="width: 19px; height: 19px; fill: currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>'
                            ]
                        ];
                    @endphp

                    <div class="flex items-center gap-3 pt-2">
                        @foreach($socialLinks as $social)
                            @if($social['active'])
                                <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}" class="inline-flex w-11 h-11 rounded-xl items-center justify-center bg-white text-[#ac0c0c] hover:bg-[#ac0c0c] hover:text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                                    {!! $social['svg'] !!}
                                </a>
                            @else
                                <span aria-label="{{ $social['name'] }}" class="inline-flex w-11 h-11 rounded-xl items-center justify-center bg-white text-[#ac0c0c] shadow-sm cursor-default">
                                    {!! $social['svg'] !!}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Col 2: Layanan Utama -->
                <div class="md:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">{{ __('Layanan Utama') }}</h4>
                    <ul class="space-y-2 text-xs text-neutral-400">
                        <li><a href="{{ route('services.show', 'home-cleaning') }}" class="hover:text-emerald-400 transition-colors">{{ __('Home Cleaning') }}</a></li>
                        <li><a href="{{ route('services.show', 'perbaikan-rumah') }}" class="hover:text-emerald-400 transition-colors">{{ __('Perbaikan Rumah') }}</a></li>
                        <li><a href="{{ route('services.show', 'pengangkutan-sampah') }}" class="hover:text-emerald-400 transition-colors">{{ __('Pengangkutan Sampah') }}</a></li>
                    </ul>
                </div>

                <!-- Col 3: Perusahaan -->
                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">{{ __('Perusahaan') }}</h4>
                    <ul class="space-y-2 text-xs text-neutral-400">
                        <li><a href="{{ route('about') }}" class="hover:text-emerald-400 transition-colors">{{ __('Tentang Kami') }}</a></li>
                        <li><a href="{{ route('portfolio.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('Portofolio') }}</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('Blog') }}</a></li>
                        <li><a href="{{ route('consultation.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('Hubungi Kami') }}</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 border-t border-neutral-800 flex flex-col sm:flex-row items-center justify-between text-xs text-neutral-400 gap-4">
                <p>© {{ date('Y') }} KOOTA SERVICE. {{ __('Kita Wujudkan') }} <span class="text-emerald-400 font-bold">{{ __('Kota Bersih') }}</span></p>
                <div class="flex items-center gap-3">
                    <span>Surabaya, Sidoarjo, Gresik, Bali, Jakarta</span>
                    <a href="{{ route('admin.login') }}" class="text-neutral-500 hover:text-neutral-300 text-[11px] transition-colors" title="Akses Panel Internal Admin">
                        • Admin Area
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
