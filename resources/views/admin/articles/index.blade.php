@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-bold text-slate-800">Daftar Artikel</h2>
        <p class="text-slate-500 mt-1">Kelola berita dan wawasan untuk Afbenesia.</p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-full shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Tambah Artikel
    </a>
</div>

{{-- FORM PENCARIAN DAN FILTER BARU --}}
<div class="bg-white p-6 rounded-2xl shadow-xl border border-slate-100 mb-6">
    <form action="{{ route('admin.articles.index') }}" method="GET" class="space-y-4">
        <div class="flex flex-wrap gap-4 items-end">
            {{-- Search Input --}}
            <div class="flex-grow">
                <label for="search" class="block text-sm font-medium text-slate-700 mb-1">Cari Judul/Deskripsi</label>
                <input type="text" name="search" id="search" placeholder="Cari..." 
                       value="{{ request('search') }}"
                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Tags Filter --}}
            <div class="w-full md:w-auto">
                <label for="tag_id" class="block text-sm font-medium text-slate-700 mb-1">Filter Tags</label>
                <select name="tag_id" id="tag_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Tags</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Start Date Filter --}}
            <div class="w-full md:w-auto">
                <label for="start_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" 
                       value="{{ request('start_date') }}"
                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- End Date Filter --}}
            <div class="w-full md:w-auto">
                <label for="end_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" 
                       value="{{ request('end_date') }}"
                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            {{-- Action Buttons --}}
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-lg shadow-md transition-colors flex-shrink-0">
                    <i class="fa-solid fa-filter"></i> Terapkan
                </button>
                <a href="{{ route('admin.articles.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-2.5 px-4 rounded-lg shadow-md transition-colors flex-shrink-0">
                    <i class="fa-solid fa-trash-can"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>
{{-- END FORM PENCARIAN DAN FILTER --}}

<div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold tracking-wider border-b border-slate-200">
                <tr>
                    <th class="p-4 text-center">Gambar</th>
                    <th class="p-4">Judul & Kategori & Deskripsi</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4">Tanggal Publish</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($articles as $article)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="p-4 w-24 text-center">
                        @if($article->image_path)
                            <img src="{{ asset('storage/' . $article->image_path) }}" alt="img" class="w-16 h-12 object-cover rounded-lg shadow-sm mx-auto">
                        @else
                            <div class="w-16 h-12 bg-slate-200 rounded-lg flex items-center justify-center mx-auto text-slate-400">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td class="p-4 max-w-md">
                        <div class="font-bold text-slate-800 text-lg mb-1 group-hover:text-blue-600 transition-colors">{{ $article->title }}</div>
                        <div class="flex flex-wrap gap-1 mt-2">
                            @foreach($article->tags as $tag)
                                <span class="text-[10px] bg-slate-200 text-slate-600 px-2 py-0.5 rounded-full">
                                    #{{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                        <div class="text-slate-500 text-sm line-clamp-2 leading-relaxed">{{ $article->description }}</div>
                    </td>
                    <td class="p-4 text-center">
                        <form action="{{ route('admin.articles.toggle-publish', $article->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            @if($article->published_at && $article->published_at <= now())
                                <button type="submit" class="group relative inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200 hover:bg-red-100 hover:text-red-700 hover:border-red-200 transition-all" title="Klik untuk jadikan Draft">
                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse group-hover:bg-red-500"></span>
                                    <span class="group-hover:hidden">Published</span>
                                    <span class="hidden group-hover:inline">Unpublish?</span>
                                </button>
                            @else
                                <button type="submit" class="group relative inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200 hover:bg-blue-100 hover:text-blue-700 hover:border-blue-200 transition-all" title="Klik untuk Publish sekarang">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 group-hover:bg-blue-500"></span>
                                    <span class="group-hover:hidden">Draft</span>
                                    <span class="hidden group-hover:inline">Publish Now</span>
                                </button>
                            @endif
                        </form>
                    </td>
                    
                    <td class="p-4 text-slate-600 text-sm whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <i class="fa-regular fa-calendar text-slate-400"></i>
                            {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d M Y') : '-' }}
                        </div>
                    </td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all mr-1" title="Edit">
                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                        </a>
                        
                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all" title="Hapus">
                                <i class="fa-solid fa-trash text-sm"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-12">
                        <div class="flex flex-col items-center text-slate-400">
                            <i class="fa-regular fa-folder-open text-4xl mb-3"></i>
                            <p>Belum ada artikel yang dibuat.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-slate-200 bg-slate-50">
        {{ $articles->links() }} </div>
</div>
@endsection