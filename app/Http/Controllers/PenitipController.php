<?php

namespace App\Http\Controllers;

use App\Models\Penitip;
use Auth;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PenitipController extends Controller
{
    public function index()
    {
        $penitip = Penitip::all();
        return response()->json($penitip);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'id_penitip' => 'required|unique:penitip,id_penitip',
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|max:255',
            'password_penitip' => 'required|string|min:6',
            'telp_penitip' => 'required|string|max:20',
            'rating_penitip' => 'nullable|numeric|min:0|max:5',
            'poin_penitip' => 'nullable|integer',
            'badge_penitip' => 'nullable|string|max:100',
        ]);
        $penitip = Penitip::create([
            'id_penitip' => $request->id_penitip,
            'nama_penitip' => $request->nama_penitip,
            'email_penitip' => $request->email_penitip,
            'password_penitip' => $request->password_penitip,
            'telp_penitip' => $request->telp_penitip,
            'rating_penitip' => $request->rating_penitip,
            'poin_penitip' => $request->poin_penitip,
            'badge_penitip' => $request->badge_penitip,
        ]);
        return response()->json([
            'message' => 'Penitip registered successfully',
            'penitip' => $penitip,
        ], 201);
    }

    // public function logoout(Request $request)
    //     $penitip = Penitip::create([
    //         'nama_penitip' => $request->nama_penitip,
    //         'email_penitip' => $request->email_penitip,
    //         'password_penitip' => Hash::make($request->password_penitip),
    //         'telp_penitip' => $request->telp_penitip,
    //         'rating_penitip' => $request->rating_penitip,
    //         'poin_penitip' => $request->poin_penitip,
    //         'badge_penitip' => $request->badge_penitip,
    //     ]);

    //     return response()->json([
    //         'penitip' => $penitip,
    //         'message' => 'Penitip registered successfully'
    //     ], 201);
    // }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email_penitip' => 'required|string|email_penitip',
            'password_penitip' => 'required|string',
        ]);

        $penitip = Penitip::where('email_penitip', $request->email_penitip)->first();

        if (!$penitip || !Hash::check($request->password_penitip, $penitip->password_penitip)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $penitip->createToken('Personal Access Token')->plainTextToken;

        return response()->json([
            'detail' => $penitip,
            'token' => $token
        ]);
    }

    public function show($id)
    {
        if(Auth::check()){
            Auth::user()->tokens()->delete();
            return response()->json(['message' => 'Logout successful']);
        }
        return request()->json(['message' => 'Not Logged in'], 401);
    }

    // public function index()
    // {
    //     $penitip = Penitip::all();
    //     return response()->json($penitip);
    // }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'id_penitip' => 'required|unique:penitip,id_penitip',
    //         'nama_penitip' => 'required|string|max:255',
    //         'email_penitip' => 'required|email|max:255',
    //         'password_penitip' => 'required|string|min:6',
    //         'telp_penitip' => 'required|string|max:20',
    //         'rating_penitip' => 'nullable|numeric|min:0|max:5',
    //         'poin_penitip' => 'nullable|integer',
    //         'badge_penitip' => 'nullable|string|max:100',
    //     ]);

    //     $penitip = Penitip::create($validated);

    //     return response()->json($penitip, 201);
    // }
    public function destroy($id)
    {
        $penitip = Penitip::findOrFail($id);
        $penitip->delete();

    // public function show($id)
    // {
    //     $penitip = Penitip::findOrFail($id);
    //     return response()->json($penitip);
    // }


    // public function update(Request $request, $id)
    // {
    //     $penitip = Penitip::findOrFail($id);

    //     $validated = $request->validate([
    //         'nama_penitip' => 'sometimes|required|string|max:255',
    //         'email_penitip' => 'sometimes|required|email|max:255',
    //         'password_penitip' => 'sometimes|required|string|min:6',
    //         'telp_penitip' => 'sometimes|required|string|max:20',
    //         'rating_penitip' => 'nullable|numeric|min:0|max:5',
    //         'poin_penitip' => 'nullable|integer',
    //         'badge_penitip' => 'nullable|string|max:100',
    //     ]);

    //     $penitip->update($validated);

    //     return response()->json($penitip);
    // }


    // public function destroy($id)
    // {
    //     $penitip = Penitip::findOrFail($id);
    //     $penitip->delete();

    //     return response()->json(['message' => 'Penitip deleted successfully']);
    // }
    }
}
