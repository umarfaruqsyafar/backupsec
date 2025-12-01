<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\AbsenDetail;
use App\Models\JamPresensi;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function kirim_absensi(Request $request)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');
        if($request->status_absen == 1) {
            // Mengambil data absen dalam rentang tanggal kemarin hingga hari ini, diurutkan berdasarkan created_at descending
            $cek_data = Absen::where('id_user', $request->id_user)
                ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
                ->where('masuk', 1)
                ->where('pulang', 0)
                ->orderBy('created_at', 'desc')
                ->first();
            if (!$cek_data) {
                // Gambar
                $image = 'absen' . time() . '.' . $request->photoAbsen->extension();
                $request->photoAbsen->storeAs('public/user-absen', $image);
                $dataAbsen = [
                    'id_user' => $request->id_user,
                    'masuk' => 1,
                    'pulang' => 0,
                    'image_masuk' => $image,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                Absen::create($dataAbsen);
                $absenBaru = Absen::where('id_user', $request->id_user)
                    ->orderBy('created_at', 'desc')
                    ->first();
                $dataKetAbsen = [
                    'id_absen' => $absenBaru->id,
                    'shift' => $request->shift,
                    'status_jam_masuk' => $request->status_jam,
                    'status_jarak_masuk' => $request->status_jarak,
                ];
                AbsenDetail::create($dataKetAbsen);
                return response()->json(1);
            } 
        } elseif($request->status_absen == 2) {
            // Mengambil data absen terakhir yg belum pulang
            $cek_data = Absen::where('id_user', $request->id_user)
                ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
                ->where('masuk', 1)
                ->where('pulang', 0)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($cek_data) {
                // Gambar
                $image = 'absen' . time() . '.' . $request->photoAbsen->extension();
                $request->photoAbsen->storeAs('public/user-absen', $image);
                $dataAbsen = [
                    'pulang' => 1,
                    'image_pulang' => $image,
                    'updated_at' => $request->created_at,
                ];
                Absen::where('id', $cek_data->id)->update($dataAbsen);
                $dataKetAbsen = [ 
                    'status_jam_pulang' => $request->status_jam,
                    'status_jarak_pulang' => $request->status_jarak,
                ];
                AbsenDetail::where('id_absen', $cek_data->id)->update($dataKetAbsen);
                
                return response()->json(2);
            }
        } elseif($request->status_absen == 3) {
            // Mengambil data absen dalam rentang tanggal kemarin hingga hari ini, diurutkan berdasarkan created_at descending
            $cek_data = Absen::where('id_user', $request->id_user)
                ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
                ->where('masuk', 2)
                ->where('pulang', 0)
                ->orderBy('created_at', 'desc')
                ->first();
            if (!$cek_data) {
                // Gambar
                $image = 'absen' . time() . '.' . $request->photoAbsen->extension();
                $request->photoAbsen->storeAs('public/user-absen', $image);
                $dataAbsen = [
                    'id_user' => $request->id_user,
                    'masuk' => 2,
                    'pulang' => 0,
                    'image_masuk' => $image,
                    'created_at' => $request->created_at,
                    'updated_at' => $request->created_at,
                ];
                Absen::create($dataAbsen);
                $absenBaru = Absen::where('id_user', $request->id_user)
                    ->orderBy('created_at', 'desc')
                    ->first();
                $dataKetAbsen = [
                    'id_absen' => $absenBaru->id,
                    'shift' => $request->shift,
                    'status_jam_masuk' => $request->status_jam,
                    'status_jarak_masuk' => $request->status_jarak,
                ];
                AbsenDetail::create($dataKetAbsen);
                return "true";
            } else {
                // Sudah absen hari ini dan belum pulang
                return "false";
            }
        } elseif($request->status_absen == 4) {
            // Mengambil data absen terakhir yg belum pulang
            $cek_data = Absen::where('id_user', $request->id_user)
                ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
                ->where('masuk', 2)
                ->where('pulang', 0)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($cek_data) {
                // Gambar
                $image = 'absen' . time() . '.' . $request->photoAbsen->extension();
                $request->photoAbsen->storeAs('public/user-absen', $image);
                $dataAbsen = [
                    'pulang' => 2,
                    'image_pulang' => $image,
                    'updated_at' => $request->created_at,
                ];
                Absen::where('id', $cek_data->id)->update($dataAbsen);
                $dataKetAbsen = [ 
                    'status_jam_pulang' => $request->status_jam,
                    'status_jarak_pulang' => $request->status_jarak,
                ];
                AbsenDetail::where('id_absen', $cek_data->id)->update($dataKetAbsen);
                return "true";
            } else {
                // Tidak ada absen masuk sebelumnya
                return "false";
            }
        } elseif($request->status_absen == 5) {
            // Sakit 
        } elseif($request->status_absen == 6) {
            // Izin 
        } elseif($request->status_absen == 7) {
            // Tanpa Keterangan 
        }

        return response()->json($request->id_user);
    }

    public function cek_absen_masuk($id_user)
    {
        // Mendapatkan tanggal hari ini dan kemarin
        $tgl_hari_ini = Carbon::today('Asia/Jakarta');
        $tgl_kemarin = Carbon::yesterday('Asia/Jakarta');
        // Mengambil data absen dalam rentang tanggal kemarin hingga hari ini, diurutkan berdasarkan created_at descending
        $data = Absen::with('absen_detail')
            ->where('id_user', $id_user)
            ->whereBetween('created_at', [$tgl_kemarin->startOfDay(), $tgl_hari_ini->endOfDay()])
            ->where('masuk', 1)
            ->where('pulang', 0)
            ->orderBy('created_at', 'desc')
            ->first();
        if ($data) {
            return response()->json($data);
        }
    }

    public function shift_user($id_absen)
    {
        $data = JamPresensi::with('subPresensi')->where('id', $id_absen)->first();
        return response()->json($data);
    }

    public function data_tidak_hadir($id_wilayah)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString(); // Mendapatkan tanggal hari ini (YYYY-MM-DD)

        $data = Absen::with('user')
            ->whereIn('masuk', [1, 3, 4, 5])
            ->whereDate('created_at', $today) // Filter absen hanya untuk hari ini
            ->whereHas('user', function ($query) use ($id_wilayah) {
                $query->where('id_wilayah', $id_wilayah);
            })
            ->get();

        return response()->json($data);
    }
    
}
