/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.7-MariaDB, for linux-systemd (x86_64)
--
-- ------------------------------------------------------
-- Server version	11.4.7-MariaDB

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
-- Table structure for table `bwp_actionscheduler_actions`
--

DROP TABLE IF EXISTS `bwp_actionscheduler_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_actionscheduler_actions` (
  `action_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hook` varchar(191) NOT NULL,
  `status` varchar(20) NOT NULL,
  `scheduled_date_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `scheduled_date_local` datetime DEFAULT '0000-00-00 00:00:00',
  `priority` tinyint(3) unsigned NOT NULL DEFAULT 10,
  `args` varchar(191) DEFAULT NULL,
  `schedule` longtext DEFAULT NULL,
  `group_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `last_attempt_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `last_attempt_local` datetime DEFAULT '0000-00-00 00:00:00',
  `claim_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `extended_args` varchar(8000) DEFAULT NULL,
  PRIMARY KEY (`action_id`),
  KEY `hook_status_scheduled_date_gmt` (`hook`(163),`status`,`scheduled_date_gmt`),
  KEY `status_scheduled_date_gmt` (`status`,`scheduled_date_gmt`),
  KEY `scheduled_date_gmt` (`scheduled_date_gmt`),
  KEY `args` (`args`),
  KEY `group_id` (`group_id`),
  KEY `last_attempt_gmt` (`last_attempt_gmt`),
  KEY `claim_id_status_priority_scheduled_date_gmt` (`claim_id`,`status`,`priority`,`scheduled_date_gmt`),
  KEY `status_last_attempt_gmt` (`status`,`last_attempt_gmt`),
  KEY `status_claim_id` (`status`,`claim_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_actionscheduler_actions`
--

LOCK TABLES `bwp_actionscheduler_actions` WRITE;
/*!40000 ALTER TABLE `bwp_actionscheduler_actions` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_actionscheduler_actions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_actionscheduler_claims`
--

DROP TABLE IF EXISTS `bwp_actionscheduler_claims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_actionscheduler_claims` (
  `claim_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_created_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`claim_id`),
  KEY `date_created_gmt` (`date_created_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_actionscheduler_claims`
--

LOCK TABLES `bwp_actionscheduler_claims` WRITE;
/*!40000 ALTER TABLE `bwp_actionscheduler_claims` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_actionscheduler_claims` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_actionscheduler_groups`
--

DROP TABLE IF EXISTS `bwp_actionscheduler_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_actionscheduler_groups` (
  `group_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  PRIMARY KEY (`group_id`),
  KEY `slug` (`slug`(191))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_actionscheduler_groups`
--

LOCK TABLES `bwp_actionscheduler_groups` WRITE;
/*!40000 ALTER TABLE `bwp_actionscheduler_groups` DISABLE KEYS */;
INSERT INTO `bwp_actionscheduler_groups` VALUES
(1,'woocommerce-db-updates'),
(2,'action-scheduler-migration'),
(3,'ActionScheduler'),
(4,'wc-admin-data'),
(5,'woocommerce'),
(6,'count');
/*!40000 ALTER TABLE `bwp_actionscheduler_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_actionscheduler_logs`
--

DROP TABLE IF EXISTS `bwp_actionscheduler_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_actionscheduler_logs` (
  `log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `log_date_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `log_date_local` datetime DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`log_id`),
  KEY `action_id` (`action_id`),
  KEY `log_date_gmt` (`log_date_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_actionscheduler_logs`
--

LOCK TABLES `bwp_actionscheduler_logs` WRITE;
/*!40000 ALTER TABLE `bwp_actionscheduler_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_actionscheduler_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_bice_certificates`
--

DROP TABLE IF EXISTS `bwp_bice_certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_bice_certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `verification_code` varchar(32) NOT NULL,
  `completed_at` datetime NOT NULL,
  `enrollment_id` bigint(20) unsigned DEFAULT NULL,
  `certificate_code` varchar(64) NOT NULL,
  `issued_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `verification_code` (`verification_code`),
  UNIQUE KEY `certificate_code` (`certificate_code`),
  KEY `user_course` (`user_id`,`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_bice_certificates`
--

LOCK TABLES `bwp_bice_certificates` WRITE;
/*!40000 ALTER TABLE `bwp_bice_certificates` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_bice_certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_bice_payment_log`
--

DROP TABLE IF EXISTS `bwp_bice_payment_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_bice_payment_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `gateway_order_id` varchar(64) DEFAULT NULL,
  `event` varchar(64) NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `event` (`event`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_bice_payment_log`
--

LOCK TABLES `bwp_bice_payment_log` WRITE;
/*!40000 ALTER TABLE `bwp_bice_payment_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_bice_payment_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_bice_webhook_requests`
--

DROP TABLE IF EXISTS `bwp_bice_webhook_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_bice_webhook_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `gateway` varchar(32) NOT NULL DEFAULT 'cashfree',
  `event` varchar(64) DEFAULT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `payload` longtext DEFAULT NULL,
  `received_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `gateway` (`gateway`),
  KEY `received_at` (`received_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_bice_webhook_requests`
--

LOCK TABLES `bwp_bice_webhook_requests` WRITE;
/*!40000 ALTER TABLE `bwp_bice_webhook_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_bice_webhook_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_commentmeta`
--

DROP TABLE IF EXISTS `bwp_commentmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_commentmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `comment_id` (`comment_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_commentmeta`
--

LOCK TABLES `bwp_commentmeta` WRITE;
/*!40000 ALTER TABLE `bwp_commentmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_commentmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_comments`
--

DROP TABLE IF EXISTS `bwp_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_comments` (
  `comment_ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment_post_ID` bigint(20) unsigned NOT NULL DEFAULT 0,
  `comment_author` tinytext NOT NULL,
  `comment_author_email` varchar(100) NOT NULL DEFAULT '',
  `comment_author_url` varchar(200) NOT NULL DEFAULT '',
  `comment_author_IP` varchar(100) NOT NULL DEFAULT '',
  `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_content` text NOT NULL,
  `comment_karma` int(11) NOT NULL DEFAULT 0,
  `comment_approved` varchar(20) NOT NULL DEFAULT '1',
  `comment_agent` varchar(255) NOT NULL DEFAULT '',
  `comment_type` varchar(20) NOT NULL DEFAULT 'comment',
  `comment_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`comment_ID`),
  KEY `comment_post_ID` (`comment_post_ID`),
  KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
  KEY `comment_date_gmt` (`comment_date_gmt`),
  KEY `comment_parent` (`comment_parent`),
  KEY `comment_author_email` (`comment_author_email`(10)),
  KEY `woo_idx_comment_type` (`comment_type`),
  KEY `woo_idx_comment_date_type` (`comment_date_gmt`,`comment_type`,`comment_approved`,`comment_post_ID`),
  KEY `woo_idx_comment_approved_type` (`comment_approved`,`comment_type`,`comment_post_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_comments`
--

LOCK TABLES `bwp_comments` WRITE;
/*!40000 ALTER TABLE `bwp_comments` DISABLE KEYS */;
INSERT INTO `bwp_comments` VALUES
(1,1,'A WordPress Commenter','wapuu@wordpress.example','https://wordpress.org/','','2026-11-26 13:00:48','2026-11-26 13:00:48','Hi, this is a comment.\nTo get started with moderating, editing, and deleting comments, please visit the Comments screen in the dashboard.\nCommenter avatars come from <a href=\"https://gravatar.com/\">Gravatar</a>.',0,'1','','comment',0,0);
/*!40000 ALTER TABLE `bwp_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_e_events`
--

DROP TABLE IF EXISTS `bwp_e_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_e_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_data` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_e_events`
--

LOCK TABLES `bwp_e_events` WRITE;
/*!40000 ALTER TABLE `bwp_e_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_e_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_links`
--

DROP TABLE IF EXISTS `bwp_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_links` (
  `link_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `link_name` varchar(255) NOT NULL DEFAULT '',
  `link_image` varchar(255) NOT NULL DEFAULT '',
  `link_target` varchar(25) NOT NULL DEFAULT '',
  `link_description` varchar(255) NOT NULL DEFAULT '',
  `link_visible` varchar(20) NOT NULL DEFAULT 'Y',
  `link_owner` bigint(20) unsigned NOT NULL DEFAULT 1,
  `link_rating` int(11) NOT NULL DEFAULT 0,
  `link_updated` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `link_rel` varchar(255) NOT NULL DEFAULT '',
  `link_notes` mediumtext NOT NULL,
  `link_rss` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`link_id`),
  KEY `link_visible` (`link_visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_links`
--

LOCK TABLES `bwp_links` WRITE;
/*!40000 ALTER TABLE `bwp_links` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_options`
--

DROP TABLE IF EXISTS `bwp_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_options` (
  `option_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `option_name` varchar(191) NOT NULL DEFAULT '',
  `option_value` longtext NOT NULL,
  `autoload` varchar(20) NOT NULL DEFAULT 'yes',
  PRIMARY KEY (`option_id`),
  UNIQUE KEY `option_name` (`option_name`),
  KEY `autoload` (`autoload`)
) ENGINE=InnoDB AUTO_INCREMENT=580 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_options`
--

LOCK TABLES `bwp_options` WRITE;
/*!40000 ALTER TABLE `bwp_options` DISABLE KEYS */;
INSERT INTO `bwp_options` VALUES
(2,'siteurl','https://bice.annaadhya.com','on'),
(3,'home','https://bice.annaadhya.com','on'),
(4,'blogname','BICE Learning','on'),
(5,'blogdescription','Practical Excel, Power Query &amp; Power BI training','on'),
(6,'users_can_register','0','on'),
(7,'admin_email','admin@bice-learning.local','on'),
(8,'start_of_week','1','on'),
(9,'use_balanceTags','0','on'),
(10,'use_smilies','1','on'),
(11,'require_name_email','1','on'),
(12,'comments_notify','1','on'),
(13,'posts_per_rss','10','on'),
(14,'rss_use_excerpt','0','on'),
(15,'mailserver_url','mail.example.com','on'),
(16,'mailserver_login','login@example.com','on'),
(17,'mailserver_pass','','on'),
(18,'mailserver_port','110','on'),
(19,'default_category','1','on'),
(20,'default_comment_status','open','on'),
(21,'default_ping_status','open','on'),
(22,'default_pingback_flag','1','on'),
(23,'posts_per_page','10','on'),
(24,'date_format','F j, Y','on'),
(25,'time_format','g:i a','on'),
(26,'links_updated_date_format','F j, Y g:i a','on'),
(27,'comment_moderation','0','on'),
(28,'moderation_notify','1','on'),
(29,'permalink_structure','/%postname%/','on'),
(30,'rewrite_rules','a:319:{s:29:\"course/(.+?)/lessons/(.+?)/?$\";s:43:\"index.php?post_type=lesson&name=$matches[2]\";s:29:\"course/(.+?)/quizzes/(.+?)/?$\";s:47:\"index.php?post_type=tutor_quiz&name=$matches[2]\";s:33:\"course/(.+?)/assignments/(.+?)/?$\";s:54:\"index.php?post_type=tutor_assignments&name=$matches[2]\";s:34:\"course/(.+?)/zoom-lessons/(.+?)/?$\";s:55:\"index.php?post_type=tutor_zoom_meeting&name=$matches[2]\";s:34:\"course/(.+?)/meet-lessons/(.+?)/?$\";s:54:\"index.php?post_type=tutor-google-meet&name=$matches[2]\";s:18:\"video-url/(.+?)/?$\";s:61:\"index.php?post_type=lesson&lesson_video=true&name=$matches[1]\";s:16:\"profile/(.+?)/?$\";s:44:\"index.php?tutor_profile_username=$matches[1]\";s:20:\"(dashboard)/index/?$\";s:57:\"index.php?pagename=$matches[1]&tutor_dashboard_page=index\";s:26:\"(dashboard)/index/(.+?)/?$\";s:94:\"index.php?pagename=$matches[1]&tutor_dashboard_page=index&tutor_dashboard_sub_page=$matches[2]\";s:22:\"(dashboard)/courses/?$\";s:59:\"index.php?pagename=$matches[1]&tutor_dashboard_page=courses\";s:28:\"(dashboard)/courses/(.+?)/?$\";s:96:\"index.php?pagename=$matches[1]&tutor_dashboard_page=courses&tutor_dashboard_sub_page=$matches[2]\";s:32:\"(dashboard)/retrieve-password/?$\";s:69:\"index.php?pagename=$matches[1]&tutor_dashboard_page=retrieve-password\";s:38:\"(dashboard)/retrieve-password/(.+?)/?$\";s:106:\"index.php?pagename=$matches[1]&tutor_dashboard_page=retrieve-password&tutor_dashboard_sub_page=$matches[2]\";s:22:\"(dashboard)/account/?$\";s:59:\"index.php?pagename=$matches[1]&tutor_dashboard_page=account\";s:28:\"(dashboard)/account/(.+?)/?$\";s:96:\"index.php?pagename=$matches[1]&tutor_dashboard_page=account&tutor_dashboard_sub_page=$matches[2]\";s:26:\"(dashboard)/discussions/?$\";s:63:\"index.php?pagename=$matches[1]&tutor_dashboard_page=discussions\";s:32:\"(dashboard)/discussions/(.+?)/?$\";s:100:\"index.php?pagename=$matches[1]&tutor_dashboard_page=discussions&tutor_dashboard_sub_page=$matches[2]\";s:25:\"(dashboard)/my-courses/?$\";s:62:\"index.php?pagename=$matches[1]&tutor_dashboard_page=my-courses\";s:31:\"(dashboard)/my-courses/(.+?)/?$\";s:99:\"index.php?pagename=$matches[1]&tutor_dashboard_page=my-courses&tutor_dashboard_sub_page=$matches[2]\";s:28:\"(dashboard)/create-course/?$\";s:65:\"index.php?pagename=$matches[1]&tutor_dashboard_page=create-course\";s:34:\"(dashboard)/create-course/(.+?)/?$\";s:102:\"index.php?pagename=$matches[1]&tutor_dashboard_page=create-course&tutor_dashboard_sub_page=$matches[2]\";s:28:\"(dashboard)/create-bundle/?$\";s:65:\"index.php?pagename=$matches[1]&tutor_dashboard_page=create-bundle\";s:34:\"(dashboard)/create-bundle/(.+?)/?$\";s:102:\"index.php?pagename=$matches[1]&tutor_dashboard_page=create-bundle&tutor_dashboard_sub_page=$matches[2]\";s:28:\"(dashboard)/announcements/?$\";s:65:\"index.php?pagename=$matches[1]&tutor_dashboard_page=announcements\";s:34:\"(dashboard)/announcements/(.+?)/?$\";s:102:\"index.php?pagename=$matches[1]&tutor_dashboard_page=announcements&tutor_dashboard_sub_page=$matches[2]\";s:28:\"(dashboard)/quiz-attempts/?$\";s:65:\"index.php?pagename=$matches[1]&tutor_dashboard_page=quiz-attempts\";s:34:\"(dashboard)/quiz-attempts/(.+?)/?$\";s:102:\"index.php?pagename=$matches[1]&tutor_dashboard_page=quiz-attempts&tutor_dashboard_sub_page=$matches[2]\";s:24:\"^wc-auth/v([1]{1})/(.*)?\";s:63:\"index.php?wc-auth-version=$matches[1]&wc-auth-route=$matches[2]\";s:21:\"^wc/file/transient/?$\";s:33:\"index.php?wc-transient-file-name=\";s:24:\"^wc/file/transient/(.+)$\";s:44:\"index.php?wc-transient-file-name=$matches[1]\";s:22:\"^wc-api/v([1-3]{1})/?$\";s:51:\"index.php?wc-api-version=$matches[1]&wc-api-route=/\";s:24:\"^wc-api/v([1-3]{1})(.*)?\";s:61:\"index.php?wc-api-version=$matches[1]&wc-api-route=$matches[2]\";s:15:\"^bice-stream/?$\";s:23:\"index.php?bice_stream=1\";s:17:\"^bice-download/?$\";s:25:\"index.php?bice_download=1\";s:20:\"^bice-certificate/?$\";s:28:\"index.php?bice_certificate=1\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:9:\"course/?$\";s:27:\"index.php?post_type=courses\";s:39:\"course/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=courses&feed=$matches[1]\";s:34:\"course/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=courses&feed=$matches[1]\";s:26:\"course/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=courses&paged=$matches[1]\";s:15:\"^checkout-link$\";s:28:\"index.php?checkout-link=true\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:43:\"category/(.+?)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?category_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"category/(.+?)/wc-api(/(.*))?/?$\";s:54:\"index.php?category_name=$matches[1]&wc-api=$matches[3]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:40:\"tag/([^/]+)/wc/file/transient(/(.*))?/?$\";s:55:\"index.php?tag=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"tag/([^/]+)/wc-api(/(.*))?/?$\";s:44:\"index.php?tag=$matches[1]&wc-api=$matches[3]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:44:\"brand/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:39:\"brand/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:20:\"brand/(.+?)/embed/?$\";s:46:\"index.php?product_brand=$matches[1]&embed=true\";s:32:\"brand/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?product_brand=$matches[1]&paged=$matches[2]\";s:14:\"brand/(.+?)/?$\";s:35:\"index.php?product_brand=$matches[1]\";s:55:\"product-category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:50:\"product-category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:31:\"product-category/(.+?)/embed/?$\";s:44:\"index.php?product_cat=$matches[1]&embed=true\";s:43:\"product-category/(.+?)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_cat=$matches[1]&paged=$matches[2]\";s:25:\"product-category/(.+?)/?$\";s:33:\"index.php?product_cat=$matches[1]\";s:52:\"product-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:47:\"product-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:28:\"product-tag/([^/]+)/embed/?$\";s:44:\"index.php?product_tag=$matches[1]&embed=true\";s:40:\"product-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_tag=$matches[1]&paged=$matches[2]\";s:22:\"product-tag/([^/]+)/?$\";s:33:\"index.php?product_tag=$matches[1]\";s:35:\"product/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"product/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"product/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"product/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"product/([^/]+)/embed/?$\";s:40:\"index.php?product=$matches[1]&embed=true\";s:28:\"product/([^/]+)/trackback/?$\";s:34:\"index.php?product=$matches[1]&tb=1\";s:36:\"product/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&paged=$matches[2]\";s:43:\"product/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&cpage=$matches[2]\";s:44:\"product/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?product=$matches[1]&wc/file/transient=$matches[3]\";s:33:\"product/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?product=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:61:\"product/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"product/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:32:\"product/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?product=$matches[1]&page=$matches[2]\";s:24:\"product/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"product/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"product/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"product/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:34:\"course/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:44:\"course/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:64:\"course/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"course/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"course/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:40:\"course/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:23:\"course/([^/]+)/embed/?$\";s:40:\"index.php?courses=$matches[1]&embed=true\";s:27:\"course/([^/]+)/trackback/?$\";s:34:\"index.php?courses=$matches[1]&tb=1\";s:47:\"course/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?courses=$matches[1]&feed=$matches[2]\";s:42:\"course/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?courses=$matches[1]&feed=$matches[2]\";s:35:\"course/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?courses=$matches[1]&paged=$matches[2]\";s:42:\"course/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?courses=$matches[1]&cpage=$matches[2]\";s:43:\"course/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?courses=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"course/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?courses=$matches[1]&wc-api=$matches[3]\";s:49:\"course/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:60:\"course/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:38:\"course/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:49:\"course/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:31:\"course/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?courses=$matches[1]&page=$matches[2]\";s:23:\"course/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:33:\"course/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:53:\"course/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"course/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"course/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:29:\"course/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:56:\"course-category/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:54:\"index.php?course-category=$matches[1]&feed=$matches[2]\";s:51:\"course-category/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:54:\"index.php?course-category=$matches[1]&feed=$matches[2]\";s:32:\"course-category/([^/]+)/embed/?$\";s:48:\"index.php?course-category=$matches[1]&embed=true\";s:44:\"course-category/([^/]+)/page/?([0-9]{1,})/?$\";s:55:\"index.php?course-category=$matches[1]&paged=$matches[2]\";s:26:\"course-category/([^/]+)/?$\";s:37:\"index.php?course-category=$matches[1]\";s:51:\"course-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?course-tag=$matches[1]&feed=$matches[2]\";s:46:\"course-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?course-tag=$matches[1]&feed=$matches[2]\";s:27:\"course-tag/([^/]+)/embed/?$\";s:43:\"index.php?course-tag=$matches[1]&embed=true\";s:39:\"course-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?course-tag=$matches[1]&paged=$matches[2]\";s:21:\"course-tag/([^/]+)/?$\";s:32:\"index.php?course-tag=$matches[1]\";s:34:\"lesson/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:44:\"lesson/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:64:\"lesson/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"lesson/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"lesson/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:40:\"lesson/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:23:\"lesson/([^/]+)/embed/?$\";s:50:\"index.php?tutor_assignments=$matches[1]&embed=true\";s:27:\"lesson/([^/]+)/trackback/?$\";s:44:\"index.php?tutor_assignments=$matches[1]&tb=1\";s:35:\"lesson/([^/]+)/page/?([0-9]{1,})/?$\";s:57:\"index.php?tutor_assignments=$matches[1]&paged=$matches[2]\";s:42:\"lesson/([^/]+)/comment-page-([0-9]{1,})/?$\";s:57:\"index.php?tutor_assignments=$matches[1]&cpage=$matches[2]\";s:43:\"lesson/([^/]+)/wc/file/transient(/(.*))?/?$\";s:69:\"index.php?tutor_assignments=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"lesson/([^/]+)/wc-api(/(.*))?/?$\";s:58:\"index.php?tutor_assignments=$matches[1]&wc-api=$matches[3]\";s:49:\"lesson/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:60:\"lesson/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:38:\"lesson/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:49:\"lesson/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:31:\"lesson/([^/]+)(?:/([0-9]+))?/?$\";s:56:\"index.php?tutor_assignments=$matches[1]&page=$matches[2]\";s:23:\"lesson/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:33:\"lesson/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:53:\"lesson/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"lesson/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"lesson/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:29:\"lesson/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:34:\"topics/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:44:\"topics/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:64:\"topics/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"topics/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:59:\"topics/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:40:\"topics/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:23:\"topics/([^/]+)/embed/?$\";s:54:\"index.php?post_type=topics&name=$matches[1]&embed=true\";s:27:\"topics/([^/]+)/trackback/?$\";s:48:\"index.php?post_type=topics&name=$matches[1]&tb=1\";s:35:\"topics/([^/]+)/page/?([0-9]{1,})/?$\";s:61:\"index.php?post_type=topics&name=$matches[1]&paged=$matches[2]\";s:42:\"topics/([^/]+)/comment-page-([0-9]{1,})/?$\";s:61:\"index.php?post_type=topics&name=$matches[1]&cpage=$matches[2]\";s:43:\"topics/([^/]+)/wc/file/transient(/(.*))?/?$\";s:73:\"index.php?post_type=topics&name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"topics/([^/]+)/wc-api(/(.*))?/?$\";s:62:\"index.php?post_type=topics&name=$matches[1]&wc-api=$matches[3]\";s:49:\"topics/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:60:\"topics/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:38:\"topics/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:49:\"topics/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:31:\"topics/([^/]+)(?:/([0-9]+))?/?$\";s:60:\"index.php?post_type=topics&name=$matches[1]&page=$matches[2]\";s:23:\"topics/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:33:\"topics/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:53:\"topics/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"topics/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:48:\"topics/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:29:\"topics/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:42:\"tutor_enrolled/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:52:\"tutor_enrolled/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:72:\"tutor_enrolled/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:67:\"tutor_enrolled/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:67:\"tutor_enrolled/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:48:\"tutor_enrolled/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:31:\"tutor_enrolled/([^/]+)/embed/?$\";s:62:\"index.php?post_type=tutor_enrolled&name=$matches[1]&embed=true\";s:35:\"tutor_enrolled/([^/]+)/trackback/?$\";s:56:\"index.php?post_type=tutor_enrolled&name=$matches[1]&tb=1\";s:43:\"tutor_enrolled/([^/]+)/page/?([0-9]{1,})/?$\";s:69:\"index.php?post_type=tutor_enrolled&name=$matches[1]&paged=$matches[2]\";s:50:\"tutor_enrolled/([^/]+)/comment-page-([0-9]{1,})/?$\";s:69:\"index.php?post_type=tutor_enrolled&name=$matches[1]&cpage=$matches[2]\";s:51:\"tutor_enrolled/([^/]+)/wc/file/transient(/(.*))?/?$\";s:81:\"index.php?post_type=tutor_enrolled&name=$matches[1]&wc/file/transient=$matches[3]\";s:40:\"tutor_enrolled/([^/]+)/wc-api(/(.*))?/?$\";s:70:\"index.php?post_type=tutor_enrolled&name=$matches[1]&wc-api=$matches[3]\";s:57:\"tutor_enrolled/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:68:\"tutor_enrolled/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:46:\"tutor_enrolled/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:57:\"tutor_enrolled/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:39:\"tutor_enrolled/([^/]+)(?:/([0-9]+))?/?$\";s:68:\"index.php?post_type=tutor_enrolled&name=$matches[1]&page=$matches[2]\";s:31:\"tutor_enrolled/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:41:\"tutor_enrolled/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:61:\"tutor_enrolled/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:56:\"tutor_enrolled/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:56:\"tutor_enrolled/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:37:\"tutor_enrolled/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:12:\"robots\\.txt$\";s:18:\"index.php?robots=1\";s:13:\"favicon\\.ico$\";s:19:\"index.php?favicon=1\";s:12:\"sitemap\\.xml\";s:23:\"index.php?sitemap=index\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:28:\"wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:17:\"wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:37:\"comments/wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:26:\"comments/wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:40:\"search/(.+)/wc/file/transient(/(.*))?/?$\";s:53:\"index.php?s=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"search/(.+)/wc-api(/(.*))?/?$\";s:42:\"index.php?s=$matches[1]&wc-api=$matches[3]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:43:\"author/([^/]+)/wc/file/transient(/(.*))?/?$\";s:63:\"index.php?author_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"author/([^/]+)/wc-api(/(.*))?/?$\";s:52:\"index.php?author_name=$matches[1]&wc-api=$matches[3]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:93:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc/file/transient=$matches[5]\";s:54:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:82:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc-api=$matches[5]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:52:\"([0-9]{4})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:77:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc/file/transient=$matches[4]\";s:41:\"([0-9]{4})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:66:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc-api=$matches[4]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:39:\"([0-9]{4})/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?year=$matches[1]&wc/file/transient=$matches[3]\";s:28:\"([0-9]{4})/wc-api(/(.*))?/?$\";s:45:\"index.php?year=$matches[1]&wc-api=$matches[3]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:36:\"(.?.+?)/wc/file/transient(/(.*))?/?$\";s:60:\"index.php?pagename=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"(.?.+?)/wc-api(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&wc-api=$matches[3]\";s:28:\"(.?.+?)/order-pay(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&order-pay=$matches[3]\";s:33:\"(.?.+?)/order-received(/(.*))?/?$\";s:57:\"index.php?pagename=$matches[1]&order-received=$matches[3]\";s:25:\"(.?.+?)/orders(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&orders=$matches[3]\";s:29:\"(.?.+?)/view-order(/(.*))?/?$\";s:53:\"index.php?pagename=$matches[1]&view-order=$matches[3]\";s:28:\"(.?.+?)/downloads(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&downloads=$matches[3]\";s:31:\"(.?.+?)/edit-account(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-account=$matches[3]\";s:31:\"(.?.+?)/edit-address(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-address=$matches[3]\";s:34:\"(.?.+?)/payment-methods(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&payment-methods=$matches[3]\";s:32:\"(.?.+?)/lost-password(/(.*))?/?$\";s:56:\"index.php?pagename=$matches[1]&lost-password=$matches[3]\";s:34:\"(.?.+?)/customer-logout(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&customer-logout=$matches[3]\";s:37:\"(.?.+?)/add-payment-method(/(.*))?/?$\";s:61:\"index.php?pagename=$matches[1]&add-payment-method=$matches[3]\";s:40:\"(.?.+?)/delete-payment-method(/(.*))?/?$\";s:64:\"index.php?pagename=$matches[1]&delete-payment-method=$matches[3]\";s:45:\"(.?.+?)/set-default-payment-method(/(.*))?/?$\";s:69:\"index.php?pagename=$matches[1]&set-default-payment-method=$matches[3]\";s:42:\".?.+?/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\".?.+?/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\".?.+?/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\".?.+?/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:36:\"([^/]+)/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?name=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"([^/]+)/wc-api(/(.*))?/?$\";s:45:\"index.php?name=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\"[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\"[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}','on'),
(31,'hack_file','0','on'),
(32,'blog_charset','UTF-8','on'),
(33,'moderation_keys','','off'),
(34,'active_plugins','a:8:{i:0;s:23:\"bice-core/bice-core.php\";i:1;s:41:\"bice-firebase-auth/bice-firebase-auth.php\";i:2;s:31:\"bice-lms-core/bice-lms-core.php\";i:3;s:21:\"cashfree/cashfree.php\";i:4;s:23:\"elementor/elementor.php\";i:5;s:15:\"tutor/tutor.php\";i:6;s:29:\"woo-razorpay/woo-razorpay.php\";i:7;s:27:\"woocommerce/woocommerce.php\";}','on'),
(35,'category_base','','on'),
(36,'ping_sites','https://rpc.pingomatic.com/','on'),
(37,'comment_max_links','2','on'),
(38,'gmt_offset','0','on'),
(39,'default_email_category','1','on'),
(40,'recently_edited','','off'),
(41,'template','bice-lms','on'),
(42,'stylesheet','bice-lms','on'),
(43,'comment_registration','0','on'),
(44,'html_type','text/html','on'),
(45,'use_trackback','0','on'),
(46,'default_role','subscriber','on'),
(47,'db_version','61833','on'),
(48,'uploads_use_yearmonth_folders','1','on'),
(49,'upload_path','','on'),
(50,'blog_public','1','on'),
(51,'default_link_category','2','on'),
(52,'show_on_front','posts','on'),
(53,'tag_base','','on'),
(54,'show_avatars','1','on'),
(55,'avatar_rating','G','on'),
(56,'upload_url_path','','on'),
(57,'thumbnail_size_w','150','on'),
(58,'thumbnail_size_h','150','on'),
(59,'thumbnail_crop','1','on'),
(60,'medium_size_w','300','on'),
(61,'medium_size_h','300','on'),
(62,'avatar_default','mystery','on'),
(63,'large_size_w','1024','on'),
(64,'large_size_h','1024','on'),
(65,'image_default_link_type','none','on'),
(66,'image_default_size','','on'),
(67,'image_default_align','','on'),
(68,'close_comments_for_old_posts','0','on'),
(69,'close_comments_days_old','14','on'),
(70,'thread_comments','1','on'),
(71,'thread_comments_depth','5','on'),
(72,'page_comments','0','on'),
(73,'comments_per_page','50','on'),
(74,'default_comments_page','newest','on'),
(75,'comment_order','asc','on'),
(76,'sticky_posts','a:0:{}','on'),
(77,'widget_categories','a:0:{}','on'),
(78,'widget_text','a:0:{}','on'),
(79,'widget_rss','a:0:{}','on'),
(80,'uninstall_plugins','a:2:{s:23:\"elementor/elementor.php\";a:2:{i:0;s:21:\"Elementor\\Maintenance\";i:1;s:9:\"uninstall\";}s:15:\"tutor/tutor.php\";a:2:{i:0;s:11:\"TUTOR\\Tutor\";i:1;s:15:\"tutor_uninstall\";}}','off'),
(81,'timezone_string','Asia/Kolkata','on'),
(82,'page_for_posts','0','on'),
(83,'page_on_front','0','on'),
(84,'default_post_format','0','on'),
(85,'link_manager_enabled','0','on'),
(86,'finished_splitting_shared_terms','1','on'),
(87,'site_icon','0','on'),
(88,'medium_large_size_w','768','on'),
(89,'medium_large_size_h','0','on'),
(90,'wp_page_for_privacy_policy','3','on'),
(91,'show_comments_cookies_opt_in','1','on'),
(92,'admin_email_lifespan','1811250048','on'),
(93,'disallowed_keys','','off'),
(94,'comment_previously_approved','1','on'),
(95,'auto_plugin_theme_update_emails','a:0:{}','off'),
(96,'auto_update_core_dev','enabled','on'),
(97,'auto_update_core_minor','enabled','on'),
(98,'auto_update_core_major','enabled','on'),
(99,'wp_force_deactivated_plugins','a:0:{}','on'),
(100,'wp_attachment_pages_enabled','0','on'),
(101,'wp_notes_notify','1','on'),
(102,'initial_db_version','61833','on'),
(103,'bwp_user_roles','a:8:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:146:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;s:12:\"manage_tutor\";b:1;s:23:\"manage_tutor_instructor\";b:1;s:17:\"edit_tutor_course\";b:1;s:17:\"read_tutor_course\";b:1;s:19:\"delete_tutor_course\";b:1;s:20:\"delete_tutor_courses\";b:1;s:18:\"edit_tutor_courses\";b:1;s:17:\"edit_tutor_lesson\";b:1;s:17:\"read_tutor_lesson\";b:1;s:19:\"delete_tutor_lesson\";b:1;s:20:\"delete_tutor_lessons\";b:1;s:18:\"edit_tutor_lessons\";b:1;s:21:\"publish_tutor_lessons\";b:1;s:15:\"edit_tutor_quiz\";b:1;s:15:\"read_tutor_quiz\";b:1;s:17:\"delete_tutor_quiz\";b:1;s:20:\"delete_tutor_quizzes\";b:1;s:18:\"edit_tutor_quizzes\";b:1;s:21:\"publish_tutor_quizzes\";b:1;s:19:\"edit_tutor_question\";b:1;s:19:\"read_tutor_question\";b:1;s:21:\"delete_tutor_question\";b:1;s:22:\"delete_tutor_questions\";b:1;s:20:\"edit_tutor_questions\";b:1;s:23:\"publish_tutor_questions\";b:1;s:21:\"publish_tutor_courses\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;s:42:\"elementor_atomic_widgets_access_styles_tab\";b:1;s:45:\"elementor_atomic_widgets_edit_local_css_class\";b:1;s:37:\"elementor_global_classes_update_class\";b:1;s:37:\"elementor_global_classes_remove_class\";b:1;s:36:\"elementor_global_classes_apply_class\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:38:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:42:\"elementor_atomic_widgets_access_styles_tab\";b:1;s:45:\"elementor_atomic_widgets_edit_local_css_class\";b:1;s:37:\"elementor_global_classes_remove_class\";b:1;s:36:\"elementor_global_classes_apply_class\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:14:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:42:\"elementor_atomic_widgets_access_styles_tab\";b:1;s:45:\"elementor_atomic_widgets_edit_local_css_class\";b:1;s:37:\"elementor_global_classes_remove_class\";b:1;s:36:\"elementor_global_classes_apply_class\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:9:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:42:\"elementor_atomic_widgets_access_styles_tab\";b:1;s:45:\"elementor_atomic_widgets_edit_local_css_class\";b:1;s:37:\"elementor_global_classes_remove_class\";b:1;s:36:\"elementor_global_classes_apply_class\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:16:\"tutor_instructor\";a:2:{s:4:\"name\";s:16:\"Tutor Instructor\";s:12:\"capabilities\";a:28:{s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:4:\"read\";b:1;s:12:\"upload_files\";b:1;s:23:\"manage_tutor_instructor\";b:1;s:17:\"edit_tutor_course\";b:1;s:17:\"read_tutor_course\";b:1;s:19:\"delete_tutor_course\";b:1;s:20:\"delete_tutor_courses\";b:1;s:18:\"edit_tutor_courses\";b:1;s:17:\"edit_tutor_lesson\";b:1;s:17:\"read_tutor_lesson\";b:1;s:19:\"delete_tutor_lesson\";b:1;s:20:\"delete_tutor_lessons\";b:1;s:18:\"edit_tutor_lessons\";b:1;s:21:\"publish_tutor_lessons\";b:1;s:15:\"edit_tutor_quiz\";b:1;s:15:\"read_tutor_quiz\";b:1;s:17:\"delete_tutor_quiz\";b:1;s:20:\"delete_tutor_quizzes\";b:1;s:18:\"edit_tutor_quizzes\";b:1;s:21:\"publish_tutor_quizzes\";b:1;s:19:\"edit_tutor_question\";b:1;s:19:\"read_tutor_question\";b:1;s:21:\"delete_tutor_question\";b:1;s:22:\"delete_tutor_questions\";b:1;s:20:\"edit_tutor_questions\";b:1;s:23:\"publish_tutor_questions\";b:1;}}s:8:\"customer\";a:2:{s:4:\"name\";s:8:\"Customer\";s:12:\"capabilities\";a:1:{s:4:\"read\";b:1;}}s:12:\"shop_manager\";a:2:{s:4:\"name\";s:12:\"Shop manager\";s:12:\"capabilities\";a:97:{s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:4:\"read\";b:1;s:18:\"read_private_pages\";b:1;s:18:\"read_private_posts\";b:1;s:10:\"edit_posts\";b:1;s:10:\"edit_pages\";b:1;s:20:\"edit_published_posts\";b:1;s:20:\"edit_published_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"edit_private_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:17:\"edit_others_pages\";b:1;s:13:\"publish_posts\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_posts\";b:1;s:12:\"delete_pages\";b:1;s:20:\"delete_private_pages\";b:1;s:20:\"delete_private_posts\";b:1;s:22:\"delete_published_pages\";b:1;s:22:\"delete_published_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:19:\"delete_others_pages\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:17:\"moderate_comments\";b:1;s:12:\"upload_files\";b:1;s:6:\"export\";b:1;s:6:\"import\";b:1;s:10:\"list_users\";b:1;s:18:\"edit_theme_options\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;s:42:\"elementor_atomic_widgets_access_styles_tab\";b:1;s:45:\"elementor_atomic_widgets_edit_local_css_class\";b:1;s:37:\"elementor_global_classes_remove_class\";b:1;s:36:\"elementor_global_classes_apply_class\";b:1;}}}','on'),
(104,'fresh_site','0','off'),
(105,'user_count','2','off'),
(106,'widget_block','a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:227:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:146:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:150:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}','auto'),
(107,'sidebars_widgets','a:2:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:13:\"array_version\";i:3;}','auto'),
(108,'widget_pages','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(109,'widget_calendar','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(110,'widget_archives','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(111,'widget_media_audio','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(112,'widget_media_image','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(113,'widget_media_gallery','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(114,'widget_media_video','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(115,'widget_meta','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(116,'widget_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(117,'widget_recent-posts','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(118,'widget_recent-comments','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(119,'widget_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(120,'widget_nav_menu','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(121,'widget_custom_html','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(125,'elementor_active_kit','4','auto'),
(126,'elementor_font_display','swap','auto'),
(127,'elementor_onboarding_pending','1','auto'),
(128,'elementor_onboarding_activated_at','1795698058','auto'),
(131,'tutor_option','a:31:{s:19:\"pagination_per_page\";s:2:\"20\";s:33:\"course_allow_upload_private_files\";s:1:\"1\";s:26:\"display_course_instructors\";s:1:\"1\";s:24:\"enable_q_and_a_on_course\";s:1:\"1\";s:19:\"courses_col_per_row\";s:1:\"3\";s:16:\"courses_per_page\";s:2:\"12\";s:21:\"course_permalink_base\";s:6:\"course\";s:21:\"lesson_permalink_base\";s:7:\"lessons\";s:22:\"quiz_when_time_expires\";s:10:\"autosubmit\";s:17:\"quiz_grade_method\";s:13:\"highest_grade\";s:21:\"enable_public_profile\";s:1:\"1\";s:17:\"email_to_students\";a:2:{s:14:\"quiz_completed\";s:1:\"1\";s:16:\"completed_course\";s:1:\"1\";}s:20:\"email_to_instructors\";a:4:{s:28:\"a_student_enrolled_in_course\";s:1:\"1\";s:26:\"a_student_completed_course\";s:1:\"1\";s:26:\"a_student_completed_lesson\";s:1:\"1\";s:25:\"a_student_placed_question\";s:1:\"1\";}s:15:\"email_from_name\";s:13:\"BICE Learning\";s:18:\"email_from_address\";s:25:\"admin@bice-learning.local\";s:17:\"email_footer_text\";s:0:\"\";s:24:\"earning_admin_commission\";s:2:\"20\";s:29:\"earning_instructor_commission\";s:2:\"80\";s:11:\"monetize_by\";s:2:\"wc\";s:13:\"currency_code\";s:3:\"USD\";s:17:\"currency_position\";s:4:\"left\";s:18:\"thousand_separator\";s:1:\",\";s:17:\"decimal_separator\";s:1:\".\";s:18:\"number_of_decimals\";s:1:\"2\";s:20:\"is_coupon_applicable\";s:2:\"on\";s:23:\"supported_video_sources\";a:6:{i:0;s:5:\"html5\";i:1;s:12:\"external_url\";i:2;s:7:\"youtube\";i:3;s:5:\"vimeo\";i:4;s:8:\"embedded\";i:5;s:9:\"shortcode\";}s:23:\"tutor_dashboard_page_id\";i:5;s:21:\"student_register_page\";i:6;s:24:\"instructor_register_page\";i:7;s:18:\"tutor_cart_page_id\";i:15;s:22:\"tutor_checkout_page_id\";i:16;}','auto'),
(132,'tutor_version','4.2.3','auto'),
(133,'tutor_first_activation_time','1795698058','auto'),
(134,'tutor_wizard','active','auto'),
(137,'elementor_landing_pages_activation','0','auto'),
(138,'elementor_version','4.4.2','auto'),
(139,'elementor_install_history','a:1:{s:5:\"4.4.2\";i:1795698059;}','auto'),
(140,'widget_tutor_course_widget','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(141,'tutor_gdpr_db_schema_version','1.1.0','off'),
(142,'elementor_events_db_version','1.0.0','off'),
(143,'tutor_removed_edit_other_items_permission','1','off'),
(144,'tutor_removed_read_private_items_permission','1','off'),
(146,'action_scheduler_hybrid_store_demarkation','8','auto'),
(147,'schema-ActionScheduler_StoreSchema','8.0.1795698063','auto'),
(148,'schema-ActionScheduler_LoggerSchema','3.0.1795698063','auto'),
(154,'woocommerce_newly_installed','no','auto'),
(155,'woocommerce_order_stats_has_fulfillment_column','no','off'),
(156,'woocommerce_schema_version','920','auto'),
(157,'woocommerce_store_address','','on'),
(158,'woocommerce_store_address_2','','on'),
(159,'woocommerce_store_city','','on'),
(160,'woocommerce_default_country','US:CA','on'),
(161,'woocommerce_store_postcode','','on'),
(162,'woocommerce_allowed_countries','all','on'),
(163,'woocommerce_all_except_countries','','on'),
(164,'woocommerce_specific_allowed_countries','','on'),
(165,'woocommerce_ship_to_countries','','on'),
(166,'woocommerce_specific_ship_to_countries','','on'),
(167,'woocommerce_default_customer_address','base','on'),
(168,'woocommerce_address_autocomplete_enabled','no','on'),
(169,'woocommerce_calc_taxes','no','on'),
(170,'woocommerce_enable_coupons','yes','on'),
(171,'woocommerce_calc_discounts_sequentially','no','off'),
(172,'woocommerce_currency','INR','on'),
(173,'woocommerce_currency_pos','left','on'),
(174,'woocommerce_price_thousand_sep',',','on'),
(175,'woocommerce_price_decimal_sep','.','on'),
(176,'woocommerce_price_num_decimals','2','on'),
(177,'woocommerce_shop_page_id','9','on'),
(178,'woocommerce_cart_redirect_after_add','no','on'),
(179,'woocommerce_enable_ajax_add_to_cart','yes','on'),
(180,'woocommerce_placeholder_image','8','on'),
(181,'woocommerce_weight_unit','lbs','on'),
(182,'woocommerce_dimension_unit','in','on'),
(183,'woocommerce_enable_reviews','yes','on'),
(184,'woocommerce_review_rating_verification_label','yes','off'),
(185,'woocommerce_review_rating_verification_required','no','off'),
(186,'woocommerce_enable_review_rating','yes','on'),
(187,'woocommerce_review_rating_required','yes','off'),
(188,'woocommerce_manage_stock','yes','on'),
(189,'woocommerce_hold_stock_minutes','60','off'),
(190,'woocommerce_notify_low_stock','yes','off'),
(191,'woocommerce_notify_no_stock','yes','off'),
(192,'woocommerce_notify_backorder','yes','off'),
(193,'woocommerce_stock_email_recipient','admin@bice-learning.local','off'),
(194,'woocommerce_notify_low_stock_amount','2','off'),
(195,'woocommerce_notify_no_stock_amount','0','on'),
(196,'woocommerce_hide_out_of_stock_items','no','on'),
(197,'woocommerce_stock_format','','on'),
(198,'woocommerce_file_download_method','force','off'),
(199,'woocommerce_downloads_redirect_fallback_allowed','no','off'),
(200,'woocommerce_downloads_require_login','no','off'),
(201,'woocommerce_downloads_grant_access_after_payment','yes','off'),
(202,'woocommerce_downloads_deliver_inline','','off'),
(203,'woocommerce_downloads_add_hash_to_filename','yes','on'),
(204,'woocommerce_downloads_count_partial','yes','on'),
(206,'woocommerce_attribute_lookup_direct_updates','no','on'),
(207,'woocommerce_attribute_lookup_optimized_updates','no','on'),
(208,'woocommerce_product_match_featured_image_by_sku','no','on'),
(209,'woocommerce_prices_include_tax','no','on'),
(210,'woocommerce_tax_based_on','shipping','on'),
(211,'woocommerce_shipping_tax_class','inherit','on'),
(212,'woocommerce_tax_round_at_subtotal','no','on'),
(213,'woocommerce_tax_classes','','on'),
(214,'woocommerce_tax_display_shop','excl','on'),
(215,'woocommerce_tax_display_cart','excl','on'),
(216,'woocommerce_price_display_suffix','','on'),
(217,'woocommerce_tax_total_display','itemized','off'),
(218,'woocommerce_enable_shipping_calc','yes','off'),
(219,'woocommerce_shipping_cost_requires_address','no','on'),
(220,'woocommerce_shipping_hide_rates_when_free','no','off'),
(221,'woocommerce_ship_to_destination','billing','off'),
(222,'woocommerce_shipping_debug_mode','no','on'),
(223,'woocommerce_enable_guest_checkout','no','off'),
(224,'woocommerce_enable_checkout_login_reminder','no','off'),
(225,'woocommerce_enable_delayed_account_creation','no','off'),
(226,'woocommerce_enable_signup_and_login_from_checkout','yes','off'),
(227,'woocommerce_enable_myaccount_registration','no','off'),
(228,'woocommerce_registration_generate_password','yes','off'),
(229,'woocommerce_registration_generate_username','yes','off'),
(230,'woocommerce_erasure_request_removes_order_data','no','off'),
(231,'woocommerce_erasure_request_removes_download_data','no','off'),
(232,'woocommerce_allow_bulk_remove_personal_data','no','off'),
(233,'woocommerce_registration_privacy_policy_text','Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].','on'),
(234,'woocommerce_checkout_privacy_policy_text','Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].','on'),
(235,'woocommerce_delete_inactive_accounts','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),
(236,'woocommerce_trash_pending_orders','','off'),
(237,'woocommerce_trash_failed_orders','','off'),
(238,'woocommerce_trash_cancelled_orders','','off'),
(239,'woocommerce_anonymize_refunded_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),
(240,'woocommerce_anonymize_completed_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),
(241,'woocommerce_email_from_address','admin@bice-learning.local','off'),
(242,'woocommerce_email_reply_to_enabled','no','off'),
(243,'woocommerce_email_reply_to_name','','off'),
(244,'woocommerce_email_reply_to_address','','off'),
(245,'woocommerce_email_header_image','','off'),
(246,'woocommerce_email_header_image_width','120','on'),
(247,'woocommerce_email_header_alignment','left','on'),
(248,'woocommerce_email_font_family','Helvetica','on'),
(249,'woocommerce_email_footer_text','{site_title}<br />{store_address}','off'),
(250,'woocommerce_email_base_color','#111111','off'),
(251,'woocommerce_email_background_color','#FFFFFF','off'),
(252,'woocommerce_email_body_background_color','#FFFFFF','off'),
(253,'woocommerce_email_text_color','#111111','off'),
(254,'woocommerce_email_footer_text_color','#111111','off'),
(255,'woocommerce_email_auto_sync_with_theme','yes','off'),
(256,'woocommerce_pos_store_address','','on'),
(257,'woocommerce_pos_store_phone','','on'),
(258,'woocommerce_pos_store_email','admin@bice-learning.local','on'),
(259,'woocommerce_pos_refund_returns_policy','','on'),
(260,'woocommerce_cart_page_id','10','off'),
(261,'woocommerce_checkout_page_id','11','off'),
(262,'woocommerce_myaccount_page_id','12','off'),
(263,'woocommerce_terms_page_id','','off'),
(264,'woocommerce_refund_returns_page_id','13','off'),
(265,'woocommerce_force_ssl_checkout','no','on'),
(266,'woocommerce_unforce_ssl_checkout','no','on'),
(267,'woocommerce_checkout_pay_endpoint','order-pay','on'),
(268,'woocommerce_checkout_order_received_endpoint','order-received','on'),
(269,'woocommerce_myaccount_add_payment_method_endpoint','add-payment-method','on'),
(270,'woocommerce_myaccount_delete_payment_method_endpoint','delete-payment-method','on'),
(271,'woocommerce_myaccount_set_default_payment_method_endpoint','set-default-payment-method','on'),
(272,'woocommerce_myaccount_orders_endpoint','orders','on'),
(273,'woocommerce_myaccount_view_order_endpoint','view-order','on'),
(274,'woocommerce_myaccount_downloads_endpoint','downloads','on'),
(275,'woocommerce_myaccount_edit_account_endpoint','edit-account','on'),
(276,'woocommerce_myaccount_edit_address_endpoint','edit-address','on'),
(277,'woocommerce_myaccount_payment_methods_endpoint','payment-methods','on'),
(278,'woocommerce_myaccount_lost_password_endpoint','lost-password','on'),
(279,'woocommerce_logout_endpoint','customer-logout','on'),
(280,'woocommerce_allow_tracking','no','on'),
(281,'woocommerce_show_marketplace_suggestions','yes','off'),
(282,'woocommerce_custom_orders_table_enabled','yes','on'),
(283,'woocommerce_analytics_enabled','yes','on'),
(284,'woocommerce_feature_rate_limit_checkout_enabled','no','on'),
(285,'woocommerce_feature_order_withdrawal_enabled','no','on'),
(286,'woocommerce_queue_flush_rewrite_rules','no','auto'),
(287,'woocommerce_feature_order_attribution_enabled','yes','on'),
(288,'woocommerce_hpos_datastore_caching_enabled','no','on'),
(289,'woocommerce_feature_remote_logging_enabled','yes','on'),
(290,'woocommerce_feature_deferred_transactional_emails_enabled','no','on'),
(291,'woocommerce_feature_customer_review_request_enabled','no','on'),
(292,'woocommerce_feature_email_improvements_enabled','yes','on'),
(295,'woocommerce_email_improvements_disabled_count','1','auto'),
(296,'woocommerce_email_improvements_first_disabled_at','2026-11-26 13:01:04','auto'),
(297,'woocommerce_email_improvements_last_disabled_at','2026-11-26 13:01:04','auto'),
(298,'woocommerce_feature_blueprint_enabled','yes','on'),
(299,'woocommerce_feature_cost_of_goods_sold_enabled','no','on'),
(300,'woocommerce_feature_product_gallery_videos_enabled','no','on'),
(301,'woocommerce_hpos_fts_index_enabled','no','on'),
(302,'woocommerce_feature_block_email_editor_enabled','no','on'),
(303,'woocommerce_feature_wc_visual_attribute_enabled','no','on'),
(304,'woocommerce_feature_destroy-empty-sessions_enabled','no','on'),
(305,'woocommerce_feature_rest_api_caching_enabled','no','on'),
(306,'woocommerce_cart_save_for_later_enabled','no','on'),
(307,'woocommerce_product_wishlist_enabled','no','on'),
(308,'woocommerce_feature_product_instance_caching_enabled','yes','on'),
(309,'woocommerce_feature_customer_stock_notifications_enabled','no','on'),
(310,'woocommerce_feature_block_editor_unified_assets_enabled','no','on'),
(311,'woocommerce_feature_extensible_abilities_enabled','no','on'),
(312,'woocommerce_single_image_width','600','on'),
(313,'woocommerce_thumbnail_image_width','300','on'),
(314,'woocommerce_checkout_highlight_required_fields','yes','on'),
(315,'woocommerce_demo_store','no','off'),
(316,'wc_downloads_approved_directories_mode','enabled','auto'),
(317,'woocommerce_permalinks','a:5:{s:12:\"product_base\";s:7:\"product\";s:13:\"category_base\";s:16:\"product-category\";s:8:\"tag_base\";s:11:\"product-tag\";s:14:\"attribute_base\";s:0:\"\";s:22:\"use_verbose_page_rules\";b:0;}','auto'),
(321,'product_cat_children','a:0:{}','auto'),
(322,'default_product_cat','15','auto'),
(325,'woocommerce_paypal_settings','a:25:{s:7:\"enabled\";s:2:\"no\";s:5:\"title\";s:6:\"PayPal\";s:11:\"description\";s:85:\"Pay via PayPal; you can pay with your credit card if you don\'t have a PayPal account.\";s:5:\"email\";s:25:\"admin@bice-learning.local\";s:8:\"advanced\";s:0:\"\";s:8:\"testmode\";s:2:\"no\";s:13:\"paymentaction\";s:4:\"sale\";s:14:\"paypal_buttons\";s:3:\"yes\";s:14:\"invoice_prefix\";s:3:\"WC-\";s:13:\"send_shipping\";s:3:\"yes\";s:16:\"address_override\";s:2:\"no\";s:5:\"debug\";s:2:\"no\";s:9:\"image_url\";s:0:\"\";s:16:\"ipn_notification\";s:3:\"yes\";s:14:\"receiver_email\";s:25:\"admin@bice-learning.local\";s:14:\"identity_token\";s:0:\"\";s:11:\"api_details\";s:0:\"\";s:12:\"api_username\";s:0:\"\";s:12:\"api_password\";s:0:\"\";s:13:\"api_signature\";s:0:\"\";s:20:\"sandbox_api_username\";s:0:\"\";s:20:\"sandbox_api_password\";s:0:\"\";s:21:\"sandbox_api_signature\";s:0:\"\";s:28:\"transact_onboarding_complete\";s:2:\"no\";s:12:\"_should_load\";s:2:\"no\";}','on'),
(326,'woocommerce_version','11.3.1','auto'),
(327,'woocommerce_db_version','11.3.1','auto'),
(328,'woocommerce_store_id','d2fea387-a807-4945-988b-41e0ffa60656','auto'),
(329,'woocommerce_admin_install_timestamp','1795698064','auto'),
(330,'woocommerce_inbox_variant_assignment','2','auto'),
(331,'woocommerce_remote_variant_assignment','81','auto'),
(332,'woocommerce_attribute_lookup_enabled','no','auto'),
(334,'woocommerce_admin_notices','a:0:{}','auto'),
(335,'woocommerce_maxmind_geolocation_settings','a:1:{s:15:\"database_prefix\";s:32:\"y1wbFmZ3RnDL29UKyhBuJH2B3dGZ1PSl\";}','on'),
(337,'widget_woocommerce_widget_cart','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(338,'widget_woocommerce_layered_nav_filters','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(339,'widget_woocommerce_layered_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(340,'widget_woocommerce_price_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(341,'widget_woocommerce_product_categories','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(342,'widget_woocommerce_product_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(343,'widget_woocommerce_product_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(344,'widget_woocommerce_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(345,'widget_woocommerce_recently_viewed_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(346,'widget_woocommerce_top_rated_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(347,'widget_woocommerce_recent_reviews','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(348,'widget_woocommerce_rating_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(349,'widget_wc_brands_brand_description','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(350,'widget_woocommerce_brand_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(351,'widget_wc_brands_brand_thumbnails','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),
(355,'woocommerce_checkout_phone_field','optional','auto'),
(356,'woocommerce_checkout_company_field','hidden','auto'),
(357,'woocommerce_checkout_address_2_field','optional','auto'),
(361,'rzp_webhook_setup','yes','auto'),
(369,'current_theme_supports_woocommerce','no','auto'),
(370,'elementor_remote_info_feed_data','a:3:{i:0;a:5:{s:5:\"title\";s:29:\"Introducing the Elementor MCP\";s:7:\"excerpt\";s:199:\"The Elementor MCP lets you connect Elementor sites to Claude, Codex, Cursor, or others, so they can build pages, edit elements, and work with your design system as real, editable Elementor structure.\";s:7:\"created\";i:1789585685;s:5:\"badge\";s:3:\"NEW\";s:3:\"url\";s:120:\"https://elementor.com/blog/elementor-mcp-launch/?utm_source=wp-overview-widget&utm_medium=wp-dash&utm_campaign=news-feed\";}i:1;a:5:{s:5:\"title\";s:43:\"Introducing Angie: Agentic AI for WordPress\";s:7:\"excerpt\";s:365:\"Meet Angie, agentic AI purpose-built for WordPress. Angie understands your site, connects to your tools, and takes real actions on your behalf. Its first capability, Angie Code, lets you describe any WordPress feature you can imagine and have it built for you in minutes. Production-ready, fully integrated with your site, and safe to test before it ever goes live.\";s:7:\"created\";i:1774270910;s:5:\"badge\";s:3:\"NEW\";s:3:\"url\";s:142:\"https://elementor.com/blog/introducing-angie-agentic-ai-for-wordpress/?utm_source=wp-overview-widget&utm_medium=wp-dash&utm_campaign=news-feed\";}i:2;a:5:{s:5:\"title\";s:59:\"The atomic foundation of version 4 is ready for real sites!\";s:7:\"excerpt\";s:296:\"The alpha phase is complete. Version 4 is now in beta, and the atomic foundation is ready to be used on real sites! This is the final step before the official release of version 4.0, activating the new features automatically on new sites, and becoming the default editing experience in Elementor.\";s:7:\"created\";i:1770651621;s:5:\"badge\";s:3:\"NEW\";s:3:\"url\";s:113:\"https://elementor.com/blog/editor-4-beta/?utm_source=wp-overview-widget&utm_medium=wp-dash&utm_campaign=news-feed\";}}','off'),
(373,'theme_mods_twentytwentyfive','a:4:{s:18:\"custom_css_post_id\";i:-1;s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1796036136;s:4:\"data\";a:3:{s:19:\"wp_inactive_widgets\";a:0:{}s:9:\"sidebar-1\";a:3:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";}s:9:\"sidebar-2\";a:2:{i:0;s:7:\"block-5\";i:1;s:7:\"block-6\";}}}s:19:\"wp_classic_sidebars\";a:0:{}s:18:\"nav_menu_locations\";a:0:{}}','off'),
(376,'jetpack_connection_active_plugins','a:1:{s:11:\"woocommerce\";a:1:{s:4:\"name\";s:11:\"WooCommerce\";}}','auto'),
(377,'recovery_keys','a:0:{}','off'),
(380,'wc_variation_gallery_migration_completed_at','1795698327','auto'),
(381,'action_scheduler_migration_status','complete','auto'),
(382,'as_has_wp_comment_logs','no','on'),
(383,'jetpack_options','a:1:{s:14:\"last_heartbeat\";i:1796035297;}','auto'),
(384,'tutor_batch_processor_instructor_capability_migrator','a:7:{s:6:\"offset\";i:0;s:9:\"completed\";b:1;s:11:\"total_items\";i:0;s:11:\"total_batch\";i:0;s:9:\"per_batch\";i:100;s:13:\"current_batch\";i:1;s:12:\"completed_at\";s:19:\"2026-11-26 13:05:27\";}','auto'),
(385,'tutor_batch_processor_quiz_attempt_migrator','a:7:{s:6:\"offset\";i:0;s:9:\"completed\";b:1;s:11:\"total_items\";i:0;s:11:\"total_batch\";i:0;s:9:\"per_batch\";i:100;s:13:\"current_batch\";i:1;s:12:\"completed_at\";s:19:\"2026-11-26 13:05:27\";}','auto'),
(386,'current_theme','BICE LMS','auto'),
(387,'theme_switched','','auto'),
(390,'theme_mods_bice-lms','a:3:{s:18:\"nav_menu_locations\";a:1:{s:7:\"primary\";i:20;}s:18:\"custom_css_post_id\";i:-1;s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1796035244;s:4:\"data\";a:1:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}}}}','on'),
(391,'elementor_cpt_support','a:3:{i:0;s:4:\"page\";i:1;s:4:\"post\";i:2;s:7:\"courses\";}','off'),
(392,'woocommerce_maybe_regenerate_images_hash','991b1ca641921cf0f5baf7a2fe85861b','auto'),
(394,'elementor_theme_builder_promotion_assets_data','a:2:{s:7:\"timeout\";i:1795701930;s:5:\"value\";s:128:\"{\"is_active\":true,\"url\":\"https:\\/\\/go.elementor.com\\/go-pro-theme-builder-bfcm-26\\/\",\"button_text\":\"Upgrade now, up to 40% off\"}\";}','off'),
(395,'woocommerce_custom_orders_table_created','yes','auto'),
(396,'woocommerce_coming_soon','yes','auto'),
(397,'woocommerce_store_pages_only','yes','auto'),
(398,'woocommerce_email_improvements_default_enabled','yes','auto'),
(399,'woocommerce_email_improvements_first_enabled_at','2026-11-26 13:05:30','auto'),
(400,'woocommerce_email_improvements_last_enabled_at','2026-11-26 13:05:30','auto'),
(401,'woocommerce_email_improvements_enabled_count','1','auto'),
(402,'woocommerce_customer_stock_notifications_allow_signups','yes','auto'),
(403,'woocommerce_analytics_scheduled_import','yes','auto'),
(404,'woocommerce_admin_scheduler_last_processed_order_modified_date','2026-11-26 13:23:08','off'),
(405,'woocommerce_admin_scheduler_last_processed_order_id','77','off'),
(406,'woocommerce_use_legacy_get_variations_price_hash','no','on'),
(407,'woocommerce_initial_installed_version','11.3.1','off'),
(408,'wc_blocks_db_schema_version','260','auto'),
(409,'elementor_atomic_widgets_db_version','1','auto'),
(410,'elementor_global_classes_db_version','4','auto'),
(411,'elementor_onboarding_redirect_event_queue','a:1:{i:0;a:1:{s:6:\"reason\";s:4:\"ajax\";}}','auto'),
(412,'wc_remote_inbox_notifications_stored_state','O:8:\"stdClass\":2:{s:22:\"there_were_no_products\";b:1;s:22:\"there_are_now_products\";b:0;}','off'),
(422,'finished_updating_comment_type','1','auto'),
(430,'course-category_children','a:0:{}','auto'),
(436,'woocommerce_task_list_tracked_completed_tasks','a:1:{i:0;s:8:\"products\";}','auto'),
(444,'_elementor_design_system_sync_css_meta','a:2:{s:4:\"time\";i:1795699447;i:0;b:0;}','auto'),
(461,'woocommerce_hooked_blocks_version','11.3.1','auto'),
(467,'woocommerce_admin_last_orders_milestone','1','auto'),
(490,'woocommerce_gateway_order','a:4:{s:33:\"_wc_offline_payment_methods_group\";i:0;s:4:\"bacs\";i:1;s:6:\"cheque\";i:2;s:3:\"cod\";i:3;}','auto'),
(493,'tutor-new-feature','4.2.3','auto'),
(510,'bice_core_flush_rewrites','0','auto'),
(550,'woocommerce_cashfree_settings','a:9:{s:7:\"enabled\";s:2:\"no\";s:6:\"app_id\";s:0:\"\";s:10:\"secret_key\";s:0:\"\";s:7:\"sandbox\";s:3:\"yes\";s:6:\"offers\";s:2:\"no\";s:8:\"payLater\";s:3:\"yes\";s:3:\"emi\";s:3:\"yes\";s:5:\"debug\";s:2:\"no\";s:12:\"instructions\";s:60:\"Pay securely via UPI, cards and netbanking through Cashfree.\";}','auto');
/*!40000 ALTER TABLE `bwp_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_postmeta`
--

DROP TABLE IF EXISTS `bwp_postmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_postmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `post_id` (`post_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB AUTO_INCREMENT=275 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_postmeta`
--

LOCK TABLES `bwp_postmeta` WRITE;
/*!40000 ALTER TABLE `bwp_postmeta` DISABLE KEYS */;
INSERT INTO `bwp_postmeta` VALUES
(1,2,'_wp_page_template','default'),
(2,3,'_wp_page_template','default'),
(3,4,'_elementor_edit_mode','builder'),
(4,4,'_elementor_template_type','kit'),
(5,8,'_wp_attached_file','woocommerce-placeholder.webp'),
(6,8,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1200;s:6:\"height\";i:1200;s:4:\"file\";s:28:\"woocommerce-placeholder.webp\";s:8:\"filesize\";i:9892;s:5:\"sizes\";a:7:{s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1746;s:9:\"uncropped\";b:0;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-100x100.webp\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:862;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-600x600.webp\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:3254;}s:6:\"medium\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1746;}s:5:\"large\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1024x1024.webp\";s:5:\"width\";i:1024;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:6322;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-150x150.webp\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1078;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-768x768.webp\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:4432;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(7,17,'_elementor_edit_mode','builder'),
(8,17,'_elementor_template_type','kit'),
(9,4,'_wp_page_template','default'),
(10,4,'_elementor_page_settings','a:1:{s:16:\"site_description\";s:52:\"Practical Excel, Power Query &amp; Power BI training\";}'),
(11,18,'_tutor_course_level','intermediate'),
(12,18,'_tutor_course_duration','a:2:{s:5:\"hours\";i:9;s:7:\"minutes\";i:30;}'),
(13,18,'_tutor_course_benefits','Build MIS reports that survive audits\nWrite XLOOKUP, INDEX-MATCH and dynamic arrays with confidence\nCreate pivot-table dashboards with slicers\nAutomate reports in minutes, not hours\nPresent data so managers act on it'),
(14,18,'_tutor_course_requirements','A laptop with Microsoft Excel 2016 or later (Excel 365 recommended)\nBasic computer skills - no prior Excel experience needed'),
(15,18,'_tutor_course_target_audience','College students preparing for internships and placements\nWorking professionals in MIS, finance, HR and operations\nSmall-business owners who want to manage their own data'),
(16,18,'_tutor_course_material_includes','12 practice workbooks (xslx)\nFormula cheat sheet PDF\nShortcut reference card\n2 real-world assignments'),
(34,38,'_regular_price','2999'),
(35,38,'_sale_price','1499'),
(36,38,'total_sales','0'),
(37,38,'_tax_status','taxable'),
(38,38,'_tax_class',''),
(39,38,'_manage_stock','no'),
(40,38,'_backorders','no'),
(41,38,'_sold_individually','no'),
(42,38,'_virtual','yes'),
(43,38,'_downloadable','no'),
(44,38,'_download_limit','-1'),
(45,38,'_download_expiry','-1'),
(46,38,'_stock',NULL),
(47,38,'_stock_status','instock'),
(48,38,'_wc_average_rating','0'),
(49,38,'_wc_review_count','0'),
(50,38,'_product_version','11.3.1'),
(51,38,'_price','1499'),
(52,18,'_tutor_course_product_id','38'),
(53,39,'_tutor_course_level','beginner'),
(54,39,'_tutor_course_duration','a:2:{s:5:\"hours\";i:2;s:7:\"minutes\";i:40;}'),
(55,39,'_tutor_course_benefits','Install and configure Power BI Desktop\nLoad and clean data from Excel and CSV\nBuild your first data model with relationships\nCreate interactive visuals and publish them'),
(56,39,'_tutor_course_requirements','Windows PC with Power BI Desktop (free download from Microsoft)'),
(57,39,'_tutor_course_target_audience','Absolute beginners in business intelligence\nExcel users moving to modern BI tools'),
(58,39,'_tutor_course_material_includes','Practice dataset (CSV)\nReport design checklist'),
(70,60,'_menu_item_type','custom'),
(71,60,'_menu_item_menu_item_parent','0'),
(72,60,'_menu_item_object_id','60'),
(73,60,'_menu_item_object','custom'),
(74,60,'_menu_item_target',''),
(75,60,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),
(76,60,'_menu_item_xfn',''),
(77,60,'_menu_item_url','https://bice.annaadhya.com/'),
(78,61,'_menu_item_type','post_type'),
(79,61,'_menu_item_menu_item_parent','0'),
(80,61,'_menu_item_object_id','52'),
(81,61,'_menu_item_object','page'),
(82,61,'_menu_item_target',''),
(83,61,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),
(84,61,'_menu_item_xfn',''),
(85,61,'_menu_item_url',''),
(86,62,'_menu_item_type','post_type'),
(87,62,'_menu_item_menu_item_parent','0'),
(88,62,'_menu_item_object_id','53'),
(89,62,'_menu_item_object','page'),
(90,62,'_menu_item_target',''),
(91,62,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),
(92,62,'_menu_item_xfn',''),
(93,62,'_menu_item_url',''),
(94,63,'_menu_item_type','post_type'),
(95,63,'_menu_item_menu_item_parent','0'),
(96,63,'_menu_item_object_id','54'),
(97,63,'_menu_item_object','page'),
(98,63,'_menu_item_target',''),
(99,63,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),
(100,63,'_menu_item_xfn',''),
(101,63,'_menu_item_url',''),
(102,64,'_menu_item_type','post_type'),
(103,64,'_menu_item_menu_item_parent','0'),
(104,64,'_menu_item_object_id','55'),
(105,64,'_menu_item_object','page'),
(106,64,'_menu_item_target',''),
(107,64,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),
(108,64,'_menu_item_xfn',''),
(109,64,'_menu_item_url',''),
(116,71,'_tutor_enrolled_by_order_id','70'),
(117,71,'_tutor_enrolled_by_product_id','38'),
(118,72,'_tutor_enrolled_by_order_id','70'),
(119,72,'_tutor_enrolled_by_product_id','38'),
(120,75,'_tutor_enrolled_by_order_id','74'),
(121,75,'_tutor_enrolled_by_product_id','38'),
(122,76,'_tutor_enrolled_by_order_id','74'),
(123,76,'_tutor_enrolled_by_product_id','38'),
(124,18,'_tutor_course_started','1795719419'),
(125,52,'_wp_page_template','page-templates/page-courses.php'),
(126,79,'_wp_page_template','page-templates/page-auth.php'),
(127,80,'_wp_attached_file','2026/11/course-placeholder.png'),
(128,80,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1344;s:6:\"height\";i:768;s:4:\"file\";s:30:\"2026/11/course-placeholder.png\";s:8:\"filesize\";i:77538;s:5:\"sizes\";a:9:{s:6:\"medium\";a:5:{s:4:\"file\";s:30:\"course-placeholder-300x171.png\";s:5:\"width\";i:300;s:6:\"height\";i:171;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:52194;}s:5:\"large\";a:5:{s:4:\"file\";s:31:\"course-placeholder-1024x585.png\";s:5:\"width\";i:1024;s:6:\"height\";i:585;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:376370;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:30:\"course-placeholder-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:30109;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:30:\"course-placeholder-768x439.png\";s:5:\"width\";i:768;s:6:\"height\";i:439;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:236870;}s:11:\"bice-course\";a:5:{s:4:\"file\";s:30:\"course-placeholder-640x400.png\";s:5:\"width\";i:640;s:6:\"height\";i:400;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:197722;}s:9:\"bice-hero\";a:5:{s:4:\"file\";s:31:\"course-placeholder-1200x768.png\";s:5:\"width\";i:1200;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:490790;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:30:\"course-placeholder-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:94515;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:30:\"course-placeholder-600x343.png\";s:5:\"width\";i:600;s:6:\"height\";i:343;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:160312;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:30:\"course-placeholder-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:15488;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:258:\"{\"AIGC\":{\"Label\":\"1\",\"ContentProducer\":\"001191110108MA01KP2T5U00000\",\"ProduceID\":\"2026113018515441b383ab030d4bfd\",\"ContentPropagator\":\"001191110108MA01KP2T5U00000\",\"PropagateID\":\"2026113018515441b383ab030d4bfd\",\"ReservedCode1\":\"ec0e\",\"ReservedCode2\":\"298e\"}}\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(129,81,'_wp_attached_file','2026/11/course-placeholder-2.png'),
(130,81,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1344;s:6:\"height\";i:768;s:4:\"file\";s:32:\"2026/11/course-placeholder-2.png\";s:8:\"filesize\";i:99572;s:5:\"sizes\";a:9:{s:6:\"medium\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-300x171.png\";s:5:\"width\";i:300;s:6:\"height\";i:171;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:50579;}s:5:\"large\";a:5:{s:4:\"file\";s:33:\"course-placeholder-2-1024x585.png\";s:5:\"width\";i:1024;s:6:\"height\";i:585;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:337564;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:27702;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-768x439.png\";s:5:\"width\";i:768;s:6:\"height\";i:439;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:215932;}s:11:\"bice-course\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-640x400.png\";s:5:\"width\";i:640;s:6:\"height\";i:400;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:185374;}s:9:\"bice-hero\";a:5:{s:4:\"file\";s:33:\"course-placeholder-2-1200x768.png\";s:5:\"width\";i:1200;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:443512;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:32:\"course-placeholder-2-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:82056;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-600x343.png\";s:5:\"width\";i:600;s:6:\"height\";i:343;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:147144;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:32:\"course-placeholder-2-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/jpeg\";s:8:\"filesize\";i:14503;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:258:\"{\"AIGC\":{\"Label\":\"1\",\"ContentProducer\":\"001191110108MA01KP2T5U00000\",\"ProduceID\":\"202611301852342b42e4b1e0fb4b48\",\"ContentPropagator\":\"001191110108MA01KP2T5U00000\",\"PropagateID\":\"202611301852342b42e4b1e0fb4b48\",\"ReservedCode1\":\"9cda\",\"ReservedCode2\":\"5f36\"}}\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),
(131,82,'_tutor_course_level','intermediate'),
(132,82,'_tutor_course_duration','a:2:{s:5:\"hours\";i:6;s:7:\"minutes\";i:20;}'),
(133,82,'_thumbnail_id','80'),
(134,83,'_price','1299'),
(135,83,'_regular_price','1299'),
(136,83,'_virtual','yes'),
(137,83,'_downloadable','no'),
(138,82,'_tutor_course_product_id','83'),
(139,84,'_tutor_course_level','advanced'),
(140,84,'_tutor_course_duration','a:2:{s:5:\"hours\";i:7;s:7:\"minutes\";i:15;}'),
(141,84,'_thumbnail_id','81'),
(142,85,'_price','1999'),
(143,85,'_regular_price','1999'),
(144,85,'_virtual','yes'),
(145,85,'_downloadable','no'),
(146,84,'_tutor_course_product_id','85'),
(147,86,'_tutor_course_level','beginner'),
(148,86,'_tutor_course_duration','a:2:{s:5:\"hours\";i:3;s:7:\"minutes\";i:45;}'),
(149,86,'_thumbnail_id','80'),
(178,18,'_thumbnail_id','81'),
(179,39,'_thumbnail_id','80'),
(186,116,'_tutor_enrolled_by_order_id','115'),
(187,116,'_tutor_enrolled_by_product_id','38'),
(188,117,'_tutor_enrolled_by_order_id','115'),
(189,117,'_tutor_enrolled_by_product_id','38'),
(200,120,'_tutor_enrolled_by_order_id','119'),
(201,120,'_tutor_enrolled_by_product_id','38'),
(204,125,'_tutor_enrolled_by_order_id','124'),
(205,125,'_tutor_enrolled_by_product_id','38'),
(206,127,'_tutor_enrolled_by_order_id','126'),
(207,127,'_tutor_enrolled_by_product_id','38'),
(208,129,'_bice_video_id','v3'),
(209,129,'_bice_video_duration_sec','420'),
(210,129,'_tutor_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v3\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"07\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:420;}'),
(211,129,'_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v3\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"07\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:420;}'),
(212,129,'_tutor_lesson_duration','420'),
(213,129,'_tutor_is_preview','1'),
(214,132,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(215,137,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(216,141,'_bice_video_id','v4'),
(217,141,'_bice_video_duration_sec','380'),
(218,141,'_tutor_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v4\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"06\";s:7:\"seconds\";s:2:\"20\";}s:12:\"duration_sec\";i:380;}'),
(219,141,'_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v4\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"06\";s:7:\"seconds\";s:2:\"20\";}s:12:\"duration_sec\";i:380;}'),
(220,141,'_tutor_lesson_duration','380'),
(221,141,'_tutor_is_preview','1'),
(222,146,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(223,151,'_bice_video_id','v5'),
(224,151,'_bice_video_duration_sec','300'),
(225,151,'_tutor_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v5\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"05\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:300;}'),
(226,151,'_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v5\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"05\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:300;}'),
(227,151,'_tutor_lesson_duration','300'),
(228,151,'_tutor_is_preview','1'),
(229,156,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(230,160,'_bice_video_id','v1'),
(231,160,'_tutor_lesson_duration','10'),
(232,160,'_tutor_is_preview','1'),
(233,161,'_tutor_lesson_duration','14'),
(234,162,'_tutor_lesson_duration','12'),
(235,163,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(236,165,'_tutor_lesson_duration','18'),
(237,166,'_tutor_lesson_duration','16'),
(238,167,'_tutor_lesson_duration','15'),
(239,168,'_tutor_lesson_duration','30'),
(240,170,'_tutor_lesson_duration','17'),
(241,171,'_tutor_lesson_duration','13'),
(242,172,'_tutor_lesson_duration','20'),
(243,173,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(244,175,'_tutor_lesson_duration','12'),
(245,176,'_tutor_lesson_duration','25'),
(246,177,'_tutor_lesson_duration','8'),
(247,179,'_bice_video_id','v2'),
(248,179,'_tutor_lesson_duration','10'),
(249,179,'_tutor_is_preview','1'),
(250,180,'_tutor_lesson_duration','8'),
(251,182,'_tutor_lesson_duration','14'),
(252,183,'_tutor_lesson_duration','18'),
(253,184,'_tutor_lesson_duration','15'),
(254,186,'_tutor_lesson_duration','12'),
(255,187,'_tutor_lesson_duration','13'),
(256,188,'_tutor_lesson_duration','10'),
(257,189,'quiz_option','a:7:{s:10:\"time_limit\";a:3:{s:5:\"value\";i:15;s:9:\"time_type\";s:4:\"mins\";s:11:\"check_limit\";i:1;}s:20:\"hide_question_number\";i:0;s:13:\"feedback_mode\";s:7:\"default\";s:16:\"attempts_allowed\";i:5;s:13:\"passing_grade\";i:70;s:28:\"max_question_allowed_at_once\";i:5;s:20:\"question_layout_view\";s:23:\"question_below_question\";}'),
(258,160,'_bice_resources','a:1:{i:0;a:3:{s:2:\"id\";s:2:\"r1\";s:5:\"label\";s:33:\"Excel shortcuts cheat sheet (PDF)\";s:4:\"file\";s:22:\"r1-excel-shortcuts.pdf\";}}'),
(259,165,'_bice_resources','a:1:{i:0;a:3:{s:2:\"id\";s:2:\"r2\";s:5:\"label\";s:29:\"XLOOKUP quick reference (PDF)\";s:4:\"file\";s:20:\"r2-xlookup-guide.pdf\";}}'),
(260,177,'_bice_resources','a:1:{i:0;a:3:{s:2:\"id\";s:2:\"r3\";s:5:\"label\";s:30:\"Capstone build checklist (PDF)\";s:4:\"file\";s:22:\"r3-pivot-checklist.pdf\";}}'),
(261,179,'_bice_resources','a:1:{i:0;a:3:{s:2:\"id\";s:2:\"r4\";s:5:\"label\";s:26:\"Power BI setup guide (PDF)\";s:4:\"file\";s:20:\"r4-powerbi-setup.pdf\";}}'),
(262,160,'_tutor_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v1\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"00\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:0;}'),
(263,160,'_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v1\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"00\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:0;}'),
(264,179,'_tutor_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v2\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"00\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:0;}'),
(265,179,'_video','a:4:{s:6:\"source\";s:4:\"bice\";s:11:\"source_bice\";s:2:\"v2\";s:7:\"runtime\";a:3:{s:5:\"hours\";s:2:\"00\";s:7:\"minutes\";s:2:\"00\";s:7:\"seconds\";s:2:\"00\";}s:12:\"duration_sec\";i:0;}'),
(266,191,'_tutor_enrolled_by_order_id','190'),
(267,191,'_tutor_enrolled_by_product_id','38'),
(268,194,'_tutor_enrolled_by_order_id','193'),
(269,194,'_tutor_enrolled_by_product_id','38'),
(270,18,'_tutor_course_price_type','paid'),
(271,82,'_tutor_course_price_type','paid'),
(272,84,'_tutor_course_price_type','paid'),
(273,39,'_tutor_course_price_type','free'),
(274,86,'_tutor_course_price_type','free');
/*!40000 ALTER TABLE `bwp_postmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_posts`
--

DROP TABLE IF EXISTS `bwp_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_posts` (
  `ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_author` bigint(20) unsigned NOT NULL DEFAULT 0,
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content` longtext NOT NULL,
  `post_title` text NOT NULL,
  `post_excerpt` text NOT NULL,
  `post_status` varchar(20) NOT NULL DEFAULT 'publish',
  `comment_status` varchar(20) NOT NULL DEFAULT 'open',
  `ping_status` varchar(20) NOT NULL DEFAULT 'open',
  `post_password` varchar(255) NOT NULL DEFAULT '',
  `post_name` varchar(200) NOT NULL DEFAULT '',
  `to_ping` text NOT NULL,
  `pinged` text NOT NULL,
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content_filtered` longtext NOT NULL,
  `post_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `guid` varchar(255) NOT NULL DEFAULT '',
  `menu_order` int(11) NOT NULL DEFAULT 0,
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) NOT NULL DEFAULT '',
  `comment_count` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`ID`),
  KEY `post_name` (`post_name`(191)),
  KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`ID`),
  KEY `post_parent` (`post_parent`),
  KEY `post_author` (`post_author`),
  KEY `type_status_author` (`post_type`,`post_status`,`post_author`)
) ENGINE=InnoDB AUTO_INCREMENT=195 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_posts`
--

LOCK TABLES `bwp_posts` WRITE;
/*!40000 ALTER TABLE `bwp_posts` DISABLE KEYS */;
INSERT INTO `bwp_posts` VALUES
(1,1,'2026-11-26 13:00:48','2026-11-26 13:00:48','<!-- wp:paragraph -->\n<p>Welcome to WordPress. This is your first post. Edit or delete it, then start writing!</p>\n<!-- /wp:paragraph -->','Hello world!','','publish','open','open','','hello-world','','','2026-11-26 13:00:48','2026-11-26 13:00:48','',0,'https://bice.annaadhya.com/?p=1',0,'post','',1),
(2,1,'2026-11-26 13:00:48','2026-11-26 13:00:48','<!-- wp:paragraph -->\n<p>This is an example page. It\'s different from a blog post because it will stay in one place and will show up in your site navigation (in most themes). Most people start with an About page that introduces them to potential site visitors. It might say something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>Hi there! I\'m a bike messenger by day, aspiring actor by night, and this is my website. I live in Los Angeles, have a great dog named Jack, and I like pi&#241;a coladas. (And gettin\' caught in the rain.)</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>...or something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>The XYZ Doohickey Company was founded in 1971, and has been providing quality doohickeys to the public ever since. Located in Gotham City, XYZ employs over 2,000 people and does all kinds of awesome things for the Gotham community.</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>As a new WordPress user, you should go to <a href=\"https://bice.annaadhya.com/wp-admin/\">your dashboard</a> to delete this page and create new pages for your content. Have fun!</p>\n<!-- /wp:paragraph -->','Sample Page','','publish','closed','open','','sample-page','','','2026-11-26 13:00:48','2026-11-26 13:00:48','',0,'https://bice.annaadhya.com/?page_id=2',0,'page','',0),
(3,1,'2026-11-26 13:00:48','2026-11-26 13:00:48','<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we are</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Our website address is: https://bice.annaadhya.com.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comments</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor&#8217;s IP address and browser user agent string to help spam detection.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: https://automattic.com/privacy/. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Media</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Cookies</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select &quot;Remember Me&quot;, your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Embedded content from other websites</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we share your data with</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you request a password reset, your IP address will be included in the reset email.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">How long we retain your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What rights you have over your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Where your data is sent</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Visitor comments may be checked through an automated spam detection service.</p>\n<!-- /wp:paragraph -->\n','Privacy Policy','','draft','closed','open','','privacy-policy','','','2026-11-26 13:00:48','2026-11-26 13:00:48','',0,'https://bice.annaadhya.com/?page_id=3',0,'page','',0),
(4,0,'2026-11-26 13:00:58','2026-11-26 13:00:58','','Default Kit','','publish','closed','closed','','default-kit','','','2026-11-26 13:20:16','2026-11-26 13:20:16','',0,'https://bice.annaadhya.com/?p=4',0,'elementor_library','',0),
(5,0,'2026-11-26 13:00:58','2026-11-26 13:00:58','','Dashboard','','publish','closed','closed','','dashboard','','','2026-11-26 13:00:58','2026-11-26 13:00:58','',0,'https://bice.annaadhya.com/?page_id=5',0,'page','',0),
(6,0,'2026-11-26 13:00:58','2026-11-26 13:00:58','[tutor_student_registration_form]','Student Registration','','publish','closed','closed','','student-registration','','','2026-11-26 13:00:58','2026-11-26 13:00:58','',0,'https://bice.annaadhya.com/?page_id=6',0,'page','',0),
(7,0,'2026-11-26 13:00:58','2026-11-26 13:00:58','[tutor_instructor_registration_form]','Instructor Registration','','publish','closed','closed','','instructor-registration','','','2026-11-26 13:00:58','2026-11-26 13:00:58','',0,'https://bice.annaadhya.com/?page_id=7',0,'page','',0),
(8,0,'2026-11-26 13:01:04','2026-11-26 13:01:04','','woocommerce-placeholder','','inherit','open','closed','','woocommerce-placeholder','','','2026-11-26 13:01:04','2026-11-26 13:01:04','',0,'https://bice.annaadhya.com/wp-content/uploads/2026/11/woocommerce-placeholder.webp',0,'attachment','image/webp',0),
(9,1,'2026-11-26 13:01:04','2026-11-26 13:01:04','','Shop','','publish','closed','closed','','shop','','','2026-11-26 13:01:04','2026-11-26 13:01:04','',0,'https://bice.annaadhya.com/shop/',0,'page','',0),
(10,1,'2026-11-26 13:01:04','2026-11-26 13:01:04','<!-- wp:woocommerce/cart -->\n<div class=\"wp-block-woocommerce-cart alignwide is-loading\"><!-- wp:woocommerce/filled-cart-block -->\n<div class=\"wp-block-woocommerce-filled-cart-block\"><!-- wp:woocommerce/cart-items-block -->\n<div class=\"wp-block-woocommerce-cart-items-block\"><!-- wp:woocommerce/cart-line-items-block -->\n<div class=\"wp-block-woocommerce-cart-line-items-block\"></div>\n<!-- /wp:woocommerce/cart-line-items-block -->\n\n<!-- wp:woocommerce/product-collection {\"queryId\":0,\"query\":{\"perPage\":3,\"pages\":1,\"offset\":0,\"postType\":\"product\",\"order\":\"asc\",\"orderBy\":\"title\",\"search\":\"\",\"exclude\":[],\"inherit\":false,\"taxQuery\":{},\"isProductCollectionBlock\":true,\"featured\":false,\"woocommerceOnSale\":false,\"woocommerceStockStatus\":[\"instock\",\"outofstock\",\"onbackorder\"],\"woocommerceAttributes\":[],\"woocommerceHandPickedProducts\":[],\"filterable\":false,\"relatedBy\":{\"categories\":true,\"tags\":true}},\"tagName\":\"div\",\"displayLayout\":{\"type\":\"flex\",\"columns\":3,\"shrinkColumns\":true},\"dimensions\":{\"widthType\":\"fill\"},\"collection\":\"woocommerce/product-collection/cross-sells\",\"hideControls\":[\"filterable\"],\"queryContextIncludes\":[\"collection\"]} -->\n<div class=\"wp-block-woocommerce-product-collection\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-cross-sells-message\"} /-->\n\n<!-- wp:woocommerce/product-template -->\n<!-- wp:woocommerce/product-image {\"showSaleBadge\":false,\"imageSizing\":\"thumbnail\"} -->\n<!-- wp:woocommerce/product-sale-badge {\"align\":\"right\"} /-->\n<!-- /wp:woocommerce/product-image -->\n\n<!-- wp:post-title {\"textAlign\":\"center\",\"isLink\":true,\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"0.75rem\",\"top\":\"0\"}},\"typography\":{\"lineHeight\":\"1.4\"}},\"fontSize\":\"medium\",\"__woocommerceNamespace\":\"woocommerce/product-collection/product-title\"} /-->\n\n<!-- wp:woocommerce/product-price {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n\n<!-- wp:woocommerce/product-button {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection --></div>\n\n<!-- /wp:woocommerce/cart-items-block -->\n\n<!-- wp:woocommerce/cart-totals-block -->\n<div class=\"wp-block-woocommerce-cart-totals-block\"><!-- wp:woocommerce/cart-order-summary-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-block\"><!-- wp:woocommerce/cart-order-summary-heading-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-heading-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-heading-block -->\n\n<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/cart-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/cart-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-fee-block -->\n\n<!-- wp:woocommerce/cart-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-discount-block -->\n\n<!-- wp:woocommerce/cart-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/cart-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/cart-order-summary-block -->\n\n<!-- wp:woocommerce/cart-express-payment-block -->\n<div class=\"wp-block-woocommerce-cart-express-payment-block\"></div>\n<!-- /wp:woocommerce/cart-express-payment-block -->\n\n<!-- wp:woocommerce/proceed-to-checkout-block -->\n<div class=\"wp-block-woocommerce-proceed-to-checkout-block\"></div>\n<!-- /wp:woocommerce/proceed-to-checkout-block -->\n\n<!-- wp:woocommerce/cart-accepted-payment-methods-block -->\n<div class=\"wp-block-woocommerce-cart-accepted-payment-methods-block\"></div>\n<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>\n<!-- /wp:woocommerce/cart-totals-block --></div>\n<!-- /wp:woocommerce/filled-cart-block -->\n\n<!-- wp:woocommerce/empty-cart-block -->\n<div class=\"wp-block-woocommerce-empty-cart-block\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-empty-message\"} /-->\n\n<!-- wp:spacer {\"height\":\"40px\"} -->\n<div style=\"height:40px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n<!-- /wp:spacer -->\n\n<!-- wp:pattern {\"slug\":\"woocommerce/cart-new-in-store-message\"} /-->\n\n<!-- wp:woocommerce/product-new {\"columns\":4,\"rows\":1} /--></div>\n<!-- /wp:woocommerce/empty-cart-block --></div>\n<!-- /wp:woocommerce/cart -->','Cart','','publish','closed','closed','','cart','','','2026-11-26 13:01:04','2026-11-26 13:01:04','',0,'https://bice.annaadhya.com/cart/',0,'page','',0),
(11,1,'2026-11-26 13:01:04','2026-11-26 13:01:04','<!-- wp:woocommerce/checkout -->\n<div class=\"wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading\"><!-- wp:woocommerce/checkout-fields-block -->\n<div class=\"wp-block-woocommerce-checkout-fields-block\"><!-- wp:woocommerce/checkout-express-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-express-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-express-payment-block -->\n\n<!-- wp:woocommerce/checkout-contact-information-block -->\n<div class=\"wp-block-woocommerce-checkout-contact-information-block\"></div>\n<!-- /wp:woocommerce/checkout-contact-information-block -->\n\n<!-- wp:woocommerce/checkout-shipping-method-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-method-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-method-block -->\n\n<!-- wp:woocommerce/checkout-pickup-options-block -->\n<div class=\"wp-block-woocommerce-checkout-pickup-options-block\"></div>\n<!-- /wp:woocommerce/checkout-pickup-options-block -->\n\n<!-- wp:woocommerce/checkout-shipping-address-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-address-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-address-block -->\n\n<!-- wp:woocommerce/checkout-billing-address-block -->\n<div class=\"wp-block-woocommerce-checkout-billing-address-block\"></div>\n<!-- /wp:woocommerce/checkout-billing-address-block -->\n\n<!-- wp:woocommerce/checkout-shipping-methods-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-methods-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-methods-block -->\n\n<!-- wp:woocommerce/checkout-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-payment-block -->\n\n<!-- wp:woocommerce/checkout-additional-information-block -->\n<div class=\"wp-block-woocommerce-checkout-additional-information-block\"></div>\n<!-- /wp:woocommerce/checkout-additional-information-block -->\n\n<!-- wp:woocommerce/checkout-order-note-block -->\n<div class=\"wp-block-woocommerce-checkout-order-note-block\"></div>\n<!-- /wp:woocommerce/checkout-order-note-block -->\n\n<!-- wp:woocommerce/checkout-terms-block -->\n<div class=\"wp-block-woocommerce-checkout-terms-block\"></div>\n<!-- /wp:woocommerce/checkout-terms-block -->\n\n<!-- wp:woocommerce/checkout-actions-block -->\n<div class=\"wp-block-woocommerce-checkout-actions-block\"></div>\n<!-- /wp:woocommerce/checkout-actions-block --></div>\n<!-- /wp:woocommerce/checkout-fields-block -->\n\n<!-- wp:woocommerce/checkout-totals-block -->\n<div class=\"wp-block-woocommerce-checkout-totals-block\"><!-- wp:woocommerce/checkout-order-summary-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-block\"><!-- wp:woocommerce/checkout-order-summary-cart-items-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-cart-items-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-cart-items-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-fee-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-discount-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/checkout-order-summary-block --></div>\n<!-- /wp:woocommerce/checkout-totals-block --></div>\n<!-- /wp:woocommerce/checkout -->','Checkout','','publish','closed','closed','','checkout','','','2026-11-26 13:01:04','2026-11-26 13:01:04','',0,'https://bice.annaadhya.com/checkout/',0,'page','',0),
(12,1,'2026-11-26 13:01:04','2026-11-26 13:01:04','<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->','My account','','publish','closed','closed','','my-account','','','2026-11-26 13:01:04','2026-11-26 13:01:04','',0,'https://bice.annaadhya.com/my-account/',0,'page','',0),
(13,1,'2026-11-26 13:01:04','0000-00-00 00:00:00','<!-- wp:paragraph -->\n<p><b>This is a sample page.</b></p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Overview</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Our refund and returns policy lasts 30 days. If 30 days have passed since your purchase, we can’t offer you a full refund or exchange.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Several types of goods are exempt from being returned. Perishable goods such as food, flowers, newspapers or magazines cannot be returned. We also do not accept products that are intimate or sanitary goods, hazardous materials, or flammable liquids or gases.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Additional non-returnable items:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Gift cards</li>\n<li>Downloadable software products</li>\n<li>Some health and personal care items</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>To complete your return, we require a receipt or proof of purchase.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Please do not send your purchase back to the manufacturer.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>There are certain situations where only partial refunds are granted:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Book with obvious signs of use</li>\n<li>CD, DVD, VHS tape, software, video game, cassette tape, or vinyl record that has been opened.</li>\n<li>Any item not in its original condition, is damaged or missing parts for reasons not due to our error.</li>\n<li>Any item that is returned more than 30 days after delivery</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Refunds</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Once your return is received and inspected, we will send you an email to notify you that we have received your returned item. We will also notify you of the approval or rejection of your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are approved, then your refund will be processed, and a credit will automatically be applied to your credit card or original method of payment, within a certain amount of days.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Late or missing refunds</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If you haven’t received a refund yet, first check your bank account again.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Then contact your credit card company, it may take some time before your refund is officially posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Next contact your bank. There is often some processing time before a refund is posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you’ve done all of this and you still have not received your refund yet, please contact us at {email address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Sale items</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Only regular priced items may be refunded. Sale items cannot be refunded.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Exchanges</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>We only replace items if they are defective or damaged. If you need to exchange it for the same item, send us an email at {email address} and send your item to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Gifts</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If the item was marked as a gift when purchased and shipped directly to you, you’ll receive a gift credit for the value of your return. Once the returned item is received, a gift certificate will be mailed to you.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If the item wasn’t marked as a gift when purchased, or the gift giver had the order shipped to themselves to give to you later, we will send a refund to the gift giver and they will find out about your return.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Shipping returns</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>To return your product, you should mail your product to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Depending on where you live, the time it may take for your exchanged product to reach you may vary.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are returning more expensive items, you may consider using a trackable shipping service or purchasing shipping insurance. We don’t guarantee that we will receive your returned item.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Need help?</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Contact us at {email} for questions related to refunds and returns.</p>\n<!-- /wp:paragraph -->','Refund and Returns Policy','','draft','closed','closed','','refund_returns','','','2026-11-26 13:01:04','0000-00-00 00:00:00','',0,'https://bice.annaadhya.com/?page_id=13',0,'page','',0),
(14,0,'2026-11-26 13:05:25','2026-11-26 13:05:25','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-26 13:05:25','2026-11-26 13:05:25','',0,'https://bice.annaadhya.com/navigation/',0,'wp_navigation','',0),
(15,0,'2026-11-26 13:05:30','2026-11-26 13:05:30','','Cart','','publish','closed','closed','','cart-2','','','2026-11-26 13:05:30','2026-11-26 13:05:30','',0,'https://bice.annaadhya.com/cart-2/',0,'page','',0),
(16,0,'2026-11-26 13:05:30','2026-11-26 13:05:30','','Checkout','','publish','closed','closed','','checkout-2','','','2026-11-26 13:05:30','2026-11-26 13:05:30','',0,'https://bice.annaadhya.com/checkout-2/',0,'page','',0),
(17,0,'2026-11-26 13:20:16','2026-11-26 13:20:16','','Default Kit','','inherit','closed','closed','','4-revision-v1','','','2026-11-26 13:20:16','2026-11-26 13:20:16','',4,'https://bice.annaadhya.com/?p=17',0,'revision','',0),
(18,0,'2026-11-26 18:50:16','2026-11-26 13:20:16','Excel is still the #1 tool in Indian offices — and the difference between a data operator and a data analyst is exactly what this course teaches.\n\nYou will build MIS reports, automate repetitive work with lookup and dynamic-array formulas, create pivot-table dashboards, and finish with a complete sales-analysis project you can show in interviews.\n\nEvery module ships with practice files, cheat sheets and assignments. Finish everything to earn your BICE certificate.','Advanced Microsoft Excel: Zero to Analyst','The analyst track: MIS reports, lookup & dynamic-array formulas, pivot dashboards and a complete sales-analysis capstone.','publish','closed','closed','','advanced-microsoft-excel','','','2026-11-30 16:29:22','2026-11-30 10:59:22','',0,'https://bice.annaadhya.com/courses/advanced-microsoft-excel/',0,'courses','',0),
(38,0,'2026-11-26 18:50:16','2026-11-26 13:20:16','Lifetime access to the complete Advanced Microsoft Excel course.','Advanced Microsoft Excel: Zero to Analyst (Course)','','publish','open','closed','','advanced-microsoft-excel-zero-to-analyst-course','','','2026-11-26 18:50:16','2026-11-26 13:20:16','',0,'https://bice.annaadhya.com/product/advanced-microsoft-excel-zero-to-analyst-course/',0,'product','',0),
(39,0,'2026-11-26 18:50:16','2026-11-26 13:20:16','Your free starting point into the BICE analytics stack. In five focused lessons you will connect a data source, build your first measure and publish a working Power BI report.\n\nNo prior Power BI experience needed — bring curiosity and a laptop. Finish all lessons and you are ready for the Data Storytelling track.','Power BI Foundations (Free Starter Course)','A free starter track: connect sources, build your first measure and publish a working Power BI report in five lessons.','publish','closed','closed','','power-bi-foundations','','','2026-11-30 16:29:22','2026-11-30 10:59:22','',0,'https://bice.annaadhya.com/courses/power-bi-foundations/',0,'courses','',0),
(52,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<!-- Tutor course archive -->','All courses','','publish','closed','closed','','courses','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/courses/',0,'page','',0),
(53,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<h2>Built by practitioners, for practitioners</h2><p>BICE Learning was started by working data professionals who were tired of theory-heavy courses that never matched the job. Our curriculum is built from real reporting work - messy exports, tight deadlines and managers who want answers, not features.</p><p>Every course is project-first: you learn a concept, then immediately apply it to a realistic dataset. By the end, your portfolio proves the skill.</p><h2>What we promise</h2><ul><li><strong>Practice files with every module</strong> - learn by doing, not by watching.</li><li><strong>Plain-language teaching</strong> - no jargon without an explanation.</li><li><strong>Lifetime access</strong> - revisit lessons whenever the job demands it.</li><li><strong>Verifiable certificates</strong> - every certificate has a public verification link.</li></ul>','About us','','publish','closed','closed','','about','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/about/',0,'page','',0),
(54,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<h2>Talk to us</h2><p>Course questions, payment issues, corporate training - we reply within one working day.</p><p><strong>Email:</strong> support@bice-learning.in</p><p><strong>Support hours:</strong> Mon-Sat, 10:00-19:00 IST</p>','Contact & support','','publish','closed','closed','','contact','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/contact/',0,'page','',0),
(55,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<div class=\"bice-faq\"><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">How long do I have access to a course?</button><div class=\"bice-faq__a\">Forever. Once you enrol, the course stays in your dashboard with lifetime access, including future updates to the same course.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Which payment methods do you accept?</button><div class=\"bice-faq__a\">UPI, debit cards, credit cards and net banking through Razorpay. All prices are in INR.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Do I get a certificate?</button><div class=\"bice-faq__a\">Yes. Complete all lessons and pass the module quizzes to receive a BICE certificate with a public verification link you can share on LinkedIn.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Can I download the videos?</button><div class=\"bice-faq__a\">Videos stream securely inside your learning dashboard and cannot be downloaded - this protects our instructors work. Notes, practice files and cheat sheets are fully downloadable.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">What if the course is not right for me?</button><div class=\"bice-faq__a\">Request a refund within 7 days if you have completed under 30% of lessons. See our refund policy for details.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">I need training for my team. Do you offer that?</button><div class=\"bice-faq__a\">Yes - write to support@bice-learning.in with your team size and requirements for corporate pricing.</div></div></div>','FAQ','','publish','closed','closed','','faq','','','2026-11-30 17:09:17','2026-11-30 11:39:17','',0,'https://bice.annaadhya.com/faq/',0,'page','',0),
(56,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<p>We collect only the data needed to run your learning account: your name, email, course progress and purchase history. We never sell your data. Payment details are processed by Razorpay and never stored on our servers.</p><p>You can request deletion of your account and data at any time by contacting support.</p>','Privacy policy','','publish','closed','closed','','privacy','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/privacy/',0,'page','',0),
(57,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<p>Course purchases grant a personal, non-transferable licence to access the purchased content. Sharing account credentials or redistributing course videos or materials is prohibited and may result in account termination without refund.</p>','Terms of use','','publish','closed','closed','','terms','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/terms/',0,'page','',0),
(58,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<p>If a course is not right for you, request a refund within 7 days of purchase, provided you have completed less than 30% of the lessons. Refunds are processed through the original payment method within 5-7 working days.</p>','Refund policy','','publish','closed','closed','','refunds','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/refunds/',0,'page','',0),
(59,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','<div class=\"bice-faq\"><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">How long do I have access to a course?</button><div class=\"bice-faq__a\">Forever. Once you enrol, the course stays in your dashboard with lifetime access, including future updates to the same course.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Which payment methods do you accept?</button><div class=\"bice-faq__a\">UPI, debit cards, credit cards and net banking through Razorpay. All prices are in INR.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Do I get a certificate?</button><div class=\"bice-faq__a\">Yes. Complete all lessons and pass the module quizzes to receive a BICE certificate with a public verification link you can share on LinkedIn.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">Can I download the videos?</button><div class=\"bice-faq__a\">Videos stream securely inside your learning dashboard and cannot be downloaded - this protects our instructors work. Notes, practice files and cheat sheets are fully downloadable.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">What if the course is not right for me?</button><div class=\"bice-faq__a\">Request a refund within 7 days if you have completed under 30% of lessons. See our refund policy for details.</div></div><div class=\"bice-faq__item\"><button class=\"bice-faq__q\">I need training for my team. Do you offer that?</button><div class=\"bice-faq__a\">Yes - write to support@bice-learning.in with your team size and requirements for corporate pricing.</div></div></div>','FAQ','','inherit','closed','closed','','55-revision-v1','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',55,'https://bice.annaadhya.com/?p=59',0,'revision','',0),
(60,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','','Home','','publish','closed','closed','','home','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/home/',0,'nav_menu_item','',0),
(61,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','','Courses','','publish','closed','closed','','courses','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/courses/',2,'nav_menu_item','',0),
(62,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','','About','','publish','closed','closed','','about','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/about/',3,'nav_menu_item','',0),
(63,0,'2026-11-26 18:50:21','2026-11-26 13:20:21','','Contact','','publish','closed','closed','','contact','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/contact/',4,'nav_menu_item','',0),
(64,0,'2026-11-26 18:50:21','2026-11-26 13:20:21',' ','','','publish','closed','closed','','64','','','2026-11-26 18:50:21','2026-11-26 13:20:21','',0,'https://bice.annaadhya.com/64/',5,'nav_menu_item','',0),
(65,3,'2026-11-26 18:50:44','2026-11-26 13:20:44','','Course Enrolled &ndash; November 26, 2026 @ 1:20 pm','','completed','closed','closed','','course-enrolled-november-26-2026-120-pm','','','2026-11-26 18:50:44','2026-11-26 13:20:44','',39,'https://bice.annaadhya.com/?post_type=tutor_enrolled&p=65',0,'tutor_enrolled','',0),
(79,0,'2026-11-30 16:27:36','2026-11-30 10:57:36','','Sign in','','publish','closed','closed','','sign-in','','','2026-11-30 16:27:36','2026-11-30 10:57:36','',0,'https://bice.annaadhya.com/sign-in/',0,'page','',0),
(80,0,'2026-11-30 16:27:36','2026-11-30 10:57:36','','BICE course cover — charts','','inherit','open','closed','','bice-course-cover-charts','','','2026-11-30 16:27:36','2026-11-30 10:57:36','',0,'https://bice.annaadhya.com/bice-course-cover-charts/',0,'attachment','image/png',0),
(81,0,'2026-11-30 16:27:37','2026-11-30 10:57:37','','BICE course cover — dashboard','','inherit','open','closed','','bice-course-cover-dashboard','','','2026-11-30 16:27:37','2026-11-30 10:57:37','',0,'https://bice.annaadhya.com/bice-course-cover-dashboard/',0,'attachment','image/png',0),
(82,0,'2026-11-30 16:27:39','2026-11-30 10:57:39','Stop cleaning data by hand. This track turns messy exports into repeatable, refreshable pipelines inside Excel and Power BI.\n\nYou will build parameterised queries, master M language fundamentals, handle slow transforms, and ship a fully automated reporting pipeline by the final module.','Power Query Deep Dive: Clean & Transform Data','Automate the boring parts of reporting: merge, unpivot, profile and refresh — all without a single manual copy-paste.','publish','closed','closed','','power-query-deep-dive','','','2026-11-30 16:27:39','2026-11-30 10:57:39','',0,'https://bice.annaadhya.com/courses/power-query-deep-dive/',0,'courses','',0),
(83,0,'2026-11-30 16:27:39','2026-11-30 10:57:39','','Power Query Deep Dive: Clean & Transform Data (Course)','','publish','open','closed','','power-query-deep-dive-clean-transform-data-course','','','2026-11-30 16:27:39','2026-11-30 10:57:39','',0,'https://bice.annaadhya.com/product/power-query-deep-dive-clean-transform-data-course/',0,'product','',0),
(84,0,'2026-11-30 16:27:39','2026-11-30 10:57:39','Dashboards that get decisions made, not just data displayed. Learn layout systems, DAX measures that survive scale, and the narrative structure behind every high-impact report.\n\nBy the end you will ship a portfolio-grade executive dashboard with drill-through, bookmarks and a clean semantic model.','Data Storytelling with Power BI Dashboards','Design executive-grade Power BI reports: DAX foundations, layout systems and the narrative patterns behind decisions.','publish','closed','closed','','data-storytelling-power-bi','','','2026-11-30 16:27:39','2026-11-30 10:57:39','',0,'https://bice.annaadhya.com/courses/data-storytelling-power-bi/',0,'courses','',0),
(85,0,'2026-11-30 16:27:39','2026-11-30 10:57:39','','Data Storytelling with Power BI Dashboards (Course)','','publish','open','closed','','data-storytelling-with-power-bi-dashboards-course','','','2026-11-30 16:27:39','2026-11-30 10:57:39','',0,'https://bice.annaadhya.com/product/data-storytelling-with-power-bi-dashboards-course/',0,'product','',0),
(86,0,'2026-11-30 16:27:39','2026-11-30 10:57:39','Your free starting point into the BICE analytics track. Master XLOOKUP, dynamic arrays, IF-logic and error handling with hands-on worksheets for every lesson.\n\nFinish all lessons and you are ready for the Advanced Microsoft Excel track.','Excel Formulas & Functions Bootcamp (Free Starter)','A free starter track: XLOOKUP, dynamic arrays and bulletproof IF-logic — with worksheets for every lesson.','publish','closed','closed','','excel-formulas-bootcamp-free','','','2026-11-30 16:27:39','2026-11-30 10:57:39','',0,'https://bice.annaadhya.com/courses/excel-formulas-bootcamp-free/',0,'courses','',0),
(128,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 1: Power Query Foundations','','publish','closed','closed','','module-1-power-query-foundations','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',82,'https://bice.annaadhya.com/topics/module-1-power-query-foundations/',0,'topics','',0),
(129,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Meet the ETL engine built into Excel and Power BI. We load a messy monthly sales export, show the refresh pain of manual cleanup, then solve the same task with a repeatable query. You learn the interface: applied steps, the formula bar, and the Advanced Editor.','Why Power Query changes everything','','publish','open','closed','','why-power-query-changes-everything','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',128,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/why-power-query-changes-everything/',0,'lesson','',0),
(130,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Connect to single CSV files, entire folders that grow every month, and tables scraped from web pages. We cover the combine-and-transform pattern for folder sources so new files are picked up on every refresh without touching the query.','Import patterns: CSV, folder & web sources','','publish','open','closed','','import-patterns-csv-folder-web-sources','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',128,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/import-patterns-csv-folder-web-sources/',1,'lesson','',0),
(131,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Every transformation becomes a step you can reorder, edit, or delete. Learn to read the applied-steps list like a script, rename steps for teammates, and avoid the fragile clicks that break when data changes shape.','Applied steps: the audit trail of your cleanup','','publish','open','closed','','applied-steps-the-audit-trail-of-your-cleanup','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',128,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/applied-steps-the-audit-trail-of-your-cleanup/',2,'lesson','',0),
(132,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Power Query foundations check - knowledge check','Power Query foundations check','','publish','closed','closed','','power-query-foundations-check','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',128,'https://bice.annaadhya.com/course/power-query-deep-dive/quizzes/power-query-foundations-check/',3,'tutor_quiz','',0),
(133,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 2: Transforming Real-World Data','','publish','closed','closed','','module-2-transforming-real-world-data','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',82,'https://bice.annaadhya.com/topics/module-2-transforming-real-world-data/',1,'topics','',0),
(134,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Turn wide cross-tab reports into tidy long tables with Unpivot, stack twelve regional files with Append, and enrich a sales table with a lookup table using Merge. We finish with a practical recipe sheet you keep.','Unpivot, merge & append in practice','','publish','open','closed','','unpivot-merge-append-in-practice','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',133,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/unpivot-merge-append-in-practice/',0,'lesson','',0),
(135,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Behind every click sits an M expression. Read let-in blocks, write custom columns, and build a reusable function for text cleanup. By the end you can debug formula errors instead of deleting the query.','M language fundamentals','','publish','open','closed','','m-language-fundamentals','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',133,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/m-language-fundamentals/',1,'lesson','',0),
(136,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Parameterize file paths and month selections so one query serves many reports. We design for the day the folder moves, the column names change, and the client asks for last quarter only.','Parameters & refresh-safe design','','publish','open','closed','','parameters-refresh-safe-design','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',133,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/parameters-refresh-safe-design/',2,'lesson','',0),
(137,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Transformation patterns check - knowledge check','Transformation patterns check','','publish','closed','closed','','transformation-patterns-check','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',133,'https://bice.annaadhya.com/course/power-query-deep-dive/quizzes/transformation-patterns-check/',3,'tutor_quiz','',0),
(138,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 3: Capstone — the automated reporting pipeline','','publish','closed','closed','','module-3-capstone-the-automated-reporting-pipeline','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',82,'https://bice.annaadhya.com/topics/module-3-capstone-the-automated-reporting-pipeline/',2,'topics','',0),
(139,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Combine everything: folder import, type-safe cleanup, unpivot, merge with a reference table, and a parameterized output sheet. The brief mirrors a real monthly reporting job.','Capstone: build the monthly pipeline','','publish','open','closed','','capstone-build-the-monthly-pipeline','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',138,'https://bice.annaadhya.com/course/power-query-deep-dive/lessons/capstone-build-the-monthly-pipeline/',0,'lesson','',0),
(140,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 1: Design Before Dashboards','','publish','closed','closed','','module-1-design-before-dashboards','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',84,'https://bice.annaadhya.com/topics/module-1-design-before-dashboards/',0,'topics','',0),
(141,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Good reports answer a question in five seconds. We dissect three real dashboards, name the audience and the decision behind each visual, and draft our own report brief before touching Power BI.','The anatomy of a decision dashboard','','publish','open','closed','','the-anatomy-of-a-decision-dashboard','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',140,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/the-anatomy-of-a-decision-dashboard/',0,'lesson','',0),
(142,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Facts, dimensions and clean relationships make DAX easy. We reshape a flat export into a star model, set cardinality and filter direction, and see how the model — not the visual — decides report speed.','Semantic models: star schema essentials','','publish','open','closed','','semantic-models-star-schema-essentials','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',140,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/semantic-models-star-schema-essentials/',1,'lesson','',0),
(143,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 2: Measures that Tell the Story','','publish','closed','closed','','module-2-measures-that-tell-the-story','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',84,'https://bice.annaadhya.com/topics/module-2-measures-that-tell-the-story/',1,'topics','',0),
(144,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Year-to-date, month-over-month, rolling twelve months, and vs-target measures built once and reused everywhere. We also cover the date table rules that keep time intelligence honest.','DAX measures: time intelligence patterns','','publish','open','closed','','dax-measures-time-intelligence-patterns','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',143,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/dax-measures-time-intelligence-patterns/',0,'lesson','',0),
(145,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','A grid, a consistent color system, and deliberate typography make a dashboard feel professional. We build a reusable layout and style template in Power BI Desktop.','Layout systems & visual hierarchy','','publish','open','closed','','layout-systems-visual-hierarchy','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',143,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/layout-systems-visual-hierarchy/',1,'lesson','',0),
(146,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Modeling and DAX check - knowledge check','Modeling and DAX check','','publish','closed','closed','','modeling-and-dax-check','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',143,'https://bice.annaadhya.com/course/data-storytelling-power-bi/quizzes/modeling-and-dax-check/',2,'tutor_quiz','',0),
(147,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 3: Interactive Reports & Capstone','','publish','closed','closed','','module-3-interactive-reports-capstone','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',84,'https://bice.annaadhya.com/topics/module-3-interactive-reports-capstone/',2,'topics','',0),
(148,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Give executives a guided walkthrough with bookmarks, give analysts detail with drill-through pages, and control slicer interactions so the story stays clear.','Bookmarks, drill-through & report interactivity','','publish','open','closed','','bookmarks-drill-through-report-interactivity','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',147,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/bookmarks-drill-through-report-interactivity/',0,'lesson','',0),
(149,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Build a complete multi-page report from a raw dataset: brief, model, measures, visuals, and a one-page summary. This becomes the centerpiece of your portfolio.','Capstone: the executive portfolio piece','','publish','open','closed','','capstone-the-executive-portfolio-piece','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',147,'https://bice.annaadhya.com/course/data-storytelling-power-bi/lessons/capstone-the-executive-portfolio-piece/',1,'lesson','',0),
(150,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 1: Formula First-Aid','','publish','closed','closed','','module-1-formula-first-aid','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',86,'https://bice.annaadhya.com/topics/module-1-formula-first-aid/',0,'topics','',0),
(151,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Every #N/A, #REF! and #VALUE! explained with a fix. Trace precedents and dependents, evaluate a formula step by step, and wrap errors gracefully with IFNA and IFERROR.','Formula first-aid: errors & auditing','','publish','open','closed','','formula-first-aid-errors-auditing','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',150,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/lessons/formula-first-aid-errors-auditing/',0,'lesson','',0),
(152,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Exact matches, nearest matches, and two-way lookups. We translate the classic INDEX-MATCH patterns into modern XLOOKUP and show when each still wins.','Lookup legends: XLOOKUP vs INDEX-MATCH','','publish','open','closed','','lookup-legends-xlookup-vs-index-match','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',150,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/lessons/lookup-legends-xlookup-vs-index-match/',1,'lesson','',0),
(153,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 2: Dynamic Arrays & Logic','','publish','closed','closed','','module-2-dynamic-arrays-logic','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',86,'https://bice.annaadhya.com/topics/module-2-dynamic-arrays-logic/',1,'topics','',0),
(154,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','FILTER, UNIQUE, SORT and SEQUENCE replace half your helper columns. Build a live-filtered summary block that updates itself as data changes.','Dynamic arrays crash course','','publish','open','closed','','dynamic-arrays-crash-course','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',153,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/lessons/dynamic-arrays-crash-course/',0,'lesson','',0),
(155,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Refactor four-level nested IFs into readable IFS and SWITCH blocks, then combine them with AND/OR for policy-style rules.','IF logic: from nested to IFS & SWITCH','','publish','open','closed','','if-logic-from-nested-to-ifs-switch','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',153,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/lessons/if-logic-from-nested-to-ifs-switch/',1,'lesson','',0),
(156,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Formulas bootcamp check - knowledge check','Formulas bootcamp check','','publish','closed','closed','','formulas-bootcamp-check','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',153,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/quizzes/formulas-bootcamp-check/',2,'tutor_quiz','',0),
(157,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','','Module 3: Practice Set','','publish','closed','closed','','module-3-practice-set','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',86,'https://bice.annaadhya.com/topics/module-3-practice-set/',2,'topics','',0),
(158,0,'2026-11-30 17:07:46','2026-11-30 11:37:46','Ten messy scenarios from finance, sales and HR. Solve them before watching the walkthroughs. This is where formulas become instinct.','Practice set: solve the 10 real-world cases','','publish','open','closed','','practice-set-solve-the-10-real-world-cases','','','2026-11-30 17:07:46','2026-11-30 11:37:46','',157,'https://bice.annaadhya.com/course/excel-formulas-bootcamp-free/lessons/practice-set-solve-the-10-real-world-cases/',0,'lesson','',0),
(159,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 1: Excel Foundations Refresher','','publish','closed','closed','','module-1-excel-foundations-refresher','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',18,'https://bice.annaadhya.com/topics/module-1-excel-foundations-refresher/',0,'topics','',0),
(160,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>A guided tour of the Excel window: ribbon, quick-access toolbar, formula bar and status bar. Watch this free preview, then continue with the full course.</p>','Meet the Excel interface (demo)','','publish','open','closed','','meet-the-excel-interface-demo','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',159,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/meet-the-excel-interface-demo/',0,'lesson','',0),
(161,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Number formats, custom formats, conditional formatting rules and cell styles that keep large sheets readable.</p>','Formatting that stays professional','','publish','open','closed','','formatting-that-stays-professional','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',159,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/formatting-that-stays-professional/',1,'lesson','',0),
(162,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Why Excel Tables change everything: auto-expanding ranges, structured references and cleaner formulas.</p>','Tables, ranges and structured references','','publish','open','closed','','tables-ranges-and-structured-references','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',159,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/tables-ranges-and-structured-references/',2,'lesson','',0),
(163,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','Module 1 knowledge check - knowledge check','Module 1 knowledge check','','publish','closed','closed','','module-1-knowledge-check','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',159,'https://bice.annaadhya.com/course/advanced-microsoft-excel/quizzes/module-1-knowledge-check/',3,'tutor_quiz','',0),
(164,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 2: Lookup and Dynamic Array Formulas','','publish','closed','closed','','module-2-lookup-and-dynamic-array-formulas','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',18,'https://bice.annaadhya.com/topics/module-2-lookup-and-dynamic-array-formulas/',1,'topics','',0),
(165,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Exact matches, approximate matches, search from the end, and error handling with IFNA.</p>','XLOOKUP deep dive','','publish','open','closed','','xlookup-deep-dive','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',164,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/xlookup-deep-dive/',0,'lesson','',0),
(166,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Where XLOOKUP is not available, INDEX-MATCH remains the professional standard.</p>','INDEX-MATCH for legacy files','','publish','open','closed','','index-match-for-legacy-files','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',164,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/index-match-for-legacy-files/',1,'lesson','',0),
(167,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Excel 365 dynamic arrays: FILTER, UNIQUE, SORT and building spill-aware reports.</p>','FILTER, UNIQUE and dynamic arrays','','publish','open','closed','','filter-unique-and-dynamic-arrays','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',164,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/filter-unique-and-dynamic-arrays/',2,'lesson','',0),
(168,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Apply module 2 skills to build a working gradebook from the provided practice file.</p>','Assignment 1: Build a lookup-driven gradebook','','publish','open','closed','','assignment-1-build-a-lookup-driven-gradebook','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',164,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/assignment-1-build-a-lookup-driven-gradebook/',3,'lesson','',0),
(169,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 3: Pivot Tables and Dashboards','','publish','closed','closed','','module-3-pivot-tables-and-dashboards','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',18,'https://bice.annaadhya.com/topics/module-3-pivot-tables-and-dashboards/',2,'topics','',0),
(170,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Rows, columns, values, filters and grouping - the complete mental model.</p>','Pivot table fundamentals','','publish','open','closed','','pivot-table-fundamentals','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',169,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/pivot-table-fundamentals/',0,'lesson','',0),
(171,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Go beyond drag-and-drop with calculated fields and stable dashboard references.</p>','Calculated fields and GETPIVOTDATA','','publish','open','closed','','calculated-fields-and-getpivotdata','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',169,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/calculated-fields-and-getpivotdata/',1,'lesson','',0),
(172,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Design a sales dashboard with slicers, timeline controls and conditional charts.</p>','Slicer-driven one-page dashboard','','publish','open','closed','','slicer-driven-one-page-dashboard','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',169,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/slicer-driven-one-page-dashboard/',2,'lesson','',0),
(173,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','Module 3 knowledge check - knowledge check','Module 3 knowledge check','','publish','closed','closed','','module-3-knowledge-check','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',169,'https://bice.annaadhya.com/course/advanced-microsoft-excel/quizzes/module-3-knowledge-check/',3,'tutor_quiz','',0),
(174,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 4: Capstone - Sales Analysis Project','','publish','closed','closed','','module-4-capstone-sales-analysis-project','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',18,'https://bice.annaadhya.com/topics/module-4-capstone-sales-analysis-project/',3,'topics','',0),
(175,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Understand the capstone dataset: raw sales data, targets and returns across three regions.</p>','Project briefing and dataset walkthrough','','publish','open','closed','','project-briefing-and-dataset-walkthrough','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',174,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/project-briefing-and-dataset-walkthrough/',0,'lesson','',0),
(176,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>From raw sheets to a formatted multi-page report with an executive summary.</p>','Building the full report, step by step','','publish','open','closed','','building-the-full-report-step-by-step','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',174,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/building-the-full-report-step-by-step/',1,'lesson','',0),
(177,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>How to submit the capstone workbook and claim your BICE certificate.</p>','Submitting your capstone and certificate','','publish','open','closed','','submitting-your-capstone-and-certificate','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',174,'https://bice.annaadhya.com/course/advanced-microsoft-excel/lessons/submitting-your-capstone-and-certificate/',2,'lesson','',0),
(178,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 1: Getting Started','','publish','closed','closed','','module-1-getting-started','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',39,'https://bice.annaadhya.com/topics/module-1-getting-started/',0,'topics','',0),
(179,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Free preview lesson. The Power BI landscape: Desktop, Service and Mobile - and how they fit together.</p>','What is Power BI (demo)','','publish','open','closed','','what-is-power-bi-demo','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',178,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/what-is-power-bi-demo/',0,'lesson','',0),
(180,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Microsoft Store vs standalone installer, and required settings for the course.</p>','Installing Power BI Desktop','','publish','open','closed','','installing-power-bi-desktop','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',178,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/installing-power-bi-desktop/',1,'lesson','',0),
(181,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 2: Loading and Cleaning Data','','publish','closed','closed','','module-2-loading-and-cleaning-data','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',39,'https://bice.annaadhya.com/topics/module-2-loading-and-cleaning-data/',1,'topics','',0),
(182,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Connect to files, preview data and set data types correctly.</p>','Importing Excel and CSV files','','publish','open','closed','','importing-excel-and-csv-files','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',181,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/importing-excel-and-csv-files/',0,'lesson','',0),
(183,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Remove columns, split fields, change types and understand applied steps.</p>','Basic transformations in Power Query','','publish','open','closed','','basic-transformations-in-power-query','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',181,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/basic-transformations-in-power-query/',1,'lesson','',0),
(184,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Star schema basics: fact and dimension tables for clean reporting.</p>','Building relationships between tables','','publish','open','closed','','building-relationships-between-tables','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',181,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/building-relationships-between-tables/',2,'lesson','',0),
(185,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','','Module 3: Your First Report','','publish','closed','closed','','module-3-your-first-report','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',39,'https://bice.annaadhya.com/topics/module-3-your-first-report/',2,'topics','',0),
(186,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Bars, cards, line charts and when each one tells the story best.</p>','Choosing the right visual','','publish','open','closed','','choosing-the-right-visual','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',185,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/choosing-the-right-visual/',0,'lesson','',0),
(187,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Make the report interactive and prevent misleading cross-filtering.</p>','Filters, slicers and interactions','','publish','open','closed','','filters-slicers-and-interactions','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',185,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/filters-slicers-and-interactions/',1,'lesson','',0),
(188,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','<p>Publish to the Power BI Service and understand workspace sharing basics.</p>','Publishing and sharing','','publish','open','closed','','publishing-and-sharing','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',185,'https://bice.annaadhya.com/course/power-bi-foundations/lessons/publishing-and-sharing/',2,'lesson','',0),
(189,0,'2026-11-30 17:09:09','2026-11-30 11:39:09','Power BI foundations wrap-up quiz - knowledge check','Power BI foundations wrap-up quiz','','publish','closed','closed','','power-bi-foundations-wrap-up-quiz','','','2026-11-30 17:09:09','2026-11-30 11:39:09','',185,'https://bice.annaadhya.com/course/power-bi-foundations/quizzes/power-bi-foundations-wrap-up-quiz/',3,'tutor_quiz','',0);
/*!40000 ALTER TABLE `bwp_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_term_relationships`
--

DROP TABLE IF EXISTS `bwp_term_relationships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_term_relationships` (
  `object_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `term_taxonomy_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `term_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`object_id`,`term_taxonomy_id`),
  KEY `term_taxonomy_id` (`term_taxonomy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_term_relationships`
--

LOCK TABLES `bwp_term_relationships` WRITE;
/*!40000 ALTER TABLE `bwp_term_relationships` DISABLE KEYS */;
INSERT INTO `bwp_term_relationships` VALUES
(1,1,0),
(18,16,0),
(38,2,0),
(38,15,0),
(39,18,0),
(60,20,0),
(61,20,0),
(62,20,0),
(63,20,0),
(64,20,0),
(82,17,0),
(82,19,0),
(83,2,0),
(84,18,0),
(84,19,0),
(85,2,0),
(86,16,0);
/*!40000 ALTER TABLE `bwp_term_relationships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_term_taxonomy`
--

DROP TABLE IF EXISTS `bwp_term_taxonomy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_term_taxonomy` (
  `term_taxonomy_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `taxonomy` varchar(32) NOT NULL DEFAULT '',
  `description` longtext NOT NULL,
  `parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `count` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`term_taxonomy_id`),
  UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
  KEY `taxonomy` (`taxonomy`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_term_taxonomy`
--

LOCK TABLES `bwp_term_taxonomy` WRITE;
/*!40000 ALTER TABLE `bwp_term_taxonomy` DISABLE KEYS */;
INSERT INTO `bwp_term_taxonomy` VALUES
(1,1,'category','',0,1),
(2,2,'product_type','',0,3),
(3,3,'product_type','',0,0),
(4,4,'product_type','',0,0),
(5,5,'product_type','',0,0),
(6,6,'product_visibility','',0,0),
(7,7,'product_visibility','',0,0),
(8,8,'product_visibility','',0,0),
(9,9,'product_visibility','',0,0),
(10,10,'product_visibility','',0,0),
(11,11,'product_visibility','',0,0),
(12,12,'product_visibility','',0,0),
(13,13,'product_visibility','',0,0),
(14,14,'product_visibility','',0,0),
(15,15,'product_cat','',0,1),
(16,16,'course-category','Spreadsheet mastery: formulas, pivots, dashboards.',0,2),
(17,17,'course-category','Automate data cleanup and transformation.',0,1),
(18,18,'course-category','Business intelligence, DAX and interactive reports.',0,2),
(19,19,'course-category','From raw data to decisions.',0,2),
(20,20,'nav_menu','',0,5);
/*!40000 ALTER TABLE `bwp_term_taxonomy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_termmeta`
--

DROP TABLE IF EXISTS `bwp_termmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_termmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `term_id` (`term_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_termmeta`
--

LOCK TABLES `bwp_termmeta` WRITE;
/*!40000 ALTER TABLE `bwp_termmeta` DISABLE KEYS */;
INSERT INTO `bwp_termmeta` VALUES
(1,15,'product_count_product_cat','1');
/*!40000 ALTER TABLE `bwp_termmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_terms`
--

DROP TABLE IF EXISTS `bwp_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_terms` (
  `term_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL DEFAULT '',
  `slug` varchar(200) NOT NULL DEFAULT '',
  `term_group` bigint(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`term_id`),
  KEY `slug` (`slug`(191)),
  KEY `name` (`name`(191))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_terms`
--

LOCK TABLES `bwp_terms` WRITE;
/*!40000 ALTER TABLE `bwp_terms` DISABLE KEYS */;
INSERT INTO `bwp_terms` VALUES
(1,'Uncategorized','uncategorized',0),
(2,'simple','simple',0),
(3,'grouped','grouped',0),
(4,'variable','variable',0),
(5,'external','external',0),
(6,'exclude-from-search','exclude-from-search',0),
(7,'exclude-from-catalog','exclude-from-catalog',0),
(8,'featured','featured',0),
(9,'outofstock','outofstock',0),
(10,'rated-1','rated-1',0),
(11,'rated-2','rated-2',0),
(12,'rated-3','rated-3',0),
(13,'rated-4','rated-4',0),
(14,'rated-5','rated-5',0),
(15,'Uncategorized','uncategorized',0),
(16,'MS Excel','ms-excel',0),
(17,'Power Query','power-query',0),
(18,'Power BI','power-bi',0),
(19,'Data Analysis','data-analysis',0),
(20,'Primary','primary',0);
/*!40000 ALTER TABLE `bwp_terms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_cart_items`
--

DROP TABLE IF EXISTS `bwp_tutor_cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `item_type` varchar(255) DEFAULT NULL,
  `item_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`item_details`)),
  PRIMARY KEY (`id`),
  KEY `cart_id` (`cart_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `fk_tutor_cart_item_cart_id` FOREIGN KEY (`cart_id`) REFERENCES `bwp_tutor_carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tutor_cart_item_course_id` FOREIGN KEY (`course_id`) REFERENCES `bwp_posts` (`ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_cart_items`
--

LOCK TABLES `bwp_tutor_cart_items` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_carts`
--

DROP TABLE IF EXISTS `bwp_tutor_carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `created_at_gmt` datetime NOT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `coupon_code` (`coupon_code`),
  CONSTRAINT `fk_tutor_cart_user_id` FOREIGN KEY (`user_id`) REFERENCES `bwp_users` (`ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_carts`
--

LOCK TABLES `bwp_tutor_carts` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_coupon_applications`
--

DROP TABLE IF EXISTS `bwp_tutor_coupon_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_coupon_applications` (
  `coupon_code` varchar(50) NOT NULL,
  `reference_id` bigint(20) unsigned NOT NULL,
  KEY `coupon_code` (`coupon_code`),
  KEY `reference_id` (`reference_id`),
  CONSTRAINT `fk_tutor_coupon_application_coupon_code` FOREIGN KEY (`coupon_code`) REFERENCES `bwp_tutor_coupons` (`coupon_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_coupon_applications`
--

LOCK TABLES `bwp_tutor_coupon_applications` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_coupon_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_coupon_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_coupon_usages`
--

DROP TABLE IF EXISTS `bwp_tutor_coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_code` varchar(50) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'consumed',
  `expires_at_gmt` datetime DEFAULT NULL,
  `created_at_gmt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupon_order` (`coupon_code`,`order_id`),
  KEY `coupon_code` (`coupon_code`),
  KEY `user_id` (`user_id`),
  KEY `order_id` (`order_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_tutor_coupon_usage_coupon_code` FOREIGN KEY (`coupon_code`) REFERENCES `bwp_tutor_coupons` (`coupon_code`) ON DELETE CASCADE,
  CONSTRAINT `fk_tutor_coupon_usage_user_id` FOREIGN KEY (`user_id`) REFERENCES `bwp_users` (`ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_coupon_usages`
--

LOCK TABLES `bwp_tutor_coupon_usages` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_coupons`
--

DROP TABLE IF EXISTS `bwp_tutor_coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_status` varchar(50) DEFAULT NULL,
  `coupon_type` varchar(100) DEFAULT 'code',
  `coupon_code` varchar(50) NOT NULL,
  `coupon_title` varchar(255) NOT NULL,
  `coupon_description` text DEFAULT NULL,
  `discount_type` enum('percentage','flat') NOT NULL,
  `discount_amount` decimal(13,2) NOT NULL,
  `applies_to` varchar(100) DEFAULT 'all_courses_and_bundles',
  `total_usage_limit` int(10) unsigned DEFAULT NULL,
  `per_user_usage_limit` tinyint(4) unsigned DEFAULT NULL,
  `purchase_requirement` varchar(50) DEFAULT 'no_minimum',
  `purchase_requirement_value` decimal(13,2) DEFAULT NULL,
  `start_date_gmt` datetime NOT NULL,
  `expire_date_gmt` datetime DEFAULT NULL,
  `created_at_gmt` datetime NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupon_code` (`coupon_code`),
  KEY `start_date_gmt` (`start_date_gmt`),
  KEY `expire_date_gmt` (`expire_date_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_coupons`
--

LOCK TABLES `bwp_tutor_coupons` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_customers`
--

DROP TABLE IF EXISTS `bwp_tutor_customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `billing_first_name` varchar(255) NOT NULL,
  `billing_last_name` varchar(255) NOT NULL,
  `billing_email` varchar(255) NOT NULL,
  `billing_phone` varchar(20) NOT NULL,
  `billing_zip_code` varchar(20) NOT NULL,
  `billing_address` text NOT NULL,
  `billing_country` varchar(100) NOT NULL,
  `billing_state` varchar(100) NOT NULL,
  `billing_city` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `billing_email` (`billing_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_customers`
--

LOCK TABLES `bwp_tutor_customers` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_customers` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_earnings`
--

DROP TABLE IF EXISTS `bwp_tutor_earnings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_earnings` (
  `earning_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `course_id` bigint(20) DEFAULT NULL,
  `order_id` bigint(20) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT NULL,
  `course_price_total` decimal(16,2) DEFAULT NULL,
  `course_price_grand_total` decimal(16,2) DEFAULT NULL,
  `instructor_amount` decimal(16,2) DEFAULT NULL,
  `instructor_rate` decimal(16,2) DEFAULT NULL,
  `admin_amount` decimal(16,2) DEFAULT NULL,
  `admin_rate` decimal(16,2) DEFAULT NULL,
  `commission_type` varchar(20) DEFAULT NULL,
  `deduct_fees_amount` decimal(16,2) DEFAULT NULL,
  `deduct_fees_name` varchar(250) DEFAULT NULL,
  `deduct_fees_type` varchar(20) DEFAULT NULL,
  `process_by` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`earning_id`),
  KEY `user_id` (`user_id`),
  KEY `course_id` (`course_id`),
  KEY `order_id` (`order_id`),
  KEY `process_by` (`process_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_earnings`
--

LOCK TABLES `bwp_tutor_earnings` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_earnings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_earnings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_legal_consent_logs`
--

DROP TABLE IF EXISTS `bwp_tutor_legal_consent_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_legal_consent_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `legal_consent_id` bigint(20) unsigned NOT NULL,
  `action` varchar(50) DEFAULT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `created_at_gmt` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_legal_consent_logs`
--

LOCK TABLES `bwp_tutor_legal_consent_logs` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_legal_consent_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_legal_consent_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_legal_consents`
--

DROP TABLE IF EXISTS `bwp_tutor_legal_consents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_legal_consents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consent_title` varchar(255) NOT NULL,
  `display_on` text NOT NULL,
  `consent_message` text NOT NULL,
  `consent_map` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`consent_map`)),
  `version` varchar(20) NOT NULL,
  `consent_method` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at_gmt` datetime NOT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consent_title` (`consent_title`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_legal_consents`
--

LOCK TABLES `bwp_tutor_legal_consents` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_legal_consents` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_legal_consents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_order_itemmeta`
--

DROP TABLE IF EXISTS `bwp_tutor_order_itemmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_order_itemmeta` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `meta_key` varchar(255) NOT NULL,
  `meta_value` longtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `meta_key` (`meta_key`),
  CONSTRAINT `fk_tutor_itemmeta` FOREIGN KEY (`item_id`) REFERENCES `bwp_tutor_order_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_order_itemmeta`
--

LOCK TABLES `bwp_tutor_order_itemmeta` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_order_itemmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_order_itemmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_order_items`
--

DROP TABLE IF EXISTS `bwp_tutor_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `regular_price` decimal(13,2) NOT NULL,
  `sale_price` varchar(13) DEFAULT NULL,
  `discount_price` varchar(13) DEFAULT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `fk_tutor_order_item_order_id` FOREIGN KEY (`order_id`) REFERENCES `bwp_tutor_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_order_items`
--

LOCK TABLES `bwp_tutor_order_items` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_ordermeta`
--

DROP TABLE IF EXISTS `bwp_tutor_ordermeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_ordermeta` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `meta_key` varchar(255) NOT NULL,
  `meta_value` longtext NOT NULL,
  `created_at_gmt` datetime NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `meta_key` (`meta_key`),
  CONSTRAINT `fk_tutor_ordermeta_order_id` FOREIGN KEY (`order_id`) REFERENCES `bwp_tutor_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_ordermeta`
--

LOCK TABLES `bwp_tutor_ordermeta` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_ordermeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_ordermeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_orders`
--

DROP TABLE IF EXISTS `bwp_tutor_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT 0,
  `transaction_id` varchar(255) DEFAULT NULL COMMENT 'Transaction id from payment gateway',
  `user_id` bigint(20) unsigned NOT NULL,
  `order_type` varchar(50) NOT NULL,
  `order_status` varchar(50) NOT NULL,
  `payment_status` varchar(50) NOT NULL,
  `subtotal_price` decimal(13,2) NOT NULL,
  `pre_tax_price` decimal(13,2) NOT NULL,
  `tax_type` varchar(50) DEFAULT NULL,
  `tax_rate` decimal(13,2) DEFAULT NULL COMMENT 'Tax percentage',
  `tax_amount` decimal(13,2) DEFAULT NULL,
  `total_price` decimal(13,2) NOT NULL,
  `net_payment` decimal(13,2) NOT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  `coupon_amount` decimal(13,2) DEFAULT NULL,
  `discount_type` enum('percentage','flat') DEFAULT NULL,
  `discount_amount` decimal(13,2) DEFAULT NULL,
  `discount_reason` text DEFAULT NULL,
  `fees` decimal(13,2) DEFAULT NULL,
  `earnings` decimal(13,2) DEFAULT NULL,
  `refund_amount` decimal(13,2) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_payloads` longtext DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at_gmt` datetime NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `order_type` (`order_type`),
  KEY `payment_status` (`payment_status`),
  KEY `order_status` (`order_status`),
  KEY `transaction_id` (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_orders`
--

LOCK TABLES `bwp_tutor_orders` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_quiz_attempt_answers`
--

DROP TABLE IF EXISTS `bwp_tutor_quiz_attempt_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_quiz_attempt_answers` (
  `attempt_answer_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `quiz_id` bigint(20) DEFAULT NULL,
  `question_id` bigint(20) DEFAULT NULL,
  `quiz_attempt_id` bigint(20) DEFAULT NULL,
  `given_answer` longtext DEFAULT NULL,
  `question_mark` decimal(8,2) DEFAULT NULL,
  `achieved_mark` decimal(8,2) DEFAULT NULL,
  `minus_mark` decimal(8,2) DEFAULT NULL,
  `is_correct` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`attempt_answer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_quiz_attempt_answers`
--

LOCK TABLES `bwp_tutor_quiz_attempt_answers` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_quiz_attempt_answers` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_quiz_attempt_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_quiz_attempts`
--

DROP TABLE IF EXISTS `bwp_tutor_quiz_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_quiz_attempts` (
  `attempt_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) DEFAULT NULL,
  `quiz_id` bigint(20) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `total_answered_questions` int(11) DEFAULT NULL,
  `total_marks` decimal(9,2) DEFAULT NULL,
  `earned_marks` decimal(9,2) DEFAULT NULL,
  `attempt_info` text DEFAULT NULL,
  `attempt_status` varchar(50) DEFAULT NULL,
  `attempt_ip` varchar(250) DEFAULT NULL,
  `attempt_started_at` datetime DEFAULT NULL,
  `attempt_ended_at` datetime DEFAULT NULL,
  `is_manually_reviewed` int(1) DEFAULT NULL,
  `manually_reviewed_at` datetime DEFAULT NULL,
  `result` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`attempt_id`),
  KEY `course_id` (`course_id`),
  KEY `quiz_id` (`quiz_id`),
  KEY `user_id` (`user_id`),
  KEY `result` (`result`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_quiz_attempts`
--

LOCK TABLES `bwp_tutor_quiz_attempts` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_quiz_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_quiz_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_quiz_question_answers`
--

DROP TABLE IF EXISTS `bwp_tutor_quiz_question_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_quiz_question_answers` (
  `answer_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `belongs_question_id` bigint(20) DEFAULT NULL,
  `belongs_question_type` varchar(250) DEFAULT NULL,
  `answer_title` text DEFAULT NULL,
  `is_correct` tinyint(4) DEFAULT NULL,
  `image_id` bigint(20) DEFAULT NULL,
  `answer_two_gap_match` text DEFAULT NULL,
  `answer_view_format` varchar(250) DEFAULT NULL,
  `answer_settings` text DEFAULT NULL,
  `answer_order` int(11) DEFAULT 0,
  PRIMARY KEY (`answer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_quiz_question_answers`
--

LOCK TABLES `bwp_tutor_quiz_question_answers` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_quiz_question_answers` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_quiz_question_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_quiz_questions`
--

DROP TABLE IF EXISTS `bwp_tutor_quiz_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_quiz_questions` (
  `question_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `content_id` bigint(20) unsigned DEFAULT NULL,
  `quiz_id` bigint(20) DEFAULT NULL,
  `question_title` text DEFAULT NULL,
  `question_description` longtext DEFAULT NULL,
  `answer_explanation` longtext DEFAULT '',
  `question_type` varchar(50) DEFAULT NULL,
  `question_mark` decimal(9,2) DEFAULT NULL,
  `question_settings` longtext DEFAULT NULL,
  `question_order` int(11) DEFAULT NULL,
  PRIMARY KEY (`question_id`),
  KEY `content_id` (`content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_quiz_questions`
--

LOCK TABLES `bwp_tutor_quiz_questions` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_quiz_questions` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_quiz_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_scheduler`
--

DROP TABLE IF EXISTS `bwp_tutor_scheduler`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_scheduler` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL COMMENT 'Type of schedule, e.g., gift, email, reminder',
  `reference_id` varchar(255) NOT NULL COMMENT 'Unique reference id, token, etc',
  `scheduled_at_gmt` datetime NOT NULL COMMENT 'When the action should be executed',
  `status` varchar(255) NOT NULL DEFAULT 'processing',
  `payload` longtext DEFAULT NULL,
  `created_at_gmt` datetime DEFAULT NULL,
  `updated_at_gmt` datetime DEFAULT NULL,
  `scheduled_by` bigint(20) unsigned DEFAULT NULL COMMENT 'User who scheduled the action',
  `scheduled_for` bigint(20) unsigned DEFAULT NULL COMMENT 'Target user of the scheduled action',
  PRIMARY KEY (`id`),
  KEY `idx_context_status` (`type`,`status`),
  KEY `idx_status` (`status`),
  KEY `idx_scheduled_at_gmt` (`scheduled_at_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_scheduler`
--

LOCK TABLES `bwp_tutor_scheduler` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_scheduler` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_scheduler` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_user_consents`
--

DROP TABLE IF EXISTS `bwp_tutor_user_consents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_user_consents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `user_email` varchar(190) NOT NULL,
  `consent_title` varchar(100) NOT NULL,
  `label_snapshot` text NOT NULL,
  `links_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`links_snapshot`)),
  `version` varchar(20) NOT NULL,
  `consent_method` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `source` varchar(50) DEFAULT NULL,
  `created_at_gmt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `consent_title` (`consent_title`),
  KEY `created_at_gmt` (`created_at_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_user_consents`
--

LOCK TABLES `bwp_tutor_user_consents` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_user_consents` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_user_consents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_tutor_withdraws`
--

DROP TABLE IF EXISTS `bwp_tutor_withdraws`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_tutor_withdraws` (
  `withdraw_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `amount` decimal(16,2) DEFAULT NULL,
  `method_data` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`withdraw_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_tutor_withdraws`
--

LOCK TABLES `bwp_tutor_withdraws` WRITE;
/*!40000 ALTER TABLE `bwp_tutor_withdraws` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_tutor_withdraws` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_usermeta`
--

DROP TABLE IF EXISTS `bwp_usermeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_usermeta` (
  `umeta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`umeta_id`),
  KEY `user_id` (`user_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB AUTO_INCREMENT=252 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_usermeta`
--

LOCK TABLES `bwp_usermeta` WRITE;
/*!40000 ALTER TABLE `bwp_usermeta` DISABLE KEYS */;
INSERT INTO `bwp_usermeta` VALUES
(1,1,'nickname','bice_admin'),
(2,1,'first_name',''),
(3,1,'last_name',''),
(4,1,'description',''),
(5,1,'rich_editing','true'),
(6,1,'syntax_highlighting','true'),
(7,1,'infinite_scrolling','true'),
(8,1,'comment_shortcuts','false'),
(9,1,'admin_color','modern'),
(10,1,'use_ssl','0'),
(11,1,'show_admin_bar_front','true'),
(12,1,'locale',''),
(13,1,'bwp_capabilities','a:1:{s:13:\"administrator\";b:1;}'),
(14,1,'bwp_user_level','10'),
(15,1,'dismissed_wp_pointers',''),
(16,1,'show_welcome_panel','1'),
(35,3,'nickname','demo_student'),
(36,3,'first_name','Demo'),
(37,3,'last_name',''),
(38,3,'description',''),
(39,3,'rich_editing','true'),
(40,3,'syntax_highlighting','true'),
(41,3,'infinite_scrolling','true'),
(42,3,'comment_shortcuts','false'),
(43,3,'admin_color','modern'),
(44,3,'use_ssl','0'),
(45,3,'show_admin_bar_front','true'),
(46,3,'locale',''),
(47,3,'bwp_capabilities','a:1:{s:10:\"subscriber\";b:1;}'),
(48,3,'bwp_user_level','0'),
(49,3,'dismissed_wp_pointers',''),
(50,3,'bice_firebase_uid','demo-uid-local-001'),
(51,3,'_is_tutor_student','1796057853'),
(52,3,'is_tutor_student','1795719105'),
(53,3,'bice_notifications','a:3:{i:0;a:4:{s:7:\"message\";s:102:\"You are now enrolled in Advanced Microsoft Excel: Zero to Analyst. Start learning from your dashboard.\";s:4:\"type\";s:9:\"enrolment\";s:4:\"time\";i:1795699305;s:4:\"read\";b:0;}i:1;s:0:\"\";i:2;a:4:{s:7:\"message\";s:102:\"You are now enrolled in Advanced Microsoft Excel: Zero to Analyst. Start learning from your dashboard.\";s:4:\"type\";s:9:\"enrolment\";s:4:\"time\";i:1795699305;s:4:\"read\";b:0;}}'),
(54,3,'last_update','1796039129'),
(55,3,'paying_customer',''),
(100,3,'_woocommerce_persistent_cart_1','a:1:{s:4:\"cart\";a:0:{}}'),
(101,3,'wc_last_active','1796038790'),
(106,3,'tutor_api_token_version','1'),
(107,3,'tutor_last_login','1796036464'),
(108,3,'_tutor_timezone','UTC'),
(110,3,'_woocommerce_tracks_anon_id','woo:3Smg/nMoJNnkCwThkHCts/xS'),
(240,3,'_tutor_tour_completed','1');
/*!40000 ALTER TABLE `bwp_usermeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_users`
--

DROP TABLE IF EXISTS `bwp_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_users` (
  `ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_login` varchar(60) NOT NULL DEFAULT '',
  `user_pass` varchar(255) NOT NULL DEFAULT '',
  `user_nicename` varchar(50) NOT NULL DEFAULT '',
  `user_email` varchar(100) NOT NULL DEFAULT '',
  `user_url` varchar(100) NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) NOT NULL DEFAULT '',
  `user_status` int(11) NOT NULL DEFAULT 0,
  `display_name` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`ID`),
  KEY `user_login_key` (`user_login`),
  KEY `user_nicename` (`user_nicename`),
  KEY `user_email` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_users`
--

LOCK TABLES `bwp_users` WRITE;
/*!40000 ALTER TABLE `bwp_users` DISABLE KEYS */;
INSERT INTO `bwp_users` VALUES
(1,'bice_admin','$wp$2y$12$16gdhrpe4LW8.mTxzskMke9GhFKTWSOIuvuSOl4NzyDaWLMxIs9QC','bice_admin','admin@bice-learning.local','https://bice.annaadhya.com','2026-11-26 13:00:48','',0,'bice_admin'),
(3,'demo_student','$wp$2y$12$O9/GHLvYdM/IHufofC06DuuCr/BtYsSjDxlDNiSLNztpFU9J4Xm.u','demo_student','student@bice-learning.local','','2026-11-26 13:20:16','',0,'Demo Student');
/*!40000 ALTER TABLE `bwp_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_admin_note_actions`
--

DROP TABLE IF EXISTS `bwp_wc_admin_note_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_admin_note_actions` (
  `action_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `note_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `query` longtext NOT NULL,
  `status` varchar(255) NOT NULL,
  `actioned_text` varchar(255) NOT NULL,
  `nonce_action` varchar(255) DEFAULT NULL,
  `nonce_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`action_id`),
  KEY `note_id` (`note_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_admin_note_actions`
--

LOCK TABLES `bwp_wc_admin_note_actions` WRITE;
/*!40000 ALTER TABLE `bwp_wc_admin_note_actions` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_admin_note_actions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_admin_notes`
--

DROP TABLE IF EXISTS `bwp_wc_admin_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_admin_notes` (
  `note_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL,
  `locale` varchar(20) NOT NULL,
  `title` longtext NOT NULL,
  `content` longtext NOT NULL,
  `content_data` longtext DEFAULT NULL,
  `status` varchar(200) NOT NULL,
  `source` varchar(200) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_reminder` datetime DEFAULT NULL,
  `is_snoozable` tinyint(1) NOT NULL DEFAULT 0,
  `layout` varchar(20) NOT NULL DEFAULT '',
  `image` varchar(200) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `icon` varchar(200) NOT NULL DEFAULT 'info',
  PRIMARY KEY (`note_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_admin_notes`
--

LOCK TABLES `bwp_wc_admin_notes` WRITE;
/*!40000 ALTER TABLE `bwp_wc_admin_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_admin_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_category_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_category_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_category_lookup` (
  `category_tree_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`category_tree_id`,`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_category_lookup`
--

LOCK TABLES `bwp_wc_category_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_category_lookup` DISABLE KEYS */;
INSERT INTO `bwp_wc_category_lookup` VALUES
(15,15);
/*!40000 ALTER TABLE `bwp_wc_category_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_customer_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_customer_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_customer_lookup` (
  `customer_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `username` varchar(60) NOT NULL DEFAULT '',
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `date_last_active` timestamp NULL DEFAULT NULL,
  `date_registered` timestamp NULL DEFAULT NULL,
  `country` char(2) NOT NULL DEFAULT '',
  `postcode` varchar(20) NOT NULL DEFAULT '',
  `city` varchar(100) NOT NULL DEFAULT '',
  `state` varchar(100) NOT NULL DEFAULT '',
  `billing_phone` varchar(100) NOT NULL DEFAULT '',
  `shipping_phone` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_customer_lookup`
--

LOCK TABLES `bwp_wc_customer_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_customer_lookup` DISABLE KEYS */;
INSERT INTO `bwp_wc_customer_lookup` VALUES
(1,3,'demo_student','Demo','','student@bice-learning.local','2026-11-26 13:21:45','2026-11-26 13:20:16','','','','','','');
/*!40000 ALTER TABLE `bwp_wc_customer_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_download_log`
--

DROP TABLE IF EXISTS `bwp_wc_download_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_download_log` (
  `download_log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `timestamp` datetime NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `user_ip_address` varchar(100) DEFAULT '',
  PRIMARY KEY (`download_log_id`),
  KEY `permission_id` (`permission_id`),
  KEY `timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_download_log`
--

LOCK TABLES `bwp_wc_download_log` WRITE;
/*!40000 ALTER TABLE `bwp_wc_download_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_download_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_addresses`
--

DROP TABLE IF EXISTS `bwp_wc_order_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `address_type` varchar(20) DEFAULT NULL,
  `first_name` text DEFAULT NULL,
  `last_name` text DEFAULT NULL,
  `company` text DEFAULT NULL,
  `address_1` text DEFAULT NULL,
  `address_2` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  `state` text DEFAULT NULL,
  `postcode` text DEFAULT NULL,
  `country` text DEFAULT NULL,
  `email` varchar(320) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `address_type_order_id` (`address_type`,`order_id`),
  KEY `order_id` (`order_id`),
  KEY `email` (`email`(191)),
  KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_addresses`
--

LOCK TABLES `bwp_wc_order_addresses` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_coupon_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_order_coupon_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_coupon_lookup` (
  `order_id` bigint(20) unsigned NOT NULL,
  `coupon_id` bigint(20) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `discount_amount` double NOT NULL DEFAULT 0,
  PRIMARY KEY (`order_id`,`coupon_id`),
  KEY `coupon_id` (`coupon_id`),
  KEY `date_created` (`date_created`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_coupon_lookup`
--

LOCK TABLES `bwp_wc_order_coupon_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_coupon_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_coupon_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_operational_data`
--

DROP TABLE IF EXISTS `bwp_wc_order_operational_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_operational_data` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `created_via` varchar(100) DEFAULT NULL,
  `woocommerce_version` varchar(20) DEFAULT NULL,
  `prices_include_tax` tinyint(1) DEFAULT NULL,
  `coupon_usages_are_counted` tinyint(1) DEFAULT NULL,
  `download_permission_granted` tinyint(1) DEFAULT NULL,
  `cart_hash` varchar(100) DEFAULT NULL,
  `new_order_email_sent` tinyint(1) DEFAULT NULL,
  `order_key` varchar(100) DEFAULT NULL,
  `order_stock_reduced` tinyint(1) DEFAULT NULL,
  `date_paid_gmt` datetime DEFAULT NULL,
  `date_completed_gmt` datetime DEFAULT NULL,
  `shipping_tax_amount` decimal(26,8) DEFAULT NULL,
  `shipping_total_amount` decimal(26,8) DEFAULT NULL,
  `discount_tax_amount` decimal(26,8) DEFAULT NULL,
  `discount_total_amount` decimal(26,8) DEFAULT NULL,
  `recorded_sales` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `order_key` (`order_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_operational_data`
--

LOCK TABLES `bwp_wc_order_operational_data` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_operational_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_operational_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_product_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_order_product_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_product_lookup` (
  `order_item_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variation_id` bigint(20) unsigned NOT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `product_qty` int(11) NOT NULL,
  `product_net_revenue` double NOT NULL DEFAULT 0,
  `product_gross_revenue` double NOT NULL DEFAULT 0,
  `coupon_amount` double NOT NULL DEFAULT 0,
  `tax_amount` double NOT NULL DEFAULT 0,
  `shipping_amount` double NOT NULL DEFAULT 0,
  `shipping_tax_amount` double NOT NULL DEFAULT 0,
  PRIMARY KEY (`order_item_id`,`order_id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `customer_id` (`customer_id`),
  KEY `date_created` (`date_created`),
  KEY `customer_product_date` (`customer_id`,`product_id`,`date_created`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_product_lookup`
--

LOCK TABLES `bwp_wc_order_product_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_product_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_product_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_stats`
--

DROP TABLE IF EXISTS `bwp_wc_order_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_stats` (
  `order_id` bigint(20) unsigned NOT NULL,
  `parent_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_created_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_paid` datetime DEFAULT '0000-00-00 00:00:00',
  `date_completed` datetime DEFAULT '0000-00-00 00:00:00',
  `num_items_sold` int(11) NOT NULL DEFAULT 0,
  `total_sales` double NOT NULL DEFAULT 0,
  `tax_total` double NOT NULL DEFAULT 0,
  `shipping_total` double NOT NULL DEFAULT 0,
  `net_total` double NOT NULL DEFAULT 0,
  `returning_customer` tinyint(1) DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `date_created` (`date_created`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  KEY `idx_date_paid_status_parent` (`date_paid`,`status`,`parent_id`),
  KEY `idx_payment_method_date_paid_status` (`payment_method`,`date_paid`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_stats`
--

LOCK TABLES `bwp_wc_order_stats` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_stats` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_order_tax_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_order_tax_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_order_tax_lookup` (
  `order_id` bigint(20) unsigned NOT NULL,
  `tax_rate_id` bigint(20) unsigned NOT NULL,
  `order_item_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `shipping_tax` double NOT NULL DEFAULT 0,
  `order_tax` double NOT NULL DEFAULT 0,
  `total_tax` double NOT NULL DEFAULT 0,
  `taxable_amount` double NOT NULL DEFAULT 0,
  `order_taxable_amount` double DEFAULT NULL,
  `shipping_taxable_amount` double DEFAULT NULL,
  PRIMARY KEY (`order_id`,`tax_rate_id`,`order_item_id`),
  KEY `tax_rate_id` (`tax_rate_id`),
  KEY `date_created` (`date_created`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_order_tax_lookup`
--

LOCK TABLES `bwp_wc_order_tax_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_order_tax_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_order_tax_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_orders`
--

DROP TABLE IF EXISTS `bwp_wc_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_orders` (
  `id` bigint(20) unsigned NOT NULL,
  `status` varchar(20) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `tax_amount` decimal(26,8) DEFAULT NULL,
  `total_amount` decimal(26,8) DEFAULT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `billing_email` varchar(320) DEFAULT NULL,
  `date_created_gmt` datetime DEFAULT NULL,
  `date_updated_gmt` datetime DEFAULT NULL,
  `parent_order_id` bigint(20) unsigned DEFAULT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `payment_method_title` text DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `customer_note` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `date_created` (`date_created_gmt`),
  KEY `customer_id_billing_email` (`customer_id`,`billing_email`(171)),
  KEY `customer_id_status` (`customer_id`,`status`),
  KEY `billing_email` (`billing_email`(191)),
  KEY `transaction_id` (`transaction_id`(20)),
  KEY `type_status_date` (`type`,`status`,`date_created_gmt`),
  KEY `parent_order_id` (`parent_order_id`),
  KEY `date_updated` (`date_updated_gmt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_orders`
--

LOCK TABLES `bwp_wc_orders` WRITE;
/*!40000 ALTER TABLE `bwp_wc_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_orders_meta`
--

DROP TABLE IF EXISTS `bwp_wc_orders_meta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_orders_meta` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meta_key_value` (`meta_key`(50),`meta_value`(20)),
  KEY `order_id_meta_key_meta_value` (`order_id`,`meta_key`(100),`meta_value`(82))
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_orders_meta`
--

LOCK TABLES `bwp_wc_orders_meta` WRITE;
/*!40000 ALTER TABLE `bwp_wc_orders_meta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_orders_meta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_product_attributes_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_product_attributes_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_product_attributes_lookup` (
  `product_id` bigint(20) NOT NULL,
  `product_or_parent_id` bigint(20) NOT NULL,
  `taxonomy` varchar(32) NOT NULL,
  `term_id` bigint(20) NOT NULL,
  `is_variation_attribute` tinyint(1) NOT NULL,
  `in_stock` tinyint(1) NOT NULL,
  PRIMARY KEY (`product_or_parent_id`,`term_id`,`product_id`,`taxonomy`),
  KEY `is_variation_attribute_term_id` (`is_variation_attribute`,`term_id`),
  KEY `taxonomy_term_id_in_stock_product_or_parent_id` (`taxonomy`,`term_id`,`in_stock`,`product_or_parent_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_product_attributes_lookup`
--

LOCK TABLES `bwp_wc_product_attributes_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_product_attributes_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_product_attributes_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_product_download_directories`
--

DROP TABLE IF EXISTS `bwp_wc_product_download_directories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_product_download_directories` (
  `url_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `url` varchar(256) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`url_id`),
  KEY `url` (`url`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_product_download_directories`
--

LOCK TABLES `bwp_wc_product_download_directories` WRITE;
/*!40000 ALTER TABLE `bwp_wc_product_download_directories` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_product_download_directories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_product_meta_lookup`
--

DROP TABLE IF EXISTS `bwp_wc_product_meta_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_product_meta_lookup` (
  `product_id` bigint(20) NOT NULL,
  `sku` varchar(100) DEFAULT '',
  `global_unique_id` varchar(100) DEFAULT '',
  `virtual` tinyint(1) DEFAULT 0,
  `downloadable` tinyint(1) DEFAULT 0,
  `min_price` decimal(19,4) DEFAULT NULL,
  `max_price` decimal(19,4) DEFAULT NULL,
  `onsale` tinyint(1) DEFAULT 0,
  `stock_quantity` double DEFAULT NULL,
  `stock_status` varchar(100) DEFAULT 'instock',
  `rating_count` bigint(20) DEFAULT 0,
  `average_rating` decimal(3,2) DEFAULT 0.00,
  `total_sales` bigint(20) DEFAULT 0,
  `tax_status` varchar(100) DEFAULT 'taxable',
  `tax_class` varchar(100) DEFAULT '',
  PRIMARY KEY (`product_id`),
  KEY `virtual` (`virtual`),
  KEY `downloadable` (`downloadable`),
  KEY `stock_status` (`stock_status`),
  KEY `stock_quantity` (`stock_quantity`),
  KEY `onsale` (`onsale`),
  KEY `min_max_price` (`min_price`,`max_price`),
  KEY `sku` (`sku`(50)),
  KEY `global_unique_id` (`global_unique_id`(50))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_product_meta_lookup`
--

LOCK TABLES `bwp_wc_product_meta_lookup` WRITE;
/*!40000 ALTER TABLE `bwp_wc_product_meta_lookup` DISABLE KEYS */;
INSERT INTO `bwp_wc_product_meta_lookup` VALUES
(38,'','',1,0,1499.0000,1499.0000,1,NULL,'instock',0,0.00,0,'taxable','');
/*!40000 ALTER TABLE `bwp_wc_product_meta_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_rate_limits`
--

DROP TABLE IF EXISTS `bwp_wc_rate_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_rate_limits` (
  `rate_limit_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rate_limit_key` varchar(200) NOT NULL,
  `rate_limit_expiry` bigint(20) unsigned NOT NULL,
  `rate_limit_remaining` smallint(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`rate_limit_id`),
  UNIQUE KEY `rate_limit_key` (`rate_limit_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_rate_limits`
--

LOCK TABLES `bwp_wc_rate_limits` WRITE;
/*!40000 ALTER TABLE `bwp_wc_rate_limits` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_rate_limits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_reserved_stock`
--

DROP TABLE IF EXISTS `bwp_wc_reserved_stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_reserved_stock` (
  `order_id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `stock_quantity` double NOT NULL DEFAULT 0,
  `timestamp` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `expires` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`order_id`,`product_id`),
  KEY `product_id_expires` (`product_id`,`expires`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_reserved_stock`
--

LOCK TABLES `bwp_wc_reserved_stock` WRITE;
/*!40000 ALTER TABLE `bwp_wc_reserved_stock` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_reserved_stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_stock_notificationmeta`
--

DROP TABLE IF EXISTS `bwp_wc_stock_notificationmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_stock_notificationmeta` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint(20) unsigned NOT NULL,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_id` (`notification_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_stock_notificationmeta`
--

LOCK TABLES `bwp_wc_stock_notificationmeta` WRITE;
/*!40000 ALTER TABLE `bwp_wc_stock_notificationmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_stock_notificationmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_stock_notifications`
--

DROP TABLE IF EXISTS `bwp_wc_stock_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_stock_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `date_created_gmt` datetime DEFAULT NULL,
  `date_modified_gmt` datetime DEFAULT NULL,
  `date_confirmed_gmt` datetime DEFAULT NULL,
  `date_last_attempt_gmt` datetime DEFAULT NULL,
  `date_notified_gmt` datetime DEFAULT NULL,
  `date_cancelled_gmt` datetime DEFAULT NULL,
  `cancellation_source` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_status_attempt` (`product_id`,`status`,`date_last_attempt_gmt`,`id`),
  KEY `user_lookup` (`user_id`,`product_id`,`status`),
  KEY `email_lookup` (`user_email`,`product_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_stock_notifications`
--

LOCK TABLES `bwp_wc_stock_notifications` WRITE;
/*!40000 ALTER TABLE `bwp_wc_stock_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_stock_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_tax_rate_classes`
--

DROP TABLE IF EXISTS `bwp_wc_tax_rate_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_tax_rate_classes` (
  `tax_rate_class_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL DEFAULT '',
  `slug` varchar(200) NOT NULL DEFAULT '',
  PRIMARY KEY (`tax_rate_class_id`),
  UNIQUE KEY `slug` (`slug`(191))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_tax_rate_classes`
--

LOCK TABLES `bwp_wc_tax_rate_classes` WRITE;
/*!40000 ALTER TABLE `bwp_wc_tax_rate_classes` DISABLE KEYS */;
INSERT INTO `bwp_wc_tax_rate_classes` VALUES
(1,'Reduced rate','reduced-rate'),
(2,'Zero rate','zero-rate');
/*!40000 ALTER TABLE `bwp_wc_tax_rate_classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_wc_webhooks`
--

DROP TABLE IF EXISTS `bwp_wc_webhooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_wc_webhooks` (
  `webhook_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(200) NOT NULL,
  `name` text NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `delivery_url` text NOT NULL,
  `secret` text NOT NULL,
  `topic` varchar(200) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_created_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `api_version` smallint(4) NOT NULL,
  `failure_count` smallint(10) NOT NULL DEFAULT 0,
  `pending_delivery` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`webhook_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_wc_webhooks`
--

LOCK TABLES `bwp_wc_webhooks` WRITE;
/*!40000 ALTER TABLE `bwp_wc_webhooks` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_wc_webhooks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_api_keys`
--

DROP TABLE IF EXISTS `bwp_woocommerce_api_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_api_keys` (
  `key_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `permissions` varchar(10) NOT NULL,
  `consumer_key` char(64) NOT NULL,
  `consumer_secret` char(43) NOT NULL,
  `nonces` longtext DEFAULT NULL,
  `truncated_key` char(7) NOT NULL,
  `last_access` datetime DEFAULT NULL,
  PRIMARY KEY (`key_id`),
  KEY `consumer_key` (`consumer_key`),
  KEY `consumer_secret` (`consumer_secret`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_api_keys`
--

LOCK TABLES `bwp_woocommerce_api_keys` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_api_keys` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_api_keys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_attribute_taxonomies`
--

DROP TABLE IF EXISTS `bwp_woocommerce_attribute_taxonomies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_attribute_taxonomies` (
  `attribute_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `attribute_name` varchar(200) NOT NULL,
  `attribute_label` varchar(200) DEFAULT NULL,
  `attribute_type` varchar(20) NOT NULL,
  `attribute_orderby` varchar(20) NOT NULL,
  `attribute_public` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`attribute_id`),
  KEY `attribute_name` (`attribute_name`(20))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_attribute_taxonomies`
--

LOCK TABLES `bwp_woocommerce_attribute_taxonomies` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_attribute_taxonomies` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_attribute_taxonomies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_downloadable_product_permissions`
--

DROP TABLE IF EXISTS `bwp_woocommerce_downloadable_product_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_downloadable_product_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `download_id` varchar(36) NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `order_key` varchar(200) NOT NULL,
  `user_email` varchar(200) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `downloads_remaining` varchar(9) DEFAULT NULL,
  `access_granted` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `access_expires` datetime DEFAULT NULL,
  `download_count` bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`permission_id`),
  KEY `download_order_key_product` (`product_id`,`order_id`,`order_key`(16),`download_id`),
  KEY `download_order_product` (`download_id`,`order_id`,`product_id`),
  KEY `order_id` (`order_id`),
  KEY `user_order_remaining_expires` (`user_id`,`order_id`,`downloads_remaining`,`access_expires`),
  KEY `idx_user_email` (`user_email`(100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_downloadable_product_permissions`
--

LOCK TABLES `bwp_woocommerce_downloadable_product_permissions` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_downloadable_product_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_downloadable_product_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_log`
--

DROP TABLE IF EXISTS `bwp_woocommerce_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_log` (
  `log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `timestamp` datetime NOT NULL,
  `level` smallint(4) NOT NULL,
  `source` varchar(200) NOT NULL,
  `message` longtext NOT NULL,
  `context` longtext DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `level` (`level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_log`
--

LOCK TABLES `bwp_woocommerce_log` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_order_itemmeta`
--

DROP TABLE IF EXISTS `bwp_woocommerce_order_itemmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_order_itemmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint(20) unsigned NOT NULL,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `order_item_id` (`order_item_id`),
  KEY `meta_key` (`meta_key`(32))
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_order_itemmeta`
--

LOCK TABLES `bwp_woocommerce_order_itemmeta` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_order_itemmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_order_itemmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_order_items`
--

DROP TABLE IF EXISTS `bwp_woocommerce_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_order_items` (
  `order_item_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_item_name` text NOT NULL,
  `order_item_type` varchar(200) NOT NULL DEFAULT '',
  `order_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_order_items`
--

LOCK TABLES `bwp_woocommerce_order_items` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_payment_tokenmeta`
--

DROP TABLE IF EXISTS `bwp_woocommerce_payment_tokenmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_payment_tokenmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payment_token_id` bigint(20) unsigned NOT NULL,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `payment_token_id` (`payment_token_id`),
  KEY `meta_key` (`meta_key`(32))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_payment_tokenmeta`
--

LOCK TABLES `bwp_woocommerce_payment_tokenmeta` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_payment_tokenmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_payment_tokenmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_payment_tokens`
--

DROP TABLE IF EXISTS `bwp_woocommerce_payment_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_payment_tokens` (
  `token_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `gateway_id` varchar(200) NOT NULL,
  `token` text NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `type` varchar(200) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`token_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_payment_tokens`
--

LOCK TABLES `bwp_woocommerce_payment_tokens` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_payment_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_payment_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_sessions`
--

DROP TABLE IF EXISTS `bwp_woocommerce_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_sessions` (
  `session_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_key` char(32) NOT NULL,
  `session_value` longtext NOT NULL,
  `session_expiry` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`session_id`),
  UNIQUE KEY `session_key` (`session_key`),
  KEY `session_expiry` (`session_expiry`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_sessions`
--

LOCK TABLES `bwp_woocommerce_sessions` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_shipping_zone_locations`
--

DROP TABLE IF EXISTS `bwp_woocommerce_shipping_zone_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_shipping_zone_locations` (
  `location_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `zone_id` bigint(20) unsigned NOT NULL,
  `location_code` varchar(200) NOT NULL,
  `location_type` varchar(40) NOT NULL,
  PRIMARY KEY (`location_id`),
  KEY `zone_id` (`zone_id`),
  KEY `location_type_code` (`location_type`(10),`location_code`(20))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_shipping_zone_locations`
--

LOCK TABLES `bwp_woocommerce_shipping_zone_locations` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zone_locations` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zone_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_shipping_zone_methods`
--

DROP TABLE IF EXISTS `bwp_woocommerce_shipping_zone_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_shipping_zone_methods` (
  `zone_id` bigint(20) unsigned NOT NULL,
  `instance_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `method_id` varchar(200) NOT NULL,
  `method_order` bigint(20) unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`instance_id`),
  KEY `zone_id` (`zone_id`),
  KEY `method_id` (`method_id`(20))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_shipping_zone_methods`
--

LOCK TABLES `bwp_woocommerce_shipping_zone_methods` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zone_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zone_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_shipping_zones`
--

DROP TABLE IF EXISTS `bwp_woocommerce_shipping_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_shipping_zones` (
  `zone_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `zone_name` varchar(200) NOT NULL,
  `zone_order` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`zone_id`),
  KEY `zone_order_id` (`zone_order`,`zone_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_shipping_zones`
--

LOCK TABLES `bwp_woocommerce_shipping_zones` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zones` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_shipping_zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_tax_rate_locations`
--

DROP TABLE IF EXISTS `bwp_woocommerce_tax_rate_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_tax_rate_locations` (
  `location_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_code` varchar(200) NOT NULL,
  `tax_rate_id` bigint(20) unsigned NOT NULL,
  `location_type` varchar(40) NOT NULL,
  PRIMARY KEY (`location_id`),
  KEY `tax_rate_id` (`tax_rate_id`),
  KEY `location_type_code` (`location_type`(10),`location_code`(20))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_tax_rate_locations`
--

LOCK TABLES `bwp_woocommerce_tax_rate_locations` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_tax_rate_locations` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_tax_rate_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bwp_woocommerce_tax_rates`
--

DROP TABLE IF EXISTS `bwp_woocommerce_tax_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bwp_woocommerce_tax_rates` (
  `tax_rate_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tax_rate_country` varchar(2) NOT NULL DEFAULT '',
  `tax_rate_state` varchar(200) NOT NULL DEFAULT '',
  `tax_rate` varchar(8) NOT NULL DEFAULT '',
  `tax_rate_name` varchar(200) NOT NULL DEFAULT '',
  `tax_rate_priority` bigint(20) unsigned NOT NULL,
  `tax_rate_compound` int(1) NOT NULL DEFAULT 0,
  `tax_rate_shipping` int(1) NOT NULL DEFAULT 1,
  `tax_rate_order` bigint(20) unsigned NOT NULL,
  `tax_rate_class` varchar(200) NOT NULL DEFAULT '',
  PRIMARY KEY (`tax_rate_id`),
  KEY `tax_rate_country` (`tax_rate_country`),
  KEY `tax_rate_state` (`tax_rate_state`(2)),
  KEY `tax_rate_class` (`tax_rate_class`(10)),
  KEY `tax_rate_priority` (`tax_rate_priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bwp_woocommerce_tax_rates`
--

LOCK TABLES `bwp_woocommerce_tax_rates` WRITE;
/*!40000 ALTER TABLE `bwp_woocommerce_tax_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `bwp_woocommerce_tax_rates` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-30 11:47:02
