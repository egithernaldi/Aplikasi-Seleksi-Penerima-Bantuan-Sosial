<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;
    protected $table = 'warga';
    
    protected $primaryKey = 'nik'; // Menetapkan primary key ke nik
    public $incrementing = false; // Menonaktifkan auto-increment karena nik bukan integer
    protected $fillable = ['nama', 'nik', 'alamat', 'jekel', 'foto', 'tgl_lahir', 'tmp_lahir', 'telepon', 'no_kk', 'id_korong', 'status'];
    
    public function korong()
    {
        return $this->belongsTo(Korong::class, 'id_korong');
    }

    public function kandidatPenerima()
    {
        return $this->hasMany(Kandidat::class, 'nik');
    }
}
