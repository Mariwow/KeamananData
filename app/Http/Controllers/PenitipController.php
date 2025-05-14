<?php

namespace App\Http\Controllers;

use App\Models\Penitip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PenitipController extends Controller
{
    public function index(Request $request)
    {
        if (session('id_jabatan') !== 2) {
            return redirect('/home'); // Jika bukan pegawai dengan jabatan 2, arahkan ke halaman lain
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

    public function register(Request $request)
    {
        $lastNumber = DB::table('penitip')

            ->select(DB::raw('MAX(CAST(SUBSTRING(id_penitip, 2) AS UNSIGNED)) as max_id'))
            ->value('max_id') ?? 0;

        $newId = 'T' . ($lastNumber + 1);

        $validated = $request->validate([
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|max:255',
            'password_penitip' => 'required|string|min:6',
            'telp_penitip' => 'required|string|max:20',
            'no_ktp' => 'required|unique:penitip,no_ktp',
            'foto_ktp' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $fotoKtpPath = $request->file('foto_ktp')->store('ktp_images', 'public');
        } else {
            $fotoKtpPath = null; // atau default path jika tidak ada file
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
        ]);

       return redirect()->back()->with('success', 'Penitip berhasil Ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|max:255',
            'telp_penitip' => 'required|string|max:20',
        ]);

        $penitip = Penitip::findOrFail($id);

        $penitip->update([
            'nama_penitip' => $request->nama_penitip,
            'email_penitip' => $request->email_penitip,
            'telp_penitip' => $request->telp_penitip,
        ]);

        return redirect()->back()->with('success', 'Data penitip berhasil diperbarui.');
    }

    public function delete($id)
    {
        $penitip = Penitip::findOrFail($id);

        // Jika ada file foto KTP yang disimpan, hapus juga dari storage
        if ($penitip->foto_ktp && \Storage::disk('public')->exists($penitip->foto_ktp)) {
            \Storage::disk('public')->delete($penitip->foto_ktp);
        }

        $penitip->delete();

        return redirect()->back()->with('success', 'Data penitip berhasil dihapus.');
    }

    public function logout(Request $request)
    {
        $penitip = Penitip::create([
            'nama_penitip' => $request->nama_penitip,
            'email_penitip' => $request->email_penitip,
            'password_penitip' => Hash::make($request->password_penitip),
            'telp_penitip' => $request->telp_penitip,
            'rating_penitip' => $request->rating_penitip,
            'poin_penitip' => $request->poin_penitip,
            'badge_penitip' => $request->badge_penitip,
            'file_ktp' => $request->file_ktp,
            'id_jabatan' => $request->id_jabatan,
            'no_ktp' => $request->no_ktp,
        ]);
    }

    //     return response()->json([
    //         'penitip' => $penitip,
    //         'message' => 'Penitip registered successfully'
    //     ], 201);
    // }
    }

    // public function show($id)
    // {
    //     if(Auth::check()){
    //         Auth::user()->tokens()->delete();
    //         return response()->json(['message' => 'Logout successful']);
    //     }
    //     return request()->json(['message' => 'Not Logged in'], 401);
    // }

    public function destroy($id)
    {
        $penitip = Penitip::findOrFail($id);
        $penitip->delete();

    // public function show($id)
    // {
    //     $pegawai = Pegawai::with('jabatan')->findOrFail($id);
    //     return response()->json($pegawai);
    // }

    // public function update(Request $request, $id)
    // {
    //     $penitip = Penitip::findOrFail($id);

    //     $validated = $request->validate([
    //         'nama_penitip' => 'sometimes|required|string|max:255',
    //         'email_penitip' => 'sometimes|required|email|max:255',
    //         'password_penitip' => 'sometimes|required|string|min:6',
    //         'telp_penitip' => 'sometimes|required|string|max:20',
    //         'rating_penitip' => 'nullable|numeric|min:0|max:5',
    //         'poin_penitip' => 'nullable|integer',
    //         'badge_penitip' => 'nullable|string|max:100',
    //     ]);

    //     $penitip->update($validated);

    //     return response()->json($penitip);
    // }


    // public function destroy($id)
    // {
    //     $penitip = Penitip::findOrFail($id);
    //     $penitip->delete();

    //     return response()->json(['message' => 'Penitip deleted successfully']);
    // }
}
