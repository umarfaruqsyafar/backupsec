<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondBackupSecurity extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function backuper()
    {
        return $this->belongsTo(SecondAbsenSecurity::class, 'second_absen_security_id');
    }

    public function targetBackup()
    {
        return $this->belongsTo(SecondAbsenSecurity::class, 'backup_for_absen_id');
    }

}
