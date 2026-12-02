-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 04:31 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `Author_ID` int(11) NOT NULL,
  `Full_Name` varchar(100) NOT NULL,
  `Nationality` varchar(50) DEFAULT NULL,
  `Date_of_Birth` date DEFAULT NULL,
  `Biography` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `author`
--

INSERT INTO `author` (`Author_ID`, `Full_Name`, `Nationality`, `Date_of_Birth`, `Biography`) VALUES
(1, 'Abraham Silberschatz', 'American', '1952-05-01', 'Author of Database System Concepts.'),
(2, 'Andrew Tanenbaum', 'Dutch', '1944-03-16', 'Computer scientist and author.'),
(3, 'Robert C. Martin', 'American', '1952-12-05', 'Software engineer and author.'),
(4, 'Thomas H. Cormen', 'American', '1956-06-01', 'Co-author of Introduction to Algorithms.'),
(5, 'William Stallings', 'American', '1945-01-01', 'Author of computer networking books.');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `Book_ID` int(11) NOT NULL,
  `Title` varchar(200) NOT NULL,
  `ISBN` varchar(20) NOT NULL,
  `Publication_Year` int(11) NOT NULL,
  `Category` varchar(50) DEFAULT NULL,
  `Edition` varchar(20) DEFAULT NULL,
  `Availability_Status` enum('Available','Unavailable') NOT NULL DEFAULT 'Available',
  `Publisher_ID` int(11) NOT NULL
) ;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`Book_ID`, `Title`, `ISBN`, `Publication_Year`, `Category`, `Edition`, `Availability_Status`, `Publisher_ID`) VALUES
(1, 'Database System Concepts', '9780078022159', 2019, 'Database', '7th', 'Available', 1),
(2, 'Computer Networks', '9780132126953', 2021, 'Networking', '5th', 'Unavailable', 2),
(3, 'Clean Code', '9780132350884', 2008, 'Programming', '1st', 'Available', 3),
(4, 'Introduction to Algorithms', '9780262046305', 2022, 'Algorithms', '4th', 'Available', 4),
(5, 'Computer Organization', '9780134101613', 2016, 'Computer Science', '6th', 'Unavailable', 5),
(7, 'Introduction to Python', '9781234567890', 2024, 'Programming', '1 st', 'Available', 3);

-- --------------------------------------------------------

--
-- Table structure for table `book_author`
--

CREATE TABLE `book_author` (
  `Book_ID` int(11) NOT NULL,
  `Author_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_author`
--

INSERT INTO `book_author` (`Book_ID`, `Author_ID`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

-- --------------------------------------------------------

--
-- Table structure for table `borrowing`
--

CREATE TABLE `borrowing` (
  `Borrowing_ID` int(11) NOT NULL,
  `Member_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  `Issue_Date` date NOT NULL,
  `Due_Date` date NOT NULL,
  `Return_Date` date DEFAULT NULL,
  `Fine_Amount` decimal(8,2) NOT NULL DEFAULT 0.00
) ;

--
-- Dumping data for table `borrowing`
--

INSERT INTO `borrowing` (`Borrowing_ID`, `Member_ID`, `Book_ID`, `Issue_Date`, `Due_Date`, `Return_Date`, `Fine_Amount`) VALUES
(1, 1, 1, '2026-08-01', '2026-08-15', '2026-08-15', 0.00),
(2, 2, 2, '2026-08-05', '2026-08-19', '2026-08-24', 25.00),
(3, 3, 3, '2026-08-10', '2026-08-24', NULL, 0.00),
(4, 4, 4, '2026-08-12', '2026-08-26', '2026-08-28', 10.00),
(5, 5, 5, '2026-08-15', '2026-08-29', NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `fine`
--

CREATE TABLE `fine` (
  `Fine_ID` int(11) NOT NULL,
  `Borrowing_ID` int(11) NOT NULL,
  `Overdue_Days` int(11) NOT NULL DEFAULT 0,
  `Daily_Fine_Rate` decimal(6,2) NOT NULL,
  `Fine_Amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `Payment_Date` date DEFAULT NULL,
  `Payment_Status` enum('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid'
) ;

--
-- Dumping data for table `fine`
--

INSERT INTO `fine` (`Fine_ID`, `Borrowing_ID`, `Overdue_Days`, `Daily_Fine_Rate`, `Fine_Amount`, `Payment_Date`, `Payment_Status`) VALUES
(1, 1, 0, 5.00, 0.00, NULL, 'Unpaid'),
(2, 2, 5, 5.00, 25.00, '2026-08-25', 'Paid'),
(3, 3, 0, 5.00, 0.00, NULL, 'Unpaid'),
(4, 4, 2, 5.00, 10.00, '2026-08-29', 'Paid'),
(5, 5, 0, 5.00, 0.00, NULL, 'Unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `Member_ID` int(11) NOT NULL,
  `Full_Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone_Number` varchar(15) DEFAULT NULL,
  `Membership_Type` enum('Student','Faculty') NOT NULL,
  `Registration_Date` date NOT NULL DEFAULT curdate(),
  `Status` enum('Active','Inactive','Suspended') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`Member_ID`, `Full_Name`, `Email`, `Phone_Number`, `Membership_Type`, `Registration_Date`, `Status`) VALUES
(1, 'Md. Rahim Uddin', 'rahim@iub.edu.bd', '01811111111', 'Student', '2026-01-10', 'Active'),
(2, 'Nusrat Jahan', 'nusrat@iub.edu.bd', '01822222222', 'Faculty', '2025-08-15', 'Active'),
(3, 'Md. Karim Hasan', 'karim@iub.edu.bd', '01833333333', 'Student', '2026-02-20', 'Active'),
(4, 'Sadia Islam', 'sadia@iub.edu.bd', '01844444444', 'Student', '2026-03-05', 'Inactive'),
(5, 'Tanvir Ahmed', 'tanvir@iub.edu.bd', '01855555555', 'Faculty', '2025-09-12', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `publisher`
--

CREATE TABLE `publisher` (
  `Publisher_ID` int(11) NOT NULL,
  `Publisher_Name` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Contact_Number` varchar(15) DEFAULT NULL,
  `Website` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publisher`
--

INSERT INTO `publisher` (`Publisher_ID`, `Publisher_Name`, `Address`, `Contact_Number`, `Website`) VALUES
(1, 'Pearson Education', 'Dhaka, Bangladesh', '01711111111', 'www.pearson.com'),
(2, 'McGraw-Hill', 'New York, USA', '01722222222', 'www.mheducation.com'),
(3, 'Oxford University Press', 'London, UK', '01733333333', 'www.oup.com'),
(4, 'Wiley Publications', 'New Jersey, USA', '01744444444', 'www.wiley.com'),
(5, 'Tech Publications', 'Dhaka, Bangladesh', '01755555555', 'www.techpub.com');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `Reservation_ID` int(11) NOT NULL,
  `Member_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  `Reservation_Date` date NOT NULL,
  `Expiry_Date` date NOT NULL,
  `Reservation_Status` enum('Active','Fulfilled','Expired','Cancelled') NOT NULL DEFAULT 'Active'
) ;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`Reservation_ID`, `Member_ID`, `Book_ID`, `Reservation_Date`, `Expiry_Date`, `Reservation_Status`) VALUES
(1, 1, 2, '2026-09-01', '2026-09-08', 'Active'),
(2, 2, 3, '2026-09-02', '2026-09-09', 'Fulfilled'),
(3, 3, 5, '2026-09-03', '2026-09-10', 'Active'),
(4, 4, 1, '2026-09-04', '2026-09-11', 'Cancelled'),
(5, 5, 4, '2026-09-05', '2026-09-12', 'Expired');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_ID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Created_At` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_ID`, `Username`, `Email`, `Password`, `Created_At`) VALUES
(1, 'abid1234', 'abid@gmail.com', '$2y$12$69v8DsWng2v27dFdulB7A.Nv0g96gGHrQymPBSlkfHFjnzgfVjL76', '2026-12-01 08:02:37'),
(2, 'fuhad', 'fuhad@gmail.com', '$2y$12$W8dybRZyggPHlnc.V.CnkeYbhydosivxEbvzM/meZB/HJJeYtPEQ2', '2026-12-02 14:13:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`Author_ID`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`Book_ID`),
  ADD KEY `Publisher_ID` (`Publisher_ID`);

--
-- Indexes for table `book_author`
--
ALTER TABLE `book_author`
  ADD PRIMARY KEY (`Book_ID`,`Author_ID`),
  ADD KEY `Author_ID` (`Author_ID`);

--
-- Indexes for table `borrowing`
--
ALTER TABLE `borrowing`
  ADD PRIMARY KEY (`Borrowing_ID`),
  ADD KEY `Member_ID` (`Member_ID`),
  ADD KEY `Book_ID` (`Book_ID`);

--
-- Indexes for table `fine`
--
ALTER TABLE `fine`
  ADD PRIMARY KEY (`Fine_ID`),
  ADD UNIQUE KEY `Borrowing_ID` (`Borrowing_ID`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`Member_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `publisher`
--
ALTER TABLE `publisher`
  ADD PRIMARY KEY (`Publisher_ID`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`Reservation_ID`),
  ADD KEY `Member_ID` (`Member_ID`),
  ADD KEY `Book_ID` (`Book_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_ID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `Author_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `Book_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `borrowing`
--
ALTER TABLE `borrowing`
  MODIFY `Borrowing_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fine`
--
ALTER TABLE `fine`
  MODIFY `Fine_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `Member_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `publisher`
--
ALTER TABLE `publisher`
  MODIFY `Publisher_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `Reservation_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book`
--
ALTER TABLE `book`
  ADD CONSTRAINT `book_ibfk_1` FOREIGN KEY (`Publisher_ID`) REFERENCES `publisher` (`Publisher_ID`);

--
-- Constraints for table `book_author`
--
ALTER TABLE `book_author`
  ADD CONSTRAINT `book_author_ibfk_1` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_author_ibfk_2` FOREIGN KEY (`Author_ID`) REFERENCES `author` (`Author_ID`) ON DELETE CASCADE;

--
-- Constraints for table `borrowing`
--
ALTER TABLE `borrowing`
  ADD CONSTRAINT `borrowing_ibfk_1` FOREIGN KEY (`Member_ID`) REFERENCES `member` (`Member_ID`),
  ADD CONSTRAINT `borrowing_ibfk_2` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`);

--
-- Constraints for table `fine`
--
ALTER TABLE `fine`
  ADD CONSTRAINT `fine_ibfk_1` FOREIGN KEY (`Borrowing_ID`) REFERENCES `borrowing` (`Borrowing_ID`);

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`Member_ID`) REFERENCES `member` (`Member_ID`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
