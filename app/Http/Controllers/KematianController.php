<?php

namespace App\Http\Controllers;


use App\Models\Kematian;
use App\models\Penduduk;
use Illuminate\Http\Request;

class KematianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $kematian = Kematian::with(['penduduk'])
        ->orderBy('created_at', 'desc')
        ->paginate(5);
        $penduduk = Penduduk::all();
        return view('kematian.index', compact('kematian','penduduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kematian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
       $validasi = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'tanggal_meninggal' => 'required|date',
            'sebab' => 'required|string|max:50',
            'tempat_meninggal' => 'required|string|max: 50',
            'keterangan' => 'required|string|max:255',
        ],[
            'id_penduduk.required' => 'Pendduk Harus Di Isi',
            'id_penduduk.exists ' => 'Penduduk Tidak Di Temukan',
            'tanggal_meninggal.required' => 'Tanggal Wajib Di Isi',
            'tanggal_kematian.date' => 'Format Tanggal Tidak Valid',
            'sebab.required' => 'Sebab Wajib Di Isi',
            'sebab.max' => 'Maksimal 50 Karakter',
            'tempat_meninggal.required' => 'Tempat Wajib Di Isi',
            'tempat_meninggal.max' => 'Maksimal 50 Karakter',
            'keterangan.required' => 'Keterangan Meninggal Wajib Untuk Di Isi',
            'keterangan.max' =>'Maksimal 255 karakter',

        ]);
        Kematian::create($validasi);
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
       $kematian = Kematian::FindOrFail($id);
        return view('kematian.create', compact('kematian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $kematian = Kematian::FindOrFail($id);
        $data = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'tanggal_kematian' => 'required|date',
            'sebab' => 'required|string|max:50',
            'tempat_meninggal' => 'nullable|string|max: 50',
            'keterangan' => 'nullable|string|max:255',
        ],[
            'id_penduduk.required' => 'Pendduk Harus Di Isi',
            'id_penduduk.exists ' => 'Penduduk Tidak Di Temukan',
            'tanggal_kematian.required' => 'Tanggal Wajib Di Isi',
            'tanggal_kematian.date' => 'Format Tanggal Tidak Valid',
            'sebab.required' => 'Sebab Wajib Di Isi',
            'sebab.max' => 'Maksimal 50 Karakter',
            'tempat_meninggal.nullable' => 'Tempat Wajib Di Isi',
            'tempat_meninggal.max' => 'Maksimal 50 Karakter',
            'keterangan.nullable' => 'Keterangan Meninggal Wajib Untuk Di Isi',
            'keterangan.max' =>'Maksimal 255 karakter',
        ]);

       $kematian->update($data);

        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $kematian = Kematian::FindOrFail($id);
       $kematian->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}