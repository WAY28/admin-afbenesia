@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    
    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Manajemen Pelatihan</h2>
            <p class="text-gray-500 mt-1">Kelola daftar program pelatihan, kurikulum, dan harga.</p>
        </div>
        <a href="{{ route('trainings.create') }}" class="group flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-white font-medium hover:bg-blue-700 transition shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Program
        </a>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-6 py-4">Program Info</th>
                        <th class="px-6 py-4">Warna & Icon</th>
                        <th class="px-6 py-4">Durasi & Path</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($trainings as $training)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="{{ $training->image_main_url }}" alt="Img" class="w-12 h-12 rounded-lg object-cover shadow-sm mr-4 border border-gray-200">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $training->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $training->subtitle }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $training->color == 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $training->color == 'purple' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $training->color == 'orange' ? 'bg-orange-100 text-orange-800' : '' }}">
                                {{ ucfirst($training->color) }}
                            </span>
                            <span class="block text-xs text-gray-400 mt-1">Icon: {{ $training->icon }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <div><span class="font-semibold">Durasi:</span> {{ $training->duration }}</div>
                            <div class="text-xs text-blue-500 mt-1">{{ $training->path }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('trainings.edit', $training->id) }}" class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('trainings.destroy', $training->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus program ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 bg-gray-50">
                            Belum ada data pelatihan. Silakan tambahkan baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection