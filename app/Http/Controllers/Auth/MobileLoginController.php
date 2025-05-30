<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Penitip;
use App\Models\Pembeli;
use App\Models\Pegawai;

class MobileLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. Pembeli
        $pembeli = Pembeli::where('email_pembeli', $request->email)->first();
        if ($pembeli && Hash::check($request->password, $pembeli->password_pembeli)) {
            $token = $pembeli->createToken("flutter-pembeli")->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'role' => 'pembeli',
                'user' => $pembeli,
            ]);
        }

        // 2. Penitip
        $penitip = Penitip::where('email_penitip', $request->email)->first();
        if ($penitip && Hash::check($request->password, $penitip->password_penitip)) {
            $token = $penitip->createToken("flutter-penitip")->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'role' => 'penitip',
                'user' => $penitip,
            ]);
        }

        // 3. Pegawai: hanya Hunter (5) dan Kurir (6)
        $pegawai = Pegawai::where('email_pegawai', $request->email)
                          ->whereIn('id_jabatan', [5, 6])
                          ->first();

        if ($pegawai && Hash::check($request->password, $pegawai->password_pegawai)) {
            $role = $pegawai->id_jabatan == 5 ? 'hunter' : 'kurir';
            $token = $pegawai->createToken("flutter-{$role}")->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'role' => $role,
                'user' => $pegawai,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah',
        ], 401);
    }
}