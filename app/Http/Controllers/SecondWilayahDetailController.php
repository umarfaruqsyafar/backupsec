<?php

namespace App\Http\Controllers;

use App\Models\SecondWilayahDetail;
use Illuminate\Http\Request;

class SecondWilayahDetailController extends Controller
{
    public function addDetail(Request $request)
    {
        // validasi input
        $validated = $request->validate([
            'second_wilayah_id' => 'required|exists:second_wilayahs,id',
            'awal_kontrak'      => 'nullable|string',
            'akhir_kontrak'     => 'nullable|string',
            'total_personil'    => 'nullable|string',
        ]);

        // update kalau sudah ada, create kalau belum
        $detail = SecondWilayahDetail::updateOrCreate(
            ['second_wilayah_id' => $validated['second_wilayah_id']], // kondisi unik
            $validated                                               // data yang diisi
        );

        return response()->json([
            'status'  => true,
            'message' => $detail->wasRecentlyCreated
                ? 'Detail wilayah berhasil ditambahkan'
                : 'Detail wilayah berhasil diperbarui',
            'data'    => $detail
        ]);
    }

}
