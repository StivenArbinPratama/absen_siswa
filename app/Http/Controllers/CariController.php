<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CariController extends Controller
{
    public function index(Request $request)
{
    // 1. Ambil list kelas untuk dropdown filter
    $list_kelas = DB::table('kategoris')->get();

    // 2. Query utama: Hanya join ke kategoris (kelas) dan penerbits (jurusan)
    $query = DB::table('bukus')
        ->leftJoin('kategoris', 'bukus.kategori_id', '=', 'kategoris.id')
        ->leftJoin('penerbits', 'bukus.penerbit_id', '=', 'penerbits.id')
        ->select(
            'bukus.*',
            'kategoris.nama_kategori as nama_kelas',
            'penerbits.nama_penerbit as nama_jurusan'
        );

    // Filter Berdasarkan Nama (kolom judul)
    if ($request->filled('nama')) {
        $query->where('bukus.judul', 'like', '%' . $request->nama . '%');
    }

    // Filter Berdasarkan Kelas
    if ($request->filled('kelas')) {
        $query->where('bukus.kategori_id', $request->kelas);
    }

    $allbuku = $query->get();

    return view('cari.index', compact('allbuku', 'list_kelas'));
}
}
