<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $guarded = ['id'];

    public function absensi()
    {
        return $this->hasMany(Absen::class, 'id_user');
    }

    public function backup()
    {
        return $this->hasMany(Backup::class, 'id_user');
    }

    public function role()
    {
        return $this->hasOne(Role::class, 'id', 'id_role');
    }

    public function patroli()
    {
        return $this->hasMany(Patroli::class, 'id_user');
    }

    public function aktifitas()
    {
        return $this->hasMany(Aktifitas::class, 'id_lapor');
    }

    public function aktifitas_ubah()
    {
        return $this->hasMany(Aktifitas::class, 'id_ubah');
    }

    public function aktifitas_selesai()
    {
        return $this->hasMany(Aktifitas::class, 'id_selesai');
    }
}
