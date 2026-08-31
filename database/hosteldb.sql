-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2026 at 07:49 AM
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
-- Database: `hosteldb`
--

-- --------------------------------------------------------

--
-- Table structure for table `college_students`
--

CREATE TABLE `college_students` (
  `id` int(11) NOT NULL,
  `roll_number` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `mother_name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(50) NOT NULL,
  `admission_year` year(4) NOT NULL,
  `is_claimed` tinyint(1) DEFAULT 0,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `college_students`
--

INSERT INTO `college_students` (`id`, `roll_number`, `name`, `father_name`, `mother_name`, `dob`, `gender`, `blood_group`, `email`, `course`, `admission_year`, `is_claimed`, `uploaded_at`) VALUES
(511, 'ITM001', 'John Doe', 'Robert Doe', 'Sarah Doe', '2003-05-10', 'Male', 'O+', 'john.doe@example.com', 'B.Sc ITM', '2025', 1, '2026-04-02 16:12:11'),
(512, 'ITM002', 'Alice Smith', 'Alan Smith', 'Mary Smith', '2003-02-16', 'Female', 'A+', 'alice@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(513, 'ITM003', 'Ritu Mohanty', 'Gopal Mohanty', 'Sumitra Mohanty', '2003-02-17', 'Male', 'AB+', 'ritu.mohanty3@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(514, 'ITM004', 'Priya Pradhan', 'Pradeep Pradhan', 'Sumitra Pradhan', '2003-02-18', 'Female', 'A+', 'priya.pradhan4@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(515, 'ITM005', 'Siddharth Tripathy', 'Subrat Tripathy', 'Anita Tripathy', '2003-02-19', 'Male', 'A-', 'siddharth.tripathy5@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(516, 'ITM006', 'Rohan Das', 'Manoj Das', 'Kanti Das', '2003-02-20', 'Female', 'O-', 'rohan.das6@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(517, 'ITM007', 'Manish Swain', 'Manas Swain', 'Sujata Swain', '2003-02-21', 'Male', 'A-', 'manish.swain7@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(518, 'ITM008', 'Kavita Dash', 'Debasish Dash', 'Sujata Dash', '2003-02-22', 'Female', 'B+', 'kavita.dash8@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(519, 'ITM009', 'Rohan Biswal', 'Manoj Biswal', 'Reena Biswal', '2003-02-23', 'Male', 'O-', 'rohan.biswal9@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(520, 'ITM010', 'Siddharth Behera', 'Manoj Behera', 'Laxmi Behera', '2003-02-24', 'Male', 'B-', 'siddharth.behera10@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(521, 'ITM011', 'Siddharth Sharma', 'Prakash Sharma', 'Geeta Sharma', '2003-02-25', 'Male', 'B-', 'siddharth.sharma11@example.com', 'B.Sc ITM', '2025', 0, '2026-03-17 06:54:19'),
(522, 'ITM012', 'Sunita Tripathy', 'Satish Tripathy', 'Jyoti Tripathy', '2003-02-26', 'Female', 'AB+', 'sunita.tripathy12@example.com', 'B.Sc ITM', '2025', 0, '2026-03-17 06:54:19'),
(523, 'ITM013', 'Siddharth Mohanty', 'Satish Mohanty', 'Jyoti Mohanty', '2003-02-27', 'Male', 'B-', 'siddharth.mohanty13@example.com', 'B.Sc ITM', '2025', 0, '2026-03-17 06:54:19'),
(524, 'ITM014', 'Manish Pradhan', 'Satish Pradhan', 'Jyoti Pradhan', '2003-02-28', 'Female', 'AB+', 'manish.pradhan14@example.com', 'B.Sc ITM', '2025', 0, '2026-03-17 06:54:19'),
(525, 'ITM015', 'Kavita Rout', 'Manoj Rout', 'Reena Rout', '2003-03-01', 'Male', 'A+', 'kavita.rout15@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(526, 'ITM016', 'Deepak Dash', 'Prakash Dash', 'Binita Dash', '2003-03-02', 'Female', 'B-', 'deepak.dash16@example.com', 'B.Sc ITM', '2025', 0, '2026-03-17 06:54:19'),
(527, 'ITM017', 'Pooja Sharma', 'Subrat Sharma', 'Geeta Sharma', '2003-03-03', 'Male', 'O-', 'pooja.sharma17@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(528, 'ITM018', 'Siddharth Dash', 'Debasish Dash', 'Saraswati Dash', '2003-03-04', 'Female', 'O+', 'siddharth.dash18@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(529, 'ITM019', 'Suresh Jenna', 'Manas Jenna', 'Sumitra Jenna', '2003-03-05', 'Male', 'A-', 'suresh.jenna19@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(530, 'ITM020', 'Sneha Pradhan', 'Ramesh Pradhan', 'Anita Pradhan', '2003-03-06', 'Female', 'B+', 'sneha.pradhan20@example.com', 'B.Sc ITM', '2025', 1, '2026-03-17 06:54:19'),
(531, 'ITM021', 'Aman Nayak', 'Rakesh Nayak', 'Sunita Nayak', '2003-03-07', 'Male', 'O+', 'aman.nayak21@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(532, 'ITM022', 'Pooja Das', 'Sanjay Das', 'Mina Das', '2003-03-08', 'Female', 'A+', 'pooja.das22@example.com', 'B.Sc ITM', '2025', 1, '2026-05-10 15:45:13'),
(533, 'ITM023', 'Rahul Behera', 'Ajay Behera', 'Sushma Behera', '2003-03-09', 'Male', 'B+', 'rahul.behera23@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(534, 'ITM024', 'Neha Mohanty', 'Prakash Mohanty', 'Anita Mohanty', '2003-03-10', 'Female', 'AB+', 'neha.mohanty24@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(535, 'ITM025', 'Arjun Sahoo', 'Dilip Sahoo', 'Rina Sahoo', '2003-03-11', 'Male', 'O-', 'arjun.sahoo25@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(536, 'ITM026', 'Kajal Rout', 'Suresh Rout', 'Mamta Rout', '2003-03-12', 'Female', 'B-', 'kajal.rout26@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(537, 'ITM027', 'Vikash Panda', 'Ashok Panda', 'Geeta Panda', '2003-03-13', 'Male', 'A-', 'vikash.panda27@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(538, 'ITM028', 'Ananya Swain', 'Ranjan Swain', 'Laxmi Swain', '2003-03-14', 'Female', 'O+', 'ananya.swain28@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(539, 'ITM029', 'Deepak Malik', 'Bharat Malik', 'Sabitri Malik', '2003-03-15', 'Male', 'AB-', 'deepak.malik29@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(540, 'ITM030', 'Ishita Mishra', 'Pradeep Mishra', 'Sangita Mishra', '2003-03-16', 'Female', 'A+', 'ishita.mishra30@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(541, 'ITM031', 'Suman Patra', 'Rabi Patra', 'Kabita Patra', '2003-03-17', 'Male', 'B+', 'suman.patra31@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(542, 'ITM032', 'Tina Kar', 'Bikash Kar', 'Madhabi Kar', '2003-03-18', 'Female', 'O-', 'tina.kar32@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(543, 'ITM033', 'Rajesh Sethy', 'Narayan Sethy', 'Purnima Sethy', '2003-03-19', 'Male', 'A+', 'rajesh.sethy33@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(544, 'ITM034', 'Monalisa Das', 'Gobinda Das', 'Sujata Das', '2003-03-20', 'Female', 'B+', 'monalisa.das34@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(545, 'ITM035', 'Akash Lenka', 'Pratap Lenka', 'Anjali Lenka', '2003-03-21', 'Male', 'O+', 'akash.lenka35@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(546, 'ITM036', 'Ritika Jena', 'Debasis Jena', 'Sasmita Jena', '2003-03-22', 'Female', 'AB+', 'ritika.jena36@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(547, 'ITM037', 'Niranjan Rout', 'Kailash Rout', 'Mina Rout', '2003-03-23', 'Male', 'A-', 'niranjan.rout37@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(548, 'ITM038', 'Sweta Nayak', 'Bijay Nayak', 'Lopita Nayak', '2003-03-24', 'Female', 'O+', 'sweta.nayak38@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(549, 'ITM039', 'Biswajit Barik', 'Ramesh Barik', 'Sushila Barik', '2003-03-25', 'Male', 'B-', 'biswajit.barik39@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13'),
(550, 'ITM040', 'Pallavi Senapati', 'Madhusudan Senapati', 'Binapani Senapati', '2003-03-26', 'Female', 'A+', 'pallavi.senapati40@example.com', 'B.Sc ITM', '2025', 0, '2026-05-10 15:45:13');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `student_roll_number` varchar(20) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `warden_reply` text DEFAULT NULL,
  `complaint_photo` varchar(255) DEFAULT NULL,
  `status` enum('Pending','In Progress','Resolved') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `student_roll_number`, `category`, `description`, `warden_reply`, `complaint_photo`, `status`, `created_at`) VALUES
(1, 'ITM002', 'Electricity', 'frequent powercut', 'This problem resolved', NULL, 'Resolved', '2026-03-17 08:02:06'),
(2, 'ITM003', 'Mess', 'BAD FOOD VERY BAD WORST QUALITY', NULL, NULL, 'Resolved', '2026-03-17 08:35:17'),
(3, 'ITM003', 'Mess', 'BAD FOOD VERY BAD WORST QUALITY', NULL, NULL, 'Resolved', '2026-03-17 08:35:21'),
(4, 'ITM003', 'Mess', 'BAD FOOD VERY BAD WORST QUALITY', 'mess food issuess will be resolved soon', NULL, 'In Progress', '2026-03-17 08:35:23'),
(5, 'ITM003', 'WiFi', 'TOO Bad,mnkjhuhiy', NULL, NULL, 'In Progress', '2026-03-17 08:45:31'),
(6, 'ITM004', 'Electricity', 'BAD lighting', 'asdfghjkl;', NULL, 'In Progress', '2026-03-18 09:47:21'),
(7, 'ITM007', 'Mess', 'bad food got worms in it', 'mess food issuess will be resolved soon', NULL, 'In Progress', '2026-03-19 14:02:05'),
(8, 'ITM003', '', 'Bad water quality', 'ok we will look  into this matter', 'req_1775719031_185.gif', 'In Progress', '2026-04-09 07:17:11'),
(9, 'ITM003', 'Ragging', 'Very bad people', NULL, 'req_1775745023_431.jpg', 'In Progress', '2026-04-09 14:30:23'),
(10, 'ITM002', 'Mess', 'got worms in my food ..', 'it will be resolved soon', 'req_1777646431_195.jpg', 'In Progress', '2026-05-01 14:40:31'),
(11, 'ITM022', 'Mess', 'The Food Quality is Bad', 'The Issue Will be resolved soon', 'req_1778462372_811.jpeg', 'Resolved', '2026-05-11 01:19:32'),
(12, 'ITM004', 'Mess', 'bad food quality', 'wer try our best', 'req_1778486423_811.jpeg', 'Resolved', '2026-05-11 08:00:23'),
(13, 'ITM010', 'Mess', 'bad food quality', 'we will resolve this as soon', 'req_1778488953_568.jpeg', 'Resolved', '2026-05-11 08:42:33');

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `hostel_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostels`
--

INSERT INTO `hostels` (`id`, `hostel_name`, `gender`) VALUES
(1, 'East Boys Hostel', 'Male'),
(2, 'Purvi Girls Hostel', 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_registrations`
--

CREATE TABLE `hostel_registrations` (
  `id` int(11) NOT NULL,
  `student_roll_number` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `personal_phone` varchar(15) NOT NULL,
  `parent_phone` varchar(15) NOT NULL,
  `local_guardian_name` varchar(100) DEFAULT NULL,
  `guardian_phone` varchar(15) DEFAULT NULL,
  `local_guardian_aadhar` varchar(12) DEFAULT NULL,
  `blood_group` varchar(5) NOT NULL,
  `aadhar_number` varchar(12) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `country` varchar(50) DEFAULT NULL,
  `present_address` text NOT NULL,
  `permanent_address` text NOT NULL,
  `student_photo` varchar(255) NOT NULL,
  `guardian_photo` varchar(255) NOT NULL,
  `fee_receipt` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `room_id` int(11) DEFAULT NULL,
  `student_photo_type` varchar(50) DEFAULT NULL,
  `guardian_photo_type` varchar(50) DEFAULT NULL,
  `receipt_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostel_registrations`
--

INSERT INTO `hostel_registrations` (`id`, `student_roll_number`, `name`, `father_name`, `mother_name`, `email`, `dob`, `personal_phone`, `parent_phone`, `local_guardian_name`, `guardian_phone`, `local_guardian_aadhar`, `blood_group`, `aadhar_number`, `city`, `state`, `country`, `present_address`, `permanent_address`, `student_photo`, `guardian_photo`, `fee_receipt`, `status`, `applied_at`, `room_id`, `student_photo_type`, `guardian_photo_type`, `receipt_type`) VALUES
(34, 'ITM002', 'Alice Smith', 'Alan Smith', 'Mary Smith', 'alice@example.com', '2003-02-16', '9865321472', '7894561235', 'Rakesh Sharma', '1236547893', '741085296323', 'A+', '741852963321', 'Cuttack', 'Odisha', 'India', 'A-25', 'a-98', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCALcAt8DASIAAhEBAxEB/8QAGwAAAgMBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+ICKElDQ19QUk9GSUxFAAEBAAACGAAAAAACEAAAbW50clJHQiBYWVogAAAAAAAAAAAAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-17 06:57:55', 3, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(36, 'ITM003', 'Ritu Mohanty', 'Gopal Mohanty', 'Sumitra Mohanty', 'ritu.mohanty3@example.com', '2003-02-17', '9865321472', '9178471223', 'Mahesh Patel', '1236545582', '78945612378', 'AB+', '78945612302', 'Sarahnpur', 'New york', 'India', 'a-98', 'a-87', '/9j/4AAQSkZJRgABAQEASABIAAD/4QCARXhpZgAATU0AKgAAAAgABgESAAMAAAABAAEAAAEaAAUAAAABAAAAVgEbAAUAAAABAAAAXgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAZgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVo', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCALgAuADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVogB+AAAQABAAAAAAA', 'approved', '2026-03-17 08:30:02', 2, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(37, 'ITM004', 'Priya Pradhan', 'Pradeep Pradhan', 'Sumitra Pradhan', 'priya.pradhan4@example.com', '2003-02-18', '74108529631', '74125896354', 'Debasish Dash', '7465621863', '741085288632', 'A+', '741855763321', 'Kullu', 'Himachal Pradesh', 'India', 'm-98', '6-89', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+ICKElDQ19QUk9GSUxFAAEBAAACGAAAAAAEMAAAbW50clJHQiBYWVogAAAAAAAAAAAAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAMAAgADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVogB+AAAQABAAAAAAA', 'approved', '2026-03-17 15:44:11', 3, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(38, 'ITM005', 'Siddharth Tripathy', 'Subrat Tripathy', 'Anita Tripathy', 'siddharth.tripathy5@example.com', '2003-02-19', '9125321472', '7411289635', 'Debasish Dash', '1236545582', '741085296323', 'A-', '789458529632', 'Manali', 'Uttar Pradesh', 'India', '8-9', '9-6', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+ICKElDQ19QUk9GSUxFAAEBAAACGAAAAAACEAAAbW50clJHQiBYWVogAAAAAAAAAAAAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCALgAuADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-17 16:41:25', 1, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(39, 'ITM006', 'Rohan Das', 'Manoj Das', 'Kanti Das', 'rohan.das6@example.com', '2003-02-20', '1236933310', '7845633310', 'Rakesh Sharma', '7465621123', '741085288456', 'O-', '741085296789', 'Los angels', 'Himachal Pradesh', 'India', 's-98', 'A-98', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAMAAgADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCALgAuADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-19 04:27:05', 4, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(40, 'ITM007', 'Manish Swain', 'Manas Swain', 'Sujata Swain', 'manish.swain7@example.com', '2003-02-21', '12355433310', '74125896564', 'Rakesh Sharma', '7465625563', '741085566323', 'A-', '74185566332', 'Sarahnpur', 'Uttar Pradesh', 'India', 'f652', 'smnf335', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAMAAgADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAUZAuADASIAAhEBAxEB/8QAGwAAAgMBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVogB+AAAQABAAAAAAA', 'approved', '2026-03-19 13:46:32', 1, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(41, 'ITM020', 'Sneha Pradhan', 'Ramesh Pradhan', 'Anita Pradhan', 'sneha.pradhan20@example.com', '2003-03-06', '1236933310', '74125896354', 'Alice Smith', '1245545582', '741085288632', 'B+', '741085296323', 'Kullu', 'Himachal Pradesh', 'India', 'DFGHJK', 'FGHJK', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCALcAt8DASIAAhEBAxEB/8QAGwAAAgMBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+ICKElDQ19QUk9GSUxFAAEBAAACGAAAAAAEMAAAbW50clJHQiBYWVogAAAAAAAAAAAAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-19 14:04:11', 4, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(42, 'ITM019', 'Suresh Jenna', 'Manas Jenna', 'Sumitra Jenna', 'suresh.jenna19@example.com', '2003-03-05', '9125321472', '9178471223', 'Pradeep Pradhan', '1236545582', '741852963545', 'A-', '123669479923', 'srinagar', 'Jammu Kashmir', 'India', 'ASFGHkhjkl5566', 'Cbnm651', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAUfAuADASIAAhEBAxEB/8QAHAAAAgMBAQEBAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAUAAtADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVogB+AAAQABAAAAAAA', 'approved', '2026-03-19 14:06:36', 2, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(43, 'ITM018', 'Siddharth Dash', 'Debasish Dash', 'Saraswati Dash', 'siddharth.dash18@example.com', '2003-03-04', '74108529631', '7894561235', ' Lakshmi Iyer', '1236547793', '78945612378', 'O+', '123656647992', 'Cuttack', 'Jammu Kashmir', 'India', 'vbhjkl', 'FGHJKL', '/9j/4AAQSkZJRgABAQEASABIAAD/4QB0RXhpZgAATU0AKgAAAAgABQEaAAUAAAABAAAASgEbAAUAAAABAAAAUgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAWgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+ICKElDQ19QUk9GSUxFAAEBAAACGAAAAAACEAAAbW50clJHQiBYWVogAAAAAAAAAAAAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAMAAgADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-19 14:08:44', 6, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(44, 'ITM017', 'Pooja Sharma', 'Subrat Sharma', 'Geeta Sharma', 'pooja.sharma17@example.com', '2003-03-03', '7846933310', '7411289635', 'Mahesh Patel', '1245545582', '741085288632', 'O-', '123677884799', 'Kullu', 'Jammu Kashmir', 'India', 'ASDFGHJKL', 'DFGHJKL;', '/9j/4AAQSkZJRgABAQEASABIAAD/4QCARXhpZgAATU0AKgAAAAgABgESAAMAAAABAAEAAAEaAAUAAAABAAAAVgEbAAUAAAABAAAAXgEoAAMAAAABAAIAAAITAAMAAAABAAEAAMb+AAIAAAARAAAAZgAAAAAAAABIAAAAAQAAAEgAAAABR29vZ2xlIEluYy4gMjAxNgAA/+IB2ElDQ19QUk9GSUxFAAEBAAAByAAAAAAEMAAAbW50clJHQiBYWVo', '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhYaHSUfGhsjHBYWICwgIyYnKSopGR8tMC0oMCUoKSj/2wBDAQcHBwoIChMKChMoGhYaKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCgoKCj/wgARCAUAAtADASIAAhEBAxEB/8QAHAAAAQUBAQEAAAA', '/9j/4AAQSkZJRgABAQEASABIAAD/7QCCUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGYcAgAAAgAEHAIoAFpGQk1EMjMwMDA5NmIwMTAwMDA5ODI1MDAwMGE1MzMwMDAwMWE0MTAwMDAxMDkxMDAwMDlmYTEwMDAwZWJiNzAwMDA5ZmNiMDAwMGZiZGEwMDAwNmJmNjAwMDD/2wBDAAYEBQYFBAYGBQYHBwYIChAKCgkJChQODwwQFxQYGBcUFhY', 'approved', '2026-03-19 14:10:01', 5, 'image/jpeg', 'image/jpeg', 'image/jpeg'),
(45, 'ITM001', 'John Doe', 'Robert Doe', 'Sarah Doe', 'john.doe@example.com', '2003-05-10', '8018107502', '9337403023', 'FTR', '9181585826', '12345678946', 'O+', '155151515549', 'Cuttack', 'odisha', 'india', 'HTRJTR', 'GRYR4', 'iVBORw0KGgoAAAANSUhEUgAAAhcAAABnCAYAAACzZGCgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAP+lSURBVHhe7P1Xsy1JducH/txDi633kVfkzawqAOyGdTfJ5pjN03wOGkk0GoXmfI36aPNC2ryQnG4ABVSluOrorXVonwd33yfOzptZ6BnaDAnUuhb37FAeHh7uy5cv8V/i//E//T8VP0F', 'iVBORw0KGgoAAAANSUhEUgAAA5AAAAF6CAYAAABvDLfpAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAFTbSURBVHhe7d15fFTlvfjxb26LaRNwxEAsxQwJEfjRBBBZXCC/yL7EpQJuLDXV3FKgVUOvIoj35lYUg68atUVLfymNCxAFsUUjyhZjglKWskZ+iiGYNEUDEVMDvSm/e/P7gzmHc545Z+a', 'iVBORw0KGgoAAAANSUhEUgAAAjMAAABjCAYAAABuQ4EcAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAMmBSURBVHhe7L13eF3FtT787tObeu+9WbZluRdsMLaxTTGY3lu4SUguJCG/wE1CKAkhhQQICSkkBIwxxYCBAMYGF7nbsixZvfdejnSk09s+3x931nyjY7nkhhhzr97n0SPpnL2nrFlt1qy', 'approved', '2026-04-02 16:15:48', 5, 'image/png', 'image/png', 'image/png'),
(46, 'ITM015', 'Kavita Rout', 'Manoj Rout', 'Reena Rout', 'kavita.rout15@example.com', '2003-03-01', '8018107502', '9337403023', 'FTR', '9181585827', '12345678914', 'A+', '155151515540', 'Cuttack', 'odisha', 'india', 'yyfyu', 'hjffyu', '1775555688_4525.jpg', '1775555688_4157.png', '1775555688_1220.jpeg', 'approved', '2026-04-07 09:54:48', 113, 'image/jpeg', 'image/png', 'image/jpeg'),
(47, 'ITM008', 'Kavita Dash', 'Debasish Dash', 'Sujata Dash', 'kavita.dash8@example.com', '2003-02-22', '8018107602', '9333403023', 'Guru', '9181585926', '12345677912', 'B+', '98765442198', 'Kendujhar', 'odisha', 'india', 'LHYPHUJP', 'N,HNLHJL', '1775633034_1985.jpg', '1775633034_6067.jpg', '1775633034_2636.png', 'approved', '2026-04-08 07:23:54', 6, 'image/jpeg', 'image/jpeg', 'image/png'),
(50, 'ITM009', 'Rohan Biswal', 'Manoj Biswal', 'Reena Biswal', 'rohan.biswal9@example.com', '2003-02-23', '8018107502', '9337403023', 'Raghuram', '9181885826', '12845678912', 'O-', '166151515512', 'Cuttack', 'odisha', 'india', 'CDA 13', 'Jagatpur', '1778350260_8645.webp', '1778350260_2482.webp', '1778350260_5071.png', 'approved', '2026-05-09 18:11:00', 113, 'image/webp', 'image/webp', 'image/png'),
(53, 'ITM022', 'Pooja Das', 'Sanjay Das', 'Mina Das', 'pooja.das22@example.com', '2003-03-08', '8018107602', '9337403023', 'Guru', '9181588826', '19345678946', 'A+', '155951515549', 'Kendujhar', 'odisha', 'india', 'dsgdsgdgdg', 'cbccccbc', '1778428175_1855.png', '1778428175_4284.png', '1778428175_9793.jpeg', 'approved', '2026-05-10 15:49:35', 141, 'image/png', 'image/png', 'image/jpeg'),
(54, 'ITM010', 'Siddharth Behera', 'Manoj Behera', 'Laxmi Behera', 'siddharth.behera10@example.com', '2003-02-24', '8018107502', '9337403023', 'Jyoti', '9181588826', '19345678946', 'B-', '155151515556', 'Kendujhar', 'odisha', 'india', 'A-98', 'A-98', '1778485391_9091.webp', '1778485391_1947.webp', '1778485391_1009.jpeg', 'approved', '2026-05-11 07:43:11', 16, 'image/webp', 'image/webp', 'image/jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `student_roll_number` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `description` text NOT NULL,
  `status` enum('Pending','Approved','Disapproved') DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `student_roll_number`, `start_date`, `end_date`, `description`, `status`, `applied_at`) VALUES
(1, 'ITM003', '2026-03-18', '2026-03-24', 'GOING HOME', 'Approved', '2026-03-17 08:31:47'),
(2, 'ITM003', '2026-03-18', '2026-03-24', 'GOING HOME', 'Disapproved', '2026-03-17 08:32:44'),
(3, 'ITM003', '2026-03-18', '2026-03-24', 'GOING HOME', 'Disapproved', '2026-03-17 08:33:05'),
(4, 'ITM003', '2026-03-18', '2026-03-24', 'GOING HOME', 'Disapproved', '2026-03-17 08:33:09'),
(5, 'ITM003', '2026-03-18', '2026-03-24', 'GOING HOME', 'Approved', '2026-03-17 08:34:11'),
(6, 'ITM004', '2026-03-20', '2026-03-22', 'going home', 'Approved', '2026-03-18 09:47:45'),
(7, 'ITM007', '2026-03-20', '2026-03-27', 'going home for fun', 'Approved', '2026-03-19 14:02:27'),
(8, 'ITM002', '2026-05-04', '2026-05-16', 'asdfghjkl;zxcvbnm,.', 'Disapproved', '2026-05-01 14:43:50'),
(9, 'ITM003', '2026-05-04', '2026-05-13', 'QWERTYUIOP[/dfghjkln  dfghjkl  dfghjkl;bxcvbnm,.fghjkl\r\ndfghjkldkfmncrdv dfvb ebch 66++f\r\n\r\nefvehbfhebf  fjne ehfje ei fejf  e efhei ef ekfje fefj ef efj  \r\ne feygf ejfn e \r\n  eij fcn fnn en   d el fekflemf', 'Disapproved', '2026-05-01 14:45:14'),
(12, 'ITM010', '2026-05-10', '2026-05-15', 'Leave from the hostel due to personal reasons.', 'Approved', '2026-05-09 20:35:06'),
(13, 'ITM022', '2026-05-11', '2026-05-15', 'Personal issue', 'Approved', '2026-05-11 01:22:44'),
(14, 'ITM004', '2026-05-11', '2026-05-11', 'Personal leave', 'Approved', '2026-05-11 08:02:21'),
(15, 'ITM010', '2026-05-11', '2026-05-13', 'Personal', 'Pending', '2026-05-11 08:44:17');

-- --------------------------------------------------------

--
-- Table structure for table `meal_prices`
--

CREATE TABLE `meal_prices` (
  `meal_type` enum('Breakfast','Lunch','Dinner') NOT NULL,
  `price` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_prices`
--

INSERT INTO `meal_prices` (`meal_type`, `price`) VALUES
('Breakfast', 20),
('Lunch', 50),
('Dinner', 30);

-- --------------------------------------------------------

--
-- Table structure for table `mess_bills`
--

CREATE TABLE `mess_bills` (
  `id` int(11) NOT NULL,
  `student_roll_number` varchar(20) NOT NULL,
  `billing_month` varchar(7) NOT NULL,
  `total_amount` int(11) NOT NULL DEFAULT 0,
  `b_price` int(11) DEFAULT 0,
  `l_price` int(11) DEFAULT 0,
  `d_price` int(11) DEFAULT 0,
  `status` enum('Pending','Paid') DEFAULT 'Pending',
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mess_bills`
--

INSERT INTO `mess_bills` (`id`, `student_roll_number`, `billing_month`, `total_amount`, `b_price`, `l_price`, `d_price`, `status`, `generated_at`) VALUES
(1, 'ITM002', '2026-03', 1630, 0, 0, 0, 'Pending', '2026-03-18 09:36:02'),
(2, 'ITM003', '2026-03', 1620, 0, 0, 0, 'Paid', '2026-03-18 09:36:02'),
(6, 'ITM004', '2026-03', 1640, 0, 0, 0, 'Pending', '2026-03-18 09:52:22'),
(7, 'ITM001', '2026-04', 1640, 20, 40, 40, 'Paid', '2026-04-07 10:18:02'),
(11, 'ITM015', '2026-04', 1640, 20, 40, 40, 'Pending', '2026-04-08 06:10:01'),
(15, 'ITM003', '2026-04', 1620, 20, 40, 40, 'Paid', '2026-04-08 06:58:29'),
(25, 'ITM008', '2026-04', 1680, 20, 40, 40, 'Paid', '2026-04-08 07:30:24'),
(28, 'ITM002', '2026-04', 1640, 20, 40, 40, 'Paid', '2026-04-11 02:50:43'),
(30, 'ITM004', '2026-04', 1620, 20, 40, 40, 'Paid', '2026-04-11 02:50:43'),
(31, 'ITM005', '2026-04', 1620, 20, 40, 40, 'Paid', '2026-04-11 02:50:43'),
(44, 'ITM005', '2026-03', 1610, 0, 0, 0, 'Paid', '2026-04-11 02:51:29'),
(45, 'ITM006', '2026-03', 1600, 0, 0, 0, 'Pending', '2026-04-11 02:51:29'),
(46, 'ITM007', '2026-03', 1610, 0, 0, 0, 'Pending', '2026-04-11 02:51:30'),
(47, 'ITM019', '2026-03', 1610, 0, 0, 0, 'Pending', '2026-04-11 02:51:30'),
(193, 'ITM006', '2026-04', 1600, 20, 40, 40, 'Pending', '2026-04-14 07:43:16'),
(194, 'ITM007', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-04-14 07:43:16'),
(197, 'ITM017', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-04-14 07:43:16'),
(198, 'ITM018', '2026-04', 1600, 20, 40, 40, 'Pending', '2026-04-14 07:43:16'),
(199, 'ITM019', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-04-14 07:43:16'),
(200, 'ITM020', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-04-14 07:43:16'),
(240, 'ITM001', '2026-05', 1600, 20, 50, 30, 'Paid', '2026-05-01 14:38:23'),
(241, 'ITM002', '2026-05', 1640, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(242, 'ITM003', '2026-05', 1620, 20, 50, 30, 'Paid', '2026-05-01 14:38:23'),
(243, 'ITM004', '2026-05', 1640, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(244, 'ITM005', '2026-05', 1620, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(245, 'ITM006', '2026-05', 1620, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(246, 'ITM007', '2026-05', 1620, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(247, 'ITM008', '2026-05', 1600, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(248, 'ITM015', '2026-05', 1600, 20, 50, 30, 'Paid', '2026-05-01 14:38:23'),
(249, 'ITM017', '2026-05', 1600, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(250, 'ITM018', '2026-05', 1600, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(251, 'ITM019', '2026-05', 1600, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(252, 'ITM020', '2026-05', 1600, 20, 50, 30, 'Pending', '2026-05-01 14:38:23'),
(287, 'ITM009', '2026-05', 1620, 20, 50, 30, 'Paid', '2026-05-09 20:20:41'),
(288, 'ITM010', '2026-05', 1620, 20, 50, 30, 'Pending', '2026-05-09 20:20:41'),
(302, 'ITM009', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-05-09 20:23:24'),
(303, 'ITM010', '2026-04', 1600, 20, 40, 40, 'Paid', '2026-05-09 20:23:24'),
(339, 'ITM022', '2026-05', 1600, 20, 50, 30, 'Paid', '2026-05-11 01:15:49');

-- --------------------------------------------------------

--
-- Table structure for table `mess_managers`
--

CREATE TABLE `mess_managers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mess_managers`
--

INSERT INTO `mess_managers` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'messadmin', '$2y$10$rWZ.Sz.Mj4v/QeVdwGEWo.QgnYCsA3IQv/ed.3PgENTW3S3IV5CUu', '2026-03-18 07:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `mess_menus`
--

CREATE TABLE `mess_menus` (
  `id` int(11) NOT NULL,
  `serve_date` date NOT NULL,
  `meal_type` enum('Breakfast','Lunch','Dinner') NOT NULL,
  `veg_items` text NOT NULL,
  `non_veg_items` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mess_menus`
--

INSERT INTO `mess_menus` (`id`, `serve_date`, `meal_type`, `veg_items`, `non_veg_items`, `created_at`, `price`) VALUES
(1, '2026-03-19', 'Breakfast', 'butter paneer', 'na', '2026-03-17 09:01:58', 10),
(2, '2026-03-18', 'Lunch', 'RICE, DAL', 'CHICKEN', '2026-03-17 09:02:32', 0),
(3, '2026-03-18', 'Dinner', 'PANEER, ROTI', 'EGG', '2026-03-17 09:02:54', 0),
(5, '2026-03-19', 'Lunch', 'rice dal, panner', 'fish', '2026-03-18 09:42:55', 40),
(6, '2026-03-19', 'Dinner', 'pulao', 'biriyani', '2026-03-18 09:43:19', 40),
(7, '2026-03-20', 'Breakfast', 'Bread', 'Omlet', '2026-03-19 13:49:53', 10),
(8, '2026-03-20', 'Lunch', 'Rice dal', 'eggs', '2026-03-19 13:50:14', 30),
(9, '2026-03-20', 'Dinner', 'ROTI', 'Fish', '2026-03-19 13:50:30', 60),
(11, '2026-03-21', 'Dinner', 'roti', 'mutton', '2026-03-19 13:52:08', 50),
(12, '2026-03-21', 'Breakfast', 'upma', 'na', '2026-03-19 13:52:23', 10),
(13, '2026-03-21', 'Lunch', 'fried rice', 'chiken 65', '2026-03-19 13:52:46', 30),
(14, '2026-04-08', 'Breakfast', 'paneer', 'chicken', '2026-04-07 10:12:41', 10),
(15, '2026-04-08', 'Lunch', 'uiu', 'kiiu', '2026-04-07 10:12:56', 30),
(16, '2026-04-08', 'Dinner', 'kjhioio', 'khiuih', '2026-04-07 10:13:07', 50),
(17, '2026-04-09', 'Breakfast', 'gioergiero', 'kldi', '2026-04-08 06:07:58', 10),
(18, '2026-04-09', 'Lunch', 'f,m knlfie', 'vfklvfio', '2026-04-08 06:08:07', 30),
(19, '2026-04-09', 'Dinner', 'vkfviofjo', 'lkfovfio', '2026-04-08 06:08:16', 50),
(20, '2026-04-10', 'Breakfast', 'Pizza', 'Chicken Tikka', '2026-04-09 07:33:42', 10),
(21, '2026-04-10', 'Lunch', 'Veg Biriyani', 'Mutton Biriyani', '2026-04-09 07:34:04', 30),
(22, '2026-04-10', 'Dinner', 'Roti , Tadka', 'Roti , Egg Curry', '2026-04-09 07:35:05', 50),
(23, '2026-04-12', 'Breakfast', 'jalebi', 'na', '2026-04-11 03:01:30', 10),
(24, '2026-04-12', 'Lunch', 'papad', 'na', '2026-04-11 03:01:46', 40),
(25, '2026-04-12', 'Dinner', 'roti', 'na', '2026-04-11 03:02:01', 50),
(26, '2026-04-13', 'Breakfast', 'roti', 'na', '2026-04-12 12:30:38', 25),
(27, '2026-04-13', 'Lunch', 'panner', 'na', '2026-04-12 12:30:47', 25),
(28, '2026-04-13', 'Dinner', 'grass', 'na', '2026-04-12 12:31:17', 10),
(29, '2026-04-14', 'Breakfast', 'asd', 'asd', '2026-04-13 01:21:24', 30),
(30, '2026-04-14', 'Lunch', 'asdcfv', 'asdxc', '2026-04-13 01:21:30', 30),
(31, '2026-04-14', 'Dinner', 'asdcfv', 'azsxdcfv', '2026-04-13 01:21:35', 30),
(32, '2026-05-02', 'Breakfast', 'Paneer', 'NA', '2026-05-01 14:36:24', 20),
(33, '2026-05-02', 'Dinner', 'biriyani', 'Chicken', '2026-05-01 14:36:46', 30),
(34, '2026-05-02', 'Lunch', 'Pulao', 'Fish', '2026-05-01 14:37:04', 50),
(35, '2026-05-10', 'Breakfast', 'Upma with coconut chutney', 'Boiled Eggs with salad &amp; toast', '2026-05-09 13:27:20', 20),
(36, '2026-05-10', 'Lunch', 'Dal Makhani with jeera rice', 'Curd Rice, Fish fry, drumstick leaves fry', '2026-05-09 13:37:38', 50),
(37, '2026-05-10', 'Dinner', 'Veg Pulao with curd &amp; salad', 'Chicken Tikka with naan', '2026-05-09 13:38:51', 30),
(39, '2026-05-12', 'Breakfast', 'P', 'Q', '2026-05-11 01:12:26', 20),
(40, '2026-05-12', 'Lunch', 'L', 'Chicken', '2026-05-11 01:12:38', 50),
(41, '2026-05-12', 'Dinner', 'D', 'Chicken', '2026-05-11 01:12:53', 30);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `posted_by` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `content`, `posted_by`, `created_at`) VALUES
(3, 'hostel fee deadline', 'All students are advised to pay their hostel and meal dues before 15/05/2026.', 'admin', '2026-05-09 13:16:08'),
(4, 'Maintenance of Cleanliness and Hostel Discipline', 'All hostel residents are hereby instructed to maintain proper cleanliness and discipline within the hostel premises. It has been observed that common areas, corridors, bathrooms, and dining spaces are not being maintained properly by some residents.\r\n\r\nStudents are advised to:\r\n\r\nKeep their rooms and surroundings clean.\r\nAvoid littering in corridors and common areas.\r\nMaintain silence during study hours.\r\nSwitch off lights, fans, and electrical appliances when not in use.\r\nCooperate with hostel staff in maintaining hygiene and discipline.\r\n\r\nAny student found violating hostel rules may face disciplinary action as per hostel regulations.\r\n\r\nAll residents are requested to cooperate for a clean, safe, and peaceful hostel environment.\r\n\r\nBy Order\r\nHostel Administration\r\nRavenshaw University', 'admin', '2026-05-09 17:51:22'),
(5, 'Hostel Gate Closing Time', 'All hostel residents are hereby informed that the hostel gate will be closed at 9:00 PM every day. Students are advised to return to the hostel before the closing time.\r\n\r\nLate entry without prior permission from the hostel authorities will not be allowed except in emergency situations.\r\n\r\nAll students are requested to cooperate and maintain hostel discipline.\r\n\r\nBy Order\r\nHostel Administration\r\nRavenshaw University', 'admin', '2026-05-11 01:11:21'),
(6, 'krishna', 'All hostel residents are hereby instructed to maintain proper cleanliness and discipline within the hostel premises. It has been observed that common areas, corridors, bathrooms, and dining spaces are not being maintained properly by some residents.\r\n\r\nStudents are advised to:\r\n\r\nKeep their rooms and surroundings clean.\r\nAvoid littering in corridors and common areas.\r\nMaintain silence during study hours.\r\nSwitch off lights, fans, and electrical appliances when not in use.\r\nCooperate with hostel staff in maintaining hygiene and discipline.\r\n\r\nAny student found violating hostel rules may face disciplinary action as per hostel regulations.\r\n\r\nAll residents are requested to cooperate for a clean, safe, and peaceful hostel environment.\r\n\r\nBy Order', 'admin', '2026-05-11 08:03:39');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `hostel_id` int(11) NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `capacity` int(11) DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `hostel_id`, `room_number`, `capacity`) VALUES
(1, 1, 'B-101', 2),
(2, 1, 'B-102', 2),
(3, 2, 'G-101', 2),
(4, 2, 'G-102', 2),
(5, 1, 'B-103', 2),
(6, 2, 'G-103', 2),
(7, 1, '1', 2),
(8, 1, '2', 2),
(9, 1, '3', 2),
(10, 1, '4', 2),
(11, 1, '5', 2),
(12, 1, '6', 2),
(13, 1, '7', 2),
(14, 1, '8', 2),
(15, 1, '9', 2),
(16, 1, '10', 2),
(17, 1, '11', 2),
(18, 1, '12', 2),
(19, 1, '13', 2),
(20, 1, '14', 2),
(21, 1, '15', 2),
(22, 1, '16', 2),
(23, 1, '17', 2),
(24, 1, '18', 2),
(25, 1, '19', 2),
(26, 1, '20', 2),
(27, 1, '21', 2),
(28, 1, '22', 2),
(29, 1, '23', 2),
(30, 1, '24', 2),
(31, 1, '25', 2),
(32, 1, '26', 2),
(33, 1, '27', 2),
(34, 1, '28', 2),
(35, 1, '29', 2),
(36, 1, '30', 2),
(37, 1, '31', 2),
(38, 1, '32', 2),
(39, 1, '33', 2),
(40, 1, '34', 2),
(41, 1, '35', 2),
(42, 1, '36', 2),
(43, 1, '37', 2),
(44, 1, '38', 2),
(45, 1, '39', 2),
(46, 1, '40', 2),
(47, 1, '41', 2),
(48, 1, '42', 2),
(49, 1, '43', 2),
(50, 1, '44', 2),
(51, 1, '45', 2),
(52, 1, '46', 2),
(53, 1, '47', 2),
(54, 1, '48', 2),
(55, 1, '49', 2),
(56, 1, '50', 2),
(57, 1, '51', 2),
(58, 1, '52', 2),
(59, 1, '53', 2),
(60, 1, '54', 2),
(61, 1, '55', 2),
(62, 1, '56', 2),
(63, 1, '57', 2),
(64, 1, '58', 2),
(65, 1, '59', 2),
(66, 1, '60', 2),
(67, 1, '61', 2),
(68, 1, '62', 2),
(69, 1, '63', 2),
(70, 1, '64', 2),
(71, 1, '65', 2),
(72, 1, '66', 2),
(73, 1, '67', 2),
(74, 1, '68', 2),
(75, 1, '69', 2),
(76, 1, '70', 2),
(77, 1, '71', 2),
(78, 1, '72', 2),
(79, 1, '73', 2),
(80, 1, '74', 2),
(81, 1, '75', 2),
(82, 1, '76', 2),
(83, 1, '77', 2),
(84, 1, '78', 2),
(85, 1, '79', 2),
(86, 1, '80', 2),
(87, 1, '81', 2),
(88, 1, '82', 2),
(89, 1, '83', 2),
(90, 1, '84', 2),
(91, 1, '85', 2),
(92, 1, '86', 2),
(93, 1, '87', 2),
(94, 1, '88', 2),
(95, 1, '89', 2),
(96, 1, '90', 2),
(97, 1, '91', 2),
(98, 1, '92', 2),
(99, 1, '93', 2),
(100, 1, '94', 2),
(101, 1, '95', 2),
(102, 1, '96', 2),
(103, 1, '97', 2),
(104, 1, '98', 2),
(105, 1, '99', 2),
(106, 1, '100', 2),
(107, 1, '101', 2),
(108, 1, '102', 2),
(109, 1, '103', 2),
(110, 1, '104', 2),
(111, 1, '105', 2),
(112, 1, '106', 2),
(113, 1, '107', 2),
(114, 1, '108', 2),
(115, 1, '109', 2),
(116, 1, '110', 2),
(117, 1, '111', 2),
(118, 1, '112', 2),
(119, 1, '113', 2),
(120, 1, '114', 2),
(121, 1, '115', 2),
(122, 1, '116', 2),
(123, 1, '117', 2),
(124, 1, '118', 2),
(125, 1, '119', 2),
(126, 1, '120', 2),
(127, 1, '121', 2),
(128, 1, '122', 2),
(129, 1, '123', 2),
(130, 1, '124', 2),
(131, 1, '125', 2),
(132, 2, '1', 2),
(133, 2, '2', 2),
(134, 2, '3', 2),
(135, 2, '4', 2),
(136, 2, '5', 2),
(137, 2, '6', 2),
(138, 2, '7', 2),
(139, 2, '8', 2),
(140, 2, '9', 2),
(141, 2, '10', 2),
(142, 2, '11', 2),
(143, 2, '12', 2),
(144, 2, '13', 2),
(145, 2, '14', 2),
(146, 2, '15', 2),
(147, 2, '16', 2),
(148, 2, '17', 2),
(149, 2, '18', 2),
(150, 2, '19', 2),
(151, 2, '20', 2),
(152, 2, '21', 2),
(153, 2, '22', 2),
(154, 2, '23', 2),
(155, 2, '24', 2),
(156, 2, '25', 2),
(157, 2, '26', 2),
(158, 2, '27', 2),
(159, 2, '28', 2),
(160, 2, '29', 2),
(161, 2, '30', 2),
(162, 2, '31', 2),
(163, 2, '32', 2),
(164, 2, '33', 2),
(165, 2, '34', 2),
(166, 2, '35', 2),
(167, 2, '36', 2),
(168, 2, '37', 2),
(169, 2, '38', 2),
(170, 2, '39', 2),
(171, 2, '40', 2),
(172, 2, '41', 2),
(173, 2, '42', 2),
(174, 2, '43', 2),
(175, 2, '44', 2),
(176, 2, '45', 2),
(177, 2, '46', 2),
(178, 2, '47', 2),
(179, 2, '48', 2),
(180, 2, '49', 2),
(181, 2, '50', 2),
(182, 2, '51', 2),
(183, 2, '52', 2),
(184, 2, '53', 2),
(185, 2, '54', 2),
(186, 2, '55', 2),
(187, 2, '56', 2),
(188, 2, '57', 2),
(189, 2, '58', 2),
(190, 2, '59', 2),
(191, 2, '60', 2),
(192, 2, '61', 2),
(193, 2, '62', 2),
(194, 2, '63', 2),
(195, 2, '64', 2),
(196, 2, '65', 2),
(197, 2, '66', 2),
(198, 2, '67', 2),
(199, 2, '68', 2),
(200, 2, '69', 2),
(201, 2, '70', 2),
(202, 2, '71', 2),
(203, 2, '72', 2),
(204, 2, '73', 2),
(205, 2, '74', 2),
(206, 2, '75', 2),
(207, 2, '76', 2),
(208, 2, '77', 2),
(209, 2, '78', 2),
(210, 2, '79', 2),
(211, 2, '80', 2),
(212, 2, '81', 2),
(213, 2, '82', 2),
(214, 2, '83', 2),
(215, 2, '84', 2),
(216, 2, '85', 2),
(217, 2, '86', 2),
(218, 2, '87', 2),
(219, 2, '88', 2),
(220, 2, '89', 2),
(221, 2, '90', 2),
(222, 2, '91', 2),
(223, 2, '92', 2),
(224, 2, '93', 2),
(225, 2, '94', 2),
(226, 2, '95', 2),
(227, 2, '96', 2),
(228, 2, '97', 2),
(229, 2, '98', 2),
(230, 2, '99', 2),
(231, 2, '100', 2),
(232, 2, '101', 2),
(233, 2, '102', 2),
(234, 2, '103', 2),
(235, 2, '104', 2),
(236, 2, '105', 2),
(237, 2, '106', 2),
(238, 2, '107', 2),
(239, 2, '108', 2),
(240, 2, '109', 2),
(241, 2, '110', 2),
(242, 2, '111', 2),
(243, 2, '112', 2),
(244, 2, '113', 2),
(245, 2, '114', 2),
(246, 2, '115', 2),
(247, 2, '116', 2),
(248, 2, '117', 2),
(249, 2, '118', 2),
(250, 2, '119', 2),
(251, 2, '120', 2),
(252, 2, '121', 2),
(253, 2, '122', 2),
(254, 2, '123', 2),
(255, 2, '124', 2),
(256, 2, '125', 2);

-- --------------------------------------------------------

--
-- Table structure for table `student_meal_preferences`
--

CREATE TABLE `student_meal_preferences` (
  `id` int(11) NOT NULL,
  `student_roll_number` varchar(20) NOT NULL,
  `preference_date` date NOT NULL,
  `meal_type` enum('Breakfast','Lunch','Dinner') NOT NULL,
  `food_choice` enum('Veg','Non-Veg','Skipping') DEFAULT 'Veg',
  `price_charged` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_meal_preferences`
--

INSERT INTO `student_meal_preferences` (`id`, `student_roll_number`, `preference_date`, `meal_type`, `food_choice`, `price_charged`, `updated_at`) VALUES
(1, 'ITM002', '2026-03-18', 'Breakfast', 'Non-Veg', 0, '2026-03-17 11:20:03'),
(3, 'ITM002', '2026-03-18', 'Lunch', 'Veg', 0, '2026-03-17 11:20:03'),
(4, 'ITM002', '2026-03-18', 'Dinner', 'Veg', 0, '2026-03-17 11:20:03'),
(5, 'ITM004', '2026-03-18', 'Breakfast', 'Veg', 0, '2026-03-17 16:44:06'),
(6, 'ITM004', '2026-03-18', 'Lunch', 'Skipping', 0, '2026-03-17 17:07:36'),
(7, 'ITM004', '2026-03-18', 'Dinner', 'Non-Veg', 0, '2026-03-17 16:44:06'),
(8, 'ITM003', '2026-03-18', 'Breakfast', 'Veg', 0, '2026-03-17 16:44:31'),
(9, 'ITM003', '2026-03-18', 'Lunch', 'Veg', 0, '2026-03-17 16:44:31'),
(10, 'ITM003', '2026-03-18', 'Dinner', 'Veg', 0, '2026-03-17 16:44:31'),
(14, 'ITM002', '2026-03-19', 'Breakfast', 'Veg', 0, '2026-03-18 09:44:30'),
(15, 'ITM002', '2026-03-19', 'Lunch', 'Non-Veg', 0, '2026-03-18 09:44:30'),
(16, 'ITM002', '2026-03-19', 'Dinner', 'Non-Veg', 0, '2026-03-18 09:44:30'),
(17, 'ITM004', '2026-03-19', 'Breakfast', 'Veg', 0, '2026-03-18 09:46:22'),
(18, 'ITM004', '2026-03-19', 'Lunch', 'Non-Veg', 0, '2026-03-18 09:46:22'),
(19, 'ITM004', '2026-03-19', 'Dinner', 'Non-Veg', 0, '2026-03-18 09:46:22'),
(29, 'ITM003', '2026-03-19', 'Breakfast', 'Veg', 0, '2026-03-18 09:48:53'),
(30, 'ITM003', '2026-03-19', 'Lunch', 'Veg', 0, '2026-03-18 09:48:53'),
(31, 'ITM003', '2026-03-19', 'Dinner', 'Veg', 0, '2026-03-18 09:48:53'),
(35, 'ITM006', '2026-03-20', 'Breakfast', 'Skipping', 0, '2026-03-19 13:54:07'),
(36, 'ITM006', '2026-03-20', 'Lunch', 'Non-Veg', 0, '2026-03-19 13:53:33'),
(37, 'ITM006', '2026-03-20', 'Dinner', 'Non-Veg', 0, '2026-03-19 13:54:07'),
(44, 'ITM002', '2026-03-20', 'Breakfast', 'Non-Veg', 0, '2026-03-19 13:55:50'),
(45, 'ITM002', '2026-03-20', 'Lunch', 'Non-Veg', 0, '2026-03-19 13:55:50'),
(46, 'ITM002', '2026-03-20', 'Dinner', 'Non-Veg', 0, '2026-03-19 13:55:50'),
(47, 'ITM004', '2026-03-20', 'Breakfast', 'Non-Veg', 0, '2026-03-19 13:59:19'),
(48, 'ITM004', '2026-03-20', 'Lunch', 'Non-Veg', 0, '2026-03-19 13:59:19'),
(49, 'ITM004', '2026-03-20', 'Dinner', 'Skipping', 0, '2026-03-19 13:59:19'),
(50, 'ITM007', '2026-03-20', 'Breakfast', 'Non-Veg', 0, '2026-03-19 14:01:02'),
(51, 'ITM007', '2026-03-20', 'Lunch', 'Non-Veg', 0, '2026-03-19 14:01:02'),
(52, 'ITM007', '2026-03-20', 'Dinner', 'Non-Veg', 0, '2026-03-19 14:01:02'),
(53, 'ITM005', '2026-03-21', 'Breakfast', 'Veg', 0, '2026-03-20 03:07:16'),
(54, 'ITM005', '2026-03-21', 'Lunch', 'Non-Veg', 0, '2026-03-20 03:07:16'),
(55, 'ITM005', '2026-03-21', 'Dinner', 'Non-Veg', 0, '2026-03-20 03:07:16'),
(56, 'ITM004', '2026-03-21', 'Breakfast', 'Non-Veg', 0, '2026-03-20 03:08:03'),
(57, 'ITM004', '2026-03-21', 'Lunch', 'Non-Veg', 0, '2026-03-20 03:08:03'),
(58, 'ITM004', '2026-03-21', 'Dinner', 'Non-Veg', 0, '2026-03-20 03:08:03'),
(59, 'ITM019', '2026-03-21', 'Breakfast', 'Veg', 0, '2026-03-20 03:08:57'),
(60, 'ITM019', '2026-03-21', 'Lunch', 'Non-Veg', 0, '2026-03-20 03:08:57'),
(61, 'ITM019', '2026-03-21', 'Dinner', 'Skipping', 0, '2026-03-20 03:08:57'),
(62, 'ITM001', '2026-04-04', 'Breakfast', 'Non-Veg', 0, '2026-04-02 18:39:45'),
(63, 'ITM001', '2026-04-04', 'Lunch', 'Non-Veg', 0, '2026-04-02 18:39:45'),
(64, 'ITM001', '2026-04-04', 'Dinner', 'Non-Veg', 0, '2026-04-02 18:39:45'),
(68, 'ITM015', '2026-04-09', 'Breakfast', 'Skipping', 0, '2026-04-08 07:00:28'),
(69, 'ITM015', '2026-04-09', 'Lunch', 'Non-Veg', 0, '2026-04-08 06:09:00'),
(70, 'ITM015', '2026-04-09', 'Dinner', 'Non-Veg', 0, '2026-04-08 06:09:00'),
(71, 'ITM003', '2026-04-09', 'Breakfast', 'Skipping', 0, '2026-04-08 06:58:09'),
(72, 'ITM003', '2026-04-09', 'Lunch', 'Non-Veg', 0, '2026-04-08 06:58:09'),
(73, 'ITM003', '2026-04-09', 'Dinner', 'Non-Veg', 0, '2026-04-08 06:58:09'),
(80, 'ITM001', '2026-04-09', 'Breakfast', 'Non-Veg', 0, '2026-04-08 07:01:32'),
(81, 'ITM001', '2026-04-09', 'Lunch', 'Non-Veg', 0, '2026-04-08 07:01:32'),
(82, 'ITM001', '2026-04-09', 'Dinner', 'Non-Veg', 0, '2026-04-08 07:01:32'),
(83, 'ITM008', '2026-04-09', 'Breakfast', 'Non-Veg', 0, '2026-04-08 07:41:24'),
(84, 'ITM008', '2026-04-09', 'Lunch', 'Skipping', 0, '2026-04-08 07:41:32'),
(85, 'ITM008', '2026-04-09', 'Dinner', 'Non-Veg', 0, '2026-04-08 07:28:43'),
(95, 'ITM015', '2026-04-10', 'Breakfast', 'Non-Veg', 0, '2026-04-09 06:44:51'),
(96, 'ITM015', '2026-04-10', 'Lunch', 'Non-Veg', 0, '2026-04-09 06:44:51'),
(97, 'ITM015', '2026-04-10', 'Dinner', 'Non-Veg', 0, '2026-04-09 06:44:51'),
(98, 'ITM003', '2026-04-10', 'Breakfast', 'Veg', 0, '2026-04-09 07:37:18'),
(99, 'ITM003', '2026-04-10', 'Lunch', 'Non-Veg', 0, '2026-04-09 07:37:18'),
(100, 'ITM003', '2026-04-10', 'Dinner', 'Non-Veg', 0, '2026-04-09 07:37:18'),
(101, 'ITM002', '2026-04-10', 'Breakfast', 'Veg', 0, '2026-04-09 14:26:03'),
(102, 'ITM002', '2026-04-10', 'Lunch', 'Non-Veg', 0, '2026-04-09 14:26:03'),
(103, 'ITM002', '2026-04-10', 'Dinner', 'Non-Veg', 0, '2026-04-09 14:26:03'),
(104, 'ITM004', '2026-04-10', 'Breakfast', 'Veg', 0, '2026-04-09 14:34:14'),
(105, 'ITM004', '2026-04-10', 'Lunch', 'Veg', 0, '2026-04-09 14:34:14'),
(106, 'ITM004', '2026-04-10', 'Dinner', 'Veg', 0, '2026-04-09 14:34:14'),
(110, 'ITM005', '2026-04-10', 'Breakfast', 'Non-Veg', 0, '2026-04-09 14:35:17'),
(111, 'ITM005', '2026-04-10', 'Lunch', 'Veg', 0, '2026-04-09 14:35:17'),
(112, 'ITM005', '2026-04-10', 'Dinner', 'Veg', 0, '2026-04-09 14:35:17'),
(116, 'ITM008', '2026-04-11', 'Breakfast', 'Non-Veg', 0, '2026-04-10 15:42:01'),
(117, 'ITM008', '2026-04-11', 'Lunch', 'Non-Veg', 0, '2026-04-10 15:42:01'),
(118, 'ITM008', '2026-04-11', 'Dinner', 'Non-Veg', 0, '2026-04-10 15:42:01'),
(119, 'ITM015', '2026-04-12', 'Breakfast', 'Non-Veg', 0, '2026-04-11 02:59:31'),
(120, 'ITM015', '2026-04-12', 'Lunch', 'Non-Veg', 0, '2026-04-11 02:59:31'),
(121, 'ITM015', '2026-04-12', 'Dinner', 'Non-Veg', 0, '2026-04-11 02:59:31'),
(122, 'ITM002', '2026-04-12', 'Breakfast', 'Veg', 0, '2026-04-11 03:23:07'),
(123, 'ITM002', '2026-04-12', 'Lunch', 'Non-Veg', 0, '2026-04-11 03:23:07'),
(124, 'ITM002', '2026-04-12', 'Dinner', 'Non-Veg', 0, '2026-04-11 03:23:07'),
(125, 'ITM005', '2026-04-13', 'Breakfast', 'Skipping', 0, '2026-04-12 12:15:12'),
(126, 'ITM005', '2026-04-13', 'Lunch', 'Non-Veg', 0, '2026-04-12 12:11:16'),
(127, 'ITM005', '2026-04-13', 'Dinner', 'Non-Veg', 0, '2026-04-12 12:11:16'),
(134, 'ITM008', '2026-04-13', 'Breakfast', 'Non-Veg', 0, '2026-04-12 12:17:56'),
(135, 'ITM008', '2026-04-13', 'Lunch', 'Non-Veg', 0, '2026-04-12 12:16:45'),
(136, 'ITM008', '2026-04-13', 'Dinner', 'Non-Veg', 0, '2026-04-12 12:16:45'),
(143, 'ITM004', '2026-04-13', 'Breakfast', 'Skipping', 0, '2026-04-12 12:21:21'),
(144, 'ITM004', '2026-04-13', 'Lunch', 'Non-Veg', 0, '2026-04-12 12:19:25'),
(145, 'ITM004', '2026-04-13', 'Dinner', 'Non-Veg', 0, '2026-04-12 12:19:25'),
(152, 'ITM001', '2026-04-13', 'Breakfast', 'Skipping', 0, '2026-04-12 12:26:37'),
(153, 'ITM001', '2026-04-13', 'Lunch', 'Veg', 0, '2026-04-12 12:25:49'),
(154, 'ITM001', '2026-04-13', 'Dinner', 'Veg', 0, '2026-04-12 12:25:49'),
(161, 'ITM015', '2026-04-13', 'Breakfast', 'Skipping', 0, '2026-04-12 12:33:17'),
(162, 'ITM015', '2026-04-13', 'Lunch', 'Non-Veg', 0, '2026-04-12 12:32:34'),
(163, 'ITM015', '2026-04-13', 'Dinner', 'Non-Veg', 0, '2026-04-12 12:32:34'),
(170, 'ITM008', '2026-04-14', 'Breakfast', 'Veg', 0, '2026-04-13 01:21:51'),
(171, 'ITM008', '2026-04-14', 'Lunch', 'Non-Veg', 0, '2026-04-13 01:21:51'),
(172, 'ITM008', '2026-04-14', 'Dinner', 'Non-Veg', 0, '2026-04-13 01:21:51'),
(173, 'ITM002', '2026-05-02', 'Breakfast', 'Veg', 20, '2026-05-01 14:37:23'),
(174, 'ITM002', '2026-05-02', 'Lunch', 'Non-Veg', 50, '2026-05-01 14:37:23'),
(175, 'ITM002', '2026-05-02', 'Dinner', 'Non-Veg', 30, '2026-05-01 14:37:23'),
(176, 'ITM002', '2026-05-10', 'Breakfast', 'Veg', 20, '2026-05-09 13:42:07'),
(177, 'ITM002', '2026-05-10', 'Lunch', 'Non-Veg', 50, '2026-05-09 13:42:07'),
(178, 'ITM002', '2026-05-10', 'Dinner', 'Veg', 30, '2026-05-09 13:42:07'),
(179, 'ITM009', '2026-05-10', 'Breakfast', 'Veg', 20, '2026-05-09 13:43:51'),
(180, 'ITM009', '2026-05-10', 'Lunch', 'Veg', 50, '2026-05-09 13:43:51'),
(181, 'ITM009', '2026-05-10', 'Dinner', 'Non-Veg', 30, '2026-05-09 13:43:51'),
(182, 'ITM003', '2026-05-10', 'Breakfast', 'Non-Veg', 20, '2026-05-09 13:45:49'),
(183, 'ITM003', '2026-05-10', 'Lunch', 'Non-Veg', 50, '2026-05-09 13:45:49'),
(184, 'ITM003', '2026-05-10', 'Dinner', 'Non-Veg', 30, '2026-05-09 13:45:49'),
(185, 'ITM004', '2026-05-10', 'Breakfast', 'Veg', 20, '2026-05-09 13:46:34'),
(186, 'ITM004', '2026-05-10', 'Lunch', 'Veg', 50, '2026-05-09 13:46:34'),
(187, 'ITM004', '2026-05-10', 'Dinner', 'Veg', 30, '2026-05-09 13:46:34'),
(188, 'ITM005', '2026-05-10', 'Breakfast', 'Non-Veg', 20, '2026-05-09 13:47:11'),
(189, 'ITM005', '2026-05-10', 'Lunch', 'Veg', 50, '2026-05-09 13:47:11'),
(190, 'ITM005', '2026-05-10', 'Dinner', 'Non-Veg', 30, '2026-05-09 13:47:11'),
(191, 'ITM006', '2026-05-10', 'Breakfast', 'Non-Veg', 20, '2026-05-09 13:47:38'),
(192, 'ITM006', '2026-05-10', 'Lunch', 'Veg', 50, '2026-05-09 13:47:38'),
(193, 'ITM006', '2026-05-10', 'Dinner', 'Veg', 30, '2026-05-09 13:47:38'),
(194, 'ITM007', '2026-05-10', 'Breakfast', 'Veg', 20, '2026-05-09 13:48:16'),
(195, 'ITM007', '2026-05-10', 'Lunch', 'Non-Veg', 50, '2026-05-09 13:48:16'),
(196, 'ITM007', '2026-05-10', 'Dinner', 'Non-Veg', 30, '2026-05-09 13:48:16'),
(197, 'ITM010', '2026-05-11', 'Breakfast', 'Skipping', 0, '2026-05-09 20:20:33'),
(198, 'ITM010', '2026-05-11', 'Lunch', 'Veg', 50, '2026-05-09 20:20:33'),
(199, 'ITM010', '2026-05-11', 'Dinner', 'Non-Veg', 30, '2026-05-09 20:20:33'),
(203, 'ITM022', '2026-05-12', 'Breakfast', 'Skipping', 0, '2026-05-11 01:13:11'),
(204, 'ITM022', '2026-05-12', 'Lunch', 'Non-Veg', 50, '2026-05-11 01:13:11'),
(205, 'ITM022', '2026-05-12', 'Dinner', 'Non-Veg', 30, '2026-05-11 01:13:11'),
(206, 'ITM004', '2026-05-12', 'Breakfast', 'Veg', 20, '2026-05-11 07:57:15'),
(207, 'ITM004', '2026-05-12', 'Lunch', 'Non-Veg', 50, '2026-05-11 07:57:16'),
(208, 'ITM004', '2026-05-12', 'Dinner', 'Non-Veg', 30, '2026-05-11 07:57:16'),
(209, 'ITM010', '2026-05-12', 'Breakfast', 'Veg', 20, '2026-05-11 08:40:03'),
(210, 'ITM010', '2026-05-12', 'Lunch', 'Non-Veg', 50, '2026-05-11 08:40:03'),
(211, 'ITM010', '2026-05-12', 'Dinner', 'Veg', 30, '2026-05-11 08:40:03');

-- --------------------------------------------------------

--
-- Table structure for table `wardens`
--

CREATE TABLE `wardens` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wardens`
--

INSERT INTO `wardens` (`id`, `username`, `password_hash`, `created_at`, `password`) VALUES
(1, 'admin', '$2y$10$/3U5LKhSO4tJUx3tTVYoO.ta0/6UZf0wdzpP0ZjMzLfr3ZB3R51mK', '2026-02-24 13:41:55', '$2y$10$62GxmRXEs6rrwDdwYaCOwujE6hY/VB2gw/cpd1rmm8XrNdKjD5Syi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `college_students`
--
ALTER TABLE `college_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_roll_number` (`student_roll_number`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostel_registrations`
--
ALTER TABLE `hostel_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aadhar_number` (`aadhar_number`),
  ADD KEY `student_roll_number` (`student_roll_number`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_roll_number` (`student_roll_number`);

--
-- Indexes for table `meal_prices`
--
ALTER TABLE `meal_prices`
  ADD PRIMARY KEY (`meal_type`);

--
-- Indexes for table `mess_bills`
--
ALTER TABLE `mess_bills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_monthly_bill` (`student_roll_number`,`billing_month`);

--
-- Indexes for table `mess_managers`
--
ALTER TABLE `mess_managers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `mess_menus`
--
ALTER TABLE `mess_menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_menu` (`serve_date`,`meal_type`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hostel_id` (`hostel_id`);

--
-- Indexes for table `student_meal_preferences`
--
ALTER TABLE `student_meal_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_preference_per_meal` (`student_roll_number`,`preference_date`,`meal_type`),
  ADD KEY `fk_student_roll` (`student_roll_number`);

--
-- Indexes for table `wardens`
--
ALTER TABLE `wardens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `college_students`
--
ALTER TABLE `college_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=551;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hostel_registrations`
--
ALTER TABLE `hostel_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `mess_bills`
--
ALTER TABLE `mess_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=371;

--
-- AUTO_INCREMENT for table `mess_managers`
--
ALTER TABLE `mess_managers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mess_menus`
--
ALTER TABLE `mess_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=257;

--
-- AUTO_INCREMENT for table `student_meal_preferences`
--
ALTER TABLE `student_meal_preferences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=212;

--
-- AUTO_INCREMENT for table `wardens`
--
ALTER TABLE `wardens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`student_roll_number`) REFERENCES `college_students` (`roll_number`) ON DELETE CASCADE;

--
-- Constraints for table `hostel_registrations`
--
ALTER TABLE `hostel_registrations`
  ADD CONSTRAINT `hostel_registrations_ibfk_1` FOREIGN KEY (`student_roll_number`) REFERENCES `college_students` (`roll_number`) ON DELETE CASCADE,
  ADD CONSTRAINT `hostel_registrations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`student_roll_number`) REFERENCES `college_students` (`roll_number`) ON DELETE CASCADE;

--
-- Constraints for table `mess_bills`
--
ALTER TABLE `mess_bills`
  ADD CONSTRAINT `mess_bills_ibfk_1` FOREIGN KEY (`student_roll_number`) REFERENCES `college_students` (`roll_number`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`hostel_id`) REFERENCES `hostels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_meal_preferences`
--
ALTER TABLE `student_meal_preferences`
  ADD CONSTRAINT `student_meal_preferences_ibfk_1` FOREIGN KEY (`student_roll_number`) REFERENCES `college_students` (`roll_number`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
