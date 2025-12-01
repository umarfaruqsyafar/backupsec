<?php

namespace App\Http\Controllers;

use App\Models\SecondUser;
use Illuminate\Http\Request;
use App\Models\SecondPenempatanPersonil;
use App\Models\SecondWilayah;
use App\Models\SecondNotif;
use App\Models\SecondWilayahMg;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;

class SecondUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getAllUser()
    {
        $data = SecondUser::with(['departemenStaff.departemen', 'penempatan.wilayah', 'penempatan.role', 'penempatan.regu', 'wilayahMg.wilayah'])->get();
        return response()->json($data);
    }
    
    public function getStaff()
    {
        $data = SecondUser::with(['departemenStaff.departemen', 'penempatan.wilayah', 'penempatan.role', 'penempatan.regu', 'wilayahMg.wilayah'])
            ->where('status', 2)
            ->get();
        return response()->json($data);
    }

    public function index()
    {
        $data = SecondUser::where('status', 1)->get();
        return response()->json($data);
    }

    public function belumPenempatan()
    {
        $users = SecondUser::where('status', 1)
            ->doesntHave('penempatan')
            ->get();

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // tentukan status, default = 1
        $status = $request->input('status', 1);

        // aturan validasi dasar
        $rules = [
            'nama' => 'required|string|max:255',
            'panggilan' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20|unique:second_users,no_hp',
        ];

        // kalau status = 1 → nik wajib unik
        if ($status == 1) {
            $rules['nik'] = 'required|string|max:50|unique:second_users,nik';
        }

        $validated = $request->validate($rules);

        // kalau status ≠ 1 → isi nik dengan angka random 16 digit
        if ($status != 1) {
            $validated['nik'] = str_pad(random_int(0, 9999999999999999), 16, '0', STR_PAD_LEFT);
        }

        $user = SecondUser::create([
            'nama' => $validated['nama'],
            'panggilan' => $validated['panggilan'] ?? null,
            'nik' => $validated['nik'],
            'no_hp' => $validated['no_hp'],
            'username' => $validated['no_hp'],
            'password' => bcrypt($validated['no_hp']),
            'image' => null,
            'token_cookies' => null,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'User created successfully'
        ], 201);
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        // Mulai dari baris ke-2 untuk melewati header
        foreach (array_slice($rows, 1) as $row) {
            $nama = ucwords(strtolower(trim($row['A'] ?? '')));
            $panggilan = ucwords(strtolower(trim($row['B'] ?? '')));
            $username = ucwords(strtolower(trim($row['E'] ?? '')));
            $nik = trim($row['C'] ?? '');
            $no_hp = trim($row['D'] ?? '');

            // Skip baris yang kosong atau tidak valid
            if (!$nama || !$nik || !$no_hp) {
                continue;
            }

            // Cek apakah nik atau no_hp sudah ada
            $exists = SecondUser::where('nik', $nik)->orWhere('no_hp', $no_hp)->exists();
            if ($exists) {
                continue;
            }

            SecondUser::create([
                'nama' => $nama,
                'panggilan' => $panggilan,
                'nik' => $nik,
                'no_hp' => $no_hp,
                'username' => $username, // Gunakan username sebagai username
                'password' => bcrypt($username), // Gunakan username sebagai default password
                'image' => null,
                'token_cookies' => null,
                'status' => 1,
            ]);
        }

        return response()->json(['message' => 'Import data user berhasil']);
    }


    public function register(Request $request)
    { 
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'panggilan' => 'nullable|string|max:255',
            'nik' => 'required|string|max:50|unique:second_users,nik',
            'no_hp' => 'required|string|max:20|unique:second_users,no_hp',
        ]);
        
        $user = SecondUser::create([
            'nama' => $validated['nama'],
            'panggilan' => $validated['panggilan'],
            'nik' => $validated['nik'],
            'no_hp' => $validated['no_hp'],
            'username' => $validated['no_hp'],
            'password' => bcrypt($validated['no_hp']),
            'image' => null,
            'token_cookies' => null,
            'status' => 0,
        ]);
    
        return response()->json([
            'message' => 'User created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $token)
    {
        $user = SecondUser::with([
            'penempatan.role', 
            'penempatan.wilayah.area.titikAbsen', 
            'shift.jamAbsen'])
            ->where('token_cookies', $token)
            ->first();
        return response()->json($user);
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = SecondUser::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'panggilan' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255',
            'nik' => 'required|string|max:50|unique:second_users,nik,' . $user->id,
            'no_hp' => 'required|string|max:20|unique:second_users,no_hp,' . $user->id,
            'password' => 'nullable|string|min:5', // validasi password jika ada
        ]);

        // Siapkan data untuk update
        $updateData = [
            'nama' => $validated['nama'],
            'panggilan' => $validated['panggilan'] ?? null,
            'nik' => $validated['nik'],
            'no_hp' => $validated['no_hp'],
            'username' => $validated['username'] ?? null,
        ];

        // Kalau password ada dan tidak kosong, hash lalu tambahkan ke update data
        if (!empty($validated['password'])) {
            $updateData['password'] = bcrypt($validated['password']);
        }

        $user->update($updateData);

        return response()->json([
            'message' => 'User updated successfully'
        ]);
    }

    public function sendTokenNotif($id_user, $token)
    {
        $cekData = SecondNotif::where('second_user_id', $id_user)->first();

        if (!$cekData) {
            // Belum ada → create baru
            SecondNotif::create([
                'second_user_id' => $id_user,
                'token' => $token,
            ]);
        } else {
            // Sudah ada → cek token
            if ($cekData->token !== $token) {
                $cekData->update([
                    'token' => $token,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }


    public function ubah_profile(Request $request)
    {
        $user = SecondUser::where('id', $request->iduser)->first();
        if ($user->image !== null) {
            // hapus data di store/img-profile/$user-image
            $oldImagePath = storage_path('app/public/img-profile/' . $user->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $image = time() . '.' . $request->photoUser->extension();
        $request->photoUser->storeAs('public/img-profile', $image);
        SecondUser::where('id', $request->iduser)->update(['image' => $image]);
        return response()->json([
            'image' => $image
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = SecondUser::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids'); // Ambil array IDs yang dikirimkan
        
        // Validasi jika $ids adalah array dan tidak kosong
        if (is_array($ids) && count($ids) > 0) {
            // Menghapus wilayah berdasarkan ID dalam array
            try {
                $deletedCount = SecondUser::whereIn('id', $ids)->delete();
                return response()->json(['success' => true, 'deleted' => $deletedCount]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid IDs']);
        }
    }

    
    public function getWilayah()
    {
        $data = SecondWilayah::with([
            'regu', 
            'jamAbsen', 
            'area.titikAbsen', 
            'area.titikPatroli', 
            'area.wilayah',
            'detail',
            'map',
            'penempatan.user',
            'penempatan.role',
            ])->get();
        return response()->json($data);

    }

    public function getWilayahById($id)
    {
        $data = SecondWilayah::with([
            'regu', 
            'jamAbsen', 
            'area.titikAbsen', 
            'area.titikPatroli', 
            'area.wilayah',
            'detail',
            'map',
            'penempatan.user',
            'penempatan.role',
            ])
            ->where('id', $id)    
            ->first();
        return response()->json($data);

    }

     // Simpan data baru
    public function addWilayah(Request $request)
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

    // Update data berdasarkan ID
    public function updateWilayah(Request $request, $id)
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
    public function destroyWilayah($id)
    {
        $data = SecondWilayah::findOrFail($id);
        $data->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function bulkDeleteWilayah(Request $request)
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

    public function kelengkapanMg(Request $request)
    {
        $validated = $request->validate([
            'second_user_id' => 'required|exists:second_users,id', // cek user ada
            'wilayah'     => 'required|exists:second_wilayahs,id',
        ]);

        // cek apakah user_id sudah ada di pembagian
        $pembagian = SecondWilayahMg::where('second_user_id', $validated['second_user_id'])->first();

        if ($pembagian) {
            // kalau ada -> update
            $pembagian->update([
                'second_wilayah_id ' => $validated['wilayah'],
            ]);
        } else {
            // kalau belum ada -> create baru
            SecondWilayahMg::create([
                'second_user_id' => $validated['second_user_id'],
                'second_wilayah_id' => $validated['wilayah']
            ]);
        }

        return response()->json([
            'message' => $pembagian ? 'Data updated' : 'Data created'
        ]);
    }

}
