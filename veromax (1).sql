-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 09:23 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `veromax`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` enum('draft','published') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `focus_keyphrase` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `keyphrase_synonym` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `featured_image`, `meta_title`, `meta_keywords`, `meta_description`, `status`, `created_at`, `focus_keyphrase`, `seo_title`, `keyphrase_synonym`) VALUES
(1, 'dfffffffffffffffffffffgggg', '1000-mah', '<p>ggggggg</p>', '/', NULL, NULL, NULL, 'published', '2025-09-19 15:34:52', NULL, NULL, NULL),
(2, 'eeeeee', 'rrr', '<p>eerrd</p>', '/../uploads/68cd7843e3e53_blog2.jpeg', NULL, NULL, NULL, 'published', '2025-09-19 15:35:31', NULL, NULL, NULL),
(3, 'rrff', 'ddddddd', '<p>dddd</p>', '/../uploads/68cd7863191f6_blog4.jpeg', NULL, NULL, NULL, 'published', '2025-09-19 15:36:03', NULL, NULL, NULL),
(4, 'ddd', 'ssssss', '<p>eewwsssdd</p>', '/../uploads/68cd78a6e6e80_iphone 17.jpeg', NULL, NULL, NULL, 'published', '2025-09-19 15:37:10', NULL, NULL, NULL),
(6, 'SketchUp: Intuitive 3D Modeling Software ', 'sketchup-intuitive-3d-modeling-software', '<h2><strong>SketchUp: Intuitive 3D Modeling Software for Designers, Architects &amp; Creatives</strong></h2><p>SketchUp is your go-to solution for powerful, easy-to-use 3D modeling software trusted by architects, engineers, interior designers, construction professionals, and creatives around the world. Known for its precision, versatility, and user-friendly interface, SketchUp helps bring your design ideas to life—from concept to construction.</p><p>Whether you\'re designing residential homes, commercial buildings, landscape architecture, or product prototypes, SketchUp offers a complete suite of tools for fast, accurate, and highly detailed 3D modeling. With industry-leading features like real-time collaboration, customizable extensions, cloud-based storage, and photorealistic rendering via V-Ray, SketchUp empowers professionals to visualize, iterate, and communicate with clarity.</p><p>Explore a range of SketchUp products including <strong>SketchUp Pro</strong>, <strong>SketchUp Studio</strong>, and <strong>SketchUp Go</strong>, each tailored to suit different workflows and project sizes. With support for both Mac and Windows, plus seamless integration with tools like LayOut, Trimble Connect, and 3D Warehouse, SketchUp ensures a streamlined design process from start to finish.</p><p>Backed by a vast library of plugins, real-world model components, and dynamic design features, SketchUp is ideal for BIM workflows, architectural visualization, 3D printing, and interior design projects. Whether you\'re a beginner or a seasoned professional, SketchUp offers scalable solutions to match your creative needs.</p><p>With flexible licensing, competitive pricing, and robust customer support, SketchUp delivers exceptional value and performance. Upgrade your design workflow with SketchUp—<strong>the smart choice for 3D modeling and architectural design.</strong></p><h2>&nbsp;</h2>', '../uploads/68ecca314eadb_welcome banner.png', NULL, NULL, 'eeee', 'published', '2025-09-19 16:48:49', 'wwww', 'ddd', 'ffff');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `blog_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` enum('pending','approved','deleted') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `blog_id`, `content`, `status`, `created_at`, `name`, `email`) VALUES
(18, 6, 'ooppp', 'pending', '2025-10-14 14:58:56', 'Joseph', 'ogbudugodwin6@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$YOUR_HASHED_PASSWORD_HERE', '2025-09-19 15:01:14'),
(2, 'Ogbudu_Godwin', '$2y$10$YOUR_HASHED_PASSWORD_HERE', '2025-09-19 15:09:10'),
(8, 'Ogbudu_Okereke', '$2y$10$ZSnuUNn0lrwUcqUv3jFiGOyAdvb6kfQrKtlLF4b.f69S9uohbSSz.', '2025-09-19 15:15:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_id` (`blog_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
