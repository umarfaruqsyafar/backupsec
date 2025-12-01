<?php

namespace App\Http\Controllers;

use App\Models\SecondRole;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SecondRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getRole()
    {
        $data = SecondRole::where('jabatan','!=', 'Operator')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addRole(Request $request)
    {
        $request->validate([
            'jabatan' => 'required|string|max:255',
        ]);

        $data = SecondRole::create([
            'jabatan' => $request->jabatan,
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
            SecondRole::create([
                'jabatan' => ucwords(strtolower($row['A'])),
            ]);
        }

        return response()->json(['message' => 'Import data role berhasil']);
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
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'jabatan' => 'required|string|max:255',
        ]);

        $data = SecondRole::findOrFail($id);
        $data->update([
            'jabatan' => $request->jabatan,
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
    public function destroyRole($id)
    {
        $data = SecondRole::findOrFail($id);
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
                $deletedCount = SecondRole::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }
}
