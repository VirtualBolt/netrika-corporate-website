/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-11.8.9-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: gateway01.ap-northeast-1.prod.aws.tidbcloud.com    Database: netrika
-- ------------------------------------------------------
-- Server version	8.0.11-TiDB-v8.5.3-serverless

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `admins_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES
(1,'admin','Netrika Administrator','$2y$12$5IpqdFBNIazQsnEg/J4jb.JKqYcQ7Y362tSMw8NjjnLsFaahotHQO','BQpYyY59R0z4y7y198JaDP5yibnHXustZJpJ1dnVnDkwOYDk97n6QW3Ij2tH','2026-12-18 18:48:54','2026-12-18 18:48:54');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `contact_messages_service_id_foreign` (`service_id`),
  KEY `contact_messages_is_read_index` (`is_read`),
  CONSTRAINT `contact_messages_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES
(1,'Test User','test@netrika.com','9999999999',NULL,'General Consultation','Testing contact form to TiDB Cloud','127.0.0.1',1,'2026-12-18 18:51:44','2026-12-18 18:57:06'),
(2,'harshraj dixit','arctickart.official@gmail.com','06299541314',2,'Risk & Compliance','hiii gfdcty ytfty htfy yty','127.0.0.1',1,'2026-12-18 19:01:33','2026-12-18 19:03:06');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=135673;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026_01_01_000001_create_admins_table',1),
(2,'2026_01_01_000002_create_services_table',1),
(3,'2026_01_01_000003_create_site_settings_table',1),
(4,'2026_01_01_000004_create_contact_messages_table',1),
(64584,'2026_12_21_000001_create_uploaded_images_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'shield',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_is_featured_index` (`is_featured`),
  KEY `services_is_active_index` (`is_active`),
  KEY `services_sort_order_index` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES
(1,'Cyber Security','cyber-security','Strengthen your digital defenses with expert guidance.','shield',NULL,1,1,1,'2026-12-18 18:48:56','2026-12-18 18:48:56'),
(2,'Risk & Compliance','risk-compliance','Stay compliant and manage risks effectively.','chart',NULL,1,1,2,'2026-12-18 18:48:57','2026-12-18 18:48:57'),
(3,'Forensic Investigation','forensic-investigation','Uncover the truth with forensic expertise.','search',NULL,1,1,3,'2026-12-18 18:48:58','2026-12-18 18:48:58'),
(4,'Training & Development','training-development','Build skills for a future-ready workforce.','users',NULL,1,1,4,'2026-12-18 18:48:59','2026-12-18 18:48:59'),
(5,'Global Advisory','global-advisory','Expand globally with local insights.','globe',NULL,1,1,5,'2026-12-18 18:49:01','2026-12-18 18:49:01'),
(6,'Due Diligence','due-diligence','Make confident M&A and vendor decisions with verified intelligence.','chart',NULL,0,1,6,'2026-12-18 18:49:02','2026-12-18 18:49:02'),
(7,'Brand Protection','brand-protection','Combat counterfeiting, grey-market diversion, and IP infringement.','rocket',NULL,0,1,7,'2026-12-18 18:49:02','2026-12-18 18:49:02'),
(8,'Background Checks','background-checks','Build a trusted workforce with compliant pre-employment screening.','head',NULL,0,1,8,'2026-12-18 18:49:03','2026-12-18 18:49:03');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=60001;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES
(1,'phone','+91 98765 43210','2026-12-18 18:49:05','2026-12-18 18:49:05'),
(2,'email','info@netrika.com','2026-12-18 18:49:06','2026-12-18 18:49:06'),
(3,'location','Gurgaon','2026-12-18 18:49:07','2026-12-21 15:56:44'),
(4,'hero_eyebrow','STRATEGY • TECHNOLOGY • TRANSFORMATION','2026-12-18 18:49:08','2026-12-18 18:49:08'),
(5,'hero_title','Building a Smarter Future','2026-12-18 18:49:09','2026-12-18 18:49:09'),
(6,'hero_title_highlight','Together','2026-12-18 18:49:11','2026-12-18 18:49:11'),
(7,'hero_subtitle','We help organizations navigate change, harness technology, and achieve sustainable growth.','2026-12-18 18:49:12','2026-12-18 18:49:12'),
(8,'services_heading','End-to-End Consulting Solutions','2026-12-18 18:49:13','2026-12-18 18:49:13'),
(9,'services_subtext','From strategy to execution, we offer comprehensive services to meet your business needs.','2026-12-18 18:49:13','2026-12-18 18:49:13'),
(10,'about_heading','Trusted Partner for Business Transformation','2026-12-18 18:49:14','2026-12-18 18:49:14'),
(11,'about_text','With decades of experience, Netrika Consulting helps organizations achieve their goals through innovative solutions, deep expertise and unwavering commitment to excellence.','2026-12-18 18:49:15','2026-12-18 18:49:15'),
(12,'stat_years','10','2026-12-18 18:49:16','2026-12-18 18:49:16'),
(13,'stat_years_label','Years of Excellence','2026-12-18 18:49:17','2026-12-18 18:49:17'),
(14,'stat_clients','500','2026-12-18 18:49:18','2026-12-18 18:49:18'),
(15,'stat_clients_label','Happy Clients','2026-12-18 18:49:19','2026-12-18 18:49:19'),
(16,'stat_countries','25','2026-12-18 18:49:20','2026-12-18 18:49:20'),
(17,'stat_countries_label','Countries','2026-12-18 18:49:20','2026-12-18 18:49:20'),
(18,'why_heading','Your Success, Our Priority','2026-12-18 18:49:21','2026-12-18 18:49:21'),
(19,'cta_card_title','Let\'s Build Something Great Together','2026-12-18 18:49:22','2026-12-18 18:49:22'),
(20,'cta_card_text','Get in touch with our experts today.','2026-12-18 18:49:23','2026-12-18 18:49:23'),
(21,'cta_band_title','Ready to Transform Your Business?','2026-12-18 18:49:24','2026-12-18 18:49:24'),
(22,'cta_band_text','Partner with Netrika for expert guidance and innovative solutions.','2026-12-18 18:49:25','2026-12-18 18:49:25'),
(23,'footer_tagline','Strategy. Technology. Transformation.','2026-12-18 18:49:26','2026-12-18 18:49:26'),
(24,'footer_copyright','© 2026 Netrika Consulting. All rights reserved.','2026-12-18 18:49:27','2026-12-18 18:49:27'),
(30002,'hero_video_url','https://youtu.be/uAoIlrmhKVA?si=5AsJtITEoxOh6zCH','2026-12-21 15:56:45','2026-12-21 15:56:45'),
(30003,'services_display_count','5','2026-12-21 15:56:47','2026-12-21 15:56:47'),
(30004,'case_studies_display_count','3','2026-12-21 15:56:50','2026-12-21 15:56:50'),
(30005,'blog_display_count','3','2026-12-21 15:56:51','2026-12-21 15:56:51'),
(30006,'footer_services_count','5','2026-12-21 15:56:51','2026-12-21 15:56:51');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `uploaded_images`
--

DROP TABLE IF EXISTS `uploaded_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `uploaded_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image/webp',
  `data` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `uploaded_images_path_unique` (`path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `uploaded_images`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `uploaded_images` WRITE;
/*!40000 ALTER TABLE `uploaded_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `uploaded_images` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-21 16:11:54
