<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'no_bpm',
        'tanggal_keluar',

        'id_karyawan',
        'nama_karyawan',
        'ttd_karyawan',

        'id_atasan1',
        'nama_atasan1',
        'ttd_atasan1',
        'waktu_atasan1',
        'status_atasan1',
        'alasan_ditolak1',

        'status',

        'id_proyek',
        'nama_proyek',
        'id_area',
        'nama_area',

        'created_at',
        'updated_at',
    ];
    public function BarangMasukDetail(): HasMany
    {
        return $this->hasMany(BarangMasukDetail::class, 'id_barang_masuk', 'id');
    }
}
