<?php

namespace App\Http\Controllers;

use App\Models\SecondAbsenSecurity;
use App\Models\SecondBackupSecurity;
use App\Models\SecondLemburSecurity;
use App\Models\SecondAccAbsensi;
use App\Models\SecondPenempatanPersonil;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SecondAbsenSecurityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');
        if ($request->ket_absen !== 7 && $request->hasFile('photoAbsen')) {
            $image = 'absen' . time() . '.' . $request->file('photoAbsen')->extension();
            $request->file('photoAbsen')->storeAs('public/user-absen', $image);
        }

        if ($request->ket_absen == 1) {
            $sudah_absen_pulang = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->where('ket_absen', 1)
            ->whereNotNull('ket_pulang')
            ->orderBy('created_at', 'desc')
            ->first();
            $sedang_izin = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->whereIn('ket_absen', [5,6,7])
            ->orderBy('created_at', 'desc')
            ->first();
            if (!$sudah_absen_pulang && !$sedang_izin) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'shift' => $request->shift,
                    'jam_masuk' => $request->jam_masuk,
                    'ket_masuk' => $request->ket_masuk,
                    'lokasi_masuk' => $request->lokasi_masuk,
                    'ket_lokasi_masuk' => $request->ket_lokasi_masuk,
                    'lat_masuk' => $request->lat_masuk,
                    'lng_masuk' => $request->lng_masuk,
                    'img_masuk' => $image,
                    'ket_absen' => $request->ket_absen,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::create($dataAbsen);
                return response()->json([
                    'ket' => 1,
                    'message' => 'Absen berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Absen hari ini sudah dilakukan'
                ]);
            }
        } elseif ($request->ket_absen == 2) {
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
                ->where('ket_absen', 1)
                ->where('ket_pulang', null)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'jam_pulang' => $request->jam_masuk,
                    'ket_pulang' => $request->ket_masuk,
                    'lokasi_pulang' => $request->lokasi_masuk,
                    'ket_lokasi_pulang' => $request->ket_lokasi_masuk,
                    'lat_pulang' => $request->lat_masuk,
                    'lng_pulang' => $request->lng_masuk,
                    'img_pulang' => $image,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::where('id', $cek_data->id)->update($dataAbsen);
                return response()->json([
                    'ket' => 2,
                    'message' => 'Absen pulang berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Tidak ada absen masuk sebelumnya'
                ]);
            }
        } elseif ($request->ket_absen == 3) {
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->where('ket_absen', 3)
            ->whereNotNull('ket_pulang')
            ->orderBy('created_at', 'desc')
            ->first();
            if (!$cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'shift' => $request->shift,
                    'jam_masuk' => $request->jam_masuk,
                    'ket_masuk' => $request->ket_masuk,
                    'lokasi_masuk' => $request->lokasi_masuk,
                    'ket_lokasi_masuk' => $request->ket_lokasi_masuk,
                    'lat_masuk' => $request->lat_masuk,
                    'lng_masuk' => $request->lng_masuk,
                    'img_masuk' => $image,
                    'ket_absen' => $request->ket_absen,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::create($dataAbsen);
                if ($request->id_absen_terbackup) {
                    $dataBackup = SecondAbsenSecurity::where('ket_absen', 3)->where('second_user_id', $request->id_user)
                                    ->orderBy('created_at', 'DESC')->first();
                    $dataIzin = SecondAbsenSecurity::where('id', $request->id_absen_terbackup)->first();
                    $data = ['second_absen_security_id' => $dataBackup->id, 'backup_for_absen_id' => $dataIzin->id];
                    SecondBackupSecurity::create($data);

                }
                
                return response()->json([
                    'ket' => 3,
                    'message' => 'Absen backup berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Hanya bisa membackup 1 personil dalam sehari'
                ]);
            }
        }elseif ($request->ket_absen == 4) {
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
                ->where('ket_absen', 3)
                ->where('ket_pulang', null)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'jam_pulang' => $request->jam_masuk,
                    'ket_pulang' => $request->ket_masuk,
                    'lokasi_pulang' => $request->lokasi_masuk,
                    'ket_lokasi_pulang' => $request->ket_lokasi_masuk,
                    'lat_pulang' => $request->lat_masuk,
                    'lng_pulang' => $request->lng_masuk,
                    'img_pulang' => $image,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::where('id', $cek_data->id)->update($dataAbsen);
                return response()->json([
                    'ket' => 4,
                    'message' => 'Absen pulang backup berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Tidak ada absen backup masuk sebelumnya'
                ]);
            }
        } elseif ($request->ket_absen == 5) {
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->orderBy('created_at', 'desc')
            ->first();
            if (!$cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'shift' => "sakit",
                    'img_masuk' => $image,
                    'ket_masuk' => $request->ket_tidak_hadir,
                    'ket_absen' => $request->ket_absen,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::create($dataAbsen);
                return response()->json([
                    'ket' => 5,
                    'message' => 'Izin berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Absen hari ini sudah dilakukan'
                ]);
            }
        } elseif ($request->ket_absen == 6) {
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->orderBy('created_at', 'desc')
            ->first();
            if (!$cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'shift' => "izin",
                    'img_masuk' => $image,
                    'ket_masuk' => $request->ket_tidak_hadir,
                    'ket_absen' => $request->ket_absen,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                SecondAbsenSecurity::create($dataAbsen);
                return response()->json([
                    'ket' => 6,
                    'message' => 'Izin berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Absen hari ini sudah dilakukan'
                ]);
            }
        } elseif ($request->ket_absen == 7) {
            $tgl_hari_ini = Carbon::today('Asia/Jakarta');
            $cek_data = SecondAbsenSecurity::where('second_user_id', $request->id_user)
            ->where('created_at', 'like', $tgl_hari_ini->format('Y-m-d') . '%')
            ->orderBy('created_at', 'desc')
            ->first();
            if (!$cek_data) {
                $dataAbsen = [
                    'second_user_id' => $request->id_user,
                    'shift' => "tanpa keterangan",
                    'img_masuk' => 'absensi.jpg',
                    'ket_masuk' => $request->ket_tidak_hadir,
                ];
                if ($request->status == 'Sakit') {
                    $dataAbsen['ket_absen'] = 5;
                } elseif ( $request->status == 'Izin') {
                    $dataAbsen['ket_absen'] = 6;
                } else {
                    $dataAbsen['ket_absen'] = 7;
                }
                SecondAbsenSecurity::create($dataAbsen);
                return response()->json([
                    'ket' => 7,
                    'message' => 'Absen berhasil dikirim'
                ]);
            } else {
                return response()->json([
                    'ket' => null,
                    'message' => 'Absen hari ini sudah dilakukan'
                ]);
            }
        }
        
    }

    public function getAbsenTodayPerUser($id_user)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');
        $data = SecondAbsenSecurity::with(['backupSebagai.targetBackup.user', 'lembur'])
                ->where('second_user_id', $id_user)
                ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
                ->whereIn('ket_absen',[1,3])
                ->orderBy('created_at', 'desc')
                ->first();
        if ($data) {
            return response()->json($data);
        }
    }

    public function getAbsenMonthlyUser($id_user, $tgl)
    {
        // Pastikan tgl dalam format YYYY-MM-DD
        $tanggal = Carbon::parse($tgl);

        $data = SecondAbsenSecurity::with(['backupSebagai.targetBackup.user', 'lembur', 'verifikasi.user'])
            ->where('second_user_id', $id_user)
            ->whereYear('created_at', $tanggal->year)
            ->whereMonth('created_at', $tanggal->month)
            ->get();

        return response()->json($data);
    }

    public function getAbsenMonthlyByWilayah($id_wilayah, $tgl)
    {
        $tanggal = Carbon::parse($tgl);

        // Ambil semua user ID dari penempatan berdasarkan wilayah
        $userIds = SecondPenempatanPersonil::where('second_wilayah_id', $id_wilayah)
            ->orderBy('second_role_id')
            ->pluck('second_user_id');

        // Ambil semua absen dari user-user tersebut dalam bulan dan tahun yang dimaksud
        $data = SecondAbsenSecurity::with(['backupSebagai.targetBackup.user', 'lembur', 'verifikasi.user', 'user'])
            ->whereIn('second_user_id', $userIds)
            ->whereYear('created_at', $tanggal->year)
            ->whereMonth('created_at', $tanggal->month)
            ->get();

        return response()->json($data);
    }

    public function getAbsenDailyWilayah($id_wilayah, $tgl)
    {
        $data = SecondPenempatanPersonil::with([
            'user.dataAbsen' => function ($query) use ($tgl) {
                $query->whereDate('created_at', $tgl);
            }, 'regu', 'user.dataAbsen.verifikasi.user', 'user.dataAbsen.backupSebagai.targetBackup.user', 'user.dataAbsen.dibackupOleh.backuper.user', 'user.dataAbsen.lembur', 'user.penempatan.role', 'user.penempatan.regu'
        ])
        ->where('second_wilayah_id', $id_wilayah)
        ->get();

        return response()->json($data);
    }

    public function getAbsenDailyWilayahAktif($id_wilayah, $tgl)
    {
        $data = SecondAbsenSecurity::with([
            'user.penempatan' => function ($query) use ($id_wilayah) {
                $query->where('second_wilayah_id', $id_wilayah);
            }
            ])->whereDate('created_at', $tgl)->get();

        return response()->json($data);
    }

    public function kirimLembur(Request $request) 
    {
        $validated = $request->validate([
            'id_absen'       => 'required|integer|exists:second_absen_securities,id',
            'status_lembur'  => 'required|string|max:255',
            'ket_lembur'     => 'nullable|string|max:1000',
        ]);

        SecondLemburSecurity::create([
            'second_absen_security_id' => $validated['id_absen'],
            'status_lembur'            => $validated['status_lembur'],
            'ket'                      => $validated['ket_lembur'] ?? null,
        ]);

        return response()->json(['message' => 'Lembur berhasil dikirim.'], 201);
    }

    public function kirimBatalLembur($id)
    {
        $lembur = SecondLemburSecurity::find($id);

        if (!$lembur) {
            return response()->json(['message' => 'Data lembur tidak ditemukan.'], 404);
        }

        $lembur->delete();

        return response()->json(['message' => 'Data lembur berhasil dibatalkan (dihapus).'], 200);
    }

    public function kirimVerifikasi(Request $request)
    {
        $validated = $request->validate([
            'second_user_id'           => 'required|integer|exists:second_users,id',
            'second_absen_security_id' => 'required|integer|exists:second_absen_securities,id',
            'status'                   => 'required|string|max:255',
            'ket'                      => 'nullable|string|max:1000',
        ]);

        $data = SecondAccAbsensi::where('second_user_id', $validated['second_user_id'])
            ->where('second_absen_security_id', $validated['second_absen_security_id'])
            ->first();

        if ($data) {
            // Update jika data sudah ada
            $data->update([
                'status'     => $validated['status'],
                'ket'        => $validated['ket'] ?? null,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);
        } else {
            // Buat baru jika belum ada
            SecondAccAbsensi::create([
                'second_user_id'           => $validated['second_user_id'],
                'second_absen_security_id' => $validated['second_absen_security_id'],
                'status'                   => $validated['status'],
                'ket'                      => $validated['ket'] ?? null,
                'created_at'               => Carbon::now('Asia/Jakarta'),
                'updated_at'               => Carbon::now('Asia/Jakarta'),
            ]);
        }

        return response()->json(['message' => 'Verifikasi berhasil diproses.'], 201);
    }



    /**
     * Display the specified resource.
     */
    public function show(SecondAbsenSecurity $secondAbsenSecurity)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SecondAbsenSecurity $secondAbsenSecurity)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondAbsenSecurity $secondAbsenSecurity)
    {
        //
    }
}
