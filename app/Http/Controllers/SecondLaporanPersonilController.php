<?php

namespace App\Http\Controllers;

use App\Models\SecondLaporanPersonil;
use App\Models\SecondImgLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SecondLaporanPersonilController extends Controller
{
    public function getLaporan(Request $request, $id_wilayah)
    {
        $tgl_awal  = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $query = SecondLaporanPersonil::with(['images', 'category', 'user', 'user.penempatan.role', 'user.penempatan.regu',])
            ->where('second_wilayah_id', $id_wilayah);

        if ($tgl_awal && !$tgl_akhir) {
            // Tanggal awal saja (hari itu)
            $query->whereDate('created_at', Carbon::parse($tgl_awal));
        } elseif ($tgl_awal && $tgl_akhir) {
            // Range tanggal awal - akhir
            $start = Carbon::parse($tgl_awal)->startOfDay(); 
            $end   = Carbon::parse($tgl_akhir)->endOfDay();   
            $query->whereBetween('created_at', [$start, $end]);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        return response()->json($data);
    }
    public function getLastLaporan($id_wilayah)
    {
        $data = SecondLaporanPersonil::with([
                'images',
                'category',
                'user',
                'user.penempatan.role',
                'user.penempatan.regu',
            ])
            ->where('second_wilayah_id', $id_wilayah)
            ->orderBy('created_at', 'desc')
            ->take(3) // ambil 3 data
            ->get();

        return response()->json($data);
    }
    public function addLaporan(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'second_user_id'             => 'required|exists:second_users,id',
            'second_wilayah_id'          => 'required|exists:second_wilayahs,id',
            'second_category_laporan_id' => 'required|exists:second_category_laporans,id',
            'laporan'                    => 'nullable|string',
        ]);

        // Simpan ke database
        $laporan = SecondLaporanPersonil::create($validated);

        // Proses upload maksimal 5 gambar
            for ($i = 0; $i < 5; $i++) {
                $dataImagePos = 'dataImagePos' . $i;

                if ($request->hasFile($dataImagePos)) {
                    $file = $request->file($dataImagePos);
                    $ekstensi = $file->extension();

                    if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
                        $filename = time() . '_' . $i . '.' . $ekstensi;
                        $file->storeAs('public/img-laporan-personil', $filename);

                        SecondImgLaporan::create([
                            'second_laporan_personil_id' => $laporan->id,
                            'img' => $filename,
                        ]);
                    }
                }
            }

        return response()->json([
            'message' => 'Laporan berhasil ditambahkan',
            'data'    => $laporan
        ], 201);
    }
}
