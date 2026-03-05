<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisKejadian;

class JenisKejadianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenis = JenisKejadian::paginate(5);
        return view('jenis_kejadian.index', compact('jenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis_kejadian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kejadian' => 'required|string|max:255',
        ]);

        JenisKejadian::create($request->all());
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
        $jenis = JenisKejadian::FindOrFail($id);
        return view('jenis_kejadian.create', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jenis = JenisKejadian::FindOrFail($id);
        $request->validate([
            'nama_kejadian' => 'required|string|max:255',
        ]);
        $jenis->update($request->all());
        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jenis = JenisKejadian::FindOrFail($id);
        $jenis->delete();

        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
