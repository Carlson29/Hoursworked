-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2023 at 12:36 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `workhours`
--

-- --------------------------------------------------------

--
-- Table structure for table `admincompany`
--

CREATE TABLE `admincompany` (
  `companyId` int(11) NOT NULL,
  `mainAdminId` int(11) NOT NULL,
  `subordinateId` int(11) NOT NULL,
  `clientAdminId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admincompany`
--

INSERT INTO `admincompany` (`companyId`, `mainAdminId`, `subordinateId`, `clientAdminId`) VALUES
(1, 0, 2, 0),
(2, 0, 0, 3),
(3, 0, 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `adminId` int(11) NOT NULL,
  `firstName` varchar(11) NOT NULL,
  `lastName` varchar(11) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password` varchar(534) NOT NULL,
  `userType` int(11) NOT NULL,
  `dateJoint` datetime NOT NULL DEFAULT current_timestamp(),
  `gender` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`adminId`, `firstName`, `lastName`, `email`, `password`, `userType`, `dateJoint`, `gender`) VALUES
(1, 'carlson', 'wadeh', 'kometacarlson@gmail.com', '$2y$10$TTUKL5fi01KVWDypSj1bSuNiU3bpzm0YHxI08Le34KoZLH3Nc2WvS', 1, '2023-03-27 01:10:36', 'M'),
(2, 'caleb', 'Emma', 'kometacarl@gmail.com', '$2y$10$KFnyDg3PoelOW8bY2RoHo.f8X85qNADlrOnLuHuWcOxNdlwJOkUeK', 2, '2023-04-06 18:41:48', 'M'),
(3, 'Ruth', 'Nao', 'kometacarl29@gmail.com', '$2y$10$cmL36yt5A5UPENE.SrZGi.bcHCFD7wzSplBtoNpzNMHsF0dqU7h4a', 3, '2023-04-06 18:43:09', 'F');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `companyId` int(11) NOT NULL,
  `companyName` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`companyId`, `companyName`) VALUES
(1, 'givenchy'),
(2, 'Nike'),
(3, 'prada');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `employeeId` int(11) NOT NULL,
  `companyId` int(11) NOT NULL,
  `employeeName` varchar(24) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`employeeId`, `companyId`, `employeeName`) VALUES
(1, 1, 'Designer'),
(2, 1, 'Mr Carl'),
(3, 2, 'joe');

-- --------------------------------------------------------

--
-- Table structure for table `employeeanddate`
--

CREATE TABLE `employeeanddate` (
  `employeeId` int(11) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `hours` int(11) NOT NULL,
  `minutes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employeeanddate`
--

INSERT INTO `employeeanddate` (`employeeId`, `date`, `hours`, `minutes`) VALUES
(3, '2023-04-11', 2, 0),
(2, '2023-04-11', 2, 3),
(1, '2023-04-11', 3, 0),
(1, '2023-04-10', 0, 4),
(1, '2023-04-04', 3, 3),
(1, '2023-04-14', 3, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admincompany`
--
ALTER TABLE `admincompany`
  ADD KEY `FK_companyId` (`companyId`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`adminId`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`companyId`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employeeId`),
  ADD KEY `FK_companyId3` (`companyId`);

--
-- Indexes for table `employeeanddate`
--
ALTER TABLE `employeeanddate`
  ADD KEY `fk_employeeId1` (`employeeId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `adminId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `companyId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `employeeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admincompany`
--
ALTER TABLE `admincompany`
  ADD CONSTRAINT `FK_companyId` FOREIGN KEY (`companyId`) REFERENCES `company` (`companyId`);

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `FK_companyId3` FOREIGN KEY (`companyId`) REFERENCES `company` (`companyId`);

--
-- Constraints for table `employeeanddate`
--
ALTER TABLE `employeeanddate`
  ADD CONSTRAINT `fk_employeeId1` FOREIGN KEY (`employeeId`) REFERENCES `employee` (`employeeId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
