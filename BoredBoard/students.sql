-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2026 at 03:54 AM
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
-- Database: `students`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` datetime NOT NULL,
  `completed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `class_id`, `title`, `description`, `due_date`, `completed`) VALUES
(1, 1, 'Problem Set 4', 'Complete questions 1–12', '2026-11-17 23:59:00', 0),
(2, 2, 'Speech Outline', 'Submit your outline', '2026-11-19 09:00:00', 0),
(3, 3, 'Project Milestone 2', 'Upload the updated project plan', '2026-11-20 23:59:00', 0),
(4, 5, 'Lab Report 3', 'Submit the completed lab report', '2026-11-17 17:00:00', 0),
(5, 6, 'Statistics Homework', 'Complete exercises 5.1–5.8', '2026-11-19 23:59:00', 0),
(6, 7, 'Coding Assignment 2', 'Submit your program and documentation', '2026-11-20 23:59:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `teacher` varchar(100) DEFAULT NULL,
  `grade` varchar(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `student_id`, `class_name`, `teacher`, `grade`) VALUES
(1, 1, 'MATH 217', 'Prof. Anderson', 'B+'),
(2, 1, 'CMST 191', 'Prof. Bennett', 'A'),
(3, 1, 'SE 250', 'Prof. Carter', 'A-'),
(4, 1, 'CSCI 212', 'Prof. Davis', 'A'),
(5, 3, 'CHEM 211', 'Prof. Wilson', 'A-'),
(6, 3, 'STAT 353', 'Prof. Thompson', 'B'),
(7, 3, 'CSCI 340', 'Prof. Martin', 'A'),
(8, 3, 'CSCI 310', 'Prof. Roberts', 'B+');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedule`
--

CREATE TABLE `class_schedule` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `weekday` varchar(10) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_schedule`
--

INSERT INTO `class_schedule` (`id`, `class_id`, `weekday`, `start_time`, `end_time`) VALUES
(1, 2, 'Monday', '09:00:00', '09:50:00'),
(2, 3, 'Monday', '13:00:00', '14:50:00'),
(3, 2, 'Tuesday', '10:00:00', '10:50:00'),
(4, 4, 'Tuesday', '14:00:00', '15:50:00'),
(5, 2, 'Thursday', '09:00:00', '09:50:00'),
(6, 4, 'Thursday', '13:00:00', '13:50:00'),
(7, 1, 'Friday', '11:00:00', '12:50:00'),
(8, 3, 'Friday', '15:00:00', '15:50:00'),
(9, 6, 'Monday', '10:00:00', '10:50:00'),
(10, 7, 'Monday', '14:00:00', '15:50:00'),
(11, 6, 'Tuesday', '09:00:00', '10:50:00'),
(12, 8, 'Tuesday', '13:00:00', '13:50:00'),
(13, 6, 'Thursday', '11:00:00', '11:50:00'),
(14, 8, 'Thursday', '14:00:00', '15:50:00'),
(15, 5, 'Friday', '09:00:00', '09:50:00'),
(16, 7, 'Friday', '13:00:00', '13:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`) VALUES
(1, 'Study', 'Review chapters 4 through 6 for the chemistry exam'),
(2, 'Resource', 'Link to useful course material'),
(3, 'test', 'test'),
(12, 'test5', 'test5');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `GPA` float NOT NULL,
  `password` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `year`, `GPA`, `password`) VALUES
(1, 'Tom Scott', 'TScott@gmail.com', 2, 3.2, 'Tomisbored'),
(2, 'Bill Johnson', 'BJohnson@gmail.com', 1, 3.1, 'Billisbored'),
(3, 'Mary Sanders', 'MSanders@gmail.com', 3, 3.6, 'Maryisbored');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `class_schedule`
--
ALTER TABLE `class_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `class_schedule`
--
ALTER TABLE `class_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `class_schedule`
--
ALTER TABLE `class_schedule`
  ADD CONSTRAINT `class_schedule_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
