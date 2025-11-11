CREATE TABLE `admins` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint DEFAULT null,
  `nama_lengkap` varchar(255) DEFAULT null,
  `provinsi` varchar(255) DEFAULT null,
  `kota` varchar(255) DEFAULT null,
  `kecamatan` varchar(255) DEFAULT null,
  `desa` varchar(255) DEFAULT null,
  `kode_pos` varchar(255) DEFAULT null,
  `detail_alamat` varchar(255) DEFAULT null,
  `img_profile` varchar(255) DEFAULT 'blank.png',
  `akses_kota` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `alamat_pelamars` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `label` varchar(255) DEFAULT null,
  `desa` varchar(255) DEFAULT null,
  `kecamatan` varchar(255) DEFAULT null,
  `kota` varchar(255) DEFAULT null,
  `provinsi` varchar(255) DEFAULT null,
  `kode_pos` varchar(255) DEFAULT null,
  `detail` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `alamat_perusahaan` (
  `id` bigint PRIMARY KEY NOT NULL,
  `perusahaan_id` bigint DEFAULT null,
  `label` varchar(255) DEFAULT null,
  `desa` varchar(255) DEFAULT null,
  `kecamatan` varchar(255) DEFAULT null,
  `kota` varchar(255) DEFAULT null,
  `provinsi` varchar(255) DEFAULT null,
  `kode_pos` varchar(255) DEFAULT null,
  `detail` varchar(255) DEFAULT null,
  `utama` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `cache` (
  `key` varchar(255) PRIMARY KEY NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL
);

CREATE TABLE `cache_locks` (
  `key` varchar(255) PRIMARY KEY NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL
);

CREATE TABLE `catatan_cashs` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint NOT NULL,
  `no_referensi` varchar(255) DEFAULT null,
  `pesanan` varchar(255) DEFAULT null,
  `dari` varchar(255) DEFAULT null,
  `sumberDana` varchar(255) DEFAULT null,
  `total` varchar(255) DEFAULT null,
  `status` ENUM ('pending', 'diterima', 'ditolak') DEFAULT null,
  `bukti` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `catatan_koins` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint NOT NULL,
  `no_referensi` varchar(255) DEFAULT null,
  `pesanan` varchar(255) DEFAULT null,
  `dari` varchar(255) DEFAULT null,
  `sumber_dana` varchar(255) DEFAULT null,
  `total` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `catatan_transaksi` (
  `created_at` varchar(10),
  `dari` varchar(255),
  `koin` double,
  `no_referensi` varchar(255),
  `pesanan` varchar(255),
  `sumber_dana` varchar(255),
  `tunai` varchar(255)
);

CREATE TABLE `daftar_bank` (
  `id` bigint PRIMARY KEY NOT NULL,
  `nama_bank` varchar(255) DEFAULT null,
  `owner` varchar(255) DEFAULT null,
  `no_rek` varchar(255) DEFAULT null,
  `logo_img` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `data_requests` (
  `id` bigint PRIMARY KEY NOT NULL,
  `perusahaan_id` bigint DEFAULT null,
  `jenis_request` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `detail_catatan_transaksi` (
  `created_at` varchar(10),
  `dari` varchar(255),
  `koin` varchar(255),
  `no_referensi` varchar(255),
  `pesanan` varchar(255),
  `sumber_dana` varchar(255),
  `tunai` varchar(255)
);

CREATE TABLE `districts` (
  `id` bigint PRIMARY KEY NOT NULL,
  `regency_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL
);

CREATE TABLE `divisi` (
  `id` bigint PRIMARY KEY NOT NULL,
  `divisi` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `email_verifications` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint NOT NULL,
  `new_email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `events` (
  `id` bigint PRIMARY KEY NOT NULL,
  `status` varchar(255) DEFAULT null,
  `title` varchar(255) DEFAULT null,
  `pendaftaran` varchar(255) DEFAULT null,
  `kuota` varchar(255) DEFAULT null,
  `image` varchar(255) DEFAULT 'default.png',
  `content` mediumtext,
  `tgl_mulai` date DEFAULT null,
  `jam_mulai` varchar(255) DEFAULT null,
  `tgl_akhir` date DEFAULT null,
  `jam_akhir` varchar(255) DEFAULT null,
  `lokasi` varchar(255) DEFAULT null,
  `link_form` varchar(255) DEFAULT null,
  `penutupan_pendaftaran` date DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `failed_jobs` (
  `id` bigint PRIMARY KEY NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE `finance` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint DEFAULT null,
  `nama_lengkap` varchar(255) DEFAULT null,
  `img_profile` varchar(255) DEFAULT 'blank.png',
  `provinsi` varchar(255) DEFAULT null,
  `kota` varchar(255) DEFAULT null,
  `kecamatan` varchar(255) DEFAULT null,
  `desa` varchar(255) DEFAULT null,
  `kode_pos` varchar(255) DEFAULT null,
  `detail_alamat` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `freeze_akun_view` (
  `alasan_freeze_akun` varchar(255),
  `created_at` timestamp,
  `email` varchar(255),
  `email_verified_at` timestamp,
  `id` bigint,
  `nama` varchar(255),
  `password` varchar(255),
  `remember_token` varchar(100),
  `role` ENUM ('superadmin', 'admin', 'finance', 'perusahaan', 'pelamar'),
  `telepon` varchar(255),
  `updated_at` timestamp,
  `username` varchar(255),
  `verified` tinyint(1)
);

CREATE TABLE `harga_koins` (
  `id` bigint PRIMARY KEY NOT NULL,
  `nama` varchar(255) DEFAULT null,
  `harga` int DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `harga_pembayarans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `nama` varchar(255) DEFAULT null,
  `jumlah_koin` int DEFAULT null,
  `harga` int DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `kegiatan_events` (
  `id` bigint PRIMARY KEY NOT NULL,
  `event_id` bigint DEFAULT null,
  `waktu` varchar(255) DEFAULT null,
  `kegiatan` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `laporan_pekerjas` (
  `id` bigint PRIMARY KEY NOT NULL,
  `perusahaan_id` bigint DEFAULT null,
  `nama_pekerja` varchar(255) DEFAULT null,
  `bukti_pendukung` varchar(255) DEFAULT null,
  `gender` varchar(255) DEFAULT null,
  `alasan` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `lowongan_perusahaans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `perusahaan_id` bigint DEFAULT null,
  `nama` varchar(255) DEFAULT null,
  `slug` varchar(255) NOT NULL,
  `jenis` varchar(255) DEFAULT null,
  `rekomendasi` tinyint(1) DEFAULT '0',
  `gaji_awal` varchar(255) DEFAULT null,
  `gaji_akhir` varchar(255) DEFAULT null,
  `label_gaji` varchar(255) DEFAULT null,
  `deskripsi` text,
  `alamat` varchar(255) DEFAULT null,
  `kategori` varchar(255) DEFAULT null,
  `batas_lamaran` date DEFAULT null,
  `syarat_pekerjaan` text,
  `tanggung_jawab` text,
  `benefit` text,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null,
  `paket_id` bigint DEFAULT null
);

CREATE TABLE `lowongan_tambahans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `namaPerusahaan` varchar(255) DEFAULT null,
  `nama` varchar(255) DEFAULT null,
  `slug` varchar(255) NOT NULL,
  `jenis` varchar(255) DEFAULT null,
  `rekomendasi` tinyint(1) DEFAULT '0',
  `gaji_awal` varchar(255) DEFAULT null,
  `gaji_akhir` varchar(255) DEFAULT null,
  `label_gaji` varchar(255) DEFAULT null,
  `deskripsi` text,
  `alamat` varchar(255) DEFAULT null,
  `kategori` varchar(255) DEFAULT null,
  `batas_lamaran` date DEFAULT null,
  `syarat_pekerjaan` varchar(255) DEFAULT null,
  `tanggung_jawab` varchar(255) DEFAULT null,
  `benefit` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `migrations` (
  `id` int PRIMARY KEY NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL
);

CREATE TABLE `paket_lowongans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `nama` varchar(255) DEFAULT null,
  `publikasi` int DEFAULT null,
  `batas_listing` int DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) PRIMARY KEY NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT null
);

CREATE TABLE `password_verifications` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pelamars` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint DEFAULT null,
  `nama_pelamar` varchar(255) DEFAULT null,
  `deskripsi_diri` varchar(255) DEFAULT null,
  `tanggal_lahir` date DEFAULT null,
  `gender` ENUM ('laki-laki', 'perempuan') DEFAULT null,
  `teleponPelamar` varchar(13) DEFAULT null,
  `divisi` varchar(255) DEFAULT null,
  `mulai_pelatihan` date DEFAULT null,
  `selesai_pelatihan` date DEFAULT null,
  `img_profile` varchar(255) DEFAULT 'blank.png',
  `kategori` ENUM ('pelamar', 'calon kandidat', 'kandidat aktif', 'kandidat nonaktif') DEFAULT null,
  `gaji_minimal` varchar(255) DEFAULT null,
  `gaji_maksimal` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pelamar_lowongans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `lowongan_id` bigint DEFAULT null,
  `status` ENUM ('pending', 'diterima', 'ditolak') DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pembayarans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `bank` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pembeli_kandidats` (
  `id` bigint PRIMARY KEY NOT NULL,
  `no_referensi` varchar(255) DEFAULT null,
  `pelamar_id` bigint DEFAULT null,
  `lowongan_perusahaan_id` bigint DEFAULT null,
  `status` ENUM ('pending', 'diterima', 'ditolak') DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pengalaman_kerjas` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `posisi_pekerjaan` varchar(255) DEFAULT null,
  `jabatan_pekerjaan` varchar(255) DEFAULT null,
  `nama_perusahaan` varchar(255) DEFAULT null,
  `tahun_awal` varchar(255) DEFAULT null,
  `tahun_akhir` varchar(255) DEFAULT null,
  `deskripsi` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `pengalaman_organisasis` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `nama_organisasi` varchar(255) DEFAULT null,
  `jabatan` varchar(255) DEFAULT null,
  `tahun_awal` varchar(255) DEFAULT null,
  `tahun_akhir` varchar(255) DEFAULT null,
  `deskripsi` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `personal_access_tokens` (
  `id` bigint PRIMARY KEY NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp DEFAULT null,
  `expires_at` timestamp DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `perusahaans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint DEFAULT null,
  `namaPerusahaan` varchar(255) DEFAULT null,
  `jenisPerusahaan` varchar(255) DEFAULT null,
  `websitePerusahaan` varchar(255) DEFAULT null,
  `teleponPerusahaan` varchar(255) DEFAULT null,
  `whatsapp` varchar(255) DEFAULT null,
  `legalitas` varchar(255) DEFAULT null,
  `deskripsi` varchar(255) DEFAULT null,
  `visi` varchar(255) DEFAULT null,
  `misi` varchar(255) DEFAULT null,
  `koinPerusahaan` int DEFAULT null,
  `is_berlangganan` tinyint(1) NOT NULL DEFAULT '0',
  `img_profile` varchar(255) DEFAULT 'blank.png',
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `provinces` (
  `id` bigint PRIMARY KEY NOT NULL,
  `name` varchar(255) NOT NULL
);

CREATE TABLE `regencies` (
  `id` bigint PRIMARY KEY NOT NULL,
  `province_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL
);

CREATE TABLE `riwayat_pendidikans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `pendidikan` varchar(255) DEFAULT null,
  `jurusan` varchar(255) DEFAULT null,
  `asal_pendidikan` varchar(255) DEFAULT null,
  `tahun_awal` varchar(255) DEFAULT null,
  `tahun_akhir` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `simpan_lowongans` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `lowongan_id` bigint DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `skill` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `skill` varchar(255) DEFAULT null,
  `experience_level` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `social_links` (
  `id` bigint PRIMARY KEY NOT NULL,
  `nama` varchar(255) DEFAULT null,
  `link` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `social_media_pelamar` (
  `id` bigint PRIMARY KEY NOT NULL,
  `pelamar_id` bigint DEFAULT null,
  `instagram` varchar(255) DEFAULT null,
  `linkedin` varchar(255) DEFAULT null,
  `website` varchar(255) DEFAULT null,
  `twitter` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `superadmins` (
  `id` bigint PRIMARY KEY NOT NULL,
  `user_id` bigint DEFAULT null,
  `nama_lengkap` varchar(255) DEFAULT null,
  `img_profile` varchar(255) DEFAULT 'blank.png',
  `provinsi` varchar(255) DEFAULT null,
  `kota` varchar(255) DEFAULT null,
  `kecamatan` varchar(255) DEFAULT null,
  `desa` varchar(255) DEFAULT null,
  `kode_pos` varchar(255) DEFAULT null,
  `detail_alamat` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `talent_hunters` (
  `id` bigint PRIMARY KEY NOT NULL,
  `perusahaan_id` bigint DEFAULT null,
  `alamat` varchar(255) DEFAULT null,
  `posisi` varchar(255) DEFAULT null,
  `pengalaman_kerja` varchar(255) DEFAULT null,
  `gender` varchar(255) DEFAULT null,
  `gaji_awal` varchar(255) DEFAULT null,
  `gaji_akhir` varchar(255) DEFAULT null,
  `deskripsi` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `tips_kerjas` (
  `id` bigint PRIMARY KEY NOT NULL,
  `title` varchar(255) DEFAULT null,
  `content` mediumtext,
  `intro` text,
  `penulis` varchar(255) DEFAULT null,
  `image` varchar(255) DEFAULT null,
  `status` ENUM ('terbit', 'belum terbit') NOT NULL DEFAULT 'belum terbit',
  `section` json DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `users` (
  `id` bigint PRIMARY KEY NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp DEFAULT null,
  `password` varchar(255) NOT NULL,
  `role` ENUM ('superadmin', 'admin', 'finance', 'perusahaan', 'pelamar') NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT '1',
  `alasan_freeze_akun` varchar(255) DEFAULT null,
  `remember_token` varchar(100) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

ALTER TABLE `admins` ADD CONSTRAINT `admins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `alamat_pelamars` ADD CONSTRAINT `alamat_pelamars_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `alamat_perusahaan` ADD CONSTRAINT `alamat_perusahaan_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `catatan_cashs` ADD CONSTRAINT `catatan_cashs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `catatan_koins` ADD CONSTRAINT `catatan_koins_no_referensi_foreign` FOREIGN KEY (`no_referensi`) REFERENCES `pembeli_kandidats` (`no_referensi`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `catatan_koins` ADD CONSTRAINT `catatan_koins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `data_requests` ADD CONSTRAINT `data_requests_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `districts` ADD CONSTRAINT `districts_regency_id_foreign` FOREIGN KEY (`regency_id`) REFERENCES `regencies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `email_verifications` ADD CONSTRAINT `email_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `finance` ADD CONSTRAINT `finance_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `kegiatan_events` ADD CONSTRAINT `kegiatan_events_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `laporan_pekerjas` ADD CONSTRAINT `laporan_pekerjas_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `lowongan_perusahaans` ADD CONSTRAINT `lowongan_perusahaans_paket_id_foreign` FOREIGN KEY (`paket_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `lowongan_perusahaans` ADD CONSTRAINT `lowongan_perusahaans_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `password_verifications` ADD CONSTRAINT `password_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `pelamars` ADD CONSTRAINT `pelamars_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pelamar_lowongans` ADD CONSTRAINT `pelamar_lowongans_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan_perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pelamar_lowongans` ADD CONSTRAINT `pelamar_lowongans_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pembeli_kandidats` ADD CONSTRAINT `pembeli_kandidats_lowongan_perusahaan_id_foreign` FOREIGN KEY (`lowongan_perusahaan_id`) REFERENCES `lowongan_perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pembeli_kandidats` ADD CONSTRAINT `pembeli_kandidats_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pengalaman_kerjas` ADD CONSTRAINT `pengalaman_kerjas_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pengalaman_organisasis` ADD CONSTRAINT `pengalaman_organisasis_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `perusahaans` ADD CONSTRAINT `perusahaans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `regencies` ADD CONSTRAINT `regencies_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `riwayat_pendidikans` ADD CONSTRAINT `riwayat_pendidikans_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `simpan_lowongans` ADD CONSTRAINT `simpan_lowongans_lowongan_id_foreign` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan_perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `simpan_lowongans` ADD CONSTRAINT `simpan_lowongans_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `skill` ADD CONSTRAINT `skill_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `social_media_pelamar` ADD CONSTRAINT `social_media_pelamar_pelamar_id_foreign` FOREIGN KEY (`pelamar_id`) REFERENCES `pelamars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `superadmins` ADD CONSTRAINT `superadmins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `talent_hunters` ADD CONSTRAINT `talent_hunters_perusahaan_id_foreign` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
