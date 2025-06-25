-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 15, 2024 at 08:51 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `noob`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL,
  `Admin_Name` varchar(100) NOT NULL,
  `Admin_Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `Admin_Name`, `Admin_Password`) VALUES
(1, 'BHUMIKA', '12345678'),
(2, 'AMAN', '1234567'),
(5, 'DHRUP', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `book_data`
--

CREATE TABLE `book_data` (
  `id` int(100) NOT NULL,
  `bookname` text NOT NULL,
  `bookimg` varchar(250) NOT NULL,
  `bookpdf` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `book_data`
--

INSERT INTO `book_data` (`id`, `bookname`, `bookimg`, `bookpdf`) VALUES
(1, 'PHP', 'Uploads/aph1.jpg', 'Uploads/aph1.pdf'),
(2, 'FA', 'Uploads/fa.jpg', 'Uploads/fa.pdf'),
(3, 'Hacking', 'Uploads/eh1.jpg', 'Uploads/eh1.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `certificate`
--

CREATE TABLE `certificate` (
  `cid` int(11) NOT NULL,
  `cuser` varchar(200) NOT NULL,
  `cemail` varchar(200) NOT NULL,
  `course_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `certificate`
--

INSERT INTO `certificate` (`cid`, `cuser`, `cemail`, `course_name`) VALUES
(27, 'Aman Shrivastav', 'amanshrivastav20100@gmail.com', 'PHP'),
(28, 'Aman Shrivastav', 'amanshrivastav20100@gmail.com', 'PHP'),
(29, 'Aman Shrivastav', 'amanshrivastav20100@gmail.com', 'PHP'),
(30, 'Aman Shrivastav', 'amanshrivastav20100@gmail.com', 'PHP');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `con_id` int(10) NOT NULL,
  `cuser` varchar(100) NOT NULL,
  `cmail` varchar(150) NOT NULL,
  `mobile` varchar(100) NOT NULL,
  `comment` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`con_id`, `cuser`, `cmail`, `mobile`, `comment`) VALUES
(56, 'aman', 'amanshrivastav2010@gmail.com', '5454545445454', 'hi'),
(57, 'dhrup', 'dhrup@gmail.com', '2315122131', 'sqauquHAQS'),
(58, 'dhrup', 'whddjkw@gmail.com', '85687655', '46544GGDGR'),
(59, 'aman', 'amanshrivastav2010@gmail.com', '5454545445454', 'gyjd'),
(60, 'aman', 'amanshrivastav2010@gmail.com', '2315122131', 'fdgasdw'),
(61, 'aman', 'whddjkw@gmail.com', '5454545445454', 'cfvbx'),
(62, 'aman45', 'amansls@gmail.com', '54244455545', 'hello'),
(63, 'aman56', 'aman@gmailo.com', '6878445465', 'hejkaan'),
(64, 'Bhumi', 'bhumikagujar444@gmail.com', '9420998240', 'Is Certificate free or Paid?');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `vid` int(10) NOT NULL,
  `cname` varchar(200) NOT NULL,
  `cdesc` varchar(400) NOT NULL,
  `thumb` varchar(400) NOT NULL,
  `video1` varchar(400) NOT NULL,
  `video2` varchar(400) NOT NULL,
  `video3` varchar(400) NOT NULL,
  `video4` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`vid`, `cname`, `cdesc`, `thumb`, `video1`, `video2`, `video3`, `video4`) VALUES
(10, 'PHP', 'Learn PHP from Basics to Advance', 'media/4994252_6808_2.jpg', 'media/vid-9.mp4', 'media/vid-8.mp4', 'media/vid-7.mp4', 'media/vid-6.mp4'),
(11, 'JAVA', 'JAVA  Tutorial for Beginners', 'media/Core-Java-Training.jpg', 'media/vid-5.mp4', 'media/vid-4.mp4', 'media/vid-3.mp4', 'media/vid-2.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `registered_user`
--

CREATE TABLE `registered_user` (
  `id` int(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `verification_code` varchar(255) NOT NULL,
  `is_verified` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Dumping data for table `registered_user`
--

INSERT INTO `registered_user` (`id`, `full_name`, `username`, `email`, `password`, `verification_code`, `is_verified`) VALUES
(3, 'Dhrup', 'dhrup1', 'chauhandhrup9@gmail.com', '$2y$10$TwF9M9qiLqM8xgvWddFI1uptBHNlOF1LxnRDs4Qm70Q3Yo/QDoAry', '1e8d6e79248fd2f1148276e78692da3dce2c53b6', 1),
(6, 'Aman Shrivastav', 'aman', 'amanshrivastav20100@gmail.com', '', '8bd3a3ae0b1b60a104198974bb35eea52cdf5287', 1),
(7, 'Ritik', 'ritik', 'rms201020020@gmail.com', '', '30cb0d06f6fd0b8c16d470d8d9426f93ce2f84c5', 0),
(8, 'Ritik', 'Rutik1', 'rms20102000@gmail.com', '$2y$10$aO4ZTwZkN4FHpDkr8TzhQ.NX0JGrwKh5hXXRuO/JnU5w56TgxlMvq', 'a4cf6135e98be0698fd055e4bdc5c40d639f5822', 0),
(9, 'aman', 'aman1', 'amanshrivastav2010@gmail.com', '$2y$10$B1eOYjg/bm8pSDIJOPDoVe0qGn0rzxORza2hKhpl2MQhs1rHVqqmK', 'cf8a606f17fc2014816b74f9b8a5c0dbab822dc3', 1);

-- --------------------------------------------------------

--
-- Table structure for table `userinfodata`
--

CREATE TABLE `userinfodata` (
  `id` int(250) NOT NULL,
  `user` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `email` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `mobile` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `comment` varchar(250) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_cs;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_data`
--
ALTER TABLE `book_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificate`
--
ALTER TABLE `certificate`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`vid`);

--
-- Indexes for table `registered_user`
--
ALTER TABLE `registered_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `userinfodata`
--
ALTER TABLE `userinfodata`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `certificate`
--
ALTER TABLE `certificate`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `con_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `vid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `registered_user`
--
ALTER TABLE `registered_user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
