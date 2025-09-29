<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    use HasFactory;
    protected $table = 'kriteria';
    protected $fillable = ['id', 'nama_kriteria', 'jenis'];
    
    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                // Buat ID string (misalnya, Kri-001)
                $latest = static::orderBy('id', 'desc')->first();
                $number = $latest ? (int) substr($latest->id, 4) + 1 : 1;
                $model->id = 'Kri-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }



    public function subKriteria(): HasMany
    {
        return $this->hasMany(SubKriteria::class, 'id_kriteria', 'id');
    }
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_kriteria');
    }
    public function periodekriteria()
    {
        return $this->hasMany(PeriodeKriteria::class, 'id_kriteria');
    }
}
