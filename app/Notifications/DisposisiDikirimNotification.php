<?php

namespace App\Notifications;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DisposisiDikirimNotification extends Notification
{
    use Queueable;

    protected $disposisi;

    public function __construct(Disposisi $disposisi)
    {
        $this->disposisi = $disposisi;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'disposisi_id' => $this->disposisi->id,
            'surat_masuk_id' => $this->disposisi->surat_masuk_id,
            'nomor_surat' => $this->disposisi->suratMasuk->nomor_surat,
            'perihal' => $this->disposisi->suratMasuk->perihal,
            'bidang_tujuan' => $this->disposisi->bidang_tujuan,
            'pesan' => 'Surat masuk dan disposisi baru telah dikirim kepada bidang Anda.',
        ];
    }
}