<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangKeluarDetail extends Model
{
    protected $table = 'barang_keluar_detail';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'id_barang_keluar',
        'no_bpm',
        'tanggal_keluar',
        'id_kategori',
        'nama_kategori',
        'id_barang',
        'kode_barang',
        'nama_barang',
        'jumlah',
        'satuan',
        'keterangan',
        'status',
        'id_karyawan',
        'nama_karyawan',
        'created_at',
        'updated_at',
    ];
}
