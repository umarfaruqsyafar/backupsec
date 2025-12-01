<?php

namespace App\Http\Controllers;

use App\Models\SecondWilayahMap;
use Illuminate\Http\Request;

class SecondWilayahMapController extends Controller
{
    public function addMap(Request $request)
    {
        // validasi input
        $validated = $request->validate([
            'second_wilayah_id' => 'required|exists:second_wilayahs,id',
            'iframe'            => 'nullable|string',
        ]);

        // update kalau sudah ada, create kalau belum
        $map = SecondWilayahMap::updateOrCreate(
            ['second_wilayah_id' => $validated['second_wilayah_id']], // kondisi unik
            $validated                                               // data update
        );

        return response()->json([
            'status'  => true,
            'message' => $map->wasRecentlyCreated
                ? 'Map wilayah berhasil ditambahkan'
                : 'Map wilayah berhasil diperbarui',
            'data'    => $map
        ]);
    }
}
