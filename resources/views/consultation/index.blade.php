@extends('layouts.app')

@section('title', __('Konsultasi & Reservasi Layanan') . ' - KOOTA SERVICES')

@section('content')
    <div class="relative bg-white min-h-screen pb-24 pt-4 sm:pt-8" 
         x-data="{ 
            selectedService: '{{ old('service_type', $selectedService ?? 'Pembersihan Rumah') }}',
            scheduleChoice: 'Fleksibel',
            photoPreview: null,
            photoName: '',
            photoSize: '',
            handlePhotoSelect(e) {
                const file = e.target.files[0];
                if (!file) return;
                this.photoName = file.name;
                this.photoSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                this.photoPreview = URL.createObjectURL(file);
            },
            removePhoto() {
                this.photoPreview = null;
                this.photoName = '';
                this.photoSize = '';
                this.$refs.photoInput.value = '';
            }
         }">
        
        <!-- Subtle Top Ambient Glow -->
        

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Success State Toast / Banner -->
            @if(session('success'))
                <div class="overflow-hidden rounded-3xl border border-[#E8E2D9] bg-[#FFFEFC] p-6 sm:p-8 shadow-xl shadow-emerald-900/5">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                        <div class="space-y-1">
                            <h3 class="text-lg font-black text-emerald-950">{{ __('Permintaan Konsultasi Berhasil Terkirim!') }}</h3>
                            <p class="text-xs sm:text-sm text-emerald-800 leading-relaxed max-w-xl">
                                {{ session('success') }}
                            </p>
                        </div>

                        @if(session('wa_url'))
                            <a href="{{ session('wa_url') }}" target="_blank" 
                               class="inline-flex items-center justify-center rounded-2xl bg-[#16a34a] hover:bg-[#15803d] px-6 py-3.5 text-xs sm:text-sm font-extrabold text-white shadow-lg shadow-green-600/25 transition-all hover:-translate-y-0.5 active:scale-95 shrink-0">
                                <span>{{ __('Lanjutkan Chat via WhatsApp') }} &rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 1. Refined Editorial Header -->
            <div class="pt-2 sm:pt-4 text-center space-y-2 max-w-2xl mx-auto">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#292929] tracking-tight leading-tight">
                    {{ __('Konsultasi & Reservasi') }}
                </h1>
                <p class="text-sm sm:text-base text-[#6F6A63] leading-relaxed">
                    {{ __('Sampaikan kebutuhan perawatan properti Anda untuk mendapatkan estimasi biaya transparan dan jadwal survei gratis.') }}
                </p>
            </div>

            <!-- 2. Consultation & Booking Form -->
            <div>
                    
                    <form action="{{ route('consultation.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          class="rounded-3xl border border-[#E8E2D9] bg-[#FFFEFC] shadow-xl shadow-gray-200/50 overflow-hidden">
                        @csrf

                        <!-- Form Header Banner -->
                        <div class="p-6 sm:p-8 bg-[#FFFEFC] border-b border-[#E8E2D9] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-black text-[#292929] tracking-tight">
                                    {{ __('Formulir Pemesanan & Survei') }}
                                </h2>
                                <p class="text-xs sm:text-sm text-[#6F6A63] mt-1">
                                    {{ __('Isi formulir di bawah ini untuk pencatatan jadwal tim dan penawaran estimasi biaya.') }}
                                </p>
                            </div>

                            <span class="text-[11px] font-bold text-[#6F6A63] self-start sm:self-auto">
                                {{ __('Terenkripsi & Terlindungi') }}
                            </span>
                        </div>

                        <div class="p-6 sm:p-8 md:p-10 space-y-10">

                            <!-- ============================================== -->
                            <!-- STEP 1: PILIH JENIS LAYANAN (CLEAN CARDS)     -->
                            <!-- ============================================== -->
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-[#ac0c0c] text-white text-xs font-black flex items-center justify-center">1</span>
                                        <h3 class="text-xs sm:text-sm font-black uppercase tracking-wider text-[#292929]">
                                            {{ __('Pilih Jenis Layanan Utama') }} <span class="text-red-500">*</span>
                                        </h3>
                                    </div>
                                    <span class="text-[11px] text-[#6F6A63] font-medium">{{ __('Klik salah satu opsi') }}</span>
                                </div>

                                <input type="hidden" name="service_type" x-model="selectedService">
                                <input type="hidden" name="schedule_preference" :value="scheduleChoice">

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    
                                    <!-- 1. Home Cleaning Card (Clean Minimal, No Icon Box) -->
                                    <div @click="selectedService = 'Pembersihan Rumah'"
                                         :class="selectedService === 'Pembersihan Rumah' || selectedService === 'Home Cleaning' || selectedService === 'Cleaning Service'
                                            ? 'border-[#ac0c0c] bg-[#EFEBE3] ring-2 ring-[#ac0c0c]/20 shadow-md -translate-y-1'
                                            : 'border-[#E8E2D9] bg-[#FFFEFC] hover:border-[#E8E2D9] hover:bg-white'"
                                         class="relative rounded-2xl border p-5 cursor-pointer transition-all duration-200 flex flex-col justify-between min-h-[140px] group">
                                        
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#ac0c0c]">
                                                {{ __('Facility Service') }}
                                            </span>
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center transition-all"
                                                  :class="selectedService === 'Pembersihan Rumah' || selectedService === 'Home Cleaning' || selectedService === 'Cleaning Service' ? 'bg-[#ac0c0c] text-white shadow-sm' : 'border border-[#E8E2D9] text-transparent'">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                        </div>

                                        <div>
                                            <h4 class="text-base font-black text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                                {{ __('Pembersihan Rumah') }}
                                            </h4>
                                            <p class="text-xs text-[#6F6A63] mt-1 leading-snug">
                                                {{ __('Deep cleaning, sedot tungau, sanitasi kamar mandi & pascarenovasi.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- 2. Home Repair Card (Clean Minimal, No Icon Box) -->
                                    <div @click="selectedService = 'Perbaikan Rumah'"
                                         :class="selectedService === 'Perbaikan Rumah' || selectedService === 'Jasa Tukang & Renovasi'
                                            ? 'border-[#ac0c0c] bg-[#EFEBE3] ring-2 ring-[#ac0c0c]/20 shadow-md -translate-y-1'
                                            : 'border-[#E8E2D9] bg-[#FFFEFC] hover:border-[#E8E2D9] hover:bg-white'"
                                         class="relative rounded-2xl border p-5 cursor-pointer transition-all duration-200 flex flex-col justify-between min-h-[140px] group">
                                        
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#ac0c0c]">
                                                {{ __('Tukang & Renovasi') }}
                                            </span>
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center transition-all"
                                                  :class="selectedService === 'Perbaikan Rumah' || selectedService === 'Jasa Tukang & Renovasi' ? 'bg-[#ac0c0c] text-white shadow-sm' : 'border border-[#E8E2D9] text-transparent'">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                        </div>

                                        <div>
                                            <h4 class="text-base font-black text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                                {{ __('Perbaikan Rumah') }}
                                            </h4>
                                            <p class="text-xs text-[#6F6A63] mt-1 leading-snug">
                                                {{ __('Pipa bocor, atap rembes, cat dinding, kelistrikan & kusen.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- 3. Waste Management Card (Clean Minimal, No Icon Box) -->
                                    <div @click="selectedService = 'Pengangkutan Sampah'"
                                         :class="selectedService === 'Pengangkutan Sampah'
                                            ? 'border-[#ac0c0c] bg-[#EFEBE3] ring-2 ring-[#ac0c0c]/20 shadow-md -translate-y-1'
                                            : 'border-[#E8E2D9] bg-[#FFFEFC] hover:border-[#E8E2D9] hover:bg-white'"
                                         class="relative rounded-2xl border p-5 cursor-pointer transition-all duration-200 flex flex-col justify-between min-h-[140px] group">
                                        
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#ac0c0c]">
                                                {{ __('Limbah & Puing') }}
                                            </span>
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center transition-all"
                                                  :class="selectedService === 'Pengangkutan Sampah' ? 'bg-[#ac0c0c] text-white shadow-sm' : 'border border-[#E8E2D9] text-transparent'">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                        </div>

                                        <div>
                                            <h4 class="text-base font-black text-[#292929] group-hover:text-[#ac0c0c] transition-colors">
                                                {{ __('Pengangkutan Sampah') }}
                                            </h4>
                                            <p class="text-xs text-[#6F6A63] mt-1 leading-snug">
                                                {{ __('Sampah residensial, kafe/resto, puing semen & kayu sisa renovasi.') }}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- STEP 2: LOKASI & JENIS PROPERTI               -->
                            <!-- ============================================== -->
                            <div class="space-y-5 pt-8 border-t border-[#E8E2D9]">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-[#ac0c0c] text-white text-xs font-black flex items-center justify-center">2</span>
                                    <h3 class="text-xs sm:text-sm font-black uppercase tracking-wider text-[#292929]">
                                        {{ __('Informasi Properti & Lokasi') }} <span class="text-red-500">*</span>
                                    </h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <!-- Lokasi Kota -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Kota Operasional') }} <span class="text-red-500">*</span>
                                        </label>
                                        <select name="location" required class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none">
                                            <option value="Surabaya" {{ old('location') === 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                                            <option value="Sidoarjo" {{ old('location') === 'Sidoarjo' ? 'selected' : '' }}>Sidoarjo</option>
                                            <option value="Gresik" {{ old('location') === 'Gresik' ? 'selected' : '' }}>Gresik</option>
                                            <option value="Bali" {{ old('location') === 'Bali' ? 'selected' : '' }}>{{ __('Bali (Denpasar & Sekitarnya)') }}</option>
                                            <option value="Jakarta" {{ old('location') === 'Jakarta' ? 'selected' : '' }}>{{ __('DKI Jakarta & Sekitarnya') }}</option>
                                            <option value="Lainnya" {{ old('location') === 'Lainnya' ? 'selected' : '' }}>{{ __('Kota Lainnya') }}</option>
                                        </select>
                                        @error('location') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Jenis Properti -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Tipe Properti / Bangunan') }} <span class="text-red-500">*</span>
                                        </label>
                                        <select name="property_type" required class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none">
                                            <option value="Rumah Tinggal / Hunian" {{ old('property_type') === 'Rumah Tinggal / Hunian' ? 'selected' : '' }}>{{ __('Rumah Tinggal / Residensial') }}</option>
                                            <option value="Apartemen / Studio" {{ old('property_type') === 'Apartemen / Studio' ? 'selected' : '' }}>{{ __('Apartemen / Studio') }}</option>
                                            <option value="Ruko / Tempat Usaha" {{ old('property_type') === 'Ruko / Tempat Usaha' ? 'selected' : '' }}>{{ __('Ruko / Kantor Ruko') }}</option>
                                            <option value="Restoran / Cafe / Rumah Makan" {{ old('property_type') === 'Restoran / Cafe / Rumah Makan' ? 'selected' : '' }}>{{ __('Kafe / Restoran / Rumah Makan') }}</option>
                                            <option value="Kantor / Gedung Bisnis" {{ old('property_type') === 'Kantor / Gedung Bisnis' ? 'selected' : '' }}>{{ __('Gedung Kantor / Perusahaan') }}</option>
                                            <option value="Pabrik / Gudang" {{ old('property_type') === 'Pabrik / Gudang' ? 'selected' : '' }}>{{ __('Gudang / Pabrik Komersial') }}</option>
                                            <option value="Lainnya" {{ old('property_type') === 'Lainnya' ? 'selected' : '' }}>{{ __('Lainnya') }}</option>
                                        </select>
                                        @error('property_type') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Alamat Lengkap -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-[#292929]">
                                        {{ __('Alamat Lengkap Lokasi Properti') }}
                                        <span class="text-[#6F6A63] font-normal">({{ __('Nama jalan, nomor rumah/unit, RT/RW, kelurahan/kecamatan') }})</span>
                                    </label>
                                    <textarea name="address" rows="2" placeholder="{{ __('Contoh: Jl. Mayjen Sungkono No. 45, Dukuh Pakis, Surabaya Barat (Dekat Bundaran Satelit)...') }}" class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none leading-relaxed">{{ old('address') }}</textarea>
                                    @error('address') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- STEP 3: DATA PEMOHON & ESTIMASI JADWAL         -->
                            <!-- ============================================== -->
                            <div class="space-y-5 pt-8 border-t border-[#E8E2D9]">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-[#ac0c0c] text-white text-xs font-black flex items-center justify-center">3</span>
                                    <h3 class="text-xs sm:text-sm font-black uppercase tracking-wider text-[#292929]">
                                        {{ __('Informasi Pemohon & Jadwal Survei') }} <span class="text-red-500">*</span>
                                    </h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <!-- Nama Pemohon -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Nama Lengkap / Instansi') }} <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="{{ __('Contoh: Bpk. Hendra Gunawan') }}" class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none">
                                        @error('name') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Nomor WhatsApp -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Nomor WhatsApp Aktif') }} <span class="text-red-500">*</span>
                                        </label>
                                        <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="0812-xxxx-xxxx" class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none">
                                        @error('whatsapp') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <!-- Email -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Alamat Email') }} <span class="text-red-500">*</span>
                                        </label>
                                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="{{ __('email@perusahaan.com') }}" class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none">
                                        @error('email') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Pilihan Preferensi Waktu Kunjungan (Clean Buttons, No Emojis) -->
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-[#292929]">
                                            {{ __('Preferensi Waktu Layanan / Survei') }}
                                        </label>
                                        
                                        <div class="grid grid-cols-3 gap-2">
                                            <button type="button" @click="scheduleChoice = 'Hari Ini'"
                                                    :class="scheduleChoice === 'Hari Ini' ? 'bg-[#ac0c0c] text-white font-bold border-[#ac0c0c] shadow-xs' : 'bg-[#FFFEFC] text-[#292929] border-[#E8E2D9] hover:bg-[#EFEBE3]'"
                                                    class="py-2.5 px-2 rounded-xl border text-xs text-center font-medium transition-all">
                                                {{ __('Hari Ini') }}
                                            </button>
                                            <button type="button" @click="scheduleChoice = 'Besok'"
                                                    :class="scheduleChoice === 'Besok' ? 'bg-[#ac0c0c] text-white font-bold border-[#ac0c0c] shadow-xs' : 'bg-[#FFFEFC] text-[#292929] border-[#E8E2D9] hover:bg-[#EFEBE3]'"
                                                    class="py-2.5 px-2 rounded-xl border text-xs text-center font-medium transition-all">
                                                {{ __('Besok') }}
                                            </button>
                                            <button type="button" @click="scheduleChoice = 'Fleksibel'"
                                                    :class="scheduleChoice === 'Fleksibel' ? 'bg-[#ac0c0c] text-white font-bold border-[#ac0c0c] shadow-xs' : 'bg-[#FFFEFC] text-[#292929] border-[#E8E2D9] hover:bg-[#EFEBE3]'"
                                                    class="py-2.5 px-2 rounded-xl border text-xs text-center font-medium transition-all">
                                                {{ __('Fleksibel') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- STEP 4: UPLOAD FOTO & CATATAN KEBUTUHAN       -->
                            <!-- ============================================== -->
                            <div class="space-y-5 pt-8 border-t border-[#E8E2D9]">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-[#ac0c0c] text-white text-xs font-black flex items-center justify-center">4</span>
                                    <h3 class="text-xs sm:text-sm font-black uppercase tracking-wider text-[#292929]">
                                        {{ __('Foto Kondisi & Detail Kebutuhan') }}
                                    </h3>
                                </div>

                                <!-- Photo Upload Dropzone with Live Preview (Clean & Minimal) -->
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-[#292929] flex items-center justify-between">
                                        <span>{{ __('Foto Lokasi / Kerusakan / Area Layanan') }} <span class="text-[#6F6A63] font-normal">({{ __('Opsional, Max 5MB') }})</span></span>
                                        <span class="text-[11px] text-[#6F6A63]">JPG, PNG, WEBP</span>
                                    </label>

                                    <div class="relative rounded-2xl border-2 border-dashed border-[#E8E2D9] bg-[#FFFEFC] hover:bg-[#EFEBE3] transition-colors p-6 text-center">
                                        
                                        <!-- Template when image is selected -->
                                        <template x-if="photoPreview">
                                            <div class="space-y-3">
                                                <div class="relative inline-block mx-auto rounded-xl overflow-hidden border border-[#E8E2D9] shadow-sm max-h-48">
                                                    <img :src="photoPreview" alt="{{ __('Preview Foto') }}" class="h-44 w-auto object-cover rounded-xl">
                                                </div>
                                                <div class="flex items-center justify-center gap-3">
                                                    <span class="text-xs font-semibold text-[#292929] truncate max-w-xs" x-text="photoName + ' (' + photoSize + ')'"></span>
                                                    <button type="button" @click="removePhoto()" class="text-xs font-bold text-red-600 hover:text-red-700 underline">
                                                        {{ __('Hapus Foto') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- Template when no image is selected -->
                                        <template x-if="!photoPreview">
                                            <div class="space-y-1 cursor-pointer py-2" @click="$refs.photoInput.click()">
                                                <p class="text-xs sm:text-sm font-bold text-[#292929]">
                                                    {{ __('Klik untuk Mengunggah Foto') }}
                                                </p>
                                                <p class="text-[11px] text-[#6F6A63]">
                                                    {{ __('Lampirkan foto area yang kotor, bocor, rusak, atau tumpukan sampah untuk estimasi biaya kilat.') }}
                                                </p>
                                            </div>
                                        </template>

                                        <!-- Hidden Input -->
                                        <input type="file" 
                                               name="photo" 
                                               x-ref="photoInput" 
                                               accept="image/*" 
                                               @change="handlePhotoSelect($event)" 
                                               class="hidden">
                                    </div>
                                    @error('photo') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Catatan Detail Kebutuhan -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-[#292929]">
                                        {{ __('Catatan Spesifik Kebutuhan & Kendala Properti') }}
                                    </label>
                                    <textarea name="notes" rows="4" placeholder="{{ __('Ceritakan detail kendala (misal: luas ruangan perkiraan, jumlah kamar mandi berkerak, pipa plafon bocor aktif, atau volume sampah yang perlu diangkut)...') }}" class="w-full px-4 py-3 rounded-2xl border border-[#E8E2D9] bg-white text-xs sm:text-sm text-[#292929] font-medium focus:bg-[#FFFEFC] focus:border-[#ac0c0c] focus:ring-4 focus:ring-[#ac0c0c]/10 transition-all outline-none leading-relaxed">{{ old('notes', request('notes')) }}</textarea>
                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- STEP 5: SUBMISSION & CONFIRMATION              -->
                            <!-- ============================================== -->
                            <div class="pt-8 border-t border-[#E8E2D9] space-y-4">
                                <div class="p-4 rounded-2xl bg-[#FFFEFC] border border-[#E8E2D9] text-[11px] sm:text-xs text-[#6F6A63] leading-relaxed">
                                    {{ __('Data pemohon dijamin aman dan hanya digunakan oleh tim teknis KOOTA SERVICES untuk kebutuhan estimasi biaya serta konfirmasi jadwal survei lokasi.') }}
                                </div>

                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                                    <p class="text-xs text-[#6F6A63] text-center sm:text-left">
                                        {{ __('Estimasi biaya & konfirmasi akan dikirim ke WhatsApp Anda.') }}
                                    </p>

                                    <button type="submit" 
                                            class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-[#ac0c0c] hover:bg-[#8f0a0a] hover:brightness-110 text-white font-black text-xs sm:text-sm shadow-xl shadow-red-950/20 hover:shadow-2xl hover:shadow-red-900/30 transition-all hover:-translate-y-0.5 active:scale-95">
                                        <span>{{ __('Kirim Permintaan Konsultasi & Jadwalkan Survei') }} &rarr;</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>

            </div>

        </div>
    </div>
@endsection
