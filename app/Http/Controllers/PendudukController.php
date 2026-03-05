<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\HubunganKeluarga;
use App\Models\AgamaMaster;
use App\Models\PekerjaanMaster;
use App\Models\StatusPerkawinanMaster;
use App\Models\PendidikanMaster;
use App\Models\KartuKeluarga;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduk::with([
            'kartuKeluarga',
            'hubunganKeluarga',
            'agamaMaster',
            'pekerjaanMaster',
            'pendidikanMaster',
            'statusPerkawinan'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhereHas('kartuKeluarga', function ($kk) use ($search) {
                      $kk->where('no_kk', 'like', "%{$search}%");
                  });
            });
        }

        $penduduk = $query->paginate(10)->withQueryString();

        $totalKK = Penduduk::whereHas('hubunganKeluarga', function ($q) {
            $q->where('nama_hubungan', 'Kepala Keluarga');
        })->count();

        $agamaList = AgamaMaster::all();
        $pekerjaanList = PekerjaanMaster::all();
        $statusPerkawinanList = StatusPerkawinanMaster::all();
        $hubunganList = HubunganKeluarga::all();
        $pendidikanList = PendidikanMaster::all();
        $kkList = KartuKeluarga::all();

        return view('data_penduduk.index', compact(
            'penduduk',
            'totalKK',
            'agamaList',
            'pekerjaanList',
            'statusPerkawinanList',
            'hubunganList',
            'pendidikanList',
            'kkList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:penduduk,nik',
            'nama' => 'required|string|max:255',
            'id_kk' => 'required|exists:kartu_keluarga,id_kk',
            'jenis_kelamin' => 'required|in:L,P',
            'id_hubungan' => 'required|exists:hubungan_keluarga,id_hubungan',
            'id_agama' => 'required|exists:agama_master,id_agama',
            'id_pekerjaan' => 'required|exists:pekerjaan_master,id_pekerjaan',
            'id_pendidikan' => 'required|exists:pendidikan_master,id_pendidikan',
            'id_status' => 'required|exists:status_perkawinan_master,id_status',
            'status_hidup' => 'required|in:hidup,meninggal',
        ]);

        Penduduk::create($validated);

        return redirect()
            ->route('data_penduduk.index')
            ->with('success', 'Data penduduk berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $penduduk = Penduduk::with([
            'kartuKeluarga',
            'hubunganKeluarga',
            'agamaMaster',
            'pekerjaanMaster',
            'pendidikanMaster',
            'statusPerkawinan'
        ])->findOrFail($id);

        return response()->json($penduduk);
    }

    public function update(Request $request, string $id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:penduduk,nik,' . $id . ',id_penduduk',
            'nama' => 'required|string|max:255',
            'id_kk' => 'required|exists:kartu_keluarga,id_kk',
            'jenis_kelamin' => 'required|in:L,P',
            'id_hubungan' => 'required|exists:hubungan_keluarga,id_hubungan',
            'id_agama' => 'required|exists:agama_master,id_agama',
            'id_pekerjaan' => 'required|exists:pekerjaan_master,id_pekerjaan',
            'id_pendidikan' => 'required|exists:pendidikan_master,id_pendidikan',
            'id_status' => 'required|exists:status_perkawinan_master,id_status',
            'status_hidup' => 'required|in:hidup,meninggal',
        ]);

        $penduduk->update($validated);

        return redirect()
            ->route('data_penduduk.index')
            ->with('success', 'Data penduduk berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->delete();

        return back()->with('success', 'Data penduduk berhasil dihapus');
    }
}