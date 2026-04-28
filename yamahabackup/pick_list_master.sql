-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 04, 2026 at 07:11 AM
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
  KEY `billdate` (`billdate`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=60960 ;

--
-- Dumping data for table `pick_list_master`
--

INSERT INTO `pick_list_master` (`Slno`, `pick_id`, `pick_date`, `compcode`, `billtype`, `billno`, `billdate`, `custcode`, `custname`, `repcode`, `pick_category`, `picklisttime`, `telecaller`, `total_item_count`, `pickitem_completed_qty`, `picked_rate`, `pickitem_pending_qty`, `total_amt`, `pick_status`, `total_bin_qr`, `floor_location`, `r_timestamp`, `remarks`, `record_status`, `pick_assigned_status`, `picker_emp_code`, `pick_assign_date`, `pick_completed_date`, `pick_assign_time`, `pick_completed_time`, `priority`) VALUES
(60882, 57126, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0944', 'AMUTHA AUTO STORE', 'RAGUNATH/ ', 'PRO COURIER', '09:56:00', 'YAM3', 37, 37, 24527.00, 0, 22092.00, 'Completed', '96,9', 'C', '2026-03-04 09:56:08', '', 1, 1, 'PMC0359', '2026-03-04', '2026-03-04', '10.05', '10.17', 'NA'),
(60883, 57127, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0645', 'SRI MURUGAN AUTO STORES(KOVILPATTI)', 'RAGUNATH/ ', 'PRO COURIER', '09:59:00', 'YAM3', 11, 11, 3292.00, 0, 2732.00, 'Completed', '34', 'B', '2026-03-04 09:59:18', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '10.14', '10.20', 'NA'),
(60884, 57128, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1442', 'RAJALAKSHMI AUTOMOBILES', 'RAGUNATH/ ', 'PRO COURIER', '10:01:00', 'YAM3', 5, 5, 29806.00, 0, 28974.00, 'Completed', '10', 'C', '2026-03-04 10:01:19', '', 1, 1, 'PMC0359', '2026-03-04', '2026-03-04', '10.17', '10.23', 'NA'),
(60885, 57129, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1189', 'P BALAMURUGAN AUTOMOBILES', 'SENTHIL/YA', 'ROUTE', '10:03:00', 'P5', 8, 8, 4656.00, 0, 4051.00, 'Completed', '2', 'B', '2026-03-04 10:03:07', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '10.07', '10.14', 'NA'),
(60886, 57130, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1397', 'RISHAB AUTO MOBILES', 'SENTHIL YA', 'ROUTE', '10:04:00', 'YAM3', 23, 23, 20727.00, 0, 18873.00, 'Completed', '105', 'A', '2026-03-04 10:04:51', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '10.14', '11.10', 'NA'),
(60887, 57131, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1661', 'MOTO SPORT', 'PRABHA/YAM', 'PRO COURIER', '10:06:00', 'P4', 32, 32, 0.00, 0, 16917.00, 'Hold', '80', '', '2026-03-04 10:06:23', '', 1, 1, 'PMC0335', '2026-03-04', '2026-03-04', '11:16', '', 'NA'),
(60888, 57132, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0802', 'YAMAHA POINT(REDHILLS)', 'PARTHSARAT', 'ROUTE', '10:06:00', 'P5', 25, 25, 17526.00, 0, 14284.00, 'Completed', '51,31,41', 'B', '2026-03-04 10:06:28', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '10.14', '10.33', 'NA'),
(60889, 57133, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0170', 'AMBAY AUTO ACCESSORIES', 'RAM/YAMAHA', 'ROUTE', '10:06:00', 'P8', 8, 8, 8188.00, 0, 7124.00, 'Completed', '104', 'B', '2026-03-04 10:06:29', '', 1, 1, 'PMC0093', '2026-03-04', '2026-03-04', '10.17', '10.27', 'NA'),
(60890, 57134, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0311', 'ANBU AUTOMOBILES', 'PALANI/YAM', 'DIRECT', '10:09:00', 'RAJASREE', 20, 20, 11081.00, 0, 10783.00, 'Active', '59', '', '2026-03-04 10:09:33', '', 1, 1, 'PMC0335', '2026-03-04', '0000-00-00', '11.18', '', 'NA'),
(60892, 57136, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0040', 'ARORA AUTOMOBILES', 'SENTHIL/YA', 'ROUTE', '10:13:00', 'P5', 2, 2, 24040.00, 0, 20195.00, 'Completed', '7', 'B', '2026-03-04 10:13:18', '', 1, 1, 'PMC0093', '2026-03-04', '2026-03-04', '10.28', '12.08', 'NA'),
(60891, 57135, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0802', 'YAMAHA POINT(REDHILLS)', 'PARTHSARAT', 'ROUTE', '10:11:00', 'P5', 15, 15, 19618.00, 0, 16027.00, 'Completed', '111', 'A', '2026-03-04 10:11:18', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '10.27', '10.33', 'NA'),
(60893, 57137, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0311', 'ANBU AUTOMOBILES', 'PALANI/YAM', 'DIRECT', '10:15:00', 'RAJASREE', 14, 14, 6114.00, 0, 5599.00, 'Completed', '77', 'B', '2026-03-04 10:15:03', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.32', '11.38', 'NA'),
(60894, 57138, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0002', 'DINESH AUTOMOBILES (AVADI)', 'SENTHIL YA', 'ROUTE', '10:15:00', 'YAM3', 21, 21, 9045.00, 0, 7887.00, 'Completed', '56', 'A', '2026-03-04 10:15:26', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '10.33', '10.57', 'NA'),
(60895, 57139, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0600', 'PARASH MOTORS', 'SATISH YAM', 'ROUTE', '10:15:00', 'YAM20', 46, 46, 11871.00, 0, 11589.00, 'Completed', '15', 'A', '2026-03-04 10:15:39', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '10.33', '11.06', 'NA'),
(60896, 57140, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA11241', 'SRI AMMAN AUTOMOBILES', 'PRABHA/YAM', 'BOOKING', '10:16:00', 'P4', 67, 67, 46706.00, 0, 42425.00, 'Completed', '35,30,39', 'C', '2026-03-04 10:16:26', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '10.20', '10.45', 'NA'),
(60897, 57141, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1098', 'MANOJ AUTO MOBILES', 'SATISH YAM', 'BOOKING', '10:18:00', 'YAM20', 45, 45, 18921.00, 0, 19082.00, 'Completed', '91', 'B', '2026-03-04 10:18:37', '', 1, 1, 'PMC0359', '2026-03-04', '2026-03-04', '10.23', '12.10', 'NA'),
(60898, 57142, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1486', 'GAYATRI SPARES', 'PARTHA/YAM', 'BOOKING', '10:21:00', 'YAM3', 35, 35, 36093.00, 0, 31550.00, 'Completed', '23,61', 'B', '2026-03-04 10:22:05', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '10.45', '11.10', 'NA'),
(60899, 57143, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA01661', 'RAJARAM AUTOMOBILES(RAMANAD)', 'RAGUNATH/ ', 'PRO COURIER', '10:23:00', 'YAM3', 4, 4, 0.00, 0, 4914.00, 'Hold', '107', '', '2026-03-04 10:23:34', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11:53', '', 'NA'),
(60900, 57144, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1541', 'PANDIAN AUTO MOBILES', 'SUDAKAR/YA', 'BOOKING', '10:23:00', 'RAJASREE', 12, 12, 4776.00, 0, 5526.00, 'Completed', '14', 'C', '2026-03-04 10:23:53', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '10.58', '11.30', 'NA'),
(60901, 57145, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1065', 'SRI JOTHI AUTOMOBILES  LUBRICANTS', 'PAL/YAMA2', 'DIRECT', '10:25:00', 'YAM20', 11, 11, 0.00, 0, 6210.00, 'Completed', '51', 'B', '2026-03-04 10:25:21', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11:58', '11.59', 'NA'),
(60902, 57146, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0381', 'SIVA SAKTHI AUTOMOBILES', 'SUDHAKAR/Y', 'ROUTE', '10:26:00', 'R.MUTHU', 8, 8, 5573.00, 0, 4834.00, 'Completed', '18', 'A', '2026-03-04 10:26:33', '', 1, 1, 'PMC0369', '2026-03-04', '2026-03-04', '11.16', '11.29', 'NA'),
(60903, 57147, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1316', 'THANUKKODI ADITYA AUTO PARTS COMPANY', 'SATISH YAM', 'BOOKING', '10:27:00', 'YAM20', 14, 14, 4908.00, 0, 6201.00, 'Completed', '88', 'B', '2026-03-04 10:27:28', '', 1, 1, 'PMC0093', '2026-03-04', '2026-03-04', '11.04', '11.41', 'NA'),
(60904, 57148, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0613', 'LAXMI AUTO AGENCIES(COIMBATORE)', 'PRABHA/YAM', 'BOOKING', '10:28:00', 'P4', 35, 35, 50342.00, 0, 49315.00, 'Hold', '70', '', '2026-03-04 10:28:42', '', 1, 1, 'PMC0359', '2026-03-04', '2026-03-04', '11:47', '', 'NA'),
(60905, 57149, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0256', 'SHAH AUTO PARTS', 'SATISH YAM', 'ROUTE', '10:30:00', 'YAM20', 5, 5, 650.00, 0, 6434.00, 'Completed', '86', 'A', '2026-03-04 10:30:07', '', 1, 1, 'PMC0369', '2026-03-04', '2026-03-04', '11.29', '11.40', 'NA'),
(60906, 57150, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA05635', 'BHARATHI AUTO PARTS', 'SUDHAKAR/Y', 'ROUTE', '10:34:00', 'R.MUTHU', 8, 8, 6647.00, 0, 6557.00, 'Completed', '5', 'A', '2026-03-04 10:34:00', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '11.38', '11.44', 'NA'),
(60907, 57151, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0193', 'J.K.AUTOMOBILES(AVADI)', 'SENTHIL YA', 'DIRECT', '10:37:00', 'YAM3', 1, 1, 6277.00, 0, 5461.00, 'Completed', '1', 'A', '2026-03-04 10:37:07', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '11.58', '11.59', 'NA'),
(60908, 57152, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0460', 'SPL AUTOMOBILES', 'SARAVAN/YA', 'ROUTE', '10:39:00', 'YAM3', 4, 4, 5853.00, 0, 5092.00, 'Completed', '33', 'A', '0000-00-00 00:00:00', '', 1, 1, 'PMC0369', '2026-03-04', '2026-03-04', '12.21', '12.22', 'NA'),
(60910, 57153, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1621', 'AGARWA MOTORS', 'PALANI/YAM', 'PRO COURIER', '10:39:00', 'RAJASREE', 4, 4, 12512.00, 0, 10983.00, 'Completed', '102', 'B', '2026-03-04 10:42:01', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.59', '12.01', 'NA'),
(60911, 57154, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0348', 'SPARKS(MADHARAVARAM)', 'SATISH YAM', 'DIRECT', '10:44:00', 'YAM20', 5, 5, 4294.00, 0, 5885.00, 'Completed', '94', 'B', '2026-03-04 10:44:41', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '12.01', '12.05', 'NA'),
(60912, 57155, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0417', 'PRAKASH AUTOMOBILES', 'RAM/YAMAHA', 'BOOKING', '10:48:00', 'P8', 39, 39, 56927.00, 0, 49643.00, 'Completed', '2,32,21,40', 'B', '2026-03-04 10:48:27', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '11.04', '11.29', 'NA'),
(60913, 57156, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0087', 'BHARATH TRADERS(DINDUGUL)', 'RAGUNATH/ ', 'PRO COURIER', '11:01:00', 'YAM3', 25, 25, 10351.00, 0, 10104.00, 'Hold', '6,83', '', '2026-03-04 11:01:03', '', 1, 1, 'PMC0359', '2026-03-04', '0000-00-00', '12.05', '', 'NA'),
(60914, 57157, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0606', 'SSK ENTERPRISES', 'PARTHSARAT', 'BOOKING', '11:02:00', 'P5', 36, 36, 28734.00, 0, 24258.00, 'Hold', '111,34', '', '2026-03-04 11:02:41', '', 1, 1, 'PMC0332', '2026-03-04', '0000-00-00', '11.10', '', 'NA'),
(60915, 57158, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1374', 'THAMSHERS ROADWAYS', 'PARTHSARAT', 'ROUTE', '11:04:00', 'P5', 7, 7, 0.00, 0, 58866.00, 'Completed', '62', 'B', '2026-03-04 11:04:09', '', 1, 1, 'PMC0093', '2026-03-04', '2026-03-04', '12:03', '12.03', 'NA'),
(60916, 57159, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA02041', 'VETRIVEL AUTO', 'PALANI/YAM', 'DIRECT', '11:04:00', 'RAJASREE', 18, 18, 0.00, 0, 6295.00, 'Completed', '28', 'B', '2026-03-04 11:04:38', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '12:13', '12.13', 'NA'),
(60917, 57160, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1507', 'MAHADEV AUTO CENTRE(ERODE)', 'PRABHA/YAM', 'BOOKING', '11:06:00', 'P4', 16, 16, 12041.00, 0, 10285.00, 'Completed', '60', 'B', '2026-03-04 11:06:09', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.10', '12.40', 'NA'),
(60918, 57161, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0642', 'KUMARAN AUTO STORES(TIRUNELVELI)', 'RAGUNATH/ ', 'PRO COURIER', '11:10:00', 'YAM3', 17, 17, 33116.00, 0, 28610.00, 'Completed', '15', 'B', '2026-03-04 11:10:32', '', 1, 1, 'PMC0359', '2026-03-04', '2026-03-04', '12.26', '12.40', 'NA'),
(60919, 57162, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0148', 'G.M. AUTOMOBILE', 'SUDHAKAR/Y', 'ROUTE', '11:13:00', 'R.MUTHU', 10, 10, 3862.00, 0, 3360.00, 'Completed', '31', 'A', '2026-03-04 11:13:20', '', 1, 1, 'PMC0369', '2026-03-04', '2026-03-04', '11.51', '12.08', 'NA'),
(60920, 57163, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'RP07', 'SHIV AUTO CENTRE', 'RAGUNATH/ ', 'BOOKING', '11:15:00', 'YAM3', 4, 4, 39151.00, 0, 33045.00, 'Completed', '92,42,68', 'A', '2026-03-04 11:15:31', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.24', '11.32', 'NA'),
(60921, 57164, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0040', 'ARORA AUTOMOBILES', 'SENTHIL/YA', 'ROUTE', '11:17:00', 'P5', 2, 2, 2390.00, 0, 2008.00, 'Completed', '96', 'A', '2026-03-04 11:17:21', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '11.52', '11.55', 'NA'),
(60922, 57165, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0642', 'KUMARAN AUTO STORES(TIRUNELVELI)', 'RAGUNATH/ ', 'PRO COURIER', '11:21:00', 'YAM3', 5, 0, 0.00, 0, 5931.00, 'Not Assigned', '', '', '2026-03-04 11:21:09', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60923, 57166, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0100', 'BALAJI AUTOMOBILES (GUMMIDIPOONDI)', 'SARAVANAN/', 'BOOKING', '11:24:00', 'P4', 12, 12, 11633.00, 0, 10030.00, 'Completed', '84', 'A', '2026-03-04 11:24:38', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '11.30', '11.38', 'NA'),
(60924, 57167, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1478', 'RAM AUTOMOBILE', 'RAGUNATH/ ', 'BOOKING', '11:27:00', 'YAM3', 24, 24, 304.00, 0, 45589.00, 'Completed', '53,81', 'B', '2026-03-04 11:27:15', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '11.30', '12.01', 'NA'),
(60925, 57168, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0756', 'VIJAYALXMI AUTO SPARES(VELLORE)', 'PALANI/YAM', 'DIRECT', '11:28:00', 'RAJASREE', 27, 0, 0.00, 0, 11053.00, 'Not Assigned', '', '', '2026-03-04 11:28:07', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60926, 57169, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1623', 'GANESH AUTOMOBILES', 'SARAVANAN/', 'ROUTE', '11:28:00', 'P4', 26, 26, 26915.00, 0, 24491.00, 'Completed', '45', 'B', '2026-03-04 11:28:50', '', 1, 1, 'PMC0335', '2026-03-04', '2026-03-04', '11.52', '12.06', 'NA'),
(60933, 57170, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0756', 'VIJAYALXMI AUTO SPARES(VELLORE)', 'PALANI/YAM', 'DIRECT', '11:31:00', 'RAJASREE', 13, 0, 0.00, 0, 4372.00, 'Not Assigned', '', '', '2026-03-04 11:41:02', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60928, 57171, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0835', 'SRI AMMAN AUTOMOBILES(KALLAKURICHI)', 'KARAN/YAMA', 'BOOKING', '11:32:00', 'R.MUTHU', 4, 4, 2203.00, 0, 1982.00, 'Completed', '95', 'B', '2026-03-04 11:32:03', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.38', '11.42', 'NA'),
(60929, 57172, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1379', 'THROTTLERZ HOUSE', 'SATISH YAM', 'ROUTE', '11:32:00', 'YAM20', 3, 3, 0.00, 0, 6481.00, 'Completed', '10', 'A', '2026-03-04 11:32:15', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '11:57', '11.58', 'NA'),
(60930, 57173, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA04011', 'RASI AUTOMOBILES', 'SARAVANAN/', 'DIRECT', '11:36:00', 'P4', 35, 0, 0.00, 0, 21659.00, 'Not Assigned', '', '', '2026-03-04 11:36:24', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60931, 57174, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA01856', 'VENUS AUTO SPARES', 'PALANI/YAM', 'BOOKING', '11:38:00', 'RAJASREE', 14, 14, 12814.00, 0, 11148.00, 'Completed', '152', 'B', '2026-03-04 11:38:40', '', 1, 1, 'PMC0329', '2026-03-04', '2026-03-04', '11.42', '11.50', 'NA'),
(60932, 57175, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA01856', 'VENUS AUTO SPARES', 'PALANI/YAM', 'BOOKING', '11:39:00', 'RAJASREE', 8, 8, 217.00, 0, 3835.00, 'Completed', '9', 'A', '2026-03-04 11:39:35', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '11.44', '11.51', 'NA'),
(60934, 57176, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0076', 'BHAVANI AUTO PARTS(MUDUCHUR)', 'NAVEEN/YAM', 'ROUTE', '11:44:00', 'P8', 41, 41, 25588.00, 0, 21766.00, 'Completed', '150,104', 'A', '2026-03-04 11:44:07', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '11.55', '12.29', 'NA'),
(60935, 57177, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0288', 'MADRAS AUTO PARTS(MANNURPET)', 'SENTHIL YA', 'ROUTE', '11:46:00', 'YAM3', 15, 15, 10857.00, 0, 9709.00, 'Completed', '66', 'B', '2026-03-04 11:46:09', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '12.04', '12.35', 'NA'),
(60936, 57178, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA04588', 'MGK MOTOR CYCLES', 'SARAVANAN/', 'ROUTE', '11:52:00', 'P4', 4, 4, 4241.00, 0, 3520.00, 'Completed', '90', 'A', '2026-03-04 11:52:42', '', 1, 1, 'PMC0335', '2026-03-04', '2026-03-04', '12.06', '12.12', 'NA'),
(60937, 57179, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0040', 'ARORA AUTOMOBILES', 'SENTHIL/YA', 'ROUTE', '11:52:00', 'P5', 15, 10, 18398.00, 0, 20306.00, 'Active', '20', '', '2026-03-04 11:52:46', '', 1, 1, 'PMC0093', '2026-03-04', '0000-00-00', '12.09', '', 'NA'),
(60938, 57180, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA00121', 'YAMAHA POINT (ROYAPETTAH)', 'PARTHSARAT', 'DIRECT', '11:59:00', 'P5', 8, 0, 0.00, 0, 4580.00, 'Not Assigned', '', '', '2026-03-04 11:59:09', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60939, 57181, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0430', 'PRIYANKA AUTOMOILES', 'RAGUNATH/ ', 'BOOKING', '11:59:00', 'YAM3', 3, 3, 7786.00, 0, 6489.00, 'Completed', '85', 'B', '2026-03-04 11:59:45', '', 1, 1, 'PMC0337', '2026-03-04', '2026-03-04', '12.01', '12.04', 'NA'),
(60940, 57182, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA01461', 'GANABATHY  AUTO SPARES', 'PRABHA/YAM', 'PRO COURIER', '12:02:00', 'P4', 1, 0, 0.00, 0, 2001.00, 'Not Assigned', '', '', '2026-03-04 12:02:36', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60941, 57183, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA00121', 'YAMAHA POINT (ROYAPETTAH)', 'PARTHSARAT', 'ROUTE', '12:05:00', 'P5', 37, 17, 19626.00, 0, 29435.00, 'Active', '22,18', '', '2026-03-04 12:05:14', '', 1, 1, 'PMC0369', '2026-03-04', '0000-00-00', '12.09', '', 'NA'),
(60942, 57184, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0345', 'LAKSHMI AUTOMOBILES(CHOOLAIMEDU)', 'SARAVANAN/', 'DIRECT', '12:10:00', 'P4', 3, 0, 0.00, 0, 8172.00, 'Active', '', '', '2026-03-04 12:10:55', '', 1, 1, 'PMC0359', '2026-03-04', '0000-00-00', '12.40', '', '1'),
(60943, 57185, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA04097', 'MR AUTOMOBILES(RAMAPURAM)', 'SARAVANAN/', 'ROUTE', '12:12:00', 'P4', 44, 44, 23448.00, 0, 20373.00, 'Completed', '19,67', 'A', '2026-03-04 12:11:58', '', 1, 1, 'PMC0335', '2026-03-04', '2026-03-04', '12.13', '12.35', 'NA'),
(60944, 57186, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1379', 'THROTTLERZ HOUSE', 'SATISH YAM', 'ROUTE', '12:12:00', 'YAM20', 66, 29, 38217.00, 0, 88320.00, 'Active', '39,57,50', '', '2026-03-04 12:12:01', '', 1, 1, 'PMC0337', '2026-03-04', '0000-00-00', '12.15', '', 'NA'),
(60945, 57187, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0649', 'SREE NANDI AUTO MOBILES(DHARMAPURI)', 'PRABHA/YAM', 'BOOKING', '12:12:00', 'P4', 86, 66, 51682.00, 0, 77568.00, 'Active', '61,23,13', '', '2026-03-04 12:12:45', '', 1, 1, 'PMC0329', '2026-03-04', '0000-00-00', '12.13', '', 'NA'),
(60946, 57188, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0467', 'AMBIKA AUTO CENTER(DENKANIKOTTAI)', 'PRABHA/YAM', 'PRO COURIER', '12:13:00', 'P4', 69, 0, 0.00, 0, 73214.00, 'Not Assigned', '', '', '2026-03-04 12:13:35', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60947, 57189, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0268', 'PIRGAL AUTO STORES', 'PALANI/YAM', 'DIRECT', '12:17:00', 'RAJASREE', 36, 0, 0.00, 0, 14949.00, 'Not Assigned', '', '', '2026-03-04 12:17:43', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60948, 57190, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0668', 'SRI RAM AUTO PARTS', 'NAVEEN/YAM', 'ROUTE', '12:21:00', 'P8', 29, 0, 0.00, 0, 30125.00, 'Active', '', '', '2026-03-04 12:21:32', '', 1, 1, 'PMC0335', '2026-03-04', '0000-00-00', '12.36', '', 'NA'),
(60949, 57191, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0464', 'SKD ENTREPRENEUR', 'SUDHAKAR/Y', 'ROUTE', '12:21:00', 'R.MUTHU', 5, 0, 0.00, 0, 7499.00, 'Not Assigned', '', '', '2026-03-04 12:21:44', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60952, 57194, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA03063', 'AMBICA AUTO PARTS(VELLORE)', 'PALANI/YAM', 'DIRECT', '12:27:00', 'RAJASREE', 14, 0, 0.00, 0, 3735.00, 'Not Assigned', '', '', '2026-03-04 12:27:50', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60950, 57192, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1695', 'SARAVANA AUTOMOBILES', 'PAL/YAMA2', 'BOOKING', '12:25:00', 'YAM20', 17, 17, 5807.00, 0, 5052.00, 'Completed', '8', 'A', '2026-03-04 12:25:10', '', 1, 1, 'PMC0332', '2026-03-04', '2026-03-04', '12.30', '12.34', 'NA'),
(60951, 57193, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA03063', 'AMBICA AUTO PARTS(VELLORE)', 'PALANI/YAM', 'DIRECT', '12:26:00', 'RAJASREE', 57, 0, 0.00, 0, 20033.00, 'Not Assigned', '', '', '2026-03-04 12:26:04', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60953, 57195, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1536', 'SRI RAM AUTO PARTS', 'SATISH YAM', 'DIRECT', '12:28:00', 'YAM20', 14, 0, 0.00, 0, 5086.00, 'Not Assigned', '', '', '2026-03-04 12:28:53', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60954, 57196, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM1450', 'MAHALAKSHMI AUTO SPARES(NAMAKKAL)', 'PRABHA/YAM', 'BOOKING', '12:29:00', 'P4', 21, 10, 7596.00, 0, 18355.00, 'Active', '69', '', '2026-03-04 12:29:09', '', 1, 1, 'PMC0332', '2026-03-04', '0000-00-00', '12.34', '', 'NA'),
(60955, 57197, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YAM0806', 'ASHOK AUTOMOBILES(KODAMPAKKAM)', 'SARAVAN/YA', 'ROUTE', '12:30:00', 'YAM3', 1, 0, 0.00, 0, 7456.00, 'Not Assigned', '', '', '2026-03-04 12:30:50', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60956, 57198, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA01825', 'AMMAN AUTOMOBILES', 'PRABHA/YAM', 'BOOKING', '12:36:00', 'P4', 46, 0, 0.00, 0, 26533.00, 'Not Assigned', '', '', '2026-03-04 12:36:38', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA'),
(60957, 57199, '2026-03-04', 'MOTO', 'YAMA', 0, '0000-00-00', 'YA0351', 'MOON AUTO PARTS', 'SATISH YAM', 'ROUTE', '12:37:00', 'YAM20', 28, 0, 0.00, 0, 12836.00, 'Not Assigned', '', '', '2026-03-04 12:37:32', '', 1, 0, '', '0000-00-00', '0000-00-00', '', '', 'NA');
