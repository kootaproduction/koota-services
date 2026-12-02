@extends('layouts.app')

@section('title', __('KOOTA SERVICES - Kita Wujudkan Kota Bersih'))

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-white py-16 md:py-24 overflow-hidden border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column -->
                <div class="lg:col-span-6 space-y-6">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#292929] tracking-tight leading-[1.1]">
                        {{ __('Kita Wujudkan') }} <br>
                        <span class="text-[#ac0c0c]">{{ __('Kota Bersih') }}</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#6F6A63] leading-relaxed max-w-xl">
                        {{ __('Solusi terintegrasi perawatan rumah dan fasilitas properti Anda. Dari pembersihan rumah profesional, perbaikan & renovasi terpercaya, hingga pengelolaan dan pengangkutan sampah terjadwal.') }}
                    </p>
                </div>

                <!-- Right Column: Hero Image with Floating Badge (Indonesian Facility / Architecture) -->
                <div class="lg:col-span-6 relative">
                    <div class="relative">
                        <div class="city-hero" data-city-hero>
                            <img
                                class="city-hero__image"
                                src="/images/city-hero.png"
                                data-city-hero-image
                                data-primary-src="/images/city-hero.png"
                                data-fallback-src="/images/team-indonesia.png"
                                alt="KOOTA SERVICES menyediakan layanan kebersihan dan perawatan properti."
                                decoding="async"
                                fetchpriority="high"
                            >
                            <p class="city-hero__status" data-city-hero-status role="status" aria-live="polite" hidden>
                                Gambar hero tidak tersedia.
                            </p>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Layanan Utama Kami (3 Services Only) -->
    <section id="layanan-utama" class="py-20 bg-white border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                    {{ __('Layanan Utama Kami') }}
                </h2>
                <p class="text-sm sm:text-base text-[#6F6A63]">
                    {{ __('Solusi terpadu dan terpercaya untuk kebersihan hunian, perbaikan rumah, serta pengelolaan sampah yang higienis.') }}
                </p>
            </div>

            <!-- Service Cards Grid: 3 Clean Columns with Hover Expansion (Agak sama dengan blog tapi khusus layanan) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="service-interactive-card group shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col justify-end">
                        
                        <!-- Background Image with Zoom on Hover -->
                        <img src="{{ $service->hero_image }}" 
                             alt="{{ $service->title }}" 
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">

                        <!-- Dynamic Gradient Overlay with Signature KOOTA Dark Red on Hover -->
                        <div class="service-card-overlay"></div>

                        <!-- Card Content -->
                        <div class="relative z-20 p-6 sm:p-7 flex flex-col justify-end w-full text-white pointer-events-auto">
                            <!-- Service Title -->
                            <h3 class="text-2xl font-extrabold text-white leading-tight tracking-tight drop-shadow-sm group-hover:text-red-200 transition-colors duration-300">
                                {{ __($service->title) }}
                            </h3>

                            <p class="text-xs sm:text-sm text-gray-300 font-medium mt-1.5 line-clamp-1">
                                {{ __($service->subtitle ?? 'Layanan Profesional Bergaransi') }}
                            </p>

                            <!-- Expandable Description & Action Button on Hover -->
                            <div class="service-card-expandable">
                                <div class="service-card-expandable-content">
                                    <p class="service-card-anim-item text-xs sm:text-[13px] text-gray-200 leading-relaxed mt-3 line-clamp-3">
                                        {{ __($service->description) }}
                                    </p>

                                    <div class="service-card-anim-item service-card-anim-item-delay mt-4 pt-3.5 border-t border-white/20 flex items-center justify-between">
                                        <!-- Primary Detail Button -->
                                        <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-[#ac0c0c] hover:bg-[#EFEBE3] font-bold text-xs sm:text-sm shadow-md transition-all">
                                            <span>{{ __('Pelajari Layanan') }}</span>
                                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card link overlay to detail page -->
                        <a href="{{ route('services.show', $service->slug) }}" class="absolute inset-0 z-20 focus:outline-none focus:ring-2 focus:ring-[#ac0c0c] rounded-3xl" aria-label="{{ __($service->title) }}"></a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 3: Bagian Why Us (Official 4 Points from User) -->
    <section class="py-20 bg-white border-b border-[#E8E2D9]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Local Indonesian Team Photo -->
                <div class="lg:col-span-5">
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-[#E8E2D9] bg-[#FFFEFC] relative">
                        <img src="/images/tim.png" alt="Tim Profesional Lokal KOOTA SERVICE" class="w-full h-[450px] object-cover">
                        <div class="absolute bottom-4 left-4 right-4 bg-[#FFFEFC]/95 backdrop-blur-md p-4 rounded-2xl border border-[#E8E2D9] shadow-lg">
                            <p class="text-xs font-bold text-[#ac0c0c] uppercase tracking-wider">{{ __('Kualitas Terjamin') }}</p>
                            <p class="text-sm font-extrabold text-[#292929]">{{ __('SDM Profesional & Berpengalaman') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Official 4 Poin Why Us -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight leading-snug">
                            {{ __('Standar Terbaik untuk Perawatan Rumah Anda') }}
                        </h2>
                    </div>

                    <!-- 4 Points Cards -->
                    <div class="space-y-4">
                        <!-- Point 1 -->
                        <div class="relative overflow-hidden bg-[#FFFEFC] rounded-2xl border border-[#E8E2D9] shadow-[0_2px_10px_rgba(41,41,41,0.04)]">
                            <div class="absolute top-0 right-0 w-14 h-12 sm:w-16 sm:h-14 bg-[#ac0c0c] text-white rounded-bl-2xl flex items-center justify-center font-extrabold text-sm">
                                01
                            </div>
                            <div class="p-5 pr-20 space-y-1">
                                <h3 class="text-sm sm:text-base font-bold text-[#292929]">
                                    {{ __('Didukung SDM Ahli & Berpengalaman') }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                    {{ __('Kami hanya mengirimkan tenaga kerja pilihan yang telah memiliki jam terbang tinggi di bidangnya, memastikan setiap sudut rumah Anda ditangani oleh tangan-tangan profesional yang terampil.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Point 2 -->
                        <div class="relative overflow-hidden bg-[#FFFEFC] rounded-2xl border border-[#E8E2D9] shadow-[0_2px_10px_rgba(41,41,41,0.04)]">
                            <div class="absolute top-0 right-0 w-14 h-12 sm:w-16 sm:h-14 bg-[#ac0c0c] text-white rounded-bl-2xl flex items-center justify-center font-extrabold text-sm">
                                02
                            </div>
                            <div class="p-5 pr-20 space-y-1">
                                <h3 class="text-sm sm:text-base font-bold text-[#292929]">
                                    {{ __('Jaminan Kualitas Hasil Kerja (Garansi)') }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                    {{ __('Kenyamanan Anda adalah prioritas utama. Kami memberikan garansi penuh atas setiap layanan—jika hasil pekerjaan belum sesuai standar, kami siap memperbaikinya untuk Anda.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Point 3 -->
                        <div class="relative overflow-hidden bg-[#FFFEFC] rounded-2xl border border-[#E8E2D9] shadow-[0_2px_10px_rgba(41,41,41,0.04)]">
                            <div class="absolute top-0 right-0 w-14 h-12 sm:w-16 sm:h-14 bg-[#ac0c0c] text-white rounded-bl-2xl flex items-center justify-center font-extrabold text-sm">
                                03
                            </div>
                            <div class="p-5 pr-20 space-y-1">
                                <h3 class="text-sm sm:text-base font-bold text-[#292929]">
                                    {{ __('Dukungan Layanan Pelanggan 24/7') }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                    {{ __('Tim Customer Service kami aktif dan siap sedia setiap saat untuk membantu kebutuhan mendesak Anda, lengkap dengan layanan purnajual (after-sales) yang responsif.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Point 4 -->
                        <div class="relative overflow-hidden bg-[#FFFEFC] rounded-2xl border border-[#E8E2D9] shadow-[0_2px_10px_rgba(41,41,41,0.04)]">
                            <div class="absolute top-0 right-0 w-14 h-12 sm:w-16 sm:h-14 bg-[#ac0c0c] text-white rounded-bl-2xl flex items-center justify-center font-extrabold text-sm">
                                04
                            </div>
                            <div class="p-5 pr-20 space-y-1">
                                <h3 class="text-sm sm:text-base font-bold text-[#292929]">
                                    {{ __('Solusi Perawatan Rumah Terintegrasi') }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                    {{ __('Mulai dari pembersihan total, perawatan AC, perbaikan listrik/air, hingga jasa tukang harian—semua kebutuhan perawatan properti Anda tersedia dalam satu layanan praktis.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Transformasi Before & After -->
    @if(isset($transformations) && $transformations->isNotEmpty())
        <section class="py-20 bg-white border-b border-[#E8E2D9]">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                        {{ __('Transformasi Before & After') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed max-w-xl mx-auto">
                        {{ __('Bukti komitmen kualitas kami dalam merawat kebersihan tandon, mengatasi kebocoran bangunan, hingga evakuasi puing properti Anda.') }}
                    </p>
                </div>

                <!-- Grid Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($transformations as $item)
                        <div class="bg-[#FFFEFC] rounded-3xl border border-[#E8E2D9] overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <!-- Before & After Comparison Frame -->
                            <div class="grid grid-cols-2 h-56 sm:h-64 relative bg-gray-900 overflow-hidden">
                                <div class="relative group">
                                    <img src="{{ $item->image_before }}" alt="{{ __('Sebelum') }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-red-600 text-white shadow-md">
                                        {{ __('Sebelum') }}
                                    </span>
                                </div>
                                <div class="relative group border-l-2 border-white/40">
                                    <img src="{{ $item->image_after }}" alt="{{ __('Sesudah') }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-emerald-600 text-white shadow-md">
                                        {{ __('Sesudah') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 sm:p-7 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#ac0c0c] uppercase tracking-wider">
                                        {{ __($item->category) }}
                                    </span>
                                    @if($item->location)
                                        <span class="text-xs font-medium text-[#6F6A63]">
                                            {{ __($item->location) }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-[#292929] leading-snug">
                                    {{ __($item->title) }}
                                </h3>

                                @if($item->description)
                                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed line-clamp-2">
                                        {{ __($item->description) }}
                                    </p>
                                @endif

                                @if($item->duration)
                                    <div class="pt-2 border-t border-[#E8E2D9] flex items-center justify-between text-xs text-[#6F6A63]">
                                        <span>{{ __('Estimasi Waktu') }}</span>
                                        <span class="font-bold text-[#292929]">{{ __($item->duration) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Lihat Lainnya CTA -->
                <div class="text-center pt-2">
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 px-7 py-3 rounded-xl bg-[#ac0c0c] text-white text-sm font-bold shadow-sm hover:bg-[#8f0a0a] transition-all">
                        <span>{{ __('Lihat Lainnya') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Section: Ulasan & Testimonial Pelanggan -->
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <section class="py-20 bg-white border-b border-[#E8E2D9]">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                        {{ __('Apa Kata Mereka Tentang KOOTA?') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed max-w-xl mx-auto">
                        {{ __('Kepercayaan pelanggan residensial, pemilik kafe, dan pengelola gedung adalah pencapaian terbaik kami.') }}
                    </p>
                </div>

                <!-- Horizontal Scrollable Testimonials (Smooth Mouse Wheel & Drag, No Arrows) -->
                <div
                    x-data="{
                        isDown: false,
                        startX: 0,
                        scrollLeft: 0,
                        targetX: 0,
                        rafId: null,
                        startDrag(e) {
                            if (e.button !== 0) return;
                            this.isDown = true;
                            if (this.rafId) {
                                cancelAnimationFrame(this.rafId);
                                this.rafId = null;
                            }
                            this.startX = e.pageX - this.$refs.testiTrack.offsetLeft;
                            this.scrollLeft = this.$refs.testiTrack.scrollLeft;
                            this.targetX = this.scrollLeft;
                        },
                        stopDrag() {
                            this.isDown = false;
                            this.targetX = this.$refs.testiTrack ? this.$refs.testiTrack.scrollLeft : 0;
                        },
                        onDrag(e) {
                            if (!this.isDown) return;
                            e.preventDefault();
                            const x = e.pageX - this.$refs.testiTrack.offsetLeft;
                            const walk = (x - this.startX) * 1.25;
                            this.$refs.testiTrack.scrollLeft = this.scrollLeft - walk;
                            this.targetX = this.$refs.testiTrack.scrollLeft;
                        },
                        animateScroll() {
                            const track = this.$refs.testiTrack;
                            if (!track || this.isDown) {
                                this.rafId = null;
                                return;
                            }
                            const diff = this.targetX - track.scrollLeft;
                            if (Math.abs(diff) < 0.5) {
                                track.scrollLeft = this.targetX;
                                this.rafId = null;
                                return;
                            }
                            track.scrollLeft += diff * 0.18;
                            this.rafId = requestAnimationFrame(() => this.animateScroll());
                        },
                        onWheel(e) {
                            const track = this.$refs.testiTrack;
                            const delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
                            const maxScroll = track.scrollWidth - track.clientWidth;
                            if (delta === 0 || maxScroll <= 0) return;

                            if (!this.rafId) {
                                this.targetX = track.scrollLeft;
                            }

                            const atStart = this.targetX <= 0 && delta < 0;
                            const atEnd = this.targetX >= maxScroll - 1 && delta > 0;
                            if (atStart || atEnd) return;

                            e.preventDefault();
                            this.targetX = Math.max(0, Math.min(maxScroll, this.targetX + delta * 1.35));
                            if (!this.rafId) {
                                this.rafId = requestAnimationFrame(() => this.animateScroll());
                            }
                        }
                    }"
                >
                    <div
                        x-ref="testiTrack"
                        @mousedown="startDrag($event)"
                        @mouseleave="stopDrag()"
                        @mouseup="stopDrag()"
                        @mousemove="onDrag($event)"
                        @wheel="onWheel($event)"
                        :class="{ 'is-dragging': isDown }"
                        class="blog-slider-track flex gap-6 overflow-x-auto py-2 cursor-grab select-none"
                    >
                        @foreach($testimonials as $testi)
                            <div class="w-[82vw] sm:w-[320px] lg:w-[330px] shrink-0 bg-[#FFFEFC] rounded-3xl p-6 border border-[#E8E2D9] shadow-[0_2px_10px_rgba(41,41,41,0.04)] hover:shadow-lg transition-all duration-300 flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <!-- Star Rating -->
                                    <div class="flex items-center gap-1 text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $testi->rating ? 'fill-amber-400 text-amber-400' : 'fill-gray-200 text-gray-200' }}" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>

                                    <!-- Content Quote -->
                                    <p class="text-xs sm:text-sm text-[#292929] leading-relaxed italic">
                                        "{{ __($testi->content) }}"
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-[#E8E2D9] space-y-0.5">
                                    <p class="font-bold text-sm text-[#292929] leading-tight">
                                        {{ $testi->client_name }}
                                    </p>
                                    @if($testi->client_title)
                                        <p class="text-[11px] text-[#6F6A63] leading-tight">
                                            {{ __($testi->client_title) }}
                                        </p>
                                    @endif
                                    @if($testi->location)
                                        <span class="inline-block mt-1 text-[10px] font-bold text-[#ac0c0c] bg-red-50 px-2 py-0.5 rounded-md">
                                            {{ __($testi->location) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Section 5: FAQ Accordion -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                    {{ __('Temukan Jawabannya di Sini!') }}
                </h2>
                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                    {{ __('Pertanyaan yang sering diajukan seputar layanan terpadu Koota Services di berbagai kota operasional kami.') }}
                </p>
            </div>

            <div 
                class="max-w-2xl mx-auto space-y-3 sm:space-y-4 pt-4 sm:pt-6" 
                x-data="{ activeFaq: null, pinnedFaq: null }"
                @click.away="pinnedFaq = null; activeFaq = null"
            >
                <div class="mb-4 flex items-center justify-between text-xs text-[#6F6A63] px-2">
                    <span class="flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4 text-[#ac0c0c] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                        </svg>
                        {{ __('Arahkan kursor ke pertanyaan untuk melihat jawaban') }}
                    </span>
                    <span class="text-[11px] text-[#6F6A63] hidden sm:inline">{{ __('Hover / Sentuh') }}</span>
                </div>

                @foreach($faqs->take(4) as $faq)
                    <div 
                        class="relative"
                        @mouseenter="activeFaq = {{ $faq->id }}"
                        @mouseleave="if (!pinnedFaq) activeFaq = null"
                        @click="pinnedFaq = (pinnedFaq === {{ $faq->id }} ? null : {{ $faq->id }}); activeFaq = pinnedFaq"
                    >
                        <!-- Question Bar (Hover Target) -->
                        <div 
                            class="w-full flex items-center justify-between p-4 sm:p-5 rounded-2xl border transition-all duration-200 cursor-pointer select-none"
                            :class="activeFaq === {{ $faq->id }} ? 'bg-[#EFEBE3] border-[#ac0c0c]/30 shadow-xs translate-x-1' : 'bg-[#FFFEFC] border-[#E8E2D9] hover:border-red-200 hover:bg-[#EFEBE3] shadow-[0_2px_10px_rgba(41,41,41,0.04)]'"
                        >
                            <span 
                                class="text-sm sm:text-base font-bold text-[#292929] transition-colors leading-relaxed pr-4"
                                :class="{ 'text-[#ac0c0c]': activeFaq === {{ $faq->id }} }"
                            >
                                <span class="text-xs font-black text-[#ac0c0c] mr-2">0{{ $loop->iteration }}</span>
                                {{ __($faq->question) }}
                            </span>

                            <div 
                                class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all duration-200"
                                :class="activeFaq === {{ $faq->id }} ? 'bg-[#ac0c0c] text-white rotate-90 shadow-[0_2px_10px_rgba(41,41,41,0.04)]' : 'bg-[#EFEBE3] text-[#6F6A63]'"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Floating Answer Card (Mengambang di Atas Pertanyaan) -->
                        <div 
                            x-show="activeFaq === {{ $faq->id }}"
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute bottom-full left-0 right-0 mb-3 z-30 p-5 sm:p-6 rounded-2xl bg-white text-[#292929] border border-red-100 shadow-[0_20px_45px_rgba(172,12,12,0.12)] pointer-events-none"
                        >
                            <div class="space-y-2">
                                <div class="flex items-center justify-between pb-2 border-b border-[#E8E2D9]">
                                    <span class="text-xs font-bold text-[#ac0c0c] uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#ac0c0c]"></span>
                                        {{ __('Jawaban') }}
                                    </span>
                                    <span class="text-[11px] text-[#6F6A63] font-semibold tracking-wider">KOOTA FAQ</span>
                                </div>

                                <p class="text-xs sm:text-sm text-[#292929] leading-relaxed font-normal">
                                    {{ __($faq->answer) }}
                                </p>
                            </div>

                            <!-- Downward Arrow Pointing to the Question -->
                            <div class="absolute -bottom-1.5 left-8 w-3.5 h-3.5 bg-white transform rotate-45 border-r border-b border-red-100"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
