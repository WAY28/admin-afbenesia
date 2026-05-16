@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        <div class="bg-white border-b border-slate-200 p-6">
            <h4 class="text-2xl font-bold text-slate-800">Edit Artikel</h4>
            <p class="text-slate-500 text-sm mt-1">Perbarui konten artikel Anda di sini.</p>
        </div>
        
        <div class="p-8">
            <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT') 

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul Artikel</label>
                    <input type="text" name="title" 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none @error('title') border-red-500 @enderror" 
                        value="{{ old('title', $article->title) }}">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="2"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">{{ old('description', $article->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tags / Kategori</label>
                    <input type="text" name="tags" 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                        value="{{ old('tags', $article->tags->pluck('name')->implode(', ')) }}" 
                        placeholder="Contoh: Bisnis, Startups, Marketing">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Isi Berita (Body)</label>
                    <textarea id="markdown-editor" name="body" rows="12"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none font-mono text-sm @error('body') border-red-500 @enderror">{{ old('body', $article->body) }}</textarea>
                    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Ganti Gambar</label>
                        <input type="file" name="image" 
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-slate-400 mt-2">Format: jpg, png, webp. Max: 2MB.</p>
                    </div>
                    
                    <div class="text-center">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Preview Gambar Saat Ini</label>
                        @if($article->image_path)
                            <div class="relative group inline-block">
                                <img src="{{ asset('storage/' . $article->image_path) }}" alt="Current" class="h-24 w-auto rounded-lg shadow-md object-cover">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all rounded-lg"></div>
                            </div>
                        @else
                            <div class="h-24 w-full bg-slate-200 rounded-lg flex items-center justify-center text-slate-400 text-sm italic border-2 border-dashed border-slate-300">
                                Tidak ada gambar
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Caption Gambar</label>
                    <input type="text" name="image_caption" 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                        value="{{ old('image_caption', $article->image_caption) }}">
                </div>

                <div class="bg-blue-50/50 p-6 rounded-xl border border-blue-100">
                    <label class="block text-sm font-bold text-blue-800 mb-3 flex items-center gap-2">
                        <i class="fa-regular fa-clock"></i> Pengaturan Publikasi
                    </label>
                    
                    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        <div class="relative">
                            <input type="datetime-local" name="published_at" 
                                class="px-4 py-2 rounded-lg border border-blue-200 text-blue-900 focus:ring-2 focus:ring-blue-500 outline-none bg-white"
                                value="{{ old('published_at', $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <span class="text-xs text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                            Kosongkan tanggal jika ingin menyimpan sebagai Draft.
                        </span>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-6 border-t border-slate-200">
                    <a href="{{ route('admin.articles.index') }}" class="text-slate-500 hover:text-slate-800 font-semibold transition-colors">
                        &larr; Kembali
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const easyMDE = new EasyMDE({
        element: document.getElementById('markdown-editor'),
        spellChecker: false, // Matikan spellchecker bahasa inggris biar gak merah semua
        status: false,       // Matikan status bar bawah biar bersih
        toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list", "|", "link", "preview"],
    });
</script>
@endsection