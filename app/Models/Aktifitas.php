<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktifitas extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function user_lapor()
    {
        return $this->belongsTo(User::class, 'id_lapor', 'id');
    }
    public function user_ubah()
    {
        return $this->belongsTo(User::class, 'id_ubah', 'id');
    }
    public function user_selesai()
    {
        return $this->belongsTo(User::class, 'id_selesai', 'id');
    }
}
