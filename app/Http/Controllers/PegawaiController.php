<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pegawai = Pegawai::query()
            ->when($search, function ($query, $search) {
                $query->where('id_pegawai', 'like', "%{$search}%")
                    ->orWhere('nama_pegawai', 'like', "%{$search}%")
                    ->orWhere('email_pegawai', 'like', "%{$search}%")
                    ->orWhere('telp_pegawai', 'like', "%{$search}%")
                    ->orWhere('tanggal_lahir', 'like', "%{$search}%");
            })
            ->get();

        return view('kelolaPegawai', compact('pegawai', 'search'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'nama_pegawai' => 'required|string|max:255',
            'email_pegawai' => 'required|email|max:255|unique:pegawai,email_pegawai',
            'password_pegawai' => 'required|string|min:6|confirmed',
            'telp_pegawai' => 'required|digits_between:8,15|numeric',
            'tanggal_lahir' => 'required|date',
        ]);

        // Ambil angka terbesar dari id_pegawai yang dimulai dengan 'P'
        $lastNumber = DB::table('pegawai')
            ->select(DB::raw('MAX(CAST(SUBSTRING(id_pegawai, 2) AS UNSIGNED)) as max_id'))
            ->value('max_id') ?? 0;

        // Buat ID baru: P1, P2, dst.
        $newId = 'P' . ($lastNumber + 1);

        $pegawai = Pegawai::create([
            'id_pegawai' => $newId,
            'id_jabatan' => $validated['id_jabatan'],
            'nama_pegawai' => $validated['nama_pegawai'],
            'email_pegawai' => $validated['email_pegawai'],
            'password_pegawai' => Hash::make($validated['password_pegawai']),
            'telp_pegawai' => $validated['telp_pegawai'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
        ]);
        return redirect()->route('kelolaPegawai')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    // // Store a newly created resource in storage
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'id_pegawai' => 'required|unique:pegawai,id_pegawai',
    //         'id_jabatan' => 'required|exists:jabatan,id_jabatan',
    //         'nama_pegawai' => 'required|string|max:255',
    //         'email_pegawai' => 'required|email|max:255',
    //         'password_pegawai' => 'required|string|min:6',
    //         'telp_pegawai' => 'required|string|max:20',
    //     ]);

    //     $pegawai = Pegawai::create($validated);

    //     return response()->json($pegawai, 201);
    // }

    // Display the specified resource
    public function show($id)
    {
        $pegawai = Pegawai::with('jabatan')->findOrFail($id);
        return response()->json($pegawai);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'nama_pegawai' => 'required|string|max:255',
            'email_pegawai' => 'required|email|max:255|unique:pegawai,email_pegawai,' . $id . ',id_pegawai',
            'telp_pegawai' => 'required|digits_between:8,15|numeric',
        ]);

        $pegawai->update($validated);

        return redirect()->route('kelolaPegawai')->with('edit_modal_id', $id);
    }


    // Remove the specified resource from storage
    public function destroy($id)
    {
        DB::table('pegawai')->where('id_pegawai', $id)->delete();
        return redirect()->back()->with('success', 'Pegawai berhasil dihapus.');
    }


    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('pegawai_ids', []);

        if (count($ids) > 0) {
            DB::table('pegawai')->whereIn('id_pegawai', $ids)->delete();
            return redirect()->back()->with('success', 'Data pegawai berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Tidak ada pegawai yang dipilih.');
    }

    public function resetPassword($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $tanggalLahir = $pegawai->tanggal_lahir;

        if (!$tanggalLahir) {
            return back()->with('error', 'Tanggal lahir tidak ditemukan.');
        }

        $pegawai->password_pegawai = Hash::make($tanggalLahir);
        $pegawai->save();

        return back()->with('success', 'Password berhasil direset ke tanggal lahir.');
    }
}