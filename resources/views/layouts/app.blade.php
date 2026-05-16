<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Afbenesia Style</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css">
    <script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>

    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        // Tambahkan font heading yang lebih tebal jika perlu
                        heading: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#2563EB',   // blue-600
                            purple: '#9333EA', // purple-600
                        },
                        // Menyesuaikan warna slate agar lebih netral
                        'slate-800': '#1e293b',
                        'slate-50': '#f8fafc',
                    }
                }
            }
        }
    </script>

    <style>
        /* Style for EasyMDE Editor */
        .EasyMDEContainer .CodeMirror {
            min-height: 300px;
            border-radius: 0.75rem; /* Menyesuaikan radius menjadi md/lg */
            border: 1px solid #e2e8f0; /* Menambahkan border ringan */
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        /* Toolbar style adjustment for EasyMDE */
        .editor-toolbar {
            border-radius: 0.75rem 0.75rem 0 0 !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; } /* slate-100 */
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; } /* slate-400 */
        ::-webkit-scrollbar-thumb:hover { background: #64748b; } /* slate-500 */
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen font-sans">

    <nav class="bg-gradient-to-r from-brand-blue to-brand-purple text-white shadow-xl sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a class="text-2xl font-extrabold tracking-tight flex items-center gap-2" href="#">
                <i class="fa-solid fa-rocket text-yellow-300"></i> Admin Panel 
                <span class="text-sm font-light text-white/70 ml-2 border-l border-white/30 pl-2 hidden sm:inline">Afbenesia</span>
            </a>
            
            @auth
                <div class="flex items-center gap-4">
                    <a class="hover:text-white/80 transition-colors font-medium text-lg" href="{{ route('admin.articles.index') }}">
                        <i class="fa-solid fa-newspaper mr-1"></i> Artikel
                    </a>
                    <a class="hover:text-white/80 transition-colors font-medium text-lg" href="{{ route('clients.index') }}">
                        <i class="fa-solid fa-address-book mr-1"></i> Contact
                    </a>
                    <a class="hover:text-white/80 transition-colors font-medium text-lg" href="{{ route('blasts.index') }}">
                        <i class="fa-solid fa-envelope mr-1"></i> Blast Email
                    </a>
                    <a class="hover:text-white/80 transition-colors font-medium text-lg" href="{{ route('urls.index') }}">
                        <i class="fa-solid fa-link mr-1"></i> Short Link
                    </a>
                    <a class="hover:text-white/80 transition-colors font-medium text-lg" href="{{ route('trainings.index') }}">
                        <i class="fa-solid fa-graduation-cap mr-1"></i> Pelatihan
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="bg-white/20 hover:bg-white/30 text-white px-5 py-2 rounded-full text-base font-semibold transition-all border border-white/30 backdrop-blur-sm shadow-md" type="submit">
                            Logout <i class="fa-solid fa-right-from-bracket ml-1"></i>
                        </button>
                    </form>
                </div>
            @endauth
            
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12 flex-grow">
        
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-5 mb-8 rounded-xl shadow-lg flex items-start justify-between" role="alert">
                <div class="flex items-start">
                    <i class="fa-solid fa-circle-check text-green-600 mr-4 text-2xl mt-0.5"></i>
                    <div>
                        <p class="text-green-800 font-bold mb-1">Berhasil!</p>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
                <button onclick="this.closest('[role=alert]').remove()" class="text-green-500 hover:text-green-700 p-2 -mr-3 -mt-3 text-lg">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 mt-auto shadow-inner">
        <div class="container mx-auto px-6 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} **Afbenesia Admin**. Humanized AI Style.
        </div>
    </footer>

</body>
</html>