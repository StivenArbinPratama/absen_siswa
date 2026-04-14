<?php

namespace App\Http\Controllers;

use App\Models\kritik;
use Illuminate\Http\Request;

class KritikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $allKritik = \App\Models\kritik::all();

    // 2. Baru kemudian kirim ke view
    return view("kritik.index", compact("allKritik"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("kritik.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'pengirim' => 'required',
        'isi_kritik' => 'required',
    ]);

    // 2. SIMPAN KE DATABASE (Baris ini yang paling penting!)
    \App\Models\kritik::create([
        'pengirim' => $request->pengirim,
        'isi_kritik' => $request->isi_kritik,
    ]);

    // 3. Kembalikan ke halaman index
    return redirect()->route('kritik.index')->with('success', 'Kritik berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(kritik $kritik)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(kritik $kritik)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, kritik $kritik)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(kritik $kritik)
    {
        //
    }
}
