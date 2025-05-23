<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\DetailPenitipan;
use Illuminate\Support\Str;
use App\Models\Image;

class BarangController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'images'])->get();
        // $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'images'])
        // ->where('status_barang', 'Tersedia')
        // ->get();
        return view('home', compact('barang', 'kategori'));

    }
    
    public function filterByKategori($id_kategori)
    {
        $barang = Barang::with('images')
            ->where('id_kategori', $id_kategori)
            ->get();
        // $barang = Barang::with('images')
        //     ->where('id_kategori', $id_kategori)
        //     ->where('status_barang', 'Tersedia')
        //     ->get();

        return response()->json($barang);
    }

    public function image()
    {
        return $this->hasOne(Image::class, 'barang_id');
    }

    public function umum(Request $request)
    {
        $query = $request->input('q'); // keyword dari input search

        $barang = Barang::with('images');
        // $barang = Barang::with('images')
        // ->where('status_barang', 'Tersedia');

        if ($query) {
            $barang->where('nama_barang', 'like', '%' . $query . '%');
        }

        $barang = $barang->get();
        $kategori = Kategori::all();

        return view('umum', compact('barang', 'kategori'));
    }

    public function home(Request $request)
    {
        $query = $request->input('q'); // keyword dari input search

        $barang = Barang::with('images');

        if ($query) {
            $barang->where('nama_barang', 'like', '%' . $query . '%');
        }

        $barang = $barang->get();
        $kategori = Kategori::all();

        return view('home', compact('barang', 'kategori'));
    }

    public function index2()
    {
        $kategori = Kategori::all();
        $barang = Barang::with('images')->get(); // Pastikan relasi image ada

        return view('umum', compact('kategori', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|string|unique:barang,id_barang',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_penitip' => 'required|exists:penitip,id_penitip',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_barang' => 'required|string|max:255',
            'berat_barang' => 'required|numeric',
            'deskripsi_barang' => 'nullable|string',
            'harga_barang' => 'required|numeric',
            'garansi' => 'nullable|date',
            'tanggal_masuk' => 'required|date',
            'tanggal_akhir' => 'required|date',
            'status_barang' => 'required|string',
            'foto_barang.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if (!$request->hasFile('foto_barang') || count($request->file('foto_barang')) < 2) {
            return back()->with('error', 'Minimal 2 foto harus diunggah');
        }

        // Simpan barang ke database
        $barang = Barang::create([
            'id_barang' => $request->id_barang,
            'id_pegawai' => $request->id_pegawai,
            'id_penitip' => $request->id_penitip,
            'id_kategori' => $request->id_kategori,
            'nama_barang' => $request->nama_barang,
            'berat_barang' => $request->berat_barang,
            'deskripsi_barang' => $request->deskripsi_barang,
            'harga_barang' => $request->harga_barang,
            'tanggal_garansi' => $request->garansi,
            'status_barang' => $request->status_barang,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_akhir' => $request->tanggal_akhir,
            'batas_ambil' => $request->tanggal_akhir,
        ]);

        // Simpan gambar ke folder dan database
        foreach ($request->file('foto_barang') as $foto) {
            $filename = Str::random(10) . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('gambarBarang'), $filename);

            Image::create([
                'barang_id' => $barang->id_barang,
                'directory' => $filename
            ]);
        }

        // Simpan ke tabel detail_penitipan
        DetailPenitipan::create([
            'nota_penitipan' => now()->format('Y.m.') . $barang->id_barang, // format nota: tahun.bulan.id
            'id_transaksi_penitipan' => null, // nanti bisa diisi saat proses penitipan lengkap
            'id_barang' => $barang->id_barang
        ]);

        return redirect()->route('penitipanBarang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('tambahBarang', compact('kategori'));
    }

    // Display the specified resource
    public function show($id)
    {
        $barang = Barang::with(['images', 'penitip'])->findOrFail($id);

        // Ambil barang lain dari kategori yang sama, kecuali barang ini sendiri
        $barangLain = Barang::with('images')
            ->where('id_kategori', $barang->id_kategori)
            ->where('id_barang', '!=', $barang->id_barang)
            ->take(5)
            ->get();

        $statusGaransi = null;
        $tanggalFormat = null;

        if ($barang->id_kategori == 1 && $barang->garansi) {
            $garansiDate = Carbon::parse($barang->garansi);
            $hariIni = Carbon::today();

            $statusGaransi = $garansiDate->lt($hariIni) ? 'habis' : 'aktif';
            $tanggalFormat = $garansiDate->translatedFormat('d F Y');
        }

        return view('detailBarang', compact('barang', 'barangLain', 'statusGaransi', 'tanggalFormat'));
    }

    public function showDiskusi($id)
    {
        $barang = Barang::with(['diskusiProduk.pembeli'])->findOrFail($id);
        return view('detailBarang', compact('barang'));
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
            'id_kategori' => 'sometimes|required|exists:kategori,id_kategori',
            'nama_barang' => 'sometimes|required|string|max:255',
            'berat_barang' => 'sometimes|required|numeric',
            'deskripsi_barang' => 'nullable|string',
            'harga_barang' => 'sometimes|required|numeric',
            'garansi' => 'nullable|date',
        ]);

        $barang->update($validated);

        return response()->json($barang);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return response()->json(['message' => 'Barang deleted successfully']);
    }

    public function diskusiShow($id)
    {
        $barang = Barang::with(['diskusiProduk.pembeli', 'diskusiProduk.pegawai'])->findOrFail($id);
        return view('detailBarang', compact('barang'));
    }

    public function viewPenitipanBarang(Request $request)
    {
        $search = $request->input('search');

        $barang = Barang::with(['penitip', 'kategori', 'pegawai', 'images', 'transaksiPenitipan.pegawai'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%$search%")
                    ->orWhere('berat_barang', 'like', "%$search%")
                    ->orWhere('harga_barang', 'like', "%$search%")
                    ->orWhere('status_barang', 'like', "%$search%")
                    ->orWhere('tanggal_masuk', 'like', "%$search%")
                    ->orWhere('tanggal_akhir', 'like', "%$search%")
                    ->orWhereHas('penitip', function ($q2) use ($search) {
                        $q2->where('nama_penitip', 'like', "%$search%");
                    })
                    ->orWhereHas('kategori', function ($q2) use ($search) {
                        $q2->where('kategori', 'like', "%$search%");
                    })
                    ->orWhereHas('pegawai', function ($q2) use ($search) {
                        $q2->where('nama_pegawai', 'like', "%$search%");
                    })
                    ->orWhereHas('transaksiPenitipan.pegawai', function ($q2) use ($search) {
                        $q2->where('nama_pegawai', 'like', "%$search%");
                    });
                });
            })
            ->get();

        return view('penitipanBarang', compact('barang'));
    }
    public function indexCart()
    {
        $cart = session()->get('cart', []);
        return view('keranjang', compact('cart'));
    }

    public function addCart(Request $request)
{
    $id_barang = $request->input('id_barang');

    // HARUS include 'images' dan 'penitip'
    $barang = Barang::with(['penitip', 'images'])->findOrFail($id_barang);

    $cart = session()->get('cart', []);

    $cart[$id_barang] = [
        'foto_barang' => optional($barang->images->first())->directory ?? 'default.png',
        'nama_barang' => $barang->nama_barang,
        'harga_barang' => $barang->harga_barang,
        'nama_penitip' => $barang->penitip->nama_penitip,
    ];

    session()->put('cart', $cart);

    return redirect()->route('barang.indexCart')->with('success', 'Barang berhasil ditambahkan ke keranjang');
}

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Barang dihapus dari keranjang');
    }
}
