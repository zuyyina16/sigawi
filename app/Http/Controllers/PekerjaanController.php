<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PekerjaanMaster;

class PekerjaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pekerjaan = PekerjaanMaster::paginate(5);
        return view('pekerjaan.index', compact('pekerjaan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pekerjaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
        ]);

        PekerjaanMaster::create($request->all());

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
        $pekerjaan = PekerjaanMaster::FindOrFail($id);
        return view('pekerjaan.create', compact('pekerjaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pekerjaan = PekerjaanMaster::FindOrFail($id);
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
        ]);
        $pekerjaan->update($request->all());
        return back()->with('success', 'Data Berhasil Di Update');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pekerjaan = PekerjaanMaster::FindOrFail($id);
        $pekerjaan->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
