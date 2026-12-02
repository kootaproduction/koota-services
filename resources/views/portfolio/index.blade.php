@extends('layouts.app')

@section('title', __('Portofolio Project - KOOTA SERVICES'))

@section('content')
    @if(file_exists(public_path('images/portfolio-banner.png')))
        <section aria-label="{{ __('Banner portofolio') }}" class="border-b border-[#E8E2D9] bg-white">
            <img
                src="{{ asset('images/portfolio-banner.png') }}"
                alt="{{ __('Banner portofolio KOOTA SERVICES') }}"
                class="block h-[220px] w-full object-cover sm:h-[320px] lg:h-[420px]"
            >
        </section>
    @endif

    <!-- Main Portfolio Grid & Filter Section -->
    <section class="py-16 bg-white" x-data="{ currentFilter: '{{ $category ?? 'All' }}' }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#EFEBE3] text-[#ac0c0c] border border-[#E8E2D9]">
                    {{ __('Transformasi Before & After') }}
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                    {{ __('Portofolio Hasil Pengerjaan Nyata') }}
                </h1>
                <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed max-w-2xl mx-auto">
                    {{ __('Lihat perbandingan kondisi sebelum dan sesudah pengerjaan oleh tim teknisi berpengalaman KOOTA SERVICES di setiap kategori layanan.') }}
                </p>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap justify-center gap-2.5">
                <button @click="currentFilter = 'All'" :class="currentFilter === 'All' || currentFilter === 'Semua' ? 'bg-[#ac0c0c] text-white shadow-md' : 'bg-white text-[#292929] border border-[#E8E2D9] hover:bg-[#EFEBE3]'" class="px-6 py-2.5 rounded-full text-xs font-bold transition-all">
                    {{ __('All') }}
                </button>
                <button @click="currentFilter = 'Pembersihan Rumah'" :class="currentFilter === 'Pembersihan Rumah' || currentFilter === 'Home Cleaning' || currentFilter === 'Cleaning Service' ? 'bg-[#ac0c0c] text-white shadow-md' : 'bg-white text-[#292929] border border-[#E8E2D9] hover:bg-[#EFEBE3]'" class="px-6 py-2.5 rounded-full text-xs font-bold transition-all">
                    {{ __('Pembersihan Rumah') }}
                </button>
                <button @click="currentFilter = 'Perbaikan Rumah'" :class="currentFilter === 'Perbaikan Rumah' || currentFilter === 'Jasa Tukang & Renovasi' ? 'bg-[#ac0c0c] text-white shadow-md' : 'bg-white text-[#292929] border border-[#E8E2D9] hover:bg-[#EFEBE3]'" class="px-6 py-2.5 rounded-full text-xs font-bold transition-all">
                    {{ __('Perbaikan Rumah') }}
                </button>
                <button @click="currentFilter = 'Pengangkutan Sampah'" :class="currentFilter === 'Pengangkutan Sampah' ? 'bg-[#ac0c0c] text-white shadow-md' : 'bg-white text-[#292929] border border-[#E8E2D9] hover:bg-[#EFEBE3]'" class="px-6 py-2.5 rounded-full text-xs font-bold transition-all">
                    {{ __('Pengangkutan Sampah') }}
                </button>
            </div>

            <!-- Before & After Portfolio Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($transformations as $item)
                    <div x-show="currentFilter === 'All' || currentFilter === 'Semua' || currentFilter === '{{ $item->category }}' || (currentFilter === 'Pembersihan Rumah' && '{{ $item->category }}' === 'Home Cleaning') || (currentFilter === 'Home Cleaning' && '{{ $item->category }}' === 'Pembersihan Rumah')"
                         x-transition
                         class="bg-[#FFFEFC] rounded-3xl border border-[#E8E2D9] overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group hover:-translate-y-1">
                        <!-- Before & After Comparison Frame -->
                        <div class="grid grid-cols-2 h-56 sm:h-64 relative bg-gray-900 overflow-hidden">
                            <div class="relative overflow-hidden">
                                <img src="{{ $item->image_before }}" alt="{{ __($item->title) }} - {{ __('Sebelum') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-red-600 text-white shadow-md">
                                    {{ __('Sebelum') }}
                                </span>
                            </div>
                            <div class="relative overflow-hidden border-l-2 border-white/40">
                                <img src="{{ $item->image_after }}" alt="{{ __($item->title) }} - {{ __('Sesudah') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-emerald-600 text-white shadow-md">
                                    {{ __('Sesudah') }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 sm:p-7 space-y-3 flex-1 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#ac0c0c] uppercase tracking-wider">
                                        {{ __($item->category) }}
                                    </span>
                                    @if($item->location)
                                        <span class="text-xs font-medium text-[#6F6A63]">
                                            {{ __($item->location) }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-lg font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors leading-snug">
                                    {{ __($item->title) }}
                                </h2>

                                @if($item->description)
                                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                                        {{ __($item->description) }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-3 mt-2 border-t border-[#E8E2D9] flex items-center justify-between gap-4 text-xs text-[#6F6A63]">
                                @if($item->duration)
                                    <div>
                                        <span>{{ __('Estimasi Waktu') }}:</span>
                                        <span class="font-bold text-[#292929] ml-1">{{ __($item->duration) }}</span>
                                    </div>
                                @endif
                                @if($item->service)
                                    <a href="{{ route('services.show', $item->service->slug) }}" class="font-bold text-[#ac0c0c] hover:text-[#8f0a0a] transition-colors whitespace-nowrap ml-auto">
                                        {{ __('Lihat Layanan') }} &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-[#FFFEFC] rounded-3xl border border-dashed border-[#E8E2D9] space-y-3">
                        <p class="text-sm font-bold text-[#292929]">{{ __('Portofolio Belum Tersedia') }}</p>
                        <p class="text-xs text-[#6F6A63] max-w-md mx-auto">{{ __('Dokumentasi portofolio proyek akan segera diperbarui secara berkala.') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- FAQ Section -->
            <div class="bg-[#FFFEFC] p-8 sm:p-12 rounded-3xl border border-[#E8E2D9] shadow-xs space-y-12">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#292929] tracking-tight">
                        {{ __('Temukan Jawabannya di Sini!') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6F6A63] leading-relaxed">
                        {{ __('Pertanyaan yang sering diajukan seputar pelaksanaan proyek dan jaminan standar kualitas Koota Services.') }}
                    </p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <div 
                        class="space-y-3 pt-4 sm:pt-6" 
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

                        @foreach($faqs as $faq)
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
                                    class="absolute bottom-full left-0 right-0 mb-3 z-30 p-5 sm:p-6 rounded-2xl bg-white text-[#292929] border border-red-100 shadow-[0_20px_45px_rgba(172,12,12,0.14)] pointer-events-none"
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
            </div>

        </div>
    </section>

@endsection
