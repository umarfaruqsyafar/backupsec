<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondLaporanPersonil extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
     /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }

    /**
     * Relasi ke kategori laporan (One to One)
     */
    public function category()
    {
        return $this->belongsTo(SecondCategoryLaporan::class, 'second_category_laporan_id');
    }

    /**
     * Relasi ke gambar laporan (One to Many)
     */
    public function images()
    {
        return $this->hasMany(SecondImgLaporan::class, 'second_laporan_personil_id');
    }
}
