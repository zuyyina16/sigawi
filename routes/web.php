<?php

use App\Http\Controllers\AgamaController;
use App\Http\Controllers\DesakelurahanController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\FotoPendudukController;
use App\Http\Controllers\HubunganKeluargaController;
use App\Http\Controllers\JenisDokumenController;
use App\Http\Controllers\JenisKejadianController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\KabupatenController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\KehilanganController;
use App\Http\Controllers\KelahiranController;
use App\Http\Controllers\KematianController;
use App\Http\Controllers\kkController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PindahController;
use App\Http\Controllers\ProvinsiController;
use App\Http\Controllers\RTController;
use App\Http\Controllers\RWController;
use App\Http\Controllers\StatusKawinController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::prefix('penduduk')->group(function () {
    Route::resource('data_penduduk', PendudukController::class);
    Route::resource('kk', kkController::class);
    Route::resource('hubungan_keluarga', HubunganKeluargaController::class);
    Route::resource('foto_penduduk', FotoPendudukController::class);
});


Route::prefix('dokumen')->group(function () {
 
    Route::resource('dokumen',DokumenController::class);

    Route::resource('jenis_dokumen', JenisDokumenController::class);
});


Route::prefix('kejadian')->group(function () {

    Route::resource('kelahiran', KelahiranController::class);
    Route::resource('kematian', KematianController::class);
    Route::resource('kehilangan', KehilanganController::class);
    Route::resource('penduduk_keluar', PindahController::class);
    Route::get('/penduduk/search', [PindahController::class, 'searchPenduduk'])->name('penduduk_keluar.searchPenduduk');

    


});


Route::prefix('surat')->group(function () {

    Route::resource('surat', SuratController::class);

    Route::resource('surat_masuk', SuratMasukController::class);

    Route::resource('surat_keluar', SuratKeluarController::class);

    Route::resource('jenis_surat', JenisSuratController::class);
});


Route::prefix('wilayah')->group(function () {

     Route::resource('provinsi', ProvinsiController::class);
      Route::resource('kabupaten', KabupatenController::class);
      Route::resource('kecamatan', kecamatanController::class);
       Route::resource('desa_kelurahan', DesaKelurahanController::class);
    Route::resource('rw', RWController::class);

   Route::resource('rt',RTController::class);

   
});


Route::prefix('user')->group(function () {

    Route::get('/', function () {
        return view('user.index');
    })->name('user');

    Route::get('/role', function () {
        return view('role.index');
    })->name('role');

    Route::get('/log', function () {
        return view('log_aktivitas.index');
    })->name('log_aktivitas');
});

Route::prefix('master')->group(function () {

    Route::resource('agama', AgamaController::class);

    Route::resource('pekerjaan', PekerjaanController::class);

    Route::resource('pendidikan', PendidikanController::class);

    Route::resource('status_kawin', StatusKawinController::class);

    Route::resource('jenis_kejadian', JenisKejadianController::class);
});


Route::prefix('laporan')->group(function () {

    Route::get('/penduduk', function () {
        return view('laporan.penduduk');
    })->name('laporan_penduduk');

    Route::get('/kejadian', function () {
        return view('laporan.kejadian');
    })->name('laporan_kejadian');

    Route::get('/surat', function () {
        return view('laporan.surat');
    })->name('laporan_surat');
});


Route::prefix('pengaturan')->group(function () {

    Route::get('/', function () {
        return view('setting_aplikasi.index');
    })->name('setting_aplikasi');
});
