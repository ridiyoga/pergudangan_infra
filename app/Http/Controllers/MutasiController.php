<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKategori;
use App\Models\Menu;
use App\Models\HakAkses;
use App\Models\Karyawan;
use App\Models\Log;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\Facades\DataTables;

class MutasiController extends Controller
{
    public function index($id)
    {
        $menu_id = $id;
        $user = Auth::user();
        $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
        $parent = HakAkses::where('id_jabatan', $karyawan->id_jabatan)
            ->with('Menu.Children')
            ->orderBy('nama_menu')
            ->get();
        $kategori = BarangKategori::where('id_proyek', $user->id_proyek)->get();
        return view('laporan/mutasi', compact('parent', 'kategori', 'menu_id'));
    }

    public function mutasi_dt()
    {
        $user = Auth::user();
        $data = Barang::with('BarangKeluarDetail')
            ->with('BarangMasukDetail')
            ->with(['BarangMasukDetail' => function ($query) {
                $query->where('status', 4);
            }])
            ->where('id_proyek', $user->id_proyek)
            ->get();


        return DataTables::of($data)
            ->addColumn('total_masuk', function ($row) {
                $total_masuk_mentah =  $row->BarangMasukDetail?->sum('jumlah') ?? 0;
                $total_masuk = number_format($total_masuk_mentah ?? 0, 2, ',', '.');
                $row->masuk = $total_masuk_mentah;
                return $total_masuk;
            })
            ->addColumn('total_keluar', function ($row) {
                $total_keluar_mentah =  $row->BarangKeluarDetail?->sum('jumlah') ?? 0;
                $total_keluar = number_format($total_keluar_mentah ?? 0, 2, ',', '.');
                $row->keluar = $total_keluar_mentah;
                return $total_keluar;
            })
            ->addColumn('total_selisih', function ($row) {
                $total_selisih_mentah =  $row->masuk - $row->keluar;
                $total_selisih = number_format($total_selisih_mentah ?? 0, 2, ',', '.');
                return $total_selisih;
            })
            ->rawColumns([
                'total_masuk',
                'total_keluar',
                'total_selisih'
            ])
            ->make(true);
    }
}
