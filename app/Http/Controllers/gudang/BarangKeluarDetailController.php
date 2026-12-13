<?php

namespace App\Http\Controllers\gudang;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Barang;
use App\Models\BarangKategori;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarDetail;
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

class BarangKeluarDetailController extends Controller
{
    public function index($id_bpm, $id)
    {
        $menu_id = $id;
        $id_bpm = $id_bpm;
        $bpm = BarangKeluar::where('id', $id_bpm)->first();
        // dd($menu_id);
        $user = Auth::user();
        $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
        $kategori = BarangKategori::where('id_proyek', $user->id_proyek)->get();
        $parent = HakAkses::where('id_jabatan', $karyawan->id_jabatan)
            ->with('Menu.Children')
            ->orderBy('nama_menu')
            ->get();
        return view('gudang/barang_keluar/detail', compact(
            'parent',
            'menu_id',
            'id_bpm',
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
    public function create(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'menu_id' => 'required',
                'id_barang_keluar' => 'required',
                'no_bpm' => 'required',
                'tanggal_keluar' => 'required',
                'id_kategori' => 'required',
                'id_barang' => 'required',
                'jumlah' => 'required',
                'keterangan' => 'required',
            ];

            $messages = [
                'menu_id.required' => 'Menu wajib diisi',
                'id_barang_keluar.required' => 'Barang keluar wajib diisi',
                'no_bpm.required' => 'Nomor BPM wajib diisi',
                'tanggal_keluar.required' => 'Tanggal keluar wajib diisi',
                'id_kategori.required' => 'Kategori barang wajib diisi',
                'id_barang.required' => 'Barang wajib diisi',
                'jumlah.required' => 'Jumlah barang wajib diisi',
                'keterangan.required' => 'Keterangan wajib diisi',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 400,
                    'errors' => $validator->errors(),
                ]);
            }
            $user = Auth::user();
            $menu = Menu::where('id', $request->menu_id)->first();
            $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
            $kode = Uuid::uuid4();

            $barang = Barang::where('id', $request->id_barang)->first();
            $kategori = BarangKategori::where('id', $request->id_kategori)->first();

            BarangKeluarDetail::create([
                'id' => $kode,
                'id_barang_keluar' => $request->id_barang_keluar,
                'tanggal_keluar' => $request->tanggal_keluar,

                'id_kategori' => $kategori->id,
                'nama_kategori' => $kategori->nama_kategori,

                'kode_barang' => $barang->kode_barang,
                'id_barang' => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'satuan' => $barang->satuan,
                'no_bpm' => $request->no_bpm,
                'jumlah' => $request->jumlah,

                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'keterangan' => $request->keterangan,
                'status' => 1,
                'created_at' => now(),
            ]);

            Log::create([
                'id' => Uuid::uuid4(),
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'aksi' => 'CREATE',
                'deskripsi' => 'Menambah barang baru ',
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'id_tabel_baru' => $kode,
                'nama_tabel' => 'barang_keluar_detail',
                'id_tabel_lama' => null,
                'keterangan' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil disimpan',
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function barang_keluar_detail_dt($id)
    {
        $user = Auth::user();
        $data = BarangKeluarDetail::where('id_barang_keluar', $id)
            ->get();


        return DataTables::of($data)
            ->addColumn('tanggal_keluar', function ($row) {
                $tgl = Carbon::parse($row->tanggal_keluar)->format('d-m-Y');
                return $tgl;
            })
            ->addColumn('jumlah', function ($row) {
                $jumlah = rtrim(rtrim(number_format($row->jumlah ?? 0, 3, ',', '.'), '0'), ',');
                return $jumlah;
            })
            ->addColumn('aksi', function ($row) {
                $action = '
                            <button class="btn btn-warning m-1" id="btn_update_datatable"
                                data-id="' . $row->id . '"
                                data-tanggal_keluar="' . $row->tanggal_keluar . '"
                                data-nama_kategori="' . $row->nama_kategori . '"
                                data-nama_barang="' . $row->nama_barang . '"
                                data-jumlah="' . $row->jumlah . '"
                                data-keterangan ="' . $row->keterangan  . '">
                                 <i class="bi bi-pencil"></i></button>';
                $btn = $action . '<button id="btn_delete_datatable" class="btn btn-danger m-1" data-id="' . $row->id . '"><i class="bi bi-trash"></i></button>';
                return $btn;
            })
            ->rawColumns([
                'aksi',
                'tanggal_keluar',
            ])
            ->make(true);
    }
    public function selesai_ttd(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'id_bpm' => 'required',
                'signature' => [
                    'required',
                    'string',
                    'regex:/\Adata:image\/png;base64,[A-Za-z0-9+\/]+={0,2}\z/',
                ],
                'menu_id' => 'required|uuid|exists:master_menu,id',

            ];
            $messages = [
                'id_bpm.required' => 'id BPM wajib diisi',
                'signature.required' => 'Tanda tangan wajib diisi',
                'signature.string' => 'Format tanda tangan tidak valid',
                'signature.regex' => 'Format tanda tangan tidak valid',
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
            $area = Area::where('id', $karyawan->id_area)->first();
            $proyek = Proyek::where('id', $user->id_proyek)->first();

            // dd($karyawan);
            $bpm = BarangKeluar::where('id', $request->id_bpm)->first();
            $detail = BarangKeluarDetail::where('id_barang_keluar', $request->id_bpm)
                ->doesntExist();
            // dd($detail);

            if ($detail) {
                return response()->json([
                    'status' => false,
                    'message' => 'Barang keluar masih belum diisi!'
                ], 402);
            }
            if ($bpm->ttd_karyawan) {
                $oldSignaturePath = 'signatures/' . basename($bpm->ttd_karyawan);
                if (Storage::disk('public')->exists($oldSignaturePath)) {
                    Storage::disk('public')->delete($oldSignaturePath);
                }
            }
            $image = $request->signature;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);

            // nama file
            $fileName = 'signature_' . time() . '.png';
            // dd($fileName);
            // simpan ke storage
            Storage::disk('public')->put(
                'signatures/' . $fileName,
                base64_decode($image)
            );

            $bpm->update([
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'ttd_karyawan' => $fileName,

                'id_atasan1' => $karyawan->id,
                'nama_atasan1' => $karyawan->nama_karyawan,
                'ttd_atasan1' => $fileName,
                'status_atasan1' => 1,

                'status' => 1,

                'id_area' => $area->id,
                'nama_area' => $area->nama_area,

                'id_proyek' => $proyek->id,
                'nama_proyek' => $proyek->nama_proyek,
                'updated_at' => now(),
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
                'data' => $request->menu_id
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function delete(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'id_barang_keluar_delete' => 'required',
                'menu_id' => 'required|uuid|exists:master_menu,id',

            ];
            $messages = [
                'id_bpm_delete.required' => 'Terjadi kesalahan',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 400,
                    'errors' => $validator->errors(),
                ]);
            }

            $barang_keluar = BarangKeluarDetail::where('id', $request->id_barang_keluar_delete)->first();
            $user = Auth::user();
            $menu = Menu::where('id', $request->menu_id)->first();
            $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
            Log::create([
                'id' => Uuid::uuid4(),
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'aksi' => 'DELETE',
                'deskripsi' => 'Menghapus barang keluar ' . $barang_keluar->no_barang_keluar,
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'nama_tabel' => 'barang_keluar_detail',
                'id_tabel_lama' => $barang_keluar->id,
                'keterangan' => 'success',
            ]);

            $barang_keluar->delete();

            return response()->json([
                'success' => true,
                'message' => 'No. BPM berhasil disimpan',
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function update(Request $request)
    {
        // dd($request->all());
        try {
            $rules = [
                'menu_id' => 'required',
                'id_barang_keluar_detail' => 'required|exists:barang_keluar_detail,id',
                'jumlah' => 'required',
                'keterangan' => 'required',
            ];

            $messages = [
                'menu_id.required' => 'Menu wajib diisi',
                'jumlah.required' => 'Jumlah barang wajib diisi',
                'keterangan.required' => 'Keterangan wajib diisi',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'code' => 400,
                    'errors' => $validator->errors(),
                ]);
            }
            $user = Auth::user();
            $menu = Menu::where('id', $request->menu_id)->first();
            $karyawan = Karyawan::where('id', $user->id_karyawan)->first();
            $detail = BarangKeluarDetail::where('id', $request->id_barang_keluar_detail)->firstOrFail();

            $detail->update([
                'tanggal_keluar' => $request->tanggal_keluar,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'updated_at' => now(),
            ]);
            Log::create([
                'id' => Uuid::uuid4(),
                'id_karyawan' => $karyawan->id,
                'nama_karyawan' => $karyawan->nama_karyawan,
                'aksi' => 'UPDATE',
                'deskripsi' => 'Update data barang keluar ',
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'id_tabel_baru' =>  $request->id_barang_keluar_detail,
                'nama_tabel' => 'barang_keluar_detail',
                'id_tabel_lama' => null,
                'keterangan' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil disimpan',
            ], 201);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}
