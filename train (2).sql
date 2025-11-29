-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 13, 2025 at 12:34 PM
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
-- Database: `train`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `mobileno` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `email`, `password`, `mobileno`, `role`) VALUES
('admin', 'admin123@gmail.com', '$2y$10$dEIlhgggcRz8OQ1DAj2VreM8L0mdcPQu8Yr6DGOZnLZTyOpQ7BNVy', '7990725260', 'SUPER ADMIN'),
('neel_patel_26_01', 'janjrukiyaneel26121006@gmail.com', '$2y$10$GqI.SaDlteqF3Fb2zghEuecBvCXVFMDLJdmvBMgx69vZqjHEUxkom', '', 'ADMIN'),
('Nil_26', 'janjrukiyaneel26@gmail.com', '$2y$10$/d6vUCHqjIfXKwtyO.isr.kgo6.M7pAIMBSQH/gMICdL88B9NFPqS', '9927732658', 'ADMIN');

-- --------------------------------------------------------

--
-- Table structure for table `coaches`
--

CREATE TABLE `coaches` (
  `coach_short_name` varchar(10) NOT NULL,
  `coach_full_name` varchar(20) NOT NULL,
  `coach_sign` varchar(5) NOT NULL,
  `price` float NOT NULL,
  `compartment` int(11) DEFAULT 0,
  `rightside` int(11) DEFAULT 0,
  `leftside` int(11) DEFAULT 0,
  `coach_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaches`
--

INSERT INTO `coaches` (`coach_short_name`, `coach_full_name`, `coach_sign`, `price`, `compartment`, `rightside`, `leftside`, `coach_type`) VALUES
('1A', 'FIRST CLASS', 'H', 4.92, 10, 0, 2, 'SLEEPER'),
('2A', 'SECOND CLASS', 'A', 2.9, 10, 2, 4, 'SLEEPER'),
('3A', 'THIRD CLASS', 'B', 2.2, 10, 2, 6, 'SLEEPER'),
('CC', 'Chair Class', 'C', 1, 10, 4, 4, 'Seating'),
('SL', 'SLEEPER', 'S', 0.8, 10, 2, 6, 'SLEEPER');

-- --------------------------------------------------------

--
-- Table structure for table `passenger`
--

CREATE TABLE `passenger` (
  `sno` int(11) NOT NULL,
  `PNR` int(11) NOT NULL,
  `p_name` varchar(30) NOT NULL,
  `train_no` int(11) NOT NULL,
  `from_s_no` int(11) NOT NULL,
  `to_s_no` int(11) NOT NULL,
  `train_depa_date` date NOT NULL,
  `coach_type` varchar(15) NOT NULL,
  `coach_no` varchar(5) NOT NULL,
  `seat_no` int(11) NOT NULL,
  `seat_type` varchar(10) NOT NULL,
  `price` float NOT NULL,
  `status` varchar(15) NOT NULL,
  `mobileno` varchar(10) NOT NULL,
  `email` varchar(40) NOT NULL,
  `username` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passenger`
--

INSERT INTO `passenger` (`sno`, `PNR`, `p_name`, `train_no`, `from_s_no`, `to_s_no`, `train_depa_date`, `coach_type`, `coach_no`, `seat_no`, `seat_type`, `price`, `status`, `mobileno`, `email`, `username`) VALUES
(95, 1, 'Nil', 19217, 14, 18, '2025-03-01', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(96, 1, 'Nil', 19217, 14, 18, '2025-03-01', 'SL', 'S1', 2, 'Middle', 51.2, 'Cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(97, 1, 'Nil', 19217, 14, 18, '2025-03-01', 'SL', 'S1', 4, 'Lower', 51.2, 'Cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(98, 1, 'Nil', 19217, 14, 18, '2025-03-01', 'SL', 'S1', 5, 'Middle', 51.2, 'Cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(99, 1, 'Nil', 19217, 14, 18, '2025-03-01', 'SL', 'S1', 6, 'Upper', 51.2, 'Cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(100, 2, 'Nil', 19217, 31, 32, '2025-03-01', 'SL', 'S1', 1, 'Lower', 28.8, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(101, 3, 'Nil', 19217, 25, 31, '2025-03-01', 'SL', 'S1', 1, 'Lower', 90.4, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(102, 4, 'Nil', 19217, 18, 25, '2025-03-04', 'SL', 'S1', 1, 'Lower', 197.6, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(103, 5, 'Happy', 19217, 14, 32, '2025-03-12', 'SL', 'S1', 1, 'Lower', 368, 'Confirmed', '9327732658', 'janjrukiyaneel931@gmail.com', 'Nil_Janjrukiya'),
(105, 6, 'Happy', 19217, 9, 32, '2025-03-12', 'SL', 'S1', 2, 'Middle', 500.8, 'Confirmed', '9327732658', 'janjrukiyahappy12@gmail.com', 'happy_12'),
(106, 7, 'Nil', 19217, 14, 32, '2025-03-11', 'SL', 'S1', 1, 'Lower', 368, 'Confirmed', '7990', '', 'Nil_Janjrukiya'),
(107, 8, 'Nil', 19217, 14, 18, '2025-03-14', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '7990725260', '23it406@bvmengineering.ac.in', 'Nil_Janjrukiya'),
(108, 9, 'Happy', 19217, 14, 18, '2025-03-14', 'SL', 'S1', 2, 'Middle', 51.2, 'Confirmed', '7990725260', '23it406@bvmengineering.ac.in', 'Nil_Janjrukiya'),
(109, 10, 'Nil', 19217, 14, 18, '2025-03-18', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '7990725260', '23it406@bvmengineering.ac.in', 'Nil_Janjrukiya'),
(110, 11, 'Nil', 19217, 14, 25, '2025-03-18', 'SL', 'S1', 2, 'Middle', 248.8, 'Confirmed', '7990725260', '23it406@bvmengineering.ac.in', 'Nil_Janjrukiya'),
(111, 12, 'Nil', 19217, 14, 18, '2025-03-28', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(112, 13, 'Shivam', 22924, 7, 8, '2025-03-30', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '1234567891', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(114, 15, 'Nil', 19217, 14, 18, '2025-04-03', 'SL', 'S1', 1, 'Middle', 51.2, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(115, 16, 'Nil', 19217, 14, 18, '2025-04-03', '2A', 'A1', 1, 'Lower', 185.6, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_bvm'),
(116, 17, 'Nil', 22924, 7, 8, '2025-04-06', '2A', 'A1', 8, 'Upper', 185.6, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(117, 18, 'Nil', 22924, 7, 8, '2025-04-11', 'SL', 'S1', 9, 'Lower', 51.2, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(118, 19, 'Nil', 22924, 7, 8, '2025-04-11', 'SL', 'S1', 10, 'Middle', 51.2, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(119, 20, 'Nil', 19217, 14, 18, '2025-04-07', 'SL', 'S1', 1, 'Lower', 51.2, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(120, 21, 'Nil', 19217, 14, 18, '2025-04-06', 'SL', 'S1', 1, 'Lower', 51.2, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(121, 21, 'nil', 19217, 14, 18, '2025-04-06', 'SL', 'S1', 2, 'Middle', 51.2, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(122, 21, 'Nil', 19217, 14, 18, '2025-04-06', 'SL', 'S1', 3, 'Upper', 51.2, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(123, 22, 'Nil', 12345, 1, 4, '2025-04-12', 'SL', 'S1', 1, 'Lower', 160, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(124, 22, 'Nil', 12345, 1, 4, '2025-04-12', 'SL', 'S1', 2, 'Middle', 160, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(125, 23, 'Nil', 19217, 25, 34, '2025-04-11', 'SL', 'S1', 1, 'Lower', 156, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(126, 24, 'Shivam', 19217, 14, 31, '2025-04-08', '1A', 'H1', 1, 'Lower', 2086.08, 'cancelled', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'civil'),
(127, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 1, 'Lower', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(128, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 2, 'Upper', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(129, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 3, 'Lower', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(130, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 4, 'Upper', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(131, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 5, 'Lower', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya'),
(132, 25, 'Nil', 19217, 25, 32, '2025-04-09', '1A', 'H1', 6, 'Upper', 733.08, 'Confirmed', '7990725260', 'janjrukiyaneel2612006@gmail.com', 'Nil_Janjrukiya');

-- --------------------------------------------------------

--
-- Table structure for table `station_details`
--

CREATE TABLE `station_details` (
  `short_name` varchar(15) NOT NULL,
  `station_name` varchar(50) NOT NULL,
  `state` varchar(20) NOT NULL,
  `pincode` char(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `station_details`
--

INSERT INTO `station_details` (`short_name`, `station_name`, `state`, `pincode`) VALUES
('ADI', 'Ahmedabad Jn', 'Gujarat', '380002'),
('AKV', 'Ankleshwar Jn', 'Gujarat', '393001'),
('ANND', 'Anand Junction', 'Gujarat', '388001'),
('BDTS', 'Mumbai Bandra Trm', 'Maharashtra', '400051'),
('BH', 'Bharuch Jn', 'Gujarat', '392012'),
('BIM', 'Bilimora Jn', 'Gujarat', '396321'),
('BKNG', 'Bhakti Nagar', 'Gujarat', '360002'),
('BL', 'Valsad', 'Gujarat', '396001'),
('BRC', 'Vadodara Jn', 'Gujarat', '390005'),
('BVI', 'Borivali', 'Maharashtra', '400091'),
('CLDY', 'Chandlodiya', 'Gujarat', '380061'),
('DRD', 'Dahanu Road', 'Maharashtra', '401601'),
('GDL', 'Gondal', 'Gujarat', '360311'),
('HAPA', 'Hapa', 'Gujarat', '361120'),
('JAM', 'Jamnagar', 'Gujarat', '361008'),
('JLR', 'Jetalsar Jn', 'Gujarat', '360360'),
('JND', 'Junagadh Jn', 'Gujarat', '362001'),
('KSB', 'Kosamba Jn', 'Gujarat', '394120'),
('KSD', 'Keshod', 'Gujarat', '362220'),
('MAN', 'Maninagar', 'Gujarat', '380008'),
('MHD', 'Mahemdavad Kheda Road', 'Gujarat', '387130'),
('MLHA', 'Maliya Hatina', 'Gujarat', '362245'),
('MOL', 'Muli Road', 'Gujarat', '363510'),
('ND', 'Nadiad Jn', 'Gujarat', '387002'),
('NUD', 'Navagadh', 'Gujarat', '360375'),
('NVS', 'Navsari', 'Gujarat', '396445'),
('PLG', 'Palghar', 'Maharashtra', '401404'),
('RJT', 'Rajkot Jn', 'Gujarat', '360001'),
('ST', 'Surat', 'Gujarat', '395001'),
('SUNR', 'Surendranagar Jn', 'Gujarat', '363001'),
('THAN', 'Than', 'Gujarat', '363530'),
('VAPI', 'Vapi', 'Gujarat', '396191'),
('VG', 'Viramgam Jn', 'Gujarat', '382150'),
('VRL', 'Veraval Jn', 'Gujarat', '362265'),
('VRR', 'Virpur', 'Gujarat', '360380'),
('WKR', 'Wankaner Jn', 'Gujarat', '363621');

-- --------------------------------------------------------

--
-- Table structure for table `train_days`
--

CREATE TABLE `train_days` (
  `train_id` int(11) NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_days`
--

INSERT INTO `train_days` (`train_id`, `day`) VALUES
(12345, 'Saturday'),
(12345, 'Sunday'),
(19217, 'Monday'),
(19217, 'Tuesday'),
(19217, 'Wednesday'),
(19217, 'Thursday'),
(19217, 'Friday'),
(19217, 'Saturday'),
(19217, 'Sunday'),
(22924, 'Tuesday'),
(22924, 'Friday'),
(22924, 'Sunday');

-- --------------------------------------------------------

--
-- Table structure for table `train_details`
--

CREATE TABLE `train_details` (
  `t_no` int(11) NOT NULL,
  `t_name` varchar(50) NOT NULL,
  `type` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_details`
--

INSERT INTO `train_details` (`t_no`, `t_name`, `type`) VALUES
(12345, 'Rajkot Veravel SF', 1),
(19217, 'Saurashtra Janta Express', 1),
(22924, 'Bandra Terminus Humsafar Express', 1);

-- --------------------------------------------------------

--
-- Table structure for table `train_timing`
--

CREATE TABLE `train_timing` (
  `train_no` int(11) NOT NULL,
  `station_short_name` varchar(15) NOT NULL,
  `station_no` int(11) NOT NULL,
  `distance` int(11) NOT NULL,
  `arrival_time` time DEFAULT NULL,
  `departure_time` time DEFAULT NULL,
  `day_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_timing`
--

INSERT INTO `train_timing` (`train_no`, `station_short_name`, `station_no`, `distance`, `arrival_time`, `departure_time`, `day_no`) VALUES
(12345, 'JND', 2, 120, '08:00:00', '08:05:00', 1),
(12345, 'KSD', 3, 160, '09:00:00', '09:05:00', 1),
(12345, 'RJT', 1, 0, '06:00:00', '06:05:00', 1),
(12345, 'VRL', 4, 200, '10:00:00', '10:05:00', 1),
(19217, 'ADI', 18, 481, '22:10:00', '22:15:00', 1),
(19217, 'AKV', 11, 301, '18:45:00', '18:47:00', 1),
(19217, 'ANND', 14, 417, '20:50:00', '20:52:00', 1),
(19217, 'BDTS', 1, 0, '00:00:00', '13:40:00', 1),
(19217, 'BH', 12, 311, '19:00:00', '19:02:00', 1),
(19217, 'BIM', 7, 201, '16:46:00', '16:48:00', 1),
(19217, 'BKNG', 26, 734, '03:01:00', '03:03:00', 2),
(19217, 'BL', 6, 183, '16:31:00', '16:33:00', 1),
(19217, 'BRC', 13, 381, '20:12:00', '20:17:00', 1),
(19217, 'BVI', 2, 18, '14:02:00', '14:05:00', 1),
(19217, 'CLDY', 19, 492, '22:41:00', '22:43:00', 1),
(19217, 'DRD', 4, 108, '15:24:00', '15:26:00', 1),
(19217, 'GDL', 27, 769, '03:36:00', '03:38:00', 2),
(19217, 'JLR', 30, 810, '04:41:00', '04:43:00', 2),
(19217, 'JND', 31, 841, '04:41:00', '04:43:00', 2),
(19217, 'KSB', 10, 283, '18:08:00', '18:10:00', 1),
(19217, 'KSD', 32, 877, '05:07:00', '05:08:00', 2),
(19217, 'MAN', 17, 478, '21:52:00', '21:54:00', 1),
(19217, 'MHD', 16, 453, '21:23:00', '21:25:00', 1),
(19217, 'MLHA', 33, 893, '05:27:00', '05:28:00', 2),
(19217, 'MOL', 22, 634, '00:59:00', '01:00:00', 2),
(19217, 'ND', 15, 435, '21:07:00', '21:09:00', 1),
(19217, 'NUD', 29, 799, '04:04:00', '04:05:00', 2),
(19217, 'NVS', 8, 222, '17:04:00', '17:06:00', 1),
(19217, 'PLG', 3, 75, '15:00:00', '15:02:00', 1),
(19217, 'RJT', 25, 728, '02:32:00', '02:37:00', 2),
(19217, 'ST', 9, 251, '17:42:00', '17:45:00', 1),
(19217, 'SUNR', 21, 612, '00:39:00', '00:41:00', 2),
(19217, 'THAN', 23, 660, '01:18:00', '01:20:00', 2),
(19217, 'VAPI', 5, 156, '16:06:00', '16:08:00', 1),
(19217, 'VG', 20, 546, '23:28:00', '23:30:00', 1),
(19217, 'VRL', 34, 923, '06:35:00', '00:00:00', 2),
(19217, 'VRR', 28, 786, '03:51:00', '03:52:00', 2),
(19217, 'WKR', 24, 686, '01:44:00', '01:46:00', 2),
(22924, 'ADI', 7, 331, '01:45:00', '01:50:00', 2),
(22924, 'ANND', 8, 395, '02:54:00', '02:56:00', 2),
(22924, 'BDTS', 14, 812, '09:30:00', '09:30:00', 2),
(22924, 'BH', 10, 501, '04:18:00', '04:20:00', 2),
(22924, 'BRC', 9, 431, '03:28:00', '03:33:00', 2),
(22924, 'BVI', 13, 794, '08:39:00', '08:43:00', 2),
(22924, 'HAPA', 2, 8, '20:29:00', '20:31:00', 1),
(22924, 'JAM', 1, 0, '20:15:00', '20:15:00', 1),
(22924, 'RJT', 3, 84, '21:40:00', '21:45:00', 1),
(22924, 'ST', 11, 561, '05:25:00', '05:30:00', 2),
(22924, 'SUNR', 5, 200, '23:21:00', '23:23:00', 1),
(22924, 'VAPI', 12, 656, '06:56:00', '06:58:00', 2),
(22924, 'VG', 6, 266, '00:35:00', '00:37:00', 2),
(22924, 'WKR', 4, 126, '22:23:00', '22:25:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `train_type`
--

CREATE TABLE `train_type` (
  `type_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `full_name` varchar(20) NOT NULL,
  `SL` int(11) NOT NULL,
  `1A` int(11) NOT NULL,
  `2A` int(11) NOT NULL,
  `3A` int(11) NOT NULL,
  `CC` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `train_type`
--

INSERT INTO `train_type` (`type_id`, `name`, `full_name`, `SL`, `1A`, `2A`, `3A`, `CC`) VALUES
(1, 'SF', 'SUPER FAST', 9, 1, 6, 7, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `sno` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobileno` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`sno`, `username`, `fullname`, `email`, `mobileno`, `password`) VALUES
(30, 'Nil_Janjrukiya', 'Nil Janjrukiya', 'janjrukiyaneel2612006@gmail.com', '7990725260', '$2y$10$oIRO0exIl9F0DpobzlVrA.kEh/G0X1OLo7bE.OmlrzwkX3Fhu3hC2'),
(58, 'Nil_26', 'Nil', '23it406@bvmengineering.ac.in', '7990725261', '$2y$10$3zsfMIY2XX2cudDpGqLyD.otf27NkT6TSkDY90tOtxysTWoIgh1R6'),
(59, 'neel_patel_26_0', 'Nil Janjrukiya', 'janjrukiyanil26@gmail.com', '9327732658', '$2y$10$Qp/5bWN31AcW3AaYMM49k.9kGIfcH1YsNXc/PqSF99oeTObz/A3AG'),
(60, 'civil', 'shivam', '23ce100@bvmengineering.ac.in', '1234567891', '$2y$10$S.oXXGpfsZt/nyiUbni69.e1s9/OLhHLc8RAI39wDOS19Qi8BbfvO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobileno` (`mobileno`);

--
-- Indexes for table `coaches`
--
ALTER TABLE `coaches`
  ADD PRIMARY KEY (`coach_short_name`),
  ADD UNIQUE KEY `coach_full_name` (`coach_full_name`),
  ADD UNIQUE KEY `coach_sign` (`coach_sign`);

--
-- Indexes for table `passenger`
--
ALTER TABLE `passenger`
  ADD PRIMARY KEY (`sno`),
  ADD KEY `fk_pass_train_no` (`train_no`);

--
-- Indexes for table `station_details`
--
ALTER TABLE `station_details`
  ADD PRIMARY KEY (`short_name`),
  ADD UNIQUE KEY `station_name` (`station_name`);

--
-- Indexes for table `train_days`
--
ALTER TABLE `train_days`
  ADD PRIMARY KEY (`train_id`,`day`);

--
-- Indexes for table `train_details`
--
ALTER TABLE `train_details`
  ADD PRIMARY KEY (`t_no`),
  ADD UNIQUE KEY `t_name` (`t_name`),
  ADD KEY `fk_type` (`type`);

--
-- Indexes for table `train_timing`
--
ALTER TABLE `train_timing`
  ADD PRIMARY KEY (`train_no`,`station_short_name`),
  ADD KEY `fk_station_short_name` (`station_short_name`);

--
-- Indexes for table `train_type`
--
ALTER TABLE `train_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`sno`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobileno` (`mobileno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `passenger`
--
ALTER TABLE `passenger`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `train_type`
--
ALTER TABLE `train_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `passenger`
--
ALTER TABLE `passenger`
  ADD CONSTRAINT `fk_pass_train_no` FOREIGN KEY (`train_no`) REFERENCES `train_details` (`t_no`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `train_days`
--
ALTER TABLE `train_days`
  ADD CONSTRAINT `fk_train_no` FOREIGN KEY (`train_id`) REFERENCES `train_details` (`t_no`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `train_details`
--
ALTER TABLE `train_details`
  ADD CONSTRAINT `fk_type` FOREIGN KEY (`type`) REFERENCES `train_type` (`type_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `train_timing`
--
ALTER TABLE `train_timing`
  ADD CONSTRAINT `fk_station_short_name` FOREIGN KEY (`station_short_name`) REFERENCES `station_details` (`short_name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_train_no_time` FOREIGN KEY (`train_no`) REFERENCES `train_details` (`t_no`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
