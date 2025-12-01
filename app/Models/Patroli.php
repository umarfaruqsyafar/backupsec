<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patroli extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function titik_patroli()
    {
        return $this->belongsTo(TitikPatroli::class, 'id_titik_patroli');
    }

    public function images()
    {
        return $this->hasMany(PatroliImage::class, 'id_patroli');
    }
}
