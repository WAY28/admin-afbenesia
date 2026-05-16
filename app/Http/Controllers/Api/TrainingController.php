<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    /**
     * GET /api/trainings
     * Mengambil semua data pelatihan
     */
    public function index()
    {
        // Ambil semua data
        // Karena ada $appends di model, field 'image_main_url' & 'image_hover_url' otomatis ikut
        $trainings = Training::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List Data Pelatihan',
            'data'    => $trainings
        ], 200);
    }

    /**
     * GET /api/trainings/{path}
     * Mengambil detail satu pelatihan berdasarkan slug/path (opsional)
     * Contoh: /api/trainings/digital-business-track
     */
    public function show($path)
    {
        // Cari berdasarkan kolom 'path' (slug) atau 'id'
        // Kita gunakan 'path' agar lebih SEO friendly untuk frontend
        $training = Training::where('path', $path)
                            ->orWhere('path', '/'.$path) // Handle jika ada slash di depan
                            ->first();

        if ($training) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Pelatihan',
                'data'    => $training
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Pelatihan Tidak Ditemukan',
        ], 404);
    }
}