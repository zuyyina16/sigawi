<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\JenisDokumen;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class DokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dokumen = Dokumen::with(['penduduk', 'jenisdokumen'])
        ->orderBy('id_dokumen', 'desc')
        ->paginate(5);

        $penduduk = Penduduk::all();
        $jnsdoc = JenisDokumen::all();

      return view('dokumen.index', compact('dokumen','penduduk','jnsdoc'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dokumen.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $data  = $request->validate([
            'id_penduduk' => 'required|integer|exists:penduduk,id_penduduk',
            'id_jenis_dokumen' => 'required|integer|exists:jenis_dokumen,id_jenis',
            'nomor' => 'required|string|max:50',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ],[
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'File harus berupa JPG, JPEG, PNG, atau PDF.',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ]);
        $path = $request->file('file')->store('dokumen', 'public');
        $data['file'] = $path;
        Dokumen::create($data);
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
        $dokumen = Dokumen::findOrFail($id);    
        return view('dokumen.index', compact('dokumen'));
        }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dokumen = Dokumen::FindOrFail($id);
        $data = $request->validate([
             'id_penduduk' => 'required|integer|exists:penduduk.id_penduduk',
            'id_jenis_dokumen' => 'required|integer|exists:jenis_dokumen.id_jenis',
            'nomor' => 'required|string|max:50',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

           if ($request->hasFile('file')) {

        if ($dokumen->file && Storage::disk('public')->exists($dokumen->file)) {
            Storage::disk('public')->delete($dokumen->file);
        }

        $data['file'] = $request->file('file')->store('dokumen', 'public');
    }

    $dokumen->update($data);
        return back()->with('success', 'Data Berhasil Di Update');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dokumen = Dokumen::FindOrFail($id);
        if (!empty($dokumen->file) && Storage::disk('public')->exists($dokumen->file)) {
        Storage::disk('public')->delete($dokumen->file);
    }

    $dokumen->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
