<?php

namespace App\Http\Controllers;

use App\Models\penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect()->route('kategori.index')->with('buka_buku', 'kategori'); // ganti 'penerbit' / 'buku' sesuai controllernya

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_penerbit' => 'required|string|max:255',
    ]);

        penerbit::create([
            'nama_penerbit' => $request->nama_penerbit,
        ]);

        return redirect()->route('kategori.index')->with('buka_buku', 'penerbit');

    }

    /**
     * Display the specified resource.
     */
    public function show(penerbit $penerbit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(penerbit $penerbit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, penerbit $penerbit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       $penerbit = \App\Models\penerbit::find($id);

        if ($penerbit) {
            $penerbit->delete();
        }

        return redirect()->route('kategori.index')->with('buka_buku', 'penerbit');
    }

    
}
