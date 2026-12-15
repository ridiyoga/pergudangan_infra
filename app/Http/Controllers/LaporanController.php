<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Barang;
use App\Models\BarangKategori;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarDetail;
use App\Models\BarangMasukDetail;
use App\Models\Menu;
use App\Models\HakAkses;
use App\Models\Karyawan;
use App\Models\Log;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\Facades\DataTables;

class LaporanController extends Controller
{
    public function cut_off($id)
    {
        $menu_id = $id;
        // dd($menu_id);
        $user = Auth::user();
        $bpm = BarangKeluar::where('id_proyek', $user->id_proyek)->first();
        $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
        $kategori = BarangKategori::where('id_proyek', $user->id_proyek)->get();
        $parent = HakAkses::where('id_jabatan', $karyawan->id_jabatan)
            ->with('Menu.Children')
            ->orderBy('nama_menu')
            ->get();
        return view('laporan/cut_off', compact(
            'parent',
            'menu_id',
            'bpm',
            'kategori',
        ));
    }
    public function get_barang($id_kategori)
    {
        // dd($id_kategori);
        $get_barang = Barang::where('id_kategori', $id_kategori)->orderBy('nama_barang', 'ASC')->get();
        // dd($get_barang);
        echo "<option value=''>Pilih Barang...</option>";
        foreach ($get_barang as $barang) {
            echo "<option value='$barang->id'>$barang->kode_barang - $barang->nama_barang ($barang->satuan)</option>";
        }
    }

    public function barang_keluar_detail_dt(Request $request, $id)
    {

        $user = Auth::user();
        $data = BarangKeluarDetail::whereBetween('tanggal_keluar', [$request->start_date, $request->end_date])
            // ->where('id_proyek', $user->id_proyek)
            ->where('id_barang', $request->id_barang)
            ->get();
        $total_keluar = number_format($data->sum('jumlah') ?? 0, 2, ',', '.');
        // dd($data);

        return DataTables::of($data)
            ->addColumn('tanggal_keluar', function ($row) {
                $tgl = Carbon::parse($row->tanggal_keluar)->format('d-m-Y');
                return $tgl;
            })
            ->addColumn('jumlah', function ($row) {
                $jumlah = number_format($row->jumlah ?? 0, 2, ',', '.');
                return $jumlah;
            })
            ->rawColumns([
                'tanggal_keluar',
                'jumlah',
            ])
            ->with('total_keluar', $total_keluar)
            ->make(true);
    }
    public function barang_masuk_detail_dt(Request $request, $id)
    {
        $user = Auth::user();
        // dd($request->start_date, $request->end_date);
        $data = BarangMasukDetail::whereBetween('tanggal_masuk', [$request->start_date, $request->end_date])
            // ->where('id_proyek', $user->id_proyek)
            ->where('status', 4)
            ->where('id_barang', $request->id_barang)
            ->get();
        $total_masuk = number_format($data->sum('jumlah') ?? 0, 2, ',', '.');
        // dd($total_masuk);

        return DataTables::of($data)
            ->addColumn('tanggal_keluar', function ($row) {
                $tgl = Carbon::parse($row->tanggal_masuk)->format('d-m-Y');
                return $tgl;
            })
            ->addColumn('jumlah', function ($row) {
                $jumlah = number_format($row->jumlah ?? 0, 2, ',', '.');
                return $jumlah;
            })
            ->rawColumns([
                'tanggal_masuk',
                'jumlah',
            ])
            ->with('total_masuk', $total_masuk)
            ->make(true);
    }

    public function transaksi_lalu(Request $request)
    {
        // Periode Lalu
        $masuk_lalu = BarangMasukDetail::where('tanggal_masuk', '<', $request->start_date)
            ->where('status', 4)
            ->where('id_barang', $request->id_barang)
            ->sum('jumlah');

        $jumlah_masuk_lalu = number_format($masuk_lalu ?? 0, 2, ',', '.');

        $keluar_lalu = BarangKeluarDetail::where('tanggal_keluar', '<', $request->start_date)
            ->where('id_barang', $request->id_barang)
            ->sum('jumlah');

        $jumlah_keluar_lalu = number_format($keluar_lalu ?? 0, 2, ',', '.');

        $total_mentah_lalu = $masuk_lalu - $keluar_lalu;

        $total_lalu = number_format($total_mentah_lalu ?? 0, 2, ',', '.');
        // End Periode lalu

        // Periode sekarang
        $masuk_sekarang = BarangMasukDetail::whereBetween('tanggal_masuk', [$request->start_date, $request->end_date])
            ->where('status', 4)
            ->where('id_barang', $request->id_barang)
            ->sum('jumlah');

        $jumlah_masuk_sekarang = number_format($masuk_sekarang ?? 0, 2, ',', '.');

        $keluar_sekarang = BarangKeluarDetail::whereBetween('tanggal_keluar', [$request->start_date, $request->end_date])
            ->where('id_barang', $request->id_barang)
            ->sum('jumlah');

        $jumlah_keluar_sekarang = number_format($keluar_sekarang ?? 0, 2, ',', '.');

        $total_mentah_sekarang = $masuk_sekarang - $keluar_sekarang;

        $total_sekarang = number_format($total_mentah_sekarang ?? 0, 2, ',', '.');
        // End Periode sekarang
        // total lalu dan sekarang
        $qty_mentah = $total_mentah_lalu + $total_mentah_sekarang;
        // dd($qty_mentah);
        $qty = number_format($qty_mentah ?? 0, 2, ',', '.');

        // end total lalu dan sekarang

        return response()->json([
            'success' => true,
            'data' => [
                'masuk_periode_lalu' => $jumlah_masuk_lalu,
                'keluar_periode_lalu' => $jumlah_keluar_lalu,
                'selisih_periode_lalu' => $total_lalu,


                'masuk_periode_sekarang' => $jumlah_masuk_sekarang,
                'keluar_periode_sekarang' => $jumlah_keluar_sekarang,
                'selisih_periode_sekarang' => $total_sekarang,
                'qty' => $qty,
            ]
        ]);
    }
    public function cut_off_excel($start_date, $end_date, $id_barang, $menu_id)
    {
        // dd($start_date, $end_date, $id_barang);
        $start = Carbon::parse($start_date)->format('d-m-Y');
        $end = Carbon::parse($end_date)->format('d-m-Y');
        $barang = Barang::where('id', $id_barang)->first();
        return view('laporan/cut_off_excel', compact(
            'start',
            'end',
            'start_date',
            'end_date',
            'barang',
            'menu_id'
        ));
    }
}
