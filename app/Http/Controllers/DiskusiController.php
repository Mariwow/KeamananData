<?php

namespace App\Http\Controllers;

use App\Models\Diskusi;
use Illuminate\Http\Request;

class DiskusiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $diskusi = Diskusi::with(['barang', 'penitip', 'pembeli', 'pegawai'])->get();
        return response()->json($diskusi);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
            // Validasi input


        $data = [
            'id_barang' => $request->id_barang,
            'chat_diskusi' => $request->pesan_diskusi_produk,
        ];

        // Cek siapa yang sedang login (pembeli atau pegawai)
        if (session()->has('id_pembeli')) {
            $data['id_pembeli'] = session('id_pembeli');
        } elseif (session()->has('id_pegawai') && in_array(session('id_jabatan'), [2, 3])) {
            $data['id_pegawai'] = session('id_pegawai');
        } else {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk berdiskusi.');
        }

        // Simpan ke database
        Diskusi::create($data);

        return redirect()->back()->with('success', 'Diskusi berhasil dikirim.');
    }

    // Display the specified resource
    public function show($id)
    {
        $diskusi = Diskusi::with(['barang', 'penitip', 'pembeli', 'pegawai'])->findOrFail($id);
        return response()->json($diskusi);
    }
}
