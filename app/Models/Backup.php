<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function absen()
    {
        return $this->belongsTo(Absen::class, 'id_absen', 'id');
    }

    public function absenWithUser()
    {
        return $this->absen()->with('user');
    }
}
