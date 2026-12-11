-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 08:09 PM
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
  `room` varchar(100) DEFAULT NULL,
  `conference_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id`, `title`, `description`, `speaker_id`, `session_date`, `start_time`, `end_time`, `room`, `conference_id`) VALUES
(1, 'Opening Ceremony', 'Welcome address and official opening of the scientific conference.', NULL, '2027-04-12', '09:00:00', '09:30:00', 'Main Auditorium', 1),
(2, 'The Future of Artificial Intelligence', 'Exploring recent advances in artificial intelligence and machine learning.', 1, '2027-04-12', '09:30:00', '10:30:00', 'Main Auditorium', 1),
(3, 'Cybersecurity in the Digital Era', 'Discussing modern cybersecurity challenges and digital protection.', 2, '2027-04-12', '10:45:00', '11:45:00', 'Room A', 1),
(4, 'Big Data and Scientific Research', 'How big data technologies are transforming scientific research.', 3, '2027-04-12', '13:00:00', '14:00:00', 'Room B', NULL),
(5, 'Modern Software Engineering', 'New methodologies and tools for modern software development.', 4, '2027-04-13', '09:00:00', '10:00:00', 'Room A', NULL),
(6, 'Green Technology and Sustainability', 'The role of technological innovation in sustainable development.', 5, '2027-04-13', '10:15:00', '11:15:00', 'Main Auditorium', NULL),
(7, 'Artificial Intelligence Applications', 'Practical applications of artificial intelligence in different industries.', 1, '2027-04-13', '13:00:00', '14:00:00', 'Room B', NULL),
(8, 'Research and Innovation Workshop', 'An interactive workshop about developing innovative scientific projects.', 3, '2027-04-14', '09:00:00', '10:30:00', 'Room A', NULL),
(9, 'Future Perspectives in Technology', 'Discussion about emerging technologies and future scientific challenges.', 2, '2027-04-14', '11:00:00', '12:00:00', 'Main Auditorium', NULL),
(10, 'Closing Ceremony', 'Final remarks, acknowledgements and official closing of the conference.', NULL, '2027-04-14', '14:00:00', '14:30:00', 'Main Auditorium', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_program_conference` (`conference_id`),
  ADD KEY `fk_program_speaker` (`speaker_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_program_conference` FOREIGN KEY (`conference_id`) REFERENCES `conference_info` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_program_speaker` FOREIGN KEY (`speaker_id`) REFERENCES `speakers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `program_ibfk_1` FOREIGN KEY (`speaker_id`) REFERENCES `speakers` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;