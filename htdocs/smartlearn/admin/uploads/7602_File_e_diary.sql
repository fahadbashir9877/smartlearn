-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2022 at 03:24 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sizindb`
--

-- --------------------------------------------------------

--
-- Table structure for table `e_diary`
--

CREATE TABLE `e_diary` (
  `diary_id` int(10) NOT NULL,
  `subjectName` varchar(100) NOT NULL,
  `topic` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `taskType` varchar(10) NOT NULL,
  `startPage` int(10) NOT NULL,
  `endPage` int(10) NOT NULL,
  `uploaded_file` varchar(100) NOT NULL,
  `content` varchar(100) NOT NULL,
  `deadline` datetime(6) NOT NULL,
  `teacher_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `parent_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `e_diary`
--

INSERT INTO `e_diary` (`diary_id`, `subjectName`, `topic`, `description`, `taskType`, `startPage`, `endPage`, `uploaded_file`, `content`, `deadline`, `teacher_id`, `student_id`, `parent_id`) VALUES
(1, 'Urdu', 'Science', 'testing', 'Writing', 0, 0, '0', '0', '2022-01-27 18:42:00.000000', 1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `e_diary`
--
ALTER TABLE `e_diary`
  ADD PRIMARY KEY (`diary_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `e_diary`
--
ALTER TABLE `e_diary`
  MODIFY `diary_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
