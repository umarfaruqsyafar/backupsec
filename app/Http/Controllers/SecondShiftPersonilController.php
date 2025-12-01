<?php

namespace App\Http\Controllers;

use App\Models\SecondShiftPersonil;
use Illuminate\Http\Request;

class SecondShiftPersonilController extends Controller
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
    public function addShift(Request $request)
    {
        $request->validate([
            'data_id_anggota' => 'required|array',
            'data_id_shift' => 'required|array',
        ]);

        foreach ($request->data_id_anggota as $userId) {
            foreach ($request->data_id_shift as $shiftId) {
                $exists = SecondShiftPersonil::where('second_user_id', $userId)
                    ->where('second_jam_absen_id', $shiftId)
                    ->exists();

                if (!$exists) {
                    SecondShiftPersonil::create([
                        'second_user_id' => $userId,
                        'second_jam_absen_id' => $shiftId,
                    ]);
                }
            }
        }

        return response()->json(['message' => 'Penambahan shift berhasil diproses']);
    }


    /**
     * Display the specified resource.
     */
    public function show(SecondShiftPersonil $secondShiftPersonil)
    {
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function updateShift(Request $request, $userId)
    {
        $request->validate([
            'data_id_shift' => 'required|array',
        ]);
        SecondShiftPersonil::where('second_user_id', $userId)->delete();
        foreach ($request->data_id_shift as $shiftId) {
            SecondShiftPersonil::create([
                'second_user_id' => $userId,
                'second_jam_absen_id' => $shiftId,
            ]);
        }
        return response()->json(['message' => 'Shift berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondShiftPersonil $secondShiftPersonil)
    {
        //
    }
}
