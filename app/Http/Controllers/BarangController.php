<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\DetailPenitipan;
use App\Models\Transaksi_penitipan;
use Illuminate\Support\Str;
use App\Models\Image;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        // $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'images'])->get();
        $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'images'])
        ->where('status_barang', 'Tersedia')
        ->get();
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
        $validated = $request->validate([
            'id_pegawai' => 'required|array',
            'id_pegawai.*' => 'exists:pegawai,id_pegawai',
            'id_penitip' => 'required|array',
            'id_penitip.*' => 'exists:penitip,id_penitip',
            'id_kategori' => 'required|array',
            'id_kategori.*' => 'exists:kategori,id_kategori',
            'nama_barang' => 'required|array',
            'nama_barang.*' => 'string',
            'berat_barang' => 'required|array',
            'berat_barang.*' => 'numeric',
            'harga_barang' => 'required|array',
            'harga_barang.*' => 'numeric',
            'garansi' => 'nullable|array',
            'garansi.*' => 'nullable|date',
            'deskripsi_barang' => 'nullable|array',
            'deskripsi_barang.*' => 'nullable|string',
            'id_qc' => 'required|exists:pegawai,id_pegawai',
        ]);

        // Buat transaksi penitipan baru
        // Ambil penitip pertama (karena hanya satu transaksi penitipan untuk banyak barang)
        $transaksi = Transaksi_penitipan::create([
            'id_penitip' => $request->id_penitip[0], // ✅ ambil yang pertama dari array
            'id_pegawai' => $request->id_qc
        ]);

        // Dapatkan nomor urut nota terakhir
        $lastNota = DetailPenitipan::orderByDesc('nota_penitipan')->first();
        $lastNumber = 100; // default jika tidak ada
        if ($lastNota) {
            preg_match('/\d+$/', $lastNota->nota_penitipan, $matches);
            $lastNumber = intval($matches[0]);
        }
        $newNota = now()->format('y.m.') . ($lastNumber + 1);

        $jumlahBarang = count($request->nama_barang);
        for ($i = 0; $i < $jumlahBarang; $i++) {
            // Buat ID barang baru

            $fileKey = "foto_barang_{$i}";
            $files = $request->file($fileKey);

            if (!is_array($files) || count($files) < 2 || count($files) > 5) {
                return back()->withErrors(["foto_barang_{$i}" => "Barang ke-" . ($i + 1) . " harus memiliki 2–5 foto."])->withInput();
            }

            $lastBarang = Barang::orderByRaw("CAST(id_barang AS UNSIGNED) DESC")->first();
            $newId = $lastBarang ? intval($lastBarang->id_barang) + 1 : 1;

            $barang = Barang::create([
                'id_barang' => $newId,
                'id_pegawai' => $request->id_pegawai[$i],
                'id_penitip' => $request->id_penitip[$i],
                'id_kategori' => $request->id_kategori[$i],
                'nama_barang' => $request->nama_barang[$i],
                'berat_barang' => $request->berat_barang[$i],
                'harga_barang' => $request->harga_barang[$i],
                'deskripsi_barang' => $request->deskripsi_barang[$i] ?? null,
                'garansi' => $request->garansi[$i] ?? null,
                'status_barang' => 'Tersedia',
                'status_perpanjangan' => 'tidak',
                'tanggal_masuk' => \Carbon\Carbon::now('Asia/Jakarta'),
                'tanggal_akhir' => now()->addDays(30)->toDateString(),
                'batas_ambil' => now()->addDays(37)->toDateString(),
                'tanggal_ambil' => null,
            ]);

            // Tambah ke detail penitipan
            DetailPenitipan::create([
                'nota_penitipan' => $newNota,
                'id_transaksi_penitipan' => $transaksi->id_transaksi_penitipan,
                'id_barang' => $barang->id_barang
            ]);

            // Simpan gambar jika ada
            if ($request->hasFile("foto_barang_{$i}")) {
                 foreach ($files as $foto) {
                    $path = $foto->store('public/gambarBarang');

            // 2. Simpan hanya nama file ke database
                Image::create([
                    'barang_id' => $barang->id_barang,
                    'directory' => basename($path) // basename() untuk mengambil nama filenya saja
                ]);
                }
            }
        }

        return redirect()->route('penitipanBarang')->with('success', 'Barang berhasil disimpan!');
    }

    public function create()
    {
        $kategori = Kategori::all();
        $hunter = \App\Models\Pegawai::where('id_jabatan', 5)->get(); // Hanya Hunter
        $penitip = \App\Models\Penitip::all();
        $qcList = \App\Models\Pegawai::where('id_jabatan', 7)->get();

        return view('tambahBarang', compact('kategori', 'hunter', 'penitip', 'qcList'));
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
        $barang = Barang::with('images')->findOrFail($id);

        $jumlahAwal = $barang->images->count();
        $jumlahHapus = $request->has('hapus_gambar') ? count($request->hapus_gambar) : 0;
        $jumlahBaru = $request->hasFile('foto_barang') ? count($request->file('foto_barang')) : 0;

        $sisa = $jumlahAwal - $jumlahHapus + $jumlahBaru;

        if ($sisa < 2) {
            return back()->withErrors(['foto_barang' => 'Minimal harus ada 2 foto setelah perubahan.'])->withInput();
        }

        if ($sisa > 5) {
            return back()->withErrors(['foto_barang' => 'Maksimal hanya 5 foto diperbolehkan.'])->withInput();
        }

        if ($request->has('hapus_gambar')) {
            foreach ($request->hapus_gambar as $imageId) {
                $image = Image::find($imageId);
                if ($image) {
                    $path = public_path('gambarBarang/' . $image->directory);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                    $image->delete();
                }
            }
        }

        $validated = $request->validate([
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
            'id_kategori' => 'sometimes|required|exists:kategori,id_kategori',
            'nama_barang' => 'sometimes|required|string|max:255',
            'berat_barang' => 'sometimes|required|numeric',
            'deskripsi_barang' => 'nullable|string',
            'harga_barang' => 'sometimes|required|numeric',
            'garansi' => 'nullable|date',
            'status_barang' => 'nullable|string',
        ]);

        if ($request->status_barang === 'Diambil Kembali' && $barang->status_barang !== 'Diambil Kembali') {
            $validated['tanggal_ambil'] = now(); // atau now('Asia/Jakarta')
        }

        if ($request->hasFile("foto_barang")) {
            foreach ($request->file("foto_barang") as $foto) {
                $path = $foto->store('public/gambarBarang');

                // 2. Simpan hanya nama file ke database
                Image::create([
                    'barang_id' => $barang->id_barang,
                    'directory' => basename($path) // basename() untuk mengambil nama filenya saja
                ]);
            }
        }

        $barang->update($validated);

        return redirect()->route('penitipanBarang')->with('success', 'Barang berhasil diperbarui.');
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

    // public function viewPenitipanBarang()
    // {
    //     $today = Carbon::today();

    //     $barang = Barang::with(['penitip', 'kategori', 'images', 'pegawai', 'transaksiPenitipan.pegawai', 'detailPenitipan'])
    //         ->whereDate('tanggal_akhir', '<', $today)
    //         ->get();

    //     return view('penitipanBarang', compact('barang'));
    // }

    public function viewPenitipanBarang(Request $request)
    {
        $search = $request->input('search');

        $barang = Barang::with(['penitip', 'kategori', 'pegawai', 'images', 'transaksiPenitipan.pegawai', 'detailPenitipan'])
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

    public function edit($id)
    {
        $barang = Barang::with('images')->findOrFail($id);
        $kategori = Kategori::all();
        $hunter = \App\Models\Pegawai::where('id_jabatan', 5)->get();
        $penitip = \App\Models\Penitip::all();
        return view('editBarang', compact('barang', 'kategori', 'hunter', 'penitip'));
    }

    public function cetakNota($nota)
    {
        $detailPenitipan = DetailPenitipan::with([
            'barang.kategori',
            'barang.penitip',
            'barang.pegawai',
            'barang.transaksiPenitipan.pegawai'
        ])->where('nota_penitipan', $nota)->get();

        if ($detailPenitipan->isEmpty()) {
            return back()->with('error', 'Nota tidak ditemukan.');
        }

        $barangList = $detailPenitipan->pluck('barang');
        $transaksi = $detailPenitipan->first()->transaksiPenitipan;
        $penitip = $barangList->first()->penitip;

        $pdf = Pdf::loadView('pdfPenitipan', compact('nota', 'barangList', 'penitip', 'transaksi'))->setPaper('a5', 'portrait');

        return $pdf->download("Nota-Penitipan-$nota.pdf");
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

    public function updateRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Update rating barang
        $barang = Barang::findOrFail($id);
        $barang->rating_barang = $request->rating;
        $barang->save();

        // Hitung ulang rata-rata rating_barang milik penitip
        $idPenitip = $barang->id_penitip;

        $avgRating = Barang::where('id_penitip', $idPenitip)
            ->whereNotNull('rating_barang')
            ->avg('rating_barang');

        // Update rating_penitip jika ada rating valid
        if (!is_null($avgRating)) {
            $penitip = \App\Models\Penitip::find($idPenitip);
            $penitip->rating_penitip = round($avgRating, 2); // dibulatkan ke 2 desimal
            $penitip->save();
        }

        return redirect()->route('pesanan')->with('success', 'Rating berhasil disimpan.');
    }

    public function massRemove(Request $request)
    {
        $ids = explode(',', $request->input('delete_ids'));
        $cart = session()->get('cart', []);

        foreach ($ids as $id) {
            if (isset($cart[$id])) {
                unset($cart[$id]);
            }
        }
        session()->put('cart', $cart);
        return redirect()->route('barang.indexCart')->with('success', 'Barang berhasil dihapus dari keranjang');
    }

    public function showPenjualan($id)
    {
        $penjualan = Penitip::with('barang')->findOrFail($id);
        return view('penjualan', compact('penjualan'));
    }

}


