-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 04, 2026 at 07:28 AM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `popular_yamaha`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE IF NOT EXISTS `user_master` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT '1',
  `warehouse_id` int(11) NOT NULL DEFAULT '1',
  `comp_code` varchar(20) NOT NULL DEFAULT 'MOTO',
  `bill_type` varchar(20) NOT NULL DEFAULT 'YAMA',
  `employee_code` varchar(25) NOT NULL,
  `username` varchar(50) NOT NULL,
  `user_group` varchar(255) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `mobile_no` varchar(15) NOT NULL,
  `password` varchar(20) NOT NULL,
  `created_by` varchar(250) NOT NULL,
  `updated_by` varchar(250) NOT NULL,
  `user_image` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `login_status` varchar(11) NOT NULL DEFAULT 'inactive',
  `record_status` tinyint(4) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=96 ;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`user_id`, `company_id`, `warehouse_id`, `comp_code`, `bill_type`, `employee_code`, `username`, `user_group`, `designation`, `email_id`, `mobile_no`, `password`, `created_by`, `updated_by`, `user_image`, `timestamp`, `login_status`, `record_status`) VALUES
(1, 1, 1, 'MOTO', 'YAMA', 'P10001', 'Suresh', 'Super Admin', 'Administrator', 'suresh@popular.com', '9500051119', '456123', 'Suresh', 'Suresh', '', '2024-08-14 11:31:05', 'inactive', 1),
(2, 1, 1, 'MOTO', 'YAMA', 'PMC0098', 'KANNAN', 'Picker', 'Picker', 'USER@popular.com', '1234567890', '071225', 'Suresh', '', '', '2026-02-26 12:38:08', 'inactive', 1),
(3, 1, 1, 'MOTO', 'YAMA', 'PMC0104', 'BALAJI.P', 'Supervisor', 'Supervisor', 'balaji@popular.com', '9840689510', '123456', 'Suresh', '', '', '2024-02-06 13:41:18', 'inactive', 1),
(72, 1, 1, 'MOTO', 'YAMA', 'PMC0093', 'A.MANIKANDAN', 'Picker', 'Picker', 'mani@gmail.com', '9840689510', '654321', 'Suresh', '', '', '2026-03-04 09:51:05', 'active', 1),
(73, 1, 1, 'MOTO', 'YAMA', 'PMC0382', 'DEEPIKA', 'Picker', 'Picker', 'user@popular.com', '1234567890', '123', 'Suresh', '', '', '2026-02-27 13:53:37', 'inactive', 1),
(74, 1, 1, 'MOTO', 'YAMA', 'PMC0369', 'PAVITHRA', 'picker', 'Picker', 'user@popular.com', '1234567890', '123', 'Suresh', '', '', '2026-03-04 11:15:05', 'active', 1),
(71, 1, 1, 'MOTO', 'YAMA', 'PMC0263', 'ROJA', 'Picker', 'PICKER', 'roja@popular.com', '9840689510', '123', 'DINESH ( IT )', 'DINESH', '', '2026-03-02 10:02:31', 'active', 1),
(77, 1, 1, 'MOTO', 'YAMA', 'PMC0268', 'S PURUSHOTHAMAN', 'Picker', 'PICKER', 'purushothaman@popular.com', '9840689510', '123456', 'Suresh', '', '', '2025-05-26 14:39:33', 'inactive', 1),
(78, 1, 1, 'MOTO', 'YAMA', 'PMC0235', 'M ARUN', 'Picker', 'PICKER', 'arun@popular.com', '9840689510', '123456', 'Suresh', '', '', '2026-02-25 17:33:48', 'inactive', 1),
(79, 1, 1, 'MOTO', 'YAMA', 'PMC0006', 'DINESH KUMAR A', 'Picker', 'Picker', 'dinesh@popular.com', '9840689510', '123456', 'Suresh', '', '', '2026-02-19 12:33:32', 'inactive', 1),
(70, 1, 1, 'MOTO', 'YAMA', 'PMC0262', 'G.SANDHYA', 'Picker', 'Picker', 'sandhya@gmail.com', '9840689510', '123456', 'Suresh', '', '', '2026-02-24 14:55:13', 'inactive', 1),
(85, 1, 1, 'MOTO', 'YAMA', 'NAPS0028', 'ABDHULA', 'Picker', 'Picker', 'abdhula@popular.com', '9840689510', '123456', 'DINESH ( IT )', 'DINESH', '', '2025-07-01 10:25:45', 'inactive', 1),
(82, 1, 1, 'MOTO', 'YAMA', 'PMC0138', 'DEEPAK P', 'Picker', 'PICKER', 'deepak@popular.com', '9840689510', '123456', 'DINESH ( IT )', 'DINESH', '', '2026-03-04 09:43:37', 'inactive', 1),
(83, 1, 1, 'MOTO', 'YAMA', 'PMC0309', 'MANIMEGALAI', 'Picker', 'Picker', 'manimegalai@popular.com', '9840689510', '123456', 'DINESH ( IT )', 'DINESH', '', '2026-03-03 12:05:19', 'active', 1),
(86, 1, 1, 'MOTO', 'YAMA', 'PMC0099', 'MANIVASU', 'PICKER', 'PICKER', 'MANI@POPULAR.COM', '9840689510', '123456', 'DINESH ( IT )', 'DINESH', '', '2025-03-31 10:59:18', 'inactive', 1),
(88, 1, 1, 'MOTO', 'YAMA', 'PMC0319', 'MARY', 'PICKER', 'PICKER', 'mary@popular.com', '9840689510', '123456', 'DINESH ( IT )', 'DINESH', '', '2026-03-03 18:24:34', 'inactive', 1),
(89, 1, 1, 'MOTO', 'YAMA', 'PMC0329', 'V.GANGA', 'PICKER', 'PICKER', 'GANGA@POPULAR.COM', '9840689510', '123456', 'BALAJI', 'BALAJI', '', '2026-02-26 18:27:53', 'active', 1),
(90, 1, 1, 'MOTO', 'YAMA', 'PMC0323', 'I.JENITTA', 'PICKER', 'PICKER', 'JENNY@POPULAR.COM', '9840689510', '123456', 'BALAJI', 'BALAJI', '', '2026-03-03 09:47:17', 'inactive', 1),
(80, 1, 1, 'MOTO', 'YAMA', 'PMC0109', 'DHARANI RAJA D', 'Picker', 'Picker', 'dharani@popular.com', '9840689510', '123', 'DINESH ( IT )', 'DINESH', '', '2025-12-16 16:59:31', 'inactive', 1),
(95, 1, 1, 'MOTO', 'YAMA', 'PMC0337', 'MALIGA', 'Picker', 'Picker', 'user@popular.com', '6382091233', '123', 'Suresh', 'DINESH', '', '2026-03-02 09:33:14', 'active', 1),
(92, 1, 1, 'MOTO', 'YAMA', 'PMC0335', 'JAYANTHI.A', 'PICKER', 'PICKER', 'JAYANTHI@POPULAR.COM', '9840689510', '123456', 'BALAJI', 'BALAJI', '', '2026-02-27 14:18:35', 'active', 1),
(93, 1, 1, 'MOTO', 'YAMA', 'PMC0332', 'T.BUVANESHWARI', 'PICKER', 'PICKER', 'BUVANESHWARI@POPULAR.COM', '9840689510', '123456', 'BALAJI', 'BALAJI', '', '2026-03-03 14:11:53', 'active', 1),
(94, 1, 1, 'MOTO', 'YAMA', 'PMC0359', 'MEENA.M', 'PICKER', 'PICKER', 'MEENA@POPULAR.COM', '9840689510', '123456', 'BALAJI', 'BALAJI', '', '2026-03-03 12:35:17', 'inactive', 1);
