<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalPenduduk' => 1250,
            'totalLakiLaki' => 600,
            'totalPerempuan' => 650,
            'persentasePertumbuhan' => 2.5,
            'totalKK' => 450,
            'rataAnggotaKeluarga' => 3.2,
            'totalRW' => 5,
            'totalRT' => 25,
            'namaDesa' => 'Sukamaju',
            'namaKecamatan' => 'Cibadak',
            'totalDokumen' => 850,
            'totalJenisDokumen' => 12,
            'usiaAnak' => 300,
            'usiaDewasaMuda' => 450,
            'usiaDewasa' => 350,
            'usiaLansia' => 150,
            'statusKawin' => 600,
            'statusBelumKawin' => 500,
            'statusCeraiHidup' => 50,
            'statusCeraiMati' => 100,
            'pendidikanTdkSekolah' => 100,
            'pendidikanSD' => 400,
            'pendidikanSMP' => 350,
            'pendidikanSMA' => 300,
            'pendidikanPT' => 100,
            'kejadianTerkini' => [], // Isi dengan data dari DB
            'statistikRW' => [], // Isi dengan data dari DB
            'dokumenTerbaru' => [], // Isi dengan data dari DB
            'logAktivitas' => [], // Isi dengan data dari DB
        ];

        return view('dashboard.index', $data);
    }
}