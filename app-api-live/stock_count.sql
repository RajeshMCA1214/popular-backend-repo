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
-- Table structure for table `stock_count`
--

CREATE TABLE IF NOT EXISTS `stock_count` (
  `slno` int(11) NOT NULL AUTO_INCREMENT,
  `sheet_no` int(11) NOT NULL,
  `part_no` varchar(255) NOT NULL,
  `rack_no` varchar(255) NOT NULL,
  `stock_qty` int(11) NOT NULL,
  `mrp` decimal(9,2) NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `helper` text NOT NULL,
  `confirm_status` tinyint(4) NOT NULL COMMENT '1-confirn,0-notconfirm',
  `date` datetime NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`slno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=67 ;

--
-- Dumping data for table `stock_count`
--

INSERT INTO `stock_count` (`slno`, `sheet_no`, `part_no`, `rack_no`, `stock_qty`, `mrp`, `employee_code`, `helper`, `confirm_status`, `date`, `r_timestamp`) VALUES
(65, 1, '61200K0VAJ0ZE', 'TUYGUB6', 2538, '6868.00', '45', '', 0, '2026-03-30 12:56:40', '2026-03-30 12:56:40'),
(66, 1, '61100K0ND00ZM', 'TUFT5', 5525, '525.00', '45', '', 0, '2026-03-30 12:56:54', '2026-03-30 12:56:54');
