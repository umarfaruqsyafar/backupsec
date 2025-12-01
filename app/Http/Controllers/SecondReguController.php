<?php

namespace App\Http\Controllers;

use App\Models\SecondRegu;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondReguController extends Controller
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
    public function addRegu(Request $request)
    {
        $request->validate([
            'second_wilayah_id' => 'required|integer|exists:second_wilayahs,id',
            'regu' => 'required|string|max:255',
        ]);        

        $data = SecondRegu::create([
            'second_wilayah_id' => $request->second_wilayah_id,
            'regu' => $request->regu,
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
            SecondRegu::create([
                'second_wilayah_id' => intval($row['A']),
                'regu' => ucwords(strtolower($row['B'])),
            ]);
        }

        return response()->json(['message' => 'Import data regu berhasil']);
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondRegu $secondRegu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateRegu(Request $request, $id)
    {
        $request->validate([
            'regu' => 'required|string|max:255',
        ]);   

        $data = SecondRegu::findOrFail($id);
        $data->update([
            'regu' => $request->regu,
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
    public function destroyRegu($id)
    {
        $data = SecondRegu::findOrFail($id);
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
                $deletedCount = SecondRegu::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }
}
