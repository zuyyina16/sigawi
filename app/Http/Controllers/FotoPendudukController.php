<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FotoPenduduk;
use App\Models\Penduduk;
use App\Models\HubunganKeluarga;
use Illuminate\Support\Facades\Storage;

class FotoPendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = FotoPenduduk::query();
    
    if ($request->has('search') && !empty($request->search)) {
        $query->where('file_foto', 'like', "%{$request->search}%");
    }

        $penduduk = FotoPenduduk::with(['penduduk', 'hubungan'])->paginate(5);
        return view('foto_penduduk.index', compact('penduduk'));
    }

    public function create()
    {
        $pendudukList = Penduduk::all();
        $hubunganList = HubunganKeluarga::all();
        return view('foto_penduduk.create', compact('pendudukList','hubunganList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penduduk' => 'required|exists:penduduk,id_penduduk',
            'id_hubungan' => 'required|exists:hubungan_keluarga_master,id_hubungan',
            'file_foto' => 'required|image|max:2048',
        ]);

        $path = $request->file('file_foto')->store('foto_penduduk', 'public');

        FotoPenduduk::create([
            'id_penduduk' => $request->id_penduduk,
            'id_hubungan' => $request->id_hubungan,
            'file_foto' => $path
        ]);

        return redirect()->route('foto_penduduk.index')->with('success', 'Foto penduduk berhasil ditambahkan.');
    }

    public function edit(FotoPenduduk $foto_penduduk)
    {
        $pendudukList = Penduduk::all();
        $hubunganList = HubunganKeluarga::all();
        return view('foto_penduduk.edit', compact('foto_penduduk','pendudukList','hubunganList'));
    }

    public function update(Request $request, FotoPenduduk $foto_penduduk)
    {
        $request->validate([
            'id_penduduk' => 'required|exists:penduduk,id_penduduk',
            'id_hubungan' => 'required|exists:hubungan_keluarga_master,id_hubungan',
            'file_foto' => 'nullable|image|max:2048',
        ]);

        $data = [
            'id_penduduk' => $request->id_penduduk,
            'id_hubungan' => $request->id_hubungan,
        ];

        if($request->hasFile('file_foto')){
            if($foto_penduduk->file_foto){
                Storage::disk('public')->delete($foto_penduduk->file_foto);
            }
            $data['file_foto'] = $request->file('file_foto')->store('foto_penduduk','public');
        }

        $foto_penduduk->update($data);

        return redirect()->route('foto_penduduk.index')->with('success', 'Foto penduduk berhasil diupdate.');
    }

    public function destroy(FotoPenduduk $foto_penduduk)
    {
        if($foto_penduduk->file_foto){
            Storage::disk('public')->delete($foto_penduduk->file_foto);
        }
        $foto_penduduk->delete();
        return redirect()->route('foto_penduduk.index')->with('success', 'Foto penduduk berhasil dihapus.');
    }
}
