<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Spt extends Model
{
    protected $table = 'spt';

    protected $fillable = [
    'nomor_spt',
    'tanggal_spt',
    'dasar_spt',
    'tujuan_tugas',
    'melapor_kepada',
    'maksud_tugas',
    'tempat_tugas',
    'tanggal_mulai',
    'tanggal_selesai',
    'file_spt',
    'status',
    'dibuat_oleh',
    'keterangan',
    'bidang',
];

    protected $casts = [
        'tanggal_spt' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function pegawais(): BelongsToMany
{
    return $this->belongsToMany(
        Pegawai::class,
        'spt_pegawai',
        'spt_id',
        'pegawai_id'
    );
}
}