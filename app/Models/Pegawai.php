<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Spt;
class Pegawai extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'pangkat',
        'golongan',
        'unit_kerja',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function spts()
    {
        return $this->belongsToMany(
            Spt::class,
            'spt_pegawai',
            'pegawai_id',
            'spt_id'
        );
    }
}