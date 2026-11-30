@extends('layouts.app')

@section('title', __($project->title) . ' - ' . __('Portofolio Proyek') . ' KOOTA SERVICES')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-[#FFFEFC] border-b border-[#E8E2D9] py-3 text-xs text-[#6F6A63]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-[#ac0c0c] transition-colors">{{ __('Home') }}</a>
            <span>›</span>
            <a href="{{ route('portfolio.index') }}" class="hover:text-[#ac0c0c] transition-colors">{{ __('Portofolio') }}</a>
            <span>›</span>
            <span class="font-bold text-[#292929] truncate max-w-xs">{{ __($project->title) }}</span>
        </div>
    </div>

    @php
        $photos = array_values(array_unique(array_filter(array_merge([$project->image], $project->gallery_images ?? []))));
    @endphp

    <!-- Simple, Modern, Minimalist Photo Documentation -->
    <section class="py-12 md:py-16 bg-[#FAF9F6]"
             x-data="{
                 lightbox: false,
                 photos: @js($photos),
                 currentIndex: 0,
                 get currentPhoto() { return this.photos[this.currentIndex] ?? ''; },
                 open(idx) { this.currentIndex = idx; this.lightbox = true; },
                 prev() { this.currentIndex = (this.currentIndex - 1 + this.photos.length) % this.photos.length; },
                 next() { this.currentIndex = (this.currentIndex + 1) % this.photos.length; }
             }"
             @keydown.escape.window="lightbox = false"
             @keydown.arrow-left.window="if (lightbox) prev()"
             @keydown.arrow-right.window="if (lightbox) next()">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <!-- Simple Header (Title & Category Only) -->
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="px-4 py-1.5 rounded-full bg-red-50 text-[#ac0c0c] text-xs font-bold border border-red-100 inline-block">
                    {{ __($project->category_name) }}
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#292929] tracking-tight">
                    {{ __($project->title) }}
                </h1>
                @if($project->location)
                    <p class="text-xs sm:text-sm text-[#6F6A63] font-medium">
                        {{ __($project->location) }}
                    </p>
                @endif
            </div>

            <!-- Clean Modern Photo Documentation Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($photos as $idx => $photo)
                    <div class="h-80 sm:h-96 rounded-3xl overflow-hidden shadow-xs hover:shadow-xl border border-[#E8E2D9] bg-[#FFFEFC] group cursor-pointer relative"
                         @click="open({{ $idx }})">
                        <img src="{{ $photo }}" alt="{{ $project->title }} - {{ $idx + 1 }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="px-4 py-2 rounded-full bg-white/90 backdrop-blur-md text-xs font-bold text-[#292929] shadow-md flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span>{{ __('Perbesar Foto') }}</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- Minimalist Image Lightbox Modal -->
        <div x-show="lightbox" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4"
             @click="lightbox = false"
             style="display: none;">
            
            <button @click="lightbox = false" class="absolute top-6 right-6 z-20 px-4 h-11 rounded-full bg-white/20 text-white text-sm font-bold flex items-center justify-center hover:bg-white/40 transition-colors cursor-pointer">
                {{ __('Tutup') }}
            </button>

            <button x-show="photos.length > 1" @click.stop="prev()" class="absolute left-4 sm:left-8 z-20 w-11 h-11 rounded-full bg-white/20 text-white flex items-center justify-center hover:bg-white/40 transition-colors cursor-pointer" aria-label="Previous photo">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <div class="max-w-5xl max-h-[90vh] overflow-hidden rounded-3xl" @click.stop>
                <img :src="currentPhoto" alt="{{ __('Katalog Foto Fullsize') }}" class="w-full h-full object-contain max-h-[85vh] rounded-3xl">
            </div>

            <button x-show="photos.length > 1" @click.stop="next()" class="absolute right-4 sm:right-8 z-20 w-11 h-11 rounded-full bg-white/20 text-white flex items-center justify-center hover:bg-white/40 transition-colors cursor-pointer" aria-label="Next photo">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </section>
@endsection
