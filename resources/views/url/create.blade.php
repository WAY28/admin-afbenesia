@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    
    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Url Management</h2>
            <p class="text-gray-500 mt-1">Tambahkan url baru ke dalam sistem.</p>
        </div>
        <a href="{{ route('urls.index') }}" class="group flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition shadow-sm">
            <svg class="w-4 h-4 mr-2 text-gray-500 group-hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke List Url
        </a>
    </div>

    {{-- ALERT: GLOBAL SUCCESS --}}
    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm flex items-start">
            <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-bold">Berhasil!</h3>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- ALERT: GLOBAL ERROR --}}
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm flex items-start">
            <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="font-bold">Terjadi Kesalahan Validasi</h3>
                <ul class="list-disc ml-5 text-sm mt-1 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- MAIN FORM CARD --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        
        {{-- Card Header --}}
        <div class="bg-gray-50 px-8 py-5 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                Form Data Shortlink
            </h3>
        </div>

        <form action="{{ route('urls.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            {{-- SECTION 1: INFORMASI PRIBADI --}}
            <div>
                <div class="flex items-center mb-6 border-b border-gray-100 pb-2">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Detail Tautan</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Input: Title --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Tautan <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Promo Ramadan 2025"
                               class="w-full px-4 py-2.5 border rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                               {{ $errors->has('title') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300' }}">
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Input: Custom URL (NEW) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Custom URL (Opsional)
                            <span class="text-xs font-normal text-gray-400 ml-1">Biarkan kosong untuk acak</span>
                        </label>
                        <div class="flex rounded-lg shadow-sm">
                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                afbenesia.com/link/
                            </span>
                            <input type="text" name="custom_url" value="{{ old('custom_url') }}" placeholder="promo-spesial"
                                class="flex-1 min-w-0 block w-full px-4 py-2.5 rounded-none rounded-r-lg border text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                                {{ $errors->has('custom_url') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300' }}">
                        </div>
                        @error('custom_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Input: Long URL (Full Width) --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">URL Asli (Tujuan) <span class="text-red-500">*</span></label>
                        <input type="text" name="long_url" value="{{ old('long_url') }}" placeholder="https://..."
                               class="w-full px-4 py-2.5 border rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                               {{ $errors->has('long_url') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300' }}">
                        <p class="text-xs text-gray-400 mt-1">Masukkan URL lengkap diawali dengan http:// atau https://</p>
                        @error('long_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                </div>
            </div>            
            
            {{-- ACTION BUTTONS --}}
            <div class="pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-4">
                <a href="{{ route('urls.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg shadow-sm hover:bg-gray-50 text-center transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                    Simpan Data Url
                </button>
            </div>

        </form>
    </div>
</div>
@endsection