<?php

namespace App\Http\Controllers\komersial;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\BarangMasuk;
use App\Models\BarangMasukDetail;
use App\Models\Menu;
use App\Models\Jabatan;
use App\Models\HakAkses;
use App\Models\Karyawan;
use App\Models\Log;
use App\Models\Proyek;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\Facades\DataTables;

class BarangMasukKomersialController extends Controller
{
    public function index($id)
    {
        $user = Auth::user();
        $menu_id = $id;
        $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
        $parent = HakAkses::where('id_jabatan', $karyawan->id_jabatan)
            ->with('Menu.Children')
            ->orderBy('nama_menu')
            ->get();
        return view('komersial/barang_masuk_komersial/index', compact('parent', 'menu_id'));
    }
    public function barang_masuk_komersial_dt($id)
    {
        $user = Auth::user();
        $data = BarangMasuk::where('status', 2)->where('id_proyek', $user->id_proyek)->get();
        // dd($id);

        return DataTables::of($data)
            ->addColumn('aksi', function ($row) use ($id) {
                $see = '<a href="' . url("/komersial/barang_masuk_komersial_detail/{$row->id}/{$id}") . '"
                            class="btn btn-info m-1"
                            data-id="{$row->id}">
                            <i class="bi bi-database-down"></i>
                        </a>';
                return $see;
            })
            ->addColumn('status', function ($row) use ($id) {
                if ($row->status == 3) {

                    return '<span class="badge bg-success p-2">DISETUJUI KOMERSIAL</span>';
                } else {
                    return '<span class="badge bg-secondary p-2">BELUM TTD KOMERSIAL</span>';
                }
            })

            ->rawColumns([
                'aksi',
                'status',
                'harga',
            ])
            ->make(true);
    }
    public function barang_masuk_komersial_dt2($id)
    {
        // dd($request->all());
        // dd($start, $end);
        $user = Auth::user();
        $data = BarangMasuk::where('status', 3)
            ->where('id_proyek', $user->id_proyek)
            ->get();
        // dd($id);

        return DataTables::of($data)
            ->addColumn('aksi', function ($row) use ($id) {
                $see = '<a href="' . url("/komersial/barang_masuk_komersial_detail/{$row->id}/{$id}") . '"
                            class="btn btn-info m-1"
                            data-id="{$row->id}">
                            <i class="bi bi-database-down"></i>
                        </a>';
                return $see;
            })
            ->addColumn('status', function ($row) use ($id) {
                if ($row->status == 3) {
                    return '<span class="badge bg-success p-2">DITANDATANGANI KOMERSIAL</span>';
                } else {
                    return '<span class="badge bg-secondary p-2">BELUM DITANDATANGANI</span>';
                }
            })
            ->addColumn('ttd_karyawan', function ($row) {

                if (!$row->ttd_atasan3) {
                    return '-';
                }

                $signature = asset('storage/signatures/' . basename($row->ttd_atasan3));

                return '<img src="' . $signature . '"
                        style="
                            max-width: 120px;
                            max-height: 60px;
                            width: auto;
                            height: auto;
                            object-fit: contain;
                            display: block;
                            margin: auto;
                        ">';
            })->addColumn('ttd_atasan3', function ($row) {

                if (!$row->ttd_atasan3) {
                    return '-';
                }

                $signature = asset('storage/signatures/' . basename($row->ttd_atasan3));

                return '<img src="' . $signature . '"
                        style="
                            max-width: 120px;
                            max-height: 60px;
                            width: auto;
                            height: auto;
                            object-fit: contain;
                            display: block;
                            margin: auto;
                        ">';
            })
            ->addColumn('waktu_atasan3', function ($row) use ($id) {
                $waktu_atasan3 = Carbon::parse($row->waktu_atasan3)->format('d-m-Y H:i:s');
                return $waktu_atasan3;
            })

            ->rawColumns([
                'status',
                'aksi',
                'ttd_karyawan',
                'ttd_atasan3',
                'waktu_atasan3',
            ])
            ->make(true);
    }
    public function barang_masuk_komersial_dt3(Request $request, $id)
    {
        // dd($request->all());
        $start = Carbon::parse($request->start_date)->format('Y-m-d');
        $end = Carbon::parse($request->end_date)->format('Y-m-d');


        $user = Auth::user();
        $data = BarangMasuk::where('status', 4)
            ->where('id_proyek', $user->id_proyek)
            ->whereBetween('tanggal_masuk', array($start, $end))
            ->get();
        // dd($id);

        return DataTables::of($data)
            ->addColumn('aksi', function ($row) use ($id) {
                $see = '<a href="' . url("/keuangan/barang_masuk_keuangan_detail/{$row->id}/{$id}") . '"
                            class="btn btn-info m-1"
                            data-id="{$row->id}">
                            <i class="bi bi-database-down"></i>
                        </a>';
                $action = $see . '<a href="' . url("/keuangan/keuangan_cetak_pdf/{$row->id}/") . '"
                            class="btn btn-danger m-1"
                            data-id="{$row->id}">
                           PDF
                        </a>';
                return $action;
            })
            ->addColumn('status', function ($row) use ($id) {
                if ($row->status == 4) {
                    return '<span class="badge bg-success p-2">DITANDATANGANI KEUANGAN</span>';
                } else {
                    return '<span class="badge bg-secondary p-2">BELUM DITANDATANGANI</span>';
                }
            })->addColumn('ttd_atasan4', function ($row) {

                if (!$row->ttd_atasan4) {
                    return '-';
                }

                $signature = asset('storage/signatures/' . basename($row->ttd_atasan4));

                return '<img src="' . $signature . '"
                        style="
                            max-width: 120px;
                            max-height: 60px;
                            width: auto;
                            height: auto;
                            object-fit: contain;
                            display: block;
                            margin: auto;
                        ">';
            })
            ->addColumn('waktu_atasan4', function ($row) use ($id) {
                $waktu_atasan4 = Carbon::parse($row->waktu_atasan4)->format('d-m-Y H:i:s');
                return $waktu_atasan4;
            })

            ->rawColumns([
                'aksi',
                'status',
                'ttd_karyawan',
                'ttd_atasan4',
                'waktu_atasan4',
            ])
            ->make(true);
    }
}
