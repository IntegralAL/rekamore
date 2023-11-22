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


-- Дамп структуры базы данных laravel_rekamore
CREATE DATABASE IF NOT EXISTS `laravel_rekamore` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `laravel_rekamore`;

-- Дамп структуры для таблица laravel_rekamore.content_roles
CREATE TABLE IF NOT EXISTS `content_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `url_page` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '1',
  `is_manager` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы laravel_rekamore.content_roles: ~27 rows (приблизительно)
INSERT INTO `content_roles` (`id`, `url_page`, `is_admin`, `is_manager`, `created_at`, `updated_at`, `name`) VALUES
	(1, 'admin/cabinet', 1, 0, '2023-11-20 11:04:44', '2023-11-21 06:35:38', 'Главная страница'),
	(2, 'admin/users', 0, 1, '2023-11-20 11:05:35', '2023-11-22 02:58:17', 'Пользователи'),
	(3, 'admin/admin-users', 1, 0, '2023-11-20 11:06:08', '2023-11-22 02:58:23', 'Администраторы'),
	(4, 'admin/employers', 1, 0, '2023-11-20 11:06:47', '2023-11-20 11:06:48', 'Работодатели'),
	(5, 'admin/workers', 1, 1, '2023-11-20 11:07:17', '2023-11-20 11:07:18', 'Соискатели'),
	(6, 'admin/ad-employers', 1, 0, '2023-11-20 11:08:00', '2023-11-20 11:08:01', 'Вакансии'),
	(7, 'admin/messages', 1, 0, '2023-11-20 11:08:34', '2023-11-20 11:08:34', 'Сообщения все'),
	(8, 'admin/admin-messages', 1, 1, '2023-11-20 11:09:14', '2023-11-20 11:09:16', 'Заявки на рассылку'),
	(9, 'admin/groups', 1, 1, '2023-11-20 11:09:49', '2023-11-20 11:09:50', 'Группы пользователей'),
	(10, 'admin/media', 1, 1, '2023-11-20 11:10:21', '2023-11-20 11:10:22', 'Медиа'),
	(11, 'admin/roles', 0, 0, '2023-11-20 11:11:08', '2023-11-20 11:11:08', 'Роли пользователей'),
	(12, 'admin/basedata', 1, 1, '2023-11-20 11:11:38', '2023-11-20 11:11:39', 'Базы данных'),
	(13, 'admin/education', 1, 0, '2023-11-20 11:12:06', '2023-11-20 11:12:06', 'Учебные заведения'),
	(14, 'admin/statics', 1, 0, '2023-11-20 11:12:58', '2023-11-20 11:12:58', 'Статистика'),
	(15, 'admin/answers', 1, 0, '2023-11-20 11:13:43', '2023-11-20 11:13:44', 'Модерация'),
	(16, 'admin/reclames', 1, 0, '2023-11-20 11:14:14', '2023-11-20 11:14:15', 'Реклама'),
	(17, 'admin/job-titles', 1, 0, '2023-11-20 11:14:45', '2023-11-20 11:14:46', 'Должности'),
	(18, 'admin/categories', 1, 0, '2023-11-20 11:15:22', '2023-11-20 11:15:23', 'Категории'),
	(19, 'admin/category-emp', 1, 0, '2023-11-20 11:15:53', '2023-11-20 11:15:53', 'Категории работодателей'),
	(20, 'admin/infobloks', 1, 0, '2023-11-20 11:16:29', '2023-11-20 11:16:30', 'Дипломы'),
	(21, 'admin/editor-site', 1, 0, '2023-11-20 11:19:07', '2023-11-20 11:19:07', 'Редактор сайта'),
	(22, 'admin/edit-blocks', 1, 0, '2023-11-20 11:19:46', '2023-11-20 11:19:46', 'Редактор шапки-футера сайта'),
	(23, 'admin/editor-seo', 1, 0, '2023-11-20 11:20:32', '2023-11-20 11:20:32', 'Страницы SEO'),
	(24, 'admin/editor-pages', 1, 0, '2023-11-20 11:21:19', '2023-11-20 11:21:20', 'Страницы сайта'),
	(25, 'admin/job-titles-main', 1, 0, '2023-11-20 11:22:19', '2023-11-20 11:22:19', 'Должности на главной'),
	(26, 'admin/employers-main', 1, 0, '2023-11-20 11:22:51', '2023-11-20 11:22:52', 'Работодатели на главной'),
	(27, 'admin/admin_roles', 1, 0, '2023-11-20 11:48:20', '2023-11-20 11:48:21', 'Роли администраторов ');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
