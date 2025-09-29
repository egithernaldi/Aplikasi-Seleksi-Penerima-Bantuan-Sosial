<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = ['id', 'nama_periode', 'tgl_mulai', 'tgl_selesai', 'kuota', 'status', 'id_bantuan'];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
    ];

    public $incrementing = false;  // Nonaktifkan asumsi auto-increment

    protected $keyType = 'string';  // Kunci utama bertipe string

    protected static function boot()
    {
        parent::boot();

        // Jalankan ketika model ini di-query (global scope untuk update status)
        static::addGlobalScope('updateStatusOtomatis', function (Builder $builder) {
            $builder->withoutGlobalScope('updateStatusOtomatis')->get()->each(function ($periode) {
                if ($periode->status === 'batal') {
                    return;  // Skip jika status batal
                }

                $tgl_Mulai = Carbon::parse($periode->tgl_mulai);
                $tgl_Selesai = Carbon::parse($periode->tgl_selesai);
                $today = Carbon::now();

                $newStatus = null;

                // Kondisi 1: Jika hari ini berada di antara tgl_mulai dan tgl_selesai
                if ($today->greaterThanOrEqualTo($tgl_Mulai) && $today->lessThanOrEqualTo($tgl_Selesai)) {
                    $newStatus = 'aktif';
                }
                // Kondisi 2: Jika hari ini sudah melewati tgl_selesai
                elseif ($today->greaterThan($tgl_Selesai)) {
                    $newStatus = 'selesai';
                }
                // Kondisi 3: Jika hari ini belum mencapai tgl_mulai
                elseif ($today->lessThan($tgl_Mulai)) {
                    $newStatus = 'proses';
                }

                // Update jika status berubah
                if ($newStatus && $periode->status !== $newStatus) {
                    $periode->timestamps = false;  // Tidak perlu update timestamp
                    $periode->status = $newStatus;
                    $periode->save();
                }
            });
        });
    }

    public function kandidatPenerima()
    {
        return $this->hasMany(Kandidat::class, 'id_periode');
    }

    public function kuotaKorong()
    {
        return $this->hasMany(KuotaKorong::class, 'id_periode');
    }

    public function PeriodeKriteria()
    {
        return $this->hasMany(PeriodeKriteria::class, 'id_periode');
    }

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class, 'id_bantuan');
    }

    public function arsipPenetap()
    {
        return $this->hasMany(ArsipPenetapBantuan::class, 'id_periode');
    }
}
