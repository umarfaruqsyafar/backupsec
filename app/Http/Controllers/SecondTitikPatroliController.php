<?php

namespace App\Http\Controllers;

use App\Models\SecondTitikPatroli;
use Illuminate\Http\Request;
use App\Models\SecondAreaWilayah;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondTitikPatroliController extends Controller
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
        $request->validate([
            'second_area_wilayah_id' => 'required|integer',
            'pos' => 'required',
            'lokasi' => 'required|string|max:255',
            'lat' => 'required',
            'lng' => 'required',
        ]);        

        $data = SecondTitikPatroli::create([
            'second_area_wilayah_id' => $request->second_area_wilayah_id,
            'pos' => $request->pos,
            'lokasi' => $request->lokasi,
            'lat' =>  $request->lat,
            'lng' =>  $request->lng,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ]);
    }

    public function import(Request $request) {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true); 

        foreach (array_slice($rows, 1) as $row) {
            $id = intval($row['A']);
            $secondAreaWilayahId = intval($row['B']);
            $pos = $row['C'];
            $lokasi = $row['D'];
            $lat = $row['E'];
            $lng = $row['F'];

            // Cek apakah second_area_wilayah_id ada
            if (SecondAreaWilayah::find($secondAreaWilayahId)) {
                SecondTitikPatroli::create([
                    'id' => $id,
                    'second_area_wilayah_id' => $secondAreaWilayahId,
                    'pos' => $pos,
                    'lokasi' => $lokasi,
                    'lat' => $lat,
                    'lng' => $lng,
                ]);
            }
        }

        return response()->json(['message' => 'Import data titik patroli berhasil']);
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondTitikPatroli $secondTitikPatroli)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'second_area_wilayah_id' => 'required|integer|exists:second_area_wilayahs,id',
            'pos' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'lat' => 'required',
            'lng' => 'required',
        ]);

        $data = SecondTitikPatroli::findOrFail($id);

        $data->update([
            'second_area_wilayah_id' => $request->second_area_wilayah_id,
            'pos' => $request->pos,
            'lokasi' => $request->lokasi,
            'lat' => $request->lat,
            'lng' => $request->lng,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diperbarui',
            'data' => $data
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = SecondTitikPatroli::findOrFail($id);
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
                $deletedCount = SecondTitikPatroli::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }

}
