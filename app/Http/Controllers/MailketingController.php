<?php

namespace App\Http\Controllers;

use App\Models\MailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Client; // Pastikan model Client di-import

class MailketingController extends Controller
{
    // 1. Tampilkan Halaman View dengan Data Client
    public function logs()
    {
        // Ambil data log, urutkan dari yang paling baru
        // Gunakan paginate agar halaman tidak berat jika data ribuan
        $logs = MailLog::orderBy('created_at', 'desc')->paginate(10);

        return view('blast.logs', compact('logs'));
    }
}