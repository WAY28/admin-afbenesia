@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Url Management</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola data short url</p>
            </div>
        </div>

        {{-- CONTENT CARD --}}
        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
            
            {{-- Card Header --}}
            <div class="bg-white px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Daftar Link</h3>
                <a href="{{ route('urls.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition duration-200 ease-in-out transform hover:scale-[1.02]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Url
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3 border-b border-gray-200">Title</th>
                            <th class="px-6 py-3 border-b border-gray-200">Long URL</th> 
                            <th class="px-6 py-3 border-b border-gray-200">Short URL</th> 
                            <th class="px-6 py-3 border-b border-gray-200 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($urls as $url)
                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out group">
                            
                            {{-- KOLOM TITLE (DIRAPIKAN) --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{-- max-w-[200px] membatasi lebar, truncate memotong teks berlebih dengan '...' --}}
                                <div class="text-sm font-bold text-gray-900 max-w-[200px] truncate" title="{{ $url->title }}">
                                    {{ $url->title }}
                                </div> 
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600 max-w-[250px] truncate cursor-help" title="{{ $url->long_url }}">
                                    <a href="{{ $url->long_url }}" target="_blank" class="hover:text-blue-600 hover:underline">
                                        {{ $url->long_url }}
                                    </a>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ $url->short_url }}" target="_blank" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition">
                                        {{ $url->short_code }} 
                                        {{-- Saya ubah ke short_code agar lebih rapi, atau gunakan short_url jika ingin full --}}
                                    </a>
                                    
                                    <button onclick="copyToClipboard('{{ $url->short_url }}', this)" 
                                            class="text-gray-400 hover:text-blue-600 focus:outline-none transition-colors duration-200"
                                            title="Copy to clipboard">
                                        <svg class="w-5 h-5 icon-copy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m2 4h2a2 2 0 012 2v10a2 2 0 01-2 2h-4a2 2 0 01-2-2v-10a2 2 0 012-2z"></path></svg>
                                        <svg class="w-5 h-5 icon-success hidden text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form action="{{ route('urls.destroy', $url->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $url->title }}?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 hover:text-red-800 hover:bg-red-100 border border-red-200 rounded-md text-xs font-medium transition duration-200">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    <p class="text-sm font-medium">Belum ada link shortener.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- BAGIAN PAGINATION (BARU) --}}
            @if($urls->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $urls->links() }}
                </div>
            @endif

        </div>
    </div>

    <script>
        function copyToClipboard(text, btnElement) {
            navigator.clipboard.writeText(text).then(() => {
                const iconCopy = btnElement.querySelector('.icon-copy');
                const iconSuccess = btnElement.querySelector('.icon-success');

                iconCopy.classList.add('hidden');
                iconSuccess.classList.remove('hidden');

                setTimeout(() => {
                    iconCopy.classList.remove('hidden');
                    iconSuccess.classList.add('hidden');
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin teks: ', err);
                alert('Gagal menyalin link.');
            });
        }
    </script>
@endsection