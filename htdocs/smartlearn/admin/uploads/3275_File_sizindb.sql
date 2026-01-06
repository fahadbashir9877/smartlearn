-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2021 at 03:45 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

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
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `attendance` varchar(255) NOT NULL,
  `attendanceDay` varchar(50) NOT NULL,
  `attendanceDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `class_id` int(10) NOT NULL,
  `className` varchar(20) NOT NULL,
  `classStrength` int(20) NOT NULL,
  `teacher_id` int(10) NOT NULL,
  `student_id` int(20) NOT NULL,
  `subject_id` int(10) NOT NULL,
  `diary_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`class_id`, `className`, `classStrength`, `teacher_id`, `student_id`, `subject_id`, `diary_id`) VALUES
(5, 'Class 1', 20, 2, 3, 4, 5),
(6, 'Class 2', 20, 2, 3, 4, 5),
(7, 'Class 3', 20, 2, 3, 4, 5),
(8, 'Class 4', 20, 2, 3, 4, 5),
(10, 'Class 5', 20, 2, 3, 4, 5);

-- --------------------------------------------------------

--
-- Table structure for table `e_diary`
--

CREATE TABLE `e_diary` (
  `diary_id` int(10) NOT NULL,
  `teacher_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `parent_id` int(10) NOT NULL,
  `subject_id` int(10) NOT NULL,
  `subjectName` varchar(100) NOT NULL,
  `diaryDone` varchar(100) NOT NULL,
  `taskType` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `diaryTopic` varchar(255) NOT NULL,
  `diaryDate` date NOT NULL,
  `diaryDeadline` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `grooming`
--

CREATE TABLE `grooming` (
  `id` int(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `vedio` varchar(255) NOT NULL,
  `uploded_user_id` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `time` varchar(455) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `grooming`
--

INSERT INTO `grooming` (`id`, `description`, `vedio`, `uploded_user_id`, `user_name`, `time`) VALUES
(41, 'etiquettes', 'etiquettes.mp4', '', '', '2021-12-24 21:02:40'),
(42, 'Measure ', 'Measure.mp4', '', '', '2021-12-24 21:13:32'),
(43, 'Eating Related video', 'eating etiquettes.mp4', '', '', '2021-12-25 01:46:14'),
(44, 'this is the video of child grooming', 'eating etiquettes.mp4', '', '', '2021-12-25 02:54:52'),
(45, 'etiquettes', 'video-61c67c22a10718.75550329.mp4', '', '', '2021-12-25 03:04:18');

-- --------------------------------------------------------

--
-- Table structure for table `parent`
--

CREATE TABLE `parent` (
  `parent_id` int(10) NOT NULL,
  `teacher_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `notif_id` int(10) NOT NULL,
  `diary_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `query_forum`
--

CREATE TABLE `query_forum` (
  `forum_id` int(10) NOT NULL,
  `ID` int(10) NOT NULL,
  `forumTitle` varchar(100) NOT NULL,
  `forumDescription` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `report_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `parent_id` int(10) NOT NULL,
  `teacher_id` int(10) NOT NULL,
  `reportTitle` varchar(100) NOT NULL,
  `reportTime` time(6) NOT NULL,
  `reportDescription` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(10) NOT NULL,
  `subjectName` varchar(100) NOT NULL,
  `class_id` int(10) NOT NULL,
  `student_id` int(10) NOT NULL,
  `teacher_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subjectName`, `class_id`, `student_id`, `teacher_id`) VALUES
(1, 'English', 5, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `taskportal_student`
--

CREATE TABLE `taskportal_student` (
  `task_s_id` int(10) NOT NULL,
  `task_t_id` int(10) NOT NULL,
  `uploadedBy` varchar(100) NOT NULL,
  `rollNum` varchar(20) NOT NULL,
  `uploadTime` datetime(6) NOT NULL,
  `saveAs` varchar(100) NOT NULL,
  `files` varchar(100) NOT NULL,
  `student_id` int(10) NOT NULL,
  `subject_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `taskportal_teacher`
--

CREATE TABLE `taskportal_teacher` (
  `task_t_id` int(10) NOT NULL,
  `topic` varchar(100) NOT NULL,
  `deadline` datetime(6) NOT NULL,
  `type` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `files` varchar(100) NOT NULL,
  `class_id` int(10) NOT NULL,
  `subject_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `teacher_id` int(10) NOT NULL,
  `class_id` int(10) NOT NULL,
  `subject_id` int(10) NOT NULL,
  `notif_id` int(10) NOT NULL,
  `ID` int(10) NOT NULL,
  `about` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`teacher_id`, `class_id`, `subject_id`, `notif_id`, `ID`, `about`) VALUES
(1, 1, 1, 0, 0, ''),
(2, 6, 1, 0, 0, ''),
(3, 8, 3, 0, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `useraccounts`
--

CREATE TABLE `useraccounts` (
  `ID` int(100) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Usertype` varchar(100) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Number` int(100) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `useraccounts`
--

INSERT INTO `useraccounts` (`ID`, `Name`, `Usertype`, `Username`, `Email`, `Number`, `Password`) VALUES
(1, 'Salma Khalid', 'Teacher', 't100', 'salma123@gmail.com', 2147483647, 'salma1234'),
(2, 'Nimra Naveed ', 'Teacher', 't101', 'Nimra123@gmail.com', 2147483647, 'nimra1234'),
(3, 'Ayesha Zaka', 'Teacher', 't102', 'Ayesha123@gmail.com', 2147483647, 'ayesha1234'),
(4, 'Farwa Batool', 'Student', 's100', 'farwa1234@gmail.com', 2147483647, 'farwa1234'),
(14, 'tasleem', 'Parent', 'p1001', 'nimramirza414@gmail.com', 2147483647, 'nimra');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `e_diary`
--
ALTER TABLE `e_diary`
  ADD PRIMARY KEY (`diary_id`);

--
-- Indexes for table `grooming`
--
ALTER TABLE `grooming`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent`
--
ALTER TABLE `parent`
  ADD PRIMARY KEY (`parent_id`);

--
-- Indexes for table `query_forum`
--
ALTER TABLE `query_forum`
  ADD PRIMARY KEY (`forum_id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `taskportal_student`
--
ALTER TABLE `taskportal_student`
  ADD PRIMARY KEY (`task_s_id`);

--
-- Indexes for table `taskportal_teacher`
--
ALTER TABLE `taskportal_teacher`
  ADD PRIMARY KEY (`task_t_id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`teacher_id`);

--
-- Indexes for table `useraccounts`
--
ALTER TABLE `useraccounts`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `class_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `e_diary`
--
ALTER TABLE `e_diary`
  MODIFY `diary_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grooming`
--
ALTER TABLE `grooming`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `parent`
--
ALTER TABLE `parent`
  MODIFY `parent_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `query_forum`
--
ALTER TABLE `query_forum`
  MODIFY `forum_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `report_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `taskportal_student`
--
ALTER TABLE `taskportal_student`
  MODIFY `task_s_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `taskportal_teacher`
--
ALTER TABLE `taskportal_teacher`
  MODIFY `task_t_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `teacher_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `useraccounts`
--
ALTER TABLE `useraccounts`
  MODIFY `ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subject`
--
ALTER TABLE `subject`
  ADD CONSTRAINT `subject_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class` (`class_id`),
  ADD CONSTRAINT `subject_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teacher` (`teacher_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
