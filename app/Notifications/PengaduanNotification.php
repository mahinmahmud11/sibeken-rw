<?php

namespace App\Notifications;

use App\Models\Pengaduan;
use App\Models\PengaduanTanggapan;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PengaduanNotification extends Notification
{
    public function __construct(
        private Pengaduan             $pengaduan,
        private string                $event,
        private ?PengaduanTanggapan   $tanggapan = null,
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url   = route('pengaduan.show', $this->pengaduan);
        $judul = $this->pengaduan->judul;

        return match($this->event) {
            'pengaduan_baru' => (new MailMessage)
                ->subject("📢 Pengaduan Baru — {$judul}")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Ada pengaduan baru dari warga yang perlu ditindaklanjuti:")
                ->line("**{$judul}**")
                ->line("Kategori: **{$this->pengaduan->kategori_config['label']}**")
                ->action('Lihat Pengaduan', $url),

            'tanggapan_baru' => (new MailMessage)
                ->subject("💬 Tanggapan Baru pada Pengaduan Anda")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Pengurus RW telah memberikan tanggapan pada pengaduan:")
                ->line("**{$judul}**")
                ->action('Lihat Tanggapan', $url),

            'selesai' => (new MailMessage)
                ->subject("✅ Pengaduan Telah Diselesaikan")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Pengaduan Anda telah ditandai selesai oleh pengurus RW:")
                ->line("**{$judul}**")
                ->line("Durasi penyelesaian: **{$this->pengaduan->durasi_penyelesaian}**")
                ->action('Lihat Detail', $url),

            default => (new MailMessage)->line("Status pengaduan Anda diperbarui."),
        };
    }

    public function toArray($notifiable): array
    {
        return [
            'pengaduan_id' => $this->pengaduan->id,
            'event'        => $this->event,
            'judul'        => $this->pengaduan->judul,
            'kategori'     => $this->pengaduan->kategori,
            'status'       => $this->pengaduan->status,
            'url'          => route('pengaduan.show', $this->pengaduan),
            'tanggapan_id' => $this->tanggapan?->id,
        ];
    }
}
