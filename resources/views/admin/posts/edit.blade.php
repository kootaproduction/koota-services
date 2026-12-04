@extends('layouts.admin')

@section('title', 'Edit Artikel - Admin KOOTA SERVICES')
@section('page_title', 'Edit Artikel: ' . $post->title)

@section('content')
    <div class="max-w-3xl bg-white p-8 rounded-3xl border border-gray-200 shadow-sm space-y-6" x-data="{ imgPreview: '{{ $post->image }}' }">
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase text-gray-700">Judul Artikel</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase text-gray-700">Kategori Artikel (Tersinkronisasi)</label>
                    <select name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-sm bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ (old('category', $post->category) === $cat || $post->category === $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase text-gray-700">Tanggal Publikasi</label>
                    <input type="date" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d') : date('Y-m-d')) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-sm">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase text-gray-700">Ringkasan (Excerpt)</label>
                <textarea name="excerpt" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase text-gray-700">Isi Konten Artikel</label>
                <textarea name="content" rows="8" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#ac0c0c] text-sm font-sans">{{ old('content', $post->content) }}</textarea>
            </div>

            <!-- Image Upload & Preview -->
            <div class="space-y-3">
                <label class="block text-xs font-bold uppercase text-gray-700">Gambar Sampul (Upload File Baru / URL)</label>
                <div class="p-4 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 space-y-3">
                    <div class="h-44 w-full rounded-xl overflow-hidden border border-gray-200 relative">
                        <img :src="imgPreview" alt="Preview Gambar Sampul" class="w-full h-full object-cover">
                    </div>
                    
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-gray-700">Pilih File Gambar Baru:</p>
                        <p class="text-[11px] text-gray-500">Klik tombol pilih file untuk membuka galeri foto di perangkat Anda.</p>
                        <input type="file" name="image_file" accept="image/*" @change="imgPreview = URL.createObjectURL($event.target.files[0])" class="w-full cursor-pointer rounded-xl border border-red-200 bg-white p-2 text-xs text-gray-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#ac0c0c] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#8f0a0a] focus:outline-none focus:ring-2 focus:ring-[#ac0c0c]">
                    </div>

                    <div class="space-y-1 pt-2 border-t border-gray-200">
                        <p class="text-[11px] text-gray-400">Atau ubah tautan URL gambar langsung:</p>
                        <input type="text" name="image_url" value="{{ $post->image }}" @input="imgPreview = $event.target.value" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2.5 text-sm font-semibold text-gray-800 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ $post->is_featured ? 'checked' : '' }} class="w-4 h-4 rounded text-[#ac0c0c] focus:ring-[#ac0c0c]">
                    <span>Tampilkan Sebagai Artikel Utama (Featured Top Card)</span>
                </label>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#ac0c0c] text-white font-bold text-sm hover:bg-[#8f0a0a]">
                    Perbarui Artikel
                </button>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-bold text-gray-600 hover:underline">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
