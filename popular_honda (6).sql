-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 28, 2026 at 09:38 AM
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
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

-- --------------------------------------------------------

--
-- Table structure for table `group_mapping`
--

CREATE TABLE IF NOT EXISTS `group_mapping` (
  `group_mapping_id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(20) NOT NULL,
  `group_name` varchar(50) NOT NULL,
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`group_mapping_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=459 ;

-- --------------------------------------------------------

--
-- Table structure for table `group_master`
--

CREATE TABLE IF NOT EXISTS `group_master` (
  `group_id` int(11) NOT NULL AUTO_INCREMENT,
  `group_type` varchar(50) NOT NULL,
  `group_name` varchar(30) NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`group_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=20 ;

-- --------------------------------------------------------

--
-- Table structure for table `pallet_master`
--

CREATE TABLE IF NOT EXISTS `pallet_master` (
  `bin_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL,
  `supplier_customer_id` int(11) NOT NULL,
  `bin_type` varchar(255) NOT NULL,
  `bin_name` varchar(255) NOT NULL,
  `length` decimal(9,2) NOT NULL,
  `breadth` decimal(9,2) NOT NULL,
  `height` decimal(9,2) NOT NULL,
  `sqft` decimal(9,2) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `record_status` tinyint(4) NOT NULL,
  PRIMARY KEY (`bin_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=501 ;

-- --------------------------------------------------------

--
-- Table structure for table `picked_list_details`
--

CREATE TABLE IF NOT EXISTS `picked_list_details` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` varchar(50) NOT NULL,
  `partno` varchar(20) NOT NULL,
  `partname` varchar(255) NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `rack_qrcode` varchar(20) NOT NULL,
  `rackno` varchar(25) NOT NULL,
  `part_qrcode` varchar(255) DEFAULT NULL,
  `bin_qrcode` varchar(25) NOT NULL,
  `pick_qty` int(11) NOT NULL,
  `picked_qty` int(11) NOT NULL,
  `picked_rate` double(11,2) NOT NULL,
  `picked_total_amt` double(11,2) NOT NULL,
  `stockqty` varchar(25) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Confirmed',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `picked_date` date NOT NULL,
  `picked_time` time NOT NULL,
  PRIMARY KEY (`Slno`),
  KEY `pick_id` (`pick_id`),
  KEY `pick_id_2` (`pick_id`),
  KEY `partno` (`partno`),
  KEY `rate` (`rate`),
  KEY `pick_id_3` (`pick_id`),
  KEY `pick_id_4` (`pick_id`),
  KEY `partname` (`partname`),
  KEY `rate_2` (`rate`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=163 ;

-- --------------------------------------------------------

--
-- Table structure for table `picked_list_details2324`
--

CREATE TABLE IF NOT EXISTS `picked_list_details2324` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` varchar(50) NOT NULL,
  `partno` varchar(20) NOT NULL,
  `partname` varchar(255) NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `rack_qrcode` varchar(20) NOT NULL,
  `rackno` varchar(25) NOT NULL,
  `part_qrcode` varchar(255) DEFAULT NULL,
  `bin_qrcode` varchar(25) NOT NULL,
  `pick_qty` int(11) NOT NULL,
  `picked_qty` int(11) NOT NULL,
  `picked_rate` double(11,2) NOT NULL,
  `picked_total_amt` double(11,2) NOT NULL,
  `stockqty` varchar(25) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Confirmed',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `picked_date` date NOT NULL,
  `picked_time` time NOT NULL,
  PRIMARY KEY (`Slno`),
  KEY `pick_id` (`pick_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pick_list_details`
--

CREATE TABLE IF NOT EXISTS `pick_list_details` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` bigint(10) NOT NULL,
  `partno` varchar(20) NOT NULL,
  `partname` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `stockqty` int(11) NOT NULL,
  `temp_stockqty` int(11) NOT NULL DEFAULT '0',
  `rackno` varchar(20) NOT NULL,
  `repcode` varchar(10) NOT NULL,
  `pick_category` varchar(25) NOT NULL,
  `compulsory` int(11) NOT NULL,
  `picklisttime` varchar(10) NOT NULL,
  `telecaller` varchar(25) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Picked',
  `picked_qty` int(11) NOT NULL,
  `picked_rate` int(11) NOT NULL,
  `picked_total_amt` decimal(11,2) NOT NULL,
  `new_price_status` tinyint(4) NOT NULL DEFAULT '0',
  `shortage_qty` int(11) NOT NULL,
  `bin_qrcode` varchar(25) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `remarks` longtext NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `picked_date` date NOT NULL,
  `picked_time` time NOT NULL,
  PRIMARY KEY (`Slno`),
  KEY `pick_id` (`pick_id`),
  KEY `pick_category` (`pick_category`),
  KEY `pick_category_2` (`pick_category`),
  KEY `pick_category_3` (`pick_category`),
  KEY `pick_status` (`pick_status`),
  KEY `pick_id_2` (`pick_id`),
  KEY `pick_category_4` (`pick_category`),
  KEY `picked_qty` (`picked_qty`),
  KEY `picked_rate` (`picked_rate`),
  KEY `partno` (`partno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11682 ;

-- --------------------------------------------------------

--
-- Table structure for table `pick_list_details2324`
--

CREATE TABLE IF NOT EXISTS `pick_list_details2324` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` bigint(10) NOT NULL,
  `partno` varchar(20) NOT NULL,
  `partname` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `stockqty` int(11) NOT NULL,
  `rackno` varchar(20) NOT NULL,
  `repcode` varchar(10) NOT NULL,
  `pick_category` varchar(25) NOT NULL,
  `compulsory` int(11) NOT NULL,
  `picklisttime` varchar(10) NOT NULL,
  `telecaller` varchar(25) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Picked',
  `picked_qty` int(11) NOT NULL,
  `picked_rate` int(11) NOT NULL,
  `picked_total_amt` decimal(11,2) NOT NULL,
  `new_price_status` tinyint(4) NOT NULL DEFAULT '0',
  `shortage_qty` int(11) NOT NULL,
  `bin_qrcode` varchar(25) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `remarks` longtext NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `picked_date` date NOT NULL,
  `picked_time` time NOT NULL,
  PRIMARY KEY (`Slno`),
  KEY `Slno` (`Slno`),
  KEY `Slno_2` (`Slno`),
  KEY `pick_id` (`pick_id`),
  KEY `pick_category` (`pick_category`),
  KEY `pick_id_2` (`pick_id`),
  KEY `pick_id_3` (`pick_id`),
  KEY `pick_category_2` (`pick_category`),
  KEY `pick_status` (`pick_status`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pick_list_master`
--

CREATE TABLE IF NOT EXISTS `pick_list_master` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` bigint(10) NOT NULL,
  `pick_date` date NOT NULL,
  `compcode` varchar(10) NOT NULL,
  `billtype` varchar(10) NOT NULL,
  `billno` int(10) NOT NULL,
  `billdate` date NOT NULL,
  `custcode` varchar(10) NOT NULL,
  `custname` varchar(100) NOT NULL,
  `repcode` varchar(10) NOT NULL,
  `pick_category` varchar(25) NOT NULL,
  `picklisttime` varchar(10) NOT NULL,
  `telecaller` varchar(25) NOT NULL,
  `total_item_count` int(11) NOT NULL,
  `pickitem_completed_qty` int(11) NOT NULL,
  `picked_rate` double(11,2) NOT NULL,
  `pickitem_pending_qty` int(11) NOT NULL,
  `total_amt` double(11,2) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Assigned',
  `total_bin_qr` varchar(255) NOT NULL,
  `floor_location` varchar(25) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `remarks` longtext NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `pick_assigned_status` tinyint(4) NOT NULL,
  `picker_emp_code` varchar(25) NOT NULL,
  `pick_assign_date` date NOT NULL,
  `pick_completed_date` date NOT NULL,
  `pick_assign_time` varchar(5) NOT NULL,
  `pick_completed_time` varchar(5) NOT NULL,
  `priority` varchar(11) NOT NULL DEFAULT 'NA',
  PRIMARY KEY (`Slno`),
  UNIQUE KEY `pick_id` (`pick_id`),
  UNIQUE KEY `pick_id_8` (`pick_id`),
  KEY `pick_id_2` (`pick_id`),
  KEY `pick_id_3` (`pick_id`),
  KEY `pick_id_4` (`pick_id`),
  KEY `pick_id_5` (`pick_id`),
  KEY `pick_id_6` (`pick_id`),
  KEY `pick_id_7` (`pick_id`),
  KEY `pick_id_9` (`pick_id`),
  KEY `Slno` (`Slno`),
  KEY `compcode` (`compcode`),
  KEY `billtype` (`billtype`),
  KEY `billno` (`billno`),
  KEY `billdate` (`billdate`),
  KEY `pick_id_10` (`pick_id`),
  KEY `compcode_2` (`compcode`),
  KEY `custcode` (`custcode`),
  KEY `billtype_2` (`billtype`),
  KEY `picked_rate` (`picked_rate`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=506 ;

-- --------------------------------------------------------

--
-- Table structure for table `pick_list_master2324`
--

CREATE TABLE IF NOT EXISTS `pick_list_master2324` (
  `Slno` int(11) NOT NULL AUTO_INCREMENT,
  `pick_id` bigint(10) NOT NULL,
  `pick_date` date NOT NULL,
  `compcode` varchar(10) NOT NULL,
  `billtype` varchar(10) NOT NULL,
  `billno` int(10) NOT NULL,
  `billdate` date NOT NULL,
  `custcode` varchar(10) NOT NULL,
  `custname` varchar(100) NOT NULL,
  `repcode` varchar(10) NOT NULL,
  `pick_category` varchar(25) NOT NULL,
  `picklisttime` varchar(10) NOT NULL,
  `telecaller` varchar(25) NOT NULL,
  `total_item_count` int(11) NOT NULL,
  `pickitem_completed_qty` int(11) NOT NULL,
  `picked_rate` double(11,2) NOT NULL,
  `pickitem_pending_qty` int(11) NOT NULL,
  `total_amt` double(11,2) NOT NULL,
  `pick_status` varchar(25) NOT NULL DEFAULT 'Not Assigned',
  `total_bin_qr` varchar(255) NOT NULL,
  `floor_location` varchar(25) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `remarks` longtext NOT NULL,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  `pick_assigned_status` tinyint(4) NOT NULL,
  `picker_emp_code` varchar(25) NOT NULL,
  `pick_assign_date` date NOT NULL,
  `pick_completed_date` date NOT NULL,
  `pick_assign_time` varchar(5) NOT NULL,
  `pick_completed_time` varchar(5) NOT NULL,
  `priority` varchar(11) NOT NULL DEFAULT 'NA',
  PRIMARY KEY (`Slno`),
  UNIQUE KEY `pick_id` (`pick_id`),
  UNIQUE KEY `pick_id_8` (`pick_id`),
  KEY `pick_id_2` (`pick_id`),
  KEY `pick_id_3` (`pick_id`),
  KEY `pick_id_4` (`pick_id`),
  KEY `pick_id_5` (`pick_id`),
  KEY `pick_id_6` (`pick_id`),
  KEY `pick_id_7` (`pick_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pick_list_priority`
--

CREATE TABLE IF NOT EXISTS `pick_list_priority` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

-- --------------------------------------------------------

--
-- Table structure for table `rack_master`
--

CREATE TABLE IF NOT EXISTS `rack_master` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rack_id` int(11) NOT NULL,
  `rack_location` varchar(25) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rack_id` (`rack_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11678 ;

-- --------------------------------------------------------

--
-- Table structure for table `rack_part_master`
--

CREATE TABLE IF NOT EXISTS `rack_part_master` (
  `rack_id` int(11) NOT NULL AUTO_INCREMENT,
  `rack_location` varchar(255) NOT NULL,
  `part_name` varchar(250) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rack_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2979 ;

-- --------------------------------------------------------

--
-- Table structure for table `revised_stock_count`
--

CREATE TABLE IF NOT EXISTS `revised_stock_count` (
  `slno` int(11) NOT NULL AUTO_INCREMENT,
  `sheet_no` int(11) NOT NULL,
  `part_no` varchar(255) NOT NULL,
  `part_name` varchar(255) NOT NULL,
  `rack_no` varchar(255) NOT NULL,
  `stock_qty` int(11) NOT NULL,
  `mrp` decimal(9,2) NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `helper` text NOT NULL,
  `confirm_status` tinyint(4) NOT NULL COMMENT '1-confirn,0-notconfirm',
  `date` datetime NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revised_stock_qty` varchar(25) DEFAULT NULL,
  `remarks` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`slno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3527 ;

-- --------------------------------------------------------

--
-- Table structure for table `sheet_master`
--

CREATE TABLE IF NOT EXISTS `sheet_master` (
  `slno` int(11) NOT NULL AUTO_INCREMENT,
  `sheet_no` int(11) NOT NULL,
  `rack_no` varchar(255) NOT NULL,
  `no_of_item` int(11) NOT NULL,
  `max_of_item_limite` int(11) NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `helper` varchar(255) NOT NULL,
  `confirm_status` tinyint(4) NOT NULL,
  `date` datetime NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`slno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=648 ;

-- --------------------------------------------------------

--
-- Table structure for table `stock_count`
--

CREATE TABLE IF NOT EXISTS `stock_count` (
  `slno` int(11) NOT NULL AUTO_INCREMENT,
  `sheet_no` int(11) NOT NULL,
  `part_no` varchar(255) NOT NULL,
  `part_name` varchar(255) NOT NULL,
  `rack_no` varchar(255) NOT NULL,
  `stock_qty` int(11) NOT NULL,
  `mrp` decimal(9,2) NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `helper` text NOT NULL,
  `confirm_status` tinyint(4) NOT NULL COMMENT '1-confirn,0-notconfirm',
  `date` datetime NOT NULL,
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`slno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3566 ;

-- --------------------------------------------------------

--
-- Table structure for table `stock_rack_master`
--

CREATE TABLE IF NOT EXISTS `stock_rack_master` (
  `slno` int(11) NOT NULL,
  `part_no` varchar(255) NOT NULL,
  `part_name` varchar(255) NOT NULL,
  `mrp` double(9,2) NOT NULL,
  `rack_no` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `stock_with_zero`
--

CREATE TABLE IF NOT EXISTS `stock_with_zero` (
  `slno` int(11) NOT NULL,
  `stock_with_zero` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `uom_master`
--

CREATE TABLE IF NOT EXISTS `uom_master` (
  `uom_id` int(11) NOT NULL AUTO_INCREMENT,
  `uom` varchar(25) NOT NULL,
  `record_status` tinyint(4) NOT NULL,
  PRIMARY KEY (`uom_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=27 ;

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE IF NOT EXISTS `user_master` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT '1',
  `warehouse_id` int(11) NOT NULL DEFAULT '1',
  `comp_code` varchar(20) NOT NULL DEFAULT 'HOND',
  `bill_type` varchar(20) NOT NULL DEFAULT 'HEAD',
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
  `login_status` varchar(10) NOT NULL DEFAULT 'inactive',
  `record_status` tinyint(4) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=58 ;

-- --------------------------------------------------------

--
-- Table structure for table `user_role_master`
--

CREATE TABLE IF NOT EXISTS `user_role_master` (
  `slNo` int(11) NOT NULL AUTO_INCREMENT,
  `menuName` varchar(50) NOT NULL,
  `menuType` varchar(25) NOT NULL,
  `faIcon` varchar(50) NOT NULL,
  `url` varchar(255) NOT NULL,
  `priority` tinyint(4) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  `createdBy` varchar(50) NOT NULL,
  `createdTime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `record_status` tinyint(4) NOT NULL DEFAULT '1',
  PRIMARY KEY (`slNo`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=45 ;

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
