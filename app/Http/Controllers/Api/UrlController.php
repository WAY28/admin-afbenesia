<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShortUrl;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;


class UrlController extends Controller
{
    // public function index()
    // {
    //     // Return JSON untuk dikonsumsi Astro
    //     return response()->json(ShortUrl::latest()->get());
    // }
    public function show($code)
    {
        // Cari data berdasarkan short_code
        $shortUrl = ShortUrl::where('short_code', $code)->first();
        
        // Jika kode tidak ditemukan, return 404
        if (!$shortUrl) {
            return response()->json([
                'message' => 'URL not found'
            ], 404);
        }

        // Return JSON berisi long_url (URL asli tujuan)
        // Pastikan nama kolom di database Anda benar (misal: 'long_url' atau 'original_url')
        return response()->json([
            'long_url' => $shortUrl->long_url, 
            'short_code' => $shortUrl->short_code
        ]);
    }
    
}