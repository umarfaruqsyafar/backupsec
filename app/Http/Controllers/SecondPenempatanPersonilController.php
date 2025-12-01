<?php

namespace App\Http\Controllers;

use App\Models\SecondPenempatanPersonil;
use App\Models\SecondShiftPersonil;
use Illuminate\Http\Request;

class SecondPenempatanPersonilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getPenempatan()
    {
        // Menampilkan semua data penempatan beserta relasi
        $penempatans = SecondPenempatanPersonil::with(['user', 'wilayah', 'role', 'regu', 'shifts.jamAbsen'])->get();
        return response()->json($penempatans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function penempatan(Request $request)
    {
        $request->validate([
            'data_id_anggota' => 'required|array',
            'second_regu_id' => 'required|integer',
            'second_role_id' => 'required|integer',
            'second_wilayah_id' => 'required|integer',
        ]);

        foreach ($request->data_id_anggota as $userId) {
            SecondPenempatanPersonil::updateOrCreate(
                ['second_user_id' => $userId],
                [
                    'second_regu_id' => $request->second_regu_id,
                    'second_role_id' => $request->second_role_id,
                    'second_wilayah_id' => $request->second_wilayah_id,
                ]
            );
        }

        return response()->json(['message' => 'Penempatan berhasil diproses']);
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondPenempatanPersonil $secondPenempatanPersonil)
    {
        //
    }

    public function getPersonilPerWilayahTidakHadir($id_wilayah)
    {
        $data = SecondPenempatanPersonil::where('second_wilayah_id', $id_wilayah)
            ->whereHas('user.personilTidakHadirToday')
            ->with(['user.personilTidakHadirToday', 'user.penempatan', 'user.shift.jamAbsen'])    
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePenempatan(Request $request, $secondUserId)
    {
        $request->validate([
            'second_user_id' => 'required|integer',
            'second_regu_id' => 'required|integer',
            'second_role_id' => 'required|integer',
            'second_wilayah_id' => 'required|integer',
        ]);

        $penempatan = SecondPenempatanPersonil::where('second_user_id', $secondUserId)->first();

        if ($penempatan) {
            // Update jika sudah ada
            $penempatan->update([
                'second_regu_id' => $request->second_regu_id,
                'second_role_id' => $request->second_role_id,
                'second_wilayah_id' => $request->second_wilayah_id,
            ]);
        }

        return response()->json(['message' => 'Penempatan berhasil diubah']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyPenempatan($secondUserId)
    {
        // Hapus dari tabel Penempatan Personil (kalau ada)
        $penempatan = SecondPenempatanPersonil::where('second_user_id', $secondUserId)->first();
        if ($penempatan) {
            $penempatan->delete();
        }

        // Hapus dari tabel Shift Personil (kalau ada)
        $shift = SecondShiftPersonil::where('second_user_id', $secondUserId)->first();
        if ($shift) {
            $shift->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus (jika ada)'
        ]);
    }


    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids'); 
        
        // Validasi jika $ids adalah array dan tidak kosong
        if (is_array($ids) && count($ids) > 0) {
            try {
                $deletedCount = SecondPenempatanPersonil::whereIn('second_user_id', $ids)->delete();
                $deletedCountShift = SecondShiftPersonil::whereIn('second_user_id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }

}
