<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use App\Models\Organisasi;
use App\Models\Alamat;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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
                'id_jabatan' => 8,
            ]);

            Alamat::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'alamat' => $validated['alamat'],
            ]);

        } else {
            $lastNumber = DB::table('organisasi')
                ->select(DB::raw('MAX(CAST(SUBSTRING(id_organisasi, 4) AS UNSIGNED)) as max_id'))
                ->value('max_id') ?? 0;

            // Buat ID baru
            $newId = 'ORG' . $lastNumber + 1;


            Organisasi::create([
                'id_organisasi' => $newId,
                'nama_organisasi' => $validated['nama_pembeli'],
                'email_organisasi' => $validated['email_pembeli'],
                'password_organisasi' => Hash::make($validated['password_pembeli']),
                'telp_organisasi' => $validated['telp_pembeli'],
                'alamat_organisasi' => $validated['alamat'],
                'id_jabatan' => 9,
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
