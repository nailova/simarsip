<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposisi extends Model
{
    protected $table = 'disposisis';

protected $fillable = [
    'surat_masuk_id',
    'bidang_tujuan',
    'arahan',
    'status',
    'status_persetujuan',
    'disetujui_oleh',
    'disetujui_at',
    'status_pengiriman',
    'tanggal_dikirim',
];
protected $casts = [
    'disetujui_at' => 'datetime',
];

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }
}