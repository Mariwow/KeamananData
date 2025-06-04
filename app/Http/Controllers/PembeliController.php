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
    
   public function showProfil()
    {
       $pembeli = Pembeli::find(session('id_pembeli'));

        return view('profile', compact('pembeli'));
    }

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

    public function saveFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user(); // Authenticated Pembeli
        $user->fcm_pembeli = $request->fcm_token;
        $user->save();

        return response()->json(['message' => 'FCM token saved']);
    }
}
