-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2025 at 07:14 AM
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
-- Database: `clinic management system`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments_details`
--

CREATE TABLE `appointments_details` (
  `ID` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time(6) NOT NULL,
  `type` varchar(20) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'PENDING'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments_details`
--

INSERT INTO `appointments_details` (`ID`, `date`, `time`, `type`, `status`) VALUES
(10, '2025-03-21', '13:19:00.000000', 'Telemedicine', 'RESCHEDULE'),
(18, '2025-03-30', '06:54:00.000000', 'Telemedicine', 'REJECTED'),
(21, '2025-04-02', '05:24:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(23, '2025-04-09', '04:24:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(24, '2025-04-02', '05:36:00.000000', 'Physical VISIT', 'APPROVED'),
(25, '2025-04-03', '05:45:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(31, '2025-04-05', '08:45:00.000000', 'Physical Visit', 'APPROVED'),
(40, '2025-06-21', '14:34:00.000000', 'Telemedicine', 'PENDING'),
(44, '2025-04-01', '21:16:00.000000', 'Physical Visit', 'APPROVED'),
(45, '2025-04-08', '22:25:00.000000', 'Physical Visit', 'PENDING'),
(48, '2025-03-31', '23:10:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(61, '2025-04-09', '23:13:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(62, '2025-04-01', '23:03:00.000000', 'Telemedicine', 'PENDING'),
(67, '2025-04-04', '12:50:00.000000', 'Physical Visit', 'APPROVED'),
(68, '2025-04-20', '11:56:00.000000', 'Physical Visit', 'PENDING'),
(69, '2025-04-09', '10:58:00.000000', 'Physical Visit', 'PENDING'),
(70, '2025-04-08', '10:58:00.000000', 'Physical Visit', 'PENDING'),
(71, '2025-04-01', '11:28:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(72, '2025-04-11', '11:33:00.000000', 'Physical Visit', 'PENDING'),
(74, '2025-04-02', '12:28:00.000000', 'Telemedicine', 'PENDING'),
(75, '2025-04-19', '12:37:00.000000', 'Physical Visit', 'PENDING'),
(76, '2025-04-07', '01:55:00.000000', 'Telemedicine', 'PENDING'),
(77, '2025-04-14', '12:56:00.000000', 'Physical Visit', 'PENDING'),
(82, '2025-04-02', '13:16:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(83, '2025-04-02', '12:08:00.000000', 'Physical Visit', 'APPROVED'),
(84, '2025-04-29', '11:32:00.000000', 'Physical Visit', 'PENDING'),
(85, '2025-04-09', '11:47:00.000000', 'Physical Visit', 'APPROVED'),
(86, '2025-04-10', '15:00:00.000000', 'Physical Visit', 'APPROVED'),
(87, '2025-05-07', '07:01:00.000000', 'Telemedicine', 'PENDING'),
(90, '2025-05-17', '08:38:00.000000', 'Telemedicine', 'PENDING'),
(91, '2025-04-27', '21:49:00.000000', 'Physical Visit', 'PENDING'),
(94, '2025-05-08', '00:58:00.000000', 'Physical Visit', 'PENDING'),
(99, '2025-05-02', '10:20:00.000000', 'Physical Visit', 'PENDING'),
(100, '2025-04-29', '21:29:00.000000', 'Physical Visit', 'PENDING'),
(101, '2025-04-30', '21:30:00.000000', 'Physical Visit', 'PENDING'),
(103, '2025-04-29', '22:07:00.000000', 'Telemedicine', 'PENDING'),
(104, '2025-05-06', '10:13:00.000000', 'Physical Visit', 'PENDING'),
(108, '2025-05-08', '22:46:00.000000', 'Physical Visit', 'APPROVED'),
(109, '2025-04-29', '22:55:00.000000', 'Physical Visit', 'PENDING'),
(112, '2025-05-01', '23:07:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(113, '2025-05-08', '23:11:00.000000', 'Telemedicine', 'PENDING'),
(115, '2025-05-26', '23:13:00.000000', 'Telemedicine', 'PENDING'),
(116, '2025-04-30', '23:15:00.000000', 'Physical Visit', 'APPROVED'),
(117, '2025-05-05', '23:43:00.000000', 'Physical Visit', 'APPROVED'),
(118, '2025-05-05', '23:45:00.000000', 'Physical Visit', 'PENDING'),
(119, '2025-05-07', '02:49:00.000000', 'Telemedicine', 'PENDING'),
(120, '2025-05-08', '07:01:00.000000', 'Physical Visit', 'PENDING'),
(121, '2025-05-21', '07:52:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(122, '2025-05-15', '01:44:00.000000', 'Physical Visit', 'APPROVED'),
(123, '2025-05-08', '01:28:00.000000', 'Physical Visit', 'PENDING'),
(124, '2025-05-08', '02:12:00.000000', 'Telemedicine', 'PENDING'),
(125, '2025-05-09', '02:19:00.000000', 'Telemedicine', 'PENDING'),
(126, '2025-05-23', '02:25:00.000000', 'Physical Visit', 'PENDING'),
(127, '2025-05-21', '14:31:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(128, '2025-05-29', '02:39:00.000000', 'Telemedicine', 'CANCEL'),
(130, '2025-05-09', '08:51:00.000000', 'Telemedicine', 'PENDING'),
(131, '2025-05-22', '12:46:00.000000', 'Telemedicine', 'PENDING'),
(132, '2025-05-22', '12:54:00.000000', 'Telemedicine', 'PENDING'),
(133, '2025-05-21', '19:46:00.000000', 'Physical Visit', 'APPROVED'),
(134, '2025-06-14', '17:51:00.000000', 'Physical Visit', 'PENDING'),
(135, '2025-05-29', '18:01:00.000000', 'Physical Visit', 'PENDING'),
(136, '2025-06-13', '18:11:00.000000', 'Telemedicine', 'PENDING'),
(137, '2025-05-13', '18:21:00.000000', 'Telemedicine', 'PENDING'),
(138, '2025-05-22', '18:36:00.000000', 'Telemedicine', 'PENDING'),
(139, '2025-05-16', '18:46:00.000000', 'Telemedicine', 'PENDING'),
(140, '2025-05-22', '23:54:00.000000', 'Telemedicine', 'PENDING'),
(141, '2025-05-22', '10:29:00.000000', 'Telemedicine', 'PENDING'),
(143, '2025-05-21', '17:49:00.000000', 'Physical Visit', 'PENDING'),
(145, '2025-07-25', '09:47:00.000000', 'Telemedicine', 'PENDING'),
(146, '2025-05-20', '21:50:00.000000', 'Physical Visit', 'CANCEL'),
(149, '2025-05-22', '15:54:00.000000', 'Telemedicine', 'PENDING'),
(156, '2025-08-30', '14:54:00.000000', 'Physical Visit', 'PENDING'),
(158, '2025-08-15', '00:37:00.000000', 'Physical Visit', 'PENDING'),
(159, '2025-07-25', '00:41:00.000000', 'Telemedicine', 'APPROVED - https://meet.google.com/bcb-ywzf-wcc'),
(161, '2025-06-28', '09:31:00.000000', 'Physical Visit', 'PENDING'),
(162, '2025-06-27', '09:55:00.000000', 'Telemedicine', 'PENDING'),
(164, '2025-07-17', '22:07:00.000000', 'Physical Visit', 'CANCEL');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `ID` int(11) NOT NULL,
  `cause` varchar(100) DEFAULT NULL,
  `symptoms` varchar(50) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `severity` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`ID`, `cause`, `symptoms`, `duration`, `severity`) VALUES
(21, 'Pneumonia', 'Dizziness', '6days', 'Severe'),
(23, 'Diabetes', 'Vomiting', '1day', 'Severe'),
(24, 'Diabetes', 'Stomach Pain', '5days', 'Moderate'),
(25, 'Influenza', 'Cold', '15days', 'Severe'),
(31, 'Inflammation', 'Dizziness', '18days', 'Moderate'),
(40, 'Depression', 'Fatigue', '14days', 'Moderate'),
(44, 'UTI', 'Dizziness', '1day', 'Severe'),
(45, 'Chronic Fatigue Syndrome', 'Dizziness', '1day', 'Moderate'),
(48, '', 'Cold', '5days', 'Mild'),
(61, '', 'Dizziness', '13days', 'Mild'),
(62, '', 'Difficulty Breathing', '10days', 'Moderate'),
(67, '', 'Difficulty Breathing', '14days', 'Moderate'),
(68, '', 'Ear Pain', '10days', 'Mild'),
(69, '', 'Dizziness', '17days', 'Severe'),
(70, '', 'Fatigue', '13days', 'Moderate'),
(71, '', 'Dizziness', '17days', 'Moderate'),
(72, '', 'Difficulty Breathing', '10days', 'Moderate'),
(74, '', 'Vomiting After feeding', '12days', 'Severe'),
(75, '', 'Body Pain', '5days', 'Moderate'),
(76, '', 'Fatigue', '3days', 'Moderate'),
(77, '', 'Fatigue', '11days', 'Severe'),
(82, '', 'Fatigue', '13days', 'Mild'),
(83, '', 'Body Pain', '3days', 'Moderate'),
(84, '', 'Nausea', '19days', 'Severe'),
(85, '', 'Sore Throat', '13days', 'Moderate'),
(86, '', 'Difficulty Breathing', '11days', 'Moderate'),
(87, '', 'Joint Pain', '16days', 'Moderate'),
(90, '', 'High Blood Pressure', '3days', 'Moderate'),
(91, '', 'Difficulty Breathing', '18days', 'Moderate'),
(94, '', 'Difficulty Breathing', '18days', 'Moderate'),
(99, '', 'Dizziness', '17days', 'Moderate'),
(100, '', 'Fatigue', '19days', 'Moderate'),
(101, '', 'Difficulty Breathing', '14days', 'Severe'),
(103, '', 'Nausea', '2days', 'Mild'),
(104, '', 'Dizziness', '17days', 'Moderate'),
(108, '', 'Dizziness', '', 'Moderate'),
(109, '', 'Fatigue', '16days', 'Severe'),
(112, '', 'Difficulty Breathing', '', 'Moderate'),
(113, '', 'Body Pain', '16days', 'Severe'),
(115, '', 'Joint Pain', '17days', 'Moderate'),
(116, '', 'Dizziness', '', 'Moderate'),
(117, '', 'Nausea', '', 'Mild'),
(118, '', 'Nausea', '17days', 'Moderate'),
(119, '', 'Fever', '17days', 'Moderate'),
(120, '', 'Dizziness', '18days', 'Moderate'),
(121, '', 'Dizziness', '15days', 'Moderate'),
(122, '', 'Difficulty Breathing', '1days', 'Moderate'),
(123, '', 'Dizziness', '14days', 'Moderate'),
(124, '', 'Difficulty Breathing', '17days', 'Moderate'),
(125, '', 'Swelling', '3days', 'Moderate'),
(126, '', 'Diaper Rash', '14days', 'Moderate'),
(127, '', 'Joint Pain', '4months', 'Mild'),
(128, '', 'Difficulty Breathing', '13days', 'Moderate'),
(130, '', 'Difficulty Breathing', '14days', 'Moderate'),
(131, '', 'Blured Vision', '2year', 'Severe'),
(132, '', 'High Temperature in Infant', '15days', 'Moderate'),
(133, '', 'Difficulty Breathing', '15days', 'Moderate'),
(137, '', 'Nausea', '15days', 'Severe'),
(138, '', 'Vomiting', '13days', 'Mild'),
(139, '', 'Swelling', '2days', 'Severe'),
(140, '', 'Dizziness', '17days', 'Moderate'),
(141, '', 'Difficulty Breathing', '5days', 'Mild'),
(143, '', 'Diarrhea', '15days', 'Moderate'),
(145, 'Hypothyroidism', 'Body Pain', '7days', 'Mild'),
(146, '', 'Difficulty Breathing', '2days', 'Severe'),
(149, '', 'Body Pain', '15days', 'Moderate'),
(156, '', 'Cough', '5days', 'Moderate'),
(159, 'Arthritis', 'Cough', '1day', 'Moderate'),
(161, 'Fibromyalgia', 'Ear Pain', '1days', 'Mild'),
(162, 'Viral Infection', 'Headache', '14days', 'Mild'),
(164, 'Congenital Heart Defect', 'Cough', '1day', 'Severe');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_details`
--

CREATE TABLE `doctor_details` (
  `ID` int(11) NOT NULL,
  `F_name` varchar(20) NOT NULL,
  `L_name` varchar(20) NOT NULL,
  `Email` varchar(20) NOT NULL,
  `Contact` varchar(20) NOT NULL,
  `Specialization` varchar(20) NOT NULL,
  `License_no.` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_details`
--

INSERT INTO `doctor_details` (`ID`, `F_name`, `L_name`, `Email`, `Contact`, `Specialization`, `License_no.`) VALUES
(1, 'Marix', 'Reyes', 'mar@gmail.com', '09123456789', 'Pediatrics', '12123229'),
(3, 'Prixtone', 'Tui', 'prix@gmail.com', '09123456789', 'Pediatrics', '123456789'),
(4, 'Der', 'Tr', 'par@gmail.com', '09123456789', 'Pediatrics', '123456789'),
(5, 'Jc', 'Rio', 'jc@gmail.com', '09123456789', 'Pediatrics', '123456789'),
(6, 'Parminder', 'Cristoria', 'parminder@gmail.com', '09123456789', 'Pediatrics', '9875271'),
(7, 'Pricv', 'Riy', 'mari@gmail.com', '09123456789', 'Pedia', '124545454'),
(8, 'Tiyu', 'kity', 'kity@gmail.com', '0912345678', 'Pediatrics', '1234567');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_registration`
--

CREATE TABLE `doctor_registration` (
  `ID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_registration`
--

INSERT INTO `doctor_registration` (`ID`, `username`, `password`) VALUES
(1, 'Doctor', '98765432'),
(3, 'prix', 'Admin12345'),
(4, 'user', '12345678'),
(5, 'Jcy', '987654321'),
(6, 'par', 'par1234567'),
(7, 'Prixcy', '98765432'),
(8, 'tity', 'Admin123');

-- --------------------------------------------------------

--
-- Table structure for table `patient_information`
--

CREATE TABLE `patient_information` (
  `ID` int(11) NOT NULL,
  `F_name` varchar(20) NOT NULL,
  `L_name` varchar(20) NOT NULL,
  `Age` varchar(20) NOT NULL,
  `Sex` varchar(10) NOT NULL,
  `Date_Birth` date NOT NULL,
  `Address` varchar(20) NOT NULL,
  `Contact_Number` varchar(15) NOT NULL,
  `Email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_information`
--

INSERT INTO `patient_information` (`ID`, `F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) VALUES
(7, 'JaD', 'Reyes', '1 month', 'Female', '2025-03-12', 'Cabadbaran City', '09281821891', 'jad@gmail.com'),
(10, 'cris', 'tello', '1', 'Female', '2025-04-03', 'Cabadbaran City', '09382907739', 'cristy@gmail.com'),
(16, 'Anna', 'Luna', '1 month', 'Female', '2025-05-01', 'Santiago', '09123456789', 'prix@gmail.com'),
(17, 'luk', 'amity', '1', 'Female', '2025-04-01', 'cbr', '09382907739', 'luk@gmail.com'),
(18, 'mai', 'cris', '1', 'Female', '2025-04-01', 'cbr', '09382907739', 'mai@gmail.com'),
(21, 'sds', 'sas', '12', 'Female', '2025-04-02', 'asas', '0902901920', 'Ilok@gmail.com'),
(22, 'iloka', 'piloka', '1', 'Female', '2025-04-04', 'sasa', '09210291029', 'ilok@gmail.com'),
(23, 'Parminder', 'Cristoria', '5 months', 'Female', '2025-04-01', 'Cabadbaran', '09382907739', 'martha@gmail.com'),
(24, 'marthena', 'cristoria', '3 months', 'Female', '2025-04-01', 'Cabadbaran City', '09382907739', 'mar@gmail.com'),
(25, 'Snow', 'Xy', '1 month', 'Female', '2025-04-24', 'RTR', '09382907739', 'snow@gmail.com'),
(31, 'james', 'Alegro', '7 yrs/o', 'Male', '2025-04-09', 'Cabadbaran City', '09382907739', 'james@gmail.com'),
(40, 'PArminder', 'Cristoria', '1 month', 'Female', '2025-05-08', 'CBR', '09123456789', 'par@gmail.com'),
(44, 'Prixcy', 'Angelica', '1 month', 'Female', '2025-04-07', 'Santiago', '09382907739', 'der@gmail.com'),
(45, 'mar', 'Crs', '1 month', 'Female', '2025-04-16', 'RTR', '09123456789', 'min@gmail.com'),
(46, 'jc', 'Rio', '18 yrs/o', 'Female', '2025-06-10', 'Jabonga', '09123456789', 'jonnaree.cepeda@csucc.edu.ph'),
(48, 'Par', 'Cris', '7 yrs/o', 'Male', '2025-05-08', 'Santiago', '09123456789', 'mins@gmail.com'),
(57, 'ANs', 'ds', '1 month', 'Female', '2025-04-13', 'dsd', '09123456789', 'per@gmail.com'),
(58, 'dass', 'sas', '1 month', 'Female', '2025-04-09', 'sas', '09123456789', 'poe@gmail.com'),
(59, 'Antonio', 'Luna', '1 month', 'Female', '2025-04-17', 'CBR', '09123456789', 'luke@gmail.com'),
(60, 'Jakey', 'Mey', '1 month', 'Female', '2025-04-24', 'Santiago', '09123456789', 'jake@gmail.com'),
(61, 'Antonei', 'Luna', '1 month', 'Female', '2025-04-07', 'Santiago', '09123456789', 'Tui@gmail.com'),
(62, 'kij', 'Joe', '4 yrs/o', 'Male', '2025-04-23', 'Santiago', '0912345678', 'kij@gmail.com'),
(67, 'Mia', 'Luna', '1 month', 'Female', '2025-04-03', 'CBR', '09382907739', 'mia@gmail.com'),
(68, 'Lia', 'Lim', '3 yrs/o', 'Female', '2025-04-04', 'RTR', '09123456789', 'lia@gmail.com'),
(69, 'Lion', 'Luna', '1 month', 'Female', '2025-04-02', 'CBR', '09123456789', 'lion@gmail.com'),
(70, 'fill', 'Tui', '1 month', 'Female', '2025-04-01', 'Santiago', '09123456789', 'fill@gmail.com'),
(71, 'ijsa', 'sas', '1 month', 'Female', '2025-04-25', 'RTR', '09123456789', 't96016304@gmail.com'),
(72, 'Rixxy', 'Luna', '1 month', 'Female', '2025-04-09', 'CBR', '0938290179', 'rix@gmail.com'),
(74, 'Chi', 'Luna', '1 month', 'Female', '2025-04-04', 'Santiago', '09123456789', 'chai@gmail.com'),
(75, 'Anton', 'Yui', '1 month', 'Female', '2025-04-18', 'RTR', '09123456789', 'usi@gmail.com'),
(76, 'Parminder', 'Cris', '1 month', 'Female', '2025-04-03', 'RTR', '09213131311', 'sing@gmail.com'),
(77, 'Ani', 'Cli', '1 month', 'Female', '2025-04-03', 'CBR', '09123473484', 'ini@gmail.com'),
(82, 'ksjkd', 'jdjdj', '1 month', 'Female', '2025-04-11', 'CBR', '09123456789', 'halo@gmail.com'),
(83, 'Parit', 'Reyes', '9 yrs/o', 'Male', '2025-04-09', 'CBR', '091234567890', 'parit@gmail.com'),
(84, 'jay', 'pogoy', '1 month', 'Female', '2024-02-01', 'purok 10, la union c', '09665791103', 'jj1@gmail.com'),
(85, 'Parminder', 'Cristoria', '8 yrs/o', 'Female', '2025-04-08', 'CBR', '09123456789', 'parminder.cristoria@csucc.edu.ph'),
(86, 'pric', 'Anti', '5 yrs/o', 'Female', '2025-03-31', 'RTR', '09123456789', 'pric@gmail.com'),
(87, 'Prict', 'Tuh', '1 month', 'Female', '2025-05-30', 'santiago', '09123456789', 'chr@gmail.com'),
(89, 'par', 'cx', '1 month', 'Female', '2025-05-14', 'zcx', '091234567', 'asa1@gmail.com'),
(90, 'dad', 'dad', '1 month', 'Female', '2025-05-06', 'da', '0932783723', 'oasis@gmail.com'),
(91, 'asas', 'sas', '8 yrs/o', 'Female', '2025-05-28', 'sas', '09123456789', 'saty@gmail.com'),
(94, 'asas', 'sas', '1 month', 'Female', '2025-05-08', 'sas', '091234554', 'daasad@gmail.com'),
(99, 'sas', 'sas', '1 month', 'Female', '2025-05-29', 'sas', '091232323', 'hutyt@gmail.com'),
(100, 'dsds', 'ds', '6 yrs/o', 'Female', '2025-05-28', 'dsd', '09291828718762', 'reggy@gmail.com'),
(101, 'aada', 'da', '3 yrs/o', 'Male', '2025-05-28', 'adad', '03989389789', 'refs@gmail.com'),
(103, 'asas', 'sas', '15 yrs/o', 'Male', '2025-05-07', 'sasas', '0912346263', 'dsds@gmail.com'),
(104, 'dsd', 'dsd', '1 yrs/o', 'Male', '2025-05-28', 'dsd', '0920182912', 'dsdsss@gmail.com'),
(108, 'sas', 'sasa', '1 month', 'Female', '2025-05-07', 'wewe', '093928387283', 'dsaswef@gmail.com'),
(109, 'dsds', 'dsds', '11 month', 'Female', '2025-05-14', 'dsdsdsd', '098293893', 'ddfsdwd@gmail.com'),
(112, 'sdsdsds', 'dsdsdd', '6 month', 'Female', '2025-05-07', 'dsdsdsd', '0897836276', 'jhgdystdfghk@gmail.com'),
(113, 'jhhugfdhf', 'sdsd', '14 yrs/o', 'Male', '2025-05-14', 'dsdkfbgdh', '032938723', 'hhsgduhsgdhg@gmail.com'),
(115, 'nbdvjd', 'dada', '14 yrs/o', 'Male', '2025-05-17', 'sasas', '099283782323', 'nbcgduijzj@gmail.com'),
(116, 'wdsd', 'sdas', '9 yrs/o', 'Female', '2025-05-25', 'sasas', '22324243434', 'dfweasa@gmail.com'),
(117, 'dsdsd', 'dsd', '1 month', 'Female', '2025-05-08', 'dsdsd', '093293923892', 'sasasas@gmail.com'),
(118, 'nghsgsdhgsd', 'dsds', '9 yrs/o', 'Female', '2025-05-27', 'dsdsd', '029923823', 'daddsdff@gmail.com'),
(119, 'jay', 'pogoy', '1 month', 'Female', '2025-05-07', 'cbr', '09665791103', 'jay1@gmail.com'),
(120, 'jay', 'pogoy', '1 month', 'Female', '2025-05-07', 'cbr', '5454454', 'jay2@gmail.com'),
(121, 'dds', 'dsds', '7 yrs/o', 'Female', '2025-05-29', 'Cbr', '9821212122', 'hga@gmail.com'),
(122, 'Mixcy', 'Cris', '1 month', 'Female', '2025-05-11', 'CBR', '09123232323', 'pls@gmail.com'),
(123, 'sasa', 'sas', '1 month', 'Female', '2025-05-29', 'sas', '0921772614351', 'sasacz@gmail.com'),
(124, 'sdsd', 'dsd', '1 month', 'Female', '2025-05-26', 'dsdds', '90898398', 'bdsbjdsj@gamil.com'),
(125, 'dadad', 'aas', '1 month', 'Female', '2025-05-23', 'sasas', '0948938498394', 'dsdcx@gmail.com'),
(126, 'ffdf', 'fdf', '1 month', 'Female', '2025-05-23', 'fsaa', '029182912', 'wwfdf@gmail.com'),
(127, 'ssas', 'sas', '1 month', 'Female', '2025-05-23', 'sasdc', '09029303', 'egg@gmail.com'),
(128, 'dsd', 'sas', '1 month', 'Female', '2025-06-07', 'sas', '09918827182', 'eggs@gmail.com'),
(130, 'jdjsdjs', 'nsnsd', '11 yrs/o', 'Male', '2025-05-28', 'dsdsd', '098291829182', 'eggss@gmail.com'),
(131, 'jil', 'Cris', '8 yrs/o', 'Male', '2025-05-23', 'santiago', '09625615219', 'hutyu@gmail.com'),
(132, 'ewee', 'ewe', '1 month', 'Female', '2025-05-30', 'ewe', '09787676767', 'agila@gmail.com'),
(133, 'jkkkj', 'jdjhs', '1 month', 'Female', '2025-05-30', 'sdmnma', '090898292938', 'jiji@gmail.com'),
(134, 'jjj', 'jjjj', '9 month', 'Male', '2025-05-14', 'jjxncjnx', '090876756565', 'jijis@gmail.com'),
(135, 'jnnm', 'xnzmxnz', '1 month', 'Female', '2025-05-29', 'nxmznmx', '0992818728', 'jijijis@gmail.com'),
(136, 'dnmndmsd', 'dsdsd', '1 month', 'Female', '2025-05-22', 'dsdsmdms', '0920199299182', 'kikis@gmail.com'),
(137, 'mnmnas', 'msam sms', '1 month', 'Female', '2025-05-30', 'jjjdjf', '09899898', 'lolos@gmail.com'),
(138, 'jnxcnmxc', 'sndmnsd', '1 month', 'Female', '2025-06-06', 'djnsmdn', '092177266142', 'riris@gmail.com'),
(139, 'sajsn', 'maksa', '1 month', 'Female', '2000-09-02', 'jnsans', '09122345678', 'kit@gmail.com'),
(140, 'asnasa', 'sa', '1 month', 'Female', '0001-02-21', 'sas', '090192', 'we@gmail.com'),
(141, 'Ellas', 'Elias', '1 month', 'Female', '2025-05-30', 'Cbr', '09123456789', 'ellas@gmail.com'),
(142, 'Lilos', 'Crist', '1 month', 'Female', '2025-05-30', 'Cbr', '091233233', 'liliy@gmail.com'),
(143, 'jjdnsdjs', 'kjkjk', '7 yrs/o', 'Male', '2025-05-29', 'hjkjkj', '90898983983', 'lilis@gmail.com'),
(145, 'jds', 'dsd', '1 month', 'Female', '0021-04-04', 'dsd', '09320930293', 'cicili@gmail.com'),
(146, 'dd', 'ds', '1 month', 'Female', '2025-06-07', 'dsd', '8767574', 'dadas@gmail.com'),
(147, 'Lily', 'Cristor', '1 month', 'Female', '2025-05-08', 'Santiago', '09123456789', 'chis@gmail.com'),
(148, 'fdfd', 'fdf', '1 month', 'Female', '2025-05-13', 'fsfd', '867675645', 'gege@gmail.com'),
(149, 'sas', 'sa', '1 month', 'Female', '2025-05-06', 'sas', '2918298192', 'swsw@gmail.com'),
(154, 'ksd', 'dsd', '1 month', 'Female', '0002-03-31', 'dsd', '02910920192', 'candy@gmail.com'),
(155, 'dsdsd', 'dsd', '1 month', 'Female', '2025-05-27', 'dsd', '0930283923', 'Cadys@gmaill.com'),
(156, 'asas', 'sasa', '1 month', 'Female', '0121-02-21', 'sasa', '2123434', 'xan@gmail.com'),
(157, 'Kiy', 'Crist', '8 month', 'Male', '2025-05-19', 'Cabadbaran City', '0912345677', 'kikij@gmail.com'),
(158, 'Parminder', 'Suy', '1 month', 'Female', '2025-07-19', 'Santiago', '091234567', 'liko@gmail.com'),
(159, 'Poi', 'Crist', '1 month', 'Female', '2025-05-31', 'Cabadbaran', '09090990900', 'poy@gmail.com'),
(161, 'Mil', 'Pa', '1 month', 'Female', '0013-03-31', 'Cabadbaran', '0933123', 'niloy@gmail.com'),
(162, 'Parminder', 'Cristria', '1 month', 'Female', '2025-05-16', 'Cabadbaran', '09123456789', 'liloys@gmail.com'),
(164, 'Prixcy', 'Reyes', '16 yrs/o', 'Male', '2025-05-06', 'Santiago', '09123456789', 'par@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `medicine_name` varchar(255) NOT NULL DEFAULT '',
  `dosage` varchar(255) NOT NULL DEFAULT '',
  `frequency` varchar(255) NOT NULL DEFAULT '',
  `duration` varchar(255) NOT NULL DEFAULT '',
  `instructions` varchar(23) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `medicine_name`, `dosage`, `frequency`, `duration`, `instructions`) VALUES
(23, 'Paracetamol', '250mg', '1x a day', '1 week', 'Take After Dinner'),
(24, '', '', '', '', ''),
(25, '.', '.', '.', '.', '.'),
(31, '', '', '', '', ''),
(40, '', '', '', '', ''),
(44, '', '', '', '', ''),
(61, '', '', '', '', ''),
(62, '', '', '', '', ''),
(67, '', '', '', '', ''),
(68, '', '', '', '', ''),
(69, '', '', '', '', ''),
(70, '', '', '', '', ''),
(71, '', '', '', '', ''),
(72, '', '', '', '', ''),
(74, '', '', '', '', ''),
(75, '', '', '', '', ''),
(76, '', '', '', '', ''),
(77, '', '', '', '', ''),
(82, '', '', '', '', ''),
(83, '', '', '', '', ''),
(84, '', '', '', '', ''),
(85, 'Paracetamol', '250mg', '2xaday', '2weeks', 'AfterDinner'),
(86, '', '', '', '', ''),
(87, '', '', '', '', ''),
(90, '', '', '', '', ''),
(91, '', '', '', '', ''),
(94, '', '', '', '', ''),
(99, '', '', '', '', ''),
(100, '', '', '', '', ''),
(101, '', '', '', '', ''),
(103, '', '', '', '', ''),
(104, '', '', '', '', ''),
(108, '', '', '', '', ''),
(109, '', '', '', '', ''),
(112, '', '', '', '', ''),
(113, '', '', '', '', ''),
(115, '', '', '', '', ''),
(116, '', '', '', '', ''),
(117, '', '', '', '', ''),
(118, '', '', '', '', ''),
(119, '', '', '', '', ''),
(120, '', '', '', '', ''),
(121, '', '', '', '', ''),
(122, '', '', '', '', ''),
(123, '', '', '', '', ''),
(124, '', '', '', '', ''),
(125, '', '', '', '', ''),
(126, '', '', '', '', ''),
(127, '', '', '', '', ''),
(128, '', '', '', '', ''),
(130, '', '', '', '', ''),
(131, '', '', '', '', ''),
(132, '', '', '', '', ''),
(133, '', '', '', '', ''),
(137, '', '', '', '', ''),
(138, '', '', '', '', ''),
(139, '', '', '', '', ''),
(140, '', '', '', '', ''),
(141, '', '', '', '', ''),
(143, '', '', '', '', ''),
(145, '', '', '', '', ''),
(146, '', '', '', '', ''),
(149, '', '', '', '', ''),
(156, '', '', '', '', ''),
(159, '', '', '', '', ''),
(161, '', '', '', '', ''),
(162, '', '', '', '', ''),
(164, '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `ID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(8) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`ID`, `username`, `password`, `email`) VALUES
(7, 'Jadey', '12345678', 'jad@gmail.com'),
(9, 'pat', '789', 'pat@gmail.com'),
(10, 'cristy', '7', 'cristy@gmail.co'),
(16, 'prix', '123', 'prix@gmail.com'),
(17, 'Luck', '123', 'luk@gmail.com'),
(18, 'mai', '12345678', 'mai@gmail.com'),
(21, 'der', 'Admin123', 'llok@gmail.com'),
(22, 'ilok', 'admin123', 'ilok@gmail.com'),
(23, 'parminder', 'par', 'martha@gmail.co'),
(24, 'marthena', 'mar', 'mar@gmail.com'),
(25, 'snow', '890', 'snow@gmail.com'),
(27, 'anna', 'jane', 'parminder.crist'),
(28, 'Anna', '123', 'parminder.crist'),
(31, 'james', 'james123', 'james@gmail.com'),
(35, 'parminder', 'Admin123', 'm55419472@gmail.com'),
(36, 'asd', '12345678', 'rsa@gmail.com'),
(37, 'ass', 'Admin123', 'asd@gmail.com'),
(38, 'sas', 'Admin123', 'fds@gmail.com'),
(39, 'sasa', 'Admin123', 'fdf@gmail.com'),
(40, 'part', 'Admin123', 'par@gmail.com'),
(41, 'dsd', 'Admin123', 'dsdf@gmail.com'),
(44, 'angilina', 'Ilovemas', 'der@gmail.com'),
(45, 'kskajs', 'Admin123', 'min@gmail.com'),
(46, 'jcy', 'Admin123', 'jonnaree.cepeda@csucc.edu.ph'),
(47, 'par', 'Admin123', 'jksaj@gmail.com'),
(48, 'par', 'Admin123', 'mins@gmail.com'),
(56, 'mik', 'Admin987', 'tiu@gmail.com'),
(57, 'pit', 'Parminde', 'per@gmail.com'),
(58, 'poe', 'Admin123', 'poe@gmail.com'),
(59, 'pin', 'Admin123', 'luke@gmail.com'),
(60, 'jkl', 'Admin123', 'jake@gmail.com'),
(61, 'knj', 'Admin123', 'tui@gmail.com'),
(62, 'kij', 'Kij12345', 'kij@gmail.com'),
(64, 'apr', 'Arp12345', 'apr@gmail.com'),
(65, 'tuy', 'Tuy12345', 'tuy@gmail.com'),
(66, 'toy', 'Toy12345', 'toy@gmail.com'),
(67, 'mia', 'Mia12345', 'mia@gmail.com'),
(68, 'lia', 'Lia12345', 'lia@gmail.com'),
(69, 'lion', 'Lion1234', 'lion@gmail.com'),
(70, 'fill', 'Fill1234', 'fill@gmail.com'),
(71, 'yui', 'Yui12345', 't96016304@gmail.com'),
(72, 'rix', 'Rix12345', 'rix@gmail.com'),
(73, 'pai', 'Pai12345', 'pai@gmail.com'),
(74, 'chai', 'Chai1234', 'chai@gmail.com'),
(75, 'usi', 'Usi12345', 'usi@gmail.com'),
(76, 'sing', 'Sing1234', 'sing@gmail.com'),
(77, 'ini', 'Ini12345', 'ini@gmail.com'),
(78, 'toi', 'Toi12345', 'toi@gmail.com'),
(79, 'tyi', 'Tyi12345', 'tyi@gmail.com'),
(80, 'jki', 'Admin123', 'jki@gmail.com'),
(81, 'hai', 'Hai12345', 'hai@gmail.com'),
(82, 'halo', 'Halo1234', 'halo@gmail.com'),
(83, 'parit', 'Admin123', 'parit@gmail.com'),
(84, 'jj1', 'JJpogoy2', 'jj1@gmail.com'),
(85, 'prix', 'Admin123', 'parminder.cristoria@csucc.edu.ph'),
(86, 'prix', 'Admin123', 'pric@gmail.com'),
(87, 'Charlie', 'Admin123', 'chr@gmail.com'),
(88, 'asa', 'Admin123', 'asa@gmail.com'),
(89, 'dsd', 'Admin123', 'asa1@gmail.com'),
(90, 'osaios', 'Admin123', 'oasis@gmail.com'),
(91, 'sasas', 'Admin123', 'saty@gmail.com'),
(92, 'sddsd', 'Admin123', 'dad@gmail.com'),
(93, 'sdsds', 'Admin123', 'daad@gmail.com'),
(94, 'sasas', 'Admin123', 'daasad@gmail.com'),
(95, 'sasas', 'Admin123', 'sasass@gmail.com'),
(96, 'sasas', 'Admin123', 'sasassss@gmail.com'),
(97, 'asas', 'Admin123', 'sadda@gmail.com'),
(98, 'sasas', 'Admin123', 'dadad@gmail.com'),
(99, 'sdsdsddsdsd', 'Admin123', 'hutyt@gmail.com'),
(100, 'fdfdfd', 'Admin123', 'reggy@gmail.com'),
(101, 'dsdsd', 'Admin123', 'refs@gmail.com'),
(102, 'sdhgshdg', 'Admin123', 'dsd@gmail.com'),
(103, 'sdfdf', 'Admin123', 'dsds@gmail.com'),
(104, 'sasd', 'Admin123', 'dsdsss@gmail.com'),
(105, 'sas', 'Admin123', 'sadfdf@gmail.com'),
(106, 'dsdsd', 'Admin123', 'dsddsdA@gmail.com'),
(107, 'xzxasa', 'Admin123', 'dsdwer@gmail.com'),
(108, 'xsdsd', 'Admin123', 'dsaswef@gmail.com'),
(109, 'sadvdvdv', 'Admin123', 'ddfsdwd@gmail.com'),
(110, 'fdfdf', 'Admin123', 'fdfweqwe@gmail.com'),
(111, 'dsdsd', 'Admin123', 'dsdsqsa@gmail.com'),
(112, 'sdsdsckjhhdhfu', 'Admin123', 'jhgdystdfghk@gmail.com'),
(113, 'ewewehhsgd', 'Admin123', 'hhsgduhsgdhg@gmail.com'),
(114, 'dsdsddad', 'Admin123', 'addgrg@gmail.com'),
(115, 'dbgfxzhaU', 'Admin123', 'nbcgduijzj@gmail.com'),
(116, 'efsfsfs', 'Admin123', 'dfweasa@gmail.com'),
(117, 'sdsdww', 'Admin123', 'sasasas@gmail.com'),
(118, 'gdfsgdysdy', 'Admin123', 'daddsdff@gmail.com'),
(119, 'jay1', 'JJpogoy2', 'jay1@gmail.com'),
(120, 'JAY2', 'JJpogoy2', 'jay2@gmail.com'),
(121, 'fjfuyf', 'Admin123', 'hga@gmail.com'),
(122, 'pls', 'Admin123', 'pls@gmail.com'),
(123, 'adad', 'Admin123', 'sasacz@gmail.com'),
(124, 'sasasa', 'Admin123', 'bdsbjdsj@gamil.com'),
(125, 'gfgddfsd', 'Admin123', 'dsdcx@gmail.com'),
(126, 'dfdfd', 'Admin123', 'wwfdf@gmail.com'),
(127, 'egg', 'Admin123', 'egg@gmail.com'),
(128, 'eggs', 'Dada1234', 'eggs@gmail.com'),
(129, 'nvcvcvnc', 'Admin123', 'nsdjsj@gmail.com'),
(130, 'eggss', 'Admin123', 'eggss@gmail.com'),
(131, 'hutyu', 'Admin123', 'hutyu@gmail.com'),
(132, 'itlogs', 'Admin123', 'agila@gmail.com'),
(133, 'jiji', 'Admin123', 'jiji@gmail.com'),
(134, 'jijis', 'Admin123', 'jijis@gmail.com'),
(135, 'jijijis', 'Admin123', 'jijijis@gmail.com'),
(136, 'kikis', 'Admin123', 'kikis@gmail.com'),
(137, 'lolos', 'Admin123', 'lolos@gmail.com'),
(138, 'riris', 'Admin123', 'riris@gmail.com'),
(139, 'kit', 'Admin123', 'kit@gmail.com'),
(140, 'wewe', 'Admin123', 'we@gmail.com'),
(141, 'ellas', 'Admin123', 'ellas@gmail.com'),
(142, 'liliy', 'Admin123', 'liliy@gmail.com'),
(143, 'lilis', 'Admin123', 'lilis@gmail.com'),
(144, 'cicil', 'Admin123', 'cicil@gmail.com'),
(145, 'cicili', 'Admin123', 'cicili@gmail.com'),
(146, 'dadas', 'Admin123', 'dadas@gmail.com'),
(147, 'chis', 'Admin123', 'chis@gmail.com'),
(148, 'gege', 'Admin123', 'gege@gmail.com'),
(149, 'swsw', 'Admin123', 'swsw@gmail.com'),
(150, 'hihi', 'Admin123', 'hihi@gmail.com'),
(151, 'cicici', 'Admin123', 'cicici@gmail.com'),
(152, 'ceceli', 'Admin123', 'ceceli@gmail.com'),
(153, 'cicile', 'Admin123', 'cicile@gmail.com'),
(154, 'candy', 'Admin123', 'candy@gmail.com'),
(155, 'Cadys', 'Admin123', 'Cadys@gmaill.com'),
(156, 'xan', 'Admin987', 'xan@gmail.com'),
(157, 'kikij', 'Admin123', 'kikij@gmail.com'),
(158, 'liko', 'Admin123', 'liko@gmail.com'),
(159, 'popoy', 'Admin123', 'poy@gmail.com'),
(160, 'Niloss', 'Admin123', 'nilos@gmail.com'),
(161, 'nilod', 'Admin123', 'niloy@gmail.com'),
(162, 'liloys', 'Admin123', 'liloys@gmail.com'),
(163, 'loliy', 'Admin123', 'loliy@gmail.com'),
(164, 'goge', '12345678', 'goge@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `ID` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `age` varchar(100) NOT NULL,
  `rate` varchar(8) NOT NULL,
  `feedback` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`ID`, `name`, `age`, `rate`, `feedback`) VALUES
(1, 'Samantha', '6 years old', '⭐⭐⭐⭐⭐', 'The doctor talked to me on Mommy’s phone and made me laugh! I got better real fast.'),
(2, 'LiaM', '6 years old', '⭐⭐⭐⭐☆', 'I showed my doctor my superhero Band-Aid and he said I’m very brave!'),
(3, 'Isla', '4 years old', '⭐⭐☆☆☆', 'We had a video call and the pedia doctor made a heart with her hands! I feel better now.'),
(4, 'Micah', '7 years old', '⭐⭐⭐⭐⭐', 'CHABS is cool! I stayed in my room and the doctor talked to me like a friend.'),
(5, 'Gabriel', '8 years old', '⭐⭐⭐⭐⭐', 'I like my clinic because I can stay in my blanket and still talk to the doctor.'),
(6, 'Sophie', '6 years old', '⭐⭐⭐⭐⭐', 'I saw my doctor on Mommy’s phone and she had a smiley face mask! She helped my itchy skin.'),
(7, 'Nina', '5 years old', '⭐⭐⭐⭐☆', 'The clinic online check-up was fast. My cough is gone now and I got to color while waiting!'),
(8, 'Olivia', '6 years old', '⭐⭐⭐⭐⭐', 'I didn’t want to go out because it was raining, but the clinic called me on video! So easy.'),
(9, 'Elijah', '7 years old', '⭐⭐⭐⭐⭐', 'My tummy hurt and I talked to the doctor using Daddy’s tablet. She was really kind'),
(10, 'Noelle', '5 years old', '⭐⭐⭐⭐☆', 'The CHABS doctor let me bring my stuffed giraffe to the call. She even said hi to it!'),
(11, 'Parma', '2 months', '⭐⭐☆☆☆', 'The Best website for the online appointment!! and also the best doctor!!!'),
(12, 'Parma', '2 months', ' ⭐⭐⭐⭐⭐', 'The Best website for the online appointment!! and also the best doctor!!!'),
(13, 'Parma', '2 months', '⭐☆☆☆☆', 'The Best website for the online appointment!! and also the best doctor!!!'),
(14, 'Parma', '2 months', ' ⭐⭐⭐⭐⭐', 'The Best website for the online appointment!! and also the best doctor!!!'),
(15, 'Parma', '2 months', ' ⭐⭐⭐⭐⭐', 'The Best website for the online appointment!! and also the best doctor!!!'),
(16, 'Parma', '2 months', '⭐⭐⭐⭐⭐', 'The Best website for the online appointment!! and also the best doctor!!!'),
(17, 'Martha', '3 years old', '⭐⭐⭐⭐⭐', 'I like the vibe of the place'),
(18, 'Nix', '3 months', ' ⭐⭐⭐⭐⭐', 'Good job'),
(19, 'Pricv', '16 years old', ' ⭐⭐⭐⭐⭐', 'Excellent Services');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `ID` int(11) NOT NULL,
  `email` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`ID`, `email`) VALUES
(1, 'mar@gmail.com'),
(2, 'mar@gmail.com'),
(3, 'mar@gmail.com'),
(4, 'mai@gmail.com'),
(5, ''),
(6, 'parmindercristoria@g'),
(7, 'parminder.cristoria@'),
(8, 'parminder.cristoria@'),
(9, 'parminder.cristoria@'),
(10, 'parmindercristoria@g'),
(11, 'parminder.cristoria@'),
(12, 'parminder.cristoria@'),
(13, 'parminder.cristoria@'),
(14, 'parmindercristoria@g'),
(15, 'parminder.cristoria@'),
(16, 'parmindercristoria@g'),
(17, 'parmindercristoria@g'),
(18, 'parmindercristoria@g');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments_details`
--
ALTER TABLE `appointments_details`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `doctor_details`
--
ALTER TABLE `doctor_details`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `doctor_registration`
--
ALTER TABLE `doctor_registration`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `patient_information`
--
ALTER TABLE `patient_information`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments_details`
--
ALTER TABLE `appointments_details`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `doctor_details`
--
ALTER TABLE `doctor_details`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `doctor_registration`
--
ALTER TABLE `doctor_registration`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `patient_information`
--
ALTER TABLE `patient_information`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments_details`
--
ALTER TABLE `appointments_details`
  ADD CONSTRAINT `fk_pi` FOREIGN KEY (`ID`) REFERENCES `patient_information` (`ID`),
  ADD CONSTRAINT `fk_rg` FOREIGN KEY (`ID`) REFERENCES `registration` (`ID`);

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_comp` FOREIGN KEY (`ID`) REFERENCES `appointments_details` (`ID`);

--
-- Constraints for table `doctor_registration`
--
ALTER TABLE `doctor_registration`
  ADD CONSTRAINT `fk_docreg` FOREIGN KEY (`ID`) REFERENCES `doctor_details` (`ID`);

--
-- Constraints for table `patient_information`
--
ALTER TABLE `patient_information`
  ADD CONSTRAINT `fk_id` FOREIGN KEY (`ID`) REFERENCES `registration` (`ID`);

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `fk_pres` FOREIGN KEY (`id`) REFERENCES `complaints` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
