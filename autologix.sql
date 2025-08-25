-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2025 at 08:08 PM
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
-- Database: `autologix`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_bank`
--

CREATE TABLE `company_bank` (
  `comp_b_id` int(11) NOT NULL,
  `bank_title` varchar(50) NOT NULL,
  `bank_branch` varchar(50) NOT NULL,
  `account_no` text NOT NULL,
  `account_title` varchar(50) NOT NULL,
  `close` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `company_info`
--

CREATE TABLE `company_info` (
  `com_id` int(11) NOT NULL,
  `com_name` varchar(50) NOT NULL,
  `com_phone` varchar(20) NOT NULL,
  `com_email` varchar(50) NOT NULL,
  `com_logo` text NOT NULL,
  `com_address` text NOT NULL,
  `close` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_info`
--

INSERT INTO `company_info` (`com_id`, `com_name`, `com_phone`, `com_email`, `com_logo`, `com_address`, `close`, `status`) VALUES
(1, 'PPSR', ' 9 123333333', 'democompany@gmail.com', 'PPSR_logo.png', 'demo address', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sign_up_clients`
--

CREATE TABLE `sign_up_clients` (
  `signup_clnt_id` int(11) NOT NULL,
  `signup_clnt_name` text NOT NULL,
  `signup_clnt_phone` text NOT NULL,
  `signup_clnt_email` text NOT NULL,
  `signup_clnt_state` text NOT NULL,
  `signup_clnt_address` text NOT NULL,
  `signup_clnt_zip_code` text NOT NULL,
  `signup_clnt_username` text NOT NULL,
  `signup_clnt_password` text NOT NULL,
  `close` int(2) NOT NULL,
  `status` int(2) NOT NULL,
  `signup_clnt_created_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sign_up_clients`
--

INSERT INTO `sign_up_clients` (`signup_clnt_id`, `signup_clnt_name`, `signup_clnt_phone`, `signup_clnt_email`, `signup_clnt_state`, `signup_clnt_address`, `signup_clnt_zip_code`, `signup_clnt_username`, `signup_clnt_password`, `close`, `status`, `signup_clnt_created_date`) VALUES
(1, 'Courtney Glover', '+1 (707) 538-4245', 'folaqy@mailinator.com', 'Et porro aut adipisc', 'Natus veniam possim', '23211', 'demouser', '12345', 1, 1, '2025-06-09 18:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `sms`
--

CREATE TABLE `sms` (
  `sms_id` int(11) NOT NULL,
  `sms_link` text NOT NULL,
  `sms_username` varchar(50) NOT NULL,
  `sms_password` text NOT NULL,
  `close` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wt_users`
--

CREATE TABLE `wt_users` (
  `id` int(10) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `profile_img` text NOT NULL,
  `login_username` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `phone` varchar(25) NOT NULL,
  `address` int(11) NOT NULL,
  `type` varchar(20) NOT NULL,
  `close` int(2) NOT NULL,
  `status` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `wt_users`
--

INSERT INTO `wt_users` (`id`, `fname`, `lname`, `profile_img`, `login_username`, `email`, `password`, `phone`, `address`, `type`, `close`, `status`) VALUES
(1, 'demo', 'admin', '', 'admin', 'muneeb@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '099999999999', 0, 'admin', 1, 1),
(18, 'AHMED', 'ALI', 'avatar.png', 'AHMED', 'SMMKFDSJFKDL@GMAIL.COM', '827ccb0eea8a706c4c34a16891f84e7b', '', 0, 'staff', 1, 1),
(19, 'hybazipeja', 'jojuvare', 'avatar.png', 'woqyzusi', 'mugiwyva@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'rucure', 0, 'manager', 1, 1),
(20, 'refacigi', 'qabazem', 'avatar.png', 'pusahyfara', 'cale@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'deligoge', 0, 'manager', 1, 1),
(21, 'nyzili', 'nemadon', 'avatar.png', 'ali123', 'foqihocym@mailinator.com', '827ccb0eea8a706c4c34a16891f84e7b', 'pitirexy', 0, 'staff', 0, 1),
(22, 'qifos', 'myxili', 'avatar.png', 'ali123', 'mydawaj@mailinator.com', '827ccb0eea8a706c4c34a16891f84e7b', 'haxysery', 0, 'manager', 1, 1),
(23, 'fivedehyn', 'qicuzefero', 'avatar.png', 'azrul', 'suhim@mailinator.com', '81dc9bdb52d04dc20036dbd8313ed055', 'betacuvaho', 0, 'staff', 1, 1),
(24, 'cijoh', 'fyvowo', 'avatar.png', 'ali1234', 'cixo@mailinator.com', '827ccb0eea8a706c4c34a16891f84e7b', 'hivajydafy', 0, 'manager', 1, 1),
(25, 'Salman', 'Asghar', 'avatar.png', 'demostaff', 'ali@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '', 0, 'staff', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_bank`
--
ALTER TABLE `company_bank`
  ADD PRIMARY KEY (`comp_b_id`);

--
-- Indexes for table `company_info`
--
ALTER TABLE `company_info`
  ADD PRIMARY KEY (`com_id`);

--
-- Indexes for table `sign_up_clients`
--
ALTER TABLE `sign_up_clients`
  ADD PRIMARY KEY (`signup_clnt_id`);

--
-- Indexes for table `sms`
--
ALTER TABLE `sms`
  ADD PRIMARY KEY (`sms_id`);

--
-- Indexes for table `wt_users`
--
ALTER TABLE `wt_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_bank`
--
ALTER TABLE `company_bank`
  MODIFY `comp_b_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `company_info`
--
ALTER TABLE `company_info`
  MODIFY `com_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sign_up_clients`
--
ALTER TABLE `sign_up_clients`
  MODIFY `signup_clnt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wt_users`
--
ALTER TABLE `wt_users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
