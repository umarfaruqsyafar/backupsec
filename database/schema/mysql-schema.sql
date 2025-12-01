/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `absen_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `absen_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_absen` bigint unsigned NOT NULL,
  `id_backup` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_jam_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_jarak_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_jam_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_jarak_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_absen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `absens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `absens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aktifitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aktifitas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `id_lapor` bigint unsigned NOT NULL,
  `id_ubah` bigint unsigned DEFAULT NULL,
  `id_selesai` bigint unsigned DEFAULT NULL,
  `aktifitas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ket` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ket_ubah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_selesai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_ubah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_selesai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aktifitas_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aktifitas_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_aktifitas` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `backups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_absen` bigint unsigned NOT NULL,
  `masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `book`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `book` (
  `nama` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panggilan` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pass` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nohp` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_role` int NOT NULL,
  `regu` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wilayah` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_wilayah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jam_presensi_subs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jam_presensi_subs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_jam` bigint unsigned NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_masuk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_masuk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_pulang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_pulang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jam_presensis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jam_presensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `kelompok` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `laporan_chats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan_chats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_laporan` bigint unsigned NOT NULL,
  `id_user` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_ops` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `laporan_wilayahs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan_wilayahs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_wilayah` bigint unsigned NOT NULL,
  `perihal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ket_laporan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `patroli_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patroli_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_patroli` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `patrolis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patrolis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_titik_patroli` bigint unsigned NOT NULL,
  `ket` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `situasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pengaturan_presensis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_presensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `regu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_absen_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_absen_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_user_id` bigint unsigned NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_lokasi_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lng_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_masuk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_lokasi_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lng_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_pulang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_absen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_absen_securities_second_user_id_foreign` (`second_user_id`),
  CONSTRAINT `second_absen_securities_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_acc_absensis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_acc_absensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_user_id` bigint unsigned NOT NULL,
  `second_absen_security_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_acc_absensis_second_user_id_foreign` (`second_user_id`),
  KEY `second_acc_absensis_second_absen_security_id_foreign` (`second_absen_security_id`),
  CONSTRAINT `second_acc_absensis_second_absen_security_id_foreign` FOREIGN KEY (`second_absen_security_id`) REFERENCES `second_absen_securities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_acc_absensis_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_acc_patrolis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_acc_patrolis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_user_id` bigint unsigned NOT NULL,
  `second_patroli_security_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_acc_patrolis_second_user_id_foreign` (`second_user_id`),
  KEY `second_acc_patrolis_second_patroli_security_id_foreign` (`second_patroli_security_id`),
  CONSTRAINT `second_acc_patrolis_second_patroli_security_id_foreign` FOREIGN KEY (`second_patroli_security_id`) REFERENCES `second_patroli_securities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_acc_patrolis_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_area_wilayahs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_area_wilayahs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_wilayah_id` bigint unsigned NOT NULL,
  `area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_area_wilayahs_second_wilayah_id_foreign` (`second_wilayah_id`),
  CONSTRAINT `second_area_wilayahs_second_wilayah_id_foreign` FOREIGN KEY (`second_wilayah_id`) REFERENCES `second_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_backup_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_backup_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_absen_security_id` bigint unsigned NOT NULL,
  `backup_for_absen_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_backup_securities_second_absen_security_id_foreign` (`second_absen_security_id`),
  KEY `second_backup_securities_backup_for_absen_id_foreign` (`backup_for_absen_id`),
  CONSTRAINT `second_backup_securities_backup_for_absen_id_foreign` FOREIGN KEY (`backup_for_absen_id`) REFERENCES `second_absen_securities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_backup_securities_second_absen_security_id_foreign` FOREIGN KEY (`second_absen_security_id`) REFERENCES `second_absen_securities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_gambar_patroli_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_gambar_patroli_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_patroli_security_id` bigint unsigned NOT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_patroli_security` (`second_patroli_security_id`),
  CONSTRAINT `fk_patroli_security` FOREIGN KEY (`second_patroli_security_id`) REFERENCES `second_patroli_securities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_jam_absens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_jam_absens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_wilayah_id` bigint unsigned NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_masuk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_jam_masuk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_jam_masuk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_pulang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_jam_pulang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_jam_pulang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_jam_absens_second_wilayah_id_foreign` (`second_wilayah_id`),
  CONSTRAINT `second_jam_absens_second_wilayah_id_foreign` FOREIGN KEY (`second_wilayah_id`) REFERENCES `second_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_lembur_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_lembur_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_absen_security_id` bigint unsigned NOT NULL,
  `status_lembur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_lembur_securities_second_absen_security_id_foreign` (`second_absen_security_id`),
  CONSTRAINT `second_lembur_securities_second_absen_security_id_foreign` FOREIGN KEY (`second_absen_security_id`) REFERENCES `second_absen_securities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_patroli_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_patroli_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_user_id` bigint unsigned NOT NULL,
  `second_titik_patroli_id` bigint unsigned NOT NULL,
  `lat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lng` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `situasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ket_patroli` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_patroli_securities_second_user_id_foreign` (`second_user_id`),
  KEY `second_patroli_securities_second_titik_patroli_id_foreign` (`second_titik_patroli_id`),
  CONSTRAINT `second_patroli_securities_second_titik_patroli_id_foreign` FOREIGN KEY (`second_titik_patroli_id`) REFERENCES `second_titik_patrolis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_patroli_securities_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_penempatan_personils`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_penempatan_personils` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_wilayah_id` bigint unsigned NOT NULL,
  `second_user_id` bigint unsigned NOT NULL,
  `second_role_id` bigint unsigned NOT NULL,
  `second_regu_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_penempatan_personils_second_wilayah_id_foreign` (`second_wilayah_id`),
  KEY `second_penempatan_personils_second_user_id_foreign` (`second_user_id`),
  KEY `second_penempatan_personils_second_role_id_foreign` (`second_role_id`),
  KEY `second_penempatan_personils_second_regu_id_foreign` (`second_regu_id`),
  CONSTRAINT `second_penempatan_personils_second_regu_id_foreign` FOREIGN KEY (`second_regu_id`) REFERENCES `second_regus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_penempatan_personils_second_role_id_foreign` FOREIGN KEY (`second_role_id`) REFERENCES `second_roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_penempatan_personils_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_penempatan_personils_second_wilayah_id_foreign` FOREIGN KEY (`second_wilayah_id`) REFERENCES `second_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_regus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_regus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_wilayah_id` bigint unsigned NOT NULL,
  `regu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_regus_second_wilayah_id_foreign` (`second_wilayah_id`),
  CONSTRAINT `second_regus_second_wilayah_id_foreign` FOREIGN KEY (`second_wilayah_id`) REFERENCES `second_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_shift_personils`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_shift_personils` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_user_id` bigint unsigned NOT NULL,
  `second_jam_absen_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_shift_personils_second_user_id_foreign` (`second_user_id`),
  KEY `second_shift_personils_second_jam_absen_id_foreign` (`second_jam_absen_id`),
  CONSTRAINT `second_shift_personils_second_jam_absen_id_foreign` FOREIGN KEY (`second_jam_absen_id`) REFERENCES `second_jam_absens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `second_shift_personils_second_user_id_foreign` FOREIGN KEY (`second_user_id`) REFERENCES `second_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_titik_absens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_titik_absens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_area_wilayah_id` bigint unsigned NOT NULL,
  `lat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_titik_absens_second_area_wilayah_id_foreign` (`second_area_wilayah_id`),
  CONSTRAINT `second_titik_absens_second_area_wilayah_id_foreign` FOREIGN KEY (`second_area_wilayah_id`) REFERENCES `second_area_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_titik_patrolis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_titik_patrolis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `second_area_wilayah_id` bigint unsigned NOT NULL,
  `pos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `second_titik_patrolis_second_area_wilayah_id_foreign` (`second_area_wilayah_id`),
  CONSTRAINT `second_titik_patrolis_second_area_wilayah_id_foreign` FOREIGN KEY (`second_area_wilayah_id`) REFERENCES `second_area_wilayahs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panggilan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_cookies` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `second_users_nik_unique` (`nik`),
  UNIQUE KEY `second_users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `second_wilayahs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `second_wilayahs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sub_wilayahs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_wilayahs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `wilayah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `titik_absens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `titik_absens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `lat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `titik_patrolis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `titik_patrolis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_wilayah` bigint unsigned NOT NULL,
  `pos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nickname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_cookies` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token_notif` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_wilayah` bigint unsigned NOT NULL,
  `id_role` bigint unsigned NOT NULL,
  `id_absen` int NOT NULL,
  `id_jam_absen` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2014_10_12_100000_create_password_reset_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2019_08_19_000000_create_failed_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2019_12_14_000001_create_personal_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2024_05_19_175023_create_roles_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2024_05_19_175058_create_titik_absens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2024_05_19_175121_create_absens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2024_06_03_132545_create_titik_patrolis_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2024_06_05_063648_create_patrolis_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2024_06_05_063712_create_patroli_images_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2024_06_16_091317_create_backups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2024_06_18_035018_create_aktifitas_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2024_06_18_035808_create_aktifitas_images_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2024_07_06_195808_create_pengaturan_presensis_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2024_07_11_040354_create_laporan_wilayahs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2024_07_11_041444_create_laporan_chats_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2024_07_25_041537_create_sub_wilayahs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2024_09_15_222952_create_jam_presensis_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2024_09_15_223019_create_jam_presensi_subs_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2025_03_09_191303_create_absen_details_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2025_05_01_195124_create_second_users_table',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2025_05_02_033911_create_second_wilayahs_table',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2025_05_04_062732_create_second_roles_table',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2025_05_04_100002_create_second_regus_table',9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2025_05_04_152500_create_second_jam_absens_table',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2025_05_05_151054_create_second_penempatan_personils_table',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2025_05_06_065359_create_second_shift_personils_table',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2025_05_06_173948_create_second_area_wilayahs_table',13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2025_05_06_200540_create_second_titik_patrolis_table',14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2025_05_06_200906_create_second_titik_absens_table',15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2025_05_21_075024_create_second_patroli_securities_table',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2025_05_21_075240_create_second_gambar_patroli_securities_table',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2025_05_20_173502_create_second_absen_securities_table',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2025_07_29_035418_create_second_backup_securities_table',19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2025_07_29_110021_create_second_acc_absensis_table',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2025_07_29_110039_create_second_acc_patrolis_table',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45,'2025_07_29_110104_create_second_lembur_securities_table',20);
