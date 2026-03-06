<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Pindah;
use Illuminate\Http\Request;

class PindahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $pindah = Pindah::with(['penduduk'])
        ->orderBy('created_at', 'Desc')
        ->paginate(10);
        $penduduk = Penduduk::all();
        return view('pindah_keluar.index', compact('pindah', 'penduduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pindah_keluar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'alamat_baru' => 'required|string|max:155',
            'tanggal_pindah' => 'required|date',
            'alasan_pindah' => 'required|string|max:155',
            'keterangan' => 'required|string|max:255',
        ]);
        Pindah::create($data);
        return back()->with('success', 'Data Berhasil Di Tambahkan');
    }

    public function searchPenduduk(Request $request)
    {
        $search = $request->q;

        $penduduk = Penduduk::where('nama', 'like', "%$search%")
            ->orWhere('nik', 'like', "%$search%")
            ->limit(10)
            ->get();

        return response()->json($penduduk);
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
        $pindah = Pindah::FindOrFail($id);
        return view('pindah_keluar.create', compact('penduduk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pindah = Pindah::FindOrFail($id);
        $data = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'alamat_baru' => 'required|string|max:155',
            'tanggal_pindah' => 'required|date',
            'alasan_pindah' => 'required|string|max:155',
            'keterangan' => 'required|string|max:255',
        ]);
        $pindah->update($data);
        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pindah = Pindah::FindOrFail($id);
        $pindah->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
