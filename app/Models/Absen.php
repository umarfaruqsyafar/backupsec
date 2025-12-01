<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function backup()
    {
        return $this->hasOne(Backup::class, 'id_absen', 'id');
    }

    public function absen_detail()
    {
        return $this->hasOne(AbsenDetail::class, 'id_absen', 'id');
    }

    public function backupWithUser()
    {
        return $this->backup()->with('user');
    }
}
