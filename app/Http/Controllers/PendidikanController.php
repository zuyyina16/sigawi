<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendidikanMaster;

class PendidikanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PendidikanMaster::query();
    
    if ($request->has('search') && !empty($request->search)) {
        $query->where('nama_pendidikan', 'like', "%{$request->search}%");
    }
        
        $pendidikan = PendidikanMaster::paginate(5);
        return view('pendidikan.index', compact('pendidikan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pendidikan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

      $validasi = $request->validate([
            'nama_pendidikan' => 'required|string|max:255',
        ]);
        $pendidikan_tambah = PendidikanMaster::create($validasi);

        if (!$pendidikan_tambah) {
            return back()->with('error', 'Ada Kesalahan Dalam Menginput');
        } else {
            return back()->with('success', 'Data Berhasil Ditambahkan');
        }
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
        $pendidikan = PendidikanMaster::FindOrFail($id);
        return view('pendidikan.create', compact('pendidikan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pendidikan_update = PendidikanMaster::findOrfail($id);

        $request->validate([
            'nama_pendidikan' => 'required|string|max:225',
        ]);;

        if (!$pendidikan_update) {
            return back()->with('error', 'Data Tidak Di Temukan');
        }

        if ($pendidikan_update->update($request->all())) {
            return back()->with('success', 'Data Berhasil Di Update');
        } else {
            return back()->with('error', 'Data Gagal Di Update');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pendidikan = PendidikanMaster::FindOrFail($id);
        if (!$pendidikan) {
            return back()->with('error', 'Data Tidak Ditemukan');
        }
        if ($pendidikan->delete()) {
            return back()->with('success', 'Data Berhasil Di Hapus');
        } else {
            return back()->with('error', 'Data Gagal DI Hapus');
        }
    }
}
