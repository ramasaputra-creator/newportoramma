SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `headline` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `cv_url` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `skills` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` enum('Frontend','Backend','Database','Tools') NOT NULL,
  `level` enum('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Intermediate',
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `skills_category_index` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(2048) DEFAULT NULL,
  `repository_url` varchar(2048) DEFAULT NULL,
  `demo_url` varchar(2048) DEFAULT NULL,
  `tech_stack` json NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Web Development',
  `summary` varchar(255) NOT NULL DEFAULT '',
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `project_skill` (
  `project_id` bigint unsigned NOT NULL,
  `skill_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`project_id`, `skill_id`),
  CONSTRAINT `project_skill_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `experiences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `organization` varchar(255) NOT NULL,
  `type` enum('Pendidikan','Organisasi','Magang','Kerja') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `certificates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `issuer` varchar(255) NOT NULL,
  `issued_date` date NOT NULL,
  `credential_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sender_name` varchar(255) NOT NULL,
  `sender_email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`, `is_admin`) VALUES
  (1, 'Administrator Portofolio', 'admin@demo.com', '$2y$12$MibhlV/lcgyJsooB1jI3teMFAShCdN6/1V4I.pBm65ACyKHEEtxwW', NOW(), NOW(), 1);

INSERT INTO `profiles` (`id`, `full_name`, `headline`, `bio`, `photo_url`, `email`, `created_at`, `updated_at`) VALUES
  (1, 'Ramma Saputra', 'Mahasiswa Informatika', 'Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.', 'images/profile.jpeg', 'ramasaputratekno@gmail.com', NOW(), NOW());

UPDATE `profiles`
SET `github_url` = 'https://github.com/ramasaputra-creator'
WHERE `id` = 1;

INSERT INTO `skills` (`id`, `name`, `category`, `level`, `created_at`, `updated_at`) VALUES
  (1, 'HTML5', 'Frontend', 'Advanced', NOW(), NOW()),
  (2, 'Tailwind CSS', 'Frontend', 'Intermediate', NOW(), NOW()),
  (3, 'JavaScript', 'Frontend', 'Intermediate', NOW(), NOW()),
  (4, 'PHP', 'Backend', 'Intermediate', NOW(), NOW()),
  (5, 'Laravel', 'Backend', 'Intermediate', NOW(), NOW()),
  (6, 'MySQL', 'Database', 'Intermediate', NOW(), NOW()),
  (7, 'Git & GitHub', 'Tools', 'Intermediate', NOW(), NOW());

INSERT INTO `projects` (`id`, `title`, `description`, `image_url`, `repository_url`, `demo_url`, `tech_stack`, `is_published`, `created_at`, `updated_at`, `slug`, `category`, `summary`, `is_featured`) VALUES
  (1, 'Sistem Inventaris Toko', 'Aplikasi web untuk mencatat stok barang masuk dan keluar, mengelola data supplier, serta menampilkan laporan stok.', 'https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=900&q=85', NULL, NULL, JSON_ARRAY('Laravel','MySQL','Tailwind CSS'), 1, NOW(), NOW(), 'sistem-inventaris-toko', 'Web Development', 'Aplikasi web untuk mencatat stok barang masuk dan keluar, mengelola data supplier, serta menampilkan laporan stok.', 0),
  (2, 'Catatan Kuliah — Aplikasi Mobile', 'Aplikasi mobile untuk menyimpan catatan dan jadwal tugas kuliah, lengkap dengan status selesai dan penyimpanan data online.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=85', NULL, NULL, JSON_ARRAY('Flutter','Firebase','Dart'), 1, NOW(), NOW(), 'catatan-kuliah-aplikasi-mobile', 'Mobile App', 'Aplikasi mobile untuk menyimpan catatan dan jadwal tugas kuliah, lengkap dengan status selesai dan penyimpanan data online.', 0),
  (3, 'Website Company Profile UMKM', 'Website profil usaha kecil yang menampilkan informasi produk, galeri, dan kontak dengan tampilan responsif.', 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=85', NULL, NULL, JSON_ARRAY('HTML','CSS','JavaScript'), 1, NOW(), NOW(), 'website-company-profile-umkm', 'Web Development', 'Website profil usaha kecil yang menampilkan informasi produk, galeri, dan kontak dengan tampilan responsif.', 0);

INSERT INTO `project_skill` (`project_id`, `skill_id`) VALUES
  (1, 2), (1, 5), (1, 6),
  (2, 3), (2, 7),
  (3, 1), (3, 2), (3, 3);

INSERT INTO `experiences` (`id`, `title`, `organization`, `type`, `start_date`, `end_date`, `is_current`, `description`, `created_at`, `updated_at`) VALUES
  (1, 'Mahasiswa Informatika', 'Perguruan Tinggi / Universitas', 'Pendidikan', '2024-01-01', NULL, 1, 'Mempelajari dasar pemrograman dan mengembangkan proyek perkuliahan berbasis web dan mobile.', NOW(), NOW()),
  (2, 'Student Web Developer', 'Proyek Praktikum & Pribadi', 'Magang', '2024-01-01', NULL, 1, 'Mengerjakan antarmuka website dan aplikasi sebagai bagian dari proyek pembelajaran.', NOW(), NOW());

INSERT INTO `certificates` (`id`, `title`, `issuer`, `issued_date`, `description`, `created_at`, `updated_at`) VALUES
  (1, 'Pelatihan Web Development', 'Lembaga penyelenggara pelatihan', '2024-01-01', 'Data contoh; ganti dengan sertifikat asli sebelum dipublikasikan.', NOW(), NOW()),
  (2, 'Workshop UI/UX Dasar (Contoh)', 'Penyelenggara contoh — ganti dengan data asli', '2024-06-01', 'Data latihan sementara, bukan bukti sertifikat asli.', NOW(), NOW());

INSERT INTO `migrations` (`migration`, `batch`) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2026_12_05_231300_create_personal_access_tokens_table', 1),
  ('2026_12_05_231304_create_projects_table', 1),
  ('2026_12_05_231305_create_contact_messages_table', 1),
  ('2026_12_05_231310_add_is_admin_to_users_table', 1),
  ('2026_12_13_080116_create_profiles_table', 1),
  ('2026_12_13_080117_create_skills_table', 1),
  ('2026_12_13_080119_create_experiences_table', 1),
  ('2026_12_13_080120_create_certificates_table', 1),
  ('2026_12_13_080121_create_messages_table', 1),
  ('2026_12_13_080130_create_project_skill_table', 1),
  ('2026_12_13_080131_add_slug_category_and_soft_deletes_to_projects_table', 1),
  ('2026_12_13_094910_add_deleted_at_to_projects_table', 1);

SET FOREIGN_KEY_CHECKS = 1;
