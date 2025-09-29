<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuotaKorong extends Model
{
    use HasFactory;
    
    protected $table = 'kuota_korong';
    protected $fillable = ['id','id_periode','id_korong','jumlah_kuota'];
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                // Buat ID string (misalnya, BAN-001)
                $latest = static::orderBy('id', 'desc')->first();
                $number = $latest ? (int) substr($latest->id, 4) + 1 : 1;
                $model->id = 'KTA-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }


    // Relasi dengan Korong
    public function korong()
    {
        return $this->belongsTo(Korong::class, 'id_korong');
    }

    // Relasi dengan Periode
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
}
