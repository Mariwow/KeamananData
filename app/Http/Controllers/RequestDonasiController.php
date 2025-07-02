<?php

namespace App\Http\Controllers;

use App\Models\Request_donasi;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Barang;
use App\Models\Donasi;

class RequestDonasiController extends Controller
{
    public function index(Request $request)
    {
        $idOrganisasi = session('id_organisasi');

        if (!$idOrganisasi) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai organisasi.');
        }

        $searchTerm = $request->input('search');

        if ($searchTerm) {
            $requestList = Request_donasi::where('id_organisasi', $idOrganisasi)
                ->where(function ($query) use ($searchTerm) {
                    $query->where('id_request', 'like', '%' . $searchTerm . '%')
                        ->orWhere('barang_request', 'like', '%' . $searchTerm . '%')
                        ->orWhere('tgl_request', 'like', '%' . $searchTerm . '%')
                        ->orWhere('status_request', 'like', '%' . $searchTerm . '%');
                })
                ->orderBy('tgl_request', 'desc')
                ->get();
        } else {
            $requestList = Request_donasi::where('id_organisasi', $idOrganisasi)
                ->orderBy('tgl_request', 'desc')
                ->get();
        }

        return view('requestDonasi', compact('requestList'));
    }

    public function store(Request $request)
    {
        $idOrganisasi = session('id_organisasi');

        if (!$idOrganisasi) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'barang_request' => 'required|string|max:255',
        ]);

        $validated['id_organisasi'] = $idOrganisasi;
        $validated['tgl_request'] = Carbon::now();
        $validated['status_request'] = 'pending';

        Request_donasi::create($validated);

        return redirect()->back()->with('success', 'Request Donasi berhasil Ditambahkan!');
    }

    public function delete($id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);
        $requestDonasi->delete();

        return redirect()->back()->with('success', 'Request berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);

        $validated = $request->validate([
            'barang_request' => 'required|string|max:255',
        ]);

        $requestDonasi->update([
            'barang_request' => $validated['barang_request'],
        ]);

        return redirect()->back()->with('success', 'Request Donasi berhasil diupdate!');
    }

        public function listAllv2(Request $request)
{
    $search = $request->query('q');
    $oneMonthAgo = Carbon::now()->subMonth();

    $query = Request_donasi::with('organisasi')
        ->where('status_request', 'pending')
        ->where('tgl_request', '>=', $oneMonthAgo);

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('barang_request', 'like', "%{$search}%")
                ->orWhere('tgl_request', 'like', "%{$search}%")
                ->orWhere('status_request', 'like', "%{$search}%")
                ->orWhereHas('organisasi', function ($sub) use ($search) {
                    $sub->where('nama_organisasi', 'like', "%{$search}%")
                        ->orWhere('email_organisasi', 'like', "%{$search}%");
                });
        });
    }

    $requestList = $query->orderBy('tgl_request', 'desc')->get();

    return view('requestdonasi1bulan', compact('requestList')); 
}

    public function listAll(Request $request)
    {
        $search = $request->query('q');

        // Query request donasi dengan status pending
        $query = Request_donasi::with('organisasi')
            ->where('status_request', 'pending');

        // Jika ada pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('barang_request', 'like', "%{$search}%")
                    ->orWhere('tgl_request', 'like', "%{$search}%")
                    ->orWhere('status_request', 'like', "%{$search}%")
                    ->orWhereHas('organisasi', function ($sub) use ($search) {
                        $sub->where('nama_organisasi', 'like', "%{$search}%")
                            ->orWhere('email_organisasi', 'like', "%{$search}%");
                    });
            });
        }

        $requestList = $query->orderBy('tgl_request', 'desc')->get();

        // Ambil organisasi yang belum request dalam 1 bulan terakhir
        $oneMonthAgo = Carbon::now()->subMonth();
        $orgSudahRequest = Request_donasi::where('tgl_request', '>=', $oneMonthAgo)
            ->pluck('id_organisasi')->unique();

        $orgBelumRequest1Bulan = Organisasi::whereNotIn('id_organisasi', $orgSudahRequest)->get();

        $barangDonasi = Barang::with('images')
            ->where('status_barang', 'Barang Untuk Donasi')
            ->get();

        $historiDonasi = Request_donasi::with('organisasi')
            ->where('status_request', 'didonasikan')
            ->latest('tgl_request')->get();

        return view('request', compact(
            'requestList',
            'historiDonasi',
            'barangDonasi',
            'orgBelumRequest1Bulan' 
        ));
    }

    // ==========================================================================================
    // == BLOK PERUBAHAN UNTUK FIREBASE NOTIFICATION (FCM)                                      ==
    // ==========================================================================================
    
    private function sendFCMToPenitip($penitip, $title, $body)
    {
        if (!$penitip || !$penitip->fcm_token) {
            return; // Keluar jika penitip atau token tidak ada
        }
    
        // 1. Ambil kredensial dari environment variable
        $credentialsJson = env('FIREBASE_CREDENTIALS');
        if (!$credentialsJson) {
            \Log::error('FIREBASE_CREDENTIALS environment variable not set.');
            return;
        }
    
        // 2. Ubah JSON menjadi array
        $credentialsArray = json_decode($credentialsJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::error('Gagal decode JSON dari FIREBASE_CREDENTIALS.');
            return;
        }
    
        // 3. Inisialisasi Google Client dengan array kredensial
        $client = new \Google_Client();
        $client->setAuthConfig($credentialsArray);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
    
        // 4. Ambil access token dan Project ID
        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = $credentialsArray['project_id'] ?? null;
        if (!$projectId) {
            \Log::error('project_id tidak ditemukan di dalam FIREBASE_CREDENTIALS.');
            return;
        }
    
        // 5. Siapkan payload notifikasi
        $payload = [
            'message' => [
                'token' => $penitip->fcm_token,
                'notification' => compact('title', 'body'),
                'data' => compact('title', 'body'),
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'sound' => 'default',
                    ],
                ],
            ]
        ];
    
        // 6. Kirim request ke FCM
        $response = \Illuminate\Support\Facades\Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);
    
        // 7. Catat hasilnya ke log
        \Log::info("📩 Notifikasi penitip FCM: " . $response->body());
    }

    // ==========================================================================================
    // == AKHIR BLOK PERUBAHAN                                                                 ==
    // ==========================================================================================

    public function donasikanBarang(Request $request)
    {
        $validated = $request->validate([
            'id_request' => 'required|exists:request_donasi,id_request',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_barang' => 'required|exists:barang,id_barang',
            'tanggal_donasi' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
        ]);

        // Ambil barang dan relasi penitip
        $barang = Barang::with('penitip')->findOrFail($validated['id_barang']);
        $penitip = $barang->penitip;

        // Tambahkan id_penitip ke data validasi
        $validated['id_penitip'] = $penitip->id_penitip;

        // Simpan data donasi
        \App\Models\Donasi::create($validated);

        // Update status request menjadi 'didonasikan'
        Request_donasi::where('id_request', $validated['id_request'])
            ->update(['status_request' => 'didonasikan']);

        // Update status barang menjadi 'didonasikan'
        $barang->update(['status_barang' => 'didonasikan']);

        // Kirim notifikasi FCM ke penitip
        $this->sendFCMToPenitip(
            $penitip,
            'Barang Anda Telah Didonasikan',
            "Barang \"{$barang->nama_barang}\" sudah disalurkan pada {$validated['tanggal_donasi']}."
        );

        return redirect()->back()->with('success', 'Barang berhasil didonasikan, status diperbarui, dan notifikasi dikirim.');
    }
}