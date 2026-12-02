@extends('layouts.app')

@section('title', __($post->title) . ' - KOOTA SERVICES')

@section('content')
    <div class="bg-[#FFFEFC] min-h-screen pb-20" x-data="{ copied: false }">

        <!-- 1. Breadcrumbs & Top Navigation Bar -->
        <div class="border-b border-[#E8E2D9] bg-white/70 backdrop-blur-md sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
                <!-- Back Button -->
                <a href="{{ route('blog.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-bold text-[#292929] hover:text-[#ac0c0c] transition-colors py-1.5 px-3 rounded-xl hover:bg-[#EFEBE3]/80 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>{{ __('Kembali ke Blog') }}</span>
                </a>

            </div>
        </div>

        <!-- 2. Main Article Header & Content Container -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12">
            
            <!-- Article Header (Modern Magazine Asymmetric Layout) -->
            <header class="max-w-4xl space-y-5">
                <!-- Metadata Badges -->
                <div class="flex flex-wrap items-center gap-3 text-xs">

                    <!-- Reading Time -->
                    <span class="inline-flex items-center gap-1.5 text-[#6F6A63] font-medium">
                        <svg class="w-4 h-4 text-[#6F6A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $readingTime ?? 4 }} {{ __('menit baca') }}</span>
                    </span>

                    <span class="text-gray-300">•</span>

                    <!-- Date Published -->
                    <span class="inline-flex items-center gap-1.5 text-[#6F6A63] font-medium">
                        <svg class="w-4 h-4 text-[#6F6A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <time datetime="{{ $post->published_at ? $post->published_at->format('Y-m-d') : date('Y-m-d') }}">
                            {{ $post->published_at ? $post->published_at->format('d M Y') : date('d M Y') }}
                        </time>
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#292929] tracking-tight leading-[1.18] sm:leading-[1.15]">
                    {{ __($post->title) }}
                </h1>

                <!-- Subtitle / Excerpt Lead -->
                @if($post->excerpt)
                    <p class="text-base sm:text-lg md:text-xl text-[#6F6A63] leading-relaxed font-normal pt-1">
                        {{ __($post->excerpt) }}
                    </p>
                @endif

                <!-- Author & Quick Share Strip -->
                <div class="pt-4 border-t border-[#E8E2D9] flex flex-wrap items-center justify-between gap-4">
                    <!-- Author Information -->
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFFEFC] border border-[#E8E2D9] flex items-center justify-center p-2 shadow-[0_2px_10px_rgba(41,41,41,0.04)] shrink-0">
                            <img src="{{ asset('images/logo.svg') }}" alt="KOOTA SERVICES" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs sm:text-sm font-bold text-[#292929]">{{ __('Tim Editorial KOOTA SERVICES') }}</span>
                                <svg class="w-4 h-4 text-[#ac0c0c] fill-current" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <p class="text-[11px] text-[#6F6A63] font-medium">
                                {{ __('Ditinjau oleh Praktisi Sanitasi & Pengelolaan Fasilitas') }}
                            </p>
                        </div>
                    </div>

                    <!-- Share Actions -->
                    <div class="flex items-center gap-2">
                        <!-- Share WhatsApp -->
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#16a34a] hover:bg-[#15803d] text-white text-xs font-bold transition-all shadow-[0_2px_10px_rgba(41,41,41,0.04)] hover:shadow-md active:scale-95"
                           title="{{ __('Bagikan ke WhatsApp') }}">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.771.82 2.791.82 3.181 0 5.768-2.587 5.768-5.766.001-3.187-2.575-5.77-5.768-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.073.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('Bagikan') }}</span>
                        </a>

                        <!-- Copy Link -->
                        <button type="button" 
                                @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2500)"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-[#EFEBE3] border border-[#E8E2D9] text-[#292929] text-xs font-semibold transition-all shadow-[0_2px_10px_rgba(41,41,41,0.04)] active:scale-95">
                            <svg class="w-4 h-4 text-[#6F6A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span x-text="copied ? '{{ __('Tersalin!') }}' : '{{ __('Salin Tautan') }}'"></span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- 3. Featured Image Showcase (High-End Frame) -->
            <div class="mt-8 rounded-3xl overflow-hidden shadow-xl border border-[#E8E2D9] bg-gray-900 relative group">
                <img src="{{ $post->image }}" 
                     alt="{{ $post->title }}" 
                     class="w-full h-[320px] sm:h-[440px] md:h-[500px] object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>

                <!-- Photo Caption Pill -->
                <div class="absolute bottom-4 left-4 sm:bottom-6 sm:left-6 z-10 flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-black/50 backdrop-blur-md text-white text-[11px] sm:text-xs font-medium border border-white/20">
                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ __('Dokumentasi Layanan & Armada Resmi KOOTA SERVICES') }}</span>
                </div>
            </div>

            <!-- 4. Content Grid: Main Article Body + Sticky Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 mt-10">
                
                <!-- Main Article Column (8 Cols) -->
                <div class="lg:col-span-8 space-y-8">
                    


                    <!-- Article Body Content with Editorial Typography -->
                    <div class="bg-[#FFFEFC] p-7 sm:p-10 lg:p-12 rounded-3xl border border-[#E8E2D9] shadow-xs">
                        <div class="blog-rich-content">
                            @if(str_contains($post->content, '<p') || str_contains($post->content, '<h2'))
                                {!! app()->getLocale() === 'en' ? __($post->content) : $post->content !!}
                            @else
                                <p class="lead">{{ __($post->excerpt) }}</p>
                                {!! nl2br(e(app()->getLocale() === 'en' ? __($post->content) : $post->content)) !!}
                            @endif
                        </div>

                        @php
                            $articleDetails = [
                                'Home Cleaning' => [
                                    'title' => 'Langkah Praktis Sebelum dan Sesudah Pembersihan',
                                    'intro' => 'Hasil pembersihan akan lebih optimal bila ruang dipersiapkan dengan baik dan perawatan lanjutan dilakukan secara konsisten.',
                                    'steps' => [
                                        'Selesaikan barang-barang kecil dan rapikan permukaan agar semua sudut dapat dijangkau oleh tim.',
                                        'Catat area bermasalah, seperti kerak membandel, noda lama, tungau, atau permukaan sensitif.',
                                        'Biarkan ruangan berventilasi setelah proses selesai dan hindari penggunaan area basah sampai permukaan benar-benar kering.',
                                    ],
                                    'warningTitle' => 'Hal yang Perlu Diperhatikan',
                                    'warning' => 'Gunakan larutan pembersih sesuai bahan permukaan. Paduan chemical yang tidak tepat dapat memudarkan cat, merusak nat keramik, atau meninggalkan residu berbahaya.',
                                    'professionalTitle' => 'Kapan Memerlukan Tim Profesional',
                                    'professional' => 'Hubungi tenaga profesional apabila debu tersimpan di serat kain dalam, kerak telah menahun, rumah baru selesai renovasi, atau anggota keluarga memiliki alergi atau masalah pernapasan.',
                                ],
                                'Perbaikan Rumah' => [
                                    'title' => 'Langkah Pemeriksaan Aman Sebelum Perbaikan',
                                    'intro' => 'Diagnosis awal membantu mempersempit sumber kerusakan sehingga perbaikan tidak berhenti pada permukaan saja.',
                                    'steps' => [
                                        'Matikan suplai air atau listrik pada titik yang bermasalah sebelum dilakukan pemeriksaan.',
                                        'Dokumentasikan lokasi noda, suara tidak normal, bau, percikan, atau bagian yang mulai rusak.',
                                        'Jangan membongkar dinding, panel, atau instalasi bila penyebab kerusakan belum dipastikan.',
                                    ],
                                    'warningTitle' => 'Hal yang Perlu Diperhatikan',
                                    'warning' => 'Jangan menambah beban MCB, menutup kebocoran dengan tambalan sementara, atau memperbaiki kabel terbuka sendiri tanpa peralatan pengaman.',
                                    'professionalTitle' => 'Kapan Memerlukan Teknisi',
                                    'professional' => 'Segera minta inspeksi teknisi jika muncul bau menyengat, kabel panas, MCB sering trip, pompa terus menyala, atau cat dinding menjadi lembap dan menggelembung.',
                                ],
                                'Pengangkutan Sampah' => [
                                    'title' => 'Persiapan Agar Pengangkutan Berjalan Lancar',
                                    'intro' => 'Pemilahan awal dan penempatan sampah pada titik yang aman memudahkan petugas sekaligus menjaga lingkungan sekitar.',
                                    'steps' => [
                                        'Pisahkan sampah organik, kering, bahan berbahaya, dan barang berukuran besar.',
                                        'Tutup wadah rapat dan pastikan kantong tidak bocor agar tidak meninggalkan genangan atau bau.',
                                        'Siapkan jalur angkut yang aman serta informasikan perkiraan volume kepada tim operasional.',
                                    ],
                                    'warningTitle' => 'Hal yang Perlu Diperhatikan',
                                    'warning' => 'Jangan mencampur cat, oli, aki, bahan kimia, limbah tajam, atau barang berbahaya ke dalam kantong sampah rumah tangga biasa.',
                                    'professionalTitle' => 'Kapan Memerlukan Armada Profesional',
                                    'professional' => 'Gunakan layanan on-demand atau terjadwal untuk puing renovasi, barang bulky, volume besar, atau kondisi yang tidak memungkinkan dibawa kendaraan pribadi.',
                                ],
                            ];
                            $articleDetail = $articleDetails[$post->category] ?? [
                                'title' => 'Panduan Praktis untuk Hasil yang Lebih Baik',
                                'intro' => 'Persiapan, pemeriksaan menyeluruh, dan tindak lanjut yang teratur membantu masalah tidak berulang.',
                                'steps' => [
                                    'Lakukan pemeriksaan awal agar penyebab masalah dapat dipahami sebelum memilih solusi.',
                                    'Ikuti urutan pekerjaan dan jangan meninggalkan tahapan pemeriksaan yang penting.',
                                    'Catat hasilnya untuk mempermudah perawatan dan penanganan lanjutan.',
                                ],
                                'warningTitle' => 'Hal yang Perlu Diperhatikan',
                                'warning' => 'Tambalan sementara tidak selalu menyelesaikan akar masalah. Pastikan semua pekerjaan dilakukan sesuai standar keselamatan.',
                                'professionalTitle' => 'Kapan Memerlukan Bantuan Profesional',
                                'professional' => 'Gunakan teknisi atau armada berpengalaman ketika pekerjaan berisiko, membutuhkan peralatan khusus, atau hasilnya memengaruhi keselamatan keluarga.',
                            ];
                        @endphp

                        <div class="mt-10 pt-8 border-t border-[#E8E2D9] blog-rich-content">
                            <h2>{{ $articleDetail['title'] }}</h2>
                            <p>{{ $articleDetail['intro'] }}</p>
                            <ol>
                                @foreach($articleDetail['steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>

                            <h2>{{ $articleDetail['warningTitle'] }}</h2>
                            <p>{{ $articleDetail['warning'] }}</p>

                            <h2>{{ $articleDetail['professionalTitle'] }}</h2>
                            <p>{{ $articleDetail['professional'] }}</p>

                            <blockquote>
                                Konsultasi lebih awal dapat mencegah kerusakan kecil menjadi masalah besar, sekaligus membantu Anda memilih metode, estimasi waktu, dan anggaran yang paling tepat.
                            </blockquote>

                            <h2>Ringkasan Singkat</h2>
                            <ul>
                                <li>Kenali gejala dan sumber masalah sejak dini.</li>
                                <li>Gunakan metode yang sesuai dengan kondisi dan bahan pada lokasi.</li>
                                <li>Pastikan area aman sebelum dan sesudah pekerjaan.</li>
                                <li>Gunakan bantuan profesional untuk kasus berisiko atau volume kerja besar.</li>
                            </ul>
                        </div>



                        <!-- Article Tags & Share Strip -->
                        <div class="pt-8 mt-8 border-t border-[#E8E2D9] flex flex-wrap items-center justify-between gap-4">
                            <!-- Tags -->
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-[#6F6A63] uppercase tracking-wider">{{ __('Topik:') }}</span>
                                <span class="px-3 py-1 rounded-lg bg-[#EFEBE3] text-[#292929] text-xs font-semibold">#{{ Str::slug($post->category) }}</span>
                                <span class="px-3 py-1 rounded-lg bg-[#EFEBE3] text-[#292929] text-xs font-semibold">#KootaServices</span>
                                <span class="px-3 py-1 rounded-lg bg-[#EFEBE3] text-[#292929] text-xs font-semibold">#SurabayaSidoarjoGresikBali</span>
                            </div>

                            <!-- Bottom Share Button -->
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-[#6F6A63] font-medium">{{ __('Suka artikel ini?') }}</span>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#16a34a] text-white text-xs font-bold hover:bg-[#15803d] transition-all">
                                    <span>{{ __('Bagikan') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>


                </div>

                <!-- Sticky Sidebar Column (4 Cols) -->
                <aside class="lg:col-span-4 space-y-6">
                    <div class="sticky top-20 space-y-6">
                        
                        <!-- 1. Consultation Direct Card (Branded & High Conversion) -->
                        <div class="p-7 rounded-3xl bg-[#ac0c0c] text-white shadow-sm relative overflow-hidden space-y-5">
                            <div class="absolute -right-10 -bottom-10 w-36 h-36 rounded-full bg-white/5 pointer-events-none"></div>



                            <div class="space-y-2">
                                <h3 class="text-xl font-black leading-tight tracking-tight">
                                    {{ __('Punya Kendala Terkait') }} {{ __($post->category) }}?
                                </h3>
                                <p class="text-xs text-red-100 leading-relaxed">
                                    {{ __('Dapatkan penanganan cepat, survei lokasi, serta estimasi biaya transparan dari teknisi dan armada resmi KOOTA SERVICES.') }}
                                </p>
                            </div>

                            <!-- Trust Checks -->
                            <ul class="text-xs text-red-100 space-y-2 pt-1 border-t border-white/15">
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ __('Teknisi & kru berpengalaman terlatih') }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ __('Peralatan modern & ramah lingkungan') }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ __('Respon cepat WhatsApp dalam hitungan menit') }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- 2. Related Articles Card -->
                        <div class="p-6 rounded-3xl bg-[#FFFEFC] border border-[#E8E2D9] shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-[#E8E2D9] pb-3">
                                <h3 class="text-sm font-bold text-[#292929]">{{ __('Artikel Terkait Lainnya') }}</h3>
                                <a href="{{ route('blog.index') }}" class="text-[11px] font-bold text-[#ac0c0c] hover:underline">
                                    {{ __('Lihat Semua') }} &rarr;
                                </a>
                            </div>

                            <div class="space-y-4">
                                @forelse($relatedPosts as $rel)
                                    <a href="{{ route('blog.show', $rel->slug) }}" class="group flex gap-3.5 items-start">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#EFEBE3] shrink-0 border border-[#E8E2D9] relative">
                                            <img src="{{ $rel->image }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        </div>
                                        <div class="space-y-1 min-w-0">
                                            <span class="text-[10px] font-extrabold text-[#ac0c0c] uppercase tracking-wider block">
                                                {{ __($rel->category) }}
                                            </span>
                                            <h4 class="text-xs font-bold text-[#292929] group-hover:text-[#ac0c0c] transition-colors line-clamp-2 leading-snug">
                                                {{ __($rel->title) }}
                                            </h4>
                                            <p class="text-[10px] text-[#6F6A63]">
                                                {{ $rel->published_at ? $rel->published_at->format('d M Y') : date('d M Y') }}
                                            </p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-xs text-[#6F6A63] py-3">{{ __('Belum ada artikel terkait lainnya.') }}</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- 3. Coverage Area Widget -->
                        <div class="p-5 rounded-2xl bg-[#FFFEFC] border border-[#E8E2D9] text-xs text-[#6F6A63] space-y-2">
                            <div class="flex items-center gap-2 font-bold text-[#292929]">
                                <svg class="w-4 h-4 text-[#ac0c0c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ __('Jangkauan Area Layanan') }}</span>
                            </div>
                            <p class="text-[11px] leading-relaxed text-[#6F6A63]">
                                {{ __('Surabaya, Sidoarjo, Gresik, Bali (Denpasar & sekitarnya), dan DKI Jakarta.') }}
                            </p>
                        </div>

                    </div>
                </aside>

            </div>

            <!-- 5. Bottom Section: More Articles Slider / Grid (Interactive Style) -->
            <section class="mt-20 pt-12 border-t border-[#E8E2D9] space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-[#ac0c0c] uppercase tracking-wider block mb-1">
                            {{ __('Rekomendasi Bacaan') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#292929] tracking-tight">
                            {{ __('Jelajahi Artikel Lainnya') }}
                        </h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#ac0c0c] hover:underline">
                        <span>{{ __('Katalog Lengkap Blog') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($relatedPosts as $bottomPost)
                        <div class="blog-interactive-card group shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-1.5 flex flex-col justify-end">
                            <img src="{{ $bottomPost->image }}" 
                                 alt="{{ $bottomPost->title }}" 
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            
                            <div class="blog-card-overlay"></div>

                            <div class="absolute top-4 left-4 right-4 z-10 flex items-center justify-between pointer-events-none">
                                <span class="px-3 py-1 rounded-full bg-black/45 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 group-hover:bg-[#ac0c0c] group-hover:border-[#ac0c0c] transition-colors">
                                    {{ __($bottomPost->category) }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-black/45 backdrop-blur-md text-gray-200 text-[11px] font-medium border border-white/15">
                                    {{ $bottomPost->published_at ? $bottomPost->published_at->format('d M Y') : date('d M Y') }}
                                </span>
                            </div>

                            <div class="relative z-20 p-6 flex flex-col justify-end w-full text-white pointer-events-auto">
                                <h3 class="text-lg font-extrabold text-white leading-snug tracking-tight drop-shadow-sm group-hover:text-red-200 transition-colors line-clamp-2">
                                    {{ __($bottomPost->title) }}
                                </h3>

                                <p class="text-xs text-gray-300 font-medium mt-1">
                                    {{ __($bottomPost->category) }} • {{ __('Tips & Edukasi') }}
                                </p>

                                <div class="blog-card-expandable">
                                    <div class="blog-card-expandable-content">
                                        <p class="blog-card-anim-item text-xs text-gray-200 leading-relaxed mt-3 line-clamp-2">
                                            {{ __($bottomPost->excerpt) }}
                                        </p>
                                        <div class="blog-card-anim-item blog-card-anim-item-delay mt-4 pt-3 border-t border-white/20 flex items-center justify-between">
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#ac0c0c] text-white text-xs font-bold shadow-md">
                                                <span>{{ __('Baca') }}</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                            </span>
                                            <span class="text-[11px] text-gray-300">{{ __('Buka Artikel') }} &rarr;</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('blog.show', $bottomPost->slug) }}" class="absolute inset-0 z-30 focus:outline-none focus:ring-2 focus:ring-[#ac0c0c] rounded-3xl" aria-label="{{ __($bottomPost->title) }}"></a>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>
    </div>

@endsection
