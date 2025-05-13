<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')->get();
        return response()->json($pegawai);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|unique:pegawai,id_pegawai',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan', // Menyesuaikan dengan relasi jabatan
            'nama_pegawai' => 'required|string|max:255',
            'email_pegawai' => 'required|email|max:255',
            'password_pegawai' => 'required|string|min:6',
            'telp_pegawai' => 'required|string|max:20',
        ]);

        $pegawai = Pegawai::create([
            'id_pegawai' => $request->id_pegawai,
            'id_jabatan' => $request->id_jabatan,
            'nama_pegawai' => $request->nama_pegawai,
            'email_pegawai' => $request->email_pegawai,
            'password_pegawai' => Hash::make($request->password_pegawai),
            'telp_pegawai' => $request->telp_pegawai,
        ]);

        return response()->json([
            'pegawai' => $pegawai,
            'message' => 'Pegawai registered successfully'
        ], 201);
    }

    public function login(Request $request)
{
    $validated = $request->validate([
        'email_pegawai' => 'required|email',
        'password_pegawai' => 'required',
    ]);

    $pegawai = Pegawai::where('email_pegawai', $request->email_pegawai)->first();

    if (!$pegawai || !Hash::check($request->password_pegawai, $pegawai->password_pegawai)) {
        return back()->withErrors(['email_pegawai' => 'Email atau password salah'])->withInput();
    }

    $token = $pegawai->createToken('auth_token')->plainTextToken;
    // Simpan data pegawai ke session
    session([
        'id_pegawai' => $pegawai->id_pegawai,
        'id_jabatan' => $pegawai->id_jabatan,
        'nama_pegawai' => $pegawai->nama_pegawai,
        'email_pegawai' => $pegawai->email_pegawai,
        'telp_pegawai' => $pegawai->telp_pegawai,
    ]);

    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => [
            'id_pegawai' => $pegawai->id_pegawai,
            'id_jabatan' => $pegawai->id_jabatan,
            'nama_pegawai' => $pegawai->nama_pegawai,
            'email_pegawai' => $pegawai->email_pegawai,
            'telp_pegawai' => $pegawai->telp_pegawai,
        ]
    ]);

    // Cek jabatan dan arahkan ke halaman yang sesuai
    if ($pegawai->id_jabatan === '3') {
        return redirect('/home');
    } elseif ($pegawai->id_jabatan === '2') {
        return redirect('/home');
    } else {
        return redirect('/home'); // Default redirect jika jabatan lainnya
    }
}

    // // Store a newly created resource in storage
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'id_pegawai' => 'required|unique:pegawai,id_pegawai',
    //         'id_jabatan' => 'required|exists:jabatan,id_jabatan',
    //         'nama_pegawai' => 'required|string|max:255',
    //         'email_pegawai' => 'required|email|max:255',
    //         'password_pegawai' => 'required|string|min:6',
    //         'telp_pegawai' => 'required|string|max:20',
    //     ]);

    //     $pegawai = Pegawai::create($validated);

    //     return response()->json($pegawai, 201);
    // }

    // Display the specified resource
    public function show($id)
    {
        $pegawai = Pegawai::with('jabatan')->findOrFail($id);
        return response()->json($pegawai);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'id_jabatan' => 'sometimes|required|exists:jabatan,id_jabatan',
            'nama_pegawai' => 'sometimes|required|string|max:255',
            'email_pegawai' => 'sometimes|required|email|max:255',
            'password_pegawai' => 'sometimes|required|string|min:6',
            'telp_pegawai' => 'sometimes|required|string|max:20',
        ]);

        $pegawai->update($validated);

        return response()->json($pegawai);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return response()->json(['message' => 'Pegawai deleted successfully']);
    }
}
