-- ============================================================
--  Plastic Pollutions DB — InfinityFree Import File
--  HOW TO USE:
--    1. Create a database in InfinityFree cPanel → MySQL Databases
--    2. Open phpMyAdmin from InfinityFree cPanel
--    3. Click your database name on the left
--    4. Click "Import" → choose this file → click "Go"
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

-- ── app_meta ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `app_meta` (
  `meta_key`   varchar(50)           NOT NULL,
  `meta_value` bigint(20) UNSIGNED   NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `app_meta` (`meta_key`, `meta_value`) VALUES ('visits', 1375);

-- ── blog_posts ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id`         int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      varchar(255)     NOT NULL,
  `content`    text             NOT NULL,
  `image_url`  varchar(255)     DEFAULT NULL,
  `author`     varchar(100)     NOT NULL DEFAULT 'Admin',
  `created_at` timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4;

INSERT IGNORE INTO `blog_posts` (`id`, `title`, `content`, `image_url`, `author`, `created_at`) VALUES
(1, 'The Ocean Plastic Crisis: What You Need to Know', 'Every year, 8 million metric tons of plastic enter our oceans. This staggering figure represents one of the greatest environmental challenges of our time.\n\nAt Pentecost University, we are committed to reversing this trend through education, activism, and direct cleanup action on local water bodies.\n\nJoin us this Saturday for our monthly beach cleanup drive at Labadi Beach. Every piece of plastic collected is a victory for our ecosystem.', NULL, 'PlasticPollutions Team', '2026-05-20 21:35:05'),
(2, 'Student-Led Recycling Initiative Hits 1,000kg Milestone', 'This month, our student volunteer network achieved a landmark milestone: 1,000kg of plastic waste collected and properly sorted for recycling on our campus.\n\nThis achievement is the result of months of hard work, awareness campaigns, and the dedication of over 200 student volunteers who gave their time to sort waste at campus bins daily.\n\nWe are incredibly proud and will continue to raise our targets for next semester.', NULL, 'Environmental Action Group', '2026-05-20 21:35:05'),
(3, 'Understanding Microplastics and Why They Matter', 'You cannot see them with the naked eye, but microplastics are everywhere — in our water, our soil, and increasingly, in our bodies.\n\nMicroplastics are tiny plastic fragments less than 5mm in size. They come from the breakdown of larger plastic items and from industrial processes. Studies have found them in fish, seafood, and even in human blood samples.\n\nOur strategy involves pushing for policy changes that phase out single-use plastics at the source, which is the only effective long-term solution.', NULL, 'Research & Advocacy Team', '2026-05-20 21:35:05');

-- ── contact_messages ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id`         int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       varchar(100)     NOT NULL,
  `email`      varchar(190)     NOT NULL,
  `subject`    varchar(200)     NOT NULL,
  `message`    text             NOT NULL,
  `created_at` timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── users ─────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `user_id`           int(11)      NOT NULL AUTO_INCREMENT,
  `unique_reg_number` varchar(10)  NOT NULL,
  `first_name`        varchar(50)  NOT NULL,
  `last_name`         varchar(50)  NOT NULL,
  `email`             varchar(100) NOT NULL,
  `password_hash`     varchar(255) NOT NULL,
  `role`              enum('user','executive','admin') DEFAULT 'user',
  `failed_attempts`   int(1)       DEFAULT 0,
  `lockout_time`      datetime     DEFAULT NULL,
  `created_at`        timestamp    NOT NULL DEFAULT current_timestamp(),
  `updated_at`        timestamp    NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted`        tinyint(1)   DEFAULT 0,
  `reset_token`       varchar(64)  DEFAULT NULL,
  `reset_expires`     datetime     DEFAULT NULL,
  `is_admin`          tinyint(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `unique_reg_number` (`unique_reg_number`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=7;

-- Admin account  (password: Admin@123  — change after first login!)
INSERT IGNORE INTO `users` (`user_id`,`unique_reg_number`,`first_name`,`last_name`,`email`,`password_hash`,`role`,`failed_attempts`,`lockout_time`,`created_at`,`updated_at`,`is_deleted`,`reset_token`,`reset_expires`,`is_admin`) VALUES
(1,'PU000001','System','Administrator','admin@plasticpollutions.com','$2y$10$MNyMkB7FuwuOh/o0agU3leCf0b0mpMBN/e0ODyTBKjEZBUQIscsW.','admin',0,NULL,'2026-05-19 01:23:25','2026-05-21 15:15:45',0,NULL,NULL,1);

-- ── donations ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `donations` (
  `donation_id`    int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`        int(11)      NOT NULL,
  `amount`         decimal(10,2) NOT NULL CHECK (`amount` > 0),
  `payment_method` varchar(50)  NOT NULL,
  `message`        text         DEFAULT NULL,
  `status`         enum('pending','completed','failed') DEFAULT 'completed',
  `donation_date`  timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`donation_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── login_attempts ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `attempt_id`     int(11)     NOT NULL AUTO_INCREMENT,
  `ip_address`     varchar(45) NOT NULL,
  `email`          varchar(100) NOT NULL,
  `attempt_time`   timestamp   NOT NULL DEFAULT current_timestamp(),
  `was_successful` tinyint(1)  DEFAULT 0,
  PRIMARY KEY (`attempt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── messages ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `messages` (
  `message_id`   int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`      int(11)      DEFAULT NULL,
  `name`         varchar(100) NOT NULL,
  `email`        varchar(100) NOT NULL,
  `subject`      varchar(200) NOT NULL,
  `message`      text         NOT NULL,
  `status`       enum('unread','read','replied') DEFAULT 'unread',
  `submitted_at` timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`message_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── petitions ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `petitions` (
  `petition_id`     int(11)     NOT NULL AUTO_INCREMENT,
  `user_id`         int(11)     NOT NULL,
  `petition_title`  varchar(100) NOT NULL,
  `signature_date`  timestamp   NOT NULL DEFAULT current_timestamp(),
  `ip_address`      varchar(45) DEFAULT NULL,
  PRIMARY KEY (`petition_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── pledges ───────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `pledges` (
  `pledge_id`   int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `pledge_type` varchar(100) NOT NULL,
  `pledge_text` text         DEFAULT NULL,
  `pledge_date` timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`pledge_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── posts ─────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `posts` (
  `post_id`    int(11)      NOT NULL AUTO_INCREMENT,
  `author_id`  int(11)      NOT NULL,
  `title`      varchar(200) NOT NULL,
  `content`    text         NOT NULL,
  `image_url`  varchar(255) DEFAULT NULL,
  `views`      int(11)      DEFAULT 0,
  `status`     enum('draft','published') DEFAULT 'published',
  `created_at` timestamp    NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp    NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`post_id`),
  KEY `author_id` (`author_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4;

INSERT IGNORE INTO `posts` (`post_id`,`author_id`,`title`,`content`,`image_url`,`views`,`status`,`created_at`,`updated_at`) VALUES
(1,1,'The Ocean Plastic Crisis: What You Need to Know','Every year, 8 million metric tons of plastic enter our oceans.',NULL,0,'published','2026-05-20 21:48:37','2026-05-20 21:48:37'),
(2,1,'Student-Led Recycling Initiative Hits 1,000kg Milestone','This month, our student volunteer network achieved a landmark milestone: 1,000kg of plastic waste collected.',NULL,0,'published','2026-05-20 21:48:37','2026-05-20 21:48:37'),
(3,1,'Understanding Microplastics and Why They Matter','Microplastics are tiny plastic fragments less than 5mm in size.',NULL,0,'published','2026-05-20 21:48:37','2026-05-20 21:48:37');

-- ── visitor_counter ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `visitor_counter` (
  `counter_id`      int(1)     NOT NULL DEFAULT 1,
  `total_visits`    bigint(20) DEFAULT 0,
  `unique_visitors` bigint(20) DEFAULT 0,
  `last_updated`    timestamp  NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`counter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `visitor_counter` (`counter_id`,`total_visits`,`unique_visitors`) VALUES (1, 1375, 843);

-- ── volunteers ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `volunteers` (
  `volunteer_id`  int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`       int(11)      DEFAULT NULL,
  `full_name`     varchar(100) NOT NULL,
  `email`         varchar(100) NOT NULL,
  `phone`         varchar(20)  DEFAULT NULL,
  `availability`  varchar(100) DEFAULT NULL,
  `skills`        text         DEFAULT NULL,
  `status`        enum('pending','approved','active') DEFAULT 'pending',
  `registered_at` timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`volunteer_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Foreign Keys ──────────────────────────────────────────────────
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

ALTER TABLE `petitions`
  ADD CONSTRAINT `petitions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `pledges`
  ADD CONSTRAINT `pledges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `volunteers`
  ADD CONSTRAINT `volunteers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

COMMIT;
