<?php

namespace App\Http\Controllers;

use App\Models\SecondNilaiLaporan;
use Illuminate\Http\Request;

class SecondNilaiLaporanController extends Controller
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
    public function addNilaiLaporan(Request $request)
    {
        // validasi input
        $validated = $request->validate([
            'second_laporan_mg_id' => 'required|exists:second_laporan_mgs,id',
            'nilai' => 'required|integer|min:1|max:5',
            'pesan' => 'nullable|string',
        ]);

        // cek data, kalau ada update, kalau belum ada create
        $nilaiLaporan = SecondNilaiLaporan::updateOrCreate(
            ['second_laporan_mg_id' => $validated['second_laporan_mg_id']], // kondisi unik
            [
                'nilai' => $validated['nilai'],
                'pesan' => $validated['pesan'] ?? null,
            ]
        );

        return response()->json([
            'message' => $nilaiLaporan->wasRecentlyCreated
                ? 'Nilai laporan berhasil ditambahkan'
                : 'Nilai laporan berhasil diperbarui',
            'data' => $nilaiLaporan
        ], 200);
    }


    /**
     * Display the specified resource.
     */
    public function show(SecondNilaiLaporan $secondNilaiLaporan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SecondNilaiLaporan $secondNilaiLaporan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondNilaiLaporan $secondNilaiLaporan)
    {
        //
    }
}
