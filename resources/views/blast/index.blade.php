@extends('layouts.app')

@section('content')

{{-- 1. INCLUDE CSS JODIT --}}
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/jodit/3.24.4/jodit.min.css"/>

{{-- Custom Style --}}
<style>
    .client-list-box {
        height: 320px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
    .client-list-box::-webkit-scrollbar { width: 6px; }
    .client-list-box::-webkit-scrollbar-track { background: #f1f5f9; }
    .client-list-box::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
    
    /* Perbaikan style Jodit agar sesuai layout */
    .jodit-container { border-radius: 0.5rem; border-color: #e5e7eb; }
    .jodit-toolbar__box { border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; }
    .jodit-status-bar { border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; }
</style>

<div class="container mx-auto px-4 py-8 max-w-7xl">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    
        {{-- Bagian Judul --}}
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Kirim Blast Email</h1>
            <p class="text-gray-500 mt-1">Kirim pesan massal ke seluruh klien Anda secara efisien.</p>
        </div>

        {{-- Bagian Tombol Action --}}
        <div class="flex flex-wrap gap-3">
            
            {{-- Tombol 1: Kelola Client --}}
            <a href="{{ route('clients.index') }}" 
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 shadow-sm hover:bg-gray-50 hover:text-blue-600 transition duration-150 ease-in-out">
                <svg class="w-5 h-5 mr-2 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                Kelola Data Client
            </a>

            {{-- Tombol 2: Lihat Riwayat (Icon Diganti Jadi List/Clipboard) --}}
            <a href="{{ route('blasts.logs') }}" 
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 shadow-sm hover:bg-gray-50 hover:text-blue-600 transition duration-150 ease-in-out">
                <svg class="w-5 h-5 mr-2 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Lihat Riwayat Email
            </a>

        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Tulis Pesan (Editor)
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <div>
                        <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">Subjek Email</label>
                        <input type="text" id="subject" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm" 
                               placeholder="Contoh: Penawaran Eksklusif Minggu Ini">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Isi Pesan</label>
                        {{-- Textarea ini akan diubah oleh Jodit --}}
                        <textarea id="message" name="message">
                            <p>Halo <b>@{{ name }}</b>,</p>
                            <p>Tulis pesan Anda di sini...</p>
                        </textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lampiran File (Pilih dari Library)</label>
                        
                        <div class="mb-4 flex gap-2">
                            <input type="file" id="newFileUpload" class="hidden" multiple onchange="uploadFileNow()">
                            <button type="button" onclick="document.getElementById('newFileUpload').click()" 
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded text-sm font-bold transition flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Upload File Baru
                            </button>
                            <span id="uploadStatus" class="text-xs self-center text-gray-500 hidden">Sedang mengupload...</span>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 max-h-48 overflow-y-auto" id="attachmentList">
                            @if(isset($attachments) && count($attachments) > 0)
                                @foreach($attachments as $att)
                                    <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer border border-transparent hover:border-gray-200">
                                        <input type="checkbox" name="selected_files[]" value="{{ $att->id }}" class="att-checkbox h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $att->file_name }}</p>
                                            <a href="{{ $att->download_link }}" target="_blank" class="text-xs text-blue-500 hover:underline">Lihat File</a>
                                        </div>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-sm text-gray-400 text-center py-2" id="emptyAttMsg">Belum ada file di library.</p>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-1">*Maksimal pilih 3 file.</p>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <h4 class="text-sm font-bold text-blue-900">Tips Personalisasi</h4>
                            <p class="text-sm text-blue-800 mt-1">
                                Ketik <code>@{{ name }}</code> di dalam subjek atau isi pesan. Sistem akan otomatis menggantinya dengan nama penerima.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="progressArea" class="bg-gray-900 rounded-xl shadow-lg border border-gray-700 overflow-hidden hidden">
                <div class="px-6 py-4 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                    <h3 class="text-white font-bold text-sm flex items-center">
                        <span class="relative flex h-3 w-3 mr-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        Console Pengiriman
                    </h3>
                    <div class="flex space-x-4 text-xs font-mono">
                        <span class="text-green-400">Sukses: <span id="countSuccess" class="font-bold">0</span></span>
                        <span class="text-red-400">Gagal: <span id="countFail" class="font-bold">0</span></span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="w-full bg-gray-700 rounded-full h-2.5 mb-4">
                        <div id="progressBar" class="bg-blue-500 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <div id="logs" class="h-48 overflow-y-auto font-mono text-xs text-gray-300 space-y-1 pr-2 scrollbar-thin"></div>
                </div>
            </div>

            <button id="btnStart" onclick="startBlast()" class="w-full group bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 flex justify-center items-center text-lg">
                <span id="btnText">Mulai Kirim Blast 🚀</span>
            </button>

        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full max-h-[600px]">
                <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-bold text-gray-700 text-sm">Database Client ({{ $clients->count() }})</h3>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" id="selectAllDb" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-xs font-bold text-gray-600 select-none">Pilih Semua</span>
                        </label>
                    </div>
                    <div class="relative">
                        <input type="text" id="searchClient" class="w-full pl-9 pr-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-blue-500 focus:outline-none" placeholder="Cari nama atau email...">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <div class="client-list-box bg-white flex-1">
                    <ul id="clientListUl" class="divide-y divide-gray-100">
                        @forelse($clients as $client)
                        <li class="hover:bg-blue-50 transition duration-150">
                            <label class="flex items-start p-3 cursor-pointer w-full">
                                <input class="client-checkbox mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 flex-shrink-0" type="checkbox" value="{{ $client->email }}" data-name="{{ $client->first_name }}" id="client_{{ $client->id }}">
                                <div class="ml-3 overflow-hidden">
                                    <span class="block text-sm font-semibold text-gray-800 truncate">{{ $client->first_name }} {{ $client->last_name }}</span>
                                    <span class="block text-xs text-gray-500 truncate" title="{{ $client->email }}">{{ $client->email }}</span>
                                    @if($client->company)
                                        <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800">{{ Str::limit($client->company, 20) }}</span>
                                    @endif
                                </div>
                            </label>
                        </li>
                        @empty
                        <li class="p-8 text-center flex flex-col items-center justify-center text-gray-500">
                            <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <span class="text-sm">Belum ada data client.</span>
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <label class="flex justify-between items-center text-sm font-bold text-gray-700 mb-2">
                    <span>Tambahan Manual</span>
                    <span class="text-xs font-normal bg-gray-100 text-gray-500 px-2 py-0.5 rounded">Opsional</span>
                </label>
                <textarea id="emailInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition text-sm" rows="3" placeholder="email1@example.com, email2@example.com"></textarea>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Penerima</span>
                    <span class="bg-blue-600 text-white text-sm font-bold px-3 py-1 rounded-full shadow-sm"><span id="totalCountDisplay">0</span></span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. SCRIPT JODIT & AXIOS --}}
<script src="//cdnjs.cloudflare.com/ajax/libs/jodit/3.24.4/jodit.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    // --- 3. INISIALISASI JODIT EDITOR ---
    const editor = Jodit.make('#message', {
        height: 400,
        placeholder: 'Ketik pesan email di sini...',
        buttons: [
            'bold', 'italic', 'underline', '|', 'ul', 'ol', '|', 'font', 'fontsize', 'brush', '|',
            'link', 'table', '|', 'align', 'undo', 'redo', '|', 'hr', 'eraser', 'fullsize'
        ],
        removeButtons: ['image', 'file', 'video'], // Matikan fitur upload file berat
        toolbarAdaptive: false // Toolbar tetap muncul di layar kecil
    });
    
    // --- VARIABLES (SAMA) ---
    const searchInput = document.getElementById('searchClient');
    const selectAllCheckbox = document.getElementById('selectAllDb');
    const clientCheckboxes = document.querySelectorAll('.client-checkbox');
    const emailInput = document.getElementById('emailInput');
    const progressArea = document.getElementById('progressArea');
    const btnStart = document.getElementById('btnStart');

    // --- SEARCH & SELECT FUNCTION (SAMA) ---
    searchInput.addEventListener('keyup', function() {
        const value = this.value.toLowerCase();
        const listItems = document.querySelectorAll('#clientListUl li');
        listItems.forEach(item => {
            const text = item.innerText.toLowerCase();
            item.style.display = text.indexOf(value) > -1 ? '' : 'none';
        });
    });

    selectAllCheckbox.addEventListener('change', function() {
        const visibleItems = Array.from(document.querySelectorAll('#clientListUl li')).filter(li => li.style.display !== 'none');
        visibleItems.forEach(li => {
            const cb = li.querySelector('.client-checkbox');
            if(cb) cb.checked = this.checked;
        });
        updateTotalCount();
    });

    clientCheckboxes.forEach(cb => { cb.addEventListener('change', updateTotalCount); });
    emailInput.addEventListener('input', updateTotalCount);

    function updateTotalCount() {
        const manualCount = parseEmails(emailInput.value).length;
        const dbCount = document.querySelectorAll('.client-checkbox:checked').length;
        document.getElementById('totalCountDisplay').innerText = (manualCount + dbCount);
    }

    function parseEmails(text) {
        if (!text) return [];
        return text.split(/[\n,;]+/).map(e => e.trim()).filter(e => e !== "").map(email => {
            let fakeName = email.split('@')[0]; return { email: email, name: fakeName }; 
        });
    }

    function addLog(htmlText) {
        const logBox = document.getElementById('logs');
        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second:'2-digit' });
        logBox.innerHTML += `<div class="mb-1 border-b border-gray-800 pb-1 flex font-mono"><span class="text-gray-500 w-20 flex-shrink-0">[${time}]</span> <span class="flex-1 tracking-wide">${htmlText}</span></div>`;
        logBox.scrollTop = logBox.scrollHeight; 
    }

    function updateProgress(percent, s, f) {
        document.getElementById('progressBar').style.width = percent + "%";
        document.getElementById('countSuccess').innerText = s;
        document.getElementById('countFail').innerText = f;
    }
    async function uploadFileNow() {
        const fileInput = document.getElementById('newFileUpload');
        // Ambil list file, bukan cuma index [0]
        const files = fileInput.files; 
        
        if(files.length === 0) return;

        const formData = new FormData();
        
        // 1. Loop file yang dipilih user dan masukkan ke FormData
        // Gunakan key 'files[]' agar dikenali sebagai array di Laravel
        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }
        
        formData.append('_token', "{{ csrf_token() }}");

        const statusEl = document.getElementById('uploadStatus');
        statusEl.classList.remove('hidden');
        statusEl.innerText = `Mengupload ${files.length} file...`;

        try {
            const res = await axios.post("{{ route('blasts.upload') }}", formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });

            if(res.data.status === 'success') {
                // Karena backend mengembalikan array of objects, kita harus looping
                const uploadedFiles = res.data.data; // Ini sekarang Array
                const list = document.getElementById('attachmentList');
                const emptyMsg = document.getElementById('emptyAttMsg');
                if(emptyMsg) emptyMsg.remove();

                // 2. Loop hasil response untuk membuat HTML checkbox
                uploadedFiles.forEach(data => {
                    // Pastikan url diambil dengan benar (sesuaikan dengan JSON controller)
                    // Jika Anda pakai accessor di model, data.download_link sudah ada
                    // Atau construct manual jika controller mengirim path
                    const url = data.download_link || "{{ asset('storage/') }}/" + data.file_url;

                    const html = `
                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer border border-transparent hover:border-gray-200 bg-green-50 animate-pulse">
                            <input type="checkbox" name="selected_files[]" value="${data.id}" checked class="att-checkbox h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">${data.file_name}</p>
                                <a href="${url}" target="_blank" class="text-xs text-blue-500 hover:underline">Lihat File</a>
                            </div>
                        </label>
                    `;
                    list.insertAdjacentHTML('afterbegin', html);
                });

                statusEl.innerText = "Berhasil!";
                setTimeout(() => statusEl.classList.add('hidden'), 2000);
            }
        } catch (err) {
            console.error(err);
            let msg = err.response?.data?.message || err.message;
            alert("Gagal upload: " + msg);
            statusEl.classList.add('hidden');
        }
        fileInput.value = ''; // Reset input
    }

    
    async function startBlast() {
    // --- 1. SETUP DATA (SAMA) ---
        const subject = document.getElementById('subject').value;
        const rawMessage = editor.value; 
        
        // Ambil ID File
        const selectedCheckboxes = document.querySelectorAll('.att-checkbox:checked');
        if (selectedCheckboxes.length > 3) { alert("Maks 3 file!"); return; }
        const attachmentIds = Array.from(selectedCheckboxes).map(cb => cb.value);

        // Ambil User
        let manualUsers = parseEmails(emailInput.value);
        let dbUsers = [];
        document.querySelectorAll('.client-checkbox:checked').forEach(cb => {
            dbUsers.push({ email: cb.value, name: cb.getAttribute('data-name') });
        });
        let finalUsers = [...manualUsers, ...dbUsers];
        const uniqueUsers = Array.from(new Map(finalUsers.map(item => [item.email, item])).values());

        // Validasi Awal
        if(uniqueUsers.length === 0) { alert("Pilih penerima!"); return; }
        if(!subject || !rawMessage || rawMessage === '<p><br></p>') { alert("Isi subjek & pesan!"); return; }

        // --- KONFIGURASI BATCH ---
        const BATCH_SIZE = 3; // Kirim 3 email bersamaan (Aman untuk shared hosting)
        // Jangan set terlalu tinggi (misal 50) nanti hosting nge-block.
        
        if(!confirm(`Kirim ke ${uniqueUsers.length} penerima? (Mode Cepat: ${BATCH_SIZE} per batch)`)) return;

        // Kunci UI
        btnStart.disabled = true;
        btnStart.innerHTML = `Sedang Mengirim (Batch Mode)...`;
        progressArea.classList.remove('hidden');
        document.getElementById('logs').innerHTML = '';
        
        let success = 0;
        let fail = 0;
        const total = uniqueUsers.length;

        // --- 2. LOGIC LOOPING BATCH (CONCURRENCY) ---
        
        for (let i = 0; i < total; i += BATCH_SIZE) {
            // Ambil potongan array (misal index 0-2, lalu 3-5, dst)
            const batch = uniqueUsers.slice(i, i + BATCH_SIZE);
            
            addLog(`🚀 Mengirim Batch ke-${(i/BATCH_SIZE)+1} (${batch.length} email)...`);

            // Map setiap user di batch menjadi Promise Axios
            const promises = batch.map(user => {
                let finalMsg = rawMessage.replace(/@?\{\{\s*name\s*\}\}/g, user.name);
                
                const payload = {
                    _token: "{{ csrf_token() }}",
                    email: user.email,
                    subject: subject,
                    message: finalMsg,
                    selected_attachments: attachmentIds
                };

                // Return Promise request
                return axios.post("{{ route('blasts.send') }}", payload)
                    .then(response => {
                        // Handler per-request sukses
                        if (response.data.status === 'success') {
                            success++;
                            return { status: 'success', email: user.email };
                        } else {
                            fail++;
                            return { status: 'failed', email: user.email, msg: response.data.message };
                        }
                    })
                    .catch(error => {
                        // Handler per-request error
                        fail++;
                        let errMsg = error.response?.data?.message || error.message;
                        return { status: 'error', email: user.email, msg: errMsg };
                    });
            });

            // (Ini adalah concurrency-nya: 3 request jalan bareng, kita tunggu 3-3nya beres baru lanjut)
            const results = await Promise.all(promises);

            // Cetak Log Hasil Batch
            results.forEach(res => {
                if(res.status === 'success') {
                    addLog(`✅ ${res.email}: TERKIRIM`);
                } else {
                    addLog(`❌ ${res.email}: GAGAL (${res.msg || 'Unknown'})`);
                }
            });

            // Update Progress Bar
            // Hitung persentase berdasarkan i + batch.length
            let currentProcessed = Math.min(i + BATCH_SIZE, total);
            let percent = Math.round((currentProcessed / total) * 100);
            updateProgress(percent, success, fail);

            // Opsional: Beri jeda sedikit antar batch agar server hosting "bernafas"
            // await new Promise(r => setTimeout(r, 1000)); // Delay 1 detik antar batch
        }

        // --- 3. SELESAI ---
        addLog("🏁 PROSES SELESAI!");
        btnStart.disabled = false;
        btnStart.innerHTML = `Mulai Kirim Blast 🚀`;
        alert(`Selesai! Sukses: ${success}, Gagal: ${fail}`);
    }
</script>

@endsection