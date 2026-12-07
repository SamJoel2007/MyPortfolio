-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 05:45 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `devwithsam`
--

-- --------------------------------------------------------

--
-- Table structure for table `cms_settings`
--

CREATE TABLE `cms_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cms_settings`
--

INSERT INTO `cms_settings` (`setting_key`, `setting_value`) VALUES
('portfolio_content_seeded', '1');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `topic` int(11) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `topic`, `message`) VALUES
(2, 'Sam Gladson', 1, 'Hello this is a test message');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_education`
--

CREATE TABLE `portfolio_education` (
  `id` int(11) NOT NULL,
  `level` varchar(180) NOT NULL,
  `score` varchar(180) NOT NULL,
  `institution` varchar(220) NOT NULL,
  `description` text NOT NULL,
  `detail_left` varchar(180) NOT NULL,
  `detail_right` varchar(180) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_education`
--

INSERT INTO `portfolio_education` (`id`, `level`, `score`, `institution`, `description`, `detail_left`, `detail_right`, `sort_order`) VALUES
(1, 'Undergraduate', 'CGPA: 8.3 / 10', 'SRM Easwari Engineering College', 'B.E. Computer Science and Engineering — Second Year Student', 'Chennai, Tamil Nadu', 'In Progress', 0),
(2, 'Secondary & Higher Secondary', '12th: 80% / 10th: 81%', 'Montfort Matriculation Higher Secondary School', 'Higher Secondary & Secondary School Education', 'STEM & Computer Science Track', 'Completed', 1);

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_experience`
--

CREATE TABLE `portfolio_experience` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `company` varchar(180) NOT NULL,
  `employment_type` varchar(120) NOT NULL,
  `period` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_experience`
--

INSERT INTO `portfolio_experience` (`id`, `title`, `company`, `employment_type`, `period`, `description`, `sort_order`) VALUES
(1, 'Freelancer', 'Lapiz Digital Services', 'Freelancer', 'Current · Active Engagement', 'Continuing collaboration with Lapiz Digital Services as an independent freelancer, architecting full-stack web features, optimizing backend workflows, and delivering production solutions.', 0),
(2, 'Full Stack Developer', 'Lapiz Digital Services', 'Onsite Internship', 'Second Internship', 'Completed an onsite full-stack development internship focused on end-to-end web application engineering, database integration, responsive UI design, and production deployment workflows.', 1),
(3, 'Full Stack Web Developer', 'Victory Visions Software Development Company', 'Onsite Internship', 'First Internship', 'Built and maintained full-stack web solutions onsite, translating client requirements into clean frontend interfaces and reliable PHP/MySQL and JavaScript backend logic.', 2);

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_projects`
--

CREATE TABLE `portfolio_projects` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `category` varchar(60) NOT NULL,
  `category_label` varchar(80) NOT NULL,
  `description` text NOT NULL,
  `technologies` text NOT NULL,
  `image_url` varchar(500) NOT NULL DEFAULT '',
  `link_url` varchar(500) NOT NULL DEFAULT '',
  `link_label` varchar(100) NOT NULL DEFAULT '',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_projects`
--

INSERT INTO `portfolio_projects` (`id`, `title`, `category`, `category_label`, `description`, `technologies`, `image_url`, `link_url`, `link_label`, `sort_order`) VALUES
(1, 'AI Chatbot Assistant', 'ai-apps', 'AI & Apps', 'Conversational AI assistant engineered for intelligent, context-aware, and responsive user interactions across everyday queries and productivity tasks.', 'Python, NLP / AI', '', 'https://github.com/SamJoel2007', 'GitHub', 0),
(2, 'AI Code Generating Bot using LLM (Ollama)', 'ai-apps', 'AI & Apps', 'Local LLM-powered code generation tool running on Ollama for fast, offline-capable, and privacy-first developer coding workflows.', 'Ollama, Local LLM, Python', '', 'https://github.com/SamJoel2007', 'GitHub', 1),
(3, 'Revelation', 'game-dev', 'Game Dev', 'Original Roblox horror game featuring atmospheric suspense, custom gameplay scripting, dynamic lighting, and immersive interactive environments.', 'Roblox Studio, Lua, Horror', '', '', 'Roblox', 2),
(4, 'DevWithSam', 'web', 'Web', 'Personal engineering and cybersecurity portfolio built with clean responsive architecture, category filtering, and PHP backend contact handling.', 'HTML/CSS/JS, PHP', '', '#about', 'Live', 3),
(5, 'Wallibear', 'web', 'Web', 'Free wallpaper web platform offering curated high-resolution wallpapers with clean visual browsing, fast search, and instant downloads.', 'HTML/CSS/JS, PHP/MySQL', '', 'https://github.com/SamJoel2007', 'GitHub', 4),
(6, 'AceBeats', 'ai-apps', 'AI & Apps', 'Android application designed for streaming and listening to focus-enhancing binaural beats for deep study, relaxation, and productivity.', 'Android, Java / .NET MAUI', '', 'https://github.com/SamJoel2007', 'GitHub', 5);

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_skills`
--

CREATE TABLE `portfolio_skills` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `subtitle` varchar(180) NOT NULL,
  `items` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_skills`
--

INSERT INTO `portfolio_skills` (`id`, `title`, `subtitle`, `items`, `sort_order`) VALUES
(1, 'Web & Backend', 'A / Frontend & Relational Data', 'HTML\nCSS\nJavaScript (JS)\nPHP\nMySQL', 0),
(2, 'Programming & .NET', 'B / Cross-Platform & Desktop', 'Python\nJava\nC# .NET Basics\n.NET MAUI\n.NET WinForms Applications', 1),
(3, 'Cybersecurity & OSINT', 'C / Recon, Packet Analysis & Linux', 'Linux\nNmap\nWireshark\nMetasploit\nhping3\nOSINT Tools', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cms_settings`
--
ALTER TABLE `cms_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_education`
--
ALTER TABLE `portfolio_education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_experience`
--
ALTER TABLE `portfolio_experience`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_projects`
--
ALTER TABLE `portfolio_projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_skills`
--
ALTER TABLE `portfolio_skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portfolio_education`
--
ALTER TABLE `portfolio_education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `portfolio_experience`
--
ALTER TABLE `portfolio_experience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `portfolio_projects`
--
ALTER TABLE `portfolio_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `portfolio_skills`
--
ALTER TABLE `portfolio_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
