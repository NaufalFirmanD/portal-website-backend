/*
SQLyog Enterprise - MySQL GUI v5.14
Host - 5.5.5-10.4.32-MariaDB : Database - jtvportal
*********************************************************************
Server version : 5.5.5-10.4.32-MariaDB
*/

SET NAMES utf8;

SET SQL_MODE='';

create database if not exists `jtvportal`;

USE `jtvportal`;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `gallery` */

DROP TABLE IF EXISTS `gallery`;

CREATE TABLE `gallery` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `original_filename` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `filename` text DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tipe` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kategori` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4917 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `lama_tb_kategori_berita` */

DROP TABLE IF EXISTS `lama_tb_kategori_berita`;

CREATE TABLE `lama_tb_kategori_berita` (
  `id_kategori_berita` int(11) NOT NULL AUTO_INCREMENT,
  `id_navbar_kategori_berita` int(11) NOT NULL,
  `id_subnavbar_kategori_berita` int(11) NOT NULL,
  `nama_kategori_berita` varchar(255) NOT NULL,
  `seo_kategori_berita` varchar(255) NOT NULL,
  `status_kategori_berita` int(11) NOT NULL,
  `rubrik_kategori_berita` int(11) NOT NULL,
  PRIMARY KEY (`id_kategori_berita`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `lama_tb_navbar` */

DROP TABLE IF EXISTS `lama_tb_navbar`;

CREATE TABLE `lama_tb_navbar` (
  `id_navbar` int(11) NOT NULL AUTO_INCREMENT,
  `judul_navbar` varchar(255) NOT NULL,
  `tag_judul` varchar(255) NOT NULL,
  `judul_status` varchar(255) DEFAULT NULL,
  `ket_navbar` int(11) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `rubrik` int(11) NOT NULL,
  PRIMARY KEY (`id_navbar`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `menuitems` */

DROP TABLE IF EXISTS `menuitems`;

CREATE TABLE `menuitems` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `target` varchar(255) DEFAULT NULL,
  `order` bigint(20) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `parent_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `menus` */

DROP TABLE IF EXISTS `menus`;

CREATE TABLE `menus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `order` bigint(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `model_has_permissions` */

DROP TABLE IF EXISTS `model_has_permissions`;

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`) USING BTREE,
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `model_has_roles` */

DROP TABLE IF EXISTS `model_has_roles`;

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`) USING BTREE,
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `navigations` */

DROP TABLE IF EXISTS `navigations`;

CREATE TABLE `navigations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `url` varchar(191) NOT NULL,
  `icon` varchar(191) DEFAULT NULL,
  `main_menu` bigint(20) DEFAULT 0,
  `short` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `permissions` */

DROP TABLE IF EXISTS `permissions`;

CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `navigation_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `personal_access_tokens` */

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`) USING BTREE,
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `posts` */

DROP TABLE IF EXISTS `posts`;

CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `role_has_menus` */

DROP TABLE IF EXISTS `role_has_menus`;

CREATE TABLE `role_has_menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) DEFAULT NULL,
  `navigation_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `role_has_permissions` */

DROP TABLE IF EXISTS `role_has_permissions`;

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`) USING BTREE,
  KEY `role_has_permissions_role_id_foreign` (`role_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `roles` */

DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `tagging` */

DROP TABLE IF EXISTS `tagging`;

CREATE TABLE `tagging` (
  `id_tagging` int(11) NOT NULL AUTO_INCREMENT,
  `id_berita` int(11) DEFAULT NULL COMMENT 'join tb_berita',
  `id_tag` int(11) DEFAULT NULL COMMENT 'join tb_tag',
  PRIMARY KEY (`id_tagging`)
) ENGINE=InnoDB AUTO_INCREMENT=17105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_berita` */

DROP TABLE IF EXISTS `tb_berita`;

CREATE TABLE `tb_berita` (
  `id_berita` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) NOT NULL,
  `id_author` int(11) NOT NULL,
  `id_approver` int(11) NOT NULL DEFAULT 0,
  `id_menu_berita` int(11) DEFAULT NULL,
  `id_sub_menu_berita` int(11) DEFAULT 0,
  `id_kategori` int(11) DEFAULT 0,
  `id_subkategori_berita` int(11) DEFAULT 0,
  `judul_berita` text NOT NULL,
  `seo_berita` text NOT NULL,
  `artikel_berita` longtext NOT NULL,
  `rangkuman_berita` text NOT NULL,
  `gambar_depan_berita` varchar(255) NOT NULL,
  `caption_gambar_berita` varchar(255) NOT NULL,
  `tipe_gambar_utama` varchar(255) DEFAULT NULL,
  `watermark_gambar_berita` int(11) NOT NULL,
  `tag_berita` text DEFAULT NULL,
  `tipe_berita` varchar(255) NOT NULL,
  `tipe_berita_utama` int(11) DEFAULT NULL,
  `tipe_berita_breaking` int(11) DEFAULT NULL,
  `tipe_berita_pilihan` int(11) DEFAULT NULL,
  `status_berita` varchar(255) NOT NULL,
  `date_perubahan_berita` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `date_publish_berita` datetime NOT NULL,
  `jam_publish_berita` time NOT NULL,
  `expired_berita` date DEFAULT NULL,
  `kota_berita` text DEFAULT NULL,
  `pengunjung_berita` varchar(255) NOT NULL,
  `editor_berita` varchar(255) DEFAULT NULL,
  `is_pindah_tag` int(11) DEFAULT 0,
  `is_berita_terbaru` int(11) DEFAULT 1,
  PRIMARY KEY (`id_berita`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4986 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_biro` */

DROP TABLE IF EXISTS `tb_biro`;

CREATE TABLE `tb_biro` (
  `nama_biro` varchar(100) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `seo` varchar(255) NOT NULL,
  PRIMARY KEY (`seo`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_footbar` */

DROP TABLE IF EXISTS `tb_footbar`;

CREATE TABLE `tb_footbar` (
  `id_footbar` int(11) NOT NULL AUTO_INCREMENT,
  `judul_footbar` varchar(255) NOT NULL,
  `tag_judul` varchar(255) NOT NULL,
  `judul_status` varchar(255) NOT NULL,
  `ket_footbar` int(11) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `isi_footbar` text NOT NULL,
  `id_parent` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_footbar`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_footer` */

DROP TABLE IF EXISTS `tb_footer`;

CREATE TABLE `tb_footer` (
  `id_footer` int(11) NOT NULL AUTO_INCREMENT,
  `facebook` text NOT NULL,
  `instagram` text NOT NULL,
  `youtube` text NOT NULL,
  `twitter` text NOT NULL,
  `telegram` text NOT NULL,
  `linkedin` text NOT NULL,
  `tiktok` text NOT NULL,
  `copyright` text NOT NULL,
  PRIMARY KEY (`id_footer`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_hit_counter` */

DROP TABLE IF EXISTS `tb_hit_counter`;

CREATE TABLE `tb_hit_counter` (
  `id_hit_counter` int(10) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `seo_berita` varchar(255) NOT NULL,
  `hit` int(11) NOT NULL,
  `tipe` varchar(10) DEFAULT NULL COMMENT '''berita'', ''opini''',
  PRIMARY KEY (`id_hit_counter`) USING BTREE,
  UNIQUE KEY `seo_berita` (`seo_berita`)
) ENGINE=InnoDB AUTO_INCREMENT=5528 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_iklan` */

DROP TABLE IF EXISTS `tb_iklan`;

CREATE TABLE `tb_iklan` (
  `id_iklan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_iklan` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `gambar_iklan` varchar(255) NOT NULL,
  `posisi_iklan` varchar(11) NOT NULL,
  `keterangan_iklan` text NOT NULL,
  `status_iklan` int(11) NOT NULL,
  `height` int(11) DEFAULT NULL,
  `width` int(11) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_iklan`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_instagram_api` */

DROP TABLE IF EXISTS `tb_instagram_api`;

CREATE TABLE `tb_instagram_api` (
  `id_instagram_api` int(11) NOT NULL AUTO_INCREMENT,
  `token_api` text NOT NULL,
  `tgl_daftar_api` date NOT NULL,
  `tgl_expired_api` date NOT NULL,
  PRIMARY KEY (`id_instagram_api`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_kategori_berita` */

DROP TABLE IF EXISTS `tb_kategori_berita`;

CREATE TABLE `tb_kategori_berita` (
  `id_kategori_berita` int(11) NOT NULL AUTO_INCREMENT,
  `id_navbar_kategori_berita` int(11) NOT NULL,
  `id_subnavbar_kategori_berita` int(11) NOT NULL,
  `main_kategori_berita` int(11) DEFAULT NULL,
  `urut` int(11) DEFAULT NULL,
  `nama_kategori_berita` varchar(255) NOT NULL,
  `seo_kategori_berita` varchar(255) NOT NULL,
  `status_kategori_berita` int(11) NOT NULL DEFAULT 1,
  `rubrik_kategori_berita` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_kategori_berita`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_konsultasi` */

DROP TABLE IF EXISTS `tb_konsultasi`;

CREATE TABLE `tb_konsultasi` (
  `id_konsultasi` int(11) NOT NULL AUTO_INCREMENT,
  `seo_pengirim` varchar(50) DEFAULT NULL COMMENT 'join tb_penulis',
  `seo_penerima` varchar(50) DEFAULT NULL COMMENT 'join tb_penulis',
  `keterangan` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  PRIMARY KEY (`id_konsultasi`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_livereport` */

DROP TABLE IF EXISTS `tb_livereport`;

CREATE TABLE `tb_livereport` (
  `id_livereport` int(11) NOT NULL AUTO_INCREMENT,
  `link_livereport` text NOT NULL,
  `status_livereport` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  PRIMARY KEY (`id_livereport`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_logo` */

DROP TABLE IF EXISTS `tb_logo`;

CREATE TABLE `tb_logo` (
  `id_logo` int(11) NOT NULL AUTO_INCREMENT,
  `nama_file` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_logo`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_maintenance` */

DROP TABLE IF EXISTS `tb_maintenance`;

CREATE TABLE `tb_maintenance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `keterangan` text NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_navbar` */

DROP TABLE IF EXISTS `tb_navbar`;

CREATE TABLE `tb_navbar` (
  `id_navbar` int(11) NOT NULL AUTO_INCREMENT,
  `judul_navbar` varchar(255) NOT NULL,
  `tag_judul` varchar(255) NOT NULL,
  `judul_status` varchar(255) DEFAULT '1',
  `ket_navbar` int(11) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `rubrik` int(11) NOT NULL,
  `is_active` int(11) DEFAULT 1,
  `id_parent` int(11) DEFAULT NULL COMMENT 'join tb_navbar > id_navbar',
  PRIMARY KEY (`id_navbar`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_opini` */

DROP TABLE IF EXISTS `tb_opini`;

CREATE TABLE `tb_opini` (
  `id_opini` int(11) NOT NULL AUTO_INCREMENT,
  `id_penulis_opini` bigint(20) unsigned NOT NULL,
  `id_approver` int(11) DEFAULT NULL,
  `id_kategori_opini` int(11) DEFAULT NULL,
  `id_subkategori_opini` int(11) DEFAULT NULL,
  `judul_opini` text NOT NULL,
  `seo_opini` text NOT NULL,
  `artikel_opini` longtext NOT NULL,
  `tag_opini` text DEFAULT NULL,
  `gambar_opini` varchar(200) DEFAULT NULL,
  `caption_gambar_opini` text DEFAULT NULL,
  `tipe_opini` varchar(100) NOT NULL,
  `status_opini` varchar(255) NOT NULL,
  `date_input_opini` datetime DEFAULT NULL,
  `date_publish_opini` datetime DEFAULT NULL,
  `asal_instansi` varchar(150) DEFAULT NULL,
  `id_navbar` int(11) DEFAULT NULL,
  `lokasi` varchar(50) DEFAULT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_opini`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=147 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_pengguna` */

DROP TABLE IF EXISTS `tb_pengguna`;

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL COMMENT '1=admin, 2=editor, 3=author',
  `nama_pengguna` varchar(255) DEFAULT NULL,
  `gambar_pengguna` varchar(255) DEFAULT NULL,
  `seo` varchar(255) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_penulis` */

DROP TABLE IF EXISTS `tb_penulis`;

CREATE TABLE `tb_penulis` (
  `id_penulis` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_penulis` varchar(100) NOT NULL,
  `email_penulis` varchar(100) NOT NULL,
  `usernames` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `tentang_penulis` text NOT NULL,
  `profesi_penulis` text NOT NULL,
  `telp_penulis` varchar(50) NOT NULL,
  `image_penulis` varchar(100) NOT NULL,
  `tipe_penulis` int(11) NOT NULL,
  `tgl_berubah` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tgl_loginterakhir` datetime DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `tiktok` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `youtube` varchar(100) DEFAULT NULL,
  `seo` varchar(255) DEFAULT NULL,
  `uid` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_penulis`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_pertanyaan` */

DROP TABLE IF EXISTS `tb_pertanyaan`;

CREATE TABLE `tb_pertanyaan` (
  `id_pertanyaan` int(11) NOT NULL AUTO_INCREMENT,
  `dari` varchar(255) DEFAULT NULL COMMENT 'seo tb_penulis',
  `kepada` varchar(255) DEFAULT NULL COMMENT 'seo tb_penulis',
  `pertanyaan` varchar(255) DEFAULT NULL,
  `jawaban` varchar(255) DEFAULT NULL,
  `tanggal_pertanyaan` datetime DEFAULT NULL,
  `tanggal_jawaban` datetime DEFAULT NULL,
  `status_tanya` int(11) DEFAULT 1,
  PRIMARY KEY (`id_pertanyaan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_sorot` */

DROP TABLE IF EXISTS `tb_sorot`;

CREATE TABLE `tb_sorot` (
  `no_urut` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `tag` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  PRIMARY KEY (`no_urut`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_subkategori` */

DROP TABLE IF EXISTS `tb_subkategori`;

CREATE TABLE `tb_subkategori` (
  `id_subkategori` int(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` int(11) NOT NULL,
  `nama_subkategori` varchar(255) NOT NULL,
  `seo_subkategori` varchar(255) NOT NULL,
  `status_subkategori` int(11) NOT NULL,
  PRIMARY KEY (`id_subkategori`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `tb_subnavbar` */

DROP TABLE IF EXISTS `tb_subnavbar`;

CREATE TABLE `tb_subnavbar` (
  `id_subnavbar` int(11) NOT NULL AUTO_INCREMENT,
  `id_navbar` int(11) NOT NULL,
  `judul_subnavbar` varchar(255) NOT NULL,
  `tag_subnavbar` varchar(255) NOT NULL,
  `status_subnavbar` int(11) NOT NULL,
  `sub_no_urut` int(11) NOT NULL,
  PRIMARY KEY (`id_subnavbar`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_tag` */

DROP TABLE IF EXISTS `tb_tag`;

CREATE TABLE `tb_tag` (
  `id_tag` int(11) NOT NULL AUTO_INCREMENT,
  `nama_tag` varchar(150) NOT NULL,
  `seo_tag` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_tag`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=7378 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_tipetulisan` */

DROP TABLE IF EXISTS `tb_tipetulisan`;

CREATE TABLE `tb_tipetulisan` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `seo` varchar(255) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tb_users` */

DROP TABLE IF EXISTS `tb_users`;

CREATE TABLE `tb_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `oauth_provider` varchar(10) NOT NULL,
  `oauth_uid` varchar(50) NOT NULL,
  `first_name` varchar(25) NOT NULL,
  `last_name` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `locale` varchar(10) DEFAULT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `link` varchar(255) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Table structure for table `tb_video` */

DROP TABLE IF EXISTS `tb_video`;

CREATE TABLE `tb_video` (
  `id_video` int(11) NOT NULL AUTO_INCREMENT,
  `id_video_yt` varchar(255) NOT NULL,
  `judul_video` text NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `date` datetime NOT NULL,
  `status_video` int(1) DEFAULT 1,
  PRIMARY KEY (`id_video`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('aktif','nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `users_email_unique` (`email`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Table structure for table `v_berita` */

DROP TABLE IF EXISTS `v_berita`;

DROP VIEW IF EXISTS `v_berita`;

CREATE TABLE `v_berita` (
  `id_berita` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_author` int(11) NOT NULL,
  `id_approver` int(11) NOT NULL,
  `id_menu_berita` int(11) DEFAULT NULL,
  `id_sub_menu_berita` int(11) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `id_subkategori_berita` int(11) DEFAULT NULL,
  `judul_berita` text NOT NULL,
  `seo_berita` text NOT NULL,
  `artikel_berita` longtext NOT NULL,
  `rangkuman_berita` text NOT NULL,
  `gambar_depan_berita` varchar(255) NOT NULL,
  `caption_gambar_berita` varchar(255) NOT NULL,
  `watermark_gambar_berita` int(11) NOT NULL,
  `tag_berita` text DEFAULT NULL,
  `tipe_berita` varchar(255) NOT NULL,
  `editor_berita` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tipe_berita_utama` int(11) DEFAULT NULL,
  `tipe_berita_breaking` int(11) DEFAULT NULL,
  `tipe_berita_pilihan` int(11) DEFAULT NULL,
  `is_berita_terbaru` int(11) DEFAULT NULL,
  `status_berita` varchar(255) NOT NULL,
  `date_perubahan_berita` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_publish_berita` datetime NOT NULL,
  `tipe_gambar_utama` varchar(255) DEFAULT NULL,
  `expired_berita2` int(7) DEFAULT NULL,
  `jam_publish_berita` time NOT NULL,
  `kota_berita` text DEFAULT NULL,
  `expired_berita` date DEFAULT NULL,
  `nama_pengguna` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `judul_navbar` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `tag_judul` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `rubrik` int(11),
  `judul_subnavbar` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `tag_subnavbar` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `nama_kategori_berita` varchar(255),
  `seo_kategori_berita` varchar(255),
  `nama_subkategori` varchar(255),
  `nama_author` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `gambar_pengguna` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `seo_pengguna` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `hit` int(11)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `v_opini` */

DROP TABLE IF EXISTS `v_opini`;

DROP VIEW IF EXISTS `v_opini`;

CREATE TABLE `v_opini` (
  `id_opini` int(11) NOT NULL,
  `id_penulis_opini` bigint(20) unsigned NOT NULL,
  `id_approver` int(11) DEFAULT NULL,
  `judul_opini` text NOT NULL,
  `seo_opini` text NOT NULL,
  `artikel_opini` longtext NOT NULL,
  `tag_opini` text DEFAULT NULL,
  `gambar_opini` varchar(200) DEFAULT NULL,
  `caption_gambar_opini` text DEFAULT NULL,
  `tipe_opini` varchar(100) NOT NULL,
  `status_opini` varchar(255) NOT NULL,
  `date_input_opini` datetime DEFAULT NULL,
  `date_publish_opini` datetime DEFAULT NULL,
  `nama_penulis` varchar(100),
  `email_penulis` varchar(100),
  `image_penulis` varchar(100),
  `tipe_penulis` int(11),
  `profesi_penulis` text,
  `seo_penulis` varchar(255) DEFAULT NULL,
  `tentang_penulis` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Table structure for table `v_tag` */

DROP TABLE IF EXISTS `v_tag`;

DROP VIEW IF EXISTS `v_tag`;

CREATE TABLE `v_tag` (
  `tag_judul` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*View structure for view `v_berita` */

drop view if exists `v_berita`;

drop table if exists `v_berita`;

CREATE ALGORITHM=UNDEFINED DEFINER=`jtvportal`@`%` SQL SECURITY DEFINER VIEW `v_berita` AS select `a`.`id_berita` AS `id_berita`,`a`.`id_pengguna` AS `id_pengguna`,`a`.`id_author` AS `id_author`,`a`.`id_approver` AS `id_approver`,`a`.`id_menu_berita` AS `id_menu_berita`,`a`.`id_sub_menu_berita` AS `id_sub_menu_berita`,`a`.`id_kategori` AS `id_kategori`,`a`.`id_subkategori_berita` AS `id_subkategori_berita`,`a`.`judul_berita` AS `judul_berita`,`a`.`seo_berita` AS `seo_berita`,`a`.`artikel_berita` AS `artikel_berita`,`a`.`rangkuman_berita` AS `rangkuman_berita`,`a`.`gambar_depan_berita` AS `gambar_depan_berita`,`a`.`caption_gambar_berita` AS `caption_gambar_berita`,`a`.`watermark_gambar_berita` AS `watermark_gambar_berita`,`a`.`tag_berita` AS `tag_berita`,`a`.`tipe_berita` AS `tipe_berita`,`i`.`nama_pengguna` AS `editor_berita`,`a`.`tipe_berita_utama` AS `tipe_berita_utama`,`a`.`tipe_berita_breaking` AS `tipe_berita_breaking`,`a`.`tipe_berita_pilihan` AS `tipe_berita_pilihan`,`a`.`is_berita_terbaru` AS `is_berita_terbaru`,`a`.`status_berita` AS `status_berita`,`a`.`date_perubahan_berita` AS `date_perubahan_berita`,`a`.`date_publish_berita` AS `date_publish_berita`,`a`.`tipe_gambar_utama` AS `tipe_gambar_utama`,to_days(current_timestamp()) - to_days(`a`.`date_publish_berita` + interval 7 day) AS `expired_berita2`,`a`.`jam_publish_berita` AS `jam_publish_berita`,`a`.`kota_berita` AS `kota_berita`,`a`.`expired_berita` AS `expired_berita`,`b`.`nama_pengguna` AS `nama_pengguna`,`c`.`judul_navbar` AS `judul_navbar`,`c`.`tag_judul` AS `tag_judul`,`c`.`rubrik` AS `rubrik`,`d`.`judul_subnavbar` AS `judul_subnavbar`,`d`.`tag_subnavbar` AS `tag_subnavbar`,`e`.`nama_kategori_berita` AS `nama_kategori_berita`,`e`.`seo_kategori_berita` AS `seo_kategori_berita`,`f`.`nama_subkategori` AS `nama_subkategori`,`g`.`nama_pengguna` AS `nama_author`,`g`.`gambar_pengguna` AS `gambar_pengguna`,`g`.`seo` AS `seo_pengguna`,`h`.`hit` AS `hit` from ((((((((`tb_berita` `a` left join `tb_pengguna` `b` on(`b`.`id_pengguna` = `a`.`id_pengguna`)) left join `tb_kategori_berita` `e` on(`e`.`id_kategori_berita` = `a`.`id_kategori`)) left join `tb_subkategori` `f` on(`f`.`id_subkategori` = `a`.`id_subkategori_berita`)) left join `tb_navbar` `c` on(`c`.`id_navbar` = `e`.`id_navbar_kategori_berita`)) left join `tb_subnavbar` `d` on(`d`.`id_subnavbar` = `f`.`id_subkategori`)) left join `tb_pengguna` `g` on(`g`.`id_pengguna` = `a`.`id_author`)) left join `tb_hit_counter` `h` on(`h`.`seo_berita` = `a`.`seo_berita`)) left join `tb_pengguna` `i` on(`a`.`editor_berita` = `i`.`id_pengguna`));

/*View structure for view `v_opini` */

drop view if exists `v_opini`;

drop table if exists `v_opini`;

CREATE ALGORITHM=UNDEFINED DEFINER=`jtvportal`@`%` SQL SECURITY DEFINER VIEW `v_opini` AS select `a`.`id_opini` AS `id_opini`,`a`.`id_penulis_opini` AS `id_penulis_opini`,`a`.`id_approver` AS `id_approver`,`a`.`judul_opini` AS `judul_opini`,`a`.`seo_opini` AS `seo_opini`,`a`.`artikel_opini` AS `artikel_opini`,`a`.`tag_opini` AS `tag_opini`,`a`.`gambar_opini` AS `gambar_opini`,`a`.`caption_gambar_opini` AS `caption_gambar_opini`,`a`.`tipe_opini` AS `tipe_opini`,`a`.`status_opini` AS `status_opini`,`a`.`date_input_opini` AS `date_input_opini`,`a`.`date_publish_opini` AS `date_publish_opini`,`d`.`nama_penulis` AS `nama_penulis`,`d`.`email_penulis` AS `email_penulis`,`d`.`image_penulis` AS `image_penulis`,`d`.`tipe_penulis` AS `tipe_penulis`,`d`.`profesi_penulis` AS `profesi_penulis`,`d`.`seo` AS `seo_penulis`,`d`.`tentang_penulis` AS `tentang_penulis` from (`tb_opini` `a` left join `tb_penulis` `d` on(`d`.`id_penulis` = `a`.`id_penulis_opini`));

/*View structure for view `v_tag` */

drop view if exists `v_tag`;

drop table if exists `v_tag`;

CREATE ALGORITHM=UNDEFINED DEFINER=`jtvportal`@`%` SQL SECURITY DEFINER VIEW `v_tag` AS select `tb_navbar`.`tag_judul` AS `tag_judul` from `tb_navbar`;

SET SQL_MODE=@OLD_SQL_MODE;