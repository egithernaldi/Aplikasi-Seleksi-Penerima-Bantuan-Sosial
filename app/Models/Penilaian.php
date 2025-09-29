<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;
    protected $table = 'penilaian';
    
    protected $fillable = ['id','id_kandidat','id_periode_kriteria', 'id_subkriteria', 'keterangan'];
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string

    public function kandidatPenerima()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat');
    }
    
    public function subkriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_subkriteria');
    }
    public function periodeKriteria()
    {
        return $this->belongsTo(PeriodeKriteria::class, 'id_periode_kriteria');
    }
}
