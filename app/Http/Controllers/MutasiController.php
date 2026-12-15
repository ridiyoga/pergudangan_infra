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
        return view('master/barang/index', compact('parent', 'kategori', 'menu_id'));
    }

    public function barang_dt()
    {
        $user = Auth::user();
        $data = Barang::where('id_proyek', $user->id_proyek)->get();


        return DataTables::of($data)
            ->addColumn('aksi', function ($row) {
                $action = '
                            <button class="btn btn-warning m-1" id="btn_update_datatable"
                                data-id="' . $row->id . '"
                                data-satuan="' . $row->satuan . '"
                                data-kode_barang="' . $row->kode_barang . '"
                                data-nama_barang="' . $row->nama_barang . '"
                                data-id_kategori="' . $row->id_kategori . '">
                                 <i class="bi bi-pencil"></i></button>';
                // $btn = $action . '<button id="btn_delete_datatable" class="btn btn-danger m-1" data-id="' . $row->id . '"><i class="bi bi-trash"></i></button>';
                return $action;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }
}
