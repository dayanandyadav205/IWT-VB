-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 03:16 PM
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
-- Database: `iwt-5b`
--

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(30) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`fname`, `lname`, `email`, `password`, `image`) VALUES
('Amit', 'Kumar', 'amit@gmail.com', 'Abc@12345', ''),
('Atul', 'Vasan', 'atul@gmail.com', 'Abc@12345', 'uploads/image1.jpg'),
('Chaitali ', 'Mahajan', 'chaitali@gmail.com', 'Abc@12345', ''),
('Dayanand', 'Yadav', 'dayanandyadav205@gmail.com', 'Abc@12345', ''),
('Nandini', 'Gavli', 'nandini@gmail.com', 'Abc@12345', 'uploads/image2.jpg'),
('sumeet', 'kumar', 'sumit@gmail.com', 'Abc@12345', 'uploads/dayanand.jpg'),
('Tanish', 'Patel', 'tanish@gamil.com', 'Abc@12345', 'uploads/image1.jpg'),
('vinayak', 'Dhalpe', 'vinayak@gmail.com', 'Abc@12345', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD UNIQUE KEY `email` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
