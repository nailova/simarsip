<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Disposisi;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'pengirim',
        'alamat_pengirim',
        'perihal',
        'sifat_surat',
        'klasifikasi',
        'file_surat',
        'status',
        'keterangan',
        'status_pimpinan',
        'arahan_pimpinan',
        'bidang_tujuan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_diterima' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function disposisis()
    {
        return $this->hasMany(Disposisi::class);
    }
}