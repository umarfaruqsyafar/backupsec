<?php

namespace App\Events;

use App\Models\SecondLaporanMg;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LaporanCreated
{
    use Dispatchable, SerializesModels;

    public $wilayahId;
    public $category;
    public $pesan;
    public $to;

    public function __construct($wilayahId, $category, $pesan, $to)
    {
        $this->wilayahId = $wilayahId;
        $this->category  = $category;
        $this->pesan     = $pesan;
        $this->to     = $to;
    }
}

