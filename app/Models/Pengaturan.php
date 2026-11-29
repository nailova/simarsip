<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
    'nama_instansi',
    'singkatan',
    'alamat',
    'telepon',
    'email',
    'website',
    'notif_surat_masuk',
    'notif_disposisi',
    'notif_spt',
    'notif_laporan',
];

 protected $casts = [
        'notif_surat_masuk' => 'boolean',
        'notif_disposisi'   => 'boolean',
        'notif_spt'         => 'boolean',
        'notif_laporan'     => 'boolean',
    ];
}