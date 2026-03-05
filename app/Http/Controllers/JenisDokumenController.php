<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;

class JenisDokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doc = JenisDokumen::paginate(5);
        return view('jenis_dokumen.index', compact('doc'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis_dokumen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $doc =  $request->validate([
            'nama_dokumen' => 'required|string', 
        ]);
        JenisDokumen::create($doc);
        return back()->with('success', 'Data Berhasil Di Simpan');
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
        $doc = JenisDokumen::FindOrFail($id);
        $doc->delete();

        return back()->wuth('success', 'Data Berhasil Di Hapus');
    }
}
