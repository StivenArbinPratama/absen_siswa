<?php

namespace App\Http\Controllers;

use App\Models\buku;
use App\Models\kategori;
use App\Models\peminjam;
use App\Models\penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan data absensi dengan fitur Filter
     */
    public function index(Request $request)
    {
        // 1. Mulai Query dengan Eager Loading agar hemat database (Anti Error)
        $query = buku::with(['penerbit', 'kategori']);


        // 3. Eksekusi query
        $allbuku = $query->get();

        // 4. Ambil data untuk dropdown filter

        // Kirim semua ke view index
        return view("buku.index", compact("allbuku",));
    }

    public function create()
    {
        $penerbit = penerbit::all();
        $kategori = kategori::all();
        return view("buku.create", compact("penerbit","kategori",));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            "judul"         => "required",
            "pengarang"     => "required",
            "tahun_terbit"  => "required",
            "kategori_id"   => "required",
            "penerbit_id"   => "required",
        ]);

        buku::create($validateData);

        return redirect()->route("buku.index")->with('success', 'Data berhasil ditambah!');
    }

    public function show(buku $buku)
    {
        return view("buku.show", compact("buku"));
    }

    public function edit(buku $buku)
    {
        $penerbit = penerbit::all();
        $kategori = kategori::all();
        return view('buku.edit', compact('buku','penerbit','kategori'));
    }

    public function update(Request $request, buku $buku)
    {
        $validateData = $request->validate([
            "judul"         => "required|max:100",
            "pengarang"     => "required|max:100",
            "tahun_terbit"  => "required|numeric",
            "kategori_id"   => "required",
            "penerbit_id"   => "required",
        ]);

        $buku->update($validateData);

        return redirect()->route("buku.index")->with('success', 'Data berhasil diupdate!');
    }

    public function destroy(buku $buku)
    {
        $buku->delete();
        return redirect()->route("buku.index")->with('success', 'Data berhasil dihapus!');
    }
}