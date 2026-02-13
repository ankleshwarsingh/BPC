-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2025 at 08:29 AM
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
-- Database: `BPC`
--

-- --------------------------------------------------------

--
-- Table structure for table `bca_faculty_details`
--

CREATE TABLE `bca_faculty_details` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `phd_qualification` varchar(255) DEFAULT NULL,
  `pg_qualification` varchar(255) DEFAULT NULL,
  `ug_qualification` varchar(255) DEFAULT NULL,
  `national_journal_papers` int(11) DEFAULT 0,
  `international_journal_papers` int(11) DEFAULT 0,
  `phd_national_details` text DEFAULT NULL,
  `phd_international_details` text DEFAULT NULL,
  `papers_published` int(11) DEFAULT 0,
  `projects_guided` int(11) DEFAULT 0,
  `patents` text DEFAULT NULL,
  `memberships` text DEFAULT NULL,
  `consultancy` text DEFAULT NULL,
  `awards` text DEFAULT NULL,
  `research_grants` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `scholar_link` varchar(255) DEFAULT NULL,
  `experience` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bca_faculty_details`
--

INSERT INTO `bca_faculty_details` (`id`, `name`, `designation`, `department`, `phd_qualification`, `pg_qualification`, `ug_qualification`, `national_journal_papers`, `international_journal_papers`, `phd_national_details`, `phd_international_details`, `papers_published`, `projects_guided`, `patents`, `memberships`, `consultancy`, `awards`, `research_grants`, `created_at`, `scholar_link`, `experience`) VALUES
(1, 'Mr. Arvind Singh', 'Assistant Professor', 'BCA', NULL, 'MCA, M.Tech', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 15),
(2, 'Prof. (Dr.) Shobha Lal', 'Professor', NULL, 'Ph.D', NULL, NULL, 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 28),
(3, 'Mr. Sandeep Yadav', 'Assistant Professor', NULL, NULL, 'M.Tech', 'B.Tech', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 7),
(4, 'Ms. Sharvani Gupta', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(5, 'Mr. Dhananjay Yadav', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 2),
(6, 'Mr. Kartikeya Singh', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(7, 'Mr. Abhishek Sharma', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(8, 'Ms. Shreya Srivastava', 'Assistant Professor', NULL, NULL, 'MBA', 'BBA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(9, 'Mr. Anubhav Chaurasiya', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(10, 'Mr. Abhishek Kumar Maurya', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(11, 'Mr. Shushil Kumar', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(12, 'Mr. Ujjawal Chaudhary', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(13, 'Ms. Pinky Kumari', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1),
(14, 'Mr. Vishal Srivastava', 'Assistant Professor', NULL, NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:33:50', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mba_faculty_details`
--

CREATE TABLE `mba_faculty_details` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `phd_qualification` varchar(255) NOT NULL,
  `pg_qualification` varchar(255) NOT NULL,
  `ug_qualification` varchar(255) NOT NULL,
  `national_journal_papers` text NOT NULL,
  `international_journal_papers` text NOT NULL,
  `phd_national_details` text NOT NULL,
  `phd_international_details` text NOT NULL,
  `papers_published` text NOT NULL,
  `projects_guided` text NOT NULL,
  `patents` text NOT NULL,
  `memberships` text NOT NULL,
  `consultancy` text NOT NULL,
  `awards` text NOT NULL,
  `research_grants` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `scholar_link` varchar(255) DEFAULT NULL,
  `experience` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mba_faculty_details`
--

INSERT INTO `mba_faculty_details` (`id`, `name`, `designation`, `department`, `phd_qualification`, `pg_qualification`, `ug_qualification`, `national_journal_papers`, `international_journal_papers`, `phd_national_details`, `phd_international_details`, `papers_published`, `projects_guided`, `patents`, `memberships`, `consultancy`, `awards`, `research_grants`, `created_at`, `scholar_link`, `experience`) VALUES
(1, 'Dr. Abhishek Tripathi', 'Director', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(2, 'Mrs. Deepika Seth', 'HOD', 'HR, Academic, Student Welfare, Registration, Revenue', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(3, 'Prof. A.K. Tiwari', 'Chief Proctor', 'Research', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(4, 'Mr. Abhinav Tripathi', 'Registrar', 'Registration, Examination, University related work', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(5, 'Mr. Piyush Pandey', '', 'Placement', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(6, 'Mr. Amitesh Mani Tripathi', '', 'Proctor/ Facility', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(7, 'Ms. Shreya Srivastava', 'Head SD', 'SD/ Examination', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0),
(8, 'Mr. Arvind Pratap Singh', '', 'Examination', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2025-03-26 21:27:58', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mca_faculty_details`
--

CREATE TABLE `mca_faculty_details` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `phd_qualification` varchar(255) DEFAULT NULL,
  `pg_qualification` varchar(255) DEFAULT NULL,
  `ug_qualification` varchar(255) DEFAULT NULL,
  `national_journal_papers` int(11) DEFAULT 0,
  `international_journal_papers` int(11) DEFAULT 0,
  `phd_national_details` text DEFAULT NULL,
  `phd_international_details` text DEFAULT NULL,
  `papers_published` int(11) DEFAULT 0,
  `projects_guided` int(11) DEFAULT 0,
  `patents` text DEFAULT NULL,
  `memberships` text DEFAULT NULL,
  `consultancy` text DEFAULT NULL,
  `awards` text DEFAULT NULL,
  `research_grants` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `scholar_link` varchar(255) DEFAULT NULL,
  `experience` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mca_faculty_details`
--

INSERT INTO `mca_faculty_details` (`id`, `name`, `designation`, `department`, `phd_qualification`, `pg_qualification`, `ug_qualification`, `national_journal_papers`, `international_journal_papers`, `phd_national_details`, `phd_international_details`, `papers_published`, `projects_guided`, `patents`, `memberships`, `consultancy`, `awards`, `research_grants`, `created_at`, `scholar_link`, `experience`) VALUES
(1, 'Mr. Arvind Singh', 'Assistant Professor', 'BCA', '', 'MCA, M.Tech', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 15),
(2, 'Prof. (Dr.) Shobha Lal', 'Professor', '', 'Ph.D', '', '', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 28),
(3, 'Mr. Sandeep Yadav', 'Assistant Professor', '', '', 'M.Tech', 'B.Tech', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 7),
(4, 'Ms. Sharvani Gupta', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(5, 'Mr. Dhananjay Yadav', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 2),
(6, 'Mr. Kartikeya Singh', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 2),
(7, 'Mr. Abhishek Sharma', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 2),
(8, 'Ms. Shreya Srivastava', 'Assistant Professor', '', '', 'MBA', 'BBA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(9, 'Mr. Anubhav Chaurasiya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(10, 'Mr. Abhishek Kumar Maurya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(11, 'Mr. Shushil Kumar', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(12, 'Mr. Ujjawal Chaudhary', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(13, 'Ms. Pinky Kumari', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(14, 'Mr. Vishal Srivastava', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:33', NULL, 1),
(15, 'Mr. Arvind Singh', 'Assistant Professor', '', '', 'MCA, M.Tech', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 15),
(16, 'Prof. (Dr.) Shobha Lal', 'Professor', '', 'Ph.D', '', '', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 28),
(17, 'Mr. Sandeep Yadav', 'Assistant Professor', '', '', 'M.Tech', 'B.Tech', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 7),
(18, 'Ms. Sharvani Gupta', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(19, 'Mr. Dhananjay Yadav', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 2),
(20, 'Mr. Kartikeya Singh', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 2),
(21, 'Mr. Abhishek Sharma', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 2),
(22, 'Ms. Shreya Srivastava', 'Assistant Professor', '', '', 'MBA', 'BBA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(23, 'Mr. Anubhav Chaurasiya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(24, 'Mr. Abhishek Kumar Maurya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(25, 'Mr. Shushil Kumar', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(26, 'Mr. Ujjawal Chaudhary', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(27, 'Ms. Pinky Kumari', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(28, 'Mr. Vishal Srivastava', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:22:53', NULL, 1),
(29, 'Mr. Arvind Singh', 'Assistant Professor', '', '', 'MCA, M.Tech', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 15),
(30, 'Prof. (Dr.) Shobha Lal', 'Professor', '', 'Ph.D', '', '', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 28),
(31, 'Mr. Sandeep Yadav', 'Assistant Professor', '', '', 'M.Tech', 'B.Tech', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 7),
(32, 'Ms. Sharvani Gupta', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(33, 'Mr. Dhananjay Yadav', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 2),
(34, 'Mr. Kartikeya Singh', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 2),
(35, 'Mr. Abhishek Sharma', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 2),
(36, 'Ms. Shreya Srivastava', 'Assistant Professor', '', '', 'MBA', 'BBA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(37, 'Mr. Anubhav Chaurasiya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(38, 'Mr. Abhishek Kumar Maurya', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(39, 'Mr. Shushil Kumar', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(40, 'Mr. Ujjawal Chaudhary', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(41, 'Ms. Pinky Kumari', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(42, 'Mr. Vishal Srivastava', 'Assistant Professor', '', '', 'MCA', 'BCA', 0, 0, '', '', 0, 0, '', '', '', '', '', '2025-03-28 19:23:37', NULL, 1),
(43, 'Mr. Arvind Singh', 'Assistant Professor', 'MCA', NULL, 'MCA, M.Tech', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 15),
(44, 'Prof. (Dr.) Shobha Lal', 'Professor', 'MCA', 'Ph.D', NULL, NULL, 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 28),
(45, 'Mr. Sandeep Yadav', 'Assistant Professor', 'MCA', NULL, 'M.Tech', 'B.Tech', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 7),
(46, 'Ms. Sharvani Gupta', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(47, 'Mr. Dhananjay Yadav', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 2),
(48, 'Mr. Kartikeya Singh', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(49, 'Mr. Abhishek Sharma', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(50, 'Ms. Shreya Srivastava', 'Assistant Professor', 'MBA', NULL, 'MBA', 'BBA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(51, 'Mr. Anubhav Chaurasiya', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(52, 'Mr. Abhishek Kumar Maurya', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(53, 'Mr. Shushil Kumar', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(54, 'Mr. Ujjawal Chaudhary', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(55, 'Ms. Pinky Kumari', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1),
(56, 'Mr. Vishal Srivastava', 'Assistant Professor', 'MCA', NULL, 'MCA', 'BCA', 0, 0, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, '2025-03-28 19:25:10', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'password123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bca_faculty_details`
--
ALTER TABLE `bca_faculty_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mba_faculty_details`
--
ALTER TABLE `mba_faculty_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mca_faculty_details`
--
ALTER TABLE `mca_faculty_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bca_faculty_details`
--
ALTER TABLE `bca_faculty_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `mba_faculty_details`
--
ALTER TABLE `mba_faculty_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mca_faculty_details`
--
ALTER TABLE `mca_faculty_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
