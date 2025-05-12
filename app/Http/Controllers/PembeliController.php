<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PembeliController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'id_pembeli' => 'required|unique:pembeli,id_pembeli',
            'nama_pembeli' => 'required|string|max:255',
            'email_pembeli' => 'required|email|max:255',
            'password_pembeli' => 'required|string|min:6',
            'telp_pembeli' => 'required|string|max:20',
            'poin_pembeli' => 'nullable|integer',
        ]);

        $pembeli = Pembeli::create([
            'nama_pembeli' => $request->nama_pembeli,
            'email_pembeli' => $request->email_pembeli,
            'password_pembeli' => Hash::make($request->password_pembeli),
            'telp_pembeli' => $request->telp_pembeli,
            'poin_pembeli' => $request->poin_pembeli,
        ]);

        return response()->json([
            'pembeli' => $pembeli,
            'message' => 'Pembeli registered successfully'
        ], 201);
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
