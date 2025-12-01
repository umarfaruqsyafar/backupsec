<?php

namespace App\Http\Controllers;

use App\Models\SecondAreaWilayah;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondAreaWilayahController extends Controller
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
    public function addArea(Request $request)
    {
        $request->validate([
            'second_wilayah_id' => 'required|integer|exists:second_wilayahs,id',
            'area' => 'required|string|max:255',
        ]);        

        $data = SecondAreaWilayah::create([
            'second_wilayah_id' => $request->second_wilayah_id,
            'area' => $request->area,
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

        foreach (array_slice($rows, 1) as $row) {
            SecondAreaWilayah::create([
                'id' => intval($row['A']),
                'second_wilayah_id' => intval($row['B']),
                'area' => ucwords(strtolower($row['C'])),
            ]);
        }

        return response()->json(['message' => 'Import data area berhasil']);
    }

    /**
     * Display the specified resource.
     */
    public function showArea($id)
    {
        $data = SecondAreaWilayah::with('titikAbsen', 'titikPatroli')->find($id);
        return response()->json($data);
    }

    public function getAreaPerWilayah($idWilayah) {
        $data = SecondAreaWilayah::with('titikAbsen', 'titikPatroli')->where('second_wilayah_id', $idWilayah)->get();
        return response()->json($data);
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function updateArea(Request $request, $id)
    {
        $request->validate([
            'area' => 'required|string|max:255',
        ]);   

        $data = SecondAreaWilayah::findOrFail($id);
        $data->update([
            'area' => $request->area,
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
    public function destroyArea($id)
    {
        $data = SecondAreaWilayah::findOrFail($id);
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
                $deletedCount = SecondAreaWilayah::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }
}
