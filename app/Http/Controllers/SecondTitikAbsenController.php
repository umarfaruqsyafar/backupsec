<?php

namespace App\Http\Controllers;

use App\Models\SecondTitikAbsen;
use App\Models\SecondAreaWilayah;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondTitikAbsenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'second_area_wilayah_id' => 'required|exists:second_area_wilayahs,id',
            'lat' => 'required',
            'lng' => 'required',
        ]);

        $data = SecondTitikAbsen::updateOrCreate(
            ['second_area_wilayah_id' => $request->second_area_wilayah_id], // kondisi pencarian
            ['lat' => $request->lat, 'lng' => $request->lng] // data yang diupdate atau disimpan
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dibuat atau diperbarui',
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
            $lat = $row['C'];
            $lng = $row['D'];

            // Cek apakah second_area_wilayah_id ada
            if (SecondAreaWilayah::find($secondAreaWilayahId)) {
                SecondTitikAbsen::create([
                    'id' => $id,
                    'second_area_wilayah_id' => $secondAreaWilayahId,
                    'lat' => $lat,
                    'lng' => $lng,
                ]);
            }
        }

        return response()->json(['message' => 'Import data titik absen berhasil']);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondTitikAbsen $secondTitikAbsen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SecondTitikAbsen $secondTitikAbsen)
    {
        //
    }
}
