<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilMAUT extends Model
{
    protected $table = 'hasil_maut';
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Primary Key bertipe string
    
    protected $fillable = [
        'id',
        'id_kandidat',
        'hasil_akhir',
        'rank'
    ];

    // Relasi dengan Kandidat (one-to-one)
    public function kandidatPenerima()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat');
    }
}
