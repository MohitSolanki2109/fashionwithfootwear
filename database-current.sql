-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ecommerce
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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `selected_size` varchar(20) NOT NULL DEFAULT 'One Size',
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_cart_user_product_size` (`user_id`,`product_id`,`selected_size`),
  KEY `idx_cart_product` (`product_id`),
  KEY `idx_cart_user` (`user_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `uniq_categories_parent_name` (`parent_id`,`name`),
  KEY `idx_categories_parent` (`parent_id`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (11,NULL,'Boots','formals-6a5b7c4edacc5','','uploads/6a6f24723de289.87408204_formals.jpg','2026-07-18 13:14:54','2026-09-11 17:17:34'),(12,NULL,'Sneakers','sneakers-6a6b8042e40da','','uploads/6a6f24a026ec81.05284018_shoes.jpeg','2026-07-30 16:48:02','2026-09-11 17:17:34'),(13,NULL,'Sports','sports-6a6b8207edc91','','uploads/6a6f24bae97925.42425506_shoes1.jpeg','2026-07-30 16:55:35','2026-09-11 17:17:34'),(19,NULL,'Casuals & Loafers','casuals-loafers-6a83fbc01e8fb','','uploads/6a83fbc01e6c82.21547990_formals.jpg','2026-08-18 06:29:20','2026-09-11 17:17:34'),(20,NULL,'Sandals','sandals-6a83fbed9679c','',NULL,'2026-08-18 06:30:05','2026-09-11 17:17:34'),(21,NULL,'Slippers & Loungewear','chhapals-6a83fbfdb4112','',NULL,'2026-08-18 06:30:21','2026-09-11 17:17:34');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `selected_size` varchar(20) NOT NULL DEFAULT 'One Size',
  `quantity` int(10) unsigned NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_order_items_order` (`order_id`),
  KEY `fk_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,4,'One Size',2,1599.00,'2026-07-18 13:36:14'),(2,2,5,'One Size',2,25000.00,'2026-07-30 16:53:17'),(3,3,14,'11',1,2599.00,'2026-08-20 17:34:12'),(4,4,6,'9',1,3800.00,'2026-08-20 18:04:39'),(5,4,15,'9',1,1699.00,'2026-08-20 18:04:39'),(6,4,7,'9',1,8299.00,'2026-08-20 18:04:39'),(7,4,5,'9',1,3499.00,'2026-08-20 18:04:39'),(8,5,10,'9',1,3549.00,'2026-08-20 18:07:47'),(9,5,14,'9',1,2599.00,'2026-08-20 18:07:47'),(10,6,5,'10',1,3499.00,'2026-09-11 16:52:03'),(11,6,13,'10',1,1899.00,'2026-09-11 16:52:03');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_method` varchar(60) DEFAULT NULL,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(60) DEFAULT NULL,
  `razorpay_order_id` varchar(120) DEFAULT NULL,
  `razorpay_payment_id` varchar(120) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `order_notes` text DEFAULT NULL,
  `shipping_name` varchar(150) DEFAULT NULL,
  `shipping_phone` varchar(25) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `estimated_delivery_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,6,'completed','paid',3198.00,'standard',0.00,'cash_on_delivery',NULL,NULL,NULL,NULL,'Mohit Solanki','99991199','junagadh, junagdh, junagadh, gujarat, 362001, india',NULL,'2026-07-18 13:36:14','2026-08-20 17:38:16'),(2,6,'completed','paid',50024.99,'express',24.99,'razorpay','order_TJmqggvQER3pdn',NULL,NULL,NULL,'Vaidehi Solanki','321654987','junagadh junagadh, gujarat, junagadh, gujarat, 362001, india',NULL,'2026-07-30 16:53:16','2026-08-20 17:38:06'),(3,6,'cancelled','failed',2599.00,'standard',0.00,'bank_transfer',NULL,NULL,NULL,NULL,'Mohit Solanki','9876543210','junagadh, junagadh, junagadh, gujarat, 362001, india',NULL,'2026-08-20 17:34:12','2026-08-20 17:38:32'),(4,7,'pending','pending',17297.00,'standard',0.00,'cash_on_delivery',NULL,NULL,NULL,NULL,'jignesh r.','1234567890','pakistan, peshawar, karachi, karachi, 350499, pakistan',NULL,'2026-08-20 18:04:39','2026-08-20 18:04:39'),(5,7,'completed','paid',6172.99,'express',24.99,'razorpay','order_TS7KxWaVLjvY3d','pay_TS7LluLf3D8MGO','b6673eae8ecb622bfb46f8cb49166a1b6c92cced73ba16edbda58715d0786791',NULL,'jignesh','1234567890','pakistan, karachi, karachi, 255399, pakistan',NULL,'2026-08-20 18:07:46','2026-08-20 18:13:11'),(6,6,'processing','paid',5422.99,'express',24.99,'razorpay','order_TannTXhkpDBvqJ','pay_TanvXqrrORouHr','97f553edca31639b5197d5d133c8e4527e48dadde41d0e1facccaebd8b292c44',NULL,'mohit solanki','9876543210','junagadh, junagadh, junagadh, gujarat, 362001, india','2026-09-13','2026-09-11 16:52:03','2026-09-11 16:59:59');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (3,4,'uploads/6a5b7c7c350b75.19266633_7.webp',2,'2026-07-18 13:15:40'),(4,4,'uploads/6a5b7c7c352af3.53710355_1.webp',3,'2026-07-18 13:15:40'),(5,4,'uploads/6a5b7c7c39a4e0.13763812_2.webp',4,'2026-07-18 13:15:40'),(6,4,'uploads/6a5b7c7c39bb80.70640088_3.webp',5,'2026-07-18 13:15:40'),(7,4,'uploads/6a5b7c7c39df32.53467284_4.webp',6,'2026-07-18 13:15:40'),(8,4,'uploads/6a5b7c7c39f087.97858351_5.webp',7,'2026-07-18 13:15:40'),(9,4,'uploads/6a5b7c7c3a0ba7.14864356_6.webp',8,'2026-07-18 13:15:40'),(10,5,'uploads/6a6b80a4859129.83288796_-watermarked-original-imahh6w7vgggxhjs.webp',0,'2026-07-30 16:49:40'),(11,5,'uploads/6a6b80a485a164.97614484_-original-imahh6w7dty8pzsk.webp',1,'2026-07-30 16:49:40'),(12,5,'uploads/6a6b80a485ab58.07661977_-original-imahh6w7ffymkk7d.webp',2,'2026-07-30 16:49:40'),(14,5,'uploads/6a6b80a485fde3.19520349_-original-imahh6w7jrherzwc.webp',4,'2026-07-30 16:49:40'),(15,5,'uploads/6a6b80a4861bf7.80252500_-original-imahh6w7mehbcdxv.webp',5,'2026-07-30 16:49:40'),(16,5,'uploads/6a6b80a4862d44.97258089_-original-imahh6w7suyyzcqe.webp',6,'2026-07-30 16:49:40'),(17,6,'uploads/6a6b8277d7b367.49082484_1.webp',0,'2026-07-30 16:57:27'),(18,6,'uploads/6a6b8277d7ccb1.51777692_2.webp',1,'2026-07-30 16:57:27'),(19,6,'uploads/6a6b8277d7d9b6.89586752_3.webp',2,'2026-07-30 16:57:27'),(20,6,'uploads/6a6b8277d7e4e4.88691590_4.webp',3,'2026-07-30 16:57:27'),(21,6,'uploads/6a6b8277dcb156.28251046_5.webp',4,'2026-07-30 16:57:27'),(22,6,'uploads/6a6b8277dcc0e6.82557288_6.webp',5,'2026-07-30 16:57:27'),(23,7,'uploads/6a6f22b9be1d12.06426415_1.webp',0,'2026-08-02 10:58:01'),(24,7,'uploads/6a6f22b9be2ab6.55899061_2.webp',1,'2026-08-02 10:58:01'),(25,7,'uploads/6a6f22b9be2f97.24399301_3.webp',2,'2026-08-02 10:58:01'),(26,7,'uploads/6a6f22b9be33b4.15948679_4.webp',3,'2026-08-02 10:58:01'),(27,7,'uploads/6a6f22b9be3767.49893995_5.webp',4,'2026-08-02 10:58:01'),(28,8,'uploads/6a833bbdae43b7.88734914_10-8216177-10-bata-black-original-imah7gdxcfpmjmjz.webp',0,'2026-08-17 16:50:05'),(29,8,'uploads/6a833bbdae6bc7.04328892_10-8216177-10-bata-black-original-imah7gdx8smhdny4.webp',1,'2026-08-17 16:50:05'),(30,8,'uploads/6a833bbdae7811.39045521_10-8216177-10-bata-black-original-imah7gdxvkxp9hwd.webp',2,'2026-08-17 16:50:05'),(31,8,'uploads/6a833bbdae8014.72628104_10-8216177-10-bata-black-original-imah7gdxwhyvsf58.webp',3,'2026-08-17 16:50:05'),(32,8,'uploads/6a833bbdae88d9.18466538_10-8216177-10-bata-black-original-imah7gdxzc8ejz6c.webp',4,'2026-08-17 16:50:05'),(33,9,'uploads/6a833c22caccd8.36319153_10-8214309-10-0-bata-brown-watermarked-original-imahdmhbgcfe3b2g.webp',0,'2026-08-17 16:51:46'),(34,9,'uploads/6a833c22cae178.47519193_6-8214309-6-0-bata-brown-original-imahdmhbaup2z37g.webp',1,'2026-08-17 16:51:46'),(35,9,'uploads/6a833c22caf326.00081677_6-8214309-6-0-bata-brown-original-imahdmhbwhsrnwgq.webp',2,'2026-08-17 16:51:46'),(36,9,'uploads/6a833c22cb00e6.71844091_10-8214309-10-0-bata-brown-original-imahdmhbqyvfure3.webp',3,'2026-08-17 16:51:46'),(37,9,'uploads/6a833c22cb1813.93989991_11-8214309-11-0-bata-brown-original-imahdmhbcvsbxwhd.webp',4,'2026-08-17 16:51:46'),(38,10,'uploads/6a833cc069e105.47898251_9-8316571-9-bata-black-watermarked-original-imah45cxfv9wymqs.webp',0,'2026-08-17 16:54:24'),(39,10,'uploads/6a833cc069ef39.19087397_9-8316571-9-bata-black-original-imah45cx8y2cjgzz.webp',1,'2026-08-17 16:54:24'),(40,10,'uploads/6a833cc069fb06.30810264_9-8316571-9-bata-black-original-imah45cxaz5yecdn.webp',2,'2026-08-17 16:54:24'),(41,10,'uploads/6a833cc06a06c0.49661774_9-8316571-9-bata-black-original-imah45cxpg8a6pgp.webp',3,'2026-08-17 16:54:24'),(42,10,'uploads/6a833cc06a12b0.87543239_9-8316571-9-bata-black-original-imah45cxwtpha3zf.webp',4,'2026-08-17 16:54:24'),(43,10,'uploads/6a833cc06a1bd9.97362914_9-8316571-9-bata-black-original-imah45cxxznxbtpz.webp',5,'2026-08-17 16:54:24'),(44,10,'uploads/6a833cc06a2526.94230798_-original-imah23c8zrhkgstu.webp',6,'2026-08-17 16:54:24'),(45,11,'uploads/6a833d014b6654.32204060_11-na-sail-remo-bata-601-black-original-imagzf8zjvmzqar2.webp',0,'2026-08-17 16:55:29'),(46,11,'uploads/6a833d014b7536.75103243_11-na-sail-remo-bata-601-black-original-imagzf8zeqakq2e4.webp',1,'2026-08-17 16:55:29'),(47,11,'uploads/6a833d014b8305.74849445_11-na-sail-remo-bata-601-black-original-imagzf8zjkxfverz.webp',2,'2026-08-17 16:55:29'),(48,11,'uploads/6a833d014b8d74.12119830_11-na-sail-remo-bata-601-black-original-imagzf8znyvnh4tu.webp',3,'2026-08-17 16:55:29'),(49,11,'uploads/6a833d014b9441.36910416_11-na-sail-remo-bata-601-black-original-imagzf8zrp9gghgw.webp',4,'2026-08-17 16:55:29'),(50,11,'uploads/6a833d014b9d97.12361639_-original-imah23c8zrhkgstu__1_.webp',5,'2026-08-17 16:55:29'),(51,12,'uploads/6a833ee2e287e0.27588025_7-rc3545-7-red-chief-black-watermarked-original-imah7e84hyyhs8qg.webp',0,'2026-08-17 17:03:30'),(52,12,'uploads/6a833ee2e29586.69626641_7-rc3545-7-red-chief-black-original-imah7e84fk3jyzaz.webp',1,'2026-08-17 17:03:30'),(53,12,'uploads/6a833ee2e2a0f0.14537519_7-rc3545-7-red-chief-black-original-imah7e84kqvruyzu.webp',2,'2026-08-17 17:03:30'),(54,12,'uploads/6a833ee2e8fd91.72100070_7-rc3545-7-red-chief-black-original-imah7e84kvmk3k2g.webp',3,'2026-08-17 17:03:30'),(55,12,'uploads/6a833ee2e91eb8.95731641_7-rc3545-7-red-chief-black-original-imah7e84nhbx4zmt.webp',4,'2026-08-17 17:03:30'),(56,12,'uploads/6a833ee2e936a9.14900628_7-rc3545-7-red-chief-black-original-imah7e84ypycv5sq.webp',5,'2026-08-17 17:03:30'),(57,12,'uploads/6a833ee2e93cb4.55195965_7-rc3545-7-red-chief-black-original-imah7e84zyazgdcv.webp',6,'2026-08-17 17:03:30'),(58,12,'uploads/6a833ee2e94113.78866248_7-rc3545-7-red-chief-black-original-imah7e846vzj6b42.webp',7,'2026-08-17 17:03:30'),(59,13,'uploads/6a83f36051f706.07911693_10-rc3498-001-10-red-chief-black-watermarked-original-imahcgmdcyfz8tgu.webp',0,'2026-08-18 05:53:36'),(60,13,'uploads/6a83f3605205f8.53946089_10-rc3498-001-10-red-chief-black-original-imahcgmdyzj5dhkh.webp',1,'2026-08-18 05:53:36'),(61,13,'uploads/6a83f360520c28.92877362_10-rc3498-001-10-red-chief-black-original-imahzgkhgrrzs5fh.webp',2,'2026-08-18 05:53:36'),(62,13,'uploads/6a83f360521070.35751703_10-rc3498-001-10-red-chief-black-original-imahzgkhryhhkctv.webp',3,'2026-08-18 05:53:36'),(63,13,'uploads/6a83f360522026.27782720_10-rc3498-001-10-red-chief-black-original-imahzgkhwgxqmffg.webp',4,'2026-08-18 05:53:36'),(64,13,'uploads/6a83f360522713.73781812_10-rc3498-001-10-red-chief-black-original-imahzgkhxefggjz8.webp',5,'2026-08-18 05:53:36'),(65,13,'uploads/6a83f360522b86.69634085_10-rc3498-001-10-red-chief-black-original-imahzgkhzrhvzqb8.webp',6,'2026-08-18 05:53:36'),(66,14,'uploads/6a83f3ad0835a1.61114994_8-rc3527-001-8-red-chief-black-watermarked-original-imahcgmdakkf64vf.webp',0,'2026-08-18 05:54:53'),(67,14,'uploads/6a83f3ad0842c2.47769987_9-rc3527-001-9-red-chief-black-original-imahzwca8vbhfsfz.webp',1,'2026-08-18 05:54:53'),(68,14,'uploads/6a83f3ad084907.23206618_9-rc3527-001-9-red-chief-black-original-imahzwcaa2bjtecr.webp',2,'2026-08-18 05:54:53'),(69,14,'uploads/6a83f3ad084d84.69256968_9-rc3527-001-9-red-chief-black-original-imahzwcaf4b3fnfd.webp',3,'2026-08-18 05:54:53'),(70,14,'uploads/6a83f3ad085175.86839149_9-rc3527-001-9-red-chief-black-original-imahzwcapnncngvz.webp',4,'2026-08-18 05:54:53'),(71,14,'uploads/6a83f3ad086277.41298371_9-rc3527-001-9-red-chief-black-original-imahzwcawghhzkyw.webp',5,'2026-08-18 05:54:53'),(72,15,'uploads/6a83f3ff0575d8.91894050_8-rc3978lr-8-red-chief-black-watermarked-original-imahdwfd9vnhhffw.webp',0,'2026-08-18 05:56:15'),(73,15,'uploads/6a83f3ff058891.11133675_8-rc3978lr-8-red-chief-black-original-imahdwfd7qfqz8t2.webp',1,'2026-08-18 05:56:15'),(74,15,'uploads/6a83f3ff0593e0.34587773_8-rc3978lr-8-red-chief-black-original-imahdwfdcrnjuzku.webp',2,'2026-08-18 05:56:15'),(75,15,'uploads/6a83f3ff059da3.21876679_8-rc3978lr-8-red-chief-black-original-imahdwfdgsyhrgwy.webp',3,'2026-08-18 05:56:15'),(76,15,'uploads/6a83f3ff05a715.05678876_8-rc3978lr-8-red-chief-black-original-imahdwfdnkrs3ens.webp',4,'2026-08-18 05:56:15'),(77,15,'uploads/6a83f3ff05b126.56438768_8-rc3978lr-8-red-chief-black-original-imahdwfdzrgjgzds.webp',5,'2026-08-18 05:56:15'),(78,16,'uploads/6a89413e0f6068.52457059_6.webp',0,'2026-08-22 06:27:10'),(79,16,'uploads/6a89413e0f78f8.90134147_1.webp',1,'2026-08-22 06:27:10'),(80,16,'uploads/6a89413e0f8586.02423425_2.webp',2,'2026-08-22 06:27:10'),(81,16,'uploads/6a89413e0f8f40.87844648_3.webp',3,'2026-08-22 06:27:10'),(82,16,'uploads/6a89413e0f9809.41165626_4.webp',4,'2026-08-22 06:27:10'),(83,16,'uploads/6a89413e0fa060.54487966_5.webp',5,'2026-08-22 06:27:10');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` int(10) unsigned DEFAULT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `sizes` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (4,NULL,11,'Andres Lace-up | Formal Shoes | Party Wear','andres-lace-up-formal-shoes-party-wear-6a5b6915d9e7a','Formal Party wear shoes category is Andres lace-up shoes under 2000rupees',1099.00,120,'[\"6\",\"7\",\"8\",\"9\",\"10\"]','uploads/6a5b7c7c350b75.19266633_7.webp',1,1,'2026-07-18 11:52:53','2026-08-17 16:39:10'),(5,NULL,12,'Adidas Sneakers hoops 3.0','adidas-sneakers-hoops-3-0-6a6b80a4865b4','High Demand Sneakers, very comfortable, daily use, adidas original lather material smooth finishing',3499.00,146,'[\"6\",\"7\",\"8\",\"9\",\"10\"]','uploads/6a6b80a4859129.83288796_-watermarked-original-imahh6w7vgggxhjs.webp',1,1,'2026-07-30 16:49:40','2026-09-11 16:52:03'),(6,NULL,13,'Asics Gel Cover Sports Shoes','asics-gel-cover-sports-shoes-6a6b8277dce64','asics sport shoes, original shoes, Gel cover, Blue color',3800.00,249,'[\"6\",\"7\",\"8\",\"9\",\"10\"]','uploads/6a6b8277d7b367.49082484_1.webp',0,1,'2026-07-30 16:57:27','2026-08-20 18:04:39'),(7,NULL,13,'Asics JOG 100S Sports Shoes Unisex','asics-jog-100s-sports-shoes-unisex-6a6f22b9be495','asics Jog 100S shoes for all gender, comfortable shoes with highly comfortable cusion',8299.00,1985,'[\"6\",\"7\",\"8\",\"9\",\"10\"]','uploads/6a6f22b9be1d12.06426415_1.webp',1,1,'2026-08-02 10:58:01','2026-08-20 18:04:39'),(8,NULL,11,'Bata Derby shoes for Man','bata-derby-shoes-for-man-6a833bbdb484d','Comfortable, premium',2500.00,1946,'[\"7\",\"8\",\"9\",\"11\"]','uploads/6a833bbdae43b7.88734914_10-8216177-10-bata-black-original-imah7gdxcfpmjmjz.webp',0,1,'2026-08-17 16:50:05','2026-08-17 16:50:05'),(9,NULL,11,'Bata Lace up shoes for man','bata-lace-up-shoes-for-man-6a833c22cb388','Formal shoes for man comfortable, premium finish, good looking party ware shoes',4500.00,1500,'[\"7\",\"8\",\"9\",\"10\",\"11\"]','uploads/6a833c22caccd8.36319153_10-8214309-10-0-bata-brown-watermarked-original-imahdmhbgcfe3b2g.webp',0,1,'2026-08-17 16:51:46','2026-08-17 16:51:46'),(10,NULL,11,'Bata Oxford Boots for Man','bata-oxford-boots-for-man-6a833cc06a449','bata shoes, Comfortable, premium finish, luxury looks blended party ware',3549.00,449,'[\"7\",\"8\",\"9\",\"10\"]','uploads/6a833cc069e105.47898251_9-8316571-9-bata-black-watermarked-original-imah45cxfv9wymqs.webp',0,1,'2026-08-17 16:54:24','2026-08-20 18:07:47'),(11,NULL,11,'Bata SAIL-REMO Mocassin boots for man','bata-sail-remo-mocassin-boots-for-man-6a833d014bb35','Comfortable, premium finish, luxury looks blended party ware',5549.00,5000,'[\"8\",\"9\",\"10\"]','uploads/6a833d014b6654.32204060_11-na-sail-remo-bata-601-black-original-imagzf8zjvmzqar2.webp',0,1,'2026-08-17 16:55:29','2026-08-17 16:55:29'),(12,NULL,11,'Red Chief Formal Derby Boots for Man','formal-derby-boots-6a833ee2e9a8b','Comfortable, premium finish, luxury looks blended party ware',5499.00,4500,'[\"7\",\"8\",\"9\",\"10\"]','uploads/6a833ee2e287e0.27588025_7-rc3545-7-red-chief-black-watermarked-original-imah7e84hyyhs8qg.webp',0,1,'2026-08-17 17:03:30','2026-08-17 17:03:53'),(13,NULL,11,'Red Chief Black Formal Chelsea Boot Shoes','red-chief-black-formal-chelsea-boot-shoes-6a83f360523ce','Comfortable, premium finish, luxury looks blended party ware',1899.00,449,'[\"8\",\"9\",\"10\"]','uploads/6a83f36051f706.07911693_10-rc3498-001-10-red-chief-black-watermarked-original-imahcgmdcyfz8tgu.webp',1,1,'2026-08-18 05:53:36','2026-09-11 16:52:03'),(14,NULL,11,'Red chief Genuine boots for man','red-chief-genuine-boots-for-man-6a83f3ad0875c','Genuine',2599.00,1499,'[\"8\",\"9\",\"10\",\"11\"]','uploads/6a83f3ad0835a1.61114994_8-rc3527-001-8-red-chief-black-watermarked-original-imahcgmdakkf64vf.webp',0,1,'2026-08-18 05:54:53','2026-08-20 18:07:47'),(15,NULL,11,'Red Chief RC3978LR boots for man','red-chief-rc3978lr-boots-for-man-6a83f3ff061e2','Comfortable, premium finish, luxury looks blended party ware',1699.00,4535,'[\"8\",\"9\",\"10\",\"12\"]','uploads/6a83f3ff0575d8.91894050_8-rc3978lr-8-red-chief-black-watermarked-original-imahdwfd9vnhhffw.webp',1,1,'2026-08-18 05:56:15','2026-08-20 18:04:39'),(16,NULL,13,'adidas','adidas-6a89413e0fe15','sljlsdjf',15000.00,510,'[\"7\",\"8\",\"9\",\"11\"]','uploads/6a89413e0f6068.52457059_6.webp',0,1,'2026-08-22 06:27:10','2026-08-22 06:27:10');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `shipping_phone` varchar(25) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (6,'mohitsolanki','solankimohit@gmail.com','$2y$10$E7AdzZcWLBv3WUCbNb87eu9N7yzeFHSvQUKxc3pZu2t/0AP6d0UXi','uploads/profile/6a3972f3718cb_myphoto.jpg','9876543210','junagadh, junagadh, junagadh, gujarat, 362001, india','2026-06-22 17:03:01','2026-09-11 16:52:03'),(7,'rathod jignesh','bca2024jignesh2182@tnraocollege.org','$2y$10$CNujp1qG9dZut2OUgNpTZusT5d/w8Ma/3s56kOGwMBRzdhk5jUB3G','uploads/profile/6a8743ea6677d_forman.jpg',NULL,NULL,'2026-08-20 17:50:56','2026-08-20 18:14:02'),(8,'plparmar','bca2024prashant2141@tnraocollege.org','$2y$10$XdCFgeWGoGkwev3tjU6Jbeaixx/EqQhYltpvcrWTAYm0XUAbimns2',NULL,NULL,NULL,'2026-09-16 17:54:23','2026-09-16 17:54:23');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_product` (`user_id`,`product_id`),
  KEY `fk_wishlist_product` (`product_id`),
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES (4,6,4,'2026-07-18 13:36:32'),(5,6,5,'2026-08-17 16:45:53'),(6,6,14,'2026-08-20 17:28:21'),(7,6,15,'2026-08-20 17:41:20'),(9,7,10,'2026-08-20 17:59:08'),(10,7,4,'2026-08-20 18:00:31'),(13,8,13,'2026-09-16 17:56:34');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ecommerce'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-09-16 23:26:42
