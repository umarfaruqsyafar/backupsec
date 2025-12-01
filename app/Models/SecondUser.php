<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Carbon\Carbon;

class SecondUser extends Authenticatable

{
    use HasFactory, Notifiable;

    protected $table = 'second_users';

    protected $fillable = [
        'nama',
        'panggilan',
        'nik',
        'no_hp',
        'image',
        'username',
        'password',
        'status',
        'token_cookies'
    ];

    protected $hidden = [
        'password',
    ];

    public function tokenNotif()
    {
        return $this->hasOne(SecondNotif::class, 'second_user_id');
    }

    public function penempatan()
    {
        return $this->hasOne(SecondPenempatanPersonil::class, 'second_user_id');
    }

    public function departemenStaff()
    {
        return $this->hasOne(SecondPembagianHo::class, 'second_user_id');
    }

    public function wilayahMg()
    {
        return $this->hasOne(SecondWilayahMg::class, 'second_user_id');
    }

    public function dataAbsen()
    {
        return $this->hasMany(SecondAbsenSecurity::class, 'second_user_id');
    }

    public function shift()
    {
        return $this->hasMany(SecondShiftPersonil::class, 'second_user_id');
    }

    public function personilTidakHadirToday()
    {
        return $this->hasMany(SecondAbsenSecurity::class, 'second_user_id')
            ->whereBetween('created_at', [
                Carbon::now('Asia/Jakarta')->startOfDay(),
                Carbon::now('Asia/Jakarta')->endOfDay()
            ])
            ->doesntHave('dibackupOleh')
            ->where('img_pulang', null)
            ->whereIn('ket_absen', [5, 6, 7]);
    }
}
