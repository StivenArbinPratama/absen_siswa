<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * TAMPILKAN SEMUA DATA (INDEX)
     */
    public function index(Request $request)
    {
        $query = DB::table('absensis')
            ->join('bukus', 'absensis.judul_id', '=', 'bukus.id')
            ->join('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
            ->join('penerbits', 'bukus.penerbit_id', '=', 'penerbits.id')
            ->select(
                'absensis.*',
                'bukus.judul as nama_siswa',
                'kategoris.nama_kategori as nama_kelas',
                'penerbits.nama_penerbit as nama_jurusan'
            );

        if ($request->filled('tanggal_filter')) {
            $query->where('absensis.tanggal', $request->tanggal_filter);
        }

        $data_absensi = $query->orderBy('absensis.created_at', 'desc')->get();

        return view('absensi.index', compact('data_absensi'));
    }

    /**
     * FORM TAMBAH (CREATE)
     */
    public function create()
    {
        $list_siswa = DB::table('bukus')
            ->join('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
            ->join('penerbits', 'bukus.penerbit_id', '=', 'penerbits.id')
            ->select('bukus.id', 'bukus.judul as nama', 'kategoris.nama_kategori as kelas', 'penerbits.nama_penerbit as jurusan')
            ->get();

        return view('absensi.create', compact('list_siswa'));
    }

    /**
     * SIMPAN DATA BARU (STORE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_id'  => 'required',
            'tanggal'   => 'required|date',
            'kehadiran' => 'required'
        ]);

        DB::table('absensis')->insert([
            'judul_id'   => $request->judul_id,
            'tanggal'    => $request->tanggal,
            'kehadiran'  => $request->kehadiran,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan!');
    }

    /**
     * DETAIL DATA (SHOW)
     */
    public function show($id)
    {
        $data = DB::table('absensis')
            ->join('bukus', 'absensis.judul_id', '=', 'bukus.id')
            ->join('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
            ->join('penerbits', 'bukus.penerbit_id', '=', 'penerbits.id')
            ->select('absensis.*', 'bukus.judul as nama_siswa', 'kategoris.nama_kategori as nama_kelas', 'penerbits.nama_penerbit as nama_jurusan')
            ->where('absensis.id', $id)
            ->first();

        return view('absensi.show', compact('data'));
    }

    /**
     * FORM EDIT (EDIT)
     */
    public function edit($id)
    {
        // Ambil data absensi yang mau diedit
        $absensi = DB::table('absensis')->where('id', $id)->first();

        // Ambil list siswa untuk dropdown
        $list_siswa = DB::table('bukus')
            ->join('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
            ->join('penerbits', 'bukus.penerbit_id', '=', 'penerbits.id')
            ->select('bukus.id', 'bukus.judul as nama', 'kategoris.nama_kategori as kelas', 'penerbits.nama_penerbit as jurusan')
            ->get();

        return view('absensi.edit', compact('absensi', 'list_siswa'));
    }

    /**
     * UPDATE DATA (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_id'  => 'required',
            'tanggal'   => 'required|date',
            'kehadiran' => 'required'
        ]);

        DB::table('absensis')->where('id', $id)->update([
            'judul_id'   => $request->judul_id,
            'tanggal'    => $request->tanggal,
            'kehadiran'  => $request->kehadiran,
            'updated_at' => now(),
        ]);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil diperbarui!');
    }

    /**
     * HAPUS DATA (DESTROY)
     */
    public function destroy($id)
    {
        DB::table('absensis')->where('id', $id)->delete();
        return redirect()->route('absensi.index')->with('success', 'Data absensi telah dihapus!');
    }
}
