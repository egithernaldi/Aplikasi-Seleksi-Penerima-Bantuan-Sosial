<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    use HasFactory;
    protected $table = 'bantuan';
    
    protected $fillable = ['id', 'nama_bantuan', 'besar_bantuan', 'satuan', 'keterangan'];

    public $incrementing = false; // Nonaktifkan asumsi auto-increment
    protected $keyType = 'string'; // Kunci utama bertipe string

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                // Buat ID string (misalnya, BAN-001)
                $latest = static::orderBy('id', 'desc')->first();
                $number = $latest ? (int) substr($latest->id, 4) + 1 : 1;
                $model->id = 'BAN-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function periode()
    {
        return $this->hasMany(Periode::class, 'id_bantuan');
    }
}