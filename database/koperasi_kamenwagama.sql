-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: koperasi_kamenwagama
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('barang','jasa') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Merchandise & Aksesoris','merchandise-aksesoris','barang','2026-09-24 18:48:48','2026-09-24 18:48:48'),(2,'Perlengkapan Lapangan','perlengkapan-lapangan','barang','2026-09-24 18:48:48','2026-09-24 18:48:48'),(3,'Pelatihan & Edukasi','pelatihan-edukasi','jasa','2026-09-24 18:48:48','2026-09-24 18:48:48'),(4,'Kreatif Visual','kreatif-visual','jasa','2026-09-24 18:48:48','2026-09-24 18:48:48'),(5,'Layanan Digital','layanan-digital','jasa','2026-09-24 18:48:48','2026-09-24 18:48:48');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_categories_table',1),(5,'2026_01_01_000002_create_products_table',1),(6,'2026_09_15_030101_add_price_to_products_table',1),(7,'2026_09_15_031441_create_orders_table',1),(8,'2026_09_15_031453_create_order_items_table',1),(9,'2026_09_23_042720_create_site_settings_table',1),(10,'2026_09_28_041100_add_detail_fields_to_products_table',1),(11,'2026_09_29_040955_add_user_id_to_orders_table',1),(12,'2026_10_02_000001_create_product_media_table',2),(13,'2026_10_02_000002_backfill_existing_product_media',3),(14,'2026_10_02_033843_add_stock_restored_to_orders_table',4),(15,'2026_10_02_040158_add_customer_note_to_orders_table',5),(16,'2026_10_02_041047_add_payment_method_to_orders_table',6),(17,'2026_10_06_035208_create_product_reviews_table',7),(18,'2026_10_06_062258_add_latest_purchased_at_to_products_table',8);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,'barang',23,'Kopel Rim Taktikal Menwa',85000,1,'2026-09-28 20:48:59','2026-09-28 20:48:59'),(2,2,'barang',21,'Kemeja PDL Alumni Menwa',275000,1,'2026-09-28 21:36:07','2026-09-28 21:36:07'),(3,3,'barang',23,'Kopel Rim Taktikal Menwa',85000,1,'2026-09-29 02:13:53','2026-09-29 02:13:53');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `customer_note` text DEFAULT NULL,
  `total_amount` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `stock_restored` tinyint(1) NOT NULL DEFAULT 0,
  `xendit_invoice_id` varchar(255) DEFAULT NULL,
  `xendit_invoice_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-20260929-OCFX','hani','085801121504','ismahanipml@gmail.com','jl.wates',NULL,85000,'pending',NULL,0,NULL,'http://127.0.0.1:8000/checkout/success/1','2026-09-28 20:48:59','2026-09-28 20:48:59',NULL),(2,'ORD-20260929-1KLF','intan','12344','gyt@gmail.com','wates',NULL,275000,'pending',NULL,0,NULL,'http://127.0.0.1:8000/checkout/success/2','2026-09-28 21:36:07','2026-09-28 21:36:07',NULL),(3,'ORD-20260929-B1QL','Franko','082126229999',NULL,'oleh',NULL,85000,'pending',NULL,0,NULL,'http://127.0.0.1:8000/checkout/success/3','2026-09-29 02:13:53','2026-09-29 02:13:53',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_media`
--

DROP TABLE IF EXISTS `product_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `type` enum('image','video') NOT NULL,
  `path` varchar(255) NOT NULL,
  `disk` varchar(255) NOT NULL DEFAULT 'public',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_media_product_id_foreign` (`product_id`),
  CONSTRAINT `product_media_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_media`
--

LOCK TABLES `product_media` WRITE;
/*!40000 ALTER TABLE `product_media` DISABLE KEYS */;
INSERT INTO `product_media` VALUES (11,41,'image','products/media/h6T7HNtUWtbs23QPuC9jZxJiSfqegBvFirB9mKWw.png','public',0,1,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(12,41,'image','products/media/VfDUXJJKAYIzW7Oi3ac6uunzMg8KhLn28eExtvSX.png','public',1,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(13,41,'image','products/media/8GCRuRXdpN11pcTUPcCEsGQP2e4BnepDm4qQPu2O.png','public',2,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(14,41,'image','products/media/LKoZZAuVcTtYlnvCTzrSWXADJRTBwnumfFJLfNtg.png','public',3,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(15,41,'image','products/media/QZPUjS0WBQziy6hcHAWoL6GuljJDWtFO4fO2ecnn.png','public',4,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(16,41,'image','products/media/G23wdUnrE4C3dAz5bGkkJ0fGgw41zel2DWkx74Go.png','public',5,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(17,41,'image','products/media/EZ46Y4WRuVACEkBX0U4KbBNoTnKGTNVKLfdcyRiy.png','public',6,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(18,41,'image','products/media/8NQAOh34MzVlNCnl9ra3rNF6DSYwQzh1XOBQ0qPA.png','public',7,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(19,41,'video','products/media/PT5ROYVadvJJlSHT5Imf364KPZQuDsqQnNY0By3k.mp4','public',8,0,'2026-10-05 18:27:19','2026-10-05 18:27:19'),(20,11,'image','products/media/6NqdzrSRNwhJ8Qv6THOKpPrA4ivKwQHdzKYXHhbd.jpg','public',0,1,'2026-10-05 20:09:22','2026-10-05 20:09:22'),(21,11,'image','products/media/IZ13xbNqJuScBs5GXOQ2OkyTfMrAE64pvgeKbFGO.jpg','public',1,0,'2026-10-05 20:09:57','2026-10-05 20:09:57'),(22,11,'image','products/media/Gz3bNKiX1VTusHMPdjHLyBJQ8TpvFVDfAv65mtle.jpg','public',2,0,'2026-10-05 20:10:39','2026-10-05 20:10:39'),(23,21,'image','products/media/VDgv3o52QtfoqEoIdFw2yeRb2Bo40j2uigna2FEJ.jpg','public',0,1,'2026-10-05 20:12:15','2026-10-05 20:12:15'),(24,22,'image','products/media/32R9yDigRgvtUiJY1ZOPGhsWoENkYJMgyD03ej2G.png','public',0,1,'2026-10-05 20:13:14','2026-10-05 20:13:14'),(25,23,'image','products/media/QNwV9yQcTbAUPAxwBRhpKwTg3Tn11nocPOZeeXAN.jpg','public',0,1,'2026-10-05 20:16:33','2026-10-05 20:16:33'),(26,24,'image','products/media/Z3HbWM3gs1X1PdmoHCHmd2Y1Js7T4foET0KmjP15.jpg','public',0,1,'2026-10-05 20:18:58','2026-10-05 20:18:58'),(27,27,'image','products/media/RzQyPtkJjyafTnmivFp379Km3yFE6xaLyVz7iAIh.png','public',0,1,'2026-10-05 20:20:30','2026-10-05 20:20:30'),(28,25,'image','products/media/ecEs6tLkueGNoquxoMwqVEH390xHVTvfUfxhwH9T.jpg','public',0,1,'2026-10-05 20:22:32','2026-10-05 20:22:32'),(29,26,'image','products/media/nMjFiDEXfkQnxsYQtuj0uZyPI7w8b8qO0Ola0PaC.png','public',0,1,'2026-10-05 20:23:22','2026-10-05 20:23:22'),(30,29,'image','products/media/A52ggIV0Jwbp8EayGePpdOKzWg7rsPF2wEpSYWHo.png','public',0,1,'2026-10-05 20:24:16','2026-10-05 20:24:16'),(31,8,'image','products/media/mPHjZ2AkmPSgRUy5NK0WJJLzKjAttDhuwc8mudw5.png','public',0,1,'2026-10-05 20:31:30','2026-10-05 20:31:30'),(32,9,'image','products/media/Cq389FR4VZcq2QTiRy8T20x4o45qFPVLHTWZqQN7.jpg','public',0,1,'2026-10-05 20:33:13','2026-10-05 20:33:13'),(33,10,'image','products/media/rGw2OYobGI91pQ5YdSXdfQglSA8IQwimdTI9Km7S.jpg','public',0,1,'2026-10-05 20:34:08','2026-10-05 20:34:08'),(34,28,'image','products/media/TdFYgTLCYsm0drjEoR9eYXDr0iBu0t3LCe635PXd.jpg','public',0,1,'2026-10-05 20:35:47','2026-10-05 20:35:47'),(35,30,'image','products/media/GHlpvB4JT7X0p3y94jc6PiW3UenxZKYyIwbCR9K8.jpg','public',0,1,'2026-10-05 20:37:47','2026-10-05 20:37:47'),(36,2,'image','products/media/PW791eRmM0KAPszoyIPThEzUXh4ig4a9Tca1YKBN.jpg','public',0,1,'2026-10-05 20:39:08','2026-10-05 20:39:08'),(37,3,'image','products/media/pXuMx4sLVTW8fWAaYSBZg3yabZXO2PXRCv8yNGdf.jpg','public',0,1,'2026-10-05 20:40:20','2026-10-05 20:40:20'),(38,4,'image','products/media/x7xXnYrnC3DgYY3sJWWbJztHjt0NO4RsWMttzaKc.jpg','public',0,1,'2026-10-05 20:41:27','2026-10-05 20:41:27'),(39,5,'image','products/media/278UpZKkcs4wmxKFwjq9BCy723SjI7IJ2VJY4UwX.jpg','public',0,1,'2026-10-05 20:42:26','2026-10-05 20:42:26'),(40,7,'image','products/media/QMFlWqUqBCrNOTFoajrqXdQaaJtmUJlYRrXtlRTR.jpg','public',0,1,'2026-10-05 20:43:41','2026-10-05 20:43:41'),(41,1,'image','products/media/K1Tn6lX1NTJImfJ0hMvwkoBXniIqGcRlTG9R0hhx.jpg','public',0,1,'2026-10-05 20:44:37','2026-10-05 20:44:37'),(42,6,'image','products/media/QiwLnO8HXy2hP2FzqyvUtWA2oY3To1JQNJBzd78k.jpg','public',0,1,'2026-10-05 20:45:27','2026-10-05 20:45:27'),(43,12,'image','products/media/9CL6kNmkZV8m4OVxqRTj54qfotd3s4gkHfJnYhLX.jpg','public',0,1,'2026-10-05 21:16:49','2026-10-05 21:16:49'),(44,14,'image','products/media/FDW4auPoQR6c0HG8yQ2YNSwwm8diCDByBrY4begB.jpg','public',0,1,'2026-10-05 21:18:17','2026-10-05 21:18:17'),(45,13,'image','products/media/EMiLcrSUq57vgkvv0HNa4DnrVWyBzubGaSTqLBLV.jpg','public',0,1,'2026-10-05 21:19:16','2026-10-05 21:19:16'),(46,15,'image','products/media/xvEgN06Lvzd1KFn9ngqnL9WtqAtxKWWhSPDKhLcc.jpg','public',0,1,'2026-10-05 21:20:56','2026-10-05 21:20:56'),(47,16,'image','products/media/710EP0LXOzGhd0mKIfhFtFOzTtoEI7YdXX8cHkNB.jpg','public',0,1,'2026-10-05 21:21:31','2026-10-05 21:21:31'),(48,18,'image','products/media/H8kMnIzpAoel6VPd9IWXz1PMStVmLUsmkfEZuETX.webp','public',0,1,'2026-10-05 21:23:58','2026-10-05 21:23:58'),(49,19,'image','products/media/NxDBu19tEsW6VJ953xgkoPexOCBqlsKumxGviFdO.webp','public',0,1,'2026-10-05 21:25:22','2026-10-05 21:25:22'),(50,20,'image','products/media/0KtcVQkiV9d2IRJhNDKISPkWLPnQpuybzV9JIukp.webp','public',0,1,'2026-10-05 21:26:52','2026-10-05 21:26:52'),(51,17,'image','products/media/Xu1nHgOu42ZHAuoBx6qpRk5QW0HBwI8m9NNRZiDZ.jpg','public',0,1,'2026-10-05 21:27:36','2026-10-05 21:27:36');
/*!40000 ALTER TABLE `product_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
INSERT INTO `product_reviews` VALUES (1,1,'Budi Santoso',NULL,5,'Kualitas kaos loreng sangat bagus, bahan tebal dan jahitan rapi!','2026-10-05 21:01:32','2026-10-05 21:01:32');
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `type` enum('barang','jasa') NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `price_label` varchar(255) NOT NULL,
  `price` bigint(20) unsigned NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `specification` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `is_trending` tinyint(1) NOT NULL DEFAULT 0,
  `latest_purchased_at` timestamp NULL DEFAULT NULL,
  `trending_note` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `duration_label` varchar(255) DEFAULT NULL,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `orders_count` int(10) unsigned NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `review_count` int(11) NOT NULL DEFAULT 0,
  `sold_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'barang','Kaos Loreng Alumni Menwa','kaos-loreng-alumni-menwa-1','Rp150.000',150000,15,NULL,NULL,'products/media/K1Tn6lX1NTJImfJ0hMvwkoBXniIqGcRlTG9R0hhx.jpg',NULL,'Terlaris',1,NULL,'Baru dibeli 4 menit lalu',NULL,NULL,995,210,5.00,1,0,'2026-09-24 18:48:48','2026-10-06 09:10:51'),(2,1,'barang','Baret Menwa Original','baret-menwa-original-2','Rp220.000',220000,30,NULL,NULL,'products/media/PW791eRmM0KAPszoyIPThEzUXh4ig4a9Tca1YKBN.jpg',NULL,'Terlaris',1,NULL,'Baru dibeli 22 menit lalu',NULL,NULL,866,175,0.00,0,0,'2026-09-24 18:48:49','2026-10-06 06:49:36'),(3,1,'barang','Gantungan Kunci Lambang Menwa','gantungan-kunci-lambang-menwa-3','Rp25.000',25000,55,NULL,NULL,'products/media/pXuMx4sLVTW8fWAaYSBZg3yabZXO2PXRCv8yNGdf.jpg',NULL,NULL,0,NULL,NULL,NULL,NULL,340,88,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:40:31'),(4,1,'barang','Tumbler Stainless KAM UGM','tumbler-stainless-kam-ugm-4','Rp95.000',95000,75,NULL,NULL,'products/media/x7xXnYrnC3DgYY3sJWWbJztHjt0NO4RsWMttzaKc.jpg',NULL,'Baru',1,NULL,'Baru dibeli 1 jam lalu',NULL,NULL,617,132,0.00,0,0,'2026-09-24 18:48:49','2026-10-06 07:50:29'),(5,2,'barang','Jaket Lapangan Alumni','jaket-lapangan-alumni-5','Rp385.000',385000,10,NULL,NULL,'products/media/278UpZKkcs4wmxKFwjq9BCy723SjI7IJ2VJY4UwX.jpg',NULL,NULL,0,NULL,NULL,NULL,NULL,451,64,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:42:37'),(6,1,'barang','Emblem Bordir Menwa UGM','emblem-bordir-menwa-ugm-6','Rp35.000',35000,13,NULL,NULL,'products/media/QiwLnO8HXy2hP2FzqyvUtWA2oY3To1JQNJBzd78k.jpg',NULL,'tranding',0,NULL,'Baru dibeli 35 menit lalu',NULL,NULL,278,51,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:47:45'),(7,1,'barang','Buku Sejarah Menwa Yudha Kartika','buku-sejarah-menwa-yudha-kartika-7','Rp120.000',120000,30,NULL,NULL,'products/media/QMFlWqUqBCrNOTFoajrqXdQaaJtmUJlYRrXtlRTR.jpg',NULL,'Baru',0,NULL,NULL,NULL,NULL,190,30,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:43:51'),(8,2,'barang','Topi Rimba Alumni','topi-rimba-alumni-8','Rp85.000',85000,6,NULL,NULL,'products/media/mPHjZ2AkmPSgRUy5NK0WJJLzKjAttDhuwc8mudw5.png',NULL,NULL,0,NULL,NULL,NULL,NULL,300,47,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:32:14'),(9,1,'barang','Pin Logam Lencana Menwa','pin-logam-lencana-menwa-9','Rp20.000',20000,50,NULL,NULL,'products/media/Cq389FR4VZcq2QTiRy8T20x4o45qFPVLHTWZqQN7.jpg',NULL,NULL,0,NULL,NULL,NULL,NULL,210,39,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:33:26'),(10,2,'barang','Syal Loreng KAM UGM','syal-loreng-kam-ugm-10','Rp65.000',65000,0,NULL,NULL,'products/media/rGw2OYobGI91pQ5YdSXdfQglSA8IQwimdTI9Km7S.jpg',NULL,'Terlaris',0,NULL,NULL,NULL,NULL,505,96,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 20:34:08'),(11,3,'jasa','Pelatihan Dasar Drone','pelatihan-dasar-drone-11','Rp1.500.000 / sesi',1500000,0,'Kuasai teknologi udara masa kini lewat program pelatihan drone kami yang terstruktur. Dipandu instruktur bersertifikat BNSP, peserta akan mempelajari regulasi penerbangan, teknik manuver, hingga fotografi dan pemetaan udara menggunakan DJI terbaru. Cocok untuk pemula maupun profesional yang ingin meningkatkan kompetensi di era industri 4.0.',NULL,'products/media/6NqdzrSRNwhJ8Qv6THOKpPrA4ivKwQHdzKYXHhbd.jpg',NULL,NULL,1,NULL,'Paling sering dilihat','🚁','3 hari',1245,87,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:28:40'),(12,4,'jasa','Sewa & Operator Video Booth','sewa-operator-video-booth-12','Rp1.200.000 / acara',1200000,0,'Video booth interaktif dengan operator berpengalaman, cocok untuk acara kampus, wisuda, hingga gathering alumni. Termasuk template cetak instan dan cadangan properti foto.',NULL,'products/media/9CL6kNmkZV8m4OVxqRTj54qfotd3s4gkHfJnYhLX.jpg',NULL,NULL,0,NULL,NULL,'🎥','1 hari',640,52,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:51'),(13,5,'jasa','Manajemen Media Sosial','manajemen-media-sosial-13','Rp1.500.000 / bulan',1500000,0,'Pengelolaan konten dan jadwal posting akun media sosial instansi atau usaha kamu, lengkap dengan laporan performa bulanan.',NULL,'products/media/EMiLcrSUq57vgkvv0HNa4DnrVWyBzubGaSTqLBLV.jpg',NULL,NULL,0,NULL,NULL,'📱','1 bulan',512,34,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:51'),(14,5,'jasa','Pembuatan Website Instansi/UMKM','pembuatan-website-instansiumkm-14','Rp2.000.000 / proyek',2000000,0,'Website profesional dan responsif, dari company profile sampai toko online, siap pakai dalam waktu singkat.',NULL,'products/media/FDW4auPoQR6c0HG8yQ2YNSwwm8diCDByBrY4begB.jpg',NULL,NULL,0,NULL,NULL,'💻','2 minggu',720,41,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:51'),(15,4,'jasa','Jasa Foto & Video Acara','jasa-foto-video-acara-15','Rp800.000 / acara',800000,0,'Dokumentasi foto dan video profesional untuk acara resmi maupun santai, hasil siap tayang di hari yang sama.',NULL,'products/media/xvEgN06Lvzd1KFn9ngqnL9WtqAtxKWWhSPDKhLcc.jpg',NULL,NULL,1,NULL,'Paling sering dilihat','📸','1 hari',905,63,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:51'),(16,3,'jasa','Pelatihan Fotografi Lapangan','pelatihan-fotografi-lapangan-16','Rp350.000 / sesi',350000,0,'Kelas praktik fotografi outdoor dengan teknik ala jurnalistik lapangan, dibimbing langsung oleh alumni fotografer profesional.',NULL,'products/media/710EP0LXOzGhd0mKIfhFtFOzTtoEI7YdXX8cHkNB.jpg',NULL,NULL,0,NULL,NULL,'📷','1 hari',381,29,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:51'),(17,3,'jasa','Pelatihan Kepemimpinan & PBB','pelatihan-kepemimpinan-pbb-17','Rp600.000 / sesi',600000,0,'Program pelatihan disiplin, baris-berbaris, dan kepemimpinan ala korps untuk organisasi maupun institusi pendidikan.',NULL,'products/media/Xu1nHgOu42ZHAuoBx6qpRk5QW0HBwI8m9NNRZiDZ.jpg',NULL,NULL,0,NULL,NULL,'🎖️','2 hari',296,22,0.00,0,0,'2026-09-24 18:48:49','2026-10-06 08:37:09'),(18,5,'jasa','Jasa Drone Mapping & Pemetaan','jasa-drone-mapping-pemetaan-18','Rp1.800.000 / proyek',1800000,0,'Pemetaan udara presisi tinggi untuk kebutuhan survei lahan dan konstruksi, hasil dalam format siap analisis.',NULL,'products/media/H8kMnIzpAoel6VPd9IWXz1PMStVmLUsmkfEZuETX.webp',NULL,NULL,0,NULL,NULL,'🗺️','3 hari',410,18,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:23:58'),(19,4,'jasa','Desain Grafis & Konten Visual','desain-grafis-konten-visual-19','Rp250.000 / paket',250000,0,'Desain feed, poster, dan materi visual lain yang konsisten dan menarik untuk kebutuhan promosi kamu.',NULL,'products/media/NxDBu19tEsW6VJ953xgkoPexOCBqlsKumxGviFdO.webp',NULL,NULL,0,NULL,NULL,'🎨','3 hari',356,47,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:25:22'),(20,4,'jasa','Dokumentasi Video Company Profile','dokumentasi-video-company-profile-20','Rp3.000.000 / proyek',3000000,0,'Video profil perusahaan sinematik dari konsep hingga hasil akhir, lengkap dengan naskah dan scoring musik.',NULL,'products/media/0KtcVQkiV9d2IRJhNDKISPkWLPnQpuybzV9JIukp.webp',NULL,NULL,0,NULL,NULL,'🎬','1 minggu',261,15,0.00,0,0,'2026-09-24 18:48:49','2026-10-05 21:26:52'),(21,2,'barang','Kemeja PDL Alumni Menwa','kemeja-pdl-alumni-menwa-21','Rp275.000',275000,3,'Kemeja PDL resmi Alumni Menwa dengan bahan drill berkualitas tinggi, nyaman dipakai untuk kegiatan lapangan maupun kasual.','bahannya menyerap keringat, tidak panas','products/media/VDgv3o52QtfoqEoIdFw2yeRb2Bo40j2uigna2FEJ.jpg',NULL,'Baru',1,NULL,'Baru dibeli 10 menit lalu',NULL,NULL,340,45,0.00,0,0,'2026-09-27 19:37:30','2026-10-06 07:50:40'),(22,2,'barang','Rompi Taktikal KAM UGM','rompi-taktikal-kam-ugm-22','Rp210.000',210000,5,'Rompi taktikal multifungsi dengan banyak saku dan velcro patch, cocok untuk kegiatan operasional dan lapangan alumni.',NULL,'products/media/32R9yDigRgvtUiJY1ZOPGhsWoENkYJMgyD03ej2G.png',NULL,NULL,1,NULL,NULL,NULL,NULL,282,38,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 21:33:32'),(23,2,'barang','Kopel Rim Taktikal Menwa','kopel-rim-taktikal-menwa-23','Rp85.000',85000,2,'Sabuk / kopel rim standar dinas lapangan dengan kepala gesper kokoh dan tahan lama.',NULL,'products/media/QNwV9yQcTbAUPAxwBRhpKwTg3Tn11nocPOZeeXAN.jpg',NULL,NULL,0,NULL,NULL,NULL,NULL,191,25,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:16:33'),(24,2,'barang','Sepatu Boots PDL Standar Militer','sepatu-boots-pdl-standar-militer-24','Rp450.000',450000,10,'Sepatu boots PDL berbahan kulit asli dengan sol karet anti-selip, kuat dan nyaman untuk medan berat.',NULL,'products/media/Z3HbWM3gs1X1PdmoHCHmd2Y1Js7T4foET0KmjP15.jpg',NULL,'Terlaris',1,NULL,'Baru dibeli 35 menit lalu',NULL,NULL,745,120,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:19:11'),(25,2,'barang','Tas Ransel Taktikal 3P Menwa UGM','tas-ransel-taktikal-3p-menwa-ugm-25','Rp320.000',320000,8,'Tas ransel taktikal 3P (3 days assault pack) kapasitas 35L dengan sistem MOLLE dan jahitan ganda.',NULL,'products/media/ecEs6tLkueGNoquxoMwqVEH390xHVTvfUfxhwH9T.jpg',NULL,'Baru',0,NULL,NULL,NULL,NULL,413,58,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:22:46'),(26,1,'barang','Polo Shirt Bordir KAMENWAGAMA','polo-shirt-bordir-kamenwagama-26','Rp135.000',135000,10,'Kaos polo katun lacoste premium dengan bordir logo KAMENWAGAMA di dada kiri, elegan dan formal.',NULL,'products/media/nMjFiDEXfkQnxsYQtuj0uZyPI7w8b8qO0Ola0PaC.png',NULL,'Terlaris',1,NULL,'Baru dibeli 15 menit lalu',NULL,NULL,621,95,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:48:46'),(27,1,'barang','Plakat Kristal Kenang-Kenangan Menwa','plakat-kristal-kenang-kenangan-menwa-27','Rp175.000',175000,7,'Plakat kristal eksklusif berukir grafir laser 3D lambang Menwa UGM, ideal untuk cenderamata dan kenang-kenangan.',NULL,'products/media/RzQyPtkJjyafTnmivFp379Km3yFE6xaLyVz7iAIh.png',NULL,NULL,0,NULL,NULL,NULL,NULL,151,22,0.00,0,0,'2026-09-27 19:37:30','2026-10-06 06:56:05'),(28,1,'barang','Stiker Logam & Emblem Mobil Alumni','stiker-logam-emblem-mobil-alumni-28','Rp40.000',40000,50,'Emblem logam tahan karat 3D untuk bodi mobil atau motor dengan perekat 3M kuat.',NULL,'products/media/TdFYgTLCYsm0drjEoR9eYXDr0iBu0t3LCe635PXd.jpg',NULL,NULL,0,NULL,NULL,NULL,NULL,230,40,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:35:59'),(29,1,'barang','Patch Karet (Rubber Patch) KAM UGM','patch-karet-rubber-patch-kam-ugm-29','Rp30.000',30000,3,'Patch karet velcro timbul logo Koperasi Alumni Menwa UGM untuk jaket, tas, atau rompi.',NULL,'products/media/A52ggIV0Jwbp8EayGePpdOKzWg7rsPF2wEpSYWHo.png',NULL,NULL,0,NULL,NULL,NULL,NULL,180,35,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:24:31'),(30,1,'barang','Mug Keramik Eksklusif KAMENWAGAMA','mug-keramik-eksklusif-kamenwagama-30','Rp55.000',55000,25,'Mug keramik premium warna hijau forest dengan cetakan logo emas KAMENWAGAMA, tahan panas dan microwave.',NULL,'products/media/GHlpvB4JT7X0p3y94jc6PiW3UenxZKYyIwbCR9K8.jpg',NULL,'Baru',0,NULL,NULL,NULL,NULL,310,48,0.00,0,0,'2026-09-27 19:37:30','2026-10-05 20:37:59'),(41,1,'barang','rompi',NULL,'Rp85.000',85000,3,'bagus','rekomendasi','products/media/h6T7HNtUWtbs23QPuC9jZxJiSfqegBvFirB9mKWw.png',NULL,'baru',1,NULL,'Banyak yang beli nih.',NULL,NULL,8,0,0.00,0,0,'2026-10-05 18:27:18','2026-10-06 07:50:45');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('14oIZvyHmVGdAZ454Oz8BkdWWlZPxpnbXMIjUe7N',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9444','eyJfdG9rZW4iOiJ3dENrV2VJVUJ5dDNFdGpnQnAxNDJqWXh1R3cxalV4SHR3ZENXSlhRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC8/c2VhcmNoPWJhcmV0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1791270796),('G3QuCp1bgrrO838ENlTOp2VQvrWKy4aDUmsGq7O2',NULL,'127.0.0.1','Go-http-client/1.1','eyJfdG9rZW4iOiJWMlRHQnRYdGZlMmxUbDNIUVBtRGp1QnZGZ0dpYmlpbVFWaTJPcGRSIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1791269108),('gcz2cAFtsBrjoudTlZX3jdchlRv4sDln83cQy3hJ',NULL,'127.0.0.1','','eyJfdG9rZW4iOiJ4eHJDalVheGUwWlVBbm1xVGlUVG9hSHRhQXFkNzBmTUR2bEVDNjNyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1791271758),('hxfUfLOczo2C9pobjI2dpmpm8QLqR4cLQmDNWSI1',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJCM1lGR0EwRjg2WDhmYm0yUDVnV0VmQ0lPZmRocFduOTJ2SllwNFVJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdCIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1791277831),('JPoyJBMShebn2uukARTrOyEqdaBi3sVVY1zVDPZv',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJqOTF0WVMzYkhTQ2NKS0FISXBSTzRDaVJEeXJKak5peEJrNHF5SlFVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wcm9kdWsiLCJyb3V0ZSI6InByb2R1ay5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImlzX2FkbWluIjp0cnVlLCJjYXJ0Ijp7IjEiOjF9fQ==',1791278374),('mIwXRgWu3TqW2RhlaNiJXSMF5eby5g3TJeImpOFa',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJXMFBlU2EzUlRjTkRIWVBlcVZkR0JCTEo1UDVrVG1pNExkd2wwRVdDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9qYXNhIiwicm91dGUiOiJqYXNhLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiaXNfYWRtaW4iOnRydWV9',1791338827),('OvFH6B8zu8HdFVT4HwGmJIBWsWftj7FNfW8luYqE',NULL,'127.0.0.1','Go-http-client/1.1','eyJfdG9rZW4iOiJ4NVhPV3Bvd3BBTUh2U2Nmc2VYdmNKMjR3Z3M3ZDNtWHNLRkl6aVZMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1791269110),('qd1pCTE9W3iILLd6RzydSjF0PqQV4xL7f1aNb3Ka',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9444','eyJfdG9rZW4iOiIxZDZqb1NkeGExZlhPejlCQjZFZTBTcm9iV2Rpc2FpTklqcE02a252IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1791270931),('VjbqlpR3SpoFx6oQ93pTS8V2hbyiBBy7T8Kxbr3T',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ6bVdja2pVVDdIMll3b3B6YlpVUE10SFoxYUpzUk1iZkFlbU5SRlpLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZGFzaGJvYXJkIiwicm91dGUiOiJhZG1pbi5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJpc19hZG1pbiI6dHJ1ZX0=',1791360240),('XF3ZCHD3Lo143jGYK0j0sYVnZmsRnoWoPUM8DjNV',NULL,'127.0.0.1','','eyJfdG9rZW4iOiJCTmZBZ3VhempHVUFhRjFtRmVxcHJDbWV1MGc3NlJ5WURuOXlNUnphIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC8/c2VhcmNoPWJhcmV0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1791270783),('ZrErpTWbwFEojFPyOoDthJrDPSqoOnyG8uIvnL5x',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJjdlRXNTJyaVRFU3ZoSDNiSDcxdWs0RTY2YWNzUU5FR2RqQlNNbkhwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdCIsInJvdXRlIjoiaG9tZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1791277851);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (2,'about_title','Kenali Koperasi KAMENWAGAMA','general','2026-09-24 21:38:33','2026-09-24 21:38:33'),(3,'about_paragraph_1','Koperasi KAMENWAGAMA merupakan wadah yang menyediakan berbagai produk dan layanan untuk mendukung kebutuhan anggota serta keluarga besar Alumni Menwa UGM.','general','2026-09-24 21:38:33','2026-09-24 21:38:33'),(4,'about_paragraph_2','Melalui platform ini, anggota dapat menemukan dan memperoleh berbagai kebutuhan, mulai dari barang, perlengkapan, hingga layanan yang tersedia secara lebih mudah dan praktis.','general','2026-09-24 21:38:33','2026-09-24 21:38:33'),(5,'about_paragraph_3','Kami menghadirkan pengalaman berbelanja dan menemukan layanan dalam satu platform dengan tampilan yang sederhana, nyaman, dan mudah digunakan.','general','2026-09-24 21:38:33','2026-09-24 21:38:33'),(6,'whatsapp_number','6285600604388','general','2026-09-29 00:11:24','2026-09-30 18:53:01'),(7,'hero_eyebrow','','general','2026-09-30 18:53:01','2026-10-01 20:28:48'),(8,'hero_title',NULL,'general','2026-09-30 18:53:01','2026-09-30 18:53:01'),(9,'hero_paragraph',NULL,'general','2026-09-30 18:53:01','2026-09-30 18:53:01'),(10,'footer_description',NULL,'general','2026-09-30 18:53:01','2026-09-30 18:53:01'),(11,'footer_email',NULL,'general','2026-09-30 18:53:01','2026-09-30 18:53:01'),(12,'footer_phone','6285600604388','general','2026-09-30 18:53:01','2026-09-30 18:56:27'),(13,'bank_mandiri_account','137-00-9876543-2','footer','2026-10-01 21:16:58','2026-10-01 21:16:59'),(14,'bank_mandiri_holder','a.n Koperasi KAMENWAGAMA','footer','2026-10-01 21:16:58','2026-10-01 21:16:59'),(15,'cod_location','','footer','2026-10-01 21:24:00','2026-10-01 21:24:27'),(16,'shipping_name','Reguler (Standar Koperasi)','footer','2026-10-01 21:36:35','2026-10-01 21:36:35'),(17,'shipping_cost','Rp0 (Gratis)','footer','2026-10-01 21:36:35','2026-10-01 21:36:35');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-07 15:12:59
