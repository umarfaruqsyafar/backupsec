<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Google\Client;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecondUserController;
use App\Http\Controllers\SecondPenempatanPersonilController;
use App\Http\Controllers\SecondShiftPersonilController;
use App\Http\Controllers\SecondWilayahController;
use App\Http\Controllers\SecondTitikAbsenController;
use App\Http\Controllers\SecondTitikPatroliController;
use App\Http\Controllers\SecondRoleController;
use App\Http\Controllers\SecondReguController;
use App\Http\Controllers\SecondAreaWilayahController;
use App\Http\Controllers\SecondJamAbsenController;
use App\Http\Controllers\SecondAbsenSecurityController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PatroliController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SecondPatroliSecurityController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SecondDepartemenHoController;
use App\Http\Controllers\SecondLaporanMgController;
use App\Http\Controllers\SecondNilaiLaporanController;
use App\Http\Controllers\SecondCategoryLaporanController;
use App\Http\Controllers\SecondLaporanPersonilController;
use App\Http\Controllers\SecondWilayahDetailController;
use App\Http\Controllers\SecondWilayahMapController;

Route::get('/test-fcm', [NotificationController::class, 'send']);

// Cek Ulang Ntar...
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/export-patroli-csv', [AuthController::class, 'exportPatroliCsv']);
// Notif
Route::get('/send-notification', [NotificationController::class, 'send']);
Route::get('/notif/announce-all', [NotificationController::class, 'announceAllSecurity']);
Route::post('/notif/announce-client/{clientId}', [NotificationController::class, 'announceClientSecurity']);
Route::post('/notif/complaint', [NotificationController::class, 'complaint']);

// Second User
Route::get('/second-users-all', [SecondUserController::class, 'getAllUser']);
Route::get('/second-users-staff', [SecondUserController::class, 'getStaff']);
Route::post('/second-users/import', [SecondUserController::class, 'import']);
Route::delete('/second-users/bulk-delete', [SecondUserController::class, 'bulkDelete']);
Route::post('/second-personils/ubah-penempatan', [SecondUserController::class, 'ubahPenempatan']);
Route::apiResource('second-users', SecondUserController::class);
Route::post('/register', [SecondUserController::class, 'register']);
Route::get('/second-personils/belum-penempatan', [SecondUserController::class, 'belumPenempatan']);
Route::post('/second_ubah_profile', [SecondUserController::class, 'ubah_profile']);
Route::post('/send-token-notif/{id_user}/{token}', [SecondUserController::class, 'sendTokenNotif']);
Route::post('/kelengkapan-mg/add', [SecondUserController::class, 'kelengkapanMg']);

// Data Wilayah
Route::post('/second-wilayahs/import', [SecondWilayahController::class, 'import']);
// Wilyah User (*)
Route::get('/second-users-wilayah', [SecondUserController::class, 'getWilayah']);
Route::get('/second-wlayah-first/{id_titik_patroli}', [SecondWilayahController::class, 'getWilayahFirst']);
Route::get('/second-users-wilayah/get/{id}', [SecondUserController::class, 'getWilayahById']);
Route::post('/second-users-wilayah/add', [SecondUserController::class, 'addWilayah']);
Route::put('/second-users-wilayah/update/{id}', [SecondUserController::class, 'updateWilayah']);
Route::delete('/second-users-wilayah/delete/{id}', [SecondUserController::class, 'destroyWilayah']);
Route::delete('/second-user-wilayahs/bulk-delete', [SecondUserController::class, 'bulkDeleteWilayah']);

// Penempatan Personil
Route::get('/second-penempatan-personil/get', [SecondPenempatanPersonilController::class, 'getPenempatan']);
Route::get('/get-personil-tidak-hadir-per-wilayah/{idwilayah}', [SecondPenempatanPersonilController::class, 'getPersonilPerWilayahTidakHadir']);
Route::post('/second-penempatan-personil/add', [SecondPenempatanPersonilController::class, 'penempatan']);
Route::put('/second-penempatan-personil/update/{id}', [SecondPenempatanPersonilController::class, 'updatePenempatan']);
Route::delete('/second-penempatan-personil/destroy/{id}', [SecondPenempatanPersonilController::class,'destroyPenempatan']);
Route::delete('/second-penempatan/bulk-delete', [SecondPenempatanPersonilController::class,'bulkDelete']);
// Route::apiResource('second-penempatan-personil', SecondPenempatanPersonilController::class);

// Second Role
Route::delete('/second-roles/bulk-delete', [SecondRoleController::class, 'bulkDelete']);
Route::post('/second-roles/import', [SecondRoleController::class, 'import']);
// Route::apiResource('second-roles', SecondRoleController::class);
Route::get('second-roles/get', [SecondRoleController::class, 'getRole']);           // GET semua role
Route::post('second-roles/add', [SecondRoleController::class, 'addRole']);          // POST buat role baru
Route::put('second-roles/update/{id}', [SecondRoleController::class, 'updateRole']);     // PUT update seluruh data
Route::delete('second-roles/destroy/{id}', [SecondRoleController::class, 'destroyRole']); // DELETE hapus role

// Laporan Wilayah
Route::get('second-laporan-wilayah/get/{id_wilayah}', [SecondLaporanMgController::class, 'getDataLaporanByWlayah']);
Route::get('second-laporan-wilayah/all', [SecondLaporanMgController::class, 'getDataLaporanAll']);
Route::get('second-laporan-wilayah/detail/{id_laporan}', [SecondLaporanMgController::class, 'getDataLaporanDetail']);
Route::post('second-laporan-wilayah/add', [SecondLaporanMgController::class, 'addLaporanMg']);
Route::post('second-pesan-to-ho/add', [SecondLaporanMgController::class, 'addPesanToHo']);
Route::post('second-pesan-to-mg/add', [SecondLaporanMgController::class, 'addPesanToMg']);
Route::post('lihat-pesan/{id_user}/{id_laporan}', [SecondLaporanMgController::class, 'lihatPesan']);
Route::post('lihat-pesan-mg/{id_user}/{id_laporan}', [SecondLaporanMgController::class, 'lihatPesanMg']);
Route::post('kirim-nilai', [SecondNilaiLaporanController::class, 'addNilaiLaporan']);

// Second Departemen
Route::delete('/second-departemen/bulk-delete', [SecondDepartemenHoController::class, 'bulkDelete']);
Route::post('/second-departemen/import', [SecondDepartemenHoController::class, 'import']);
Route::get('second-departemen/get', [SecondDepartemenHoController::class, 'getDepartemen']);
Route::post('second-departemen/add', [SecondDepartemenHoController::class, 'addDepartemen']);
Route::put('second-departemen/update/{id}', [SecondDepartemenHoController::class, 'updateDepartemen']); 
Route::post('/kelengkapan-staff/add', [SecondDepartemenHoController::class, 'kelengkapanStaff']);          
Route::delete('second-departemen/destroy/{id}', [SecondDepartemenHoController::class, 'destroyDepartemen']);

// Second Regu
Route::delete('/second-regus/bulk-delete', [SecondReguController::class, 'bulkDelete']);
Route::post('/second-regus/import', [SecondReguController::class, 'import']);
// Route::apiResource('second-regus', SecondReguController::class);
Route::post('second-regus/add', [SecondReguController::class, 'addRegu']);          // POST buat Regu baru
Route::put('second-regus/update/{id}', [SecondReguController::class, 'updateRegu']);     // PUT update seluruh data
Route::delete('second-regus/destroy/{id}', [SecondReguController::class, 'destroyRegu']); // DELETE hapus Regu

// Second Area Wilayah
Route::delete('/second-area-wilayah/bulk-delete', [SecondAreaWilayahController::class, 'bulkDelete']);
Route::post('/second-area-wilayah/import', [SecondAreaWilayahController::class, 'import']);
Route::get('/area-per-wilayah/{id_wilayah}', [SecondAreaWilayahController::class, 'getAreaPerWilayah']);
// Route::apiResource('second-area-wilayah', SecondAreaWilayahController::class);
Route::get('second-area-wilayah', [SecondAreaWilayahController::class, 'getArea']); // GET all
Route::post('second-area-wilayah/add', [SecondAreaWilayahController::class, 'addArea']); // POST create
Route::get('second-area-wilayah/get/{id}', [SecondAreaWilayahController::class, 'showArea']); // GET detail
Route::put('second-area-wilayah/update/{id}', [SecondAreaWilayahController::class, 'updateArea']); // PUT update
Route::delete('second-area-wilayah/destroy/{id}', [SecondAreaWilayahController::class, 'destroyArea']); // DELETE
Route::delete('/second-titik-patroli/bulk-delete', [SecondTitikPatroliController::class, 'bulkDelete']);

// Patroli
Route::apiResource('second-patroli-security', SecondPatroliSecurityController::class);
Route::get('/get_data_pos_patroli_aktif/{id_wilayah}', [SecondPatroliSecurityController::class, 'getDataPatroliAktif']);
Route::get('/get_data_patroli_wilayah/{id_wilayah}', [SecondPatroliSecurityController::class, 'getDataPatroliWilayah']);
Route::get('/get_data_patroli_bulanan/{id_wilayah}', [SecondPatroliSecurityController::class, 'getDataPatroliBulanan']);
Route::post('/kirim-patroli-selesai/{id_user}', [SecondPatroliSecurityController::class, 'kirimLaporanSelesai']);
Route::post('/kirim-patroli-batal/{id_user}', [SecondPatroliSecurityController::class, 'kirimPatroliBatal']);
Route::post('/kirim-verifikasi-patroli', [SecondPatroliSecurityController::class, 'kirimVerifikasi']);

Route::post('/second-titik-absen/import', [SecondTitikAbsenController::class, 'import']);
Route::post('/second-titik-patroli/import', [SecondTitikPatroliController::class, 'import']);

Route::post('/second-titik-absen', [SecondTitikAbsenController::class, 'storeOrUpdate']);
Route::apiResource('second-titik-patroli', SecondTitikPatroliController::class);

// Shift
// Route::apiResource('second-shift', SecondShiftPersonilController::class);
Route::post('second-shift/add', [SecondShiftPersonilController::class, 'addShift']); // POST create
Route::put('second-shift/update/{id}', [SecondShiftPersonilController::class, 'updateShift']); // PUT update

// Second Jam Absen
Route::delete('/second-jam-absen/bulk-delete', [SecondJamAbsenController::class, 'bulkDelete']);
Route::post('/second-jam-absen/import', [SecondJamAbsenController::class, 'import']);
// Route::apiResource('second-jam-absen', SecondJamAbsenController::class);
Route::post('second-jam-absen/add', [SecondJamAbsenController::class, 'addJamAbsen']); // POST create
Route::put('second-jam-absen/update/{id}', [SecondJamAbsenController::class, 'updateJamAbsen']); // PUT update
Route::delete('second-jam-absen/destroy/{id}', [SecondJamAbsenController::class, 'destroyJamAbsen']); // DELETE

// Second Absen Security
Route::apiResource('second-security-absen', SecondAbsenSecurityController::class);
Route::post('/kirim-lembur', [SecondAbsenSecurityController::class, 'kirimLembur']);
Route::post('/kirim-batal-lembur/{id}', [SecondAbsenSecurityController::class, 'kirimBatalLembur']);
Route::post('/kirim-verifikasi', [SecondAbsenSecurityController::class, 'kirimVerifikasi']);
Route::get('/second-security-absen/today/user/{id_user}', [SecondAbsenSecurityController::class, 'getAbsenTodayPerUser']);
Route::get('/second-security-absen/monthly/user/{id_user}/{tgl}', [SecondAbsenSecurityController::class, 'getAbsenMonthlyUser']);
Route::get('/second-security-absen/monthly/wilayah/{id_wilayah}/{tgl}', [SecondAbsenSecurityController::class, 'getAbsenMonthlyByWilayah']);
Route::get('/second-security-absen/daily/wilayah/{id_wilayah}/{tgl}', [SecondAbsenSecurityController::class, 'getAbsenDailyWilayah']);
Route::get('/second-security-absen/daily/wilayah/aktif/{id_wilayah}/{tgl}', [SecondAbsenSecurityController::class, 'getAbsenDailyWilayahAktif']);

Route::get('/import_user', [AuthController::class, 'importCsv']);
Route::get('/get_user', [AuthController::class, 'get_user']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/user_backup/{id}', [AuthController::class, 'user_backup']);
Route::get('/user/{token}', [AuthController::class, 'user']);
Route::get('/data_backup_sekarang', [AuthController::class, 'data_backup_sekarang']);
Route::get('/data_security', [AuthController::class, 'data_security']);
Route::get('/get_presensi_today/{idwilayah}/{area}/{regu}/{yesterday}/{today}', [AuthController::class, 'get_presensi_today']);
Route::get('/get_regu/{idwilayah}', [AuthController::class, 'get_regu']);
Route::post('/absen_security', [AuthController::class, 'absen_security']);
Route::post('/backup_security', [AuthController::class, 'backup_security']);
Route::post('/absen_izin', [AuthController::class, 'absen_izin']);
Route::post('/patroli_security', [AuthController::class, 'patroli_security']);
Route::post('/kirim_laporan/{id_user}', [AuthController::class, 'kirim_laporan']);
Route::get('/patroli_aktif/{idwilayah}', [AuthController::class, 'patroli_aktif']);
Route::get('/patroli_aktif_hari_ini/{id_wilayah}/{tgl}', [AuthController::class, 'patroli_aktif_hari_ini']);
Route::get('/titik_absen/{id}', [AuthController::class, 'titik_absen']);
Route::get('/pengaturan_presensi/{id}/{regu}', [AuthController::class, 'pengaturan_presensi']);
Route::post('/set_titik_absen', [AuthController::class, 'set_titik_absen']);
Route::post('/set_titik_patroli', [AuthController::class, 'set_titik_patroli']);
Route::get('/get_titik_patroli/{id}', [AuthController::class, 'get_titik_patroli']);
Route::post('/hapus_titik_patroli/{id}', [AuthController::class, 'hapus_titik_patroli']);
Route::get('/jam_absen/{id_user}/{tgl}', [AuthController::class, 'jam_absen']);
Route::get('/cek_data', [AuthController::class, 'cek_data']);
Route::get('/absen_bulanan_user/{id}', [AuthController::class, 'absen_bulanan_user']);
Route::get('/backup_bulanan_user/{id}', [AuthController::class, 'backup_bulanan_user']);

Route::get('get_detail_absensi/{idabsensi}', [AuthController::class, 'get_detail_absensi']);
Route::get('get_detail_backup/{idbackup}', [AuthController::class, 'get_detail_backup']);

Route::get('/izin_bulanan_user/{id}', [AuthController::class, 'izin_bulanan_user']);
Route::get('/backup_bulanan_user/{id}', [AuthController::class, 'backup_bulanan_user']);

Route::post('/batal_patroli/{id}/{ket}', [AuthController::class, 'batal_patroli']);

Route::post('/tambah_aktifitas', [AuthController::class, 'tambah_aktifitas']);
Route::get('/get_aktifitas/{idwilayah}', [AuthController::class, 'get_aktifitas']);
Route::get('/get_aktifitas_new/{idwilayah}', [AuthController::class, 'get_aktifitas_new']);
Route::get('/get_riwayat_aktifitas/{id}', [AuthController::class, 'get_riwayat_aktifitas']);
Route::get('/data_pulang_backup/{id}', [AuthController::class, 'data_pulang_backup']);
Route::get('/data_absen_for_backup/{id}/{idwilayah}', [AuthController::class, 'data_absen_for_backup']);
Route::get('/sesi_absen/{idwilayah}', [AuthController::class, 'sesi_absen']);
Route::get('/cek_capt/{iduser}/{idrole}/{idwilayah}/{idsubwilayah}', [AuthController::class, 'cek_capt']);
Route::post('/ubah_sesi_absen/{idabsen}/{iduser}', [AuthController::class, 'ubah_sesi_absen']);

Route::post('/messages', [ChatController::class, 'message']);
Route::post('/ubah_profile', [AuthController::class, 'ubah_profile']);
Route::post('/ubah_akun', [AuthController::class, 'ubah_akun']);
Route::post('/laporan_wilayah', [AuthController::class, 'laporan_wilayah']);
Route::get('/get_laporan_wilayah/{iduser}/{idwilayah}', [AuthController::class, 'get_laporan_wilayah']);
Route::get('/get_pesan/{idlaporan}', [AuthController::class, 'get_pesan']);
Route::post('/kirim_pesan', [AuthController::class, 'kirim_pesan']);
Route::post('/laporan_selesai/{idlaporan}', [AuthController::class, 'laporan_selesai']);

// Home M-SIAP
Route::get('/detail_patroli', [AuthController::class, 'detail_patroli']);
Route::get('/isi_absen_agustus', [AuthController::class, 'isi_absen_agustus']);
Route::get('/data_presensi_today/{idwilayah}', [AuthController::class, 'data_presensi_today']);
Route::get('/get_titik_security/{idwilayah}', [AuthController::class, 'get_titik_security']);
Route::post('/tambah_area/{idwilayah}/{area}', [AuthController::class, 'tambah_area']);
Route::get('/get_area/{idwilayah}', [AuthController::class, 'get_area']);
Route::get('/get_aktivitas_sukses/{idwilayah}', [AuthController::class, 'get_aktivitas_sukses']);
Route::get('/get_pengajuan_absen/{idwilayah}', [AuthController::class, 'get_pengajuan_absen']);
Route::get('/get_pengajuan_lembur/{idwilayah}', [AuthController::class, 'get_pengajuan_lembur']);
Route::get('/pengajuan_lembur/{idabsen}/{idlembur}', [AuthController::class, 'pengajuan_lembur']);
Route::get('/batal_pengajuan_lembur/{idabsen}', [AuthController::class, 'batal_pengajuan_lembur']);
Route::post('/acc_absen/{idabsen}', [AuthController::class, 'acc_absen']);
Route::post('/acc_lembur/{idabsen}', [AuthController::class, 'acc_lembur']);

Route::post('/lapor_tanpa_keterangan/{idsecurity}', [AuthController::class, 'lapor_tanpa_keterangan']);
Route::post('/lapor_absen_pulang/{idsecurity}', [AuthController::class, 'lapor_absen_pulang']);
Route::post('/notif_atensi/{name}/{idwilayah}', [AuthController::class, 'notif_atensi']);
// End Home M-SIAP

Route::get('/daftar_regu/{idwilayah}', [AuthController::class, 'daftar_regu']);
Route::get('/get_jam_absen_user/{idjamabsen}', [AuthController::class, 'get_jam_absen_user']);
Route::get('/get_absen_user/{idabsen}', [AuthController::class, 'get_absen_user']);
Route::post('/ubah_regu_anggota/{idanggota}/{regu}', [AuthController::class, 'ubah_regu_anggota']);

// Patroli
Route::get('/get_data_pos_patroli/{id_sub_wilayah}', [AuthController::class, 'get_data_pos_patroli']);
Route::get('/get_data_pos_patroli_aktif/{id_sub_wilayah}/{tgl}', [AuthController::class, 'get_data_pos_patroli_aktif']);
Route::get('/get_data_sub_wilayah', [AuthController::class, 'get_data_sub_wilayah']);
Route::get('/get_laporan_bulanan_patroli', [AuthController::class, 'get_laporan_bulanan_patroli']);
Route::get('/data_sub_wilayah/{id_wilayah}', [PatroliController::class, 'data_sub_wilayah']);

// ABSEN
Route::post('/kirim_absensi', [AbsensiController::class, 'kirim_absensi']);
Route::get('/cek_absen_masuk/{id_user}', [AbsensiController::class, 'cek_absen_masuk']);
Route::get('/shift_user/{id_user}', [AbsensiController::class, 'shift_user']);
Route::get('/data_tidak_hadir/{id_wilayah}', [AbsensiController::class, 'data_tidak_hadir']);

// Category Laporan Personil
Route::post('/add-category-laporan', [SecondCategoryLaporanController::class, 'addCategory']);
Route::put('/update-category-laporan/{id_category}', [SecondCategoryLaporanController::class, 'updateCategory']);
Route::delete('/delete-category-laporan/{id_category}', [SecondCategoryLaporanController::class, 'deleteCategory']);
Route::get('/get-category-laporan/{id_wilayah}', [SecondCategoryLaporanController::class, 'getCategory']);

Route::post('/add-laporan-personil', [SecondLaporanPersonilController::class, 'addLaporan']);
Route::get('/get-laporan-personil/{id_wilayah}', [SecondLaporanPersonilController::class, 'getLaporan']);
Route::get('/get-laporan-personil/last/{id_wilayah}', [SecondLaporanPersonilController::class, 'getLastLaporan']);

Route::post('/add-wilayah-detail', [SecondWilayahDetailController::class, 'addDetail']);
Route::post('/add-wilayah-map', [SecondWilayahMapController::class, 'addMap']);