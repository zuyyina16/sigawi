<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Kehilangan;
use App\models\Penduduk;

class KehilanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kehilangan = Kehilangan::with(['penduduk'])
        ->orderBy('created_at', 'desc')
        ->paginate(5);
        $penduduk = Penduduk::all();
        return view('kehilangan.index', compact('kehilangan','penduduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kehilangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
       $validasi = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'tanggal_kehilangan' => 'required|date',
            'dokumen_hilang' => 'required|string|max:50',

            'keterangan' => 'required|string|max:255',
        ],[
            'id_penduduk.required' => 'Pendduk Harus Di Isi',
            'id_penduduk.exists ' => 'Penduduk Tidak Di Temukan',
            'tanggal_kehilangan.required' => 'Tanggal Wajib Di Isi',
            'tanggal_kehilangan.date' => 'Format Tanggal Tidak Valid',
            'dokumen_hilang.required' => 'dokumen Wajib Di Isi',
            'dokumen_hilang.max' => 'Maksimal 50 Karakter',
            'keterangan.required' => 'Keterangan Meninggal Wajib Untuk Di Isi',
            'keterangan.max' =>'Maksimal 255 karakter',

        ]);
        $data = kehilangan::create($validasi);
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
        $kehilangan = Kehilangan::FindOrFail($id);
        return view('kehilangan.create', compact('kehilangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kehilangan = Kehilangan::FindOrFail($id);
        $data = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'tanggal_kehilangan' => 'required|date',
            'dokumen_hilang' => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:255',
        ],[
            'id_penduduk.required' => 'Pendduk Harus Di Isi',
            'id_penduduk.exists ' => 'Penduduk Tidak Di Temukan',
            'tanggal_kehilangan.required' => 'Tanggal Wajib Di Isi',
            'tanggal_kehilangan.date' => 'Format Tanggal Tidak Valid',
            'dokumen_hilang.required' => 'dokumen Wajib Di Isi',
            'dokumen_hilang.max' => 'Maksimal 50 Karakter',
            'keterangan.nullable' => 'Keterangan Meninggal Wajib Untuk Di Isi',
            'keterangan.max' =>'Maksimal 255 karakter',
        ]);

        $kehilangan->update($data);

        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kehilangan = Kehilangan::FindOrFail($id);
        $kehilangan->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}