<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function index()
    {
        $urls = ShortUrl::orderBy('created_at', 'desc')->paginate(10);
        return view('url.index', compact('urls'));
    }

    public function create()
    {
        return view('url.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|max:255',
            'long_url'   => 'required|url',
            // Hapus 'required', tapi tetap cek unique jika diisi
            'custom_url' => 'nullable|max:50|unique:_url,short_code', 
 
        ]);

        // Cek apakah user mengisi custom_url
        if ($request->filled('custom_url')) {
            // Jika diisi, gunakan input user (dislugify)
            $code = Str::slug($request->custom_url);
        } else {
            // Jika kosong, generate random string seperti sebelumnya
            do {
                $code = Str::random(6);
            } while (ShortUrl::where('short_code', $code)->exists());
        }

        ShortUrl::create([
            'title'      => $request->title,
            'long_url'   => $request->long_url,
            'short_code' => $code,
            'short_url'  => 'https://www.afbenesia.com/link/' . $code
        ]);

        return redirect()->route('urls.index')->with('success', 'Short URL berhasil dibuat');
    }

    // PERBAIKAN: Nama variabel harus $url (karena Route::resource defaultnya {url})
    // Kecuali Anda mengubah parameter di Route. Agar aman gunakan $url.
    public function destroy(ShortUrl $url)
    {
        $url->delete();
        return back()->with('success', 'URL dihapus');
    }

    // PERBAIKAN LOGIC REDIRECT
    public function redirect($code)
    {
        // 1. Cari berdasarkan short_code (bukan short_url)
        $link = ShortUrl::where('short_code', $code)->first();

        // 2. Jika link TIDAK ditemukan (!), baru abort 404
        if (!$link) {
            abort(404);
        }

        // 3. Redirect ke link asli
        return redirect($link->long_url);
    }
}