<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class KelahiranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penduduk = Penduduk::all();
        $kk = KartuKeluarga::all();
        $kelahiran = Kelahiran::with(['ayah','bayi','ibu', 'kartukeluarga'])
        ->orderBy('created_at', 'desc')
        ->paginate(5);
        return view('kelahiran.index', compact('kelahiran', 'penduduk', 'kk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
        return view('kelahiran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_bayi' => 'required|integer|exists:penduduk,id_penduduk',
            'id_ayah' => 'required|integer|exists:penduduk,id_penduduk',
            'id_ibu' => 'required|integer|exists:penduduk,id_penduduk',
            'id_kk' => 'required|integer|exists:kartu_keluarga,id_kk',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:100',
            'penolong_kelahiran' => 'required|string|max:55',
            'berat_badan' => 'required|numeric|between:0,30',
            'panjang_badan' => 'required|numeric|between:0,100',
        ]);

        $validasi = Kelahiran::where('id_bayi', $data['id_bayi'])->first();
        if($validasi){
            return back()->withErrors(['id_bayi' => 'Bayi Sudah Terdaftar']);
        }

        
        Kelahiran::create($data);
        return back()->with('success', 'Data Berhasil Di Tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kelahiran = Kelahiran::with(['ayah','ibu','bayi','kartukeluarga'])->findOrFail($id);
        return view('kelahiran.create', compact('kelahiran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelahiran = Kelahiran::FindOrFail($id);
        $penduduk = Penduduk::all();
        $kk = KartuKeluarga::all();
        return view('kelahiran.create', compact('kelahiran', 'penduduk', 'kk'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelahiran = Kelahiran::FindOrFail($id);
        $data = $request->validate([
            'id_bayi' => 'required|integer|exists:penduduk,id_penduduk',
            'id_ayah' => 'required|integer|exists:penduduk,id_penduduk',
            'id_ibu' => 'required|integer|exists:penduduk,id_penduduk',
            'id_kk' => 'required|integer|exists:kartu_keluarga,id_kk',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:100',
            'penolong_kelahiran' => 'required|string|max:55',
            'berat_badan' => 'required|numeric|between:0,30',
            'panjang_badan' => 'required|numeric|between:0,100',
        ]);
        $kelahiran->update($data);
            return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Kelahiran::findOrFail($id)->delete();
        return back()->with('success','Data berhasil dihapus');
    }
}
