<?php

namespace App\Http\Controllers;

use App\Models\SecondJamAbsen;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondJamAbsenController extends Controller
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
    public function addJamAbsen(Request $request)
    {
        $request->validate([
            'second_wilayah_id' => 'required|integer|exists:second_wilayahs,id',
            'shift' => 'required|string|max:255',
            'jam_masuk' => 'required|string|max:255',
            'start_jam_masuk' => 'required|string|max:255',
            'end_jam_masuk' => 'required|string|max:255',
            'jam_pulang' => 'required|string|max:255',
            'start_jam_pulang' => 'required|string|max:255',
            'end_jam_pulang' => 'required|string|max:255',
        ]);        

        $data = SecondJamAbsen::create([
            'second_wilayah_id' => $request->second_wilayah_id,
            'shift' => $request->shift,
            'jam_masuk' => $request->jam_masuk,
            'start_jam_masuk' => $request->start_jam_masuk,
            'end_jam_masuk' => $request->end_jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'start_jam_pulang' => $request->start_jam_pulang,
            'end_jam_pulang' => $request->end_jam_pulang,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ]);
    }

    // Import data baru
    public function import(Request $request) {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true); 
        
        $formatTime = fn($time) => date('H:i', strtotime($time));
        foreach (array_slice($rows, 1) as $row) {
            SecondJamAbsen::create([
                'second_wilayah_id' => intval($row['A']),
                'shift' => ucwords(strtolower($row['B'])),
                'jam_masuk' => $formatTime($row['C']),
                'start_jam_masuk' => $formatTime($row['D']),
                'end_jam_masuk' => $formatTime($row['E']),
                'jam_pulang' => $formatTime($row['F']),
                'start_jam_pulang' => $formatTime($row['G']),
                'end_jam_pulang' => $formatTime($row['H']),
            ]);
        }

        return response()->json(['message' => 'Import data berhasil']);
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondJamAbsen $secondJamAbsen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateJamAbsen(Request $request, $id)
    {
        $request->validate([
            'shift' => 'required|string|max:255',
            'jam_masuk' => 'required|string|max:255',
            'start_jam_masuk' => 'required|string|max:255',
            'end_jam_masuk' => 'required|string|max:255',
            'jam_pulang' => 'required|string|max:255',
            'start_jam_pulang' => 'required|string|max:255',
            'end_jam_pulang' => 'required|string|max:255',
        ]);   

        $data = SecondJamAbsen::findOrFail($id);
        $data->update([
            'shift' => $request->shift,
            'jam_masuk' => $request->jam_masuk,
            'start_jam_masuk' => $request->start_jam_masuk,
            'end_jam_masuk' => $request->end_jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'start_jam_pulang' => $request->start_jam_pulang,
            'end_jam_pulang' => $request->end_jam_pulang,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyJamAbsen($id)
    {
        $data = SecondJamAbsen::findOrFail($id);
        $data->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids'); // Ambil array IDs yang dikirimkan
        
        // Validasi jika $ids adalah array dan tidak kosong
        if (is_array($ids) && count($ids) > 0) {
            // Menghapus wilayah berdasarkan ID dalam array
            try {
                $deletedCount = SecondJamAbsen::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }
}
