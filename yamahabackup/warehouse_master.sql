-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 04, 2026 at 07:27 AM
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
-- Table structure for table `warehouse_master`
--

CREATE TABLE IF NOT EXISTS `warehouse_master` (
  `warehouse_id` int(11) NOT NULL AUTO_INCREMENT,
  `warehouse_code` varchar(25) NOT NULL,
  `warehouse_name` varchar(55) NOT NULL,
  `company_id` varchar(11) NOT NULL,
  `comp_code` varchar(20) NOT NULL,
  `bill_type` varchar(20) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `phone2` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `area` varchar(25) NOT NULL,
  `zone` varchar(50) NOT NULL,
  `city` varchar(25) NOT NULL,
  `state` varchar(55) NOT NULL,
  `mail_id` varchar(55) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `gst_no` varchar(55) NOT NULL,
  `pan_no` varchar(55) NOT NULL,
  `pickRule` varchar(25) NOT NULL,
  `created_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` varchar(25) NOT NULL,
  `updated_by` varchar(150) NOT NULL,
  `record_status` tinyint(4) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  PRIMARY KEY (`warehouse_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `warehouse_master`
--

INSERT INTO `warehouse_master` (`warehouse_id`, `warehouse_code`, `warehouse_name`, `company_id`, `comp_code`, `bill_type`, `phone`, `phone2`, `address`, `area`, `zone`, `city`, `state`, `mail_id`, `pincode`, `gst_no`, `pan_no`, `pickRule`, `created_datetime`, `created_by`, `updated_by`, `record_status`, `isActive`) VALUES
(1, '', 'ROYAL', '1', 'MOTO', 'ROYL', '0', '', '', 'MADHAVARAM', '0', 'CHENNAI', 'TAMIL NADU', '', '0', '', 'NA', '', '2023-11-30 18:10:00', 'Suresh', 'Suresh', 1, 1),
(2, '', 'PIAGGO', '2', ' PIAGGO', ' PIAG', '', '', '', 'MADHAVARAM,', '', 'CHENNAI', 'TAMIL NADU', '', '', '', '', '', '2023-11-30 18:10:16', '', '', 1, 1);
