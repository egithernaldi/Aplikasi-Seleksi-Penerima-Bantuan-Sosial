<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTopsis extends Model
{
    use HasFactory;

    protected $table = 'hasil_topsis';
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string
    
    protected $fillable = [
        'id',
        'id_kandidat',
        'nilai_akhir',
        'rank',
        'solusi_ideal_positif',
        'solusi_ideal_negatif'
    ];

    // Relasi dengan Kandidat (one-to-one)
    public function kandidatPenerima()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat');
    }
}
