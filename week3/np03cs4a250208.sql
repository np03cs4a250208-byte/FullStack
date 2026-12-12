-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 03:07 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250208`
--

-- --------------------------------------------------------

--
-- Table structure for table `CourseLevel`
--

CREATE TABLE `CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseLevel`
--

INSERT INTO `CourseLevel` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResourceView`
-- (See below for the actual view)
--
CREATE TABLE `CourseResourceView` (
`CourseName` varchar(100)
,`LevelName` varchar(50)
,`ResourceTitle` varchar(100)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(150) DEFAULT NULL,
  `LevelID` int(11) NOT NULL,
  `DurationWeeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `Title`, `Description`, `Image`, `AltText`, `LevelID`, `DurationWeeks`) VALUES
(1, 'Web Development', 'Learn HTML, CSS and how to create websites.', 'Images/image1.jpg', 'Computer used for web development', 1, 6),
(2, 'Mathematics', 'Improve your maths and problem solving skills.', 'Images/image2.jpg', 'Mathematics equations', 1, 4),
(3, 'Science', 'Learn about science and different experiments.', 'Images/image3.jpg', 'Science laboratory', 2, 5),
(4, 'Computer Programming', 'Learn basic programming and coding skills.', 'Images/image1.jpg', 'Computer programming screen', 2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `ResourceTitle` varchar(100) NOT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `ResourceDescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `ResourceTitle`, `ResourceType`, `ResourceDescription`) VALUES
(1, 1, 'HTML Study Notes', 'Notes', 'Basic HTML learning notes'),
(2, 1, 'CSS Video Tutorial', 'Video', 'Learn CSS step by step'),
(3, 1, 'HTML Practice Questions', 'Practice', 'Practice HTML coding'),
(4, 2, 'Algebra Notes', 'Notes', 'Basic algebra study materials'),
(5, 2, 'Maths Tutorial', 'Video', 'Learn mathematics online'),
(6, 3, 'Science Experiments', 'Tutorial', 'Learn basic experiments');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `CourseResourceView`
--
DROP TABLE IF EXISTS `CourseResourceView`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250208`@`localhost` SQL SECURITY DEFINER VIEW `CourseResourceView`  AS SELECT `Courses`.`Title` AS `CourseName`, `CourseLevel`.`LevelName` AS `LevelName`, `Resources`.`ResourceTitle` AS `ResourceTitle`, `Resources`.`ResourceType` AS `ResourceType` FROM ((`Courses` join `CourseLevel` on(`Courses`.`LevelID` = `CourseLevel`.`LevelID`)) left join `Resources` on(`Courses`.`CourseID` = `Resources`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `CourseLevel` (`LevelID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
