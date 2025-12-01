<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondPembagianHo extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function departemen()
    {
        return $this->hasOne(SecondDepartemenHo::class, 'id', 'second_departemen_ho_id');
    }

}
