-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 30, 2026 at 07:25 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u482911294_capstone`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appId` int(10) NOT NULL,
  `ownerId` int(10) NOT NULL,
  `servId` int(10) NOT NULL,
  `petId` int(10) NOT NULL,
  `vetId` int(10) NOT NULL,
  `appSpecificPurpose` text NOT NULL,
  `appStart` time NOT NULL,
  `appEnd` time NOT NULL,
  `appDate` date NOT NULL,
  `appType` varchar(50) NOT NULL DEFAULT 'Next Schedule',
  `appStatus` varchar(30) NOT NULL DEFAULT 'Pending',
  `email_sent` int(2) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `app_booking`
--

CREATE TABLE `app_booking` (
  `bookId` int(10) NOT NULL,
  `appId` int(10) NOT NULL,
  `schedId` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `next_appsched`
--

CREATE TABLE `next_appsched` (
  `n_schedId` int(10) NOT NULL,
  `histId` int(10) NOT NULL,
  `appId` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `notifId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `notifTitle` varchar(50) NOT NULL,
  `notifMsg` varchar(255) NOT NULL,
  `notifStatus` varchar(30) NOT NULL DEFAULT 'UNREAD',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pet`
--

CREATE TABLE `pet` (
  `petId` int(10) NOT NULL,
  `ownerId` int(10) NOT NULL,
  `petName` varchar(50) NOT NULL,
  `petType` varchar(50) NOT NULL,
  `petBreed` varchar(100) NOT NULL,
  `petBday` date NOT NULL,
  `petWeight` decimal(10,2) NOT NULL,
  `petProfile` varchar(255) NOT NULL,
  `petStatus` varchar(30) NOT NULL DEFAULT 'Enabled',
  `petClinicState` varchar(30) NOT NULL DEFAULT 'Verified',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petmedhist`
--

CREATE TABLE `petmedhist` (
  `histId` int(10) NOT NULL,
  `servconId` int(10) NOT NULL,
  `histUpdated_weight` decimal(10,2) NOT NULL,
  `histDiagnosis` text NOT NULL,
  `histTreatment` text NOT NULL,
  `histPrescription` text NOT NULL,
  `histVitalsign` text NOT NULL,
  `histNote` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pet_owner`
--

CREATE TABLE `pet_owner` (
  `ownerId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `ownerFname` varchar(50) NOT NULL,
  `ownerMname` varchar(50) NOT NULL,
  `ownerSurname` varchar(50) NOT NULL,
  `ownerCpnum` varchar(15) NOT NULL,
  `ownerAddress` varchar(255) NOT NULL,
  `ownerProfile` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_owner`
--

INSERT INTO `pet_owner` (`ownerId`, `userId`, `ownerFname`, `ownerMname`, `ownerSurname`, `ownerCpnum`, `ownerAddress`, `ownerProfile`, `created_at`, `updated_at`) VALUES
(18, 31, 'Jun', 'Roger', 'Barbante', '09145688726', 'SMB', '', '2025-11-20 08:59:08', '2025-11-20 08:59:08'),
(19, 33, 'Josuhua', '', 'Garcia', '09317088327', 'San Ildefonso Bulacan', '', '2026-04-29 23:27:36', '2026-04-29 23:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `prodId` int(10) NOT NULL,
  `prodcatId` int(10) NOT NULL,
  `prodName` varchar(100) NOT NULL,
  `prodDesc` text NOT NULL,
  `prodPrice` decimal(10,2) NOT NULL,
  `prodStock` int(10) NOT NULL,
  `prodLevelBnotif` int(10) NOT NULL,
  `prodImage` varchar(255) NOT NULL,
  `prodStatus` varchar(30) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_category`
--

CREATE TABLE `product_category` (
  `prodcatId` int(10) NOT NULL,
  `prodType` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_stock_in`
--

CREATE TABLE `product_stock_in` (
  `stockinId` int(10) NOT NULL,
  `prodId` int(10) NOT NULL,
  `stockinQTY` int(10) NOT NULL,
  `stockinExpiry` date NOT NULL,
  `stockinStatus` varchar(30) NOT NULL,
  `notif_sent` int(2) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_stock_out`
--

CREATE TABLE `product_stock_out` (
  `stockoutId` int(10) NOT NULL,
  `prodId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `stockoutQTY` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `revId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `revName` varchar(50) NOT NULL,
  `revRating` decimal(2,1) NOT NULL,
  `revComment` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `schedId` int(10) NOT NULL,
  `schedDate` date NOT NULL,
  `schedStart` time NOT NULL,
  `schedEnd` time NOT NULL,
  `schedStatus` varchar(30) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `servId` int(10) NOT NULL,
  `servcatId` int(10) NOT NULL,
  `servName` varchar(50) NOT NULL,
  `servPrice` varchar(20) NOT NULL,
  `servDesc` text NOT NULL,
  `servStatus` varchar(30) NOT NULL DEFAULT 'Available',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_category`
--

CREATE TABLE `service_category` (
  `servcatId` int(10) NOT NULL,
  `servType` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_conducted`
--

CREATE TABLE `service_conducted` (
  `servconId` int(10) NOT NULL,
  `servId` int(10) NOT NULL,
  `ownerId` int(10) NOT NULL,
  `petId` int(10) NOT NULL,
  `vetId` int(10) NOT NULL,
  `staffId` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_product_used`
--

CREATE TABLE `service_product_used` (
  `servprodId` int(10) NOT NULL,
  `stockoutId` int(10) NOT NULL,
  `servconId` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `useraccount`
--

CREATE TABLE `useraccount` (
  `userId` int(11) NOT NULL,
  `userType` varchar(30) NOT NULL,
  `userEmail` varchar(255) NOT NULL,
  `userPassword` varchar(255) NOT NULL,
  `userOtp` varchar(10) NOT NULL,
  `userStatus` varchar(30) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `useraccount`
--

INSERT INTO `useraccount` (`userId`, `userType`, `userEmail`, `userPassword`, `userOtp`, `userStatus`, `created_at`, `updated_at`) VALUES
(29, 'vet_owner', 'chatenrico2@gmail.com', '$2y$10$xeJ92ONU5HapGaOdlHECfOJktVsg1FXAM9X.TPRJENYcR6J4aAP02', '', 'Verified', '2025-11-20 00:13:13', '2025-11-20 05:13:16'),
(30, 'admin', 'johngabrielcompleto.basc@gmail.com', '$2y$10$7VWpqiqmUyhONcOKz1yso.hcYysyy0BCbb2g6jofFUGNHSgBjHyZy', '', 'Verified', '2025-11-20 00:50:22', '2026-03-21 10:29:55'),
(31, 'pet_owner', 'jun500677@gmail.com', '$2y$10$MtRZ5I2OihxTklK1n1z6l.WyS1XFZprFSUm10Rat7T7vQuv5Qks5C', '', 'Verified', '2025-11-20 08:59:08', '2025-11-20 09:02:03'),
(32, 'vet_staff', 'gabrielcompleto3433@gmail.com', '$2y$10$JBp5Fr3.xCep5HO1tkkfF.0fYZNzy6z9ZR2rVNbQfH8laK3lrTj.i', '', 'Verified', '2025-11-20 08:59:38', '2025-11-20 09:02:08'),
(33, 'pet_owner', 'joshuagarcia@gmail.com', '$2y$10$zzK/Ei/X2xD6DJcOWO6hcuCsLRftwau9Rp4pfQr3fSEBbXjoFRVWy', '', 'Unverified', '2026-04-29 23:27:36', '2026-04-29 23:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `useractivities`
--

CREATE TABLE `useractivities` (
  `actId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `actLog` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `useractivities`
--

INSERT INTO `useractivities` (`actId`, `userId`, `actLog`, `created_at`, `updated_at`) VALUES
(1630, 29, 'User charlotte@gmail.com has logged in.', '2025-11-20 08:38:56', '2025-11-20 08:38:56'),
(1631, 29, 'User charlotte@gmail.com has logged out.', '2025-11-20 08:56:42', '2025-11-20 08:56:42'),
(1632, 29, 'User charlotte@gmail.com has logged in.', '2025-11-20 08:57:00', '2025-11-20 08:57:00'),
(1633, 29, 'User charlotte@gmail.com has changed his/her password.', '2025-11-20 08:57:23', '2025-11-20 08:57:23'),
(1634, 29, 'User charlotte@gmail.com has logged in.', '2025-11-20 08:57:27', '2025-11-20 08:57:27'),
(1635, 29, 'User charlotte@gmail.com has logged out.', '2025-11-20 08:57:32', '2025-11-20 08:57:32'),
(1636, 31, 'User jun500677@gmail.com a petowner has signed up successfully.', '2025-11-20 08:59:08', '2025-11-20 08:59:08'),
(1637, 32, 'User gabrielcompleto3433@gmail.com a staff has signed up successfully.', '2025-11-20 08:59:38', '2025-11-20 08:59:38'),
(1638, 29, 'User charlotte@gmail.com has logged in.', '2025-11-20 08:59:46', '2025-11-20 08:59:46'),
(1639, 29, 'User charlotte@gmail.com has logged in.', '2025-11-20 09:01:43', '2025-11-20 09:01:43'),
(1640, 29, 'User charlotte@gmail.com have accepted entry request of a pet owner', '2025-11-20 09:02:03', '2025-11-20 09:02:03'),
(1641, 29, 'User charlotte@gmail.com have accepted entry request of a staff', '2025-11-20 09:02:08', '2025-11-20 09:02:08'),
(1642, 29, 'User charlotte@gmail.com has logged out.', '2025-11-20 09:02:22', '2025-11-20 09:02:22'),
(1643, 30, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2025-12-09 16:19:31', '2025-12-09 16:19:31'),
(1644, 30, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2025-12-09 16:20:01', '2025-12-09 16:20:01'),
(1645, 30, 'User johngabrielcompleto.basc@gmail.com has request an OTP for password changing.', '2026-02-16 11:44:30', '2026-02-16 11:44:30'),
(1646, 30, 'User johngabrielcompleto.basc@gmail.com has validated his/her OTP for password changing.', '2026-02-16 11:44:53', '2026-02-16 11:44:53'),
(1647, 30, 'User johngabrielcompleto.basc@gmail.com has successfully changed his/her password.', '2026-02-16 11:45:10', '2026-02-16 11:45:10'),
(1648, 30, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2026-02-16 11:45:17', '2026-02-16 11:45:17'),
(1649, 30, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2026-02-16 11:48:01', '2026-02-16 11:48:01'),
(1650, 30, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2026-02-16 15:55:33', '2026-02-16 15:55:33'),
(1651, 30, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2026-02-16 15:56:20', '2026-02-16 15:56:20'),
(1652, 30, 'User johngabrielcompleto.basc@gmail.com has request an OTP for password changing.', '2026-03-21 10:29:20', '2026-03-21 10:29:20'),
(1653, 30, 'User johngabrielcompleto.basc@gmail.com has validated his/her OTP for password changing.', '2026-03-21 10:29:40', '2026-03-21 10:29:40'),
(1654, 30, 'User johngabrielcompleto.basc@gmail.com has successfully changed his/her password.', '2026-03-21 10:29:55', '2026-03-21 10:29:55'),
(1655, 30, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2026-03-21 10:30:09', '2026-03-21 10:30:09'),
(1656, 30, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2026-03-21 10:33:23', '2026-03-21 10:33:23'),
(1657, 30, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2026-03-23 09:53:41', '2026-03-23 09:53:41'),
(1658, 30, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2026-03-23 09:55:34', '2026-03-23 09:55:34'),
(1659, 33, 'User joshuagarcia@gmail.com a petowner has signed up successfully.', '2026-04-29 23:27:36', '2026-04-29 23:27:36'),
(1660, 33, 'User joshuagarcia@gmail.com has logged in.', '2026-04-29 23:27:57', '2026-04-29 23:27:57'),
(1661, 33, 'User joshuagarcia@gmail.com has logged out.', '2026-04-29 23:28:08', '2026-04-29 23:28:08');

-- --------------------------------------------------------

--
-- Table structure for table `vet_owner`
--

CREATE TABLE `vet_owner` (
  `vetId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `vetFname` varchar(50) NOT NULL,
  `vetMname` varchar(50) NOT NULL,
  `vetSurname` varchar(50) NOT NULL,
  `vetProfile` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vet_owner`
--

INSERT INTO `vet_owner` (`vetId`, `userId`, `vetFname`, `vetMname`, `vetSurname`, `vetProfile`, `created_at`, `updated_at`) VALUES
(4, 29, 'Charlotte', 'Villacorta', 'Salvador', '', '2025-11-20 00:37:16', '2025-11-20 00:37:16'),
(5, 30, 'John Gabriel', '', 'Completo', '', '2025-11-20 00:51:10', '2025-11-20 00:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `vet_staff`
--

CREATE TABLE `vet_staff` (
  `staffId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `staffFname` varchar(50) NOT NULL,
  `staffMname` varchar(50) NOT NULL,
  `staffSurname` varchar(50) NOT NULL,
  `staffCpnum` varchar(15) NOT NULL,
  `staffAddress` varchar(255) NOT NULL,
  `staffProfile` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vet_staff`
--

INSERT INTO `vet_staff` (`staffId`, `userId`, `staffFname`, `staffMname`, `staffSurname`, `staffCpnum`, `staffAddress`, `staffProfile`, `created_at`, `updated_at`) VALUES
(12, 32, 'John Gabriel', '', 'Completo', '09123456782', 'Jonop, Malinao. Albay', '', '2025-11-20 08:59:38', '2025-11-20 08:59:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appId`),
  ADD KEY `ownerId` (`ownerId`),
  ADD KEY `petId` (`petId`),
  ADD KEY `servId` (`servId`),
  ADD KEY `vetId` (`vetId`);

--
-- Indexes for table `app_booking`
--
ALTER TABLE `app_booking`
  ADD PRIMARY KEY (`bookId`),
  ADD KEY `appId` (`appId`),
  ADD KEY `schedId` (`schedId`);

--
-- Indexes for table `next_appsched`
--
ALTER TABLE `next_appsched`
  ADD PRIMARY KEY (`n_schedId`),
  ADD KEY `appId` (`appId`),
  ADD KEY `histId` (`histId`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`notifId`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `pet`
--
ALTER TABLE `pet`
  ADD PRIMARY KEY (`petId`),
  ADD KEY `ownerId` (`ownerId`);

--
-- Indexes for table `petmedhist`
--
ALTER TABLE `petmedhist`
  ADD PRIMARY KEY (`histId`),
  ADD KEY `servconId` (`servconId`);

--
-- Indexes for table `pet_owner`
--
ALTER TABLE `pet_owner`
  ADD PRIMARY KEY (`ownerId`),
  ADD KEY `pet_owner_ibfk_1` (`userId`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`prodId`),
  ADD KEY `prodcatId` (`prodcatId`);

--
-- Indexes for table `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`prodcatId`);

--
-- Indexes for table `product_stock_in`
--
ALTER TABLE `product_stock_in`
  ADD PRIMARY KEY (`stockinId`),
  ADD KEY `prodId` (`prodId`);

--
-- Indexes for table `product_stock_out`
--
ALTER TABLE `product_stock_out`
  ADD PRIMARY KEY (`stockoutId`),
  ADD KEY `prodId` (`prodId`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`revId`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`schedId`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`servId`),
  ADD KEY `servcatId` (`servcatId`);

--
-- Indexes for table `service_category`
--
ALTER TABLE `service_category`
  ADD PRIMARY KEY (`servcatId`);

--
-- Indexes for table `service_conducted`
--
ALTER TABLE `service_conducted`
  ADD PRIMARY KEY (`servconId`),
  ADD KEY `ownerId` (`ownerId`),
  ADD KEY `petId` (`petId`),
  ADD KEY `servId` (`servId`),
  ADD KEY `staffId` (`staffId`),
  ADD KEY `vetId` (`vetId`);

--
-- Indexes for table `service_product_used`
--
ALTER TABLE `service_product_used`
  ADD PRIMARY KEY (`servprodId`),
  ADD KEY `servconId` (`servconId`),
  ADD KEY `stockoutId` (`stockoutId`);

--
-- Indexes for table `useraccount`
--
ALTER TABLE `useraccount`
  ADD PRIMARY KEY (`userId`);

--
-- Indexes for table `useractivities`
--
ALTER TABLE `useractivities`
  ADD PRIMARY KEY (`actId`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `vet_owner`
--
ALTER TABLE `vet_owner`
  ADD PRIMARY KEY (`vetId`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `vet_staff`
--
ALTER TABLE `vet_staff`
  ADD PRIMARY KEY (`staffId`),
  ADD KEY `userId` (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `app_booking`
--
ALTER TABLE `app_booking`
  MODIFY `bookId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `next_appsched`
--
ALTER TABLE `next_appsched`
  MODIFY `n_schedId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `notifId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=202;

--
-- AUTO_INCREMENT for table `pet`
--
ALTER TABLE `pet`
  MODIFY `petId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `petmedhist`
--
ALTER TABLE `petmedhist`
  MODIFY `histId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `pet_owner`
--
ALTER TABLE `pet_owner`
  MODIFY `ownerId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `prodId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `prodcatId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `product_stock_in`
--
ALTER TABLE `product_stock_in`
  MODIFY `stockinId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `product_stock_out`
--
ALTER TABLE `product_stock_out`
  MODIFY `stockoutId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `revId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `schedId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `servId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `service_category`
--
ALTER TABLE `service_category`
  MODIFY `servcatId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `service_conducted`
--
ALTER TABLE `service_conducted`
  MODIFY `servconId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `service_product_used`
--
ALTER TABLE `service_product_used`
  MODIFY `servprodId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `useraccount`
--
ALTER TABLE `useraccount`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `useractivities`
--
ALTER TABLE `useractivities`
  MODIFY `actId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1662;

--
-- AUTO_INCREMENT for table `vet_owner`
--
ALTER TABLE `vet_owner`
  MODIFY `vetId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vet_staff`
--
ALTER TABLE `vet_staff`
  MODIFY `staffId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`ownerId`) REFERENCES `pet_owner` (`ownerId`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`petId`) REFERENCES `pet` (`petId`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`servId`) REFERENCES `service` (`servId`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_4` FOREIGN KEY (`vetId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `app_booking`
--
ALTER TABLE `app_booking`
  ADD CONSTRAINT `app_booking_ibfk_1` FOREIGN KEY (`appId`) REFERENCES `appointment` (`appId`) ON DELETE CASCADE,
  ADD CONSTRAINT `app_booking_ibfk_2` FOREIGN KEY (`schedId`) REFERENCES `schedule` (`schedId`) ON DELETE CASCADE;

--
-- Constraints for table `next_appsched`
--
ALTER TABLE `next_appsched`
  ADD CONSTRAINT `next_appsched_ibfk_1` FOREIGN KEY (`appId`) REFERENCES `appointment` (`appId`) ON DELETE CASCADE,
  ADD CONSTRAINT `next_appsched_ibfk_2` FOREIGN KEY (`histId`) REFERENCES `petmedhist` (`histId`) ON DELETE CASCADE;

--
-- Constraints for table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `notification_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `pet`
--
ALTER TABLE `pet`
  ADD CONSTRAINT `pet_ibfk_1` FOREIGN KEY (`ownerId`) REFERENCES `pet_owner` (`ownerId`) ON DELETE CASCADE;

--
-- Constraints for table `petmedhist`
--
ALTER TABLE `petmedhist`
  ADD CONSTRAINT `petmedhist_ibfk_1` FOREIGN KEY (`servconId`) REFERENCES `service_conducted` (`servconId`) ON DELETE CASCADE;

--
-- Constraints for table `pet_owner`
--
ALTER TABLE `pet_owner`
  ADD CONSTRAINT `pet_owner_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`prodcatId`) REFERENCES `product_category` (`prodcatId`) ON DELETE CASCADE;

--
-- Constraints for table `product_stock_in`
--
ALTER TABLE `product_stock_in`
  ADD CONSTRAINT `product_stock_in_ibfk_1` FOREIGN KEY (`prodId`) REFERENCES `product` (`prodId`) ON DELETE CASCADE;

--
-- Constraints for table `product_stock_out`
--
ALTER TABLE `product_stock_out`
  ADD CONSTRAINT `product_stock_out_ibfk_1` FOREIGN KEY (`prodId`) REFERENCES `product` (`prodId`) ON DELETE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`servcatId`) REFERENCES `service_category` (`servcatId`) ON DELETE CASCADE;

--
-- Constraints for table `service_conducted`
--
ALTER TABLE `service_conducted`
  ADD CONSTRAINT `service_conducted_ibfk_1` FOREIGN KEY (`ownerId`) REFERENCES `pet_owner` (`ownerId`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_conducted_ibfk_2` FOREIGN KEY (`petId`) REFERENCES `pet` (`petId`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_conducted_ibfk_3` FOREIGN KEY (`servId`) REFERENCES `service` (`servId`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_conducted_ibfk_4` FOREIGN KEY (`staffId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_conducted_ibfk_5` FOREIGN KEY (`vetId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `service_product_used`
--
ALTER TABLE `service_product_used`
  ADD CONSTRAINT `service_product_used_ibfk_1` FOREIGN KEY (`servconId`) REFERENCES `service_conducted` (`servconId`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_product_used_ibfk_2` FOREIGN KEY (`stockoutId`) REFERENCES `product_stock_out` (`stockoutId`) ON DELETE CASCADE;

--
-- Constraints for table `useractivities`
--
ALTER TABLE `useractivities`
  ADD CONSTRAINT `useractivities_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `vet_owner`
--
ALTER TABLE `vet_owner`
  ADD CONSTRAINT `vet_owner_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `vet_staff`
--
ALTER TABLE `vet_staff`
  ADD CONSTRAINT `vet_staff_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `useraccount` (`userId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
