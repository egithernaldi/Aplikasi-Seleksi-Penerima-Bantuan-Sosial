<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    use HasFactory;

    protected $table = 'hasil_saw';
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string
    
    protected $fillable = [
        'id',
        'id_kandidat',
        'nilai_akhir',
        'rank'
    ];

    // Relasi dengan Kandidat (one-to-one)
    public function kandidatPenerima()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat');
    }
}