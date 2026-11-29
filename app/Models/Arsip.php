<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $table = 'arsips';

    protected $fillable = [
        'nama_arsip',
        'jenis',
        'nomor_dokumen',
        'perihal',
        'tanggal_dokumen',
        'file',
        'keterangan',
        'bidang',
    ];
}