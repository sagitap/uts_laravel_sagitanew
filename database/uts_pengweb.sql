-- SQL dump for uts_pengweb database (tables: categories, publishers, books)

CREATE DATABASE IF NOT EXISTS `uts_pengweb` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `uts_pengweb`;

DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `publishers`;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `publishers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `publishers_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `books` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `publisher_id` bigint unsigned NOT NULL,
  `year` int DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`),
  KEY `books_category_id_foreign` (`category_id`),
  KEY `books_publisher_id_foreign` (`publisher_id`),
  CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `books_publisher_id_foreign` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample categories
INSERT INTO `categories` (`id`,`name`,`created_at`,`updated_at`) VALUES
(1,'Novel',NOW(),NOW()),
(2,'Teknologi',NOW(),NOW()),
(3,'Komik',NOW(),NOW()),
(4,'Ilmiah',NOW(),NOW()),
(5,'Sejarah',NOW(),NOW());

-- Insert sample publishers
INSERT INTO `publishers` (`id`,`name`,`address`,`created_at`,`updated_at`) VALUES
(1,'Penerbit Merah Putih','Jl. Merdeka 1',NOW(),NOW()),
(2,'PT. IlmuSatu','Jl. Ilmu 2',NOW(),NOW()),
(3,'KomikCorner','Jl. Mizan 3',NOW(),NOW()),
(4,'Akademika','Jl. Kampus 4',NOW(),NOW()),
(5,'Historia Press','Jl. Sejarah 5',NOW(),NOW());

-- Insert sample books (12)
INSERT INTO `books` (`id`,`title`,`isbn`,`category_id`,`publisher_id`,`year`,`stock`,`created_at`,`updated_at`) VALUES
(1,'Belajar Laravel Untuk Pemula','978-1-11111-000-1',2,1,2022,10,NOW(),NOW()),
(2,'Pemrograman PHP Modern','978-1-11111-000-2',2,2,2021,8,NOW(),NOW()),
(3,'Sejarah Dunia Singkat','978-1-11111-000-3',5,5,2019,5,NOW(),NOW()),
(4,'Komik Aksi: Petualangan','978-1-11111-000-4',3,3,2020,15,NOW(),NOW()),
(5,'Riset Ilmu Komputer','978-1-11111-000-5',4,4,2023,7,NOW(),NOW()),
(6,'Novel Cinta Remaja','978-1-11111-000-6',1,1,2018,12,NOW(),NOW()),
(7,'Algoritma dan Struktur Data','978-1-11111-000-7',2,4,2020,9,NOW(),NOW()),
(8,'Komik Humor','978-1-11111-000-8',3,3,2021,20,NOW(),NOW()),
(9,'Sejarah Indonesia','978-1-11111-000-9',5,5,2017,6,NOW(),NOW()),
(10,'Pengantar Jaringan Komputer','978-1-11111-000-10',2,2,2016,4,NOW(),NOW()),
(11,'Novel Misteri','978-1-11111-000-11',1,1,2024,11,NOW(),NOW()),
(12,'Metode Penelitian','978-1-11111-000-12',4,4,2015,3,NOW(),NOW());

