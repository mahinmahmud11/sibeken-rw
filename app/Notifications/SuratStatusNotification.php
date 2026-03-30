<?php

namespace App\Notifications;

use App\Models\Surat;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SuratStatusNotification extends Notification
{
    public function __construct(
        private Surat  $surat,
        private string $event,
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url   = route('surat.show', $this->surat);
        $jenis = $this->surat->jenis_surat_label;

        return match($this->event) {
            'pengajuan_baru' => (new MailMessage)
                ->subject("📄 Pengajuan Surat Baru — {$jenis}")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Ada pengajuan surat baru dari warga yang perlu diproses:")
                ->line("Jenis: **{$jenis}**")
                ->line("Pemohon: **{$this->surat->warga->nama_lengkap}**")
                ->action('Lihat Pengajuan', $url),

            'disetujui' => (new MailMessage)
                ->subject("✅ Pengajuan Surat Disetujui")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Pengajuan surat Anda telah disetujui oleh pengurus:")
                ->line("Jenis: **{$jenis}**")
                ->line("Status: **{$this->surat->status_config['label']}**")
                ->action('Lihat Detail', $url),

            'ditolak' => (new MailMessage)
                ->subject("❌ Pengajuan Surat Ditolak")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Mohon maaf, pengajuan surat Anda ditolak:")
                ->line("Jenis: **{$jenis}**")
                ->line("Alasan: **{$this->surat->catatan_penolakan}**")
                ->action('Lihat Detail', $url),

            default => (new MailMessage)->line("Status pengajuan surat Anda diperbarui."),
        };
    }

    public function toArray($notifiable): array
    {
        return [
            'surat_id' => $this->surat->id,
            'event'    => $this->event,
            'jenis'    => $this->surat->jenis_surat,
            'status'   => $this->surat->status,
            'url'      => route('surat.show', $this->surat),
        ];
    }
}
