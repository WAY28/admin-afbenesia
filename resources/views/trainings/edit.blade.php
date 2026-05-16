@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Edit Program</h2>
            <p class="text-gray-500 mt-1">Perbarui detail program {{ $training->title }}.</p>
        </div>
        <a href="{{ route('trainings.index') }}" class="group flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition shadow-sm">
            <svg class="w-4 h-4 mr-2 text-gray-500 group-hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm">
            <h3 class="font-bold">Terjadi Kesalahan Validasi</h3>
            <ul class="list-disc ml-5 text-sm mt-1 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-8 py-5 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Data Pelatihan
            </h3>
        </div>

        <form action="{{ route('trainings.update', $training->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- SECTION 1 --}}
            <div>
                <div class="flex items-center mb-6 border-b border-gray-100 pb-2">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Informasi Umum</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul</label>
                        <input type="text" name="title" value="{{ old('title', $training->title) }}" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $training->subtitle) }}" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">{{ old('description', $training->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SECTION 2 --}}
            <div>
                <div class="flex items-center mb-6 border-b border-gray-100 pb-2">
                    <div class="bg-purple-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Konfigurasi</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Durasi</label>
                        <input type="text" name="duration" value="{{ old('duration', $training->duration) }}" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Slug</label>
                        <input type="text" name="path" value="{{ old('path', $training->path) }}" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Warna</label>
                        <select name="color" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                            <option value="blue" {{ old('color', $training->color) == 'blue' ? 'selected' : '' }}>Blue</option>
                            <option value="purple" {{ old('color', $training->color) == 'purple' ? 'selected' : '' }}>Purple</option>
                            <option value="orange" {{ old('color', $training->color) == 'orange' ? 'selected' : '' }}>Orange</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Icon</label>
                        <input type="text" name="icon" value="{{ old('icon', $training->icon) }}" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Utama (Ubah jika perlu)</label>
                        <input type="file" name="image_main" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700">
                        @if($training->image_main)
                            <p class="text-xs text-gray-500 mt-2">File saat ini: <a href="{{ asset('storage/'.$training->image_main) }}" target="_blank" class="text-blue-500 underline">Lihat</a></p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Hover (Ubah jika perlu)</label>
                        <input type="file" name="image_hover" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-purple-50 file:text-purple-700">
                        @if($training->image_hover)
                            <p class="text-xs text-gray-500 mt-2">File saat ini: <a href="{{ asset('storage/'.$training->image_hover) }}" target="_blank" class="text-blue-500 underline">Lihat</a></p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- FEATURES --}}
            <div>
                <div class="flex items-center mb-6 border-b border-gray-100 pb-2">
                    <div class="bg-green-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Fitur Unggulan</h4>
                </div>
                
                <div id="features-container" class="space-y-3">
                    @php $features = old('features', $training->features ?? []); @endphp
                    @foreach($features as $feature)
                        <div class="flex gap-2">
                            <input type="text" name="features[]" value="{{ $feature }}" class="flex-1 px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-green-500 border-gray-300">
                            <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg border border-red-200">Hapus</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-feature-btn" class="mt-3 text-sm flex items-center text-green-700 font-semibold hover:text-green-800">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Fitur Lain
                </button>
            </div>

            <div class="pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-4">
                <a href="{{ route('trainings.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg shadow-sm hover:bg-gray-50 text-center transition">Batal</a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-md hover:shadow-lg transition">Perbarui Program</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('add-feature-btn').addEventListener('click', function() {
        const container = document.getElementById('features-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <input type="text" name="features[]" class="flex-1 px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-green-500 border-gray-300" placeholder="Masukkan fitur...">
            <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg border border-red-200 transition">Hapus</button>
        `;
        container.appendChild(div);
    });
</script>
@endsection