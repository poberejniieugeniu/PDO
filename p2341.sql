-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 09:37 AM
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
-- Database: `p2341`
--

-- --------------------------------------------------------

--
-- Table structure for table `elevi`
--

CREATE TABLE `elevi` (
  `idelev` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `prenume` varchar(100) NOT NULL,
  `gen` varchar(1) NOT NULL,
  `dob` date NOT NULL,
  `data_added` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `elevi`
--

INSERT INTO `elevi` (`idelev`, `nume`, `prenume`, `gen`, `dob`, `data_added`) VALUES
(2, 'Popa', 'Iliana', 'F', '2026-09-01', '2026-11-24 07:02:34'),
(3, 'Dvorschii', 'Vitalie', 'M', '2026-10-06', '2026-10-12 07:49:24'),
(4, 'Popescu', 'Andrei', 'M', '2007-03-15', '2026-10-18 21:36:05'),
(5, 'Ionescu', 'Maria', 'F', '2008-07-22', '2026-10-18 21:36:05'),
(6, 'Rusu', 'Alexandru', 'M', '2007-11-08', '2026-10-18 21:36:05'),
(7, 'Ciobanu', 'Anna', 'F', '2008-02-14', '2026-10-20 05:33:13'),
(8, 'Munteanu', 'Daniel', 'M', '2007-09-30', '2026-10-18 21:36:05'),
(10, 'Moraru', 'Victor', 'M', '2007-12-03', '2026-10-18 21:36:05'),
(11, 'Lungu', 'Cristina', 'F', '2008-01-25', '2026-10-18 21:36:05'),
(12, 'Rotaru', 'Mihai', 'M', '2007-06-11', '2026-10-18 21:36:05'),
(13, 'Sandu', 'Diana', 'F', '2008-10-07', '2026-10-18 21:36:05'),
(15, 'Dumitru', 'Gabriela', 'F', '2008-08-29', '2026-10-18 21:36:05'),
(16, 'Cojocaru', 'Vlad', 'M', '2007-01-12', '2026-10-18 21:36:05'),
(17, 'Ursu', 'Natalia', 'F', '2008-03-06', '2026-10-18 21:36:05'),
(18, 'Grosu', 'Sergiu', 'M', '2007-07-24', '2026-10-18 21:36:05'),
(19, 'Melnic', 'Irina', 'F', '2008-11-16', '2026-10-18 21:36:05'),
(21, 'Toma', 'Alina', 'F', '2008-09-21', '2026-10-18 21:36:05'),
(22, 'Neagu', 'Eduard', 'M', '2007-02-27', '2026-10-18 21:36:05'),
(23, 'Craciun', 'Veronica', 'F', '2008-12-04', '2026-10-18 21:36:05'),
(24, 'Suhari', 'Stanislav', 'M', '2026-10-15', '2026-10-19 07:14:20'),
(27, 'Cimbir', 'Ion', 'M', '2026-11-26', '2026-11-24 08:34:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `elevi`
--
ALTER TABLE `elevi`
  ADD PRIMARY KEY (`idelev`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `elevi`
--
ALTER TABLE `elevi`
  MODIFY `idelev` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
