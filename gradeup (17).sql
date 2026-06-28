-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 28 2026 г., 17:26
-- Версия сервера: 5.7.39-log
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `gradeup`
--

-- --------------------------------------------------------

--
-- Структура таблицы `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT '60',
  `status` enum('pending','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `appointments`
--

INSERT INTO `appointments` (`id`, `student_id`, `tutor_id`, `course_id`, `date`, `time`, `duration_minutes`, `status`, `created_at`, `updated_at`) VALUES
(4, 7, 4, NULL, '2026-05-19', '10:00', 60, 'completed', '2026-05-13 08:02:50', '2026-05-19 15:34:39'),
(5, 7, 4, NULL, '2026-05-20', '14:00', 60, 'confirmed', '2026-05-13 10:00:15', '2026-05-15 08:22:20'),
(6, 7, 4, NULL, '2026-05-20', '12:00', 60, 'confirmed', '2026-05-13 10:01:14', '2026-05-13 10:01:14'),
(7, 7, 4, NULL, '2026-06-02', '13:00', 60, 'confirmed', '2026-05-15 08:22:14', '2026-05-15 08:22:26'),
(8, 2, 1, NULL, '2026-05-22', '15:00', 60, 'confirmed', '2026-05-15 12:51:10', '2026-05-15 12:51:10'),
(9, 5, 1, NULL, '2026-05-18', '10:00', 60, 'completed', '2026-05-15 12:51:42', '2026-05-18 09:05:13'),
(10, 7, 1, NULL, '2026-05-29', '10:00', 60, 'confirmed', '2026-05-18 09:14:31', '2026-05-18 09:14:31'),
(11, 7, 1, NULL, '2026-05-22', '11:00', 60, 'confirmed', '2026-05-18 09:14:59', '2026-05-18 09:14:59');

-- --------------------------------------------------------

--
-- Структура таблицы `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `course_progress_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Связь с прогрессом курса',
  `file_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `certificates`
--

INSERT INTO `certificates` (`id`, `user_id`, `course_id`, `course_progress_id`, `file_url`, `is_verified`, `metadata`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 1, 'certificates/certificate_GRD-6A072B97E7432-1-2.pdf', 1, '\"{\\\"tutor_name\\\":\\\"\\\\u0415\\\\u043a\\\\u0430\\\\u0442\\\\u0435\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"tutor_email\\\":\\\"ekaterina@gmail.com\\\",\\\"course_title\\\":\\\"\\\\u041f\\\\u043e\\\\u043b\\\\u043d\\\\u044b\\\\u0439 \\\\u043a\\\\u0443\\\\u0440\\\\u0441 \\\\u0430\\\\u043b\\\\u0433\\\\u0435\\\\u0431\\\\u0440\\\\u044b \\\\u0434\\\\u043b\\\\u044f 7-11 \\\\u043a\\\\u043b\\\\u0430\\\\u0441\\\\u0441\\\\u043e\\\\u0432. \\\",\\\"student_name\\\":\\\"\\\\u0414\\\\u0430\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"completed_at\\\":\\\"15.05.2026\\\"}\"', '2026-05-15 11:20:07', '2026-05-17 01:51:36'),
(7, 7, 1, 5, 'certificates/certificate_Дарина_Андреева_Полный_курс_алгебры_для_7_11_классов___17_05_2026.pdf', 1, '\"{\\\"tutor_name\\\":\\\"\\\\u0415\\\\u043a\\\\u0430\\\\u0442\\\\u0435\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"tutor_email\\\":\\\"ekaterina@gmail.com\\\",\\\"course_title\\\":\\\"\\\\u041f\\\\u043e\\\\u043b\\\\u043d\\\\u044b\\\\u0439 \\\\u043a\\\\u0443\\\\u0440\\\\u0441 \\\\u0430\\\\u043b\\\\u0433\\\\u0435\\\\u0431\\\\u0440\\\\u044b \\\\u0434\\\\u043b\\\\u044f 7-11 \\\\u043a\\\\u043b\\\\u0430\\\\u0441\\\\u0441\\\\u043e\\\\u0432. \\\",\\\"student_name\\\":\\\"\\\\u0414\\\\u0430\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"completed_at\\\":\\\"17.05.2026\\\",\\\"completed_homeworks\\\":1,\\\"total_homeworks\\\":1,\\\"watched_videos\\\":2,\\\"total_videos\\\":2}\"', '2026-05-17 04:49:35', '2026-05-17 04:49:35'),
(8, 8, 1, 6, 'certificates/certificate_Екатерина_Вагапова_Полный_курс_алгебры_для_7_11_классов___17_05_2026.pdf', 1, '\"{\\\"tutor_name\\\":\\\"\\\\u0415\\\\u043a\\\\u0430\\\\u0442\\\\u0435\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"tutor_email\\\":\\\"ekaterina@gmail.com\\\",\\\"course_title\\\":\\\"\\\\u041f\\\\u043e\\\\u043b\\\\u043d\\\\u044b\\\\u0439 \\\\u043a\\\\u0443\\\\u0440\\\\u0441 \\\\u0430\\\\u043b\\\\u0433\\\\u0435\\\\u0431\\\\u0440\\\\u044b \\\\u0434\\\\u043b\\\\u044f 7-11 \\\\u043a\\\\u043b\\\\u0430\\\\u0441\\\\u0441\\\\u043e\\\\u0432. \\\",\\\"student_name\\\":\\\"\\\\u0415\\\\u043a\\\\u0430\\\\u0442\\\\u0435\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0412\\\\u0430\\\\u0433\\\\u0430\\\\u043f\\\\u043e\\\\u0432\\\\u0430\\\",\\\"completed_at\\\":\\\"17.05.2026\\\",\\\"completed_homeworks\\\":1,\\\"total_homeworks\\\":1,\\\"watched_videos\\\":2,\\\"total_videos\\\":2}\"', '2026-05-17 14:32:29', '2026-05-17 14:32:32'),
(9, 7, 29, 12, 'certificates/certificate_Дарина_Андреева_Общая_химия_26_05_2026.pdf', 1, '\"{\\\"tutor_name\\\":\\\"\\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0439 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\",\\\"tutor_email\\\":\\\"andrew11@gmail.com\\\",\\\"course_title\\\":\\\"\\\\u041e\\\\u0431\\\\u0449\\\\u0430\\\\u044f \\\\u0445\\\\u0438\\\\u043c\\\\u0438\\\\u044f\\\",\\\"student_name\\\":\\\"\\\\u0414\\\\u0430\\\\u0440\\\\u0438\\\\u043d\\\\u0430 \\\\u0410\\\\u043d\\\\u0434\\\\u0440\\\\u0435\\\\u0435\\\\u0432\\\\u0430\\\",\\\"completed_at\\\":\\\"26.05.2026\\\",\\\"completed_homeworks\\\":2,\\\"total_homeworks\\\":2,\\\"watched_videos\\\":5,\\\"total_videos\\\":5}\"', '2026-05-26 08:06:12', '2026-05-26 08:06:16');

-- --------------------------------------------------------

--
-- Структура таблицы `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `conversations`
--

INSERT INTO `conversations` (`id`, `student_id`, `tutor_id`, `last_message_at`, `created_at`, `updated_at`) VALUES
(1, 7, 1, '2026-05-20 00:45:55', '2026-04-13 09:08:54', '2026-05-20 00:45:55'),
(2, 5, 1, '2026-05-15 12:51:42', '2026-04-14 14:02:03', '2026-05-15 12:51:42'),
(3, 7, 4, '2026-05-15 08:22:14', '2026-05-11 07:40:00', '2026-05-15 08:22:14'),
(4, 9, 1, '2026-05-15 11:16:10', '2026-05-15 10:50:27', '2026-05-15 11:16:10'),
(5, 2, 1, '2026-05-15 12:51:10', '2026-05-15 11:17:01', '2026-05-15 12:51:10'),
(6, 8, 1, '2026-05-18 08:53:56', '2026-05-17 11:30:57', '2026-05-18 08:53:56'),
(7, 11, 4, '2026-05-19 15:28:20', '2026-05-19 15:28:20', '2026-05-19 15:28:20'),
(8, 7, 13, '2026-05-26 08:13:06', '2026-05-26 07:54:37', '2026-05-26 08:13:06'),
(9, 14, 13, '2026-05-28 11:20:27', '2026-05-28 11:20:27', '2026-05-28 11:20:27');

-- --------------------------------------------------------

--
-- Структура таблицы `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_videos` int(11) NOT NULL DEFAULT '0',
  `total_homeworks` int(11) NOT NULL DEFAULT '0',
  `total_call_minutes` int(11) NOT NULL DEFAULT '0',
  `total_call_hours` int(11) NOT NULL DEFAULT '0',
  `used_call_hours` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `courses`
--

INSERT INTO `courses` (`id`, `subject_id`, `tutor_id`, `title`, `slug`, `description`, `total_videos`, `total_homeworks`, `total_call_minutes`, `total_call_hours`, `used_call_hours`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Полный курс алгебры для 7-11 классов. ', 'algebra-ot-prostogo-k-slozhnomu', 'Включает все темы от линейных уравнений до логарифмов и тригонометрии.', 0, 0, 240, 0, 0, '2026-03-25 08:38:02', '2026-03-25 08:38:02'),
(2, 1, 1, 'Подготовка к ОГЭ', 'matematika-oge', 'Разбор всех тем. Подробное решение задач. Нестандартные задачи и методы решения.', 0, 0, 240, 0, 0, '2026-03-15 10:17:01', '2026-03-15 10:17:01'),
(3, 1, 1, 'Подготовка к ЕГЭ (базовый уровень)', 'matematika-podgotovka-k-ege-baza', 'Курс для подготовки к ЕГЭ по математике базового уровня. Все необходимые темы и типовые задания.', 0, 0, 240, 0, 0, '2026-03-16 10:17:01', '2026-03-16 10:17:01'),
(18, 2, 4, 'Русский язык: 11 класс. Подготовка к ЕГЭ', 'russkiy-yazyk-podgotovka-k-ege', 'Полный курс подготовки к ЕГЭ. Сочинение ЕГЭ (27 задание). Орфография, пунктуация, культура речи.', 0, 0, 240, 0, 0, '2026-03-26 10:22:34', '2026-03-26 10:22:34'),
(19, 2, 4, 'Русский язык: Сочинение ЕГЭ', 'russkiy-yazyk-sochinenie-ege', 'Практикум по написанию сочинения ЕГЭ. Выявление проблемы, комментарий, аргументация, вывод.', 0, 0, 240, 0, 0, '2026-03-26 10:22:34', '2026-03-26 10:22:34'),
(23, 2, 4, 'Русский язык: 10 класс. Стилистика', 'russkiy-yazyk-10-klass-stilistika-1', 'Функциональные стили речи. Нормы русского языка. Редактирование текста.', 0, 0, 240, 0, 0, '2026-04-13 07:19:22', '2026-04-13 07:19:22'),
(24, 1, 1, 'Подготовка к егэ 10-11 класс', 'podgotovka-k-ege-10-11-klass', 'Полный разбор информации для 10 и 11 класса', 0, 0, 240, 0, 0, '2026-04-15 01:27:04', '2026-04-15 01:27:04'),
(25, 8, 12, 'Биология: 5-6 класс', 'biologiya-5-6-klass', 'Бактерии, грибы, растения. Царства живой природы.', 0, 0, 240, 0, 0, '2026-05-19 18:46:16', '2026-05-19 18:46:16'),
(26, 8, 12, 'Биология: 7 класс', 'biologiya-7-klass', 'Животные. Беспозвоночные и позвоночные.', 0, 0, 240, 0, 0, '2026-05-19 18:46:16', '2026-05-19 18:46:16'),
(27, 1, 1, 'МАтематика 5 класс', 'tematika-5-klass', 'Введение в математику', 0, 0, 240, 0, 0, '2026-05-20 00:42:09', '2026-05-20 00:42:09'),
(29, 7, 13, 'Общая химия', 'bschaya-himiya-1', 'Химия — это не магия, а точная наука о том, как устроен мир вокруг нас. Этот курс разрушает миф о том, что химия — это скучные формулы и опасные реактивы. Мы разберем сложные темы на пальцах, покажем реальные процессы и докажем, что писать уравнения может быть увлекательно.', 4, 2, 240, 0, 0, '2026-05-26 05:28:59', '2026-05-26 05:28:59');

-- --------------------------------------------------------

--
-- Структура таблицы `course_progress`
--

CREATE TABLE `course_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID студента',
  `course_id` bigint(20) UNSIGNED NOT NULL COMMENT 'ID курса',
  `total_lessons` int(11) NOT NULL DEFAULT '0' COMMENT 'Всего уроков в курсе',
  `completed_lessons` int(11) NOT NULL DEFAULT '0' COMMENT 'Пройдено уроков',
  `completed_videos` int(11) NOT NULL DEFAULT '0' COMMENT 'Просмотрено видео',
  `completed_tasks` int(11) NOT NULL DEFAULT '0' COMMENT 'Выполнено ДЗ',
  `total_calls` int(11) NOT NULL DEFAULT '0',
  `completed_calls` int(11) NOT NULL DEFAULT '0',
  `is_completed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Курс полностью пройден',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `course_progress`
--

INSERT INTO `course_progress` (`id`, `user_id`, `course_id`, `total_lessons`, `completed_lessons`, `completed_videos`, `completed_tasks`, `total_calls`, `completed_calls`, `is_completed`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, 2, 2, 2, 0, 0, 1, '2026-04-08 09:16:19', '2026-04-08 09:16:19'),
(2, 5, 1, 2, 0, 0, 0, 0, 0, 1, '2026-04-08 09:16:19', '2026-04-08 09:16:19'),
(3, 7, 23, 3, 2, 1, 2, 0, 0, 1, '2026-04-13 18:03:53', '2026-05-10 09:26:11'),
(4, 9, 1, 0, 2, 0, 0, 0, 0, 0, '2026-05-15 10:57:59', '2026-05-15 10:58:04'),
(5, 7, 1, 2, 2, 2, 1, 0, 0, 1, '2026-05-15 11:54:34', '2026-05-19 14:36:12'),
(6, 8, 1, 2, 2, 2, 1, 0, 0, 1, '2026-05-17 13:36:40', '2026-05-17 14:31:04'),
(7, 8, 24, 0, 0, 0, 0, 0, 0, 0, '2026-05-17 13:59:08', '2026-05-17 13:59:08'),
(8, 11, 18, 0, 0, 0, 0, 0, 0, 0, '2026-05-19 15:28:20', '2026-05-19 15:28:20'),
(9, 7, 24, 0, 0, 0, 0, 0, 0, 0, '2026-05-20 00:44:34', '2026-05-20 00:44:34'),
(10, 7, 27, 0, 0, 0, 0, 0, 0, 0, '2026-05-26 03:05:59', '2026-05-26 03:05:59'),
(12, 7, 29, 7, 7, 5, 2, 0, 0, 1, '2026-05-26 08:02:20', '2026-05-26 08:30:17'),
(13, 14, 29, 245, 0, 0, 0, 240, 0, 0, '2026-05-28 11:19:17', '2026-05-28 11:19:17');

-- --------------------------------------------------------

--
-- Структура таблицы `homework_tasks`
--

CREATE TABLE `homework_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tutor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tasks` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','submitted','checked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `student_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'решение',
  `feedback` text COLLATE utf8mb4_unicode_ci COMMENT 'Комментарий репетитора',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `homework_tasks`
--

INSERT INTO `homework_tasks` (`id`, `course_id`, `student_id`, `tutor_id`, `title`, `tasks`, `status`, `student_file`, `feedback`, `created_at`, `updated_at`) VALUES
(1, 23, 7, 4, 'Первое задание', 'homeworks/tutor/Задание.docx', 'checked', 'homeworks/student/1778558835_7_визитка2.jpg', NULL, '2026-05-11 07:50:37', '2026-05-12 01:07:15'),
(2, 23, 7, 4, 'задание 10', 'homeworks/tutor/1778496687_Дневик_Практика_Андреева.docx', 'checked', 'homeworks/student/1778522429_7_Андреева_Договор на ПДП.docx', NULL, '2026-05-11 07:51:27', '2026-05-11 15:00:29'),
(3, 1, 2, 1, '7 класс', 'homeworks/tutor/1778856371_вывеска (2).jpg', 'pending', NULL, NULL, '2026-05-15 11:46:11', '2026-05-15 11:46:11'),
(4, 1, 7, 1, '8 класс', 'homeworks/tutor/1778859517_вывеска (1).jpg', 'pending', 'homeworks/student/1778859622_7_вывеска (2).jpg', '', '2026-05-15 12:38:37', '2026-05-19 02:35:26'),
(5, 1, 8, 1, 'Вводное задание по 1 видеоуроку', 'homeworks/tutor/1779038165_Logicheskaya_struktura.png', 'submitted', 'homeworks/student/1779039045_8_Logicheskaya_struktura.png', NULL, '2026-05-17 14:16:05', '2026-05-17 14:30:45'),
(6, 24, 8, 1, 'Егэ задания сочинение', 'homeworks/tutor/1779105236_photo_2026-01-27_12-28-21.jpg', 'pending', NULL, NULL, '2026-05-18 08:53:56', '2026-05-18 08:53:56'),
(7, 24, 7, 1, '10 класс', 'homeworks/tutor/1779248755_photo_2026-01-27_12-28-21.jpg', 'pending', NULL, NULL, '2026-05-20 00:45:55', '2026-05-20 00:45:55'),
(8, 24, 7, 1, '10 класс', 'homeworks/tutor/1779248755_photo_2026-01-27_12-28-21.jpg', 'pending', NULL, NULL, '2026-05-20 00:45:55', '2026-05-20 00:45:55'),
(11, 29, 7, 13, 'Теория и задачи', 'homeworks/tutor/1779784139_0_Теория и задачи по химии.pdf', 'checked', 'homeworks/student/1779793524_7_Теория и задачи по химии.pdf', NULL, '2026-05-26 08:05:24', '2026-05-26 08:13:06'),
(12, 29, 7, 13, 'Практическая часть', 'homeworks/tutor/1779784139_1_Практика общая химия.pdf', 'checked', 'homeworks/student/1779793536_7_Практика общая химия.pdf', NULL, '2026-05-26 08:05:36', '2026-05-26 08:12:13');

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `user_id`, `content`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'привет', 1, '2026-05-15 11:54:25', '2026-04-13 09:25:00', '2026-05-15 11:54:25'),
(2, 1, 1, 'Дарина я тебе скоро отправлю домашнее задание', 1, '2026-05-15 11:54:25', '2026-04-13 09:25:21', '2026-05-15 11:54:25'),
(3, 1, 1, 'смотри видеоурок', 1, '2026-05-15 11:54:25', '2026-04-13 15:07:35', '2026-05-15 11:54:25'),
(4, 3, 4, 'привет Дарина', 1, '2026-05-11 15:00:10', '2026-05-11 07:42:14', '2026-05-11 15:00:10'),
(5, 3, 4, 'Новое домашнее задание: Первое задание', 1, '2026-05-11 15:00:10', '2026-05-11 07:50:37', '2026-05-11 15:00:10'),
(6, 3, 4, 'Новое домашнее задание: задание 10', 1, '2026-05-11 15:00:10', '2026-05-11 07:51:27', '2026-05-11 15:00:10'),
(7, 3, 4, 'решай', 1, '2026-05-11 15:00:10', '2026-05-11 07:51:54', '2026-05-11 15:00:10'),
(8, 3, 7, 'Отправлено решение ДЗ: задание 10', 1, '2026-05-12 00:18:17', '2026-05-11 15:00:29', '2026-05-12 00:18:17'),
(9, 3, 7, 'Отправлено решение ДЗ: Первое задание', 1, '2026-05-12 01:08:14', '2026-05-12 01:07:15', '2026-05-12 01:08:14'),
(10, 3, 4, ' ЗАНЯТИЕ ПОДТВЕРЖДЕНО!\n\nДата: 19.05.2026\nВремя: 10:00\n\n🎥 Видеозвонок состоится в указанное время.', 1, '2026-05-15 11:54:47', '2026-05-13 08:02:50', '2026-05-15 11:54:47'),
(11, 3, 4, 'Созвон будет\n20.05.2026\n14:00', 1, '2026-05-15 11:54:47', '2026-05-13 10:00:15', '2026-05-15 11:54:47'),
(12, 3, 4, 'Созвон будет 20.05.2026 12:00', 1, '2026-05-15 11:54:47', '2026-05-13 10:01:14', '2026-05-15 11:54:47'),
(13, 3, 4, 'Созвон будет 02.06.2026 13:00', 1, '2026-05-15 11:54:47', '2026-05-15 08:22:14', '2026-05-15 11:54:47'),
(14, 4, 9, 'Здраствуйте, хочу записаться на видео созвон завтра в 10 утра', 0, NULL, '2026-05-15 11:16:10', '2026-05-15 11:16:10'),
(15, 5, 1, 'Новое домашнее задание: 7 класс', 0, NULL, '2026-05-15 11:46:11', '2026-05-15 11:46:11'),
(16, 1, 1, 'Новое домашнее задание: 8 класс', 1, '2026-05-15 12:38:52', '2026-05-15 12:38:37', '2026-05-15 12:38:52'),
(17, 1, 7, 'Отправлено решение ДЗ: 8 класс', 1, '2026-05-17 04:17:47', '2026-05-15 12:40:22', '2026-05-17 04:17:47'),
(18, 5, 1, 'Созвон будет 22.05.2026 15:00', 0, NULL, '2026-05-15 12:51:10', '2026-05-15 12:51:10'),
(19, 2, 1, 'Созвон будет 18.05.2026 10:00', 0, NULL, '2026-05-15 12:51:42', '2026-05-15 12:51:42'),
(20, 1, 1, 'Проверка ДЗ \"8 класс\" зачтено', 1, '2026-05-19 14:11:50', '2026-05-17 04:19:22', '2026-05-19 14:11:50'),
(21, 1, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса \"Полный курс алгебры для 7-11 классов. \"!\n\nНомер сертификата: GRD-6A096BFF4E8C3-1-7', 1, '2026-05-19 14:11:50', '2026-05-17 04:19:27', '2026-05-19 14:11:50'),
(22, 1, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса \"Полный курс алгебры для 7-11 классов. \"!\n\nНомер сертификата: GRD-6A096C685A129-1-7', 1, '2026-05-19 14:11:50', '2026-05-17 04:21:12', '2026-05-19 14:11:50'),
(23, 1, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса \"Полный курс алгебры для 7-11 классов. \"!\n\nНомер сертификата: GRD-6A096EF4C9AFC-1-7', 1, '2026-05-19 14:11:50', '2026-05-17 04:32:05', '2026-05-19 14:11:50'),
(24, 1, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса \"Полный курс алгебры для 7-11 классов. \"!\n\nНомер сертификата: 6A096FDFA17C6-1-7', 1, '2026-05-19 14:11:50', '2026-05-17 04:36:00', '2026-05-19 14:11:50'),
(25, 1, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса', 1, '2026-05-19 14:11:50', '2026-05-17 04:49:35', '2026-05-19 14:11:50'),
(26, 6, 8, 'Здраствуйте, я посмотрела 1 видеоурок', 1, '2026-05-17 14:07:41', '2026-05-17 14:07:08', '2026-05-17 14:07:41'),
(27, 6, 1, 'Молодец! Отправила домашнее задание', 1, '2026-05-17 14:16:26', '2026-05-17 14:15:07', '2026-05-17 14:16:26'),
(28, 6, 1, 'Давай еще запишу тебя на видеосозвон, тебе будет удобно 19 мая в 10 утра?', 1, '2026-05-17 14:16:26', '2026-05-17 14:15:21', '2026-05-17 14:16:26'),
(29, 6, 1, 'Новое домашнее задание: Вводное задание по 1 видеоуроку', 1, '2026-05-17 14:16:26', '2026-05-17 14:16:05', '2026-05-17 14:16:26'),
(30, 6, 8, 'Отправлено решение ДЗ: Вводное задание по 1 видеоуроку', 1, '2026-05-17 14:32:08', '2026-05-17 14:30:45', '2026-05-17 14:32:08'),
(31, 6, 1, 'Поздравляю! Вам выдан сертификат о прохождении курса', 0, NULL, '2026-05-17 14:32:32', '2026-05-17 14:32:32'),
(32, 6, 1, 'Новое домашнее задание: Егэ задания сочинение', 0, NULL, '2026-05-18 08:53:56', '2026-05-18 08:53:56'),
(33, 1, 1, 'Созвон будет 29.05.2026 10:00', 1, '2026-05-19 14:11:50', '2026-05-18 09:14:31', '2026-05-19 14:11:50'),
(34, 1, 1, 'Созвон будет 22.05.2026 11:00', 1, '2026-05-19 14:11:50', '2026-05-18 09:14:59', '2026-05-19 14:11:50'),
(35, 1, 1, 'Проверка ДЗ 8 класс: В 3 задании ошибка, посмотри еще раз видео', 1, '2026-05-19 14:11:50', '2026-05-19 02:35:26', '2026-05-19 14:11:50'),
(36, 1, 1, 'Новое домашнее задание: 10 класс', 1, '2026-05-20 00:46:01', '2026-05-20 00:45:55', '2026-05-20 00:46:01'),
(37, 1, 1, 'Новое домашнее задание: 10 класс', 1, '2026-05-20 00:46:01', '2026-05-20 00:45:55', '2026-05-20 00:46:01'),
(38, 8, 7, '📤 Отправлено решение ДЗ: Теория и задачи', 1, '2026-05-26 08:06:03', '2026-05-26 08:05:24', '2026-05-26 08:06:03'),
(39, 8, 7, '📤 Отправлено решение ДЗ: Практическая часть', 1, '2026-05-26 08:06:03', '2026-05-26 08:05:36', '2026-05-26 08:06:03'),
(40, 8, 13, 'Поздравляю! Вам выдан сертификат о прохождении курса', 1, '2026-05-26 08:30:17', '2026-05-26 08:06:16', '2026-05-26 08:30:17'),
(41, 8, 13, 'Домашнее задание \"Практическая часть\" - ЗАЧТЕНО.', 1, '2026-05-26 08:30:17', '2026-05-26 08:12:13', '2026-05-26 08:30:17'),
(42, 8, 13, 'Домашнее задание \"Теория и задачи\" - ЗАЧТЕНО.', 1, '2026-05-26 08:30:17', '2026-05-26 08:13:06', '2026-05-26 08:30:17');

-- --------------------------------------------------------

--
-- Структура таблицы `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL COMMENT '1-5 stars',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `ratings`
--

INSERT INTO `ratings` (`id`, `tutor_id`, `student_id`, `rating`, `created_at`, `updated_at`) VALUES
(1, 4, 3, 5, '2026-04-03 07:55:24', '2026-04-03 07:55:24'),
(2, 1, 7, 5, '2026-05-17 06:19:56', '2026-05-17 06:19:56'),
(3, 1, 8, 5, '2026-05-18 08:17:33', '2026-05-18 08:17:33'),
(4, 13, 7, 5, '2026-05-26 08:49:07', '2026-05-26 08:49:07');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(10) UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `course_id`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 5, 'Мне понравилось, хороший курс', 'approved', NULL, '2026-05-19 06:36:30'),
(2, 3, 3, 4, 'Все хорошо', 'rejected', NULL, '2026-05-19 06:36:39'),
(3, 5, 3, 5, 'Подготовилась на отлично', 'approved', NULL, '2026-05-19 06:39:33'),
(4, 7, 1, 5, 'Отличный курс, все понятно объясняют', 'approved', '2026-05-17 05:05:21', '2026-05-19 08:00:39'),
(5, 8, 1, 5, 'Мне понравился', 'approved', '2026-05-18 08:06:09', '2026-05-18 08:06:09'),
(6, 7, 29, 5, 'Все супер, понятный материал', 'pending', '2026-05-26 08:48:51', '2026-05-26 08:48:51');

-- --------------------------------------------------------

--
-- Структура таблицы `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Математика', 'mathematics', '1_icon.png', '2026-03-24 08:00:34', '2026-03-24 08:00:34'),
(2, 'Русский язык', 'russian-language', 'abc.png', '2026-03-24 08:00:34', '2026-03-24 08:00:34'),
(3, 'Информатика', 'informatika', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(4, 'Литература', 'literatura', 'abc.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(5, 'Английский язык', 'angliyskiy-yazyk', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(6, 'Физика', 'fizika', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(7, 'Химия', 'himiya', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(8, 'Биология', 'biologiya', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59'),
(9, 'История', 'istoriya', 'info_icon.png', '2026-03-31 06:19:59', '2026-03-31 06:19:59');

-- --------------------------------------------------------

--
-- Структура таблицы `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tariff_id` bigint(20) UNSIGNED NOT NULL,
  `starts_at` timestamp NOT NULL,
  `expires_at` timestamp NOT NULL,
  `status` enum('active','expired','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `tariff_id`, `starts_at`, `expires_at`, `status`, `created_at`, `updated_at`) VALUES
(5, 2, 1, '2026-03-26 05:17:48', '2026-04-02 05:17:48', 'expired', '2026-03-26 07:17:01', '2026-05-19 06:50:54'),
(10, 7, 1, '2026-04-14 12:44:59', '2026-04-21 12:44:59', 'expired', '2026-04-14 12:44:59', '2026-05-19 06:50:54'),
(11, 8, 1, '2026-04-15 01:28:05', '2026-04-22 01:28:05', 'expired', '2026-04-15 01:28:05', '2026-05-19 06:50:54'),
(13, 7, 2, '2026-05-10 04:28:33', '2026-06-10 04:28:33', 'active', '2026-05-10 04:28:33', '2026-05-10 04:28:33'),
(14, 9, 3, '2026-05-15 10:50:26', '2027-05-15 10:50:26', 'active', '2026-05-15 10:50:26', '2026-05-15 10:50:26'),
(15, 5, 1, '2026-04-17 07:32:08', '2026-04-24 07:32:08', 'expired', '2026-05-17 07:32:08', '2026-05-19 06:50:54'),
(16, 5, 2, '2026-05-17 07:34:42', '2026-06-17 07:34:42', 'active', '2026-05-17 07:34:42', '2026-05-17 07:34:42'),
(17, 8, 2, '2026-05-17 13:58:41', '2026-06-17 13:58:41', 'active', '2026-05-17 13:58:41', '2026-05-17 13:58:41'),
(18, 11, 1, '2026-05-19 15:28:20', '2026-05-26 15:28:20', 'expired', '2026-05-19 15:28:20', '2026-05-27 03:24:10'),
(19, 14, 1, '2026-05-28 11:19:16', '2026-06-04 11:19:16', 'active', '2026-05-28 11:19:16', '2026-05-28 11:19:16');

-- --------------------------------------------------------

--
-- Структура таблицы `tariffs`
--

CREATE TABLE `tariffs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `duration_type` enum('monthly','yearly','day') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `features` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tariffs`
--

INSERT INTO `tariffs` (`id`, `name`, `slug`, `description`, `duration_type`, `price`, `is_active`, `features`, `created_at`, `updated_at`) VALUES
(1, 'Пробный период', 'trial', 'Ознакомительный доступ к платформе на 7 дней. Ограниченный функционал для оценки качества обучения.', 'day', '0.00', 1, '[\"Доступ ко всем курсам\", \"Без проверки домашних заданий\", \"Без получения сертификата\", \"Ограничение по времени: 7 дней\"]', '2026-03-24 07:50:52', '2026-03-24 07:50:52'),
(2, 'Месячная подписка', 'monthly', 'Доступ ко всем курсам платформы на 1 месяц. Идеальный вариант для быстрого старта.', 'monthly', '2990.00', 1, '[\"Доступ ко всем курсам\", \"Домашние задания с проверкой\", \"Чат с кураторами\", \"Получение сертификатов\", \"Видеосозвоны с репетитором\"]', '2026-03-24 07:54:33', '2026-03-24 07:54:33'),
(3, 'Годовая подписка', 'yearly', 'Полный доступ ко всем материалам платформы на 12 месяцев. Самый выгодный вариант для системного обучения.', 'yearly', '25900.00', 1, '[\"Доступ ко всем курсам\", \"Домашние задания с проверкой\", \"Чат с кураторами\", \"Получение сертификатов\", \"Видеосозвоны с репетитором\"]', '2026-03-24 07:55:54', '2026-03-24 07:55:54');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ava` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `role` enum('student','tutor','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `ava`, `email`, `phone`, `password`, `balance`, `role`, `subject_id`, `created_at`, `updated_at`) VALUES
(1, 'Екатерина', 'Андреева', NULL, 'ekaterina@gmail.com', '+79177686289', '$2y$10$YlsNITdSC.VathyY490LfuiwN0lmKXegCcGtX38.1nRaB363zH7cu', '0.00', 'tutor', 1, '2026-03-20 05:28:29', '2026-03-20 05:28:29'),
(2, 'Дарина', 'Андреева', NULL, 'darinka@gmail.com', '+79177686278', '$2y$10$LHnbfzHqSvrANQUh2ApxV.l6Q9IdOrMJh3C73QMoomKDc/dZeLlcW', '0.00', 'student', NULL, '2026-03-26 02:08:40', '2026-03-26 02:08:40'),
(3, 'Арина', 'Латыпова', NULL, 'arina333@gmail.com', '+79175626874', '$2y$10$hyNXwTixQ9EdA2m/0H26zugLhF215ufMm8w54oaPj/o2SxEwiug6y', '0.00', 'student', NULL, '2026-03-26 05:07:07', '2026-03-26 05:07:07'),
(4, 'Евгений', 'Гузаев', NULL, 'EvgexaGuzaev@yandex.ru', '891775852589', '$2y$10$Za258WANlsqNj.p6yWv.7O2cTLYu/ZYgS61autL9H/ZCRUs2EisAG', '0.00', 'tutor', NULL, '2026-03-26 05:11:19', '2026-03-26 05:11:19'),
(5, 'Сабина', 'Салихова', NULL, 'sabi@gmail.com', '897447585689', '$2y$10$qIkvMQBYmFuyD05a4jTb8.IkYJv071CYzr00ztP5z07kJaUIUX3OC', '10.00', 'student', NULL, '2026-04-04 02:09:21', '2026-05-17 07:34:42'),
(7, 'Дарина', 'Андреева', 'avatars/KpeSjWCGQEpCGmuZi4ICV1FPEDJeuaBkWk5zBLxL.jpg', 'darina123@gmail.com', '+79177686245', '$2y$10$9BOidoCDnjh0WP2SPHhhqOto5jo2Iq0ubSU45kXr9xJhlI7FQIoUu', '13510.00', 'student', NULL, '2026-04-13 06:17:29', '2026-05-15 08:23:40'),
(8, 'Екатерина', 'Вагапова', 'avatars/1779103254_________fulloop_png', 'aliina1212@gmail.com', '891775852589', '$2y$10$AvVZ6Xkobw1mP2TwwNZk5OBNAhnxL8.heQXw7VJdm21PZb0EoOKla', '52010.00', 'student', NULL, '2026-04-15 01:07:17', '2026-05-18 08:20:54'),
(9, 'Денис', 'Андреев', 'avatars/1778852444_Fornecedor-Rede-Gecon.jpg', 'darina22123@gmail.com', '+79177686289', '$2y$10$kgcXZLTpw2uYO2KIPn/6MOcQ2rAM4/6NTxtNtTI0oX1KIvCKzTuPq', '45113.00', 'student', NULL, '2026-05-15 10:39:19', '2026-05-15 10:50:26'),
(10, 'Админ', 'Админ', NULL, 'admincourse@gmail.com', '+79177685784', '$2y$10$P00uO9A1N3YXd8kwYVxPPerTm0re8V0zkQILlve8rllA6zFghFbOi', '0.00', 'admin', NULL, '2026-05-19 06:19:25', '2026-05-19 06:19:25'),
(11, 'Евгений', 'Андреев', NULL, 'evgeni12@gmail.com', '891775872512', '$2y$10$I8hN9OyCVZP5Mmxjn2aIeOXvCqwnoD6PHpsU/R7MMTIGBaH/UKWGe', '0.00', 'student', NULL, '2026-05-19 15:27:55', '2026-05-19 15:27:55'),
(12, 'Лилия', 'Ахметова', NULL, 'lili123@gmail.com', '+79177681568', '$2y$10$/DazrGcvRi9C5I0ruimUM.CHhyyD8FkQ.2moDMYdLV3QAwh8e83lC', '0.00', 'tutor', NULL, '2026-05-19 15:44:51', '2026-05-19 15:44:51'),
(13, 'Андрей', 'Андреев', NULL, 'andrew11@gmail.com', '+79177686478', '$2y$10$MqKX3Ue5mpZziIYEQt6w.eXMXoKYkANqmm/LJvwSg0mJSyjK7GzGG', '0.00', 'tutor', 7, '2026-05-26 05:10:56', '2026-05-26 05:10:56'),
(14, 'Тимур', 'Латыпов', NULL, 'timka123@gmail.com', '891775852589', '$2y$10$VhtZ9gZv7BWcywFo44TIde/Iv1VatbYql6j79iFwxv9zg.04ntcHW', '0.00', 'student', NULL, '2026-05-28 11:18:52', '2026-05-28 11:18:52');

-- --------------------------------------------------------

--
-- Структура таблицы `video_lessons`
--

CREATE TABLE `video_lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `video_lessons`
--

INSERT INTO `video_lessons` (`id`, `course_id`, `title`, `video_url`, `created_at`, `updated_at`) VALUES
(1, 1, 'Введение в курс', 'https://rutube.ru/play/embed/9e007c800c13058d31e9a220794224d5', '2026-03-15 07:28:47', '2026-03-15 07:28:47'),
(2, 1, '7 класс полностью', 'https://rutube.ru/play/embed/9e007c800c13058d31e9a220794224d5', '2026-03-24 07:50:37', '2026-03-24 07:50:37'),
(3, 18, 'Итоговое сочинение, с чего начать', 'https://rutube.ru/play/embed/9e007c800c13058d31e9a220794224d5', '2026-05-18 20:42:08', '2026-05-18 20:42:08'),
(8, 29, 'Моль. Масса.', 'https://rutube.ru/video/391cd3e902dceb3d438540020dcde118/?r=plwd', '2026-05-26 05:28:59', '2026-05-26 05:28:59'),
(9, 29, 'Состав атома', 'https://rutube.ru/video/4e0f2fb8a05c92f12f503387007880ca/?r=plwd', '2026-05-26 05:28:59', '2026-05-26 05:28:59'),
(10, 29, 'Периодическая таблица', 'https://rutube.ru/video/58669177c67515ab8bd08b4e022b2033/?r=plwd', '2026-05-26 05:28:59', '2026-05-26 05:28:59'),
(11, 29, 'Спектры. Практическая часть', 'https://rutube.ru/video/62a8637d829632b129e0400cb64cc6d5/?r=plwd', '2026-05-26 05:28:59', '2026-05-26 05:28:59'),
(12, 29, 'Газовые законы', 'https://rutube.ru/video/b9f26672067d92f7df5c922256a761ff/?r=plwd', '2026-05-26 07:50:49', '2026-05-26 07:50:49');

-- --------------------------------------------------------

--
-- Структура таблицы `video_views`
--

CREATE TABLE `video_views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_lesson_id` bigint(20) UNSIGNED NOT NULL,
  `watched_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `video_views`
--

INSERT INTO `video_views` (`id`, `user_id`, `video_lesson_id`, `watched_at`) VALUES
(1, 7, 1, '2026-05-15 12:20:11'),
(2, 7, 2, '2026-05-15 12:20:19'),
(3, 8, 1, '2026-05-17 13:36:40'),
(4, 8, 2, '2026-05-17 14:31:04'),
(5, 7, 8, '2026-05-26 08:02:41'),
(6, 7, 9, '2026-05-26 08:02:45'),
(7, 7, 10, '2026-05-26 08:02:54'),
(8, 7, 11, '2026-05-26 08:02:59'),
(9, 7, 12, '2026-05-26 08:05:14');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_student_id_foreign` (`student_id`),
  ADD KEY `appointments_tutor_id_foreign` (`tutor_id`),
  ADD KEY `appointments_course_id_foreign` (`course_id`);

--
-- Индексы таблицы `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificates_user_id_course_id_unique` (`user_id`,`course_id`),
  ADD KEY `certificates_course_id_foreign` (`course_id`),
  ADD KEY `certificates_course_progress_id_foreign` (`course_progress_id`);

--
-- Индексы таблицы `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `conversations_course_id_student_id_tutor_id_unique` (`student_id`,`tutor_id`),
  ADD KEY `conversations_tutor_id_foreign` (`tutor_id`);

--
-- Индексы таблицы `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_slug_unique` (`slug`),
  ADD KEY `courses_subject_id_foreign` (`subject_id`),
  ADD KEY `courses_tutor_id_foreign` (`tutor_id`);

--
-- Индексы таблицы `course_progress`
--
ALTER TABLE `course_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_progress_user_course_unique` (`user_id`,`course_id`),
  ADD KEY `course_progress_user_id_index` (`user_id`),
  ADD KEY `course_progress_course_id_index` (`course_id`),
  ADD KEY `course_progress_is_completed_index` (`is_completed`);

--
-- Индексы таблицы `homework_tasks`
--
ALTER TABLE `homework_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `homework_tasks_course_id_foreign` (`course_id`),
  ADD KEY `homework_tasks_student_id_foreign` (`student_id`),
  ADD KEY `homework_tasks_tutor_id_foreign` (`tutor_id`),
  ADD KEY `homework_tasks_status_index` (`status`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`),
  ADD KEY `messages_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tutor_ratings_tutor_id_student_id_unique` (`tutor_id`,`student_id`),
  ADD KEY `tutor_ratings_tutor_id_index` (`tutor_id`),
  ADD KEY `tutor_ratings_rating_index` (`rating`),
  ADD KEY `tutor_ratings_created_at_index` (`created_at`),
  ADD KEY `tutor_ratings_student_id_foreign` (`student_id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_user_id_course_id_unique` (`user_id`,`course_id`),
  ADD KEY `reviews_course_id_foreign` (`course_id`);

--
-- Индексы таблицы `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subjects_slug_unique` (`slug`);

--
-- Индексы таблицы `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `subscriptions_tariff_id_foreign` (`tariff_id`);

--
-- Индексы таблицы `tariffs`
--
ALTER TABLE `tariffs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tariffs_slug_unique` (`slug`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_subject_id_foreign` (`subject_id`);

--
-- Индексы таблицы `video_lessons`
--
ALTER TABLE `video_lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_lessons_course_id_foreign` (`course_id`);

--
-- Индексы таблицы `video_views`
--
ALTER TABLE `video_views`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `video_views_user_id_video_lesson_id_unique` (`user_id`,`video_lesson_id`),
  ADD KEY `video_views_user_id_foreign` (`user_id`),
  ADD KEY `video_views_video_lesson_id_foreign` (`video_lesson_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT для таблицы `course_progress`
--
ALTER TABLE `course_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `homework_tasks`
--
ALTER TABLE `homework_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблицы `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `tariffs`
--
ALTER TABLE `tariffs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `video_lessons`
--
ALTER TABLE `video_lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `video_views`
--
ALTER TABLE `video_views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_course_progress_id_foreign` FOREIGN KEY (`course_progress_id`) REFERENCES `course_progress` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `certificates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `course_progress`
--
ALTER TABLE `course_progress`
  ADD CONSTRAINT `course_progress_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `homework_tasks`
--
ALTER TABLE `homework_tasks`
  ADD CONSTRAINT `homework_tasks_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `homework_tasks_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `homework_tasks_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `tutor_ratings_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_ratings_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_tariff_id_foreign` FOREIGN KEY (`tariff_id`) REFERENCES `tariffs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `video_lessons`
--
ALTER TABLE `video_lessons`
  ADD CONSTRAINT `video_lessons_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `video_views`
--
ALTER TABLE `video_views`
  ADD CONSTRAINT `video_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_views_video_lesson_id_foreign` FOREIGN KEY (`video_lesson_id`) REFERENCES `video_lessons` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
