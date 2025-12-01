<?php

namespace App\Listeners;

use App\Events\LaporanCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use App\Models\SecondNotif;
use App\Models\SecondUser;
use App\Models\SecondWilayah;
use App\Services\FirebaseService;

class SendLaporanNotification implements ShouldQueue
{

    // use InteractsWithQueue;

    protected $fcm;

    public function __construct(FirebaseService $fcm)
    {
        $this->fcm = $fcm;
    }

    public function handle(LaporanCreated $event)
    {
        if ($event->to == 'mgToHo') {
            // Ambil semua token HO
            $tokens = SecondNotif::whereHas('user', function ($q) {
                    $q->where('status', 2);
                })
                ->pluck('token')
                ->filter()
                ->toArray();
        } else {
            // Ambil semua user sesuai wilayahId dan punya token
            $tokens = SecondUser::whereHas('wilayahMg', function ($q) use ($event) {
                    $q->where('second_wilayah_id', $event->wilayahId);
                })
                ->with('tokenNotif')
                ->get()
                ->pluck('tokenNotif.token')
                ->filter()
                ->toArray();
        }

        $wilayah = SecondWilayah::find($event->wilayahId);

        $categories = [
            1 => 'Personil',
            2 => 'Kontrak',
            3 => 'Finance',
            4 => 'BPJS',
            5 => 'Logistik',
            6 => 'Pelayanan',
            7 => 'Lainnya',
        ];

        $categoryText = $categories[$event->category] ?? 'Tidak diketahui';
        $title = $event->title ?? ($event->to == 'mgToHo' ? $wilayah->nama : 'Tim HO SPD GROUP');

        $body  = "Kategori : {$categoryText}\nPesan : {$event->pesan}";

        $responses = $this->fcm->sendToMany($tokens, $title, $body, 'laporan_created');

        foreach ($responses as $i => $res) {
            if (isset($res['error'])) {
                \Log::warning("Gagal kirim ke {$tokens[$i]}: " . json_encode($res['error']));
            }
        }


    }
}