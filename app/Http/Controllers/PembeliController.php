<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use App\Models\Alamat;
use Illuminate\Http\Request;
use App\Models\Organisasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PembeliController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'jenis_akun' => 'required|in:pembeli,organisasi',
            'nama_pembeli' => 'required|string|max:255',
            'email_pembeli' => 'required|email|max:255|unique:pembeli,email_pembeli',
            'password_pembeli' => 'required|string|min:6|confirmed',
            'telp_pembeli' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        if ($validated['jenis_akun'] === 'pembeli') {
            $pembeli = Pembeli::create([
                'nama_pembeli' => $validated['nama_pembeli'],
                'email_pembeli' => $validated['email_pembeli'],
                'password_pembeli' => Hash::make($validated['password_pembeli']),
                'telp_pembeli' => $validated['telp_pembeli'],
                'poin_pembeli' => 0,
            ]);

            Alamat::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'alamat' => $validated['alamat'],
            ]);

        } else {
            // Ganti dengan tabel dan field organisasi sesuai skemamu
            $last = Organisasi::select('id_organisasi')
                  ->select('id_organisasi')
                  ->orderByDesc('id_organisasi')
                  ->first();

        $lastNumber = $last ? intval(substr($last->id_organisasi, 3)) : 0;
        $newId = 'ORG' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        Organisasi::create([
            'id_organisasi' => $newId,
            'nama_organisasi' => $validated['nama_pembeli'],
            'email_organisasi' => $validated['email_pembeli'],
            'password_organisasi' => Hash::make($validated['password_pembeli']),
            'telp_organisasi' => $validated['telp_pembeli'],
            'alamat_organisasi' => $validated['alamat'],
        ]);
        }

        return redirect()->back()->with('success', 'Registrasi berhasil! Silakan login.');
    }

     public function login(Request $request)
    {
        $validated = $request->validate([
            'email_pembeli' => 'required|email',
            'password_pembeli' => 'required',
        ]);

        $pembeli = Pembeli::where('email_pembeli', $request->email_pembeli)->first();

        if (!$pembeli || !Hash::check($request->password_pembeli, $pembeli->password_pembeli)) {
            return back()->withErrors(['email_pembeli' => 'Email atau password salah'])->withInput();
        }

        // Simpan data pembeli ke session
        session([
            'nama_pembeli' => $pembeli->nama_pembeli,
            'email_pembeli' => $pembeli->email_pembeli,
            'password_pembeli' => $pembeli->password_pembeli,
            'telp_pembeli' => $pembeli->telp_pembeli,
            'poin_pembeli' => $pembeli->poin_pembeli,
        ]);

        // Redirect ke halaman home
        return redirect('/home');
    }

    // Display the specified resource
    public function show($id)
    {
        $pembeli = Pembeli::findOrFail($id);
        return response()->json($pembeli);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $pembeli = Pembeli::findOrFail($id);

        $validated = $request->validate([
            'nama_pembeli' => 'sometimes|required|string|max:255',
            'email_pembeli' => 'sometimes|required|email|max:255',
            'password_pembeli' => 'sometimes|required|string|min:6',
            'telp_pembeli' => 'sometimes|required|string|max:20',
            'poin_pembeli' => 'nullable|integer',
        ]);

        $pembeli->update($validated);

        return response()->json($pembeli);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $pembeli = Pembeli::findOrFail($id);
        $pembeli->delete();

        return response()->json(['message' => 'Pembeli deleted successfully']);
    }
}
