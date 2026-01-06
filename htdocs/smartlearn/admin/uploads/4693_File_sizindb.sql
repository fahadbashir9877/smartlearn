-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2022 at 05:09 AM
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
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `activity_log_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `date` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`activity_log_id`, `username`, `date`, `action`) VALUES
(14, 'a1001', '2022-01-07 16:56:18', 'Add User a100'),
(15, 'a1001', '2022-01-07 16:56:29', 'Edit User a102'),
(16, 'a100', '2022-01-09 05:36:01', 'Edit User a101');

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `answer_id` int(11) NOT NULL,
  `quiz_question_id` int(11) NOT NULL,
  `answer_text` varchar(100) NOT NULL,
  `choices` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`answer_id`, `quiz_question_id`, `answer_text`, `choices`) VALUES
(93, 40, 'One', 'A'),
(94, 40, 'Two', 'B'),
(95, 40, 'Three', 'C'),
(96, 40, 'Four', 'D'),
(97, 42, '', 'A'),
(98, 42, '', 'B'),
(99, 42, '', 'C'),
(100, 42, '', 'D'),
(101, 43, '', 'A'),
(102, 43, '', 'B'),
(103, 43, '', 'C'),
(104, 43, '', 'D'),
(105, 44, 'u', 'A'),
(106, 44, 'n', 'B'),
(107, 44, 'p', 'C'),
(108, 44, '8', 'D'),
(109, 46, '', 'A'),
(110, 46, '', 'B'),
(111, 46, '', 'C'),
(112, 46, '', 'D'),
(113, 47, '', 'A'),
(114, 47, '', 'B'),
(115, 47, '', 'C'),
(116, 47, '', 'D'),
(117, 49, 'A', 'A'),
(118, 49, 'B', 'B'),
(119, 49, 'C', 'C'),
(120, 49, 'D', 'D'),
(121, 50, '', 'A'),
(122, 50, '', 'B'),
(123, 50, '', 'C'),
(124, 50, '', 'D'),
(125, 52, 'u', 'A'),
(126, 52, 'B', 'B'),
(127, 52, 'C', 'C'),
(128, 52, 'D', 'D'),
(129, 53, '', 'A'),
(130, 53, '', 'B'),
(131, 53, '', 'C'),
(132, 53, '', 'D');

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `assignment_id` int(11) NOT NULL,
  `floc` varchar(300) NOT NULL,
  `fdatein` varchar(100) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`assignment_id`, `floc`, `fdatein`, `fdesc`, `teacher_id`, `class_id`, `fname`) VALUES
(1, 'admin/uploads/1788_File_capstone (1).sql', '2022-01-15 09:44:15', 'hhh', 1, 1, 'Java');

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `class_id` int(11) NOT NULL,
  `class_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`class_id`, `class_name`) VALUES
(1, 'Play_Group'),
(2, 'KG'),
(3, 'One'),
(4, 'Two'),
(5, 'Three'),
(6, 'Four'),
(7, 'Five');

-- --------------------------------------------------------

--
-- Table structure for table `class_quiz`
--

CREATE TABLE `class_quiz` (
  `class_quiz_id` int(11) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `quiz_time` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `class_quiz`
--

INSERT INTO `class_quiz` (`class_quiz_id`, `teacher_class_id`, `quiz_time`, `quiz_id`) VALUES
(31, 1, 300, 16);

-- --------------------------------------------------------

--
-- Table structure for table `class_subject_overview`
--

CREATE TABLE `class_subject_overview` (
  `class_subject_overview_id` int(11) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `content` varchar(10000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `class_subject_overview`
--

INSERT INTO `class_subject_overview` (`class_subject_overview_id`, `teacher_class_id`, `content`) VALUES
(1, 1, '<p>Chapter&nbsp; 1</p>\r\n\r\n<p>Cha</p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `complaint_id` int(10) NOT NULL,
  `receiver_id` int(10) NOT NULL,
  `content` varchar(255) NOT NULL,
  `date` varchar(100) NOT NULL,
  `sender_id` int(10) NOT NULL,
  `receiver_name` varchar(100) NOT NULL,
  `sender_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`complaint_id`, `receiver_id`, `content`, `date`, `sender_id`, `receiver_name`, `sender_name`) VALUES
(1, 4, 'Hi', '2022-01-10 19:22:27', 1, 'Farwa Khalil', 'Nimra Naveed'),
(2, 4, 'Hello Farwa', '2022-01-10 19:23:01', 1, 'Farwa Khalil', 'Nimra Naveed'),
(3, 5, 'No time', '2022-01-10 19:32:26', 1, 'Ayesha Ahmad', 'Nimra Naveed'),
(5, 3, 'NO WAY', '2022-01-10 19:43:21', 1, 'Ayesha Zaka', 'Nimra Naveed'),
(6, 4, 'no', '2022-01-10 20:56:27', 2, 'Farwa Khalil', 'Salma Khalid'),
(7, 1, 'Numara ', '2022-01-10 21:07:14', 2, 'Nimra Naveed', 'Salma Khalid'),
(8, 5, 'Last complaint', '2022-01-10 23:27:06', 2, 'Ayesha Ahmad', 'Salma Khalid');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_sent`
--

CREATE TABLE `complaint_sent` (
  `complaint_sent_id` int(10) NOT NULL,
  `receiver_id` int(10) NOT NULL,
  `content` varchar(255) NOT NULL,
  `date` varchar(100) NOT NULL,
  `sender_id` int(10) NOT NULL,
  `receiver_name` varchar(100) NOT NULL,
  `sender_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint_sent`
--

INSERT INTO `complaint_sent` (`complaint_sent_id`, `receiver_id`, `content`, `date`, `sender_id`, `receiver_name`, `sender_name`) VALUES
(1, 4, 'Hi', '2022-01-10 19:22:27', 1, 'Farwa Khalil', 'Nimra Naveed'),
(2, 4, 'Hello Farwa', '2022-01-10 19:23:01', 1, 'Farwa Khalil', 'Nimra Naveed'),
(3, 5, 'No time', '2022-01-10 19:32:26', 1, 'Ayesha Ahmad', 'Nimra Naveed'),
(4, 5, 'No time', '2022-01-10 19:32:27', 1, 'Ayesha Ahmad', 'Nimra Naveed'),
(5, 3, 'NO WAY', '2022-01-10 19:43:21', 1, 'Ayesha Zaka', 'Nimra Naveed'),
(6, 4, 'no', '2022-01-10 20:56:27', 2, 'Farwa Khalil', 'Salma Khalid'),
(7, 1, 'Numara ', '2022-01-10 21:07:14', 2, 'Nimra Naveed', 'Salma Khalid'),
(8, 5, 'Last complaint', '2022-01-10 23:27:06', 2, 'Ayesha Ahmad', 'Salma Khalid');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `content_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `dean` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`department_id`, `department_name`, `dean`) VALUES
(1, 'Science ', 'Dr. Ayesha Ahmad'),
(2, 'Arts ', 'DR. Salma Khalid'),
(3, 'Computing', 'null'),
(4, 'Gaming', 'null');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `event_id` int(11) NOT NULL,
  `event_title` varchar(100) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `date_start` varchar(100) NOT NULL,
  `date_end` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`event_id`, `event_title`, `teacher_class_id`, `date_start`, `date_end`) VALUES
(1, ' 	  Parent Teacher Meeting', 1, '08/01/2022', '08/01/2022'),
(19, 'kk', 0, '01/03/2022', '01/06/2022');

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
  `teacher_class_id` int(10) NOT NULL,
  `parent_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `e_diary`
--

INSERT INTO `e_diary` (`diary_id`, `subjectName`, `topic`, `description`, `taskType`, `startPage`, `endPage`, `uploaded_file`, `content`, `deadline`, `teacher_id`, `teacher_class_id`, `parent_id`) VALUES
(110, 'BIO-1001', 'Science', 'Si', 'Announceme', 0, 0, '0', '0', '2022-01-05 01:51:00.000000', 3, 2, 1),
(111, 'HIS-1001', 'Numerics', 'cvcvc', 'Writing', 0, 0, '0', '0', '2022-01-13 02:25:00.000000', 2, 1, 1),
(117, '', '', '', '', 0, 0, '0', '0', '0000-00-00 00:00:00.000000', 1, 0, 1),
(118, 'ISL-1001', 'JavaScript', 'Math ', 'Announceme', 0, 0, '0', '0', '2022-01-29 04:14:00.000000', 2, 4, 1),
(119, 'ISL-1001', 'JavaScript', 'Math ', 'Announceme', 0, 0, '0', '0', '2022-01-29 04:14:00.000000', 4, 5, 1),
(121, 'HIS-1001', 'JavaScript', 'Auto Check!', 'Writing', 0, 0, '0', '0', '2022-01-06 04:24:00.000000', 4, 1, 1),
(122, 'ISL-1001', 'JavaScript', 'Math ', 'Announceme', 0, 0, '0', '0', '2022-01-29 04:14:00.000000', 4, 6, 1),
(123, 'HIS-1001', 'JavaScript', 'Auto Check!', 'Writing', 0, 0, '0', '0', '2022-01-06 04:24:00.000000', 4, 1, 1),
(124, 'ISL-1001', 'JavaScript', 'Math ', 'Announceme', 0, 0, '0', '0', '2022-01-29 04:14:00.000000', 4, 5, 1),
(125, 'ISL-1001', 'JavaScript', 'Math ', 'Announceme', 0, 0, '0', '0', '2022-01-29 04:14:00.000000', 4, 6, 1),
(126, 'MAT-1001', 'TBW', 'Auto Check!', 'Writing', 0, 0, '0', '0', '2022-01-25 09:52:00.000000', 1, 0, 1),
(127, 'HIS-1001', 'JavaScript', 'hgg', 'Writing', 0, 0, '0', '0', '2022-01-15 09:53:00.000000', 1, 0, 1),
(128, 'ISL-1001', 'Java', 'Auto Check!', 'Announceme', 0, 0, '0', '0', '2022-01-28 09:55:00.000000', 1, 0, 1),
(129, 'ENG-1001', 'Numerics', 'testing', 'Reading', 1, 3, '0', '0', '2022-01-28 21:24:00.000000', 1, 1, 1),
(130, 'BIO-1001', 'TBW', 'Salma', 'Writing', 0, 0, '0', '0', '2022-01-14 22:13:00.000000', 1, 0, 1),
(131, 'BIO-1001', 'Science', 'Salma', 'Writing', 0, 0, '0', '0', '2022-01-09 22:14:00.000000', 1, 0, 1),
(132, 'HIS-1001', 'TBW', 'hi', 'Reading', 2, 3, '0', '0', '2022-01-13 08:35:00.000000', 2, 7, 1),
(133, 'BIO-1001', 'JavaScript', 'testing', 'Announceme', 0, 0, '0', '0', '2022-01-13 08:36:00.000000', 2, 1, 1),
(135, 'HIS-1001', 'Numerics', 'Auto Check!', 'Reading', 2, 4, '0', '0', '2022-01-27 21:06:00.000000', 1, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `file_id` int(11) NOT NULL,
  `floc` varchar(500) NOT NULL,
  `fdatein` varchar(200) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `uploaded_by` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`file_id`, `floc`, `fdatein`, `fdesc`, `teacher_id`, `class_id`, `fname`, `uploaded_by`) VALUES
(1, 'admin/uploads/9773_File_assessmentReport.php', '2022-01-03 03:16:27', 'salma', 1, 1, 'nimra naveed', ''),
(148, 'admin/uploads/4868_File_2543_File_Fonts.txt', '2022-01-07 03:55:56', 'Fileeee 33', 1, 226, 'nimra naveed', 'NimraNaveed'),
(149, 'admin/uploads/9839_File_Assignment 2.docx', '2022-01-07 17:05:29', 'Capstone', 1, 226, 'Assignment English', 'NimraNaveed'),
(150, 'admin/uploads/3275_File_sizindb.sql', '2022-01-08 18:35:30', 'get it done', 1, 228, 'Sizin Learning', 'NimraNaveed'),
(151, 'admin/uploads/8893_File_Assignment 2.docx', '2022-01-08 18:39:29', 'ho', 0, 228, 'Java', 'AyeshaZaka'),
(152, 'admin/uploads/7602_File_e_diary.sql', '2022-01-10 12:27:55', 'for class 1', 1, 228, 'Class 1', 'NimraNaveed');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `message_id` int(11) NOT NULL,
  `reciever_id` int(11) NOT NULL,
  `content` varchar(200) NOT NULL,
  `date_sended` varchar(100) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `reciever_name` varchar(50) NOT NULL,
  `sender_name` varchar(200) NOT NULL,
  `message_status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`message_id`, `reciever_id`, `content`, `date_sended`, `sender_id`, `reciever_name`, `sender_name`, `message_status`) VALUES
(38, 2, 'HI', '2022-01-08 18:24:16', 1, 'Salma Khalid', 'Nimra Naveed', ''),
(43, 2, 'Yes I can', '2022-01-14 14:39:48', 1, 'Salma Khalid', 'Nimra Naveed', ''),
(44, 1, 'HUUIIII', '2022-01-14 15:15:15', 1, 'Nimra Naveed', 'Mahrukh Jillani', 'read'),
(47, 1, 'this is me', '2022-01-14 20:34:32', 1, 'Nimra Naveed', 'Mahrukh Jillani', ''),
(48, 1, 'hhhhhh', '2022-01-14 21:18:24', 1, 'Nimra Naveed', 'Mahrukh Jillani', ''),
(49, 1, 'koko', '2022-01-15 09:58:08', 1, 'Nimra Naveed', 'Mahrukh Jillani', ''),
(50, 1, '', '2022-01-16 20:41:40', 1, 'Mahrukh Jillani', 'Nimra Naveed', '');

-- --------------------------------------------------------

--
-- Table structure for table `message_sent`
--

CREATE TABLE `message_sent` (
  `message_sent_id` int(11) NOT NULL,
  `reciever_id` int(11) NOT NULL,
  `content` varchar(200) NOT NULL,
  `date_sended` varchar(100) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `reciever_name` varchar(100) NOT NULL,
  `sender_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message_sent`
--

INSERT INTO `message_sent` (`message_sent_id`, `reciever_id`, `content`, `date_sended`, `sender_id`, `reciever_name`, `sender_name`) VALUES
(24, 3, 'Hello', '2022-01-08 18:26:14', 2, 'Ayesha Zaka', 'Salma Khalid'),
(28, 2, 'Yes I can', '2022-01-14 14:39:48', 1, 'Salma Khalid', 'Nimra Naveed'),
(29, 1, 'HUUIIII', '2022-01-14 15:15:15', 1, 'Nimra Naveed', 'Mahrukh Jillani'),
(30, 1, 'BYE', '2022-01-14 15:15:32', 1, 'Mahrukh Jillani', 'Nimra Naveed'),
(31, 1, 'no', '2022-01-14 15:52:48', 1, 'Mahrukh Jillani', 'Nimra Naveed'),
(32, 1, 'this is me', '2022-01-14 20:34:32', 1, 'Nimra Naveed', 'Mahrukh Jillani'),
(33, 1, 'hhhhhh', '2022-01-14 21:18:25', 1, 'Nimra Naveed', 'Mahrukh Jillani'),
(34, 1, 'koko', '2022-01-15 09:58:08', 1, 'Nimra Naveed', 'Mahrukh Jillani'),
(35, 1, '', '2022-01-16 20:41:40', 1, 'Mahrukh Jillani', 'Nimra Naveed');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `notification_id` int(11) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `notification` varchar(100) NOT NULL,
  `date_of_notification` varchar(50) NOT NULL,
  `link` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`notification_id`, `teacher_class_id`, `notification`, `date_of_notification`, `link`) VALUES
(1, 2, 'Add Practice Quiz file', '2022-01-10 14:02:01', 'student_quiz_list.php'),
(2, 1, 'Add Assignment file name <b>mahrukh</b>', '2022-01-13 08:33:34', 'assignment_student.php'),
(47, 1, 'Add Assignment file name <b>Java</b>', '2022-01-15 09:44:15', 'assignment_student.php'),
(48, 1, 'Add Practice Quiz file', '2022-01-15 10:11:08', 'student_quiz_list.php'),
(49, 1, 'Add Practice Quiz file', '2022-01-15 10:48:14', 'student_quiz_list.php'),
(50, 1, 'Add Practice Quiz file', '2022-01-15 10:51:40', 'student_quiz_list.php'),
(51, 1, 'Add Practice Quiz file', '2022-01-15 10:58:14', 'student_quiz_list.php'),
(52, 1, 'Add Practice Quiz file', '2022-01-15 10:59:42', 'student_quiz_list.php'),
(53, 1, 'Add Practice Quiz file', '2022-01-15 11:02:51', 'student_quiz_list.php'),
(54, 1, 'Add Practice Quiz file', '2022-01-15 12:22:23', 'student_quiz_list.php'),
(55, 1, 'Add Practice Quiz file', '2022-01-16 19:47:54', 'student_quiz_list.php'),
(56, 1, 'Add Practice Quiz file', '2022-01-16 20:23:52', 'student_quiz_list.php'),
(57, 1, 'Add Practice Quiz file', '2022-01-16 20:32:17', 'student_quiz_list.php');

-- --------------------------------------------------------

--
-- Table structure for table `notification_read`
--

CREATE TABLE `notification_read` (
  `notification_read_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_read` varchar(50) NOT NULL,
  `notification_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notification_read`
--

INSERT INTO `notification_read` (`notification_read_id`, `student_id`, `student_read`, `notification_id`) VALUES
(1, 1, 'yes', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notification_read_teacher`
--

CREATE TABLE `notification_read_teacher` (
  `notification_read_teacher_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `student_read` varchar(100) NOT NULL,
  `notification_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notification_read_teacher`
--

INSERT INTO `notification_read_teacher` (`notification_read_teacher_id`, `teacher_id`, `student_read`, `notification_id`) VALUES
(1, 1, 'yes', 1),
(2, 1, 'yes', 2),
(11, 1, 'yes', 45),
(12, 1, 'yes', 44),
(13, 1, 'yes', 43),
(14, 1, 'yes', 42),
(15, 1, 'yes', 41);

-- --------------------------------------------------------

--
-- Table structure for table `parent`
--

CREATE TABLE `parent` (
  `parent_id` int(10) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `attendance_id` int(10) NOT NULL,
  `diary_id` int(10) NOT NULL,
  `teacher_class_student_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parent`
--

INSERT INTO `parent` (`parent_id`, `firstname`, `lastname`, `username`, `password`, `attendance_id`, `diary_id`, `teacher_class_student_id`) VALUES
(1, 'Khalid', 'Hussain Abbasi', 'p1001', '1001', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `question_type`
--

CREATE TABLE `question_type` (
  `question_type_id` int(11) NOT NULL,
  `question_type` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question_type`
--

INSERT INTO `question_type` (`question_type_id`, `question_type`) VALUES
(1, 'Multiple Choice'),
(2, 'True or False'),
(3, 'Descriptive');

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE `quiz` (
  `quiz_id` int(11) NOT NULL,
  `quiz_title` varchar(50) NOT NULL,
  `quiz_description` varchar(100) NOT NULL,
  `date_added` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`quiz_id`, `quiz_title`, `quiz_description`, `date_added`, `teacher_id`) VALUES
(16, 'Quiz 1', 'Quiz for playgroup', '2022-01-16 20:31:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_question`
--

CREATE TABLE `quiz_question` (
  `quiz_question_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` varchar(100) NOT NULL,
  `question_type_id` int(11) NOT NULL,
  `points` int(11) NOT NULL,
  `date_added` varchar(100) NOT NULL,
  `answer` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `quiz_question`
--

INSERT INTO `quiz_question` (`quiz_question_id`, `quiz_id`, `question_text`, `question_type_id`, `points`, `date_added`, `answer`) VALUES
(53, 16, '<p>Descriptive</p>\r\n', 3, 0, '2022-01-16 20:31:59', '');

-- --------------------------------------------------------

--
-- Table structure for table `school_year`
--

CREATE TABLE `school_year` (
  `school_year_id` int(11) NOT NULL,
  `school_year` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `school_year`
--

INSERT INTO `school_year` (`school_year_id`, `school_year`) VALUES
(2, '2012-2013'),
(3, '2013-2014');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `class_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `firstname`, `lastname`, `class_id`, `username`, `password`, `location`, `status`) VALUES
(1, 'Mahrukh', 'Jillani', 1, 's1001', '1001', '', 'Register'),
(2, 'Hazeefa ', 'Shaheen', 2, 's1002', '1002', '', 'Register'),
(3, 'Areeba', 'Nadeem', 3, 's1003', '1003', '', 'Register'),
(4, 'Farwa', 'Khalil', 4, 's1004', 'farwa', '', 'Register'),
(5, 'Maria ', 'Manzoor', 5, 's1005', 'maria', '', 'Register');

-- --------------------------------------------------------

--
-- Table structure for table `student_assignment`
--

CREATE TABLE `student_assignment` (
  `student_assignment_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `floc` varchar(100) NOT NULL,
  `assignment_fdatein` varchar(50) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `student_id` int(11) NOT NULL,
  `grade` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_assignment`
--

INSERT INTO `student_assignment` (`student_assignment_id`, `assignment_id`, `floc`, `assignment_fdatein`, `fdesc`, `fname`, `student_id`, `grade`) VALUES
(1, 1, 'admin/uploads/7432_File_PEC_ ASSIGNMENT 2 _ 2497.docx', '2022-01-13 10:17:13', 'kllkkl', 'PRXjkjk', 1, ''),
(2, 2, 'admin/uploads/1257_File_2429.pdf', '2022-01-13 10:18:19', 'get it done', 'Salma Khalid', 1, ''),
(24, 1, 'admin/uploads/3953_File_add_class.php', '2022-01-16 19:20:58', 'done', 'Java', 1, ''),
(25, 1, 'admin/uploads/7326_File_add_assignment.php', '2022-01-16 19:21:32', 'midddd', 'Salma Khalid', 1, ''),
(26, 1, 'admin/uploads/3909_File_add_assignment.php', '2022-01-16 19:27:23', 'done', 'Java', 1, ''),
(27, 1, 'admin/uploads/9549_File_add_announcement.php', '2022-01-16 19:27:43', 'midddd', 'My file', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `student_backpack`
--

CREATE TABLE `student_backpack` (
  `file_id` int(11) NOT NULL,
  `floc` varchar(100) NOT NULL,
  `fdatein` varchar(100) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_backpack`
--

INSERT INTO `student_backpack` (`file_id`, `floc`, `fdatein`, `fdesc`, `student_id`, `fname`) VALUES
(1, 'admin/uploads/2658_File_kevin.docx', '2014-02-13 11:11:50', 'test', 1, 'test'),
(2, 'admin/uploads/9782_File_sample.pdf', '2020-12-21 10:12:54', 'adasd', 2, '234234'),
(3, 'admin/uploads/6898_File_sample.pdf', '2020-12-21 10:12:54', 'adasd', 3, '234234'),
(4, 'admin/uploads/3579_File_sample.pdf', '2020-12-21 10:12:54', 'adasd', 4, '234234');

-- --------------------------------------------------------

--
-- Table structure for table `student_class_quiz`
--

CREATE TABLE `student_class_quiz` (
  `student_class_quiz_id` int(11) NOT NULL,
  `class_quiz_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_quiz_time` varchar(100) NOT NULL,
  `grade` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_class_quiz`
--

INSERT INTO `student_class_quiz` (`student_class_quiz_id`, `class_quiz_id`, `student_id`, `student_quiz_time`, `grade`) VALUES
(12, 30, 1, '600', '');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `subject_code` varchar(100) NOT NULL,
  `subject_title` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` longtext NOT NULL,
  `unit` int(11) NOT NULL,
  `Pre_req` varchar(100) NOT NULL,
  `semester` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_code`, `subject_title`, `category`, `description`, `unit`, `Pre_req`, `semester`) VALUES
(1, 'ENG-1001', 'English', '', '', 3, '', ''),
(2, 'MAT-1001', 'Mathematics', '', '', 3, '', ''),
(3, 'SCI-1001', 'Science', '', '', 3, '', ''),
(4, 'SOC-1001', 'Social Study', '', '', 3, '', ''),
(5, 'DRW-1001', 'Drawing', '', '', 3, '', ''),
(6, 'URD-1001', 'Urdu', '', '', 0, '', ''),
(7, 'ISL-1001', 'Islamic Study', '', '', 3, '', ''),
(8, 'BIO-1001', 'Biology', '', '', 3, '', ''),
(9, 'PHY-1001', 'Physics', '', '', 3, '', ''),
(10, 'CHE-1001', 'Chemistry', '', '', 3, '', ''),
(11, 'HIS-1001', 'History', '', '', 3, '', ''),
(12, 'COM-1001', 'Computer', '', '', 3, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance_status` enum('Present','Absent') NOT NULL,
  `attendance_date` date NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_attendance`
--

INSERT INTO `tbl_attendance` (`attendance_id`, `student_id`, `attendance_status`, `attendance_date`, `teacher_id`) VALUES
(2404, 1, 'Absent', '2022-01-21', 1),
(2405, 2, 'Present', '2022-01-21', 1),
(2406, 3, 'Present', '2022-01-21', 1),
(2407, 4, 'Present', '2022-01-21', 1),
(2408, 5, 'Present', '2022-01-21', 1);

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `teacher_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `department_id` int(11) NOT NULL,
  `location` varchar(200) NOT NULL,
  `about` varchar(500) NOT NULL,
  `teacher_status` varchar(20) NOT NULL,
  `teacher_stat` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`teacher_id`, `username`, `password`, `firstname`, `lastname`, `department_id`, `location`, `about`, `teacher_status`, `teacher_stat`) VALUES
(1, 't1001', 'nimra', 'Nimra', 'Naveed', 2, 'uploads/NO-IMAGE-AVAILABLE.jpg', 'null', 'Register', 'Activated'),
(2, 't1002', '1002', 'Fatima', 'Khalid', 3, 'uploads/NO-IMAGE-AVAILABLE.jpg', 'null', 'Register', 'Activated'),
(3, 't1003', '1003', 'Faiza', 'Zaka', 3, 'uploads/NO-IMAGE-AVAILABLE.jpg', '', 'Register', 'Activated'),
(4, 't1004', 'farwa', 'Farwa', 'Khalil', 4, 'uploads/NO-IMAGE-AVAILABLE.jpg', '', 'Register', 'Activated'),
(5, 't1005', 'ahmad', 'Ayesha', 'Ahmad', 5, 'uploads/NO-IMAGE-AVAILABLE.jpg', '', 'Register', 'Deactivated\r\n'),
(23, 't1009', 't1009', 'Filza', 'Raza', 0, 'uploads/NO-IMAGE-AVAILABLE.jpg', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_backpack`
--

CREATE TABLE `teacher_backpack` (
  `file_id` int(11) NOT NULL,
  `floc` varchar(100) NOT NULL,
  `fdatein` varchar(100) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_class`
--

CREATE TABLE `teacher_class` (
  `teacher_class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `thumbnails` varchar(100) NOT NULL,
  `school_year` varchar(100) NOT NULL,
  `diary_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher_class`
--

INSERT INTO `teacher_class` (`teacher_class_id`, `teacher_id`, `class_id`, `subject_id`, `thumbnails`, `school_year`, `diary_id`) VALUES
(1, 1, 1, 1, 'admin/uploads/thumbnails.jpg', '2013-2014', 0),
(2, 2, 2, 2, 'null', '2013-2014', 0),
(3, 3, 3, 3, 'null', '2013-2014', 0),
(4, 4, 4, 4, 'null', '2013-2014', 0),
(5, 5, 5, 5, '', '2013-2014', 0),
(6, 1, 6, 6, 'admin/uploads/thumbnails.jpg', '2013-2014', 0),
(229, 1, 1, 6, 'admin/uploads/thumbnails.jpg', '2013-2014', 0);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_class_announcements`
--

CREATE TABLE `teacher_class_announcements` (
  `teacher_class_announcements_id` int(11) NOT NULL,
  `content` varchar(500) NOT NULL,
  `teacher_id` varchar(100) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher_class_announcements`
--

INSERT INTO `teacher_class_announcements` (`teacher_class_announcements_id`, `content`, `teacher_id`, `teacher_class_id`, `date`) VALUES
(1, '<p><strong>Be ready for your New Assigment</strong></p>\r\n', '1', 3, '2022-01-07 03:28:28'),
(2, '', '3', 3, '2022-01-08 18:40:20');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_class_student`
--

CREATE TABLE `teacher_class_student` (
  `teacher_class_student_id` int(11) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher_class_student`
--

INSERT INTO `teacher_class_student` (`teacher_class_student_id`, `teacher_class_id`, `student_id`, `teacher_id`) VALUES
(1, 1, 1, 1),
(2, 2, 2, 2),
(3, 3, 3, 3),
(480, 228, 3, 1),
(481, 229, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_notification`
--

CREATE TABLE `teacher_notification` (
  `teacher_notification_id` int(11) NOT NULL,
  `teacher_class_id` int(11) NOT NULL,
  `notification` varchar(100) NOT NULL,
  `date_of_notification` varchar(100) NOT NULL,
  `link` varchar(100) NOT NULL,
  `student_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher_notification`
--

INSERT INTO `teacher_notification` (`teacher_notification_id`, `teacher_class_id`, `notification`, `date_of_notification`, `link`, `student_id`, `assignment_id`) VALUES
(23, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:45:57', 'view_submit_assignment.php', 1, 1),
(24, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:50:39', 'view_submit_assignment.php', 1, 1),
(25, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:52:10', 'view_submit_assignment.php', 1, 1),
(26, 1, 'Submit Assignment file name <b>Salma Khalid</b>', '2022-01-16 18:53:15', 'view_submit_assignment.php', 1, 1),
(27, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:54:32', 'view_submit_assignment.php', 1, 1),
(28, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:56:46', 'view_submit_assignment.php', 1, 1),
(29, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 18:58:03', 'view_submit_assignment.php', 1, 1),
(30, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:00:52', 'view_submit_assignment.php', 1, 1),
(31, 1, 'Submit Assignment file name <b>Salma Khalid</b>', '2022-01-16 19:03:29', 'view_submit_assignment.php', 1, 1),
(32, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:05:20', 'view_submit_assignment.php', 1, 1),
(33, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:06:04', 'view_submit_assignment.php', 1, 1),
(34, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:06:07', 'view_submit_assignment.php', 1, 1),
(35, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:06:33', 'view_submit_assignment.php', 1, 1),
(36, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:06:44', 'view_submit_assignment.php', 1, 1),
(37, 1, 'Submit Assignment file name <b>Sizin Learning</b>', '2022-01-16 19:07:56', 'view_submit_assignment.php', 1, 1),
(38, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:09:14', 'view_submit_assignment.php', 1, 1),
(39, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:12:16', 'view_submit_assignment.php', 1, 1),
(40, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:12:37', 'view_submit_assignment.php', 1, 1),
(41, 1, 'Submit Assignment file name <b>Salma Khalid</b>', '2022-01-16 19:12:59', 'view_submit_assignment.php', 1, 1),
(42, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:20:58', 'view_submit_assignment.php', 1, 1),
(43, 1, 'Submit Assignment file name <b>Salma Khalid</b>', '2022-01-16 19:21:32', 'view_submit_assignment.php', 1, 1),
(44, 1, 'Submit Assignment file name <b>Java</b>', '2022-01-16 19:27:23', 'view_submit_assignment.php', 1, 1),
(45, 1, 'Submit Assignment file name <b>My file</b>', '2022-01-16 19:27:43', 'view_submit_assignment.php', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_shared`
--

CREATE TABLE `teacher_shared` (
  `teacher_shared_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `shared_teacher_id` int(11) NOT NULL,
  `floc` varchar(100) NOT NULL,
  `fdatein` varchar(100) NOT NULL,
  `fdesc` varchar(100) NOT NULL,
  `fname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `firstname`, `lastname`) VALUES
(1, 'a101', '1234', 'Nimra', 'Naveed'),
(2, 'a100', '1234', 'Salma', 'Khalid');

-- --------------------------------------------------------

--
-- Table structure for table `user_log`
--

CREATE TABLE `user_log` (
  `user_log_id` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `login_date` varchar(30) NOT NULL,
  `logout_date` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_log`
--

INSERT INTO `user_log` (`user_log_id`, `username`, `login_date`, `logout_date`, `user_id`) VALUES
(86, 't1001', '2022-01-07 16:54:58', '2022-01-17 03:44:11', 1),
(87, 'a1001', '2022-01-07 16:55:44', '2022-01-17 03:44:11', 1),
(88, 't1001', '2022-01-07 16:56:44', '2022-01-17 03:44:11', 1),
(89, 't1001', '2022-01-07 17:03:23', '2022-01-17 03:44:11', 1),
(90, 't1001', '2022-01-07 17:03:57', '2022-01-17 03:44:11', 1),
(91, 's1001', '2022-01-07 17:06:09', '2022-01-17 03:44:11', 1),
(92, 's1001', '2022-01-07 17:13:03', '2022-01-17 03:44:11', 1),
(93, 's1001', '2022-01-07 17:13:52', '2022-01-17 03:44:11', 1),
(94, 't1001', '2022-01-07 22:39:29', '2022-01-17 03:44:11', 1),
(95, 'a100', '2022-01-08 10:15:39', '', 17),
(96, 'a100', '2022-01-08 10:16:56', '', 17),
(97, 't1001', '2022-01-08 10:30:39', '2022-01-17 03:44:11', 1),
(98, 't1001', '2022-01-08 10:31:42', '2022-01-17 03:44:11', 1),
(99, 't1001', '2022-01-08 10:32:33', '2022-01-17 03:44:11', 1),
(100, 't1001', '2022-01-08 10:36:35', '2022-01-17 03:44:11', 1),
(101, 't1001', '2022-01-08 18:23:39', '2022-01-17 03:44:11', 1),
(102, 's1002', '2022-01-08 18:25:05', '2022-01-12 09:00:11', 2),
(103, 't1001', '2022-01-08 18:27:56', '2022-01-17 03:44:11', 1),
(104, 's1003', '2022-01-08 18:30:32', '2022-01-09 01:51:44', 3),
(105, 's1003', '2022-01-08 18:34:28', '2022-01-09 01:51:44', 3),
(106, 't1001', '2022-01-08 18:34:49', '2022-01-17 03:44:11', 1),
(107, 's1003', '2022-01-08 18:35:58', '2022-01-09 01:51:44', 3),
(108, 't1001', '2022-01-08 18:37:23', '2022-01-17 03:44:11', 1),
(109, 's1003', '2022-01-08 18:38:23', '2022-01-09 01:51:44', 3),
(110, 't1001', '2022-01-08 21:20:22', '2022-01-17 03:44:11', 1),
(111, 's1003', '2022-01-08 21:28:41', '2022-01-09 01:51:44', 3),
(112, 't1001', '2022-01-08 21:32:33', '2022-01-17 03:44:11', 1),
(113, 's1003', '2022-01-09 00:30:19', '2022-01-09 01:51:44', 3),
(114, 's1003', '2022-01-09 00:32:59', '2022-01-09 01:51:44', 3),
(115, 't1001', '2022-01-09 00:44:59', '2022-01-17 03:44:11', 1),
(116, 't1002', '2022-01-09 01:05:17', '2022-01-12 09:00:11', 2),
(117, 't1002', '2022-01-09 01:08:56', '2022-01-12 09:00:11', 2),
(118, 's1003', '2022-01-09 01:49:02', '2022-01-09 01:51:44', 3),
(119, 's1002', '2022-01-09 01:51:51', '2022-01-12 09:00:11', 2),
(120, 's1001', '2022-01-09 02:26:04', '2022-01-17 03:44:11', 1),
(121, 't1002', '2022-01-09 04:13:45', '2022-01-12 09:00:11', 2),
(122, 's1004', '2022-01-09 04:15:44', '', 4),
(123, 't1001', '2022-01-09 04:50:37', '2022-01-17 03:44:11', 1),
(124, 'a100', '2022-01-09 05:35:34', '2022-01-12 09:00:11', 2),
(125, 't1001', '2022-01-09 06:14:55', '2022-01-17 03:44:11', 1),
(126, 'a100', '2022-01-10 08:55:08', '2022-01-12 09:00:11', 2),
(127, 't1001', '2022-01-10 08:55:44', '2022-01-17 03:44:11', 1),
(128, 't1001', '2022-01-10 11:11:17', '2022-01-17 03:44:11', 1),
(129, 'a100', '2022-01-10 11:54:19', '2022-01-12 09:00:11', 2),
(130, 't1001', '2022-01-10 11:54:38', '2022-01-17 03:44:11', 1),
(131, 'a100', '2022-01-10 12:06:52', '2022-01-12 09:00:11', 2),
(132, 't1001', '2022-01-10 12:08:47', '2022-01-17 03:44:11', 1),
(133, 't1001', '2022-01-10 13:54:18', '2022-01-17 03:44:11', 1),
(134, 't1001', '2022-01-10 13:56:30', '2022-01-17 03:44:11', 1),
(135, 't1001', '2022-01-10 13:59:17', '2022-01-17 03:44:11', 1),
(136, 's1002', '2022-01-10 14:39:49', '2022-01-12 09:00:11', 2),
(137, 't1001', '2022-01-10 14:41:16', '2022-01-17 03:44:11', 1),
(138, 't1001', '2022-01-10 15:16:35', '2022-01-17 03:44:11', 1),
(139, 's1002', '2022-01-10 15:26:36', '2022-01-12 09:00:11', 2),
(140, 't1001', '2022-01-10 15:42:04', '2022-01-17 03:44:11', 1),
(141, 's1002', '2022-01-10 15:49:51', '2022-01-12 09:00:11', 2),
(142, 's1002', '2022-01-10 15:53:09', '2022-01-12 09:00:11', 2),
(143, 'a100', '2022-01-10 18:48:38', '2022-01-12 09:00:11', 2),
(144, 't1001', '2022-01-10 18:50:01', '2022-01-17 03:44:11', 1),
(145, 's1002', '2022-01-10 20:53:49', '2022-01-12 09:00:11', 2),
(146, 't1001', '2022-01-10 21:05:01', '2022-01-17 03:44:11', 1),
(147, 's1002', '2022-01-10 21:06:28', '2022-01-12 09:00:11', 2),
(148, 't1001', '2022-01-10 21:07:46', '2022-01-17 03:44:11', 1),
(149, 't1001', '2022-01-10 22:55:08', '2022-01-17 03:44:11', 1),
(150, 's1002', '2022-01-10 23:26:37', '2022-01-12 09:00:11', 2),
(151, 'a100', '2022-01-10 23:29:42', '2022-01-12 09:00:11', 2),
(152, 't1001', '2022-01-10 23:35:42', '2022-01-17 03:44:11', 1),
(153, 'a100', '2022-01-10 23:55:47', '2022-01-12 09:00:11', 2),
(154, 'a100', '2022-01-10 23:55:48', '2022-01-12 09:00:11', 2),
(155, 'a100', '2022-01-10 23:55:49', '2022-01-12 09:00:11', 2),
(156, 'a100', '2022-01-10 23:55:49', '2022-01-12 09:00:11', 2),
(157, 'a100', '2022-01-10 23:55:49', '2022-01-12 09:00:11', 2),
(158, 'a100', '2022-01-10 23:55:50', '2022-01-12 09:00:11', 2),
(159, 'a100', '2022-01-10 23:55:50', '2022-01-12 09:00:11', 2),
(160, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(161, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(162, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(163, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(164, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(165, 'a100', '2022-01-10 23:55:51', '2022-01-12 09:00:11', 2),
(166, 'a100', '2022-01-10 23:55:52', '2022-01-12 09:00:11', 2),
(167, 'a100', '2022-01-10 23:55:52', '2022-01-12 09:00:11', 2),
(168, 'a100', '2022-01-10 23:55:52', '2022-01-12 09:00:11', 2),
(169, 'a100', '2022-01-10 23:55:52', '2022-01-12 09:00:11', 2),
(170, 'a100', '2022-01-10 23:55:53', '2022-01-12 09:00:11', 2),
(171, 'a100', '2022-01-10 23:55:53', '2022-01-12 09:00:11', 2),
(172, 'a100', '2022-01-10 23:55:53', '2022-01-12 09:00:11', 2),
(173, 'a100', '2022-01-10 23:55:53', '2022-01-12 09:00:11', 2),
(174, 'a100', '2022-01-10 23:55:53', '2022-01-12 09:00:11', 2),
(175, 'a100', '2022-01-10 23:55:54', '2022-01-12 09:00:11', 2),
(176, 'a100', '2022-01-10 23:55:54', '2022-01-12 09:00:11', 2),
(177, 'a100', '2022-01-10 23:55:56', '2022-01-12 09:00:11', 2),
(178, 'a100', '2022-01-10 23:55:56', '2022-01-12 09:00:11', 2),
(179, 'a100', '2022-01-10 23:55:56', '2022-01-12 09:00:11', 2),
(180, 'a100', '2022-01-10 23:55:56', '2022-01-12 09:00:11', 2),
(181, 'a100', '2022-01-10 23:55:57', '2022-01-12 09:00:11', 2),
(182, 'a100', '2022-01-10 23:55:57', '2022-01-12 09:00:11', 2),
(183, 'a100', '2022-01-10 23:55:58', '2022-01-12 09:00:11', 2),
(184, 't1001', '2022-01-10 23:56:25', '2022-01-17 03:44:11', 1),
(185, 'a100', '2022-01-11 00:02:56', '2022-01-12 09:00:11', 2),
(186, 't1001', '2022-01-11 09:42:44', '2022-01-17 03:44:11', 1),
(187, 'a100', '2022-01-11 10:00:12', '2022-01-12 09:00:11', 2),
(188, 'a100', '2022-01-11 15:04:18', '2022-01-12 09:00:11', 2),
(189, 't1001', '2022-01-11 15:04:38', '2022-01-17 03:44:11', 1),
(190, 't1001', '2022-01-11 21:56:41', '2022-01-17 03:44:11', 1),
(191, 't1001', '2022-01-11 23:07:54', '2022-01-17 03:44:11', 1),
(192, 't1001', '2022-01-12 06:31:46', '2022-01-17 03:44:11', 1),
(193, 'a100', '2022-01-12 06:55:47', '2022-01-12 09:00:11', 2),
(194, 'a100', '2022-01-12 07:04:03', '2022-01-12 09:00:11', 2),
(195, 't1001', '2022-01-12 07:18:43', '2022-01-17 03:44:11', 1),
(196, 'a100', '2022-01-12 07:31:07', '2022-01-12 09:00:11', 2),
(197, 't1001', '2022-01-12 07:31:33', '2022-01-17 03:44:11', 1),
(198, 's1001', '2022-01-12 07:33:49', '2022-01-17 03:44:11', 1),
(199, 'a100', '2022-01-12 07:39:26', '2022-01-12 09:00:11', 2),
(200, 's1001', '2022-01-12 09:00:24', '2022-01-17 03:44:11', 1),
(201, 's1001', '2022-01-13 08:26:44', '2022-01-17 03:44:11', 1),
(202, 's1001', '2022-01-13 09:27:03', '2022-01-17 03:44:11', 1),
(203, 't1001', '2022-01-13 09:34:08', '2022-01-17 03:44:11', 1),
(204, 's1001', '2022-01-13 09:34:51', '2022-01-17 03:44:11', 1),
(205, 'a100', '2022-01-14 10:36:30', '', 2),
(206, 's1001', '2022-01-14 10:42:15', '2022-01-17 03:44:11', 1),
(207, 'a100', '2022-01-14 14:08:57', '', 2),
(208, 'a100', '2022-01-14 14:08:58', '', 2),
(209, 't1001', '2022-01-14 14:09:28', '2022-01-17 03:44:11', 1),
(210, 't1001', '2022-01-14 14:13:16', '2022-01-17 03:44:11', 1),
(211, 't1001', '2022-01-14 14:13:50', '2022-01-17 03:44:11', 1),
(212, 't1001', '2022-01-14 14:14:08', '2022-01-17 03:44:11', 1),
(213, 't1001', '2022-01-14 15:08:37', '2022-01-17 03:44:11', 1),
(214, 's1001', '2022-01-14 15:14:37', '2022-01-17 03:44:11', 1),
(215, 't1001', '2022-01-14 20:25:19', '2022-01-17 03:44:11', 1),
(216, 't1001', '2022-01-14 20:37:00', '2022-01-17 03:44:11', 1),
(217, 't1001', '2022-01-14 21:01:40', '2022-01-17 03:44:11', 1),
(218, 't1001', '2022-01-14 21:07:40', '2022-01-17 03:44:11', 1),
(219, 't1001', '2022-01-14 21:12:03', '2022-01-17 03:44:11', 1),
(220, 's1001', '2022-01-14 21:14:12', '2022-01-17 03:44:11', 1),
(221, 't1001', '2022-01-14 21:14:56', '2022-01-17 03:44:11', 1),
(222, 's1001', '2022-01-15 02:21:22', '2022-01-17 03:44:11', 1),
(223, 's1001', '2022-01-15 02:42:25', '2022-01-17 03:44:11', 1),
(224, 's1001', '2022-01-15 08:57:25', '2022-01-17 03:44:11', 1),
(225, 's1001', '2022-01-15 09:22:28', '2022-01-17 03:44:11', 1),
(226, 's1001', '2022-01-15 09:23:26', '2022-01-17 03:44:11', 1),
(227, 't1001', '2022-01-15 09:31:20', '2022-01-17 03:44:11', 1),
(228, 's1001', '2022-01-15 09:44:33', '2022-01-17 03:44:11', 1),
(229, 's1001', '2022-01-15 09:57:35', '2022-01-17 03:44:11', 1),
(230, 't1001', '2022-01-15 09:58:31', '2022-01-17 03:44:11', 1),
(231, 's1001', '2022-01-15 10:02:43', '2022-01-17 03:44:11', 1),
(232, 't1001', '2022-01-15 10:09:25', '2022-01-17 03:44:11', 1),
(233, 't1001', '2022-01-15 10:10:15', '2022-01-17 03:44:11', 1),
(234, 's1001', '2022-01-15 10:11:27', '2022-01-17 03:44:11', 1),
(235, 's1001', '2022-01-15 10:44:42', '2022-01-17 03:44:11', 1),
(236, 's1001', '2022-01-15 10:46:00', '2022-01-17 03:44:11', 1),
(237, 't1001', '2022-01-15 10:47:35', '2022-01-17 03:44:11', 1),
(238, 't1001', '2022-01-15 11:00:34', '2022-01-17 03:44:11', 1),
(239, 's1001', '2022-01-15 13:27:33', '2022-01-17 03:44:11', 1),
(240, 's1001', '2022-01-15 13:52:40', '2022-01-17 03:44:11', 1),
(241, 's1001', '2022-01-15 20:46:47', '2022-01-17 03:44:11', 1),
(242, 's1001', '2022-01-15 20:48:48', '2022-01-17 03:44:11', 1),
(243, 't1001', '2022-01-15 20:55:34', '2022-01-17 03:44:11', 1),
(244, 't1001', '2022-01-15 21:18:16', '2022-01-17 03:44:11', 1),
(245, 't1001', '2022-01-15 21:19:24', '2022-01-17 03:44:11', 1),
(246, 't1001', '2022-01-15 21:19:44', '2022-01-17 03:44:11', 1),
(247, 't1001', '2022-01-15 21:27:53', '2022-01-17 03:44:11', 1),
(248, 's1001', '2022-01-16 09:47:58', '2022-01-17 03:44:11', 1),
(249, 's1001', '2022-01-16 18:17:46', '2022-01-17 03:44:11', 1),
(250, 's1001', '2022-01-16 18:54:10', '2022-01-17 03:44:11', 1),
(251, 's1001', '2022-01-16 21:06:41', '2022-01-17 03:44:11', 1),
(252, 's1001', '2022-01-16 21:06:42', '2022-01-17 03:44:11', 1),
(253, 't1001', '2022-01-16 21:28:52', '2022-01-17 03:44:11', 1),
(254, 't1001', '2022-01-16 21:29:40', '2022-01-17 03:44:11', 1),
(255, 's1001', '2022-01-16 22:55:49', '2022-01-17 03:44:11', 1),
(256, 'p1001', '2022-01-16 23:25:19', '2022-01-17 03:44:11', 1),
(257, 'p1001', '2022-01-16 23:26:28', '2022-01-17 03:44:11', 1),
(258, 'a100', '2022-01-17 03:44:25', '', 2),
(259, 'a100', '2022-01-17 03:49:54', '', 2),
(260, 'a100', '2022-01-17 04:03:19', '', 2),
(261, 'a100', '2022-01-17 04:03:59', '', 2),
(262, 'a100', '2022-01-17 04:05:00', '', 2),
(263, 'a100', '2022-01-17 04:05:50', '', 2),
(264, 'a100', '2022-01-17 04:07:22', '', 2),
(265, 'a100', '2022-01-17 04:07:43', '', 2),
(266, 'p1001', '2022-01-17 08:18:27', '', 1),
(267, 'p1001', '2022-01-17 08:18:28', '', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`activity_log_id`);

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`answer_id`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `class_quiz`
--
ALTER TABLE `class_quiz`
  ADD PRIMARY KEY (`class_quiz_id`);

--
-- Indexes for table `class_subject_overview`
--
ALTER TABLE `class_subject_overview`
  ADD PRIMARY KEY (`class_subject_overview_id`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `complaint_sent`
--
ALTER TABLE `complaint_sent`
  ADD PRIMARY KEY (`complaint_sent_id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`content_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `e_diary`
--
ALTER TABLE `e_diary`
  ADD PRIMARY KEY (`diary_id`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`file_id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `message_sent`
--
ALTER TABLE `message_sent`
  ADD PRIMARY KEY (`message_sent_id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `notification_read`
--
ALTER TABLE `notification_read`
  ADD PRIMARY KEY (`notification_read_id`);

--
-- Indexes for table `notification_read_teacher`
--
ALTER TABLE `notification_read_teacher`
  ADD PRIMARY KEY (`notification_read_teacher_id`);

--
-- Indexes for table `parent`
--
ALTER TABLE `parent`
  ADD PRIMARY KEY (`parent_id`);

--
-- Indexes for table `question_type`
--
ALTER TABLE `question_type`
  ADD PRIMARY KEY (`question_type_id`);

--
-- Indexes for table `quiz`
--
ALTER TABLE `quiz`
  ADD PRIMARY KEY (`quiz_id`);

--
-- Indexes for table `quiz_question`
--
ALTER TABLE `quiz_question`
  ADD PRIMARY KEY (`quiz_question_id`);

--
-- Indexes for table `school_year`
--
ALTER TABLE `school_year`
  ADD PRIMARY KEY (`school_year_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `student_assignment`
--
ALTER TABLE `student_assignment`
  ADD PRIMARY KEY (`student_assignment_id`);

--
-- Indexes for table `student_backpack`
--
ALTER TABLE `student_backpack`
  ADD PRIMARY KEY (`file_id`);

--
-- Indexes for table `student_class_quiz`
--
ALTER TABLE `student_class_quiz`
  ADD PRIMARY KEY (`student_class_quiz_id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`attendance_id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`teacher_id`);

--
-- Indexes for table `teacher_backpack`
--
ALTER TABLE `teacher_backpack`
  ADD PRIMARY KEY (`file_id`);

--
-- Indexes for table `teacher_class`
--
ALTER TABLE `teacher_class`
  ADD PRIMARY KEY (`teacher_class_id`);

--
-- Indexes for table `teacher_class_announcements`
--
ALTER TABLE `teacher_class_announcements`
  ADD PRIMARY KEY (`teacher_class_announcements_id`);

--
-- Indexes for table `teacher_class_student`
--
ALTER TABLE `teacher_class_student`
  ADD PRIMARY KEY (`teacher_class_student_id`);

--
-- Indexes for table `teacher_notification`
--
ALTER TABLE `teacher_notification`
  ADD PRIMARY KEY (`teacher_notification_id`);

--
-- Indexes for table `teacher_shared`
--
ALTER TABLE `teacher_shared`
  ADD PRIMARY KEY (`teacher_shared_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_log`
--
ALTER TABLE `user_log`
  ADD PRIMARY KEY (`user_log_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `activity_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `class_quiz`
--
ALTER TABLE `class_quiz`
  MODIFY `class_quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `class_subject_overview`
--
ALTER TABLE `class_subject_overview`
  MODIFY `class_subject_overview_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `complaint_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `complaint_sent`
--
ALTER TABLE `complaint_sent`
  MODIFY `complaint_sent_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `content_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `e_diary`
--
ALTER TABLE `e_diary`
  MODIFY `diary_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `message_sent`
--
ALTER TABLE `message_sent`
  MODIFY `message_sent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `notification_read`
--
ALTER TABLE `notification_read`
  MODIFY `notification_read_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notification_read_teacher`
--
ALTER TABLE `notification_read_teacher`
  MODIFY `notification_read_teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `parent`
--
ALTER TABLE `parent`
  MODIFY `parent_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quiz`
--
ALTER TABLE `quiz`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `quiz_question`
--
ALTER TABLE `quiz_question`
  MODIFY `quiz_question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `school_year`
--
ALTER TABLE `school_year`
  MODIFY `school_year_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=221;

--
-- AUTO_INCREMENT for table `student_assignment`
--
ALTER TABLE `student_assignment`
  MODIFY `student_assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `student_backpack`
--
ALTER TABLE `student_backpack`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student_class_quiz`
--
ALTER TABLE `student_class_quiz`
  MODIFY `student_class_quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2409;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `teacher_backpack`
--
ALTER TABLE `teacher_backpack`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_class`
--
ALTER TABLE `teacher_class`
  MODIFY `teacher_class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=230;

--
-- AUTO_INCREMENT for table `teacher_class_announcements`
--
ALTER TABLE `teacher_class_announcements`
  MODIFY `teacher_class_announcements_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `teacher_class_student`
--
ALTER TABLE `teacher_class_student`
  MODIFY `teacher_class_student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=482;

--
-- AUTO_INCREMENT for table `teacher_notification`
--
ALTER TABLE `teacher_notification`
  MODIFY `teacher_notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `teacher_shared`
--
ALTER TABLE `teacher_shared`
  MODIFY `teacher_shared_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_log`
--
ALTER TABLE `user_log`
  MODIFY `user_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=268;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
