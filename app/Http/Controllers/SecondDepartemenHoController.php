<?php

namespace App\Http\Controllers;

use App\Models\SecondDepartemenHo;
use App\Models\SecondPembagianHo;
use App\Models\SecondUser;
use Illuminate\Http\Request;

class SecondDepartemenHoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getDepartemen()
    {
        $data = SecondDepartemenHo::all();
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addDepartemen(Request $request)
    {
        $request->validate([
            'departemen' => 'required|string|max:255',
        ]);

        $data = SecondDepartemenHo::create([
            'departemen' => $request->departemen,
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
            SecondDepartemenHo::create([
                'departemen' => ucwords(strtolower($row['A'])),
            ]);
        }

        return response()->json(['message' => 'Import data departemen berhasil']);
    }

    /**
     * Display the specified resource.
     */
    public function show(SecondRole $secondRole)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // Update data berdasarkan ID
    public function updateDepartemen(Request $request, $id)
    {
        $request->validate([
            'departemen' => 'required|string|max:255',
        ]);

        $data = SecondDepartemenHo::findOrFail($id);
        $data->update([
            'departemen' => $request->departemen,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ]);
    }

    public function kelengkapanStaff(Request $request)
    {
        $validated = $request->validate([
            'second_user_id' => 'required|exists:second_users,id', // cek user ada
            'departemen'     => 'required|exists:second_departemen_hos,id', // cek departemen ada
            'jabatan'        => 'required|string', 
        ]);

        // cek apakah user_id sudah ada di pembagian
        $pembagian = SecondPembagianHo::where('second_user_id', $validated['second_user_id'])->first();

        if ($pembagian) {
            // kalau ada -> update
            $pembagian->update([
                'second_departemen_ho_id' => $validated['departemen'],
                'jabatan' => $validated['jabatan'],
            ]);
        } else {
            // kalau belum ada -> create baru
            SecondPembagianHo::create([
                'second_user_id' => $validated['second_user_id'],
                'second_departemen_ho_id' => $validated['departemen'],
                'jabatan' => $validated['jabatan'],
            ]);
        }

        return response()->json([
            'message' => $pembagian ? 'Data updated' : 'Data created'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyDepartemen($id)
    {
        $data = SecondDepartemenHo::findOrFail($id);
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
                $deletedCount = SecondDepartemenHo::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }
}
