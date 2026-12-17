-- Database: `internshipdb`
-- Import this file in phpMyAdmin

-- Student accounts (password is stored as a hash)
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `usn` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `usn` (`usn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Saved internship applications (one per student)
CREATE TABLE `applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) NOT NULL,
  `usn` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `college` varchar(100) NOT NULL,
  `branch` varchar(30) NOT NULL,
  `semester` int(11) NOT NULL,
  `cgpa` float NOT NULL,
  `domains` varchar(300) NOT NULL,
  `mode` varchar(20) NOT NULL,
  `duration` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `skills` varchar(300) NOT NULL,
  `github` varchar(150) DEFAULT NULL,
  `reason` text NOT NULL,
  `photo` varchar(200) NOT NULL,
  `marks_card` varchar(200) NOT NULL,
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
