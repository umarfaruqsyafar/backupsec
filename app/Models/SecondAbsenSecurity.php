<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondAbsenSecurity extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'second_user_id',
        'shift',
        'jam_masuk',
        'ket_masuk',
        'lokasi_masuk',
        'ket_lokasi_masuk',
        'lat_masuk',
        'lng_masuk',
        'img_masuk',
        'jam_pulang',
        'ket_pulang',
        'lokasi_pulang',
        'ket_lokasi_pulang',
        'lat_pulang',
        'lng_pulang',
        'img_pulang',
        'ket_absen',
        'created_at',
        'updated_at',
    ];

    

    // Untuk melihat siapa yang dia backup (jika dia adalah backup)
    public function backupSebagai()
    {
        return $this->hasOne(SecondBackupSecurity::class, 'second_absen_security_id');
    }

    // Untuk melihat siapa yang backup dia (jika dia tidak hadir)
    public function dibackupOleh()
    {
        return $this->hasOne(SecondBackupSecurity::class, 'backup_for_absen_id');
    }

    public function lembur()
    {
        return $this->hasOne(SecondLemburSecurity::class, 'second_absen_security_id');
    }

    public function verifikasi()
    {
        return $this->hasOne(SecondAccAbsensi::class, 'second_absen_security_id');
    }

    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }

}
