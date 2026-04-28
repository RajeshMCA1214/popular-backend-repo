-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 04, 2026 at 07:31 AM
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
-- Table structure for table `floor_master`
--

CREATE TABLE IF NOT EXISTS `floor_master` (
  `sl_no` bigint(20) NOT NULL AUTO_INCREMENT,
  `floor_location` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`sl_no`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `floor_master`
--

INSERT INTO `floor_master` (`sl_no`, `floor_location`, `status`, `r_timestamp`) VALUES
(1, 'A', 1, '2023-11-21 10:01:36'),
(2, 'B', 1, '2023-11-21 10:01:36'),
(3, 'C', 1, '2023-11-21 10:01:56'),
(4, 'D', 1, '2023-11-21 10:01:56');
