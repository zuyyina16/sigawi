<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AgamaMaster;

class AgamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AgamaMaster::query();
    
    if ($request->has('search') && !empty($request->search)) {
        $query->where('nama_pendidikan', 'like', "%{$request->search}%");
    }
        $agama = AgamaMaster::paginate(5);
        return view('agama.index', compact('agama'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agama.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_agama' => 'required|string|max:255',
        ]);

       $create =  AgamaMaster::create($request->all());

        if(!$create){
            return back()->with('error', 'Data Gagal Di Tambahkan');
        }else{
            return back()->with('success', 'Data Berhasil Di Tambahkan');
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
        $agama = AgamaMaster::FindOrFail($id);
        return view('agama.create', compact('agama'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $update = AgamaMaster::FindOrFail($id);

       $validasi = $request->validate([
            'nama_agama' => 'required|string|max:255'
        ]);
        
        if( $update->update($validasi)){
            return back()->with('success', 'Data Berhasil Di Update');
        }else{
            return back()->with('error', 'Data Gagal Di Update');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agama = AgamaMaster::FindOrFail($id);
       if (!$agama) {
            return back()->with('error', 'Data Tidak Ditemukan');
        }
        if ($agama->delete()) {
            return back()->with('success', 'Data Berhasil Di Hapus');
        } else {
            return back()->with('error', 'Data Gagal DI Hapus');
        }
    }
}
