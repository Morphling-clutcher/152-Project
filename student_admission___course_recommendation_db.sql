-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 01:45 AM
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
-- Database: `student admission & course recommendation db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `GenerateRecommendations` (IN `inputStudentID` INT)   BEGIN
    DECLARE vApt INT;
    DECLARE vSci INT;
    DECLARE vMath INT;
    DECLARE vEng INT;

    -- Get student SASE scores
    SELECT Score_Aptitude, Score_Science, Score_Math, Score_English
    INTO vApt, vSci, vMath, vEng
    FROM SASE_Result
    WHERE Student_ID = inputStudentID;

    -- Delete previous recommendations
    DELETE FROM Course_Recommendation
    WHERE Student_ID = inputStudentID;

    -- Insert new recommendations
    INSERT INTO Course_Recommendation (Student_ID, Course_ID, Match_Score, Date_Recommended)
    SELECT
        inputStudentID,
        c.Course_ID,
        (
            (
                (vApt  / cr.Min_Aptitude) * 0.20 +
                (vSci  / cr.Min_Science ) * 0.25 +
                (vMath / cr.Min_Math    ) * 0.25 +
                (vEng  / cr.Min_English ) * 0.30
            ) * 100
        ) AS MatchScore,
        NOW()
    FROM Course c
    JOIN Course_Requirement cr ON c.Course_ID = cr.Course_ID
    WHERE
        vApt  >= cr.Min_Aptitude AND
        vSci  >= cr.Min_Science AND
        vMath >= cr.Min_Math AND
        vEng  >= cr.Min_English
    HAVING MatchScore >= 70;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `Course_ID` int(11) NOT NULL,
  `Course_Name` varchar(100) NOT NULL,
  `Department` varchar(100) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`Course_ID`, `Course_Name`, `Department`, `Description`) VALUES
(1, 'BS Information Technology', 'College of Information and Computing Sciences', 'Programming, networks, and systems development.'),
(2, 'BS Accountancy', 'College of Business Administration and Accountancy', 'Financial reporting, auditing, taxation.'),
(3, 'BS Nursing', 'College of Health Sciences', 'Clinical practice and health care training.');

-- --------------------------------------------------------

--
-- Table structure for table `course_recommendation`
--

CREATE TABLE `course_recommendation` (
  `Recommendation_ID` int(11) NOT NULL,
  `Student_ID` int(11) NOT NULL,
  `Course_ID` int(11) NOT NULL,
  `Match_Score` decimal(5,2) DEFAULT NULL,
  `Date_Recommended` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_recommendation`
--

INSERT INTO `course_recommendation` (`Recommendation_ID`, `Student_ID`, `Course_ID`, `Match_Score`, `Date_Recommended`) VALUES
(1, 1, 1, 92.50, '2025-11-22 11:00:24'),
(2, 1, 2, 88.10, '2025-11-22 11:00:24'),
(3, 1, 3, 90.40, '2025-11-22 11:00:24'),
(4, 2, 1, 71.25, '2025-11-22 11:00:24'),
(5, 3, 1, 97.90, '2025-11-22 11:00:24'),
(6, 3, 2, 96.10, '2025-11-22 11:00:24'),
(7, 3, 3, 95.70, '2025-11-22 11:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `course_requirement`
--

CREATE TABLE `course_requirement` (
  `CR_ID` int(11) NOT NULL,
  `Course_ID` int(11) NOT NULL,
  `Min_Aptitude` int(11) DEFAULT NULL,
  `Min_Science` int(11) DEFAULT NULL,
  `Min_Math` int(11) DEFAULT NULL,
  `Min_English` int(11) DEFAULT NULL,
  `Min_Total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_requirement`
--

INSERT INTO `course_requirement` (`CR_ID`, `Course_ID`, `Min_Aptitude`, `Min_Science`, `Min_Math`, `Min_English`, `Min_Total`) VALUES
(1, 1, 18, 20, 25, 45, 108),
(2, 2, 20, 20, 28, 50, 118),
(3, 3, 18, 24, 20, 50, 112);

-- --------------------------------------------------------

--
-- Table structure for table `sase_result`
--

CREATE TABLE `sase_result` (
  `SASE_ID` int(11) NOT NULL,
  `Student_ID` int(11) NOT NULL,
  `Score_Aptitude` int(11) DEFAULT NULL CHECK (`Score_Aptitude` between 0 and 30),
  `Score_Science` int(11) DEFAULT NULL CHECK (`Score_Science` between 0 and 30),
  `Score_Math` int(11) DEFAULT NULL CHECK (`Score_Math` between 0 and 40),
  `Score_English` int(11) DEFAULT NULL CHECK (`Score_English` between 0 and 80),
  `Total_Score` int(11) DEFAULT NULL CHECK (`Total_Score` between 0 and 180),
  `Percentile_Rank` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sase_result`
--

INSERT INTO `sase_result` (`SASE_ID`, `Student_ID`, `Score_Aptitude`, `Score_Science`, `Score_Math`, `Score_English`, `Total_Score`, `Percentile_Rank`) VALUES
(1, 1, 25, 27, 35, 70, 157, 91.20),
(2, 2, 18, 20, 22, 55, 115, 68.50),
(3, 3, 28, 29, 38, 75, 170, 97.80);

--
-- Triggers `sase_result`
--
DELIMITER $$
CREATE TRIGGER `trg_after_insert_sase` AFTER INSERT ON `sase_result` FOR EACH ROW BEGIN
    CALL GenerateRecommendations(NEW.Student_ID);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_after_update_sase` AFTER UPDATE ON `sase_result` FOR EACH ROW BEGIN
    CALL GenerateRecommendations(NEW.Student_ID);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `Student_ID` int(11) NOT NULL,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Birthdate` date DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Contact_Number` varchar(20) DEFAULT NULL,
  `PSA_Number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`Student_ID`, `First_Name`, `Last_Name`, `Birthdate`, `Address`, `Contact_Number`, `PSA_Number`) VALUES
(1, 'Eaz Tharry', 'IBRAHIM', '2005-06-12', 'Iligan City', '09123456789', 'PSA-2024-001'),
(2, 'Alimar', 'Datunaim', '2004-07-25', 'Marawi City', '09987654321', 'PSA-2024-002'),
(3, 'Saripoden', 'H. Jalal', '2003-11-02', 'Taraka', '09124561234', 'PSA-2024-003');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`Course_ID`);

--
-- Indexes for table `course_recommendation`
--
ALTER TABLE `course_recommendation`
  ADD PRIMARY KEY (`Recommendation_ID`),
  ADD KEY `Student_ID` (`Student_ID`),
  ADD KEY `Course_ID` (`Course_ID`);

--
-- Indexes for table `course_requirement`
--
ALTER TABLE `course_requirement`
  ADD PRIMARY KEY (`CR_ID`),
  ADD KEY `Course_ID` (`Course_ID`);

--
-- Indexes for table `sase_result`
--
ALTER TABLE `sase_result`
  ADD PRIMARY KEY (`SASE_ID`),
  ADD KEY `Student_ID` (`Student_ID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`Student_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `Course_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_recommendation`
--
ALTER TABLE `course_recommendation`
  MODIFY `Recommendation_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `course_requirement`
--
ALTER TABLE `course_requirement`
  MODIFY `CR_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sase_result`
--
ALTER TABLE `sase_result`
  MODIFY `SASE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `Student_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_recommendation`
--
ALTER TABLE `course_recommendation`
  ADD CONSTRAINT `course_recommendation_ibfk_1` FOREIGN KEY (`Student_ID`) REFERENCES `student` (`Student_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `course_recommendation_ibfk_2` FOREIGN KEY (`Course_ID`) REFERENCES `course` (`Course_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_requirement`
--
ALTER TABLE `course_requirement`
  ADD CONSTRAINT `course_requirement_ibfk_1` FOREIGN KEY (`Course_ID`) REFERENCES `course` (`Course_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sase_result`
--
ALTER TABLE `sase_result`
  ADD CONSTRAINT `sase_result_ibfk_1` FOREIGN KEY (`Student_ID`) REFERENCES `student` (`Student_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
