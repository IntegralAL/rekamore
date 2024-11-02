-- MySQL dump 10.13  Distrib 5.7.30, for Linux (x86_64)
--
-- Host: localhost    Database: rekamore
-- ------------------------------------------------------
-- Server version	5.7.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `Workers`
--

DROP TABLE IF EXISTS `Workers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `Workers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `status_work` int(11) NOT NULL DEFAULT '1',
  `position_work` int(11) NOT NULL DEFAULT '1',
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone2` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `persent_anketa` int(11) NOT NULL DEFAULT '10',
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_data` tinyint(1) NOT NULL DEFAULT '0',
  `status_profile` int(11) NOT NULL DEFAULT '1',
  `old_year` int(11) DEFAULT NULL,
  `experience` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `en_is` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interpassport` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mk` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vvp` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vlm` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reka_diplom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `more_diplom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mpss` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanker` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gmssb` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resume` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `coord` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `favorite_user` tinyint(1) NOT NULL DEFAULT '0',
  `sroch_user` tinyint(1) NOT NULL DEFAULT '0',
  `education` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не указано',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Workers`
--

LOCK TABLES `Workers` WRITE;
/*!40000 ALTER TABLE `Workers` DISABLE KEYS */;
INSERT INTO `Workers` VALUES (1,1,1,7,'+7 (913) 134-09-42',NULL,'integralal@mail.ru',100,NULL,1,1,39,'Не указано',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-05-24 17:11:23','2024-03-25 03:44:38','ул.Островского 5','Кемерово','Умный, образованный, талантливый человек, без в/п.',NULL,NULL,0,1,1,'Учебное заведение'),(2,17,1,7,'45454545',NULL,'test-public@mail.ru',10,NULL,1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-10-16 04:04:11','2023-10-16 04:04:11','Адрес','Кемерово','Об соискателе',NULL,NULL,0,1,1,'Не указано'),(3,18,1,1,'454545',NULL,'ivanov-public@mail.ru',10,NULL,1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-10-16 04:06:02','2023-10-16 04:06:02','Адрес','Москва','Иванов-соискатель',NULL,NULL,0,0,0,'Не указано'),(4,32,1,10,NULL,NULL,NULL,10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-11-07 06:01:18','2023-11-07 06:01:18',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(5,33,1,7,NULL,NULL,NULL,10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-11-09 03:15:54','2023-11-09 03:15:54',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(6,34,1,18,NULL,NULL,NULL,10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-11-16 03:38:44','2023-11-16 03:38:44',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(7,6,2,7,'+7 (906) 889-93-97','+7 (906) 889-93-97','spinach306@mail.ru',100,'worker/7/xSI4NJurqDdYwIY8ALFpwvRyXZkya2XiGBumHkgl.jpg',1,1,29,'от 3 до 5 лет',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2023-05-24 17:11:23','2024-04-19 00:57:34','ул.Островского 5','Ростов на Дону','Умный, образованный, талантливый человек, без в/п.',NULL,'worker/7/WOwv051Nnk4fUlOK9yOT1dUd9z8QWTBlMCUzIoMy.docx',0,1,1,'Учебное заведение'),(8,37,1,20,'7 (444) 555-55-55',NULL,'AI-new-era@mail.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-11 08:59:38','2024-03-11 08:59:38',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(9,40,1,20,'7 (444) 555-55-55',NULL,'AI444555@mail.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-14 00:00:40','2024-03-14 00:00:40',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(10,42,1,1,'7 (999) 999-99-99',NULL,'kovae@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 05:23:11','2024-03-23 05:25:03',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(11,43,1,3,'7 (999) 999-99-99',NULL,'androleus@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 06:04:39','2024-03-23 06:04:39',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(12,44,1,3,'7 (999) 999-99-99',NULL,'androl@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 06:23:56','2024-03-23 06:23:56',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(13,45,1,4,'7 (999) 999-99-99',NULL,'avdr@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 06:28:06','2024-03-23 06:28:06',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(14,47,1,3,'7 (961) 521-08-78',NULL,'kove@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 07:14:45','2024-03-23 07:14:45',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(15,48,1,4,'7 (961) 521-08-78',NULL,'androleus@gmail.com',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 07:20:15','2024-03-23 07:20:15',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(16,49,1,24,NULL,NULL,NULL,10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 09:05:26','2024-03-23 09:05:26',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(17,50,2,3,'+7 (896) 152-10-87','+7 (989) 889-09-09','androleus@gmail.com',10,'worker/17/BDvXBeRt2aJ7FCshfgoGwi1xkAUb3mDj42UeBIrH.jpg',0,1,-78,'от 5 до 10 лет',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-23 09:27:31','2024-03-23 10:09:48',NULL,'Краснадар','тошршршгщ',NULL,NULL,0,0,0,'Учебное заведение'),(18,67,1,3,'7 (999) 999-99-99',NULL,'andr@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-27 12:54:21','2024-03-27 12:54:21',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(19,82,1,3,'7 (999) 999-99-98',NULL,'kovee@yandex.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-03-30 04:59:15','2024-03-30 04:59:15',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(20,85,1,1,'7 (555) 555-55-55',NULL,'Man123@mail.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-11 11:39:39','2024-04-11 11:39:39',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(21,86,0,19,'+7 (123) 456-78-90',NULL,'svyaz@nologostudio.ru',10,'worker/21/1C58ZhVvphRxZp6GHBchIu1Ty2bCqJhCG3lcZeEj.jpg',0,1,30,'Больше 10 лет',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-11 11:41:30','2024-04-11 11:49:17',NULL,'Петропавловск-Камчатский','15 августа около шести часов вечера выпускница ВГУ, Юлия Якубеня закончив отваривать молочную сосиску СПК, подцепила её кончиком вилки чтобы переместить из кипятка в миску с отварным картофелем. \"Я думала, что сосиска прочно держится на зубчиках вилки, но я ошибалась...\" вспоминает девушка.\r\n\r\nНаходясь примерно на середине пути между пунктом отправления и пунктом назначения мясной продукт не выдержал тяжести собственного веса и рухнул вниз. \"Я пыталась поймать ее, но она лишь скользкула по моим ладоням...\". На влажную сосиску моментально налип собачий ворс и кусочки бытовых отходов, покрывавашие пол кухни (и остальных комнат). Однако девушка среагировала молниеносно \"Как только сосиска коснулась пола, я мгновенно подхватила её\". Несмотря на ожоги полученные кипятком и отварным продуктом Юлия не растерялась и оперативно обмыла мясной снек под холодной водой из крана.\r\n\r\n\"Я не жалею о том, что произошло\" утверждает девушка. \"Иногда за то, что ты любишь приходится бороться...\".',NULL,NULL,0,0,0,'Не указано'),(22,88,1,19,'+7 (998) 888-88-88','+7 (999) 898-98-98','kok@yandex.ru',10,NULL,0,1,13,'от 3 до 5 лет',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-12 07:51:55','2024-04-12 09:21:08',NULL,'Краснодар','Техник, механик и просто хороший человек',NULL,NULL,0,0,0,'Не указано'),(23,89,1,47,'7 (555) 555-55-55',NULL,'worker45@mail.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-19 02:47:27','2024-04-19 02:47:27',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(24,90,1,54,'+7 (555) 555-55-55',NULL,'it45-123@mail.ru',10,NULL,0,1,26,'Не указано',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-19 11:51:36','2024-04-22 02:34:57',NULL,'Кикимерово',NULL,NULL,NULL,0,0,0,'Не указано'),(25,93,1,46,'7 (111) 111-11-11',NULL,'1234567890mail@sv.ru',10,NULL,0,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-22 02:52:29','2024-04-22 02:52:29',NULL,NULL,NULL,NULL,NULL,0,0,0,'Не указано'),(26,94,1,46,'+7 (906) 889-93-97',NULL,'o.vladimirovna@flothr.ru',10,NULL,0,1,35,'Не указано',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-04-22 12:34:58','2024-04-25 13:53:47',NULL,'Пермь',NULL,NULL,'worker/26/R68QujoYhF9kPvgHfXKX6scgwQzpQTlnnyE9wklo.png',0,0,0,'Не указано');
/*!40000 ALTER TABLE `Workers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_employers`
--

DROP TABLE IF EXISTS `ad_employers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ad_employers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint(20) NOT NULL,
  `category_id` int(11) NOT NULL DEFAULT '1',
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `active_is` tinyint(1) NOT NULL DEFAULT '1',
  `sroch_vacancy` tinyint(1) NOT NULL DEFAULT '0',
  `favorite_vacancy` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не задан',
  `description` text COLLATE utf8mb4_unicode_ci,
  `contacts_emails` text COLLATE utf8mb4_unicode_ci,
  `contacts_telephones` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_employers`
--

LOCK TABLES `ad_employers` WRITE;
/*!40000 ALTER TABLE `ad_employers` DISABLE KEYS */;
INSERT INTO `ad_employers` VALUES (44,'вававаа',15,20,'+7 (918) 850-46-26','ok@bluewaveshipping.com','ваваав','...','вавава',1,'2024-03-28 07:00:25','2024-04-22 13:39:29',1,0,0,0,'Не задан',NULL,NULL,NULL),(45,'Вакансия-1',1,20,'+7 (913) 134-09-42','integralal@mail.ru','75000','<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2024-03-28 09:48:13','2024-04-22 13:39:33',1,1,0,0,'Не задан',NULL,NULL,NULL),(46,'Вакансия-актер',1,20,'+7 (913) 134-09-42','integralal@mail.ru','9999000','<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2024-03-28 10:03:35','2024-04-22 13:39:31',1,1,0,0,'Не задан',NULL,NULL,NULL),(47,'Вакансия-1',1,23,'+7 (913) 134-09-42','integralal@mail.ru','0','<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2024-04-19 08:11:54','2024-04-22 13:39:24',1,1,0,0,'Не задан',NULL,NULL,NULL),(48,'Вакансия-1',1,23,'+7 (913) 134-09-42','integralal@mail.ru','0','<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2024-04-19 08:15:28','2024-04-22 13:39:21',1,1,0,0,'Не задан',NULL,NULL,NULL),(49,'Вакансия-работодателя1',1,23,'+7 (913) 134-09-42','integralal@mail.ru','0','<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2024-04-19 08:31:44','2024-04-22 13:39:20',1,1,0,0,'Не задан',NULL,NULL,NULL),(50,'Экипаж на сухогруз',52,1,'8 (495) 111-22-33','sv@nologostudio.ru','0','В связи с расширением флота судоходная компания набирает экипаж на сухогруз:\r\nСухогруз, проекта RSD59\r\nПосадка: Астрахань (начало - середина мая)\r\n✅ Капитан\r\n✅ Старший помощник капитана\r\n✅ Вахтенный помощник капитана\r\n✅ Старший механик\r\n✅ Второй механик\r\n✅ Третий механик\r\n✅ Электромеханик\r\n✅ Повар\r\n✅ Матрос АБ / ОС\r\n⚠️ Прочее:\r\nКонтракт: 4/2, 3/1\r\nКонкурентоспособная заработная плата\r\nРайон плавания: Каспийское море\r\nКомпенсация проезда и медицинской комиссии\r\nОплата отпусков и отгулов в конце контракта\r\nОплата 25% заработной платы во время отпуска\r\nПрямой работодатель! \r\nВ теме прошу указать должность!\r\nПочта для анкет: kazmtf@flothr.ru',NULL,1,'2024-04-25 05:41:20','2024-04-25 05:41:20',0,1,0,0,'Не задан',NULL,NULL,NULL),(51,'new-new-job',1,1,'+7 (913) 134-09-42','integralal@mail.ru','0','fghghjghj','Лос-Анджелес',1,'2024-04-25 06:08:30','2024-04-25 06:08:30',0,1,0,0,'Не задан',NULL,NULL,NULL),(53,'ВАКАНСИЯ-111111',1,1,'+7 (913) 134-09-42','integralal@mail.ru','0','ОПИСАНИЕ ВАКАНСИИ','Лос-Анджелес',1,'2024-04-25 06:56:09','2024-04-25 06:56:09',0,1,0,0,'Не задан',NULL,NULL,NULL),(54,'ВАКАНСИЯ-2222',1,1,'+7 (913) 134-09-42','integralal@mail.ru','0','ОПИСАНИЕ','Лос-Анджелес',1,'2024-04-25 07:10:10','2024-04-25 07:10:10',0,1,0,0,'Не задан',NULL,NULL,NULL);
/*!40000 ALTER TABLE `ad_employers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_jobs`
--

DROP TABLE IF EXISTS `ad_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ad_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `power` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ad_employer_id` bigint(20) unsigned DEFAULT NULL,
  `job_title_id` bigint(20) unsigned DEFAULT NULL,
  `min_salary` int(11) NOT NULL DEFAULT '0',
  `max_salary` int(11) NOT NULL DEFAULT '0',
  `flot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sytki` int(11) NOT NULL DEFAULT '0',
  `start` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `position_ship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `key_ad_employer_id` (`ad_employer_id`),
  KEY `key_job_title_id` (`job_title_id`),
  CONSTRAINT `key_ad_employer_id` FOREIGN KEY (`ad_employer_id`) REFERENCES `ad_employers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `key_job_title_id` FOREIGN KEY (`job_title_id`) REFERENCES `job_titles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_jobs`
--

LOCK TABLES `ad_jobs` WRITE;
/*!40000 ALTER TABLE `ad_jobs` DISABLE KEYS */;
INSERT INTO `ad_jobs` VALUES (52,'45','2024-03-28 09:48:58','2024-03-28 09:48:58',45,31,25000,25555555,'Корабль-45','Лос-Анджелес',2000,'10 августа 2024','тимтм',''),(53,'Пошел к черту','2024-03-28 09:50:52','2024-03-28 09:53:54',45,34,100000,155500,'Корабль-45','Город',22222,'23 июля 2024','симсмисми',''),(54,'PW45','2024-03-28 10:06:14','2024-03-28 10:06:14',46,39,200000,50000000,'Корабль-45','Лос-Анджелес',2000,'23 июля 2024','орролрллрдоолдп',''),(55,'PW45','2024-04-19 08:15:28','2024-04-19 08:15:28',48,48,45000,250000,'Корабль-45','Лос-Анджелес',2000,'23 сентября 2024','информация',NULL),(56,'PW45','2024-04-19 08:31:44','2024-04-19 08:31:44',49,54,25000,255500,'Корабль-45','Лос-Анджелес',2000,'23 сентября 2024','описание',NULL),(57,'PW45','2024-04-19 08:32:37','2024-04-19 08:32:37',49,53,100000,255500,'Теплоход1','Лос-Анджелес',1000,'10 августа 2024','рорпоролролрол',NULL),(58,NULL,NULL,NULL,50,75,0,0,NULL,NULL,0,NULL,NULL,NULL),(60,NULL,NULL,NULL,50,78,0,0,NULL,NULL,0,NULL,NULL,NULL),(61,NULL,NULL,NULL,50,79,0,0,NULL,NULL,0,NULL,NULL,NULL),(62,NULL,NULL,NULL,50,80,0,0,NULL,NULL,0,NULL,NULL,NULL),(63,NULL,NULL,NULL,50,77,0,0,NULL,NULL,0,NULL,NULL,NULL),(64,NULL,NULL,NULL,50,74,0,0,NULL,NULL,0,NULL,NULL,NULL),(65,'Мощь45',NULL,'2024-04-25 06:09:22',51,76,30000,100000,'Теплоход1','Мурманск',2000,'10 августа 2024','nghnvbnvnb',NULL),(66,NULL,NULL,NULL,51,75,0,0,NULL,NULL,0,NULL,NULL,NULL),(69,'PW45',NULL,'2024-04-25 06:58:26',53,76,45000,100000,'Корабль-45','Мурманск',2000,'23 сентября 2024','РПРРАРПРПРОПРО',NULL),(70,'PW45','2024-04-25 06:57:20','2024-04-25 06:57:20',53,75,100000,155500,'Корабль-45','Лос-Анджелес',2500,'23 июля 2024','ПРПАРАПРОРЛРОЛ',NULL),(71,'pwd123',NULL,'2024-04-25 07:11:44',54,75,45000,70000,'Корабль-45','Кемерово',2000,'23 сентября 2024','GHGFHFGHFGHFGH',NULL),(72,NULL,NULL,NULL,54,73,0,0,NULL,NULL,0,NULL,NULL,NULL);
/*!40000 ALTER TABLE `ad_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_responses`
--

DROP TABLE IF EXISTS `ad_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ad_responses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `message_id` bigint(20) NOT NULL,
  `ad_employer_id` bigint(20) NOT NULL,
  `job_title_id` bigint(20) NOT NULL,
  `flag` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_responses`
--

LOCK TABLES `ad_responses` WRITE;
/*!40000 ALTER TABLE `ad_responses` DISABLE KEYS */;
INSERT INTO `ad_responses` VALUES (1,2,1,1,1,'2023-09-06 16:40:59','2023-09-06 16:41:01'),(2,1,0,0,1,'2024-03-22 14:38:58','2024-03-22 14:38:58');
/*!40000 ALTER TABLE `ad_responses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `answers`
--

DROP TABLE IF EXISTS `answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `answers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employer_id` bigint(20) NOT NULL,
  `plus` int(11) NOT NULL DEFAULT '0',
  `minus` int(11) NOT NULL DEFAULT '0',
  `rate` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_moderate` tinyint(1) NOT NULL DEFAULT '0',
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `answers`
--

LOCK TABLES `answers` WRITE;
/*!40000 ALTER TABLE `answers` DISABLE KEYS */;
INSERT INTO `answers` VALUES (1,3,0,0,NULL,'Это нечто!','Самый замечательный работодатель',1,2,'2023-09-07 16:12:40','2023-09-07 09:59:35'),(2,3,0,0,NULL,'Не согласен ','Много проблем у данного работодателя, задержки с зп. Читал в интернете много про эту компанию. Скажу, что люди говорят не просто так, а потому что какие-то долговые обязательства огромные у данной компании. Не платит зарплату работникам.',0,1,'2023-09-07 16:13:32','2023-09-07 09:59:36');
/*!40000 ALTER TABLE `answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `base_users`
--

DROP TABLE IF EXISTS `base_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `base_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `base_users`
--

LOCK TABLES `base_users` WRITE;
/*!40000 ALTER TABLE `base_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `base_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Река','2023-05-26 07:48:31','2024-04-22 12:58:01',1),(2,'Море','2023-05-26 07:48:48','2024-04-22 12:58:02',1),(3,'Река-море','2023-05-26 07:49:08','2024-03-22 14:13:56',1),(4,'Не указано','2023-05-26 07:49:28','2024-03-22 14:13:57',1),(6,'123','2023-09-07 10:21:59','2023-09-07 10:23:03',1),(7,'Озеро','2023-11-01 07:20:51','2024-04-22 12:58:03',1),(8,'Прибрежный флот','2023-11-03 04:19:26','2024-03-22 14:14:01',1),(9,'Речной флот','2023-11-03 04:19:42','2024-03-22 14:14:03',1),(10,'Рыболовный флот','2023-11-03 04:20:16','2024-03-22 14:14:05',1),(11,'Пассажирский флот','2023-11-03 04:20:37','2024-03-22 14:14:06',1),(12,'Морской флот','2023-11-03 04:20:53','2024-03-22 14:14:07',1),(13,'Капитан','2024-03-04 09:38:07','2024-03-22 14:14:09',1),(14,'Старший помощник капитана','2024-03-04 09:38:21','2024-03-22 14:14:11',1),(15,'Вахтенный помощник капитана','2024-03-04 09:38:34','2024-03-22 14:14:13',1),(16,'Капитан от 22 марта','2024-03-22 14:16:53','2024-03-28 11:23:35',1),(17,'что то от 22 марта','2024-03-22 14:36:37','2024-03-28 11:23:33',1),(18,'что то еще от 22 марта','2024-03-22 14:36:53','2024-03-28 11:23:25',1),(19,'Должность от 26 марта','2024-03-26 12:38:56','2024-03-28 11:23:23',1),(20,'Капитан от 27 марта','2024-03-27 13:39:50','2024-03-28 11:23:21',1),(21,'Палуба - 28 марта','2024-03-28 11:23:45','2024-04-22 12:58:04',1),(22,'тест 18.04','2024-04-18 14:22:02','2024-04-22 12:58:05',1),(23,'Папка (категории вакансий) от 19.04','2024-04-19 01:26:10','2024-04-22 12:57:57',1),(24,'Палуба от 22 апреля','2024-04-22 12:58:20','2024-04-22 13:30:21',1),(25,'МО от 22 апреля','2024-04-22 12:58:31','2024-04-22 13:30:22',1),(26,'Прочее от 22 апреля','2024-04-22 12:58:41','2024-04-22 13:30:27',1),(27,'Машинное отделение','2024-04-22 13:43:21','2024-04-23 11:27:19',1),(28,'Палуба','2024-04-22 13:43:27','2024-04-23 11:27:22',1),(29,'Навигация','2024-04-22 13:43:35','2024-04-23 11:27:24',1),(30,'Палуба - заголовк','2024-04-23 11:29:35','2024-04-23 11:36:07',1),(31,'палуба','2024-04-23 11:36:40','2024-04-25 13:31:53',1),(32,'машинное отделение','2024-04-24 10:10:05','2024-04-25 13:31:55',1),(33,'Тест от 25.04','2024-04-25 06:25:58','2024-04-25 13:31:56',1),(34,'для работодателя','2024-04-25 06:33:29','2024-04-25 13:31:58',1),(35,'Палуба','2024-04-25 13:32:04','2024-04-25 13:32:04',0);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_emps`
--

DROP TABLE IF EXISTS `category_emps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category_emps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_emps`
--

LOCK TABLES `category_emps` WRITE;
/*!40000 ALTER TABLE `category_emps` DISABLE KEYS */;
INSERT INTO `category_emps` VALUES (1,'Не определен',0,'2023-10-02 11:03:38','2023-10-02 11:03:38'),(2,'Оплатили',0,'2023-10-02 11:04:03','2023-10-02 11:04:03'),(3,'Согласование',0,'2023-10-02 11:04:16','2023-10-02 11:04:16'),(4,'Не оплачен',0,'2023-10-02 11:04:32','2023-10-02 11:04:32'),(5,'Тест2',1,'2023-10-02 11:04:41','2023-10-02 11:04:51'),(6,'Судоходная компания «Голубая Волна»',1,'2023-11-03 04:23:59','2023-11-03 08:07:35'),(7,'11111',1,'2023-11-08 03:17:21','2023-11-08 03:17:25');
/*!40000 ALTER TABLE `category_emps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fio_director` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vkontact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `time_mess` int(11) NOT NULL DEFAULT '5',
  `time_resume` int(11) NOT NULL DEFAULT '30',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES (1,'ООО РЕКАМОРЕ','info@rekamore.su','Директор компании1','info@rekamore.su','911','https://rekamore.su/','https://t.me/rekamore_su','https://vk.com/rekamore_su','config/j2mPX9l8fTqpffbQa3D2pLLVqaJb89tFqCjl0xcv.png','config/26jbfW0FgMm2OqiMxiuhB15UfMnZJ3n6PI8oXACo.png','https://drive.google.com/file/d/1mL2Z-_aS1k-zTBC45xxOSq0iJSlhYjzu/view?usp=sharing','Сайт для Соискателей и Работодателей.','2023-05-23 09:44:11','2023-11-08 03:52:49',180,365);
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_email` tinyint(1) NOT NULL DEFAULT '0',
  `employer_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content_roles`
--

DROP TABLE IF EXISTS `content_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `url_page` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '1',
  `is_manager` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `content_roles`
--

LOCK TABLES `content_roles` WRITE;
/*!40000 ALTER TABLE `content_roles` DISABLE KEYS */;
INSERT INTO `content_roles` VALUES (1,'admin/cabinet',1,0,'2023-11-20 08:04:44','2023-11-21 03:35:38','Главная страница'),(2,'admin/users',0,1,'2023-11-20 08:05:35','2023-11-21 23:58:17','Пользователи'),(3,'admin/admin-users',1,0,'2023-11-20 08:06:08','2023-11-21 23:58:23','Администраторы'),(4,'admin/employers',1,0,'2023-11-20 08:06:47','2023-11-20 08:06:48','Работодатели'),(5,'admin/workers',1,1,'2023-11-20 08:07:17','2023-11-20 08:07:18','Соискатели'),(6,'admin/ad-employers',1,0,'2023-11-20 08:08:00','2023-11-20 08:08:01','Вакансии'),(7,'admin/messages',1,0,'2023-11-20 08:08:34','2023-11-20 08:08:34','Сообщения все'),(8,'admin/admin-messages',1,1,'2023-11-20 08:09:14','2023-11-20 08:09:16','Заявки на рассылку'),(9,'admin/groups',1,1,'2023-11-20 08:09:49','2023-11-20 08:09:50','Группы пользователей'),(10,'admin/media',1,1,'2023-11-20 08:10:21','2023-11-20 08:10:22','Медиа'),(11,'admin/roles',0,0,'2023-11-20 08:11:08','2023-11-20 08:11:08','Роли пользователей'),(12,'admin/basedata',1,1,'2023-11-20 08:11:38','2023-11-20 08:11:39','Базы данных'),(13,'admin/education',1,0,'2023-11-20 08:12:06','2023-11-20 08:12:06','Учебные заведения'),(14,'admin/statics',1,0,'2023-11-20 08:12:58','2023-11-20 08:12:58','Статистика'),(15,'admin/answers',1,0,'2023-11-20 08:13:43','2023-11-20 08:13:44','Модерация'),(16,'admin/reclames',1,0,'2023-11-20 08:14:14','2023-11-20 08:14:15','Реклама'),(17,'admin/job-titles',1,0,'2023-11-20 08:14:45','2023-11-20 08:14:46','Должности'),(18,'admin/categories',1,0,'2023-11-20 08:15:22','2023-11-20 08:15:23','Категории'),(19,'admin/category-emp',1,0,'2023-11-20 08:15:53','2023-11-20 08:15:53','Категории работодателей'),(20,'admin/infobloks',1,0,'2023-11-20 08:16:29','2023-11-20 08:16:30','Дипломы'),(21,'admin/editor-site',1,0,'2023-11-20 08:19:07','2023-11-20 08:19:07','Редактор сайта'),(22,'admin/edit-blocks',1,0,'2023-11-20 08:19:46','2023-11-20 08:19:46','Редактор шапки-футера сайта'),(23,'admin/editor-seo',1,0,'2023-11-20 08:20:32','2023-11-20 08:20:32','Страницы SEO'),(24,'admin/editor-pages',1,0,'2023-11-20 08:21:19','2023-11-20 08:21:20','Страницы сайта'),(25,'admin/job-titles-main',1,0,'2023-11-20 08:22:19','2023-11-20 08:22:19','Должности на главной'),(26,'admin/employers-main',1,0,'2023-11-20 08:22:51','2023-11-20 08:22:52','Работодатели на главной'),(27,'admin/admin_roles',1,0,'2023-11-20 08:48:20','2023-11-20 08:48:21','Роли администраторов ');
/*!40000 ALTER TABLE `content_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dop_info`
--

DROP TABLE IF EXISTS `dop_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dop_info` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `infoblok_id` bigint(20) unsigned DEFAULT NULL,
  `worker_id` bigint(20) unsigned DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `key_infoblok_id` (`infoblok_id`),
  KEY `key_worker_id` (`worker_id`),
  CONSTRAINT `key_infoblok_id` FOREIGN KEY (`infoblok_id`) REFERENCES `infobloks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `key_worker_id` FOREIGN KEY (`worker_id`) REFERENCES `Workers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dop_info`
--

LOCK TABLES `dop_info` WRITE;
/*!40000 ALTER TABLE `dop_info` DISABLE KEYS */;
INSERT INTO `dop_info` VALUES (1,'получен в 2025 году','2024-03-25 06:35:48','2024-03-25 06:35:48',5,7,0),(2,NULL,'2024-03-25 07:00:42','2024-03-25 07:00:42',6,7,0),(4,'нева','2024-04-01 04:28:12','2024-04-01 04:28:12',8,7,0),(5,NULL,'2024-04-01 05:34:47','2024-04-01 05:34:47',10,7,0),(6,NULL,'2024-04-12 09:21:26','2024-04-12 09:21:26',1,22,0),(7,NULL,'2024-04-19 00:33:27','2024-04-19 00:33:27',3,7,0),(8,NULL,'2024-04-19 00:33:27','2024-04-19 00:33:27',1,7,0),(9,NULL,'2024-04-19 00:33:28','2024-04-19 00:33:28',4,7,0),(10,NULL,'2024-04-19 03:49:59','2024-04-19 03:49:59',1,23,0),(11,NULL,'2024-04-19 03:50:04','2024-04-19 03:50:04',3,23,0),(12,NULL,'2024-04-19 03:50:10','2024-04-19 03:50:10',9,23,0),(13,NULL,'2024-04-19 03:50:18','2024-04-19 03:50:18',10,23,0),(14,NULL,'2024-04-19 07:51:36','2024-04-19 07:51:36',1,1,1),(15,NULL,'2024-04-19 07:51:48','2024-04-19 07:51:48',11,1,1),(16,NULL,'2024-04-19 12:52:54','2024-04-19 12:52:54',1,21,1),(22,NULL,'2024-04-19 12:53:40','2024-04-19 12:53:40',3,21,2),(24,NULL,'2024-04-19 12:53:43','2024-04-19 12:53:43',5,21,0),(25,NULL,'2024-04-19 12:53:46','2024-04-19 12:53:46',7,21,1),(27,NULL,'2024-04-19 12:53:48','2024-04-19 12:53:48',9,21,2),(29,NULL,'2024-04-19 12:53:52','2024-04-19 12:53:52',11,21,0),(30,NULL,'2024-04-19 12:53:54','2024-04-19 12:53:54',13,21,1),(32,NULL,'2024-04-19 12:54:10','2024-04-19 12:54:10',15,21,2),(33,NULL,'2024-04-19 12:54:29','2024-04-19 12:54:29',6,21,2),(34,NULL,'2024-04-19 12:54:35','2024-04-19 12:54:35',12,21,2),(35,NULL,'2024-04-19 12:54:57','2024-04-19 12:54:57',4,21,1),(36,NULL,'2024-04-19 12:55:02','2024-04-19 12:55:02',10,21,1),(43,NULL,'2024-04-22 12:37:45','2024-04-22 12:37:45',15,26,1);
/*!40000 ALTER TABLE `dop_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `education`
--

DROP TABLE IF EXISTS `education`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `education` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `education`
--

LOCK TABLES `education` WRITE;
/*!40000 ALTER TABLE `education` DISABLE KEYS */;
INSERT INTO `education` VALUES (1,'Не указано',0,'2023-10-03 09:23:50','2023-10-03 09:23:50',NULL,NULL,NULL,NULL,NULL,NULL),(2,'Азово-Донское отделение Института повышения квалификации',0,'2023-10-03 09:24:06','2023-10-17 04:32:53','Адрес','454545','info@mail.ru','<p>Текст</p>',NULL,NULL),(3,'АКАДЕМИЯ ВОДНОГО ТРАНСПОРТА Российский Университет Транспорта',0,'2023-10-03 09:24:14','2023-10-17 04:34:49',NULL,NULL,'info2@mail.ru',NULL,NULL,NULL),(4,'Арктический морской институт имени В.И. Воронина',0,'2023-10-03 09:24:23','2023-10-17 04:35:21',NULL,NULL,'info3@gmail.com',NULL,NULL,NULL),(5,'Красноярский институт водного транспорта -филиал ФГБОУ ВО “СГУВТ”',0,'2023-10-03 09:24:31','2023-10-17 04:35:52','Адрес 5',NULL,'info@rent.ru',NULL,NULL,NULL),(6,'Калининградский морской рыбопромышленный колледж г. Калининград',0,'2023-10-03 09:24:43','2023-10-17 04:36:26',NULL,NULL,'info3@mail.ru',NULL,NULL,NULL),(7,'Тест2',1,'2023-10-03 09:24:55','2023-10-03 09:25:07',NULL,NULL,NULL,NULL,NULL,NULL),(8,'111',1,'2023-10-23 03:07:30','2023-11-09 03:16:48','111','111','test@mail.ru','<p>1111</p>',NULL,NULL),(9,'Пермское речное училище',1,'2023-11-07 06:02:22','2023-11-08 03:14:38','Бульвар Гагарина','8 800 000 01 02','test@mail.ru','<p>Большой вступительный текст</p>','education/hEpvlcgz5jBNo0m1i8EhMyba0bnAUAOSfnJvCiBT.jpg',NULL),(10,'тест',0,'2023-11-08 05:46:30','2023-11-08 05:46:30','ваа','8000 00000','test@mail.ru','<p>sdfffddffdffd</p>',NULL,NULL),(11,'Пермский вуз',0,'2024-03-29 07:38:37','2024-03-29 07:38:37','Советская','8 800 000 01 02','test@mail.ru','<p>Замечательный ВУЗ</p>',NULL,NULL);
/*!40000 ALTER TABLE `education` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employers`
--

DROP TABLE IF EXISTS `employers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `name_company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rate` double(8,2) NOT NULL DEFAULT '0.00',
  `text` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coord` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `status_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `oficial_status` tinyint(1) NOT NULL DEFAULT '0',
  `social_is` tinyint(1) NOT NULL DEFAULT '0',
  `sending_is` tinyint(1) NOT NULL DEFAULT '0',
  `comment_admin` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не определен',
  `code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employers`
--

LOCK TABLES `employers` WRITE;
/*!40000 ALTER TABLE `employers` DISABLE KEYS */;
INSERT INTO `employers` VALUES (1,1,'REKAMORE.SU','+7 (913) 134-09-42','integralal@mail.ru','employer/1/iXVDLJuYzO0lzD6nBP2cJee1qiLX26SvYpCN5pqg.jpg',0.00,NULL,'Лос-Анджелес',1,'2023-05-24 17:12:24','2024-04-19 09:21:40',NULL,NULL,NULL,NULL,0,0,1,1,1,'Администрация сайта','Оплатили','20WA47YRy',NULL,NULL),(6,13,'ООО “СК Морвенна”','+7 (913) 900-00-00','tpozhidaeva@mwshipco.com','employer/6/mM5FpbDig5FFdWrfy9nO9nCIG7ONCqk1C1tekBHR.jpg',0.00,'✅ Судоходная компания «Морвенна» — международный оператор барже-буксирного флота и флота поддержки морских операций.\r\n<br>\r\n✅ Компания специализируется на различных видах негабаритных перевозок, обеспечивает транспортировку негабаритных объектов, КТГ водными путями и предоставляет весь комплекс услуг, связанных с выполнением данных работ.\r\n<br>\r\nПарк флота компании насчитывает более 50 единиц и состоит из барж, буксиров, многоцелевых судов.\r\n<br>\r\nОсновные районы работы:\r\n\r\nАзовское море,\r\n\r\nКаспийское море,\r\n\r\nБалтийское море,\r\n\r\nЧёрное море,\r\n\r\n✅ Белое море,\r\n\r\nКарское море,\r\n\r\nБаренцево море,\r\n\r\nПечорское море,\r\n\r\nвнутренние водные пути РФ.','Сочи',1,'2023-10-03 13:04:00','2024-03-12 10:34:42','Россия, 414000, г. Астрахань ул. Тургенева, дом 10, БЦ «Кристалл», 3 эт., оф. 301',NULL,'https://mwship.ru',NULL,0,0,1,1,1,'длинный коментарий','Не определен','1m9eAl9sQE',NULL,NULL),(7,16,'\"Мурманск\" ОАО','+789074567','mtunik@nologostudio.ru','employer/16/0SFN7AxPBiXJ4RuLI3r7pjKUbtQArgbiGSYNli7U.png',0.00,'тест test','Мурманск',1,'2023-10-03 13:03:14','2023-11-09 04:07:23','Россия, г. Москва',NULL,'https://link.ru',NULL,0,0,0,0,1,'admin komment','Оплатили','45eR98UcoE',NULL,NULL),(8,5,'Работодатель-компания123','+7 (444) 444-44-44','int2@mail.ru','employer/21/3ZjHZBYYnI7SnqPs9cVqRnL2W9FLEwrpogKdVeRe.png',0.00,'<p>text</p>','Kemerovo',1,'2023-10-24 21:00:00','2024-03-29 09:00:46','Адрес',NULL,'https://site.ru',NULL,0,0,0,0,0,'Коммент1','Не определен','24dSYU5cVo',NULL,NULL),(10,21,'Работодатель-компания2','+7 911 672 38 57','int@mail.ru','employer/21/uDOQRYZDyTA2ul2O8NztdVAa1ghYdJTCKYiz2h6H.png',0.00,'text','Kemerovo',1,'2023-10-24 21:00:00','2023-11-09 04:09:37','Море Лаптевых',NULL,'https://rekamore.su/',NULL,0,0,0,0,0,'Комментарий админа \"Тестировщик\"','Согласование','gm4SAl1cZy',NULL,NULL),(12,35,'Сервис рекаморе','+7 (906) 889-93-97','karin.saddy@gmail.com','employer/12/HOTOpJGEKJpRekdxv5vBOUgLzrjlOAhpRbNBdKgZ.jpg',0.00,'...',NULL,1,'2024-03-05 13:22:10','2024-03-05 13:24:00','Пермь',NULL,'https://mwship.ru',NULL,0,0,0,0,0,NULL,'Не определен','gEZhzX7in4',NULL,NULL),(13,36,'ООО Ларионов Андрей Николаевич - корпорация','7 (445) 555-55-55','AI45@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-11 08:57:40','2024-03-11 08:57:40',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','xn0XfZGqqD',NULL,NULL),(14,38,'ООО Ларионов Андрей Николаевич - корпорация','7 (445) 555-55-55','AI@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-11 09:00:55','2024-03-11 09:00:55',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','zMRyL3hyBy',NULL,NULL),(15,39,'Волна Голубая','+7 (906) 889-93-97','test@mail.ru','employer/15/0h58g5gtk14wmVo11tCINuz6UIuhFYd7WfmVCdwJ.png',0.00,'...',NULL,1,'2024-03-13 03:29:30','2024-04-01 03:56:46','346780, Ростовская область, город Азов, улица Васильева дом 1, корпус В, офис 1',NULL,'https://www.bluewaveshipping.com',NULL,0,0,1,1,0,NULL,'Не определен','OUx7zIlU0e',NULL,NULL),(16,41,'ООО Ларионов Андрей Николаевич - мега корпорация','+7 (444) 555-55-55','It-first@mail.ru',NULL,0.00,'<p>123 fghfgfhfgh</p><p>&nbsp;</p><h2>Тест, тест, тест, тест, тест, тест, тест,</h2><p>&nbsp;</p><p>Документ, документ, документ, документ.&nbsp;</p>',NULL,1,'2024-03-14 00:01:59','2024-03-14 01:55:53','ролрлолд',NULL,'https://site45.ru',NULL,0,0,0,0,0,NULL,'Не определен','m5QizCFSk8',NULL,NULL),(17,46,'ООО Кубань река','7 (999) 999-99-99','kov@yandex.ru',NULL,0.00,NULL,NULL,1,'2024-03-23 06:34:12','2024-03-23 06:34:12',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','hLzEkptg4N',NULL,NULL),(18,51,'Северное морское пароходство','7 (921) 470-00-71','osigarie@ansc.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 06:19:55','2024-03-25 08:46:18',NULL,NULL,NULL,NULL,0,0,1,0,0,NULL,'Не определен','7AzHv88J7l',NULL,NULL),(19,52,'ООО НЛС','7 (996) 952-78-05','v.a.stepanov@nologostudio.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 06:41:29','2024-03-25 06:41:29',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','ZdIMPlSLsY',NULL,NULL),(20,53,'ООО \"Судоходная компания АЗИА\"','7 (423) 241-34-66','dalmarin@aziaship.com',NULL,0.00,NULL,NULL,1,'2024-03-25 09:10:36','2024-03-25 09:10:36',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','4jNUqaMkQo',NULL,NULL),(21,54,'ООО «Невельский морской торговый порт»','7 (999) 725-74-45','Irina.gornyak1@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 09:12:28','2024-03-25 09:12:28',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','wCwz4ROyxr',NULL,NULL),(22,55,'ООО \"Роктри ВГК Стивидор\"','7 (984) 180-02-72','ikim@rocktree-emco.com',NULL,0.00,NULL,NULL,1,'2024-03-25 09:14:19','2024-03-25 09:14:19',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','Prv8xGSHV3',NULL,NULL),(23,56,'ООО \"ДОНМАСТЕР\"','7 (863) 268-99-95','crew@donmastershipping.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 09:37:34','2024-03-25 09:37:34',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','JKKpxx06YK',NULL,NULL),(24,57,'ТК \"Северный проект\"','7 (981) 552-63-24','rabota@ashipping.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 09:39:05','2024-03-25 09:39:05',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','JSdnXm7eQd',NULL,NULL),(25,58,'Судоходное агентство «Транс-Флот»','7 (920) 670-37-71','transflot37@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 09:44:17','2024-03-25 09:44:17',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','6qE6gxdOFx',NULL,NULL),(26,59,'Белозёрское пароходство','7 (995) 506-07-57','m.slavinskaya@karelkamen.ru',NULL,0.00,NULL,NULL,1,'2024-03-25 09:46:50','2024-03-25 09:46:50',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','yvsvkuR1gy',NULL,NULL),(27,60,'ФлотСтройСервис','7 (905) 011-38-50','flot-servis@list.ru',NULL,0.00,NULL,NULL,1,'2024-03-26 03:32:17','2024-03-26 03:32:17',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','J7IINm4mlQ',NULL,NULL),(28,61,'Цезарь Трэвел','7 (916) 797-01-76','5086060@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-26 03:40:52','2024-03-26 03:40:52',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','hwFX5GRVsq',NULL,NULL),(29,62,'ООО \"Азовторгфлот\"','7 (918) 595-08-08','info@aztf.ru',NULL,0.00,NULL,NULL,1,'2024-03-26 03:49:57','2024-03-26 03:49:57',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','Hfws9xnUpW',NULL,NULL),(30,63,'ООО \"Речмортранс\"','7 (863) 309-32-50','okrmt@yandex.ru',NULL,0.00,NULL,NULL,1,'2024-03-26 03:52:15','2024-03-26 03:52:15',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','dFp0HGdorC',NULL,NULL),(31,64,'ООО \"Доннефтетранс\"','7 (988) 563-10-10','donneftetrans@gmail.com',NULL,0.00,NULL,NULL,1,'2024-03-26 03:58:26','2024-03-26 03:58:26',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','etbkbiabWf',NULL,NULL),(32,65,'АО «Донинтурфлот»','7 (918) 567-90-22','hr@doninturflot.com',NULL,0.00,NULL,NULL,1,'2024-03-26 04:01:11','2024-03-26 04:01:11',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','AAL3NhlvSk',NULL,NULL),(33,66,'ООО Суда на море','7 (999) 999-99-99','kova@yandex.ru',NULL,0.00,NULL,NULL,1,'2024-03-26 10:47:27','2024-03-26 10:47:27',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','AoeivR4iU6',NULL,NULL),(34,3,'Корпорация Высоты','+7 (913) 134-09-42','integralal@mail.ru','employer/1/iXVDLJuYzO0lzD6nBP2cJee1qiLX26SvYpCN5pqg.jpg',0.00,'<p>hjghjghj</p><p>ghgjghj</p>','Лос-Анджелес',1,'2023-05-24 17:12:24','2024-03-26 11:13:26','США, Лос-Анджелес, ул.Аллея Славы 44',NULL,'https://www.actors.com',NULL,0,0,1,1,1,'Администрация сайта','Оплатили','20WA47YRy',NULL,NULL),(35,68,'ПАО \"Московское Речное Пароходство\"','7 (916) 851-34-80','Vholodnova@mosrp.ru',NULL,0.00,NULL,NULL,1,'2024-03-28 05:56:42','2024-03-28 05:56:42',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','t9iNkCjt5B',NULL,NULL),(36,69,'ООО \"Феникс Менеджмент\"','7 (812) 332-13-45','crew@phoenixmanagement.ru',NULL,0.00,NULL,NULL,1,'2024-03-28 05:58:43','2024-03-28 05:58:43',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','CZO8gD3Wv9',NULL,NULL),(37,70,'Северный Альянс','7 (911) 740-02-32','sinyaeva-nok@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-28 06:00:48','2024-03-28 06:00:48',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','It9All7aS9',NULL,NULL),(38,71,'ООО “ССК “Море и Река”','7 (921) 939-49-86','info@sea-and-river.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:05:06','2024-03-29 07:05:06',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','O4K198MiwW',NULL,NULL),(39,72,'АО \"Илья Муромец\"','7 (930) 665-22-10','crew@i-muromets.ru',NULL,0.00,NULL,NULL,1,'2024-03-29 07:07:57','2024-03-29 07:07:57',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','MCMAz6URn7',NULL,NULL),(40,73,'ООО \"П.Транско\"','7 (921) 064-91-81','kindeeva.sg@ptransco.ru',NULL,0.00,NULL,NULL,1,'2024-03-29 07:09:42','2024-03-29 07:09:42',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','TMkTwxBLxd',NULL,NULL),(41,74,'АО \"Хатангский Морской Торговый Порт\"','7 (905) 975-51-71','office@hmtp.ru',NULL,0.00,NULL,NULL,1,'2024-03-29 07:11:28','2024-03-29 07:11:28',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','tu7bMNpAus',NULL,NULL),(42,75,'АО \"АКРОС\"','7 (984) 160-18-63','akros-kadr@norebo.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:12:56','2024-03-29 07:12:56',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','na6B9CZX7j',NULL,NULL),(43,76,'Компания \"ВодоходЪ\"','7 (916) 433-94-51','apiskareva@vodohod.ru',NULL,0.00,NULL,NULL,1,'2024-03-29 07:16:30','2024-03-29 07:16:30',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','NhgHvBjj4A',NULL,NULL),(44,77,'Polluks Star','7 (911) 402-34-20','info@polluks-star.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:20:07','2024-03-29 07:20:07',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','K1wT0nq87p',NULL,NULL),(45,78,'NWS 2 Balt Shipping Co Ltd','7 (911) 208-03-63','figurina@aspol-line.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:31:26','2024-03-29 07:31:26',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','eB67tK4Agw',NULL,NULL),(46,79,'Трэвелер Шиппинг','7 (863) 261-81-32','bordunova_y@aston-fleet.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:41:47','2024-03-29 07:41:47',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','fEB9aCCnjq',NULL,NULL),(47,80,'Pegasus Shipmanagement SIA','7 (812) 309-81-65','crew@pegasusship.eu',NULL,0.00,NULL,NULL,1,'2024-03-29 07:44:03','2024-03-29 07:44:03',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','fiRxlaNMQJ',NULL,NULL),(48,81,'Средне-Волжская судоходная компания','7 (926) 316-15-90','kuznetsova@midvolga.com',NULL,0.00,NULL,NULL,1,'2024-03-29 07:45:51','2024-03-29 07:45:51',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','gqjbQYHibq',NULL,NULL),(49,83,'ЗАО Какая-то компания...','7 (445) 555-55-55','ip-spec123@mail.ru',NULL,0.00,NULL,NULL,1,'2024-03-31 08:27:04','2024-03-31 08:27:04',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','UaHz53TtZL',NULL,NULL),(50,84,'тестовая 2323','7 (906) 889-93-97','c_crew@flothr.ru',NULL,0.00,NULL,NULL,1,'2024-04-01 04:04:10','2024-04-01 04:04:10',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','O7cbHn1yfq',NULL,NULL),(51,87,'ООО Корпорация Высоты - Ларионов Андрей Николаевич','7 (445) 555-55-55','i23@mail.com',NULL,0.00,NULL,NULL,1,'2024-04-11 11:42:30','2024-04-11 11:42:30',NULL,NULL,NULL,NULL,0,0,0,0,0,NULL,'Не определен','JC3ZCAQxax',NULL,NULL),(52,91,'ООО Новые Горизонты','+7 (495) 111-22-33','sv@nologostudio.ru',NULL,0.00,'О компании. Проснувшись однажды утром после беспокойного сна, Грегор Замза обнаружил, что он у себя в постели превратился в страшное насекомое. Лежа на панцирнотвердой спине, он видел, стоило ему приподнять голову, свой коричневый, выпуклый, разделенный дугообразными чешуйками живот, на верхушке которого еле держалось готовое вот-вот окончательно сползти одеяло. Его многочисленные, убого тонкие по сравнению с остальным телом ножки беспомощно копошились у него перед глазами. «Что со мной случилось?» – подумал он. Это не было сном.',NULL,1,'2024-04-21 13:23:25','2024-04-27 11:13:44','Москва, ул Тестовая, д 123',NULL,'https://nologostudio.ru/',NULL,0,0,0,0,0,NULL,'Не определен','TgX1lkYbMp',NULL,NULL),(53,95,'Море и река сервис','+7 (906) 889-93-97','crew_kma@mail.ru','employer/53/fKT5HStAruoAF7e4dGFE278IZFRyVMxH2g5hgqLk.jpg',0.00,'....',NULL,1,'2024-04-22 12:45:51','2024-04-22 12:47:48','Пермь',NULL,'https://vk.com/im?peers=26111530',NULL,0,0,0,0,0,NULL,'Не определен','4m6UWqvhXj','crew_kma@mail.ru','+7 (906) 889-93-97');
/*!40000 ALTER TABLE `employers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employers_mains`
--

DROP TABLE IF EXISTS `employers_mains`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employers_mains` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint(20) NOT NULL,
  `sort` int(11) NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employers_mains`
--

LOCK TABLES `employers_mains` WRITE;
/*!40000 ALTER TABLE `employers_mains` DISABLE KEYS */;
INSERT INTO `employers_mains` VALUES (1,'Пункт 1',8,120,'2023-09-11 05:14:41','2023-10-26 06:06:27'),(2,'Пункт 2',15,190,'2023-09-11 05:14:41','2024-04-01 04:00:23'),(3,'Пункт 3',1,110,'2023-09-11 05:14:41','2023-10-26 06:06:24'),(4,'Пункт 4',10,130,'2023-09-11 05:14:41','2023-10-26 06:06:32'),(5,'Пункт 5',6,140,'2023-09-11 05:14:41','2023-10-26 06:06:36'),(6,'Пункт 6',7,150,'2023-09-11 05:14:41','2023-10-26 06:06:44'),(7,'Пункт 7',8,160,'2023-09-11 05:14:41','2023-11-07 04:26:26'),(8,'Пункт 8',10,170,'2023-09-11 05:14:41','2023-11-07 04:26:32');
/*!40000 ALTER TABLE `employers_mains` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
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
-- Table structure for table `flots`
--

DROP TABLE IF EXISTS `flots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `flots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `power` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `DWT` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `POWER_GD` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `IMO` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DW` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flots`
--

LOCK TABLES `flots` WRITE;
/*!40000 ALTER TABLE `flots` DISABLE KEYS */;
INSERT INTO `flots` VALUES (6,'Руби','Омский','flot/N9mA9zG7yKTxzAYqopKFu9MCRjMAJoNHtbPwgLGI.jpg',15,'2024-03-13 03:39:58','2024-03-13 03:39:58','...','...',NULL,NULL,NULL,NULL),(7,'Оникс','Омский','flot/ODhVc7XA7dePmb9B2ofUmmnMCM60ovf17LQums5H.jpg',15,'2024-03-13 03:40:30','2024-03-13 03:40:30','...','...',NULL,NULL,NULL,NULL),(8,'Теплоход1','Описание','flot/ye52WRj39xwZkzUpXnV87DB1ThiUXygHoMj4k65R.jpg',1,'2024-03-13 11:31:00','2024-03-13 11:31:00','Лос-Анджелес','Мощь45',NULL,NULL,NULL,NULL),(9,'Корабль-45','прапрапрапр',NULL,1,'2024-03-13 11:31:45','2024-03-13 11:31:45','Москва','Мощь45',NULL,NULL,NULL,NULL),(10,'Аврора','Корыто',NULL,17,'2024-03-26 09:37:59','2024-03-26 09:37:59','Краснодар','47899тррш',NULL,NULL,NULL,NULL),(11,'Фобууууус','Описание теплохода','flot/3tnDXK8KHDofLlqsf11HI6laZgBDzgGo4NRrA5Ls.jpg',15,'2024-04-01 05:38:09','2024-04-01 05:38:09','Район','Мощность',NULL,NULL,NULL,NULL),(12,'Фобус (PHOBUS)','Сухогруз (описание)',NULL,15,'2024-04-01 05:44:04','2024-04-01 05:44:04','Регион','1030 kw',NULL,NULL,NULL,NULL),(13,'Буксир 3000','True info','flot/QxgPOhk6VwWyGJw97WgNhlzr8g5UY14ml7BZSBMW.jpg',12,'2024-04-19 01:13:09','2024-04-19 01:13:09','True Region','Power','5000т','1500','YMO',NULL),(14,'птитить','True info',NULL,1,'2024-04-19 09:41:50','2024-04-19 09:41:50','True Region','Power','dwt','14500 кВт','123456',NULL),(15,'Петр 1','True info','flot/esxWC4xqGGbWHTDwrhVLmzHomQvKl529C2tbF19k.jpg',53,'2024-04-22 13:33:49','2024-04-22 13:33:49','True Region','Power','2534','1200','8454234',NULL);
/*!40000 ALTER TABLE `flots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_users`
--

DROP TABLE IF EXISTS `group_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `group_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name_group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_users`
--

LOCK TABLES `group_users` WRITE;
/*!40000 ALTER TABLE `group_users` DISABLE KEYS */;
INSERT INTO `group_users` VALUES (1,'Администраторы','2023-09-06 11:23:13','2023-10-27 06:16:31',2,0),(2,'Белые воротнички','2023-09-06 11:27:06','2023-09-07 11:00:01',1,0),(3,'Руководящие','2023-09-06 11:27:30','2023-09-07 03:54:45',1,0),(4,'Группа1','2023-09-08 10:53:05','2023-10-27 04:17:00',25,0),(5,'Группа2','2023-09-08 11:01:01','2023-09-08 11:01:01',1,0),(6,'\"Сейнер-2\"','2023-11-01 04:15:00','2023-11-02 04:51:57',25,0),(7,'\"Сейнер-3\"','2023-11-01 04:33:22','2023-11-02 04:52:31',25,0),(8,'Сейнер-1','2023-11-01 04:34:43','2023-11-02 04:52:14',25,0),(9,'\"Сейнер-4\"','2023-11-01 04:38:50','2023-11-02 04:52:41',25,0),(10,'\"Сейнер-5\"','2023-11-03 04:29:24','2023-11-03 04:29:24',25,0),(11,'Тестовая группа 7.11','2023-11-07 04:07:36','2023-11-07 04:07:36',25,0),(12,'Тест от 8.11','2023-11-08 05:04:04','2023-11-08 05:04:04',25,0),(13,'тру','2023-11-11 03:59:46','2023-11-11 03:59:46',2,0),(14,'Тест созд грппы 1611','2023-11-16 03:36:00','2023-11-16 03:36:00',25,0);
/*!40000 ALTER TABLE `group_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_works`
--

DROP TABLE IF EXISTS `group_works`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `group_works` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `group_user_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_works`
--

LOCK TABLES `group_works` WRITE;
/*!40000 ALTER TABLE `group_works` DISABLE KEYS */;
INSERT INTO `group_works` VALUES (1,3,1,NULL,NULL,0),(2,3,2,NULL,NULL,0),(3,3,3,NULL,NULL,0),(4,2,1,NULL,NULL,0),(5,2,2,NULL,NULL,0),(6,2,4,NULL,NULL,0),(8,5,2,'2023-09-08 11:01:01','2023-09-08 11:01:01',0),(9,4,25,NULL,NULL,0),(10,1,24,NULL,NULL,0),(11,6,5,NULL,NULL,0),(12,6,6,NULL,NULL,0),(13,6,24,NULL,NULL,0),(14,7,2,NULL,NULL,0),(15,7,7,NULL,NULL,0),(16,7,25,NULL,NULL,0),(17,8,26,NULL,NULL,0),(18,9,24,NULL,NULL,0),(19,13,1,'2023-11-11 03:59:46','2023-11-11 03:59:46',0),(20,13,2,'2023-11-11 03:59:46','2023-11-11 03:59:46',0),(21,13,3,'2023-11-11 03:59:46','2023-11-11 03:59:46',0);
/*!40000 ALTER TABLE `group_works` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `header_footers`
--

DROP TABLE IF EXISTS `header_footers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `header_footers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code_id` bigint(20) NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header` tinyint(1) NOT NULL DEFAULT '1',
  `sort` int(11) NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `header_footers`
--

LOCK TABLES `header_footers` WRITE;
/*!40000 ALTER TABLE `header_footers` DISABLE KEYS */;
INSERT INTO `header_footers` VALUES (1,'Пункт1','http://link',0,NULL,1,100,'2023-09-14 09:04:41','2023-09-14 09:31:47'),(2,'ШапкаПункт2','http://link2',1,NULL,1,100,'2023-09-14 09:06:28','2023-09-14 09:31:52'),(3,'ФутерПункт1','http://link3',0,NULL,0,130,'2023-09-14 09:29:52','2023-09-14 09:34:16'),(4,'ШапкаПункт3','http://link4',0,NULL,1,100,'2023-09-14 09:30:57','2023-09-14 09:30:57'),(5,'ШапкаПункт4','http://link5',0,NULL,1,100,'2023-09-14 09:31:39','2023-09-14 09:31:39'),(7,'Пункт-о-компании','/company/',0,NULL,0,100,'2023-09-21 09:48:06','2023-09-21 09:48:06'),(8,'Тест 7.11','https://rekamore.nologostudio.ru/admin/cabinet',3,NULL,0,100,'2023-11-07 04:23:19','2023-11-07 04:23:19');
/*!40000 ALTER TABLE `header_footers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `infobloks`
--

DROP TABLE IF EXISTS `infobloks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `infobloks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT '100',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `infobloks`
--

LOCK TABLES `infobloks` WRITE;
/*!40000 ALTER TABLE `infobloks` DISABLE KEYS */;
INSERT INTO `infobloks` VALUES (1,'Заграничный паспорт',1,'2023-09-08 08:46:56','2024-04-19 00:52:36',100),(2,'МК',1,'2023-09-08 08:47:21','2024-04-19 00:52:37',100),(3,'ВВП',1,'2023-09-08 08:47:31','2024-04-19 00:52:27',100),(4,'УЛМ',1,'2023-09-08 08:47:48','2024-04-19 00:53:34',100),(5,'Речной диплом',1,'2023-09-08 08:47:59','2024-04-19 00:53:24',100),(6,'Морской диплом',1,'2023-09-08 08:48:11','2024-04-19 00:52:56',100),(7,'МПСС72',1,'2023-09-08 08:48:25','2024-04-19 00:53:01',100),(8,'ГМССБ',1,'2023-09-08 08:48:42','2024-04-19 00:52:29',100),(9,'Образование танкерное',1,'2023-09-08 08:49:15','2024-04-19 00:53:12',100),(10,'тест2',1,'2023-09-08 08:49:25','2023-09-08 08:50:09',100),(11,'шенген виза',1,'2023-11-08 03:18:59','2024-04-19 00:53:42',100),(12,'диплом на вертолет',1,'2024-04-19 00:32:37','2024-04-19 00:52:33',100),(13,'Начальная танкерная подготовка',0,'2024-04-19 00:53:59','2024-04-19 00:53:59',100),(14,'Расширенная танкерная подготовка',0,'2024-04-19 00:54:40','2024-04-19 00:54:40',100),(15,'Танкерное подтверждение к диплому уровень (УПРАВЛЕНИЕ)',0,'2024-04-19 00:55:09','2024-04-19 00:55:09',100);
/*!40000 ALTER TABLE `infobloks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_titles`
--

DROP TABLE IF EXISTS `job_titles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_titles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `parent_id` int(11) NOT NULL DEFAULT '0',
  `sort` int(11) NOT NULL DEFAULT '100',
  `position_id` int(11) DEFAULT NULL,
  `is_bd` smallint(6) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_titles`
--

LOCK TABLES `job_titles` WRITE;
/*!40000 ALTER TABLE `job_titles` DISABLE KEYS */;
INSERT INTO `job_titles` VALUES (1,'Матрос','2023-09-06 14:19:53','2024-03-22 14:11:55',1,0,100,1,0),(2,'Мичман','2023-09-06 14:20:06','2024-03-22 14:12:08',1,0,100,1,0),(3,'Механик','2023-09-06 15:46:35','2024-03-22 14:12:02',1,0,100,1,0),(4,'Механик 2го разряда','2023-09-08 06:07:38','2024-03-22 14:12:04',1,3,100,2,0),(5,'Механик 3го разряда','2023-09-08 06:09:24','2024-03-22 14:12:06',1,3,100,3,0),(6,'Механик 4го разряда','2023-09-08 06:15:31','2024-03-22 14:12:07',1,3,100,3,0),(7,'Капитан','2023-10-04 09:03:35','2024-03-22 14:11:52',1,0,100,5,0),(8,'Тестировщик админпанели','2023-10-25 11:33:30','2024-03-22 14:12:18',1,7,100,5,0),(9,'Капитан-механик (мощностью главного двигателя более 330 кВт)','2023-10-27 09:10:40','2024-03-22 14:11:53',1,7,100,3,0),(10,'Горничная (стюард)','2023-10-27 09:11:58','2024-03-22 14:11:51',1,2,100,2,0),(11,'Второй помощник капитана','2023-10-27 09:12:56','2024-03-22 14:11:49',1,7,100,6,0),(12,'Второй помощник капитана','2023-10-27 09:13:29','2023-10-27 09:13:35',1,7,100,5,0),(13,'Первый помощник механика','2023-10-27 09:14:12','2024-03-22 14:11:44',1,7,100,1,0),(14,'Третий помощник механика','2023-10-27 09:14:37','2024-03-22 14:12:19',1,7,100,3,0),(15,'Помощник механика по рефрижераторным установкам','2023-10-27 09:15:05','2024-03-22 14:12:14',1,3,100,2,0),(16,'Начальник радиостанции (радиооператор)','2023-10-27 09:15:43','2024-03-22 14:12:12',1,2,100,7,0),(17,'Рулевой','2023-10-27 09:16:23','2024-03-22 14:12:15',1,11,100,8,0),(18,'Моторист','2023-10-27 09:16:59','2024-03-22 14:12:11',1,14,100,3,0),(19,'Повар','2023-11-02 04:55:18','2024-03-22 14:12:13',1,2,100,1,0),(20,'Мичман - главный корабельный старшина','2023-11-02 04:56:55','2024-03-22 14:12:09',1,11,100,7,0),(21,'вот такая должность','2023-11-08 03:17:56','2024-03-22 14:11:47',1,0,100,2,0),(22,'Капитан','2024-03-22 14:15:25','2024-03-22 14:33:08',1,0,100,3,0),(23,'Капитан от 22 марта','2024-03-22 14:15:52','2024-03-22 14:33:06',1,0,100,1,0),(24,'Капитан от 22 марта','2024-03-22 14:33:31','2024-03-27 13:37:05',1,0,100,8,0),(25,'Старший помощник от 22 марта','2024-03-22 14:35:32','2024-03-27 13:37:00',1,0,100,2,0),(26,'Должность от 26 марта','2024-03-26 12:38:20','2024-03-27 13:37:01',1,0,100,NULL,0),(27,'Капитан','2024-03-26 12:53:18','2024-03-27 13:37:03',1,25,110,NULL,0),(28,'Старший помощник','2024-03-26 12:53:36','2024-03-27 13:37:11',1,24,130,NULL,0),(29,'капитан от 25 марта','2024-03-26 12:58:08','2024-03-27 13:37:07',1,24,140,NULL,0),(30,'старший помощник','2024-03-26 12:58:28','2024-03-27 13:37:13',1,0,150,NULL,0),(31,'Капитан (сортировка 100)','2024-03-27 13:37:37','2024-03-27 13:43:20',1,31,100,16,0),(32,'Старший помощник (сортировка 110)','2024-03-27 13:38:00','2024-03-27 13:43:18',1,0,110,16,0),(33,'Вахтенный помощник (сортировка 120)','2024-03-27 13:38:21','2024-03-27 13:43:22',1,0,120,16,0),(34,'Тестовая должность (сортировка 100)','2024-03-27 13:38:35','2024-03-27 13:43:16',1,0,100,16,0),(35,'Капитан от 27 марта','2024-03-27 13:44:50','2024-03-28 03:36:48',1,0,100,20,0),(36,'Старший помощник','2024-03-27 13:45:09','2024-03-28 03:36:43',1,0,110,20,0),(37,'Старший механик','2024-03-27 13:45:23','2024-03-28 03:36:46',1,0,100,21,0),(38,'Должность - светоч','2024-03-28 03:37:07','2024-03-28 04:58:08',1,0,100,20,0),(39,'Должность - Архангел','2024-03-28 03:37:23','2024-03-28 04:58:10',1,0,190,20,0),(40,'Должность - Амур','2024-03-28 03:37:39','2024-03-28 04:58:12',1,0,100,21,0),(41,'Капитан от 28 марта','2024-03-28 04:59:34','2024-03-28 07:01:14',1,0,100,22,0),(42,'Старший помощник от 28 марта','2024-03-28 04:59:51','2024-03-28 07:01:08',1,42,120,22,0),(43,'Вахтенный помощник от 28 марта','2024-03-28 05:00:09','2024-03-28 07:01:16',1,43,110,22,0),(44,'Старший механик','2024-03-28 05:02:35','2024-03-28 07:01:10',1,0,100,23,0),(45,'Менеджер в офис от 28 марта','2024-03-28 06:19:33','2024-03-28 07:01:12',1,45,100,24,0),(46,'капитан','2024-03-28 07:02:11','2024-04-22 12:54:34',1,0,100,11,0),(47,'Должность-1','2024-03-28 09:25:48','2024-04-22 12:54:27',1,0,100,1,0),(48,'Должность2','2024-03-28 09:26:17','2024-04-22 12:54:31',1,0,100,1,0),(49,'троеточик','2024-03-28 11:24:09','2024-04-22 12:54:40',1,0,100,21,0),(50,'Кирилл','2024-03-28 11:25:01','2024-04-22 12:54:35',1,47,100,21,0),(51,'Тестовая должность от 19.04','2024-04-19 01:27:15','2024-04-22 12:54:38',1,0,100,23,1),(52,'Самая главная должность','2024-04-19 08:27:14','2024-04-22 12:54:37',1,0,100,23,2),(53,'должность-еще-одна','2024-04-19 08:27:50','2024-04-22 12:54:29',1,0,150,23,2),(54,'должность-новая-45','2024-04-19 08:30:00','2024-04-22 12:54:30',1,0,160,23,2),(55,'Капитан','2024-04-22 12:54:56','2024-04-22 13:21:31',1,0,110,NULL,0),(56,'Старший помощник капитана','2024-04-22 12:55:42','2024-04-22 13:21:33',1,0,190,NULL,2),(57,'Вахтенный помощник капитана','2024-04-22 12:56:49','2024-04-22 13:21:30',1,0,150,24,0),(58,'Капитан','2024-04-22 12:59:10','2024-04-22 13:21:32',1,0,110,24,2),(59,'Старший помощник капитана','2024-04-22 13:18:40','2024-04-22 13:21:38',1,0,100,24,2),(60,'Вахтенный помощник капитана','2024-04-22 13:19:15','2024-04-22 13:20:39',1,0,100,24,0),(61,'Капитан от 22 апреля','2024-04-22 13:21:57','2024-04-22 13:30:15',1,0,110,24,2),(62,'Старший помощник капитана','2024-04-22 13:22:10','2024-04-22 13:30:09',1,0,100,24,2),(63,'Вахтенный помощник капитана','2024-04-22 13:22:20','2024-04-22 13:30:12',1,0,190,24,2),(64,'Старший механик','2024-04-22 13:28:58','2024-04-22 13:30:11',1,0,100,25,2),(65,'Второй механик','2024-04-22 13:29:24','2024-04-22 13:30:14',1,0,100,25,2),(66,'Капитан','2024-04-22 13:43:54','2024-04-23 11:26:53',1,0,100,28,1),(67,'Старший помощник','2024-04-22 13:44:10','2024-04-23 11:26:56',1,0,100,28,0),(68,'Вахтенный помощник','2024-04-22 13:44:18','2024-04-23 11:26:51',1,0,100,28,1),(69,'Старший механик','2024-04-22 13:44:29','2024-04-23 11:26:54',1,0,100,27,0),(70,'Капитан','2024-04-23 11:30:10','2024-04-23 11:35:56',1,0,180,30,2),(71,'Старший помощник','2024-04-23 11:30:42','2024-04-23 11:35:58',1,0,110,30,2),(72,'вахтенный помощник','2024-04-23 11:31:34','2024-04-23 11:35:54',1,0,170,30,2),(73,'капитан','2024-04-23 11:37:06','2024-04-25 13:32:25',1,0,130,31,0),(74,'старший помощник','2024-04-23 11:37:21','2024-04-25 13:32:31',1,0,110,31,0),(75,'вахтенный помощник','2024-04-23 11:37:36','2024-04-25 13:32:14',1,0,120,31,0),(76,'dolznost','2024-04-24 07:44:12','2024-04-25 13:32:11',1,0,100,31,0),(77,'старший механик','2024-04-24 10:11:05','2024-04-25 13:32:30',1,0,190,32,0),(78,'механик','2024-04-24 10:11:29','2024-04-25 13:32:27',1,0,160,32,0),(79,'младший механик','2024-04-24 10:12:36','2024-04-25 13:32:28',1,0,120,32,0),(80,'помощник механика','2024-04-24 10:12:45','2024-04-25 13:32:29',1,0,100,32,0),(81,'Капитан от 25.04','2024-04-25 06:26:26','2024-04-25 13:32:26',1,0,100,33,1),(82,'для работодателя','2024-04-25 06:33:56','2024-04-25 13:32:16',1,0,100,34,0),(83,'должность для работника 1','2024-04-25 13:19:06','2024-04-25 13:32:22',1,0,100,NULL,1),(84,'должность для работника 2','2024-04-25 13:19:23','2024-04-25 13:32:23',1,0,100,NULL,1),(85,'должность для работника 3','2024-04-25 13:19:34','2024-04-25 13:32:24',1,0,100,NULL,1),(86,'должность для базы данных 1','2024-04-25 13:24:28','2024-04-25 13:32:17',1,0,100,NULL,2),(87,'должность для базы данных 2','2024-04-25 13:24:43','2024-04-25 13:32:19',1,0,100,NULL,2),(88,'должность для базы данных 3','2024-04-25 13:24:50','2024-04-25 13:32:20',1,0,100,NULL,2),(89,'Капитан','2024-04-25 13:32:45','2024-04-25 13:33:28',0,0,130,35,0),(90,'Старший помощник','2024-04-25 13:32:55','2024-04-25 13:33:35',0,0,120,35,0),(91,'Вахтенный помощник','2024-04-25 13:33:07','2024-04-25 13:33:07',0,0,100,35,0),(92,'Капитан - работник','2024-04-25 13:35:03','2024-04-25 13:36:22',0,0,130,NULL,1),(93,'Старший помощник - работник','2024-04-25 13:35:17','2024-04-25 13:36:29',0,0,120,NULL,1),(94,'Вахтенный помощник - работник','2024-04-25 13:35:46','2024-04-25 13:35:46',0,0,100,NULL,1),(95,'Капитан - база данных','2024-04-25 13:38:44','2024-04-25 13:38:44',0,0,100,NULL,2);
/*!40000 ALTER TABLE `job_titles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_titles_mains`
--

DROP TABLE IF EXISTS `job_titles_mains`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_titles_mains` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title_id` bigint(20) NOT NULL,
  `sort` int(11) NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_titles_mains`
--

LOCK TABLES `job_titles_mains` WRITE;
/*!40000 ALTER TABLE `job_titles_mains` DISABLE KEYS */;
INSERT INTO `job_titles_mains` VALUES (1,'Пункт 1',41,100,'2023-09-11 09:03:21','2024-03-28 05:04:57'),(2,'Пункт 2',43,120,'2023-09-11 09:03:21','2024-03-28 05:05:06'),(3,'Пункт 3',42,110,'2023-09-11 09:03:21','2024-03-28 05:05:03'),(4,'Пункт 4',44,130,'2023-09-11 09:03:21','2024-03-28 05:05:30'),(5,'Пункт 5',8,140,'2023-09-11 09:03:21','2023-10-26 06:02:15'),(6,'Пункт 6',1,150,'2023-09-11 09:03:21','2023-10-26 06:02:21'),(7,'Пункт 7',2,160,'2023-09-11 09:03:21','2023-10-26 06:02:27'),(8,'Пункт 8',6,180,'2023-09-11 09:03:21','2023-11-16 03:31:37');
/*!40000 ALTER TABLE `job_titles_mains` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `like_vacancy`
--

DROP TABLE IF EXISTS `like_vacancy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `like_vacancy` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_record` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `like_vacancy`
--

LOCK TABLES `like_vacancy` WRITE;
/*!40000 ALTER TABLE `like_vacancy` DISABLE KEYS */;
INSERT INTO `like_vacancy` VALUES (2,'94.51.197.162','52','2024-04-25 06:30:02','2024-04-25 06:30:02');
/*!40000 ALTER TABLE `like_vacancy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `like_worker`
--

DROP TABLE IF EXISTS `like_worker`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `like_worker` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_record` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `like_worker`
--

LOCK TABLES `like_worker` WRITE;
/*!40000 ALTER TABLE `like_worker` DISABLE KEYS */;
INSERT INTO `like_worker` VALUES (7,'188.162.73.143','21','2024-04-22 03:33:47','2024-04-22 03:33:47'),(9,'94.51.197.162','23','2024-04-22 12:49:34','2024-04-22 12:49:34');
/*!40000 ALTER TABLE `like_worker` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'employer/21/3ZjHZBYYnI7SnqPs9cVqRnL2W9FLEwrpogKdVeRe.png',1,'2023-11-02 21:00:00','2023-11-02 21:00:00'),(2,'employer/21/uDOQRYZDyTA2ul2O8NztdVAa1ghYdJTCKYiz2h6H.png',2,'2023-11-02 21:00:00','2023-11-02 21:00:00');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `to_user_id` bigint(20) NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flag_new` tinyint(1) NOT NULL DEFAULT '1',
  `ad_employer_id` bigint(20) NOT NULL DEFAULT '0',
  `job_title_id` bigint(20) NOT NULL DEFAULT '0',
  `flag_new_from` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,4,'Добро пожаловать в систему!','2023-09-06 16:37:07','2023-09-06 16:37:12','Проверка связи',NULL,1,0,0,1),(2,2,3,'еще текст','2023-09-06 16:38:23','2023-09-06 16:38:25','Заинтересовала ваша вакансия',NULL,1,0,0,1),(3,4,1,'Здравствуйте, я понял, хорошо. Спасибо за приветствие!','2023-09-15 16:08:00','2023-10-03 07:09:24',NULL,NULL,0,0,0,1),(4,1,2,'Сообщение для администратора-программиста. Будем продолжать работать или как?','2023-09-15 16:10:35','2023-10-06 05:24:33','от Админа',NULL,0,0,0,1),(5,1,2,'еще тест','2023-09-15 10:41:06','2023-10-06 05:24:38',NULL,NULL,0,0,0,1),(6,2,1,'Да, будем продолжать работать.','2023-09-20 11:17:34','2023-10-03 07:09:22',NULL,NULL,0,0,0,1),(7,25,5,'сообщение для админа','2023-10-27 04:19:01','2023-10-27 04:19:01',NULL,'upload/25/MJt4mLGsePzcRPuNpaBBgRcroE7jBzDMr1Uk9Da5.png',1,0,0,1),(8,2,25,'Текст тест 1.11','2023-11-01 04:35:39','2023-11-03 04:07:12',NULL,'upload/2/CQgvLZnvki9OQ2jRrZ1yLuYzDsxGqELU6tRin7n1.png',0,0,0,1),(9,25,5,'Текст Тестового сообщения от 3.11.23','2023-11-03 03:59:59','2023-11-03 03:59:59',NULL,'upload/25/qCuLhGQXC0yWMsIxcvoLX3HDcsBfR6XLq5ObhPN3.png',1,0,0,1),(10,25,26,'Тестовый текст от 3.11','2023-11-03 04:34:06','2023-11-03 04:34:06',NULL,'upload/25/mTPYmY6qdNCC6DRRyRpeptfYovLP0RrLUzgy1Ukg.png',1,0,0,1),(11,25,25,'Тест от 8.11','2023-11-08 05:02:34','2023-11-10 04:04:44',NULL,'upload/25/QcbGf1QKWC8ycCywPQtBqDUlPu6LPPoSYSSN1ym1.png',0,0,0,1),(12,25,21,'Тест 10.11','2023-11-10 04:06:11','2023-11-10 04:06:11',NULL,'upload/25/FrQvT1fdTSbXMuQMraPk0OIJ4NO3PkyZUFwMybxO.png',1,0,0,1),(13,25,5,'Тест 14.11','2023-11-14 03:58:38','2023-11-14 03:58:38',NULL,'upload/25/gUWiGYQP4y6XryxbwdgXcoPvoJSs5J51pYP4xO4y.png',1,0,0,1),(14,25,25,'тест сообщения от 16.11','2023-11-16 03:30:41','2023-11-16 03:30:41',NULL,'upload/25/gzxTJYA50pZFcbUp8iZVwopEFknBcO5KYZ1JUkUl.png',1,0,0,1),(15,39,1,'Пишу вам по поводу работы','2024-03-22 14:38:58','2024-03-22 14:38:58','Вакансия второго механика',NULL,1,0,0,1);
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2023_05_15_102620_alter_users_table',2),(6,'2023_05_16_062924_alter_users_table2',3),(7,'2023_05_16_080855_create_workers_table',3),(8,'2023_05_16_080945_create_employers_table',3),(9,'2023_05_16_081048_create_ad_employers_table',3),(10,'2023_05_16_081113_create_categories_table',3),(11,'2023_05_16_081142_create_group_users_table',3),(12,'2023_05_16_081213_create_job_titles_table',3),(13,'2023_05_16_081237_create_messages_table',3),(14,'2023_05_16_081308_create_static_workers_table',3),(15,'2023_05_16_081330_create_static_ads_table',3),(16,'2023_05_16_092746_alter_ad_jobs_table',4),(17,'2023_05_16_092836_alter_group_work_table',4),(18,'2023_05_17_090650_alter_group_users_table',5),(19,'2023_05_17_090749_alter_messages_table',5),(20,'2023_05_17_090923_alter_employers_table',5),(21,'2023_05_17_090944_alter_workers_table',5),(22,'2023_05_17_095512_alter_users_table',6),(23,'2023_05_22_084553_create_contacts_table',7),(24,'2023_05_22_084651_create_flots_table',7),(25,'2023_05_22_084739_create_answers_table',7),(26,'2023_05_22_085010_create_companies_table',7),(27,'2023_09_01_115021_alter_users_table3',8),(28,'2023_09_01_115802_alter_employers_table2',8),(29,'2023_09_01_121152_alter_ad_employers_table',8),(30,'2023_09_01_121950_alter_workers_table',8),(31,'2023_09_01_122417_alter_categories_table',8),(32,'2023_09_01_123056_alter_job_titles_table',8),(33,'2023_09_01_123338_alter_group_works_table',8),(34,'2023_09_01_123950_create_sertifications_table',8),(35,'2023_09_01_131509_alter_static_workers_table',8),(36,'2023_09_01_131903_alter_static_ads_table',8),(37,'2023_09_01_132059_alter_companies_table',8),(38,'2023_09_01_132618_create_ad_responses_table',8),(39,'2023_09_01_134821_create_reclames_table',8),(40,'2023_09_01_135450_create_header_footers_table',8),(41,'2023_09_01_135606_create_infobloks_table',8),(42,'2023_09_01_135734_create_dop_info_table',8),(43,'2023_09_01_135910_create_job_titles_mains_table',8),(44,'2023_09_01_135944_create_employers_mains_table',8),(45,'2023_09_01_140100_create_place_works_table',8),(46,'2023_09_01_140122_create_pages_table',8),(47,'2023_09_04_123922_alter_job_titles2_table',9),(48,'2023_09_04_124712_create_s_e_o_s_table',9),(49,'2023_09_06_090200_alter_dop_info_table',10),(52,'2023_09_06_090312_alter_ad_jobs_table',11),(53,'2023_09_06_100450_alter_ad_employers_table',11),(54,'2023_09_07_134401_alter_group_users_table',12),(55,'2023_09_08_084707_alter_job_titles3_table',13),(56,'2023_09_08_092903_alter_infobloks_table',14),(57,'2023_09_15_070116_alter_static_workers_table',15),(58,'2023_09_15_070215_alter_static_ads_table',15),(59,'2023_09_15_071013_alter_messages_table',15),(60,'2023_09_21_112115_alter_workers_table',16),(61,'2023_10_02_130611_alter_table_employers',17),(62,'2023_10_02_130747_create_category_emps_table',17),(63,'2023_10_02_132059_alter_table_ad_employers',18),(64,'2023_10_03_114608_create_education_table',19),(65,'2023_10_03_114801_alter_table_workers',19),(66,'2023_10_10_094144_alter_table_education',20),(67,'2023_10_11_085208_create_base_users_table',20),(68,'2023_10_16_082838_alter_table_users',20),(69,'2023_10_16_083006_alter_table_education',20),(70,'2023_10_16_083120_create_program_education_table',20),(71,'2023_10_24_055735_alter_table_users',21),(72,'2023_10_24_113129_alter_table_reclames',21),(73,'2023_10_28_112853_create_media_table',22),(74,'2023_10_31_060833_alter_table_employers',22),(75,'2023_11_20_062736_alter_users_table',23),(76,'2023_11_20_064430_create_content_roles_table',23),(77,'2023_11_20_070121_alter_content_roles_table',23),(78,'2024_01_16_060844_create_news_tables',24),(79,'2024_02_08_134941_alter_ad_job_table',24),(80,'2024_02_08_144854_alter_ad_employer',24),(81,'2024_02_16_062441_alter_table_ad_employers',24),(82,'2024_02_19_101702_alter_table_flot',24),(83,'2024_02_22_080113_alter_table_sertification',24),(84,'2024_02_22_092030_create_table_prev_company',24),(85,'2024_03_01_150048_alter_table_users',25),(86,'2024_03_05_100903_create_title_workers_table',26),(87,'2024_03_11_141704_create_response_works_table',27),(88,'2024_03_15_035922_alter_table_employers',28),(89,'2024_03_19_101336_alter_table_flots',29),(90,'2024_03_20_143412_alter_table_ad_jobs',30),(91,'2024_03_24_082538_create_table_like_worker',31),(92,'2024_03_24_082648_create_table_like_vacancy',31),(93,'2024_03_25_131309_create_positions_table',32),(94,'2024_04_10_101106_alter_table_job_titles',32),(95,'2024_04_11_131247_alter_table_place_worker',32),(96,'2024_04_11_132743_alter_table_place_worker2',32),(97,'2024_04_16_141942_alter_table_messages',33),(98,'2024_04_17_060549_alter_table_messages',33),(99,'2024_04_19_092957_alter_table_dop_info',34);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,'Кот Степан ушел в море','news/UdKk9xOl3kAIIGmBb9gDeKA6SYGQOGCa5eMOJbHD.jpg','<p>15 августа около шести часов вечера выпускница ВГУ, Юлия Якубеня закончив отваривать молочную сосиску СПК, подцепила её кончиком вилки чтобы переместить из кипятка в миску с отварным картофелем. &quot;Я думала, что сосиска прочно держится на зубчиках вилки, но я ошибалась...&quot; вспоминает девушка.<br />\r\n&nbsp;</p>\r\n\r\n<p>Находясь примерно на середине пути между пунктом отправления и пунктом назначения мясной продукт не выдержал тяжести собственного веса и рухнул вниз. &quot;Я пыталась поймать ее, но она лишь скользкула по моим ладоням...&quot;. На влажную сосиску моментально налип собачий ворс и кусочки бытовых отходов, покрывавашие пол кухни (и остальных комнат). Однако девушка среагировала молниеносно &quot;Как только сосиска коснулась пола, я мгновенно подхватила её&quot;. Несмотря на ожоги полученные кипятком и отварным продуктом Юлия не растерялась и оперативно обмыла мясной снек под холодной водой из крана.<br />\r\n&nbsp;</p>\r\n\r\n<p>&quot;Я не жалею о том, что произошло&quot; утверждает девушка. &quot;Иногда за то, что ты любишь приходится бороться...&quot;.</p>','kot-stepan','2024-04-09 11:33:58','2024-04-09 11:38:00'),(2,'Пингвинам из японского парка птиц выдали рюкзачки — по случаю начала учебного года в стране','news/gKyXVzx8ATQZWUpPZ9gdpWLvSsRHadtwVRF9IeQP.png','<p>Парк птиц в японском городе Мацуэ выдал своим пингвинам рюкзачки к началу учебного года в стране. Видео&nbsp;<a href=\"https://twitter.com/matsuevogelpark/status/1773623850548252845\" target=\"_blank\">опубликовано</a>&nbsp;в аккаунте организации в X.</p>\r\n\r\n<p>&laquo;Слышим наступление весны&raquo;, &mdash; подписали ролик сотрудники парка птиц. Именно с начала апреля японские школьники приступают к занятиям.</p>\r\n\r\n<p>Отмечается, что пингвинам выдали легкие рюкзачки ручной работы, сделанные из войлока. Местные СМИ даже&nbsp;<a href=\"https://www3.nhk.or.jp/news/html/20240402/k10014410341000.html\" target=\"_blank\">подготовили</a>&nbsp;про это репортаж.</p>\r\n\r\n<p>Посмотреть на гуляющих с рюкзачками пингвинов местные жители смогут два раза в день до 14 апреля.</p>\r\n\r\n<p>Пингвинов в парке птиц Мацуэ одевают не только к началу учебного года, но и к другим важным событиям &mdash; например, к Новому году и Хеллоуину. Как птиц подготовили ко второму празднику, можно посмотреть&nbsp;<a href=\"https://www.youtube.com/watch?v=zvWzZyu0dko\" target=\"_blank\">здесь</a>.</p>','1','2024-04-09 11:47:19','2024-04-09 11:47:19'),(3,'В Китае 100 хаски сбежали из зоокафе и радостно разбежались по ТЦ','news/8WfWSfZGaVwTY03LxOBFsLYjJEc4C02YDWLe9aJ9.jpg','<p>Сотрудники заведения отловили питомцев и &laquo;наказали&raquo; их порцией куриных ножек.</p>\r\n\r\n<p>Из зоокафе, расположенного в одном из торговых центров китайского города Шэньчжэнь, сбежали 100 хаски. Об этом&nbsp;<a href=\"https://www.scmp.com/news/people-culture/trending-china/article/3256057/great-escape-100-huskies-run-amok-china-shopping-centre-after-canine-cafe-door-left-open\" target=\"_blank\">сообщает</a>&nbsp;South China Morning Post.</p>\r\n\r\n<p>Инцидент произошел в день, когда владелец заведения впервые за долгое время пришел навестить собак. Хаски &laquo;очень разволновались&raquo; перед встречей с хозяином. И когда один из посетителей забыл закрыть дверь, питомцы выбежали из кафе.</p>\r\n\r\n<p>Собаки разбежались по ТЦ под смех проходящих мимо посетителей. Сначала хаски игнорировали попытки сотрудников кафе вернуть их обратно, но вскоре питомцев удалось собрать.</p>\r\n\r\n<p>&laquo;Чтобы &quot;наказать&quot; непослушных хаски, мы дали им вкусные куриные ножки&raquo;, &mdash; рассказали работники кафе.</p>\r\n\r\n<p>Пользователей китайских соцсетей эта история привела в восторг. К примеру, они сравнивали счастливых хаски с учениками, выбегающими из школы после уроков.</p>\r\n\r\n<p>&laquo;Это выглядит так весело. Было бы здорово увидеть такой радостный побег вживую&raquo;, &mdash; написал один из пользователей.</p>','2','2024-04-09 11:51:36','2024-04-09 11:51:36'),(4,'Новость',NULL,'текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. текст новость, новость, во. во. во. во. во. во. во. м','Novost','2024-04-12 09:00:25','2024-04-12 09:00:25'),(5,'Тест 123','news/qcoMHNbQBb3mUUIyruAdP5PIYzDVzxTFFdr1fMbU.jpg','<p>15 августа около шести часов вечера выпускница ВГУ, Юлия Якубеня закончив отваривать молочную сосиску СПК, подцепила её кончиком вилки чтобы переместить из кипятка в миску с отварным картофелем. &quot;Я думала, что сосиска прочно держится на зубчиках вилки, но я ошибалась...&quot; вспоминает девушка.</p>\r\n\r\n<p>Находясь примерно на середине пути между пунктом отправления и пунктом назначения мясной продукт не выдержал тяжести собственного веса и рухнул вниз. &quot;Я пыталась поймать ее, но она лишь скользкула по моим ладоням...&quot;. На влажную сосиску моментально налип собачий ворс и кусочки бытовых отходов, покрывавашие пол кухни (и остальных комнат). Однако девушка среагировала молниеносно &quot;Как только сосиска коснулась пола, я мгновенно подхватила её&quot;. Несмотря на ожоги полученные кипятком и отварным продуктом Юлия не растерялась и оперативно обмыла мясной снек под холодной водой из крана.</p>\r\n\r\n<p>&quot;Я не жалею о том, что произошло&quot; утверждает девушка. &quot;Иногда за то, что ты любишь приходится бороться...&quot;.</p>','Test-123','2024-04-12 09:00:27','2024-04-12 09:00:27');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `anons` text COLLATE utf8mb4_unicode_ci,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'Об авторе','Ob-avtore','<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p><img alt=\"\" src=\"http://localhost/rekamore.ru/public/storage/pages/GeLNvPdvOjOfpBajxBqmb2tiWbSG6I3VcC9uIQvm.jpg\" style=\"height:387px; width:540px\" /></p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.<img alt=\"\" src=\"http://localhost/rekamore.ru/public/images/jquery-ui-in-action_1694607980.jpg\" style=\"height:187px; width:150px\" /></p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>','<pre>\r\nРыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</pre>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>','Администоратор','pages/Ex4GQJtd8JVUHcmeR4uEcOY57Fc8FMuhW6VUA8FR.jpg','2023-09-12 01:21:57','2023-09-13 06:39:04'),(3,'Публичная оферта соискателям','Publichnaya-oferta-soiskatelyam','<div class=\"main__content-item\">\r\n                        <h2>Политика не может не реагировать на старческий скрип Амстердама</h2>\r\n                        <p><b>Подтверждено: прототип — не панацея</b></p>\r\n                        <ol>\r\n                            <li>Как уже неоднократно упомянуто, реплицированные с зарубежных источников, современные\r\n                                исследования призывают нас к новым свершениям, которые, в свою очередь, должны быть\r\n                                обнародованы. Имеется спорная точка зрения, гласящая примерно следующее: некоторые\r\n                                особенности внутренней политики являются только методом политического участия и ограничены\r\n                                исключительно образом мышления.</li>\r\n                            <li>\r\n                                Как уже неоднократно упомянуто, ключевые особенности структуры проекта неоднозначны и будут\r\n                                описаны максимально подробно.\r\n                                <ul>\r\n                                    <li>Имеется спорная точка зрения, гласящая примерно следующее: ключевые особенности\r\n                                        структуры проекта освещают чрезвычайно интересные особенности картины в целом,\r\n                                        однако конкретные выводы, разумеется, ограничены исключительно образом мышления.\r\n                                    </li>\r\n                                    <li>Но предприниматели в сети интернет могут быть объединены в целые кластеры себе\r\n                                        подобных.</li>\r\n                                    <li>В своём стремлении повысить качество жизни, они забывают, что существующая теория\r\n                                        однозначно определяет каждого участника как способного принимать собственные решения\r\n                                        касаемо новых предложений.</li>\r\n                                    <li>Банальные, но неопровержимые выводы, а также явные признаки победы\r\n                                        институционализации призывают нас к новым свершениям, которые, в свою очередь,\r\n                                        должны быть объективно рассмотрены соответствующими инстанциями.</li>\r\n                                    <li>Есть над чем задуматься: независимые государства формируют глобальную экономическую\r\n                                        сеть и при этом — объединены в целые кластеры себе подобных.</li>\r\n                                    <li>Безусловно, выбранный нами инновационный путь играет определяющее значение для\r\n                                        системы обучения кадров, соответствующей насущным потребностям.</li>\r\n                                    <li>Каждый из нас понимает очевидную вещь: перспективное планирование выявляет срочную\r\n                                        потребность системы обучения кадров, соответствующей насущным потребностям.</li>\r\n                                </ul>\r\n                            </li>\r\n                        </ol>\r\n                    </div>\r\n                    <div class=\"main__content-item\">\r\n                        <p><b>Не следует забывать, что прототип — не панацея</b></p>\r\n                        <p>А также предприниматели в сети интернет, превозмогая сложившуюся непростую экономическую\r\n                            ситуацию, объявлены нарушающими общечеловеческие нормы этики и морали. Картельные сговоры не\r\n                            допускают ситуации, при которой явные признаки победы институционализации и по сей день остаются\r\n                            уделом либералов, которые жаждут быть объединены в целые кластеры себе подобных. Не следует,\r\n                            однако, забывать, что начало повседневной работы по формированию позиции предоставляет широкие\r\n                            возможности для поэтапного и последовательного развития общества. А ещё независимые государства,\r\n                            инициированные исключительно синтетически, заблокированы в рамках своих собственных рациональных\r\n                            ограничений.</p>\r\n                    </div>\r\n                    <div class=\"main__content-item\">\r\n                        <p><b>Неподкупность государственных СМИ оказалась ошибочной</b></p>\r\n                        <p>А также предприниматели в сети интернет, превозмогая сложившуюся непростую экономическую\r\n                            ситуацию, объявлены нарушающими общечеловеческие нормы этики и морали. Картельные сговоры не\r\n                            допускают ситуации, при которой явные признаки победы институционализации и по сей день остаются\r\n                            уделом либералов, которые жаждут быть объединены в целые кластеры себе подобных. Не следует,\r\n                            однако, забывать, что начало повседневной работы по формированию позиции предоставляет широкие\r\n                            возможности для поэтапного и последовательного развития общества. А ещё независимые государства,\r\n                            инициированные исключительно синтетически, заблокированы в рамках своих собственных рациональных\r\n                            ограничений.</p>\r\n                    </div>\r\n                </div>','<h5>Политика не может не реагировать на старческий скрип Амстердама</h5>','Админ','pages/QrjXLVr4vkUfr6C53lqSbwIbyjvEd0xnQY0MCCXG.jpg','2024-02-20 04:26:36','2024-02-20 06:31:38'),(4,'Публичная оферта работодателям','Publichnaya-oferta-rabotodatelyam','<h2>Политика не может не реагировать на старческий скрип Амстердама</h2>\r\n                        <p><b>Подтверждено: прототип — не панацея</b></p>\r\n                        <ol>\r\n                            <li>Как уже неоднократно упомянуто, реплицированные с зарубежных источников, современные\r\n                                исследования призывают нас к новым свершениям, которые, в свою очередь, должны быть\r\n                                обнародованы. Имеется спорная точка зрения, гласящая примерно следующее: некоторые\r\n                                особенности внутренней политики являются только методом политического участия и ограничены\r\n                                исключительно образом мышления.</li>\r\n                            <li>\r\n                                Как уже неоднократно упомянуто, ключевые особенности структуры проекта неоднозначны и будут\r\n                                описаны максимально подробно.\r\n                                <ul>\r\n                                    <li>Имеется спорная точка зрения, гласящая примерно следующее: ключевые особенности\r\n                                        структуры проекта освещают чрезвычайно интересные особенности картины в целом,\r\n                                        однако конкретные выводы, разумеется, ограничены исключительно образом мышления.\r\n                                    </li>\r\n                                    <li>Но предприниматели в сети интернет могут быть объединены в целые кластеры себе\r\n                                        подобных.</li>\r\n                                    <li>В своём стремлении повысить качество жизни, они забывают, что существующая теория\r\n                                        однозначно определяет каждого участника как способного принимать собственные решения\r\n                                        касаемо новых предложений.</li>\r\n                                    <li>Банальные, но неопровержимые выводы, а также явные признаки победы\r\n                                        институционализации призывают нас к новым свершениям, которые, в свою очередь,\r\n                                        должны быть объективно рассмотрены соответствующими инстанциями.</li>\r\n                                    <li>Есть над чем задуматься: независимые государства формируют глобальную экономическую\r\n                                        сеть и при этом — объединены в целые кластеры себе подобных.</li>\r\n                                    <li>Безусловно, выбранный нами инновационный путь играет определяющее значение для\r\n                                        системы обучения кадров, соответствующей насущным потребностям.</li>\r\n                                    <li>Каждый из нас понимает очевидную вещь: перспективное планирование выявляет срочную\r\n                                        потребность системы обучения кадров, соответствующей насущным потребностям.</li>\r\n                                </ul>\r\n                            </li>\r\n                        </ol>\r\n                    </div>\r\n                    <div class=\"main__content-item\">\r\n                        <p><b>Не следует забывать, что прототип — не панацея</b></p>\r\n                        <p>А также предприниматели в сети интернет, превозмогая сложившуюся непростую экономическую\r\n                            ситуацию, объявлены нарушающими общечеловеческие нормы этики и морали. Картельные сговоры не\r\n                            допускают ситуации, при которой явные признаки победы институционализации и по сей день остаются\r\n                            уделом либералов, которые жаждут быть объединены в целые кластеры себе подобных. Не следует,\r\n                            однако, забывать, что начало повседневной работы по формированию позиции предоставляет широкие\r\n                            возможности для поэтапного и последовательного развития общества. А ещё независимые государства,\r\n                            инициированные исключительно синтетически, заблокированы в рамках своих собственных рациональных\r\n                            ограничений.</p>\r\n                    </div>\r\n                    <div class=\"main__content-item\">\r\n                        <p><b>Неподкупность государственных СМИ оказалась ошибочной</b></p>\r\n                        <p>А также предприниматели в сети интернет, превозмогая сложившуюся непростую экономическую\r\n                            ситуацию, объявлены нарушающими общечеловеческие нормы этики и морали. Картельные сговоры не\r\n                            допускают ситуации, при которой явные признаки победы институционализации и по сей день остаются\r\n                            уделом либералов, которые жаждут быть объединены в целые кластеры себе подобных. Не следует,\r\n                            однако, забывать, что начало повседневной работы по формированию позиции предоставляет широкие\r\n                            возможности для поэтапного и последовательного развития общества. А ещё независимые государства,\r\n                            инициированные исключительно синтетически, заблокированы в рамках своих собственных рациональных\r\n                            ограничений.</p>\r\n                    </div>','<h5>Политика не может не реагировать на старческий скрип Амстердама</h5>\r\n<p><b>Подтверждено: прототип — не панацея</b></p>','Админ','pages/7qwXJsKmBOhWtYTFzXwb185gcpTab9Fz02sIn7O9.jpg','2024-02-20 06:38:11','2024-02-20 06:38:11'),(5,'Политика конфиденциальности','Politika-konfidencialnosti','<h2>Политика конфиденциальности</h2>\r\n                        <p><b>Описание политики конфиденциальности</b></p>\r\n                        <span>Текст -описание политики... </span>\r\n                        <span>Текст -описание политики... </span>\r\n<span>Текст -описание политики... </span>\r\n<span>Текст -описание политики... </span>\r\n</div>','<h4>Политика конфиденциальности</h4>\r\n<span>Описание политики</span>','Админ',NULL,'2024-02-20 07:14:14','2024-02-20 07:14:14'),(6,'Пользовательское соглашение','Polzovatelskoe-soglashenie','<h2>Пользовательское соглашение</h2>\r\n<p><b>Описание пользовательского соглашения</b></p>\r\n<p>Описание пользовательского соглашения</p>\r\n<p>Описание пользовательского соглашения</p>\r\n<p>Описание пользовательского соглашения</p>\r\n<p>Описание пользовательского соглашения</p>\r\n<p>Описание пользовательского соглашения</p>\r\n<p>Описание пользовательского соглашения</p>\r\n</div>','<h4>Пользовательское соглашение</h4>\r\n<span>Описание пользовательского соглашения</span>','Админ',NULL,'2024-02-20 07:34:23','2024-02-20 07:34:23'),(7,'Стоимость размещения','Stoimost-razmescheniya','<h2>Стоимость размещения рекламы и объявлений</h2>\r\n<p><b>Описание, описание, описание, описание, описание</b></p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n</div>','<h4>Стоимость размещения</h4>\r\n<span>Описание стоимости размещения</span>','Админ',NULL,'2024-02-20 07:49:57','2024-02-20 07:49:57'),(8,'Инструкции','Instrukcii','<h2>Инструкция размещения объявления/рекламы</h2>\r\n<p><b>Описание, описание, описание, описание</b></p>\r\n\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание</p>\r\n</div>','<h4>Инструкции</h4>\r\n<span>Описание инструкций</span>','Админ',NULL,'2024-02-20 07:55:12','2024-02-20 07:55:12'),(9,'Эффективность объявления','Effektivnost-obyavleniya','<h4>Эффективность объявления</h4>\r\n<span>Описание эффективности объявления</span>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n</div>','<h4>Эффективность объявления</h4>\r\n<span>Описание эффективности объявления</span>','Админ',NULL,'2024-02-20 07:59:06','2024-02-20 07:59:06'),(10,'Условия размещения','Usloviya-razmescheniya','<h4>Условия размещения</h4>\r\n<span>Описание, описание, описание, описание, описание</span>\r\n\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n<p>Описание, описание, описание, описание, описание</p>\r\n</div>','<h4>Условия размещения</h4>\r\n<span>Описание, описание, описание, описание, описание</span>','Админ',NULL,'2024-02-20 08:04:02','2024-02-20 08:04:02');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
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

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `place_works`
--

DROP TABLE IF EXISTS `place_works`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `place_works` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `job_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanker` tinyint(1) NOT NULL DEFAULT '0',
  `teplohod` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `GWT` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `KBT` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `begin_work` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_work` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worker_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `GRT` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Marka_GD` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `place_works`
--

LOCK TABLES `place_works` WRITE;
/*!40000 ALTER TABLE `place_works` DISABLE KEYS */;
INSERT INTO `place_works` VALUES (2,'повар - матрос',0,'Самара - 2','3000','1000','15.01.2022','16.03.2022','Оптимал Шиппинг',7,'2024-03-25 06:37:36','2024-03-25 06:37:36','',NULL),(3,'Электромеханик',0,'Кавказ 4','Балкер','2000 кВт','19.04.2024','19.08.2024','Кунда шиппинг',7,'2024-04-19 00:32:26','2024-04-19 00:32:26','11.000','Шкода'),(4,'Капитан',0,'Орел','Сухогруз','10000','11.05.2022','11.10.2023','Тринити Шиппинг',7,'2024-04-19 00:51:21','2024-04-19 00:51:21','10000','Вольво'),(5,'Должность1',0,'Теплоход','ГВТ','кВТ','февраль 2023','лето 2024','Компания',23,'2024-04-19 03:38:23','2024-04-19 03:38:23','Водоизмещение GRT','Марка ГД'),(7,'Капитан',0,'Оптима','Сухогруз','1020','11.111.111','11.111.111.','Прима',26,'2024-04-22 13:31:34','2024-04-22 13:31:34','5600','Шкода');
/*!40000 ALTER TABLE `place_works` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `positions`
--

DROP TABLE IF EXISTS `positions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort` int(11) NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `positions`
--

LOCK TABLES `positions` WRITE;
/*!40000 ALTER TABLE `positions` DISABLE KEYS */;
/*!40000 ALTER TABLE `positions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prev_company`
--

DROP TABLE IF EXISTS `prev_company`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prev_company` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint(20) NOT NULL,
  `name_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direct` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prev_company`
--

LOCK TABLES `prev_company` WRITE;
/*!40000 ALTER TABLE `prev_company` DISABLE KEYS */;
INSERT INTO `prev_company` VALUES (1,7,'Морвена','Лобанова Елена','8 800 000 01 02','...','2024-04-19 00:48:00','2024-04-19 00:48:00'),(2,23,'Компания1','ФИО','43545656',NULL,'2024-04-19 03:31:26','2024-04-19 03:31:26'),(3,1,'Компания1','ФИО директора','55-55-55',NULL,'2024-04-19 07:52:20','2024-04-19 07:52:20'),(4,24,'Компания1','ФИО директора (анонимно)','55-55-55',NULL,'2024-04-19 11:52:00','2024-04-19 11:52:00'),(6,21,'ООО \"Рога и копыта\"','Замбржицкий Андрей Викторович','Кадровик','8 (495) 123-45-67','2024-04-19 12:43:58','2024-04-21 12:48:16'),(7,26,'вот такая компания','Ольга Николаевна','Руководитель','8 800 000 01 02','2024-04-22 12:39:32','2024-04-22 12:39:32');
/*!40000 ALTER TABLE `prev_company` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_education`
--

DROP TABLE IF EXISTS `program_education`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_education` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `education_id` int(11) NOT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_education`
--

LOCK TABLES `program_education` WRITE;
/*!40000 ALTER TABLE `program_education` DISABLE KEYS */;
INSERT INTO `program_education` VALUES (3,8,'3','....','....',NULL,NULL,'2023-10-23 03:10:55','2023-10-23 03:10:55'),(4,8,'2','322323','23111',NULL,NULL,'2023-10-23 03:11:15','2023-10-23 03:11:15'),(5,3,'Высшее образование','Специализация1','Описание специализации, описание специализации, описание специализации, описание специализации...',NULL,NULL,'2023-11-03 08:04:40','2023-11-03 08:04:40'),(6,9,'Высшее образование','Первая категория','Заголовок \r\n\r\nТекст',NULL,NULL,'2023-11-07 06:02:49','2023-11-07 06:02:49'),(7,9,'Высшее образование','назад','вывывы',NULL,NULL,'2023-11-07 06:03:21','2023-11-07 06:03:21'),(8,2,'Высшее','Специализация2','Описание специализации.',NULL,NULL,'2023-11-07 12:39:40','2023-11-07 12:39:40'),(9,2,'Высшее','Специализация-1','Описание, описание, описание, описание...',NULL,NULL,'2023-11-08 05:30:52','2023-11-08 05:30:52'),(13,1,'аспвчаыячвавааввава','....','....',NULL,NULL,'2023-11-11 03:58:28','2023-11-11 03:58:28'),(14,10,'Высшее образование','электромеханики','вот такое описание',NULL,NULL,'2023-11-14 08:29:52','2023-11-14 08:29:52'),(15,10,'Высшее образование','2222','222',NULL,NULL,'2023-11-14 08:30:30','2023-11-14 08:30:30'),(16,10,'Высшее образование','судвоождение','описание',NULL,NULL,'2023-11-14 08:32:20','2023-11-14 08:32:20'),(17,10,'Высшее образование','водные путиописание','описание',NULL,NULL,'2023-11-14 08:32:43','2023-11-14 08:32:43'),(19,2,'Средне-специальное образование','Тест','Описание текст.',NULL,NULL,'2023-11-14 09:42:53','2023-11-14 09:42:53'),(20,1,'среднее образованиевававаав','заголовок','описание',NULL,NULL,'2023-11-15 04:32:57','2023-11-15 04:32:57'),(21,1,'аспвчаыячвавааввава','начальное образование','описание',NULL,NULL,'2023-11-15 04:33:34','2023-11-15 04:33:34'),(22,1,'начальное образование','начальное образование','описание',NULL,NULL,'2023-11-15 04:34:04','2023-11-15 04:34:04'),(23,1,'среднее образованиевававаав','заголовок в начальном','описание',NULL,NULL,'2023-11-15 04:34:36','2023-11-15 04:34:36'),(24,1,'среднее образованиевававаав','заголовок в среднем','описание',NULL,NULL,'2023-11-15 04:35:19','2023-11-15 04:35:19'),(25,1,'начальное образование','второй столбиктест','тест',NULL,NULL,'2023-11-15 04:35:41','2023-11-15 04:35:41'),(26,2,'Дополнительное образование','Спец-спец','спец123 123 123',NULL,NULL,'2023-11-15 06:24:10','2023-11-15 06:24:10'),(27,11,'Высшее','первый блок','текст',NULL,NULL,'2024-03-29 07:39:18','2024-03-29 07:39:18'),(28,11,'среднее','вот такой профиль','ваааввава',NULL,NULL,'2024-03-29 07:39:38','2024-03-29 07:39:38'),(29,11,'Высшее','вава','вава',NULL,NULL,'2024-03-29 07:39:49','2024-03-29 07:39:49'),(30,11,'среднее','вааа','вавава',NULL,NULL,'2024-03-29 07:39:57','2024-03-29 07:39:57'),(31,11,'ававаавввввввввввв','ваава','ваваав',NULL,NULL,'2024-03-29 07:40:12','2024-03-29 07:40:12');
/*!40000 ALTER TABLE `program_education` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reclames`
--

DROP TABLE IF EXISTS `reclames`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reclames` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `position` int(11) NOT NULL DEFAULT '0',
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `col_vo_click` int(11) NOT NULL DEFAULT '0',
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reclames`
--

LOCK TABLES `reclames` WRITE;
/*!40000 ALTER TABLE `reclames` DISABLE KEYS */;
INSERT INTO `reclames` VALUES (5,'Реклама1','reclames/tUzzXNh5gIpeTpClesGmQSCIjvGM8cclhJBE3N2b.png','http://link','<p>Описание рекламы.</p>',10,0,0,0,'2023-10-24 10:16:43','2024-03-04 09:40:16','Реклама-админка'),(6,'Реклама2','reclames/LggSUaxzmJ7vL6C5C6yGwiwxJu30G7Jhxzoh8R0m.png','http://link2','<p>текст</p>',25,0,0,0,'2023-10-24 10:17:41','2023-11-11 04:00:39','Реклама2-админа'),(8,'Заголовок рекламы (курсы английского','reclames/XxTlK22qyB0VlS5PsV5f7uT6QlGLAXfdjtJCHoRz.png','https://vk.com/id449806231','<p>? Вниманию моряков! ?</p>\r\n\r\n<p>✅ Новая медкомиссия с анализами ФГДС и ХТИ.<br />\r\nСтоимость: 15 000 рублей. От вас медкнижка.</p>\r\n\r\n<p>✅Составление резюме/анкеты моряка (CV)&nbsp;<br />\r\nСтоимость: 1 500 рублей</p>\r\n\r\n<p>✅ Рассылка анкеты в лучшие компании (Около 200 компаний, рассылка осуществляется в ручную с сопроводительным<br />\r\nписьмом!)<br />\r\nСтоимость 2 000 рублей</p>\r\n\r\n<p>✅ Решение Marlins, Ces и других тестов.<br />\r\nСтоимость: 4 000 рублей</p>\r\n\r\n<p>Сообщество Вконтакте: https://vk.com/navigatorenglish<br />\r\n☎️ Телефон: 8 (938) 174 98 09 (w/a, tg) - Дмитрий</p>\r\n\r\n<p>Реклама<br />\r\nЛуговой Дмитрий Николаевич<br />\r\nИНН: 232306187065<br />\r\nErid: LjN8KZuAM</p>',1,0,0,0,'2023-10-26 07:02:43','2024-03-14 07:21:38','Отображение рекламных блоков');
/*!40000 ALTER TABLE `reclames` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `response_works`
--

DROP TABLE IF EXISTS `response_works`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `response_works` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint(20) NOT NULL,
  `stars` int(11) DEFAULT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Без комментариев',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `response_works`
--

LOCK TABLES `response_works` WRITE;
/*!40000 ALTER TABLE `response_works` DISABLE KEYS */;
INSERT INTO `response_works` VALUES (1,21,5,'енпор','2024-04-18 14:19:25','2024-04-18 14:19:25');
/*!40000 ALTER TABLE `response_works` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `s_e_o_s`
--

DROP TABLE IF EXISTS `s_e_o_s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `s_e_o_s` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `keywords` text COLLATE utf8mb4_unicode_ci,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `s_e_o_s`
--

LOCK TABLES `s_e_o_s` WRITE;
/*!40000 ALTER TABLE `s_e_o_s` DISABLE KEYS */;
INSERT INTO `s_e_o_s` VALUES (2,'https://footyroom.co/','FootyRoom - Football / Soccer Highlights and Live Scores','Award winning football website. Among the best for latest highlights & football stats. Join our vibrant community & the forums that never sleep.','football, soccer, highlights, statistics, goals, premier league, fa cup, super lig, primeira liga, mls, rpl, ronaldo, messi, ligue 1, bundesliga, serie a, ucl, champions league, uefa, eredivisie, la liga',NULL,'2023-09-13 03:45:25','2023-09-13 03:45:25'),(3,'https://google.com','Google','Поиск информации в интернете: веб страницы, картинки, видео и многое другое.','key',NULL,'2023-09-21 10:21:30','2023-09-21 10:21:30'),(4,'https://rekamore.nologostudio.ru/admin/cabinet','Авторизация','тест 7.11','сайт РЕКАМОРЕ',NULL,'2023-11-07 04:25:22','2023-11-07 04:25:22');
/*!40000 ALTER TABLE `s_e_o_s` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sertifications`
--

DROP TABLE IF EXISTS `sertifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sertifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date_begin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_begin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worker_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `education` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sertifications`
--

LOCK TABLES `sertifications` WRITE;
/*!40000 ALTER TABLE `sertifications` DISABLE KEYS */;
INSERT INTO `sertifications` VALUES (3,'Дата начала','До 30.06.2024',23,'2024-04-19 03:48:37','2024-04-19 03:48:37','Диплом о дополнительном образовании123','Учебное заведение'),(4,'Дата начала','до июля 2024',23,'2024-04-19 03:49:29','2024-04-19 03:49:29','ДОКУМЕНТ-1','Учебное заведение'),(5,'Дата начала','01.01.2030',21,'2024-04-19 12:56:41','2024-04-19 12:59:21','Сертификат СВ №1','Учебное заведение'),(6,'Дата начала','02.02.2040',21,'2024-04-19 12:57:29','2024-04-19 12:59:36','Сертификат СВ №2','Учебное заведение'),(7,'Дата начала','04.11.26',26,'2024-04-22 12:35:49','2024-04-22 12:36:16','Начальная по безопасности','Учебное заведение'),(8,'Дата начала','04.11.26',26,'2024-04-22 12:36:30','2024-04-22 12:36:30','Танкерная подготовка','Учебное заведение');
/*!40000 ALTER TABLE `sertifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `static_ads`
--

DROP TABLE IF EXISTS `static_ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `static_ads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_employer_id` bigint(20) NOT NULL,
  `lookin` int(11) NOT NULL DEFAULT '0',
  `month_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `year_month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_lookin` int(11) NOT NULL DEFAULT '0',
  `old_message` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `static_ads`
--

LOCK TABLES `static_ads` WRITE;
/*!40000 ALTER TABLE `static_ads` DISABLE KEYS */;
INSERT INTO `static_ads` VALUES (1,1,20,NULL,5,'2023-09-15 13:23:17',NULL,'2023.08',0,0),(2,1,15,NULL,7,'2023-09-15 13:23:44',NULL,'2023.09',0,0),(3,12,1,NULL,0,'2024-03-11 07:00:21','2024-03-11 07:00:21','2024.03',0,0),(4,10,5,NULL,0,'2024-03-11 07:00:26','2024-03-26 09:29:27','2024.03',0,0),(5,15,3,NULL,0,'2024-03-13 03:35:17','2024-03-18 10:33:05','2024.03',0,0),(6,14,1,NULL,0,'2024-03-18 11:19:14','2024-03-18 11:19:14','2024.03',0,0),(7,8,4,NULL,0,'2024-03-23 05:55:26','2024-03-26 09:28:58','2024.03',0,0);
/*!40000 ALTER TABLE `static_ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `static_workers`
--

DROP TABLE IF EXISTS `static_workers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `static_workers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `lookin` int(11) NOT NULL DEFAULT '0',
  `month_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `year_month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_lookin` int(11) NOT NULL DEFAULT '0',
  `old_message` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `static_workers`
--

LOCK TABLES `static_workers` WRITE;
/*!40000 ALTER TABLE `static_workers` DISABLE KEYS */;
INSERT INTO `static_workers` VALUES (1,1,10,NULL,5,'2023-09-15 12:14:04',NULL,'2023.08',0,0),(2,1,5,NULL,2,'2023-09-15 12:14:41',NULL,'2023.09',2,1),(3,2,17,NULL,3,'2023-09-15 13:11:56','2023-09-15 13:11:57','2023.09',10,2),(4,6,1,NULL,0,'2024-03-18 12:25:17','2024-03-18 12:25:17','2024.03',0,0),(5,6,1,NULL,0,'2024-03-18 12:30:19','2024-03-18 12:30:19','2024.03',0,0),(6,1,1,NULL,0,'2024-03-22 14:20:01','2024-03-22 14:20:01','2024.03',0,0),(7,6,1,NULL,0,'2024-03-25 04:34:48','2024-03-25 04:34:48','2024.03',0,0),(8,6,1,NULL,0,'2024-03-25 05:04:49','2024-03-25 05:04:49','2024.03',0,0),(9,6,1,NULL,0,'2024-03-25 05:43:56','2024-03-25 05:43:56','2024.03',0,0),(10,6,1,NULL,0,'2024-03-25 05:45:33','2024-03-25 05:45:33','2024.03',0,0),(11,6,1,NULL,0,'2024-03-31 12:39:05','2024-03-31 12:39:05','2024.03',0,0),(12,6,1,NULL,0,'2024-04-01 03:52:37','2024-04-01 03:52:37','2024.04',0,0),(13,6,1,NULL,0,'2024-04-01 03:52:43','2024-04-01 03:52:43','2024.04',0,0),(14,6,1,NULL,0,'2024-04-01 04:11:11','2024-04-01 04:11:11','2024.04',0,0),(15,6,1,NULL,0,'2024-04-11 11:38:57','2024-04-11 11:38:57','2024.04',0,0),(16,86,1,NULL,0,'2024-04-11 11:50:44','2024-04-11 11:50:44','2024.04',0,0),(17,86,1,NULL,0,'2024-04-11 11:51:37','2024-04-11 11:51:37','2024.04',0,0),(18,6,1,NULL,0,'2024-04-12 08:32:26','2024-04-12 08:32:26','2024.04',0,0),(19,6,1,NULL,0,'2024-04-12 08:34:23','2024-04-12 08:34:23','2024.04',0,0),(20,86,1,NULL,0,'2024-04-12 08:45:42','2024-04-12 08:45:42','2024.04',0,0),(21,88,1,NULL,0,'2024-04-12 08:48:18','2024-04-12 08:48:18','2024.04',0,0),(22,6,1,NULL,0,'2024-04-12 08:49:52','2024-04-12 08:49:52','2024.04',0,0),(23,6,1,NULL,0,'2024-04-12 08:53:53','2024-04-12 08:53:53','2024.04',0,0),(24,88,1,NULL,0,'2024-04-12 08:56:54','2024-04-12 08:56:54','2024.04',0,0),(25,88,1,NULL,0,'2024-04-12 09:22:00','2024-04-12 09:22:00','2024.04',0,0),(26,86,1,NULL,0,'2024-04-15 10:06:14','2024-04-15 10:06:14','2024.04',0,0),(27,6,1,NULL,0,'2024-04-15 10:26:30','2024-04-15 10:26:30','2024.04',0,0),(28,86,1,NULL,0,'2024-04-18 14:19:10','2024-04-18 14:19:10','2024.04',0,0),(29,86,1,NULL,0,'2024-04-18 14:19:25','2024-04-18 14:19:25','2024.04',0,0),(30,86,1,NULL,0,'2024-04-19 14:17:27','2024-04-19 14:17:27','2024.04',0,0),(31,86,1,NULL,0,'2024-04-19 14:57:29','2024-04-19 14:57:29','2024.04',0,0),(32,86,1,NULL,0,'2024-04-21 12:50:35','2024-04-21 12:50:35','2024.04',0,0),(33,86,1,NULL,0,'2024-04-21 13:08:28','2024-04-21 13:08:28','2024.04',0,0),(34,86,1,NULL,0,'2024-04-21 13:11:12','2024-04-21 13:11:12','2024.04',0,0),(35,86,1,NULL,0,'2024-04-22 02:32:24','2024-04-22 02:32:24','2024.04',0,0),(36,90,1,NULL,0,'2024-04-22 02:36:13','2024-04-22 02:36:13','2024.04',0,0),(37,90,1,NULL,0,'2024-04-22 02:39:13','2024-04-22 02:39:13','2024.04',0,0),(38,86,1,NULL,0,'2024-04-22 04:47:21','2024-04-22 04:47:21','2024.04',0,0),(39,94,1,NULL,0,'2024-04-22 12:48:32','2024-04-22 12:48:32','2024.04',0,0),(40,89,1,NULL,0,'2024-04-22 12:49:42','2024-04-22 12:49:42','2024.04',0,0),(41,86,1,NULL,0,'2024-04-25 04:30:43','2024-04-25 04:30:43','2024.04',0,0),(42,6,1,NULL,0,'2024-04-25 06:18:21','2024-04-25 06:18:21','2024.04',0,0),(43,86,1,NULL,0,'2024-04-25 06:23:09','2024-04-25 06:23:09','2024.04',0,0),(44,6,1,NULL,0,'2024-04-25 07:02:22','2024-04-25 07:02:22','2024.04',0,0),(45,86,1,NULL,0,'2024-04-25 08:19:09','2024-04-25 08:19:09','2024.04',0,0),(46,86,1,NULL,0,'2024-04-25 12:30:52','2024-04-25 12:30:52','2024.04',0,0),(47,86,1,NULL,0,'2024-04-26 12:55:33','2024-04-26 12:55:33','2024.04',0,0),(48,86,1,NULL,0,'2024-04-26 12:57:53','2024-04-26 12:57:53','2024.04',0,0),(49,86,1,NULL,0,'2024-04-27 11:06:49','2024-04-27 11:06:49','2024.04',0,0),(50,86,1,NULL,0,'2024-04-27 11:42:07','2024-04-27 11:42:07','2024.04',0,0),(51,86,1,NULL,0,'2024-04-27 11:44:10','2024-04-27 11:44:10','2024.04',0,0),(52,6,1,NULL,0,'2024-04-27 12:10:57','2024-04-27 12:10:57','2024.04',0,0),(53,6,1,NULL,0,'2024-04-30 06:07:59','2024-04-30 06:07:59','2024.04',0,0),(54,6,1,NULL,0,'2024-04-30 06:09:13','2024-04-30 06:09:13','2024.04',0,0),(55,6,1,NULL,0,'2024-04-30 06:09:49','2024-04-30 06:09:49','2024.04',0,0),(56,6,1,NULL,0,'2024-04-30 06:31:39','2024-04-30 06:31:39','2024.04',0,0);
/*!40000 ALTER TABLE `static_workers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `title_workers`
--

DROP TABLE IF EXISTS `title_workers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `title_workers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `worker_id` bigint(20) NOT NULL,
  `job_title_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `title_workers`
--

LOCK TABLES `title_workers` WRITE;
/*!40000 ALTER TABLE `title_workers` DISABLE KEYS */;
INSERT INTO `title_workers` VALUES (1,17,7,NULL,NULL),(2,1,20,NULL,NULL),(8,22,3,NULL,NULL),(9,23,47,'2024-04-19 02:47:39','2024-04-19 02:47:39'),(12,24,49,NULL,NULL),(13,24,52,NULL,NULL),(14,25,46,'2024-04-22 02:52:29','2024-04-22 02:52:29'),(16,21,78,NULL,NULL),(17,21,79,NULL,NULL),(18,21,80,NULL,NULL),(19,21,77,NULL,NULL);
/*!40000 ALTER TABLE `title_workers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_man` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_worker` tinyint(1) NOT NULL DEFAULT '0',
  `is_lookin` tinyint(1) NOT NULL DEFAULT '1',
  `is_message` tinyint(1) NOT NULL DEFAULT '1',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `is_ban` tinyint(1) NOT NULL DEFAULT '0',
  `is_new` tinyint(1) NOT NULL DEFAULT '1',
  `birthday` timestamp NULL DEFAULT NULL,
  `is_bd` tinyint(1) NOT NULL DEFAULT '0',
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pubpassword` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_manager` tinyint(1) NOT NULL DEFAULT '1',
  `subscribe_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subscribe` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Разработчик \"РЕКАМОРЕ\"','integralal@mail.ru',1,'2023-05-15 11:46:39','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG','jaNJKaLXZ9nUF0QYFovQtVrCM5GK1HFOq2FHvAxeE0YaET9teM60iZvF8WpR','2023-05-15 04:46:26','2024-04-27 12:11:11','+7 (999) 999-99-99','Иванов','Иван','Ашотавич',0,1,1,1,0,0,0,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'',0),(2,'Капитан Папай','papai@me.com',1,'2023-05-15 17:35:12','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG','dDqLZKr6qFLWSltwkXt809PxOENopFdrA67z8R5hR9zpn45TOMrDyEvIIyt4','2023-05-15 07:16:27','2023-11-23 03:48:05','+79859396788','Папайев','Папай','Тестович',0,1,0,1,0,0,0,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(3,'Архиватор РЕКАМОРЕ (не удалять)','archive@mail.ru',1,'2023-10-24 21:00:00','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-10-24 21:00:00','2023-11-23 03:48:05','45-45-45','Архиватор','Не удалять','Архивович',0,1,1,1,0,0,0,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(5,'Работодатель1','tester@mail.ru',0,'2023-09-25 12:03:52','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-09-25 04:04:00','2023-11-23 03:48:06','+71234567890','Familiya','Imya','Otchestvo',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(6,'tester2','tester2@mail.ru',0,'2023-09-25 12:03:51','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-09-25 04:12:52','2024-04-19 00:26:07','555555','Садырев','Кирилл','Валерьевич',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(7,'Проверка','integralal2@mail.ru',0,'2023-09-25 12:03:50','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-09-25 04:54:22','2023-11-23 03:48:07','4444444','Фамилия2','Имя2','Отчество2',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(13,'Сочи-круиз','integralal4@mail.ru',0,'2023-10-03 15:16:11','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-09-25 08:50:16','2023-11-23 03:48:08','3333333','Фамилия3','Имя3','Отчество3',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(16,'Москва-река ОАО','integralal5@mail.ru',0,'2023-09-25 09:04:48','$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-09-25 09:04:48','2023-11-23 03:48:09','22222222','Фамилия4','Имя4','Отчество4',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',0,'',0),(20,'Кирилл','spinach306@mail.ru',0,NULL,'$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG',NULL,'2023-10-23 03:05:43','2023-11-23 03:49:05','+79068899397','Садырев','Кирилл','Валерьевич',1,1,1,1,0,0,1,NULL,1,'basedata/JEzhi0qBKHMXFT7AMPjDrfYzs6HxHXDUhADlPywV.jpg','MTIzNDU2Nzg5MA==',1,'',0),(21,'Работодатель тест 9.11','employer@mail.ru',0,'2023-10-24 21:00:00','123123123',NULL,'2023-10-24 21:00:00','2023-11-23 03:48:10','454545','Фамилия','Имя','Отчество',0,1,1,1,0,0,1,'2023-10-24 21:00:00',0,NULL,'123123123',0,'',0),(24,'Дима Пользователь01','mtunik@nologostudio.ru',0,NULL,'$2y$10$8qxoGk4d022r432eBVwj2.SN2EDV/gg.YKO979IAJ4KITxnFSxvA2','vuT9sT1QLmiGOwXkyVfYaNTGYHsvR6sgmYMntiwGujU7Q4rONzucuWFy8HE9','2023-10-27 04:08:01','2023-11-23 03:48:11','45454545','Фамилия5','Имя5','Отчество5',0,1,1,1,0,0,1,NULL,0,NULL,'QWx0YXkxOTU5',0,'',0),(25,'Дима Китов 17.11','d.kitov@gmail.com',1,'2023-10-27 04:11:12','$2y$10$GaMa3Kw8fM.uZ3alZmrwcO/KSqjvY7mOCtXYYXcqGwUutUKzc.c8K',NULL,'2023-10-27 04:11:12','2023-11-23 03:48:36','+71234567890','Китов','Дима','Юрьевичь',1,1,1,1,0,0,0,NULL,0,NULL,'QWx0YXkxOTU5',1,'',0),(26,'Дима Китов','d.kito@gmail.com',0,NULL,'$2y$10$4I5CEKsup/zObofJ1qX.A.g.MoMmqqiM5oAYTlLCAKE9eJAgUrCIq','oS2obolEPfL371ykJ3f2PLhG4NTUkmfD99dGdMVFjih5QFtCCV3YWr6oqjdD','2023-10-27 04:14:11','2023-11-23 03:48:13','77777777','Фамилия6','Имя6','Отчество6',0,1,1,1,0,0,1,NULL,0,NULL,'QWx0YXkxOTU5',0,'',0),(32,'Иванов Иван Иванович','alarionov@nologostudio.ru',0,NULL,'1234567890',NULL,'2023-11-07 06:01:18','2023-11-23 03:48:13','8 800 000 01 02','Иванов','Иван','Иванович',1,1,1,1,0,0,1,NULL,1,'basedata/OR0UaSf8SWZ7oIEYGkkDN9YnU9eqIiI19pxaOreG.jpg',NULL,0,'',0),(34,'Трапов Илья Тестович','info@rekamore.su',0,NULL,'1234567890',NULL,'2023-11-16 03:38:44','2023-11-23 03:48:14','+71234567890','Трапов','Илья','Тестович',1,1,1,1,0,0,1,NULL,1,'basedata/HgDFRKS0upzx7drzuX0CRMOMHDGixVOPu9788aoB.png',NULL,0,'',0),(35,'Садырева Карина','karin.saddy@gmail.com',0,'2024-03-05 13:22:10','$2y$10$P/iNS/1DoCc0lmUBsgnzwuy6MToGSU3q3YiizxNopmYgpvNMMFeta',NULL,'2024-03-05 13:22:10','2024-03-05 13:22:10','7 (906) 889-93-97','Садырева','Карина','Глебовна',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'karin.saddy@gmail.com',0),(36,'Ларионов Андрей','AI45@mail.ru',0,'2024-03-11 08:57:40','$2y$10$qEblLsXMJmnNvS9sCgE2eODF7bkAVd.kodVQ4TpKEJSqAJmUXxb9.',NULL,'2024-03-11 08:57:40','2024-03-11 08:57:40','7 (445) 555-55-55','Ларионов','Андрей','Николаевич',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'AI45@mail.ru',0),(37,'Фамилия Имя','AI-new-era@mail.ru',0,'2024-03-11 08:59:37','$2y$10$UAYPpvcJl6Qe.FeDDxCLYeFs9AZsZRPhAz4Uv/vTwwMTGuG9UXHcO',NULL,'2024-03-11 08:59:37','2024-03-11 08:59:37','7 (444) 555-55-55','Фамилия','Имя','Отчество',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'AI-new-era@mail.ru',0),(38,'Ларионов Андрей','AI@mail.ru',0,'2024-03-11 09:00:54','$2y$10$Gj9aliWJSnZD0eoTBSHh.O9WJR3/OxJKlt2utBTLu5t4/R23XfWVm',NULL,'2024-03-11 09:00:54','2024-03-11 09:00:54','7 (445) 555-55-55','Ларионов','Андрей','Николаевич',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'AI@mail.ru',0),(39,'Шевченко Ольга','ok@bluewaveshipping.com',0,'2024-03-13 03:29:30','$2y$10$FS4GU0LFbnWj/x6e7OaWue5.qVtJRnCX3kQF0HqXaOdqg7aDulpKe',NULL,'2024-03-13 03:29:30','2024-03-13 03:29:30','7 (918) 850-46-26','Шевченко','Ольга','Викторовна',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'ok@bluewaveshipping.com',0),(40,'Ларионов Андрей','AI444555@mail.ru',0,'2024-03-14 00:00:39','$2y$10$Q7dMBI4CsSBGjtcE3d.vcuPauLCeBykKaH/mFXlcqv/pCBHEK5h7O',NULL,'2024-03-14 00:00:39','2024-03-14 00:00:39','7 (444) 555-55-55','Ларионов','Андрей','Николаевич',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'AI444555@mail.ru',0),(41,'Ларионов Андрей','It-first@mail.ru',0,'2024-03-14 00:01:59','$2y$10$U/9CIjY.8j8OMyguBQaCeeXAaVygfXIwa3pXF1F9ZANgk0M9rP6H.',NULL,'2024-03-14 00:01:59','2024-03-14 00:01:59','7 (444) 555-55-55','Ларионов','Андрей','Николаевич',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MA==',1,'It-first@mail.ru',0),(42,'Иванов Иван','kovae@yandex.ru',0,'2024-03-23 05:23:11','$2y$10$axFESUMwWjy2iFPjMdKHBuYs4uv6UhZTZBPgYH1D9Fej66XYAa/7G',NULL,'2024-03-23 05:23:11','2024-03-23 07:00:48','7 (999) 999-99-99','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'kovae@yandex.ru',0),(43,'Иванов Иван','androleus@yandex.ru',0,'2024-03-23 06:04:39','$2y$10$VXqThpXVQJL8uICS6WxV3OEBaRlBJDxI3cmeq7gq0DS2bbWCA/Tg2',NULL,'2024-03-23 06:04:39','2024-03-23 06:04:39','7 (999) 999-99-99','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'androleus@yandex.ru',0),(44,'Иванов Иван','androl@yandex.ru',0,'2024-03-23 06:23:56','$2y$10$IHeYyW9GBwFT.mY3crZ5aeMpIUCBmN8ToCxcdk0XxziFupC5Tyx7G',NULL,'2024-03-23 06:23:56','2024-03-23 06:23:56','7 (999) 999-99-99','Иванов','Иван','Ивановмч',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'androl@yandex.ru',0),(45,'Ив Ив','avdr@yandex.ru',0,'2024-03-23 06:28:06','$2y$10$3BqIrLaOYymEM0swBlDw0uJKeF3xCE7jIFCnayDLJzTIMc8MTXZ/O',NULL,'2024-03-23 06:28:06','2024-03-23 06:28:06','7 (999) 999-99-99','Ив','Ив','Ивыч',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'avdr@yandex.ru',0),(46,'Ианович Иван','kov@yandex.ru',0,'2024-03-23 06:34:12','$2y$10$/bLrD5VVNUmivVo8tK/d1.5luesL.fuUAy99oXFOj5gWBma.QYbg.',NULL,'2024-03-23 06:34:12','2024-03-23 06:34:12','7 (999) 999-99-99','Ианович','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'kov@yandex.ru',0),(47,'Иванов Иван','kove@yandex.ru',0,'2024-03-23 07:14:45','$2y$10$S4v2rEAcp0PTD8NGOcDUL.GJqJahcdOcDcUeOisueH9BhmDrML83S',NULL,'2024-03-23 07:14:45','2024-03-23 07:14:45','7 (961) 521-08-78','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'kove@yandex.ru',0),(48,'Иванов Ив','androleus@gmail.com',0,'2024-03-23 07:20:15','$2y$10$Ugmo6m4jc.H8CCOV81XlbOGlrxpWEH4G4iwSeagA91cDytSKB3Q96',NULL,'2024-03-23 07:20:15','2024-03-23 09:22:47','7 (961) 521-08-78','Иванов','Ив','Ивыч',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nw==',1,'androleus@gmail.com',0),(49,'ghjghj fjghjghj ghjghjghj','integralal145@mail.ru',0,NULL,'1234567890',NULL,'2024-03-23 09:05:26','2024-03-23 09:05:26','555555','ghjghj','fjghjghj','ghjghjghj',1,1,1,1,0,0,1,NULL,1,NULL,NULL,1,NULL,0),(50,'IШестаков Андрей','koval@yandex.ru',0,'2024-03-23 09:27:31','$2y$10$o5hAOHbEP3JmQ3OPhc3DpO7wI/bMe8ffWG9woOwCrZI4EhQKe7qYy',NULL,'2024-03-23 09:27:31','2024-03-23 09:27:31','7 (999) 999-99-99','IШестаков','Андрей','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg=',1,'koval@yandex.ru',0),(51,'... Ольга','osigarie@ansc.ru',0,'2024-03-25 06:19:55','$2y$10$vdt8HR4MhDF3Fjv3f.dOduQu8WxS5/QceoGowXwt4e/BiuYknAwSO',NULL,'2024-03-25 06:19:55','2024-03-25 06:19:55','7 (921) 470-00-71','...','Ольга','Владимировна',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'osigarie@ansc.ru',0),(52,'Степанов Владислав','v.a.stepanov@nologostudio.ru',0,'2024-03-25 06:41:29','$2y$10$Frhegg179FD/SJL7IxM/ueTBaC0Y.K3jn.a1di6KI36tf6A5UKN4q',NULL,'2024-03-25 06:41:29','2024-03-25 06:41:29','7 (996) 952-78-05','Степанов','Владислав','Андреевич',0,1,1,1,0,0,1,NULL,0,NULL,'QW1lZnVtNjM=',1,'v.a.stepanov@nologostudio.ru',0),(53,'Иванов Иван','dalmarin@aziaship.com',0,'2024-03-25 09:10:36','$2y$10$NAnllHtW3hEtQ/oWS62wouoZm63Ag6VWUd/.ljMx8r3RF31d16RpK',NULL,'2024-03-25 09:10:36','2024-03-25 09:10:36','7 (423) 241-34-66','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'dalmarin@aziaship.com',0),(54,'Иванов Иван','Irina.gornyak1@mail.ru',0,'2024-03-25 09:12:28','$2y$10$GkxhqMrBczcPTID4y6p13ewf3lITOnZ8AfmTW9eSMWQ8Xo1oHeoyC',NULL,'2024-03-25 09:12:28','2024-03-25 09:12:28','7 (999) 725-74-45','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'Irina.gornyak1@mail.ru',0),(55,'Иванов Иван','ikim@rocktree-emco.com',0,'2024-03-25 09:14:19','$2y$10$6kgTJoFVasrxxGtNsogd3OiuTE5Y75Vc7Nph1UaoONhLeEcZkJoyW',NULL,'2024-03-25 09:14:19','2024-03-25 09:14:19','7 (984) 180-02-72','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'ikim@rocktree-emco.com',0),(56,'Иванов Иван','crew@donmastershipping.ru',0,'2024-03-25 09:37:34','$2y$10$onRMLQg.Hv1hqJ23C5apOOCPqfsdljlE7eFHunCjP9XlJBR2fxN4C',NULL,'2024-03-25 09:37:34','2024-03-25 09:37:34','7 (863) 268-99-95','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'crew@donmastershipping.ru',0),(57,'Иванов Иван','rabota@ashipping.ru',0,'2024-03-25 09:39:05','$2y$10$FYfaNZ5cRVpaW7cw15pFL.HryyfmWorhQiFp2y2yRF8n0xW8HnFTG',NULL,'2024-03-25 09:39:05','2024-03-25 09:39:05','7 (981) 552-63-24','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'rabota@ashipping.ru',0),(58,'Иванов Иван','transflot37@mail.ru',0,'2024-03-25 09:44:17','$2y$10$gJHDuci0siJWZA6yw.JMZe/eONS6fTIbTQCo9.UHVxnolpCkqQlm.',NULL,'2024-03-25 09:44:17','2024-03-25 09:44:17','7 (920) 670-37-71','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'transflot37@mail.ru',0),(59,'Иванов Иван','m.slavinskaya@karelkamen.ru',0,'2024-03-25 09:46:50','$2y$10$N5Yx8luRK5hSBuGUfAvlGurdLH22a1/lQb6TMmHTGEXyCtRQwirIW',NULL,'2024-03-25 09:46:50','2024-03-25 09:46:50','7 (995) 506-07-57','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'m.slavinskaya@karelkamen.ru',0),(60,'Иванов Иван','flot-servis@list.ru',0,'2024-03-26 03:32:17','$2y$10$fi10wRWjJF7VKLixdjwc9e0ydeIJyyRW9yN6i4uZ9g0eY085nXQ5.',NULL,'2024-03-26 03:32:17','2024-03-26 03:32:17','7 (905) 011-38-50','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'flot-servis@list.ru',0),(61,'Иванов Иван','5086060@mail.ru',0,'2024-03-26 03:40:52','$2y$10$JQtwjUQhdUhqTIZnrVD/sOtMpVoyyGtT5QkX7vRp4zp85cEF9/Usq',NULL,'2024-03-26 03:40:52','2024-03-26 03:40:52','7 (916) 797-01-76','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'5086060@mail.ru',0),(62,'Иванов Иван','info@aztf.ru',0,'2024-03-26 03:49:57','$2y$10$bG.V7koA99LTMz5OBFIbC.yuXaHp8.F5.ZTBJvBxg1xaV/RX13oE2',NULL,'2024-03-26 03:49:57','2024-03-26 03:49:57','7 (918) 595-08-08','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'info@aztf.ru',0),(63,'Иванов Иван','okrmt@yandex.ru',0,'2024-03-26 03:52:15','$2y$10$0hplA7n2P0DmcVoth/yLi.5Js8nRG8HM3kQn6VDAUU8KPSe4qBVdC',NULL,'2024-03-26 03:52:15','2024-03-26 03:52:15','7 (863) 309-32-50','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'okrmt@yandex.ru',0),(64,'Иванов Иван','donneftetrans@gmail.com',0,'2024-03-26 03:58:26','$2y$10$yq4YQnr576.GFbjYd5iTdOHoHi4MaQ5Dhewy16NhyD7qYbNaRdJTW',NULL,'2024-03-26 03:58:26','2024-03-26 03:58:26','7 (988) 563-10-10','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'donneftetrans@gmail.com',0),(65,'Иванов Иван','hr@doninturflot.com',0,'2024-03-26 04:01:11','$2y$10$ezyFhIKyYtYz5MRwK7RpSOrj/Jk8MHrwKAgtaU1GkWdw5MygHMn/q',NULL,'2024-03-26 04:01:11','2024-03-26 04:01:11','7 (918) 567-90-22','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'hr@doninturflot.com',0),(67,'Иванов Иван','andr@yandex.ru',0,'2024-03-27 12:54:21','$2y$10$RTsnXqDUZOZgNQmY6dZhTOL/mVLh5qshqHL9cd0PiEhqMnGtIN.OS',NULL,'2024-03-27 12:54:21','2024-03-27 12:54:21','7 (999) 999-99-99','Иванов','Иван','Бонифатьевич',0,1,1,1,0,0,1,NULL,0,NULL,'QTIxMTBrMjQh',1,'andr@yandex.ru',0),(68,'Иванов Иван','Vholodnova@mosrp.ru',0,'2024-03-28 05:56:42','$2y$10$DZA.vSEtnkwQSbksRHn5vuQWgBx6uTUDsNRbhrjA0mWYra0DBAIN.',NULL,'2024-03-28 05:56:42','2024-03-28 05:56:42','7 (916) 851-34-80','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'Vholodnova@mosrp.ru',0),(69,'Иванов Иван','crew@phoenixmanagement.ru',0,'2024-03-28 05:58:43','$2y$10$k3jcTbBIDZo.aAvpMguLnObXI97IpsOsIeK7FiasPJGUqzaF2dicG',NULL,'2024-03-28 05:58:43','2024-03-28 05:58:43','7 (812) 332-13-45','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'crew@phoenixmanagement.ru',0),(70,'Иванов Иван','sinyaeva-nok@mail.ru',0,'2024-03-28 06:00:48','$2y$10$Exu1PZnIEzFDNjvBa2rXB.SbSs7fCFRyHQqgUyO5uPadnIuFk7o4S',NULL,'2024-03-28 06:00:48','2024-03-28 06:00:48','7 (911) 740-02-32','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'sinyaeva-nok@mail.ru',0),(71,'Иванов Иван','info@sea-and-river.com',0,'2024-03-29 07:05:06','$2y$10$43vtyUtgz4UKtClkHEvsR.r6UZfNdnIvDmWOwwz3O88bojlY1iQm.',NULL,'2024-03-29 07:05:06','2024-03-29 07:05:06','7 (921) 939-49-86','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'info@sea-and-river.com',0),(72,'Иванов Иван','crew@i-muromets.ru',0,'2024-03-29 07:07:57','$2y$10$5OYF4qZmJO2Avlc41Ilc.Ov7COHKEiixCHaVB5I0GYevwYYfMd6ia',NULL,'2024-03-29 07:07:57','2024-03-29 07:07:57','7 (930) 665-22-10','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'crew@i-muromets.ru',0),(73,'Иванов Иван','kindeeva.sg@ptransco.ru',0,'2024-03-29 07:09:42','$2y$10$w62wyXwY39da0PHwYIX8z.eMAWzFVsxQeawHpHQ4K4/68kLzt2Y8a',NULL,'2024-03-29 07:09:42','2024-03-29 07:09:42','7 (921) 064-91-81','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'kindeeva.sg@ptransco.ru',0),(74,'Иванов Иван','office@hmtp.ru',0,'2024-03-29 07:11:28','$2y$10$Py8LlmKaDFytt4Rwj8o14OUqus7097aKebQYycW.6hKIyRMaM.N2O',NULL,'2024-03-29 07:11:28','2024-03-29 07:11:28','7 (905) 975-51-71','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'office@hmtp.ru',0),(75,'Иванов Иван','akros-kadr@norebo.com',0,'2024-03-29 07:12:55','$2y$10$rfti1wNZgYEeJpMKjlZx1Op/3v6UWhFwT/VNKrChRNPjP15Z0m33u',NULL,'2024-03-29 07:12:56','2024-03-29 07:12:56','7 (984) 160-18-63','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'akros-kadr@norebo.com',0),(76,'Иванов Иван','apiskareva@vodohod.ru',0,'2024-03-29 07:16:30','$2y$10$uwtRQi29m6g5lLO60iIicO8vO12HTmNF8m.YBjOABrqauva2VpfZi',NULL,'2024-03-29 07:16:30','2024-03-29 07:16:30','7 (916) 433-94-51','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'apiskareva@vodohod.ru',0),(77,'Иванов Иван','info@polluks-star.com',0,'2024-03-29 07:20:07','$2y$10$d3Vyuz1b5f9zPb43kSHfdurdMKd0YjBrwFF86eLSCWN2K9PKkdCuy',NULL,'2024-03-29 07:20:07','2024-03-29 07:20:07','7 (911) 402-34-20','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'info@polluks-star.com',0),(78,'Иванов Иван','figurina@aspol-line.com',0,'2024-03-29 07:31:26','$2y$10$il6bMOku4HmfiXIpmAclnuEGdGdOlHzWIYbiDG11EZQMIOmAhdAKG',NULL,'2024-03-29 07:31:26','2024-03-29 07:31:26','7 (911) 208-03-63','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'figurina@aspol-line.com',0),(79,'Иванов Иван','bordunova_y@aston-fleet.com',0,'2024-03-29 07:41:47','$2y$10$aLM13SN41BrDy7mBOTpIuu3Ag3bPUNvJsRpIaW0vUxxrzSZEWB55O',NULL,'2024-03-29 07:41:47','2024-03-29 07:41:47','7 (863) 261-81-32','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'bordunova_y@aston-fleet.com',0),(80,'Иванов Иван','crew@pegasusship.eu',0,'2024-03-29 07:44:03','$2y$10$lnbb2OOQdY2MFdI3Nx5u.u0/XCmTQFJZaWCtW9.FsZN3xp49UsnDm',NULL,'2024-03-29 07:44:03','2024-03-29 07:44:03','7 (812) 309-81-65','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'crew@pegasusship.eu',0),(81,'Иванов Иван','kuznetsova@midvolga.com',0,'2024-03-29 07:45:51','$2y$10$7vl9YKO6crnSIPB.AlCOJOQrwvfk9WO91caSI9RdVYLcqmyXgZCAq',NULL,'2024-03-29 07:45:51','2024-03-29 07:45:51','7 (926) 316-15-90','Иванов','Иван','Иванович',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'kuznetsova@midvolga.com',0),(82,'Иванов Иван','kovee@yandex.ru',0,'2024-03-30 04:59:15','$2y$10$EVV5IFO8mVQnsxT9NJ90aO10J4C.DpJ2GSiByQ3K93FU9sRPwR7.m',NULL,'2024-03-30 04:59:15','2024-03-30 04:59:15','7 (999) 999-99-98','Иванов','Иван','Бонифатьевич',0,1,1,1,0,0,1,NULL,0,NULL,'QTIxMTBrMjQh',1,'kovee@yandex.ru',0),(83,'Фамилия123 итьтиь','ip-spec123@mail.ru',0,'2024-03-31 08:27:03','$2y$10$1SRxK6Uda/ZJuQIh/GAp8u.Uz8hB1oX6DCvDFFZb45LkcA2tEWjMi',NULL,'2024-03-31 08:27:03','2024-03-31 08:27:03','7 (445) 555-55-55','Фамилия123','итьтиь','ьитьитьить',0,1,1,1,0,0,1,NULL,0,NULL,'UFdEMTIzNDU2Nzg5MCE=',1,'ip-spec123@mail.ru',0),(84,'Неизвестно Неизвестно','c_crew@flothr.ru',0,'2024-04-01 04:04:10','$2y$10$.GfoHa3vaaxQ6rlUsV/Eq.6GCTVYCarqhBLwAI0HqFPUHiFaU.EIi',NULL,'2024-04-01 04:04:10','2024-04-01 04:04:10','7 (906) 889-93-97','Неизвестно','Неизвестно',NULL,0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'c_crew@flothr.ru',0),(85,'Тест123 Андрей123','Man123@mail.ru',0,'2024-04-11 11:39:39','$2y$10$GxLiT9jFcCeNx5oveatPMe7SFy8rRvDDTqRGMD24j3UvbHo6nHNTC',NULL,'2024-04-11 11:39:39','2024-04-11 11:39:39','7 (555) 555-55-55','Тест123','Андрей123','Отчество123',1,1,1,1,0,0,1,NULL,0,NULL,'UFdEMTIzNDU2IQ==',1,'Man123@mail.ru',0),(86,'Вязьмина Светлана','svyaz@nologostudio.ru',0,'2024-04-11 11:41:30','$2y$10$9wh3PsEJ9ap.sYZI1cbxUuj1RD4FseNLPaaHNj58jpZ9U.JJOjciK',NULL,'2024-04-11 11:41:30','2024-04-24 11:27:36','7 (123) 456-78-90','Якубеня','Юлия','Михайловна',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2',1,'svyaz@nologostudio.ru',0),(87,'Фамилия123 Имя123','i23@mail.com',0,'2024-04-11 11:42:30','$2y$10$P7Ujb9MY8qluttuMyrUSEu.762yckjH2RIPuWmq.UMTzeIAX.N9zW',NULL,'2024-04-11 11:42:30','2024-04-11 11:42:30','7 (445) 555-55-55','Фамилия123','Имя123','Отчество123',0,1,1,1,0,0,1,NULL,0,NULL,'UFdEMTIzNDU2IQ==',1,'i23@mail.com',0),(88,'Иванов Иван','kok@yandex.ru',0,'2024-04-12 07:51:55','$2y$10$.8muochjecFhKeG3C2jpR.HfHK2K1FmFQzgWionpKPq2UgUBA5xRG',NULL,'2024-04-12 07:51:55','2024-04-12 07:51:55','7 (998) 888-88-88','Иванов','Иван','Ашотавич',1,1,1,1,0,0,1,NULL,0,NULL,'QTEyMzQ1ayE=',1,'kok@yandex.ru',0),(89,'Работников Работник','worker45@mail.ru',0,'2024-04-19 02:47:27','$2y$10$QjSkID0fNaFuBgwreElyPeKv0scNh1ODzsIdMQ0Xx1RfOGJkaYFKm',NULL,'2024-04-19 02:47:27','2024-04-19 02:47:27','7 (555) 555-55-55','Работников','Работник','Работникович',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2Nzg5MFB3ZCE=',1,'worker45@mail.ru',0),(90,'Фамилия Имя','it45-123@mail.ru',0,'2024-04-19 11:51:36','$2y$10$hWT4E7Kh73ZiLJfkO8HO4.nKVtOllY4Q.hGHi6X8otdQP7jQ52Pba',NULL,'2024-04-19 11:51:36','2024-04-22 02:35:46','7 (555) 555-55-55','Огуречкин','Василий','Остапович',1,1,1,1,0,0,1,NULL,0,NULL,'UFdEMTIzNDU2Nzg5MCE=',1,'it45-123@mail.ru',0),(91,'Христорождественская Александра','sv@nologostudio.ru',0,'2024-04-21 13:23:25','$2y$10$BE704xjkJpSytqU9J2vufOOx3Mc0XC4ku/anqXang.WRbENxgOL7.',NULL,'2024-04-21 13:23:25','2024-04-27 11:43:17',NULL,'Христорождественская','Александра',NULL,0,1,0,0,0,0,1,NULL,0,NULL,'MTIzNDU2',1,'sv@nologostudio.ru',0),(92,'Тестовая Светлана','111@sv.ru',0,'2024-04-21 13:43:13','$2y$10$N8FVHxNUk6Rqr9J8Y/4.s.szDqRhSKTpMhTqzzGPhc95uviCE1kwm',NULL,'2024-04-21 13:43:13','2024-04-21 13:43:13',NULL,'Тестовая','Светлана',NULL,1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2',1,'111@sv.ru',0),(93,'Тестовая Светлана','1234567890mail@sv.ru',0,'2024-04-22 02:52:29','$2y$10$U3UFIJG9QtkfeuIAjpzkA.1jyjHvZHLiSqV97KAQqCb0Zgt8unkKS',NULL,'2024-04-22 02:52:29','2024-04-22 02:52:29','7 (111) 111-11-11','Тестовая','Светлана','Владимировна',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU2',1,'1234567890mail@sv.ru',0),(94,'Садырев Кирилл','o.vladimirovna@flothr.ru',0,'2024-04-22 12:34:58','$2y$10$K.uIps2UfNDMCyxit2SmKuAuBUEkZGbcOnkkSGvOC.89BED72Zazy',NULL,'2024-04-22 12:34:58','2024-04-22 13:40:58','7 (906) 889-93-97','Садырев','Кирилл','Валерьевич',1,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'o.vladimirovna@flothr.ru',0),(95,'Садырев Кирилл','crew_kma@mail.ru',0,'2024-04-22 12:45:51','$2y$10$wlxC/uEWocyU.1K6I8VmSeMhsQsIt7lTD1AwqExVNK4L.aNOONT62',NULL,'2024-04-22 12:45:51','2024-04-22 12:45:51','7 (906) 889-93-97','Садырев','Кирилл','Валерьевич',0,1,1,1,0,0,1,NULL,0,NULL,'MTIzNDU1NDMyMQ==',1,'crew_kma@mail.ru',0);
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

-- Dump completed on 2024-04-30 15:52:53
