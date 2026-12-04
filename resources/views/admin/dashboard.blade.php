@extends('layouts.admin')

@section('title', 'Dashboard Admin - KOOTA SERVICES')
@section('page_title', 'Dashboard Overview & Pengaturan')

@section('content')
    <div class="space-y-8">
        @if(session('success'))
            <div role="status" class="border border-green-200 bg-green-50 px-5 py-4 text-sm font-semibold text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Maintenance Mode Control Panel (Point 9) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-lg font-bold text-gray-900">Pengaturan Pemeliharaan Website (Maintenance Mode)</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $isMaintenance ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                            {{ $isMaintenance ? 'AKTIF (Pemeliharaan)' : 'NONAKTIF (Online)' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">
                        Ketika aktif, pengunjung luar tidak dapat melihat isi website dan akan melihat halaman pemberitahuan maintenance. Admin tetap dapat mengakses dashboard dan preview website.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.maintenance.toggle') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Pesan Pemberitahuan untuk Pengunjung</label>
                    <input type="text" name="maintenance_message" value="{{ $maintenanceMessage }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-xs sm:text-sm">
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_maintenance" value="1" {{ $isMaintenance ? 'checked' : '' }} class="w-5 h-5 rounded text-[#ac0c0c] focus:ring-[#ac0c0c]">
                        <span class="text-xs sm:text-sm font-bold text-gray-800">
                            Aktifkan Maintenance Mode (Tutup Akses Publik Sementara)
                        </span>
                    </label>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#ac0c0c] hover:bg-[#8f0a0a] text-white font-bold text-xs sm:text-sm transition-all shadow-sm active:scale-95">
                        Simpan Status Pemeliharaan
                    </button>
                </div>
            </form>
        </div>

        <!-- Stat Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Stat 1: Total Konsultasi -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                    <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m4.5 7 7.5 5.5L19.5 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Konsultasi Masuk</p>
                    <p class="text-2xl font-black text-gray-900">{{ $totalConsultations }}</p>
                </div>
            </div>

            <!-- Stat 2: Total Layanan -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                    <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="3" y="7" width="18" height="13" rx="2"/>
                        <path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7M3 12h18M10 12v2h4v-2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Layanan</p>
                    <p class="text-2xl font-black text-gray-900">{{ $totalServices }}</p>
                </div>
            </div>

            <!-- Stat 3: Total Projects -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                    <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m4.5 17.5 4-4 3 3 2.5-2.5 5.5 5"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Projects</p>
                    <p class="text-2xl font-black text-gray-900">{{ $totalProjects }}</p>
                </div>
            </div>

            <!-- Stat 4: Total Posts -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                    <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Artikel Blog</p>
                    <p class="text-2xl font-black text-gray-900">{{ $totalPosts }}</p>
                </div>
            </div>
        </div>

        <!-- Chatbot Intelligence Quick Panel -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                        <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M5 4h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-7l-5 3v-3H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                            <path d="M9.5 8.5a2.5 2.5 0 1 1 3.8 2.1c-.9.6-1.3 1.1-1.3 2M12 15.5h.01"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Basis Pengetahuan Bot (Q&A)</p>
                        <p class="text-2xl font-black text-gray-900">{{ $totalBotKnowledges }} <span class="text-xs font-medium text-gray-500">Pertanyaan Database</span></p>
                    </div>
                </div>
                <a href="{{ route('admin.bot-knowledges.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-neutral-200 text-xs font-bold text-gray-800 transition-colors">
                    Kelola Q&A &rarr;
                </a>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-50 {{ $unresolvedBotLogsCount > 0 ? 'text-amber-700' : 'text-slate-600' }} flex items-center justify-center">
                        <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M10.3 3.8 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.8a1.9 1.9 0 0 0-3.4 0Z"/>
                            <path d="M12 8v5M12 16.5h.01"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pertanyaan Bot Belum Terjawab</p>
                        <p class="text-2xl font-black {{ $unresolvedBotLogsCount > 0 ? 'text-amber-600' : 'text-green-700' }}">
                            {{ $unresolvedBotLogsCount }} <span class="text-xs font-medium text-gray-500">Perlu Jawaban</span>
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.bot-knowledges.logs', ['status' => 'unresolved']) }}" class="px-4 py-2 rounded-xl {{ $unresolvedBotLogsCount > 0 ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-slate-100 hover:bg-neutral-200 text-gray-800' }} text-xs font-bold transition-colors">
                    Lihat Log Chat &rarr;
                </a>
            </div>
        </div>

        <!-- Before-After & Testimonials Quick Management Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                        <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <rect x="3" y="4" width="7" height="16" rx="1.5"/>
                            <rect x="14" y="4" width="7" height="16" rx="1.5"/>
                            <path d="M7 12h10m-3-3 3 3-3 3"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Transformasi Before-After</p>
                        <p class="text-2xl font-black text-gray-900">{{ $totalTransformations }} <span class="text-xs font-medium text-gray-500">Studi Kasus Visual</span></p>
                    </div>
                </div>
                <a href="{{ route('admin.transformations.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-neutral-200 text-xs font-bold text-gray-800 transition-colors">
                    Kelola Foto &rarr;
                </a>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-2xs flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-50 text-[#ac0c0c] flex items-center justify-center">
                        <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Testimonial & Rating Klien</p>
                        <p class="text-2xl font-black text-gray-900">{{ $totalTestimonials }} <span class="text-xs font-medium text-gray-500">Ulasan Pelanggan</span></p>
                    </div>
                </div>
                <a href="{{ route('admin.testimonials.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-neutral-200 text-xs font-bold text-gray-800 transition-colors">
                    Kelola Ulasan &rarr;
                </a>
            </div>
        </div>

        <!-- Recent Consultations Table -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-2xs overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Permintaan Konsultasi Terbaru</h3>
                    <p class="text-xs text-gray-500">Daftar calon klien yang mengisi form konsultasi website</p>
                </div>
                <a href="{{ route('admin.consultations.index') }}" class="text-xs font-bold text-[#ac0c0c] hover:underline">
                    Lihat Semua Konsultasi
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase">
                            <th class="py-3.5 px-6">Layanan</th>
                            <th class="py-3.5 px-6">Nama Pelanggan</th>
                            <th class="py-3.5 px-6">No. WhatsApp</th>
                            <th class="py-3.5 px-6">Properti & Lokasi</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                        @forelse($recentConsultations as $c)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 font-bold text-gray-900">
                                    <span class="px-2.5 py-1 rounded-full bg-red-50 text-[#ac0c0c] text-[11px] font-semibold">
                                        {{ $c->service_type }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-semibold text-gray-900">{{ $c->name }}</p>
                                    <p class="text-[11px] text-gray-400">{{ $c->email }}</p>
                                </td>
                                <td class="py-4 px-6 font-mono">
                                    {{ $c->whatsapp }}
                                </td>
                                <td class="py-4 px-6">
                                    {{ $c->property_type }} ({{ $c->location }})
                                </td>
                                <td class="py-4 px-6">
                                    @if($c->status === 'Pending')
                                        <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold">Pending</span>
                                    @elseif($c->status === 'Diproses')
                                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 text-[11px] font-bold">Diproses</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-800 text-[11px] font-bold">Selesai</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.consultations.show', $c->id) }}" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-800 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400 text-xs">Belum ada data konsultasi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
