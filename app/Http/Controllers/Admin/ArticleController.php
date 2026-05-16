<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
// Import Intervention Image Manager
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;

class ArticleController extends Controller
{
    // public function index()
    // {
    //     $articles = Article::orderBy('created_at', 'desc')
    //                 ->with('tags') // Load tags biar query cepat
    //                 ->orderBy('created_at', 'desc')
    //                 ->paginate(10);

    //     return view('admin.articles.index', compact('articles'));
    // }
     public function index(Request $request) 
    {
        $query = Article::orderBy('created_at', 'desc')
                        ->with('tags'); // Load tags biar query cepat

        // --- Filter Search (Pencarian) ---
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // --- Filter Tags (Berdasarkan ID Tag) ---
        if ($request->filled('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->input('tag_id'));
            });
        }

        // --- Filter Tanggal (Rentang Mulai dan Akhir) ---
        if ($request->filled('start_date')) {
            $query->whereDate('published_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            // Kita tambahkan 1 hari untuk memastikan tanggal akhir juga terhitung
            $endDate = \Carbon\Carbon::parse($request->input('end_date'))->endOfDay();
            $query->whereDate('published_at', '<=', $endDate);
        }

        $articles = $query->paginate(10)->withQueryString(); // Tambahkan withQueryString() agar pagination membawa parameter filter
        
        // Ambil semua tags untuk dropdown filter
        $tags = Tag::all(); 

        // Kirim $tags ke view
        return view('admin.articles.index', compact('articles', 'tags'));
    }
    
    
    
    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:articles',
            'description' => 'required|string',
            'body' => 'required|string',
            'keywords' => 'nullable|string',
            // Validasi input maksimal 2MB (2048 KB)
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'description', 'body', 'keywords', 'image_caption']);
        $data['slug'] = Str::slug($request->title);
        $data['user_id'] = auth()->id();

        // Proses Upload Gambar
        if ($request->hasFile('image')) {
            // Panggil fungsi custom kita
            $data['image_path'] = $this->uploadAndCompressImage($request->file('image'));
        }

        if ($request->has('publish_now') || $request->filled('published_at')) {
             $data['published_at'] = $request->input('published_at') ?? now();
        }

        $article = Article::create($data);
        // 2. PROSES TAGS (Magic happens here)
        if ($request->filled('tags')) {
            $this->syncTags($article, $request->input('tags'));
        }
        return redirect()->route('admin.articles.index')
                         ->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        if (auth()->id() != $article->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        if (auth()->id() != $article->user_id) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('articles')->ignore($article->id)],
            'description' => 'required',
            'body' => 'required',
            'keywords' => 'nullable|string',
            // Validasi input maksimal 2MB
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'body', 'keywords', 'image_caption']);
        
        if ($request->title !== $article->title) {
            $data['slug'] = Str::slug($request->title);
        }

        // Proses Update Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($article->image_path) {
                Storage::disk('public')->delete($article->image_path);
            }
            // Upload & Kompres gambar baru
            $data['image_path'] = $this->uploadAndCompressImage($request->file('image'));
        }

        if ($request->has('publish_now')) {
             $data['published_at'] = now();
        } elseif ($request->filled('published_at')) {
             $data['published_at'] = $request->input('published_at');
        }

        $article->update($data);
        $this->syncTags($article, $request->input('tags'));
        return redirect()->route('admin.articles.index')
                         ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if (auth()->id() != $article->user_id) {
            abort(403);
        }

        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Artikel dihapus.');
    }

    /**
     * Custom Function: Upload, Resize, Convert to WebP, Compress < 300KB
     */
    private function uploadAndCompressImage($file)
    {
        // 1. Buat nama file unik dengan ekstensi .webp
        $filename = 'articles/' . Str::random(40) . '.webp';

        // 2. Baca gambar menggunakan Intervention Image
        $image = Image::read($file);

        // 3. Resize gambar (Penting agar file size logis)
        // Kita set lebar maksimal 1200px, tinggi menyesuaikan (aspect ratio terjaga)
        // Jika gambar asli < 1200px, tidak akan dibesarkan (scaleDown)
        $image->scaleDown(width: 1200);

        // 4. Logika Kompresi Berulang (Looping)
        $quality = 80; // Mulai dari kualitas 80%
        $targetSize = 300 * 1024; // 300 KB dalam bytes
        $encoded = null;

        do {
            // Encode ke WebP dengan kualitas saat ini
            $encoded = $image->toWebp($quality);
            
            // Cek ukuran string hasil encode
            $size = strlen($encoded);

            // Jika ukuran masih > 300KB, kurangi kualitas
            if ($size > $targetSize) {
                $quality -= 5; // Kurangi 5% setiap putaran
            }

        // Ulangi selama ukuran > target DAN kualitas masih layak (> 10%)
        } while ($size > $targetSize && $quality > 10);

        // 5. Simpan ke Storage Public
        Storage::disk('public')->put($filename, $encoded);

        return $filename;
    }
    // Fitur Quick Publish/Draft dari Tabel
    public function togglePublish(Article $article)
    {
        // Cek kepemilikan
        if (auth()->id() != $article->user_id) {
            abort(403);
        }

        // Jika sudah publish, jadikan draft (null). Jika draft, jadikan now().
        if ($article->published_at) {
            $article->update(['published_at' => null]);
            $message = 'Artikel dikembalikan ke Draft.';
        } else {
            $article->update(['published_at' => now()]);
            $message = 'Artikel berhasil di-Publish!';
        }

        return back()->with('success', $message);
    }
    private function syncTags($article, $tagsString)
    {
        if (!$tagsString) {
            $article->tags()->detach();
            return;
        }

        // Ubah string "Bisnis, Digital Marketing " menjadi array ["Bisnis", "Digital Marketing"]
        $tagNames = explode(',', $tagsString);
        $tagIds = [];

        foreach ($tagNames as $name) {
            $name = trim($name); // Hapus spasi kiri kanan
            if ($name === '') continue;

            // Cari tag berdasarkan nama, kalau gak ada BUAT BARU   
            $tag = Tag::firstOrCreate(
                ['slug' => Str::slug($name)], // Cek by slug agar tidak duplikat (Bisnis vs bisnis)
                ['name' => ucwords($name)]    // Data yang disimpan jika baru
            );

            $tagIds[] = $tag->id;
        }

        // Sync relasi (Hapus yang lama, pasang yang baru)
        $article->tags()->sync($tagIds);
    }
}