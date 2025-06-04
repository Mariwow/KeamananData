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
    public function loginMobile(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. Pembeli
        $pembeli = Pembeli::where('email_pembeli', $request->email)->first();
        if ($pembeli) {
            if (Hash::check($request->password, $pembeli->password_pembeli)) {
                $token = $pembeli->createToken("flutter-pembeli")->plainTextToken;

                return response()->json([
                    'success' => true,
                    'token' => $token,
                    'role' => 'pembeli',
                    'user' => $pembeli,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah untuk akun pembeli.',
                ], 401);
            }
        }

        // 2. Penitip
        $penitip = Penitip::where('email_penitip', $request->email)->first();
        if ($penitip) {
            if (Hash::check($request->password, $penitip->password_penitip)) {
                $token = $penitip->createToken("flutter-penitip")->plainTextToken;

                return response()->json([
                    'success' => true,
                    'token' => $token,
                    'role' => 'penitip',
                    'user' => $penitip,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah untuk akun penitip.',
                ], 401);
            }
        }

        // 3. Pegawai (Hunter dan Kurir saja)
        $pegawai = Pegawai::where('email_pegawai', $request->email)->first();
        if ($pegawai) {
            if (!in_array($pegawai->id_jabatan, [5, 6])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role pegawai ini tidak diizinkan login lewat aplikasi mobile.',
                ], 403);
            }

            if (Hash::check($request->password, $pegawai->password_pegawai)) {
                $role = $pegawai->id_jabatan == 5 ? 'hunter' : 'kurir';
                $token = $pegawai->createToken("flutter-{$role}")->plainTextToken;

                // Simpan token FCM setelah login
                $fcmToken = $request->input('fcm_token'); // Ambil token FCM dari request
                if ($fcmToken) {
                    // Simpan token FCM ke database
                    $pegawai->update(['fcm_pegawai' => $fcmToken]);
                }

                return response()->json([
                    'success' => true,
                    'token' => $token,
                    'role' => $role,
                    'user' => $pegawai,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah untuk akun pegawai.',
                ], 401);
            }
        }


        // Jika email tidak ditemukan di semua role
        return response()->json([
            'success' => false,
            'message' => 'Email tidak ditemukan.',
        ], 404);
    }
}