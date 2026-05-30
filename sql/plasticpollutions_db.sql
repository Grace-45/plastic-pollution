-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 23, 2026 at 02:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Create and select the database
--
CREATE DATABASE IF NOT EXISTS `plasticpollutions_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `plasticpollutions_db`;

-- --------------------------------------------------------

--
-- Table structure for table `app_meta`
--

CREATE TABLE `app_meta` (
  `meta_key` varchar(50) NOT NULL,
  `meta_value` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_meta`
--

INSERT IGNORE INTO `app_meta` (`meta_key`, `meta_value`) VALUES
('visits', 1375);

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `author` varchar(100) NOT NULL DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT IGNORE INTO `blog_posts` (`id`, `title`, `content`, `image_url`, `author`, `created_at`) VALUES
(1, 'The Ocean Plastic Crisis: What You Need to Know', 'Every year, 8 million metric tons of plastic enter our oceans. This staggering figure represents one of the greatest environmental challenges of our time.\n\nAt Pentecost University, we are committed to reversing this trend through education, activism, and direct cleanup action on local water bodies.\n\nJoin us this Saturday for our monthly beach cleanup drive at Labadi Beach. Every piece of plastic collected is a victory for our ecosystem.', NULL, 'PlasticPollutions Team', '2026-05-20 21:35:05'),
(2, 'Student-Led Recycling Initiative Hits 1,000kg Milestone', 'This month, our student volunteer network achieved a landmark milestone: 1,000kg of plastic waste collected and properly sorted for recycling on our campus.\n\nThis achievement is the result of months of hard work, awareness campaigns, and the dedication of over 200 student volunteers who gave their time to sort waste at campus bins daily.\n\nWe are incredibly proud and will continue to raise our targets for next semester.', NULL, 'Environmental Action Group', '2026-05-20 21:35:05'),
(3, 'Understanding Microplastics and Why They Matter', 'You cannot see them with the naked eye, but microplastics are everywhere — in our water, our soil, and increasingly, in our bodies.\n\nMicroplastics are tiny plastic fragments less than 5mm in size. They come from the breakdown of larger plastic items and from industrial processes. Studies have found them in fish, seafood, and even in human blood samples.\n\nOur strategy involves pushing for policy changes that phase out single-use plastics at the source, which is the only effective long-term solution.', NULL, 'Research & Advocacy Team', '2026-05-20 21:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `donation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL CHECK (`amount` > 0),
  `payment_method` varchar(50) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'completed',
  `donation_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `attempt_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `email` varchar(100) NOT NULL,
  `attempt_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `was_successful` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT IGNORE INTO `login_attempts` (`attempt_id`, `ip_address`, `email`, `attempt_time`, `was_successful`) VALUES
(1, '::1', 'testuser_2930@plastic.com', '2026-05-21 10:44:45', 1),
(2, '::1', 'testuser_6605@plastic.com', '2026-05-21 10:44:56', 1),
(3, '::1', 'cyphertv44@gmail.com', '2026-05-21 16:02:05', 1),
(4, '::1', 'admin@plasticpollutions.com', '2026-05-21 16:59:35', 1);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petitions`
--

CREATE TABLE `petitions` (
  `petition_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `petition_title` varchar(100) NOT NULL,
  `signature_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pledges`
--

CREATE TABLE `pledges` (
  `pledge_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pledge_type` varchar(100) NOT NULL,
  `pledge_text` text DEFAULT NULL,
  `pledge_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pledges`
--

INSERT IGNORE INTO `pledges` (`pledge_id`, `user_id`, `pledge_type`, `pledge_text`, `pledge_date`) VALUES
(1, 6, 'cleanups', 'I will participate in cleanup events', '2026-05-21 16:06:22');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT IGNORE INTO `posts` (`post_id`, `author_id`, `title`, `content`, `image_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'The Ocean Plastic Crisis: What You Need to Know', 'Every year, 8 million metric tons of plastic enter our oceans. This staggering figure represents one of the greatest environmental challenges of our time.\n\nAt Pentecost University, we are committed to reversing this trend through education, activism, and direct cleanup action on local water bodies.\n\nJoin us this Saturday for our monthly beach cleanup drive at Labadi Beach. Every piece of plastic collected is a victory for our ecosystem.', NULL, 0, 'published', '2026-05-20 21:48:37', '2026-05-20 21:48:37'),
(2, 1, 'Student-Led Recycling Initiative Hits 1,000kg Milestone', 'This month, our student volunteer network achieved a landmark milestone: 1,000kg of plastic waste collected and properly sorted for recycling on our campus.\n\nThis achievement is the result of months of hard work, awareness campaigns, and the dedication of over 200 student volunteers who gave their time to sort waste at campus bins daily.\n\nWe are incredibly proud and will continue to raise our targets for next semester.', NULL, 0, 'published', '2026-05-20 21:48:37', '2026-05-20 21:48:37'),
(3, 1, 'Understanding Microplastics and Why They Matter', 'You cannot see them with the naked eye, but microplastics are everywhere — in our water, our soil, and increasingly, in our bodies.\n\nMicroplastics are tiny plastic fragments less than 5mm in size. They come from the breakdown of larger plastic items and from industrial processes. Studies have found them in fish, seafood, and even in human blood samples.\n\nOur strategy involves pushing for policy changes that phase out single-use plastics at the source, which is the only effective long-term solution.', NULL, 0, 'published', '2026-05-20 21:48:37', '2026-05-20 21:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_reg_number` varchar(10) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','executive','admin') DEFAULT 'user',
  `failed_attempts` int(1) DEFAULT 0,
  `lockout_time` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT IGNORE INTO `users` (`user_id`, `unique_reg_number`, `first_name`, `last_name`, `email`, `password_hash`, `role`, `failed_attempts`, `lockout_time`, `created_at`, `updated_at`, `is_deleted`, `reset_token`, `reset_expires`, `is_admin`) VALUES
(1, 'PU000001', 'System', 'Administrator', 'admin@plasticpollutions.com', '$2y$10$MNyMkB7FuwuOh/o0agU3leCf0b0mpMBN/e0ODyTBKjEZBUQIscsW.', 'admin', 0, NULL, '2026-05-19 01:23:25', '2026-05-21 15:15:45', 0, NULL, NULL, 1),
(4, 'PU166031', 'Test', 'User', 'testuser_2930@plastic.com', '$2y$10$ghT748wtL7lI170F7KYhPenIJuwohTTK.DwnrvmRMbnKVHTeUry9O', 'user', 0, NULL, '2026-05-21 10:44:45', '2026-05-21 10:44:45', 0, NULL, NULL, 0),
(5, 'PU504208', 'Test', 'User', 'testuser_6605@plastic.com', '$2y$10$GOSKQBo0rayZpSZxsmMwRO9kQgEWnUcB44uX2/XNScEbBziE5Xmt2', 'user', 0, NULL, '2026-05-21 10:44:56', '2026-05-21 10:44:56', 0, NULL, NULL, 0),
(6, 'PU317574', 'Cypher', 'Tv', 'cyphertv44@gmail.com', '$2y$10$ZDT4VI/lUseup2JyHYibmu27oriT1t9jHl3yYPNiL89PQkptPJxwm', 'user', 0, NULL, '2026-05-21 16:01:17', '2026-05-21 16:03:25', 0, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `visitor_counter`
--

CREATE TABLE `visitor_counter` (
  `counter_id` int(1) NOT NULL DEFAULT 1,
  `total_visits` bigint(20) DEFAULT 0,
  `unique_visitors` bigint(20) DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_counter`
--

INSERT IGNORE INTO `visitor_counter` (`counter_id`, `total_visits`, `unique_visitors`, `last_updated`) VALUES
(1, 1375, 843, '2026-05-21 21:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `volunteer_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `availability` varchar(100) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `status` enum('pending','approved','active') DEFAULT 'pending',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `volunteers`
--

INSERT IGNORE INTO `volunteers` (`volunteer_id`, `user_id`, `full_name`, `email`, `phone`, `availability`, `skills`, `status`, `registered_at`) VALUES
(1, 6, 'Isaac gut', 'isaacgut@gmail.com', '0244657585', 'Weekends', 'Data Auditing', 'pending', '2026-05-21 16:06:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_meta`
--
ALTER TABLE `app_meta`
  ADD PRIMARY KEY (`meta_key`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`donation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`attempt_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `petitions`
--
ALTER TABLE `petitions`
  ADD PRIMARY KEY (`petition_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pledges`
--
ALTER TABLE `pledges`
  ADD PRIMARY KEY (`pledge_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `unique_reg_number` (`unique_reg_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visitor_counter`
--
ALTER TABLE `visitor_counter`
  ADD PRIMARY KEY (`counter_id`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`volunteer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `attempt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `petitions`
--
ALTER TABLE `petitions`
  MODIFY `petition_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pledges`
--
ALTER TABLE `pledges`
  MODIFY `pledge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `volunteer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `petitions`
--
ALTER TABLE `petitions`
  ADD CONSTRAINT `petitions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `pledges`
--
ALTER TABLE `pledges`
  ADD CONSTRAINT `pledges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD CONSTRAINT `volunteers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
