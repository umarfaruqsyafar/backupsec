<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondTitikAbsen extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'second_area_wilayah_id', 'lat', 'lng'];

}
