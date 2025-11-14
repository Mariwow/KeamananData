<?php

namespace App\Http\Controllers;

use App\Models\Penitip;
use App\Models\Barang;
use App\Models\Transaksi_penitipan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PenitipController extends Controller
{
    public function index(Request $request)
    {
        if (session('id_jabatan') !== 2) {
            return redirect('/home');
        }

        $searchTerm = $request->input('search');

        if ($searchTerm) {
            $penitipList = Penitip::where(function ($query) use ($searchTerm) {
                $query->where('id_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('nama_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('email_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('telp_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('rating_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('poin_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('badge_penitip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('no_ktp', 'like', '%' . $searchTerm . '%')
                    ->orWhere('id_jabatan', 'like', '%' . $searchTerm . '%');
            })->get();
        } else {
            $penitipList = Penitip::all();
        }

        return view('kelolaPenitip', compact('penitipList'));
    }
    public function saveFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user(); // Mendapatkan user yang login (Penitip)
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response()->json(['message' => 'Token FCM disimpan']);
    }

    // public function index(Request $request)
    // {
    //     if (session('id_jabatan') !== 2) {
    //         return redirect('/home');
    //     }

    //     $searchTerm = $request->input('search');

    //     $penitipQuery = Penitip::whereHas('barang', function ($barangQuery) {
    //         $barangQuery->where('status_barang', 'donasi')
    //             ->whereHas('donasi', function ($donasiQuery) {
    //                 $donasiQuery->whereMonth('tanggal_donasi', 5);
    //             });
    //     });

    //     if ($searchTerm) {
    //         $penitipQuery->where(function ($query) use ($searchTerm) {
    //             $query->where('id_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('nama_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('email_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('telp_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('rating_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('poin_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('badge_penitip', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('no_ktp', 'like', '%' . $searchTerm . '%')
    //                 ->orWhere('id_jabatan', 'like', '%' . $searchTerm . '%');
    //         });
    //     }

    //     $penitipList = $penitipQuery->get();

    //     return view('kelolaPenitip', compact('penitipList'));
    // }

    public function register(Request $request)
    {
        $lastNumber = DB::table('penitip')
 
            ->select(DB::raw('MAX(CAST(SUBSTRING(id_penitip, 2) AS UNSIGNED)) as max_id'))
            ->value('max_id') ?? 0;

        $newId = 'T' . ($lastNumber + 1);

        $validated = $request->validate([
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|regex:/^[\w\.-]+@[\w\.-]+\.(com)$/i|max:255',
            'password_penitip' => 'required|string|min:6|confirmed',
            'telp_penitip' => ['required', 'string', 'regex:/^\d{12}$/'],
            'no_ktp' => ['required', 'string', 'regex:/^\d{16}$/', 'unique:penitip,no_ktp'],
            'foto_ktp' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'alamat_penitip' => 'required|string|max:255',
        ], [
            'email_penitip.regex' => 'Format email harus menggunakan @ dan diakhiri dengan .com.',
            'telp_penitip.regex' => 'No. Telp harus terdiri dari tepat 12 digit angka.',
            'no_ktp.regex' => 'No. KTP harus terdiri dari tepat 16 digit angka.',
            'no_ktp.unique' => 'No. KTP sudah terdaftar.',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $fotoKtpPath = $request->file('foto_ktp')->store('ktp_images', 'public');
        } else {
            $fotoKtpPath = null;
        }

        $penitip = Penitip::create([
            'id_penitip'=>$newId,
            'nama_penitip' =>$request->nama_penitip,
            'email_penitip' => $request->email_penitip,
            'password_penitip' => Hash::make($request->password_penitip),
            'telp_penitip' => $request->telp_penitip,
            'rating_penitip' => '0',
            'poin_penitip' => '0',
            'badge_penitip' => 'none',
            'no_ktp' => $request->no_ktp,
            'foto_ktp' => $fotoKtpPath,
            'id_jabatan' => '10',
            'saldo' => '0',
            'alamat_penitip' => $request->alamat_penitip,
        ]);

       return redirect()->back()->with('success', 'Penitip berhasil Ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|regex:/^[\w\.-]+@[\w\.-]+\.(com)$/i|max:255',
            'telp_penitip' => ['required', 'string', 'regex:/^\d{12}$/'],
        ], [
            'email_penitip.regex' => 'Format email harus menggunakan @ dan diakhiri dengan .com.',
            'telp_penitip.regex' => 'No. Telp harus terdiri dari tepat 12 digit angka.',
        ]);

        $penitip = Penitip::findOrFail($id);

        $penitip->update([
            'nama_penitip' => $request->nama_penitip,
            'email_penitip' => $request->email_penitip,
            'telp_penitip' => $request->telp_penitip,
        ]);

        return redirect()->back()->with('success', 'Data penitip berhasil diperbarui.');
    }

    public function tarik(Request $request, $id)
    {
        $penitip = Penitip::findOrFail($id);

        if($request->nominal > $penitip->saldo){
            return redirect()->back()->with('failed', 'Nominal melebihi saldo!');
        }

        $penitip->saldo = $penitip->saldo - $request->nominal;
        $request->nominal = ($request->nominal * 0.95);
        $penitip->update([
            'saldo' => $penitip->saldo,
            'nominal' => ($penitip->nominal += $request->nominal),
        ]);

        return redirect()->back()->with('success', 'Saldo berhasil ditarik.');
    }

    public function delete($id)
    {
        $penitip = Penitip::findOrFail($id);

        if ($penitip->foto_ktp && \Storage::disk('public')->exists($penitip->foto_ktp)) {
            \Storage::disk('public')->delete($penitip->foto_ktp);
        }

        $penitip->delete();

        return redirect()->back()->with('success', 'Data penitip berhasil dihapus.');
    }
    
    public function showProfile()
    {
        // Cek apakah penitip sudah login
        $id_penitip = session('id_penitip');

        if (!$id_penitip) {
            return redirect('/login'); // atau ke halaman lain
        }

        $penitip = Penitip::findOrFail($id_penitip);

        return view('profilePenitip', compact('penitip'));
    }

    public function showProfile2()
    {
        // Cek apakah penitip sudah login
        $id_penitip = session('id_penitip');

        if (!$id_penitip) {
            return redirect('/login'); // atau ke halaman lain
        }

        $penitip = Penitip::findOrFail($id_penitip);

        return view('penarikan', compact('penitip'));
    }

    public function daftarBarang(Request $request)
    {
        $id_penitip = session('id_penitip');
        if (!$id_penitip) return redirect('/login');

        $searchTerm = $request->input('search');

        $barangQuery = Barang::where('id_penitip', $id_penitip)
            ->with(['detailPenitipan.transaksiPenitipan']);

        if ($searchTerm) {
            $barangQuery->where(function ($query) use ($searchTerm) {
                $query->where('nama_barang', 'like', '%' . $searchTerm . '%')
                    ->orWhere('status_barang', 'like', '%' . $searchTerm . '%')
                    ->orWhere('harga_barang', 'like', '%' . $searchTerm . '%')
                    ->orWhere('tanggal_masuk', 'like', '%' . $searchTerm . '%')
                    ->orWhere('tanggal_akhir', 'like', '%' . $searchTerm . '%')
                    ->orWhere('batas_ambil', 'like', '%' . $searchTerm . '%');
            });
        }

        $barang = $barangQuery->get();
        $penitip = Penitip::findOrFail($id_penitip);

        return view('daftarBarang', compact('penitip', 'barang'));
    }

    public function perpanjangMasaPenitipan($id_barang)
    {
        $barang = Barang::findOrFail($id_barang);

        if ($barang->status_perpanjangan === 'ya') {
            return redirect()->back()->with('error', 'Masa penitipan hanya bisa diperpanjang satu kali.');
        }
        
        $barang->tanggal_akhir = Carbon::parse($barang->tanggal_akhir)->addDays(30);
        $barang->batas_ambil = Carbon::parse($barang->tanggal_akhir)->addDays(3);
        $barang->status_perpanjangan = 'ya';
        $barang->save();

        return redirect()->back()->with('success', 'Masa penitipan berhasil diperpanjang 30 hari.');
    }

    public function ambilBarang($id_barang)
    {
        $barang = Barang::findOrFail($id_barang);
        $barang->status_barang = 'diambil';
        $barang->save();

        return redirect()->back()->with('success', 'Barang berhasil diubah menjadi DIAMBIL');
    }

    // public function logout(Request $request)
    // {
    //     $penitip = Penitip::create([
    //         'nama_penitip' => $request->nama_penitip,
    //         'email_penitip' => $request->email_penitip,
    //         'password_penitip' => Hash::make($request->password_penitip),
    //         'telp_penitip' => $request->telp_penitip,
    //         'rating_penitip' => $request->rating_penitip,
    //         'poin_penitip' => $request->poin_penitip,
    //         'badge_penitip' => $request->badge_penitip,
    //         'file_ktp' => $request->file_ktp,
    //         'id_jabatan' => $request->id_jabatan,
    //         'no_ktp' => $request->no_ktp,
    //     ]);
    // }
}
