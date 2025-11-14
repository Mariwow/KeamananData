<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Pembeli;
use Carbon\Carbon;

class AuthOtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        $pembeli = Pembeli::where('email_pembeli', $request->email)->first();

        if (!$pembeli || !Hash::check($request->password, $pembeli->password_pembeli)) {
            return response()->json(['success' => false, 'message' => 'Email atau password salah.']);
        }

        $otp = rand(100000, 999999);
        $pembeli->otp_code = $otp;
        $pembeli->otp_expires_at = Carbon::now()->addMinutes(5);
        $pembeli->save();

        try {
            Mail::raw("Kode OTP Anda adalah: $otp (berlaku 5 menit)", function ($message) use ($pembeli) {
                $message->to($pembeli->email_pembeli)
                        ->subject('Kode OTP Login');
            });
            return response()->json(['success' => true, 'message' => 'OTP berhasil dikirim.']);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim OTP: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengirim email OTP.']);
        }
    }

    public function verifyLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'otp_code' => 'required'
        ]);

        $pembeli = Pembeli::where('email_pembeli', $request->email)->first();

        if (!$pembeli || !Hash::check($request->password, $pembeli->password_pembeli)) {
            return back()->with('error', 'Email atau password salah.');
        }

        if ($pembeli->otp_code !== $request->otp_code) {
            return back()->with('error', 'Kode OTP salah.');
        }

        if (Carbon::now()->greaterThan($pembeli->otp_expires_at)) {
            return back()->with('error', 'Kode OTP sudah kadaluarsa.');
        }

        // OTP valid -> login berhasil
        session(['id_pembeli' => $pembeli->id_pembeli]);
        $pembeli->update(['otp_code' => null, 'otp_expires_at' => null]);

        return redirect('/home')->with('success', 'Login berhasil!');
    }
}