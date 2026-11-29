<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = [
    'nomor_agenda',
    'nomor_surat',
    'tanggal_surat',
    'tujuan',
    'alamat_tujuan',
    'perihal',
    'sifat_surat',
    'klasifikasi',
    'file_surat',
    'status',
    'keterangan',
    'bidang',
    'created_by',

    // Template surat
    'isi_surat',
    'lampiran',
    'tembusan',
    'penandatangan',
    'jabatan_penandatangan',
];

    protected $casts = [
        'tanggal_surat' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}