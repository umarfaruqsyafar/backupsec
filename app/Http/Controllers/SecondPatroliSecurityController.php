<?php

namespace App\Http\Controllers;

use App\Models\SecondPatroliSecurity;
use App\Models\SecondAreaWilayah;
use App\Models\SecondGambarPatroliSecurity;
use App\Models\SecondAccPatroli;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SecondPatroliSecurityController extends Controller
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
        // Validasi input
        $validated = $request->validate([
            'second_user_id' => 'required|exists:second_users,id',
            'second_titik_patroli_id' => 'required|exists:second_titik_patrolis,id',
            'lat' => 'nullable|string',
            'lng' => 'nullable|string',
            'ket_lokasi' => 'nullable|string',
            'jam' => 'nullable|string',
            'status' => 'nullable|string',
            'situasi' => 'nullable|string',
            'ket_patroli' => 'nullable|string',
        ]);

        // Simpan data patroli
        // Cek terlebih dahulu ada patroli dengan id_titik_patroli yg sama dengan ket = 0 atau tidak
        $cek_patroli = SecondPatroliSecurity::where('second_titik_patroli_id', $request->second_titik_patroli_id)
                        ->where('ket_patroli', 0)->first();
        // Jika belum ada, simpan
        if (!$cek_patroli) {
            // Simpan data patroli
            $validated['created_at'] = Carbon::now('Asia/Jakarta');
            $validated['updated_at'] = Carbon::now('Asia/Jakarta');
            $patroli = SecondPatroliSecurity::create($validated);

            // Proses upload maksimal 5 gambar
            for ($i = 0; $i < 5; $i++) {
                $dataImagePos = 'dataImagePos' . $i;

                if ($request->hasFile($dataImagePos)) {
                    $file = $request->file($dataImagePos);
                    $ekstensi = $file->extension();

                    if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
                        $filename = time() . '_' . $i . '.' . $ekstensi;
                        $file->storeAs('public/user-patroli', $filename);

                        SecondGambarPatroliSecurity::create([
                            'second_patroli_security_id' => $patroli->id,
                            'img' => $filename,
                        ]);
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Patroli berhasil disimpan',
                'data' => $patroli
            ]);
        }

        // Jika sudah ada data dengan ket_patroli = 0, jangan simpan
        return response()->json([
            'status' => 'failed',
            'message' => 'Patroli sudah tercatat sebelumnya untuk titik ini.'
        ], 409);
    }

    public function getDataPatroliAktif($id_wilayah)
    {
        $data = SecondAreaWilayah::where('second_wilayah_id', $id_wilayah)
            ->whereHas('titikPatroli', function ($query) {
                $query->whereHas('laporanPatroli', function ($q) {
                    $q->where('ket_patroli', 0);
                });
            })
            ->with([
                'titikPatroli' => function ($query) {
                    $query->whereHas('laporanPatroli', function ($q) {
                        $q->where('ket_patroli', 0);
                    });
                },
                'titikPatroli.laporanPatroli' => function ($query) {
                    $query->where('ket_patroli', 0);
                },
                'titikPatroli.laporanPatroli.gambarPatroli',
                'titikPatroli.laporanPatroli.user',
            ])
            ->get();

        return $data;
    }

    public function getDataPatroliWilayah($id_wilayah, Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $query = SecondPatroliSecurity::where('ket_patroli', '!=', 0)
            ->groupBy('second_user_id', 'updated_at')
            ->whereHas('titikPatroli.area', function ($q) use ($id_wilayah) {
                $q->where('second_wilayah_id', $id_wilayah);
            });

        $query2 = SecondPatroliSecurity::with('verifikasi.user')
            ->where('ket_patroli', '!=', 0)
            ->whereHas('titikPatroli.area', function ($q) use ($id_wilayah) {
                $q->where('second_wilayah_id', $id_wilayah);
            });

        if (!$tgl_awal && !$tgl_akhir) {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $query->whereDate('updated_at', $today);
            $query2->whereDate('updated_at', $today);

        } elseif ($tgl_awal && !$tgl_akhir) {
            $query->whereDate('updated_at', $tgl_awal);
            $query2->whereDate('updated_at', $tgl_awal);

        } elseif ($tgl_awal && $tgl_akhir) {
            $start = Carbon::parse($tgl_awal)->startOfDay();
            $end   = Carbon::parse($tgl_akhir)->endOfDay();

            $query->whereBetween('updated_at', [$start, $end]);
            $query2->whereBetween('updated_at', [$start, $end]);
        }

        // Ambil hasil utama (yang digroup)
        $data = $query->with([
            'titikPatroli',
            'titikPatroli.area',
            'user',
            'user.penempatan.role',
            'user.penempatan.regu',
        ])->get();

        // Ambil detail (tanpa groupBy)
        $detailData = $query2->with([
            'titikPatroli',
            'titikPatroli.area',
            'user',
            'verifikasi.user',
            'gambarPatroli'
        ])->get();

        // Gabungkan
        $data = $data->map(function ($item) use ($detailData) {
            $item->detail = $detailData->filter(function ($d) use ($item) {
                return $d->second_user_id == $item->second_user_id &&
                    $d->updated_at == $item->updated_at;
            })->values();
            return $item;
        });

        return response()->json($data);
    }


    public function kirimLaporanSelesai($id_user)
    {
        // Set zona waktu ke Asia/Jakarta
        $now = Carbon::now('Asia/Jakarta');

        // Update semua patroli yang belum selesai
        $updated = SecondPatroliSecurity::where('second_user_id', $id_user)
                    ->where('ket_patroli', 0)
                    ->update([
                        'ket_patroli' => 1,
                        'updated_at' => $now
                    ]);

        return response()->json(['status' => 'success', 'updated' => $updated]);
    }

    public function kirimPatroliBatal($id_user)
    {
        // Set zona waktu ke Asia/Jakarta
        $now = Carbon::now('Asia/Jakarta');

        // Update semua patroli yang belum selesai
        $updated = SecondPatroliSecurity::where('second_user_id', $id_user)
                    ->where('ket_patroli', 0)
                    ->update([
                        'ket_patroli' => 2,
                        'updated_at' => $now
                    ]);

        return response()->json(['status' => 'success', 'updated' => $updated]);
    }

    public function getDataPatroliBulanan(Request $request, $id_wilayah)
    {
        $tanggalInput = $request->query('tanggal', now()->toDateString());
        $carbonTanggal = Carbon::parse($tanggalInput);
        $tgl_awal = $carbonTanggal->copy()->startOfMonth()->toDateString();
        $tgl_akhir = $carbonTanggal->copy()->endOfMonth()->endOfDay()->toDateTimeString();

        $tglBulanIni = $tgl_awal . ' - ' . $tgl_akhir;

        $query = SecondPatroliSecurity::where('ket_patroli', '!=', 0)
            ->groupBy('second_user_id', 'updated_at')
            ->whereHas('titikPatroli.area', function ($q) use ($id_wilayah) {
                $q->where('second_wilayah_id', $id_wilayah);
            });

        $query2 = SecondPatroliSecurity::with('verifikasi.user')
            ->where('ket_patroli', '!=', 0)
            ->whereHas('titikPatroli.area', function ($q) use ($id_wilayah) {
                $q->where('second_wilayah_id', $id_wilayah);
            });

        if (!$tgl_awal && !$tgl_akhir) {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $query->whereDate('updated_at', $today);
            $query2->whereDate('updated_at', $today);

        } elseif ($tgl_awal && !$tgl_akhir) {
            $query->whereDate('updated_at', $tgl_awal);
            $query2->whereDate('updated_at', $tgl_awal);

        } elseif ($tgl_awal && $tgl_akhir) {
            $start = Carbon::parse($tgl_awal)->startOfDay();
            $end   = Carbon::parse($tgl_akhir)->endOfDay();

            $query->whereBetween('updated_at', [$start, $end]);
            $query2->whereBetween('updated_at', [$start, $end]);
        }

        // Ambil hasil utama (yang digroup)
        $data = $query->with([
            'titikPatroli',
            'titikPatroli.area',
            'user',
            'user.penempatan.role',
            'user.penempatan.regu',
        ])->get();

        // Ambil detail (tanpa groupBy)
        $detailData = $query2->with([
            'titikPatroli',
            'titikPatroli.area',
            'user',
            'verifikasi.user',
            'gambarPatroli'
        ])->get();

        // Gabungkan
        $data = $data->map(function ($item) use ($detailData) {
            $item->detail = $detailData->filter(function ($d) use ($item) {
                return $d->second_user_id == $item->second_user_id &&
                    $d->updated_at == $item->updated_at;
            })->values();
            return $item;
        });

        return response()->json([
            'tanggal_range' => $tglBulanIni,
            'data' => $data
        ]);
    }

    public function kirimVerifikasi(Request $request)
    {
        $validated = $request->validate([
            'second_user_id'           => 'required|integer|exists:second_users,id',
            'second_patroli_security_id' => 'required|integer|exists:second_patroli_securities,id',
            'status'                   => 'required|string|max:255',
            'ket'                      => 'nullable|string|max:1000',
        ]);

        $data = SecondAccPatroli::where('second_patroli_security_id', $validated['second_patroli_security_id'])
            ->first();

        if ($data) {
            // Update jika data sudah ada
            $data->update([
                'second_user_id' => $validated['second_user_id'],
                'status'     => $validated['status'],
                'ket'        => $validated['ket'] ?? null,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);
        } else {
            // Buat baru jika belum ada
            SecondAccPatroli::create([
                'second_user_id'           => $validated['second_user_id'],
                'second_patroli_security_id' => $validated['second_patroli_security_id'],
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
    public function show(SecondPatroliSecurity $secondPatroliSecurity)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SecondPatroliSecurity $secondPatroliSecurity)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondPatroliSecurity $secondPatroliSecurity)
    {
        //
    }
}
