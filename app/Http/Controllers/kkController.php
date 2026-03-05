<?php

namespace App\Http\Controllers;



use App\Models\HubunganKeluarga;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\RT;
use Illuminate\Http\Request;

class kkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
$kk = KartuKeluarga::with([
        'rt.rw',
        'anggota.hubunganKeluarga'
    ])
    ->withCount('anggota')
    ->paginate(10);

   
    $pendudukList = Penduduk::all();
    $hubunganList = HubunganKeluarga::all();
    
    $rtlist = RT::all();
    return view('kk.index', compact('kk','rtlist', 'pendudukList','hubunganList'));
}   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'no_kk' => 'required|digits:16',
            'kepala_keluarga' => 'nullable|string|max:255',
            'alamat' => 'required|string|max:355',
            'id_rt' => 'required|integer|exists:rt,id_rt',   
        ]);
        ;
       KartuKeluarga::create($data);
        return back()->with('success', 'Data Berhasil Di Tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kk = KartuKeluarga::FindOrFail($id);
        return view('kk.create', compact('kk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {   
        $kk = KartuKeluarga::FindOrFail($id);
         $data = $request->validate([
            'no_kk' => 'required|digits:16',
            'kepala_keluarga' => 'nullable|string|max:255',
            'alamat' => 'required|string|max:355',
            'id_rt' => 'required|integer|exists:rt,id_rt',   
        ]);
        ;
       $kk->update($data);
        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kk = KartuKeluarga::FindOrFail($id);
        $kk->delete();

        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
