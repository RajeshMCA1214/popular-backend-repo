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
-- Table structure for table `company_master`
--

CREATE TABLE IF NOT EXISTS `company_master` (
  `company_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_code` varchar(25) NOT NULL,
  `bill_type` varchar(20) NOT NULL,
  `company_name` varchar(55) NOT NULL,
  `warehouse_limit` int(5) NOT NULL,
  `user_limit` int(5) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `phone2` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `area` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` int(6) NOT NULL,
  `state` varchar(50) NOT NULL,
  `zone` varchar(50) NOT NULL,
  `mail_id` varchar(100) NOT NULL,
  `gst_no` varchar(25) NOT NULL,
  `pan_no` varchar(25) NOT NULL,
  `created_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` varchar(25) NOT NULL,
  `updated_by` varchar(250) NOT NULL,
  `company_logo` varchar(55) NOT NULL,
  `isActive` tinyint(4) NOT NULL DEFAULT '1',
  `record_status` tinyint(4) NOT NULL,
  PRIMARY KEY (`company_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `company_master`
--

INSERT INTO `company_master` (`company_id`, `company_code`, `bill_type`, `company_name`, `warehouse_limit`, `user_limit`, `phone`, `phone2`, `address`, `area`, `city`, `pincode`, `state`, `zone`, `mail_id`, `gst_no`, `pan_no`, `created_datetime`, `created_by`, `updated_by`, `company_logo`, `isActive`, `record_status`) VALUES
(1, 'MOTO', 'YAMA', 'YAMAHA', 0, 0, '', '', 'MADHAVARAM', 'MADHAVARAM,', 'Chennai', 602105, 'Tamil Nadu', 'South', 'royal@popular.com', '', 'NA', '2023-03-08 08:40:44', 'Super Admin', 'Suresh', '', 1, 1);
