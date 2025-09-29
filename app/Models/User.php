<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $primaryKey = 'id';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'nama',
        'email',
        'password',
        'role',
        'telepon',
        'alamat',
        'ttd',
        'theme',
        'id_korong',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function korong()
    {
        return $this->belongsTo(Korong::class, 'id_korong');
    }

    public function waliNagari()
    {
        return $this->hasMany(ArsipPenetapBantuan::class, 'id_wali_nagari');
    }

    public function waliKorong()
    {
        return $this->hasMany(ArsipPenetapBantuan::class, 'id_wali_korong');
    }
}
