<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Models\Pembeli;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
        public function showForm()
    {
        return view('auth.lupa-password'); // file blade kamu
    }

    public function sendReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = Pembeli::where('email_pembeli', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Buat password baru
        $newPassword = Str::random(8);

        // Simpan password baru (di-hash)
        $user->password_pembeli = bcrypt($newPassword);
        $user->save();

        // Kirim email
        Mail::raw("Password baru Anda adalah: $newPassword", function ($message) use ($user) {
            $message->to($user->email_pembeli)
                    ->subject('Reset Password ReUseMart');
        });

        return redirect('/login')->with('success', 'Password baru telah dikirim ke email Anda.');
    }
}
