-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 20, 2024 at 06:49 PM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `playsports`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladminlogin`
--

DROP TABLE IF EXISTS `tbladminlogin`;
CREATE TABLE IF NOT EXISTS `tbladminlogin` (
  `login_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  PRIMARY KEY (`login_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbladminlogin`
--

INSERT INTO `tbladminlogin` (`login_id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooking`
--

DROP TABLE IF EXISTS `tblbooking`;
CREATE TABLE IF NOT EXISTS `tblbooking` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `turf_id` int(11) NOT NULL,
  `time_id` int(11) NOT NULL,
  `totalamount` int(11) NOT NULL,
  `bookingdate` date NOT NULL,
  `requireddate` date NOT NULL,
  `customer_id` int(11) NOT NULL,
  `noofpersons` bigint(20) NOT NULL,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbooking`
--

INSERT INTO `tblbooking` (`booking_id`, `turf_id`, `time_id`, `totalamount`, `bookingdate`, `requireddate`, `customer_id`, `noofpersons`, `status`) VALUES
(1, 4, 7, 1500, '2024-09-11', '2024-09-12', 1, 10, 'Requested'),
(2, 4, 7, 1650, '2024-09-11', '2024-09-12', 1, 11, 'Requested'),
(3, 4, 7, 1500, '2024-09-11', '2024-09-12', 1, 10, 'Paid'),
(4, 4, 7, 1500, '2024-09-11', '2024-09-12', 1, 10, 'Paid'),
(5, 7, 7, 1000, '2024-09-11', '2024-09-12', 1, 10, 'Paid'),
(6, 4, 7, 1500, '2024-09-24', '2024-09-25', 1, 10, 'Paid'),
(7, 4, 6, 1500, '2024-09-25', '2024-09-26', 1, 10, 'Paid'),
(8, 4, 6, 1500, '2024-10-08', '2024-10-10', 2, 10, 'Paid'),
(9, 4, 6, 1500, '2024-10-08', '2024-10-10', 2, 10, 'Paid'),
(10, 4, 7, 1500, '2024-10-08', '2024-10-12', 2, 10, 'Paid'),
(11, 4, 5, 1500, '2024-10-08', '2024-10-24', 2, 10, 'Paid'),
(12, 4, 5, 1500, '2024-10-08', '2024-10-29', 2, 10, 'Paid'),
(13, 4, 5, 1500, '2024-10-08', '2024-10-29', 2, 10, 'Paid'),
(14, 4, 5, 1950, '2024-10-10', '2024-10-11', 1, 13, 'Paid'),
(15, 4, 7, 1800, '2024-10-15', '2024-10-16', 1, 12, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

DROP TABLE IF EXISTS `tblcategory`;
CREATE TABLE IF NOT EXISTS `tblcategory` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `categoryname` varchar(30) NOT NULL,
  `image` varchar(200) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`category_id`, `categoryname`, `image`) VALUES
(2, 'Football', 'foot1.jpg'),
(7, 'Cricket', 'cricket1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomer`
--

DROP TABLE IF EXISTS `tblcustomer`;
CREATE TABLE IF NOT EXISTS `tblcustomer` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `customername` varchar(30) NOT NULL,
  `customeremail` varchar(100) NOT NULL,
  `contactno` bigint(20) NOT NULL,
  `district_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `regdate` date NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcustomer`
--

INSERT INTO `tblcustomer` (`customer_id`, `customername`, `customeremail`, `contactno`, `district_id`, `location_id`, `regdate`, `username`, `password`) VALUES
(1, 'leo', 'leo@1234', 9865312477, 1, 1, '2024-08-02', 'leo1', 'leo'),
(2, 'jaidenj', 'jaidengillj@gmail.com', 9021359886, 2, 4, '2024-10-08', 'jaidenj', 'jaid'),
(3, 'nabeel', 'jaidengillj@gmail.com', 9021359886, 1, 1, '2024-10-08', 'nabeel1', 'nabeel1'),
(8, 'nnn', 'nijamicheal09@gmail.com', 9698632145, 1, 1, '2024-10-08', 'qqq', 'sanu1'),
(10, 'anu', 'j@gmail.com', 9089876543, 1, 5, '2024-10-16', 'jithu12', 'jithu1236'),
(11, 'adhi', 'g@gmail.com', 9089876543, 1, 6, '2024-10-16', 'adhi', 'adhi'),
(15, 'jithu', 'jithumonregi@gmail.com', 9089876543, 1, 5, '2024-10-16', 'jithu', 'jithu');

-- --------------------------------------------------------

--
-- Table structure for table `tbldistrict`
--

DROP TABLE IF EXISTS `tbldistrict`;
CREATE TABLE IF NOT EXISTS `tbldistrict` (
  `district_id` int(11) NOT NULL AUTO_INCREMENT,
  `districtname` varchar(30) NOT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbldistrict`
--

INSERT INTO `tbldistrict` (`district_id`, `districtname`) VALUES
(1, 'Ernakulam'),
(2, 'Kasaragod'),
(3, 'Malappuram'),
(4, 'Thiruvananthapuram'),
(5, 'Thrissur'),
(7, 'Idukki'),
(8, 'Alappuzha'),
(9, 'Kollam'),
(10, 'Kottayam'),
(11, 'Pathanamthitta'),
(12, 'Palakkad'),
(13, 'Kozhikode'),
(14, 'Wayanad'),
(15, 'Kannur');

-- --------------------------------------------------------

--
-- Table structure for table `tbllocation`
--

DROP TABLE IF EXISTS `tbllocation`;
CREATE TABLE IF NOT EXISTS `tbllocation` (
  `location_id` int(11) NOT NULL AUTO_INCREMENT,
  `locationname` varchar(30) NOT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`location_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbllocation`
--

INSERT INTO `tbllocation` (`location_id`, `locationname`, `district_id`) VALUES
(1, 'Muvattupuzha', 1),
(5, 'Aluva', 1),
(3, 'Manjeri', 3),
(4, 'Kottackal', 2),
(6, 'Kothamangalam', 1),
(8, 'Vellarikundu', 2),
(9, 'Hosdurg', 2),
(10, 'Nilambur', 3),
(11, 'Kondotty', 3),
(12, 'Kattakada', 4),
(13, 'Varkala', 4),
(14, 'Nedumangad', 4),
(15, 'Kodungallur', 5),
(16, 'Chalakudy', 5),
(17, 'Chavakkad', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tblpayment`
--

DROP TABLE IF EXISTS `tblpayment`;
CREATE TABLE IF NOT EXISTS `tblpayment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `initial_amount` float NOT NULL,
  `booking_id` int(11) NOT NULL,
  `status` varchar(30) NOT NULL,
  `paymentdate` date NOT NULL,
  PRIMARY KEY (`payment_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpayment`
--

INSERT INTO `tblpayment` (`payment_id`, `initial_amount`, `booking_id`, `status`, `paymentdate`) VALUES
(1, 750, 3, 'Paid', '2024-09-11'),
(2, 750, 4, 'Paid', '2024-09-11'),
(3, 750, 4, 'Paid', '2024-09-11'),
(4, 500, 5, 'Paid', '2024-09-11'),
(5, 750, 6, 'Paid', '2024-09-24'),
(6, 750, 7, 'Paid', '2024-09-25'),
(7, 750, 8, 'Paid', '2024-10-08'),
(8, 750, 9, 'Paid', '2024-10-08'),
(9, 750, 10, 'Paid', '2024-10-08'),
(10, 750, 11, 'Paid', '2024-10-08'),
(11, 750, 12, 'Paid', '2024-10-08'),
(12, 750, 13, 'Paid', '2024-10-08'),
(13, 975, 14, 'Paid', '2024-10-10'),
(14, 900, 15, 'Paid', '2024-10-15');

-- --------------------------------------------------------

--
-- Table structure for table `tblsize`
--

DROP TABLE IF EXISTS `tblsize`;
CREATE TABLE IF NOT EXISTS `tblsize` (
  `size_id` int(11) NOT NULL AUTO_INCREMENT,
  `size` int(11) NOT NULL,
  PRIMARY KEY (`size_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblsize`
--

INSERT INTO `tblsize` (`size_id`, `size`) VALUES
(1, 375);

-- --------------------------------------------------------

--
-- Table structure for table `tbltime`
--

DROP TABLE IF EXISTS `tbltime`;
CREATE TABLE IF NOT EXISTS `tbltime` (
  `time_id` int(11) NOT NULL AUTO_INCREMENT,
  `time` int(11) NOT NULL,
  PRIMARY KEY (`time_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tblturf`
--

DROP TABLE IF EXISTS `tblturf`;
CREATE TABLE IF NOT EXISTS `tblturf` (
  `turf_id` int(11) NOT NULL AUTO_INCREMENT,
  `turfname` varchar(50) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `location_id` int(20) NOT NULL,
  `category_id` int(11) NOT NULL,
  `landmark` varchar(50) NOT NULL,
  `size` varchar(30) NOT NULL,
  `turfamount` bigint(20) NOT NULL,
  `image1` varchar(200) NOT NULL,
  `image2` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  PRIMARY KEY (`turf_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblturf`
--

INSERT INTO `tblturf` (`turf_id`, `turfname`, `owner_id`, `location_id`, `category_id`, `landmark`, `size`, `turfamount`, `image1`, `image2`, `description`) VALUES
(4, 'Anfield', 17, 1, 2, 'ITR junction', '17.652581 x 6.565985', 150, 'turf1.jpg', 'turf2.jpg', 'Greeny'),
(6, 'Play Zone', 18, 4, 7, 'Ranipuram', '14.652185 x 7.565956', 100, 'turf3.jpg', 'turf4.jpg', ''),
(7, 'Santiago', 21, 11, 2, 'St petesburrg junction', '17.65345 x 6.564595', 100, 'Anfield1697967598082.avif', 'MedellinSportsCity1695065516624.avif', 'Parking'),
(8, 'Silver Spirits Turf', 17, 6, 7, 'Near Nirmala School', '60 x 40', 150, 'turf4.jpg', 'anfield-mohamadwadi-pune-sports-bar-89nclk2zyg.avif', 'Greatest turf of all time');

-- --------------------------------------------------------

--
-- Table structure for table `tblturftime`
--

DROP TABLE IF EXISTS `tblturftime`;
CREATE TABLE IF NOT EXISTS `tblturftime` (
  `time_id` int(11) NOT NULL AUTO_INCREMENT,
  `turf_id` int(11) NOT NULL,
  `time` varchar(200) NOT NULL,
  PRIMARY KEY (`time_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblturftime`
--

INSERT INTO `tblturftime` (`time_id`, `turf_id`, `time`) VALUES
(7, 4, '10:00 P M-11:00 P M'),
(6, 4, '9:00AM-10:00AM'),
(5, 4, '8:00AM-9:00AM'),
(8, 7, '10:00-11:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_owner`
--

DROP TABLE IF EXISTS `tbl_owner`;
CREATE TABLE IF NOT EXISTS `tbl_owner` (
  `owner_id` int(11) NOT NULL AUTO_INCREMENT,
  `ownername` varchar(30) NOT NULL,
  `housename` varchar(30) NOT NULL,
  `district_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `email` varchar(30) NOT NULL,
  `pincode` int(11) NOT NULL,
  `contactno` bigint(20) NOT NULL,
  `proof` varchar(200) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `regdate` date NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`owner_id`)
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_owner`
--

INSERT INTO `tbl_owner` (`owner_id`, `ownername`, `housename`, `district_id`, `location_id`, `email`, `pincode`, `contactno`, `proof`, `username`, `password`, `regdate`, `status`) VALUES
(17, 'Rahul', 'Kizakkkedeth', 1, 1, 'rahul123@gmail.ccom', 686661, 9685461234, 'rahul1.jpg', 'rahul1145', 'iamrahul1877', '2024-09-04', 'accepted'),
(18, 'Nitin Krishnan', 'Puthenpureyideth', 2, 4, 'nitins@gmail.com', 686945, 9663322114, 'nitin.jpg', 'nitinishere', 'nitin2449', '2024-09-04', 'accepted'),
(19, 'Shalbin Hari', 'Keezithottathil', 3, 3, 'shalbyy@gmail.com', 656864, 9887744556, 'shalbin.jpg', 'shalby0998', 'shalbydasss', '2024-09-04', 'Requested'),
(20, 'Sivaprasad Unni', 'Parakkaparambil', 4, 12, 'siva@gmail.com', 686531, 9796521456, 'siva.jpg', 'sivaaaaa6765', 'sivans6789', '2024-09-04', 'Requested'),
(21, 'sooraj', 'kalarikkal', 2, 9, 'vr@gmail.com', 656869, 9895969362, '7daaf852c97fad7327644cb82266170c.jpg', 'sooraj89', 'sooraj89', '2024-09-11', 'accepted'),
(28, 'MANU', 'Keezithottathil', 1, 1, 'manuvingigo107@gmail.com', 457849, 9698632145, 'anfield-mohamadwadi-pune-sports-bar-89nclk2zyg.avif', 'manu', 'manu', '2024-10-16', 'Requested'),
(27, 'Ram', 'ramveetil', 3, 3, 'aryasreesst@gmail.com', 656869, 9698632145, 'cricket.jpg', 'ram', 'ram', '2024-10-07', 'Requested'),
(29, 'jithu', 'jithvilla', 1, 1, 'jithumonregi@gmail.com', 234567, 9089876543, '7.jpg', 'jithu', 'jithu', '2024-10-16', 'Requested');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
