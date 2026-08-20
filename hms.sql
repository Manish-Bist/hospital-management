-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2024 at 03:22 PM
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
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `updationDate`) VALUES
(1, 'admin', 'Test@12345', '30-10-2022 11:42:05 AM');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `doctorSpecialization` varchar(255) DEFAULT NULL,
  `hospital_name` varchar(250) NOT NULL,
  `doctorId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `consultancyFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `userStatus` int(11) DEFAULT NULL,
  `doctorStatus` int(11) DEFAULT NULL,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `isApproved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `doctorSpecialization`, `hospital_name`, `doctorId`, `userId`, `consultancyFees`, `appointmentDate`, `appointmentTime`, `postingDate`, `userStatus`, `doctorStatus`, `updationDate`, `isApproved`) VALUES
(7, 'Orthopedics', 'Bir Hospital', 6, 5, 2000, '2023-06-30', '10:00 AM', '2023-06-30 12:52:03', 1, 1, '2023-07-01 15:08:12', 1),
(8, 'Orthopedics', 'Grande Hospital', 6, 5, 2000, '2023-06-30', '12:00 PM', '2023-06-30 14:13:54', 0, 1, '2023-07-01 15:25:00', 0),
(9, 'Orthopedics', 'Grande Hospital', 6, 5, 2000, '2023-07-31', '12:00 PM', '2023-07-01 15:10:35', 1, 1, '2023-07-01 15:14:36', 1),
(10, 'Orthopedics', 'Norvic International Hospital', 5, 5, 2000, '2023-07-31', '10:00 AM', '2023-07-01 15:26:46', 0, 1, '2023-07-01 15:27:17', 0);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `hospital_name` varchar(250) NOT NULL,
  `doctorName` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `docFees` varchar(255) DEFAULT NULL,
  `contactno` bigint(11) DEFAULT NULL,
  `docEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `specilization`, `hospital_name`, `doctorName`, `address`, `docFees`, `contactno`, `docEmail`, `password`, `creationDate`, `updationDate`) VALUES
(5, 'Orthopedics', 'Bir Hospital', 'Sneha Dhusuju', 'Ratnapark, Kathmandu', '2000', 9840038853, 'snehadhusuju@gmail.com', '5589b86d03110cd30f21cf09a67760d6', '2023-06-21 16:38:35', '2023-06-30 09:56:25'),
(6, 'Orthopedics', 'Grande Hospital', 'Susan Shrestha', 'Samakhusi, Kathmandu', '2000', 9818295297, 'susanstha@gmail.com', 'eeb50840eb970f391ed41303229772be', '2023-06-29 05:04:26', NULL),
(7, 'Internal Medicine', 'Bir Hospital', 'Ram Poudel', 'Ratnapark, Kathmandu', '1500', 1234569870, 'ram@gmail.com', 'c9a2c96cd599eca3ba0a2e2a471043e3', '2023-06-30 09:28:03', NULL),
(8, 'General Surgery', 'Grande Hospital', 'John Rai', 'Samakhusi, Kathmandu', '1500', 980017745, 'john@gmail.com', 'cb6f3b8fa1aa7248aee240f594448a39', '2023-06-30 09:48:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctorslog`
--

CREATE TABLE `doctorslog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctorslog`
--

INSERT INTO `doctorslog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(20, NULL, 'gfdgdf', 0x3a3a3100000000000000000000000000, '2022-11-04 01:02:16', NULL, 0),
(21, 2, 'charudua12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 11:59:40', '06-11-2022 05:35:18 PM', 1),
(22, 2, 'charudua12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 12:06:37', '06-11-2022 05:36:40 PM', 1),
(23, 2, 'charudua12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 12:08:56', '06-11-2022 05:42:53 PM', 1),
(24, 1, 'anujk123@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 12:23:18', '06-11-2022 05:53:40 PM', 1),
(25, 2, 'charudua12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 13:16:53', '06-11-2022 06:47:07 PM', 1),
(26, 1, 'anujk123@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 13:17:33', '30-06-2023 07:49:46 PM', 1),
(27, NULL, 'yagya@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 11:43:52', NULL, 0),
(28, NULL, 'yagya@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 11:44:13', NULL, 0),
(29, 4, 'sneha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:04:27', NULL, 1),
(30, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:15:56', NULL, 0),
(31, 4, 'sneha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:16:12', NULL, 1),
(32, 4, 'sneha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:20:39', '17-06-2023 05:50:59 PM', 1),
(33, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-21 16:38:52', NULL, 1),
(34, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-22 10:50:25', NULL, 1),
(35, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-25 12:44:54', NULL, 1),
(36, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-28 14:10:16', NULL, 1),
(37, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 08:51:37', NULL, 0),
(38, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 08:55:52', NULL, 0),
(39, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 09:05:05', NULL, 0),
(40, 5, 'snehadhusuju@gmail.com ', 0x3a3a3100000000000000000000000000, '2023-06-30 09:32:11', NULL, 1),
(41, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 10:10:03', NULL, 0),
(42, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 10:10:19', NULL, 1),
(43, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 10:24:17', '01-07-2023 08:51:06 PM', 1),
(44, NULL, 'susan@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 12:54:27', NULL, 0),
(45, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 12:54:40', '30-06-2023 07:40:00 PM', 1),
(46, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 14:10:29', NULL, 1),
(47, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 14:14:36', NULL, 1),
(48, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 14:20:02', NULL, 1),
(49, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 12:42:12', NULL, 1),
(50, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 14:37:47', NULL, 1),
(51, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:12:25', NULL, 1),
(52, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:18:51', NULL, 1),
(53, 6, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:25:24', '01-07-2023 08:55:27 PM', 1),
(54, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:27:07', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `doctorspecilization`
--

CREATE TABLE `doctorspecilization` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctorspecilization`
--

INSERT INTO `doctorspecilization` (`id`, `specilization`, `creationDate`, `updationDate`) VALUES
(1, 'Orthopedics', '2022-10-30 18:09:46', NULL),
(2, 'Internal Medicine', '2022-10-30 18:09:57', NULL),
(3, 'Obstetrics and Gynecology', '2022-10-30 18:10:18', NULL),
(4, 'Dermatology', '2022-10-30 18:10:28', NULL),
(5, 'Pediatrics', '2022-10-30 18:10:37', NULL),
(6, 'Radiology', '2022-10-30 18:10:46', NULL),
(7, 'General Surgery', '2022-10-30 18:10:56', NULL),
(8, 'Ophthalmology', '2022-10-30 18:11:03', NULL),
(9, 'Anesthesia', '2022-10-30 18:11:15', NULL),
(10, 'Pathology', '2022-10-30 18:11:22', NULL),
(11, 'ENT', '2022-10-30 18:11:30', NULL),
(12, 'Dental Care', '2022-10-30 18:11:39', NULL),
(13, 'Dermatologists', '2022-10-30 18:12:02', NULL),
(14, 'Endocrinologists', '2022-10-30 18:12:10', NULL),
(15, 'Neurologists', '2022-10-30 18:12:30', NULL),
(18, 'Physiologist', '2023-06-21 16:42:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hospital`
--

CREATE TABLE `hospital` (
  `hospital_id` int(11) NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `hospital_address` varchar(255) NOT NULL,
  `hospital_image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital`
--

INSERT INTO `hospital` (`hospital_id`, `hospital_name`, `hospital_address`, `hospital_image`) VALUES
(15, 'Grande Hospital', 'Samakhusi, Kathmandu', 'grande.jpg'),
(16, 'Norvic International Hospital', 'Thapathali, Kathmandu', 'norvic.jpg'),
(17, 'Bir Hospital', 'Ratnapark, Kathmandu', 'bir.jpg'),
(18, 'Dhulikhel Hospital', 'Dhulikhel, Kavre', 'dhulikhel.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contactno` bigint(12) DEFAULT NULL,
  `message` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext DEFAULT NULL,
  `LastupdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `IsRead` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcontactus`
--

INSERT INTO `tblcontactus` (`id`, `fullname`, `email`, `contactno`, `message`, `PostingDate`, `AdminRemark`, `LastupdationDate`, `IsRead`) VALUES
(1, 'Anuj kumar', 'anujk30@test.com', 1425362514, 'This is for testing purposes.   This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.', '2022-10-30 16:52:03', NULL, NULL, NULL),
(2, 'Anuj kumar', 'ak@gmail.com', 1111122233, 'This is for testing', '2022-11-06 13:13:41', 'Contact the patient', '2022-11-06 13:13:57', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblmedicalhistory`
--

CREATE TABLE `tblmedicalhistory` (
  `ID` int(10) NOT NULL,
  `PatientID` int(10) DEFAULT NULL,
  `BloodPressure` varchar(200) DEFAULT NULL,
  `BloodSugar` varchar(200) NOT NULL,
  `Weight` varchar(100) DEFAULT NULL,
  `Temperature` varchar(200) DEFAULT NULL,
  `MedicalPres` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblmedicalhistory`
--

INSERT INTO `tblmedicalhistory` (`ID`, `PatientID`, `BloodPressure`, `BloodSugar`, `Weight`, `Temperature`, `MedicalPres`, `CreationDate`) VALUES
(1, 1, '80/120', '120', '85', '98', 'Test', '2022-11-06 13:19:41');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

CREATE TABLE `tblpage` (
  `ID` int(10) NOT NULL,
  `PageType` varchar(200) DEFAULT NULL,
  `PageTitle` varchar(200) DEFAULT NULL,
  `PageDescription` mediumtext DEFAULT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT current_timestamp(),
  `OpenningTime` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`, `OpenningTime`) VALUES
(1, 'aboutus', 'About Us', '<ul style=\"padding: 0px; margin-right: 0px; margin-bottom: 1.313em; margin-left: 1.655em;\" times=\"\" new=\"\" roman\";=\"\" font-size:=\"\" 14px;=\"\" text-align:=\"\" center;=\"\" background-color:=\"\" rgb(255,=\"\" 246,=\"\" 246);\"=\"\"><li style=\"text-align: left;\"><font color=\"#000000\">The Hospital Management System (HMS) is designed for Any Hospital to replace their existing manual, paper based system. The new system is to control the following information; patient information, room availability, staff and operating room schedules, and patient invoices. These services are to be provided in an efficient, cost effective manner, with the goal of reducing the time and resources currently required for such tasks.</font></li><li style=\"text-align: left;\"><font color=\"#000000\">A significant part of the operation of any hospital involves the acquisition, management and timely retrieval of great volumes of information. This information typically involves; patient personal information and medical history, staff information, room and ward scheduling, staff scheduling, operating theater scheduling and various facilities waiting lists. All of this information must be managed in an efficient and cost wise fashion so that an institution\'s resources may be effectively utilized HMS will automate the management of the hospital making it more efficient and error free. It aims at standardizing data, consolidating data ensuring data integrity and reducing inconsistencies.&nbsp;</font></li></ul>', NULL, NULL, '2020-05-20 07:21:52', NULL),
(2, 'contactus', 'Contact Details', 'D-204, Hole Town South West, Delhi-110096,India', 'info@gmail.com', 1122334455, '2020-05-20 07:24:07', '9 am To 8 Pm');

-- --------------------------------------------------------

--
-- Table structure for table `tblpatient`
--

CREATE TABLE `tblpatient` (
  `ID` int(10) NOT NULL,
  `Docid` int(10) DEFAULT NULL,
  `PatientName` varchar(200) DEFAULT NULL,
  `PatientContno` bigint(10) DEFAULT NULL,
  `PatientEmail` varchar(200) DEFAULT NULL,
  `PatientGender` varchar(50) DEFAULT NULL,
  `PatientAdd` mediumtext DEFAULT NULL,
  `PatientAge` int(10) DEFAULT NULL,
  `PatientMedhis` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblpatient`
--

INSERT INTO `tblpatient` (`ID`, `Docid`, `PatientName`, `PatientContno`, `PatientEmail`, `PatientGender`, `PatientAdd`, `PatientAge`, `PatientMedhis`, `CreationDate`, `UpdationDate`) VALUES
(1, 1, 'Amit Kumar', 1231231230, 'amitk@gmail.com', 'male', 'New Delhi india', 35, 'NA', '2022-11-06 13:18:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(1, 1, 'johndoe12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 12:14:11', NULL, 1),
(2, 1, 'johndoe12@test.com', 0x3a3a3100000000000000000000000000, '2022-11-06 12:21:20', '01-07-2023 06:10:59 PM', 1),
(3, NULL, 'amitk@gmail.com', 0x3a3a3100000000000000000000000000, '2022-11-06 13:15:43', NULL, 0),
(4, 2, 'amitk@gmail.com', 0x3a3a3100000000000000000000000000, '2022-11-06 13:15:58', '06-11-2022 06:50:46 PM', 1),
(5, NULL, 'salonilama@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:06:11', NULL, 0),
(6, 3, 'saloni@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:06:45', NULL, 1),
(7, NULL, 'puzanadhikary@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:13:52', NULL, 0),
(8, 4, 'susan@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:14:50', '17-06-2023 05:45:32 PM', 1),
(9, 4, 'susan@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:19:21', '17-06-2023 05:50:09 PM', 1),
(10, 4, 'susan@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-17 12:21:25', NULL, 1),
(11, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-21 11:05:51', '21-06-2023 09:49:48 PM', 1),
(12, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-21 16:20:19', NULL, 1),
(13, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-21 16:23:44', NULL, 1),
(14, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-22 10:50:01', NULL, 1),
(15, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-25 12:34:15', NULL, 1),
(16, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-27 10:06:15', NULL, 1),
(17, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-28 12:34:24', NULL, 1),
(18, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-28 15:36:32', NULL, 1),
(19, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-29 05:04:51', NULL, 1),
(20, NULL, 'admin', 0x3a3a3100000000000000000000000000, '2023-06-30 08:42:34', NULL, 0),
(21, NULL, 'admin', 0x3a3a3100000000000000000000000000, '2023-06-30 08:42:46', NULL, 0),
(22, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 08:50:56', NULL, 0),
(23, NULL, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 09:35:48', NULL, 0),
(24, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 09:36:41', '30-06-2023 03:41:17 PM', 1),
(25, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 12:51:39', NULL, 1),
(26, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-06-30 14:10:57', NULL, 1),
(27, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 03:50:53', NULL, 1),
(28, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 08:49:44', NULL, 1),
(29, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 10:47:54', '01-07-2023 06:07:38 PM', 1),
(30, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 12:38:02', NULL, 1),
(31, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 12:41:14', NULL, 1),
(32, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 14:29:39', NULL, 1),
(33, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:04:15', NULL, 1),
(34, NULL, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:12:05', NULL, 0),
(35, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:15:00', NULL, 1),
(36, NULL, 'susanstha@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:18:32', NULL, 0),
(37, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:20:57', NULL, 1),
(38, 5, 'snehadhusuju@gmail.com', 0x3a3a3100000000000000000000000000, '2023-07-01 15:26:29', NULL, 1),
(39, 4, 'susan@gmail.com', 0x3132372e302e302e3100000000000000, '2024-01-17 04:09:41', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `regDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `address`, `city`, `gender`, `email`, `password`, `regDate`, `updationDate`) VALUES
(1, 'John Doe', 'A 123 ABC Apartment GZB 201017', 'Ghaziabad', 'male', 'johndoe12@test.com', 'f925916e2754e5e03f75dd58a5733251', '2022-11-06 12:13:56', NULL),
(2, 'Amit kumar', 'new Delhi india', 'New Delhi', 'male', 'amitk@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2022-11-06 13:15:32', NULL),
(3, 'Saloni Lama', 'Kathmandu', 'Kathmandu', 'female', 'saloni@gmail.com', '6d73743c22ac3eafb31f3d44988ce9e4', '2023-06-17 12:05:50', NULL),
(4, 'Susan Stha', 'banepa', 'banepa', 'male', 'susan@gmail.com', 'eeb50840eb970f391ed41303229772be', '2023-06-17 12:14:31', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctorslog`
--
ALTER TABLE `doctorslog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospital`
--
ALTER TABLE `hospital`
  ADD PRIMARY KEY (`hospital_id`);

--
-- Indexes for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpage`
--
ALTER TABLE `tblpage`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpatient`
--
ALTER TABLE `tblpatient`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `doctorslog`
--
ALTER TABLE `doctorslog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hospital`
--
ALTER TABLE `hospital`
  MODIFY `hospital_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblpage`
--
ALTER TABLE `tblpage`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblpatient`
--
ALTER TABLE `tblpatient`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
