@extends('layouts.app')

@section('title', __('Tentang KOOTA SERVICES - Solusi Fasilitas Terintegrasi'))

@section('content')
    <!-- 1. Hero Section (Clean Light Editorial) -->
    <section class="relative bg-white border-b border-slate-200/70 overflow-hidden">
        <div class="relative isolate min-h-[280px] sm:min-h-[340px] w-full flex items-center justify-center" aria-labelledby="about-hero-title">
            <video class="absolute inset-0 h-full w-full object-cover opacity-35" autoplay muted loop playsinline aria-hidden="true" tabindex="-1">
                <source src="{{ asset('images/koota.mp4') }}" type="video/mp4">
            </video>

            <div class="absolute inset-0 bg-gradient-to-b from-white/85 via-white/80 to-white"></div>

            <div class="relative z-10 max-w-[1000px] mx-auto px-5 py-16 sm:py-20 text-center space-y-4">
                <h1 id="about-hero-title" class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                    {{ __('Tentang') }} <span class="text-[#ac0c0c]">KOOTA Services</span>
                </h1>
                <p class="mx-auto max-w-2xl text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ __('Mitra terpercaya untuk layanan fasilitas komersial, industri, dan perumahan di Surabaya, Sidoarjo, Gresik, Bali, dan Jakarta. Kami mendedikasikan diri untuk menciptakan lingkungan yang bersih, aman, dan berkelanjutan.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- 2. Visi, Misi & Rekam Jejak -->
    <section id="vision-mission" class="py-14 md:py-18 bg-slate-50/70 border-b border-slate-200/70" aria-labelledby="vision-mission-title">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Vision + Stats Card (Clean Light Design) -->
            <article class="rounded-2xl bg-white p-6 sm:p-10 border border-slate-200/90 shadow-2xs">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-3">
                        <span class="text-[11px] font-bold tracking-widest uppercase text-[#ac0c0c] block">
                            {{ __('Visi Utama') }} · KOOTA SERVICES
                        </span>
                        <blockquote id="vision-mission-title" class="border-l-2 border-[#ac0c0c] pl-4 text-base sm:text-lg font-medium text-slate-800 leading-relaxed">
                            "{{ __('Menjadi penyedia layanan perawatan fasilitas, kebersihan profesional, dan manajemen lingkungan terkemuka di Indonesia dengan standar kualitas unggul, inovatif, dan berkelanjutan.') }}"
                        </blockquote>
                    </div>

                    <div class="lg:col-span-5">
                        <dl class="grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                <dd class="text-xl sm:text-2xl font-extrabold text-slate-900">10+</dd>
                                <dt class="mt-1 text-[11px] font-medium text-slate-500 uppercase tracking-wide">{{ __('Tahun Pengalaman') }}</dt>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                <dd class="text-xl sm:text-2xl font-extrabold text-slate-900">200+</dd>
                                <dt class="mt-1 text-[11px] font-medium text-slate-500 uppercase tracking-wide">{{ __('Klien') }}</dt>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                <dd class="text-xl sm:text-2xl font-extrabold text-slate-900">50+</dd>
                                <dt class="mt-1 text-[11px] font-medium text-slate-500 uppercase tracking-wide">{{ __('Gedung') }}</dt>
                            </div>
                        </dl>
                    </div>
                </div>
            </article>

            <!-- 3 Mission Pillars -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-[#ac0c0c]">{{ __('Misi Kami') }}</span>
                        <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            {{ __('Komitmen Nyata di Setiap Operasional') }}
                        </h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">
                        {{ __('Surabaya • Sidoarjo • Gresik • Bali • Jakarta') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <article class="rounded-2xl bg-white p-6 border border-slate-200/80 border-t-2 border-t-[#ac0c0c] shadow-2xs">
                        <span class="text-[11px] font-bold text-[#ac0c0c] tracking-widest uppercase">01</span>
                        <h3 class="mt-1.5 text-base font-bold text-slate-900">{{ __('Standar Kualitas Tertinggi') }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ __('Memberikan layanan pemeliharaan komersial dan residensial berstandar tinggi.') }}
                        </p>
                    </article>

                    <article class="rounded-2xl bg-white p-6 border border-slate-200/80 border-t-2 border-t-[#ac0c0c] shadow-2xs">
                        <span class="text-[11px] font-bold text-[#ac0c0c] tracking-widest uppercase">02</span>
                        <h3 class="mt-1.5 text-base font-bold text-slate-900">{{ __('Solusi Ramah Lingkungan') }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ __('Menerapkan solusi ramah lingkungan dan teknologi modern dalam setiap operasional.') }}
                        </p>
                    </article>

                    <article class="rounded-2xl bg-white p-6 border border-slate-200/80 border-t-2 border-t-[#ac0c0c] shadow-2xs">
                        <span class="text-[11px] font-bold text-[#ac0c0c] tracking-widest uppercase">03</span>
                        <h3 class="mt-1.5 text-base font-bold text-slate-900">{{ __('Keselamatan & Kepuasan Prima') }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ __('Mengutamakan keselamatan kerja, ketepatan waktu, dan kepuasan pelanggan prima.') }}
                        </p>
                    </article>
                </div>
            </div>

        </div>
    </section>

    <!-- 3. Keunggulan Operasional & Tim -->
    <section class="py-14 md:py-18 bg-white border-b border-slate-200/70">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                <div class="lg:col-span-5 space-y-5">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ __('Standar Kualitas Tertinggi untuk Kenyamanan Anda') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ __('Kami memadukan keahlian teknis, transparansi penuh, dan jaminan pengerjaan bergaransi untuk setiap hunian dan fasilitas di Surabaya, Sidoarjo, Gresik, Bali, dan Jakarta.') }}
                    </p>
                    <div class="rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-50 p-3">
                        <img src="{{ asset('images/tim2.png') }}" alt="Tim Teknisi Koota Services" class="h-auto w-full object-contain rounded-xl">
                    </div>
                </div>

                @php
                    $whyUsItems = [
                        [
                            'number' => '01',
                            'title' => __('Didukung SDM Ahli & Berpengalaman'),
                            'description' => __('Tenaga kerja pilihan dengan jam terbang tinggi di bidangnya, memastikan setiap sudut properti ditangani secara profesional.'),
                        ],
                        [
                            'number' => '02',
                            'title' => __('Jaminan Kualitas Hasil Kerja (Garansi)'),
                            'description' => __('Kami memberikan garansi pengerjaan ulang apabila hasil pembersihan atau perbaikan belum memenuhi kesepakatan.'),
                        ],
                        [
                            'number' => '03',
                            'title' => __('Harga Transparan & Tanpa Biaya Tersembunyi'),
                            'description' => __('Estimasi biaya diberikan secara terbuka sejak awal sebelum pengerjaan dimulai sesuai cakupan kebutuhan Anda.'),
                        ],
                        [
                            'number' => '04',
                            'title' => __('Respons Cepat & Jadwal Fleksibel'),
                            'description' => __('Layanan customer support siap merespons cepat dengan pilihan jadwal kunjungan yang menyesuaikan agenda Anda.'),
                        ],
                    ];
                @endphp

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach ($whyUsItems as $item)
                        <article class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-6 space-y-2.5 hover:bg-white hover:shadow-sm transition-all">
                            <span class="text-xs font-bold text-[#ac0c0c] tracking-wider block">{{ $item['number'] }}</span>
                            <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $item['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $item['description'] }}</p>
                        </article>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

    <!-- 4. Jangkauan Wilayah Layanan & Peta Interaktif -->
    <section class="py-14 md:py-18 bg-slate-50/70 border-b border-slate-200/70">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <div class="lg:col-span-5 space-y-5">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ __('Jangkauan Layanan KOOTA') }}
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ __('Dari kebersihan rutin hingga perawatan properti dan pengelolaan lingkungan, KOOTA SERVICES menyatukan berbagai kebutuhan fasilitas dalam satu mitra yang disesuaikan dengan kebutuhan tiap lokasi.') }}
                    </p>

                    <div class="border-t border-slate-200 pt-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            {{ __('Area Operasional:') }}
                        </p>

                        <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-2.5 text-sm font-semibold text-slate-800">
                            <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#ac0c0c]" aria-hidden="true"></span>{{ __('Surabaya') }}</div>
                            <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#ac0c0c]" aria-hidden="true"></span>{{ __('Sidoarjo') }}</div>
                            <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#ac0c0c]" aria-hidden="true"></span>{{ __('Gresik') }}</div>
                            <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#ac0c0c]" aria-hidden="true"></span>{{ __('Denpasar (Bali)') }}</div>
                            <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#ac0c0c]" aria-hidden="true"></span>{{ __('Jakarta') }}</div>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-wrap gap-3">
                        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#ac0c0c] hover:bg-[#8f0a0a] text-white text-xs font-bold transition-colors">
                            <span>{{ __('Lihat Layanan Kami') }}</span>
                        </a>
                        <a href="{{ route('consultation.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-300 hover:border-[#ac0c0c] bg-white text-slate-800 hover:text-[#ac0c0c] text-xs font-bold transition-colors">
                            <span>{{ __('Hubungi Kami') }}</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 min-w-0">
                    @php
                        $serviceLocations = [
                            ['name' => 'Surabaya', 'latitude' => -7.2575, 'longitude' => 112.7521],
                            ['name' => 'Sidoarjo', 'latitude' => -7.4478, 'longitude' => 112.7183],
                            ['name' => 'Gresik', 'latitude' => -7.1566, 'longitude' => 112.6555],
                            ['name' => __('Denpasar (Bali)'), 'latitude' => -8.6705, 'longitude' => 115.2126],
                            ['name' => 'Jakarta', 'latitude' => -6.2088, 'longitude' => 106.8456],
                        ];
                    @endphp

                    <div
                        id="service-area-map"
                        class="service-area-map relative z-0 w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-xs"
                        role="region"
                        aria-label="{{ __('Peta area layanan KOOTA SERVICES') }}"
                        data-locations="{{ json_encode($serviceLocations, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                        data-marker-description="{{ __('Penanda perkiraan pusat kota') }}"
                        data-unavailable="{{ __('Peta interaktif tidak tersedia saat ini. Daftar area layanan tetap tersedia di samping peta.') }}"
                        data-tiles-unavailable="{{ __('Peta dasar tidak dapat dimuat. Penanda dan daftar area layanan tetap tersedia.') }}"
                    >
                        <p class="service-area-map__status" data-map-status role="status" aria-live="polite">
                            {{ __('Memuat peta…') }}
                        </p>

                        <noscript>
                            <p class="service-area-map__status">
                                {{ __('Aktifkan JavaScript untuk melihat peta interaktif. Daftar area layanan tetap tersedia di samping peta.') }}
                            </p>
                        </noscript>
                    </div>

                    <p class="mt-2.5 text-[11px] text-slate-400">
                        {{ __('Pilih penanda pada peta untuk melihat cakupan kota layanan aktif.') }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. Consultation Banner Unified -->
    @include('partials.consultation-cta')

    <!-- 6. FAQ Accordion Section (Clean Click Accordion) -->
    <section class="py-14 sm:py-18 bg-white">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <div class="max-w-2xl space-y-2">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ __('Temukan Jawabannya di Sini!') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    {{ __('Pertanyaan yang sering diajukan mengenai standar layanan dan jangkauan wilayah Koota Services.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-3" x-data="{ openFaq: {{ $faqs->first()?->id ?? 'null' }} }">
                    @foreach ($faqs as $faq)
                        <div class="rounded-2xl border border-slate-200/90 bg-white overflow-hidden transition-colors" :class="openFaq === {{ $faq->id }} ? 'border-red-200 bg-slate-50/40' : ''">
                            <button
                                type="button"
                                @click="openFaq = (openFaq === {{ $faq->id }} ? null : {{ $faq->id }})"
                                class="w-full flex items-center justify-between p-4 sm:p-5 text-left cursor-pointer"
                            >
                                <span class="text-sm sm:text-base font-bold text-slate-900 pr-4" :class="{ 'text-[#ac0c0c]': openFaq === {{ $faq->id }} }">
                                    <span class="text-xs font-extrabold text-[#ac0c0c] mr-2">0{{ $loop->iteration }}</span>
                                    {{ __($faq->question) }}
                                </span>
                                <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180 text-[#ac0c0c]': openFaq === {{ $faq->id }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="openFaq === {{ $faq->id }}" x-collapse x-cloak class="px-4 sm:px-5 pb-4 sm:pb-5 pt-0">
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                                    {{ __($faq->answer) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4">
                    <div class="bg-slate-50/70 p-7 rounded-2xl border border-slate-200/90 text-center space-y-4">
                        <h3 class="text-lg font-bold text-slate-900 leading-tight">
                            {{ __('Punya pertanyaan lain?') }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ __('Hubungi konsultan kami langsung untuk konsultasi gratis mengenai kebutuhan fasilitas Anda.') }}
                        </p>
                        <a href="https://wa.me/6281217597109?text=Halo%20KOOTA%20SERVICES,%20saya%20ingin%20konsultasi." target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center py-3 rounded-xl bg-[#16a34a] hover:bg-[#15803d] text-white font-bold text-xs sm:text-sm transition-colors shadow-xs">
                            <span>{{ __('Tanya Ahlinya via WA') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
