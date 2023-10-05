-- --------------------------------------------------------
-- Хост:                         127.0.0.1
-- Версия сервера:               8.0.30 - MySQL Community Server - GPL
-- Операционная система:         Win64
-- HeidiSQL Версия:              12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Дамп структуры для таблица laravel_rekamore.ad_employers
CREATE TABLE IF NOT EXISTS `ad_employers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint NOT NULL,
  `category_id` int NOT NULL DEFAULT '1',
  `telephone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `active_is` tinyint(1) NOT NULL DEFAULT '1',
  `sroch_vacancy` tinyint(1) NOT NULL DEFAULT '0',
  `favorite_vacancy` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не задан',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.ad_employers: ~7 rows (приблизительно)
DELETE FROM `ad_employers`;
INSERT INTO `ad_employers` (`id`, `name`, `employer_id`, `category_id`, `telephone`, `email`, `salary`, `text`, `city`, `sort`, `created_at`, `updated_at`, `is_remove`, `active_is`, `sroch_vacancy`, `favorite_vacancy`, `status`) VALUES
	(1, 'Морская служба в Каспии', 3, 1, '11-11-11', 'test@mail.ru', '250000', 'Хорошая работа', 'Астрахань', 1, '2023-09-06 13:56:42', '2023-09-06 13:56:44', 0, 1, 0, 0, 'Не задан'),
	(5, 'Владивосток-работа', 1, 1, '55555', 'r@r.ru', '120000', 'Работа', 'Владивосток', 1, '2023-10-03 15:40:36', '2023-10-03 15:40:37', 0, 1, 0, 0, 'Не задан'),
	(6, 'Работа в майами', 5, 1, '454545', 'rus@rus.ru', '550000', 'Работа', 'Майами', 1, '2023-10-03 13:10:38', '2023-10-03 13:10:39', 0, 1, 0, 0, 'Не задан'),
	(7, 'Работа в майами (помощь)', 5, 1, '454545', 'mayamy@gmail.com', '250000', 'Работа на торговом судне', 'Mayami', 1, '2023-10-03 13:12:18', '2023-10-03 13:12:19', 0, 1, 0, 1, 'Закрыта'),
	(8, 'Работа в сочи1', 6, 1, '333333', 'sochi@mail.ru', '150000', 'Работа на курорте', 'Сочи', 1, '2023-10-03 13:13:27', '2023-10-05 07:35:54', 0, 1, 1, 1, 'Открыта'),
	(9, 'Работа в сочи (подработка)', 6, 1, '555555', 'sochi2@mail.ru', '100000', 'Подработка в Сочи', 'Сочи', 1, '2023-10-03 13:14:21', '2023-10-03 13:14:22', 0, 1, 0, 0, 'Не задан'),
	(10, 'Мурманск-служба', 7, 1, '111111', 'mr@mail.ru', '170000', 'Служба в Северном Флоте', 'Мурманск, Архангельск', 1, '2023-10-03 13:15:40', '2023-10-03 13:15:41', 0, 1, 1, 1, 'Не задан');

-- Дамп структуры для таблица laravel_rekamore.ad_jobs
CREATE TABLE IF NOT EXISTS `ad_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ad_employer_id` bigint unsigned DEFAULT NULL,
  `job_title_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `key_ad_employer_id` (`ad_employer_id`),
  KEY `key_job_title_id` (`job_title_id`),
  CONSTRAINT `key_ad_employer_id` FOREIGN KEY (`ad_employer_id`) REFERENCES `ad_employers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `key_job_title_id` FOREIGN KEY (`job_title_id`) REFERENCES `job_titles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.ad_jobs: ~13 rows (приблизительно)
DELETE FROM `ad_jobs`;
INSERT INTO `ad_jobs` (`id`, `created_at`, `updated_at`, `ad_employer_id`, `job_title_id`) VALUES
	(1, '2023-09-06 15:16:08', '2023-09-06 15:16:10', 1, 1),
	(2, '2023-09-06 15:16:42', '2023-09-06 15:16:41', 1, 2),
	(3, '2023-09-06 15:47:08', '2023-09-06 15:47:09', 1, 3),
	(7, '2023-10-03 12:52:34', '2023-10-03 12:52:35', 5, 2),
	(8, '2023-10-03 13:16:07', '2023-10-03 13:16:08', 6, 7),
	(9, '2023-10-03 13:16:27', '2023-10-03 13:16:27', 6, 2),
	(10, '2023-10-03 13:16:40', '2023-10-03 13:16:41', 7, 1),
	(11, '2023-10-03 13:16:55', '2023-10-03 13:16:56', 7, 3),
	(14, '2023-10-03 13:17:56', '2023-10-03 13:17:56', 9, 2),
	(15, '2023-10-03 13:18:38', '2023-10-03 13:18:38', 10, 1),
	(18, '2023-10-05 14:41:23', NULL, 8, 7),
	(19, NULL, NULL, 8, 4),
	(20, NULL, NULL, 8, 5);

-- Дамп структуры для таблица laravel_rekamore.ad_responses
CREATE TABLE IF NOT EXISTS `ad_responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `message_id` bigint NOT NULL,
  `ad_employer_id` bigint NOT NULL,
  `job_title_id` bigint NOT NULL,
  `flag` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.ad_responses: ~0 rows (приблизительно)
DELETE FROM `ad_responses`;
INSERT INTO `ad_responses` (`id`, `message_id`, `ad_employer_id`, `job_title_id`, `flag`, `created_at`, `updated_at`) VALUES
	(1, 2, 1, 1, 1, '2023-09-06 16:40:59', '2023-09-06 16:41:01');

-- Дамп структуры для таблица laravel_rekamore.answers
CREATE TABLE IF NOT EXISTS `answers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employer_id` bigint NOT NULL,
  `plus` int NOT NULL DEFAULT '0',
  `minus` int NOT NULL DEFAULT '0',
  `rate` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_moderate` tinyint(1) NOT NULL DEFAULT '0',
  `user_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.answers: ~2 rows (приблизительно)
DELETE FROM `answers`;
INSERT INTO `answers` (`id`, `employer_id`, `plus`, `minus`, `rate`, `title`, `text`, `is_moderate`, `user_id`, `created_at`, `updated_at`) VALUES
	(1, 3, 0, 0, NULL, 'Это нечто!', 'Самый замечательный работодатель', 1, 2, '2023-09-07 16:12:40', '2023-09-07 09:59:35'),
	(2, 3, 0, 0, NULL, 'Не согласен ', 'Много проблем у данного работодателя, задержки с зп. Читал в интернете много про эту компанию. Скажу, что люди говорят не просто так, а потому что какие-то долговые обязательства огромные у данной компании. Не платит зарплату работникам.', 0, 1, '2023-09-07 16:13:32', '2023-09-07 09:59:36');

-- Дамп структуры для таблица laravel_rekamore.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.categories: ~4 rows (приблизительно)
DELETE FROM `categories`;
INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`, `is_remove`) VALUES
	(1, 'Река', '2023-05-26 07:48:31', '2023-05-26 07:48:31', 0),
	(2, 'Море', '2023-05-26 07:48:48', '2023-05-26 07:48:48', 0),
	(3, 'Река-море', '2023-05-26 07:49:08', '2023-05-26 07:49:08', 0),
	(4, 'Не указано', '2023-05-26 07:49:28', '2023-05-26 07:49:28', 0),
	(6, '123', '2023-09-07 10:21:59', '2023-09-07 10:23:03', 1);

-- Дамп структуры для таблица laravel_rekamore.category_emps
CREATE TABLE IF NOT EXISTS `category_emps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.category_emps: ~5 rows (приблизительно)
DELETE FROM `category_emps`;
INSERT INTO `category_emps` (`id`, `name`, `is_remove`, `created_at`, `updated_at`) VALUES
	(1, 'Не определен', 0, '2023-10-02 11:03:38', '2023-10-02 11:03:38'),
	(2, 'Оплатили', 0, '2023-10-02 11:04:03', '2023-10-02 11:04:03'),
	(3, 'Согласование', 0, '2023-10-02 11:04:16', '2023-10-02 11:04:16'),
	(4, 'Не оплачен', 0, '2023-10-02 11:04:32', '2023-10-02 11:04:32'),
	(5, 'Тест2', 1, '2023-10-02 11:04:41', '2023-10-02 11:04:51');

-- Дамп структуры для таблица laravel_rekamore.companies
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fio_director` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vkontact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `time_mess` int NOT NULL DEFAULT '5',
  `time_resume` int NOT NULL DEFAULT '30',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.companies: ~1 rows (приблизительно)
DELETE FROM `companies`;
INSERT INTO `companies` (`id`, `name`, `address`, `fio_director`, `email`, `telephone`, `site`, `telegram`, `vkontact`, `logo`, `image`, `map`, `text`, `created_at`, `updated_at`, `time_mess`, `time_resume`) VALUES
	(1, 'ООО Рекаморе', 'Адрес', 'Директор компании1', 'admin@mail.ru', '54-44-21', NULL, 'https://t.me/rekamore_su', 'https://vk.com/rekamore_su', 'config/2oax4SNTDSxJfd69yM93KzuO1H5Els6YddufYGb9.jpg', 'config/y2uSVTkthMV8gPAq2RRQMXbDJsQqpiSutCkbLRKM.jpg', NULL, 'Веселая компашка', '2023-05-23 09:44:11', '2023-09-21 09:29:40', 5, 120);

-- Дамп структуры для таблица laravel_rekamore.contacts
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_email` tinyint(1) NOT NULL DEFAULT '0',
  `employer_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.contacts: ~0 rows (приблизительно)
DELETE FROM `contacts`;

-- Дамп структуры для таблица laravel_rekamore.dop_info
CREATE TABLE IF NOT EXISTS `dop_info` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `infoblok_id` bigint unsigned DEFAULT NULL,
  `worker_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `key_infoblok_id` (`infoblok_id`),
  KEY `key_worker_id` (`worker_id`),
  CONSTRAINT `key_infoblok_id` FOREIGN KEY (`infoblok_id`) REFERENCES `infobloks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `key_worker_id` FOREIGN KEY (`worker_id`) REFERENCES `Workers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.dop_info: ~0 rows (приблизительно)
DELETE FROM `dop_info`;

-- Дамп структуры для таблица laravel_rekamore.education
CREATE TABLE IF NOT EXISTS `education` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.education: ~7 rows (приблизительно)
DELETE FROM `education`;
INSERT INTO `education` (`id`, `name`, `is_remove`, `created_at`, `updated_at`) VALUES
	(1, 'Не указано', 0, '2023-10-03 09:23:50', '2023-10-03 09:23:50'),
	(2, 'Неполное среднее', 0, '2023-10-03 09:24:06', '2023-10-03 09:24:06'),
	(3, 'Среднее', 0, '2023-10-03 09:24:14', '2023-10-03 09:24:14'),
	(4, 'Средне-специальное', 0, '2023-10-03 09:24:23', '2023-10-03 09:24:23'),
	(5, 'Высшее', 0, '2023-10-03 09:24:31', '2023-10-03 09:24:31'),
	(6, 'Академическое', 0, '2023-10-03 09:24:43', '2023-10-03 09:24:43'),
	(7, 'Тест2', 1, '2023-10-03 09:24:55', '2023-10-03 09:25:07');

-- Дамп структуры для таблица laravel_rekamore.employers
CREATE TABLE IF NOT EXISTS `employers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `name_company` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rate` double(8,2) NOT NULL DEFAULT '0.00',
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coord` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `status_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `oficial_status` tinyint(1) NOT NULL DEFAULT '0',
  `social_is` tinyint(1) NOT NULL DEFAULT '0',
  `sending_is` tinyint(1) NOT NULL DEFAULT '0',
  `comment_admin` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не определен',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.employers: ~5 rows (приблизительно)
DELETE FROM `employers`;
INSERT INTO `employers` (`id`, `user_id`, `name_company`, `telephone`, `email`, `logo`, `rate`, `text`, `city`, `sort`, `created_at`, `updated_at`, `address`, `map`, `site`, `coord`, `is_remove`, `status_hidden`, `oficial_status`, `social_is`, `sending_is`, `comment_admin`, `category`) VALUES
	(1, 1, 'REKAMORE.SU', '+79131340942', 'integralal@mail.ru', NULL, 0.00, NULL, NULL, 1, '2023-05-24 17:12:24', '2023-09-20 11:07:02', NULL, NULL, NULL, NULL, 0, 0, 1, 1, 1, 'Администрация сайта', 'Не определен'),
	(3, 3, 'БалтФлот ООО', '51-77-89', NULL, 'employer/3/C5KHTn9yNRsvcNTrBT0KUy9TKblAoiMAwuN7SF1y.jpg', 0.00, 'описание балтфлота.', NULL, 1, '2023-09-06 13:43:53', '2023-10-03 10:37:40', 'г.Кронштат', NULL, 'https://balt-flot.ru', NULL, 0, 0, 1, 1, 1, '123', 'Оплатили'),
	(5, 12, 'Майами торговый флот', '+1(923)545-34-32', 'usa-mayami@gmail.com', NULL, 0.00, 'описание', 'Майами, США', 1, '2023-10-03 13:00:10', '2023-10-03 13:00:11', 'г.Майами', NULL, NULL, NULL, 0, 0, 0, 0, 0, NULL, 'Не определен'),
	(6, 13, 'Сочи-инвест', '+7(913)-255-23-15', 'sochi@mail.ru', NULL, 0.00, 'описание', 'Сочи', 1, '2023-10-03 13:04:00', '2023-10-03 13:04:02', 'Россия, Сочи', NULL, NULL, NULL, 0, 0, 1, 1, 1, NULL, 'Не определен'),
	(7, 16, '"Мурманск" ОАО', '45-45-45', NULL, NULL, 0.00, 'тест', 'Мурманск', 1, '2023-10-03 13:03:14', '2023-10-03 10:45:15', 'Россия, г.Мурманск', NULL, 'https://link.ru', NULL, 0, 0, 0, 0, 1, NULL, 'Согласование');

-- Дамп структуры для таблица laravel_rekamore.employers_mains
CREATE TABLE IF NOT EXISTS `employers_mains` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint NOT NULL,
  `sort` int NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.employers_mains: ~8 rows (приблизительно)
DELETE FROM `employers_mains`;
INSERT INTO `employers_mains` (`id`, `name`, `employer_id`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 'Пункт 1', 1, 120, '2023-09-11 05:14:41', '2023-09-19 09:46:53'),
	(2, 'Пункт 2', 3, 100, '2023-09-11 05:14:41', '2023-09-19 09:46:40'),
	(3, 'Пункт 3', 2, 110, '2023-09-11 05:14:41', '2023-09-19 09:46:47'),
	(4, 'Пункт 4', 0, 130, '2023-09-11 05:14:41', '2023-09-11 05:14:41'),
	(5, 'Пункт 5', 0, 140, '2023-09-11 05:14:41', '2023-09-11 05:14:41'),
	(6, 'Пункт 6', 0, 150, '2023-09-11 05:14:41', '2023-09-11 05:14:41'),
	(7, 'Пункт 7', 0, 160, '2023-09-11 05:14:41', '2023-09-11 05:14:41'),
	(8, 'Пункт 8', 0, 190, '2023-09-11 05:14:41', '2023-09-11 07:41:55');

-- Дамп структуры для таблица laravel_rekamore.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.failed_jobs: ~0 rows (приблизительно)
DELETE FROM `failed_jobs`;

-- Дамп структуры для таблица laravel_rekamore.flots
CREATE TABLE IF NOT EXISTS `flots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.flots: ~0 rows (приблизительно)
DELETE FROM `flots`;

-- Дамп структуры для таблица laravel_rekamore.group_users
CREATE TABLE IF NOT EXISTS `group_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint NOT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.group_users: ~5 rows (приблизительно)
DELETE FROM `group_users`;
INSERT INTO `group_users` (`id`, `name_group`, `created_at`, `updated_at`, `user_id`, `is_remove`) VALUES
	(1, 'Администраторы', '2023-09-06 11:23:13', '2023-09-06 11:23:13', 1, 0),
	(2, 'Белые воротнички', '2023-09-06 11:27:06', '2023-09-07 11:00:01', 1, 0),
	(3, 'Руководящие', '2023-09-06 11:27:30', '2023-09-07 03:54:45', 1, 0),
	(4, 'Группа1', '2023-09-08 10:53:05', '2023-09-08 10:53:05', 1, 0),
	(5, 'Группа2', '2023-09-08 11:01:01', '2023-09-08 11:01:01', 1, 0);

-- Дамп структуры для таблица laravel_rekamore.group_works
CREATE TABLE IF NOT EXISTS `group_works` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_user_id` bigint NOT NULL,
  `user_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.group_works: ~7 rows (приблизительно)
DELETE FROM `group_works`;
INSERT INTO `group_works` (`id`, `group_user_id`, `user_id`, `created_at`, `updated_at`, `is_remove`) VALUES
	(1, 3, 1, NULL, NULL, 0),
	(2, 3, 2, NULL, NULL, 0),
	(3, 3, 3, NULL, NULL, 0),
	(4, 2, 1, NULL, NULL, 0),
	(5, 2, 2, NULL, NULL, 0),
	(6, 2, 4, NULL, NULL, 0),
	(7, 4, 4, NULL, NULL, 0),
	(8, 5, 2, '2023-09-08 11:01:01', '2023-09-08 11:01:01', 0);

-- Дамп структуры для таблица laravel_rekamore.header_footers
CREATE TABLE IF NOT EXISTS `header_footers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code_id` bigint NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header` tinyint(1) NOT NULL DEFAULT '1',
  `sort` int NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.header_footers: ~6 rows (приблизительно)
DELETE FROM `header_footers`;
INSERT INTO `header_footers` (`id`, `name`, `link`, `code_id`, `category`, `header`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 'Пункт1', 'http://link', 0, NULL, 1, 100, '2023-09-14 09:04:41', '2023-09-14 09:31:47'),
	(2, 'ШапкаПункт2', 'http://link2', 1, NULL, 1, 100, '2023-09-14 09:06:28', '2023-09-14 09:31:52'),
	(3, 'ФутерПункт1', 'http://link3', 0, NULL, 0, 130, '2023-09-14 09:29:52', '2023-09-14 09:34:16'),
	(4, 'ШапкаПункт3', 'http://link4', 0, NULL, 1, 100, '2023-09-14 09:30:57', '2023-09-14 09:30:57'),
	(5, 'ШапкаПункт4', 'http://link5', 0, NULL, 1, 100, '2023-09-14 09:31:39', '2023-09-14 09:31:39'),
	(7, 'Пункт-о-компании', '/company/', 0, NULL, 0, 100, '2023-09-21 09:48:06', '2023-09-21 09:48:06');

-- Дамп структуры для таблица laravel_rekamore.infobloks
CREATE TABLE IF NOT EXISTS `infobloks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sort` int NOT NULL DEFAULT '100',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.infobloks: ~8 rows (приблизительно)
DELETE FROM `infobloks`;
INSERT INTO `infobloks` (`id`, `name`, `is_remove`, `created_at`, `updated_at`, `sort`) VALUES
	(1, 'Заграничный паспорт', 0, '2023-09-08 08:46:56', '2023-09-08 08:46:56', 100),
	(2, 'МК', 0, '2023-09-08 08:47:21', '2023-09-08 08:47:21', 100),
	(3, 'ВВП', 0, '2023-09-08 08:47:31', '2023-09-08 08:47:31', 100),
	(4, 'УЛМ', 0, '2023-09-08 08:47:48', '2023-09-08 08:47:48', 100),
	(5, 'Речной диплом', 0, '2023-09-08 08:47:59', '2023-09-08 08:47:59', 100),
	(6, 'Морской диплом', 0, '2023-09-08 08:48:11', '2023-09-08 08:48:11', 100),
	(7, 'МПСС72', 0, '2023-09-08 08:48:25', '2023-09-08 08:48:25', 100),
	(8, 'ГМССБ', 0, '2023-09-08 08:48:42', '2023-09-08 08:48:42', 100),
	(9, 'Образование танкерное', 0, '2023-09-08 08:49:15', '2023-09-08 08:49:15', 100),
	(10, 'тест2', 1, '2023-09-08 08:49:25', '2023-09-08 08:50:09', 100);

-- Дамп структуры для таблица laravel_rekamore.job_titles
CREATE TABLE IF NOT EXISTS `job_titles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `parent_id` int NOT NULL DEFAULT '0',
  `sort` int NOT NULL DEFAULT '100',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.job_titles: ~6 rows (приблизительно)
DELETE FROM `job_titles`;
INSERT INTO `job_titles` (`id`, `name`, `created_at`, `updated_at`, `is_remove`, `parent_id`, `sort`) VALUES
	(1, 'Матрос', '2023-09-06 14:19:53', '2023-09-06 14:19:54', 0, 0, 100),
	(2, 'Мичман', '2023-09-06 14:20:06', '2023-09-06 14:20:07', 0, 0, 100),
	(3, 'Механик', '2023-09-06 15:46:35', '2023-09-06 15:46:36', 0, 0, 100),
	(4, 'Механик 2го разряда', '2023-09-08 06:07:38', '2023-09-08 06:07:38', 0, 3, 100),
	(5, 'Механик 3го разряда', '2023-09-08 06:09:24', '2023-09-08 06:14:55', 0, 3, 100),
	(6, 'Механик 4го разряда', '2023-09-08 06:15:31', '2023-09-08 06:15:39', 0, 3, 100),
	(7, 'Капитан', '2023-10-04 09:03:35', '2023-10-04 09:03:35', 0, 0, 100);

-- Дамп структуры для таблица laravel_rekamore.job_titles_mains
CREATE TABLE IF NOT EXISTS `job_titles_mains` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title_id` bigint NOT NULL,
  `sort` int NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.job_titles_mains: ~8 rows (приблизительно)
DELETE FROM `job_titles_mains`;
INSERT INTO `job_titles_mains` (`id`, `name`, `job_title_id`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 'Пункт 1', 2, 100, '2023-09-11 09:03:21', '2023-09-11 09:16:59'),
	(2, 'Пункт 2', 0, 110, '2023-09-11 09:03:21', '2023-09-11 09:03:21'),
	(3, 'Пункт 3', 3, 100, '2023-09-11 09:03:21', '2023-09-11 09:17:50'),
	(4, 'Пункт 4', 0, 130, '2023-09-11 09:03:21', '2023-09-11 09:03:21'),
	(5, 'Пункт 5', 0, 140, '2023-09-11 09:03:21', '2023-09-11 09:03:21'),
	(6, 'Пункт 6', 0, 150, '2023-09-11 09:03:21', '2023-09-11 09:03:21'),
	(7, 'Пункт 7', 0, 160, '2023-09-11 09:03:21', '2023-09-11 09:03:21'),
	(8, 'Пункт 8', 1, 100, '2023-09-11 09:03:21', '2023-09-11 09:17:54');

-- Дамп структуры для таблица laravel_rekamore.messages
CREATE TABLE IF NOT EXISTS `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `to_user_id` bigint NOT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flag_new` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.messages: ~6 rows (приблизительно)
DELETE FROM `messages`;
INSERT INTO `messages` (`id`, `user_id`, `to_user_id`, `text`, `created_at`, `updated_at`, `title`, `file`, `flag_new`) VALUES
	(1, 1, 4, 'Добро пожаловать в систему!', '2023-09-06 16:37:07', '2023-09-06 16:37:12', 'Проверка связи', NULL, 1),
	(2, 2, 3, 'еще текст', '2023-09-06 16:38:23', '2023-09-06 16:38:25', 'Заинтересовала ваша вакансия', NULL, 1),
	(3, 4, 1, 'Здравствуйте, я понял, хорошо. Спасибо за приветствие!', '2023-09-15 16:08:00', '2023-10-03 07:09:24', NULL, NULL, 0),
	(4, 1, 2, 'Сообщение для администратора-программиста. Будем продолжать работать или как?', '2023-09-15 16:10:35', NULL, 'от Админа', NULL, 1),
	(5, 1, 2, 'еще тест', '2023-09-15 10:41:06', '2023-09-15 10:41:06', NULL, NULL, 1),
	(6, 2, 1, 'Да, будем продолжать работать.', '2023-09-20 11:17:34', '2023-10-03 07:09:22', NULL, NULL, 0);

-- Дамп структуры для таблица laravel_rekamore.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.migrations: ~61 rows (приблизительно)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_05_15_102620_alter_users_table', 2),
	(6, '2023_05_16_062924_alter_users_table2', 3),
	(7, '2023_05_16_080855_create_workers_table', 3),
	(8, '2023_05_16_080945_create_employers_table', 3),
	(9, '2023_05_16_081048_create_ad_employers_table', 3),
	(10, '2023_05_16_081113_create_categories_table', 3),
	(11, '2023_05_16_081142_create_group_users_table', 3),
	(12, '2023_05_16_081213_create_job_titles_table', 3),
	(13, '2023_05_16_081237_create_messages_table', 3),
	(14, '2023_05_16_081308_create_static_workers_table', 3),
	(15, '2023_05_16_081330_create_static_ads_table', 3),
	(16, '2023_05_16_092746_alter_ad_jobs_table', 4),
	(17, '2023_05_16_092836_alter_group_work_table', 4),
	(18, '2023_05_17_090650_alter_group_users_table', 5),
	(19, '2023_05_17_090749_alter_messages_table', 5),
	(20, '2023_05_17_090923_alter_employers_table', 5),
	(21, '2023_05_17_090944_alter_workers_table', 5),
	(22, '2023_05_17_095512_alter_users_table', 6),
	(23, '2023_05_22_084553_create_contacts_table', 7),
	(24, '2023_05_22_084651_create_flots_table', 7),
	(25, '2023_05_22_084739_create_answers_table', 7),
	(26, '2023_05_22_085010_create_companies_table', 7),
	(27, '2023_09_01_115021_alter_users_table3', 8),
	(28, '2023_09_01_115802_alter_employers_table2', 8),
	(29, '2023_09_01_121152_alter_ad_employers_table', 8),
	(30, '2023_09_01_121950_alter_workers_table', 8),
	(31, '2023_09_01_122417_alter_categories_table', 8),
	(32, '2023_09_01_123056_alter_job_titles_table', 8),
	(33, '2023_09_01_123338_alter_group_works_table', 8),
	(34, '2023_09_01_123950_create_sertifications_table', 8),
	(35, '2023_09_01_131509_alter_static_workers_table', 8),
	(36, '2023_09_01_131903_alter_static_ads_table', 8),
	(37, '2023_09_01_132059_alter_companies_table', 8),
	(38, '2023_09_01_132618_create_ad_responses_table', 8),
	(39, '2023_09_01_134821_create_reclames_table', 8),
	(40, '2023_09_01_135450_create_header_footers_table', 8),
	(41, '2023_09_01_135606_create_infobloks_table', 8),
	(42, '2023_09_01_135734_create_dop_info_table', 8),
	(43, '2023_09_01_135910_create_job_titles_mains_table', 8),
	(44, '2023_09_01_135944_create_employers_mains_table', 8),
	(45, '2023_09_01_140100_create_place_works_table', 8),
	(46, '2023_09_01_140122_create_pages_table', 8),
	(47, '2023_09_04_123922_alter_job_titles2_table', 9),
	(48, '2023_09_04_124712_create_s_e_o_s_table', 9),
	(49, '2023_09_06_090200_alter_dop_info_table', 10),
	(52, '2023_09_06_090312_alter_ad_jobs_table', 11),
	(53, '2023_09_06_100450_alter_ad_employers_table', 11),
	(54, '2023_09_07_134401_alter_group_users_table', 12),
	(55, '2023_09_08_084707_alter_job_titles3_table', 13),
	(56, '2023_09_08_092903_alter_infobloks_table', 14),
	(57, '2023_09_15_070116_alter_static_workers_table', 15),
	(58, '2023_09_15_070215_alter_static_ads_table', 15),
	(59, '2023_09_15_071013_alter_messages_table', 15),
	(60, '2023_09_21_112115_alter_workers_table', 16),
	(61, '2023_10_02_130611_alter_table_employers', 17),
	(62, '2023_10_02_130747_create_category_emps_table', 17),
	(63, '2023_10_02_132059_alter_table_ad_employers', 18),
	(64, '2023_10_03_114608_create_education_table', 19),
	(65, '2023_10_03_114801_alter_table_workers', 19);

-- Дамп структуры для таблица laravel_rekamore.pages
CREATE TABLE IF NOT EXISTS `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `anons` text COLLATE utf8mb4_unicode_ci,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.pages: ~2 rows (приблизительно)
DELETE FROM `pages`;
INSERT INTO `pages` (`id`, `name`, `slug`, `text`, `anons`, `author`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'Об авторе', 'Ob-avtore', '<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p><img alt="" src="http://localhost/rekamore.ru/public/storage/pages/GeLNvPdvOjOfpBajxBqmb2tiWbSG6I3VcC9uIQvm.jpg" style="height:387px; width:540px" /></p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.<img alt="" src="http://localhost/rekamore.ru/public/images/jquery-ui-in-action_1694607980.jpg" style="height:187px; width:150px" /></p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>', '<pre>\r\nРыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</pre>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>\r\n\r\n<p>Рыба-текст, рыба текст, рыба текст, рыба текст, рыба текст, рыба текст.</p>', 'Администоратор', 'pages/Ex4GQJtd8JVUHcmeR4uEcOY57Fc8FMuhW6VUA8FR.jpg', '2023-09-12 04:21:57', '2023-09-13 09:39:04');

-- Дамп структуры для таблица laravel_rekamore.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.password_resets: ~0 rows (приблизительно)
DELETE FROM `password_resets`;

-- Дамп структуры для таблица laravel_rekamore.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.personal_access_tokens: ~0 rows (приблизительно)
DELETE FROM `personal_access_tokens`;

-- Дамп структуры для таблица laravel_rekamore.place_works
CREATE TABLE IF NOT EXISTS `place_works` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `job_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanker` tinyint(1) NOT NULL DEFAULT '0',
  `teplohod` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `GWT` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `KBT` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `begin_work` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_work` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worker_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.place_works: ~0 rows (приблизительно)
DELETE FROM `place_works`;

-- Дамп структуры для таблица laravel_rekamore.reclames
CREATE TABLE IF NOT EXISTS `reclames` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `position` int NOT NULL DEFAULT '0',
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `col_vo_click` int NOT NULL DEFAULT '0',
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.reclames: ~2 rows (приблизительно)
DELETE FROM `reclames`;
INSERT INTO `reclames` (`id`, `title`, `image`, `link`, `text`, `position`, `is_hidden`, `col_vo_click`, `is_remove`, `created_at`, `updated_at`) VALUES
	(1, 'Реклама1', 'reclames/jlGmAiA7uYgaIPFPDnVfVLDxgkx1W17EXJiqIAGo.jpg', 'http://link', '<p>dgfhfghfghfh</p>', 15, 0, 0, 0, '2023-09-13 07:21:50', '2023-09-21 10:11:43');

-- Дамп структуры для таблица laravel_rekamore.sertifications
CREATE TABLE IF NOT EXISTS `sertifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date_begin` timestamp NULL DEFAULT NULL,
  `end_begin` timestamp NULL DEFAULT NULL,
  `worker_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.sertifications: ~0 rows (приблизительно)
DELETE FROM `sertifications`;

-- Дамп структуры для таблица laravel_rekamore.static_ads
CREATE TABLE IF NOT EXISTS `static_ads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ad_employer_id` bigint NOT NULL,
  `lookin` int NOT NULL DEFAULT '0',
  `month_year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `year_month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_lookin` int NOT NULL DEFAULT '0',
  `old_message` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.static_ads: ~2 rows (приблизительно)
DELETE FROM `static_ads`;
INSERT INTO `static_ads` (`id`, `ad_employer_id`, `lookin`, `month_year`, `message`, `created_at`, `updated_at`, `year_month`, `old_lookin`, `old_message`) VALUES
	(1, 1, 20, NULL, 5, '2023-09-15 13:23:17', NULL, '2023.08', 0, 0),
	(2, 1, 15, NULL, 7, '2023-09-15 13:23:44', NULL, '2023.09', 0, 0);

-- Дамп структуры для таблица laravel_rekamore.static_workers
CREATE TABLE IF NOT EXISTS `static_workers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `lookin` int NOT NULL DEFAULT '0',
  `month_year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `year_month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_lookin` int NOT NULL DEFAULT '0',
  `old_message` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.static_workers: ~2 rows (приблизительно)
DELETE FROM `static_workers`;
INSERT INTO `static_workers` (`id`, `user_id`, `lookin`, `month_year`, `message`, `created_at`, `updated_at`, `year_month`, `old_lookin`, `old_message`) VALUES
	(1, 1, 10, NULL, 5, '2023-09-15 12:14:04', NULL, '2023.08', 0, 0),
	(2, 1, 5, NULL, 2, '2023-09-15 12:14:41', NULL, '2023.09', 2, 1),
	(3, 2, 17, NULL, 3, '2023-09-15 13:11:56', '2023-09-15 13:11:57', '2023.09', 10, 2);

-- Дамп структуры для таблица laravel_rekamore.s_e_o_s
CREATE TABLE IF NOT EXISTS `s_e_o_s` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `keywords` text COLLATE utf8mb4_unicode_ci,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.s_e_o_s: ~2 rows (приблизительно)
DELETE FROM `s_e_o_s`;
INSERT INTO `s_e_o_s` (`id`, `url`, `title`, `description`, `keywords`, `name`, `created_at`, `updated_at`) VALUES
	(2, 'https://footyroom.co/', 'FootyRoom - Football / Soccer Highlights and Live Scores', 'Award winning football website. Among the best for latest highlights & football stats. Join our vibrant community & the forums that never sleep.', 'football, soccer, highlights, statistics, goals, premier league, fa cup, super lig, primeira liga, mls, rpl, ronaldo, messi, ligue 1, bundesliga, serie a, ucl, champions league, uefa, eredivisie, la liga', NULL, '2023-09-13 03:45:25', '2023-09-13 03:45:25'),
	(3, 'https://google.com', 'Google', 'Поиск информации в интернете: веб страницы, картинки, видео и многое другое.', 'key', NULL, '2023-09-21 10:21:30', '2023-09-21 10:21:30');

-- Дамп структуры для таблица laravel_rekamore.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `telephone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_man` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_worker` tinyint(1) NOT NULL DEFAULT '0',
  `is_lookin` tinyint(1) NOT NULL DEFAULT '1',
  `is_message` tinyint(1) NOT NULL DEFAULT '1',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `is_ban` tinyint(1) NOT NULL DEFAULT '0',
  `is_new` tinyint(1) NOT NULL DEFAULT '1',
  `birthday` timestamp NULL DEFAULT NULL,
  `is_bd` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.users: ~9 rows (приблизительно)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `telephone`, `surname`, `name_man`, `surname2`, `is_worker`, `is_lookin`, `is_message`, `is_public`, `is_remove`, `is_ban`, `is_new`, `birthday`, `is_bd`) VALUES
	(1, 'Разработчик "РЕКАМОРЕ"', 'integralal@mail.ru', 1, '2023-05-15 11:46:39', '$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG', 'QobsFc7zmnfFZbDNR0V0lS39ARRHhWznBt39OfsAd23y29QVrsuSfpOpR8Dk', '2023-05-15 04:46:26', '2023-09-05 08:35:10', '+7-913-134-09-42', 'Ларионов', 'Андрей', 'Николаевич', 0, 1, 1, 1, 0, 0, 0, NULL, 0),
	(2, 'Администратор "РЕКАМОРЕ"', 'admin@mail.ru', 1, '2023-05-15 17:35:12', '$2y$10$MHuBZEFg.yHu1nhl6r/yVeWRYwGzctYn0S12DTnfOuYjnORqxm4dG', 'pOZc0Nnwq1DoIPbmJNS8ZjWMlKVhkPEFI1vD9vWv9OoiNyYzXXKSrDH1CVr8', '2023-05-15 07:16:27', '2023-09-07 06:51:05', '+7-913-134-09-42', 'Ларионов', 'Андрей', 'Николаевич', 1, 1, 0, 1, 0, 0, 0, NULL, 0),
	(3, 'БалтФлот', 'info@renttorg.ru', 0, '2023-09-06 13:45:44', '$2y$10$avhr9OwECSHOtRDCE4Qe/uyq8MelzHKRiRT3NqEm/KApe.JcNSkAK', '5cZRhemIWOPFFQUtB0acF6vFvJVfS9WvSRXxxmTkoFiBiy1Gbv4ZbHQhMQWZ', '2023-05-17 03:45:07', '2023-09-22 04:50:27', '+7-913-555-55-55', 'Иванов1', 'Олег1', 'Кириллов1', 0, 1, 1, 1, 0, 0, 0, NULL, 0),
	(5, 'Тестировщик', 'tester@mail.ru', 0, '2023-09-25 12:03:52', '$2y$10$Ai.tsDt2YSUk1w7MItLlX.PxUQZehXR0/S5jUWvRuE6GgqGMokCFa', NULL, '2023-09-25 04:04:00', '2023-09-25 04:04:00', NULL, NULL, NULL, NULL, 1, 1, 1, 1, 0, 0, 1, NULL, 0),
	(6, 'tester2', 'tester2@mail.ru', 0, '2023-09-25 12:03:51', '$2y$10$v7vnW5C9.KcJJZl8dA2/KuuCzZEUD6e5BQMfO/7drRzd0Tk9DNGzC', NULL, '2023-09-25 04:12:52', '2023-09-25 04:12:52', NULL, NULL, NULL, NULL, 1, 1, 1, 1, 0, 0, 1, NULL, 0),
	(7, 'Проверка', 'integralal2@mail.ru', 0, '2023-09-25 12:03:50', '$2y$10$PiD5.JUKr1k5mj4VEjS91ej69UY/hsFRL8lwbmKMStQAdqY4BxA/e', NULL, '2023-09-25 04:54:22', '2023-09-25 04:54:22', NULL, NULL, NULL, NULL, 1, 1, 1, 1, 0, 0, 1, NULL, 0),
	(12, 'Майами', 'integralal1@mail.ru', 0, '2023-10-03 15:16:10', '$2y$10$ksASTDfP.9MhpgEhmlXy1OsIBCZAugyzZsB/nExHJWRTuTCSx/VIi', NULL, '2023-09-25 06:44:52', '2023-09-25 06:44:52', NULL, NULL, NULL, NULL, 0, 1, 1, 1, 0, 0, 1, NULL, 0),
	(13, 'Сочи-круиз', 'integralal4@mail.ru', 0, '2023-10-03 15:16:11', '$2y$10$ebqlpJMoGSql38lGHl5psO9ym/YzccujJ9uJSwKGW5Pd9JQps2dda', NULL, '2023-09-25 08:50:16', '2023-09-25 08:50:16', NULL, NULL, NULL, NULL, 0, 1, 1, 1, 0, 0, 1, NULL, 0),
	(16, 'Мурманск ОАО', 'integralal5@mail.ru', 0, '2023-09-25 09:04:48', '$2y$10$P2DS2YmkKlKU.gCqPmOid.vhBd8ddiXBVl2e40Os/WE0CXtfZOs6S', NULL, '2023-09-25 09:04:48', '2023-10-03 06:19:56', NULL, NULL, NULL, NULL, 0, 1, 1, 1, 0, 0, 1, NULL, 0);

-- Дамп структуры для таблица laravel_rekamore.Workers
CREATE TABLE IF NOT EXISTS `Workers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `status_work` int NOT NULL DEFAULT '1',
  `position_work` int NOT NULL DEFAULT '1',
  `telephone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone2` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `persent_anketa` int NOT NULL DEFAULT '10',
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_data` tinyint(1) NOT NULL DEFAULT '0',
  `status_profile` int NOT NULL DEFAULT '1',
  `old_year` int DEFAULT NULL,
  `experience` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `en_is` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interpassport` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vvp` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vlm` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reka_diplom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `more_diplom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mpss` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanker` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gmssb` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resume` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `coord` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remove` tinyint(1) NOT NULL DEFAULT '0',
  `favorite_user` tinyint(1) NOT NULL DEFAULT '0',
  `sroch_user` tinyint(1) NOT NULL DEFAULT '0',
  `education` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Не указано',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.Workers: ~1 rows (приблизительно)
DELETE FROM `Workers`;
INSERT INTO `Workers` (`id`, `user_id`, `status_work`, `position_work`, `telephone`, `telephone2`, `email`, `persent_anketa`, `photo`, `email_data`, `status_profile`, `old_year`, `experience`, `en_is`, `interpassport`, `mk`, `vvp`, `vlm`, `reka_diplom`, `more_diplom`, `mpss`, `tanker`, `gmssb`, `resume`, `sort`, `created_at`, `updated_at`, `address`, `city`, `text`, `coord`, `file`, `is_remove`, `favorite_user`, `sroch_user`, `education`) VALUES
	(1, 2, 1, 7, '+79131340942', NULL, 'integralal@mail.ru', 100, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-24 17:11:23', '2023-10-04 09:04:13', 'ул.Островского 5', 'Кемерово', 'Умный, образованный, талантливый человек, без в/п.', NULL, NULL, 0, 1, 1, 'Не указано');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
