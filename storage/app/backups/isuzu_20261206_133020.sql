-- MySQL dump 10.13  Distrib 9.5.0, for macos15.7 (arm64)
--
-- Host: 127.0.0.1    Database: isuzu
-- ------------------------------------------------------
-- Server version	9.5.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ 'e5a4659c-d493-11f0-a4bb-2e15df2000a1:1-83289';

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('isuzu-cache-app_supported_locales','a:2:{i:0;s:2:\"en\";i:1;s:2:\"id\";}',1794881518),('isuzu-cache-default_locale_base_setup','s:2:\"id\";',1794881521);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
-- Table structure for table `failed_jobs`
--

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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `m_base_setup`
--

DROP TABLE IF EXISTS `m_base_setup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_base_setup` (
  `id` varchar(200) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `meta_description` text,
  `meta_keyword` text,
  `long_description` text,
  `using_dual_lang` tinyint DEFAULT NULL,
  `default_lang` varchar(3) DEFAULT NULL,
  `primary_image_src` text COMMENT 'main image icon horizontal with color',
  `secondary_image_src` text COMMENT 'secondary image horizontal black and white',
  `alternative1_image_src` text,
  `alternative2_image_src` text,
  `alternative_image_src` text COMMENT 'alternative vertical with color',
  `x_icon_src` text COMMENT 'x icon for heading',
  `author` text,
  `address` json DEFAULT NULL,
  `contact` json DEFAULT NULL,
  `dashboard_theme_config` json DEFAULT NULL,
  `asset_version` varchar(10) DEFAULT NULL,
  `additional_scripts` longtext COMMENT 'can be js or css',
  `is_active` tinyint NOT NULL DEFAULT '1' COMMENT '1:Active, 0:Inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(150) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_base_setup_title_index` (`title`),
  KEY `m_base_setup_is_active_index` (`is_active`),
  KEY `m_base_setup_created_at_index` (`created_at`),
  KEY `m_base_setup_created_by_index` (`created_by`),
  KEY `m_base_setup_updated_at_index` (`updated_at`),
  KEY `m_base_setup_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_base_setup`
--

LOCK TABLES `m_base_setup` WRITE;
/*!40000 ALTER TABLE `m_base_setup` DISABLE KEYS */;
INSERT INTO `m_base_setup` VALUES ('d3ac3734-7c66-4b36-8c8d-5f638d1c2523','Accusamus minus ab a','Necessitatibus aut s','Iure amet pariatur','Explicabo Ut rerum',1,'id','assets/images/global/b5e25d37-3e68-4ff4-be11-4c38efa27670.png','assets/images/global/82a05cb6-5009-446a-a8fd-9c0e2956e933.png','Et autem excepteur f','Esse elit et exerci','Dicta temporibus aut','assets/images/global/f8d6d6ad-a2c1-4134-b58d-ebbc6c5c0951.jpg','Incididunt officiis','{\"address\": \"Laboriosam sed ex n\", \"gps_lat\": \"-37.00\", \"gps_lng\": \"1060000\"}','{\"pic\": \"yrdd\", \"email\": \"lutuj@mailinator.com\", \"phone\": \"+1 (207) 153-1888\", \"whatsapp\": \"ss\"}','\"Unde tenetur consect\"','1.2.1','<script>\r\ntess tess \r\n\r\n</script>',1,'2026-11-10 17:30:46','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-16 18:19:06','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `m_base_setup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_client`
--

DROP TABLE IF EXISTS `m_client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_client` (
  `id` varchar(36) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text,
  `image_large` text,
  `image_small` text,
  `link` text,
  `link_text` text,
  `sort_number` int DEFAULT '0',
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(36) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_client_is_published_index` (`is_published`),
  KEY `m_client_published_at_index` (`published_at`),
  KEY `m_client_published_by_index` (`published_by`),
  KEY `m_client_is_active_index` (`is_active`),
  KEY `m_client_created_at_index` (`created_at`),
  KEY `m_client_created_by_index` (`created_by`),
  KEY `m_client_updated_at_index` (`updated_at`),
  KEY `m_client_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_client`
--

LOCK TABLES `m_client` WRITE;
/*!40000 ALTER TABLE `m_client` DISABLE KEYS */;
INSERT INTO `m_client` VALUES ('0aa1f821-54a0-4b44-ae4e-942eb2de97c1','klien 2','tess','assets/images/client/tmp_7c37fb67-833d-48e7-843c-9b0848b656e9.png','assets/images/client/tmp_578205a4-2b69-4ac2-b5a1-c0824ae6a13c.png','tess','aa',2,1,'2026-12-06 03:36:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 20:37:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:37:05',NULL),('926d242f-022f-4763-8a39-c2d7f26d9c75','klien 1','klien 1','assets/images/client/tmp_440eb86e-e841-4015-827e-1bdf31c3bfeb.png','assets/images/client/tmp_acfb70fa-f996-4a68-96fc-26f3803abe21.png','https://dealls.com/pengembangan-karir/tabel-kur-bri','kirim 2',1,1,'2026-12-06 03:31:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 20:32:14','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:36:40','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `m_client` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_general_data`
--

DROP TABLE IF EXISTS `m_general_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_general_data` (
  `id` varchar(36) NOT NULL,
  `group_` varchar(255) NOT NULL,
  `code` varchar(25) NOT NULL,
  `sort_number` int NOT NULL DEFAULT '0',
  `list_data` text,
  `description` text,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_by` varchar(36) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_general_data_group__index` (`group_`),
  KEY `m_general_data_code_index` (`code`),
  KEY `m_general_data_sort_number_index` (`sort_number`),
  KEY `m_general_data_is_active_index` (`is_active`),
  KEY `m_general_data_created_by_index` (`created_by`),
  KEY `m_general_data_created_at_index` (`created_at`),
  KEY `m_general_data_updated_by_index` (`updated_by`),
  KEY `m_general_data_updated_at_index` (`updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_general_data`
--

LOCK TABLES `m_general_data` WRITE;
/*!40000 ALTER TABLE `m_general_data` DISABLE KEYS */;
INSERT INTO `m_general_data` VALUES ('01a19ed8-c62f-7302-be1d-3e20852c2fc6','product_type','product_type_1',1,'Kendaraan Komersial (CV - Commercial Vehicle)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c633-71e2-8cad-562bd3982c1c','product_type','product_type_2',2,'Kendaraan Penumpang / Light Commercial Vehicle (LCV)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c637-71ec-b19e-15b9a19a1666','product_category','product_category_1',1,'Kendaraan Penumpang / SUV & Double Cabin (MU-X, D-Max)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c638-725e-8bcb-3f21e3981e4b','product_category','product_category_2',2,'Truk Ringan / Light Truck (Elf / N-Series)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c63a-72b7-81a1-83a3987edc60','product_category','product_category_3',3,'Truk Sedang / Medium Truck (Giga / F-Series)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c63b-736f-8551-78d7a883a6ec','product_category','product_category_4',4,'Truk Berat / Tractor Head (Giga Tractor Head / C&E Series)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c63d-730a-8b9e-f3ca3d72cb48','product_category','product_category_5',5,'Bus / Microbus (Elf Bus, Traga Bus)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c63e-735d-a0eb-2234d815e0aa','product_category','product_category_6',6,'Pick-up / Logistik Ringan (Traga)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c640-70ca-92ef-3d80fa10425e','product_application','product_application_1',1,'Box (Besi/Aluminium)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c641-72e5-99cd-8ad4bdbc0366','product_application','product_application_2',2,'Bak (Besi/Kayu/Drop Side)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c642-7320-8e1f-0d362f5a1438','product_application','product_application_3',3,'Dump Truck',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c642-7320-8e1f-0d3630098639','product_application','product_application_4',4,'Tangki',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c643-71b6-a06b-b3487129edaa','product_application','product_application_5',5,'Wingbox',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c644-70bb-9302-f2780936e572','product_application','product_application_6',6,'Flat Deck / Logging',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c644-70bb-9302-f278098ee42b','product_application','product_application_7',7,'Microbus / Ambulance, Crane / Towing, Garbage / Compactor',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c646-70d1-aa8d-fecb2a28d33f','wheel_configuration','wheel_configuration_1',1,'4 Roda (4x2 / Engkel)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c647-71e5-afcf-e4dfefb459fb','wheel_configuration','wheel_configuration_2',2,'6 Roda (4x2)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c648-7145-a646-caf9a8ff9031','wheel_configuration','wheel_configuration_3',3,'6x2 (Tronton banci)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c649-7030-8779-8f467b1fdc1f','wheel_configuration','wheel_configuration_4',4,'6x4 (Tronton Heavy Duty / Off-road)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c64a-7144-8edc-3633037019d3','wheel_configuration','wheel_configuration_5',5,'4x4 (Rigid / Double Cabin)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c64c-7377-8332-80df66523b83','load_capacity','load_capacity_1',1,'5 – 10 Ton',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c64c-7377-8332-80df66f6ccd1','load_capacity','load_capacity_2',2,'10 – 16 Ton',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c64d-70d0-92ea-09280e8a6477','load_capacity','load_capacity_3',3,'> 16 Ton',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c64f-7366-b8c2-895586949207','wheelbase','wheelbase_1',1,'Pendek (Short Wheelbase / SWB)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c650-717e-98e8-0d81c9d78495','wheelbase','wheelbase_2',2,'Sedang (Medium Wheelbase / MWB)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c650-717e-98e8-0d81ca555141','wheelbase','wheelbase_3',3,'Panjang (Long Wheelbase / LWB / Extra Long)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c652-72e2-8ec0-04fe77916afb','horse_power','horse_power_1',1,'100 – 150 PS',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c652-72e2-8ec0-04fe77ff55fa','horse_power','horse_power_2',2,'150 – 240 PS',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c653-7141-b002-d484e2bd163e','horse_power','horse_power_3',3,'240 – 285 PS',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c653-7141-b002-d484e352367e','horse_power','horse_power_4',4,'300+ PS',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c655-71a0-8dfc-6e9f9dab4e14','seating_capacity','seating_capacity_1',1,'2 Seater',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c655-71a0-8dfc-6e9f9e6698f5','seating_capacity','seating_capacity_2',2,'5 Seater',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c656-7305-9904-8ebbddd0be52','seating_capacity','seating_capacity_3',3,'7 Seater (MU-X)',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c657-7305-9904-8ebbddd0be52','tag','tag1',1,'Promo',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-c658-7305-9904-8ebbddd0be52','tag','tag2',2,'Terbaru',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29'),('01a19ed8-d658-7305-9904-8ebbddd0be52','layout','layout_1',1,'default',NULL,1,NULL,'2026-11-02 17:39:29',NULL,'2026-11-02 17:39:29');
/*!40000 ALTER TABLE `m_general_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_menu`
--

DROP TABLE IF EXISTS `m_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_menu` (
  `id` varchar(36) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `redirect_to` varchar(150) DEFAULT NULL COMMENT 'link / path . translateable',
  `type` varchar(50) DEFAULT 'self' COMMENT 'self, new tab',
  `category` varchar(50) DEFAULT 'menubar' COMMENT 'menubar,navbar,sidebar',
  `t_page_id` varchar(36) DEFAULT NULL COMMENT 'if menu placed on a page',
  `sort_number` float DEFAULT NULL,
  `is_devider` tinyint DEFAULT '0' COMMENT '0= no, 1 = yes',
  `is_submenu` tinyint DEFAULT '0' COMMENT '1 child, 0 parent',
  `submenu_from_id` varchar(36) DEFAULT NULL,
  `icon` text,
  `submenu_level` tinyint DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL COMMENT 'translateable',
  `text_lang_eng` text,
  `text_lang_ina` text,
  `slug` text,
  `is_published` tinyint DEFAULT '1',
  `is_footer` tinyint DEFAULT '0',
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_menu_submenu_from_id_index` (`submenu_from_id`),
  KEY `m_menu_submenu_level_index` (`submenu_level`),
  KEY `m_menu_is_active_index` (`is_active`),
  KEY `m_menu_created_at_index` (`created_at`),
  KEY `m_menu_created_by_index` (`created_by`),
  KEY `m_menu_updated_at_index` (`updated_at`),
  KEY `m_menu_updated_by_index` (`updated_by`),
  KEY `m_menu_code_index` (`code`),
  KEY `m_menu_is_published_index` (`is_published`),
  KEY `m_menu_t_page_id_index` (`t_page_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_menu`
--

LOCK TABLES `m_menu` WRITE;
/*!40000 ALTER TABLE `m_menu` DISABLE KEYS */;
/*!40000 ALTER TABLE `m_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_module`
--

DROP TABLE IF EXISTS `m_module`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_module` (
  `id` varchar(36) NOT NULL,
  `name` varchar(225) NOT NULL,
  `label` varchar(225) NOT NULL,
  `resource_class` text,
  `path` text,
  `icon` text,
  `sort_number` float DEFAULT NULL,
  `parent_id` varchar(36) DEFAULT NULL,
  `is_menubar` tinyint DEFAULT '1',
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_module_parent_id_index` (`parent_id`),
  KEY `m_module_is_active_index` (`is_active`),
  KEY `m_module_created_at_index` (`created_at`),
  KEY `m_module_created_by_index` (`created_by`),
  KEY `m_module_updated_at_index` (`updated_at`),
  KEY `m_modulement_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_module`
--

LOCK TABLES `m_module` WRITE;
/*!40000 ALTER TABLE `m_module` DISABLE KEYS */;
INSERT INTO `m_module` VALUES ('0c7ec526-ffac-4022-aa4c-cb589ee760f6','testimonial','Testimoni','TestimonialController','testimonials','heroicon-o-chat-bubble-bottom-center-text',22,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-06-01 17:33:41','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-22 20:43:08','14b4fdd8-26dc-11ed-987d-0242ac110003'),('11eec4d5-d096-4456-9039-21baf5ab627d','BaseSetup','Website','BaseSetupController','base-setup',NULL,1,'90b9a9d4-0781-43ea-aa4f-2e253a951f8f',1,1,'2026-11-03 17:50:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-03 17:50:39','14b4fdd8-26dc-11ed-987d-0242ac110003'),('12a620a0-9a91-4179-a8a2-973245d7b544','modul','Modul','ModuleController','modules','heroicon-o-square-3-stack-3d',14,NULL,1,1,'2026-05-09 23:09:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-03 00:11:47',NULL),('2de81513-4c7e-4eb3-81d0-af6cc021f030','page','Halaman','PageController','pages',NULL,3,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-11-22 20:44:33','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-22 20:44:33',NULL),('3da3b6d9-b158-41c9-ae12-1cb16587d15a','content','Konten','ContentController@index','contents',NULL,3,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-11-22 21:14:00','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-22 21:14:00',NULL),('3e618da9-2d61-49c6-b1aa-58552428b4e9','news','Berita','NewsController@index','news','heroicon-o-newspaper',70,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-11-22 18:22:09','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 01:41:16','14b4fdd8-26dc-11ed-987d-0242ac110003'),('3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','akses_modul','Akses Modul','TModuleAccessResource','t-module-accesses','heroicon-o-finger-print',15,'6ac4684f-3ddf-4c5c-9087-a00335e9a60e',0,1,'2026-05-09 23:10:18','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:32:14','14b4fdd8-26dc-11ed-987d-0242ac110003'),('49a01812-c127-4ecf-8012-fece65b37fec','log_akses','Log Akses','TAccessResource','t-accesses','heroicon-o-arrows-right-left',13,NULL,1,0,'2026-05-09 23:07:46','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-03 17:42:23','14b4fdd8-26dc-11ed-987d-0242ac110003'),('4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','message','Pesan','TMessageResource','t-messages','heroicon-o-chat-bubble-bottom-center-text',26,NULL,1,1,'2026-10-13 00:41:46','system','2026-10-13 00:41:46',NULL),('5540a4fa-2b4f-40c2-8594-f287d69a332e','product','Produk','ProductController','products',NULL,401,'cd456edf-7500-4007-b9ce-17a604fb7d7a',1,1,'2026-11-18 00:41:18','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-18 00:41:18',NULL),('6ac4684f-3ddf-4c5c-9087-a00335e9a60e','pengguna_dan_peran','Pengguna dan Peran',NULL,'#','heroicon-o-user-group',100,NULL,1,1,'2026-05-11 17:16:38','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:18:22','14b4fdd8-26dc-11ed-987d-0242ac110003'),('84cdbf4b-06f8-43ba-a2a0-3b3300306106','brochure','Brosur','BrochureController@index','brochures','heroicon-o-document-magnifying-glass',71,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-11-22 18:44:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-01 02:24:16','14b4fdd8-26dc-11ed-987d-0242ac110003'),('90b9a9d4-0781-43ea-aa4f-2e253a951f8f','pengaturan','Pengaturan',NULL,'#','heroicon-o-wrench-screwdriver',2,NULL,1,1,'2026-05-11 17:37:09','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-11 17:38:01','14b4fdd8-26dc-11ed-987d-0242ac110003'),('93fb3377-6ffb-45c6-a480-ff8669cf0c25','clients','Klien','ClientController@index','clients',NULL,6,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-11-22 23:58:35','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-22 23:58:35',NULL),('ab54f666-902f-4d17-9ce0-5e4e3d8cd58b','setup','Pengaturan',NULL,'#','heroicon-o-newspaper',16,NULL,1,0,'2026-05-19 17:11:54','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-24 00:15:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('b14ca1bc-32e2-46bd-b267-20da76c8d2ff','Laporan','Laporan',NULL,'#','heroicon-o-printer',16,NULL,1,1,'2026-05-09 23:13:22','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-09 23:13:22',NULL),('bbb5a426-7d50-467e-bdae-18a9c071c3ac','contentMenu','Menu Konten',NULL,'#','heroicon-o-squares-plus',72,NULL,1,1,'2026-11-22 20:17:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-22 20:17:45',NULL),('bebc92b7-3c86-4ea4-a217-317bc889e2d1','users','Pengguna','UserController@index','users','heroicon-o-users',1,'6ac4684f-3ddf-4c5c-9087-a00335e9a60e',1,1,'2026-05-09 22:57:10','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-17 22:58:54','14b4fdd8-26dc-11ed-987d-0242ac110003'),('c49fe395-962b-4104-af4b-4afbeda79a32','BaseSetup','Pengaturan web','BaseSetupController@index','m-base-setups','heroicon-o-adjustments-horizontal',17,'ab54f666-902f-4d17-9ce0-5e4e3d8cd58b',1,1,'2026-05-22 18:35:40','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-17 22:59:55',NULL),('cd456edf-7500-4007-b9ce-17a604fb7d7a','master-data','Master Data',NULL,'#','heroicon-o-server-stack',40,NULL,1,1,'2026-11-18 00:37:30','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-18 00:37:54','14b4fdd8-26dc-11ed-987d-0242ac110003'),('f785844b-c0d7-4c15-ae1e-8e571a78ceb5','role','Peran','RoleController','roles','o-finger-print',101,'6ac4684f-3ddf-4c5c-9087-a00335e9a60e',1,1,'2026-10-31 20:17:31','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:18:55','14b4fdd8-26dc-11ed-987d-0242ac110003'),('fb2d429e-8449-4c3f-8b07-ee7563cbbaa2','banner','Banner','BannerController','banners',NULL,1,'bbb5a426-7d50-467e-bdae-18a9c071c3ac',1,1,'2026-12-05 01:43:35','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 01:44:02','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `m_module` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_product`
--

DROP TABLE IF EXISTS `m_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_product` (
  `id` varchar(36) NOT NULL,
  `slug` varchar(300) DEFAULT NULL,
  `meta_description` text,
  `name` varchar(255) DEFAULT NULL,
  `product_type` varchar(36) NOT NULL DEFAULT '-',
  `product_category` varchar(36) NOT NULL DEFAULT '-',
  `wheel_configuration_id` varchar(36) DEFAULT NULL,
  `load_capacity_id` varchar(36) DEFAULT NULL,
  `wheelbase_id` varchar(36) DEFAULT NULL,
  `horse_power_id` varchar(36) DEFAULT NULL,
  `seating_capacity_id` varchar(36) DEFAULT NULL,
  `production_year` year DEFAULT NULL,
  `price` double DEFAULT NULL,
  `description` text,
  `image1_src` text,
  `image2_src` text,
  `image3_src` text,
  `image4_src` text,
  `image5_src` text,
  `file` text,
  `tag` varchar(30) DEFAULT NULL COMMENT 'promo/discount',
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  `show_as_banner` tinyint DEFAULT '0',
  `total_views` double DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `m_product_slug_index` (`slug`),
  KEY `m_product_name_index` (`name`),
  KEY `m_product_type_index` (`product_type`),
  KEY `m_product_category_index` (`product_category`),
  KEY `m_product_wheel_config_index` (`wheel_configuration_id`),
  KEY `m_product_load_capacity_id_index` (`load_capacity_id`),
  KEY `m_product_wheelbase_index` (`wheelbase_id`),
  KEY `m_product_hourse_power_index` (`horse_power_id`),
  KEY `m_product_seating_capacity_id_index` (`seating_capacity_id`),
  KEY `m_product_price_id_index` (`price`),
  KEY `m_product_published_at_index` (`published_at`),
  KEY `m_product_published_by_index` (`published_by`),
  KEY `m_product_is_active_index` (`is_active`),
  KEY `m_product_created_at_index` (`created_at`),
  KEY `m_product_created_by_index` (`created_by`),
  KEY `m_product_updated_at_index` (`updated_at`),
  KEY `m_product_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_product`
--

LOCK TABLES `m_product` WRITE;
/*!40000 ALTER TABLE `m_product` DISABLE KEYS */;
INSERT INTO `m_product` VALUES ('289b50da-8325-4c6b-b156-aceccecdaaff','Sunt consectetur a','Adipisicing omnis al','Jaquelyn Sampson','01a19ed8-c62f-7302-be1d-3e20852c2fc6','01a19ed8-c63d-730a-8b9e-f3ca3d72cb48','01a19ed8-c648-7145-a646-caf9a8ff9031','01a19ed8-c64c-7377-8332-80df66523b83','01a19ed8-c650-717e-98e8-0d81c9d78495','01a19ed8-c652-72e2-8ec0-04fe77ff55fa','01a19ed8-c655-71a0-8dfc-6e9f9e6698f5',1973,650,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Terbaru',1,'2013-11-01 09:02:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 02:44:11',NULL,0,0),('3a00155d-ed1c-4869-af38-b02716fb30d5','Architecto non corru','Amet velit veniam','Cleo Phelps','01a19ed8-c633-71e2-8cad-562bd3982c1c','01a19ed8-c63a-72b7-81a1-83a3987edc60','01a19ed8-c646-70d1-aa8d-fecb2a28d33f','01a19ed8-c64c-7377-8332-80df66523b83','01a19ed8-c650-717e-98e8-0d81c9d78495','01a19ed8-c652-72e2-8ec0-04fe77916afb','01a19ed8-c655-71a0-8dfc-6e9f9dab4e14',2004,777,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2002-11-16 12:59:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-11-19 19:29:03','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 19:29:03',NULL,0,0),('7171927b-d118-42a7-881b-e5782d828a8f','Quo aliqua Eius ess','Alias nisi corporis','Jade Garcia','01a19ed8-c62f-7302-be1d-3e20852c2fc6','01a19ed8-c638-725e-8bcb-3f21e3981e4b','01a19ed8-c648-7145-a646-caf9a8ff9031','01a19ed8-c64d-70d0-92ea-09280e8a6477','01a19ed8-c64f-7366-b8c2-895586949207','01a19ed8-c653-7141-b002-d484e2bd163e','01a19ed8-c655-71a0-8dfc-6e9f9dab4e14',2018,2000000000,'Consequat Sunt enim','assets/image/product/05265007-3e4f-424d-9f9b-c3b536d3e00a.jpg','assets/image/product/9f3c10a9-6906-40d5-9b5b-8a7f1b106a1b.jpg','assets/image/product/e1ec16cc-62b5-42f0-9fa3-f1a39db88ebf.jpg',NULL,'assets/image/product/0b569bf8-a5ca-4189-b338-fba414f486fd.jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/file/product/622744cb-9250-4be8-95cd-3345a8a04944.xlsx','Ut mollitia sunt duc',1,'1985-09-10 07:53:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-11-18 20:00:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-18 20:00:34',NULL,1,0);
/*!40000 ALTER TABLE `m_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_products`
--

DROP TABLE IF EXISTS `m_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_products` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_products`
--

LOCK TABLES `m_products` WRITE;
/*!40000 ALTER TABLE `m_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `m_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_role`
--

DROP TABLE IF EXISTS `m_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_role` (
  `id` varchar(36) NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_verifier` tinyint DEFAULT '0',
  `order_number` smallint NOT NULL,
  `is_active` smallint NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(150) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_role_code_index` (`code`),
  KEY `m_role_order_number_index` (`order_number`),
  KEY `m_role_is_active_index` (`is_active`),
  KEY `m_role_created_at_index` (`created_at`),
  KEY `m_role_created_by_index` (`created_by`),
  KEY `m_role_updated_at_index` (`updated_at`),
  KEY `m_role_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_role`
--

LOCK TABLES `m_role` WRITE;
/*!40000 ALTER TABLE `m_role` DISABLE KEYS */;
INSERT INTO `m_role` VALUES ('09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c','gardener','gardener',0,7,0,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:29:00','14b4fdd8-26dc-11ed-987d-0242ac110003'),('efb36cde-043c-4818-a532-8ec907fbc2ca','role-test','role test',0,1,1,'2026-10-31 19:20:25','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('finance','finance','keuangan',0,4,1,'2022-11-30 18:36:55','yogi','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('operator','operator','operator',0,2,1,'2022-11-30 18:36:33','yogi',NULL,NULL),('security','security','security',0,5,1,'2025-01-28 00:19:17','yogs','2026-10-07 00:19:34','14b4fdd8-26dc-11ed-987d-0242ac110003'),('sekretariat','sekretariat','sekretariat',1,3,1,'2022-11-27 18:01:17','yogi','2026-05-10 16:42:51','14b4fdd8-26dc-11ed-987d-0242ac110003'),('super-admin','super-admin','super admin',0,1,1,'2022-11-27 18:01:17','yogi','2026-10-31 20:07:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('warga','warga','warga',0,6,1,'2022-11-27 18:01:17','yogi','2026-05-10 16:44:29','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `m_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_upload_setup`
--

DROP TABLE IF EXISTS `m_upload_setup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_upload_setup` (
  `id` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `m_module_id` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'picture /file/ audio / video',
  `allowed_files` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_resized` int DEFAULT '0',
  `pic_height` double DEFAULT '0',
  `pic_width` double DEFAULT '0',
  `is_cropped` int DEFAULT '0',
  `ratio_height` int DEFAULT '0',
  `ratio_width` int DEFAULT '0',
  `using_thumb` int DEFAULT '0',
  `thumb_height` double DEFAULT '0',
  `thumb_width` double DEFAULT '0',
  `max_size` double DEFAULT '0',
  `is_external_storage` tinyint DEFAULT '0',
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `m_upload_setup_m_module_id_index` (`m_module_id`),
  KEY `m_upload_setup_name_index` (`name`),
  KEY `m_upload_setup_type_index` (`type`),
  KEY `m_upload_setup_is_active_index` (`is_active`),
  KEY `m_upload_setup_created_at_index` (`created_at`),
  KEY `m_upload_setup_created_by_index` (`created_by`),
  KEY `m_upload_setup_updated_at_index` (`updated_at`),
  KEY `m_upload_setup_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_upload_setup`
--

LOCK TABLES `m_upload_setup` WRITE;
/*!40000 ALTER TABLE `m_upload_setup` DISABLE KEYS */;
INSERT INTO `m_upload_setup` VALUES ('017f593f-ca87-11ec-8b5b-57bc027242e7','user','image','assets/images/user','image','png,jpg,jpeg,gif',1,100,100,1,1,1,0,0,0,1000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('027f593f-ca87-11ec-8b5b-57bc027242e7','global','image','assets/images/global','image',NULL,0,100,0,0,0,0,0,0,0,3000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('110f592f-ca87-11ec-8b5b-57bc027242e7','page','background','assets/images/background','images','png,jpg,jpeg,gif',1,500,700,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-05 09:02:46',NULL),('112f592f-ca87-11ec-8b5b-57bc027242e7','announcement','image','assets/images/announcement','image',NULL,1,500,700,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('113f592f-ca87-11ec-8b5b-57bc027242e7','announcement','file','assets/file/announcement','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('114f592f-ca87-11ec-8b5b-57bc027242e7','brochure','file','assets/images/book','document','pdf',1,700,400,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-02 00:19:16',NULL),('115f592f-ca87-11ec-8b5b-57bc027242e7','book','file','assets/file/book','pdf','pdf',0,0,0,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-02 00:18:50',NULL),('218f593f-ca87-11ec-8b5b-57bc027242e7','participant','image','assets/images/participant','image','png,jpg,jpeg,gif',1,100,100,1,1,1,0,0,0,1000,1,1,'2025-07-03 08:08:25',NULL,NULL,NULL),('270f591c-ca87-11ec-8b5b-57bc027242e7','content','image-small','assets/images/content','image',NULL,1,365,243,0,0,0,1,20,30,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('270f591d-ca87-11ec-8b5b-57bc027242e7','content','icon','assets/images/content','image',NULL,1,200,200,0,0,0,0,0,0,0,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('270f591e-ca87-11ec-8b5b-57bc027242e7','content','body','assets/images/content','image',NULL,0,0,0,0,0,0,1,300,200,100,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('270f591f-ca87-11ec-8b5b-57bc027242e7','content','image_large','assets/images/content','image','png,jpg,jpeg,gif,webp',0,700,1500,1,1,2,0,0,0,5000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 05:39:47',NULL),('270f591g-ca87-11ec-8b5b-57bc027242e7','content','image_small','assets/images/content','image','png,jpg,jpeg,gif,webp',0,0,0,1,1,2,0,0,0,3000,1,1,'2025-06-03 08:08:25',NULL,'2026-12-06 05:41:53',NULL),('271f591f-ca87-11ec-8b5b-57bc027242e7','judge','image','assets/images/judge','image',NULL,1,150,130,0,0,0,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('272f591f-ca87-11ec-8b5b-57bc027242e7','client','image_large','assets/images/client','image','png,jpg,jpeg,gif,webp',0,0,0,0,0,0,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 03:31:41',NULL),('273f591f-ca87-11ec-8b5b-57bc027242e7','client','image_small','assets/images/client','image','png,jpg,jpeg,gif,webp',0,0,0,0,0,0,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 03:31:41',NULL),('274f591f-ca87-11ec-8b5b-57bc027242e7','portfolio','audio','uploads/portfolio/audio','audio',NULL,0,0,0,0,0,0,0,0,0,50000,1,1,'2025-06-03 08:08:25',NULL,'2026-09-01 17:50:11',NULL),('275f591f-ca87-11ec-8b5b-57bc027242e7','portfolio','video','uploads/portfolio/video','video',NULL,0,0,0,0,0,0,0,0,0,200000,1,1,'2025-06-03 08:08:25',NULL,'2026-09-01 17:50:11',NULL),('276f591f-ca87-11ec-8b5b-57bc027242e7','portfolio','file','uploads/portfolio','all',NULL,0,0,0,0,0,0,0,0,0,200000,1,1,'2025-06-03 08:08:25',NULL,'2025-07-30 12:59:07',NULL),('285f591f-ca87-11ec-8b5b-57bc027242e7','base','image','assets/images/icon','image',NULL,0,0,0,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('295f591f-ca87-11ec-8b5b-57bc027242e7','testimonial','image','assets/images/testimonial','image','png,jpg,jpeg,gif,webp',0,0,0,1,1,1,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 03:53:57',NULL),('305f592f-ca87-11ec-8b5b-57bc027242e7','news','image_small','assets/images/news','image','png,jpg,jpeg,gif,webp',0,100,100,1,1,2,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 04:32:03',NULL),('315f592f-ca87-11ec-8b5b-57bc027242e7','association','logo','assets/images/association','image',NULL,1,100,100,0,0,0,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('325f592f-ca87-11ec-8b5b-57bc027242e7','assessor','logo','assets/images/assessor','image',NULL,1,100,100,0,0,0,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('335f592f-ca87-11ec-8b5b-57bc027242e7','media-watch','logo','assets/images/media_watch','image',NULL,1,100,100,0,0,0,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('345f592f-ca87-11ec-8b5b-57bc027242e7','ratification','logo','assets/images/ratification','image',NULL,1,100,100,0,0,0,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('445f592f-ca87-11ec-8b5b-57bc027242e7','narrative-report','file','assets/files/report/narrative','pdf',NULL,0,0,0,0,0,0,0,0,0,5000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('455f592f-ca87-11ec-8b5b-57bc027242e7','finance-report','file','assets/files/report/finance','pdf',NULL,0,0,0,0,0,0,0,0,0,5000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product','image',NULL,0,0,0,1,1,2,0,0,0,5000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-19 02:57:35',NULL),('515f592f-ca87-11ec-8b5b-57bc027242e7','agenda','image','assets/images/agenda','image',NULL,1,500,1000,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('5a180c46-75e6-4464-9053-54f262e069d9','bebc92b7-3c86-4ea4-a217-317bc889e2d1','image_src','assets/images/user','image','png,jpg,jpeg,gif',1,100,100,1,1,1,0,0,0,1000,0,1,'2026-11-01 17:46:14',NULL,'2026-11-01 17:46:14',NULL),('615f592f-ca87-11ec-8b5b-57bc027242e7','news','image_large','assets/images/news','image','png,jpg,jpeg,gif,webp',0,500,700,1,1,2,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 04:32:03',NULL),('6992d262-c81f-11ef-8687-325096b39f47','member','image_large','assets/images/member','jpg,png','jpg,png',1,548,555,1,54,55,0,0,0,10000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d4ba-c81f-11ef-adcf-325096b39f47','member','image_small','assets/images/member','jpg,png','jpg,png',1,450,510,1,45,51,0,0,0,10000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d564-c81f-11ef-9194-325096b39f47','carousel','image','assets/images/carousel','jpg,png','jpg,png',1,1280,1920,0,19,10,0,0,0,10000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d65e-c81f-11ef-b0e2-325096b39f47','profile','image','assets/images/profile','jpg,png','jpg,png',1,72,72,1,1,1,0,0,0,1000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d6cc-c81f-11ef-9ff3-325096b39f47','company-profile','image_small','assets/images/company-profile','image','jpg,png',1,72,72,0,1,1,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d744-c81f-11ef-9a0a-325096b39f47','company-profile','image_large','assets/images/company-profile','image','jpg,png',1,300,510,0,1,1,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d7b2-c81f-11ef-b6f4-325096b39f47','testimonial','image_small','assets/images/testimonial','jpg,png','jpg,png',1,100,100,1,1,1,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d82a-c81f-11ef-98f2-325096b39f47','activity','image_small','assets/images/activity','jpg,png','jpg,png',1,296,473,1,3,5,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('6992d8a2-c81f-11ef-b231-325096b39f47','activity','image_large','assets/images/activity','jpg,png','jpg,png',1,224,472,1,3,5,0,0,0,1000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('715f592f-ca87-11ec-8b5b-57bc027242e7','scrapbook','image','assets/images/scrapbook','image',NULL,1,500,700,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('716f592f-ca87-11ec-8b5b-57bc027242e7','photo','image','assets/images/photo','image',NULL,1,500,700,0,0,0,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('717f592f-ca87-11ec-8b5b-57bc027242e7','video','image','assets/images/video','image',NULL,1,500,700,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('810f593f-ca87-11ec-8b5b-57bc027242e7','decision','file','assets/files/decision','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('811f593f-ca87-11ec-8b5b-57bc027242e7','guidelines','file','assets/files/guidance','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('812f593f-ca87-11ec-8b5b-57bc027242e7','statute','file','assets/files/statute','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('813f593f-ca87-11ec-8b5b-57bc027242e7','agreement','file','assets/files/agreement','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('814f593f-ca87-11ec-8b5b-57bc027242e7','charter','file','assets/files/charter','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('815f593f-ca87-11ec-8b5b-57bc027242e7','rule','file','assets/files/rule','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('816f593f-ca87-11ec-8b5b-57bc027242e7','statement','file','assets/files/statement','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('817f593f-ca87-11ec-8b5b-57bc027242e7','policy','image','assets/images/policy','image',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('89862e3c-e829-11ef-91ac-325096b39f47','press-release','image_small','assets/images/press-release','jpg,png','jpg,png',1,200,300,1,3,5,0,0,0,1000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('898630ee-e829-11ef-a70e-325096b39f47','press-release','image_large','assets/images/press-release','jpg,png','jpg,png',1,500,700,1,3,5,0,0,0,1000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('8986372e-e829-11ef-ae80-325096b39f47','product','file','assets/file/product','document','pdf,doc,docx,xls,xlsx',0,0,0,0,0,0,0,0,0,5000,1,1,'2025-06-03 08:08:25',NULL,'2026-11-19 02:45:50',NULL),('914f593f-ca87-11ec-8b5b-57bc027242e7','banner','image_large','assets/image/banner','image','png,jpg,jpeg,gif,webp',0,0,0,1,1,3,0,0,0,2000,0,1,'2025-06-03 08:08:25',NULL,'2026-12-06 04:04:59',NULL),('915f593f-ca87-11ec-8b5b-57bc027242e7','page','image_small','assets/images/page','image','jpg,png',1,570,2160,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('916f593f-ca86-11ec-8b5b-57bc027242e8','base-setup','primary_image_src','assets/images/global','image','jpg,png,webp,svg',1,64,190,0,6,19,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-17 00:53:09',NULL),('916f593f-ca87-11ec-8b5b-57bc027242e7','page','file','assets/files/page','pdf',NULL,0,0,0,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('916f593f-ca89-11ec-8b5b-57bc027242e9','base-setup','x_icon_src','assets/images/global','image','ico,jpg,png',1,50,50,1,1,1,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('917f593f-ca87-11ec-8b5b-57bc027242e7','page','video','assets/videos/page','video',NULL,0,0,0,0,0,0,0,0,0,10000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('917f593f-ca88-11ec-8b5b-57bc027242e8','base-setup','alternative_image_src','assets/images/global','image','jpg,png,webp,svg',1,64,60,1,5,8,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-17 00:44:14',NULL),('917f594f-ca88-11ec-8b5b-57bc027242e8','base-setup','alternative1_image_src','assets/images/global','image','jpg,png,webp,svg',1,64,60,1,5,8,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-17 00:44:14',NULL),('917f595f-ca88-11ec-8b5b-57bc027242e8','base-setup','alternative2_image_src','assets/images/global','image','jpg,png,webp,svg',1,64,60,1,5,8,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-17 00:44:14',NULL),('918f593f-ca87-11ec-8b5b-57bc027242e7','page','image_large','assets/images/page','image','jpg,png',1,500,700,0,0,0,0,0,0,2000,1,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('926f593f-ca89-11ec-8b5b-57bc027242e9','base-setup','secondary_image_src','assets/images/global','image','jpg,png,webp,svg',1,64,190,0,6,19,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2026-11-17 00:53:09',NULL),('936f593f-ca89-11ec-8b5b-57bc027242e9','content','background','assets/images/content','image','jpg,png',1,900,2000,1,1,3,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,NULL,NULL),('947f593f-ca89-11ec-8b5b-57bc027242e9','content','file','assets/files/content','file','pdf,docx',0,NULL,NULL,0,1,3,0,0,0,10000,0,1,'2025-06-03 08:08:25',NULL,'2025-07-19 03:59:18',NULL),('99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user','image','png,jpg,jpeg,gif',1,100,100,1,1,1,0,0,0,1000,1,1,'2026-11-01 17:46:08',NULL,'2026-11-03 00:05:12',NULL);
/*!40000 ALTER TABLE `m_upload_setup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `m_user`
--

DROP TABLE IF EXISTS `m_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `m_user` (
  `id` varchar(36) NOT NULL,
  `code` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `m_role_id` varchar(36) DEFAULT NULL,
  `username` varchar(15) DEFAULT NULL,
  `address` text,
  `gender` char(1) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `image_src` text,
  `last_login` timestamp NULL DEFAULT NULL,
  `login_status` varchar(10) DEFAULT NULL,
  `last_connected` timestamp NULL DEFAULT NULL,
  `is_active` smallint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(36) DEFAULT NULL,
  `set_password` tinyint DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `m_user_code_index` (`code`),
  KEY `m_user_name_index` (`name`),
  KEY `m_user_email_index` (`email`),
  KEY `m_user_username_index` (`username`),
  KEY `m_user_phone_number_index` (`phone_number`),
  KEY `m_user_m_role_id_index` (`m_role_id`),
  KEY `m_user_is_active_index` (`is_active`),
  KEY `m_user_created_at_index` (`created_at`),
  KEY `m_user_created_by_index` (`created_by`),
  KEY `m_user_updated_at_index` (`updated_at`),
  KEY `m_user_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `m_user`
--

LOCK TABLES `m_user` WRITE;
/*!40000 ALTER TABLE `m_user` DISABLE KEYS */;
INSERT INTO `m_user` VALUES ('13c3a231-fd4a-40f3-9935-8f0659554553',NULL,'tess','admin@nuvens.com',NULL,'$2y$12$pBL4.VyvHeJybpeH/HdJtuK3i1BQP7aEbjqtgV9NycPddUBi0PTZy','judge','ok',NULL,NULL,NULL,NULL,'08989898989','http://localhost:8000/assets/images/user/01KPA8NFD3K5DY3GKCCYRZ98M0.jpg',NULL,NULL,NULL,0,'2026-04-15 14:26:53','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-19 00:59:42','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('14b4fdd8-26dc-11ed-987d-0242ac110003','admin2','admin','prayogi15061@gmail.com',NULL,'$2y$12$eNUsbF7JmEu6.9Qe04BreeKZm2OuyiyuFbPuS6socjU1kqUjT4GPe','super-admin','admin','adddress address','M',NULL,'6wgt4Nid1Ie32X8P7cUFF6EbdMXeja9erGQRk9mS9rf8J7nGVOuz3jqvk1Cf','0898989898','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/e4a90882-46d5-423f-a188-4f1b35a42306.jpg','2026-04-11 19:52:58','active','2026-04-11 19:58:23',1,'2022-08-28 07:17:00','e5ae0528-62bb-11ec-bab6-4b0a4fa78d1a','2026-11-10 17:08:30','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('1f47385e-532e-45a7-8799-12ead6794db0','security3','DEDE','sc.dede@greensentosaasri.com',NULL,'$2y$12$1S0zEi6PZhZ43sGMr9k1vO/VUpchJHjOYLUjrE.yTQ8CBj1lJ7zNW','security','sc.dede',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 06:59:23','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 06:59:23',NULL,1),('29bb38f1-cf5e-4627-afd3-f47f6fffe154','security1','AMIR','sc.amir@greensentosaasri.com',NULL,'$2y$12$.mqg4J6whg9FU4gvUT74Kez266SYmMLvFVeWYOV1gaA2mjQ9FY5rq','security','sc.amir',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 06:55:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 06:59:35','14b4fdd8-26dc-11ed-987d-0242ac110003',1),('2d24a8b4-705c-11ec-a386-00ffa6415936','yacob','yacob','yacob@gmail.com',NULL,'$2y$12$4846r7rvWw2S1z07orejxOGHZTXF5R1HNkWME44Bs4K1876PcWGH.','efb36cde-043c-4818-a532-8ec907fbc2ca','yacob',NULL,NULL,NULL,NULL,NULL,'http://localhost:8000/assets/images/user/01KPA4QW3B349J89XVFK74SWBD.jpg',NULL,'active',NULL,1,'2022-01-07 11:22:53','e5ae0528-62bb-11ec-bab6-4b0a4fa78d1a','2026-10-31 19:41:00','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('2e651067-f34a-4b6a-8c90-312f7862a3e7','security6','RENDY TESTER','sc.rendy@greensentosaasri.com',NULL,'$2y$12$tO3RjC3P0JEXMm2U0FmzXOA6mofUjkrCtZ9jqZWSIERGeU2DnZ5G6','security','sc.rendy',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:24:00','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:24:00',NULL,1),('4524c7d4-2b4b-46bd-9718-0e83ba7a6513','1123','dede','dede@gsa.com',NULL,'$2y$12$XHZNb0oVDGoFsXTLmSsTY.h8P7aHLI6ZEYyI.FL4n9ZzeVoGuK6G2','security','dede',NULL,NULL,NULL,NULL,'0877787','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/a8ec099f-0e75-4035-a481-c4585eae2a0b.jpeg',NULL,NULL,NULL,1,'2026-10-11 13:36:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-11 13:46:12',NULL,1),('6618e03f-42a2-494f-92b6-a8907b6ac446','security7','RIZKY TESTER','sc.rizky@greensentosaasri.com',NULL,'$2y$12$gyDL.OoUUMvzvMjjqs09E.oF/veMUjjv/xy8l006lWTFNeUl2mJyq','security','sc.rizky',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:24:40','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:24:40',NULL,1),('6893dcc7-09c4-4a90-a739-382debc59f90','security4','HENDRIK','sc.hendrik@greensentosaasri.com',NULL,'$2y$12$TZBzWvhW3eFVPd3SkCbH3esJVDzG7TTKu5Jtq2XAFu.2tXdGw/pum','security','sc.hendrik',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:04:54','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:04:54',NULL,1),('6cf000aa-9658-4f5a-a9cd-02b27216c5bf',NULL,'tes','test@gmail.com',NULL,'$2y$12$mgpqwMUrCAoh1WGFFV3wvO7MpM4K693IAffpbYMacUBTttfxr1Xwu','efb36cde-043c-4818-a532-8ec907fbc2ca','test',NULL,NULL,NULL,NULL,NULL,'assets/images/user/2922b138-137a-4340-b861-6a37c77bf9ed.jpg',NULL,NULL,NULL,1,'2026-11-01 18:33:46','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-01 18:33:46',NULL,0),('6e265b2b-d42d-4d25-ac63-0e7f0d1a2e40','1122','agus','agus111-1@gmail.com',NULL,'$2y$12$3mXgGN/SkQL761.hpJrfseityQYLt6GW0g9cADr20PvHz.qdbQxJi','security','agus',NULL,NULL,NULL,NULL,'0898989898','http://localhost:8000/assets/images/user/01M49VRM5RRR4RYWNV8JE184XP.jpg',NULL,NULL,NULL,1,'2026-10-07 00:20:32','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-11 13:35:49','14b4fdd8-26dc-11ed-987d-0242ac110003',1),('7c11732c-b6b5-4fb0-ab03-7a9ad14684f7','security8','FRIDA TESTER','sc.frida@greensentosaasri.com',NULL,'$2y$12$RcTS0HcV5N3Q1yinKkcViuPgciiL5uKfz9ddJ5vjg426snoK45z3a','security','sc.frida',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:25:17','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:25:17',NULL,1),('8af78cfe-0969-4a4a-b747-cba23025ac26','security9','ABRAM TESTER','sc.abram@greensentosaasri.com',NULL,'$2y$12$seXMqHSkAFgywJ5sWvAAyODlutvt8AxwHlFuZNCa0He3T/2EmEzou','security','sc.abram',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:33:32','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-18 17:15:33','14b4fdd8-26dc-11ed-987d-0242ac110003',1),('9b966efa-7060-11ec-b992-00ffa6415936',NULL,'farina','farina@gmail.com',NULL,NULL,'super-admin','farina',NULL,NULL,NULL,NULL,NULL,'http://localhost:8000/assets/images/user/01KPPNCDNBV29TZ6P8XA5BDQM7.png','2022-01-07 12:08:53','active','2022-01-07 12:10:09',0,'2022-01-07 11:54:37','e5ae0528-62bb-11ec-bab6-4b0a4fa78d1a','2026-04-20 10:00:01','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('a41fc1a6-50f1-4adf-8ec5-fc7bb8518a8d',NULL,'ridwan','ridwan@gsa.com',NULL,'$2y$12$.nGs94NrKTyR6w6o99ZmKeLSXaVQZWdqvrvhg5AIx9ZuzkyVDInoC','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c','ridwan',NULL,NULL,NULL,NULL,'0','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/7da5cf63-eab1-42f7-bf3e-05487157ea0a.jpeg',NULL,NULL,NULL,1,'2026-10-11 13:11:37','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-11 13:33:49','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('bd52dc1c-adb9-46d8-a7c6-14440f9da0f9','security2','AGUS','sc.agus@greensentosaasri.com',NULL,'$2y$12$5Dl3DoZEuMd.TRM7LS2Ty.Z/9bBrU5Nrow/WbUWKW69Cz9otfQ2LK','security','sc.agus',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 06:58:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:00:02','14b4fdd8-26dc-11ed-987d-0242ac110003',1),('cdedcde0-7fba-4c0e-a86d-0684db5a6db3',NULL,'oji','oji@gmail.com',NULL,'$2y$12$ejZuoUiNxdz1B23G9cmPjuDDbDEGTNYICXg8Zt.i1wz/QKAYJiEC6','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c','oji',NULL,NULL,NULL,NULL,'89898999','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/085b3be0-58a2-4024-92a2-b86e200b61b2.jpeg',NULL,NULL,NULL,1,'2026-10-07 00:22:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-11 13:34:06','14b4fdd8-26dc-11ed-987d-0242ac110003',0),('ed885e21-a428-4dd5-911c-c2026c982387','security5','INDRA','sc.indra@greensentosaasri.com',NULL,'$2y$12$mKUyw1SoTPjVoK0vzs3VFO3KZlN.Sm6b8D5ZpC0JzhJeAcgZHGXpy','security','sc.indra',NULL,NULL,NULL,NULL,'6285353056835','https://nos.wjv-1.neo.id/prod/assets/images/user/cc51fe6b-4234-4aa4-91a8-1006e3cbd8ad.jpeg',NULL,NULL,NULL,1,'2026-10-13 07:05:41','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-13 07:05:41',NULL,1),('f68459fe-66b4-11ec-bf6b-00ffa6415936',NULL,'gian suhendra','gian.suhendra@gmail.com',NULL,'$2y$12$q3eVKr2SnF0p5vJfRzTdfuwZA8GcdC2kMNoiFukB164MrxVrzLY5y','super-admin','gsuhendra',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'active',NULL,1,'2021-12-26 04:33:15','system','2021-12-26 04:57:53','system',0),('fe092361-6924-4910-af8e-60e0a7b89c4a',NULL,'amir','amir@gmail.com',NULL,'$2y$12$UYyBdFVs4kURB.bcKEvTg.Rxr4fpYIwDqQusruXkljsRugNn1JC1O','operator','amir',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-05-10 07:39:25','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:43:54','14b4fdd8-26dc-11ed-987d-0242ac110003',0);
/*!40000 ALTER TABLE `m_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_17_112751_create_oauth_auth_codes_table',1),(5,'2026_10_17_112752_create_oauth_access_tokens_table',1),(6,'2026_10_17_112753_create_oauth_refresh_tokens_table',1),(7,'2026_10_17_112754_create_oauth_clients_table',1),(8,'2026_10_17_112755_create_oauth_device_codes_table',1),(9,'2026_10_17_120532_add_username_to_users_table',2),(10,'2026_10_19_003524_create_roles_table',3),(11,'2026_10_19_004513_create_m_role_table',3),(12,'2026_10_19_014231_create_m_module_table',3),(13,'2026_10_19_080306_create_m_module_table',3),(14,'2026_10_19_094501_create_m_role_table',3),(15,'2026_10_26_002821_create_m_role_table',3),(16,'2026_10_29_002218_create_m_general_data_table',3),(17,'2026_11_02_004004_create_t_upload_table',3),(18,'2026_11_02_004021_create_m_upload_setup_table',3),(19,'2026_11_03_004242_create_m_products_table',3),(20,'2026_11_03_004336_create_t_product_applications_table',3),(21,'2026_11_03_005234_create_m_product_table',3),(22,'2026_11_04_004840_create_m_base_setup_table',3),(23,'2026_11_05_002019_create_t_banner_table',3),(24,'2026_11_05_002050_create_t_content_table',3),(25,'2026_11_05_002206_create_t_content_dtl_table',3),(26,'2026_11_05_002241_create_t_page_table',3),(27,'2026_11_05_002305_create_t_attachment_table',3),(28,'2026_11_05_002516_create_m_menu_table',3),(29,'2026_11_05_005242_create_t_message_table',3),(30,'2026_11_05_005344_create_m_client_table',3),(31,'2026_11_05_005418_create_t_testimonial_table',3),(32,'2026_12_06_023711_add_resource_class_to_t_page_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_access_tokens`
--

DROP TABLE IF EXISTS `oauth_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_access_tokens` (
  `id` char(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_access_tokens`
--

LOCK TABLES `oauth_access_tokens` WRITE;
/*!40000 ALTER TABLE `oauth_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_auth_codes`
--

DROP TABLE IF EXISTS `oauth_auth_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_auth_codes` (
  `id` char(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_auth_codes`
--

LOCK TABLES `oauth_auth_codes` WRITE;
/*!40000 ALTER TABLE `oauth_auth_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_auth_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_clients`
--

DROP TABLE IF EXISTS `oauth_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_clients` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `owner_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect_uris` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `grant_types` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_owner_type_owner_id_index` (`owner_type`,`owner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_clients`
--

LOCK TABLES `oauth_clients` WRITE;
/*!40000 ALTER TABLE `oauth_clients` DISABLE KEYS */;
INSERT INTO `oauth_clients` VALUES ('01a149b7-ac0a-70c5-bbd9-257a236bbe38',NULL,NULL,'Personal Access Client','$2y$12$i1trFEOWaWAELR40KaOR6uCGiyugUseIA81AU8nvqX5xlttHP29Ru','users','[]','[\"personal_access\"]',0,'2026-10-17 04:55:36','2026-10-17 04:55:36');
/*!40000 ALTER TABLE `oauth_clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_device_codes`
--

DROP TABLE IF EXISTS `oauth_device_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_device_codes` (
  `id` char(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_code` char(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `user_approved_at` datetime DEFAULT NULL,
  `last_polled_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `oauth_device_codes_user_code_unique` (`user_code`),
  KEY `oauth_device_codes_user_id_index` (`user_id`),
  KEY `oauth_device_codes_client_id_index` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_device_codes`
--

LOCK TABLES `oauth_device_codes` WRITE;
/*!40000 ALTER TABLE `oauth_device_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_device_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oauth_refresh_tokens`
--

DROP TABLE IF EXISTS `oauth_refresh_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_refresh_tokens` (
  `id` char(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` char(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oauth_refresh_tokens`
--

LOCK TABLES `oauth_refresh_tokens` WRITE;
/*!40000 ALTER TABLE `oauth_refresh_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `oauth_refresh_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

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

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('jAOIkTuEF488c2gcBSFETg6FRmkgtyZZMJB9SnxR','14b4fdd8-26dc-11ed-987d-0242ac110003','127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUTREUnRiaHY4WkVTV0Y3UDJybmJNamdnVExValllcmFPVXBjczZ4aiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9icm9jaHVyZXMiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLmJyb2NodXJlcy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtzOjM2OiIxNGI0ZmRkOC0yNmRjLTExZWQtOTg3ZC0wMjQyYWMxMTAwMDMiO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJmNzc0OTczOTNhYTM3MDg0NDJhODQyYzQ4MmViZjE5YzEzY2MzYjA2ZWQ0YzRjOWFmOWRkZWM0ZmYxOWYyMzA5Ijt9',1796536559);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_attachment`
--

DROP TABLE IF EXISTS `t_attachment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_attachment` (
  `id` varchar(36) NOT NULL,
  `category` varchar(50) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `file` text,
  `period_month` int DEFAULT NULL,
  `period_year` int DEFAULT NULL,
  `is_published` tinyint DEFAULT '1',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(36) DEFAULT NULL,
  `is_active` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_attachment_category_index` (`category`),
  KEY `t_attachment_is_published_index` (`is_published`),
  KEY `t_attachment_is_default_index` (`is_published`),
  KEY `t_attachment_published_by_index` (`published_by`),
  KEY `t_attachment_is_active_index` (`is_active`),
  KEY `t_attachment_created_at_index` (`created_at`),
  KEY `t_attachment_created_by_index` (`created_by`),
  KEY `t_attachment_updated_at_index` (`updated_at`),
  KEY `t_attachment_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_attachment`
--

LOCK TABLES `t_attachment` WRITE;
/*!40000 ALTER TABLE `t_attachment` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_attachment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_banner`
--

DROP TABLE IF EXISTS `t_banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_banner` (
  `id` varchar(36) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text,
  `description` text,
  `image_large` text,
  `image_small` text,
  `link` text,
  `link_text` text,
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(36) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_banner_is_published_index` (`is_published`),
  KEY `t_banner_published_at_index` (`published_at`),
  KEY `t_banner_published_by_index` (`published_by`),
  KEY `t_banner_is_active_index` (`is_active`),
  KEY `t_banner_created_at_index` (`created_at`),
  KEY `t_banner_created_by_index` (`created_by`),
  KEY `t_banner_updated_at_index` (`updated_at`),
  KEY `t_banner_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_banner`
--

LOCK TABLES `t_banner` WRITE;
/*!40000 ALTER TABLE `t_banner` DISABLE KEYS */;
INSERT INTO `t_banner` VALUES ('2d6cc9a8-cdf7-4ec4-aeeb-3e6c82aa162a','tess','aaa','aknan aknaknka akaka','http://localhost:8000/assets/image/banner/e0e58749-80f0-497b-b57c-82eae5f4c810.jpg','333','tess','aaa',1,'2026-12-06 04:10:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 21:11:20','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 21:11:40','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_banner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_brochure`
--

DROP TABLE IF EXISTS `t_brochure`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_brochure` (
  `id` varchar(36) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `file` text,
  `brochure_date` date DEFAULT NULL,
  `total_downloads` double DEFAULT '0',
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_brochure_published_at_index` (`published_at`),
  KEY `t_brochure_published_by_index` (`published_by`),
  KEY `t_brochure_is_active_index` (`is_active`),
  KEY `t_brochure_created_at_index` (`created_at`),
  KEY `t_brochure_created_by_index` (`created_by`),
  KEY `t_brochure_updated_at_index` (`updated_at`),
  KEY `t_brochure_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_brochure`
--

LOCK TABLES `t_brochure` WRITE;
/*!40000 ALTER TABLE `t_brochure` DISABLE KEYS */;
INSERT INTO `t_brochure` VALUES ('5ba637d9-e0c3-4332-bb2a-41cc4be27bdb',NULL,'aa',NULL,NULL,0,0,NULL,NULL,NULL,0,'2026-12-01 17:31:01','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 01:38:50','14b4fdd8-26dc-11ed-987d-0242ac110003'),('65fb2fc2-65ab-4754-9575-841cbb7886c7',NULL,'aaaa',NULL,NULL,0,0,NULL,NULL,NULL,0,'2026-12-01 17:20:03','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 01:38:54','14b4fdd8-26dc-11ed-987d-0242ac110003'),('6c790933-8fe2-4e49-b551-1be800ecf8e8',NULL,'aaa',NULL,NULL,0,0,'2026-12-02 00:35:37','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',0,'2026-12-01 17:19:31','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 01:38:57','14b4fdd8-26dc-11ed-987d-0242ac110003'),('e0a75c13-e4dc-4cb1-899f-9fd43da46155','aaaa sss','aaaa','http://localhost:8000/assets/images/book/a9d604e4-476f-4029-ad16-69d8a156c50e.pdf','2026-12-02',0,1,'2026-12-02 00:33:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-01 17:33:11','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-02 17:17:25','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_brochure` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_content`
--

DROP TABLE IF EXISTS `t_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_content` (
  `id` varchar(36) NOT NULL,
  `slug` varchar(300) DEFAULT NULL,
  `meta_description` text,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `image_description` text,
  `image_large` text,
  `image_small` text,
  `file` text,
  `activity_datetime` datetime DEFAULT NULL,
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  `redirect_to` text,
  `location` text,
  `show_as_banner` tinyint DEFAULT '0',
  `total_views` double DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `t_content_slug_index` (`slug`),
  KEY `t_content_published_at_index` (`published_at`),
  KEY `t_content_published_by_index` (`published_by`),
  KEY `t_content_is_active_index` (`is_active`),
  KEY `t_content_created_at_index` (`created_at`),
  KEY `t_content_created_by_index` (`created_by`),
  KEY `t_content_updated_at_index` (`updated_at`),
  KEY `t_content_updated_by_index` (`updated_by`),
  KEY `t_content_banner_index` (`show_as_banner`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_content`
--

LOCK TABLES `t_content` WRITE;
/*!40000 ALTER TABLE `t_content` DISABLE KEYS */;
INSERT INTO `t_content` VALUES ('889ef3be-00f0-4850-b2a0-b89e77ab7359','Beatae necessitatibu','Sunt quod voluptatum','Et enim esse recusa','Tempore enim sit s',NULL,'At veniam quisquam','http://localhost:8000/assets/images/content/c2864e7b-2679-4cba-8509-b7b1b4d6151d.jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/content/ad87c748-aaf5-4adc-b0a8-e4975fa61560.jpg','http://localhost:8000/assets/files/content/0d4efbb2-f3ad-472a-938e-fd747f6e4566.pdf','1977-12-18 01:31:00',1,'2013-03-03 18:25:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 22:44:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 22:45:49','14b4fdd8-26dc-11ed-987d-0242ac110003','Sapiente id sunt si','Quia inventore labor',1,0);
/*!40000 ALTER TABLE `t_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_content_dtl`
--

DROP TABLE IF EXISTS `t_content_dtl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_content_dtl` (
  `id` varchar(36) NOT NULL,
  `t_content_id` varchar(36) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `sort_number` int DEFAULT '0',
  `image` text,
  `background` text,
  `icon` text,
  `redirect_to` text,
  `file` text,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tcd_content_id` (`t_content_id`),
  KEY `tcd_is_active_index` (`is_active`),
  KEY `tcd_created_at_index` (`created_at`),
  KEY `tcd_created_by_index` (`created_by`),
  KEY `tcd_updated_at_index` (`updated_at`),
  KEY `tcd_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_content_dtl`
--

LOCK TABLES `t_content_dtl` WRITE;
/*!40000 ALTER TABLE `t_content_dtl` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_content_dtl` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_message`
--

DROP TABLE IF EXISTS `t_message`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_message` (
  `id` char(36) NOT NULL,
  `from_user_id` varchar(36) DEFAULT NULL,
  `to_user_id` varchar(36) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `address` text,
  `category` varchar(100) NOT NULL,
  `message` text,
  `status` varchar(100) NOT NULL,
  `is_replied` tinyint NOT NULL DEFAULT '0',
  `replied_at` datetime DEFAULT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1' COMMENT '1:Active, 0:Inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(150) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(150) DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_message_name_index` (`name`),
  KEY `t_message_email_index` (`email`),
  KEY `t_message_category_index` (`category`),
  KEY `t_message_status_index` (`status`),
  KEY `t_message_is_active_index` (`is_active`),
  KEY `t_message_created_at_index` (`created_at`),
  KEY `t_message_created_by_index` (`created_by`),
  KEY `t_message_updated_at_index` (`updated_at`),
  KEY `t_message_updated_by_index` (`updated_by`),
  KEY `t_message_from_user_id_index` (`from_user_id`),
  KEY `t_message_to_user_id_index` (`to_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_message`
--

LOCK TABLES `t_message` WRITE;
/*!40000 ALTER TABLE `t_message` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_message` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_module_access`
--

DROP TABLE IF EXISTS `t_module_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_module_access` (
  `id` varchar(36) NOT NULL,
  `m_module_id` varchar(36) NOT NULL,
  `m_role_id` varchar(36) NOT NULL,
  `can_read` smallint NOT NULL,
  `can_create` smallint NOT NULL,
  `can_update` smallint NOT NULL,
  `can_delete` smallint NOT NULL,
  `is_active` smallint NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(150) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_module_access_m_module_id_index` (`m_module_id`),
  KEY `t_module_access_m_role_id_index` (`m_role_id`),
  KEY `t_module_access_is_active_index` (`is_active`),
  KEY `t_module_access_created_at_index` (`created_at`),
  KEY `t_module_access_created_by_index` (`created_by`),
  KEY `t_module_access_updated_at_index` (`updated_at`),
  KEY `t_module_access_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_module_access`
--

LOCK TABLES `t_module_access` WRITE;
/*!40000 ALTER TABLE `t_module_access` DISABLE KEYS */;
INSERT INTO `t_module_access` VALUES ('00e8b848-6803-4d2b-a9b2-de3c546d5d1b','bebc92b7-3c86-4ea4-a217-317bc889e2d1','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('019c561d-a046-4c3f-a769-f9306b0f24f7','6d1a92b8-5320-4a44-af19-b8be1ecf140c','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:17','14b4fdd8-26dc-11ed-987d-0242ac110003'),('0279024e-604a-41ce-b46c-42ab5805e00c','7bc00935-91d3-4328-94ee-af16b8a606d1','operator',1,0,0,0,1,'2026-05-12 17:01:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:01:29','14b4fdd8-26dc-11ed-987d-0242ac110003'),('027b720a-6629-4cc7-b6af-36a9ea8a7d03','bbb5a426-7d50-467e-bdae-18a9c071c3ac','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('051b977f-e5dd-43b2-affc-c41e6d3f9c4b','6d1a92b8-5320-4a44-af19-b8be1ecf140c','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('0938b189-cb4f-4bad-a626-6625f61a36b8','2c74da7b-712e-4a81-ba97-ba3c6db152c9','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('0ff62332-15e6-4ae0-9fc6-59dba5a7f0ce','cd456edf-7500-4007-b9ce-17a604fb7d7a','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('114e3464-48c8-4de4-a773-b1cd53cce611','12a620a0-9a91-4179-a8a2-973245d7b544','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('12c044fa-ddc6-437d-b996-662a4303a81e','f785844b-c0d7-4c15-ae1e-8e571a78ceb5','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('1516d289-600f-4ff5-a1bc-00b179716d5b','93e773ec-55e6-4410-b962-b8194473bb8a','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('15491a70-e9c4-41fc-8d16-d1a41048c8ac','4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('16427564-03e7-465e-ab52-7f4daec711cf','c49fe395-962b-4104-af4b-4afbeda79a32','sekretariat',0,0,0,0,1,'2026-05-31 03:23:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:33:10','14b4fdd8-26dc-11ed-987d-0242ac110003'),('18b35f5b-c7fa-4744-a996-f370d7127738','0c7ec526-ffac-4022-aa4c-cb589ee760f6','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('1a3c06ca-11b7-41ba-a2d6-51ca4079d95c','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('1a47f146-e30d-42ff-855d-14e1103548ba','105d3d35-3b58-4b6b-b860-ac4b02d6ea37','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('1a7a1d29-2ab1-4d7e-9b3b-b47622f47704','baee04f0-d50c-4b0c-998f-9df3e7e0f775','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('1ab42e18-88ae-425a-a6c2-0f6cd042fb02','b0d23231-2c0b-40fc-95ae-0de47223f381','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',1,1,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:45','14b4fdd8-26dc-11ed-987d-0242ac110003'),('1f69f1a0-846e-47db-bf5a-4c0ae67c0c63','001ec823-99d2-426a-bdc5-9b0a9a64111f','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('1f8093f2-408f-4ce0-a5de-9c054043dcaf','937a63fd-efdc-4a8f-b8f0-3920377aafeb','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('1f8f0cd9-23a2-4a27-a365-42698d2f9921','2e42a801-be34-4a6b-bac9-88b65dae6896','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('223822b4-a11b-420b-a630-8bea6994b83c','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('2b499596-9458-43e8-8b62-84d4c216e89e','0c7ec526-ffac-4022-aa4c-cb589ee760f6','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('2ccb8302-c6ff-4b7b-9f61-e6818b25a3ad','e29cba5d-21b4-4c1a-97fb-d1450d9f8eeb','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('2f751941-8448-4234-bbe6-0f9b959f649c','6d1a92b8-5320-4a44-af19-b8be1ecf140c','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('2ffc340f-f3f5-4d7f-ae4b-5e3bec0adc14','49a01812-c127-4ecf-8012-fece65b37fec','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('315345a4-5755-4fc7-bf33-9797d087829a','baee04f0-d50c-4b0c-998f-9df3e7e0f775','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('35557474-b80e-4c39-a07f-9bd1dbc69bf4','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','operator',0,0,0,0,1,'2026-05-12 17:01:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:01:05',NULL),('36791c54-2507-4c7f-b500-4a206a8e3ad6','2d2305e3-d1fc-4a6f-ad10-fc0cbeb93ef5','sekretariat',1,1,1,1,1,'2026-05-12 17:20:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:21:02','14b4fdd8-26dc-11ed-987d-0242ac110003'),('370bc9dc-92b6-4110-8514-bb98dada7af5','2c74da7b-712e-4a81-ba97-ba3c6db152c9','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('3865883b-33db-47c2-b54c-6962ab533437','688948b6-4061-4ed7-b3da-2b6c6f342c6f','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('394a433c-5e9c-4cba-a3bd-8de99bbf5652','4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('3c8941ae-6aec-4b0b-9ccc-0e67b12197fe','93e773ec-55e6-4410-b962-b8194473bb8a','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('3d68a811-ce70-4002-b5f3-d7b21a4831bb','28c24a25-315e-4b5a-a1f0-d058cbbfdd80','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('3e35adf9-6474-4eb6-b4ee-a78d6a071d3f','d02e9d2f-7a1e-43e1-873c-0d1bc49474ab','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('3e9c7e7d-bcd1-49b7-b36c-1a4fbe204cc4','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('3f2fb291-4500-49ff-bbf8-4cb2bd949272','00affd46-294a-4d4c-8f80-cab772ee21de','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('3f76bd4c-13cd-4747-9b30-6548b2283d99','b14ca1bc-32e2-46bd-b267-20da76c8d2ff','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('3f8207c6-bb0b-4fcf-887c-2608017f8f8f','4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','sekretariat',1,1,1,1,1,'2026-10-13 00:41:46','system','2026-10-13 00:41:46',NULL),('4085cc61-7ddf-4495-9b27-dbd0fa28ec5c','688948b6-4061-4ed7-b3da-2b6c6f342c6f','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('428a86e4-ebb4-40c9-8fa3-cb8c074bb265','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('431cb468-83c0-4c00-918c-f90072d96c74','7bc00935-91d3-4328-94ee-af16b8a606d1','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('435878d2-6460-4e19-bfcb-3abcd3bc6925','49a01812-c127-4ecf-8012-fece65b37fec','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:23','14b4fdd8-26dc-11ed-987d-0242ac110003'),('43da5873-499c-4c23-b909-b89fa262795d','7bc00935-91d3-4328-94ee-af16b8a606d1','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('44dd67c5-c6a0-48c4-bc94-6390ed54e12f','fb2d429e-8449-4c3f-8b07-ee7563cbbaa2','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('4507d96b-f3cc-4b44-8c46-ed309e654f1e','2c74da7b-712e-4a81-ba97-ba3c6db152c9','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('45129d21-675c-4f8b-a315-01529f85089e','9dd7693a-d396-4f5d-be56-a5437bbbfdba','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('466ef534-530a-43fe-b584-04f82a6bbc43','787f202e-4abd-4b1f-88cc-3f3c26a1a4ac','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('47bde9fc-b11e-4c66-a15d-25a2a280ebdb','787f202e-4abd-4b1f-88cc-3f3c26a1a4ac','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('47e412ad-f9fd-4f45-a3f1-371468f71308','e2301692-2a93-4474-9995-70394c85bd39','sekretariat',0,0,0,0,1,'2026-05-20 17:17:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:28:54','14b4fdd8-26dc-11ed-987d-0242ac110003'),('481bc1f6-8887-49df-9e83-3cd2a72be592','105d3d35-3b58-4b6b-b860-ac4b02d6ea37','operator',1,1,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:52','14b4fdd8-26dc-11ed-987d-0242ac110003'),('482527c7-64b0-46eb-b936-9d4445f42f21','93e773ec-55e6-4410-b962-b8194473bb8a','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('4a44e661-8e29-4ef3-ab7b-ce9de40f1f04','787f202e-4abd-4b1f-88cc-3f3c26a1a4ac','sekretariat',0,0,0,0,1,'2026-05-20 17:17:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:28:55','14b4fdd8-26dc-11ed-987d-0242ac110003'),('4b4bca9d-41ca-46e7-ba05-bf249d3672ea','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('4d30c65c-d05a-41b1-8d84-48bc1ff7b7bd','80bf9ebf-468f-4b6e-94d7-6986833d8945','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('4e3854ae-d376-4a1c-9896-231d53720043','6d1a92b8-5320-4a44-af19-b8be1ecf140c','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('5048e955-e3b7-4ffb-b024-35c128956a1b','ceb0ba4b-05f4-4c9c-b17a-ba6cc82b49ed','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('51046128-30e4-434b-b5e7-365f490e9588','49a01812-c127-4ecf-8012-fece65b37fec','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('510bc373-799e-425a-b97b-655634fd5843','c49fe395-962b-4104-af4b-4afbeda79a32','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('51488781-43e6-4878-8b20-d4fe7d8abc60','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('52e29d50-33ef-48a7-b8d4-001370d9ec03','bc38079f-f6dd-456f-b433-1000801a2ef0','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('53d4a77f-4ef7-40d7-837c-4f4b27fde72c','b14ca1bc-32e2-46bd-b267-20da76c8d2ff','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:25','14b4fdd8-26dc-11ed-987d-0242ac110003'),('5431e241-ec93-4255-a47f-bcc1ff8db190','5b99a4aa-93e2-4452-a9fc-50b239901969','sekretariat',1,1,1,1,1,'2026-10-12 03:02:23','system',NULL,NULL),('5c0227cb-19e1-432c-8e16-34bf4f311029','3da3b6d9-b158-41c9-ae12-1cb16587d15a','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('5e32a67c-dab8-44c3-a9b9-eb84fd2659a1','5c0def1e-da58-46fc-9a8f-df53e459d73b','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('5ed7c076-f2e1-4e2c-b2bb-4094074dec3a','688948b6-4061-4ed7-b3da-2b6c6f342c6f','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('61fe7781-129d-4981-925b-2adfe3ed8803','ab54f666-902f-4d17-9ce0-5e4e3d8cd58b','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('6477126c-f486-4d5e-8e9d-de2b09fa3dc4','e29cba5d-21b4-4c1a-97fb-d1450d9f8eeb','sekretariat',0,0,0,0,1,'2026-05-10 16:42:48','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 16:42:48',NULL),('64b8cbe2-1ab5-43d8-a566-7e5dad066ccf','19f332a0-d9c9-4d43-b38d-2d935ae4becd','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('64dc703f-f42a-4247-984c-dd4d029a7689','12a620a0-9a91-4179-a8a2-973245d7b544','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('676997cf-23a6-47b1-b721-e4400619e758','2d2305e3-d1fc-4a6f-ad10-fc0cbeb93ef5','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('67a6c3ef-7983-4aeb-bbf6-54e267279129','bebc92b7-3c86-4ea4-a217-317bc889e2d1','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('67cd8619-b724-47b1-a867-b474c7a30838','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('6aaff3b4-d0be-4c2a-9baa-25b768848110','2d2305e3-d1fc-4a6f-ad10-fc0cbeb93ef5','finance',1,1,1,1,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('6ea07716-1922-4306-8779-1b8a78fbb55c','0c7ec526-ffac-4022-aa4c-cb589ee760f6','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('6f4e2015-bf8e-435f-9673-7bb3a84a12e8','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','operator',0,0,0,0,1,'2026-05-12 17:01:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:01:05',NULL),('731598d8-824e-4491-b094-389688f203cb','937a63fd-efdc-4a8f-b8f0-3920377aafeb','sekretariat',0,0,0,0,1,'2026-05-31 03:23:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:23:34',NULL),('7343c33e-9e41-4f37-be3d-b63fda4f9b91','001ec823-99d2-426a-bdc5-9b0a9a64111f','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('745c7408-81ab-4a9c-91fb-7d37446f5146','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','sekretariat',1,1,1,1,1,'2026-05-12 17:20:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:21:05','14b4fdd8-26dc-11ed-987d-0242ac110003'),('74a7a2fc-27ad-4582-b587-21bb8d50605e','bebc92b7-3c86-4ea4-a217-317bc889e2d1','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('75483339-c052-4ea8-8698-7ed0b4929da1','6d1a92b8-5320-4a44-af19-b8be1ecf140c','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('758c528e-207a-43b3-a793-79ea06c0a859','2d2305e3-d1fc-4a6f-ad10-fc0cbeb93ef5','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('76e8559f-b28c-41a6-bbd1-f2eecafd1f1c','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('77525145-d513-46c7-be02-78ce061b63d8','baee04f0-d50c-4b0c-998f-9df3e7e0f775','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('7917d09a-3416-4f6f-8fac-47622428229f','ab54f666-902f-4d17-9ce0-5e4e3d8cd58b','sekretariat',0,0,0,0,1,'2026-05-20 17:17:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-20 17:17:21',NULL),('7a589398-dbf6-45a2-b141-80bbf0507e76','dd58c036-f4d7-476b-948c-66928c903044','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('7b3e2bb5-dfc2-4885-9c7c-0e43d8baab78','d02e9d2f-7a1e-43e1-873c-0d1bc49474ab','sekretariat',0,0,0,0,1,'2026-05-21 18:15:24','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-21 18:15:24',NULL),('7d7935d8-40da-4c75-9eac-ba7ef2eab3b1','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('7eba3759-545a-498e-a087-22e11731d163','bebc92b7-3c86-4ea4-a217-317bc889e2d1','sekretariat',0,0,0,0,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:05',NULL),('7f08e439-b588-482b-8ec0-4e8874e901fd','9dd7693a-d396-4f5d-be56-a5437bbbfdba','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('8097cd4e-fac0-4b95-abed-dfd50f1e2b50','93e773ec-55e6-4410-b962-b8194473bb8a','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:16','14b4fdd8-26dc-11ed-987d-0242ac110003'),('81623ccd-7915-42b7-9980-6b22bac5ac6a','b14ca1bc-32e2-46bd-b267-20da76c8d2ff','operator',1,1,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:43:41','14b4fdd8-26dc-11ed-987d-0242ac110003'),('82144deb-c1f7-4879-afd1-f19af8614640','001ec823-99d2-426a-bdc5-9b0a9a64111f','operator',0,0,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:04',NULL),('829df481-a1d3-4c1e-adff-8d177753bd03','28c24a25-315e-4b5a-a1f0-d058cbbfdd80','sekretariat',0,0,0,0,1,'2026-05-31 03:23:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:23:34',NULL),('83430056-46c0-4a30-a439-9312b50b7338','ab54f666-902f-4d17-9ce0-5e4e3d8cd58b','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('836decd9-e4d1-449f-97eb-64b6ecf704b1','4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','operator',1,1,1,1,1,'2026-10-13 00:41:46','system','2026-10-13 00:41:46',NULL),('8566462d-f3bc-4bb2-8690-4aca9847b4f9','bc6e41b9-52a3-4a0e-a8b8-58a6d1f26edc','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('8b72f488-6337-4d59-8930-7226147c4d73','001ec823-99d2-426a-bdc5-9b0a9a64111f','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:18','14b4fdd8-26dc-11ed-987d-0242ac110003'),('8e78471d-b8b7-44aa-8c8f-ea113f23bb7c','28c24a25-315e-4b5a-a1f0-d058cbbfdd80','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('8efbfbfd-7b25-4603-aef7-faea16407114','b0d23231-2c0b-40fc-95ae-0de47223f381','sekretariat',0,0,0,0,1,'2026-05-31 03:23:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:23:34',NULL),('8f0b3d2a-1edb-42fb-a491-1ce5bf8405eb','00affd46-294a-4d4c-8f80-cab772ee21de','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('90ec1f03-8cda-46b3-8cf2-72a411026735','0c7ec526-ffac-4022-aa4c-cb589ee760f6','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('91de2e96-b4eb-48d4-8a10-efc3c20bb034','ceb0ba4b-05f4-4c9c-b17a-ba6cc82b49ed','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('96cc0fb0-601b-4eae-9b9a-2221fb6be82d','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','sekretariat',0,0,0,0,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:29:05','14b4fdd8-26dc-11ed-987d-0242ac110003'),('973b5080-cb3d-414b-ada8-93abc4f5ee38','b14ca1bc-32e2-46bd-b267-20da76c8d2ff','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('97dcf2f8-e614-4b00-82e4-0eb0f4c2a119','5540a4fa-2b4f-40c2-8594-f287d69a332e','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('983a75f0-5104-405d-9569-0feb33627ee2','84cdbf4b-06f8-43ba-a2a0-3b3300306106','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('9c99de3a-c4b8-42aa-9c03-60ec4be6f4dc','e29cba5d-21b4-4c1a-97fb-d1450d9f8eeb','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('9e81cd17-f4a1-460f-81a8-24bde45d30ab','bebc92b7-3c86-4ea4-a217-317bc889e2d1','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('a25edbd9-c606-400c-a1fc-0f3d40ed1d45','bebc92b7-3c86-4ea4-a217-317bc889e2d1','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('a384e419-a9f1-4423-9bf5-6d57fcb6bcce','49a01812-c127-4ecf-8012-fece65b37fec','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('a7af9a27-9ac9-49f4-80b8-21000b3537f5','bc6e41b9-52a3-4a0e-a8b8-58a6d1f26edc','sekretariat',0,0,0,0,1,'2026-05-21 18:15:24','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-21 18:15:24',NULL),('a8079640-21b4-4db3-8fc8-20046b306cf1','688948b6-4061-4ed7-b3da-2b6c6f342c6f','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:20','14b4fdd8-26dc-11ed-987d-0242ac110003'),('a8ca975a-92bf-4eec-a6d2-09ef4e079a7b','9dd7693a-d396-4f5d-be56-a5437bbbfdba','sekretariat',0,0,0,0,1,'2026-05-21 18:15:24','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-21 18:15:24',NULL),('a9829fc2-2c59-4191-af45-f8a2e281c780','90b9a9d4-0781-43ea-aa4f-2e253a951f8f','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('ab6f0b82-dc9e-4726-b5e6-6eb9cbfbfc20','80bf9ebf-468f-4b6e-94d7-6986833d8945','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('ae24b46d-5707-42a5-80fc-469dacd538d1','4cc50e33-f002-4e01-b992-bdc941f9b736','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('aeeeba63-1776-4406-a4c5-a0ccc896a1bd','3e618da9-2d61-49c6-b1aa-58552428b4e9','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('aef632c3-e9b1-4e9a-abc8-4d52e420268a','93fb3377-6ffb-45c6-a480-ff8669cf0c25','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('af2be259-d4ba-4331-9384-7053cf7ba5b8','2c74da7b-712e-4a81-ba97-ba3c6db152c9','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('b23f2c92-3297-4d55-bbfc-1ffb22a600eb','bc6e41b9-52a3-4a0e-a8b8-58a6d1f26edc','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('b3b815de-a8c1-42fa-a8e0-1e2562c7bc7e','88b02d87-cf23-4405-a755-f922c0516e4a','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('b51e55c6-8195-4503-95e4-6393c202b497','2e42a801-be34-4a6b-bac9-88b65dae6896','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('b5262acb-5aae-4824-8f9c-07e56b647be7','19f332a0-d9c9-4d43-b38d-2d935ae4becd','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('b56701ca-054d-4c42-93c4-d1ed45c328d7','e2301692-2a93-4474-9995-70394c85bd39','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('b64ffa87-9904-4473-870e-aba06b240f47','e2301692-2a93-4474-9995-70394c85bd39','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('b659f1f4-7a34-489d-b6b9-0e68b5c03ad6','dd58c036-f4d7-476b-948c-66928c903044','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('b6a5ca75-adeb-400e-b277-cf8842330041','001ec823-99d2-426a-bdc5-9b0a9a64111f','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('b6b0c480-c22e-40a3-a264-77f241797e8c','2de81513-4c7e-4eb3-81d0-af6cc021f030','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('ba04635c-23ac-458f-98a3-e48b5ea7eae1','11eec4d5-d096-4456-9039-21baf5ab627d','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('ba867ad5-00cc-49fb-ae8c-5a75311926f9','bc38079f-f6dd-456f-b433-1000801a2ef0','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('bbd539b8-2e49-4d70-a96c-ee07d03d6bcf','93e773ec-55e6-4410-b962-b8194473bb8a','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('bcd3dbc7-297e-4287-a238-bcd841cdfd9a','c49fe395-962b-4104-af4b-4afbeda79a32','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('bd088238-c63a-4d9e-9195-29737b2cd39c','80bf9ebf-468f-4b6e-94d7-6986833d8945','operator',1,1,0,0,1,'2026-05-10 07:16:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:43:38','14b4fdd8-26dc-11ed-987d-0242ac110003'),('bd11e3c5-70d9-4c1a-a048-3007cb49e48e','00affd46-294a-4d4c-8f80-cab772ee21de','sekretariat',0,0,0,0,1,'2026-05-31 03:23:34','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-31 03:23:34',NULL),('bd978665-fa1a-4db5-9658-16f71614872b','7bc00935-91d3-4328-94ee-af16b8a606d1','sekretariat',1,1,1,1,1,'2026-05-12 17:20:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:20:55','14b4fdd8-26dc-11ed-987d-0242ac110003'),('bec4cb36-ed9a-4242-85d5-b5d93665942c','12a620a0-9a91-4179-a8a2-973245d7b544','sekretariat',0,0,0,0,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:21:59','14b4fdd8-26dc-11ed-987d-0242ac110003'),('bff7dfcf-1f6d-413e-8e08-d72a3334fb7c','5d4047da-1763-4db3-8cc8-5deffe832de6','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('c65f5482-eb90-4db5-acb7-1dbc708fdb9e','105d3d35-3b58-4b6b-b860-ac4b02d6ea37','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:21','14b4fdd8-26dc-11ed-987d-0242ac110003'),('c917e854-7986-4388-9e79-adead5c5d6a0','5c0def1e-da58-46fc-9a8f-df53e459d73b','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('cd245c7b-d295-422f-bf03-e5acdbaa432b','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('cdf155f9-7720-411b-bc15-c5bcfdf9df24','88b02d87-cf23-4405-a755-f922c0516e4a','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('cedb6076-a486-4299-80ef-9178ab452ba3','2c74da7b-712e-4a81-ba97-ba3c6db152c9','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:19','14b4fdd8-26dc-11ed-987d-0242ac110003'),('cf93bdd1-8a18-4039-8095-5722734e67e8','12a620a0-9a91-4179-a8a2-973245d7b544','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('d106b507-3f73-44ad-8e1d-134a267df261','bc38079f-f6dd-456f-b433-1000801a2ef0','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:20','14b4fdd8-26dc-11ed-987d-0242ac110003'),('d45c7dac-50a0-4248-9c32-cca1ae977224','937a63fd-efdc-4a8f-b8f0-3920377aafeb','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('d4af8fb9-94ca-4d29-b7a3-9464ca1924a1','c49fe395-962b-4104-af4b-4afbeda79a32','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('d68bd776-87f2-4c02-875e-0fccab234f25','5d4047da-1763-4db3-8cc8-5deffe832de6','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('d6dd2afc-1be3-44d8-964a-0cc9ba339b07','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','operator',0,0,0,0,1,'2026-05-09 23:26:00','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:16:10','14b4fdd8-26dc-11ed-987d-0242ac110003'),('d70fb6ea-8833-4df7-96e2-c114e4ff791e','baee04f0-d50c-4b0c-998f-9df3e7e0f775','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:22','14b4fdd8-26dc-11ed-987d-0242ac110003'),('d78f80e3-2ed8-4c40-9161-935d3f02b3fa','e29cba5d-21b4-4c1a-97fb-d1450d9f8eeb','operator',0,0,0,0,1,'2026-05-10 07:43:30','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:43:30',NULL),('d7955297-5588-494a-bd5d-07a87e00dd0e','4f9fccdf-503b-4cff-9d3c-5803bc9e67bb','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('d7a4118e-0edc-48de-8886-8a494c0a9730','3ee6f1ab-9f85-4a2c-84f9-234dcd69b5ec','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('d7b9f021-6af3-4e76-b2f0-d7611a3522ac','6ac4684f-3ddf-4c5c-9087-a00335e9a60e','sekretariat',0,0,0,0,1,'2026-05-12 17:20:45','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-12 17:20:45',NULL),('dbac2deb-3e92-4960-8db0-f9698b424f79','b0d23231-2c0b-40fc-95ae-0de47223f381','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('dc7b2b28-c98d-468d-94aa-cf365f4099d7','5d4047da-1763-4db3-8cc8-5deffe832de6','sekretariat',0,0,0,0,1,'2026-05-20 17:17:21','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-20 17:17:21',NULL),('dcb75aa6-c50c-4722-9d66-64a3bb8edf6f','80bf9ebf-468f-4b6e-94d7-6986833d8945','sekretariat',1,1,1,1,1,'2026-05-10 07:17:05','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-10 07:17:16','14b4fdd8-26dc-11ed-987d-0242ac110003'),('de873597-eaca-4f8d-abfb-0fc6a41a3131','4cc50e33-f002-4e01-b992-bdc941f9b736','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('e1918325-c31f-4cde-85e8-77161b3f2968','b14ca1bc-32e2-46bd-b267-20da76c8d2ff','super-admin',1,1,1,1,1,'2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:17:43','14b4fdd8-26dc-11ed-987d-0242ac110003'),('e2816422-6cf7-49dd-9644-09e41dc6656d','f785844b-c0d7-4c15-ae1e-8e571a78ceb5','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003'),('e624035f-4b60-44b5-92f5-ea63cc8d222f','bc38079f-f6dd-456f-b433-1000801a2ef0','09bb73a6-0f7f-4e6b-9523-ebf6f3399a3c',0,0,0,0,1,'2026-10-07 00:17:15','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:17:15',NULL),('ea3cfe55-04c3-481c-add0-bf38211a8e6e','dd58c036-f4d7-476b-948c-66928c903044','sekretariat',0,0,0,0,1,'2026-05-21 18:15:24','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-05-21 18:15:24',NULL),('eacb67c4-b1d1-487b-aa87-767ebe325655','d02e9d2f-7a1e-43e1-873c-0d1bc49474ab','security',0,0,0,0,1,'2026-10-07 00:19:29','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-07 00:19:29',NULL),('fd808322-17a5-4fb7-9a7d-b6c3ab4b694a','80bf9ebf-468f-4b6e-94d7-6986833d8945','finance',1,1,1,0,1,'2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-25 17:47:36','14b4fdd8-26dc-11ed-987d-0242ac110003'),('fd9b0f85-dc6e-4b82-8198-e6eacb903e53','12a620a0-9a91-4179-a8a2-973245d7b544','efb36cde-043c-4818-a532-8ec907fbc2ca',1,1,1,1,1,'2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-10-31 20:21:28','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_module_access` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_news`
--

DROP TABLE IF EXISTS `t_news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_news` (
  `id` varchar(36) NOT NULL,
  `slug` varchar(300) DEFAULT NULL,
  `meta_description` text,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `image_description` text,
  `image_large` text,
  `image_small` text,
  `file` text,
  `news_datetime` datetime DEFAULT NULL,
  `redirect_to` text,
  `location` text,
  `show_as_banner` tinyint DEFAULT '0',
  `total_views` double DEFAULT '0',
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_news_slug_index` (`slug`),
  KEY `t_news_published_at_index` (`published_at`),
  KEY `t_news_published_by_index` (`published_by`),
  KEY `t_news_is_active_index` (`is_active`),
  KEY `t_news_created_at_index` (`created_at`),
  KEY `t_news_created_by_index` (`created_by`),
  KEY `t_news_updated_at_index` (`updated_at`),
  KEY `t_news_updated_by_index` (`updated_by`),
  KEY `t_news_banner_index` (`show_as_banner`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_news`
--

LOCK TABLES `t_news` WRITE;
/*!40000 ALTER TABLE `t_news` DISABLE KEYS */;
INSERT INTO `t_news` VALUES ('1459526c-54ac-4be4-844f-5d7e6ca04c3b','aaa','isuzu jakata','aaa','ssaaa','<p>aaakkalmmalm&nbsp;</p>','aaakk','http://localhost:8000/assets/images/news/a5bbc0f6-8a8a-4ef4-a061-beabaf8d4d69.jpg','http://localhost:8000/assets/images/news/0f0a0e75-940a-4deb-934c-5031d8bb00f5.jpg',NULL,'2026-12-06 04:44:00',NULL,NULL,1,0,1,'2026-12-06 04:44:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 21:45:12','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 21:45:12',NULL);
/*!40000 ALTER TABLE `t_news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_page`
--

DROP TABLE IF EXISTS `t_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_page` (
  `id` varchar(36) NOT NULL,
  `slug` varchar(300) DEFAULT NULL,
  `layout` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT 'page,grid,table',
  `meta_description` text,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `background` text,
  `resource_class` text,
  `is_published` tinyint DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `published_by` varchar(36) DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_page_slug_index` (`slug`),
  KEY `t_page_published_at_index` (`published_at`),
  KEY `t_page_published_by_index` (`published_by`),
  KEY `t_page_is_active_index` (`is_active`),
  KEY `t_page_created_at_index` (`created_at`),
  KEY `t_page_created_by_index` (`created_by`),
  KEY `t_page_updated_at_index` (`updated_at`),
  KEY `t_page_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_page`
--

LOCK TABLES `t_page` WRITE;
/*!40000 ALTER TABLE `t_page` DISABLE KEYS */;
INSERT INTO `t_page` VALUES ('06516ead-0d46-4e22-9283-1df4c3fc0521','tws','default','saa','tws','aa','<p>saa</p>',NULL,'TestingController1',1,'2026-12-06 05:05:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 22:06:04','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 22:06:04',NULL),('2d2f9f04-fea2-41c4-bfbf-44c4304373e4','home','default','ss','Home','Home','<p>Isuzu Jakarta</p>',NULL,'HomeController@index',1,'2026-12-06 02:41:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 19:42:35','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 21:54:49','14b4fdd8-26dc-11ed-987d-0242ac110003'),('7d076690-f8f6-401c-a275-4c9bc42e3869','produk','default','Pilihan produk isuzu','Produk','Produk Isuzu',NULL,'http://localhost:8000/assets/images/background/a8ad5b87-dcff-4ac1-ab92-04a92e87fe15.jpeg','FEProductController',1,'2026-12-06 02:59:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',1,'2026-12-05 20:03:03','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 22:03:57','14b4fdd8-26dc-11ed-987d-0242ac110003'),('9a0aa0ff-26db-4086-b129-97ad1e67794d','tess','default','aaa','tess','tss','<p>aaa</p>','http://localhost:8000/assets/images/background/c989c15b-7dc9-41df-ab3d-1ba5b9e1058f.png','tesController',1,'2026-12-05 21:14:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',0,'2026-12-05 14:15:26','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 19:59:02','14b4fdd8-26dc-11ed-987d-0242ac110003'),('c0a35593-9f23-4083-8a54-117dc7330cf9','tes','okee','saaa','tes','tess','<p>aaa aal</p>','http://localhost:8000/assets/images/background/27ceacac-aa9d-42cd-9554-cb70fc99c727.jpeg',NULL,1,'2026-12-05 20:46:00','14b4fdd8-26dc-11ed-987d-0242ac110003','admin',0,'2026-12-05 02:03:16','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 19:59:04','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_page_content`
--

DROP TABLE IF EXISTS `t_page_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_page_content` (
  `id` varchar(36) NOT NULL,
  `t_content_id` varchar(36) NOT NULL,
  `t_page_id` varchar(36) NOT NULL,
  `sort_number` tinyint DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_page_content_tci_index` (`t_content_id`),
  KEY `t_page_content_tpi_index` (`t_page_id`),
  KEY `t_page_content_sort_number_index` (`sort_number`),
  KEY `t_page_content_is_active_index` (`is_active`),
  KEY `t_page_content_created_at_index` (`created_at`),
  KEY `t_page_content_created_by_index` (`created_by`),
  KEY `t_page_content_updated_at_index` (`updated_at`),
  KEY `t_page_content_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_page_content`
--

LOCK TABLES `t_page_content` WRITE;
/*!40000 ALTER TABLE `t_page_content` DISABLE KEYS */;
/*!40000 ALTER TABLE `t_page_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_product_application`
--

DROP TABLE IF EXISTS `t_product_application`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_product_application` (
  `id` varchar(36) NOT NULL,
  `m_product_id` varchar(36) DEFAULT NULL,
  `product_application_name` varchar(200) DEFAULT NULL,
  `product_application_code` varchar(25) DEFAULT NULL,
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tpa_m_product_id_index` (`m_product_id`),
  KEY `tpa_product_application_name_index` (`product_application_name`),
  KEY `tpa_product_application_code_index` (`product_application_code`),
  KEY `tpa_is_active_index` (`is_active`),
  KEY `tpa_created_at_index` (`created_at`),
  KEY `tpa_created_by_index` (`created_by`),
  KEY `tpa_product_updated_at_index` (`updated_at`),
  KEY `tpa_product_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_product_application`
--

LOCK TABLES `t_product_application` WRITE;
/*!40000 ALTER TABLE `t_product_application` DISABLE KEYS */;
INSERT INTO `t_product_application` VALUES ('08f9d844-fd6c-4fdd-9188-9939095d47ef','289b50da-8325-4c6b-b156-aceccecdaaff','Wingbox','product_application_5',1,'2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003'),('24bd4e7d-23d0-4e41-8e2f-9a311749a5fc','3a00155d-ed1c-4869-af38-b02716fb30d5','Bak (Besi/Kayu/Drop Side)','product_application_2',1,'2026-11-19 19:29:03','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 19:29:03','14b4fdd8-26dc-11ed-987d-0242ac110003'),('5ecd6134-3c84-4ec0-b60c-14a1c7f3b802','7171927b-d118-42a7-881b-e5782d828a8f','Bak (Besi/Kayu/Drop Side)','product_application_2',1,'2026-11-19 00:41:15',NULL,'2026-11-19 00:41:15',NULL),('be09bf0a-81c2-43e8-9659-7fec8682b176','289b50da-8325-4c6b-b156-aceccecdaaff','Bak (Besi/Kayu/Drop Side)','product_application_2',1,'2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003'),('c9ed2e52-5646-4843-9833-1bdd894712f2','7171927b-d118-42a7-881b-e5782d828a8f','Box (Besi/Aluminium)','product_application_1',1,'2026-11-19 00:41:15',NULL,'2026-11-19 00:41:15',NULL),('f2dd9279-7b88-4a48-8ce7-c17112d16859','289b50da-8325-4c6b-b156-aceccecdaaff','Box (Besi/Aluminium)','product_application_1',1,'2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-11-19 02:44:11','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_product_application` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_testimonial`
--

DROP TABLE IF EXISTS `t_testimonial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_testimonial` (
  `id` varchar(36) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `occupation` varchar(200) DEFAULT NULL,
  `sort_number` int DEFAULT '0',
  `description` text,
  `image` text,
  `is_published` tinyint DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `published_by_name` varchar(200) DEFAULT NULL,
  `is_active` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_testimonial_is_published_index` (`is_published`),
  KEY `t_testimonial_is_active_index` (`is_active`),
  KEY `t_testimonial_created_at_index` (`created_at`),
  KEY `t_testimonial_created_by_index` (`created_by`),
  KEY `t_testimonial_updated_at_index` (`updated_at`),
  KEY `t_testimonial_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_testimonial`
--

LOCK TABLES `t_testimonial` WRITE;
/*!40000 ALTER TABLE `t_testimonial` DISABLE KEYS */;
INSERT INTO `t_testimonial` VALUES ('00ea05d9-9b52-4554-a751-04efe7f8ff5c','Test testimobi','tess',1,'tess','http://localhost:8000/assets/images/testimonial/9cfbd4cc-92ba-4138-bd30-db423a5b339a.jpg',1,'2026-12-06 03:54:00','admin',1,'2026-12-05 20:55:07','14b4fdd8-26dc-11ed-987d-0242ac110003','2026-12-05 20:56:21','14b4fdd8-26dc-11ed-987d-0242ac110003');
/*!40000 ALTER TABLE `t_testimonial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `t_upload`
--

DROP TABLE IF EXISTS `t_upload`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `t_upload` (
  `id` varchar(36) NOT NULL,
  `m_upload_setup_id` varchar(36) DEFAULT NULL,
  `m_module_id` varchar(36) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `path` text,
  `type` varchar(255) DEFAULT NULL COMMENT 'picture /file/ audio / video',
  `file_source` text,
  `is_external_storage` tinyint DEFAULT '0',
  `is_temporary` tinyint DEFAULT '0',
  `is_active` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(36) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` varchar(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `t_upload_m_upload_setup_id_index` (`m_upload_setup_id`),
  KEY `t_upload_m_module_id_index` (`m_module_id`),
  KEY `t_upload_name_index` (`name`),
  KEY `t_upload_type_index` (`type`),
  KEY `t_upload_temporary_index` (`is_temporary`),
  KEY `t_upload_is_active_index` (`is_active`),
  KEY `t_upload_created_at_index` (`created_at`),
  KEY `t_upload_created_by_index` (`created_by`),
  KEY `t_upload_updated_at_index` (`updated_at`),
  KEY `t_upload_updated_by_index` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `t_upload`
--

LOCK TABLES `t_upload` WRITE;
/*!40000 ALTER TABLE `t_upload` DISABLE KEYS */;
INSERT INTO `t_upload` VALUES ('05265007-3e4f-424d-9f9b-c3b536d3e00a','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/05265007-3e4f-424d-9f9b-c3b536d3e00a.jpg','jpg','http://localhost:8000/assets/image/product/05265007-3e4f-424d-9f9b-c3b536d3e00a.jpg',0,0,1,'2026-11-18 19:57:53','system','2026-11-18 20:00:33',NULL),('0b569bf8-a5ca-4189-b338-fba414f486fd','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/0b569bf8-a5ca-4189-b338-fba414f486fd.jpg','jpg','http://localhost:8000/assets/image/product/0b569bf8-a5ca-4189-b338-fba414f486fd.jpg',0,0,1,'2026-11-18 19:58:25','system','2026-11-18 20:00:33',NULL),('0d4efbb2-f3ad-472a-938e-fd747f6e4566','947f593f-ca89-11ec-8b5b-57bc027242e9','content','file','assets/files/content/0d4efbb2-f3ad-472a-938e-fd747f6e4566.pdf','pdf','http://localhost:8000/assets/files/content/0d4efbb2-f3ad-472a-938e-fd747f6e4566.pdf',0,0,1,'2026-12-05 22:44:39','system','2026-12-05 22:44:45',NULL),('0f0a0e75-940a-4deb-934c-5031d8bb00f5','305f592f-ca87-11ec-8b5b-57bc027242e7','news','image_small','assets/images/news/0f0a0e75-940a-4deb-934c-5031d8bb00f5.jpg','jpg','http://localhost:8000/assets/images/news/0f0a0e75-940a-4deb-934c-5031d8bb00f5.jpg',0,0,1,'2026-12-05 21:45:07','system','2026-12-05 21:45:12',NULL),('23e64f07-a355-4532-bd7c-53d2dec21f44','270f591g-ca87-11ec-8b5b-57bc027242e7','content','image_small','assets/video/content/tmp_23e64f07-a355-4532-bd7c-53d2dec21f44.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/video/content/tmp_23e64f07-a355-4532-bd7c-53d2dec21f44.jpg',1,1,1,'2026-12-05 22:40:10','system','2026-12-05 22:40:10',NULL),('27ceacac-aa9d-42cd-9554-cb70fc99c727','110f592f-ca87-11ec-8b5b-57bc027242e7','page','background','assets/images/background/27ceacac-aa9d-42cd-9554-cb70fc99c727.jpeg','jpeg','http://localhost:8000/assets/images/background/27ceacac-aa9d-42cd-9554-cb70fc99c727.jpeg',0,0,1,'2026-12-05 13:49:31','system','2026-12-05 13:49:36',NULL),('2922b138-137a-4340-b861-6a37c77bf9ed','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/2922b138-137a-4340-b861-6a37c77bf9ed.jpg','jpg','http://localhost:8000/assets/images/user/2922b138-137a-4340-b861-6a37c77bf9ed.jpg',0,0,1,'2026-11-01 18:33:17','system','2026-11-01 18:33:45',NULL),('30330b21-f20d-48d1-a3c2-0f7355e828d5','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/30330b21-f20d-48d1-a3c2-0f7355e828d5.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/30330b21-f20d-48d1-a3c2-0f7355e828d5.jpg',1,0,1,'2026-11-02 17:07:34','system','2026-11-02 17:08:53',NULL),('3757d00d-f991-4244-a0cf-29094142e793','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_3757d00d-f991-4244-a0cf-29094142e793.jpg','jpg','http://localhost:8000/assets/image/product/tmp_3757d00d-f991-4244-a0cf-29094142e793.jpg',0,1,1,'2026-11-19 19:14:00','system','2026-11-19 19:14:00',NULL),('3a39bec4-b0f1-44b7-a384-83872b182508','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_3a39bec4-b0f1-44b7-a384-83872b182508.jpg','jpg','http://localhost:8000/assets/image/product/tmp_3a39bec4-b0f1-44b7-a384-83872b182508.jpg',0,1,1,'2026-11-19 02:24:57','system','2026-11-19 02:24:57',NULL),('440eb86e-e841-4015-827e-1bdf31c3bfeb','272f591f-ca87-11ec-8b5b-57bc027242e7','client','image_large','assets/images/client/tmp_440eb86e-e841-4015-827e-1bdf31c3bfeb.png','png','http://localhost:8000/assets/images/client/tmp_440eb86e-e841-4015-827e-1bdf31c3bfeb.png',0,1,1,'2026-12-05 20:31:56','system','2026-12-05 20:31:56',NULL),('5545787b-bd40-4b11-9418-ad53f48b28b6','114f592f-ca87-11ec-8b5b-57bc027242e7','brochure','file','assets/images/book/5545787b-bd40-4b11-9418-ad53f48b28b6.pdf','pdf','http://localhost:8000/assets/images/book/5545787b-bd40-4b11-9418-ad53f48b28b6.pdf',0,0,1,'2026-12-01 17:30:58','system','2026-12-01 17:31:01',NULL),('578205a4-2b69-4ac2-b5a1-c0824ae6a13c','273f591f-ca87-11ec-8b5b-57bc027242e7','client','image_small','assets/images/client/tmp_578205a4-2b69-4ac2-b5a1-c0824ae6a13c.png','png','http://localhost:8000/assets/images/client/tmp_578205a4-2b69-4ac2-b5a1-c0824ae6a13c.png',0,1,1,'2026-12-05 20:36:59','system','2026-12-05 20:36:59',NULL),('622744cb-9250-4be8-95cd-3345a8a04944','8986372e-e829-11ef-ae80-325096b39f47','product','file','assets/file/product/622744cb-9250-4be8-95cd-3345a8a04944.xlsx','xlsx','https://nos.wjv-1.neo.id/gsa-prod/assets/file/product/622744cb-9250-4be8-95cd-3345a8a04944.xlsx',1,0,1,'2026-11-18 19:58:44','system','2026-11-18 20:00:34',NULL),('73bd31cd-8457-4c47-b7a4-01e5f2324af1','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/73bd31cd-8457-4c47-b7a4-01e5f2324af1.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/73bd31cd-8457-4c47-b7a4-01e5f2324af1.jpg',1,0,1,'2026-11-02 17:05:47','system','2026-11-02 17:05:55',NULL),('76c522e7-3614-493f-8612-db2822104472','110f592f-ca87-11ec-8b5b-57bc027242e7','page','background','assets/images/background/76c522e7-3614-493f-8612-db2822104472.png','png','http://localhost:8000/assets/images/background/76c522e7-3614-493f-8612-db2822104472.png',0,0,1,'2026-12-05 02:03:12','system','2026-12-05 02:03:16',NULL),('7c37fb67-833d-48e7-843c-9b0848b656e9','272f591f-ca87-11ec-8b5b-57bc027242e7','client','image_large','assets/images/client/tmp_7c37fb67-833d-48e7-843c-9b0848b656e9.png','png','http://localhost:8000/assets/images/client/tmp_7c37fb67-833d-48e7-843c-9b0848b656e9.png',0,1,1,'2026-12-05 20:36:56','system','2026-12-05 20:36:56',NULL),('82a05cb6-5009-446a-a8fd-9c0e2956e933','926f593f-ca89-11ec-8b5b-57bc027242e9','base-setup','secondary_image_src','assets/images/global/82a05cb6-5009-446a-a8fd-9c0e2956e933.png','png','http://localhost:8000/assets/images/global/82a05cb6-5009-446a-a8fd-9c0e2956e933.png',0,0,1,'2026-11-16 17:53:59','system','2026-11-16 17:54:11',NULL),('8a9393f0-175b-487f-9b45-d7b690ea89c4','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_8a9393f0-175b-487f-9b45-d7b690ea89c4.jpg','jpg','http://localhost:8000/assets/image/product/tmp_8a9393f0-175b-487f-9b45-d7b690ea89c4.jpg',0,1,1,'2026-11-19 02:25:29','system','2026-11-19 02:25:29',NULL),('92de4f96-5748-43a6-9cbc-4172d4d94d61','114f592f-ca87-11ec-8b5b-57bc027242e7','brochure','file','assets/images/book/92de4f96-5748-43a6-9cbc-4172d4d94d61.pdf','pdf','http://localhost:8000/assets/images/book/92de4f96-5748-43a6-9cbc-4172d4d94d61.pdf',0,0,1,'2026-12-01 17:20:01','system','2026-12-01 17:20:03',NULL),('958af860-893a-4011-a52f-984e7e373d1f','916f593f-ca86-11ec-8b5b-57bc027242e8','base-setup','primary_image_src','assets/images/global/tmp_958af860-893a-4011-a52f-984e7e373d1f.jpg','jpg','http://localhost:8000/assets/images/global/tmp_958af860-893a-4011-a52f-984e7e373d1f.jpg',0,1,1,'2026-11-16 17:52:35','system','2026-11-16 17:52:35',NULL),('9beca720-74f1-43f1-a340-a7ed759a7f4b','114f592f-ca87-11ec-8b5b-57bc027242e7','brochure','file','assets/images/book/9beca720-74f1-43f1-a340-a7ed759a7f4b.pdf','pdf','http://localhost:8000/assets/images/book/9beca720-74f1-43f1-a340-a7ed759a7f4b.pdf',0,0,1,'2026-12-01 17:19:24','system','2026-12-01 17:19:31',NULL),('9cfbd4cc-92ba-4138-bd30-db423a5b339a','295f591f-ca87-11ec-8b5b-57bc027242e7','testimonial','image','assets/images/testimonial/9cfbd4cc-92ba-4138-bd30-db423a5b339a.jpg','jpg','http://localhost:8000/assets/images/testimonial/9cfbd4cc-92ba-4138-bd30-db423a5b339a.jpg',0,0,1,'2026-12-05 20:54:53','system','2026-12-05 20:55:07',NULL),('9d36c8a6-5f3d-441a-a0f1-dd25119a6ac7','270f591f-ca87-11ec-8b5b-57bc027242e7','content','image_large','assets/images/content/tmp_9d36c8a6-5f3d-441a-a0f1-dd25119a6ac7.jpg','jpg','http://localhost:8000/assets/images/content/tmp_9d36c8a6-5f3d-441a-a0f1-dd25119a6ac7.jpg',0,1,1,'2026-12-05 22:42:26','system','2026-12-05 22:42:26',NULL),('9f3c10a9-6906-40d5-9b5b-8a7f1b106a1b','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/9f3c10a9-6906-40d5-9b5b-8a7f1b106a1b.jpg','jpg','http://localhost:8000/assets/image/product/9f3c10a9-6906-40d5-9b5b-8a7f1b106a1b.jpg',0,0,1,'2026-11-18 19:58:02','system','2026-11-18 20:00:33',NULL),('a47e1ec4-42f6-4c11-9b84-64b3d92f6a87','270f591g-ca87-11ec-8b5b-57bc027242e7','content','image_small','assets/images/content/tmp_a47e1ec4-42f6-4c11-9b84-64b3d92f6a87.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/content/tmp_a47e1ec4-42f6-4c11-9b84-64b3d92f6a87.jpg',1,1,1,'2026-12-05 22:42:32','system','2026-12-05 22:42:32',NULL),('a5bbc0f6-8a8a-4ef4-a061-beabaf8d4d69','615f592f-ca87-11ec-8b5b-57bc027242e7','news','image_large','assets/images/news/a5bbc0f6-8a8a-4ef4-a061-beabaf8d4d69.jpg','jpg','http://localhost:8000/assets/images/news/a5bbc0f6-8a8a-4ef4-a061-beabaf8d4d69.jpg',0,0,1,'2026-12-05 21:44:54','system','2026-12-05 21:45:12',NULL),('a8ad5b87-dcff-4ac1-ab92-04a92e87fe15','110f592f-ca87-11ec-8b5b-57bc027242e7','page','background','assets/images/background/a8ad5b87-dcff-4ac1-ab92-04a92e87fe15.jpeg','jpeg','http://localhost:8000/assets/images/background/a8ad5b87-dcff-4ac1-ab92-04a92e87fe15.jpeg',0,0,1,'2026-12-05 20:02:47','system','2026-12-05 20:03:03',NULL),('a9d604e4-476f-4029-ad16-69d8a156c50e','114f592f-ca87-11ec-8b5b-57bc027242e7','brochure','file','assets/images/book/a9d604e4-476f-4029-ad16-69d8a156c50e.pdf','pdf','http://localhost:8000/assets/images/book/a9d604e4-476f-4029-ad16-69d8a156c50e.pdf',0,0,1,'2026-12-01 17:33:10','system','2026-12-01 17:33:11',NULL),('acfb70fa-f996-4a68-96fc-26f3803abe21','273f591f-ca87-11ec-8b5b-57bc027242e7','client','image_small','assets/images/client/tmp_acfb70fa-f996-4a68-96fc-26f3803abe21.png','png','http://localhost:8000/assets/images/client/tmp_acfb70fa-f996-4a68-96fc-26f3803abe21.png',0,1,1,'2026-12-05 20:31:59','system','2026-12-05 20:31:59',NULL),('ad87c748-aaf5-4adc-b0a8-e4975fa61560','270f591g-ca87-11ec-8b5b-57bc027242e7','content','image_small','assets/images/content/ad87c748-aaf5-4adc-b0a8-e4975fa61560.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/content/ad87c748-aaf5-4adc-b0a8-e4975fa61560.jpg',1,0,1,'2026-12-05 22:44:35','system','2026-12-05 22:44:45',NULL),('b5e25d37-3e68-4ff4-be11-4c38efa27670','916f593f-ca86-11ec-8b5b-57bc027242e8','base-setup','primary_image_src','assets/images/global/b5e25d37-3e68-4ff4-be11-4c38efa27670.png','png','http://localhost:8000/assets/images/global/b5e25d37-3e68-4ff4-be11-4c38efa27670.png',0,0,1,'2026-11-16 17:53:16','system','2026-11-16 17:54:11',NULL),('bd219d2f-7411-4bf9-9320-00b1a922a430','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/bd219d2f-7411-4bf9-9320-00b1a922a430.jpg','jpg','http://localhost:8000/assets/images/user/bd219d2f-7411-4bf9-9320-00b1a922a430.jpg',0,0,1,'2026-11-02 16:52:29','system','2026-11-02 16:55:23',NULL),('c2864e7b-2679-4cba-8509-b7b1b4d6151d','270f591f-ca87-11ec-8b5b-57bc027242e7','content','image_large','assets/images/content/c2864e7b-2679-4cba-8509-b7b1b4d6151d.jpg','jpg','http://localhost:8000/assets/images/content/c2864e7b-2679-4cba-8509-b7b1b4d6151d.jpg',0,0,1,'2026-12-05 22:44:30','system','2026-12-05 22:44:45',NULL),('c989c15b-7dc9-41df-ab3d-1ba5b9e1058f','110f592f-ca87-11ec-8b5b-57bc027242e7','page','background','assets/images/background/c989c15b-7dc9-41df-ab3d-1ba5b9e1058f.png','png','http://localhost:8000/assets/images/background/c989c15b-7dc9-41df-ab3d-1ba5b9e1058f.png',0,0,1,'2026-12-05 14:15:24','system','2026-12-05 14:15:26',NULL),('ceb52bd5-804b-4939-b6f9-b8eb84adc998','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/tmp_ceb52bd5-804b-4939-b6f9-b8eb84adc998.jpg','jpg','http://localhost/assets/images/user/tmp_ceb52bd5-804b-4939-b6f9-b8eb84adc998.jpg',0,1,1,'2026-11-01 17:50:52','system','2026-11-01 17:50:52',NULL),('d000902f-c6bf-4552-8fad-0f170200ac4c','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_d000902f-c6bf-4552-8fad-0f170200ac4c.jpg','jpg','http://localhost:8000/assets/image/product/tmp_d000902f-c6bf-4552-8fad-0f170200ac4c.jpg',0,1,1,'2026-11-19 19:25:21','system','2026-11-19 19:25:21',NULL),('d5375494-0f6f-437d-83e7-3b2e736f6e6a','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_d5375494-0f6f-437d-83e7-3b2e736f6e6a.jpg','jpg','http://localhost:8000/assets/image/product/tmp_d5375494-0f6f-437d-83e7-3b2e736f6e6a.jpg',0,1,1,'2026-11-19 02:31:52','system','2026-11-19 02:31:52',NULL),('e0e58749-80f0-497b-b57c-82eae5f4c810','914f593f-ca87-11ec-8b5b-57bc027242e7','banner','image_large','assets/image/banner/e0e58749-80f0-497b-b57c-82eae5f4c810.jpg','jpg','http://localhost:8000/assets/image/banner/e0e58749-80f0-497b-b57c-82eae5f4c810.jpg',0,0,1,'2026-12-05 21:11:38','system','2026-12-05 21:11:40',NULL),('e1ec16cc-62b5-42f0-9fa3-f1a39db88ebf','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/e1ec16cc-62b5-42f0-9fa3-f1a39db88ebf.jpg','jpg','http://localhost:8000/assets/image/product/e1ec16cc-62b5-42f0-9fa3-f1a39db88ebf.jpg',0,0,1,'2026-11-18 19:58:14','system','2026-11-18 20:00:33',NULL),('e4a90882-46d5-423f-a188-4f1b35a42306','99fd8cdc-9368-4e2f-8aef-89fb15b6eaad','user','image_src','assets/images/user/e4a90882-46d5-423f-a188-4f1b35a42306.jpg','jpg','https://nos.wjv-1.neo.id/gsa-prod/assets/images/user/e4a90882-46d5-423f-a188-4f1b35a42306.jpg',1,0,1,'2026-11-02 17:10:46','system','2026-11-02 17:10:49',NULL),('e7ccd13e-933e-48e8-900f-1aee05ca7521','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_e7ccd13e-933e-48e8-900f-1aee05ca7521.jpg','jpg','http://localhost:8000/assets/image/product/tmp_e7ccd13e-933e-48e8-900f-1aee05ca7521.jpg',0,1,1,'2026-11-19 19:14:08','system','2026-11-19 19:14:08',NULL),('ea55b56d-aff0-469b-a0e2-cd9e408ca312','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_ea55b56d-aff0-469b-a0e2-cd9e408ca312.jpg','jpg','http://localhost:8000/assets/image/product/tmp_ea55b56d-aff0-469b-a0e2-cd9e408ca312.jpg',0,1,1,'2026-11-19 02:25:12','system','2026-11-19 02:25:12',NULL),('eb999937-e956-4ff5-8149-b701d804d18a','465f592f-ca87-11ec-8b5b-57bc027242e7','product','image','assets/image/product/tmp_eb999937-e956-4ff5-8149-b701d804d18a.jpg','jpg','http://localhost:8000/assets/image/product/tmp_eb999937-e956-4ff5-8149-b701d804d18a.jpg',0,1,1,'2026-11-19 02:24:48','system','2026-11-19 02:24:48',NULL),('f8d6d6ad-a2c1-4134-b58d-ebbc6c5c0951','916f593f-ca89-11ec-8b5b-57bc027242e9','base-setup','x_icon_src','assets/images/global/f8d6d6ad-a2c1-4134-b58d-ebbc6c5c0951.jpg','jpg','http://localhost:8000/assets/images/global/f8d6d6ad-a2c1-4134-b58d-ebbc6c5c0951.jpg',0,0,1,'2026-11-16 17:55:15','system','2026-11-16 17:55:19',NULL);
/*!40000 ALTER TABLE `t_upload` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'isuzu'
--
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 20:30:20
