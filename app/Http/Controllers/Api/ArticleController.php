<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str; // Import Str untuk membuat slug
use Illuminate\Validation\Rule; // Import Rule untuk validasi unique

class ArticleController extends Controller
{
    /**
     * [GET] /api/articles
     * Menampilkan semua artikel yang sudah publish (Publik)
     * dengan pagination dan fitur search.
     */
    public function index(Request $request)
    {
        $query = Article::query()
            ->with(['user:id,name', 'tags:id,name,slug']) // Eager load relasi user (untuk info penulis)
            ->whereNotNull('published_at') // Hanya tampilkan yang sudah publish
            ->orderBy('published_at', 'desc'); // Urutkan dari yang terbaru

        // Fitur Search (opsional, tapi sangat berguna)
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(10); // 10 artikel per halaman

        return response()->json($articles, 200);
    }

    /**
     * [GET] /api/articles/{slug}
     * Menampilkan detail artikel by SLUG (Publik).
     */
    public function showPublic(string $slug)
    {
        $article = Article::where('slug', $slug)
            ->with(['user:id,name', 'tags:id,name,slug']) // Tampilkan info penulis
            ->whereNotNull('published_at') // Pastikan sudah publish
            ->firstOrFail(); // Return 404 jika tidak ditemukan

        return response()->json($article, 200);
    }
    public function indexKoperasi(Request $request)
    {
        $query = Article::query()
            ->with(['user:id,name', 'tags:id,name,slug'])
            ->whereNotNull('published_at') // Pastikan sudah publish
            ->orderBy('published_at', 'desc');

        // Filter: Hanya artikel yang memiliki TAG yang mengandung kata 'koperasi'
        $query->whereHas('tags', function ($q) {
            $q->where('name', 'like', '%koperasi%') // Cek di nama Tag
              ->orWhere('slug', 'like', '%koperasi%'); // Cek di slug Tag
        });

        // Fitur Search opsional untuk hasil filter koperasi
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(10); // 10 artikel per halaman

        return response()->json($articles, 200);
    }

    // --- MULAI AREA ADMIN (WAJIB TOKEN) ---

    /**
     * [POST] /api/articles
     * Menyimpan artikel baru (Wajib Token).
     */
    
    /**
     * [GET] /api/articles/{id}
     * Mengambil detail artikel by ID (Wajib Token).
     * (Digunakan untuk mengisi form "Edit Berita")
     */
    public function show(Article $article)
    {
        // Cek otorisasi: Hanya penulis yang boleh lihat
        if (request()->user()->id !== $article->user_id) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }

        return response()->json($article, 200);
    }
    public function allSlugs()
    {
        // Ambil hanya slug dan updated_at agar query RINGAN
        // get() akan mengambil SEMUA data (tidak dibatasi 10)
        $articles = Article::whereNotNull('published_at')
            ->select('slug', 'updated_at', 'published_at')
            ->orderBy('published_at', 'desc')
            ->get();
    
        return response()->json($articles, 200);
    }

    /**
     * [POST] /api/articles/{id}
     * Update artikel (Wajib Token).
     *
     * PENTING: Untuk handle file (gambar) saat update,
     * frontend HARUS mengirim data sebagai form-data
     * dan menyertakan field '_method' dengan value 'PUT'.
     */
    
    /**
     * [DELETE] /api/articles/{id}
     * Hapus artikel (Wajib Token).
     */
    }