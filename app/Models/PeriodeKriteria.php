<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodeKriteria extends Model
{
    use HasFactory;
    protected $table = 'periode_kriteria';
    protected $primaryKey = 'id'; // default
    public $incrementing = false; // wajib jika id bukan integer auto-increment
    protected $keyType = 'string'; // supaya ID string bisa dipakai sebagai primary key
    protected $fillable = ['id','id_kriteria', 'id_periode', 'bobot','kode_kriteria'];

    

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id');
    }
    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id');
    }
}
