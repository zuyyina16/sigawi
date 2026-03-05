<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StatusPerkawinanMaster;

class StatusKawinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StatusPerkawinanMaster::query();

        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_pendidikan', 'like', "%{$request->search}%");
        }
        $kawin = StatusPerkawinanMaster::paginate(5);
        return view('status_kawin.index', compact('kawin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('status_kawin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama_status' => 'required|string|max:255',
        ]);

        $kawin = StatusPerkawinanMaster::create($validasi);

        if (!$kawin) {
            return back()->with('error', 'Gagal Menambakan Data');
        } else {
            return back()->with('success', 'Berhasil Menambahkan Data');
        }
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
        $kawin = StatusPerkawinanMaster::FindOrFail($id);
        return view('agama.create', compact('kawin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kawin = StatusPerkawinanMaster::FindOrFail($id);

        $request->validate([
            'nama_status' => 'required|string|max:255',
        ]);

        $kawin->update($request->all());
        return back()->with('success', 'Data Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kawin = StatusPerkawinanMaster::FindOrFail($id);
        $kawin->delete();
        return back()->with('success', 'Data Berhasil Di Hapus');
    }
}
