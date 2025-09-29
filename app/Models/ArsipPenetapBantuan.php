<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ArsipPenetapBantuan extends Model
{
    use HasFactory;

    protected $table = 'arsip_penetap_bantuan';
    protected $primaryKey = 'id'; // default
    public $incrementing = false; // wajib jika id bukan integer auto-increment
    protected $keyType = 'string'; // supaya ID string bisa dipakai sebagai primary key

    protected $fillable = [
        'id',
        'id_periode',
        'id_wali_korong',
        'id_korong',
        'id_wali_nagari',
        'no_surat',
    ];
     // Relasi ke tabel users (wali nagari)
     public function waliNagari()
     {
         return $this->belongsTo(User::class, 'id_wali_nagari');
     }
 
     // Relasi ke tabel users (wali korong)
     public function waliKorong()
     {
         return $this->belongsTo(User::class, 'id_wali_korong');
     }
 
     // Relasi ke periode bantuan
     public function periode()
     {
         return $this->belongsTo(Periode::class, 'id_periode');
     }
     // Relasi ke korong
    public function korong()
    {
        return $this->belongsTo(Korong::class, 'id_korong');
    }
}
