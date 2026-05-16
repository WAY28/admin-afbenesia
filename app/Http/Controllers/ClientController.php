<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    /**
     * Menampilkan daftar client dan form tambah.
     */
    public function index()
    {
        // Ambil data client, urutkan dari yang terbaru
        $clients = Client::latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }
    public function create(){
        return view('clients.create');
    }

    /**
     * Store client baru dan generate API Token otomatis.
     */
    public function store(Request $request)
    {
        $url = 'https://api.mailketing.co.id/api/v1/addsubtolist';

        $request->validate([
            'email' => 'required|email|unique:clients,email|max:255',
            'first_name'=> 'required|max:255',
            'last_name'=> 'nullable|max:255',
            'city'=> 'nullable',
            'state'=> 'nullable',
            'country'=> 'nullable',
            'company'=> 'nullable',
            'phone'=> 'nullable',
            'mobile'=> 'nullable',

        ]);
        $client = Client::create([
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'email' => $request->email,
            'city'=> $request->city,
            'state'=> $request->state,
            'country'=> $request->country,
            'company'=> $request->company,
            'phone'=> $request->phone,
            'mobile'=> $request->mobile,
        ]);
        $newClientId = config('services.mailketing.list_id');
        $params=[
            'api_token'  => config('services.mailketing.api_token'), 
            'list_id'=> $newClientId,
            'email' => $request->email, 
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'city'=> $request->city,
            'state'=> $request->state,
            'country'=> $request->country,
            'company'=> $request->company,
            'phone'=> $request->phone,
            'mobile'=> $request->mobile,
            
        ];

        try {
            $response=Http::asForm()->post($url, $params);
            $result = $response->json();
             if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
                 return redirect()->route('clients.index')
                         ->with('success', 'Kontak berhasil ditambahkan.');
                // return response()->json([
                //     'status' => 'success',
                //     'mk_response' => $result 
                // ]);
            } else {
                return redirect()->route('clients.create')
                         ->with('error', 'Kontak gagal ditambahkan.');
                // return response()->json([
                //     'status' => 'error', 
                //     'message' => $result['response'] ?? 'Unknown Error',
                //     'mk_response' => $result 
                // ]);
            }
        } catch (\Exception $e) {
            //throw $th;
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);

        }
        // Generate API Token unik

        
    }

    /**
     * Menghapus client (Soft delete atau hard delete sesuai kebutuhan).
     */
    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client dihapus.');
    }
    public function getAllList(){
        $url = 'https://api.mailketing.co.id/api/v1/viewlist';
        
        $params = [
            'api_token'  => config('services.mailketing.api_token'),             
        ];
        try {
            $response=Http::asForm()->post($url, $params);
            $result = $response->json();
             if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
                return response()->json([
                    'status' => 'success',
                    'mk_response' => $result 
                ]);
            } else {
                return response()->json([
                    'status' => 'error', 
                    'message' => $result['response'] ?? 'Unknown Error',
                    'mk_response' => $result 
                ]);
            }
        } catch (\Exception $e) {
            //throw $th;
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);

        }
    }
}