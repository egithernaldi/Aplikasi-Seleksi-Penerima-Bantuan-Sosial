<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Korong extends Model
{
    use HasFactory;

    protected $table = 'korong';
    public $incrementing = false;  // wajib jika id bukan integer auto-increment
    protected $keyType = 'string';  // supaya ID string bisa dipakai sebagai primary key

    protected $fillable = [
        'id',
        'nama_korong',
        'keterangan'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                // Buat ID string (misalnya, KOR-001)
                $latest = static::orderBy('id', 'desc')->first();
                $number = $latest ? (int) substr($latest->id, 4) + 1 : 1;
                $model->id = 'KOR-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relasi dengan Users
    public function users()
    {
        return $this->hasMany(User::class, 'id_korong');
    }

    // Relasi dengan Warga
    public function warga()
    {
        return $this->hasMany(Warga::class, 'id_korong');
    }

    // Relasi dengan KuotaKorong
    public function kuotaKorong()
    {
        return $this->hasMany(KuotaKorong::class, 'id_korong');
    }

    public function arsipPenetapan()
    {
        return $this->hasMany(ArsipPenetapBantuan::class, 'id_korong');
    }
    
}
