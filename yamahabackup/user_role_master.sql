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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=43 ;

--
-- Dumping data for table `user_role_master`
--

INSERT INTO `user_role_master` (`slNo`, `menuName`, `menuType`, `faIcon`, `url`, `priority`, `parent_id`, `isActive`, `createdBy`, `createdTime`, `record_status`) VALUES
(1, 'Masters', 'Main Menu', 'fa fa-sampler', '', 0, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(2, 'Users', 'Masters', 'fa fa-user', 'userList.php', 1, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(3, 'User Groups', 'Masters', 'fa fa-group', 'userGroupList.php', 2, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(4, 'User Create', 'Button', '', 'userAddEdit.php', 1, 2, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(5, 'User Edit', 'Icon', 'fa fa-edit', 'userAddEdit.php', 1, 2, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(6, 'User Delete', 'Icon', 'fa fa-delect', 'userList.php', 1, 2, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(7, 'UserGroupCreate', 'Button', '', 'userGroupAddEdit.php', 2, 3, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(8, 'UserGroupEdit', 'Icon', 'fa fa-edit', 'userGroupAddEdit.php', 2, 3, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(9, 'User Group Delete', 'Icon', 'fa fa-delect', 'userGroupList.php', 2, 3, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(10, 'Bin Master', 'Masters', 'fa fa-sampler', 'binList.php', 3, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(11, 'Bin Create', 'Button', '', 'binAddEdit.php', 3, 10, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(12, 'Bin Edit', 'Icon', 'fa fa-edit', 'binAddEdit.php', 3, 10, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(13, 'Bin Delete', 'Icon', 'fa fa-delect', 'binList.php', 3, 10, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(14, 'Bin OR Print', 'Icon', 'fa fa-print', 'binQRPrint.php', 3, 10, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(15, 'Pick List', 'Main Menu ', 'fa fa-sampler', '#', 0, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(16, 'Check List', 'Main Menu', 'fa fa-sampler', 'checkList.php', 0, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(17, 'Local Pick List', 'Pick List', 'fa fa-sampler', 'localPickList.php', 1, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(18, 'Booking Pick List', 'Pick List', 'fa fa-sampler', 'outstationPickList.php', 2, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(19, 'Courier/Direct  Pick List', 'Pick List', 'fa fa-sampler', 'courierPickList.php', 3, 15, 1, 'Suresh', '2023-07-07 12:12:51', 1),
(20, 'Town Pick List', 'Pick List', 'fa fa-sampler', 'townPickList.php', 4, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(21, 'Reports', 'Main Menu', 'fa fa-sampler', '', 0, 1, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(22, 'Pick List Report', 'Reports', 'fa fa-sampler', 'pickListReports.php', 1, 21, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(23, 'Picker Report', 'Reports', 'fa fa-sampler', 'pickedListReports.php', 2, 21, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(24, 'Pick Item Reports', 'Reports', 'fa fa-sampler', 'pickitemreports.php', 3, 21, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(25, 'Local Pick View', 'Icon', 'fa fa-view', 'pickDetails.php', 1, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(26, 'Local Pick Picked', 'Icon', 'fa fa-picked', 'pickedDetails.php', 1, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(27, 'Booking Pick View', 'Icon', 'fa fa-view', 'pickDetails.php', 2, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(28, 'Booking Pick Picked', 'Icon', 'fa fa-picked', 'pickedDetails.php', 2, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(29, 'Courier Pick View', 'Icon', 'fa fa-view', 'pickDetails.php', 3, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(30, 'Courier Pick Picked', 'Icon', 'fa fa-picked', 'pickedDetails.php', 3, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(31, 'Town Pick View', 'Icon', 'fa fa-view', 'pickDetails.php', 4, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(32, 'Town Pick View', 'Icon', 'fa fa-picked', 'pickedDetails.php', 4, 15, 1, 'Suresh', '0000-00-00 00:00:00', 1),
(34, 'Completed List Today', 'Pick List', 'fa fa-sampler', 'completedListToday.php', 5, 15, 1, 'Suresh', '2023-07-07 11:40:26', 1),
(35, 'Pick ID Report', 'Reports', 'fa fa-sampler', 'pickidReport.php', 4, 21, 1, 'Suresh', '2023-07-10 18:16:37', 1),
(36, 'Special Pick List', 'Pick List', 'fa fa-sampler', 'splPickList.php', 5, 15, 1, 'Suresh', '2023-11-02 12:43:50', 1),
(37, 'Special Booking Pick List', 'Pick List', 'fa fa-sampler', 'splBookingPickList.php', 7, 15, 1, 'Ramesh', '2024-03-22 16:49:15', 1),
(39, 'Pick List Report', 'Reports2324', 'fa fa-sampler', 'pickListReports2324.php', 1, 22, 1, 'Suresh', '2024-03-30 19:21:30', 1),
(40, 'Picker Report', 'Reports2324', 'fa fa-sampler', 'pickedListReports2324.php', 2, 22, 1, 'Suresh', '2024-03-30 19:21:30', 1),
(41, 'Pick Item Reports', 'Reports2324', 'fa fa-sampler', 'pickitemreports2324.php', 3, 22, 1, 'Suresh', '2024-03-30 19:21:30', 1),
(42, 'All Pick List', 'Pick List', 'fa fa-samplr', 'allPickList.php', 6, 15, 1, 'Rajesh', '2026-03-03 11:38:33', 1);
