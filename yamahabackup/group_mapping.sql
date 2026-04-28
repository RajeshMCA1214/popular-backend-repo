-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 04, 2026 at 07:30 AM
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
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=394 ;

--
-- Dumping data for table `group_mapping`
--

INSERT INTO `group_mapping` (`group_mapping_id`, `group_id`, `group_name`, `role_id`, `role_name`, `record_status`, `r_timestamp`) VALUES
(349, 4, 'Super Admin', 29, 'Courier Pick View', 1, '2024-03-22 16:49:44'),
(348, 4, 'Super Admin', 28, 'Booking Pick Picked', 1, '2024-03-22 16:49:44'),
(347, 4, 'Super Admin', 27, 'Booking Pick View', 1, '2024-03-22 16:49:44'),
(57, 19, 'test', 23, 'Courier Pick List', 1, '2023-02-22 10:38:50'),
(56, 19, 'test', 22, 'Outstation Pick List', 1, '2023-02-22 10:38:50'),
(55, 19, 'test', 21, 'Local Pick List', 1, '2023-02-22 10:38:50'),
(54, 19, 'test', 20, 'Check List', 1, '2023-02-22 10:38:50'),
(53, 19, 'test', 16, 'Pick List', 1, '2023-02-22 10:38:50'),
(52, 19, 'test', 6, 'User Groups', 1, '2023-02-22 10:38:50'),
(51, 19, 'test', 5, 'Users', 1, '2023-02-22 10:38:50'),
(50, 19, 'test', 1, 'Masters', 1, '2023-02-22 10:38:50'),
(58, 19, 'test', 24, 'Town Pick List', 1, '2023-02-22 10:38:50'),
(59, 19, 'test', 7, 'Reports', 1, '2023-02-22 10:38:50'),
(346, 4, 'Super Admin', 19, 'Courier/Direct  Pick List', 1, '2024-03-22 16:49:44'),
(345, 4, 'Super Admin', 18, 'Booking Pick List', 1, '2024-03-22 16:49:44'),
(344, 4, 'Super Admin', 17, 'Local Pick List', 1, '2024-03-22 16:49:44'),
(343, 4, 'Super Admin', 15, 'Pick List', 1, '2024-03-22 16:49:44'),
(342, 4, 'Super Admin', 14, 'Bin OR Print', 1, '2024-03-22 16:49:44'),
(341, 4, 'Super Admin', 13, 'Bin Delete', 1, '2024-03-22 16:49:44'),
(340, 4, 'Super Admin', 12, 'Bin Edit', 1, '2024-03-22 16:49:44'),
(339, 4, 'Super Admin', 11, 'Bin Create', 1, '2024-03-22 16:49:44'),
(338, 4, 'Super Admin', 10, 'Bin Master', 1, '2024-03-22 16:49:44'),
(337, 4, 'Super Admin', 9, 'User Group Delete', 1, '2024-03-22 16:49:44'),
(336, 4, 'Super Admin', 8, 'UserGroupEdit', 1, '2024-03-22 16:49:44'),
(335, 4, 'Super Admin', 4, 'User Create', 1, '2024-03-22 16:49:44'),
(334, 4, 'Super Admin', 3, 'User Groups', 1, '2024-03-22 16:49:44'),
(333, 4, 'Super Admin', 2, 'Users', 1, '2024-03-22 16:49:44'),
(332, 4, 'Super Admin', 26, 'Local Pick Picked', 1, '2024-03-22 16:49:44'),
(331, 4, 'Super Admin', 25, 'Local Pick View', 1, '2024-03-22 16:49:44'),
(330, 4, 'Super Admin', 24, 'Pick Item Reports', 1, '2024-03-22 16:49:44'),
(329, 4, 'Super Admin', 23, 'Picker Report', 1, '2024-03-22 16:49:44'),
(328, 4, 'Super Admin', 22, 'Pick List Report', 1, '2024-03-22 16:49:44'),
(327, 4, 'Super Admin', 21, 'Reports', 1, '2024-03-22 16:49:44'),
(326, 4, 'Super Admin', 20, 'Town Pick List', 1, '2024-03-22 16:49:44'),
(384, 1, 'Supervisor', 28, 'Booking Pick Picked', 1, '2024-03-31 11:50:26'),
(383, 1, 'Supervisor', 27, 'Booking Pick View', 1, '2024-03-31 11:50:26'),
(382, 1, 'Supervisor', 26, 'Local Pick Picked', 1, '2024-03-31 11:50:26'),
(381, 1, 'Supervisor', 25, 'Local Pick View', 1, '2024-03-31 11:50:26'),
(380, 1, 'Supervisor', 24, 'Pick Item Reports', 1, '2024-03-31 11:50:26'),
(379, 1, 'Supervisor', 23, 'Picker Report', 1, '2024-03-31 11:50:26'),
(378, 1, 'Supervisor', 22, 'Pick List Report', 1, '2024-03-31 11:50:26'),
(377, 1, 'Supervisor', 21, 'Reports', 1, '2024-03-31 11:50:26'),
(376, 1, 'Supervisor', 20, 'Town Pick List', 1, '2024-03-31 11:50:26'),
(375, 1, 'Supervisor', 19, 'Courier/Direct  Pick List', 1, '2024-03-31 11:50:26'),
(374, 1, 'Supervisor', 18, 'Booking Pick List', 1, '2024-03-31 11:50:26'),
(373, 1, 'Supervisor', 17, 'Local Pick List', 1, '2024-03-31 11:50:26'),
(372, 1, 'Supervisor', 16, 'Check List', 1, '2024-03-31 11:50:26'),
(371, 1, 'Supervisor', 15, 'Pick List', 1, '2024-03-31 11:50:26'),
(370, 1, 'Supervisor', 14, 'Bin OR Print', 1, '2024-03-31 11:50:26'),
(369, 1, 'Supervisor', 13, 'Bin Delete', 1, '2024-03-31 11:50:26'),
(368, 1, 'Supervisor', 12, 'Bin Edit', 1, '2024-03-31 11:50:26'),
(367, 1, 'Supervisor', 11, 'Bin Create', 1, '2024-03-31 11:50:26'),
(366, 1, 'Supervisor', 10, 'Bin Master', 1, '2024-03-31 11:50:26'),
(365, 1, 'Supervisor', 9, 'User Group Delete', 1, '2024-03-31 11:50:26'),
(325, 4, 'Super Admin', 16, 'Check List', 1, '2024-03-22 16:49:44'),
(324, 4, 'Super Admin', 7, 'UserGroupCreate', 1, '2024-03-22 16:49:44'),
(323, 4, 'Super Admin', 6, 'User Delete', 1, '2024-03-22 16:49:44'),
(322, 4, 'Super Admin', 5, 'User Edit', 1, '2024-03-22 16:49:44'),
(321, 4, 'Super Admin', 1, 'Masters', 1, '2024-03-22 16:49:44'),
(364, 1, 'Supervisor', 8, 'UserGroupEdit', 1, '2024-03-31 11:50:26'),
(363, 1, 'Supervisor', 7, 'UserGroupCreate', 1, '2024-03-31 11:50:26'),
(362, 1, 'Supervisor', 6, 'User Delete', 1, '2024-03-31 11:50:26'),
(361, 1, 'Supervisor', 5, 'User Edit', 1, '2024-03-31 11:50:26'),
(360, 1, 'Supervisor', 4, 'User Create', 1, '2024-03-31 11:50:26'),
(359, 1, 'Supervisor', 3, 'User Groups', 1, '2024-03-31 11:50:26'),
(358, 1, 'Supervisor', 2, 'Users', 1, '2024-03-31 11:50:26'),
(357, 1, 'Supervisor', 1, 'Masters', 1, '2024-03-31 11:50:26'),
(350, 4, 'Super Admin', 30, 'Courier Pick Picked', 1, '2024-03-22 16:49:44'),
(351, 4, 'Super Admin', 31, 'Town Pick View', 1, '2024-03-22 16:49:44'),
(352, 4, 'Super Admin', 32, 'Town Pick View', 1, '2024-03-22 16:49:44'),
(353, 4, 'Super Admin', 34, 'Completed List Today', 1, '2024-03-22 16:49:44'),
(354, 4, 'Super Admin', 35, 'Pick ID Report', 1, '2024-03-22 16:49:44'),
(355, 4, 'Super Admin', 36, 'Special Pick List', 1, '2024-03-22 16:49:44'),
(356, 4, 'Super Admin', 37, 'Special Booking Pick List', 1, '2024-03-22 16:49:44'),
(385, 1, 'Supervisor', 29, 'Courier Pick View', 1, '2024-03-31 11:50:26'),
(386, 1, 'Supervisor', 30, 'Courier Pick Picked', 1, '2024-03-31 11:50:26'),
(387, 1, 'Supervisor', 31, 'Town Pick View', 1, '2024-03-31 11:50:26'),
(388, 1, 'Supervisor', 32, 'Town Pick View', 1, '2024-03-31 11:50:26'),
(389, 1, 'Supervisor', 34, 'Completed List Today', 1, '2024-03-31 11:50:26'),
(390, 1, 'Supervisor', 35, 'Pick ID Report', 1, '2024-03-31 11:50:26'),
(391, 1, 'Supervisor', 36, 'Special Pick List', 1, '2024-03-31 11:50:26'),
(392, 1, 'Supervisor', 37, 'Special Booking Pick List', 1, '2024-03-31 11:50:26'),
(393, 4, 'Super Admin', 42, 'All Pick List', 1, '2026-03-03 11:42:04');
