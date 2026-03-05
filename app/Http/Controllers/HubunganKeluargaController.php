<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HubunganKeluarga;

class HubunganKeluargaController extends Controller
{
    /**
     * METHOD INDEX
     * Fungsi: Menampilkan semua data hubungan keluarga
     */
    public function index()
    {
        // Ambil semua data dari tabel hubungan_keluarga
        $semuaHubungan = HubunganKeluarga::paginate(5);
        
        // Tampilkan halaman index dan kirim data
        return view('hubungan_keluarga.index', [
            'hubungan' => $semuaHubungan
        ]);
    }

    /**
     * METHOD CREATE
     * Fungsi: Menampilkan form tambah data
     */
    public function create()
    {
        // Tampilkan form untuk menambah data baru
        return view('hubungan_keluarga.create');
    }

    /**
     * METHOD STORE
     * Fungsi: Menyimpan data baru ke database
     */
    public function store(Request $request)
    {
        // Validasi: pastikan inputan sesuai aturan
        $pesanError = [
            'required' => 'Kolom :attribute wajib diisi',
            'min' => 'Kolom :attribute minimal :min karakter',
            'max' => 'Kolom :attribute maksimal :max karakter',
        ];

        $request->validate([
            'nama_hubungan' => 'required|string|max:100',
        ], $pesanError);

        // Cara 1: Membuat data baru (cara mudah dipahami)
        $hubunganBaru = new HubunganKeluarga();
        $hubunganBaru->nama_hubungan = $request->nama_hubungan;
        $hubunganBaru->save();

        // Setelah berhasil, redirect ke halaman index dengan pesan sukses
        return redirect()->route('hubungan_keluarga.index')
                         ->with('success', 'Data hubungan keluarga berhasil ditambahkan!');
    }

    /**
     * METHOD SHOW
     * Fungsi: Menampilkan detail satu data
     */
    public function show(string $id)
    {
        // Cari data berdasarkan ID
        // Jika tidak ditemukan, otomatis error 404
        $detailHubungan = HubunganKeluarga::findOrFail($id);
        
        // Tampilkan halaman detail dengan data yang ditemukan
        return view('hubungan_keluarga.index', [
            'hubungan' => $detailHubungan
        ]);
    }

    /**
     * METHOD EDIT
     * Fungsi: Menampilkan form edit data
     */
    public function edit(string $id)
    {
        // Cari data yang akan diedit berdasarkan ID
        $hubunganYangAkanDiedit = HubunganKeluarga::findOrFail($id);
        
        // Tampilkan form edit dengan data yang sudah ada
        return view('hubungan_keluarga.create', [
            'hubungan' => $hubunganYangAkanDiedit
        ]);
    }

    /**
     * METHOD UPDATE
     * Fungsi: Menyimpan perubahan data ke database
     */
    public function update(Request $request, string $id)
    {
        // Cari data yang akan diupdate
        $hubungan = HubunganKeluarga::findOrFail($id);

        // Validasi inputan
        $pesanError = [
            'required' => 'Kolom :attribute wajib diisi',
            'min' => 'Kolom :attribute minimal :min karakter',
            'max' => 'Kolom :attribute maksimal :max karakter',
        ];

        $request->validate([
            'nama_hubungan' => 'required|string|min:3|max:100',
        ], $pesanError);

        // Update data (cara mudah dipahami)
        $hubungan->nama_hubungan = $request->nama_hubungan;
        $hubungan->save();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('hubungan_keluarga.index')
                         ->with('success', 'Data hubungan keluarga berhasil diubah');
    }

    /**
     * METHOD DESTROY
     * Fungsi: Menghapus satu data
     */
    public function destroy(string $id)
    {
        // Cari data yang akan dihapus
        $hubungan = HubunganKeluarga::findOrFail($id);
        
        // Hapus data
        $hubungan->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('hubungan_keluarga.index')
                         ->with('success', 'Data hubungan keluarga berhasil dihapus!');
    }
}