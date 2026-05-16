<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\MailAttachment;
use App\Models\MailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BlastController extends Controller
{
    // Halaman Persiapan Blast
    public function index()
    {
        $clients = Client::select('id', 'first_name', 'last_name', 'email', 'company')
                        ->orderBy('first_name', 'asc')
                        ->get(); 
        
        return view('blast.index', compact('clients'));
    }

    public function sendSingle(Request $request)    
{
    // 1. Validasi
    $request->validate([
        'email'   => 'required|email',
        'subject' => 'required|string',
        'message' => 'required|string',
        'selected_attachments' => 'nullable|array', // Array of ID
        'selected_attachments.*' => 'exists:mail_attachments,id' 
    ]);

    // 2. Siapkan Parameter Dasar
    $config = [
        'api_token'  => config('services.mailketing.api_token'), 
        'from_name'  => config('services.mailketing.name'),
        'from_email' => config('services.mailketing.from'), 
        'recipient'  => $request->email,
        'subject'    => $request->subject,
        'content'    => $request->message,
    ];
    if ($request->has('selected_attachments')) {
        $attachmentIds = $request->selected_attachments;
        // Ambil data file dari DB berdasarkan ID yang dipilih user
        $files = MailAttachment::whereIn('id', $attachmentIds)->limit(3)->get();
        
        $counter = 1;
        foreach ($files as $file) {
            // Di sini magic-nya: Kita ambil URL dari accessor model
            
            // $config['attach' . $counter] = "https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"; 

            $config['attach' . $counter] = $file->download_link; 
            $counter++;
        }
    }
    $log = null;
    
    try {
        // 6. Kirim Request (Gunakan asForm karena dokumentasi pakai http_build_query)
        // Kita TIDAK LAGI pakai ->attach() karena kita kirim URL string.
        $log = $this->storeLogs($request, $config);

        Log::info('ini datanya', $log->toArray()); // Dikonversi jadi Array
        $response = Http::asForm()->post('https://api.mailketing.co.id/api/v1/send', $config);
        
        $result = $response->json();
        Log::info('response',$result);


        if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
            $log->update(['status' => 'success', 'response' => json_encode($result)]);
            return response()->json(['status' => 'success', 'mk_response' => $result]);
        } else {
            $log->update(['status' => 'failed', 'response' => json_encode($result)]);
            return response()->json(['status' => 'error', 'message' => $result['message'] ?? 'API Error', 'mk_response' => $result]);
        }

    } catch (\Exception $e) {
        if ($log) {
            $log->update([
                'status' => 'failed', 
                'error_message' => $e->getMessage()
            ]);
        }
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

    public function getAllList(){
        $url = 'https://api.mailketing.co.id/api/v1/viewlist';
        
        $params = [
            'api_token'  => config('services.mailketing.api_token'),             
        ];

        try {
            $response = Http::asForm()->post($url, $params);
            $result = $response->json();
            
            if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
                
                return response()->json([
                    'status' => 'success',
                    'mk_response' => $result 
                ]);
            } else {
                return response()->json([
                    'status' => 'error', 
                    'message' => $result['message'] ?? 'Unknown Error',
                    'mk_response' => $result 
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Store Logs menangani Request object asli untuk upload file
     * dan menerima array config tambahan.
     */
    public function storeLogs(Request $request, array $config)
    {
        return DB::transaction(function () use ($request, $config) {
            
            $mail = MailLog::create([
                'client_id'   => $request->client_id ?? null, // Pastikan client_id dikirim via form jika ada
                'from_name'   => $config['from_name'],
                'from_email'  => $config['from_email'],
                'recipient'   => $config['recipient'], // Sesuaikan dengan nama field di form ($request->email)
                'subject'     => $config['subject'],
                'content'     => $config['content'], // Sesuaikan ($request->message)
                'attach1'     => $config['attach1']?? null,
                'attach2'     => $config['attach2']?? null,
                'attach3'     => $config['attach3']?? null,
                'status'      => 'processing'
            ]);

            return $mail;
        });
    }
    // public function uploadMedia(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|file|max:2048' // Max 2MB
    //     ]);

    //     if ($request->hasFile('file')) {
    //         $file = $request->file('file');
    //         $path = $file->store('attachments', 'public');

    //         $attachment = MailAttachment::create([
    //             'file_url'  => $path,
    //             'file_name' => $file->getClientOriginalName(),
    //             'file_type' => $file->getMimeType(),
    //             // mail_log_id dibiarkan null dulu
    //         ]);

    //         return response()->json([
    //             'status' => 'success', 
    //             'data' => $attachment,
    //             'url' => $attachment->download_link 
    //         ]);
    //     }
        
    //     return response()->json(['status' => 'error'], 400);
    // }
    public function uploadMedia(Request $request)
    {
        // 1. Ubah Validasi untuk menerima Array
        $request->validate([
            'files' => 'required|array',       // Input bernama 'files' harus array
            'files.*' => 'file|max:2048'       // Tiap item di array maksimal 2MB
        ]);

        if ($request->hasFile('files')) {
            $uploadedFiles = [];

            // 2. Lakukan Looping
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments', 'public');

                $attachment = MailAttachment::create([
                    'file_url'  => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getMimeType(),
                ]);

                // Tambahkan download link manual ke response
                $attachment->download_link = $attachment->download_link; 
                $uploadedFiles[] = $attachment;
            }

            return response()->json([
                'status' => 'success', 
                'data'   => $uploadedFiles // Mengembalikan array of objects
            ]);
        }
        
        return response()->json(['status' => 'error', 'message' => 'Tidak ada file yang dipilih'], 400);
    }
}