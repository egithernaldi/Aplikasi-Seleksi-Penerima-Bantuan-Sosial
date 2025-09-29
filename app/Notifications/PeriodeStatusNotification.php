<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PeriodeStatusNotification extends Notification
{
    use Queueable;

    public $periode;
    public $status;
    public $sender;

    public function __construct($periode, $status, User $sender = null)
    {
        $this->periode = $periode;
        $this->status = $status;
        $this->sender = $sender;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $statuses = [
            'dibuat' => [
                'title' => 'Periode Baru Dibuat',
                'message' => "Periode {$this->periode->nama_periode} berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.",
                'url' => route('periode-kriteria', $this->periode->id),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Sekretaris Nagari','Kasi Kesejahteraan'],
            ],
            'kriteria_selesai' => [
                'title' => 'Kriteria Telah Diatur',
                'message' => "Kriteria untuk periode {$this->periode->nama_periode} telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong " . ($notifiable->korong->nama ?? ''),
                'url' => route('kandidat-show', $this->periode->id),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Wali Korong', 'Sekretaris Nagari'],
            ],
            'kandidat_diajukan' => [
                'title' => 'Pengajuan Kandidat',
                'message' => 'Wali Korong ' . ($this->sender?->korong->nama_korong ?? '-') . " telah mengajukan kandidat untuk periode {$this->periode->nama_periode}. Menunggu tanggapan dari Wali Nagari.",
                'url' => route('kandidat-detail', $this->periode->id),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Wali Nagari', 'Sekretaris Nagari'],
            ],
            'disetujui_nagari' => [
                'title' => 'Kandidat Disetujui',
                'message' => "Wali Nagari telah menanggapi kandidat untuk periode {$this->periode->nama_periode}. Menunggu penilaian oleh Wali Korong.",
                'url' => route('penilaian-show', $this->periode->id),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Wali Korong', 'Sekretaris Nagari'],
            ],
            'penilaian_selesai' => [
                'title' => 'Penilaian Selesai',
                'message' => "Penilaian telah selesai untuk periode {$this->periode->nama_periode}. Menunggu penetapan penerima oleh Wali Nagari.",
                'url' => route('penerima-bantuan-show', $this->periode->id),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Wali Nagari', 'Sekretaris Nagari'],
            ],
            'penerima_ditetapkan' => [
                'title' => 'Penerima Ditetapkan',
                'message' => "Penerima bantuan untuk periode {$this->periode->nama_periode} telah ditetapkan.",
                'url' => route('penerima-bantuan-show', [
                    'id' => $this->periode->id,
                ]),
                'icon' => 'solar:bell-bing-line-duotone',
                'role' => ['Kasi Kesejahteraan', 'Sekretaris Nagari', 'Wali Nagari', 'Wali Korong'],
            ],
        ];

        return $statuses[$this->status];
    }
}
