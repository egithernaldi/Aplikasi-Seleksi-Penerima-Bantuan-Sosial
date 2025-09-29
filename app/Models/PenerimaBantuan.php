<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaBantuan extends Model
{
    use HasFactory;
    protected $table = 'penerima_bantuan';
    
    protected $fillable = ['id','id_kandidat','nilai_saw', 'nilai_topsis', 'nilai_maut', 'nilai_gabungan', 'ranking', 'status_rekomendasi'];
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string

    public function kandidatPenerima()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat');
    }
}
