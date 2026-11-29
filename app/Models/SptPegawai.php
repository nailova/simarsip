<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SptPegawai extends Model
{
    protected $table = 'spt_pegawai';

    protected $fillable = [
        'spt_id',
        'pegawai_id',
    ];

    public function spt(): BelongsTo
    {
        return $this->belongsTo(Spt::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}