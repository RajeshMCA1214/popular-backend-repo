-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 30, 2026 at 09:08 AM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `popular_honda`
--

-- --------------------------------------------------------

--
-- Table structure for table `sheet_master`
--

CREATE TABLE IF NOT EXISTS `sheet_master` (
  `slno` int(11) NOT NULL AUTO_INCREMENT,
  `sheet_no` int(11) NOT NULL,
  `no_of_item` int(11) NOT NULL,
  `max_of_item_limite` int(11) NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `helper` varchar(255) NOT NULL,
  `confirm_status` tinyint(4) NOT NULL,
  `date` datetime NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`slno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `sheet_master`
--

INSERT INTO `sheet_master` (`slno`, `sheet_no`, `no_of_item`, `max_of_item_limite`, `employee_code`, `helper`, `confirm_status`, `date`, `r_timestamp`) VALUES
(1, 1, 1, 0, '45', '', 0, '2026-03-28 16:06:06', '2026-03-28 16:06:06'),
(4, 2, 0, 0, '40', '', 0, '2026-03-28 18:48:26', '2026-03-28 18:48:26');
