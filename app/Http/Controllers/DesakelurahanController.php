<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DesaKelurahan;
use App\Models\Kecamatan;

class DesakelurahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kecamatan = Kecamatan::all();
        $deskel = DesaKelurahan::paginate(10);
        return view('desa_kelurahan.index', compact('kecamatan', 'deskel'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('desa_kelurahan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' =>  'required|string|max:255',
            'tipe' => 'required|in:desa,kelurahan',
            'id_kecamatan' => 'required|integer|exists:kecamatan,id_kecamatan',
        ]);

        DesaKelurahan::create($request->all());

        return back()->with('success', 'Data Berhasil Di Tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deskel = DesaKelurahan::FindOrFail($id);
        $deskel->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
