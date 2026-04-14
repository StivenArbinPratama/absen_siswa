<?php

namespace App\Http\Controllers;

use App\Models\buku;
use App\Models\History;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Menampilkan Form Update Status
     */
    public function create(Request $request)
    {
        // Mengambil ID buku dari URL
        $buku_id = $request->query('buku_id');

        // Cari data buku beserta kategorinya
        $buku = buku::with('kategori')->findOrFail($buku_id);

        // Ambil semua daftar kelas untuk dropdown
        $all_kelas = \App\Models\kategori::all();

        return view('history.create', compact('buku', 'all_kelas'));
    }

    /**
     * Menyimpan data riwayat ke tabel histories
     */
    public function store(Request $request)
{
    // 1. Simpan data ke tabel histories
    \App\Models\History::create([
        'judul'        => $request->judul,
        'tgl_proses'   => $request->tgl_proses,
        'kelas_asal'   => $request->kelas_asal,
        'kelas_tujuan' => $request->kelas_tujuan,
        'keterangan'   => $request->keterangan,
    ]);

    // 2. MEKANISME UPDATE OTOMATIS KE TABEL UTAMA (bukus)
    // Cari siswa berdasarkan judul (nama)
    $siswa = \App\Models\buku::where('judul', $request->judul)->first();

    if ($siswa) {
        // Cari ID Kategori (Kelas) yang namanya sama dengan input 'kelas_tujuan'
        $kategoriBaru = \App\Models\kategori::where('nama_kategori', $request->kelas_tujuan)->first();

        if ($kategoriBaru) {
            // Update kategori_id di tabel bukus supaya Status di Tabel Utama berubah
            $siswa->update([
                'kategori_id' => $kategoriBaru->id
            ]);
        }
    }

    return redirect()->route('buku.show', $siswa->id)->with('success', 'Status Berhasil Diperbarui!');
}
}