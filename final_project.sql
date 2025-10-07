-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2025 at 03:38 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `final project`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(8, 'all news'),
(4, 'general news'),
(7, 'political news'),
(1, 'sport news');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `details` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `users_id` int(11) NOT NULL,
  `more` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `category`, `details`, `image`, `users_id`, `more`) VALUES
(2, 'blender', 'learn', 'photo about blender project', '1759725336_لقطة الشاشة 2025-09-24 013656.png', 0, NULL),
(4, '1000 شجرة', 'محلي', 'اطلقت الجامعة مبادرة زراعة 1000 شجرة لتوسيع المناطق الخضراء', '1759800800_1759715848_1759713442_الجامعة.avif', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(3) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(120) NOT NULL,
  `type` enum('manager','teacher') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `type`) VALUES
(1, 'lana', 'admin@gmail.com', 'admin', ''),
(2, 'ahmad', 'ahmad@gmail.com', '4321', ''),
(3, 'ahmad', 'ahmad@gmail.com', '4321', ''),
(4, 'lana', 'admin@gmail.com', '$2y$10$e1NxKgD293wHTPQc.DJ6zugnxu7J9zP2UugdTwexTHUwf4eJRiaea', ''),
(5, '', 'admin@gmail.com', '$2y$10$AcFRculkmP/175N5o8nkEeuLJRtBVlpZ2OIRBbhCLGOvvxAL4Ro36', ''),
(6, 'mary', 'mary@gmail.com', '$2y$10$gOgmqisrZjzLzXehr8U6L.xetT6cK8aK7WcuVeTtHajP6vocFQJA2', ''),
(7, 'lolo', 'lolo@gmail.com', '$2y$10$PnJimNTUlBx64cs/CVfkzuSErS8lUzyZGkVtI.h9VFnpuGTdk3WhO', ''),
(8, 'lolo', 'lolo@gmail.com', '$2y$10$Q/ZaIYGloKPe5knkGKVjzulXsEHOSAgRBESkbNQp9vGLKJL.dNshS', ''),
(9, 'lolo', 'lolo@gmail.com', '$2y$10$8h34Y9yYs4Gl9YLJoMYR2.pE8//wyU/gdNCyM0b3p/OmZEXnvr8si', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
