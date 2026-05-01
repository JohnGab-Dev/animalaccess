-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2025 at 12:44 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `capstone`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appId`, `ownerId`, `servId`, `petId`, `vetId`, `appSpecificPurpose`, `appStart`, `appEnd`, `appDate`, `appType`, `appStatus`, `email_sent`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'Deworming', '09:00:00', '10:00:00', '2025-10-01', 'Next Schedule', 'Pending', 0, '2025-09-30 18:40:27', '2025-09-30 18:40:27');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `next_appsched`
--

INSERT INTO `next_appsched` (`n_schedId`, `histId`, `appId`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-09-30 18:40:27', '2025-09-30 18:40:27');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pet`
--

INSERT INTO `pet` (`petId`, `ownerId`, `petName`, `petType`, `petBreed`, `petBday`, `petWeight`, `petProfile`, `petStatus`, `created_at`, `updated_at`) VALUES
(1, 1, 'Potchi', 'Dog', 'Shitzu', '2025-06-04', '9.50', '', 'Enabled', '2025-09-30 18:37:13', '2025-09-30 18:37:37');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `petmedhist`
--

INSERT INTO `petmedhist` (`histId`, `servconId`, `histUpdated_weight`, `histDiagnosis`, `histTreatment`, `histPrescription`, `histVitalsign`, `histNote`, `created_at`, `updated_at`) VALUES
(1, 1, '9.50', 'N/A', 'N/A', 'N/A', 'Normal', 'N/A', '2025-09-30 18:40:27', '2025-09-30 18:40:27');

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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pet_owner`
--

INSERT INTO `pet_owner` (`ownerId`, `userId`, `ownerFname`, `ownerMname`, `ownerSurname`, `ownerCpnum`, `ownerAddress`, `created_at`, `updated_at`) VALUES
(1, 4, 'Jun', '', 'Barbante', '09324534534', 'Malibay, San Miguel, Bulacan', '2025-09-30 16:54:28', '2025-09-30 16:54:28');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`prodId`, `prodcatId`, `prodName`, `prodDesc`, `prodPrice`, `prodStock`, `prodLevelBnotif`, `prodImage`, `prodStatus`, `created_at`, `updated_at`) VALUES
(1, 1, 'Animal Science Multivitamin', 'Vitamins for pet', '500.00', 11, 2, '1759228514_e9ce2107a68674fe6521.png', 'Good', '2025-09-30 18:35:14', '2025-09-30 18:41:06');

-- --------------------------------------------------------

--
-- Table structure for table `product_category`
--

CREATE TABLE `product_category` (
  `prodcatId` int(10) NOT NULL,
  `prodType` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_category`
--

INSERT INTO `product_category` (`prodcatId`, `prodType`, `created_at`, `updated_at`) VALUES
(1, 'Medication', '2025-09-30 18:34:01', '2025-09-30 18:34:01');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_stock_in`
--

INSERT INTO `product_stock_in` (`stockinId`, `prodId`, `stockinQTY`, `stockinExpiry`, `stockinStatus`, `notif_sent`, `created_at`, `updated_at`) VALUES
(1, 1, 10, '2027-08-01', 'Good', 0, '2025-09-30 18:35:14', '2025-09-30 18:35:14'),
(2, 1, 2, '2028-08-01', 'Good', 0, '2025-09-30 18:36:00', '2025-09-30 18:36:00');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_stock_out`
--

INSERT INTO `product_stock_out` (`stockoutId`, `prodId`, `userId`, `stockoutQTY`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2025-09-30 18:41:06', '2025-09-30 18:41:06');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`schedId`, `schedDate`, `schedStart`, `schedEnd`, `schedStatus`, `created_at`, `updated_at`) VALUES
(1, '2025-09-30', '18:00:00', '19:00:00', 'Available', '2025-09-30 17:59:05', '2025-09-30 17:59:05');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`servId`, `servcatId`, `servName`, `servPrice`, `servDesc`, `servStatus`, `created_at`, `updated_at`) VALUES
(1, 2, '6 in  1 vaccine', '200-400', 'Vaccine for your pet.\r\n', 'Available', '2025-09-30 18:03:31', '2025-09-30 18:03:31');

-- --------------------------------------------------------

--
-- Table structure for table `service_category`
--

CREATE TABLE `service_category` (
  `servcatId` int(10) NOT NULL,
  `servType` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_category`
--

INSERT INTO `service_category` (`servcatId`, `servType`, `created_at`, `updated_at`) VALUES
(1, 'Grooming', '2025-09-30 18:01:17', '2025-09-30 18:01:17'),
(2, 'Vaccination', '2025-09-30 18:03:03', '2025-09-30 18:03:03');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_conducted`
--

INSERT INTO `service_conducted` (`servconId`, `servId`, `ownerId`, `petId`, `vetId`, `staffId`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 3, '2025-09-30 18:40:27', '2025-09-30 18:40:27');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_product_used`
--

INSERT INTO `service_product_used` (`servprodId`, `stockoutId`, `servconId`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-09-30 18:41:06', '2025-09-30 18:41:06');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `useraccount`
--

INSERT INTO `useraccount` (`userId`, `userType`, `userEmail`, `userPassword`, `userOtp`, `userStatus`, `created_at`, `updated_at`) VALUES
(1, 'vet_owner', 'charlotte@gmail.com', '$2y$10$8Q5HdhoIPKO/MiHtIHWeIuFZdhNR5pn/E4f2LZYZ4OubTB0L78BDi', '', 'Verified', '2025-09-30 17:05:21', '2025-09-30 17:05:21'),
(2, 'admin', 'johngabrielcompleto.basc@gmail.com', '$2y$10$aoIqD.MAvi3vopRKn8P8Z.VqojvPOV2/XkLRXTdZNQPOrH/C9oARy', '', 'Verified', '2025-09-30 17:05:21', '2025-09-30 17:10:47'),
(3, 'vet_staff', 'gabrielcompleto3433@gmail.com', '$2y$10$8Q5HdhoIPKO/MiHtIHWeIuFZdhNR5pn/E4f2LZYZ4OubTB0L78BDi', '', 'Verified', '2025-09-30 16:51:57', '2025-09-30 18:15:24'),
(4, 'pet_owner', 'jun500677@gmail.com', '$2y$10$Xovc1gV/B6l24.gltGDGWeJh0yJZj5bp8MwEsUWjzgSwzgIjeRICa', '', 'Verified', '2025-09-30 16:54:28', '2025-09-30 18:15:18');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `useractivities`
--

INSERT INTO `useractivities` (`actId`, `userId`, `actLog`, `created_at`, `updated_at`) VALUES
(5, 3, 'User gabrielcompleto3433@gmail.com a staff has signed up successfully.', '2025-09-30 16:51:58', '2025-09-30 16:51:58'),
(6, 4, 'User jun500677@gmail.com a petowner has signed up successfully.', '2025-09-30 16:54:28', '2025-09-30 16:54:28'),
(10, 1, 'User charlotte@gmail.com has logged out.', '2025-09-30 17:08:24', '2025-09-30 17:08:24'),
(11, 2, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2025-09-30 17:08:42', '2025-09-30 17:08:42'),
(12, 2, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2025-09-30 17:09:37', '2025-09-30 17:09:37'),
(13, 2, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2025-09-30 17:09:43', '2025-09-30 17:09:43'),
(14, 2, 'User johngabrielcompleto.basc@gmail.com has request an OTP for password changing.', '2025-09-30 17:10:07', '2025-09-30 17:10:07'),
(15, 2, 'User johngabrielcompleto.basc@gmail.com has validated his/her OTP for password changing.', '2025-09-30 17:10:37', '2025-09-30 17:10:37'),
(16, 2, 'User johngabrielcompleto.basc@gmail.com has successfully changed his/her password.', '2025-09-30 17:10:47', '2025-09-30 17:10:47'),
(17, 2, 'User johngabrielcompleto.basc@gmail.com has logged in.', '2025-09-30 17:10:59', '2025-09-30 17:10:59'),
(18, 2, 'User johngabrielcompleto.basc@gmail.com have added a new schedule for.2025-09-30 starting 18:00 to 19:00.', '2025-09-30 17:59:05', '2025-09-30 17:59:05'),
(19, 2, 'User johngabrielcompleto.basc@gmail.com have added a new service category Grooming.', '2025-09-30 18:01:17', '2025-09-30 18:01:17'),
(20, 2, 'User johngabrielcompleto.basc@gmail.com have added a new service category Vaccination.', '2025-09-30 18:03:03', '2025-09-30 18:03:03'),
(21, 2, 'User johngabrielcompleto.basc@gmail.com have accepted entry request of a pet owner', '2025-09-30 18:15:18', '2025-09-30 18:15:18'),
(22, 2, 'User johngabrielcompleto.basc@gmail.com have accepted entry request of a staff', '2025-09-30 18:15:24', '2025-09-30 18:15:24'),
(23, 2, 'User johngabrielcompleto.basc@gmail.com have added a products category.', '2025-09-30 18:34:01', '2025-09-30 18:34:01'),
(24, 2, 'User johngabrielcompleto.basc@gmail.com have added a new product Animal Science Multivitamin.', '2025-09-30 18:35:14', '2025-09-30 18:35:14'),
(25, 2, 'User johngabrielcompleto.basc@gmail.com have inserted a new batch of product stocks.', '2025-09-30 18:36:00', '2025-09-30 18:36:00'),
(26, 2, 'User johngabrielcompleto.basc@gmail.com has added new pet named .Potchi', '2025-09-30 18:37:13', '2025-09-30 18:37:13'),
(27, 2, 'User johngabrielcompleto.basc@gmail.com has updated pet information of .Potchi.', '2025-09-30 18:37:37', '2025-09-30 18:37:37'),
(28, 2, 'User johngabrielcompleto.basc@gmail.com has logged out.', '2025-09-30 18:38:00', '2025-09-30 18:38:00'),
(29, 1, 'User charlotte@gmail.com has logged in.', '2025-09-30 18:38:07', '2025-09-30 18:38:07'),
(30, 1, 'User charlotte@gmail.com have added a new log', '2025-09-30 18:40:27', '2025-09-30 18:40:27'),
(31, 1, 'User charlotte@gmail.com have recorded a product used or sold.', '2025-09-30 18:41:06', '2025-09-30 18:41:06'),
(32, 1, 'User charlotte@gmail.com has logged out.', '2025-09-30 18:42:13', '2025-09-30 18:42:13'),
(33, 4, 'User jun500677@gmail.com has logged in.', '2025-09-30 18:42:22', '2025-09-30 18:42:22'),
(34, 4, 'User jun500677@gmail.com has logged out.', '2025-09-30 18:42:58', '2025-09-30 18:42:58');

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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `vet_owner`
--

INSERT INTO `vet_owner` (`vetId`, `userId`, `vetFname`, `vetMname`, `vetSurname`, `created_at`, `updated_at`) VALUES
(1, 1, 'Charlotte', 'Villacorta', 'Salvador', '2025-09-30 17:07:21', '2025-09-30 17:07:21'),
(2, 2, 'John Gabriel', '', 'Completo', '2025-09-30 17:07:21', '2025-09-30 17:07:21');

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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `vet_staff`
--

INSERT INTO `vet_staff` (`staffId`, `userId`, `staffFname`, `staffMname`, `staffSurname`, `staffCpnum`, `staffAddress`, `created_at`, `updated_at`) VALUES
(3, 3, 'John Paul', '', 'Casais', '09123456233', 'Lapnit, San Ildefonso, Bulacan', '2025-09-30 16:51:58', '2025-09-30 16:51:58');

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
  MODIFY `appId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `app_booking`
--
ALTER TABLE `app_booking`
  MODIFY `bookId` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `next_appsched`
--
ALTER TABLE `next_appsched`
  MODIFY `n_schedId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `notifId` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pet`
--
ALTER TABLE `pet`
  MODIFY `petId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `petmedhist`
--
ALTER TABLE `petmedhist`
  MODIFY `histId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pet_owner`
--
ALTER TABLE `pet_owner`
  MODIFY `ownerId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `prodId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `prodcatId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_stock_in`
--
ALTER TABLE `product_stock_in`
  MODIFY `stockinId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_stock_out`
--
ALTER TABLE `product_stock_out`
  MODIFY `stockoutId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `revId` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `schedId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `servId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service_category`
--
ALTER TABLE `service_category`
  MODIFY `servcatId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `service_conducted`
--
ALTER TABLE `service_conducted`
  MODIFY `servconId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service_product_used`
--
ALTER TABLE `service_product_used`
  MODIFY `servprodId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `useraccount`
--
ALTER TABLE `useraccount`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `useractivities`
--
ALTER TABLE `useractivities`
  MODIFY `actId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `vet_owner`
--
ALTER TABLE `vet_owner`
  MODIFY `vetId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vet_staff`
--
ALTER TABLE `vet_staff`
  MODIFY `staffId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
