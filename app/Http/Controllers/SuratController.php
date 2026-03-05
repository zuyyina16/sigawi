<?php

namespace App\Http\Controllers;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratController extends Controller
{
    public function index()
    {
        $jenis_surat = JenisSurat::all();
        $penduduk = Penduduk::all();
        $surat = Surat::with(['penduduk','jenisSurat','suratMasuk','suratKeluar'])
                      ->latest()->paginate(10);

        return view('surat.index', compact('surat','jenis_surat','penduduk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penduduk'=>'required|exists:penduduk,id_penduduk',
            'id_jenis'=>'required|exists:jenis_surat,id_jenis',
            'tipe'=>'required|in:masuk,keluar',
            'tanggal'=>'required|date',
            'keterangan'=>'required|string|max:1000',
            'pengirim'=>'required_if:tipe,masuk|string|max:100|nullable',
            'tujuan'=>'required_if:tipe,keluar|string|max:100|nullable',
            'no_surat'=>'required|string|max:50',
        ]);

        DB::transaction(function() use($request){
            $surat = Surat::create([
                'id_penduduk'=>$request->id_penduduk,
                'id_jenis_surat'=>$request->id_jenis,
                'tipe'=>$request->tipe,
                'tanggal'=>$request->tanggal,
                'keterangan'=>$request->keterangan,
            ]);

            if($request->tipe==='masuk'){
                SuratMasuk::create([
                    'id_surat'=>$surat->id_surat,
                    'pengirim'=>$request->pengirim,
                    'no_surat'=>$request->no_surat,
                ]);
            } else {
                SuratKeluar::create([
                    'id_surat'=>$surat->id_surat,
                    'tujuan'=>$request->tujuan,
                    'no_surat'=>$request->no_surat,
                ]);
            }
        });

        return back()->with('success','Data berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);

        DB::transaction(function() use($surat){
            if($surat->tipe==='masuk'){
                $surat->suratMasuk()->delete();
            } else {
                $surat->suratKeluar()->delete();
            }
            $surat->delete();
        });

        return back()->with('success','Data berhasil dihapus');
    }
}