<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKategoriController;
use App\Http\Controllers\gudang\BarangMasukController;
use App\Http\Controllers\gudang\BarangMasukDetailController;
use App\Http\Controllers\keuangan\BarangMasukDetailKeuanganController;
use App\Http\Controllers\komersial\BarangMasukDetailKomersialController;
use App\Http\Controllers\pengadaan\BarangMasukDetailPengadaanController;
use App\Http\Controllers\keuangan\BarangMasukKeuanganController;
use App\Http\Controllers\komersial\BarangMasukKomersialController;
use App\Http\Controllers\pengadaan\BarangMasukPengadaanController;
use App\Http\Controllers\BarangSupplierController;
use App\Http\Controllers\gudang\BarangKeluarController;
use App\Http\Controllers\gudang\BarangKeluarDetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MasterAreaController;
use App\Http\Controllers\MasterHakAksesController;
use App\Http\Controllers\MasterJabatanController;
use App\Http\Controllers\MasterLogController;
use App\Http\Controllers\MasterMenuController;
use App\Http\Controllers\MasterProyekController;
use App\Http\Controllers\MasterUserController;
use App\Http\Controllers\MutasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Master Menu
    Route::get('/menu/{menu_id}', [MasterMenuController::class, 'index'])->name('menu');
    Route::post('/menu_create', [MasterMenuController::class, 'create'])->name('menu_create');
    Route::get('/menu_dt', [MasterMenuController::class, 'menu_dt'])->name('menu_dt');
    Route::post('/menu_delete', [MasterMenuController::class, 'delete'])->name('menu_delete');
    Route::post('/menu_update', [MasterMenuController::class, 'update'])->name('menu_update');

    // Master Proyek
    Route::get('/proyek/{menu_id}', [MasterProyekController::class, 'index'])->name('proyek');
    Route::post('/proyek_create', [MasterProyekController::class, 'create'])->name('proyek_create');
    Route::get('/proyek_dt', [MasterProyekController::class, 'proyek_dt'])->name('proyek_dt');
    Route::post('/proyek_delete', [MasterProyekController::class, 'delete'])->name('proyek_delete');
    Route::post('/proyek_update', [MasterProyekController::class, 'update'])->name('proyek_update');

    // Master Jabatan
    Route::get('/jabatan/{menu_id}', [MasterJabatanController::class, 'index'])->name('jabatan');
    Route::post('/jabatan_create', [MasterJabatanController::class, 'create'])->name('jabatan_create');
    Route::get('/jabatan_dt', [MasterJabatanController::class, 'jabatan_dt'])->name('jabatan_dt');
    Route::post('/jabatan_delete', [MasterJabatanController::class, 'delete'])->name('jabatan_delete');
    Route::post('/jabatan_update', [MasterJabatanController::class, 'update'])->name('jabatan_update');

    // Master Area
    Route::get('/area/{menu_id}', [MasterAreaController::class, 'index'])->name('area');
    Route::post('/area_create', [MasterAreaController::class, 'create'])->name('area_create');
    Route::get('/area_dt', [MasterAreaController::class, 'area_dt'])->name('area_dt');
    Route::post('/area_delete', [MasterAreaController::class, 'delete'])->name('area_delete');
    Route::post('/area_update', [MasterAreaController::class, 'update'])->name('area_update');

    // Karyawan
    Route::get('/karyawan/{menu_id}', [KaryawanController::class, 'index'])->name('karyawan');
    Route::post('/karyawan_create', [KaryawanController::class, 'create'])->name('karyawan_create');
    Route::get('/karyawan_dt', [KaryawanController::class, 'karyawan_dt'])->name('karyawan_dt');
    Route::post('/karyawan_delete', [KaryawanController::class, 'delete'])->name('karyawan_delete');
    Route::post('/karyawan_update', [KaryawanController::class, 'update'])->name('karyawan_update');

    // Hak Akses
    Route::get('/hak_akses/{menu_id}', [MasterHakAksesController::class, 'index'])->name('hak_akses');
    Route::post('/hak_akses_create', [MasterHakAksesController::class, 'create'])->name('hak_akses_create');
    Route::get('/hak_akses_dt', [MasterHakAksesController::class, 'hak_akses_dt'])->name('hak_akses_dt');
    Route::get('/hak_akses_menu_dt', [MasterHakAksesController::class, 'hak_akses_menu_dt'])->name('hak_akses_menu_dt');
    Route::post('/hak_akses_delete', [MasterHakAksesController::class, 'delete'])->name('hak_akses_delete');
    Route::post('/hak_akses_update', [MasterHakAksesController::class, 'update'])->name('hak_akses_update');

    // Master User
    Route::get('/user/{menu_id}', [MasterUserController::class, 'index'])->name('user');
    Route::post('/user_create', [MasterUserController::class, 'create'])->name('user_create');
    Route::post('/user_password', [MasterUserController::class, 'password'])->name('user_password');
    Route::get('/user_dt', [MasterUserController::class, 'user_dt'])->name('user_dt');
    Route::post('/user_delete', [MasterUserController::class, 'delete'])->name('user_delete');
    Route::post('/user_update', [MasterUserController::class, 'update'])->name('user_update');


    // Master Barang
    Route::get('/barang/{menu_id}', [BarangController::class, 'index'])->name('barang');
    Route::post('/barang_create', [BarangController::class, 'create'])->name('barang_create');
    Route::get('/barang_dt', [BarangController::class, 'barang_dt'])->name('barang_dt');
    Route::post('/barang_delete', [BarangController::class, 'delete'])->name('barang_delete');
    Route::post('/barang_update', [BarangController::class, 'update'])->name('barang_update');

    // Master Kategori
    Route::get('/kategori/{menu_id}', [BarangKategoriController::class, 'index'])->name('kategori');
    Route::post('/kategori_create', [BarangKategoriController::class, 'create'])->name('kategori_create');
    Route::get('/kategori_dt', [BarangKategoriController::class, 'kategori_dt'])->name('kategori_dt');
    Route::post('/kategori_delete', [BarangKategoriController::class, 'delete'])->name('kategori_delete');
    Route::post('/kategori_update', [BarangKategoriController::class, 'update'])->name('kategori_update');

    // Master Supplier
    Route::get('/supplier/{menu_id}', [BarangSupplierController::class, 'index'])->name('supplier');
    Route::post('/supplier_create', [BarangSupplierController::class, 'create'])->name('supplier_create');
    Route::get('/supplier_dt', [BarangSupplierController::class, 'supplier_dt'])->name('supplier_dt');
    Route::post('/supplier_delete', [BarangSupplierController::class, 'delete'])->name('supplier_delete');
    Route::post('/supplier_update', [BarangSupplierController::class, 'update'])->name('supplier_update');

    // Barang Masuk
    Route::get('/gudang/barang_masuk/{menu_id}', [BarangMasukController::class, 'index'])->name('barang_masuk');
    Route::post('/gudang/barang_masuk_create', [BarangMasukController::class, 'create'])->name('barang_masuk_create');
    Route::get('/gudang/barang_masuk_dt/{id}', [BarangMasukController::class, 'barang_masuk_dt'])->name('barang_masuk_dt');
    Route::get('/gudang/barang_masuk_dt2/{id}', [BarangMasukController::class, 'barang_masuk_dt2'])->name('barang_masuk_dt2');
    Route::get('/gudang/barang_masuk_dt3/{id}', [BarangMasukController::class, 'barang_masuk_dt3'])->name('barang_masuk_dt3');
    Route::get('/gudang/barang_masuk_dt4/{id}', [BarangMasukController::class, 'barang_masuk_dt4'])->name('barang_masuk_dt4');
    Route::post('/gudang/barang_masuk_update', [BarangMasukController::class, 'update'])->name('barang_masuk_update');
    Route::get('/gudang/gudang_cetak_pdf/{id}', [BarangMasukController::class, 'gudang_cetak_pdf'])->name('gudang_cetak_pdf');

    // Barang Masuk Detail
    Route::get('/gudang/barang_masuk_detail/get_barang/{id_kategori}', [BarangMasukDetailController::class, 'get_barang'])->name('get_barang');
    Route::get('/gudang/barang_masuk_detail/{id}/{menu_id}', [BarangMasukDetailController::class, 'index'])->name('barang_masuk_detail');
    Route::post('/gudang/barang_masuk_detail/selesai_ttd', [BarangMasukDetailController::class, 'selesai_ttd'])->name('barang_masuk_selesai');
    Route::post('/gudang/barang_masuk_detail_create', [BarangMasukDetailController::class, 'create'])->name('barang_masuk_detail_create');
    Route::get('/gudang/barang_masuk_detail_dt/{id}', [BarangMasukDetailController::class, 'barang_masuk_detail_dt'])->name('barang_masuk_detail_dt');
    Route::post('/gudang/barang_masuk_detail_delete', [BarangMasukDetailController::class, 'delete'])->name('barang_masuk_detail_delete');
    Route::post('/gudang/barang_masuk_detail_update', [BarangMasukDetailController::class, 'update'])->name('barang_masuk_detail_update');

    // Barang Masuk Pengadaan
    Route::get('/pengadaan/barang_masuk_pengadaan/{menu_id}', [BarangMasukPengadaanController::class, 'index'])->name('barang_masuk_pengadaan');
    Route::get('/pengadaan/barang_masuk_pengadaan_dt/{id}', [BarangMasukPengadaanController::class, 'barang_masuk_pengadaan_dt'])->name('barang_masuk_pengadaan_dt');
    Route::get('/pengadaan/barang_masuk_pengadaan_dt2/{id}', [BarangMasukPengadaanController::class, 'barang_masuk_pengadaan_dt2'])->name('barang_masuk_pengadaan_dt2');
    Route::get('/pengadaan/barang_masuk_pengadaan_dt3/{id}', [BarangMasukPengadaanController::class, 'barang_masuk_pengadaan_dt3'])->name('barang_masuk_pengadaan_dt3');

    // Barang Masuk Pengadaan Detail
    Route::get('/pengadaan/barang_masuk_pengadaan_detail/{id}/{menu_id}', [BarangMasukDetailPengadaanController::class, 'index'])->name('barang_masuk_pengadaan_detail');
    Route::post('/pengadaan/barang_masuk_pengadaan_detail/selesai_ttd', [BarangMasukDetailPengadaanController::class, 'selesai_ttd'])->name('barang_masuk_pengadaan_selesai');
    Route::get('/pengadaan/barang_masuk_pengadaan_detail_dt/{id}', [BarangMasukDetailPengadaanController::class, 'barang_masuk_pengadaan_detail_dt'])->name('barang_masuk_pengadaan_detail_dt');
    Route::post('/pengadaan/barang_masuk_pengadaan_detail_update', [BarangMasukDetailPengadaanController::class, 'update'])->name('barang_masuk_pengadaan_detail_update');

    // Barang Masuk Komersial
    Route::get('/komersial/barang_masuk_komersial/{menu_id}', [BarangMasukKomersialController::class, 'index'])->name('barang_masuk_komersial');
    Route::get('/komersial/barang_masuk_komersial_dt/{id}', [BarangMasukKomersialController::class, 'barang_masuk_komersial_dt'])->name('barang_masuk_komersial_dt');
    Route::get('/komersial/barang_masuk_komersial_dt2/{id}', [BarangMasukKomersialController::class, 'barang_masuk_komersial_dt2'])->name('barang_masuk_komersial_dt2');
    Route::get('/komersial/barang_masuk_komersial_dt3/{id}', [BarangMasukKomersialController::class, 'barang_masuk_komersial_dt3'])->name('barang_masuk_komersial_dt3');

    // Barang Masuk Komersial Detail
    Route::get('/komersial/barang_masuk_komersial_detail/{id}/{menu_id}', [BarangMasukDetailKomersialController::class, 'index'])->name('barang_masuk_komersial_detail');
    Route::post('/komersial/barang_masuk_komersial_detail/selesai_ttd', [BarangMasukDetailKomersialController::class, 'selesai_ttd'])->name('barang_masuk_komersial_selesai');
    Route::get('/komersial/barang_masuk_komersial_detail_dt/{id}', [BarangMasukDetailKomersialController::class, 'barang_masuk_komersial_detail_dt'])->name('barang_masuk_komersial_detail_dt');
    Route::post('/komersial/barang_masuk_komersial_detail_update', [BarangMasukDetailKomersialController::class, 'update'])->name('barang_masuk_komersial_detail_update');

    // Barang Masuk Keuangan
    Route::get('/keuangan/barang_masuk_keuangan/{menu_id}', [BarangMasukKeuanganController::class, 'index'])->name('barang_masuk_keuangan');
    Route::get('/keuangan/barang_masuk_keuangan_dt/{id}', [BarangMasukKeuanganController::class, 'barang_masuk_keuangan_dt'])->name('barang_masuk_keuangan_dt');
    Route::get('/keuangan/barang_masuk_keuangan_dt2/{id}', [BarangMasukKeuanganController::class, 'barang_masuk_keuangan_dt2'])->name('barang_masuk_keuangan_dt2');
    Route::get('/keuangan/keuangan_cetak_pdf/{id}', [BarangMasukKeuanganController::class, 'keuangan_cetak_pdf'])->name('keuangan_cetak_pdf');

    // Barang Masuk Keuangan Detail
    Route::get('/keuangan/barang_masuk_keuangan_detail/{id}/{menu_id}', [BarangMasukDetailKeuanganController::class, 'index'])->name('barang_masuk_keuangan_detail');
    Route::post('/keuangan/barang_masuk_keuangan_detail/selesai_ttd', [BarangMasukDetailKeuanganController::class, 'selesai_ttd'])->name('barang_masuk_keuangan_selesai');
    Route::get('/keuangan/barang_masuk_keuangan_detail_dt/{id}', [BarangMasukDetailKeuanganController::class, 'barang_masuk_keuangan_detail_dt'])->name('barang_masuk_keuangan_detail_dt');
    Route::post('/keuangan/barang_masuk_keuangan_detail_update', [BarangMasukDetailKeuanganController::class, 'update'])->name('barang_masuk_keuangan_detail_update');

    // Barang Keluar
    Route::get('/gudang/barang_keluar/{menu_id}', [BarangKeluarController::class, 'index'])->name('barang_keluar');
    Route::post('/gudang/barang_keluar_create', [BarangKeluarController::class, 'create'])->name('barang_keluar_create');
    Route::get('/gudang/barang_keluar_dt/{id}', [BarangKeluarController::class, 'barang_keluar_dt'])->name('barang_keluar_dt');
    Route::get('/gudang/barang_keluar_riwayat_dt/{id}', [BarangKeluarController::class, 'barang_keluar_riwayat_dt'])->name('barang_keluar_riwayat_dt');
    Route::post('/gudang/barang_keluar_update', [BarangKeluarController::class, 'update'])->name('barang_keluar_update');

    // Barang Keluar Detail
    Route::get('/gudang/barang_keluar_detail/get_barang/{id_kategori}', [BarangKeluarDetailController::class, 'get_barang'])->name('get_barang');
    Route::get('/gudang/barang_keluar_detail/{id}/{menu_id}', [BarangKeluarDetailController::class, 'index'])->name('barang_keluar_detail');
    Route::post('/gudang/barang_keluar_detail/selesai_ttd', [BarangKeluarDetailController::class, 'selesai_ttd'])->name('barang_keluar_selesai');
    Route::post('/gudang/barang_keluar_detail_create', [BarangKeluarDetailController::class, 'create'])->name('barang_keluar_detail_create');
    Route::get('/gudang/barang_keluar_detail_dt/{id}', [BarangKeluarDetailController::class, 'barang_keluar_detail_dt'])->name('barang_keluar_detail_dt');
    Route::post('/gudang/barang_keluar_detail_delete', [BarangKeluarDetailController::class, 'delete'])->name('barang_keluar_detail_delete');
    Route::post('/gudang/barang_keluar_detail_update', [BarangKeluarDetailController::class, 'update'])->name('barang_keluar_detail_update');

    // Barang Keluar
    Route::get('/laporan/cut_off/{menu_id}', [LaporanController::class, 'cut_off'])->name('laporan_cut_off');
    Route::get('/laporan/cut_off_excel/{start_date}/{end_date}/{id_barang}/{menu_id}', [LaporanController::class, 'cut_off_excel'])->name('laporan_cut_off_excel');
    Route::get('/laporan/barang_keluar_detail_dt/{id}', [LaporanController::class, 'barang_keluar_detail_dt'])->name('barang_keluar_detail_dt');
    Route::get('/laporan/barang_masuk_detail_dt/{id}', [LaporanController::class, 'barang_masuk_detail_dt'])->name('barang_masuk_detail_dt');
    Route::get('/laporan/transaksi_lalu/{id}', [LaporanController::class, 'transaksi_lalu'])->name('transaksi_lalu');

    Route::get('/laporan/mutasi/{menu_id}', [MutasiController::class, 'index'])->name('mutasi');
    Route::get('/laporan/mutasi_dt', [MutasiController::class, 'mutasi_dt'])->name('mutasi_dt');





    // Route::get('/laporan_gudang_masuk/{menu_id}', [BarangMasukKeuanganController::class, 'index'])->name('laporan_gudang_masuk');
    // // // Route::get('/laporan_gudang_masuk_dt/{id}', [BarangMasukKeuanganController::class, 'laporan_gudang_masuk_dt'])->name('laporan_gudang_masuk_dt');


    // Master User
    Route::get('/log/{menu_id}', [MasterLogController::class, 'index'])->name('log');
    Route::get('/log_dt', [MasterLogController::class, 'log_dt'])->name('log_dt');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/proses_login', [LoginController::class, 'proses_login'])->name('proses_login');
});
