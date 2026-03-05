<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
      
        $srt_keluar = SuratKeluar::with(['Surat'])
        ->latest()
        ->paginate(10);

        return view('surat_keluar.index', compact('srt_keluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $srt_keluar = SuratKeluar::FindOrFail($id);
        DB::transaction(function () use ($srt_keluar){
            $srt_keluar->delete();
        });

        return back()->with('success', 'Data Berhasik Di Hapus'); 
    }
}
