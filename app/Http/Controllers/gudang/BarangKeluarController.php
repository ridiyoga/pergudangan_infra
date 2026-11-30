<?php

namespace App\Http\Controllers\gudang;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarDetail;
use App\Models\Menu;
use App\Models\Jabatan;
use App\Models\HakAkses;
use App\Models\Karyawan;
use App\Models\Log;
use App\Models\Proyek;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\Facades\DataTables;

class BarangKeluarController extends Controller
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
        return view('gudang/barang_keluar/index', compact(
            'parent',
            'menu_id',
        ));
    }
    public function create(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'no_bpm' => 'required',
                'tanggal_keluar' => 'required',
                // 'signature' => [
                //     'required',
                //     'string',
                //     'regex:/\Adata:image\/png;base64,[A-Za-z0-9+\/]+={0,2}\z/',
                // ],
                'menu_id' => 'required|uuid|exists:master_menu,id',

            ];
            $messages = [
                'no_bpm.required' => 'No. BPM wajib diisi',
                'tanggal_keluar.required' => 'Tanggal keluar wajib diisi',
                // 'signature.required' => 'Tanda tangan wajib diisi',
                // 'signature.string' => 'Format tanda tangan tidak valid',
                // 'signature.regex' => 'Format tanda tangan tidak valid',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 400,
                    'errors' => $validator->errors(),
                ]);
            }
            $kode = Uuid::uuid4();


            $user = Auth::user();
            $menu = Menu::where('id', $request->menu_id)->first();
            $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
            $area = Area::where('id', $karyawan->id_area)->first();
            $proyek = Proyek::where('id', $user->id_proyek)->first();
            // dd($proyek);
            $kode = Uuid::uuid4();
            $bpm_unik = BarangKeluar::where('no_bpm', $request->no_bpm)
                ->where('id_proyek', $user->id_proyek)
                ->exists();
            if ($bpm_unik) {
                Log::create([
                    'id' => Uuid::uuid4(),
                    'id_karyawan' => $karyawan->id,
                    'nama_karyawan' => $karyawan->nama_karyawan,
                    'aksi' => 'CREATE',
                    'deskripsi' => 'Tertolak karena NO. BPM tidak unik ' . $request->no_bpm,
                    'id_menu' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'id_tabel_baru' => $kode,
                    'nama_tabel' => 'barang_keluar',
                    'id_tabel_lama' => null,
                    'keterangan' => 'failed',
                ]);
                return response()->json([
                    'status' => false,
                    'message' => 'No. BPM sudah digunakan dalam proyek ini!'
                ], 422);
            }
            // dd($area);
            // $image = $request->signature;
            // $image = str_replace('data:image/png;base64,', '', $image);
            // $image = str_replace(' ', '+', $image);

            // $fileName = 'signature_' . time() . '.png';
            // // dd($fileName);
            // // simpan ke storage
            // Storage::disk('public')->put(
            //     'signatures/' . $fileName,
            //     base64_decode($image)
            // );
            BarangKeluar::create([
                'id' => $kode,
                'no_bpm' => $request->no_bpm,

                'tanggal_keluar' => $request->tanggal_keluar,

                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                // 'ttd_karyawan' => $fileName,


                'id_atasan1' => $karyawan->id,
                'nama_atasan1' => $karyawan->nama_karyawan,
                // 'ttd_atasan1' => $fileName,
                'status_atasan1' => 1,
                'waktu_atasan1' => now(),

                'id_area' => $area->id,
                'nama_area' => $area->nama_area,

                'id_proyek' => $proyek->id,
                'nama_proyek' => $proyek->nama_proyek,
                'created_at' => now(),
            ]);

            Log::create([
                'id' => Uuid::uuid4(),
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'aksi' => 'CREATE',
                'deskripsi' => 'Menambah BPM baru ' . $request->no_bpm,
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'id_tabel_baru' => $kode,
                'nama_tabel' => 'barang_keluar',
                'id_tabel_lama' => null,
                'keterangan' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'No. BPM berhasil disimpan',
                'id_bpm' => $kode,
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function barang_keluar_dt($id)
    {

        $user = Auth::user();
        $data = BarangKeluar::where(function ($query) {
            $query->whereNull('status')
                ->orWhere('status', 1);
        })
            ->where('id_proyek', $user->id_proyek)
            ->whereDate('created_at', today())
            ->get();
        // dd($id);

        return DataTables::of($data)
            ->addColumn('aksi', function ($row) use ($id) {
                $see = '<a href="' . url("/gudang/barang_keluar_detail/{$row->id}/{$id}") . '"
                            class="btn btn-info m-1"
                            data-id="{$row->id}">
                            <i class="bi bi-database-down"></i>
                        </a>';
                $update = $see . '<button class="btn btn-warning m-1" id="btn_update_datatable"
                                data-id="' . $row->id . '"
                                data-no_bpm="' . $row->no_bpm . '"
                                data-tanggal_keluar="' . $row->tanggal_keluar . '">
                                <i class="bi bi-pencil"></i></button>';
                $btn = $update . '<a href="' . url("/gudang/gudang_cetak_pdf/{$row->id}/") . '"
                            class="btn btn-danger m-1"
                            data-id="{$row->id}">
                           PDF
                        </a>';
                return $btn;
            })
            ->addColumn('status', function ($row) use ($id) {
                if ($row->status == 1) {
                    return '<span class="badge bg-success p-2">DITANDATANGANI KEPALA GUDANG</span>';
                } else {
                    return '<span class="badge bg-secondary p-2">BELUM DITANDATANGANI</span>';
                }
            })
            ->addColumn('ttd_karyawan', function ($row) {

                if (!$row->ttd_karyawan) {
                    return '-';
                }

                $signature = asset('storage/signatures/' . basename($row->ttd_karyawan));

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
            ->rawColumns([
                'aksi',
                'status',
                'ttd_karyawan'
            ])
            ->make(true);
    }
    public function barang_keluar_riwayat_dt(Request $request, $id)
    {
        // dd($request->all());
        $user = Auth::user();
        $data = BarangKeluar::where(function ($query) {
            $query->whereNull('status')
                ->orWhere('status', 1);
        })
            ->where('id_proyek', $user->id_proyek)
            ->whereBetween('tanggal_keluar', [$request->start_date, $request->end_date])
            ->get();

        return DataTables::of($data)
            ->addColumn('aksi', function ($row) use ($id) {
                $see = '<a href="' . url("/gudang/barang_keluar_detail/{$row->id}/{$id}") . '"
                            class="btn btn-info m-1"
                            data-id="{$row->id}">
                            <i class="bi bi-database-down"></i>
                        </a>';
                $update = $see . '<button class="btn btn-warning m-1" id="btn_update_datatable"
                                data-id="' . $row->id . '"
                                data-no_bpm="' . $row->no_bpm . '"
                                data-tanggal_keluar="' . $row->tanggal_keluar . '">
                                <i class="bi bi-pencil"></i></button>';
                $btn = $update . '<a href="' . url("/gudang/gudang_cetak_pdf/{$row->id}/") . '"
                            class="btn btn-danger m-1"
                            data-id="{$row->id}">
                           PDF
                        </a>';
                return $btn;
            })
            ->addColumn('status', function ($row) use ($id) {
                if ($row->status == 1) {
                    return '<span class="badge bg-success p-2">DITANDATANGANI KEPALA GUDANG</span>';
                } else {
                    return '<span class="badge bg-secondary p-2">BELUM DITANDATANGANI</span>';
                }
            })
            ->addColumn('ttd_karyawan', function ($row) {

                if (!$row->ttd_karyawan) {
                    return '-';
                }

                $signature = asset('storage/signatures/' . basename($row->ttd_karyawan));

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
            ->rawColumns([
                'aksi',
                'status',
                'ttd_karyawan'
            ])
            ->make(true);
    }

    public function update(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'id_bpm_update' => 'required|exists:barang_keluar,id',
                'no_bpm' => 'required',
                'menu_id' => 'required|uuid|exists:master_menu,id',

            ];
            $messages = [
                'no_bpm.required' => 'No. BPM wajib diisi',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 400,
                    'errors' => $validator->errors(),
                ]);
            }
            $user = Auth::user();
            $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
            $menu = Menu::where('id', $request->menu_id)->first();
            $bpm_unik = BarangKeluar::where('no_bpm', $request->no_bpm)
                ->where('id_proyek', $user->id_proyek)
                ->where('id', '!=', $request->id_bpm_update)
                ->exists();
            // dd($bpm_unik);
            if ($bpm_unik) {
                Log::create([
                    'id' => Uuid::uuid4(),
                    'id_karyawan' => $karyawan->id,
                    'nama_karyawan' => $karyawan->nama_karyawan,
                    'aksi' => 'UPDATE',
                    'deskripsi' => 'Tertolak karena tidak unik ' . $request->no_bpm,
                    'id_menu' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'nama_tabel' => 'barang_bpm',
                    'id_tabel_lama' => null,
                    'keterangan' => 'failed',
                ]);

                return response()->json([
                    'status' => false,
                    'message' => 'No. BPM sudah digunakan dalam proyek ini!'
                ], 422);
            }
            // dd($karyawan);
            $bpm = BarangKeluar::where('id', $request->id_bpm_update)->first();
            $bpm->update([
                'no_bpm' => $request->no_bpm,
                'tanggal_keluar' => $request->tanggal_keluar,
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'updated_at' => now(),
            ]);
            BarangKeluarDetail::where('id_barang_keluar', $request->id_bpm_update)->update([
                'no_bpm' => $request->no_bpm,
                'tanggal_keluar' => $request->tanggal_keluar,
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
            ]);
            Log::create([
                'id' => Uuid::uuid4(),
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'aksi' => 'UPDATE',
                'deskripsi' => 'Mengupdate BPM ' . $request->no_bpm,
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'nama_tabel' => 'barang_keluar',
                'id_tabel_lama' => null,
                'keterangan' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'No. BPM berhasil disimpan',
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function gudang_cetak_pdf($id)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
        $bpm = BarangKeluar::with('BarangKeluarDetail')->where('id', $id)->first();
        $total_harga = BarangKeluarDetail::where('id_barang_keluar', $bpm->id)
            ->sum('harga');
        $proyek = Proyek::where('id', $user->id_proyek)->first();
        return view('gudang/barang_keluar/cetak_pdf', [
            'user' => $user,
            'karyawan' => $karyawan,
            'bpm' => $bpm,
            'proyek' => $proyek,
            'total_harga' => $total_harga,
        ]);
    }
}
