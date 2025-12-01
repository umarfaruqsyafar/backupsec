<?php

namespace App\Http\Controllers;

use App\Models\SecondWilayah;
use App\Models\SecondTitikPatroli;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondWilayahController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $data = SecondWilayah::with(['regu', 'jamAbsen', 'area.titikAbsen', 'area.titikPatroli', 'area.wilayah'])->get();
        return response()->json($data);
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'group' => 'required|string|max:255',
        ]);

        $data = SecondWilayah::create([
            'nama' => $request->nama,
            'group' => $request->group,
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
            SecondWilayah::create([
                'id' => intval($row['A']),
                'nama'       => ucwords(strtolower($row['B'])),
                'group'    => ucwords(strtolower($row['C'])),
            ]);
        }

        return response()->json(['message' => 'Import data wilayah berhasil']);
    }

    // Update data berdasarkan ID
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'group' => 'required|string|max:255',
        ]);

        $data = SecondWilayah::findOrFail($id);
        $data->update([
            'nama' => $request->nama,
            'group' => $request->group,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ]);
    }

    // Hapus data berdasarkan ID
    public function destroy($id)
    {
        $data = SecondWilayah::findOrFail($id);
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
                $deletedCount = SecondWilayah::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }

    public function getWilayahFirst($id_titik_patroli)
    {
        $data = SecondTitikPatroli::where('id', $id_titik_patroli)->with('area.wilayah')->first();
        return response()->json($data);
    }


}
