@extends('layouts.app')

@section('title', 'Layanan Unggulan - KOOTA SERVICE')

@section('content')
    <!-- Hero Section -->
    <section class="py-16 md:py-24 bg-white border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Title & Subtitle -->
                <div class="lg:col-span-6 space-y-6">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-[#292929] leading-[1.1]">
                        {{ __('Layanan Terpadu') }} <br>
                        <span class="text-[#ac0c0c]">{{ __('Koota Services') }}</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#6F6A63] leading-relaxed max-w-xl">
                        {{ __('Solusi komprehensif untuk perawatan hunian dan fasilitas komersial Anda. Dari pembersihan rumah profesional, perbaikan dan renovasi hunian terpercaya, hingga pengelolaan dan pengangkutan sampah secara terjadwal.') }}
                    </p>
                </div>

                <!-- Right: Hero Building Image -->
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-[#E8E2D9] bg-[#FFFEFC]">
                        <img src="{{ asset('images/team-indonesia.png') }}" alt="Tim KOOTA SERVICE" class="w-full h-[360px] sm:h-[420px] object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: 3 Layanan Utama Kami -->
    <section class="py-20 bg-white border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                    {{ __('Layanan Unggulan Kami') }}
                </h2>
                <p class="text-sm sm:text-base text-[#6F6A63] leading-relaxed">
                    {{ __('Dedikasi kami untuk memberikan hasil terbaik dalam setiap aspek perawatan kebersihan, renovasi, dan lingkungan hunian Anda.') }}
                </p>
            </div>

            <!-- Grid 3 Services -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-[#FFFEFC] rounded-3xl overflow-visible border border-[#E8E2D9] shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between hover:-translate-y-1">
                        <div>
                            <!-- Top Image -->
                            <div class="h-52 overflow-hidden rounded-t-3xl relative bg-[#EFEBE3]">
                                <img src="{{ $service->hero_image }}" alt="{{ $service->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>

                            <!-- Content -->
                            <div class="p-6 space-y-3">
                                <h3 class="text-xl font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors leading-snug">
                                    {{ __($service->title) }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed line-clamp-3">
                                    {{ __($service->subtitle ?? $service->description) }}
                                </p>
                            </div>
                        </div>

                        <!-- Action Link -->
                        <div class="px-6 pb-6 pt-2">
                            <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#ac0c0c] hover:text-[#8f0a0a] transition-colors">
                                <span>{{ __('Pelajari Lebih Lanjut') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section: Why Us (Official 4 Points from User) -->
    <section class="py-20 bg-white border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                    {{ __('Standar Kualitas & Komitmen Penuh Koota Services') }}
                </h2>
            </div>

            <!-- 4 Points Calendar Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
                @php
                    $featuresList = [
                        [
                            'num' => '01',
                            'tag' => 'SDM Unggulan',
                            'title' => 'Didukung SDM Ahli & Berpengalaman',
                            'desc' => 'Kami hanya mengirimkan tenaga kerja pilihan yang telah memiliki jam terbang tinggi di bidangnya, memastikan setiap sudut properti Anda ditangani oleh tangan-tangan profesional yang terampil.'
                        ],
                        [
                            'num' => '02',
                            'tag' => 'Jaminan Nyata',
                            'title' => 'Jaminan Kualitas Hasil Kerja (Garansi)',
                            'desc' => 'Kenyamanan Anda adalah prioritas utama. Kami memberikan garansi penuh atas setiap layanan—jika hasil pekerjaan belum sesuai standar, kami siap memperbaikinya untuk Anda.'
                        ],
                        [
                            'num' => '03',
                            'tag' => 'Respon Siaga',
                            'title' => 'Dukungan Layanan Pelanggan 24/7',
                            'desc' => 'Tim Customer Service kami aktif dan siap sedia setiap saat untuk membantu kebutuhan mendesak Anda, lengkap dengan layanan purnajual (after-sales) yang responsif.'
                        ],
                        [
                            'num' => '04',
                            'tag' => 'Solusi Terpadu',
                            'title' => 'Solusi Perawatan Fasilitas Terintegrasi',
                            'desc' => 'Mulai dari pembersihan total, perawatan AC, perbaikan listrik/air, hingga jasa tukang harian—semua kebutuhan perawatan properti Anda tersedia dalam satu layanan praktis.'
                        ],
                    ];
                @endphp

                @foreach($featuresList as $f)
                    <div class="flex flex-col group">
                        <!-- Clean Calendar Sheet Card -->
                        <div class="bg-[#FFFEFC] rounded-2xl sm:rounded-3xl border border-[#E8E2D9] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-xl transition-all duration-300 flex flex-col justify-between flex-1 overflow-hidden group-hover:border-[#ac0c0c]/40">
                            <!-- Calendar Red Header Strip -->
                            <div class="bg-[#ac0c0c] text-white px-5 py-2.5 flex items-center justify-between">
                                <span class="text-[11px] font-black uppercase tracking-widest text-white">
                                    {{ __('STANDAR') }} {{ $f['num'] }}
                                </span>
                                <span class="text-[10px] text-red-200 font-semibold uppercase tracking-wider">
                                    {{ __($f['tag']) }}
                                </span>
                            </div>

                            <!-- Content Body -->
                            <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <span class="text-3xl sm:text-4xl font-black text-[#ac0c0c] block leading-none">
                                        {{ $f['num'] }}
                                    </span>
                                    <h3 class="text-base sm:text-lg font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors leading-snug">
                                        {{ __($f['title']) }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                        {{ __($f['desc']) }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-[#E8E2D9] flex items-center justify-between text-[11px] text-[#6F6A63]">
                                    <span class="font-medium text-[#6F6A63]">{{ __('SOP Terstandarisasi') }}</span>
                                    <svg class="w-4 h-4 text-[#ac0c0c]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
