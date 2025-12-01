<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondRegu extends Model
{
    use HasFactory;

    protected $fillable = ['regu', 'second_wilayah_id'];

    public function wilayah()
    {
        return $this->belongsTo(SecondWilayah::class, 'second_wilayah_id');
    }
}
