-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 18, 2026 at 05:30 AM
-- Server version: 11.8.8-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u440197273_marsgurukul`
--

-- --------------------------------------------------------

--
-- Table structure for table `admission`
--

CREATE TABLE `admission` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `student_name` varchar(50) DEFAULT NULL,
  `class` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `edited_date` datetime NOT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Table';

--
-- Dumping data for table `admission`
--

INSERT INTO `admission` (`id`, `name`, `mobile`, `email`, `gender`, `student_name`, `class`, `address`, `message`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(1, 'Company1', '9309590484', 'hr@spitech.in', 'Male', '11212121', 'Nursery', 'sasas', 'as13121212', '2024-04-26 00:46:22', 7, '2024-04-26 00:46:22', NULL),
(3, 'SACHIN DUBEY', '09721653636', '', 'Male', 'Bilaspur', 'KG2', 'Bilaspur', 'h', '2024-04-26 04:28:25', 1, '2024-04-26 04:28:25', NULL),
(4, 'SACHIN DUBEY', '09721653636', '', 'Male', 'Bilaspur', 'Nursery', 'Bilaspur', 'new', '2024-04-26 05:29:20', 1, '2024-04-26 05:29:20', NULL),
(5, 'SACHIN DUBEY', '09721653636', '', 'Male', 'Bilaspur', 'Class 7', 'Bilaspur', '', '2024-04-26 05:29:38', 1, '2024-04-26 05:29:38', NULL),
(6, 'Aman Singh', '08889979919', 'amanannisingh01@gmail.com', 'Male', 'RAIPUR', 'Nursery', 'Krishna vihar DPS boys hostel', '', '2024-10-19 05:11:36', 1, '2024-10-19 05:11:36', NULL),
(7, 'abcd', '08889979919', 'amanannisingh01@gmail.com', 'Male', 'RAIPUR', 'Nursery', 'abcd', '', '2025-02-25 07:55:28', 1, '2025-02-25 07:55:28', NULL),
(8, 'NEHA', '8569472455', 'nehagarewal@gmail.com', 'Male', 'janjgir', 'Class 3', 'Krishna vihar DPS boys hostel', '', '2025-03-18 04:36:07', 1, '2025-03-18 04:36:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `career`
--

CREATE TABLE `career` (
  `career_id` int(11) NOT NULL,
  `job_title` varchar(300) DEFAULT NULL,
  `job_description` mediumtext DEFAULT NULL,
  `posts` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '0=Inactive,1=Active',
  `salary` int(11) NOT NULL DEFAULT 0,
  `location` varchar(100) NOT NULL DEFAULT '',
  `sequence_no` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` int(11) DEFAULT NULL,
  `job_type` int(11) DEFAULT 0,
  `work_mode` int(11) DEFAULT 0,
  `hr_contact` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `career`
--

INSERT INTO `career` (`career_id`, `job_title`, `job_description`, `posts`, `status`, `salary`, `location`, `sequence_no`, `created_date`, `created_by`, `edited_date`, `edited_by`, `job_type`, `work_mode`, `hr_contact`) VALUES
(1, 'Assistant Sales Manager', 'Support sales team, drive revenue, manage customer relationships.', 3, 1, 50000, 'Bilaspur', 1, '2024-09-07 06:30:16', 1, '2024-09-07 06:31:20', 1, 0, 0, 'admin@gmail.com'),
(2, 'Sales Associate', 'Assist customers, drive sales, maintain inventory, ensure customer satisfaction.', 5, 1, 50000, 'Bilaspur', 1, '2024-09-07 06:34:13', 1, '2024-09-07 06:34:13', NULL, 0, 0, 'admin@gmail.com'),
(3, 'Telecaller', 'Make outbound calls, generate leads, provide information, handle customer inquiries.', 2, 1, 400000, 'bilaspur', 1, '2024-09-07 08:53:05', 1, '2024-09-07 08:53:05', NULL, 0, 0, 'admin@gmail.com'),
(4, 'Sales Assistant', 'Support sales team, assist customers, manage inventory, process transactions', 2, 1, 400000, 'bilaspur', 1, '2024-09-07 08:54:43', 1, '2024-09-07 08:54:55', 1, 0, 0, 'admin@gmail.com'),
(5, 'Sales Manager', 'Lead sales team, develop strategies, achieve targets, manage client relationships.', 1, 1, 400000, 'bilaspur', 1, '2024-09-07 08:55:49', 1, '2024-09-07 08:55:49', NULL, 0, 0, 'admin@gmail.com'),
(6, 'Marketing Associate', 'Support campaigns, conduct research, create content, analyze data, coordinate strategies.', 1, 1, 400000, 'bilaspur', 1, '2024-09-07 08:56:23', 1, '2024-09-07 08:56:23', NULL, 0, 0, 'admin@gmail.com'),
(7, 'Marketing Associate', 'Support campaigns, conduct research, create content, analyze data, coordinate strategies.', 1, 1, 400000, 'bilaspur', 1, '2024-09-07 08:56:23', 1, '2024-09-07 08:56:23', NULL, 0, 0, 'admin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_master` varchar(50) NOT NULL,
  `module_id` int(11) DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `edited_date` datetime NOT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Table';

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_master`, `module_id`, `category`, `slug`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(1, 'subject', 25, 'Hindi', 'recent-activity', '2024-02-08 08:31:47', 1, '2024-04-25 22:52:52', 7),
(2, 'CATEGORY_POST', NULL, 'HOD', NULL, '2024-04-26 00:06:01', 7, '2024-09-24 08:40:44', 1),
(3, 'designation', NULL, 'President', NULL, '2024-04-26 00:06:17', 7, '2024-04-26 00:06:17', NULL),
(4, 'designation', NULL, 'Director', NULL, '2024-04-26 00:06:28', 7, '2024-04-26 00:06:28', NULL),
(5, 'designation', NULL, 'Teacher', NULL, '2024-04-26 00:06:43', 7, '2024-04-26 00:06:43', NULL),
(6, 'CATEGORY_POST', NULL, 'Science', NULL, '2024-04-26 00:06:53', 7, '2024-04-28 17:03:40', 1),
(7, 'department', NULL, 'Other', NULL, '2024-04-26 00:07:26', 7, '2024-04-26 00:07:26', NULL),
(8, 'CATEGORY_POST', NULL, 'Biology', NULL, '2024-04-28 17:07:31', 1, '2024-04-28 17:07:31', NULL),
(9, 'CATEGORY_POST', NULL, 'cd', NULL, '2024-09-24 08:41:02', 1, '2024-09-24 08:41:02', NULL),
(10, 'CATEGORY_POST', NULL, 'Aman', NULL, '2025-04-07 17:11:13', 1, '2025-04-07 17:11:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms`
--

CREATE TABLE `cms` (
  `cms_id` int(11) NOT NULL,
  `page_name` varchar(100) DEFAULT NULL,
  `page_title` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `page_content` mediumtext DEFAULT NULL,
  `short_content` text DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `edited_by` datetime DEFAULT NULL,
  `meta_keywords` mediumtext DEFAULT NULL,
  `meta_description` mediumtext DEFAULT NULL,
  `meta_robots` varchar(100) NOT NULL DEFAULT 'index,follow',
  `sequence_no` int(11) NOT NULL DEFAULT 1,
  `menu` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `cms`
--

INSERT INTO `cms` (`cms_id`, `page_name`, `page_title`, `image`, `page_content`, `short_content`, `created_date`, `edited_date`, `created_by`, `edited_by`, `meta_keywords`, `meta_description`, `meta_robots`, `sequence_no`, `menu`) VALUES
(25, 'gallery', 'Gallery', NULL, '', NULL, '2018-04-24 14:17:37', '2021-11-24 11:31:34', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 26, 'gallery'),
(26, 'contact', 'Contact Us', NULL, '', NULL, '2018-04-24 14:19:50', '2021-08-10 16:14:42', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 27, 'contact'),
(28, 'vision', 'Vision &  Mission', NULL, '<div class=\"section-title\">\r\n<h5>Our Mission</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>To provide holistic education that enhance cognitive ,emotional,physical,social and spiritual learning.</h6>\r\n </li>\r\n <li>\r\n <h6>To make students academically competence ,innovative creative ,socially aware and independent.</h6>\r\n </li>\r\n <li>\r\n <h6>To help students to broaden their vision and deepen their roots by equipping them with our unique methodology which incubate appreciation towards our culture and values.</h6>\r\n </li>\r\n <li>\r\n <h6>To provide students with modern tools as well as moral and spiritual strength needed to face challenges posed by the modern world ,thereby enabling them to evolve into socially conscious global citizens.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"section-title\">\r\n<h5>Our Vision</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>To establish SansKar Group of school across the country ,which will be centers of excellence in knowledge and research across the various fields.</h6>\r\n </li>\r\n <li>\r\n <h6>At these institution ,students will be trained to achieve highest levels of professional and personal ability to serve humanity.</h6>\r\n </li>\r\n</ul>\r\n</div>', NULL, '2019-12-05 11:45:06', '2022-06-02 12:11:14', 1, '0000-00-00 00:00:00', 'Sanskar', 'Sanskar', 'index,follow', 29, 'home'),
(29, 'director-desk', 'Director\'s Desk', NULL, '<div class=\"col-md-8 col-12\">\r\n<div class=\"teacher_details_info\">\r\n<div class=\"about_teacher\">\r\n<p><strong>WELCOME TO Trimurty Public School</strong></p>\r\n\r\n<p><strong>My Dear Parents & Students,</strong></p>\r\n\r\n<p><strong>Trimurty Public School</strong> is established with an objective to provide quality education to the children of underprivileged section of the society ensuring integrated developement.<br>\r\n<br>\r\nWe are pledge to enable them to discover their latent talents by providing a wide range of academic, social cultural and recreational activities.<br>\r\n<br>\r\nWe would help them to develop intellectual toughness and strong character thereby moulding them to be leaders of tomorrow. Our Aim is to provide a high standard platform to educate themselves in the best available educational environment and facilities.</p>\r\n</div>\r\n\r\n<div class=\"name_designation pull-right\">\r\n<h4>Shri. RAJESH TRIVEDI</h4>\r\n\r\n<h6 class=\"text-right\">(Director)</h6>\r\n</div>\r\n</div>\r\n</div>', NULL, '2019-12-05 11:51:56', '2021-11-24 12:00:52', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 30, 'about'),
(31, 'press-release', 'Press Release', NULL, '', NULL, '2019-12-05 12:07:57', '2021-08-10 16:06:15', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 32, 'press-release'),
(32, 'feedback', 'Feedback', NULL, '', NULL, '2019-12-05 12:08:32', '2021-08-10 16:06:04', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 33, 'feedback'),
(33, 'enquiry', 'Enquiry', NULL, '', NULL, '2019-12-05 12:08:59', '2021-08-10 16:05:52', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 34, 'enquiry'),
(34, 'privacy-policy', 'Privacy Policy', NULL, '<p>Your privacy is very important to us. Accordingly, we have developed this Policy in order for you to understand how we collect, use, communicate and disclose and make use of personal information. The following outlines our privacy policy.</p>\r\n\r\n<p>Before or at the time of collecting personal information, we will identify the purposes for which information is being collected. We will collect and use of personal information solely with the objective of fulfilling those purposes specified by us and for other compatible purposes, unless we obtain the consent of the individual concerned or as required by law.</p>\r\n\r\n<p>We will only retain personal information as long as necessary for the fulfillment of those purposes.</p>\r\n\r\n<p>We will collect personal information by lawful and fair means and, where appropriate, with the knowledge or consent of the individual concerned.</p>\r\n\r\n<p>Personal data should be relevant to the purposes for which it is to be used, and, to the extent necessary for those purposes, should be accurate, complete, and up-to-date.</p>\r\n\r\n<p>We will protect personal information by reasonable security safeguards against loss or theft, as well as unauthorized access, disclosure, copying, use or modification.</p>\r\n\r\n<p>We will make readily available to customers information about our policies and practices relating to the management of personal information.</p>\r\n\r\n<p>We are committed to conducting our business in accordance with these principles in order to ensure that the confidentiality of personal information is protected and maintained. Any claim relating to Trimurty Public School&#39; web site shall be governed by the laws of the State of Chhattisgarh without regard to its conflict of law provisions.</p>\r\n\r\n<p>General Terms and Conditions applicable to Use of a Web Site.</p>', NULL, '2019-12-05 12:18:29', '2021-08-10 16:05:06', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 35, 'privacy'),
(35, 'disclaimer', 'Disclaimer & Limitations', NULL, '<h3 class=\"green\">Disclaimer :</h3>\r\n\r\n<p>The materials on Trimurty Public School&#39; website are provided \"as is\". Trimurty Public School makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties, including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights. Further, Homes Planner does not warrant or make any representations concerning the accuracy, likely results, or reliability of the use of the materials on its Internet website or otherwise relating to such materials or on any sites linked to this site.</p>\r\n\r\n<h3 class=\"green\">Limitations :</h3>\r\n\r\n<p>In no event shall Trimurty Public School or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption,) arising out of the use or inability to use the materials on Trimurty Public Schoolr&#39; Internet site, even if Homes Planner or a Homes Planner authorized representative has been notified orally or in writing of the possibility of such damage. Because some jurisdictions do not allow limitations on implied warranties, or limitations of liability for consequential or incidental damages, these limitations may not apply to you.</p>\r\n\r\n<p>The materials appearing on Trimurty Public School&#39; website could include technical, typographical, or photographic errors. Trimurty Public School does not warrant that any of the materials on its website are accurate, complete, or current. Trimurty Public School may make changes to the materials contained on its website at any time without notice. Trimurty Public School does not, however, make any commitment to update the materials.</p>\r\n\r\n<p>Trimurty Public School has not reviewed all of the sites linked to its Internet website and is not responsible for the contents of any such linked site. The inclusion of any link does not imply endorsement by Homes Planner of the site. Use of any such linked website is at the user&#39;s own risk.</p>', NULL, '2019-12-05 12:21:50', '2021-08-10 16:03:41', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 36, 'disclaimer'),
(36, 'terms-conditions', 'Terms & Conditions', NULL, '<p>By accessing this website, you are agreeing to be bound by these website Terms and Conditions of Use, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws. If you do not agree with any of these terms, you are prohibited from using or accessing this site. The materials contained in this website are protected by applicable copyright and trade mark law.</p>\r\n\r\n<p>Permission is granted to temporarily download one copy of the materials (information or software) on Trimurty Public School&#39; website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:</p>\r\n\r\n<p>Modify or copy the materials.</p>\r\n\r\n<p>Use the materials for any commercial purpose, or for any public display (commercial or non-commercial).</p>\r\n\r\n<p>Attempt to decompile or reverse engineer any software contained on Trimurty Public School&#39; website.</p>\r\n\r\n<p>Remove any copyright or other proprietary notations from the materials; or</p>\r\n\r\n<p>Transfer the materials to another person or \"mirror\" the materials on any other server.</p>\r\n\r\n<p>This license shall automatically terminate if you violate any of these restrictions and may be terminated by Trimurty Public School at any time. Upon terminating your viewing of these materials or upon the termination of this license, you must destroy any downloaded materials in your possession whether in electronic or printed format.</p>\r\n\r\n<p>Trimurty Public School may revise these terms of use for its website at any time without notice. By using this website you are agreeing to be bound by the then current version of these Terms and Conditions of Use.</p>', NULL, '2019-12-05 12:22:55', '2021-08-10 16:03:27', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 37, 'terms-conditions'),
(37, 'career', 'Career', NULL, '', NULL, '2021-07-17 05:58:18', '2021-08-10 16:02:57', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 38, 'career'),
(39, 'managing-director-desk', 'Managing Director\'s Desk', NULL, '<div class=\"col-md-8 col-12\">\r\n<div class=\"teacher_details_info\">\r\n<div class=\"about_teacher\">\r\n<p><strong>WELCOME TO Trimurty Public School</strong></p>\r\n\r\n<p><strong>My Dear Parents & Students,</strong></p>\r\n\r\n<p><strong>Trimurty Public School</strong> is established with an objective to provide quality education to the children of underprivileged section of the society ensuring integrated developement.<br>\r\n<br>\r\nWe are pledge to enable them to discover their latent talents by providing a wide range of academic, social cultural and recreational activities.<br>\r\n<br>\r\nWe would help them to develop intellectual toughness and strong character thereby moulding them to be leaders of tomorrow. Our Aim is to provide a high standard platform to educate themselves in the best available educational environment and facilities.</p>\r\n</div>\r\n\r\n<div class=\"name_designation pull-right\">\r\n<h4>Shri. RAJESH TRIVEDI</h4>\r\n\r\n<h6 class=\"text-right\">(Director)</h6>\r\n</div>\r\n</div>\r\n</div>', NULL, '2021-08-10 15:55:56', '2021-08-10 16:02:42', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'about'),
(40, 'founder-desk', 'Founder Desk', NULL, '<div class=\"col-md-8 col-12\">\r\n<div class=\"teacher_details_info\">\r\n<div class=\"about_teacher\">\r\n<p><strong>WELCOME TO Trimurty Public School</strong></p>\r\n\r\n<p><strong>My Dear Parents & Students,</strong></p>\r\n\r\n<p><strong>Trimurty Public School</strong> is established with an objective to provide quality education to the children of underprivileged section of the society ensuring integrated developement.<br>\r\n<br>\r\nWe are pledge to enable them to discover their latent talents by providing a wide range of academic, social cultural and recreational activities.<br>\r\n<br>\r\nWe would help them to develop intellectual toughness and strong character thereby moulding them to be leaders of tomorrow. Our Aim is to provide a high standard platform to educate themselves in the best available educational environment and facilities.</p>\r\n</div>\r\n\r\n<div class=\"name_designation pull-right\">\r\n<h4>Shri. RAJESH TRIVEDI</h4>\r\n\r\n<h6 class=\"text-right\">(Director)</h6>\r\n</div>\r\n</div>\r\n</div>', NULL, '2021-08-10 15:59:57', '2021-08-10 16:17:47', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'about'),
(41, 'principal-desk', 'Principal Desk', NULL, '<div class=\"col-md-8 col-12\">\r\n<div class=\"teacher_details_info\">\r\n<div class=\"about_teacher\">\r\n<p><strong>WELCOME TO Trimurty Public School</strong></p>\r\n\r\n<p><strong>My Dear Parents & Students,</strong></p>\r\n\r\n<p><strong>Trimurty Public School</strong> is established with an objective to provide quality education to the children of underprivileged section of the society ensuring integrated developement.<br>\r\n<br>\r\nWe are pledge to enable them to discover their latent talents by providing a wide range of academic, social cultural and recreational activities.<br>\r\n<br>\r\nWe would help them to develop intellectual toughness and strong character thereby moulding them to be leaders of tomorrow. Our Aim is to provide a high standard platform to educate themselves in the best available educational environment and facilities.</p>\r\n</div>\r\n\r\n<div class=\"name_designation pull-right\">\r\n<h4>Shri. RAJESH TRIVEDI</h4>\r\n\r\n<h6 class=\"text-right\">(Director)</h6>\r\n</div>\r\n</div>\r\n</div>', NULL, '2021-08-10 16:00:28', '2021-08-10 16:17:25', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'about'),
(42, 'curriculum', 'Curriculum', NULL, '<h3>MATHS GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   PHYSICS</h6>\r\n\r\n<h6>3.   CHEMISTRY</h6>\r\n\r\n<h6>4.   MATHEMATICS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>\r\n<br>\r\n<h3>BIOLOGY GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   PHYSICS</h6>\r\n\r\n<h6>3.   CHEMISTRY</h6>\r\n\r\n<h6>4.   MATHEMATICS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>\r\n<br>\r\n<h3>COMMERCE GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   ECONOMICS</h6>\r\n\r\n<h6>3.   BUSINESS STUDIES</h6>\r\n\r\n<h6>4.   ACCOUNTS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>', NULL, '2021-08-10 16:01:37', '2021-08-10 16:18:57', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'academics'),
(43, 'rules-regulations', 'Rules Regulations', NULL, '<ul class=\"styled-list-one\">\r\n <li>No leave is granted without the orders of parents and their applications submitted to school with reasonable grounds.</li>\r\n <li>Regular absence without leave or unexplained reasons of absence for more than 10 consecutive working days makes the student liable to have their names struck off from the rolls. Re-admission will only be given on payment of fresh admission fee, without any authorities, discretion.</li>\r\n <li>A student whose name has been struck off for absence without leave and who has been habitually late or persistently careless or indiscipline may not be re-admitted in the school.</li>\r\n <li>The student coming after serious sickness or infectious or contagious disease must bring the fitness certificate by a Registered/Authorized Doctor to legalize the school for allowing attendance.</li>\r\n <li>Parents have to give notice for withdrawal of their ward otherwise one month’s fees in lieu of notice will be charged.</li>\r\n <li>The students have to fill up the form of T.C. for their withdrawal and submit before 11 April in the new session; otherwise the fee will be charged of the remaining months, they submit of application form. Those who have submitted the application for withdrawal before 11 April of the session and have failed to take the T.C. for any reason they will be given T.C. without charge of fees up to any month of the session because one student has been admitted in his place.</li>\r\n</ul>', NULL, '2021-08-10 16:08:30', '2021-08-10 16:23:32', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'academics'),
(45, 'admission-procedure', 'Admission Procedure', NULL, '', NULL, '2021-08-10 16:10:21', '2021-08-10 16:10:21', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(46, 'fee-structure', 'Fee Structure', NULL, '', NULL, '2021-08-10 16:11:24', '2021-08-10 16:11:24', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(47, 'co-scholastic-areas', 'Co Scholastic Areas', NULL, '<div class=\"col-12\">\r\n<div class=\"about_us_text\">\r\n<p>For practical life and behavioral projection of personality the following skills are assessed and graded:-</p>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/areas-of-skills.png\">\r\n<p>The above qualities can be assessed by the student&#39;s day behavioural culture. The above skills reflect the behaviour of individual student being observed by teacher. The grading will also be given accordingly dependent on student&#39;s practiced ability and dexterity. Debate, Extempore, Seminar, Science, Rangoli, Computer, Quiz programming, Essay Writing, Elocution, Guest lecture, Mono Acting are the field of assessment.</p>\r\n\r\n<p>Skill is ability to improve something well to very well. This virtue improves the quality of work day by day. This teaches us-\"There is no best which can not be bettered”. A man with skill keeps improving to reach the height of glory and becomes a man of history by creating something new. Our children must be encouraged their skill and improve them.</p>\r\n</div>\r\n</div>', NULL, '2021-08-10 16:12:14', '2021-08-10 16:21:32', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(48, 'value-based-education', 'Value Based Education', NULL, '<div class=\"col-12\">\r\n<div class=\"about_us_text\">\"<strong>Religions are reality in India. The Indian state is secular but society is religious. There is no contradiction between the two. Religion texts like Quran;  Gita, Upanishads, Bible and Zend-Avesta constitute a huge ocean of universal values. If children learn these in different classes, they will develop respect for religions other than their own.</strong>\".\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">A dozen of divine decencies being decorated in C.A.R.E.</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Self-Control to attain self-esteem.</li>\r\n <li>Self-Discipline for self-reliance.</li>\r\n <li>Problem solving skills for leadership qualities.</li>\r\n <li>Divine virtues for universality in behaviour.</li>\r\n <li>Moral education to overtake materialism.</li>\r\n <li>Spirituality in occupation for contented career.</li>\r\n <li>Global mind to shape honourable-world citizen.</li>\r\n <li>Value based religions for amiable co-existence.</li>\r\n <li>Enlightened vision to love all the beings.</li>\r\n <li>Selfless support for being kind to all.</li>\r\n <li>Making true to self for being noble to everyone.</li>\r\n <li>Develop tolerance to attain no-violence.</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">Fostering seven superiorities of worldly gains by C.A.R.E.</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Shaping our student&#39;s creativity into national productivity.</li>\r\n <li>Diverting their outlook towards poverty into dignity of labour.</li>\r\n <li>Changing their bagging & borrowing habits into energetic occupation or employment.</li>\r\n <li>Modifying their day-to-day behaviour into ethical etiquettes.</li>\r\n <li>Promotion their mode of friendship into world-fraternity.</li>\r\n <li>Ameliorating their aggressive outlook into compassionate response.</li>\r\n <li>Reversing their corrupt practices towards their honest commitments.</li>\r\n</ul>\r\n</div>\r\n</div>\r\n \r\n\r\n<h3>VALUE-BASED EDUCATION DEPENDS ON THE FOLLOWING <span>CO-SCHOLASTIC AREAS</span></h3>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/value-based-education.png\"><br>\r\n \r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">The basic requirements of value based education are:</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Firm foundation must be laid in early childhood.</li>\r\n <li>Early childhood requires utmost training and care.</li>\r\n <li>Teach your children oneness of God.</li>\r\n <li>Parents to make their children religious in optimistic sense.</li>\r\n <li>The responsibility of children&#39;s education is of whole community.</li>\r\n <li>There must be spiritual approach in moral education.</li>\r\n <li>The education on universal and human values.</li>\r\n <li>Balance between one&#39;s own cultural heritage and universal values.</li>\r\n <li>There must be proper analysis of true education.</li>\r\n <li>Education must help both individual and social growth</li>\r\n <li>Cultivate positive attitude in thinking.</li>\r\n <li>Ability to show respect to elders and equals.</li>\r\n <li>Sense of cooperation to every person.</li>\r\n <li>Ability to judge other&#39;s problems must be inculcated.</li>\r\n <li>Ability to supress negative thinking must be created.</li>\r\n <li>Ability to be sympathetic to all.</li>\r\n <li>Must be ready and volunteer to solve other&#39;s problems.</li>\r\n <li>There must be healthy outburst of emotions.</li>\r\n <li>Broad mindednedd in the need of time is prime importance</li>\r\n <li>Ability to understand all the religions in real sense which leads to humanism.</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\"><img alt=\"Value Based Education\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/vbe1.jpg\" xss=removed> <img alt=\"Value Based Education\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/vbe2.jpg\"></div>\r\n</div>\r\n\r\n<p>Such education enriches the ethical, moral and human values of the life and enlightens the personality of children to grow as great persons. The following fields of education have to be developed for values based education:-</p>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Spiritual discourses</li>\r\n <li>Moral science courses</li>\r\n <li>Classes of yogic exercise</li>\r\n <li>Meditation classes</li>\r\n</ul>\r\n</div>\r\n</div>', NULL, '2021-08-10 16:13:00', '2021-08-10 16:24:35', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(49, 'celebrations', 'Celebrations', NULL, '', NULL, '2021-08-10 16:13:25', '2021-08-10 16:13:25', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(50, 'yoga-mediations', 'Yoga Mediations', NULL, '<p><b>YOGA</b> will form the part of training at <b>C.A.R.E.</b></p>\r\n\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-8\">\r\n<ul class=\"styled-list-one\">\r\n <li>To relax and focus the mind on breathing steadily and rhythmically.</li>\r\n <li>To achieve mental and physical balance in relaxation.</li>\r\n <li>To achieve spiritual peace overcoming the fears, worries, anger and lust.</li>\r\n <li>To improve concentration and registration of mind for the health of gaining education smoothly</li>\r\n <li>Lets you learn as to how to avoid disturbance of mind and thinking hay-wire.</li>\r\n</ul>\r\n\r\n<p><b>\"Meditation</b> is the natural process of withdrawing attention from environmental, physical and mental processes and consciously directing it inward to a chosen focus of attention.</p>\r\n\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\"><u>Regular Personal Benefits of Meditation</u></h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Stress reduction.</li>\r\n <li>Strengthening of body&#39;s immune system.</li>\r\n <li>Slowing of biological aging factors.</li>\r\n <li>Cultivate cheerfulness and optimism.</li>\r\n <li>More orderly and scientific thinking.</li>\r\n <li>Regain Natural Breathing Rhythm</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\"><u>Authentic Spiritual Growth from Meditation</u></h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Improvement in Power of Concentration.</li>\r\n <li>Feel happy and peaceful.</li>\r\n <li>Mental calmness is experienced.</li>\r\n <li>Makes a man sympathetic organ of society</li>\r\n <li>Increase tremendous tolerance as a lesson to others</li>\r\n <li>Realisation of your true self and your constant relationship with Infinite.</li>\r\n <li>Maintains pleasant Emotional Balance</li>\r\n</ul>\r\n</div>\r\n</div>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-4\"><img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/yoga.jpg\"><br>\r\n<br>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/yoga1.jpg\"><br>\r\n </div>\r\n \r\n\r\n<p>The students, by and large, choose a nutritious diet to maintain healthy lifestyle. By meditation they adhere to wholesome routines of activities and rest. Spiritually they feel fulfilled and their actions become quite constructive for whole world and all Human Beings. Their smiles spead fragnance of affection in realm of fraternity and reduce stress of repulsion and hatred. This is a social requirement worldwide.</p>\r\n</div>\r\n<br>\r\n ', NULL, '2021-08-10 16:13:57', '2021-08-10 16:26:20', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(52, 'courses', 'Courses', NULL, '', NULL, '2021-11-24 12:04:54', '2021-11-24 12:05:12', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'academics'),
(54, 'admission-form', 'Admission-Form', NULL, '', NULL, '2021-11-24 12:42:11', '2021-11-24 12:42:11', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'admission'),
(59, 'chairmans-message', 'Chairman\'s Message', NULL, '<div class=\"row\">\r\n<div class=\"col-md-5 col-sm-12\">\r\n<div class=\"about-img\"><img alt=\"college images\" class=\"img-fluid mb-2\" src=\"https://theme.swspl.net/sonkarcollege.com-new/assets/images/college-img.jpg\"></div>\r\n</div>\r\n\r\n<div class=\"col-md-7 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2021-12-14 03:53:48', '2021-12-14 03:55:29', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'about'),
(60, 'principals-desk', 'Principal\'s Desk', NULL, '<div class=\"row\">\r\n<div class=\"col-md-5 col-sm-12\">\r\n<div class=\"about-img\"><img alt=\"college images\" class=\"img-fluid mb-2\" src=\"https://theme.swspl.net/sonkarcollege.com-new/assets/images/college-img.jpg\"></div>\r\n</div>\r\n\r\n<div class=\"col-md-7 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2021-12-14 03:55:17', '2021-12-14 03:55:36', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'about'),
(61, 'vission-mission', 'Vision & Mission', NULL, '<div class=\"row\">\r\n<div class=\"col-md-12 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2021-12-14 04:03:51', '2021-12-14 04:03:51', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'about'),
(62, 'faculty', 'Faculty', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Faculty</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2021-12-14 05:14:02', '2022-06-02 15:33:45', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(63, 'notification', 'Notifications', NULL, '', NULL, '2021-12-14 10:45:41', '2021-12-14 10:45:41', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(64, 'academic-calendar', 'Academic-Calendar', NULL, '', NULL, '2021-12-14 11:18:14', '2021-12-14 11:18:14', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(65, 'admission-notification', 'Admission Notification', NULL, '', NULL, '2021-12-15 01:55:07', '2021-12-15 01:55:07', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(66, 'sports-department', 'Sports Department', NULL, '', NULL, '2021-12-15 02:25:39', '2021-12-15 02:25:39', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(68, 'recognition', 'Recognition', NULL, '', NULL, '2021-12-15 12:00:02', '2021-12-15 12:00:02', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(69, 'admission', 'Admission', NULL, '', NULL, '2021-12-15 12:24:16', '2021-12-15 12:24:16', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(70, 'meritlist', 'Merit List', NULL, '', NULL, '2021-12-16 01:54:50', '2021-12-16 01:54:50', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(71, 'college-ssr', 'College SSR', NULL, '', NULL, '2021-12-16 02:21:05', '2021-12-16 02:21:05', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(72, 'admission-lists', 'Admission Lists', NULL, '', NULL, '2021-12-16 02:44:11', '2024-01-11 09:17:24', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(73, 'download', 'Downloads', NULL, '', NULL, '2021-12-16 03:12:53', '2024-01-11 09:17:35', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(74, 'news', 'News', NULL, '', NULL, '2021-12-16 03:17:21', '2021-12-16 03:17:21', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(75, 'rti', 'RTI', NULL, '<div class=\"row\">\r\n<div class=\"col-md-12 col-sm-12\">\r\n<h5 class=\"card-title\">Introduction :</h5>\r\n\r\n<p class=\"card-text\">The Right to Information Act, 2005 has been enacted by the Parliament and has come into force from 15 June, 2005. It extends to the whole of India except the State of Jammu and Kashmir. An Act to provide for setting out the practical regime of right to information for citizens to secure access to information under the control of public authorities, in order to promote transparency and accountability in the working of every public authority. All Universities and Colleges established by law made by Parliament or by State Legislature or by notification by the appropriate Government or owned, controlled or substantially financed directly or indirectly by funds provided by the Government shall come within the meaning of a Public Authority under this Act. As per Government of Chhattisgarh and UGC guidelines Sonkar College implements the Right to Information Act, 2005.</p>\r\n \r\n\r\n<h5 class=\"card-title\">Application Procedure:</h5>\r\n\r\n<ol class=\"mb-5\">\r\n <li>The application may be typed or neatly hand-written, wherein mention atop “application under RTI act 2005″.</li>\r\n <li>The application may preferably be in writing though an e-mail is accepted as a mode as per law.</li>\r\n <li>There is no such prescribed proforma for application.</li>\r\n <li>Applications will not be discarded on the ground that they were not in the prescribed proforma.</li>\r\n <li>The application should be in Hindi or English.</li>\r\n <li>Application is simply address to the “Public Information Officer“ (Don’t mention the name).</li>\r\n <li>Application should be in a simple and easy language.</li>\r\n <li>Mention your question point wise, avoid asking vague questions, ask direct questions.</li>\r\n <li>Avoid using too technical terms or legal terminology.</li>\r\n <li>Attach Government RTI Fee in the form of IPO/DD/MO etc., as applicable with the RTI Application.</li>\r\n <li>Undersign the application and do not forget to take a photocopy for your future references.</li>\r\n <li>At the end of the application make a declaration that you are an Indian citizen.</li>\r\n</ol>\r\n</div>\r\n</div>', NULL, '2021-12-16 07:49:16', '2021-12-16 07:51:15', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(76, 'events-notification', 'Events', NULL, '', NULL, '2021-12-16 10:51:59', '2021-12-16 10:51:59', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(77, 'feedback', 'Feedback', NULL, '', NULL, '2021-12-16 10:52:20', '2021-12-16 10:52:20', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(78, 'important-links', 'Impotant Links', NULL, '', NULL, '2021-12-17 05:34:52', '2021-12-17 05:34:52', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(79, 'committees', 'Committee', NULL, '', NULL, '2021-12-17 05:44:06', '2021-12-17 05:44:06', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(80, 'facilities', 'Facilties', NULL, '', NULL, '2021-12-28 15:54:04', '2021-12-28 15:54:23', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'facilities'),
(81, 'story', 'Our Story', NULL, 'Coming Soon', NULL, '2022-06-02 12:18:07', '2022-06-02 12:18:07', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(82, 'objective', 'Objectives', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title mt-20\">\r\n<h5>AIMS and Objectives</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>Our motto is to inculcate and instill deep roots of ‘Values and Culture’ among the Students.</h6>\r\n </li>\r\n <li>\r\n <h6>To facilitate the students to speak English which is considered to be the Global language.</h6>\r\n </li>\r\n <li>\r\n <h6>To prepare the students to live their lives in a harmonious and successful way by imparting to them the vision of life.</h6>\r\n </li>\r\n <li>\r\n <h6>To instill the students the spirit of service in all walks of life so that they become responsible citizens of the future.</h6>\r\n </li>\r\n <li>\r\n <h6>To make the students capable of facing challenges of life efficiently.</h6>\r\n </li>\r\n <li>\r\n <h6>To provide a conducive environment to learn and live the right values and appreciate the glory of our culture.</h6>\r\n </li>\r\n <li>\r\n <h6>To enhance self-esteem and the ability to value each person’s own worth through a happy, caring, enriching and secure environment.</h6>\r\n </li>\r\n <li>\r\n <h6>To develop the natural curiosity and to foster positive attitudes to learning.</h6>\r\n </li>\r\n <li>\r\n <h6>To promote a health conscious environment.</h6>\r\n </li>\r\n <li>\r\n <h6>To propagate patriotic, social and ethical values for a responsible citizenship.</h6>\r\n </li>\r\n <li>\r\n <h6>To provide a broad, balanced and differentiated curriculum for all children in keeping with the requirements of the Education Reform Order.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:19:32', '2022-06-02 12:19:53', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(83, 'history', 'Our History', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>History</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<p class=\"mb-3\">Sanskar the Gurukul international school was founded in 2005 in Nagarnaha,jagadalpur from nursery to primary then after it established from nursery to class 12th Sanskar The Gurukul internation day-cum boarding school in chidaipaar,jagadalpur. Late keshav Ram ji jain native was Nabarangpur having being inspired from the teaching methodology of Gurukul towards the building of snaskar within students, he founded the Sanskar Gurukul school to continue the building sanskar within students through education and till yet the school is being run by his family is well known as a Sanskar family. Mr.Ratanlal jain chairman of the school, Director Mr.Amit Kumar jain,co-director Mrs.Nutan jain,president Mrs.Bimla Debi jain.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:21:03', '2022-06-02 12:21:10', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(84, 'branches', 'STGIS Branches', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Branches</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:22:40', '2022-06-02 12:22:40', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(85, 'quality-policy', 'Quality-Policy', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Quality Policy</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<p class=\"mb-3\">Sanskar The Gurukul international school especially takes care of the quality policy in education, health, accommodation, fooding and sports etc.Teachers have been employed from across the India like Assam, west Bengal,odisha. Special hostel facilities for boys and girls are available with special provision in providing free of cost tuttion,counseling,medical service etc. Special care is given to maintain hygienic in school and hostel, indoor and outdoor along with students involved activities are conducted to build the potential of students to promote their skills and ability for their betterment. Qualified students in Olympiad sports are promoted to participate in national sports competition.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:24:04', '2022-06-02 12:24:04', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(86, 'school-management', 'School-Management', NULL, 'Coming Soon', NULL, '2022-06-02 12:25:09', '2022-06-02 12:25:09', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(87, 'mandatory-public', 'Mandatory-Public-Info', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Mandatory Public</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:26:28', '2022-06-02 12:26:28', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(88, 'discloser', 'Discloser', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Discloser</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:27:24', '2022-06-02 12:27:24', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'home'),
(89, 'chairman-message', 'Chairman`s Message', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Chairman Message</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Sanskar the Gurukul uniquely aims at providing its students top quality educational standard and impeccable guidance throughout their academic life and beyond .the institute envision to gift its students a goal oriented and transparent system to learn and grow .the inculcation of ancient Indian culture into our ecosystem, which is then clubbed with modern technology is what gives our institute the balance.</p>\r\n\r\n<p>Our belief lies in seva,sadhana,and satang.Here learning is an individual process for each students along with enhancing values such as love ,compassion, friendship, sharing and caring. Regular curriculums presented to the students in a stress free and joyful manner ,making learning a fun process.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:29:05', '2022-06-02 12:29:05', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'message'),
(90, 'vice-chairman', 'Vice Chairman`s Message', NULL, '<div class=\"col-lg-12\">\r\n                <div class=\"section-title\">\r\n                    <h5>Vice Chairman</h5>\r\n                </div> \r\n                <div class=\"about-cont vision-mission\">\r\n                    <h6 class=\"mt-3\">Coming Soon</h6>\r\n                </div>\r\n            </div>', NULL, '2022-06-02 12:36:00', '2022-06-02 12:36:00', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'message'),
(91, 'managing-director', 'Managing-Director', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Message from the director desk</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Our mission of sanskar group is to provide holistic education based on the three pillar of SEVA,SADHANA,SATSANG.our school are on epitome of knowledge centers, where each child is nurtured towards academic excellence and developing moral values in their everyday life. It is through the teachings of my gurus and forefathers that I learnt that the five core aspects of education emergences out of the five elements of nature. Our teaching system is accordance with this principal. The concept we follow is as robuts as mother Earth .we strive to maintain an attitude which mirror of the flow of water. Our readiness to accept information like an air around us .what drive us forward is the fire within us to learn more.the freedom we inculcate in the mind of our students is like the space that is pervading. Through instilling ancient Indian spirit values.our students learn to become socially responsible and global citizen.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:38:47', '2022-06-02 12:38:47', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'message'),
(92, 'principal-message', 'Principal\'s-Message', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Principal Message</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:43:40', '2022-06-02 12:43:40', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'message'),
(93, 'teachers', 'Teachers', NULL, '', NULL, '2022-06-02 12:46:11', '2022-06-02 12:46:11', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'messa'),
(94, 'procedure', 'Procedure', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Procedure</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<p class=\"mb-3\">Interested students can go the internet to our website and apply for the admission online or visit to school for admission offline or reserve their admission seats through mail or phone call to the principal or to our ofiice.STGIS also provide the scholarship provision to the students qualified in scholarship would take an admission with 100% discounts. Admission is open for all and will be based on entrance exam test and interview. The age of admission into nursery is 3years,children above 3 to 4 year are admitted to L.K.G usually students will not admitted in std.X and XII.those who are desire to enroll for the first time in nursery or K.G classes are requested to produced valid documents to verify the correct date of birth. Students seeking admission from class 1 onwards are required to produce T.C and progress card from the school he/she admitted last year. Fresh students should submit Xerox copy of birth certificate. Parents also will be interviewed for their understanding of the type of education offered in thr school and to see their ability to co-operate in it. Every child for admission must be introduced in person to the principal by the parents or guardians.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:57:11', '2022-06-02 12:57:11', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission');
INSERT INTO `cms` (`cms_id`, `page_name`, `page_title`, `image`, `page_content`, `short_content`, `created_date`, `edited_date`, `created_by`, `edited_by`, `meta_keywords`, `meta_description`, `meta_robots`, `sequence_no`, `menu`) VALUES
(95, 'interview', 'Interview/Test', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Interview/Test</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:35:24', '2022-06-02 14:35:24', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(96, 'exam-promotion', 'Examination Promotion', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Examination Promotion</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"ml-3 mt-3\">\r\n <li class=\"mb-2\">Any malpractice in answering the examination paper, even if discovered later, is punishable with the cancellation for the whole examination and may even mean expulsion from the school.</li>\r\n <li class=\"mb-2\">Students absents during the examination for any reason will not be reexamined or they should produce valid reason for their absence.</li>\r\n <li class=\"mb-2\">A minmum 85% attendance is required for promotion</li>\r\n <li class=\"mb-2\">In the regard of promotion or examination the decision of the principal is final</li>\r\n</ul>\r\n\r\n<p>Well performed students in annual exams shall be promoted to higher class with high appreciation.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:36:56', '2022-06-02 14:36:56', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(97, 'policy', 'Policy', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Policy</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<p class=\"mb-3\">STIGS has its discipline over the admission fee structure it keeps and furnishes all the details of the fee to the students and parents for the clear maintenance of students’ academicals fee records. Students qualified in scholarship test will be received free admission provision along with 20% discount in tuition fee.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:38:00', '2022-06-02 14:38:00', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(98, 'guidance', 'Guidance for parents', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Guidance for parents</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>It is the fact that without the co operation of the parents the work of educaton for thechildents is not possible.parents are requestd to operative with the schooland discipline of the school for the smooth function and betterment of the manner both at home and school.</h6>\r\n </li>\r\n <li>\r\n <h6>The parents can meet to he principal during working days in between 11:30 to 12:30pm physically by special appointment.</h6>\r\n </li>\r\n <li>\r\n <h6>After each examination parents are invited to meet the principal,clas teacher and the head of the institution. Notice will be given to the parents to visit school for the discussion on the progressive of students and other related matters.</h6>\r\n </li>\r\n <li>\r\n <h6>Mode of payment: students can pay their monthly fee through the online mode using QR scan , googly pay or offline.</h6>\r\n </li>\r\n <li>\r\n <h6>Fee can be paid in installment o or or before the date is given in the fees card.</h6>\r\n </li>\r\n <li>\r\n <h6>A penalty of Rs.10 will be paid per day of delayed payment.</h6>\r\n </li>\r\n <li>\r\n <h6>Students are not allowed to appear fro the examination unless all dues are paid.</h6>\r\n </li>\r\n <li>\r\n <h6>There will be an upward revisionof 10-15 of fees per annum.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:39:29', '2022-06-02 14:39:29', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(99, 'payment', 'Mode Of Payment', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Mode Of Payment</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:40:35', '2022-06-02 14:40:35', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(100, 'school-uniform', 'School Uniform', NULL, '<div class=\"col-lg-7\">\r\n<div class=\"section-title\">\r\n<h5>School Uniform</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>Students should wear the prescribed uniform on all working days.</h6>\r\n </li>\r\n <li>\r\n <h6><b>Boys :</b> Grey sorts/pants, whitish check shirt, half sleeves ,grey tie, black belt ,leather shoes and grey socks.</h6>\r\n </li>\r\n <li>\r\n <h6><b>Girls :</b> Grey tuic,wheatish check shirt. grey tie black leather ,shoes, grey socks and black ribbon.</h6>\r\n </li>\r\n <li>\r\n <h6><b>Sports uniform :</b> grey pants and house colored t shirt</h6>\r\n </li>\r\n <li>\r\n <h6><b>Girls :</b> Grey skirt and house colored t shirt ,black ribbon.</h6>\r\n </li>\r\n <li>\r\n <h6>All should wear black shoes and Grey socks.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n</div>\r\n\r\n<div class=\"col-lg-5\"><img alt=\"\" class=\"img-responsive img-fluid\" src=\"http://localhost/spitech/dynamic/sanskarthegurukul.in/theme/sanskarthegurukul_latest/assets/images/school-uniform.jpg\"></div>', NULL, '2022-06-02 14:44:03', '2022-06-02 14:48:27', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(101, 'withdrawal', 'Withdrawal', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Withdrawal</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>If any students would like to withdraw him/herself from the school the Transfer cerficate will b issued after the payment of all the school dues. The principal has the right to refuse continuation of studies to any pupils whose conduct or attendance is found unsatisfactory.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:49:30', '2022-06-02 14:49:30', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(102, 'school-rules', 'School rules and regularities', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>School rules and regularities</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>Students shall arrive to the school at least 10 minute before waning bell rang for the assembly.</h6>\r\n </li>\r\n <li>\r\n <h6>The school gate will be closed after 1st bell rang.</h6>\r\n </li>\r\n <li>\r\n <h6>Students with improper dressed will be excluded from the class room.</h6>\r\n </li>\r\n <li>\r\n <h6>Students are required to attend with prescribed dressed /uniform</h6>\r\n </li>\r\n <li>\r\n <h6>No students will leave the school with out the permission of the principal .</h6>\r\n </li>\r\n <li>\r\n <h6>Speaking English is must in all time in the school.</h6>\r\n </li>\r\n <li>\r\n <h6>Students should present on the re opening day without fail.</h6>\r\n </li>\r\n <li>\r\n <h6>Irregelural attendance ,habitual idleness, disobedience and conducting injurious to the moral tone of school are reasons for dismissal of a student.</h6>\r\n </li>\r\n <li>\r\n <h6>No students is permitted to drive the motor vechle to school without legal license.</h6>\r\n </li>\r\n <li>\r\n <h6>Students must not scribe or scratch or spoil the desk not to write with chalk or pencil on the wall or in any where is t damage school property.</h6>\r\n </li>\r\n <li>\r\n <h6>The school is responsible for the lose of any good belonging to the students .they are not permitted to bring any dangerous articles such as knife,bladges ,gun etc.</h6>\r\n </li>\r\n <li>\r\n <h6>Students of any class who are attending practical classes will be charged general breakage on less costly items of glass water action articles which are used individually by the charges will ve levied separately.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:50:50', '2022-06-02 14:51:10', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(103, 'parents-corner', 'Parents Corner', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Parents Corner</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 14:52:33', '2022-06-02 14:52:33', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
(104, 'distribution', 'Distribution of course', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Distribution of course</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>courses are covered before the term 1 examination is to give the best preparation time and guidance for the student as per the syllabus contains prepared by the school and board.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:35:00', '2022-06-02 15:35:25', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(105, 'syllabus', 'Syllabus', NULL, '', NULL, '2022-06-02 15:37:41', '2022-06-02 15:37:41', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(106, 'school-calendar', 'School cultural event', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Cultural Events Calendar for the session 2022-2023</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<div class=\"table-responsive mt-3\">\r\n<table align=\"center\" class=\"table-bordered table-striped my-table\" width=\"100%\">\r\n <thead>\r\n  <tr>\r\n   <th>Month</th>\r\n   <th>Date</th>\r\n   <th>Days</th>\r\n   <th>Activities</th>\r\n  </tr>\r\n </thead>\r\n <tbody>\r\n  <tr>\r\n   <td rowspan=\"2\">April</td>\r\n   <td>13/04/2022</td>\r\n   <td>Baisakhi</td>\r\n   <td rowspan=\"2\">Punjabi Traditional attire comp., Bhangra, Gidda , Story telling competition on Baisakhi</td>\r\n  </tr>\r\n  <tr>\r\n   <td>18/04/2022</td>\r\n   <td>Council Election</td>\r\n  </tr>\r\n  <tr>\r\n   <td>June</td>\r\n   <td>21/06/2022</td>\r\n   <td>Yoga Day</td>\r\n   <td>Yoga Asana</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"2\">July</td>\r\n   <td>12/07/2022</td>\r\n   <td>Guru Purnima</td>\r\n   <td rowspan=\"2\">Guru Pujan, Essay Writing, Anna daan</td>\r\n  </tr>\r\n  <tr>\r\n   <td>24/07/2022</td>\r\n   <td>Annual Parents Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"3\">August</td>\r\n   <td rowspan=\"2\">15/08/2022</td>\r\n   <td>Independence day</td>\r\n   <td rowspan=\"2\">Inter - House Debate , Inter - Singing Comp (Solo), & Fancy Dress ( Prep)</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Investiture Ceremony</td>\r\n  </tr>\r\n  <tr>\r\n   <td>17/08/2022</td>\r\n   <td>Janmashtami</td>\r\n   <td>Handi phod, Radha Krishna Fancy Dress competition, & Inter - House Skit competition</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"3\">September</td>\r\n   <td>05/09/2022</td>\r\n   <td>Teacher&#39;s Day</td>\r\n   <td>Celebration of Teacher&#39;s Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>07/09/2022</td>\r\n   <td>Onam</td>\r\n   <td>Making of athapookalam ( Flower Rangoli) & Essay Writing competition</td>\r\n  </tr>\r\n  <tr>\r\n   <td>12/09/2022</td>\r\n   <td>Grand Parents Day</td>\r\n   <td> </td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"3\">October</td>\r\n   <td>01/10/2022</td>\r\n   <td>Gandhi Jayanti</td>\r\n   <td>Remembering Gandhi by a Skit, Debate, & Showcasing of Gandhian Philosophy</td>\r\n  </tr>\r\n  <tr>\r\n   <td>05/10/2022</td>\r\n   <td>Dussehra</td>\r\n   <td>Ravan Dahan, Garba, Dance & Garba Dress competition</td>\r\n  </tr>\r\n  <tr>\r\n   <td>24/10/2022</td>\r\n   <td>Diwali</td>\r\n   <td>Diya Decoration, Class room Decoration & Rangoli Making</td>\r\n  </tr>\r\n  <tr>\r\n   <td>November</td>\r\n   <td>13/11/2022</td>\r\n   <td>Children&#39;s Day</td>\r\n   <td>Talent show, Ramp walk & Celebration</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"2\">December</td>\r\n   <td>19/12/2022 to 21/12/2022</td>\r\n   <td>Annual Sports Week</td>\r\n   <td> </td>\r\n  </tr>\r\n  <tr>\r\n   <td>23/12/2022</td>\r\n   <td>Christmas</td>\r\n   <td>Card Making competition, Carol singing , & Christmas socks Decoration (Prep)</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"3\">January</td>\r\n   <td>13/01/2023</td>\r\n   <td>Pongal, Makar Sankranti, Lohri</td>\r\n   <td>Drawing competition & Kite Making</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"2\">26/01/2023</td>\r\n   <td>Saraswati Puja Basant Panchmi</td>\r\n   <td>Celebration of Saraswati Puja, Sanskrit shlok competition , & Singing Competition</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Republic Day</td>\r\n   <td>Poem competition , Solo Dance , inter- House Choir Singing & Mono Act</td>\r\n  </tr>\r\n  <tr>\r\n   <td rowspan=\"2\">February</td>\r\n   <td>18/02/2023</td>\r\n   <td>Mahashivratri</td>\r\n   <td>Rudra-abhishek, Havan, & Prasad Sevan</td>\r\n  </tr>\r\n  <tr>\r\n   <td>***</td>\r\n   <td colspan=\"2\">School Annual Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>March</td>\r\n   <td>08/03/2023</td>\r\n   <td>Holi</td>\r\n   <td>Celebration of Holi</td>\r\n  </tr>\r\n </tbody>\r\n</table>\r\n</div>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:39:44', '2022-06-02 15:40:04', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(107, 'school-timing', 'School Timing', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>School Timing</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>The school timing here is from 8:15 am to 2.45.students are not allowed to leave the school during the school hour without the permission of principal.during th school time there is a recession timing is from 9:50 to 10:15.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:41:56', '2022-06-02 15:41:56', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(108, 'holiday', 'School Holidays List', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>School Holidays List</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<div class=\"table-responsive mt-3\">\r\n<table align=\"center\" class=\"table-bordered table-striped my-table\" width=\"100%\">\r\n <thead>\r\n  <tr>\r\n   <th>S.No.</th>\r\n   <th>Month</th>\r\n   <th>Date</th>\r\n   <th>Holiday</th>\r\n  </tr>\r\n </thead>\r\n <tbody>\r\n  <tr>\r\n   <td>01.</td>\r\n   <td rowspan=\"4\">April</td>\r\n   <td>02/04/2022</td>\r\n   <td>Gudi Padwa</td>\r\n  </tr>\r\n  <tr>\r\n   <td>02.</td>\r\n   <td>10/04/2022</td>\r\n   <td>Ram Navami</td>\r\n  </tr>\r\n  <tr>\r\n   <td>03.</td>\r\n   <td>14/04/2022</td>\r\n   <td>Ambedkar Jayanti & Mahavir Jayanti</td>\r\n  </tr>\r\n  <tr>\r\n   <td>04.</td>\r\n   <td>15/04/2022</td>\r\n   <td>Good Friday</td>\r\n  </tr>\r\n  <tr>\r\n   <td>05.</td>\r\n   <td rowspan=\"2\">May</td>\r\n   <td>03/05/2022</td>\r\n   <td>EID-UL-Fitar</td>\r\n  </tr>\r\n  <tr>\r\n   <td>06.</td>\r\n   <td>16/05/2022</td>\r\n   <td>Buddh Purnima</td>\r\n  </tr>\r\n  <tr>\r\n   <td>07.</td>\r\n   <td>July</td>\r\n   <td>10/07/2022</td>\r\n   <td>Bakri-EID</td>\r\n  </tr>\r\n  <tr>\r\n   <td>08.</td>\r\n   <td rowspan=\"5\">August</td>\r\n   <td>09/08/2022</td>\r\n   <td>Muharram</td>\r\n  </tr>\r\n  <tr>\r\n   <td>09.</td>\r\n   <td>12/08/2022</td>\r\n   <td>Raksha Bandhan</td>\r\n  </tr>\r\n  <tr>\r\n   <td>10.</td>\r\n   <td>15/08/2022</td>\r\n   <td>Independence Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>11.</td>\r\n   <td>19/08/2022</td>\r\n   <td>Krishna Janmashtami</td>\r\n  </tr>\r\n  <tr>\r\n   <td>12.</td>\r\n   <td>31/08/2022</td>\r\n   <td>Ganesh Chaturthi</td>\r\n  </tr>\r\n  <tr>\r\n   <td>13.</td>\r\n   <td>September</td>\r\n   <td>08/09/2022</td>\r\n   <td>Onam</td>\r\n  </tr>\r\n  <tr>\r\n   <td>14.</td>\r\n   <td rowspan=\"6\">October</td>\r\n   <td>02/10/2022</td>\r\n   <td>Gandhi</td>\r\n  </tr>\r\n  <tr>\r\n   <td>15.</td>\r\n   <td>05/10/2022</td>\r\n   <td>Dussehra</td>\r\n  </tr>\r\n  <tr>\r\n   <td>16.</td>\r\n   <td>09/10/2022</td>\r\n   <td>EID-E-Milad</td>\r\n  </tr>\r\n  <tr>\r\n   <td>17.</td>\r\n   <td>24/10/2022</td>\r\n   <td>Deepawali</td>\r\n  </tr>\r\n  <tr>\r\n   <td>18.</td>\r\n   <td>26/10/2022</td>\r\n   <td>Bhai Dooj</td>\r\n  </tr>\r\n  <tr>\r\n   <td>19.</td>\r\n   <td>30/10/2022</td>\r\n   <td>Chhat Puja</td>\r\n  </tr>\r\n  <tr>\r\n   <td>20.</td>\r\n   <td rowspan=\"3\">November</td>\r\n   <td>01/11/2022</td>\r\n   <td>C.G Foundation Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>21.</td>\r\n   <td>08/11/2022</td>\r\n   <td>Guru Purab</td>\r\n  </tr>\r\n  <tr>\r\n   <td>22.</td>\r\n   <td>14/11/2022</td>\r\n   <td>Children’s Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>23.</td>\r\n   <td>December</td>\r\n   <td>25/12/2022</td>\r\n   <td>Christmas</td>\r\n  </tr>\r\n  <tr>\r\n   <td>24.</td>\r\n   <td rowspan=\"5\">January</td>\r\n   <td>01/01/2023</td>\r\n   <td>New Year</td>\r\n  </tr>\r\n  <tr>\r\n   <td>25.</td>\r\n   <td>14/01/2023</td>\r\n   <td>Lohri</td>\r\n  </tr>\r\n  <tr>\r\n   <td>26.</td>\r\n   <td>15/01/2023</td>\r\n   <td>Makar Sankranti / Pongal</td>\r\n  </tr>\r\n  <tr>\r\n   <td>27.</td>\r\n   <td>25/01/2023</td>\r\n   <td>Basant Panchami</td>\r\n  </tr>\r\n  <tr>\r\n   <td>28.</td>\r\n   <td>26/01/2023</td>\r\n   <td>Republic Day</td>\r\n  </tr>\r\n  <tr>\r\n   <td>29.</td>\r\n   <td rowspan=\"2\">February</td>\r\n   <td>18/02/2023</td>\r\n   <td>Mahashivratri</td>\r\n  </tr>\r\n  <tr>\r\n   <td>30.</td>\r\n   <td>19/02/2023</td>\r\n   <td>Chhatrpati Shivaji Maharaj Ji Jayanti</td>\r\n  </tr>\r\n  <tr>\r\n   <td>31.</td>\r\n   <td>March</td>\r\n   <td>22/03/2023</td>\r\n   <td>Gudi Padwa / Ugadi</td>\r\n  </tr>\r\n </tbody>\r\n</table>\r\n</div>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:43:54', '2022-06-02 15:43:54', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(109, 'book-list', 'Book List', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Book List</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:44:56', '2022-06-02 15:44:56', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(110, 'exam-schedule', 'Examination schedules', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Examination schedules</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>STGIS conduct examination as per the well preparation concern of students. It has two terms per year to appear examination term 1 and term 2 for all classes.studens appear in examination term wise secure the high percentage in their respective subjects.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:46:09', '2022-06-04 13:39:44', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(111, 'competitive-exam', 'Competition', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Competition</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>STIGS conduct various indoor and outdoor compitition for the students as well as conduct the Olympiad competition to promote the sprots spirit of students.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:49:59', '2022-06-02 15:49:59', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(112, 'curricular', 'Co-Curriculum', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Co-Curriculum</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Education in the yearly year is what shapes a child personality. Therefore it is imperatively to lay down the perfect foundation on which future learning can take place. For the process of learning to happen effecianlty ,the child has to be motivated ,intrsted ,enthusiactic and happy.our syllabus was designed keeping this in mind.ourschool follows the scientifically designed LBF learn by fun syllabus.Apart from that regular syllabus based learning students will also be speacially trained for compitative exams such as IIT,JEE,NEET,NDC,CPT and CLAD.</p>\r\n\r\n<p>Our teachers will join the students in providing them remediation classes,which will be held after regular school hours on a daily basis.japanese midbraine activation programe,Abacus,mastermind ,mathematics class,vadic math,calligraphy ,robotic are some of the other intellect driven classes that each students will be a part of. Students from class 1to 10 will also be a part of the exclusive future scientist lab class.Students will also have to take compulsory classes in spoken English andsanskrit.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:51:05', '2022-06-02 15:51:05', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(113, 'assembly', 'Assembly', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Assembly</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Students assembly takes place everyday in school to offer prayer and thought of the day along with national ,international news update and national anthem performed by the students before commencing the classes .short mediation is conducted by the school and during the assembly students pledge to keep the moral ,ethics and nationality alive.speacial appreciation is given to the students for his/her best performance and birthday occasion.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:55:37', '2022-06-02 15:55:37', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(114, 'celebration', 'Celebration', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Celebration</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>STIGS celebrates all the national and international observation days to commemorate the values of the day to motivate students to follow the motto of the day celebrated. School also celebrates its annual anniversary and sports events etc.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:56:53', '2022-06-02 15:56:53', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(115, 'club-activity', 'Club activity', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Club activity</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>School is also conducted club activities like plantation,redcross ,blood donation etc.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 15:57:55', '2022-06-02 15:57:55', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(116, 'education-trip', 'Educational trip', NULL, '<div class=\"col-lg-12\">\r\n                <div class=\"section-title\">\r\n                    <h5>Educational trip</h5>\r\n                </div> \r\n                <div class=\"about-cont vision-mission\">\r\n                    <p>\r\n                        Learning is not only confined into the text books only it also confines with nature and cultura places.every year study tour is taken place in school to provide the exporesure programme to the students fro their externatian knowledge through practical mode .\r\n                    </p>\r\n                </div>\r\n            </div>', NULL, '2022-06-02 15:58:58', '2022-06-02 15:58:58', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(117, 'music', 'Music and arts', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Music and arts</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Education is an unexpected learning from the skills in music and arts it cerates the recognisation of the students .keeping that in mind music and arts classes are conducted and highly promoted in school.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:00:00', '2022-06-02 16:00:00', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(118, 'college', 'college', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>college</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:00:59', '2022-06-02 16:00:59', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(119, 'sports-activity', 'Sports activities', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Sports activities</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Basketball ,football, volleyball, tennis, badminton ,cricket,kho ko,kabaddi all type of traditional ,national and international sports activities are conducted and promoted in school for the betterment of students in sports sector.students of te school participate in inter-schools, district state and national level sports event every year.STIGS offers students an opportunities to develop and grow their passion for horse ridding in a co education setting.Students have the opportunity to develop their equine skills and the variety of discipline from beginner ridding .sports training program isorganizes for students to become expert in sports skills.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:02:18', '2022-06-02 16:02:18', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(120, 'ncc', 'National cadet corps(NCC)', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>National cadet corps(NCC)</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>National cadet corps is also functions in school to include students in various nation based activities like training program,social and community development programe ,plantation priminister rally,youth exchange program ,climate justice program ,health camp, adventure based learning program to promote and orient the students with co-curriculum activities etc.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:03:12', '2022-06-02 16:03:12', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(121, 'nss', 'National service scheme(NSS)', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>National service scheme(NSS)</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>National service scheme is also conducted in school to involve and promote the students in social and communal activities like, adopting a village and area to work on need based issues ,survey of the village or area, completion of projects ,tree plantation ,health camp etc.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:04:33', '2022-06-02 16:04:33', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(122, 'competition', 'Competition', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Competition</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>every year annual competition is taken plea in school to promote the ability and skills of the students .music ,dance ,arts ,literature ,science exhibition all type of competition is conducted to uplift the students in overall perspective.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:05:57', '2022-06-02 16:05:57', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(123, 'gym', 'Gym', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Gym</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>School provides GYM facilities to hostel students for their good flexibly health management. students desire to do GYM are able utilize the opportunities facilities in free of cost.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:07:43', '2022-06-04 13:52:27', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(124, 'house-functioning', 'House function', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>House function</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<p>Helpers of the hostels are provided house requirement on time .cleaning ,washing, and all requirement related to house is provide by the hostel helpers and wardens .</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 16:09:34', '2022-06-02 16:09:34', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'activity'),
(125, 'kids-gallery', 'Kids Gallery', NULL, '', NULL, '2022-06-02 18:28:00', '2022-06-02 18:28:00', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'update'),
(126, 'event-gallery', 'Event Gallery', NULL, '', NULL, '2022-06-03 13:12:17', '2022-06-03 13:12:17', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'update'),
(127, 'video-gallery', 'Video Gallery', NULL, '', NULL, '2022-06-03 15:29:11', '2022-06-03 15:29:11', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'update'),
(128, 'tc', 'Transfer-Certificate', NULL, '', NULL, '2022-06-03 16:33:27', '2022-06-03 16:33:27', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'update'),
(129, 'oppening', 'Career Openings', NULL, '', NULL, '2022-06-04 12:26:58', '2022-06-04 14:10:16', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'update'),
(131, 'chairman', 'Chairman', '', 'iiii', '<div class=\"team-icons\">\r\n<p class=\"team-title text-danger\">hii</p>\r\n</div>', '2023-07-31 11:09:47', '2024-01-27 10:06:37', 1, '0000-00-00 00:00:00', 'dlscollege', 'dlscollege', 'index,follow', 1, ''),
(162, 'student-zone', 'Student Zone', '', '', '', '2023-07-31 11:43:40', '2024-04-28 13:21:24', 1, '0000-00-00 00:00:00', NULL, NULL, '', 1, ''),
(163, 'non-teaching-staff', 'non-teaching-staff', NULL, '', NULL, '2023-07-31 11:45:11', '2024-01-11 09:17:02', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(165, 'iqac', 'iqac', NULL, '', NULL, '2024-01-06 11:30:10', '2024-01-11 09:16:29', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(166, 'admission-open', 'admission-open', NULL, '', NULL, '2024-01-11 08:24:03', '2024-01-11 09:16:17', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(167, 'admission-form', 'admission-form', NULL, '', NULL, '2024-01-11 08:28:33', '2024-01-11 09:16:09', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(168, 'fee-structure', 'fee-structure', NULL, '', NULL, '2024-01-11 08:31:06', '2024-01-11 09:15:55', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(170, 'fees-payment', 'fees-payment', NULL, '', NULL, '2024-01-11 08:40:54', '2024-01-11 09:15:36', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(171, 'naac', 'naac', NULL, '', NULL, '2024-01-11 08:43:38', '2024-01-11 09:15:28', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(173, 'about-us', 'About Us', 'gurukul_international_school_janjgir.JPG', '<div class=\"aboutarea__2 sp_top_30\">\r\n<div class=\"container\">\r\n<div class=\"row\">\r\n<div class=\"col-md-6 col-sm-12 col-12 aos-init aos-animate\" data-aos=\"fade-up\">\r\n<div class=\"aboutarea__content__wraper\">\r\n<div class=\"aboutarea__para aboutarea__para__2\">\r\n<p class=\"text-black\"><br>\r\n<br>\r\nGurukul International School – Nurturing Excellence in Janjgir-Champa<br>\r\nWe take pride in being the No. 1 day-boarding school in Janjgir-Champa district. At Gurukul International School, we not only ensure academic excellence but also focus on the holistic development of every child. Our dedicated efforts aim to nurture students’ intellectual, physical, and emotional growth, preparing them to excel in all walks of life.</p>\r\n</div>\r\n</div>\r\n</div>\r\n\r\n<div class=\"col-md-6\">\r\n<div class=\"about pt-0\"><img alt=\"\" class=\"img-fluid mx-auto rounded\" height=\"400\" src=\"https://www.marsgurukul.com/ckeditor/data/gurukul international school janjgir.JPG\" width=\"600\" xss=\"removed\"></div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>', '', '2024-01-19 03:01:59', '2025-08-19 04:37:34', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(174, 'college-activity', 'College Activity', '', '', '', '2024-01-23 09:45:46', '2024-01-23 09:45:46', 1, NULL, 'College Activity', 'College Activity', 'index,follow', 1, ''),
(175, 'department-activity', 'Department Activity', '', '', '', '2024-01-23 19:22:09', '2024-01-23 19:22:09', 1, NULL, 'sasasa', 'sasasa', 'index,follow', 1, ''),
(176, 'programme-and-courses', 'Programme And Courses', '', '<h2><img alt=\"\" height=\"1547\" src=\"http://localhost/spitech/daynamic/dlscollege.in/ckeditor/data/streem-2048x1547.jpg\" width=\"2048\">PROGRAMS</h2>\r\n\r\n<p><strong>Undergraduate (U.G.) Degree</strong></p>\r\n\r\n<ul>\r\n <li>B.A.</li>\r\n <li>B.Sc. (Bio, Maths, Mirco, Biotech, Com. Sci.)</li>\r\n <li> B.Com. (Plain )</li>\r\n <li>B.C.A.</li>\r\n</ul>\r\n\r\n<p><strong>Postgraduate (P.G.) Degree</strong></p>\r\n\r\n<ul>\r\n <li>M.A.</li>\r\n <li>M.Sc.</li>\r\n <li>M.Com.</li>\r\n <li>M.S.W.</li>\r\n</ul>\r\n\r\n<p><strong>Undergraduate (U.G.) Diploma</strong></p>\r\n\r\n<ul>\r\n <li>D.C.A.</li>\r\n</ul>\r\n\r\n<p><strong>Education</strong></p>\r\n\r\n<ul>\r\n <li>B.Ed.</li>\r\n</ul>\r\n\r\n<p><strong>Postgraduate (P.G.) Diploma</strong></p>\r\n\r\n<ul>\r\n <li>P.G.D.C.A.</li>\r\n <li>P.G.D.Y.S. (Yoga Science)</li>\r\n <li>P.G.D.B.M. (Business Management)</li>\r\n</ul>\r\n\r\n<h2>STREAMS</h2>\r\n\r\n<p><strong>ARTS</strong></p>\r\n\r\n<ul>\r\n <li>UG – B.A.</li>\r\n <li>PG – M.A.</li>\r\n</ul>\r\n\r\n<p><strong>SCIENCE</strong></p>\r\n\r\n<ul>\r\n <li>UG – B.Sc.</li>\r\n <li>PG – M.Sc.</li>\r\n</ul>\r\n\r\n<p><strong>COMMERCE</strong></p>\r\n\r\n<ul>\r\n <li>UG-B.Com.</li>\r\n <li>PG-M.Com.</li>\r\n</ul>\r\n\r\n<p><strong>COMPUTER</strong></p>\r\n\r\n<ul>\r\n <li>UG – B.Sc., B.C.A.</li>\r\n <li>PG – M.Sc.</li>\r\n</ul>\r\n\r\n<p><strong>Diploma:</strong></p>\r\n\r\n<ul>\r\n <li>D.C.A.</li>\r\n <li>P.G.D.C.A.</li>\r\n</ul>\r\n\r\n<p><strong>SOCIAL WORK</strong></p>\r\n\r\n<ul>\r\n <li>PG – M.S.W.</li>\r\n</ul>\r\n\r\n<p><strong>EDUCATION</strong></p>\r\n\r\n<ul>\r\n <li>UG-B.Ed.</li>\r\n</ul>\r\n\r\n<p><strong>YOGA SCIENCE</strong></p>\r\n\r\n<ul>\r\n <li><strong>Diploma:</strong> P.G.D.Y.S.</li>\r\n</ul>\r\n\r\n<p><strong>Management:</strong></p>\r\n\r\n<ul>\r\n <li>P.G.D.B.M.</li>\r\n</ul>\r\n\r\n<h2>OUR DEPARTMENTS</h2>\r\n\r\n<table border=\"2\">\r\n <tbody>\r\n  <tr>\r\n   <td>Department of Biotechnology</td>\r\n   <td>Department of Botany</td>\r\n   <td>Department of Chemistry</td>\r\n   <td>Department of Computer Science</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Department of Commerce</td>\r\n   <td>Department of Economics</td>\r\n   <td>Department of Education</td>\r\n   <td>Department of English</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Department of Geography</td>\r\n   <td>Department of Hindi</td>\r\n   <td>Department of History</td>\r\n   <td>Department of Mathematics</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Department of Microbiology</td>\r\n   <td>Department of Physics</td>\r\n   <td>Department of Political Science</td>\r\n   <td>Department of Social Work</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Department of Sociology</td>\r\n   <td>Department of Zoology</td>\r\n   <td>Department of Yoga Science</td>\r\n   <td>Department of Bus. Management</td>\r\n  </tr>\r\n  <tr>\r\n   <td>Library</td>\r\n   <td>Research & Development Cell</td>\r\n   <td>Sports and Physical Education</td>\r\n   <td>N.S.S.</td>\r\n  </tr>\r\n </tbody>\r\n</table>', 'hiii', '2024-01-27 09:30:25', '2024-01-27 10:04:58', 1, '0000-00-00 00:00:00', 'sasasa', 'sasasa', 'index,follow', 1, ''),
(177, 'post', 'Post', '', '', '', '2024-02-08 04:39:14', '2024-02-08 04:39:14', 1, NULL, 'sasasa', 'sasasa', 'index,follow', 1, ''),
(179, 'director', 'Director', '', '', '', '2024-04-26 01:17:39', '2024-04-26 01:17:39', 1, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(181, 'disclosure', 'Disclosure', '', '', '', '2024-04-26 01:46:28', '2024-04-26 01:46:28', 1, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(182, 'academic-staff', 'Academic-staff', '', '', '', '2024-04-26 01:49:33', '2024-04-26 01:49:33', 1, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(183, 'online-admission', 'Online Admission', '', '', '', '2024-04-26 01:50:47', '2024-10-16 09:45:58', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(184, 'admission-policy', 'Admission-Policy', '', '', '', '2024-04-26 01:51:13', '2024-04-26 01:51:13', 1, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(185, 'fees', 'Fees', '', '', '', '2024-04-26 01:51:36', '2024-10-16 09:47:05', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(186, 'job-form', 'Job Form', '', 'Job Form', 'Job Form', '2024-04-26 01:52:04', '2024-09-07 05:05:09', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(187, 'location', 'Location', '', '', '', '2024-04-26 01:56:37', '2024-04-26 01:56:37', 1, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(188, 'index', 'Index', '', '', '', '2024-04-30 04:13:22', '2024-09-07 12:50:17', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(189, 'achievements', 'Achievements', '', 'Leadership has a well-founded understanding of the priorities for the school and have put in place clear plans to drive further improvement. Pupils feel safe, grow in confidence, and develop good learning behaviors. This is because everyone in the school nurtures and meets student&rsquo;s social and emotional needs. Equally staff and executive are aspirational for student&rsquo;s learning, setting high expectations for achievement. The early years&rsquo; provision is much improved and children&rsquo;s are provided with a wide range of opportunities to develop their reading, writing and learning skills. Their progress has accelerated over the last three years and since 2016 the proportion of children achieving a good level of development.', '', '2024-06-13 14:00:19', '2024-06-13 14:01:43', 1, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `post_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `web_user_id` int(11) NOT NULL COMMENT 'pk of web user table',
  `created_date` datetime NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

CREATE TABLE `config` (
  `id` int(11) NOT NULL,
  `name` varchar(300) NOT NULL,
  `value` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `config`
--

INSERT INTO `config` (`id`, `name`, `value`) VALUES
(1, 'site_name', 'marsgurukul'),
(2, 'site_url', 'https://marsgurukul.com/'),
(3, 'site_email', 'gurukuljanjgir@gmail.com'),
(7, 'date_format', NULL),
(8, 'site_logo', '1231.jpeg'),
(9, 'site_favicon', '31.png'),
(10, 'google_analytics_code', ''),
(11, 'prospectus', '4cf40321-7b97-4682-89fa-086915124f88.pdf'),
(21, 'site_assets', 'assets-site'),
(29, 'facebook', 'https://www.facebook.com/gurukulinternationalschooljanjgir'),
(30, 'twitter', 'http://twiiter.com'),
(31, 'instagram', 'http://instagram.com'),
(32, 'linkedin', 'http://linkedin.com'),
(33, 'youtube', 'http://www.youtube.com/@gurukulinternationalschool1262'),
(38, 'record_limit', NULL),
(45, 'site_contact', '91-8184071000 |   91-8184072000'),
(46, 'site_address', 'Banari, Janjgir Champa-495668, CG'),
(50, 'site_theme', 'theme1'),
(51, 'datetime_format', NULL),
(52, 'logo_height', '80'),
(53, 'logo_width', '350'),
(54, 'copyright_text', 'copyright marsgurukul.com - All Rights Reserved .'),
(57, 'google_map', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118365.0975435883!2d82.46799550495717!3d22.01478606414867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a27c08f5aa50869%3A0x4198ac3a75b7009e!2sGurukul%20International%20School%20Janjgir!5e0!3m2!1sen!2sin!4v1714322913263!5m2!1sen!2sin'),
(65, 'facebook_posts_iframe', 'https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D100064155396732%26ref%3Dembed_page&tabs=timeline&width=340&height=400px&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true&appId'),
(66, 'certified_teachers', '53'),
(67, 'acres_campus', '10'),
(68, 'satisfied_parents', '500'),
(69, 'syllabus_link', ''),
(70, 'results_link', ''),
(71, 'ssr', ''),
(72, 'fees_structure', 'Fee_Sturture_R2.pdf'),
(73, 'mess_fees', 'Gurukul_Mess_Fee_No_Watermark.pdf'),
(74, 'academic_calendar', 'Gurukul-Calendar_(1)1.pdf'),
(75, 'cbsc_mandatory_disclosure', 'Mandatory_Disclosure_(1)1.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `designation` varchar(50) DEFAULT NULL,
  `qualification` varchar(50) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `title` varchar(300) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `department`, `designation`, `qualification`, `name`, `photo`, `title`, `mobile`, `edited_date`, `created_date`, `created_by`, `edited_by`, `message`, `subject`) VALUES
(27, '', 'administrator', '', 'VIPIN GUPTA', '1739968639810.jpg', 'Mr', '', '2026-06-20 09:02:08', '2024-10-17 04:57:50', 1, 2, 'At Gurukul International School, we stay aligned with evolving academic and industry trends. We prepare our students to face global challenges by imparting knowledge and enhancing professional skills. Our mission is to help students from diverse backgrounds achieve their educational goals while shaping their overall personalities to become effective global leaders. \r\n\r\nWe foster creativity, human values, and essential skills that empower students to excel. By blending knowledge with practical application, we equip them to succeed in real-world scenarios.\r\n\r\nAs we believe, \"Knowledge is Power,\" our continuous learning journey will propel Gurukul International School to new heights of success.\r\n', NULL),
(28, '', 'president', '', 'Mr. Rajesh Agrawal ', 'RAJESH_AGRAWAL.JPG', 'Mr', ' ', '2025-01-09 08:42:11', '2025-01-09 08:39:18', 1, 1, 'Dear Gurukul Family,\r\nOur school magazine showcases student progress in academics and co-curricular activities. We value parental support, which enriches \r\n student performance. Dedicated teachers, the backbone of Gurukul, inspire excellence and nurture growth. Their efforts have fostered numerous achievements. Congratulations to the Gurukul team and students for their hard work and success. Best wishes for an inspiring journey ahead!\r\n', NULL),
(29, '', 'vice_president', '', 'Mr. Satish Kumar Agrawal', 'SATISH_KUMAR_AGRAWAL.JPG', 'Mr', '', '2025-01-09 08:43:31', '2025-01-09 08:43:31', 1, NULL, 'At Gurukul International School, we aim to nurture future leaders through holistic education. Our dedicated team fosters innovation, values, and excellence, preparing students for a dynamic world. Together, let\'s inspire growth and success!', NULL),
(31, 'science', 'teacher', '', 'NEELKANT YADAV  (3yr - Experience)', 'NEELKANT.JPG', 'Mr', '', '2026-06-20 08:32:42', '2025-01-09 08:53:44', 1, 2, '', NULL),
(32, 'english', 'hod', '', 'JANAPAREDDY KAVITA (15 Experience) ', 'J_Kavita_(TGT_English)1.JPG', 'Mrs', '', '2026-06-20 08:31:32', '2025-01-09 08:57:35', 1, 2, '', NULL),
(34, 'science', 'teacher', '', 'ASHA RATHORE  (11yr - Experience ) ', 'ASHA_RATHOIRE.JPG', 'Ms', '', '2026-06-20 08:34:16', '2025-01-09 09:11:15', 1, 2, '', NULL),
(37, 'mathematics', 'teacher', '', 'GAUTAM SWAIN (5yr - Experience) ', 'IMG_02021.JPG', 'Mr', '', '2026-06-20 08:31:53', '2025-01-09 09:20:42', 1, 2, '', NULL),
(38, 'sports', 'hod', '', 'E SUDHAKAR RAO (16yr - Experience) ', 'E_Sudhakar_.jpg', 'Mr', '', '2026-06-20 08:34:46', '2025-01-09 09:22:38', 1, 2, '', NULL),
(41, 'club_activity', 'teacher', '', 'RAJ SINGH (5yr - Experience )', 'IMG_02311.JPG', 'Mr', '', '2025-01-11 06:29:54', '2025-01-09 09:30:11', 1, 1, '', NULL),
(42, 'social_science', 'hod', '', 'SANDHYA MISHRA ( 11yr - Experience) ', 'IMG_97151.JPG', 'Mr', '', '2026-06-20 08:32:59', '2025-01-09 09:31:48', 1, 2, '', NULL),
(43, 'english', 'teacher', '', 'PRAVAKAR GHOSH (9yr - Experience)', 'PRAVAKAR.JPG', 'Mr', '', '2026-06-20 08:39:14', '2025-01-09 09:51:42', 1, 2, '', NULL),
(45, 'science', 'teacher', '', 'NAND KUMAR MAHESHWARI (6yr - Experience )', 'NAND_KUMAR.JPG', 'Mr', '', '2026-06-20 08:35:17', '2025-01-09 10:00:58', 1, 2, '', NULL),
(47, 'hindi', 'hod', 'PHD', '  JAGENDRA KULMITRA (21yr - Experience )', 'JAGENDRA.JPG', 'Mr', '', '2026-06-20 08:41:35', '2025-01-11 06:37:30', 1, 2, '', NULL),
(52, 'science', 'teacher', 'MSC ', 'AANCHAL PANDEY  (4yr - Experience)', 'WhatsApp_Image_2025-02-18_at_6_48_58_PM.jpeg', 'Ms', '', '2026-06-20 08:38:22', '2025-02-19 07:02:49', 1, 2, '', NULL),
(53, 'mathematics', 'teacher', '', 'KHUSHBU GUPTA (3yr  - Experience)', 'KHUSHBU.JPG', 'Ms', '', '2026-06-20 08:40:37', '2025-02-20 05:20:52', 1, 2, '', NULL),
(55, 'pre_primary_tearcher', 'teacher', '', 'SHIVI DUBEY   (8 years experience)', 'SHIVI_DUBEY.JPG', 'Ms', '', '2026-06-20 08:41:07', '2025-03-30 17:19:24', 1, 2, '', NULL),
(57, 'computer_science', 'hod', '', 'ABHINAV SINGH(8yr Experience)', '20231121_205609.jpeg', 'Mr', '', '2026-06-20 09:01:37', '2026-06-19 08:09:03', 2, 2, '', NULL),
(58, 'computer_science', 'teacher', '', 'PRATIK SINGH THAKUR', 'PRATIK_SINGH.JPG', 'Mr', '', '2026-06-20 09:01:18', '2026-06-19 08:09:38', 2, 2, '', NULL),
(59, 'hindi', 'teacher', '', 'BALBINDER KAUR', 'BALBINDAR_KAUR.JPG', 'Mr', '', '2026-06-20 09:01:01', '2026-06-19 08:10:35', 2, 2, '', NULL),
(60, 'commerce', 'teacher', '', 'NISHANT SINGH', 'NISHANT_SINGH.JPG', 'Mr', '', '2026-06-20 09:00:44', '2026-06-19 08:11:13', 2, 2, '', NULL),
(61, 'science', 'teacher', '', 'SAMARTH PANDEY', 'SAMARTH_PANDEY.JPG', 'Mr', '', '2026-06-20 09:00:31', '2026-06-19 08:11:58', 2, 2, '', NULL),
(62, 'english', 'teacher', '', 'NEHA KASHYAP', '', 'Mr', '', '2026-06-20 09:00:15', '2026-06-19 08:13:31', 2, 2, '', NULL),
(63, 'hindi', 'teacher', '', 'MAMTA PATAIL', 'MAMTA_PATAIL.JPG', 'Mrs', '', '2026-06-20 08:58:02', '2026-06-19 08:14:38', 2, 2, '', NULL),
(64, 'computer_science', 'teacher', '', 'POOJA DUBEY', 'POOJA_DUBEY.JPG', 'Mr', '', '2026-06-20 09:00:01', '2026-06-19 08:15:10', 2, 2, '', NULL),
(65, 'english', 'teacher', '', 'ISHIKA DEBNATH', 'ISHIKA_DEBNATH.JPG', 'Mr', '', '2026-06-20 08:59:45', '2026-06-19 08:16:18', 2, 2, '', NULL),
(66, 'pre_primary_tearcher', 'teacher', '', 'SWETA SHARMA', 'SWETA_SHARMA.JPG', 'Mr', '', '2026-06-20 08:59:23', '2026-06-19 08:16:53', 2, 2, '', NULL),
(67, 'social_science', 'teacher', '', 'TANYA SONI', 'TANYA_SONI.JPG', 'Mr', '', '2026-06-20 08:58:28', '2026-06-19 08:17:20', 2, 2, '', NULL),
(68, 'sports', 'teacher', '', 'GEETA BARETH', 'GEETA.JPG', 'Mr', '', '2026-06-20 08:58:59', '2026-06-20 08:36:05', 2, 2, '', NULL),
(69, 'sports', 'teacher', '', 'MAHESH YADAV', 'MAHESH.JPG', 'Mr', '', '2026-06-20 08:58:43', '2026-06-20 08:37:08', 2, 2, '', NULL),
(70, 'sports', 'teacher', '', 'JAYSHREE YADAV', 'JAYSHREE.JPG', 'Ms', '', '2026-06-20 08:38:00', '2026-06-20 08:38:00', 2, NULL, '', NULL),
(71, 'pre_primary_tearcher', 'teacher', '', 'AARTI GARHEWAL', 'AARTI_GARHWAL.JPG', 'Ms', '', '2026-06-20 08:40:03', '2026-06-20 08:40:03', 2, NULL, '', NULL),
(72, 'pre_primary_tearcher', 'teacher', '', 'SADAF KHAN', 'SADAF.JPG', 'Ms', '', '2026-06-20 08:42:15', '2026-06-20 08:42:15', 2, NULL, '', NULL),
(73, 'social_science', 'teacher', '', 'RUPSHA MONDAL', 'RUPSA.JPG', 'Ms', '', '2026-06-20 08:43:19', '2026-06-20 08:43:19', 2, NULL, '', NULL),
(74, 'pre_primary_tearcher', 'teacher', '', 'NEHA  AGRAWAL', 'NEHA_AGRAWAL.JPG', 'Ms', '', '2026-06-20 08:45:04', '2026-06-20 08:45:04', 2, NULL, '', NULL),
(75, 'mathematics', 'teacher', '', 'RISHI BATRA', 'RISHI.JPG', 'Mr', '', '2026-06-20 08:45:40', '2026-06-20 08:45:40', 2, NULL, '', NULL),
(76, 'pre_primary_tearcher', 'teacher', '', 'PRATIBHA YADAV', 'PRATIBHA_YADAV.jpeg', 'Ms', '', '2026-06-20 08:46:11', '2026-06-20 08:46:11', 2, NULL, '', NULL),
(77, 'hindi', 'teacher', '', 'ANJU SINGH', 'ANJU_SINGH.JPG', 'Mrs', '', '2026-06-20 08:46:49', '2026-06-20 08:46:49', 2, NULL, '', NULL),
(78, 'pre_primary_tearcher', 'teacher', '', 'MUSKAN SHARMA', 'MUSKAN_SHARMA.JPG', 'Ms', '', '2026-06-20 08:47:29', '2026-06-20 08:47:29', 2, NULL, '', NULL),
(79, '', 'teacher', '', 'AYUSHI TIWARI', 'AYUSHI_TIWARI.JPG', 'Ms', '', '2026-06-20 08:48:20', '2026-06-20 08:48:20', 2, NULL, '', NULL),
(80, 'science', 'teacher', '', 'SHRUTI SINGH', 'SHRUTI_singh.jpeg', 'Ms', '', '2026-06-20 08:52:06', '2026-06-20 08:49:21', 2, 2, '', NULL),
(81, 'science', 'teacher', '', 'SOMYA SONI', 'SOMYA_SONI.JPG', 'Ms', '', '2026-06-20 08:52:47', '2026-06-20 08:52:47', 2, NULL, '', NULL),
(82, 'sports', 'teacher', '', 'MONJIT SAIKIA', 'MONJIT_SAIKIA.JPG', 'Mr', '', '2026-06-20 08:53:32', '2026-06-20 08:53:32', 2, NULL, '', NULL),
(83, 'commerce', 'teacher', '', 'PRAKHAR GUPTA', 'PRAKHAR_GUPTA.JPG', 'Mr', '', '2026-06-20 08:54:18', '2026-06-20 08:54:18', 2, NULL, '', NULL),
(84, 'hindi', 'teacher', '', 'SONIA CHOUDHARY', 'SONIA_CHAUDHARY.JPG', 'Ms', '', '2026-06-20 08:54:56', '2026-06-20 08:54:56', 2, NULL, '', NULL),
(85, 'mathematics', 'teacher', '', 'PRIYANSHEE SHARMA', 'PRIYANSEE_SHARMA.JPG', 'Ms', '', '2026-06-20 08:55:37', '2026-06-20 08:55:37', 2, NULL, '', NULL),
(86, 'hindi', 'teacher', '', 'INDU', '', 'Mrs', '', '2026-06-20 08:57:36', '2026-06-20 08:57:36', 2, NULL, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `module_id` int(11) DEFAULT NULL,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `title` varchar(150) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `short_content` mediumtext DEFAULT NULL,
  `long_content` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `parent_id`, `module_id`, `category_id`, `title`, `image`, `slug`, `short_content`, `long_content`, `date`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(1, 0, 20, 0, 'test', 'college3.png', NULL, NULL, NULL, NULL, '2024-01-13 15:24:58', 0, '2024-01-27 08:52:36', '0000-00-00 00:00:00'),
(4, 0, 20, 0, 'test', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3)2.png', NULL, NULL, NULL, NULL, '2024-01-14 12:18:06', 1, '2024-01-27 08:52:07', '0000-00-00 00:00:00'),
(5, 0, 20, 0, 'sdsadasdas', 'Untitled_design_(7).png', NULL, NULL, NULL, NULL, '2024-01-14 12:18:14', 1, '2024-01-27 08:51:59', '0000-00-00 00:00:00'),
(6, 0, 20, 0, 'sdsfdsfds', 'college2.png', NULL, NULL, NULL, NULL, '2024-01-14 12:18:35', 1, '2024-01-27 08:51:53', '0000-00-00 00:00:00'),
(7, 0, 25, 1, 'Ramesh', 'college4.png', NULL, 'Lorem ipsum dolor sit amet consectetur adipiscing elit fusce', 'Lorem ipsum dolor sit amet consectetur adipiscing elit fusce', '2024-02-03', '2024-01-14 14:56:58', 1, '2024-02-08 14:58:29', '0000-00-00 00:00:00'),
(9, 0, 36, 0, 'test', NULL, NULL, 'http://localhost:8001/dlscollege.in/', NULL, NULL, '2024-01-21 07:50:19', 1, '2024-01-21 07:50:19', NULL),
(10, 0, 36, 0, 'dsadasdasda', NULL, NULL, 'https://www.google.com/', NULL, NULL, '2024-01-21 07:50:37', 1, '2024-01-21 07:53:58', '0000-00-00 00:00:00'),
(19, 0, 42, 0, 'New', 'college.png', NULL, NULL, NULL, NULL, '2024-01-24 04:50:34', 1, '2024-01-27 07:52:14', '0000-00-00 00:00:00'),
(20, 0, 42, 0, '2', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3).png', NULL, NULL, NULL, NULL, '2024-01-27 07:52:35', 1, '2024-01-27 07:52:35', NULL),
(21, 0, 42, 0, '3', 'Untitled_design_(24).jpg', NULL, NULL, NULL, NULL, '2024-01-27 08:02:39', 1, '2024-01-27 08:02:39', NULL),
(22, 0, 42, 0, '3', 'swathi-230_(1).jpg', NULL, NULL, NULL, NULL, '2024-01-27 08:02:56', 1, '2024-01-27 08:02:56', NULL),
(23, 0, 33, 0, 'new', 'college1.png', NULL, NULL, NULL, NULL, '2024-01-27 08:03:58', 1, '2024-01-27 08:03:58', NULL),
(24, 0, 33, 0, '2', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3)1.png', NULL, NULL, NULL, NULL, '2024-01-27 08:04:14', 1, '2024-01-27 08:04:14', NULL),
(25, 0, 25, 0, 'Demo news', 'Untitled_design_(7)1.png', NULL, 'dddddddddddddddddddddddddddd', 'dddddddddddddddddddddddd', '2024-02-08', '2024-01-27 08:59:57', 1, '2024-02-08 04:24:40', '0000-00-00 00:00:00'),
(26, 0, 2, 0, 'footer', NULL, NULL, 'about', 'test', NULL, '2024-02-08 06:24:17', 1, '2024-02-08 06:24:17', NULL),
(39, 0, 7, 0, 'Aman Singh', 'MicrosoftTeams-image2.png', NULL, 'Gurukul International School has transformed my learning journey with its innovative approach and supportive faculty', NULL, NULL, '2024-04-26 00:44:24', 1, '2024-06-13 05:06:19', '0000-00-00 00:00:00'),
(40, 0, 7, 0, 'Anamika ', 'MicrosoftTeams-image1.png', NULL, 'Gurukul International School not only focuses on academics but also instills values, preparing students for a successful future.', NULL, NULL, '2024-04-26 00:45:05', 1, '2024-04-27 13:12:05', '0000-00-00 00:00:00'),
(41, 0, 7, 0, 'Avantika ', 'MicrosoftTeams-image.png', NULL, 'Gurukul International School offers a perfect blend of academics and extracurricular activities, fostering holistic development among students', NULL, NULL, '2024-04-26 00:46:00', 1, '2024-04-27 13:11:57', '0000-00-00 00:00:00'),
(44, 0, 47, 0, 'Transportation Facility', 'photo-output.jpg', 'transportation-facility', 'The distinct and unique feature of the bus route system is that all buses are boarded and de-boarded within the school campus under the strict supervision of the transport in-charge, along with the respective teachers. The school has only one gate through which all buses operate. Each bus is supported by a helper and a lady attendant.\r\nFor safety and security measures, every bus is equipped with a first-aid box, fire safety cylinder, ASI GPS system and a speed governor. Attendance of students boarding the buses is recorded both at arrival and departure.\r\nTransportation Routes are as follows:-\r\n•	Naila-Janjgir\r\n•	Champa\r\n•	Akaltara, Tilai & Banari\r\n•	Baradwar & Saragaon\r\n•	Shivrinarayan, Rahod & Pamgarh\r\n•	Baloda, Seoni & Pali\r\nT/C APPLIED.\r\n\r\n', '<img alt=\"\" src=\"https://marsgurukul.com/ckeditor/data/transport5.jpg\" /><br />\r\nThe distinct and unique feature of the bus route system is that each bus is boarded and de-boarded from the school campus under strict supervision of transport in-charge and also by the respective teachers. We have only one gate from which buses move. Our buses are supported with a helper and a lady attendant. For security and safety measures, each bus is equipped with a first aid box, mobile phone, CCTV cameras, speed governor. Attendance of children boarding the buses is taken both during arrival and departure. We cater to the areas in and around Janjgir, Champa, Baradwar, Akaltara, Rahod, Pamgarh, Shivrinarayan and Baloda.', NULL, '2024-04-26 00:50:09', 1, '2026-01-15 07:34:10', '0000-00-00 00:00:00'),
(45, 0, 47, 0, 'Campus Overview', '101.JPG', 'campus-overview', 'Gurukul International School\'s campus is a vibrant hub for learning, featuring modern facilities and lush green surroundings for holistic education.', 'Gurukul International School&#39;s campus is a vibrant hub for learning, featuring modern facilities and lush green surroundings for holistic education.', NULL, '2024-04-26 00:53:17', 1, '2024-04-26 00:56:24', '0000-00-00 00:00:00'),
(46, 0, 47, 0, 'Smart Class Room', 'DSC_5111.JPG', 'smart-class-room', 'Tata Class Edge offers innovative instructional solutions empowering teachers with curriculum-aligned activities and interactive multimedia for enhanced learning..', 'Tata Class Edge offers innovative instructional solutions empowering teachers with curriculum-aligned activities and interactive multimedia for enhanced learning..', NULL, '2024-04-26 00:59:02', 1, '2026-01-16 03:00:36', '0000-00-00 00:00:00'),
(47, 0, 47, 0, 'Library', 'lib2.jpg', 'library', 'GIS library is a haven of knowledge, offering diverse resources to foster curiosity, learning, and academic excellence among students', 'GIS library is a haven of knowledge, offering diverse resources to foster curiosity, learning, and academic excellence among students', NULL, '2024-04-26 01:06:38', 1, '2026-01-16 03:04:37', '0000-00-00 00:00:00'),
(49, 0, 46, 0, 'Academic Achievement', 'DSC_7589.JPG', NULL, 'Academic achievement is the culmination of dedication, perseverance, and a thirst for knowledge. It reflects not only one&#39;s ability to grasp concepts but also the diligence to apply them. Whether it&#39;s mastering a subject, excelling in exams, or achieving personal milestones, academic achievement underscores the value of hard work and the pursuit of excellence in education', 'We have maintained excellent academic achievement over these past three years, achieving well above the national average in all subjects. Progress across the school for all children is good and we are also very proud of how well our GIS children progress. Our academic excellence is due to good teaching and broad and balanced curriculum. Recently and in early years students have won national and state level certificates in international Olympiad contest in various subjects. Some bring laurels for the school by achieving top position in state and overall rank.', '2025-06-17', '2024-04-26 01:21:55', 1, '2025-08-14 03:54:10', '0000-00-00 00:00:00'),
(50, 0, 50, 0, 'Veer Gatha CBSE', NULL, 'veer-gatha-cbse', 'Mars Gurukul International School in Janjgir Champa, Banari has an upcoming event on August 23, 2024, called Veer Gatha CBSE', NULL, NULL, '2024-04-26 01:55:52', 1, '2024-04-26 01:55:52', NULL),
(52, 0, 47, 0, 'Sports', 'DSC_0757.JPG', 'sports', 'Gurukul International School, Janjgir-Champa, nurtures young minds with quality education and holistic development. With modern facilities, dedicated teachers, and a vibrant learning environment, we inspire students to excel academically and ethically. Our focus on innovation, discipline, and extracurricular activities ensures well-rounded growth. Join us in shaping future leaders!', 'The school takes very good care of an overall development of both mental and physical growth of the learners. To facilitate the physical growth of learners, school is equipped with exclusive sports facilities i.e.- standard level of football and cricket ground, volley ball court, basketball court, kho-kho court, skating rink and athletics along with indoor games like table tennis, badminton, yoga, chess, kabaddi etc. We have swimming pool, kids play zone and having proposal of standard level of swimming pool. Top professional coaches recruited for training of students and encourage them to participate in different level of games and sports.<br />\r\n&nbsp;', NULL, '2024-04-26 07:30:16', 1, '2026-01-16 03:02:06', '0000-00-00 00:00:00'),
(59, 0, 46, 0, 'Strength Of GIS Janjgir', 'MicrosoftTeams-image_(1).png', NULL, 'Leadership has a well-founded understanding of the priorities for the school and have put in place clear plans to drive further improvement. Pupils feel safe, grow in confidence, and develop good learning behaviors. This is because everyone in the school nurtures and meets student&rsquo;s social and emotional needs. Equally staff and executive are aspirational for student&rsquo;s learning, setting high expectations for achievement. The early years&rsquo; provision is much improved and children&rsquo;s are provided with a wide range of opportunities to develop their reading, writing and learning skills. Their progress has accelerated over the last three years and since 2016 the proportion of children achieving a good level of development.', NULL, '2024-06-18', '2024-06-17 06:53:07', 1, '2026-01-15 08:15:39', '0000-00-00 00:00:00'),
(67, 0, 31, 0, 'SUMMER CAMP 2025', 'OORJA_5_(85).JPG', 'summer-camp-2025', 'gallary', '', NULL, '2024-09-03 05:28:30', 1, '2026-01-16 03:18:31', '0000-00-00 00:00:00'),
(75, 0, 31, 0, 'SPECIAL ASSEMBLY (AMBEDKAR JAYANTI 2024)', 'DSC_2983.JPG', 'special-assembly-ambedkar-jayanti-2024', 'gallary', '', NULL, '2024-09-03 05:33:32', 1, '2026-01-16 03:17:13', '0000-00-00 00:00:00'),
(76, 75, 31, 0, 'SPECIAL ASSEMBLY (AMBEDKAR JAYANTI 2024)', 'DSC_0001.JPG', NULL, NULL, NULL, NULL, '2024-09-03 05:34:16', 1, '2024-09-03 05:34:16', NULL),
(77, 75, 31, 0, 'SPECIAL ASSEMBLY (AMBEDKAR JAYANTI 2024)', 'DSC_0009.JPG', NULL, NULL, NULL, NULL, '2024-09-03 05:34:31', 1, '2024-09-03 05:34:31', NULL),
(78, 75, 31, 0, 'SPECIAL ASSEMBLY (AMBEDKAR JAYANTI 2024)', 'DSC_0003.JPG', NULL, NULL, NULL, NULL, '2024-09-03 05:44:06', 1, '2024-09-03 05:44:06', NULL),
(80, 0, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'DSC_8326.JPG', 'krishna-janmashtami-celebration-2024-25', 'gallary', 'Gurukul International School celebrated Krishna Janmashtami 2024-25 with enthusiasm, focusing on students’ overall development and cultural awareness. Various activities such as flute-playing, recitation of Krishna stories, and dance performances highlighted the event. The students were encouraged to embrace India’s rich cultural heritage, fostering a deeper connection with the values of humility, leadership, and teamwork. The celebration aimed to make students not only academically smart but also culturally enriched, preparing them for a bright future while keeping the essence of “Bharat ki Sanskriti” alive in their hearts.', NULL, '2024-09-19 05:19:43', 1, '2026-01-16 03:15:27', '0000-00-00 00:00:00'),
(81, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'K_1.jpg', NULL, NULL, NULL, NULL, '2024-09-19 05:20:37', 1, '2024-09-19 05:20:37', NULL),
(82, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'K_2.jpeg', NULL, NULL, NULL, NULL, '2024-09-19 05:20:50', 1, '2024-09-19 05:20:50', NULL),
(91, 0, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'DSC_3959.JPG', 'sport-and-athletics-2024-25', 'gallary', 'At Gurukul International School, we believe in the holistic development of our students. Along with academic excellence, we focus on nurturing their talents in sports and activities. We encourage every student to participate in a variety of games, helping them stay active, build teamwork, and develop discipline. Our goal is to enhance their physical and mental well-being, preparing them for future challenges. Through sports, we inspire students to aim higher, dream bigger, and become confident leaders in life.', NULL, '2024-09-20 04:55:42', 1, '2026-01-16 03:12:33', '0000-00-00 00:00:00'),
(92, 91, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'IMG20240910125828.jpg', NULL, NULL, NULL, NULL, '2024-09-20 04:57:14', 1, '2024-09-20 04:57:14', NULL),
(93, 91, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'IMG20240831124905.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:07:48', 1, '2024-09-20 05:07:48', NULL),
(94, 91, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'IMG20240831125516.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:11:10', 1, '2024-09-20 05:11:10', NULL),
(95, 91, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'IMG20240831125023.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:28:42', 1, '2024-09-20 05:28:42', NULL),
(96, 0, 31, 0, 'हिंदी दिवस 2024-25', 'DSC_0909.JPG', '2024-25', 'gallary', 'गुरुकुल इंटरनेशनल स्कूल में इस वर्ष हिंदी दिवस को बड़े उत्साह के साथ मनाया गया। हमारे आदरणीय प्रिंसिपल सर और पीजीटी हिंदी शिक्षक ने छात्रों को हिंदी के महत्व से जागरूक किया। इस साल का मुख्य उद्देश्य छात्रों को हिंदी में सजग करना और स्वरोजगार के अवसरों की ओर प्रेरित करना था। उन्होंने बताया कि हिंदी भाषा में न केवल हमारी संस्कृति की झलक है, बल्कि यह आज के समय में अनेक रोजगार के अवसर भी प्रदान करती है। छात्रों ने भी अपनी रचनात्मकता से हिंदी के प्रति अपने विचार प्रस्तुत किए।', NULL, '2024-09-20 05:35:18', 1, '2026-01-22 08:02:34', '0000-00-00 00:00:00'),
(97, 96, 31, 0, 'हिंदी दिवस 2024-25', 'IMG20240914131839.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:37:50', 1, '2024-09-20 05:37:50', NULL),
(99, 96, 31, 0, 'हिंदी दिवस 2024-25', 'IMG_20240914_160359.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:46:19', 1, '2024-09-20 05:46:19', NULL),
(100, 96, 31, 0, 'हिंदी दिवस 2024-25', 'IMG_20240914_160651.jpg', NULL, NULL, NULL, NULL, '2024-09-20 05:55:39', 1, '2024-09-20 05:55:39', NULL),
(101, 96, 31, 0, 'हिंदी दिवस 2024-25', 'IMG20240914142915.jpg', NULL, NULL, NULL, NULL, '2024-09-20 06:06:16', 1, '2024-09-20 06:06:16', NULL),
(102, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG_20240824_084135.jpg', NULL, NULL, NULL, NULL, '2024-09-21 08:47:55', 1, '2024-09-21 08:47:55', NULL),
(103, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG_20240824_094448.jpg', NULL, NULL, NULL, NULL, '2024-09-21 08:48:30', 1, '2024-09-21 08:48:30', NULL),
(104, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG_20240824_094727.jpg', NULL, NULL, NULL, NULL, '2024-09-21 08:48:59', 1, '2024-09-21 08:48:59', NULL),
(105, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG20240824092708.jpg', NULL, NULL, NULL, NULL, '2024-09-21 08:52:12', 1, '2024-09-21 08:52:12', NULL),
(106, 0, 31, 0, ' INDEPENDANCE DAY  2025-26', 'DSC_8908.JPG', 'independance-day-2025-26', 'gallary', 'On 15th August 2025, Gurukul International School celebrated Independence Day with great enthusiasm. The event aimed to instill patriotism in students. The day began with the hoisting of the national flag by our principal, followed by a cultural program. Students performed patriotic songs, dances, and skits. Speeches on the significance of independence inspired everyone. The event ended with a pledge to contribute towards the nation’s progress. It was a memorable day of pride and unity for the Gurukul family.', NULL, '2024-09-21 08:58:37', 1, '2026-01-16 03:10:04', '0000-00-00 00:00:00'),
(107, 106, 31, 0, 'Celebration INDEPENDANCE DAY  2024-25', 'IMG_20240817_172232.jpg', NULL, NULL, NULL, NULL, '2024-09-21 08:58:52', 1, '2024-09-21 08:58:52', NULL),
(108, 106, 31, 0, 'Celebration INDEPENDANCE DAY  2024-25', 'IMG20240815120529.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:00:57', 1, '2024-09-21 09:00:57', NULL),
(109, 106, 31, 0, 'Celebration INDEPENDANCE DAY  2024-25', 'IMG20240815121005.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:02:11', 1, '2024-09-21 09:02:11', NULL),
(111, 106, 31, 0, 'Celebration INDEPENDANCE DAY  2024-25', 'IMG20240816140437.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:03:37', 1, '2024-09-21 09:03:37', NULL),
(112, 91, 31, 0, 'SPORT AND ATHLETICS  2024-25', 'IMG20240823133412.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:05:56', 1, '2024-09-21 09:05:56', NULL),
(113, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG20240824093857.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:07:01', 1, '2024-09-21 09:07:01', NULL),
(116, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG20240824120836_BURST000_COVER.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:12:36', 1, '2024-09-21 09:12:36', NULL),
(117, 0, 31, 0, 'Teachers\' Day 2025-26', 'DSC_09091.JPG', 'teachers-day-2025-26', 'gallary', 'At Gurukul International School, Teachers\' Day 2025 was celebrated with great excitement. Students actively participated, expressing their gratitude and respect for their teachers. The day started with heartfelt speeches and beautiful performances dedicated to the teachers. Students organized various fun activities and presented handmade cards and gifts to show their appreciation. Through the celebration, they learned about the vital role teachers play in shaping their lives and futures. It was a day filled with joy, respect, and admiration for all the educators.', NULL, '2024-09-21 09:18:13', 1, '2026-01-22 08:08:42', '0000-00-00 00:00:00'),
(119, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG20240824093052.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:19:43', 1, '2024-09-21 09:19:43', NULL),
(123, 80, 31, 0, ' Krishna Janmashtami Celebration 2024-25', 'IMG20240824094114.jpg', NULL, NULL, NULL, NULL, '2024-09-21 09:25:15', 1, '2024-09-21 09:25:15', NULL),
(136, 0, 43, 0, 'welcome to janjgir ', 'WELCOME_TO_GIS_JANJGIR.png', NULL, NULL, NULL, NULL, '2024-11-15 15:17:32', 1, '2024-11-15 15:17:32', NULL),
(137, 0, 43, 0, 'Swimming Classes', 'Untitled_(800_x_300_px)_(2).jpg', NULL, NULL, NULL, NULL, '2024-11-28 17:48:57', 1, '2025-05-16 09:05:33', '0000-00-00 00:00:00'),
(140, 0, 31, 0, ' ANNUAL SPORT DAY  2024-25', 'DSC_07571.JPG', 'annual-sport-day-2024-25', 'gallary', '', NULL, '2024-11-30 10:16:21', 1, '2026-01-16 03:06:31', '0000-00-00 00:00:00'),
(143, 140, 31, 0, ' ANNUAL SPORT DAY  2024-25', 'DSC_0545.JPG', NULL, NULL, NULL, NULL, '2025-02-17 06:20:56', 1, '2025-02-17 06:20:56', NULL),
(144, 140, 31, 0, ' ANNUAL SPORT DAY  2024-25', 'DSC_0554.JPG', NULL, NULL, NULL, NULL, '2025-02-17 06:21:09', 1, '2025-02-17 06:21:09', NULL),
(145, 140, 31, 0, ' ANNUAL SPORT DAY  2024-25', 'DSC_0555.JPG', NULL, NULL, NULL, NULL, '2025-02-17 06:21:24', 1, '2025-02-17 06:21:24', NULL),
(156, 0, 43, 0, 'Summer Camp', 'Summer_(1600_x_583_px).jpg', NULL, NULL, NULL, NULL, '2025-03-29 04:54:07', 1, '2025-05-16 08:44:04', '0000-00-00 00:00:00'),
(167, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_3394.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:00:07', 1, '2025-04-07 17:00:07', NULL),
(168, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_34561.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:00:51', 1, '2025-04-07 17:00:51', NULL),
(169, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_33341.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:01:59', 1, '2025-04-07 17:01:59', NULL),
(170, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_34171.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:02:25', 1, '2025-04-07 17:02:25', NULL),
(171, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_34901.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:03:07', 1, '2025-04-07 17:03:07', NULL),
(172, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_35751.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:03:50', 1, '2025-04-07 17:03:50', NULL),
(173, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_35881.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:04:06', 1, '2025-04-07 17:04:06', NULL),
(174, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_36141.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:05:36', 1, '2025-04-07 17:05:36', NULL),
(175, 67, 31, 0, 'SUMMER CAMP 2025', 'DSC_35991.JPG', NULL, NULL, NULL, NULL, '2025-04-07 17:06:34', 1, '2025-04-07 17:06:34', NULL),
(178, 0, 43, 0, 'PRATIBIMB 2025', 'PRATIBIMB_2025_(1).gif', NULL, NULL, NULL, NULL, '2025-05-16 08:59:07', 1, '2026-02-11 14:09:36', '0000-00-00 00:00:00'),
(179, 0, 43, 0, 'Toppers', 'CLASS_-10TH_(1600_x_583_px)_(1).jpg', NULL, NULL, NULL, NULL, '2025-05-16 09:06:22', 1, '2025-05-16 09:06:22', NULL),
(180, 0, 46, 0, 'Class X School Topper (2024-25)', 'Untitled_(420_x_297_mm).gif', NULL, '<strong>Tanmay Kumar Pathak Shines with 96.8%,</strong><br />\r\nWe are proud to announce that <strong>Tanmay Kumar Pathak </strong>of <strong>Class X</strong>&nbsp; has topped our school with an outstanding score of <strong>96.8%</strong>. His hard work, dedication, and excellence have brought great pride to <strong>Gurukul International School</strong>. Congratulations, Tanmay, on this remarkable achievement!', NULL, '2025-05-13', '2025-05-16 09:52:47', 1, '2025-10-08 05:25:15', '0000-00-00 00:00:00'),
(181, 0, 46, 0, 'Class XII School Topper(2024-25)', 'Untitled_(420_x_297_mm)_(1).gif', NULL, '<article data-scroll-anchor=\"true\" data-testid=\"conversation-turn-2\" dir=\"auto\">\r\n<p data-end=\"57\" data-start=\"0\"><strong data-end=\"57\" data-start=\"0\">Congratulations to Our School Topper &ndash; Sanchita Soni!</strong><br />\r\nWe are proud to announce that <strong data-end=\"106\" data-start=\"89\">Sanchita Soni</strong>, a dedicated student of <strong data-end=\"145\" data-start=\"131\">Class 12<sup>th</sup></strong>, has emerged as the <strong data-end=\"183\" data-start=\"166\">school topper</strong> with an outstanding score of <strong data-end=\"222\" data-start=\"213\">89.4%</strong>. Her hard work, perseverance, and determination have brought great pride to our school. Congratulations, Sanchita!</p>\r\n</article>\r\n', NULL, '2025-05-13', '2025-05-16 10:04:16', 1, '2025-10-08 05:23:34', '0000-00-00 00:00:00'),
(182, 0, 46, 0, '7th  International  Karate Championship', 'Untitled_(700_x_500_px).jpg', NULL, 'Our students shone at the <strong>7th International Karate Championship</strong>, winning <strong>1-Gold, 4-Silver,</strong> and <strong>9-Bronze</strong> medals. This remarkable achievement reflects their dedication, hard work, and the excellent guidance of their coach <strong>Ms. Geeta Bareth</strong>. We are incredibly proud of their success and look forward to more victories!', NULL, '2024-03-14', '2025-05-16 10:12:54', 1, '2025-10-08 05:24:32', '0000-00-00 00:00:00'),
(183, 0, 46, 0, 'CBSE Far East Zone Skating Competition 2024 ', 'Untitled_(700_x_500_px)_(1).jpg', NULL, 'Our talented skaters, including<strong> Hrithikesh Aditya (Class-VII),</strong> won a<strong> Silver medal </strong>at the CBSE Far East Zone Skating Competition, securing a spot in the <strong>CBSE Skating National in Karnataka.</strong><br />\r\nCongratulations to all participants and Teacher In charge <strong>Mr. Vicky Roy </strong>for their dedication and success!', NULL, '2024-01-05', '2025-05-16 10:16:29', 1, '2025-10-08 05:22:54', '0000-00-00 00:00:00'),
(187, 0, 43, 0, 'sanchita', 'Untitled_design2.gif', NULL, NULL, NULL, NULL, '2025-06-26 09:19:18', 1, '2025-06-26 09:19:18', NULL),
(188, 0, 43, 0, 'NIT RAIPUR ', 'PRATIBIMB_2025_(3).gif', NULL, NULL, NULL, NULL, '2025-09-10 04:38:57', 1, '2026-02-11 14:17:23', '0000-00-00 00:00:00'),
(189, 117, 31, 0, 'Teachers\' Day 2024-25', 'DSC_0049.JPG', NULL, NULL, NULL, NULL, '2025-09-10 06:39:33', 1, '2025-09-10 06:39:33', NULL),
(190, 117, 31, 0, 'Teachers\' Day 2024-25', 'DSC_0194.JPG', NULL, NULL, NULL, NULL, '2025-09-10 07:03:48', 1, '2025-09-10 07:03:48', NULL),
(191, 117, 31, 0, 'Teachers\' Day 2024-25', 'DSC_0203.JPG', NULL, NULL, NULL, NULL, '2025-09-10 08:57:40', 1, '2025-09-10 08:57:40', NULL),
(192, 117, 31, 0, 'Teachers\' Day 2024-25', 'DSC_0215.JPG', NULL, NULL, NULL, NULL, '2025-09-10 08:58:04', 1, '2025-09-10 08:58:04', NULL),
(193, 117, 31, 0, 'Teachers\' Day 2024-25', 'DSC_9906.JPG', NULL, NULL, NULL, NULL, '2025-09-10 08:58:24', 1, '2025-09-10 08:58:24', NULL),
(194, 0, 50, 0, 'Career Counseling & Life Skills Seminar', NULL, 'career-counseling-life-skills-seminar', 'For Classes 5th to 12th \r\nCalling all Gurukul students! \r\nJoin us for an empowering seminar to discover your strengths, learn life skills, and achieve success. Don\'t miss this opportunity to interact with experts and peers!\r\nAbout the Seminar:\r\nSession-1: Life Skills Session for Classes 5 to 12.\r\nSession-2: Common Awareness & Futuristic Career Options.\r\nSession-3: Seminar on Parenting \r\nSession-4: Career Counseling session for senior students.\r\nSession-5: Staff Workshop\r\nMark your calendars! We look forward to seeing you there! \r\n', NULL, '2025-10-11', '2025-10-08 05:40:42', 2, '2025-10-08 05:43:23', '0000-00-00 00:00:00'),
(196, 0, 31, 0, 'Parents\' Orientation Program', 'DSC_2102.JPG', 'parents-orientation-program', NULL, '', NULL, '2026-06-19 08:03:42', 2, '2026-06-19 08:03:42', NULL),
(205, 0, 31, 0, 'Yoga Day ', 'DSC_2710.JPG', 'yoga-day', NULL, '', NULL, '2026-06-20 04:46:56', 2, '2026-06-20 04:46:56', NULL),
(226, 205, 31, 0, 'Yoga Day 20267-27 (1).JPG', 'Yoga_Day_20267-27_(1).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:31', 2, '2026-06-20 04:54:31', NULL),
(227, 205, 31, 0, 'Yoga Day 20267-27 (2).JPG', 'Yoga_Day_20267-27_(2).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:31', 2, '2026-06-20 04:54:31', NULL),
(228, 205, 31, 0, 'Yoga Day 20267-27 (3).JPG', 'Yoga_Day_20267-27_(3).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:31', 2, '2026-06-20 04:54:31', NULL),
(229, 205, 31, 0, 'Yoga Day 20267-27 (4).JPG', 'Yoga_Day_20267-27_(4).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:32', 2, '2026-06-20 04:54:32', NULL),
(230, 205, 31, 0, 'Yoga Day 20267-27 (5).JPG', 'Yoga_Day_20267-27_(5).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:32', 2, '2026-06-20 04:54:32', NULL),
(231, 205, 31, 0, 'Yoga Day 20267-27 (6).JPG', 'Yoga_Day_20267-27_(6).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:33', 2, '2026-06-20 04:54:33', NULL),
(232, 205, 31, 0, 'Yoga Day 20267-27 (7).JPG', 'Yoga_Day_20267-27_(7).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:33', 2, '2026-06-20 04:54:33', NULL),
(233, 205, 31, 0, 'Yoga Day 20267-27 (8).JPG', 'Yoga_Day_20267-27_(8).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:33', 2, '2026-06-20 04:54:33', NULL),
(234, 205, 31, 0, 'Yoga Day 20267-27 (9).JPG', 'Yoga_Day_20267-27_(9).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:34', 2, '2026-06-20 04:54:34', NULL),
(235, 205, 31, 0, 'Yoga Day 20267-27 (10).JPG', 'Yoga_Day_20267-27_(10).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:34', 2, '2026-06-20 04:54:34', NULL),
(236, 205, 31, 0, 'Yoga Day 20267-27 (11).JPG', 'Yoga_Day_20267-27_(11).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:34', 2, '2026-06-20 04:54:34', NULL),
(237, 205, 31, 0, 'Yoga Day 20267-27 (12).JPG', 'Yoga_Day_20267-27_(12).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:35', 2, '2026-06-20 04:54:35', NULL),
(238, 205, 31, 0, 'Yoga Day 20267-27 (13).JPG', 'Yoga_Day_20267-27_(13).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:35', 2, '2026-06-20 04:54:35', NULL),
(239, 205, 31, 0, 'Yoga Day 20267-27 (14).JPG', 'Yoga_Day_20267-27_(14).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:36', 2, '2026-06-20 04:54:36', NULL),
(240, 205, 31, 0, 'Yoga Day 20267-27 (15).JPG', 'Yoga_Day_20267-27_(15).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:36', 2, '2026-06-20 04:54:36', NULL),
(241, 205, 31, 0, 'Yoga Day 20267-27 (16).JPG', 'Yoga_Day_20267-27_(16).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:37', 2, '2026-06-20 04:54:37', NULL),
(242, 205, 31, 0, 'Yoga Day 20267-27 (17).JPG', 'Yoga_Day_20267-27_(17).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:37', 2, '2026-06-20 04:54:37', NULL),
(243, 205, 31, 0, 'Yoga Day 20267-27 (18).JPG', 'Yoga_Day_20267-27_(18).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:38', 2, '2026-06-20 04:54:38', NULL),
(244, 205, 31, 0, 'Yoga Day 20267-27 (19).JPG', 'Yoga_Day_20267-27_(19).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:38', 2, '2026-06-20 04:54:38', NULL),
(245, 205, 31, 0, 'Yoga Day 20267-27 (20).JPG', 'Yoga_Day_20267-27_(20).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:54:39', 2, '2026-06-20 04:54:39', NULL),
(246, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (2).JPG', 'Parents_Orientation_Program_2026-27_(2).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:17', 2, '2026-06-20 04:59:17', NULL),
(247, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (3).JPG', 'Parents_Orientation_Program_2026-27_(3).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:17', 2, '2026-06-20 04:59:17', NULL),
(248, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (4).JPG', 'Parents_Orientation_Program_2026-27_(4).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:17', 2, '2026-06-20 04:59:17', NULL),
(249, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (5).JPG', 'Parents_Orientation_Program_2026-27_(5).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:18', 2, '2026-06-20 04:59:18', NULL),
(250, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (6).JPG', 'Parents_Orientation_Program_2026-27_(6).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:18', 2, '2026-06-20 04:59:18', NULL),
(251, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (7).JPG', 'Parents_Orientation_Program_2026-27_(7).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:19', 2, '2026-06-20 04:59:19', NULL),
(252, 196, 31, 0, 'Parents\' Orientation Program 2026-27 (8).JPG', 'Parents_Orientation_Program_2026-27_(8).JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:19', 2, '2026-06-20 04:59:19', NULL),
(253, 196, 31, 0, 'Parents\' Orientation Program 2026-27.JPG', 'Parents_Orientation_Program_2026-27.JPG', NULL, NULL, NULL, NULL, '2026-06-20 04:59:20', 2, '2026-06-20 04:59:20', NULL),
(261, 0, 43, 0, 'Yoga Day', 'Yoga_Day_20267-27_(18).jpg', NULL, NULL, NULL, NULL, '2026-06-20 06:16:58', 2, '2026-06-20 06:16:58', NULL),
(262, 0, 43, 0, 'GIS', 'Gurukul_International_School.jpg', NULL, NULL, NULL, NULL, '2026-06-20 06:17:22', 2, '2026-06-20 06:17:22', NULL),
(263, 0, 47, 0, 'Chemistry lab', '', 'chemistry-lab', 'The Chemistry Lab at Gurukul International School is a modern and well-equipped laboratory designed to provide students with practical learning experiences. It helps students understand chemical concepts through experiments, observations, and hands-on activities in a safe and supervised environment. The lab is equipped with essential chemicals, glassware, scientific instruments, safety equipment, and proper ventilation to ensure safe experimentation. Practical sessions are conducted according to the CBSE curriculum, encouraging students to develop scientific thinking, analytical skills, and a spirit of inquiry.', '', NULL, '2026-06-27 09:49:22', 2, '2026-06-27 09:49:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `current_openings`
--

CREATE TABLE `current_openings` (
  `id` int(11) NOT NULL,
  `post_name` varchar(300) NOT NULL,
  `number_of_posts` int(11) NOT NULL DEFAULT 1,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '0=Inactive,1=Active',
  `sequence_no` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `iqac_meetings`
--

CREATE TABLE `iqac_meetings` (
  `id` int(11) NOT NULL,
  `composition` varchar(50) DEFAULT NULL,
  `no_of_meeting` int(11) DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `iqac_meetings`
--

INSERT INTO `iqac_meetings` (`id`, `composition`, `no_of_meeting`, `edited_date`, `created_date`, `created_by`, `edited_by`) VALUES
(4, 'dasasas', 2121, '2024-01-13 05:12:19', '2024-01-13 05:12:19', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `job_application`
--

CREATE TABLE `job_application` (
  `application_id` int(11) NOT NULL,
  `career_id` int(11) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `mobile` varchar(100) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `resume` mediumtext DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `file` mediumtext DEFAULT NULL,
  `content_id` int(11) NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `message_templates`
--

CREATE TABLE `message_templates` (
  `template_id` int(11) NOT NULL,
  `template` varchar(300) NOT NULL,
  `subject` mediumtext NOT NULL,
  `from_name` varchar(300) NOT NULL,
  `from_email` varchar(100) NOT NULL,
  `bcc` varchar(100) NOT NULL,
  `cc` varchar(100) NOT NULL,
  `message` mediumtext NOT NULL,
  `type` enum('sms','email') NOT NULL DEFAULT 'sms',
  `sequence_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` date DEFAULT NULL,
  `edited_date` datetime DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `message_templates`
--

INSERT INTO `message_templates` (`template_id`, `template`, `subject`, `from_name`, `from_email`, `bcc`, `cc`, `message`, `type`, `sequence_id`, `created_by`, `created_date`, `edited_date`, `edited_by`) VALUES
(1, 'Forgot Password', 'Forgot Password', '', '', '', '', 'Dear [[NAME]],<br />\r\n<br />\r\n<br />\r\nPlease find your new login details &ndash;&nbsp;<br />\r\n<strong>Login Url</strong>: [[LOGIN_URL]]<br />\r\n<strong>Username </strong>: [[USERNAME]]<br />\r\n<strong>Password </strong>: [[PASSWORD]]<br />\r\n<br />\r\nRegards,<br />\r\n[[SITENAME]]', 'email', NULL, 1, '2021-07-18', '2021-07-18 02:00:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `display_name` varchar(50) NOT NULL,
  `url` text NOT NULL,
  `icon` varchar(200) NOT NULL DEFAULT 'glyphicon glyphicon-th',
  `status` int(11) NOT NULL DEFAULT 1,
  `menu_visible` int(11) NOT NULL DEFAULT 1,
  `dashboard_visible` int(11) NOT NULL DEFAULT 0,
  `edited_date` date DEFAULT NULL,
  `created_date` date DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Table';

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`) VALUES
(1, 8, 'CMS', 'CMS', 'admin_cms', 'glyphicon glyphicon-th', 1, 0, 1, '2024-04-25', NULL, 1, 7),
(2, 8, 'Custom', 'Custom HTML', 'admin_custom', 'glyphicon glyphicon-th', 1, 0, 0, '2024-04-26', '2021-07-18', 1, 7),
(7, 8, 'Testimonials', 'Testimonials', 'admin_testimonial', 'glyphicon glyphicon-th', 1, 1, 0, '2024-04-25', NULL, 1, 7),
(16, 8, 'PDF Uploads', 'PDF Uploads', 'admin_uploads', 'glyphicon glyphicon-th', 1, 1, 1, '2024-10-15', '2021-11-24', 1, 1),
(31, 8, 'Gallery', 'Gallery', 'admin_gallery', 'glyphicon glyphicon-th', 1, 1, 1, '2024-10-16', '2022-06-03', 1, 1),
(36, 8, 'Links', 'Links', 'admin_links', 'glyphicon glyphicon-th', 0, 1, 1, '2024-09-07', '2024-01-21', 1, 1),
(37, 8, 'Announcement', 'Announcement', 'admin_announcement', 'glyphicon glyphicon-th', 0, 1, 1, '2024-09-07', '2024-01-21', 1, 1),
(41, 8, 'Contact', 'Academic Staffs', 'admin_contact', 'glyphicon glyphicon-th', 1, 1, 1, '2024-09-28', '2024-01-23', 1, 1),
(43, 8, 'Banner', 'Banner', 'admin_banner', 'glyphicon glyphicon-th', 1, 1, 0, '2024-04-20', '2024-04-20', 7, NULL),
(44, 8, 'TC', 'TC', 'admin_tc', 'glyphicon glyphicon-th', 0, 1, 1, '2024-09-07', '2024-04-25', 7, 1),
(45, 8, 'Download', 'Download', 'admin_download', 'glyphicon glyphicon-th', 1, 1, 0, '2024-04-25', '2024-04-25', 7, NULL),
(46, 8, 'Achievements', 'Achievements', 'admin_achievements', 'glyphicon glyphicon-th', 1, 1, 1, '2024-10-16', '2024-04-25', 7, 1),
(47, 8, 'Facilities', 'Facilities', 'admin_facilities', 'glyphicon glyphicon-th', 1, 1, 1, '2024-10-16', '2024-04-25', 7, 1),
(50, 8, 'Events', 'Events', 'admin_events', 'glyphicon glyphicon-th', 1, 1, 0, '2024-04-26', '2024-04-26', 1, NULL),
(51, 8, 'Admission', 'Admission', 'admin_admission', 'glyphicon glyphicon-th', 1, 1, 1, '2024-12-09', '2024-04-26', 1, 1),
(52, 8, 'Career', 'Career', 'admin_career', 'glyphicon glyphicon-th', 1, 1, 1, '2024-09-07', '2024-09-07', 1, NULL),
(53, 8, 'Job Application', 'Job Application', 'admin_job_application', 'glyphicon glyphicon-th', 1, 1, 1, '2024-09-07', '2024-09-07', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `module_group`
--

CREATE TABLE `module_group` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `selected_id` varchar(100) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `sequence_no` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_date` datetime DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Table';

--
-- Dumping data for table `module_group`
--

INSERT INTO `module_group` (`id`, `title`, `selected_id`, `icon`, `sequence_no`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(8, 'Modules', 'modules', 'glyphicon glyphicon-dashboard', 4, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscriber`
--

CREATE TABLE `subscriber` (
  `subscriber_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `created_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

CREATE TABLE `uploads` (
  `id` int(11) NOT NULL,
  `module` varchar(50) DEFAULT 'iqac',
  `file_name` mediumtext DEFAULT NULL,
  `category` varchar(300) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `title` mediumtext DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `edited_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `uploads`
--

INSERT INTO `uploads` (`id`, `module`, `file_name`, `category`, `class`, `title`, `edited_date`, `created_date`, `created_by`, `edited_by`) VALUES
(12, 'naac', 'CifUnsigned_24_01_12_(1).pdf', 'naac_certificate', NULL, 'qwqwqwq', '2024-01-12 23:38:36', '2024-01-12 23:38:36', 1, NULL),
(13, 'iqac', 'CifUnsigned_24_01_12_(1).pdf', 'aqar_link', NULL, 'sqwqwqwq', '2024-01-13 05:11:38', '2024-01-13 05:11:38', 1, NULL),
(14, 'iqac', 'CifUnsigned_24_01_12_(1)1.pdf', 'programme_outcome_and_course_outcome', NULL, 'adasasasasa', '2024-01-13 05:17:45', '2024-01-13 05:17:45', 1, NULL),
(15, 'iqac', 'CifUnsigned_24_01_12_(1)2.pdf', 'merit_list', NULL, 'P.G.D.Y.S', '2024-01-13 06:04:35', '2024-01-13 06:04:35', 1, NULL),
(16, 'iqac', 'CifUnsigned_24_01_12_(1)3.pdf', 'merit_list', NULL, 'P.G.D.Y.S', '2024-01-13 06:06:13', '2024-01-13 06:06:13', 1, NULL),
(17, 'iqac', 'CifUnsigned_24_01_12_(1)4.pdf', 'merit_list', NULL, 'dasdasdas', '2024-01-13 06:07:07', '2024-01-13 06:07:07', 1, NULL),
(18, '', 'CifUnsigned_24_01_12_(1).pdf', 'merit_list', NULL, 'dsdsds', '2024-01-13 06:14:08', '2024-01-13 06:14:08', 1, NULL),
(19, 'merit_list', 'CifUnsigned_24_01_12_(1)1.pdf', 'merit_list', NULL, 'wqwqwqw', '2024-01-13 06:17:52', '2024-01-13 06:17:52', 1, NULL),
(21, 'naac', 'printExternalShippingLabel.pdf', 'self_study_report', NULL, 'test', '2024-01-13 10:32:09', '2024-01-13 10:32:09', 1, NULL),
(23, 'iqac', 'test.pdf', 'iqac_composition', NULL, 'IQAC Composition 2020', '2024-02-08 15:25:53', '2024-02-08 15:25:53', 1, NULL),
(143, 'assignment', 'CLASS-1_HINDI_CH-9.pdf', 'practice_sheet', NULL, 'CLASS-1_HINDI_CH-09', '2024-10-28 02:10:42', '2024-10-28 02:10:42', 1, NULL),
(145, 'assignment', 'कक्षा_दूसरी_पाठ_8_मम्मी_सो_रही_है.pdf', 'weekly_study_material', NULL, 'CLASS-2_HINDI_CHI-8', '2024-10-28 02:13:11', '2024-10-28 02:13:11', 1, NULL),
(146, 'assignment', 'CLASS-1_EINGLISH_Ch-10.pdf', 'weekly_study_material', NULL, 'CLASS-1 ENGLISH CH-10', '2024-10-28 02:15:31', '2024-10-28 02:15:31', 1, NULL),
(147, 'assignment', 'CLASS-1_ENGLISH_Ch-12.pdf', 'weekly_study_material', NULL, 'CLASS-1 ENGLISH CH-12', '2024-10-28 02:16:36', '2024-10-28 02:16:36', 1, NULL),
(148, 'assignment', 'CLASS-1_ENGLISH_Ch-11.pdf', 'weekly_study_material', NULL, 'CLASS-1 ENGLISH  Ch-11', '2024-10-28 02:20:01', '2024-10-28 02:20:01', 1, NULL),
(149, 'assignment', 'CLASS-1_COMPUTER_CH-5.pdf', 'weekly_study_material', NULL, 'CLASS-1 COMPUTER CH-5', '2024-10-28 02:21:39', '2024-10-28 02:21:39', 1, NULL),
(200, 'assignment', 'CLASS-3RD_SST_CH-10.pdf', 'practice_sheet', NULL, 'CLASS-3RD SST CH-10', '2024-11-12 08:14:34', '2024-11-12 08:14:34', 1, NULL),
(201, 'assignment', 'CLASS-5TH_SST_Ch-10_Natural_disasters.pdf', 'practice_sheet', NULL, 'CLASS-5TH SST Ch-10 (Natural disasters)', '2024-11-12 08:20:02', '2024-11-12 08:20:02', 1, NULL),
(202, 'assignment', 'Ch-10_Delhi_and_Mumbai.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH-10', '2024-11-16 03:50:44', '2024-11-16 03:50:44', 1, NULL),
(203, 'assignment', 'The_math_module_in_Python_provides_a_set_of_mathematical_functions_that_help_perform_various_calculations__It_is_part_of_Pythons_standard_library,_so_you_dont_need_to_install_it_separately__You_.pdf', 'weekly_study_material', NULL, 'CLASS - 12TH COMPUTER SCIENCE  CH-3 (PYTHON WITH FUNCTION)', '2024-11-16 06:43:57', '2024-11-16 06:43:57', 1, NULL),
(204, 'assignment', 'The_math_module_in_Python_provides_a_set_of_mathematical_functions_that_help_perform_various_calculations__It_is_part_of_Pythons_standard_library,_so_you_dont_need_to_install_it_separately__You_(1).pdf', 'weekly_study_material', NULL, 'CLASS - 10TH IT CH- DBMS', '2024-11-16 06:53:20', '2024-11-16 06:53:20', 1, NULL),
(206, 'assignment', 'CLASS-3_REVISION_WORKSHEET_CH-7,8_91.pdf', 'practice_sheet', NULL, 'CLASS-3 REVISION WORKSHEET CH-7,8 $ 9', '2024-11-16 07:20:26', '2024-11-16 07:20:26', 1, NULL),
(207, 'assignment', 'CLASS-7TH_ENGLISH_CH-_A_POISON_TREE_S_M.pdf', 'weekly_study_material', NULL, 'CLASS - 7TH ENGLISH  CH-  A POISON TREE S.M', '2024-11-16 07:55:49', '2024-11-16 07:55:49', 1, NULL),
(208, 'assignment', 'CLASS-7TH_ENGLISH_CH_-_After_20_years_S_M.pdf', 'weekly_study_material', NULL, 'CLASS-7TH ENGLISH CH- AFTER 20 YEARS  S.M', '2024-11-16 08:00:07', '2024-11-16 08:00:07', 1, NULL),
(209, 'assignment', 'CLASS-7TH_ENGLISH_CH-_A_Poison_Tree_WORKSHEET.pdf', 'practice_sheet', NULL, 'CLASS-7TH  ENGLISH CH- A POISON TREE WORKSHEET', '2024-11-16 08:06:58', '2024-11-16 08:06:58', 1, NULL),
(210, 'assignment', 'CLASS-7TH_ENGLISH_CH-_A_Poison_Tree_WORKSHEET1.pdf', 'practice_sheet', NULL, 'CLASS-7TH ENGLISH CH- AFTER 20 YEARS', '2024-11-16 08:15:47', '2024-11-16 08:15:47', 1, NULL),
(211, 'assignment', 'CLASS_8TH_ENGLISH_CH-The_Enchanted_shirt_WORKSHEET.pdf', 'practice_sheet', NULL, 'CLASS 8TH ENGLISH CH-THE  ENCHANTED SHIRT WORKSHEET', '2024-11-16 08:29:26', '2024-11-16 08:29:26', 1, NULL),
(212, 'assignment', 'CLASS_8TH_ENGLISH_CH-_The_Never_Nest_WORKSHEET.pdf', 'practice_sheet', NULL, 'CLASS 8TH ENGLISH CH-THE NEVER NEVER NEST WORKSHEET', '2024-11-16 08:34:10', '2024-11-16 08:34:10', 1, NULL),
(213, 'assignment', 'CLASS_-_8TH_ENGLISH_CH-_THE_ENCHANTED_SHIRT_S_M.pdf', 'weekly_study_material', NULL, 'CLASS - 8TH ENGLISH CH- THE ENCHANTED SHIRT S.M', '2024-11-16 08:38:42', '2024-11-16 08:38:42', 1, NULL),
(214, 'assignment', 'CLASS-_8TH_ENGLISH_CH-_THE_NEVER_NEVER_NEST_S_M.pdf', 'weekly_study_material', NULL, 'CLASS-8TH ENGLISH CH- THE NEVER NEVER NEST S.M', '2024-11-16 08:40:55', '2024-11-16 08:40:55', 1, NULL),
(215, 'assignment', 'CLASS-8TH_MATHS_CH-_21.pdf', 'practice_sheet', NULL, 'CLASS-8TH MATH CH- 21 WORKSHEET', '2024-11-16 08:50:03', '2024-11-16 08:50:03', 1, NULL),
(216, 'assignment', '6.pdf', 'practice_sheet', NULL, 'CLASS - 8TH  MATH CH- 16', '2024-11-16 09:04:12', '2024-11-16 09:04:12', 1, NULL),
(217, 'assignment', '7.pdf', 'practice_sheet', NULL, 'CLASS - 8TH MATHS CH-14', '2024-11-16 09:12:46', '2024-11-16 09:12:46', 1, NULL),
(218, 'assignment', '2.pdf', 'practice_sheet', NULL, 'CLASS-8TH  MATHS  CH-6  WORKSHEET', '2024-11-16 09:19:52', '2024-11-16 09:19:52', 1, NULL),
(219, 'assignment', 'Electronic_Spreadsheet_S-1_class_-9th.pdf', 'practice_sheet', NULL, 'CLASS- 9TH IT CH- Electronic Spreadsheet   WORKSHEET', '2024-11-16 09:37:19', '2024-11-16 09:37:19', 1, NULL),
(220, 'assignment', 'Electronic_Spreadsheet_Q_Ans.pdf', 'weekly_study_material', NULL, 'CLASS -9TH IT  CH - Electronic Spreadsheet', '2024-11-16 09:38:09', '2024-11-16 09:38:09', 1, NULL),
(221, 'assignment', 'CLASS_-8TH_SCIENCE_CH-7_(Conservation_of_Plants_and_Animals).pdf', 'weekly_study_material', NULL, 'CLASS -8TH SCIENCE  CH-7 (Conservation of Plants and Animals)', '2024-11-17 15:04:47', '2024-11-17 15:04:47', 1, NULL),
(222, 'assignment', 'Image_to_pdf_17-Nov-2024.pdf', 'practice_sheet', NULL, 'CLASS -8TH SCIENCE  CH-7 (Conservation of Plants and Animals) WORKSHEET', '2024-11-17 15:08:17', '2024-11-17 15:08:17', 1, NULL),
(223, 'assignment', 'CLASS-_8th_SCIENCE_CH_-7_CELL.pdf', 'weekly_study_material', NULL, 'CLASS - 8 SCIENCE CH-7 (CELL)', '2024-11-21 02:36:46', '2024-11-21 02:36:46', 1, NULL),
(224, 'assignment', 'CLASS_-10TH_IT_PART-B_CH-_WEB_APPLICATION.pdf', 'weekly_study_material', NULL, 'CLASS - 10TH  IT PART-B CH-WEB APPLICATION', '2024-11-22 08:06:44', '2024-11-22 08:06:44', 1, NULL),
(225, 'assignment', 'CHAPTER_1_PARTb.pdf', 'weekly_study_material', NULL, 'CLASS- 9TH IT PART-B CH-1', '2024-11-22 16:43:39', '2024-11-22 16:43:39', 1, NULL),
(227, 'assignment', 'CLASS_-_6TH_COMPUTER_CH_-_7_AND_8.pdf', 'weekly_study_material', NULL, 'CLASS 6TH  COMPUTER CH - 7 AND 8', '2024-11-25 17:22:20', '2024-11-25 17:22:20', 1, NULL),
(228, 'assignment', 'CLASS_-_6TH_COMPUTER_CH_-_5_AND_6_.pdf', 'weekly_study_material', NULL, 'CLASS - 6TH COMPUTER  CH - 5 AND 6', '2024-11-25 17:24:11', '2024-11-25 17:24:11', 1, NULL),
(230, 'assignment', 'CLASS_6TH_COMPUTER_CH_-_7TH_.pdf', 'practice_sheet', NULL, 'CLASS 6TH COMPUTER  CH - 7TH', '2024-11-25 17:39:32', '2024-11-25 17:39:32', 1, NULL),
(231, 'assignment', 'CLASS_-_6TH_COMPUTER_CH_-_61.pdf', 'practice_sheet', NULL, 'CLASS 6TH COMPUTER CH -6TH', '2024-11-25 17:40:15', '2024-11-25 17:40:15', 1, NULL),
(232, 'assignment', 'CLASS_6TH_COMPUTER_CH_8.pdf', 'practice_sheet', NULL, 'CLASS 6TH COMPUTER CH - 8TH', '2024-11-25 17:44:47', '2024-11-25 17:44:47', 1, NULL),
(233, 'assignment', 'CLASS_-6TH_SST_CH-31.pdf', 'weekly_study_material', NULL, 'CLASS 6TH SST GEO CH-3', '2024-11-26 17:50:04', '2024-11-26 17:50:04', 1, NULL),
(234, 'assignment', 'CLASS_-_8TH_SST_(civics)_CH_7_AND_8_(marginalization).pdf', 'weekly_study_material', NULL, 'CLASS - 8TH SST (civics) CH 7 AND 8  (marginalization)', '2024-11-29 09:30:09', '2024-11-29 09:30:09', 1, NULL),
(235, 'assignment', 'CLASS_8TH_SST_(history)_CH-_6.pdf', 'weekly_study_material', NULL, 'CLASS -8TH SST (history) CH-6', '2024-11-29 09:33:36', '2024-11-29 09:33:36', 1, NULL),
(236, 'assignment', 'Practice.pdf', 'weekly_study_material', NULL, 'CLASS 10TH IT CH DBMS', '2024-12-02 05:13:39', '2024-12-02 05:13:39', 1, NULL),
(237, 'assignment', 'ch_6_class_3.pdf', 'weekly_study_material', NULL, 'CLASS - 3rd COMPUTER CH-6', '2024-12-06 03:47:34', '2024-12-06 03:47:34', 1, NULL),
(238, 'assignment', 'chapter_7_class_3.pdf', 'weekly_study_material', NULL, 'CLASS -3rd COMPUTER CH -7', '2024-12-06 03:48:01', '2024-12-06 03:48:01', 1, NULL),
(240, 'assignment', 'ch_7_class_4.pdf', 'weekly_study_material', NULL, 'CLASS - 4th COMPUTER CH-7', '2024-12-06 03:50:12', '2024-12-06 03:50:12', 1, NULL),
(243, 'assignment', 'ch_6_class_5.pdf', 'weekly_study_material', NULL, 'CLASS- 5th COMPUTER CH -6', '2024-12-06 03:52:37', '2024-12-06 03:52:37', 1, NULL),
(244, 'assignment', 'ch_7_class_5.pdf', 'weekly_study_material', NULL, 'CLASS - 5th COMPUTER CH -7', '2024-12-06 03:53:04', '2024-12-06 03:53:04', 1, NULL),
(245, 'assignment', 'ch_8_class_5.pdf', 'weekly_study_material', NULL, 'CLASS - 5th COMPUTER CH -8', '2024-12-06 03:54:07', '2024-12-06 03:54:07', 1, NULL),
(246, 'assignment', 'ch_9_class_5.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH COMPUTER CH- 9', '2024-12-06 03:54:37', '2024-12-06 03:54:37', 1, NULL),
(247, 'assignment', 'Chapter_7_worksheet.pdf', 'practice_sheet', NULL, 'CLASS - 5th COMPUTER CH- 7', '2024-12-06 03:57:47', '2024-12-06 03:57:47', 1, NULL),
(248, 'assignment', 'Chapter_8_Worksheet.pdf', 'practice_sheet', NULL, 'CLASS - 5th COMPUTER ch - 8', '2024-12-06 03:59:20', '2024-12-06 03:59:20', 1, NULL),
(249, 'assignment', 'chapter_8_class_31.pdf', 'weekly_study_material', NULL, 'CLASS - 3rd computer ch - 8', '2024-12-06 04:08:33', '2024-12-06 04:08:33', 1, NULL),
(250, 'assignment', 'magnetic_effact_of_current.pdf', 'weekly_study_material', NULL, 'CLASS 10TH SICIENCE CH-13', '2024-12-07 02:36:17', '2024-12-07 02:36:17', 1, NULL),
(251, 'assignment', 'Class_9th_SST(GEO)_CH-_6_(POPULATION).pdf', 'weekly_study_material', NULL, 'CLASS- 9th SST(GEO) CH- 6 (POPULATION)', '2024-12-14 04:26:38', '2024-12-14 04:26:38', 1, NULL),
(252, 'assignment', 'CLASS_-_9TH_SUB-_SST(GEO)_CH-5.pdf', 'practice_sheet', NULL, 'CLASS- 9TH SST(GEO) CH- 5', '2024-12-14 04:37:04', '2024-12-14 04:37:04', 1, NULL),
(253, 'assignment', 'CLASS_-_9TH_SST(GEO)_CH-5.pdf', 'weekly_study_material', NULL, 'CLASS - 9TH SST(GEO) CH-5', '2024-12-14 04:41:12', '2024-12-14 04:41:12', 1, NULL),
(256, 'examination', '10th-PRE_BOARD-2_NOTICE_20251.pdf', 'exam_time_table', NULL, 'Class - 10th Pre-Board-2  Notice', '2024-12-27 04:28:48', '2024-12-27 04:28:48', 1, NULL),
(257, 'examination', '12th-PRE_BOARD-2_NOTICE_20251.pdf', 'exam_time_table', NULL, 'Class - 12th Pre-Board-2  Notice', '2024-12-27 04:29:13', '2024-12-27 04:29:13', 1, NULL),
(258, 'assignment', 'Class_-_3rd_ENGLISH_WORKSHEET_29_DEC.pdf', 'practice_sheet', NULL, 'CLASS- 3rd ENGLISH WORKSHEET 29 DEC', '2024-12-31 02:45:53', '2024-12-31 02:45:53', 1, NULL),
(260, 'assignment', 'CLASS-3RD_ENGLISH_SIMPLE_PAST_30_DEC1.pdf', 'practice_sheet', NULL, 'CLASS-3RD ENLISH  WORKSHEET 30 DEC', '2024-12-31 02:53:00', '2024-12-31 02:53:00', 1, NULL),
(262, 'assignment', 'CLASS_-3RD_ENGLISH_WORKSHEET_31_DEC1.pdf', 'practice_sheet', NULL, 'CLASS -3RD ENGLISH WORKSHEET 31 DEC', '2024-12-31 02:54:11', '2024-12-31 02:54:11', 1, NULL),
(263, 'assignment', 'CLASS_-3RD_MATH_CH_-_FROCATION_WORKSHEET_.pdf', 'practice_sheet', NULL, 'CLASS -3RD MATHS FRACTIONS  WORKSHEET', '2024-12-31 03:00:39', '2024-12-31 03:00:39', 1, NULL),
(264, 'assignment', 'CLASS_-4TH_ENGLISH_WORKSHEET_READING_COMPREHENSION_26_DEC.pdf', 'practice_sheet', NULL, 'CLASS -4TH ENGLISH WORKSHEET READING COMPREHENSION 26 DEC', '2024-12-31 03:12:16', '2024-12-31 03:12:16', 1, NULL),
(265, 'assignment', 'CLASS_-4TH_ENGLISH_WORKSHEET_TENSE_27_DEC.pdf', 'practice_sheet', NULL, 'CLASS -4TH ENGLISH WORKSHEET TENSE 27 DEC', '2024-12-31 03:15:17', '2024-12-31 03:15:17', 1, NULL),
(266, 'assignment', 'CLASS_-4TH_ENGLISH_WORKSHEET_ARTICLES_30_DEC.pdf', 'practice_sheet', NULL, 'CLASS -4TH ENGLISH WORKSHEET ARTICLES 30-DEC', '2024-12-31 03:18:40', '2024-12-31 03:18:40', 1, NULL),
(267, 'assignment', 'CLASS_-4TH_ENGLISH_WORKSHEET_VERBS_31-DEC.pdf', 'practice_sheet', NULL, 'CLASS -4TH ENGLISH WORKSHEET VERBS 31-DEC', '2024-12-31 03:21:38', '2024-12-31 03:21:38', 1, NULL),
(268, 'assignment', 'CLASS_-_4TH_MATHS_CH-_MONEY.pdf', 'practice_sheet', NULL, 'CLASS - 4TH  MATHS  CH- MONEY', '2024-12-31 03:30:16', '2024-12-31 03:30:16', 1, NULL),
(269, 'assignment', 'CLASS-4TH_WORKSHEET_CHAPTER-08_(DIGESTIVE_AND_EXCRETORY_SYSTEM).pdf', 'practice_sheet', NULL, 'CLASS-4TH WORKSHEET CHAPTER-08 (DIGESTIVE AND EXCRETORY SYSTEM)', '2024-12-31 03:40:09', '2024-12-31 03:40:09', 1, NULL),
(271, 'assignment', 'CLASS_-_5TH_ENGLISH_WORKSHEET_ALL_IN_ONE_DEC1.pdf', 'practice_sheet', NULL, 'CLASS - 5TH  ENGLISH WORKSHEET  ALL IN ONE DEC', '2024-12-31 03:52:24', '2024-12-31 03:52:24', 1, NULL),
(273, 'assignment', 'CLASS_-5TH_MATHS_Ch-10_MONEY1.pdf', 'practice_sheet', NULL, 'CLASS -5TH MATHS Ch-10 MONEY', '2024-12-31 03:57:27', '2024-12-31 03:57:27', 1, NULL),
(274, 'assignment', 'CLASS-5TH_SCIENCE_CH_12_ELECTRICITY.pdf', 'practice_sheet', NULL, 'CLASS-5TH SCIENCE  CH 12 ELECTRICITY', '2024-12-31 04:01:24', '2024-12-31 04:01:24', 1, NULL),
(275, 'assignment', 'CLASS_-6TH_HINDI_वर्कसिट_पाठ_-7.pdf', 'practice_sheet', NULL, 'CLASS -6TH HINDI  वर्कसिट पाठ -7', '2024-12-31 04:21:24', '2024-12-31 04:21:24', 1, NULL),
(276, 'assignment', 'CLASS_-6TH_HINDI_वर्कसिट_पाठ_-8.pdf', 'practice_sheet', NULL, 'CLASS -6TH HINDI CH-08', '2024-12-31 04:24:47', '2024-12-31 04:24:47', 1, NULL),
(277, 'assignment', 'CLASS_-_6TH_HINDI_वर्कसिट_पाठ_-9.pdf', 'practice_sheet', NULL, 'CLASS - 6TH HINDI वर्कसिट पाठ -9', '2024-12-31 04:29:50', '2024-12-31 04:29:50', 1, NULL),
(278, 'assignment', 'CLASS-6_SANSKRIT_WORKSHEET_.pdf', 'practice_sheet', NULL, 'CLASS-6 SANSKRIT WORKSHEET', '2024-12-31 04:33:59', '2024-12-31 04:33:59', 1, NULL),
(279, 'assignment', 'CLASS_-7TH_ENGLISH_CH-_IN_THE_BAZAARS_OF_HYDERABAD_WORKSHEST.pdf', 'practice_sheet', NULL, 'CLASS -7TH ENGLISH CH- IN THE BAZAARS OF HYDERABAD WORKSHEST', '2024-12-31 04:38:59', '2024-12-31 04:38:59', 1, NULL),
(280, 'assignment', 'CLASS_-7TH_ENGLISH_CH-_FESTIVALS_OF_INDIA.pdf', 'practice_sheet', NULL, 'CLASS -7TH ENGLISH CH- FESTIVALS OF INDIA', '2024-12-31 04:43:08', '2024-12-31 04:43:08', 1, NULL),
(281, 'assignment', 'CLASS_-7TH_HINDI_WORKSHEET_CH_-_07-09.pdf', 'practice_sheet', NULL, 'CLASS -7TH HINDI WORKSHEET CH - 07-09', '2024-12-31 04:55:18', '2024-12-31 04:55:18', 1, NULL),
(283, 'assignment', 'CLASS_7TH_SST_(GEOGRAPHY)_CH-_05-061.pdf', 'practice_sheet', NULL, 'CLASS 7TH SST (GEOGRAPHY) CH- 05-06', '2024-12-31 05:05:09', '2024-12-31 05:05:09', 1, NULL),
(284, 'assignment', 'CLASS_7TH_SST_Civics_CH_-_7-8.pdf', 'practice_sheet', NULL, 'CLASS 7TH SST Civics CH - 7-8', '2024-12-31 05:11:18', '2024-12-31 05:11:18', 1, NULL),
(286, 'assignment', 'CLASS_-9TH_SST_COMPLET_NOTES.pdf', 'weekly_study_material', NULL, 'CLASS -9TH SST COMPLET NOTES', '2025-01-06 07:33:15', '2025-01-06 07:33:15', 1, NULL),
(287, 'assignment', 'CLASS_-_8TH_SST(GEO)_CH-06_(HUMAN_RE).pdf', 'weekly_study_material', NULL, 'CLASS - 8TH SST(GEO) CH-06 (HUMAN RE)', '2025-01-09 02:37:00', '2025-01-09 02:37:00', 1, NULL),
(288, 'assignment', 'class_-4th_math_ch-12_(Perimeter_and_Area).pdf', 'weekly_study_material', NULL, 'Class -4th math ch-12 (Perimeter and Area)', '2025-01-09 02:38:56', '2025-01-09 02:38:56', 1, NULL),
(289, 'assignment', 'UNIT_5_DIGITAL_PRESENTATION.pdf', 'weekly_study_material', NULL, 'CLASS 9TH IT UNIT 5: DIGITAL PRESENTATION', '2025-01-09 06:27:15', '2025-01-09 06:27:15', 1, NULL),
(290, 'assignment', 'CLASS_-_3RD_SST_CH-_14.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH- 14', '2025-01-14 09:54:19', '2025-01-14 09:54:19', 1, NULL),
(291, 'assignment', 'CLASS_-_3RD_SST_CH-_13.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH- 13', '2025-01-14 09:55:19', '2025-01-14 09:55:19', 1, NULL),
(292, 'assignment', 'CLASS_-_3RD_SST_CH-_12.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH- 12', '2025-01-14 09:55:52', '2025-01-14 09:55:52', 1, NULL),
(293, 'assignment', 'CLASS_-_3RD_SST_CH-_15.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH- 15', '2025-01-14 09:56:53', '2025-01-14 09:56:53', 1, NULL),
(294, 'assignment', 'CLASS_-_7TH_SST_(CIVICS)_CH-7.pdf', 'weekly_study_material', NULL, 'CLASS - 7TH SST (CIVICS) CH-7', '2025-01-17 06:22:40', '2025-01-17 06:22:40', 1, NULL),
(295, 'assignment', 'CLASS_-7TH_SST_(GEO)_CH-7.pdf', 'weekly_study_material', NULL, 'CLASS - 7TH SST (GEO) CH-7', '2025-01-17 06:27:15', '2025-01-17 06:27:15', 1, NULL),
(296, 'assignment', 'NOTES_CH_7_(History).docx', 'weekly_study_material', NULL, 'CLASS - 7TH SST (HISTORY)  CH-7', '2025-01-17 06:30:20', '2025-01-17 06:30:20', 1, NULL),
(297, 'assignment', 'CLASS_-_7TH_SST_(HISTORY)_CH-8.pdf', 'weekly_study_material', NULL, 'CLASS - 7TH SST (HISTORY)  CH-8', '2025-01-17 06:32:14', '2025-01-17 06:32:14', 1, NULL),
(298, 'assignment', 'CLASS_-5TH_SST_Ch_-12_(The_Earliest_Humans).pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch.-12 (The Earliest Humans)', '2025-01-17 06:44:55', '2025-01-17 06:44:55', 1, NULL),
(299, 'assignment', 'CLASS_-5TH_SST_Ch_-16_India_Wins_Freedom.pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch.-16 (India Wins Freedom)', '2025-01-17 06:46:25', '2025-01-17 06:46:25', 1, NULL),
(300, 'assignment', 'CLASS_-5TH_SST_Ch-15_Struggle_Towards_freedom.pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch-15 Struggle Towards freedom', '2025-01-17 06:47:25', '2025-01-17 06:47:25', 1, NULL),
(301, 'assignment', 'CLASS_-5TH_SST_Ch_-17_Governing_Ourselves.pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch.-17 Governing Ourselves', '2025-01-17 06:48:06', '2025-01-17 06:48:06', 1, NULL),
(302, 'assignment', 'CLASS_-5TH_SST_Ch_-14_They_Make_us_Proud.pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch.-14 They Make us Proud', '2025-01-17 06:48:53', '2025-01-17 06:48:53', 1, NULL),
(303, 'assignment', 'CLASS_-5TH_SST_Ch_-13_Evolution_of_Transport_and_Comm.pdf', 'weekly_study_material', NULL, 'CLASS -5TH SST Ch.-13 Evolution of Transport and Comm', '2025-01-17 06:49:25', '2025-01-17 06:49:25', 1, NULL),
(304, 'assignment', 'CLASS_-_9TH_SUBJECT_-_IT_CH_-.pdf', 'weekly_study_material', NULL, 'CLASS - 9th IT Unit 2: Data Entry and Keyboarding Skills', '2025-01-17 08:57:26', '2025-01-17 08:57:26', 1, NULL),
(305, 'assignment', 'Class_XI_all_notes.pdf', 'weekly_study_material', NULL, 'CLASS - 11TH HISTORY  ALL IN ONE', '2025-01-17 09:53:54', '2025-01-17 09:53:54', 1, NULL),
(306, 'assignment', 'CHRONICLE_VI.docx', 'weekly_study_material', NULL, 'Class- 5th English  Notes for all chapter', '2025-01-18 09:11:00', '2025-01-18 09:11:00', 1, NULL),
(308, 'assignment', 'CLASS_-_3RD_SST_Ch_-16_Safety_Rules.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST Ch.-16 Safety Rules', '2025-01-20 03:17:21', '2025-01-20 03:17:21', 1, NULL),
(309, 'assignment', 'ch14_compress.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH MATHS CH 14', '2025-01-20 16:23:32', '2025-01-20 16:23:32', 1, NULL),
(310, 'assignment', 'ch_15.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH MATHS CH 15', '2025-01-20 16:24:05', '2025-01-20 16:24:05', 1, NULL),
(311, 'assignment', 'Ch_20.pdf', 'weekly_study_material', NULL, 'CLASS-8TH MATHS CH- 20', '2025-01-20 17:15:15', '2025-01-20 17:15:15', 1, NULL),
(313, 'assignment', 'ch_18.pdf', 'weekly_study_material', NULL, 'CLASS - 8TH MATHS CH-18', '2025-01-21 03:08:09', '2025-01-21 03:08:09', 1, NULL),
(314, 'assignment', 'ch_11.pdf', 'weekly_study_material', NULL, 'CLASS - 8TH MATHS CH-11', '2025-01-21 03:09:26', '2025-01-21 03:09:26', 1, NULL),
(315, 'assignment', 'Class_6_GK-I.docx', 'practice_sheet', NULL, 'CLASS - 6TH GK REVISIONSHEET- 1', '2025-01-21 05:17:07', '2025-01-21 05:17:07', 1, NULL),
(316, 'assignment', 'Class_7_Comp-1.docx', 'practice_sheet', NULL, 'CLASS - 7TH COMPUTER REVISIONSHEET- 1', '2025-01-21 05:17:45', '2025-01-21 05:17:45', 1, NULL),
(317, 'assignment', 'Class_7_GK-I.docx', 'practice_sheet', NULL, 'CLASS - 7TH GK REVISIONSHEET- 1', '2025-01-21 05:18:28', '2025-01-21 05:18:28', 1, NULL),
(319, 'assignment', 'Class_8_GK-I.docx', 'practice_sheet', NULL, 'CLASS - 8TH GK REVISIONSHEET- 1', '2025-01-21 05:19:29', '2025-01-21 05:19:29', 1, NULL),
(320, 'assignment', 'Class_7_GK-II1.docx', 'practice_sheet', NULL, 'CLASS 7TH GK REVISIONSHEET- 2', '2025-01-21 05:20:15', '2025-01-21 05:20:15', 1, NULL),
(322, 'assignment', 'Class4_EnglishGrammar_Term2.pdf', 'weekly_study_material', NULL, 'CLASS 4TH TERM - 2 ENGLISH GRAMMAR', '2025-01-29 08:24:37', '2025-01-29 08:24:37', 1, NULL),
(324, 'assignment', 'class_4th_science_1.pdf', 'weekly_study_material', NULL, 'CLASS - 4TH SCIENCE WORKSHEET 29-01-25', '2025-01-30 04:39:18', '2025-01-30 04:39:18', 1, NULL),
(325, 'assignment', 'CLASS_-_3RD_SCIENCE_WORKSHEET_.pdf', 'practice_sheet', NULL, 'CLASS - 3RD  SCIENCE  WORKSHEET', '2025-01-30 04:45:47', '2025-01-30 04:45:47', 1, NULL),
(329, 'assignment', 'CLASS_-_5_,_SST_CH_-_12TH_1.pdf', 'weekly_study_material', NULL, 'CLASS 5TH  SST WORKSHEET 30-01-25', '2025-01-30 12:57:51', '2025-01-30 12:57:51', 1, NULL),
(330, 'assignment', 'CLASS_-_5_,_SST_CH_-_12TH_2.pdf', 'practice_sheet', NULL, 'CLASS 3RD SST WORKSHEET 30-01-25', '2025-01-30 12:58:26', '2025-01-30 12:58:26', 1, NULL),
(331, 'assignment', 'Class_IV_com.pdf', 'practice_sheet', NULL, 'CLASS - 4TH COMPUTER 30-01-25', '2025-01-30 12:59:24', '2025-01-30 12:59:24', 1, NULL),
(332, 'assignment', 'CLASS_4TH_MATH_30-01-25.pdf', 'practice_sheet', NULL, 'CLASS  4TH MATH 30-01-25', '2025-01-30 13:02:10', '2025-01-30 13:02:10', 1, NULL),
(333, 'assignment', 'CLASS_3TH_MATH_30-01-25.pdf', 'practice_sheet', NULL, 'CLASS  3TH MATH 30-01-25', '2025-01-30 13:03:51', '2025-01-30 13:03:51', 1, NULL),
(334, 'assignment', 'WORKSHEET_-_2.pdf', 'practice_sheet', NULL, 'CLASS - 9TH SUBJECT IT WORKSHEET - 2', '2025-01-31 08:09:02', '2025-01-31 08:09:02', 1, NULL),
(335, 'assignment', 'CLASS_-_3RD_SCIENCE_.pdf', 'practice_sheet', NULL, 'CLASS - 3RD  SCIENCE  WORKSHEET 31-01-25', '2025-01-31 12:45:59', '2025-01-31 12:45:59', 1, NULL),
(336, 'assignment', 'class_4th_science_ch_10.pdf', 'practice_sheet', NULL, 'CLASS - 4TH SCIENCE  WORKSHEET 31-01-25', '2025-01-31 12:46:43', '2025-01-31 12:46:43', 1, NULL),
(337, 'assignment', 'class_III_COM_31_01_2025.pdf', 'practice_sheet', NULL, 'CLASS 3RD COMPUTER WORKSHEET 31-01-25', '2025-01-31 12:47:55', '2025-01-31 12:47:55', 1, NULL),
(339, 'assignment', 'Class_V_COM_31_01_2025.pdf', 'practice_sheet', NULL, 'CLASS 5TH COMPUTER  WORKSHEET 31-01-25', '2025-01-31 12:52:31', '2025-01-31 12:52:31', 1, NULL),
(340, 'assignment', 'CLASS_-_3RD_SST_CH_-_11.pdf', 'practice_sheet', NULL, 'CLASS - 3RD  SST CH 11', '2025-02-03 06:53:42', '2025-02-03 06:53:42', 1, NULL),
(342, 'assignment', 'CLASS_3RD_SST_CH_-_10.pdf', 'practice_sheet', NULL, 'CLASS - 3RD SST CH - 10 Delhi and Mumbai', '2025-02-03 07:02:44', '2025-02-03 07:02:44', 1, NULL),
(343, 'assignment', 'CLASS_5TH_SST_CH-_12_The_Earliest_humans1.pdf', 'practice_sheet', NULL, 'CLASS 5TH SST CH- 12 The Earliest humans', '2025-02-03 07:04:04', '2025-02-03 07:04:04', 1, NULL),
(344, 'assignment', 'CLASS_5TH_SST_CH_-_10_Natural_Disasters_.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH SST  CH- 10 Natural Disasters', '2025-02-03 07:09:36', '2025-02-03 07:09:36', 1, NULL),
(345, 'assignment', 'class_3_division_(1).pdf', 'weekly_study_material', NULL, 'CLASS - 3RD MATHS CH - 5 DIVISION', '2025-02-03 09:03:24', '2025-02-03 09:03:24', 1, NULL),
(346, 'assignment', '4_ch_money.pdf', 'weekly_study_material', NULL, 'CLASS - 4TH MATHS CH - 8 MONEY', '2025-02-03 09:04:07', '2025-02-03 09:04:07', 1, NULL),
(347, 'assignment', '4_ch_7_decimal.pdf', 'weekly_study_material', NULL, 'CLASS - 4TH MATHS CH  - 7 DECIMAL', '2025-02-03 09:04:55', '2025-02-03 09:04:55', 1, NULL),
(348, 'assignment', '4_ch_12.pdf', 'weekly_study_material', NULL, 'CLASS - 4TH MATHS  CH -12', '2025-02-03 09:05:55', '2025-02-03 09:05:55', 1, NULL),
(349, 'assignment', 'CLASS_-_8TH_SST_HISTORY_CH_-_7_AND_8.pdf', 'weekly_study_material', NULL, 'CLASS - 8TH SST HISTORY CH - 7 AND 8', '2025-02-03 09:10:06', '2025-02-03 09:10:06', 1, NULL),
(350, 'assignment', 'CLASS_-_8_SST_Civics_LAW_.pdf', 'weekly_study_material', NULL, 'CLASS - 8 SST  CIVICS CH: LAW AND JUSTICE', '2025-02-03 09:13:21', '2025-02-03 09:13:21', 1, NULL),
(351, 'assignment', 'CLASS_-_8TH_SST_HISTORY_CH_-_7_AND_81.pdf', 'weekly_study_material', NULL, 'CLASS - 8TH  SST CIVICS CH-7  (PUBLIC FACILITIES)', '2025-02-03 09:15:19', '2025-02-03 09:15:19', 1, NULL),
(352, 'assignment', 'CLASS_-_5TH_HINDI_CH-10_AND_11.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH HINDI CH-10 AND 11', '2025-02-04 12:46:09', '2025-02-04 12:46:09', 1, NULL),
(356, 'assignment', 'CH_16_IV_SST_WORKSHEET1.pdf', 'practice_sheet', NULL, 'CLASS 4TH SST WORKSHEET 04-02-25', '2025-02-04 12:51:53', '2025-02-04 12:51:53', 1, NULL),
(357, 'assignment', 'Class_3_GK_04_02_20251.pdf', 'practice_sheet', NULL, 'CLASS 3RD GK WORKSHEET 04-02-25', '2025-02-04 12:52:22', '2025-02-04 12:52:22', 1, NULL),
(359, 'assignment', 'CLASS_3RD_SST_WORKSHEET_04-02-251.pdf', 'practice_sheet', NULL, 'CLASS - 3RD SST WORKSHEET 04-02-25', '2025-02-04 12:55:39', '2025-02-04 12:55:39', 1, NULL),
(360, 'assignment', 'class_5th_sst1.pdf', 'practice_sheet', NULL, 'CLASS - 5TH SST WORKSHEET 04-02-25', '2025-02-04 12:56:13', '2025-02-04 12:56:13', 1, NULL),
(361, 'assignment', 'CLASS-5TH_REVISION_WORKSHEET_2.pdf', 'weekly_study_material', NULL, 'CLASS - 5TH SCIENCE  WORKSHEET 04-02-25', '2025-02-04 12:56:32', '2025-02-04 12:56:32', 1, NULL),
(363, 'assignment', 'क्लास_8_भाषा_सेतु1.pdf', 'weekly_study_material', NULL, 'कक्षा 8वीं हिंदी  भाषा सेतु', '2025-02-05 05:37:24', '2025-02-05 05:37:24', 1, NULL),
(364, 'assignment', 'क्लास_8_हिन्दी_व्याकरण.pdf', 'weekly_study_material', NULL, 'कक्षा 8वीं हिंदी व्याकरण', '2025-02-05 05:38:11', '2025-02-05 05:38:11', 1, NULL),
(365, 'assignment', 'CLASS_3RD_SCIENCE_WORKSHEET_05-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD SCIENCE  WORKSHEET 05-02-25', '2025-02-05 09:38:46', '2025-02-05 09:38:46', 1, NULL),
(367, 'assignment', 'CLASS_4TH_SCIENCE_WORKSHEET_05-02-251.pdf', 'practice_sheet', NULL, 'CLASS 4TH SCIENCE WORKSHEET 05-02-25', '2025-02-05 09:42:10', '2025-02-05 09:42:10', 1, NULL),
(368, 'assignment', 'CLASS_5TH_HINDI_WORKSHEET_.pdf', 'practice_sheet', NULL, 'CLASS 5TH HINDI WORKSHEET 05-02-25', '2025-02-05 09:46:15', '2025-02-05 09:46:15', 1, NULL),
(371, 'assignment', 'CLASS_4TH_SCIENCE_WORKSHEET_05-02-252.pdf', 'practice_sheet', NULL, 'CLASS 4TH SCIENCE WORKSHEET 05-02-25', '2025-02-05 09:58:34', '2025-02-05 09:58:34', 1, NULL),
(372, 'assignment', 'CLASS_-4TH_HINDI_WORKSHEET_05-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH HINDI WORKSHEET 05-02-25', '2025-02-05 10:49:19', '2025-02-05 10:49:19', 1, NULL),
(374, 'assignment', 'CLASS_-_3RD_MATHS_06-02-251.pdf', 'practice_sheet', NULL, 'CLASS - 4TH  MATH\'S WORKSHEET 06-02-25', '2025-02-06 11:06:51', '2025-02-06 11:06:51', 1, NULL),
(375, 'assignment', 'CLASS_-_3RD_MATHS_WORKSHEET_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 3RD MATH\'S WORKSHEET 06-02-25', '2025-02-06 11:09:06', '2025-02-06 11:09:06', 1, NULL),
(376, 'assignment', 'CLASS_5TH_ENGLISH_WORKSHEET_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS 5TH ENGLISH  WORKSHEET 06-02-25', '2025-02-06 12:00:13', '2025-02-06 12:00:13', 1, NULL),
(377, 'assignment', 'CLASS_3RD_ENGLISH_WORKSHEET_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD ENGLISH WORKSHEET 06-02-25', '2025-02-06 12:07:41', '2025-02-06 12:07:41', 1, NULL),
(379, 'assignment', 'CLASS_4TH_ENGLISH_WORKSHEET_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH ENGLISH WORKSHEET 06-02-25', '2025-02-06 12:25:47', '2025-02-06 12:25:47', 1, NULL),
(380, 'assignment', 'IX-_CH05_THE_FUNDAMENTAL_UNIT_OF_LIFE.pdf', 'practice_sheet', NULL, 'CLASS - 9TH  SCIENCE (BIOLOGY )  WORKSHEET 06-02-25', '2025-02-06 12:34:34', '2025-02-06 12:34:34', 1, NULL),
(381, 'assignment', 'CLASS_6TH_ENGLISH_WORKSHEET_05-02-25.pdf', 'weekly_study_material', NULL, 'CLASS 6TH ENGLISH  WORKSHEET 05-02-25', '2025-02-06 12:39:43', '2025-02-06 12:39:43', 1, NULL),
(384, 'assignment', 'CLASS_-_11_ENGLISH_WORKSHEET_05-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 11 ENGLISH WORKSHEET 05-02-25', '2025-02-07 05:21:11', '2025-02-07 05:21:11', 1, NULL),
(385, 'assignment', 'CLASS_-_11_ENGLISH_WORKSHEET_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 11 ENGLISH WORKSHEET 06-02-25', '2025-02-07 05:22:10', '2025-02-07 05:22:10', 1, NULL),
(386, 'assignment', 'CLASS_-_9TH_ENGLISH_WORKSHEET_03-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 9TH  ENGLISH WORKSHEET 03-02-25', '2025-02-07 05:24:20', '2025-02-07 05:24:20', 1, NULL),
(387, 'assignment', 'CLASS_-_9TH_ENGLISH_WORKSHEET_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 9TH  ENGLISH WORKSHEET 07-02-25', '2025-02-07 05:25:04', '2025-02-07 05:25:04', 1, NULL),
(390, 'assignment', 'CLASS_3RD_SST_Ch-14_Communication_WORKSHEET_07-02-251.pdf', 'practice_sheet', NULL, 'CLASS 3RD SST  Ch-14 Communication WORKSHEET 07-02-25', '2025-02-07 10:13:34', '2025-02-07 10:13:34', 1, NULL),
(391, 'assignment', 'CLASS_7TH_SST_WORKSHEET_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH SST WORKSHEET 07-02-25', '2025-02-07 10:15:56', '2025-02-07 10:15:56', 1, NULL),
(392, 'assignment', 'CLASS_3RD_COMPUTER_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD COMPUTER 07-02-25', '2025-02-07 10:19:58', '2025-02-07 10:19:58', 1, NULL),
(393, 'assignment', 'CLASS_4TH_COMPUTER_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS  4TH COMPUTER 07-02-25', '2025-02-07 10:20:54', '2025-02-07 10:20:54', 1, NULL),
(394, 'assignment', 'CLASS_5TH_SST_MAP_WORKSHEET_07-02-24.pdf', 'practice_sheet', NULL, 'CLASS 5TH SST MAP WORKSHEET 07-02-24', '2025-02-07 11:16:34', '2025-02-07 11:16:34', 1, NULL),
(395, 'assignment', 'CLASS_5TH_SCIENCE_WORKSHEET_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS 5TH SCIENCE WORKSHEET 07-02-25', '2025-02-07 12:57:06', '2025-02-07 12:57:06', 1, NULL),
(396, 'assignment', 'CLASS_-_6TH_COMPUTER_04-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 6TH COMPUTER 04-02-25', '2025-02-10 03:53:03', '2025-02-10 03:53:03', 1, NULL),
(399, 'assignment', 'CLASS_-_6TH_COMPUTER_10-02-251.pdf', 'practice_sheet', NULL, 'CLASS - 6TH COMPUTER 10-02-25', '2025-02-10 04:00:03', '2025-02-10 04:00:03', 1, NULL),
(400, 'assignment', 'CLASS_-_6TH_COMPUTER_06-02-251.pdf', 'practice_sheet', NULL, 'CLASS - 7TH COMPUTER 06-02-25', '2025-02-10 04:04:21', '2025-02-10 04:04:21', 1, NULL),
(401, 'assignment', 'CLASS_-_7TH_COMPUTER_07-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 7TH COMPUTER 07-02-25', '2025-02-10 04:06:39', '2025-02-10 04:06:39', 1, NULL),
(402, 'assignment', 'CLASS_-_8TH_COMPUTER_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 8TH COMPUTER 06-02-25', '2025-02-10 04:09:07', '2025-02-10 04:09:07', 1, NULL),
(404, 'assignment', 'CLASS_-_6TH_COMPUTER_01-02-251.pdf', 'practice_sheet', NULL, 'CLASS - 6TH GK 06-02-25', '2025-02-10 04:13:01', '2025-02-10 04:13:01', 1, NULL),
(405, 'assignment', 'CLASS_-_7TH_GK_04-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 7TH GK  04-02-25', '2025-02-10 04:35:18', '2025-02-10 04:35:18', 1, NULL),
(406, 'assignment', 'CLASS_-_7TH_GK_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 7TH GK  06-02-25', '2025-02-10 04:36:28', '2025-02-10 04:36:28', 1, NULL),
(407, 'assignment', 'CLASS_-_8TH_GK_04-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 8TH   04-02-25', '2025-02-10 04:37:40', '2025-02-10 04:37:40', 1, NULL),
(408, 'assignment', 'CLASS_-_8TH_GK_06-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 8TH GK  06-02-25', '2025-02-10 04:38:51', '2025-02-10 04:38:51', 1, NULL),
(409, 'assignment', 'CLASS_-_5TH_ENGLISH_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 5TH  ENGLISH WORKSHEET 10-02-25', '2025-02-10 11:13:21', '2025-02-10 11:13:21', 1, NULL),
(411, 'assignment', 'CLASS_-_5TH_MATHS_WORKSHEET_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 5TH  MATHS  WORKSHEET 10-02-25', '2025-02-10 11:16:02', '2025-02-10 11:16:02', 1, NULL),
(412, 'assignment', 'CLASS_3RD_MATHS_WORKSHEET_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD MATHS WORKSHEET 10-02-25', '2025-02-10 11:19:31', '2025-02-10 11:19:31', 1, NULL),
(413, 'assignment', 'CLASS_4TH_MATHS_WORKSHEET_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH MATHS WORKSHEET 10-02-25', '2025-02-10 11:19:45', '2025-02-10 11:19:45', 1, NULL),
(414, 'assignment', 'CLASS_3RD_ENGLISH_WORKSHEET_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD  ENGLISH WORKSHEET 10-02-25', '2025-02-10 11:27:59', '2025-02-10 11:27:59', 1, NULL),
(415, 'assignment', 'CLASS_-_4TH_ENGLISH_WORKSHEET_10-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 4TH ENGLISH WORKSHEET 10-02-25', '2025-02-10 11:53:03', '2025-02-10 11:53:03', 1, NULL),
(416, 'assignment', 'CLASS_-_4TH_SCIENCE_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 4TH SCIENCE WORKSHEET 11-02-25', '2025-02-11 03:48:37', '2025-02-11 03:48:37', 1, NULL),
(417, 'assignment', 'CLASS_5TH_SCIENCE_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS 5TH SCIENCE WORKSHEET 11-02-25', '2025-02-11 03:53:15', '2025-02-11 03:53:15', 1, NULL),
(418, 'assignment', 'CLASS_3RD_SST_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD SST WORKSHEET 11-02-25', '2025-02-11 03:55:36', '2025-02-11 03:55:36', 1, NULL),
(419, 'assignment', 'CLASS_5TH_SST_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS 5TH SST WORKSHEET 11-02-25', '2025-02-11 03:57:52', '2025-02-11 03:57:52', 1, NULL),
(421, 'assignment', 'CLASS_3RD_GK_WORKSHEET_11-02-251.pdf', 'practice_sheet', NULL, 'CLASS 3RD GK WORKSHEET 11-02-25', '2025-02-11 05:46:08', '2025-02-11 05:46:08', 1, NULL),
(422, 'assignment', 'CLASS_4TH_GK_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH GK WORKSHEET 11-02-25', '2025-02-11 05:49:15', '2025-02-11 05:49:15', 1, NULL),
(423, 'assignment', 'CLASS_9TH_ENGLISH_WORKSHEET_11-02-25.pdf', 'practice_sheet', NULL, 'CLASS 9TH ENGLISH WORKSHEET 11-02-25', '2025-02-11 06:02:51', '2025-02-11 06:02:51', 1, NULL),
(424, 'assignment', 'Class_5_GK_WORKSHEET_12_02_2025.pdf', 'practice_sheet', NULL, 'Class 5_GK  WORKSHEET 12.02.2025', '2025-02-12 09:33:45', '2025-02-12 09:33:45', 1, NULL),
(425, 'assignment', 'CLASS_5_HINDI_WORKSHEET_12-02-24.pdf', 'practice_sheet', NULL, 'CLASS  5 HINDI  WORKSHEET 12-02-24', '2025-02-12 09:37:34', '2025-02-12 09:37:34', 1, NULL),
(426, 'assignment', 'CLASS_4TH_GK_WORKSHEET_12-02-25.pdf', 'practice_sheet', NULL, 'CLASS 4TH GK WORKSHEET 12-02-25', '2025-02-12 12:14:43', '2025-02-12 12:14:43', 1, NULL),
(427, 'assignment', 'CLASS_5TH_WORKSHEET_12-02-25.pdf', 'practice_sheet', NULL, 'CLASS 5TH GK WORKSHEET 12-02-25', '2025-02-12 12:20:52', '2025-02-12 12:20:52', 1, NULL),
(429, 'assignment', 'CLASS_5TH_ENGLISH_WORKSHEET_13-02-251.pdf', 'practice_sheet', NULL, 'CLASS_5TH_COMPUTER_WORKSHEET_13-02-25', '2025-02-13 09:30:12', '2025-02-13 09:30:12', 1, NULL),
(431, 'assignment', 'CLASS_3RD_MATHS_WORKSHEET_13-02-25.pdf', 'practice_sheet', NULL, 'CLASS 3RD MATHS WORKSHEET 13-02-25', '2025-02-13 10:55:23', '2025-02-13 10:55:23', 1, NULL),
(432, 'assignment', 'CLASS_4TH_MARHS_WORKSHEET_13-02-251.pdf', 'practice_sheet', NULL, 'CLASS 4TH MATHS WORKSHEET 13-02-25', '2025-02-13 11:32:39', '2025-02-13 11:32:39', 1, NULL),
(433, 'assignment', 'MCQ_1_TO_10_(chapter)XII_PE_2023-24_(1).pdf', 'weekly_study_material', NULL, 'CLASS 12TH PE  ALL IN ONE', '2025-02-15 03:55:16', '2025-02-15 03:55:16', 1, NULL),
(434, 'assignment', 'Kaagaz_20250215_092849563344.pdf', 'practice_sheet', NULL, 'CLASS - 9TH ENGLISH WORKSHEET 14-02-25', '2025-02-15 04:00:39', '2025-02-15 04:00:39', 1, NULL),
(435, 'assignment', 'Kaagaz_20250215_093130559486.pdf', 'practice_sheet', NULL, 'CLASS - 11TH ENGLISH WORKSHEET 14-02-25', '2025-02-15 04:03:34', '2025-02-15 04:03:34', 1, NULL),
(436, 'assignment', 'BHASA_SETU_CLASS_6.pdf', 'weekly_study_material', NULL, 'CLASS 6TH HINDI ALL IN ONE', '2025-02-15 04:17:23', '2025-02-15 04:17:23', 1, NULL),
(437, 'assignment', 'BSetu-TBook-7_(1).pdf', 'weekly_study_material', NULL, 'CLASS 7TH HINDI ALL IN ONE', '2025-02-15 04:18:24', '2025-02-15 04:18:24', 1, NULL),
(439, 'assignment', 'CLASS_7TH_ENGLISH_CH_-_AGAINST_ALL_ODDS.pdf', 'weekly_study_material', NULL, 'CLASS 7TH ENGLISH CH - AGAINST ALL ODDS', '2025-02-15 04:25:06', '2025-02-15 04:25:06', 1, NULL),
(440, 'assignment', 'CLASS_7TH_ENGLISH_CH_-_A_GIRL_CALLED_GOLDEN_.pdf', 'weekly_study_material', NULL, 'CLASS 7TH ENGLISH CH - A GIRL CALLED GOLDEN', '2025-02-15 04:27:42', '2025-02-15 04:27:42', 1, NULL),
(441, 'assignment', 'CLASS_7TH_ENGLISH_CH_-_COLONEL.pdf', 'weekly_study_material', NULL, 'CLASS 7TH ENGLISH CH - COLONEL FAZACKERLEY', '2025-02-15 04:30:19', '2025-02-15 04:30:19', 1, NULL),
(442, 'assignment', 'CLASS_7TH_ENGLISH_CH_Festivals_of_India.pdf', 'weekly_study_material', NULL, 'CLASS 7TH ENGLISH CH Festivals of India', '2025-02-15 04:32:56', '2025-02-15 04:32:56', 1, NULL),
(443, 'assignment', 'CLASS_7TH_ENGLISH_CH_IN_THE_BAZAARS_OF_HYDERABAD_(NOTES).pdf', 'weekly_study_material', NULL, 'CLASS 7TH ENGLISH CH  IN THE BAZAARS OF HYDERABAD', '2025-02-15 04:35:04', '2025-02-15 04:35:04', 1, NULL),
(444, 'assignment', 'CLASS_-_3ED_ENGLISH_WORKSHEET_12-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 3RD ENGLISH WORKSHEET 12-02-25', '2025-02-15 14:39:18', '2025-02-15 14:39:18', 1, NULL),
(445, 'assignment', 'CLASS_-_4TH_ENGLISH_WORKSHEET_12-02-25.pdf', 'practice_sheet', NULL, 'CLASS - 4TH ENGLISH WORKSHEET 12-02-25', '2025-02-15 14:39:52', '2025-02-15 14:39:52', 1, NULL),
(446, 'assignment', 'class_3_Ch-16_Safety_rules.pdf', 'weekly_study_material', NULL, 'Safety rules', '2025-02-21 10:00:09', '2025-02-21 10:00:09', 1, NULL),
(447, 'assignment', 'class_3_Ch-16_Safety_rules1.pdf', 'weekly_study_material', NULL, 'CLASS - 3RD SST CH- 16  Safety rules', '2025-02-21 10:00:41', '2025-02-21 10:00:41', 1, NULL),
(449, 'assignment', 'Class-5_Ch-19_The_United_States.pdf', 'weekly_study_material', NULL, 'CLASS 5TH  SST CH 19', '2025-02-21 10:02:00', '2025-02-21 10:02:00', 1, NULL),
(450, 'assignment', 'Class_3_Ch-17_The_Earliest_humans.pdf', 'weekly_study_material', NULL, 'CLASS 3RD SST CH -17', '2025-02-21 10:02:32', '2025-02-21 10:02:32', 1, NULL),
(451, 'assignment', 'Lesson-4_Rational_Number_class_vii_4.pdf', 'practice_sheet', NULL, 'CLASS 7TH  MATHS REVISION  - I', '2025-02-28 08:45:13', '2025-02-28 08:45:13', 1, NULL),
(452, 'assignment', 'Lesson-6_Algebraic_equation_class_vii.pdf', 'practice_sheet', NULL, 'CLASS - 7TH MATHS REVISION - 2', '2025-02-28 08:45:55', '2025-02-28 08:45:55', 1, NULL),
(453, 'assignment', 'Compound_interest_class_vii_2.pdf', 'practice_sheet', NULL, 'CLASS  - 7TH MATHS  REVSION - 3', '2025-02-28 08:46:55', '2025-02-28 08:46:55', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL COMMENT 'User role id',
  `name` varchar(300) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(300) NOT NULL,
  `password` varchar(192) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `photo` text NOT NULL,
  `quote` varchar(200) NOT NULL,
  `created_date` date DEFAULT NULL,
  `edited_date` date DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `edited_by` datetime DEFAULT NULL,
  `sequence_no` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `role_id`, `name`, `mobile`, `email`, `password`, `status`, `photo`, `quote`, `created_date`, `edited_date`, `created_by`, `edited_by`, `sequence_no`) VALUES
(1, 1, 'SuperAdmin', '7828796979', 'superadmin@pronero.in', '1ab7bc8a726cd0f7137d190e474cdde7', 1, '', '', '0000-00-00', '2021-07-04', 1, '0000-00-00 00:00:00', 1),
(2, 2, 'Admin', '', 'marsgurukul@gmail.com', '', 1, '', '', NULL, NULL, 0, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_permission`
--

CREATE TABLE `user_permission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `add_permission` int(11) NOT NULL DEFAULT 0,
  `edit_permission` int(11) NOT NULL DEFAULT 0,
  `delete_permission` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL DEFAULT 1,
  `view_permission` int(11) NOT NULL DEFAULT 0,
  `export_permission` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admission`
--
ALTER TABLE `admission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `career`
--
ALTER TABLE `career`
  ADD PRIMARY KEY (`career_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms`
--
ALTER TABLE `cms`
  ADD PRIMARY KEY (`cms_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `current_openings`
--
ALTER TABLE `current_openings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `iqac_meetings`
--
ALTER TABLE `iqac_meetings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application`
--
ALTER TABLE `job_application`
  ADD PRIMARY KEY (`application_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message_templates`
--
ALTER TABLE `message_templates`
  ADD PRIMARY KEY (`template_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `module_group`
--
ALTER TABLE `module_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriber`
--
ALTER TABLE `subscriber`
  ADD PRIMARY KEY (`subscriber_id`);

--
-- Indexes for table `uploads`
--
ALTER TABLE `uploads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_class_category` (`class`,`category`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_permission`
--
ALTER TABLE `user_permission`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission`
--
ALTER TABLE `admission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `career`
--
ALTER TABLE `career`
  MODIFY `career_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cms`
--
ALTER TABLE `cms`
  MODIFY `cms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=190;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `config`
--
ALTER TABLE `config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=264;

--
-- AUTO_INCREMENT for table `current_openings`
--
ALTER TABLE `current_openings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iqac_meetings`
--
ALTER TABLE `iqac_meetings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_application`
--
ALTER TABLE `job_application`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_templates`
--
ALTER TABLE `message_templates`
  MODIFY `template_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `module_group`
--
ALTER TABLE `module_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subscriber`
--
ALTER TABLE `subscriber`
  MODIFY `subscriber_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `uploads`
--
ALTER TABLE `uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=455;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_permission`
--
ALTER TABLE `user_permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
