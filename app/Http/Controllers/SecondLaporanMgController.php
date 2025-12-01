<?php

namespace App\Http\Controllers;

use App\Models\SecondLaporanMg;
use App\Models\SecondPesan;
use App\Models\SecondLihatPesan;
use Illuminate\Http\Request;

class SecondLaporanMgController extends Controller
{
    public function getDataLaporanByWlayah($id_wilayah)
    {
        $data = SecondLaporanMg::with(['pesan.dilihat', 'nilai'])
            ->where('second_wilayah_id', $id_wilayah)
            ->orderBy('id', 'DESC')
            ->get();
        return response()->json($data);
    }

    public function getDataLaporanAll()
    {
        $data = SecondLaporanMg::with(['pesan.dilihat', 'nilai'])
            ->orderBy('id', 'DESC')
            ->get();
        return response()->json($data);
    }

    public function getDataLaporanDetail($id_laporan)
    {
        $data = SecondLaporanMg::with(['pesan', 'pesan.userHo.departemenStaff.departemen', 'pesan.userWilayah.wilayahMg.wilayah', 'nilai'])
            ->where('id', $id_laporan)
            ->orderBy('id', 'DESC')
            ->first();
        return response()->json($data);
    }
    /**
     * Display a listing of the resource.
     */
    public function addLaporanMg(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'second_user_id'    => 'required|exists:second_users,id',
            'second_wilayah_id' => 'required|exists:second_wilayahs,id',
            'category'          => 'required|string',
            'pesan'             => 'required|string',
        ]);

        // 2. Simpan ke laporan_mg
        $laporan = SecondLaporanMg::create([
            'second_user_id'    => $validated['second_user_id'],
            'second_wilayah_id' => $validated['second_wilayah_id'],
            'category'          => $validated['category'],
            'status'            => 0, // default atau sesuai kebutuhan
        ]);

        // 3. Simpan pesan awal ke second_pesans
        SecondPesan::create([
            'second_laporan_mg_id' => $laporan->id,
            'mg_wilayah_id'        => $validated['second_user_id'],
            'staff_ho_id'          => null,
            'pesan'                => $validated['pesan'],
            'file'                 => null,
        ]);

        // setelah create laporan & pesan
        event(new \App\Events\LaporanCreated(
            $laporan->second_wilayah_id,
            $laporan->category,
            $validated['pesan'],
            'mgToHo'
        ));

        return response()->json([
            'success' => true,
            'laporan_id' => $laporan->id,
            'message' => 'Laporan dan pesan berhasil dibuat'
        ]);
    }

    public function lihatPesan($id_user, $id_laporan)
    {
        $laporan = SecondLaporanMg::with(['pesan'])
        ->where('id', $id_laporan)
        ->first();

        if (!$laporan) {
            return response()->json(['message' => 'Laporan tidak ditemukan'], 404);
        }

        foreach ($laporan->pesan as $pesan) {
            // step 1: hanya pesan dari staff HO
            if (!is_null($pesan->staff_ho_id)) {
                // step 2: cek apakah sudah ada di SecondLihatPesan
                $sudahAda = SecondLihatPesan::where('second_pesan_id', $pesan->id)
                    ->where('second_user_id', $id_user)
                    ->exists();

                // step 3: kalau belum ada → create
                if (!$sudahAda) {
                    SecondLihatPesan::create([
                        'second_pesan_id' => $pesan->id,
                        'second_user_id'  => $id_user,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Pesan sudah ditandai dilihat',
        ]);
    }

    public function lihatPesanMg($id_user, $id_laporan)
    {
        $laporan = SecondLaporanMg::with(['pesan'])
        ->where('id', $id_laporan)
        ->first();

        if (!$laporan) {
            return response()->json(['message' => 'Laporan tidak ditemukan'], 404);
        }

        foreach ($laporan->pesan as $pesan) {
            // step 1: hanya pesan dari staff HO
            if (!is_null($pesan->mg_wilayah_id)) {
                // step 2: cek apakah sudah ada di SecondLihatPesan
                $sudahAda = SecondLihatPesan::where('second_pesan_id', $pesan->id)
                    ->where('second_user_id', $id_user)
                    ->exists();

                // step 3: kalau belum ada → create
                if (!$sudahAda) {
                    SecondLihatPesan::create([
                        'second_pesan_id' => $pesan->id,
                        'second_user_id'  => $id_user,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Pesan sudah ditandai dilihat',
        ]);
    }

    public function addPesanToHo(Request $request)
    {
        $data = [
            'id_laporan' => $request->id_laporan,
            'id_user' => $request->id_user,
        ];

        $image = null;
        if ($request->file) {
            $image = $request->file->getClientOriginalName();
            $request->file->storeAs('public/img-laporan', $image);
            $data['file'] = $image;
        }
        $data['pesan'] = null;
        if ($request->pesan) {
            $data['pesan'] = $request->pesan;
        }

        SecondPesan::create([
            'second_laporan_mg_id' => $request->id_laporan,
            'mg_wilayah_id'        => $request->id_user,
            'staff_ho_id'          => null,
            'pesan'                => $data['pesan'],
            'file'                 => $image,
        ]);

        // setelah create laporan & pesan
        event(new \App\Events\LaporanCreated(
            $request->id_wilayah,
            $request->category,
            $data['pesan'],
            'mgToHo'
        ));

        return response()->json([
            'success' => true,
            'laporan_id' => $request->id_laporan,
            'message' => 'Laporan dan pesan berhasil dibuat'
        ]);
    }

    public function addPesanToMg(Request $request)
    {
        $data = [
            'id_laporan' => $request->id_laporan,
            'id_user' => $request->id_user,
        ];

        $image = null;
        if ($request->file) {
            $image = $request->file->getClientOriginalName();
            $request->file->storeAs('public/img-laporan', $image);
            $data['file'] = $image;
        }
        $data['pesan'] = null;
        if ($request->pesan) {
            $data['pesan'] = $request->pesan;
        }

        SecondPesan::create([
            'second_laporan_mg_id' => $request->id_laporan,
            'mg_wilayah_id'          => null,
            'staff_ho_id'        => $request->id_user,
            'pesan'                => $data['pesan'],
            'file'                 => $image,
        ]);

        // setelah create laporan & pesan
        event(new \App\Events\LaporanCreated(
            $request->id_wilayah,
            $request->category,
            $data['pesan'],
            'hoToMg'
        ));

        return response()->json([
            'success' => true,
            'laporan_id' => $request->id_laporan,
            'message' => 'Laporan dan pesan berhasil dibuat'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondLaporanMg $secondLaporanMg)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SecondLaporanMg $secondLaporanMg)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondLaporanMg $secondLaporanMg)
    {
        //
    }
}
