<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;

    protected $table = 'kandidat_penerima';
    protected $primaryKey = 'id'; // default
    public $incrementing = false; // wajib jika id bukan integer auto-increment
    protected $keyType = 'string'; // supaya ID string bisa dipakai sebagai primary key

    protected $fillable = [
        'id',
        'nik',
        'id_periode',
        'status',
        'keterangan',
    ];
    
    
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'nik'); 
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_kandidat');
    }
    public function hasilSaw()
    {
        return $this->hasOne(HasilSaw::class, 'id_kandidat');
    }
    public function hasilTopsis()
    {
        return $this->hasOne(HasilTopsis::class, 'id_kandidat');
    }
    public function penerimaBantuan()
    {
        return $this->hasOne(PenerimaBantuan::class, 'id_kandidat');
    }
}
