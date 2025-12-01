<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SecondUser;
use App\Models\Absen;
use App\Models\Aktifitas;
use App\Models\AktifitasImage;
use App\Models\Backup;
use App\Models\TitikAbsen;
use App\Models\TitikPatroli;
use App\Models\Patroli;
use App\Models\PatroliImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use App\Events\Message;
use App\Models\JamPresensi;
use App\Models\JamPresensiSub;
use App\Models\LaporanChat;
use App\Models\LaporanWilayah;
use App\Models\PengaturanPresensi;
use App\Models\SubWilayah;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function exportPatroliCsv()
    {
        $fileName = 'data_patroli_maret.csv';
        
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, ["Tanggal", "Jam", "Nama", "Lokasi", "Status", "Situasi"]);

            // Ambil data dari database
            $patrolis = DB::table('patrolis')
                ->selectRaw("DATE(patrolis.created_at) AS tanggal, TIME(patrolis.created_at) AS jam, users.name, titik_patrolis.lokasi, patrolis.status, patrolis.situasi")
                ->join('users', 'patrolis.id_user', '=', 'users.id')
                ->join('titik_patrolis', 'patrolis.id_titik_patroli', '=', 'titik_patrolis.id')
                ->join('sub_wilayahs', 'titik_patrolis.id_wilayah', '=', 'sub_wilayahs.id')
                ->whereRaw("MONTH(patrolis.created_at) = 3 AND sub_wilayahs.id_wilayah = 8")
                ->orderBy('tanggal', 'ASC')
                ->orderBy('users.name', 'ASC')
                ->get();

            // Masukkan data ke CSV
            foreach ($patrolis as $patroli) {
                fputcsv($file, [
                    $patroli->tanggal,
                    $patroli->jam,
                    $patroli->name,
                    $patroli->lokasi,
                    $patroli->status,
                    $patroli->situasi
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    public function importCsv()
    {
        // Tentukan lokasi file CSV di folder public
        $filePath = storage_path('app/public/PAKUWON_IMPORT.csv');

        // Buka file
        if (!file_exists($filePath)) {
            return response()->json(['error' => 'File tidak ditemukan!'], 404);
        }

        $file = fopen($filePath, 'r');

        // Loop data CSV
        while (($row = fgetcsv($file, 1000, ';')) !== FALSE) {
            // Simpan ke database
            User::create([
                'name' => $row[0],
                'nickname' => $row[1],
                'username' => $row[2],
                'phone' => $row[3],
                'password' => $row[4],
                'regu' => $row[5],
                'id_wilayah' => $row[6],
                'id_role' => $row[7],
                'id_absen' => $row[8],
                'id_jam_absen' => 0,
            ]);
        }

        fclose($file);

        return response()->json(['success' => 'Data berhasil diimpor ke database!']);
    }
    /**
     * Display a listing of the resource.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('seconduser')->attempt($credentials)) {
            $user = Auth::guard('seconduser')->user();
            $randomString = Str::random(16);
            DB::update('UPDATE second_users SET token_cookies = "' . $randomString . ' " WHERE id = ' . $user->id);
            $dataUser = SecondUser::with([
                'penempatan.wilayah',
                'penempatan.wilayah.area',
                'penempatan.wilayah.area.titikAbsen',
                'penempatan.wilayah.area.titikPatroli',
                'penempatan.role',
                'penempatan.regu',
                'shift.jamAbsen',
                'tokenNotif',
                'departemenStaff.departemen', 
                'wilayahMg.wilayah'
                ])
                ->where('id', $user->id)->first();
            return response()->json([
                'status' => true,
                'message' => "Success",
                'token' => $randomString,
                'user' => $dataUser
            ]);
        }
    }

    public function get_user(Request $request)
    {
        $data = SecondUsers::where('token_cookies', $request->token)->first();
        return response()->json($data);
    }

    public function user($token)
    {
        if ($token != null) {
            $user = User::with('role')->where('token_cookies', $token)->get();
            if ($user) {
                return response()->json($user);
            } else {
                return response()->json([
                    'status' => false
                ]);
            }
        } else {
            return response()->json([
                'status' => false
            ]);
        }
    }

    public function user_backup($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        return response()->json($user);
    }

    public function titik_absen($id_wilayah)
    {
        $data = TitikAbsen::where('id_wilayah', $id_wilayah)->first();
        return response()->json($data);
    }

    public function pengaturan_presensi($id_wilayah, $regu)
    {
        $data = PengaturanPresensi::where('id_wilayah', $id_wilayah)
            ->where('regu', $regu)->first();
        return response()->json($data);
    }

    public function data_absen_for_backup($idabsen, $idwilayah)
    {
        $dataAbsen = Absen::where('id', $idabsen)->first();
        $user = User::where('id', $dataAbsen->id_user)->first();
        $pengaturan = PengaturanPresensi::where('id_wilayah', $idwilayah)->where('regu', $user->regu)->first();
        // return response()->json($user);
        return response()->json([
            'dataAbsen' => $dataAbsen,
            'user' => $user,
            'pengaturan' => $pengaturan
        ]);
    }

    public function set_titik_absen(Request $request)
    {
        $lat = $request->lat;
        $lng = $request->lng;
        $id_wilayah = $request->id_wilayah;

        $cek_wilayah = TitikAbsen::where('id_wilayah', $id_wilayah)->first();
        if ($cek_wilayah) {
            $data = [
                'lat' => $lat,
                'lng' => $lng
            ];
            TitikAbsen::where('id_wilayah', $id_wilayah)->update($data);
        } else {
            $data = [
                'lat' => $lat,
                'lng' => $lng,
                'id_wilayah' => $id_wilayah
            ];
            TitikAbsen::create($data);
        }
        return response()->json([
            'text' => "Titik absensi berhasil diperbarui!",
            'bgColor' => "bg-success"
        ]);
    }

    public function set_titik_patroli(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'id_wilayah' => 'required',
            'pos' => 'required|string',
            'lokasi' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $id_pos = $request->id_pos;

        try {
            if ($id_pos !== 'null') {
                TitikPatroli::where('id', $id_pos)->update($validatedData);
                // Respon berhasil
                return response()->json([
                    'text' => "Titik pos berhasil diperbarui!",
                    'bgColor' => "bg-success"
                ]);
            } else {
                // Simpan data ke dalam database
                TitikPatroli::create($validatedData);
                // Respon berhasil
                return response()->json([
                    'text' => "Titik pos berhasil ditambah!",
                    'bgColor' => "bg-success"
                ]);
            }
        } catch (\Exception $e) {
            // Tangani exception dan kirim respons error
            return response()->json([
                'text' => "Terjadi kesalahan saat menambahkan titik pos. Silakan coba lagi nanti.",
                'bgColor' => "bg-danger"
            ], 500);
        }
    }

    public function hapus_titik_patroli($id)
    {
        TitikPatroli::where('id', $id)->delete();
        return response()->json([
            'text' => "Titik pos berhasil dihapus!",
            'bgColor' => "bg-success"
        ]);
    }

    public function get_titik_patroli($id_wilayah)
    {
        $data = TitikPatroli::where('id_wilayah', $id_wilayah)->get();
        return response()->json($data);
    }

    public function cek_data()
    {
        $data = User::all();
        return response()->json($data);
    }

    public function data_security()
    {
        $data = User::where('id_role', 86)->get();
        return response()->json($data);
    }

    public function jam_absen($id_user, $tgl)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');

        // Mengambil data absen dalam rentang tanggal kemarin hingga hari ini, diurutkan berdasarkan created_at descending
        $data = Absen::where('id_user', $id_user)
            ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
            ->where('pulang', null)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($data) {
            // Memformat waktu masuk dan pulang
            $data['jam_masuk'] = date('H:i', strtotime($data->created_at));
            $data['jam_pulang'] = date('H:i', strtotime($data->updated_at));

            // Mengembalikan data absen dalam format JSON
            return response()->json($data);
        }
    }

    public function data_pulang_backup($id_user)
    {
        $data = Backup::with('absenWithUser')
            ->where('id_user', $id_user)
            ->orderBy('id', 'DESC')
            ->first();
        return response()->json($data);
    }

    public function get_presensi_today($idwilayah, $area, $regu, $yesterdayT, $todayT)
    {
        // return response()->json([
        //     'id wilayah' => $idwilayah,
        //     'area' => $area,
        //     'regu' => $regu,
        //     'yesterday' => $yesterdayT,
        //     'today' => $todayT,
        // ]);
        $yesterday = $yesterdayT . ' 22:00:00';
        $today = $todayT . ' 23:59:59';

        if ($regu == 'null') {
            $user = DB::table('users')
                ->leftJoin('absens', function ($join) use ($yesterday, $today) {
                    $join->on('users.id', '=', 'absens.id_user')
                        ->whereBetween('absens.created_at', [$yesterday, $today]);
                })
                ->orderBy('absens.created_at', 'DESC')
                ->select('users.*', 'absens.created_at as masuk', 'absens.updated_at as pulang', 'absens.pulang as ket_masuk')
                ->where('id_wilayah', $idwilayah)
                ->get();
        } else {
            $user = DB::table('users')
                ->leftJoin('absens', function ($join) use ($yesterday, $today) {
                    $join->on('users.id', '=', 'absens.id_user')
                        ->whereBetween('absens.created_at', [$yesterday, $today]);
                })
                ->orderBy('absens.created_at', 'DESC')
                ->select('users.*', 'absens.created_at as masuk', 'absens.updated_at as pulang', 'absens.pulang as ket_masuk')
                ->where('regu', $regu)
                ->where('id_wilayah', $idwilayah)
                ->get();
        }
        return response()->json($user);
    }

    public function get_regu($idwilayah)
    {
        $data = User::where('id_wilayah', $idwilayah)->select('regu')->groupBy('regu')->get();
        return response()->json($data);
    }

    public function data_backup_sekarang()
    {
        $data = Absen::with('user')
            ->doesntHave('backup')
            ->whereNot('pulang', 1)
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->get();
        return response()->json($data);
    }

    public function absen_bulanan_user($id)
    {
        // Ambil tanggal awal bulan ini
        $startDate = Carbon::now()->firstOfMonth();

        // Ambil tanggal akhir bulan ini
        $endDate = Carbon::now()->lastOfMonth();

        // Ambil data absensi untuk user dengan id 
        $data_absensi_user = Absen::where('id_user', $id)->get();

        // Buat array untuk menyimpan semua tanggal dalam bulan ini beserta status
        $allDatesWithStatus = [];

        // Iterasi dari tanggal awal hingga tanggal akhir bulan ini
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            // Tentukan status awal untuk setiap tanggal
            $status = 0;
            $id_absen = null;
            $image_pulang = null;

            // Periksa apakah ada data absensi untuk tanggal saat ini
            foreach ($data_absensi_user as $absensi) {
                $tanggalAbsensi = Carbon::parse($absensi->created_at)->toDateString();
                if ($date->toDateString() === $tanggalAbsensi) {
                    // Jika ada tanggal absensi yang sama
                    $id_absen = $absensi->id;
                    $image_pulang = $absensi->image_pulang;
                    if ($absensi->pulang == 1 and $absensi->masuk == 1) {
                        $status = 1;
                    } elseif ($absensi->pulang == 2 and $absensi->masuk == 1) {
                        $status = 2;
                    } elseif ($absensi->pulang == 3 and $absensi->masuk == 1) {
                        $status = 3;
                    } elseif ($absensi->pulang == 4 and $absensi->masuk == 1) {
                        $status = 4;
                    } elseif ($absensi->pulang == 6 and $absensi->masuk == 1) {
                        $status = 6;
                    } else {
                        $status = null;
                    }

                    break;
                }
            }

            // Tambahkan entri baru ke dalam array $allDatesWithStatus
            $allDatesWithStatus[] = [
                'tanggal' => $date->toDateString(),
                'status' => $status,
                'id_absen' => $id_absen,
                'image_pulang' => $image_pulang

            ];
        }

        $total_hadir = Absen::where('id_user', $id)->where('pulang', 1)->get();
        $total_izin = Absen::where('id_user', $id)->where('pulang', 2)->get();
        $total_sakit = Absen::where('id_user', $id)->where('pulang', 3)->get();
        $total_tk = Absen::where('id_user', $id)->where('pulang', 4)->get();
        $user = User::find($id);
        // Objek yang berisi semua tanggal dalam bulan ini beserta status
        $dataBulanIni = [
            'dates' => $allDatesWithStatus,
            'total_hadir' => count($total_hadir),
            'total_izin' => count($total_izin),
            'total_sakit' => count($total_sakit),
            'total_tk' => count($total_tk),
            'security' => $user
        ];

        // Kirim data sebagai respons
        return response()->json($dataBulanIni);
    }

    public function izin_bulanan_user($id)
    {
        // Ambil tanggal awal bulan ini
        $startDate = Carbon::now()->firstOfMonth();

        // Ambil tanggal akhir bulan ini
        $endDate = Carbon::now()->lastOfMonth();

        $dataBulanIni = Absen::with('user')->with('backupWithUser')
            ->where('pulang', '!=', 1)
            ->where('pulang', '!=', 5)
            ->where('pulang', '!=', 6)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('id_user', $id)
            ->orderBy('id', 'DESC')
            ->get();
        $user = User::find($id);
        return response()->json([
            'dataBulanIni' => $dataBulanIni,
            'user' => $user,
        ]);
    }

    public function backup_bulanan_user($id)
    {
        $startDate = Carbon::now()->firstOfMonth();
        $endDate = Carbon::now()->lastOfMonth();

        $dataBulanIni = Backup::with('absenWithUser')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('id_user', $id)
            ->orderBy('id', 'DESC')
            ->get();
        $user = User::find($id);
        return response()->json([
            'dataBulanIni' => $dataBulanIni,
            'user' => $user,
        ]);
    }

    public function absen_security(Request $request)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');

        // Mengambil data absen dalam rentang tanggal kemarin hingga hari ini, diurutkan berdasarkan created_at descending
        $cek_data = Absen::where('id_user', $request->id_user)
            ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->first();
        // $tgl_sementara = date('Y-m-d', strtotime($request->tgl));
        // $cek_data = Absen::where('id_user', $request->id_user)->orderBy('id', 'DESC')->get();
        $ekstensi = $request->photoAbsen->extension();
        if ($ekstensi == 'jpg' || $ekstensi == 'jpeg' || $ekstensi == 'png') {
            $image = time() . '.' . $request->photoAbsen->extension();
            $request->photoAbsen->storeAs('public/user-absen', $image);
        } else {
            return response()->json([
                'text' => "Foto tidak sesuai ketentuan!",
                'bgColor' => "bg-danger"
            ]);
        }

        if ($cek_data && $cek_data->pulang !== "1") {
            $data = [
                'id_user' => $request->id_user,
                'pulang' => 1,
                'image_pulang' => $image,
                'updated_at' => $request->tgl,
            ];
            $data['pulang'] = 1;
            Absen::where('id_user', $request->id_user)->update($data);
            return response()->json([
                'text' => "Absensi pulang berhasil, hati-hati di jalan!",
                'bgColor' => "bg-success"
            ]);
        } else {
            if ($request->check == "Masuk") {
                $data = [
                    'id_user' => $request->id_user,
                    'masuk' => 1,
                    'image_masuk' => $image,
                    'created_at' => $request->tgl,
                    'updated_at' => $request->tgl,
                ];
                Absen::create($data);

                return response()->json([
                    'text' => "Absensi sukses, selamat bekerja!",
                    'bgColor' => "bg-success"
                ]);
            } else {
                $data = [
                    'id_user' => $request->id_user,
                    'masuk' => 1,
                    'pulang' => 1,
                    'image_masuk' => "absensi.jpg",
                    'image_pulang' => $image,
                    'created_at' => $request->tgl,
                    'updated_at' => $request->tgl,
                ];
                Absen::create($data);

                return response()->json([
                    'text' => "Absensi pulang berhasil, hati-hati di jalan!",
                    'bgColor' => "bg-success"
                ]);
            }
        }
    }

    public function ubah_profile(Request $request)
    {
        $user = User::where('id', $request->iduser)->first();
        if ($user->image !== null) {
            // hapus data di store/img-profile/$user-image
            $oldImagePath = storage_path('app/public/img-profile/' . $user->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $image = time() . '.' . $request->photoUser->extension();
        $request->photoUser->storeAs('public/img-profile', $image);
        User::where('id', $request->iduser)->update(['image' => $image]);
        return response()->json([
            'image' => $image
        ]);
    }

    public function backup_security(Request $request)
    {
        $tgl_sementara = date('Y-m-d', strtotime($request->tgl));
        $cek_data = Backup::where('id_user', $request->id_user)->orderBy('id', 'DESC')->first();
        $ekstensi = $request->photoAbsen->extension();
        if ($ekstensi == 'jpg' || $ekstensi == 'jpeg' || $ekstensi == 'png') {
            $image = time() . '.' . $request->photoAbsen->extension();
            $request->photoAbsen->storeAs('public/user-absen', $image);
        } else {
            return response()->json([
                'text' => "Foto tidak sesuai ketentuan!",
                'bgColor' => "bg-danger"
            ]);
        }

        if ($cek_data && $cek_data->pulang !== "1") {
            $cek_tgl = date('Y-m-d', strtotime($cek_data->created_at));


            $data = [
                'id_user' => $request->id_user,
                'pulang' => $request->check,
                'image_pulang' => $image,
                'updated_at' => $request->tgl,
            ];
            $data['pulang'] = 1;
            Backup::where('id_user', $cek_data->id_user)->update($data);
            return response()->json([
                'text' => "Backup pulang berhasil, hati-hati di jalan!",
                'bgColor' => "bg-success"
            ]);
        } else {
            $data = [
                'id_user' => $request->id_user,
                'id_absen' => $request->backup,
                'masuk' => $request->check,
                'image_masuk' => $image,
                'created_at' => $request->tgl,
                'updated_at' => $request->tgl,
            ];
            Backup::create($data);

            return response()->json([
                'text' => "Backup sukses, selamat bekerja!",
                'bgColor' => "bg-success"
            ]);
        }
    }

    public function absen_izin(Request $request)
    {
        $ekstensi = $request->photoAbsen->extension();
        if ($ekstensi == 'jpg' || $ekstensi == 'jpeg' || $ekstensi == 'png') {
            $image = time() . '.' . $request->photoAbsen->extension();
            $request->photoAbsen->storeAs('public/user-absen', $image);
        } else {
            return response()->json([
                'text' => "Foto tidak sesuai ketentuan!",
                'bgColor' => "bg-danger"
            ]);
        }

        $data = [
            'id_user' => $request->id_user,
            'masuk' => 0,
            'pulang' => $request->ket,
            'image_masuk' => $image,
            'created_at' => $request->tgl,
            'updated_at' => $request->tgl,
        ];
        Absen::create($data);
        return response()->json([
            'text' => "Izin berhasil dilaporkan, silahkan tunggu persetujuan atasan!",
            'bgColor' => "bg-success"
        ]);
    }

    public function tambah_aktifitas(Request $request)
    {
        // return response()->json($request);
        $waktu = Carbon::now('Asia/Jakarta');
        if ($request->status == 2) {
            $data = [
                'id_ubah' => $request->id,
                'ket_ubah' => $request->ket,
                'waktu_ubah' => $waktu
            ];
            Aktifitas::where('id', $request->id_aktifitas)->update($data);
            // $dataImage['status'] = 2;
            $cek = Aktifitas::where('id', $request->id_aktifitas)->get();
        } elseif ($request->status == 3) {
            $data = [
                'id_selesai' => $request->id,
                'ket_selesai' => $request->ket,
                'waktu_selesai' => $waktu
            ];
            Aktifitas::where('id', $request->id_aktifitas)->update($data);
            // $dataImage['status'] = 3;
            $cek = Aktifitas::where('id', $request->id_aktifitas)->get();
        } else {
            $data = [
                'id_wilayah' => $request->id_wilayah,
                'id_lapor' => $request->id,
                'aktifitas' => $request->kejadian,
                'ket' => $request->ket,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
            Aktifitas::create($data);
            // $dataImage['status'] = 1;
            $cek = Aktifitas::orderBy('created_at', 'DESC')->get();
        }
        // return response()->json($data);
        for ($i = 0; $i < 5; $i++) {
            $dataImagePos = 'dataImagePos' . $i;
            if ($request->$dataImagePos) {
                $ekstensi = $request->$dataImagePos->extension();
                if ($ekstensi == 'jpg' || $ekstensi == 'jpeg' || $ekstensi == 'png') {
                    $image = time() . '_' . $i . '.' . $request->$dataImagePos->extension();
                    $request->$dataImagePos->storeAs('public/aktifitas', $image);

                    if ($request->status == 2) {
                        $dataImage = [
                            'id_aktifitas' => $cek[0]->id,
                            'status' => 2,
                            'image' => $image
                        ];
                    } elseif ($request->status == 3) {
                        $dataImage = [
                            'id_aktifitas' => $cek[0]->id,
                            'status' => 3,
                            'image' => $image
                        ];
                    } else {
                        $dataImage = [
                            'id_aktifitas' => $cek[0]->id,
                            'status' => 1,
                            'image' => $image
                        ];
                    }

                    AktifitasImage::create($dataImage);
                }
            }
        }
        $username = User::where('id', $request->id)->first();

        event(new Message($username->name, 'aktivitas', $username->id_wilayah));

        return response()->json([
            'text' => "Pembaruan aktivitas berhasil!",
            'bgColor' => "bg-success"
        ]);
    }

    public function notif_atensi($name, $id_wilayah)
    {
        event(new Message($name, 'atensi', $id_wilayah));
    }

    public function get_aktifitas($idwilayah)
    {
        $data = Aktifitas::with('user_lapor')
            ->where('id_wilayah', $idwilayah)
            ->orderBy('id', 'DESC')->get();
        return response()->json($data);
    }

    public function get_aktivitas_sukses($idwilayah)
    {
        $data = Aktifitas::with('user_lapor')
            ->where('id_wilayah', $idwilayah)
            ->whereNull('id_selesai')
            ->orderBy('id', 'DESC')->get();
        return response()->json($data);
    }

    public function get_aktifitas_new($idwilayah)
    {
        $data = Aktifitas::where('id_selesai', null)->where('id_wilayah', $idwilayah)->get();
        return response()->json(count($data));
    }

    public function get_riwayat_aktifitas($id)
    {
        $aktifitas = Aktifitas::with('user_lapor')->with('user_ubah')->with('user_selesai')->where('id', $id)->first();
        $images = AktifitasImage::where('id_aktifitas', $id)->get();
        return response()->json([
            'aktifitas' => $aktifitas,
            'images' => $images
        ]);
    }

    public function patroli_security(Request $request)
    {
        $data = [
            'id_user' => $request->id_user,
            'id_titik_patroli' => $request->id_titik_patroli,
            'status' => $request->status,
            'situasi' => $request->situasi,
            'ket' => 0,
            'created_at' => $request->tanggal,
            'updated_at' => $request->tanggal,
        ];

        // Cek apakah data sudah ada berdasarkan id_user dan tanggal
        $existingData = Patroli::where('id_user', $request->id_user)
            ->where('id_titik_patroli', $request->id_titik_patroli)
            ->where('ket', 0)
            ->whereDate('created_at', now()->toDateString()) // Cek berdasarkan tanggal hari ini
            ->first();

        if (!$existingData) {
            // Jika data belum ada, buat data baru
            Patroli::create($data);
            $cek = Patroli::where('id_titik_patroli', $request->id_titik_patroli)->orderBy('created_at', 'DESC')->get();
            for ($i = 0; $i < 5; $i++) {
                $dataImagePos = 'dataImagePos' . $i;
                if ($request->$dataImagePos) {
                    $ekstensi = $request->$dataImagePos->extension();
                    if ($ekstensi == 'jpg' || $ekstensi == 'jpeg' || $ekstensi == 'png') {
                        $image = time() . '_' . $i . '.' . $request->$dataImagePos->extension();
                        $request->$dataImagePos->storeAs('public/user-patroli', $image);

                        $dataImage = [
                            'id_patroli' => $cek[0]->id,
                            'image' => $image
                        ];
                        PatroliImage::create($dataImage);
                    }
                }
            }

            $pos = TitikPatroli::where('id', $request->id_titik_patroli)->first();
            return response()->json([
                'text' => "Check poin berhasil dilakukan di Pos" . $pos->pos . "!",
                'bgColor' => "bg-success"
            ]);
        }
    }

    public function patroli_aktif($idwilayah)
    {
        $today = Carbon::today('Asia/Jakarta');

        $patrols = Patroli::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])->with(['titikPatroli' => function ($query) use ($idwilayah) {
            $query->select('id', 'pos', 'lokasi')
                ->where('id_wilayah', $idwilayah);
        }])->where('ket', 0)
            ->whereDate('created_at', $today)
            ->whereHas('titikPatroli', function ($query) use ($idwilayah) {
                $query->where('id_wilayah', $idwilayah);
            })
            ->get();
        return response()->json($patrols);
    }

    public function patroli_aktif_hari_ini($id_wilayah, $tgl)
    {
        $data = Patroli::with('user')
            ->whereHas('user', function ($query) use ($id_wilayah) {
                $query->where('id_wilayah', $id_wilayah);
            })
            ->get();

        return response()->json($data);
    }

    public function kirim_laporan($id_user)
    {
        $today = Carbon::today('Asia/Jakarta');
        Patroli::whereDate('created_at', $today)
            ->where('id_user', $id_user)
            ->update(['ket' => 1]);
        return response()->json([
            'text' => "Laporan patroli berhasil dikirim!",
            'bgColor' => "bg-success"
        ]);
    }

    public function batal_patroli($id_user, $ket)
    {
        $today = Carbon::today('Asia/Jakarta');
        Patroli::whereDate('created_at', $today)
            ->where('id_user', $id_user)
            ->update([
                'ket' => 2,
                'situasi' => $ket
            ]);
        return response()->json([
            'text' => "Laporan patroli berhasil dibatalkan!",
            'bgColor' => "bg-success"
        ]);
    }

    public function get_detail_absensi($idabsensi)
    {
        $data = Absen::with('user')->where('id', $idabsensi)->first();

        if ($data) {
            // Mengubah format created_at dan updated_at menjadi jam dan menit saja
            $data->jam_masuk = substr($data->created_at, 11, 5);
            $data->jam_pulang = substr($data->updated_at, 11, 5);
            $data->tanggal_aktif = substr($data->created_at, 0, 10);
        }
        return response()->json($data);
    }

    public function get_detail_backup($idbackup)
    {
        $data = Backup::with('user')->where('id', $idbackup)->first();

        if ($data) {
            // Mengubah format created_at dan updated_at menjadi jam dan menit saja
            $data->jam_masuk = substr($data->created_at, 11, 5);
            $data->jam_pulang = substr($data->updated_at, 11, 5);
            $data->tanggal_aktif = substr($data->created_at, 0, 10);
        }
        return response()->json($data);
    }

    public function ubah_akun(Request $request)
    {
        if ($request->oldpass) {
            $user = User::find($request->iduser);
            if (Hash::check($request->oldpass, $user->password)) {
                $request->validate([
                    'username' => 'required|unique:users,username,' . $user->id,
                    'newpass' => 'required|min:5'
                ]);
                $user->username = $request->username;
                $user->password = bcrypt($request->newpass);
                $user->save();
                return response()->json([
                    'text' => "Username dan password berhasil diubah!",
                    'bgColor' => "bg-success",
                    'username' => $request->username
                ]);
            } else {
                return response()->json([
                    'text' => "Password lama tidak sesuai!",
                    'bgColor' => "bg-danger"
                ]);
            }
        } else {
            $user = User::find($request->iduser);
            $request->validate([
                'username' => 'required|unique:users,username,' . $user->id
            ]);
            // return response()->json($request);

            // Update username
            $user->username = $request->username;
            $user->save();

            // Kembalikan respon JSON
            return response()->json([
                'text' => "Username berhasil diubah!",
                'bgColor' => "bg-success",
                'username' => $request->username
            ]);
        }
    }

    public function sesi_absen($idwilayah)
    {
        $data = PengaturanPresensi::where('id_wilayah', $idwilayah)->get();
        return response()->json($data);
    }

    public function cek_capt($iduser, $idrole, $idwilayah, $idsubwilayah)
    {
        $user = User::find($iduser);
        $dataCapt = User::where('id_wilayah', $idwilayah)->where('regu', $user->regu)->orderBy('id_role', 'ASC')->first();
        $waktu = PengaturanPresensi::where('id_wilayah', $idsubwilayah)->where('regu', $user->regu)->first();
        if ($dataCapt->id_role == $idrole) {
            return response()->json(['status' => true, 'waktu' => $waktu]);
        } else {
            return response()->json(['status' => false, 'waktu' => $waktu]);
        }
    }

    public function ubah_sesi_absen($idabsen, $iduser)
    {
        User::where('id', $iduser)->update(['id_jam_absen' => $idabsen]);
        return response()->json([
            'text' => "Jam presensi berhasil diubah",
            'bgColor' => "bg-success"
        ]);
    }

    public function laporan_wilayah(Request $request)
    {
        $data = [
            'id_user' => $request->id_user,
            'id_wilayah' => $request->id_wilayah,
            'perihal' => $request->perihal,
            'ket_laporan' => $request->ket_laporan,
            'status' => 0,
            'created_at' => $request->waktu,
            'updated_at' => $request->waktu,
        ];
        LaporanWilayah::create($data);
        $laporan = LaporanWilayah::orderBy('id', 'DESC')->first();
        $dataChat = [
            'id_laporan' => $laporan->id,
            'id_user' => $request->id_user,
            'pesan' => $request->ket_laporan,
            'created_at' => $request->waktu,
            'updated_at' => $request->waktu,
        ];
        LaporanChat::create($dataChat);
        return response()->json(['status' => 'ok']);
    }

    public function get_laporan_wilayah($id_user, $id_wilayah)
    {
        $data = LaporanWilayah::orderBy('id', 'DESC')
            ->with('lastChat')
            ->where('id_wilayah', $id_wilayah)
            ->where('id_user', $id_user)
            ->get();
        return response()->json($data);
    }

    public function get_pesan($idlaporan)
    {
        $data = LaporanWilayah::where('id', $idlaporan)->with('chat')->get();
        return response()->json($data);
    }

    public function kirim_pesan(Request $request)
    {
        $data = [
            'id_laporan' => $request->id_laporan,
            'id_user' => $request->id_user,
            'created_at' => $request->waktu,
            'updated_at' => $request->waktu,
        ];
        if ($request->file) {
            $image = time() . '.' . $request->file->extension();
            $request->file->storeAs('public/img-laporan', $image);
            $data['file'] = $image;
        }
        if ($request->pesan) {
            $data['pesan'] = $request->pesan;
        }
        LaporanChat::create($data);

        return response()->json($request);
    }

    public function laporan_selesai($idlaporan)
    {
        LaporanWilayah::where('id', $idlaporan)->update(['status' => 2]);
        return response()->json([
            'text' => "Laporan berhasil diselesaikan. Terima Kasih!",
            'bgColor' => "bg-success"
        ]);
    }


    // Home M-SIAP
    public function data_presensi_today($idwilayah)
    {
        $data_user = User::where('id_wilayah', $idwilayah)->get();
        $user =  DB::table('users')
            ->join('absens', function ($join) {
                $join->on('users.id', '=', 'absens.id_user')
                    ->whereDate(
                        'absens.created_at',
                        '=',
                        Carbon::today('Asia/Jakarta')

                    )->where('masuk', 1);
            })
            ->orderBy('absens.created_at', 'DESC')
            ->select('users.*', 'absens.created_at as masuk', 'absens.updated_at as pulang')
            ->where('id_wilayah', $idwilayah)
            ->get();
        return response()->json(
            [
                'total' => count($data_user),
                'hadir' => count($user)
            ]
        );
    }

    public function get_titik_security($idwilayah)
    {
        $titik_security = SubWilayah::with('absensi')->where('id_wilayah', $idwilayah)->get();
        return response()->json($titik_security);
    }

    public function tambah_area($idwilayah, $area)
    {
        $data = [
            'id_wilayah' => $idwilayah,
            'wilayah' => $area,
        ];
        SubWilayah::create($data);
        return response()->json([
            'text' => "Penambahan area berhasil dilakukan!",
            'bgColor' => "bg-success"
        ]);
    }

    public function get_area($idwilayah)
    {
        $data = SubWilayah::where('id_wilayah', $idwilayah)->get();
        return response()->json($data);
    }

    public function get_pengajuan_absen($idwilayah)
    {
        $data = Absen::with('user')->with('backupWithUser')->whereHas('user', function ($query) use ($idwilayah) {
            $query->where('id_wilayah', $idwilayah);
        })
            ->where('pulang', 2)
            ->orWhere('pulang', 3)
            ->orWhere('pulang', 4)
            ->get();
        return response()->json($data);
    }

    public function pengajuan_lembur($idabsen, $idlembur)
    {
        Absen::where('id', $idabsen)->update(['pulang' => $idlembur]);
        return response()->json([
            'text' => "Lembur sedang dalam pengajuan!",
            'bgColor' => "bg-success"
        ]);
    }

    public function batal_pengajuan_lembur($idabsen)
    {
        Absen::where('id', $idabsen)->update(['pulang' => 1]);
        return response()->json([
            'text' => "Pembatalan pengajuan lembur berhasil!",
            'bgColor' => "bg-success"
        ]);
    }

    public function get_pengajuan_lembur($idwilayah)
    {
        $data = Absen::with('user')->whereHas('user', function ($query) use ($idwilayah) {
            $query->where('id_wilayah', $idwilayah);
        })
            ->where('pulang', 5)
            ->orWhere('pulang', 6)
            ->get();
        return response()->json($data);
    }

    public function acc_absen($idabsen)
    {
        Absen::where('id', $idabsen)->update(['masuk' => 1]);
        return response()->json([
            'text' => "Absen telah disetujui!",
            'bgColor' => "bg-success"
        ]);
    }

    public function acc_lembur($idabsen)
    {
        Absen::where('id', $idabsen)->update(['pulang' => 6]);
        return response()->json([
            'text' => "Lembur telah disetujui!",
            'bgColor' => "bg-success"
        ]);
    }

    public function lapor_absen_pulang($id_security)
    {
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');

        // Mencari record yang sesuai
        $existingRecord = Absen::where('id_user', $id_security)
            ->whereDate('created_at', $tgl_hari_ini)
            ->where('pulang', null)
            ->first();

        // Cek apakah record ditemukan sebelum melakukan update
        if ($existingRecord) {
            $existingRecord->update([
                'pulang' => 1,
                'image_pulang' => $existingRecord->image_masuk,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            return response()->json('Absen pulang telah dilaporkan');
        } else {
            return response()->json('Tidak ada record yang ditemukan untuk diupdate', 404);
        }
    }

    public function lapor_tanpa_keterangan($id_security)
    {
        $tgl_hari_ini = Carbon::now('Asia/Jakarta')->format('Y-m-d');

        // Cek apakah sudah ada record dengan id_user dan tanggal yang sama
        $existingRecord = Absen::where('id_user', $id_security)
            ->whereDate('created_at', $tgl_hari_ini)
            ->first();

        if (!$existingRecord) {
            // Jika tidak ada data yang sama, tambahkan data baru
            $data = [
                'id_user' => $id_security,
                'masuk' => 1,
                'pulang' => 4,
                'created_at' => Carbon::now('Asia/Jakarta'), // Menyertakan waktu saat ini
                'updated_at' => Carbon::now('Asia/Jakarta'), // Menyertakan waktu saat ini
            ];
            Absen::create($data);
            return response()->json('Data berhasil ditambahkan');
        } else {
            // Jika data sudah ada, skip
            return response()->json('Data sudah ada, tidak perlu ditambahkan');
        }
    }

    public function isi_absen_agustus()
    {
        $anggota = User::where('id_wilayah', 5)->whereBetween('id', [372, 428])->get();
        $jam_masuk = ' 07:00:00';
        $jam_pulang = ' 15:00:00';
        $image = 'absensi.jpg';
        $bulan_awal = '2024-08-01';
        foreach ($anggota as $a) {
            for ($i = 27; $i <= 31; $i++) {
                // Membuat tanggal untuk setiap hari dari 1 hingga 26 Agustus
                $tanggal = Carbon::parse($bulan_awal)->addDays($i - 1)->toDateString();

                $data = [
                    'id_user' => $a->id,
                    'masuk' => '1',
                    'pulang' => '1',
                    'image_masuk' => $image,
                    'image_pulang' => $image,
                    'created_at' => $tanggal . ' ' . $jam_masuk,
                    'updated_at' => $tanggal . ' ' . $jam_pulang,
                ];
                Absen::create($data);
            }
        }
        return response()->json('ok');
    }


    public function detail_patroli(Request $request)
    {
        $id_user = $request->id_user;
        $tanggal = $request->tanggal;
        $id_sub_wilayah = $request->id_sub_wilayah;

        $patrolis = Patroli::with(['user', 'images', 'titik_patroli.sub_wilayah'])
            ->where('id_user', $id_user)
            ->whereDate('created_at', $tanggal)
            ->whereHas('titik_patroli', function ($query) use ($id_sub_wilayah) {
                $query->where('id_wilayah', $id_sub_wilayah);
            })
            ->get();

        return response()->json($patrolis);
    }

    public function daftar_regu($id_wilayah)
    {
        $data = SubWilayah::with('regu')->where('id_wilayah', $id_wilayah)->get();
        return response()->json($data);
    }

    public function get_jam_absen_user($idjamabsen)
    {
        $data = JamPresensiSub::where('id', $idjamabsen)->first();
        return response()->json($data);
    }

    public function get_absen_user($idabsen)
    {
        $data = JamPresensi::with('subPresensi')->where('id', $idabsen)->first();
        return response()->json($data);
    }

    public function ubah_regu_anggota($idanggota, $regu)
    {
        User::where('id', $idanggota)->update(['regu' => $regu]);
        $data = User::find($idanggota);
        return response()->json([
            'text' => "Regu " . $data->nickname . " berhasil diperbarui.",
            'bgColor' => "bg-success"
        ]);
    }

    public function get_data_sub_wilayah(Request $request)
    {
        $tanggal = $request->tanggal;
        $idWilayah = $request->id_wilayah;

        $patrolis = Patroli::whereDate('created_at', $tanggal)
            ->whereHas('titik_patroli.sub_wilayah', function ($query) use ($idWilayah) {
                $query->where('id_wilayah', $idWilayah);
            })
            ->with(['titik_patroli.sub_wilayah', 'user'])
            ->get();

        $data = [];
        $uniqueKeys = [];

        foreach ($patrolis as $patroli) {
            if ($patroli->titik_patroli) {
                $key = $patroli->id_user . '-' . $patroli->titik_patroli->id_wilayah;
                $createdAt = Carbon::parse($patroli->created_at);
                if (!in_array($key, $uniqueKeys)) {
                    $data[] = [
                        'id_sub_wilayah' => $patroli->titik_patroli->id_wilayah,
                        'id_user' => $patroli->id_user,
                        'security' => $patroli->user->nickname,
                        'image' => $patroli->user->image,
                        'jam' => $createdAt->format('H:i:s'),
                        'tanggal' => $createdAt->format('Y-m-d'),
                        'sub_wilayah' => $patroli->titik_patroli->sub_wilayah->wilayah,
                        'lokasi' => $patroli->titik_patroli->lokasi,
                        'created_at' => $patroli->created_at,
                        'updated_at' => $patroli->updated_at,
                    ];
                    $uniqueKeys[] = $key;
                }
            }
        }

        return response()->json($data);
    }

    public function get_laporan_bulanan_patroli(Request $request)
    {
        $tanggalInput = $request->tanggal;

        $date = Carbon::parse($tanggalInput);
        $bulan = $date->format('m');
        $tahun = $date->format('Y');

        $idWilayah = $request->id_wilayah;

        $patrolis = Patroli::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->whereHas('titik_patroli.sub_wilayah', function ($query) use ($idWilayah) {
                $query->where('id_wilayah', $idWilayah);
            })
            ->with(['titik_patroli.sub_wilayah', 'user'])
            ->get();

        $data = [];
        $uniqueKeys = [];

        foreach ($patrolis as $patroli) {
            if ($patroli->titik_patroli) {
                $createdAt = Carbon::parse($patroli->created_at);

                // Menambahkan tanggal ke dalam $key
                $key = $patroli->id_user . '-' . $patroli->titik_patroli->id_wilayah . '-' . $createdAt->format('Y-m-d');

                if (!in_array($key, $uniqueKeys)) {
                    $data[] = [
                        'id_sub_wilayah' => $patroli->titik_patroli->id_wilayah,
                        'id_user' => $patroli->id_user,
                        'security' => $patroli->user->nickname,
                        'image' => $patroli->user->image,
                        'jam' => $createdAt->format('H:i:s'),
                        'tanggal' => $createdAt->format('Y-m-d'),
                        'sub_wilayah' => $patroli->titik_patroli->sub_wilayah->wilayah,
                        'lokasi' => $patroli->titik_patroli->lokasi,
                        'created_at' => $patroli->created_at,
                        'updated_at' => $patroli->updated_at,
                    ];
                    $uniqueKeys[] = $key;
                }
            }
        }

        return response()->json($data);
    }

    // Patroli 
    public function get_data_pos_patroli($id_sub_wilayah)
    {
        $data = SubWilayah::with('titik_patroli')
            ->where('id', $id_sub_wilayah)->first();

        return response()->json($data);
    }
    public function get_data_pos_patroli_aktif($id_sub_wilayah, $tgl)
    {
        $data = Patroli::whereHas('titik_patroli.sub_wilayah', function ($query) use ($id_sub_wilayah) {
            $query->where('id', $id_sub_wilayah);
        })
            ->with(['titik_patroli.sub_wilayah', 'user'])
            ->where('ket', 0)
            ->whereDate('created_at', $tgl)->get();

        return response()->json($data);
    }
}
