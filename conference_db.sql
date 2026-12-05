-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 05:52 PM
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
-- Database: `conference_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `conference_info`
--

CREATE TABLE `conference_info` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `theme` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `objectives` text DEFAULT NULL,
  `audience` text DEFAULT NULL,
  `topics` text DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `capacity` int(11) DEFAULT 100,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conference_info`
--

INSERT INTO `conference_info` (`id`, `title`, `theme`, `description`, `objectives`, `audience`, `topics`, `start_date`, `end_date`, `venue`, `address`, `latitude`, `longitude`, `capacity`, `updated_at`) VALUES
(1, 'TechSci Conference 2222', 'Innovation for a Better Future', 'An international conference bringing researchers and technology professionals together.', 'Promote scientific collaboration and technological innovation.', 'Students, researchers, academics and professionals.', 'Artificial Intelligence, Robotics, Data Science, Cybersecurity', '3000-11-11 09:00:00', '3100-05-17 18:00:00', 'University Conference Center', 'Constantine, Algeria', 36.3650000, 6.6147000, 200, '2026-12-05 16:21:37');

-- --------------------------------------------------------

--
-- Table structure for table `messages_contact`
--

CREATE TABLE `messages_contact` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages_contact`
--

INSERT INTO `messages_contact` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(2, 'gas', 'shadowtoppat@gmail.com', 'ags', 'gas', '2026-12-05 13:36:02');

-- --------------------------------------------------------

--
-- Table structure for table `organizers`
--

CREATE TABLE `organizers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organizers`
--

INSERT INTO `organizers` (`id`, `name`, `email`, `password`, `role`, `institution`, `photo`, `created_at`) VALUES
(1, 'Ahmed Benali', 'ahmed@example.com', '$2y$10$qw5/yY4Y6YNAxztdabpjo.G5.Q3fPT4VrinRzNV2q0R316IT9R4QW', 'Conference Chair', 'University A', '/conference-website/assets/imgs/ahmed.png', '2026-12-05 11:57:18'),
(2, 'Sara Ali', 'sara@example.com', '$2y$10$qw5/yY4Y6YNAxztdabpjo.G5.Q3fPT4VrinRzNV2q0R316IT9R4QW', 'Scientific Coordinator', 'University B', '/conference-website/assets/imgs/sara.png', '2026-12-05 11:57:18'),
(3, 'Mohamed Karim', 'mohamed@example.com', '$2y$10$qw5/yY4Y6YNAxztdabpjo.G5.Q3fPT4VrinRzNV2q0R316IT9R4QW', 'Event Coordinator', 'University C', '/conference-website/assets/uploads/organizers/organizer_3_9c545d5b37cb5757.png', '2026-12-05 11:57:18');

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `speaker_id` int(11) DEFAULT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id`, `title`, `description`, `speaker_id`, `session_date`, `start_time`, `end_time`, `room`) VALUES
(1, 'Opening Ceremony', 'Welcome address and official opening of the scientific conference.', NULL, '2027-04-12', '09:00:00', '09:30:00', 'Main Auditorium'),
(2, 'The Future of Artificial Intelligence', 'Exploring recent advances in artificial intelligence and machine learning.', 1, '2027-04-12', '09:30:00', '10:30:00', 'Main Auditorium'),
(3, 'Cybersecurity in the Digital Era', 'Discussing modern cybersecurity challenges and digital protection.', 2, '2027-04-12', '10:45:00', '11:45:00', 'Room A'),
(4, 'Big Data and Scientific Research', 'How big data technologies are transforming scientific research.', 3, '2027-04-12', '13:00:00', '14:00:00', 'Room B'),
(5, 'Modern Software Engineering', 'New methodologies and tools for modern software development.', 4, '2027-04-13', '09:00:00', '10:00:00', 'Room A'),
(6, 'Green Technology and Sustainability', 'The role of technological innovation in sustainable development.', 5, '2027-04-13', '10:15:00', '11:15:00', 'Main Auditorium'),
(7, 'Artificial Intelligence Applications', 'Practical applications of artificial intelligence in different industries.', 1, '2027-04-13', '13:00:00', '14:00:00', 'Room B'),
(8, 'Research and Innovation Workshop', 'An interactive workshop about developing innovative scientific projects.', 3, '2027-04-14', '09:00:00', '10:30:00', 'Room A'),
(9, 'Future Perspectives in Technology', 'Discussion about emerging technologies and future scientific challenges.', 2, '2027-04-14', '11:00:00', '12:00:00', 'Main Auditorium'),
(10, 'Closing Ceremony', 'Final remarks, acknowledgements and official closing of the conference.', NULL, '2027-04-14', '14:00:00', '14:30:00', 'Main Auditorium');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `category` enum('Student','Professional','Academic') NOT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','rejected','waitlisted') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `last_name`, `first_name`, `email`, `phone`, `institution`, `category`, `certificate`, `status`, `created_at`) VALUES
(4, 'ash', 'ha', 'has@sga.com', '0859325626', 'ahshas', 'Student', 'assets/uploads/certificates/d16fe81c623815390ec89e68bc24a050.png', 'pending', '2026-12-05 16:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `registration_sessions`
--

CREATE TABLE `registration_sessions` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration_sessions`
--

INSERT INTO `registration_sessions` (`id`, `registration_id`, `session_id`) VALUES
(5, 4, 1),
(6, 4, 2),
(7, 4, 4),
(8, 4, 8),
(9, 4, 10);

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `biography` text DEFAULT NULL,
  `talk_topic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `speakers`
--

INSERT INTO `speakers` (`id`, `name`, `photo`, `biography`, `talk_topic`) VALUES
(1, 'Dr. Sarah Johnson', 'imgs/sara.png', 'Researcher specializing in artificial intelligence and machine learning.', 'The Future of Artificial Intelligence'),
(2, 'Prof. Ahmed Benali', 'imgs/ahmed.png', 'University professor and researcher in computer science.', 'Cybersecurity in the Digital Era'),
(3, 'Dr. Emily Wilson', 'imgs/sara.png', 'Scientific researcher working on data science and big data technologies.', 'Big Data and Scientific Research'),
(4, 'Dr. Karim Haddad', 'imgs/mohamed.png', 'Technology expert interested in modern software engineering.', 'Modern Software Engineering'),
(5, 'Prof. MGarciaaria', 'uploads/speakers/ce3d3f9e57d0393cf9d5689e0152459f.png', 'Professor specializing in renewable energy and sustainable development.', 'Green Technology and Sustainability');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `conference_info`
--
ALTER TABLE `conference_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages_contact`
--
ALTER TABLE `messages_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organizers`
--
ALTER TABLE `organizers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`),
  ADD KEY `speaker_id` (`speaker_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration_sessions`
--
ALTER TABLE `registration_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `conference_info`
--
ALTER TABLE `conference_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages_contact`
--
ALTER TABLE `messages_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `organizers`
--
ALTER TABLE `organizers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registration_sessions`
--
ALTER TABLE `registration_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `program_ibfk_1` FOREIGN KEY (`speaker_id`) REFERENCES `speakers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `registration_sessions`
--
ALTER TABLE `registration_sessions`
  ADD CONSTRAINT `registration_sessions_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registration_sessions_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `program` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
