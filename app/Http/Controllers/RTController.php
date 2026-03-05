<?php

namespace App\Http\Controllers;

use App\Models\DesaKelurahan;
use App\Models\RT;
use App\Models\RW;
use Illuminate\Http\Request;

class RTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = RT::with(['rw']);
        $rt = $query->paginate(5);
        $desa = DesaKelurahan::all();
        $rwlist = RW::with('desakelurahan')->get();
        

        return view('rt.index', compact('rt', 'rwlist', 'desa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rt.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nomor_rt' => 'required|string|max:255',
        'ketua' => 'required|string|max:255,',
        'kontak' => 'required|string|max:12',
        'id_rw' => 'required|integer|exists:rw,id_rw',
        ]); 

        RT::create($request->all());
        return back()->with('success','Data Berhasil Di Tambahkan');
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
        $rt = RT::FindOrFail($id);
        $rt->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
