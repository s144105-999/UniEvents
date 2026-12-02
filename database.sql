-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 09:14 PM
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
-- Database: `unievents`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `name`, `location`, `status`) VALUES
(1, 'Programming Workshop', 'SQU Campus', 'Open for registration'),
(2, 'Football Tournament', 'Sports Complex', 'Open for registration'),
(3, 'Career Development Workshop', 'Main Hall', 'Open for registration'),
(4, 'Technology Exhibition', 'Science Building', 'Open for registration'),
(5, 'Cultural Day', 'Student Center', 'Open for registration');

-- --------------------------------------------------------

--
-- Table structure for table `eventschedule`
--

CREATE TABLE `eventschedule` (
  `schedule_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eventschedule`
--

INSERT INTO `eventschedule` (`schedule_id`, `event_id`, `event_date`, `event_time`) VALUES
(1, 1, '2027-01-15', '10:00:00'),
(2, 2, '2027-01-20', '16:00:00'),
(3, 3, '2027-01-25', '10:00:00'),
(4, 4, '2027-02-05', '09:00:00'),
(5, 5, '2027-02-12', '11:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `organizerevents`
--

CREATE TABLE `organizerevents` (
  `organizer_event_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `capacity` int(11) NOT NULL,
  `registered` int(11) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `organizerevents`
--

INSERT INTO `organizerevents` (`organizer_event_id`, `event_id`, `capacity`, `registered`) VALUES
(1, 1, 30, 18),
(2, 2, 50, 32),
(3, 3, 40, 25),
(4, 4, 60, 35),
(5, 5, 100, 45);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `eventschedule`
--
ALTER TABLE `eventschedule`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `organizerevents`
--
ALTER TABLE `organizerevents`
  ADD PRIMARY KEY (`organizer_event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `eventschedule`
--
ALTER TABLE `eventschedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `organizerevents`
--
ALTER TABLE `organizerevents`
  MODIFY `organizer_event_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `eventschedule`
--
ALTER TABLE `eventschedule`
  ADD CONSTRAINT `eventschedule_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`);

--
-- Constraints for table `organizerevents`
--
ALTER TABLE `organizerevents`
  ADD CONSTRAINT `organizerevents_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
