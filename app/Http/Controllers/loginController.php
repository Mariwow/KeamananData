<?php

namespace App\Http\Controllers;

use App\Models\Penitip;
use App\Models\Pembeli;
use App\Models\Organisasi;
use App\Models\Pegawai;
use App\Models\Alamat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;


class loginController extends Controller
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

            // $path = $request->file('foto_pembeli')->store('foto_pembeli', 'public');

            Alamat::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'alamat' => $validated['alamat'],
            ]);

        } else {
            $lastNumber = DB::table('organisasi')
                ->select(DB::raw('MAX(CAST(SUBSTRING(id_organisasi, 4) AS UNSIGNED)) as max_id'))
                ->value('max_id') ?? 0;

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
            'email' => 'required|email',
            'password' => 'required',
            'otp_code' => 'nullable',
        ]);

        // ===================== PEMBELI =====================
        $user = Pembeli::where('email_pembeli', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password_pembeli)) {

            //kalau dia belom argon 
            if (Hash::needsRehash($user->password_pembeli)) {
                $user->update([
                    'password_pembeli' => Hash::make($request->password_pembeli)
                ]);
            }

            // Jika pembeli pakai OTP, cek dulu
            if ($user->otp_code && $user->otp_expires_at) {
                if ($user->otp_code != $request->otp_code) {
                    ActivityLog::create([
                        'user_email' => $request->email,
                        'role' => 'pembeli',
                        'activity' => 'Login Failed (OTP Salah)',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);
                    return back()->withErrors(['otp_code' => 'Kode OTP salah'])->withInput();
                }

                if (now()->gt($user->otp_expires_at)) {
                    ActivityLog::create([
                        'user_email' => $request->email,
                        'role' => 'pembeli',
                        'activity' => 'Login Failed (OTP Kedaluwarsa)',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);
                    return back()->withErrors(['otp_code' => 'Kode OTP sudah kedaluwarsa'])->withInput();
                }

                // Reset OTP setelah berhasil
                $user->update(['otp_code' => null, 'otp_expires_at' => null]);
            }

            // Simpan session
            session([
                'id_pembeli' => $user->id_pembeli,
                'nama_pembeli' => $user->nama_pembeli,
                'email_pembeli' => $user->email_pembeli,
                'telp_pembeli' => $user->telp_pembeli,
                'poin_pembeli' => $user->poin_pembeli,
                'id_jabatan' => $user->id_jabatan,
            ]);

            // Log berhasil
            ActivityLog::create([
                'user_email' => $request->email,
                'role' => 'pembeli',
                'activity' => 'Login Success',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('home');
        }

        // ===================== ORGANISASI =====================
        $user = Organisasi::where('email_organisasi', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password_organisasi)) {
            session([
                'id_organisasi' => $user->id_organisasi,
                'nama_organisasi' => $user->nama_organisasi,
                'email_organisasi' => $user->email_organisasi,
                'id_jabatan' => $user->id_jabatan,
            ]);

            ActivityLog::create([
                'user_email' => $request->email,
                'role' => 'organisasi',
                'activity' => 'Login Success',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('/home');
        }

        // ===================== PENITIP =====================
        $user = Penitip::where('email_penitip', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password_penitip)) {
            session([
                'id_penitip' => $user->id_penitip,
                'nama_penitip' => $user->nama_penitip,
                'email_penitip' => $user->email_penitip,
                'id_jabatan' => $user->id_jabatan,
            ]);

            ActivityLog::create([
                'user_email' => $request->email,
                'role' => 'penitip',
                'activity' => 'Login Success',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('/home');
        }

        // ===================== PEGAWAI =====================
        $user = Pegawai::where('email_pegawai', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password_pegawai)) {

            //megubah ke argon kalau belum 
            if (Hash::needsRehash($user->password_pegawai)) {
                $user->update([
                    'password_pegawai' => Hash::make($request->password)
                ]);
            }

            session([
                'id_pegawai' => $user->id_pegawai,
                'nama_pegawai' => $user->nama_pegawai,
                'email_pegawai' => $user->email_pegawai,
                'id_jabatan' => $user->id_jabatan,
            ]);

            ActivityLog::create([
                'user_email' => $request->email,
                'role' => 'pegawai',
                'activity' => 'Login Success',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('/home');
        }

        // ===================== LOGIN GAGAL =====================
        ActivityLog::create([
            'user_email' => $request->email,
            'activity' => 'Login Failed (Email/Password Salah)',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->withErrors(['email' => 'Email atau password salah'])->withInput();
    }
    
    public function alamat()
    {
        $id_pembeli = session('id_pembeli'); 

        $alamatList = Alamat::where('id_pembeli', $id_pembeli)->get();

        return view('alamat', compact('alamatList'));
    }
}
