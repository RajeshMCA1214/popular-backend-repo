-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 26, 2026 at 08:48 AM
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
-- Table structure for table `pick_list_priority`
--

CREATE TABLE IF NOT EXISTS `pick_list_priority` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `r_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `pick_list_priority`
--

INSERT INTO `pick_list_priority` (`id`, `category_name`, `category_image`, `status`, `r_timestamp`) VALUES
(1, 'ROUTE', 'route.png', 1, '2026-01-28 18:28:31'),
(2, 'BOOKING', 'booking.png', 1, '2026-01-28 15:32:39'),
(3, 'COURIER/DIRECT', 'courier.png', 1, '2026-01-27 16:51:56'),
(4, 'TOWN', 'town.png', 1, '2026-01-27 16:49:59'),
(5, 'SPECIAL BOOKING', 'spacialbooking.png', 1, '2026-01-27 16:47:05'),
(6, 'ALL', 'all.png', 1, '2026-01-27 16:47:44'),
(7, 'SPECIAL ROUTE', 'specialroute.png', 1, '2026-01-27 16:45:19'),
(8, 'DEALER', 'dealer.png', 0, '2026-02-26 13:57:13');
