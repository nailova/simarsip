<?php

namespace App\Notifications;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiBaruNotification extends Notification
{
    use Queueable;

    protected $disposisi;

    public function __construct(Disposisi $disposisi)
    {
        $this->disposisi = $disposisi;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Disposisi Surat Masuk Menunggu Persetujuan')
            ->greeting('Halo ' . ($notifiable->nama ?? 'Pimpinan') . ',')
            ->line('Terdapat disposisi surat masuk yang menunggu persetujuan Anda.')
            ->line('Nomor Surat: ' . $this->disposisi->suratMasuk->nomor_surat)
            ->line('Perihal: ' . $this->disposisi->suratMasuk->perihal)
            ->line('Bidang Tujuan: ' . $this->disposisi->bidang_tujuan)
            ->action('Buka SIMARSIP', url('/surat-masuk'))
            ->line('Silakan periksa dan berikan persetujuan disposisi.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'disposisi_id' => $this->disposisi->id,
            'surat_masuk_id' => $this->disposisi->surat_masuk_id,
            'nomor_surat' => $this->disposisi->suratMasuk->nomor_surat,
            'perihal' => $this->disposisi->suratMasuk->perihal,
            'bidang_tujuan' => $this->disposisi->bidang_tujuan,
            'pesan' => 'Disposisi surat masuk menunggu persetujuan Anda.',
        ];
    }
}