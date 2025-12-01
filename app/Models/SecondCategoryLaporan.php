<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondCategoryLaporan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function laporanPersonil()
    {
        return $this->hasOne(SecondLaporanPersonil::class, 'second_category_laporan_id');
    }
}
