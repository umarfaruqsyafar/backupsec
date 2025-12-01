<?php

namespace App\Http\Controllers;

use App\Models\SecondCategoryLaporan;
use Illuminate\Http\Request;

class SecondCategoryLaporanController extends Controller
{
    /**
     * Tambah kategori baru
     */
    public function addCategory(Request $request)
    {
        $validated = $request->validate([
            'second_wilayah_id' => 'required|exists:second_wilayahs,id',
            'category' => 'required|string|max:255',
        ]);

        $category = SecondCategoryLaporan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category
        ]);
    }

    /**
     * Update kategori
     */
    public function updateCategory(Request $request, $id_category)
    {
        $validated = $request->validate([
            'second_wilayah_id' => 'sometimes|exists:second_wilayahs,id',
            'category' => 'sometimes|string|max:255',
        ]);

        $category = SecondCategoryLaporan::findOrFail($id_category);
        $category->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data' => $category
        ]);
    }

    /**
     * Hapus kategori
     */
    public function deleteCategory($id_category)
    {
        $category = SecondCategoryLaporan::findOrFail($id_category);
        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }

    /**
     * Ambil kategori by ID Wilayah
     */
    public function getCategory($id_wilayah)
    {
        $category = SecondCategoryLaporan::where('second_wilayah_id', $id_wilayah)->get();

        return response()->json($category);
    }
}
