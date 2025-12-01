<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use App\Models\SecondNotif;
use App\Models\SecondUser;
use App\Enums\NotificationType;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $fcm;

    public function __construct(FirebaseService $fcm)
    {
        $this->fcm = $fcm;
    }

    public function send(FirebaseService $fcm)
    {
        $deviceToken = "cpAqx2RkjBgNVLvMwrJfSv:APA91bEP0P5EpMeyF1EpMFr-qmKJvcqzu145gVT-G1aUBGpNiVdXCDnitMQFsV3-95IWSX_a4Dp2g1CinzCkRs8xnlR9GlX2WAEsAruTqlfrDeew_BTwYw0"; // ambil dari aplikasi client
        $title = "Hello!";
        $body = "Ini notifikasi dari Laravel pakai FCM V1.";

        $result = $fcm->sendNotification($deviceToken, $title, $body);

        return response()->json($result);
    }

    // 1. HO → semua security
    public function announceAllSecurity()
    {
        $tokens = SecondNotif::whereHas('user')
            ->pluck('token')->toArray();

        $this->fcm->sendToMany($tokens, "Pengumuman HO", "Isi pengumuman...", NotificationType::ANNOUNCEMENT_ALL->value);
        return response()->json(['success' => true]);
    }

    // 2. HO → security client tertentu
    public function announceClientSecurity($clientId)
    {
        $tokens = SecondNotif::whereHas('user', fn($q) => 
            $q->where('role', 'security')->where('client_id', $clientId))
            ->pluck('token')->toArray();

        $this->fcm->sendToMany($tokens, "Pengumuman Client", "Pesan khusus client...", NotificationType::ANNOUNCEMENT_CLIENT->value);
        return response()->json(['success' => true]);
    }

    // 3. Komplain → ke HO
    public function complaint(Request $request)
    {
        $tokens = SecondNotif::whereHas('user', fn($q) => $q->where('role', 'ho'))
            ->pluck('token')->toArray();

        $this->fcm->sendToMany($tokens, "Komplain Baru", $request->message, NotificationType::COMPLAINT->value);
        return response()->json(['success' => true]);
    }
}
