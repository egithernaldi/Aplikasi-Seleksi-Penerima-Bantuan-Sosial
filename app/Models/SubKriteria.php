<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubKriteria extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria';
    
    protected $fillable = [
        'id',
        'id_kriteria',
        'nama_sub',
        'nilai',
        'keterangan'
    ];

    // Nonaktifkan increment ID karena kita mengatur ID secara manual
    public $incrementing = false;
    
    // Set tipe ID sebagai string karena kita menggunakan format SUBKR-XXXX
    protected $keyType = 'string';
    

    /**
     * Mendapatkan kriteria yang memiliki sub kriteria ini.
     */
    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id');
    }
}
