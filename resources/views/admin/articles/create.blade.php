@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        
        <div class="bg-white border-b border-slate-200 p-6">
            <h4 class="text-2xl font-bold text-slate-800">Buat Artikel Baru</h4>
            <p class="text-slate-500 text-sm mt-1">Tulis wawasan dan berita terbaru untuk audiens Anda.</p>
        </div>
        
        <div class="p-8">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul Artikel</label>
                    <input type="text" name="title" 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder-slate-300 @error('title') border-red-500 @enderror" 
                        value="{{ old('title') }}" placeholder="Contoh: Strategi Bisnis Barber di Era Digital">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                    
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="2"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder-slate-300"
                        placeholder="Ringkasan singkat yang akan muncul di daftar berita...">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tags / Kategori</label>
                    <input type="text" name="tags" 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none placeholder-slate-300"
                        value="{{ old('tags') }}" 
                        placeholder="Contoh: Bisnis, Startups, Marketing (Pisahkan dengan koma)">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Isi Berita (Body)</label>
                    <textarea id="markdown-editor" name="body" rows="12"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none font-mono text-sm placeholder-slate-300 @error('body') border-red-500 @enderror"
                        placeholder="Tulis konten lengkap di sini...">{{ old('body') }}</textarea>
                    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Upload Gambar Utama</label>
                        <input type="file" name="image" 
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-slate-400 mt-2">Format: jpg, png, webp. Max: 2MB.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Caption Gambar</label>
                        <input type="text" name="image_caption" 
                            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none text-sm"
                            value="{{ old('image_caption') }}" placeholder="Sumber: Dokumentasi Pribadi">
                    </div>
                </div>

                <div class="bg-blue-50/50 p-6 rounded-xl border border-blue-100">
                    <label class="block text-sm font-bold text-blue-800 mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-clock"></i> Pengaturan Publikasi
                    </label>
                    
                    <div class="flex flex-col md:flex-row md:items-center gap-6">
                        <div class="flex items-center">
                            <input id="publishNow" type="checkbox" name="publish_now" value="1" 
                                class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                            <label for="publishNow" class="ml-2 text-sm font-medium text-slate-700 cursor-pointer select-none">
                                Publish Sekarang Juga
                            </label>
                        </div>

                        <span class="hidden md:block text-slate-300">|</span>

                        <div class="flex items-center gap-3 flex-grow">
                            <span class="text-sm text-slate-600 whitespace-nowrap">Atau Jadwalkan:</span>
                            <input type="datetime-local" name="published_at" 
                                class="w-full md:w-auto px-4 py-2 rounded-lg border border-blue-200 text-blue-900 focus:ring-2 focus:ring-blue-500 outline-none bg-white text-sm">
                        </div>
                    </div>
                    <p class="text-xs text-blue-400 mt-3 italic">* Jika keduanya dikosongkan, artikel akan disimpan sebagai Draft.</p>
                </div>

                <div class="flex justify-between items-center pt-6 border-t border-slate-200">
                    <a href="{{ route('admin.articles.index') }}" class="text-slate-500 hover:text-slate-800 font-semibold transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Opsional: Jika "Publish Sekarang" dicentang, disable input tanggal agar tidak bingung
    const publishCheckbox = document.getElementById('publishNow');
    const dateInput = document.querySelector('input[name="published_at"]');

    publishCheckbox.addEventListener('change', function() {
        if(this.checked) {
            dateInput.value = '';
            dateInput.disabled = true;
            dateInput.classList.add('bg-slate-100', 'text-slate-400');
            dateInput.classList.remove('bg-white', 'text-blue-900');
        } else {
            dateInput.disabled = false;
            dateInput.classList.remove('bg-slate-100', 'text-slate-400');
            dateInput.classList.add('bg-white', 'text-blue-900');
        }
    });
    const easyMDE = new EasyMDE({
        element: document.getElementById('markdown-editor'),
        spellChecker: false, // Matikan spellchecker bahasa inggris biar gak merah semua
        status: false,       // Matikan status bar bawah biar bersih
        toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list", "|", "link", "preview"],
    });
</script>
@endsection