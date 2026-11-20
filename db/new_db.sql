-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 05, 2026 at 07:12 AM
-- Server version: 9.1.0
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spitechw_masrh`
--

-- --------------------------------------------------------

--
-- Table structure for table `career`
--

DROP TABLE IF EXISTS `career`;
CREATE TABLE IF NOT EXISTS `career` (
  `career_id` int NOT NULL AUTO_INCREMENT,
  `job_title` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `job_description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `posts` int DEFAULT NULL,
  `status` int NOT NULL DEFAULT '1' COMMENT '0=Inactive,1=Active',
  `salary` int NOT NULL DEFAULT '0',
  `location` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `sequence_no` int NOT NULL DEFAULT '1',
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` int DEFAULT NULL,
  `job_type` int DEFAULT '0',
  `work_mode` int DEFAULT '0',
  `hr_contact` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
  PRIMARY KEY (`career_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_master` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `module_id` int DEFAULT NULL,
  `category` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int NOT NULL DEFAULT '1',
  `edited_date` datetime NOT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_master`, `module_id`, `category`, `slug`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(1, 'subject', 25, 'Hindi', 'recent-activity', '2024-02-08 08:31:47', 1, '2024-04-25 22:52:52', 7);

-- --------------------------------------------------------

--
-- Table structure for table `cms`
--

DROP TABLE IF EXISTS `cms`;
CREATE TABLE IF NOT EXISTS `cms` (
  `cms_id` int NOT NULL AUTO_INCREMENT,
  `page_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `page_title` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `page_content` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `short_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_date` datetime NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_by` int NOT NULL,
  `edited_by` datetime DEFAULT NULL,
  `meta_keywords` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `meta_description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `meta_robots` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'index,follow',
  `sequence_no` int NOT NULL DEFAULT '1',
  `menu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`cms_id`)
) ENGINE=InnoDB AUTO_INCREMENT=199 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `cms`
--

INSERT INTO `cms` (`cms_id`, `page_name`, `page_title`, `image`, `page_content`, `short_content`, `created_date`, `edited_date`, `created_by`, `edited_by`, `meta_keywords`, `meta_description`, `meta_robots`, `sequence_no`, `menu`) VALUES
(2, 'index', 'WELCOME TO SONKAR COLLEGE', NULL, '<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>', NULL, '2017-12-01 19:16:43', '2022-06-02 12:10:07', 1, '0000-00-00 00:00:00', 'SONKAR COLLEGE', 'SONKAR COLLEGE', 'index,follow', 3, 'home'),
(26, 'contact', 'Contact Us', NULL, '', NULL, '2018-04-24 14:19:50', '2021-08-10 16:14:42', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 27, 'contact'),
(27, 'about', 'About Sonkar College', NULL, '<div class=\"row\">\r\n<div class=\"col-md-5 col-sm-12\">\r\n<div class=\"about-img\"><img alt=\"college images\" class=\"img-fluid mb-2\" src=\"https://theme.swspl.net/sonkarcollege.com-new/assets/images/college-img.jpg\"></div>\r\n</div>\r\n\r\n<div class=\"col-md-7 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2019-12-05 11:42:10', '2022-06-02 12:10:19', 1, '0000-00-00 00:00:00', 'SONKAR COLLEGE', 'SONKAR COLLEGE', 'index,follow', 28, 'home'),
(28, 'vision', 'Vision &  Mission', NULL, '<div class=\"section-title\">\r\n<h5>Our Mission</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>To provide holistic education that enhance cognitive ,emotional,physical,social and spiritual learning.</h6>\r\n </li>\r\n <li>\r\n <h6>To make students academically competence ,innovative creative ,socially aware and independent.</h6>\r\n </li>\r\n <li>\r\n <h6>To help students to broaden their vision and deepen their roots by equipping them with our unique methodology which incubate appreciation towards our culture and values.</h6>\r\n </li>\r\n <li>\r\n <h6>To provide students with modern tools as well as moral and spiritual strength needed to face challenges posed by the modern world ,thereby enabling them to evolve into socially conscious global citizens.</h6>\r\n </li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"section-title\">\r\n<h5>Our Vision</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<ul class=\"mt-3\">\r\n <li>\r\n <h6>To establish SansKar Group of school across the country ,which will be centers of excellence in knowledge and research across the various fields.</h6>\r\n </li>\r\n <li>\r\n <h6>At these institution ,students will be trained to achieve highest levels of professional and personal ability to serve humanity.</h6>\r\n </li>\r\n</ul>\r\n</div>', NULL, '2019-12-05 11:45:06', '2022-06-02 12:11:14', 1, '0000-00-00 00:00:00', 'Sanskar', 'Sanskar', 'index,follow', 29, 'home'),
(30, 'nri-corner', 'NRI Corner', NULL, '<img alt=\"\" class=\"img-responsive nri-img pull-left\" src=\"images/nri.jpg\">\r\n<p>In the present economic scenario, as an NRI there couldn’t be a better time to invest in a home or office space in India. But before making the final decision, there are some big questions to be addressed; who is the developer, what are his credentials, what about the property, location, amenities, payment terms, legalities and so on. Trimurty Public School offers rewarding investment options in Bilaspur.</p>\r\n\r\n<p>Our award-winning projects are thoughtfully and creatively designed at prime locations to suit your stature. We whole-heartedly invite you to invest in the finest homes and the smartest corporate avenues. We will be too happy to discuss your plans and help you arrive at the right investment decisions.</p>\r\n\r\n<p>Each project bears a stamp of thoughtful solutions and highest quality. The company has partnered with specialists from India and abroad working on various aspects including design, landscaping, engineering and structural strength of each of the developments. It further employs most advanced construction equipments and technologies that guarantees on time delivery like advanced jump start technology, advanced logistics and vertical transportation systems, wind tunnel engineering as also international quality construction grade steel and the highest strength M70 and M80 concrete.</p>', NULL, '2019-12-05 12:04:58', '2021-08-10 16:06:49', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 31, 'nri'),
(31, 'press-release', 'Press Release', NULL, '', NULL, '2019-12-05 12:07:57', '2021-08-10 16:06:15', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 32, 'press-release'),
(32, 'feedback', 'Feedback', NULL, '', NULL, '2019-12-05 12:08:32', '2021-08-10 16:06:04', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 33, 'feedback'),
(33, 'enquiry', 'Enquiry', NULL, '', NULL, '2019-12-05 12:08:59', '2021-08-10 16:05:52', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 34, 'enquiry'),
(34, 'privacy-policy', 'Privacy Policy', NULL, '<p>Your privacy is very important to us. Accordingly, we have developed this Policy in order for you to understand how we collect, use, communicate and disclose and make use of personal information. The following outlines our privacy policy.</p>\r\n\r\n<p>Before or at the time of collecting personal information, we will identify the purposes for which information is being collected. We will collect and use of personal information solely with the objective of fulfilling those purposes specified by us and for other compatible purposes, unless we obtain the consent of the individual concerned or as required by law.</p>\r\n\r\n<p>We will only retain personal information as long as necessary for the fulfillment of those purposes.</p>\r\n\r\n<p>We will collect personal information by lawful and fair means and, where appropriate, with the knowledge or consent of the individual concerned.</p>\r\n\r\n<p>Personal data should be relevant to the purposes for which it is to be used, and, to the extent necessary for those purposes, should be accurate, complete, and up-to-date.</p>\r\n\r\n<p>We will protect personal information by reasonable security safeguards against loss or theft, as well as unauthorized access, disclosure, copying, use or modification.</p>\r\n\r\n<p>We will make readily available to customers information about our policies and practices relating to the management of personal information.</p>\r\n\r\n<p>We are committed to conducting our business in accordance with these principles in order to ensure that the confidentiality of personal information is protected and maintained. Any claim relating to Trimurty Public School&#39; web site shall be governed by the laws of the State of Chhattisgarh without regard to its conflict of law provisions.</p>\r\n\r\n<p>General Terms and Conditions applicable to Use of a Web Site.</p>', NULL, '2019-12-05 12:18:29', '2021-08-10 16:05:06', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 35, 'privacy'),
(35, 'disclaimer', 'Disclaimer & Limitations', NULL, '<h3 class=\"green\">Disclaimer :</h3>\r\n\r\n<p>The materials on Trimurty Public School&#39; website are provided \"as is\". Trimurty Public School makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties, including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights. Further, Homes Planner does not warrant or make any representations concerning the accuracy, likely results, or reliability of the use of the materials on its Internet website or otherwise relating to such materials or on any sites linked to this site.</p>\r\n\r\n<h3 class=\"green\">Limitations :</h3>\r\n\r\n<p>In no event shall Trimurty Public School or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption,) arising out of the use or inability to use the materials on Trimurty Public Schoolr&#39; Internet site, even if Homes Planner or a Homes Planner authorized representative has been notified orally or in writing of the possibility of such damage. Because some jurisdictions do not allow limitations on implied warranties, or limitations of liability for consequential or incidental damages, these limitations may not apply to you.</p>\r\n\r\n<p>The materials appearing on Trimurty Public School&#39; website could include technical, typographical, or photographic errors. Trimurty Public School does not warrant that any of the materials on its website are accurate, complete, or current. Trimurty Public School may make changes to the materials contained on its website at any time without notice. Trimurty Public School does not, however, make any commitment to update the materials.</p>\r\n\r\n<p>Trimurty Public School has not reviewed all of the sites linked to its Internet website and is not responsible for the contents of any such linked site. The inclusion of any link does not imply endorsement by Homes Planner of the site. Use of any such linked website is at the user&#39;s own risk.</p>', NULL, '2019-12-05 12:21:50', '2021-08-10 16:03:41', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 36, 'disclaimer'),
(36, 'terms-conditions', 'Terms & Conditions', NULL, '<p>By accessing this website, you are agreeing to be bound by these website Terms and Conditions of Use, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws. If you do not agree with any of these terms, you are prohibited from using or accessing this site. The materials contained in this website are protected by applicable copyright and trade mark law.</p>\r\n\r\n<p>Permission is granted to temporarily download one copy of the materials (information or software) on Trimurty Public School&#39; website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:</p>\r\n\r\n<p>Modify or copy the materials.</p>\r\n\r\n<p>Use the materials for any commercial purpose, or for any public display (commercial or non-commercial).</p>\r\n\r\n<p>Attempt to decompile or reverse engineer any software contained on Trimurty Public School&#39; website.</p>\r\n\r\n<p>Remove any copyright or other proprietary notations from the materials; or</p>\r\n\r\n<p>Transfer the materials to another person or \"mirror\" the materials on any other server.</p>\r\n\r\n<p>This license shall automatically terminate if you violate any of these restrictions and may be terminated by Trimurty Public School at any time. Upon terminating your viewing of these materials or upon the termination of this license, you must destroy any downloaded materials in your possession whether in electronic or printed format.</p>\r\n\r\n<p>Trimurty Public School may revise these terms of use for its website at any time without notice. By using this website you are agreeing to be bound by the then current version of these Terms and Conditions of Use.</p>', NULL, '2019-12-05 12:22:55', '2021-08-10 16:03:27', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 37, 'terms-conditions'),
(37, 'career', 'Career', NULL, '', NULL, '2021-07-17 05:58:18', '2021-08-10 16:02:57', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 38, 'career'),
(38, 'reviews', 'Reviews', NULL, '', NULL, '2021-07-17 06:08:17', '2021-08-05 11:44:26', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 39, 'reviews'),
(40, 'founder-desk', 'Founder Desk', NULL, '<div class=\"col-md-8 col-12\">\r\n<div class=\"teacher_details_info\">\r\n<div class=\"about_teacher\">\r\n<p><strong>WELCOME TO Trimurty Public School</strong></p>\r\n\r\n<p><strong>My Dear Parents & Students,</strong></p>\r\n\r\n<p><strong>Trimurty Public School</strong> is established with an objective to provide quality education to the children of underprivileged section of the society ensuring integrated developement.<br>\r\n<br>\r\nWe are pledge to enable them to discover their latent talents by providing a wide range of academic, social cultural and recreational activities.<br>\r\n<br>\r\nWe would help them to develop intellectual toughness and strong character thereby moulding them to be leaders of tomorrow. Our Aim is to provide a high standard platform to educate themselves in the best available educational environment and facilities.</p>\r\n</div>\r\n\r\n<div class=\"name_designation pull-right\">\r\n<h4>Shri. RAJESH TRIVEDI</h4>\r\n\r\n<h6 class=\"text-right\">(Director)</h6>\r\n</div>\r\n</div>\r\n</div>', NULL, '2021-08-10 15:59:57', '2021-08-10 16:17:47', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'about'),
(42, 'curriculum', 'Curriculum', NULL, '<h3>MATHS GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   PHYSICS</h6>\r\n\r\n<h6>3.   CHEMISTRY</h6>\r\n\r\n<h6>4.   MATHEMATICS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>\r\n<br>\r\n<h3>BIOLOGY GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   PHYSICS</h6>\r\n\r\n<h6>3.   CHEMISTRY</h6>\r\n\r\n<h6>4.   MATHEMATICS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>\r\n<br>\r\n<h3>COMMERCE GROUP (XI & XII)</h3>\r\n\r\n<h6>1.   ENGLISH</h6>\r\n\r\n<h6>2.   ECONOMICS</h6>\r\n\r\n<h6>3.   BUSINESS STUDIES</h6>\r\n\r\n<h6>4.   ACCOUNTS</h6>\r\n\r\n<h6>5.   HINDI / COMPUTER SCIENCE(I.P)</h6>', NULL, '2021-08-10 16:01:37', '2021-08-10 16:18:57', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'academics'),
(43, 'rules-regulations', 'Rules Regulations', NULL, '<ul class=\"styled-list-one\">\r\n <li>No leave is granted without the orders of parents and their applications submitted to school with reasonable grounds.</li>\r\n <li>Regular absence without leave or unexplained reasons of absence for more than 10 consecutive working days makes the student liable to have their names struck off from the rolls. Re-admission will only be given on payment of fresh admission fee, without any authorities, discretion.</li>\r\n <li>A student whose name has been struck off for absence without leave and who has been habitually late or persistently careless or indiscipline may not be re-admitted in the school.</li>\r\n <li>The student coming after serious sickness or infectious or contagious disease must bring the fitness certificate by a Registered/Authorized Doctor to legalize the school for allowing attendance.</li>\r\n <li>Parents have to give notice for withdrawal of their ward otherwise one month’s fees in lieu of notice will be charged.</li>\r\n <li>The students have to fill up the form of T.C. for their withdrawal and submit before 11 April in the new session; otherwise the fee will be charged of the remaining months, they submit of application form. Those who have submitted the application for withdrawal before 11 April of the session and have failed to take the T.C. for any reason they will be given T.C. without charge of fees up to any month of the session because one student has been admitted in his place.</li>\r\n</ul>', NULL, '2021-08-10 16:08:30', '2021-08-10 16:23:32', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 1, 'academics'),
(45, 'admission-procedure', 'Admission Procedure', NULL, '', NULL, '2021-08-10 16:10:21', '2021-08-10 16:10:21', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(46, 'fee-structure', 'Fee Structure', NULL, '', NULL, '2021-08-10 16:11:24', '2021-08-10 16:11:24', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(47, 'co-scholastic-areas', 'Co Scholastic Areas', NULL, '<div class=\"col-12\">\r\n<div class=\"about_us_text\">\r\n<p>For practical life and behavioral projection of personality the following skills are assessed and graded:-</p>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/areas-of-skills.png\">\r\n<p>The above qualities can be assessed by the student&#39;s day behavioural culture. The above skills reflect the behaviour of individual student being observed by teacher. The grading will also be given accordingly dependent on student&#39;s practiced ability and dexterity. Debate, Extempore, Seminar, Science, Rangoli, Computer, Quiz programming, Essay Writing, Elocution, Guest lecture, Mono Acting are the field of assessment.</p>\r\n\r\n<p>Skill is ability to improve something well to very well. This virtue improves the quality of work day by day. This teaches us-\"There is no best which can not be bettered”. A man with skill keeps improving to reach the height of glory and becomes a man of history by creating something new. Our children must be encouraged their skill and improve them.</p>\r\n</div>\r\n</div>', NULL, '2021-08-10 16:12:14', '2021-08-10 16:21:32', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(48, 'value-based-education', 'Value Based Education', NULL, '<div class=\"col-12\">\r\n<div class=\"about_us_text\">\"<strong>Religions are reality in India. The Indian state is secular but society is religious. There is no contradiction between the two. Religion texts like Quran;  Gita, Upanishads, Bible and Zend-Avesta constitute a huge ocean of universal values. If children learn these in different classes, they will develop respect for religions other than their own.</strong>\".\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">A dozen of divine decencies being decorated in C.A.R.E.</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Self-Control to attain self-esteem.</li>\r\n <li>Self-Discipline for self-reliance.</li>\r\n <li>Problem solving skills for leadership qualities.</li>\r\n <li>Divine virtues for universality in behaviour.</li>\r\n <li>Moral education to overtake materialism.</li>\r\n <li>Spirituality in occupation for contented career.</li>\r\n <li>Global mind to shape honourable-world citizen.</li>\r\n <li>Value based religions for amiable co-existence.</li>\r\n <li>Enlightened vision to love all the beings.</li>\r\n <li>Selfless support for being kind to all.</li>\r\n <li>Making true to self for being noble to everyone.</li>\r\n <li>Develop tolerance to attain no-violence.</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">Fostering seven superiorities of worldly gains by C.A.R.E.</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Shaping our student&#39;s creativity into national productivity.</li>\r\n <li>Diverting their outlook towards poverty into dignity of labour.</li>\r\n <li>Changing their bagging & borrowing habits into energetic occupation or employment.</li>\r\n <li>Modifying their day-to-day behaviour into ethical etiquettes.</li>\r\n <li>Promotion their mode of friendship into world-fraternity.</li>\r\n <li>Ameliorating their aggressive outlook into compassionate response.</li>\r\n <li>Reversing their corrupt practices towards their honest commitments.</li>\r\n</ul>\r\n</div>\r\n</div>\r\n \r\n\r\n<h3>VALUE-BASED EDUCATION DEPENDS ON THE FOLLOWING <span>CO-SCHOLASTIC AREAS</span></h3>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/value-based-education.png\"><br>\r\n \r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\">The basic requirements of value based education are:</h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Firm foundation must be laid in early childhood.</li>\r\n <li>Early childhood requires utmost training and care.</li>\r\n <li>Teach your children oneness of God.</li>\r\n <li>Parents to make their children religious in optimistic sense.</li>\r\n <li>The responsibility of children&#39;s education is of whole community.</li>\r\n <li>There must be spiritual approach in moral education.</li>\r\n <li>The education on universal and human values.</li>\r\n <li>Balance between one&#39;s own cultural heritage and universal values.</li>\r\n <li>There must be proper analysis of true education.</li>\r\n <li>Education must help both individual and social growth</li>\r\n <li>Cultivate positive attitude in thinking.</li>\r\n <li>Ability to show respect to elders and equals.</li>\r\n <li>Sense of cooperation to every person.</li>\r\n <li>Ability to judge other&#39;s problems must be inculcated.</li>\r\n <li>Ability to supress negative thinking must be created.</li>\r\n <li>Ability to be sympathetic to all.</li>\r\n <li>Must be ready and volunteer to solve other&#39;s problems.</li>\r\n <li>There must be healthy outburst of emotions.</li>\r\n <li>Broad mindednedd in the need of time is prime importance</li>\r\n <li>Ability to understand all the religions in real sense which leads to humanism.</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\"><img alt=\"Value Based Education\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/vbe1.jpg\" xss=removed> <img alt=\"Value Based Education\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/vbe2.jpg\"></div>\r\n</div>\r\n\r\n<p>Such education enriches the ethical, moral and human values of the life and enlightens the personality of children to grow as great persons. The following fields of education have to be developed for values based education:-</p>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Spiritual discourses</li>\r\n <li>Moral science courses</li>\r\n <li>Classes of yogic exercise</li>\r\n <li>Meditation classes</li>\r\n</ul>\r\n</div>\r\n</div>', NULL, '2021-08-10 16:13:00', '2021-08-10 16:24:35', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(49, 'celebrations', 'Celebrations', NULL, '', NULL, '2021-08-10 16:13:25', '2021-08-10 16:13:25', 1, NULL, 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(50, 'yoga-mediations', 'Yoga Mediations', NULL, '<p><b>YOGA</b> will form the part of training at <b>C.A.R.E.</b></p>\r\n\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-8\">\r\n<ul class=\"styled-list-one\">\r\n <li>To relax and focus the mind on breathing steadily and rhythmically.</li>\r\n <li>To achieve mental and physical balance in relaxation.</li>\r\n <li>To achieve spiritual peace overcoming the fears, worries, anger and lust.</li>\r\n <li>To improve concentration and registration of mind for the health of gaining education smoothly</li>\r\n <li>Lets you learn as to how to avoid disturbance of mind and thinking hay-wire.</li>\r\n</ul>\r\n\r\n<p><b>\"Meditation</b> is the natural process of withdrawing attention from environmental, physical and mental processes and consciously directing it inward to a chosen focus of attention.</p>\r\n\r\n<div class=\"row\">\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\"><u>Regular Personal Benefits of Meditation</u></h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Stress reduction.</li>\r\n <li>Strengthening of body&#39;s immune system.</li>\r\n <li>Slowing of biological aging factors.</li>\r\n <li>Cultivate cheerfulness and optimism.</li>\r\n <li>More orderly and scientific thinking.</li>\r\n <li>Regain Natural Breathing Rhythm</li>\r\n</ul>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-6\">\r\n<h6 class=\"orange\"><u>Authentic Spiritual Growth from Meditation</u></h6>\r\n\r\n<ul class=\"styled-list-one\">\r\n <li>Improvement in Power of Concentration.</li>\r\n <li>Feel happy and peaceful.</li>\r\n <li>Mental calmness is experienced.</li>\r\n <li>Makes a man sympathetic organ of society</li>\r\n <li>Increase tremendous tolerance as a lesson to others</li>\r\n <li>Realisation of your true self and your constant relationship with Infinite.</li>\r\n <li>Maintains pleasant Emotional Balance</li>\r\n</ul>\r\n</div>\r\n</div>\r\n</div>\r\n\r\n<div class=\"col-12 col-md-4\"><img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/yoga.jpg\"><br>\r\n<br>\r\n<img alt=\"\" class=\"img-responsive center-block\" src=\"http://carebsp.co.in/assets-site/images/yoga1.jpg\"><br>\r\n </div>\r\n \r\n\r\n<p>The students, by and large, choose a nutritious diet to maintain healthy lifestyle. By meditation they adhere to wholesome routines of activities and rest. Spiritually they feel fulfilled and their actions become quite constructive for whole world and all Human Beings. Their smiles spead fragnance of affection in realm of fraternity and reduce stress of repulsion and hatred. This is a social requirement worldwide.</p>\r\n</div>\r\n<br>\r\n ', NULL, '2021-08-10 16:13:57', '2021-08-10 16:26:20', 1, '0000-00-00 00:00:00', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'Trimurty Public School,CBSE School, Best CBSE School In Bilaspur,Best CBSE School In Chhattishgarh', 'index,follow', 1, 'academics'),
(52, 'courses', 'Courses', NULL, '', NULL, '2021-11-24 12:04:54', '2021-11-24 12:05:12', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'academics'),
(53, 'facility-details', 'Sonkar College', NULL, '', NULL, '2021-11-24 12:18:31', '2021-11-24 12:18:31', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'facilities'),
(54, 'admission-form', 'Admission-Form', NULL, '', NULL, '2021-11-24 12:42:11', '2021-11-24 12:42:11', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'admission'),
(55, 'blog-details', 'Sonkar College', NULL, '', NULL, '2021-11-24 16:44:51', '2021-11-24 16:44:51', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'more'),
(56, 'blog', 'Sonkar College', NULL, '', NULL, '2021-11-24 16:54:24', '2021-11-24 16:54:24', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'more'),
(58, 'downloads', 'Sonkar College', NULL, '', NULL, '2021-11-24 17:12:52', '2021-11-24 17:12:52', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'more'),
(59, 'chairmans-message', 'Chairman\'s Message', NULL, '<div class=\"row\">\r\n<div class=\"col-md-5 col-sm-12\">\r\n<div class=\"about-img\"><img alt=\"college images\" class=\"img-fluid mb-2\" src=\"https://theme.swspl.net/sonkarcollege.com-new/assets/images/college-img.jpg\"></div>\r\n</div>\r\n\r\n<div class=\"col-md-7 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2021-12-14 03:53:48', '2021-12-14 03:55:29', 1, '0000-00-00 00:00:00', 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'about'),
(61, 'vission-mission', 'Vision & Mission', NULL, '<div class=\"row\">\r\n<div class=\"col-md-12 col-sm-12\">\r\n<p class=\"card-text\">Sonkar College is one of the prestigious institute for education located at Mungeli, Chhattisgarh. It was established in 2015. Sonkar College is managed by Revti Devi Sonkar Education and Charitable Society.</p>\r\n\r\n<p class=\"card-text\">According to Santulal Sonkar head of the college, sports and extracurricular activities are as important as education. We are offering many facilities for students overall growth like sports, hostel facility, industrial visit, T.V room etc.</p>\r\n</div>\r\n</div>', NULL, '2021-12-14 04:03:51', '2021-12-14 04:03:51', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, 'about'),
(62, 'faculty', 'Faculty', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Faculty</h5>\r\n</div>\r\n\r\n<div class=\"about-cont vision-mission\">\r\n<h6 class=\"mt-3\">Coming Soon</h6>\r\n</div>\r\n</div>', NULL, '2021-12-14 05:14:02', '2022-06-02 15:33:45', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'academic'),
(63, 'notification', 'Notifications', NULL, '', NULL, '2021-12-14 10:45:41', '2021-12-14 10:45:41', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(64, 'academic-calendar', 'Academic-Calendar', NULL, '', NULL, '2021-12-14 11:18:14', '2021-12-14 11:18:14', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(65, 'admission-notification', 'Admission Notification', NULL, '', NULL, '2021-12-15 01:55:07', '2021-12-15 01:55:07', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(66, 'sports-department', 'Sports Department', NULL, '', NULL, '2021-12-15 02:25:39', '2021-12-15 02:25:39', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(67, 'alumni', 'Alumni - Sonkar College', NULL, '', NULL, '2021-12-15 02:47:37', '2021-12-15 02:47:37', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(68, 'recognition', 'Recognition', NULL, '', NULL, '2021-12-15 12:00:02', '2021-12-15 12:00:02', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(69, 'admission', 'Admission', NULL, '', NULL, '2021-12-15 12:24:16', '2021-12-15 12:24:16', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(70, 'meritlist', 'Merit List', NULL, '', NULL, '2021-12-16 01:54:50', '2021-12-16 01:54:50', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
(71, 'college-ssr', 'College SSR', NULL, '', NULL, '2021-12-16 02:21:05', '2021-12-16 02:21:05', 1, NULL, 'Sonkar College', 'Sonkar College', 'index,follow', 1, ''),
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
(92, 'principal-message', 'Principal-Message', 'h4.jpg', '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Principal&#39;s Message</b></h5>\r\n \r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Dear Students & Parents,</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Welcome to Gurukul International School—where timeless Indian values meet future-focused education.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">At Gurukul, we believe education is not merely about academic achievement; it is about shaping competent, compassionate, confident, and responsible individuals who are prepared to lead with purpose in a rapidly changing world.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Every child is unique. Guided by the philosophy of Multiple Intelligences, we nurture individual strengths and create opportunities for every learner to excel in academics, innovation, leadership, sports, arts, and life. Our goal is not to produce successful students alone, but capable human beings with character, creativity, and courage.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">The future demands more than knowledge. It requires critical thinking, creativity, collaboration, communication, adaptability, digital fluency, entrepreneurship, and ethical leadership. Through experiential learning, technology integration, research, design thinking, and real-world problem-solving, we prepare our students to embrace the opportunities and challenges of the AI-driven world.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Equally important are the values and life skills that define true success. We cultivate resilience, emotional intelligence, integrity, empathy, discipline, financial awareness, environmental responsibility, and lifelong learning—qualities that empower students to excel professionally while contributing meaningfully to society.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Rooted in India&#39;s rich cultural heritage and inspired by the spirit of \"Vasudhaiva Kutumbakam\", we instill respect, humility, patriotism, compassion, and social responsibility. Our students grow as proud Indians with a global outlook, ready to make a positive impact wherever they go.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">At Gurukul International School, learning extends beyond classrooms. Through academics, sports, performing arts, innovation, leadership, community service, and global exposure, we nurture well-rounded individuals who are intellectually curious, emotionally strong, physically fit, and morally grounded.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Our vision is clear—to develop future-ready global citizens with Indian values who do not merely adapt to change but lead it with wisdom, innovation, and integrity.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Together with our dedicated educators and supportive parents, we are committed to creating an environment where every child is inspired to Dream Boldly. Learn Continuously. Lead Responsibly. Serve Selflessly.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">I warmly invite you to become a part of the Gurukul family as we empower young minds to shape a brighter future for themselves, our nation, and the world.</b></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">With warm regards,</b></p>\r\n \r\n\r\n<p dir=\"ltr\"><strong>Mr. Pushpendra Kumar Rana (Principal)</strong></p>\r\n\r\n<p dir=\"ltr\"><b id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">\"Empowering Minds • Building Character • Inspiring Excellence • Creating Future-Ready Global Citizens with Indian Values.\"</b></p>\r\n</div>\r\n</div>', '<p dir=\"ltr\"> </p>\r\n\r\n<p id=\"docs-internal-guid-68fb5fe8-7fff-c659-ea8b-6d76286c4ddb\">Mr. Pushpendra Kumar Rana  Gurukul International School</p>\r\n\r\n<p> </p>', '2022-06-02 12:43:40', '2026-07-14 11:07:24', 1, '0000-00-00 00:00:00', 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'message');
INSERT INTO `cms` (`cms_id`, `page_name`, `page_title`, `image`, `page_content`, `short_content`, `created_date`, `edited_date`, `created_by`, `edited_by`, `meta_keywords`, `meta_description`, `meta_robots`, `sequence_no`, `menu`) VALUES
(93, 'teachers', 'Teachers', NULL, '', NULL, '2022-06-02 12:46:11', '2022-06-02 12:46:11', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'messa'),
(94, 'procedure', 'Procedure', NULL, '<div class=\"col-lg-12\">\r\n<div class=\"section-title\">\r\n<h5>Procedure</h5>\r\n</div>\r\n\r\n<div class=\"about-cont\">\r\n<p class=\"mb-3\">Interested students can go the internet to our website and apply for the admission online or visit to school for admission offline or reserve their admission seats through mail or phone call to the principal or to our ofiice.STGIS also provide the scholarship provision to the students qualified in scholarship would take an admission with 100% discounts. Admission is open for all and will be based on entrance exam test and interview. The age of admission into nursery is 3years,children above 3 to 4 year are admitted to L.K.G usually students will not admitted in std.X and XII.those who are desire to enroll for the first time in nursery or K.G classes are requested to produced valid documents to verify the correct date of birth. Students seeking admission from class 1 onwards are required to produce T.C and progress card from the school he/she admitted last year. Fresh students should submit Xerox copy of birth certificate. Parents also will be interviewed for their understanding of the type of education offered in thr school and to see their ability to co-operate in it. Every child for admission must be introduced in person to the principal by the parents or guardians.</p>\r\n</div>\r\n</div>', NULL, '2022-06-02 12:57:11', '2022-06-02 12:57:11', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, 'admission'),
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
(131, 'chairman', 'Chairman', '', 'iiii', '<div class=\"team-icons\">\r\n<p class=\"team-title text-danger\">hii</p>\r\n</div>', '2023-07-31 11:09:47', '2024-01-27 10:06:37', 1, '0000-00-00 00:00:00', 'dlscollege', 'dlscollege', 'index,follow', 1, ''),
(132, 'princpal', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:11:12', '2023-07-31 11:11:12', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(133, 'affiliations-recognitions', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:11:26', '2023-07-31 11:11:26', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(134, 'student-achievement', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:12:07', '2023-07-31 11:12:07', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(135, 'faculties', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:13:02', '2023-07-31 11:13:02', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(136, 'college', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:13:16', '2023-07-31 11:13:16', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(137, 'english.', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:21:47', '2023-07-31 11:21:47', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(138, 'geography', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:21:58', '2023-07-31 11:21:58', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(139, 'hindi', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:22:08', '2023-07-31 11:22:08', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(140, 'history', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:22:22', '2023-07-31 11:22:22', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(141, 'sociology', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:22:31', '2023-07-31 11:22:31', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(142, 'political-science', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:22:42', '2023-07-31 11:22:42', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(143, 'mandatory-disclosures', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:22:54', '2023-07-31 11:22:54', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(144, 'computer-science', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:23:06', '2023-07-31 11:23:06', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(145, 'commerce', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:23:16', '2023-07-31 11:23:16', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(146, 'master-of-social-work', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:23:29', '2023-07-31 11:23:29', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(147, 'yoga', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:23:40', '2023-07-31 11:23:40', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(148, 'physics', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:23:54', '2023-07-31 11:23:54', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(149, 'chemistry', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:04', '2023-07-31 11:24:04', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(150, 'microbiology', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:19', '2023-07-31 11:24:19', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(151, 'zoology', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:28', '2023-07-31 11:24:28', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(152, 'botany', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:37', '2023-07-31 11:24:37', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(153, 'biotechnology', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:50', '2023-07-31 11:24:50', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(154, 'mathematics', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:24:59', '2023-07-31 11:24:59', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(155, 'academic-calender', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:38:03', '2023-07-31 11:38:03', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(156, 'admission-guideline', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:38:31', '2023-07-31 11:38:31', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(157, 'code-of-conduct', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:39:26', '2023-07-31 11:39:26', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(158, 'merit-list', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:40:13', '2023-07-31 11:40:13', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(159, 'sports', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:41:40', '2023-07-31 11:41:40', 1, NULL, 'Sanskar The Gurukul', 'Sanskar The Gurukul', 'index,follow', 1, ''),
(163, 'non-teaching-staff', 'non-teaching-staff', NULL, '', NULL, '2023-07-31 11:45:11', '2024-01-11 09:17:02', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(164, 'admission-cell', 'Sanskar The Gurukul', NULL, '', NULL, '2023-07-31 11:45:51', '2024-01-11 09:16:38', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(165, 'iqac', 'iqac', NULL, '', NULL, '2024-01-06 11:30:10', '2024-01-11 09:16:29', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(166, 'admission-open', 'admission-open', NULL, '', NULL, '2024-01-11 08:24:03', '2024-01-11 09:16:17', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(167, 'admission-form', 'admission-form', NULL, '', NULL, '2024-01-11 08:28:33', '2024-01-11 09:16:09', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(168, 'fee-structure', 'fee-structure', NULL, '', NULL, '2024-01-11 08:31:06', '2024-01-11 09:15:55', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(169, 'merit', 'Merit List', NULL, '<ul>\r\n <li> </li>\r\n</ul>', NULL, '2024-01-11 08:38:22', '2024-01-11 09:15:47', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(171, 'naac', 'naac', NULL, '', NULL, '2024-01-11 08:43:38', '2024-01-11 09:15:28', 1, '0000-00-00 00:00:00', 'DLS PG College', 'DLS PG College', 'index,follow', 1, ''),
(173, 'about-college', 'About College', 'dls-logo.png', 'Lorem Ipsum', NULL, '2024-01-19 03:01:59', '2024-01-19 03:02:51', 1, '0000-00-00 00:00:00', 'lorem ipsum', 'lorem ipsum', 'index,follow', 1, ''),
(178, 'department', 'Department', '', '', '', '2024-02-08 14:50:08', '2024-02-08 14:50:08', 1, NULL, 'sasasa', 'sasasa', 'index,follow', 1, ''),
(179, 'tc', 'TC', '', '', '', '2024-04-25 08:32:36', '2024-04-25 08:32:36', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(180, 'online-admission', 'Online-Admission', '', '', '', '2024-04-25 09:28:13', '2024-04-25 09:28:13', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(182, 'director', 'Director', '', '', '', '2024-04-25 09:59:44', '2024-04-25 09:59:44', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(183, 'achievements', 'Achievements', '', '', '', '2024-04-25 10:00:34', '2024-04-25 10:00:34', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(184, 'academic-staff', 'Academic-staff', '', '', '', '2024-04-25 10:01:45', '2024-04-25 12:56:23', 7, '0000-00-00 00:00:00', 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(185, 'campus', 'Campus', '', '', '', '2024-04-25 10:02:18', '2024-04-25 10:02:18', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(186, 'smart-class', 'Smart-Class', '', '', '', '2024-04-25 10:02:54', '2024-04-25 10:02:54', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(187, 'admission-policy', 'Admission-Policy', '', '', '', '2024-04-25 10:03:26', '2024-04-25 10:03:26', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(188, 'fees', 'Fees', '', '', '', '2024-04-25 10:03:57', '2024-04-25 10:03:57', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(189, 'mess-fees', 'Mess-Fees', '', '', '', '2024-04-25 10:04:29', '2024-04-25 10:04:29', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(190, 'gallery', 'Gallery', '', '', '', '2024-04-25 10:07:51', '2024-04-25 10:07:51', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(191, 'location', 'Location', '', '', '', '2024-04-25 10:09:48', '2024-04-25 10:09:48', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(192, 'smart-classroom', 'Smart-Classroom', '', '', '', '2024-04-25 12:51:15', '2024-04-25 12:51:15', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(193, 'labs', 'Labs', '', '', '', '2024-04-25 12:51:37', '2024-04-25 12:51:37', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(194, 'transport', 'Transport', '', '', '', '2024-04-25 12:52:40', '2024-04-25 12:52:40', 7, NULL, 'marsgurukul', 'marsgurukul', 'index,follow', 1, ''),
(195, 'student-zone', 'student zone', '', '', '', '2025-12-27 08:04:48', '2025-12-27 08:04:48', 7, NULL, 'Site Name', 'Site Name', 'index,follow', 1, ''),
(196, 'about-us', 'About Us', '', '', '', '2026-07-16 13:53:37', '2026-07-16 13:53:37', 7, NULL, 'Site Name', 'Site Name', 'index,follow', 1, ''),
(197, 'admin-message', 'Admin Message', NULL, '<p><strong>Dear Parents, Students and Well-Wishers,</strong></p><p>It gives me immense pleasure to welcome you all to the vibrant learning community of <strong>GURUKUL INTERNATIONAL SCHOOL</strong>.</p><p>At GURUKUL INTERNATIONAL SCHOOL, we believe that education is not merely about academic excellence, but about nurturing character, instilling values, and empowering young minds to face the challenges of a dynamic world with confidence and integrity.</p><p>Our mission is to create a safe, supportive, and stimulating environment where every child is encouraged to explore their potential, develop critical thinking, and grow into a responsible and compassionate global citizen. We are committed to providing a balanced blend of scholastic and co-scholastic activities that foster holistic development.</p><p>The success of our students is a result of the dedicated efforts of our highly qualified and passionate teachers, the unwavering support of our parents, and the enthusiasm of our students themselves. Together, we strive to uphold the highest standards of discipline, innovation, and inclusivity.</p><p>We are continuously upgrading our infrastructure, pedagogy, and technology to meet the evolving needs of 21st-century education, while staying deeply rooted in our cultural values and traditions.</p><p>I invite you to be a part of this wonderful journey of learning and growth. Let us together build a future that is bright, promising, and full of opportunities for our children.</p><p>With warm regards,</p><p><strong>Vipin Gupta</strong><br>(Administrator)</p><p><em>* Learn Grow Succeed * &nbsp; * Building Bright Futures * &nbsp; * Empowering Young Minds * &nbsp; * Shaping The Future * &nbsp; * Education With Values * &nbsp; * Learning Beyond Classrooms *</em></p>', '', '2026-10-27 17:51:33', '2026-10-27 17:51:33', 1, NULL, NULL, NULL, 'index,follow', 1, 'message'),
(198, 'blog', 'blog', '', '', '', '2026-11-04 10:53:06', '2026-11-04 10:53:06', 7, NULL, 'Gurukul International School', 'Gurukul International School', 'index,follow', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `post_id` int NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `web_user_id` int NOT NULL COMMENT 'pk of web user table',
  `created_date` datetime NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_by` int NOT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`comment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

DROP TABLE IF EXISTS `config`;
CREATE TABLE IF NOT EXISTS `config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `config`
--

INSERT INTO `config` (`id`, `name`, `value`) VALUES
(1, 'site_name', 'Gurukul International School'),
(2, 'site_url', 'https://marsgurukul.com/'),
(3, 'site_email', 'info@digitechno.in'),
(7, 'date_format', NULL),
(8, 'site_logo', 'gurukul_logo1.jpg'),
(9, 'site_favicon', 'logo1.png'),
(10, 'google_analytics_code', ''),
(11, 'prospectus', 'CifUnsigned_24_01_12_(1)1.pdf'),
(21, 'siteAsset', 'assets-site'),
(29, 'facebook', 'https://www.facebook.com/'),
(30, 'twitter', NULL),
(31, 'instagram', NULL),
(32, 'linkedin', NULL),
(33, 'youtube', 'Youtube'),
(38, 'record_limit', NULL),
(45, 'site_contact', '07999946120'),
(46, 'site_address', 'Address'),
(50, 'site_theme', 'theme1'),
(51, 'datetime_format', NULL),
(52, 'logo_height', '120'),
(53, 'logo_width', '545'),
(54, 'copyright_text', '@copyright'),
(57, 'google_map', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3701.9613965130698!2d81.96507711403304!3d21.897562262928624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a286ee195555555%3A0x257d458504bc612a!2sTrimurty%20Public%20School!5e0!3m2!1sen!2sin!4v1628143646091!5m2!1sen!2sin'),
(65, 'facebook_posts_iframe', 'Facebook Posts iframe'),
(66, 'certified_teachers', '77'),
(67, 'acres_campus', '123'),
(68, 'satisfied_parents', '10'),
(69, 'syllabus_link', ''),
(70, 'results_link', ''),
(71, 'mess_fees', 'Gurukul_Mess_Fee_No_Watermark.pdf'),
(72, 'fees_structure', 'Fee_Sturture_R2.pdf'),
(73, 'academic_calendar', 'Gurukul-Calendar_(1)1.pdf'),
(74, 'cbsc_mandatory_disclosure', 'Invoice-108345_(1).pdf'),
(75, 'popup_active', ''),
(76, 'popup_image', ''),
(77, 'affilation_no', '3330060'),
(78, 'school_tagline', 'A Day Boarding, Co-Educational, English Medium School Affiliated to CBSE, New Delhi');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
CREATE TABLE IF NOT EXISTS `contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `department` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `designation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `qualification` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `title` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `subject` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `staff_section` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `department`, `designation`, `qualification`, `name`, `photo`, `title`, `mobile`, `edited_date`, `created_date`, `created_by`, `edited_by`, `message`, `subject`, `staff_section`) VALUES
(4, '0', 'president', '', 'Rajesh Agrawal', 'rajesh.jpg', 'Mr', '', '2024-04-25 21:51:22', '2024-01-13 10:15:40', 1, 7, 'Dear Students, Parents, and Guardians, Welcome to Gurukul International School, where we are dedicated to nurturing young minds and fostering a passion for lifelong learning. At Gurukul, we believe that education goes beyond textbooks and examinations. It is about instilling values, fostering creativity, and empowering students to become compassionate global citizens. Our holistic approach to education emphasizes not only academic excellence but also the development of character, leadership skills, and a sense of responsibility towards society. As the Director of Gurukul International School, it is my privilege to witness the growth and achievements of our students. I am proud of the vibrant learning environment we have created, where each student is en couraged to explore their interests, express their ideas, and pursue their dreams.', NULL, NULL),
(5, 'english', 'principal', 'test', 'test', 'dls-logo.png', 'Mrs', 'test', '2026-07-16 14:13:42', '2026-07-16 14:13:42', 7, NULL, 'test', NULL, NULL),
(6, 'english', 'hod', 'MA, B.Ed', 'Mrs. Sunita Sharma', '', 'Mrs', '9876543210', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'English Department focuses on developing communication skills and literary appreciation.', 'English', 'academic'),
(7, 'hindi', 'hod', 'MA, B.Ed', 'Mr. Ramesh Verma', '', 'Mr', '9876543211', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'Hindi Department promotes Hindi literature and language skills.', 'Hindi', 'academic'),
(8, 'mathematics', 'hod', 'MSc, B.Ed', 'Mr. Ajay Patel', '', 'Mr', '9876543212', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'Mathematics Department builds strong analytical and problem-solving skills.', 'Mathematics', 'academic'),
(9, 'science', 'hod', 'MSc, B.Ed', 'Dr. Priya Singh', '', 'Dr', '9876543213', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'Science Department encourages scientific temper and hands-on learning.', 'Science', 'academic'),
(10, 'social_science', 'hod', 'MA, B.Ed', 'Mr. Suresh Kumar', '', 'Mr', '9876543214', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'Social Science Department develops awareness about society and history.', 'Social Science', 'academic'),
(11, 'english', 'teacher', 'MA English', 'Mrs. Anita Gupta', '', 'Mrs', '9876543220', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'English', 'academic'),
(12, 'english', 'teacher', 'MA, B.Ed', 'Mr. Vikram Rathore', '', 'Mr', '9876543221', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'English', 'academic'),
(13, 'hindi', 'teacher', 'MA Hindi', 'Mrs. Kavita Joshi', '', 'Mrs', '9876543222', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Hindi', 'academic'),
(14, 'hindi', 'teacher', 'MA, B.Ed', 'Mr. Deepak Sahu', '', 'Mr', '9876543223', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Hindi', 'academic'),
(15, 'mathematics', 'teacher', 'MSc Maths', 'Mr. Manoj Tiwari', '', 'Mr', '9876543224', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Mathematics', 'academic'),
(16, 'mathematics', 'teacher', 'MSc, B.Ed', 'Mrs. Neha Pandey', '', 'Mrs', '9876543225', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Mathematics', 'academic'),
(17, 'science', 'teacher', 'MSc Physics', 'Mr. Arvind Mishra', '', 'Mr', '9876543226', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Science', 'academic'),
(18, 'science', 'teacher', 'MSc Chemistry', 'Mrs. Pooja Dewangan', '', 'Mrs', '9876543227', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Science', 'academic'),
(19, 'science', 'teacher', 'MSc Biology', 'Mr. Sanjay Yadav', '', 'Mr', '9876543228', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Science', 'academic'),
(20, 'social_science', 'teacher', 'MA History', 'Mrs. Sarita Bhatt', '', 'Mrs', '9876543229', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Social Science', 'academic'),
(21, 'social_science', 'teacher', 'MA Geography', 'Mr. Rakesh Agrawal', '', 'Mr', '9876543230', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Social Science', 'academic'),
(22, 'computer_science', 'teacher', 'MCA', 'Mr. Amit Kumar', '', 'Mr', '9876543231', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Computer Science', 'academic'),
(23, 'sanskrit', 'teacher', 'MA Sanskrit', 'Pandit Hariom Shukla', '', 'Pandit', '9876543232', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Sanskrit', 'academic'),
(24, '0', 'administrator', '', 'Mr. Rajendra Singh', '', 'Mr', '9876543200', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, 'Welcome to Gurukul International School. Our admin team is committed to ensuring smooth operations and a supportive environment for every student and staff member.', NULL, 'administration'),
(25, '0', 'teacher', '', 'Mrs. Meena Patel', '', 'Mrs', '9876543240', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Office Superintendent', 'administration'),
(26, '0', 'teacher', '', 'Mr. Kamal Nath', '', 'Mr', '9876543241', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Accountant', 'administration'),
(27, '0', 'teacher', '', 'Mrs. Suman Verma', '', 'Mrs', '9876543242', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Receptionist', 'administration'),
(28, '0', 'teacher', '', 'Mr. Gopal Krishna', '', 'Mr', '9876543243', '2026-07-16 19:51:48', '2026-07-16 19:51:48', 1, NULL, NULL, 'Librarian', 'administration'),
(29, '', 'academic_incharge', 'M.Sc (Physics), B.Ed, Ph.D', 'Dr. R.K. Sharma', '', 'Mr', '9876500001', '2026-09-15 13:41:43', '2026-09-15 13:41:43', 1, NULL, 'Overseeing all academic activities, curriculum planning, and faculty development programs across the school.', NULL, 'academic'),
(30, '', 'academic_incharge', 'M.A (English), B.Ed, PG Diploma in Education Leade', 'Mrs. Sunita Devi', '', 'Mrs', '9876500002', '2026-09-15 13:41:43', '2026-09-15 13:41:43', 1, NULL, 'Responsible for academic coordination, inspection, and maintaining teaching-learning standards.', NULL, 'academic'),
(31, '', 'wing_incharge', 'M.Ed, B.Ed, TGT', 'Mrs. Anjali Mishra', '', 'Mrs', '9876500010', '2026-09-15 13:41:58', '2026-09-15 13:41:58', 1, NULL, 'Incharge of Pre-Primary and Primary Wing (Nursery to Class 5). Focused on activity-based learning.', 'Primary Wing', 'academic'),
(32, '', 'wing_incharge', 'M.Sc (Chemistry), B.Ed, PGCTLM', 'Mr. Vikram Singh', '', 'Mr', '9876500011', '2026-09-15 13:41:58', '2026-09-15 13:41:58', 1, NULL, 'Incharge of Middle School Wing (Class 6 to 8). Coordinating CBSE curriculum and co-curricular activities.', 'Middle Wing', 'academic'),
(33, '', 'wing_incharge', 'M.Sc (Mathematics), B.Ed, M.Phil', 'Dr. Ramesh Chandra', '', 'Mr', '9876500012', '2026-09-15 13:41:58', '2026-09-15 13:41:58', 1, NULL, 'Incharge of Senior Secondary Wing (Class 9 to 12). Board exam preparation and career counselling oversight.', 'Senior Secondary Wing', 'academic'),
(34, '', 'secretary', 'M.Com, CA (Inter)', 'Mr. Suresh Agarwal', '', 'Mr', '9876500020', '2026-09-15 13:42:13', '2026-09-15 13:42:13', 1, NULL, 'Handling school finances, fee management, audit compliance, and CBSE affiliation documentation.', 'School Secretary', 'administration'),
(35, '', 'administrator', 'BBA, MBA (HR)', 'Mrs. Kavita Nair', '', 'Mrs', '9876500021', '2026-09-15 13:42:13', '2026-09-15 13:42:13', 1, NULL, 'Managing HR operations, staff recruitment, leave records, and statutory compliance.', 'HR & Admin Officer', 'administration'),
(36, '', 'tresurer', 'M.Com, B.Ed', 'Mr. Prakash Joshi', '', 'Mr', '9876500022', '2026-09-15 13:42:13', '2026-09-15 13:42:13', 1, NULL, 'Overseeing accounts, budget planning, salary processing, and financial reporting to the management committee.', 'Treasurer', 'administration');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

DROP TABLE IF EXISTS `content`;
CREATE TABLE IF NOT EXISTS `content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int NOT NULL DEFAULT '0',
  `module_id` int DEFAULT NULL,
  `category_id` int NOT NULL DEFAULT '0',
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `slug` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `short_content` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `long_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `external_link` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Optional external URL button (e.g. KEDO platform)',
  `date` date DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int NOT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` datetime DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Active,0=Inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `parent_id`, `module_id`, `category_id`, `title`, `image`, `slug`, `short_content`, `long_content`, `external_link`, `date`, `created_date`, `created_by`, `edited_date`, `edited_by`, `sort_order`, `status`) VALUES
(1, 0, 20, 0, 'test', 'college3.png', NULL, NULL, NULL, NULL, NULL, '2024-01-13 15:24:58', 0, '2024-01-27 08:52:36', '0000-00-00 00:00:00', 0, 1),
(4, 0, 20, 0, 'test', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3)2.png', NULL, NULL, NULL, NULL, NULL, '2024-01-14 12:18:06', 1, '2024-01-27 08:52:07', '0000-00-00 00:00:00', 0, 1),
(5, 0, 20, 0, 'sdsadasdas', 'Untitled_design_(7).png', NULL, NULL, NULL, NULL, NULL, '2024-01-14 12:18:14', 1, '2024-01-27 08:51:59', '0000-00-00 00:00:00', 0, 1),
(6, 0, 20, 0, 'sdsfdsfds', 'college2.png', NULL, NULL, NULL, NULL, NULL, '2024-01-14 12:18:35', 1, '2024-01-27 08:51:53', '0000-00-00 00:00:00', 0, 1),
(9, 0, 36, 0, 'test', NULL, NULL, 'http://localhost:8001/dlscollege.in/', NULL, NULL, NULL, '2024-01-21 07:50:19', 1, '2024-01-21 07:50:19', NULL, 0, 1),
(10, 0, 36, 0, 'dsadasdasda', NULL, NULL, 'https://www.google.com/', NULL, NULL, NULL, '2024-01-21 07:50:37', 1, '2024-01-21 07:53:58', '0000-00-00 00:00:00', 0, 1),
(19, 0, 42, 0, 'New', 'college.png', NULL, NULL, NULL, NULL, NULL, '2024-01-24 04:50:34', 1, '2024-01-27 07:52:14', '0000-00-00 00:00:00', 0, 1),
(20, 0, 42, 0, '2', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3).png', NULL, NULL, NULL, NULL, NULL, '2024-01-27 07:52:35', 1, '2024-01-27 07:52:35', NULL, 0, 1),
(21, 0, 42, 0, '3', 'Untitled_design_(24).jpg', NULL, NULL, NULL, NULL, NULL, '2024-01-27 08:02:39', 1, '2024-01-27 08:02:39', NULL, 0, 1),
(22, 0, 42, 0, '3', 'swathi-230_(1).jpg', NULL, NULL, NULL, NULL, NULL, '2024-01-27 08:02:56', 1, '2024-01-27 08:02:56', NULL, 0, 1),
(23, 0, 33, 0, 'new', 'college1.png', NULL, NULL, NULL, NULL, NULL, '2024-01-27 08:03:58', 1, '2024-01-27 08:03:58', NULL, 0, 1),
(24, 0, 33, 0, '2', 'Copy_of_Green_and_White_Photographic_Blogger_Bio-Link_Website_(3)1.png', NULL, NULL, NULL, NULL, NULL, '2024-01-27 08:04:14', 1, '2024-01-27 08:04:14', NULL, 0, 1),
(26, 0, 2, 0, 'footer', NULL, NULL, 'about', 'test', NULL, NULL, '2024-02-08 06:24:17', 1, '2024-02-08 06:24:17', NULL, 0, 1),
(29, 0, 44, 0, 'GIs TC', '', NULL, NULL, NULL, NULL, NULL, '2024-04-25 07:45:37', 7, '2024-04-25 07:46:05', '0000-00-00 00:00:00', 0, 1),
(33, 0, 43, 0, '2', 'Banner_1_jpg.jpeg', NULL, NULL, NULL, NULL, NULL, '2024-04-25 08:28:27', 7, '2026-07-14 10:15:20', '0000-00-00 00:00:00', 0, 1),
(34, 0, 43, 0, 'Demo Banner', 'Banner_2_New_jpg.jpeg', NULL, NULL, NULL, NULL, NULL, '2024-04-25 08:28:34', 7, '2026-07-14 10:15:05', '0000-00-00 00:00:00', 0, 1),
(35, 0, 44, 0, 'This is second pdf', 'Notice_20240420221659.pdf', NULL, NULL, NULL, NULL, NULL, '2024-04-25 09:36:42', 7, '2024-04-25 09:36:42', NULL, 0, 1),
(37, 0, 45, 0, 'test', 'dummy.pdf', NULL, NULL, NULL, NULL, NULL, '2024-04-25 10:54:00', 7, '2024-04-25 10:54:00', NULL, 0, 1),
(38, 0, 46, 0, 'Strength Of Gis Janjgir', 'Screenshot_2024-04-21_120458.png', NULL, NULL, 'Leadership has a well-founded understanding of the priorities for the school and have put in place clear plans to drive further improvement. Pupils feel safe, grow in confidence, and develop good learning behaviors. This is because everyone in the school nurtures and meets student&rsquo;s social and emotional needs. Equally staff and executive are aspirational for student&rsquo;s learning, setting high expectations for achievement. The early years&rsquo; provision is much improved and children&rsquo;s are provided with a wide range of opportunities to develop their reading, writing and learning skills. Their progress has accelerated over the last three years and since 201 6 the proportion of children achieving a good level of development.', NULL, NULL, '2024-04-25 13:12:41', 7, '2024-04-25 13:25:30', '0000-00-00 00:00:00', 0, 1),
(39, 0, 46, 0, 'Academic Achievement', '31.png', NULL, NULL, 'We have maintained excellent academic achievement over these past three years, achieving well above the national average in all subjects. Progress across the school for all children is good and we are also very proud of how well our GIS children progress. Our academic excellence is due to good teaching and broad and balanced curriculum. Recently and in early years students have won national and state level certificates in international Olympiad contest in various subjects. Some bring laurels for the school by achieving top position in state and overall rank.', NULL, NULL, '2024-04-25 13:25:02', 7, '2024-04-25 13:25:02', NULL, 0, 1),
(46, 0, 47, 0, 'Smart Classrooms', 'cam.jpg', 'smart-classrooms', 'Modern smart classrooms equipped with digital teaching tools to make learning interactive, engaging, and effective.', 'Our school provides modern Smart Classrooms designed to enhance the learning experience through technology. Each classroom is equipped with interactive digital boards, projectors, audio-visual learning resources, and multimedia content that help students understand concepts more effectively. This technology-based teaching approach encourages active participation, improves student engagement, and makes complex topics easier to learn. Our Smart Classrooms create an innovative and interactive environment that supports academic excellence and prepares students for the digital future.', NULL, NULL, '2024-04-25 20:19:15', 7, '2026-07-17 10:45:43', '0000-00-00 00:00:00', 4, 1),
(51, 0, 37, 0, 'Admissions Open for Session 2026-27', '', NULL, 'Admissions are now open for the academic session 2026-27. Visit the school office or apply online for classes Nursery to XII. Last date for submission of forms is 30th July 2026.', NULL, NULL, '2026-07-01', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(52, 0, 37, 0, 'Summer Vacation Notice', '', NULL, 'School will remain closed from 15th May to 30th June 2026 for summer vacation. All students must complete their holiday homework and submit it on reopening.', NULL, NULL, '2026-05-10', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(53, 0, 37, 0, 'PTM Notice - Class X & XII', '', NULL, 'Parent-Teacher Meeting for Class X and XII is scheduled on 20th July 2026 from 9:00 AM to 1:00 PM. Parents are requested to attend without fail.', NULL, NULL, '2026-07-15', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(54, 0, 37, 0, 'Fee Payment Reminder', '', NULL, 'Last date for payment of quarterly fees for Quarter 1 (April-June) is 15th July 2026. Late fee will be charged after the due date. Pay online via the school portal.', NULL, NULL, '2026-07-05', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(55, 0, 37, 0, 'Annual Day Celebration - Save the Date', '', NULL, 'Gurukul International School Annual Day will be celebrated on 15th August 2026. Students from all classes will present cultural programs. Parents are cordially invited.', NULL, NULL, '2026-07-12', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(56, 0, 48, 0, 'Independence Day Celebration', '', 'independence-day-celebration', 'Grand Independence Day celebration with flag hoisting, patriotic performances, and march past by NCC cadets. All students must attend in full uniform.', NULL, NULL, '2026-08-15', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(57, 0, 48, 0, 'Science Exhibition 2026', '', 'science-exhibition-2026', 'Annual Science Exhibition showcasing innovative projects by students of Class VI to XII. Judges from IIT and research institutions will evaluate the projects.', NULL, NULL, '2026-08-20', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(58, 0, 48, 0, 'Inter-School Sports Meet', '', 'inter-school-sports-meet', 'Gurukul hosts the annual Inter-School Sports Meet featuring athletics, basketball, volleyball, and cricket. Schools from across Chhattisgarh will participate.', NULL, NULL, '2026-09-05', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(59, 0, 48, 0, 'Teacher\'s Day Celebration', '', 'teachers-day-celebration', 'Special Teacher\'s Day program organized by the Student Council to honor and appreciate our dedicated faculty members. Cultural performances and felicitation ceremony.', NULL, NULL, '2026-09-05', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(60, 0, 48, 0, 'Gandhi Jayanti - Swachhata Abhiyan', '', 'gandhi-jayanti-swachhata-abhiyan', 'Celebrating Mahatma Gandhi\'s birthday with a campus cleanliness drive and essay competition on the values of Bapu. All students and staff will participate.', NULL, NULL, '2026-10-02', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(61, 0, 46, 0, 'CBSE Board Results 2026 - Outstanding Performance', '', NULL, 'Class XII: 98.5% pass rate with 12 students scoring above 95%. Class X: 100% pass rate with 12 students scoring above 95%. Gurukul tops the district in CBSE results.', NULL, NULL, '2026-05-25', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(62, 0, 46, 0, 'National Science Olympiad - Gold Medal', '', NULL, 'Our student Priya Sahu of Class XI secured Gold Medal in National Science Olympiad 2026 held at New Delhi. She qualified for the International round representing India.', NULL, NULL, '2026-03-15', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(63, 0, 46, 0, 'Inter-School Cricket Tournament Champions', '', NULL, 'Gurukul International School cricket team won the Inter-School Cricket Tournament 2026 defeating 24 schools. Team captain Rahul Patel scored a century in the finals.', NULL, NULL, '2026-02-20', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(64, 0, 46, 0, 'Best School Award by District Administration', '', NULL, 'Gurukul International School has been awarded the \"Best School\" title by the District Administration of Janjgir-Champa for excellence in education and infrastructure.', NULL, NULL, '2026-01-26', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(65, 0, 46, 0, 'State Level Painting Competition - 1st Prize', '', NULL, 'Ananya Verma of Class VIII won 1st Prize in the State Level Painting Competition organized by the Department of Culture, Chhattisgarh. Her artwork depicts tribal life of Bastar.', NULL, NULL, '2026-04-10', '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(66, 0, 7, 0, 'Rajesh Sharma', '', NULL, 'Gurukul International School has transformed my child\'s learning experience. The teachers are dedicated and the environment is nurturing. We are extremely happy with the progress and the values being taught.', 'Parent of Class VIII Student', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(67, 0, 7, 0, 'Priya Kumari', '', NULL, 'The school provides excellent facilities and a perfect blend of academics and extracurricular activities. My daughter loves going to school every day. The smart classroom experience is truly remarkable.', 'Parent of Class V Student', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(68, 0, 7, 0, 'Amit Verma', '', NULL, 'As an alumnus, I can proudly say that Gurukul shaped my career and personality. The values and education I received here are the foundation of my success today. I am now pursuing Engineering at IIT Delhi.', 'Alumni, Batch 2022', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(69, 0, 7, 0, 'Sunita Gupta', '', NULL, 'The smart classrooms, modern labs, and experienced faculty make Gurukul the best choice for quality education in Janjgir. My son has excelled in both studies and sports thanks to the supportive environment.', 'Parent of Class X Student', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(70, 0, 7, 0, 'Dr. Manoj Patel', '', NULL, 'As a parent of two children studying at Gurukul, I appreciate the holistic approach to education. The school focuses not just on academics but also on character building and life skills.', 'Parent of Class III & VII Students', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(71, 0, 7, 0, 'Ankita Dewangan', '', NULL, 'The teachers at Gurukul go above and beyond to ensure every child understands the concepts. The personal attention given to each student is what sets this school apart from others in the region.', 'Parent of Class VI Student', NULL, NULL, '2026-07-17 15:54:47', 1, '2026-07-17 15:54:47', NULL, 0, 1),
(72, 0, 47, 0, 'Science Laboratory', 'lbo.jpg', 'science-laboratory', 'A well-equipped science laboratory that promotes practical learning and scientific exploration', 'Our Science Laboratory provides students with a safe and modern environment to perform experiments in Physics, Chemistry, and Biology. Equipped with quality instruments and laboratory materials, it encourages curiosity, analytical thinking, and hands-on learning. Under the guidance of experienced teachers, students gain practical knowledge that complements classroom learning and strengthens their scientific understanding.', NULL, NULL, '2026-07-17 10:50:04', 7, '2026-07-17 10:50:04', NULL, 5, 1),
(73, 0, 47, 0, 'Play Area', 'jain.jpg', 'play-area', 'A safe and spacious play area designed to encourage physical fitness, creativity, and social development.', 'Our school provides a well-maintained and child-friendly Play Area where students can enjoy a variety of indoor and outdoor recreational activities. Equipped with swings, slides, climbing structures, and open play spaces, the area promotes physical fitness, teamwork, coordination, and confidence. Regular play sessions help children develop motor skills, reduce stress, and build healthy social relationships. Safety is our top priority, and the play area is designed to provide a secure and enjoyable environment for students of all age groups.', NULL, NULL, '2026-07-17 10:51:12', 7, '2026-07-17 10:51:12', NULL, 6, 1),
(74, 0, 47, 0, 'Library', 'laib.jpg', 'library', 'A rich collection of books, journals, and digital resources that foster reading and lifelong learning.', 'Our school library offers a peaceful and resourceful environment where students can explore a wide range of academic books, reference materials, storybooks, newspapers, magazines, and digital learning resources. The library encourages reading habits, independent research, and critical thinking, helping students expand their knowledge beyond the classroom and develop a lifelong love for learning.', NULL, NULL, '2026-07-17 10:53:42', 7, '2026-07-17 10:53:42', NULL, 1, 1),
(75, 0, 47, 0, 'Laboratories', 'lbo.jpg', 'laboratories', 'Science and technology laboratories at Gurukul International School', '<h3>State-of-the-Art Science Laboratories</h3><p>Gurukul International School takes pride in its well-equipped laboratories that provide students with hands-on learning experiences. Our labs are designed to foster scientific temper, curiosity, and research aptitude among students from Class VI to XII.</p><h3>Key Features</h3><ul><li>Separate labs for Physics, Chemistry, Biology, Mathematics, Geography, ICT &amp; AI, and Language</li><li>Modern equipment and instruments as per CBSE guidelines</li><li>Dedicated lab attendants for each laboratory</li><li>Safety equipment including fire extinguishers and first-aid kits</li><li>Digital learning aids and projectors in each lab</li><li>Student capacity: 30-35 per batch with individual workstations</li></ul><p>Students regularly participate in inter-school science exhibitions and practical assessments conducted by external examiners.</p>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 3, 1),
(76, 0, 47, 0, 'Sports', 'jain.jpg', 'sports', 'Indoor and outdoor sports facilities', '<h3>Sports &amp; Games</h3><p>Gurukul International School believes in holistic development through sports. Our sprawling campus provides ample space for both indoor and outdoor games, nurturing teamwork, discipline, and physical fitness.</p><h3>Sports Offered</h3><ul><li>Cricket, Football, Kabaddi, Athletics</li><li>Basketball, Volleyball, Badminton</li><li>Table Tennis, Chess, Carrom</li><li>Yoga and Martial Arts</li></ul><p>Students regularly win medals at district and state-level competitions. Our trained coaches provide specialized training after school hours.</p>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 7, 1),
(77, 0, 47, 0, 'Transport', 'cam.jpg', 'transport', 'School transport facilities and fleet information', '<h3>School Transport</h3><p>We operate a fleet of GPS-enabled buses covering major routes across the city and nearby areas. Safety and punctuality are our top priorities.</p><h3>Features</h3><ul><li>GPS tracking with parent app notification</li><li>CCTV cameras in all buses</li><li>Trained and verified drivers with route authorization</li><li>Female attendant in buses carrying younger children</li><li>Regular vehicle maintenance and fitness checks</li><li>Seat-belt equipped buses</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 8, 1),
(78, 0, 47, 0, 'Mess', 'grid-1.jpg', 'mess', 'Dining and mess facilities for residential students', '<h3>Mess &amp; Dining</h3><p>Our mess provides hygienic, nutritious, and tasty meals to residential students. The menu is planned by a nutritionist and rotated weekly.</p><h3>Features</h3><ul><li>AC dining hall with capacity for 200 students</li><li>Vegetarian and non-vegetarian separate counters</li><li>RO purified water availability</li><li>FSSAI-licensed kitchen with weekly inspections</li><li>Special dietary arrangements on request</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 9, 1),
(79, 0, 47, 0, 'Safety', 'nsss.jpg', 'safety', 'Campus safety measures and emergency preparedness', '<h3>Campus Safety</h3><p>The safety and security of our students is paramount. Our multi-layered safety infrastructure ensures a secure environment for learning.</p><h3>Measures</h3><ul><li>CCTV surveillance at all entry/exit points and corridors</li><li>Trained security guards 24/7</li><li>Biometric attendance system</li><li>Fire extinguishers on every floor with quarterly mock drills</li><li>Visitor management with ID card system</li><li>Boundary wall with barbed wire and motion sensors</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 10, 1),
(80, 0, 47, 0, 'KEDO Lab', '3a4e59_2743fdcbc70240d0927fdf2203789a94~mv2.jpg', 'kedo-lab', 'Knowledge Exchange and Digital Operations Lab', '<h3>KEDO Lab</h3><p>The Knowledge Exchange and Digital Operations (KEDO) Lab is our innovation hub where students work on real-world projects, robotics, IoT applications, and design thinking workshops.</p><h3>Facilities</h3><ul><li>3D Printers and laser cutter</li><li>Robotics kits (Arduino, Raspberry Pi, LEGO Mindstorms)</li><li>IoT sensor kits and drone flying area</li><li>Project work benches with power tools</li><li>Collaborative workspace for team projects</li></ul>', 'https://kedo.org', NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 2, 1),
(81, 75, 47, 0, 'Physics Lab', 'DSC_0436-2048x1365.jpg', 'physics-lab', 'Hands-on experiments in mechanics, optics, electricity and magnetism', '<h3>Physics Laboratory</h3><p>Our Physics lab is equipped with apparatus for mechanics, optics, electricity, magnetism, and modern physics experiments. Students perform NCERT-prescribed practicals and additional experiments to strengthen conceptual understanding.</p><h3>Facilities</h3><ul><li>Ostwald bridge, Spectrometer, Sonometer setups</li><li>Digital multimeters, CRO, function generators</li><li>Optical bench with lenses, prisms, and diffraction gratings</li><li>Semiconductor experiments kit</li><li>Computer-controlled data acquisition system</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 1, 1),
(82, 75, 47, 0, 'Chemistry Lab', 'DSC_6659.jpg', 'chemistry-lab', 'Practical experiments in organic, inorganic and physical chemistry', '<h3>Chemistry Laboratory</h3><p>The Chemistry lab provides a safe and stimulating environment for students to conduct titrations, qualitative analysis, salt analysis, and organic/inorganic reactions as per the CBSE curriculum.</p><h3>Facilities</h3><ul><li>Fume extraction system and gas outlets at each workstation</li><li>Quality glassware, burettes, pipettes, and volumetric flasks</li><li>Digital pH meter, colorimeter, and conductivity meter</li><li>Model kits for molecular structures (organic chemistry)</li><li>Dedicated reagent store with proper labeling and safety storage</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 2, 1),
(83, 75, 47, 0, 'Biology Lab', 'DSC_7176.jpg', 'biology-lab', 'Study of living organisms, microscopy and dissection practicals', '<h3>Biology Laboratory</h3><p>Our Biology lab offers students the opportunity to explore the living world through microscopy, specimen study, and dissection practicals as per CBSE curriculum.</p><h3>Facilities</h3><ul><li>Compound microscopes (50x-1000x magnification)</li><li>Preserved specimens and models (human anatomy, plant cells)</li><li>Herbarium collection for plant identification</li><li>Aquarium for ecology study</li><li>Digital anatomy charts and 3D models</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 3, 1),
(84, 75, 47, 0, 'Mathematics Lab', 'h4.jpg', 'mathematics-lab', 'Interactive geometry, algebra and statistics learning through models', '<h3>Mathematics Laboratory</h3><p>The Math lab makes abstract concepts tangible through physical models, geometric tools, and interactive software. Students visualize algebraic identities, verify theorems, and explore statistics practically.</p><h3>Facilities</h3><ul><li>Geometric model kits (conic sections, surface areas, volumes)</li><li>Graphing software (GeoGebra, Desmos) on lab computers</li><li>Statistics charts and probability experiment kits</li><li>Wall charts with formula references</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 4, 1),
(85, 75, 47, 0, 'Geography Lab', 'images.jpg', 'geography-lab', 'Maps, globes, GIS tools and earth science learning aids', '<h3>Geography Laboratory</h3><p>Our Geography lab equips students with spatial thinking skills using maps, globes, GIS software, and earth science models.</p><h3>Facilities</h3><ul><li>Physical and political maps of India and world</li><li>Digital globe and GIS software (QGIS)</li><li>Rock and mineral specimen collection</li><li>Relief models, river system charts</li><li>Weather monitoring instruments (thermometer, barometer, anemometer)</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 5, 1),
(86, 75, 47, 0, 'ICT & AI Lab', '61.jpg', 'ict-ai-lab', 'Computer lab with AI, coding and digital literacy programs', '<h3>ICT &amp; AI Lab</h3><p>Our computer lab is the digital heart of the school, equipped with modern systems for teaching computer science, AI fundamentals, coding, and digital literacy from Class VI onwards.</p><h3>Facilities</h3><ul><li>40 networked computers with high-speed internet</li><li>Programming environment: Python, Scratch, C++</li><li>AI/ML toolkit with Raspberry Pi and micro:bit kits</li><li>Smart board for interactive lessons</li><li>UPS backup and dedicated server room</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 6, 1),
(87, 75, 47, 0, 'Language and Communication Lab', 'download.jpg', 'language-communication-lab', 'Audio-visual language learning and communication skills development', '<h3>Language &amp; Communication Lab</h3><p>This specialized lab helps students improve their listening, speaking, reading, and writing skills in English and Hindi through audio-visual aids and language software.</p><h3>Facilities</h3><ul><li>Audio-visual system with headphones for each student</li><li>Language learning software (Rosetta Stone, Duolingo School)</li><li>Public speaking practice area with mirror and recording setup</li><li>Phonetics lab for pronunciation training</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 7, 1),
(88, 76, 47, 0, 'Indoor Sports', 'DSC_7215.jpg', 'indoor-sports', 'Table tennis, chess, carrom, badminton court and yoga room', '<h3>Indoor Sports</h3><p>Our indoor sports complex provides a climate-controlled environment for students to practice and compete in various indoor games throughout the year.</p><h3>Games Available</h3><ul><li>Table Tennis (6 boards)</li><li>Badminton (2 courts)</li><li>Chess &amp; Carrom (dedicated room)</li><li>Yoga and Meditation hall</li><li>Shuttle badminton</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 1, 1),
(89, 76, 47, 0, 'Outdoor Sports', 'Extra-Curricular-Activities.jpg', 'outdoor-sports', 'Cricket ground, football field, athletics track and basketball court', '<h3>Outdoor Sports</h3><p>Our sprawling 5-acre playground hosts a variety of outdoor sports with professional-grade facilities and coaching.</p><h3>Facilities</h3><ul><li>Cricket ground with pitch and nets</li><li>Football field (full size)</li><li>Athletics track (200m, 4 lanes)</li><li>Basketball and Volleyball courts</li><li>Kabaddi court</li><li>Long jump and shot put area</li></ul>', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 2, 1),
(90, 79, 47, 0, 'CCTV Surveillance', '', 'cctv-surveillance', '24/7 camera monitoring across campus for student safety', '', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 1, 1),
(91, 79, 47, 0, 'Security', '', 'security-facility', 'Trained security guards, visitor management and access control', '', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 2, 1),
(92, 79, 47, 0, 'Fire Safety & Emergency Exit', '', 'fire-safety-emergency-exit', 'Fire extinguishers, alarms, evacuation drills and emergency exits', '', NULL, NULL, '2026-09-15 14:08:25', 1, '2026-09-15 14:08:25', NULL, 3, 1),
(94, 0, 50, 0, 'Sports Arena', 'jain.jpg', 'sports-arena', 'Inter-school and state-level sports achievements and tournaments', '<h3>Sports Arena</h3><p>Gurukul International School has a proud sporting tradition. Our students consistently excel at district, state, and national levels.</p><h3>Achievements 2025-26</h3><ul><li>Cricket ? District Champions (3 years running)</li><li>Kabaddi ? State Level 2nd Place</li><li> Athletics ? 8 Gold Medals at Zonal Meet</li><li>Basketball ? Inter-School Tournament Winners</li><li>Badminton ? 3 students selected for state squad</li></ul><p>Our sports facilities include a full-size cricket ground, football field, 200m athletics track, indoor badminton courts, and a dedicated yoga hall.</p>', NULL, NULL, '2026-09-15 16:11:05', 1, '2026-09-15 16:11:05', NULL, 2, 1),
(95, 0, 50, 0, 'Faculty Training', 'DSC_6659.jpg', 'faculty-training', 'Continuous professional development programs for our teaching staff', '<h3>Faculty Training &amp; Development</h3><p>Our teachers undergo regular training to stay updated with the latest pedagogical approaches, technology integration, and CBSE guidelines.</p><h3>Training Programs</h3><ul><li>CBSE Orientation Workshops (annual)</li><li>NISHTHA Online Training (Modules 1-12)</li><li>Digital Pedagogy Certification</li><li>Special Education (CWSN) Training</li><li>Leadership &amp; Management Program (Cambridge)</li><li>Subject Matter Expert Sessions by IIT/IIM alumni</li></ul><p>Every faculty member completes a minimum of 50 hours of professional development per academic year.</p>', NULL, NULL, '2026-09-15 16:11:05', 1, '2026-09-15 16:11:05', NULL, 3, 1),
(96, 0, 50, 0, 'Kreedo Activities', 'Extra-Curricular-Activities.jpg', 'kreedo-activities', 'Creative and co-curricular activities fostering holistic growth', '<h3>Kreedo Activities</h3><p>Kreedo (Play) is our umbrella program for co-curricular and extracurricular activities that make learning joyful and meaningful.</p><h3>Activities Include</h3><ul><li>Art &amp; Craft Workshops (clay modeling, painting, rangoli)</li><li>Music &amp; Dance (classical, western, folk)</li><li>Drama &amp; Debates (annual theater productions)</li><li>Science Exhibitions &amp; Innovation Challenges</li><li>Community Service &amp; NSS Activities</li><li>Adventure Camps and Nature Trails</li><li>Robotics &amp; Coding Clubs</li></ul><p>Every student selects at least 2 Kreedo activities per semester for balanced development.</p>', NULL, NULL, '2026-09-15 16:11:05', 1, '2026-09-15 16:11:05', NULL, 4, 1),
(98, 0, 51, 0, 'Student Health', 'nsss.jpg', 'student-health', 'Health infrastructure and wellness programs for students', '<h3>Student Health at GIS</h3><p>We maintain comprehensive health facilities to ensure every student is safe and healthy:</p><ul><li>Well-equipped Medical Room (MI Room) with full-time nurse</li><li>RO water purification plants at every floor</li><li>Quarterly health check-ups for all students</li><li>Tie-up with nearby hospitals for emergencies</li><li>Nutritionist-designed meal plans for residential students</li></ul>', NULL, NULL, '2026-09-15 17:06:03', 1, '2026-09-15 17:06:03', NULL, 2, 1),
(99, 0, 51, 0, 'Rules &amp; Regulations', 'DSC_7176.jpg', 'rules-regulations', 'Code of conduct and school policies for students and parents', '<h3>Rules &amp; Regulations</h3><p>To maintain discipline and a positive learning environment, all students and parents are expected to follow:</p><h3>General Discipline</h3><ul><li>Punctual attendance (min 75% required for exams)</li><li>Proper uniform with ID card</li><li>Respect for teachers, staff, and fellow students</li><li>No use of mobile phones during school hours</li></ul><h3>Academic Integrity</h3><ul><li>Honesty in examinations and assignments</li><li>Timely submission of homework and projects</li></ul><h3>Campus Conduct</h3><ul><li>Maintain cleanliness in classrooms and grounds</li><li>Proper use of library and lab equipment</li><li>No bullying, ragging, or violence of any kind</li><li>Parent-teacher meetings are mandatory</li></ul>', NULL, NULL, '2026-09-15 17:06:03', 1, '2026-09-15 17:06:03', NULL, 3, 1),
(100, 98, 51, 0, 'MI Room', 'grid-1.jpg', 'mi-room', 'Medical Infrastructure room with first-aid and full-time nurse', '<h3>Medical Room (MI Room)</h3><p>Our dedicated Medical Room is equipped to handle minor injuries, illnesses, and emergencies.</p><h3>Facilities</h3><ul><li>Full-time trained nurse during school hours</li><li>First-aid kits on every floor</li><li>Wheelchair and stretcher availability</li><li>Blood pressure monitor, thermometer, nebulizer</li><li>Essential medicines for common ailments</li><li>Isolation bed for contagious cases</li><li>Emergency contact with nearest hospital (5 min away)</li></ul><p>All medical incidents are logged and parents are informed immediately.</p>', NULL, NULL, '2026-09-15 17:06:03', 1, '2026-09-15 17:06:03', NULL, 1, 1),
(101, 98, 51, 0, 'Water Filter', 'grid-2.jpg', 'water-filter', 'RO water purification ensuring safe drinking water across campus', '<h3>Water Purification System</h3><p>Clean and safe drinking water is available at all points across the campus.</p><h3>Water Safety Measures</h3><ul><li>RO + UV + UF purification plants on each floor</li><li>Weekly water quality testing (TDS, pH, bacterial)</li><li>Reports shared with parents quarterly</li><li>Chilled water dispensers in sports areas</li><li>Water cooler maintenance schedule (bi-weekly cleaning)</li></ul><p>We are committed to providing WHO-standard purified water to every student and staff member.</p>', NULL, NULL, '2026-09-15 17:06:03', 1, '2026-09-15 17:06:03', NULL, 2, 1),
(102, 98, 51, 0, 'Health Check-Up', 'DSC_6659.jpg', 'health-checkup', 'Periodic health screening and wellness programs for all students', '<h3>Periodic Health Check-Up</h3><p>We conduct comprehensive health assessments for all students every quarter.</p><h3>Check-Up Includes</h3><ul><li>Height, weight, BMI measurement</li><li>Vision and hearing screening</li><li>Dental health check-up</li><li>General physical examination by visiting doctor</li><li>Nutritional assessment (for residential students)</li><li>Vaccination tracking and updates</li></ul><p>Detailed health cards are maintained for each student and shared with parents during PTMs.</p>', NULL, NULL, '2026-09-15 17:06:03', 1, '2026-09-15 17:06:03', NULL, 3, 1),
(103, 0, 52, 0, 'Students', '', 'students', 'Student voices - experiences, adventures, and achievements shared by our young learners', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 1, 1),
(104, 0, 52, 0, 'IT Department', '', 'it-department', 'Technology, coding, and digital literacy initiatives by our IT Department', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 2, 1),
(105, 0, 52, 0, 'Science Department', '', 'science-department', 'Hands-on experiments, lab work, and scientific curiosity from our Science Department', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 3, 1),
(106, 0, 52, 0, 'Maths Department', '', 'maths-department', 'Problem-solving, mathematical reasoning, and olympiad journeys', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 4, 1),
(107, 0, 52, 0, 'Hindi Department', '', 'hindi-department', 'Kavya, Sahitya, and Hindi language celebrations from our Hindi Department', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 5, 1),
(108, 0, 52, 0, 'SST Department', '', 'sst-department', 'History, civics, geography - understanding the world around us', '', NULL, NULL, '2026-09-15 17:19:39', 1, '2026-09-15 17:19:39', NULL, 6, 1),
(109, 103, 52, 0, 'My Science Fair Experience', 'https://images.unsplash.com/photo-1567168544813-4d5e6b3d17a8?w=600&q=80', 'my-science-fair-experience', 'An exciting journey of presenting our volcano model at the inter-school science fair and winning second place.', '<p>Last month, our school hosted the annual Inter-School Science Fair, and I had the incredible opportunity to represent Mars Gurukul with my volcano model project.</p><h3>The Preparation</h3><p>For three weeks, my team and I worked tirelessly in the science lab. We built a miniature volcano using papier-mache and designed a baking soda reaction system that would simulate realistic lava flow. Our guide, Mrs. Sharma, helped us understand the chemistry behind the reaction.</p><h3>The Presentation</h3><p>On the day of the fair, we were nervous but excited. Over 200 visitors came to see the projects, and judges from IIT evaluated each stall. When it was our turn, I explained how plate tectonics create real volcanoes and then demonstrated our eruption model.</p><h3>The Result</h3><p>To our delight, we won second place! The judges praised our creativity and scientific accuracy. This experience taught me that science is not just about textbooks - it is about curiosity, experimentation, and sharing knowledge with others.</p><p>I am grateful to my teachers and parents who supported me throughout this journey.</p>', NULL, '2026-09-01', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1),
(110, 103, 52, 0, 'Annual Sports Day Highlights', 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=600&q=80', 'annual-sports-day-highlights', 'Our class won the relay race for the third consecutive year! A recap of the thrilling Annual Sports Day 2026.', '<p>The Annual Sports Day 2026 was one for the books! The entire school gathered on the ground for a day full of athleticism, teamwork, and school spirit.</p><h3>Opening Ceremony</h3><p>The day began with a spectacular march past by all houses - Red, Blue, Green, and Yellow. Each house showcased their banner and chanted slogans with energy that echoed across the ground.</p><h3>The Relay Race</h3><p>The highlight of the day was undoubtedly the 4x100m relay race. Our class - Grade 9B - had been training for weeks every evening after school. When the starting gun fired, Rahul passed the baton perfectly to Priya, who extended our lead. Arjun maintained it, and when I got the final baton, the entire house was screaming my name.</p><p>We crossed the finish line first - third year in a row!</p><h3>Other Events</h3><p>The tug-of-war was intensely competitive, with the Green house putting up a strong challenge. The long jump records were broken twice, and the 100m dash had a photo finish that had everyone on their feet.</p><p>Chief Guest Coach Mr. Verma congratulated all participants and reminded us that sportsmanship matters more than winning. The day ended with the prize distribution ceremony and a group photo of the entire school.</p>', NULL, '2026-08-15', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 2, 1),
(111, 104, 52, 0, 'Introduction to Python Programming', 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=600&q=80', 'intro-python-programming', 'Learning the basics of Python with Grade 9 students - our journey from print(\"Hello World\") to building a calculator app.', '<p>This semester, the IT Department introduced Python programming to Grade 9 students as part of our enhanced computer science curriculum. Here is how it went.</p><h3>Why Python?</h3><p>Python is the world\'s most popular programming language for beginners and professionals alike. Its clean syntax allows students to focus on logic rather than memorizing complex symbols.</p><h3>Week 1-3: The Basics</h3><p>We started simple - variables, data types, and input/output. Students were thrilled to see their first \"Hello World\" program running on screen. By week 2, they were writing programs that could take user input and make decisions using if-else statements.</p><h3>Week 4-6: Loops and Functions</h3><p>The concept of loops clicked quickly when students created pattern-printing programs. Functions introduced modularity, and students loved creating reusable code blocks.</p><h3>Final Project: Calculator App</h3><p>As their end-of-term project, each student built a simple calculator that could perform basic arithmetic, handle errors gracefully, and even calculate the area of different shapes. Some advanced students added a GUI using tkinter!</p><p>The enthusiasm was overwhelming. Several students have already asked when they can learn web development next.</p>', NULL, '2026-09-05', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1),
(112, 104, 52, 0, 'School Website Redesign Project', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&q=80', 'school-website-redesign', 'How our senior students redesigned the school website from scratch - a real-world project-based learning experience.', '<p>In a unique project-based learning initiative, the IT Department entrusted the redesign of our school website to a team of five Grade 12 students, mentored by Mr. Anil Kumar.</p><h3>The Brief</h3><p>Principal Ma\'am wanted the new website to be mobile-friendly, fast-loading, and easy for non-tech teachers to update. The students were given complete creative freedom within these guidelines.</p><h3>The Process</h3><p>The team started with a survey - they interviewed 50 parents, 30 students, and 15 teachers to understand what information people look for on the school website. Based on the findings, they created wireframes and a sitemap that prioritized admissions information and daily announcements.</p><h3>Tech Decisions</h3><p>They chose a responsive design approach using modern CSS Grid and Flexbox. The content management system was built on PHP with a clean admin panel that teachers can use to post updates without any coding knowledge.</p><h3>Launch Day</h3><p>The new website was launched during the Foundation Day celebrations. Parents immediately noticed the difference - faster loading times, better photo galleries, and a much cleaner mobile experience.</p><p>This project gave our students invaluable real-world experience in project management, client communication, and full-stack development. Three of them are now considering careers in software engineering.</p>', NULL, '2026-07-20', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 2, 1),
(113, 105, 52, 0, 'Newtons Laws in Action', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&q=80', 'newtons-laws-in-action', 'Grade 10 students demonstrated physics principles through creative experiments - from balloon rockets to egg drop challenges.', '<p>The Science Department organized a hands-on demonstration day for Grade 10 students to bring Newton\'s Laws of Motion to life beyond textbook theory.</p><h3>Station 1: First Law - Inertia</h3><p>Students set up the classic tablecloth trick (pulling a cloth from under dishes without disturbing them) and a coin-on-card experiment. The key takeaway: objects resist changes to their state of motion.</p><h3>Station 2: Second Law - F=ma</h3><p>Using dynamics carts and spring scales, students measured acceleration for different masses and forces. They plotted graphs and verified that F=ma held true within 5% margin of error.</p><h3>Station 3: Third Law - Action-Reaction</h3><p>The most popular station! Students built balloon-powered rockets strung along a fishing line, raced them, and measured how air escaping backward pushed the rocket forward. The water bottle rocket demonstration at the end drew cheers from the whole class.</p><h3>Egg Drop Challenge</h3><p>To wrap up, teams designed protective packaging to drop an egg from the second-floor balcony without breaking it. Only 3 out of 12 eggs survived. The winning team used a creative suspension system with rubber bands and foam.</p><p>Physics has never been this fun, students reported.</p>', NULL, '2026-09-08', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1),
(114, 105, 52, 0, 'Organic Chemistry Made Easy', 'https://images.unsplash.com/photo-1615729947595-a378863d3bb5?w=600&q=80', 'organic-chemistry-made-easy', 'Fun molecular model building session for Grade 12 students - learning hydrocarbon structures with 3D kits.', '<p>Organic chemistry can feel abstract to students - millions of carbon compounds with complex naming rules. To make it tangible, the Science Department conducted a special molecular modeling workshop for Grade 12 students.</p><h3>The Kit</h3><p>Each group of three received a molecular model kit containing colored balls (black for carbon, white for hydrogen, red for oxygen, blue for nitrogen) and connecting sticks representing bonds.</p><h3>Building Hydrocarbons</h3><p>Students started with methane (CH4) - the simplest tetrahedral structure. Moving up, they built ethane, propane, and the first ring structure - cyclohexane. Many were surprised to see that carbon bonds angle at 109.5 degrees, not flat on paper.</p><h3>Functional Groups</h3><p>Next, they attached functional groups - alcohols, aldehydes, and carboxylic acids. Seeing how adding an -OH group completely changes a molecule\'s properties made the concept click instantly.</p><h3>Isomer Challenge</h3><p>The fun competition: who could draw and build the most isomers of C4H10? Most students found only 2, but one group discovered there ARE only 2 and proved it systematically!</p><p>Teachers observed significantly improved understanding in subsequent tests. The students requested a repeat session for their biochemistry unit.</p>', NULL, '2026-08-25', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 2, 1),
(115, 106, 52, 0, 'Math Olympiad Preparation Tips', 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600&q=80', 'math-olympiad-preparation-tips', 'How our students prepared for the regional math olympiad - strategies, practice sessions, and success stories.', '<p>Two of our students, Aditya (Grade 10) and Meera (Grade 9), represented Mars Gurukul at the Regional Mathematics Olympiad this year. The Maths Department shares their preparation journey and tips.</p><h3>Selection Process</h3><p>Out of 45 interested students, we conducted an internal aptitude test and shortlisted 10 for the training batch. From those, the top 2 were selected based on mock test scores.</p><h3>The Training Regime</h3><p>For eight weeks, students trained 90 minutes daily after school. The curriculum covered:</p><ul><li><strong>Combinatorics</strong> - counting principles, pigeonhole theorem</li><li><strong>Number Theory</strong> - divisibility rules, modular arithmetic</li><li><strong>Geometry</strong> - circle theorems, coordinate proofs</li><li><strong>Algebra</strong> - inequalities, functional equations</li></ul><h3>Problem-Solving Approach</h3><p>Rather than memorizing formulas, we trained students in Polya\'s 4-step method: Understand, Plan, Execute, Look Back. They practiced breaking complex problems into simpler lemmas.</p><h3>The Results</h3><p>Aditya placed 7th out of 120 participants, and Meera received a special commendation for the most elegant proof in the geometry section. Both qualified for the state-level olympiad next spring!</p><h3>Tips for Future Aspirants</h3><p>Start with NCERT and move to \"Challenge and Thrill of Pre-College Mathematics\". Practice at least 5 problems daily. Join a study group - explaining solutions to peers deepens your own understanding.</p>', NULL, '2026-09-02', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1),
(116, 107, 52, 0, 'Kavi Sammelan Report', 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=600&q=80', 'kavi-sammel-report', 'Annual poetry recitation competition witnessed emotional performances on patriotic and social themes.', '<p>The Hindi Department organized the annual Kavi Sammelan (poetry recitation festival) with the theme \"Viksit Bharat\" - Developed India. Students from Grades 6 to 12 participated with great enthusiasm.</p><h3>The Stage</h3><p>The auditorium was decorated in saffron, white, and green. A traditional diya was lit by our Chief Guest, renowned poet Dr. Ramesh Chandra Tiwari from the state university.</p><h3>Performances</h3><p>Grade 6 started with cute national integration poems, setting a warm tone. The middle school students presented powerful verses on environmental protection and digital India. The senior students tackled weighty themes like farmers\' welfare, women empowerment, and the vision for 2047.</p><h3>Highlights</h3><p>Shreya from Grade 11A delivered an emotional rendition of \"Mera India\" that brought tears to many eyes. The duet performance by Rohan and Kashish from Grade 9B on \"Vikas ka Path\" won the audience vote with a thunderous standing ovation.</p><h3>Prize Distribution</h3><p>Dr. Tiwari praised the students\' diction, emotion, and choice of poetry. \"These young voices carry the future of Hindi literature,\" he remarked. Prizes were distributed for Best Poem, Best Recitation, and Best Theme Presentation categories.</p><p>The Kavi Sammelan concluded with the national anthem sung by all participants together, leaving everyone in a patriotic mood.</p>', NULL, '2026-08-10', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1),
(117, 108, 52, 0, 'Mock Parliament Session', 'https://images.unsplash.com/photo-1575325534526-d7e43e0a1c7b?w=600&q=80', 'mock-parliament-session', 'Grade 11 students experienced democracy in action with a full mock parliament session - debating a real education bill.', '<p>The Social Science Department conducted a Mock Parliament session for Grade 11 students as part of their Political Science curriculum. The event simulated a full Lok Sabha sitting with all protocols.</p><h3>Roles and Setup</h3><p>Students were assigned roles: Speaker, Prime Minister, Leader of Opposition, Cabinet Ministers, Backbenchers, and the Treasury Bench. The hall was arranged in the horseshoe pattern mirroring Parliament House, complete with a central well and ministerial seating.</p><h3>The Bill</h3><p>The debate centered on an \"Education Amendment Bill, 2026\" - a fictional bill proposing mandatory coding classes from Grade 3. This was chosen to make the debate relatable and passionate!</p><h3>The Session</h3><p>The Prime Minister\'s opening address was formal and persuasive. The Leader of Opposition raised valid concerns about rural school infrastructure. \"Hypothetically, does the Hon\'ble PM expect a village school without electricity to teach Python?\" - this question got laughter and applause.</p><p>The session saw points of order, adjournment motions, and even a brief suspension of a rowdy \"MP\" who was heckling. The Speaker maintained perfect decorum throughout.</p><h3>The Vote</h3><p>The bill passed 42-18 with amendments for a phased implementation timeline. The students voted with small paper chits in a mock division.</p><p>Reflecting afterwards, students said they understood parliamentary procedures, the importance of debate, and democracy\'s messy beauty far better than any textbook chapter could teach.</p>', NULL, '2026-09-10', '2026-09-15 17:21:05', 1, '2026-09-15 17:21:05', NULL, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `current_openings`
--

DROP TABLE IF EXISTS `current_openings`;
CREATE TABLE IF NOT EXISTS `current_openings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_name` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `number_of_posts` int NOT NULL DEFAULT '1',
  `status` int NOT NULL DEFAULT '1' COMMENT '0=Inactive,1=Active',
  `sequence_no` int NOT NULL DEFAULT '1',
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `current_openings`
--

INSERT INTO `current_openings` (`id`, `post_name`, `number_of_posts`, `status`, `sequence_no`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(1, 'test', 1, 1, 1, '2025-12-29 11:46:24', 7, '2025-12-29 11:46:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facility_media`
--

DROP TABLE IF EXISTS `facility_media`;
CREATE TABLE IF NOT EXISTS `facility_media` (
  `id` int NOT NULL AUTO_INCREMENT,
  `facility_id` int NOT NULL COMMENT 'FK to content.id',
  `media_type` enum('image','youtube') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'image',
  `value` varchar(255) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Image filename OR YouTube video ID',
  `caption` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int DEFAULT '0',
  `created_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_facility_id` (`facility_id`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Media gallery for facilities (images + YouTube videos)';

--
-- Dumping data for table `facility_media`
--

INSERT INTO `facility_media` (`id`, `facility_id`, `media_type`, `value`, `caption`, `sort_order`, `created_date`, `created_by`) VALUES
(1, 75, 'image', 'DSC_0436-2048x1365.jpg', 'Main Science Lab Block', 1, '2026-09-15 15:33:41', NULL),
(2, 75, 'image', 'DSC_6659.jpg', 'Students performing experiments', 2, '2026-09-15 15:33:41', NULL),
(3, 75, 'image', 'DSC_7176.jpg', 'Equipment display area', 3, '2026-09-15 15:33:41', NULL),
(4, 81, 'image', '61.jpg', 'Physics Lab - Workstations', 1, '2026-09-15 15:33:41', NULL),
(5, 81, 'image', 'h4.jpg', 'Optical Bench Setup', 2, '2026-09-15 15:33:41', NULL),
(6, 81, 'youtube', 'zUMtzetZGdA', 'Physics Lab Virtual Tour', 3, '2026-09-15 15:33:41', NULL),
(7, 82, 'image', 'grid-1.jpg', 'Titration Practicals in Progress', 1, '2026-09-15 15:33:41', NULL),
(8, 82, 'image', 'grid-2.jpg', 'Reagent Storage Area', 2, '2026-09-15 15:33:41', NULL),
(9, 82, 'youtube', 'RbBch3VZqyg', 'Chemistry Experiment Demonstration', 3, '2026-09-15 15:33:41', NULL),
(10, 76, 'image', 'Extra-Curricular-Activities.jpg', 'Annual Sports Day', 1, '2026-09-15 15:33:41', NULL),
(11, 76, 'image', 'DSC_7215.jpg', 'Cricket Practice Session', 2, '2026-09-15 15:33:41', NULL),
(12, 76, 'image', 'rangoli.jpg', 'Athletics Track', 3, '2026-09-15 15:33:41', NULL),
(13, 76, 'youtube', '8AfrVa9GEhs', 'Sports Day Highlights 2025', 4, '2026-09-15 15:33:41', NULL),
(14, 77, 'image', 'banner.jpg', 'School Bus Fleet', 1, '2026-09-15 15:33:41', NULL),
(15, 77, 'image', 'banner1.jpg', 'GPS-equipped Bus Interior', 2, '2026-09-15 15:33:41', NULL),
(16, 79, 'image', 'nsss.jpg', 'CCTV Control Room', 1, '2026-09-15 15:33:41', NULL),
(17, 79, 'image', 'nsss1.jpg', 'Fire Drill Mock Exercise', 2, '2026-09-15 15:33:41', NULL),
(18, 74, 'image', '229a2700c2b63b433b274366fc1de482.jpg', 'Reading Hall', 1, '2026-09-15 15:33:41', NULL),
(19, 74, 'image', 'divali.jpg', 'Digital Resource Section', 2, '2026-09-15 15:33:41', NULL),
(20, 80, 'image', '3a4e59_2743fdcbc70240d0927fdf2203789a94~mv2.jpg', 'KEDO Lab Setup', 1, '2026-09-15 15:33:41', NULL),
(21, 80, 'youtube', 'rfscVS0vtbw', 'Coding Workshop at KEDO Lab', 2, '2026-09-15 15:33:41', NULL),
(22, 81, 'image', 'a1.jpeg', '1', 0, '2026-09-15 10:14:32', 1),
(23, 81, 'image', 'a11.jpeg', '2', 0, '2026-09-15 10:15:03', 1),
(27, 94, 'image', 'Extra-Curricular-Activities.jpg', 'Cricket Team Victory', 1, '2026-09-15 16:11:13', NULL),
(28, 94, 'image', 'rangoli.jpg', 'Athletics Championship', 2, '2026-09-15 16:11:13', NULL),
(29, 94, 'image', 'divali.jpg', 'Kabaddi Tournament', 3, '2026-09-15 16:11:13', NULL),
(30, 94, 'image', 'DSC_7215.jpg', 'Basketball Finals', 4, '2026-09-15 16:11:13', NULL),
(31, 95, 'image', 'grid-1.jpg', 'CBSE Workshop Session', 1, '2026-09-15 16:11:13', NULL),
(32, 95, 'image', 'grid-2.jpg', 'Digital Training Program', 2, '2026-09-15 16:11:13', NULL),
(33, 95, 'image', '61.jpg', 'Faculty Retreat 2025', 3, '2026-09-15 16:11:13', NULL),
(34, 96, 'image', 'rangoli1.jpg', 'Art & Craft Workshop', 1, '2026-09-15 16:11:13', NULL),
(35, 96, 'image', 'rangoli2.jpg', 'Cultural Festival', 2, '2026-09-15 16:11:13', NULL),
(36, 96, 'image', 'h4.jpg', 'Science Exhibition', 3, '2026-09-15 16:11:13', NULL),
(37, 96, 'image', 'DSC_6659.jpg', 'Robotics Club Demo', 4, '2026-09-15 16:11:13', NULL),
(41, 98, 'image', 'nsss1.jpg', 'Health Camp', 1, '2026-09-15 17:06:34', NULL),
(42, 99, 'image', '61.jpg', 'School Rules Display', 1, '2026-09-15 17:06:34', NULL),
(43, 99, 'image', 'h4.jpg', 'Discipline Workshop', 2, '2026-09-15 17:06:34', NULL),
(44, 100, 'image', 'grid-1.jpg', 'MI Room Interior', 1, '2026-09-15 17:06:34', NULL),
(45, 100, 'image', 'grid-2.jpg', 'First Aid Training', 2, '2026-09-15 17:06:34', NULL),
(46, 101, 'image', 'images.jpg', 'RO Plant Installation', 1, '2026-09-15 17:06:34', NULL),
(47, 101, 'image', 'download.jpg', 'Water Quality Testing', 2, '2026-09-15 17:06:34', NULL),
(48, 102, 'image', 'DSC_6659.jpg', 'Dental Check-up Camp', 1, '2026-09-15 17:06:34', NULL),
(49, 102, 'image', 'DSC_7176.jpg', 'Vision Screening', 2, '2026-09-15 17:06:34', NULL),
(50, 109, 'image', 'https://images.unsplash.com/photo-1628595351080-dc1b2d5c9b1f?w=800&q=80', 'Volcano Model Display', 1, '2026-09-15 18:08:01', NULL),
(51, 109, 'image', 'https://images.unsplash.com/photo-1544376798-82aa6e03422d?w=800&q=80', 'Team at Science Fair', 2, '2026-09-15 18:08:01', NULL),
(52, 110, 'image', 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=800&q=80', 'Relay Race Victory', 1, '2026-09-15 18:08:01', NULL),
(53, 110, 'image', 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=800&q=80', 'Tug of War', 2, '2026-09-15 18:08:01', NULL),
(54, 110, 'image', 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&q=80', 'Prize Distribution', 3, '2026-09-15 18:08:01', NULL),
(55, 111, 'image', 'https://images.unsplash.com/photo-1515879218367-84db5cb356a6?w=800&q=80', 'Students Coding', 1, '2026-09-15 18:08:01', NULL),
(56, 111, 'image', 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=800&q=80', 'Calculator Project Demo', 2, '2026-09-15 18:08:01', NULL),
(57, 113, 'image', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&q=80', 'Balloon Rocket Experiment', 1, '2026-09-15 18:08:01', NULL),
(58, 113, 'image', 'https://images.unsplash.com/photo-1596448730893-bf5300e9706f?w=800&q=80', 'Egg Drop Challenge', 2, '2026-09-15 18:08:01', NULL),
(59, 115, 'image', 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=800&q=80', 'Practice Session', 1, '2026-09-15 18:08:01', NULL),
(60, 115, 'image', 'https://images.unsplash.com/photo-1580582932707-7a884eb0482e?w=800&q=80', 'Award Ceremony', 2, '2026-09-15 18:08:01', NULL),
(61, 116, 'image', 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=800&q=80', 'Stage Decoration', 1, '2026-09-15 18:08:01', NULL),
(62, 116, 'image', 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=800&q=80', 'Poetry Performance', 2, '2026-09-15 18:08:01', NULL),
(63, 117, 'image', 'https://images.unsplash.com/photo-1575325534526-d7e43e0a1c7b?w=800&q=80', 'Parliament Session', 1, '2026-09-15 18:08:01', NULL),
(64, 117, 'image', 'https://images.unsplash.com/photo-1555848962-6e7936aada?w=800&q=80', 'PM Opening Address', 2, '2026-09-15 18:08:01', NULL),
(65, 74, 'image', 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800&q=80', 'Library reading hall', 1, '2026-10-27 17:22:09', NULL),
(66, 74, 'image', 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&q=80', 'Book shelves', 2, '2026-10-27 17:22:09', NULL),
(67, 74, 'image', 'https://images.unsplash.com/photo-1481627834876-b78ba2cc4a9a?w=800&q=80', 'Students reading', 3, '2026-10-27 17:22:09', NULL),
(68, 74, 'image', 'https://images.unsplash.com/photo-1554945456-5432d0939c0c?w=800&q=80', 'Study desks', 4, '2026-10-27 17:22:09', NULL),
(69, 80, 'image', 'https://images.unsplash.com/photo-1522202179980-b75f40a6f6fe?w=800&q=80', 'KEDO Lab workspace', 1, '2026-10-27 17:22:09', NULL),
(70, 81, 'image', 'https://images.unsplash.com/photo-1635070040098-7bf488df9b89?w=800&q=80', 'Physics experiment', 1, '2026-10-27 17:22:09', NULL),
(71, 81, 'image', 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&q=80', 'Lab instruments', 2, '2026-10-27 17:22:09', NULL),
(72, 82, 'image', 'https://images.unsplash.com/photo-1615729947595-a378863d3bb5?w=800&q=80', 'Chemistry practical', 1, '2026-10-27 17:22:09', NULL),
(73, 82, 'image', 'https://images.unsplash.com/photo-1603120212373-8f5a1d906eb2?w=800&q=80', 'Test tube experiments', 2, '2026-10-27 17:22:09', NULL),
(74, 83, 'image', 'https://images.unsplash.com/photo-1516979187457-637abb4e60d8?w=800&q=80', 'Microscope work', 1, '2026-10-27 17:22:09', NULL),
(75, 83, 'image', 'https://images.unsplash.com/photo-1576086213365c723020654818507e85?w=800&q=80', 'Biology models', 2, '2026-10-27 17:22:09', NULL),
(76, 84, 'image', 'https://images.unsplash.com/photo-1635993902833-64d86b79b86f?w=800&q=80', 'Geometry models', 1, '2026-10-27 17:22:09', NULL),
(77, 86, 'image', 'https://images.unsplash.com/photo-1531482615713-2afd69097d98?w=800&q=80', 'Computer lab', 1, '2026-10-27 17:22:09', NULL),
(78, 86, 'image', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', 'Coding session', 2, '2026-10-27 17:22:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `job_application`
--

DROP TABLE IF EXISTS `job_application`;
CREATE TABLE IF NOT EXISTS `job_application` (
  `application_id` int NOT NULL AUTO_INCREMENT,
  `career_id` int DEFAULT NULL,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mobile` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resume` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_date` datetime DEFAULT NULL,
  PRIMARY KEY (`application_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE IF NOT EXISTS `media` (
  `id` int NOT NULL AUTO_INCREMENT,
  `file` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `content_id` int NOT NULL,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `message_templates`
--

DROP TABLE IF EXISTS `message_templates`;
CREATE TABLE IF NOT EXISTS `message_templates` (
  `template_id` int NOT NULL AUTO_INCREMENT,
  `template` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `from_name` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `from_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bcc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('sms','email') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'sms',
  `sequence_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_date` date DEFAULT NULL,
  `edited_date` datetime DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`template_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `message_templates`
--

INSERT INTO `message_templates` (`template_id`, `template`, `subject`, `from_name`, `from_email`, `bcc`, `cc`, `message`, `type`, `sequence_id`, `created_by`, `created_date`, `edited_date`, `edited_by`) VALUES
(1, 'Forgot Password', 'Forgot Password', '', '', '', '', 'Dear [[NAME]],<br />\r\n<br />\r\n<br />\r\nPlease find your new login details &ndash;&nbsp;<br />\r\n<strong>Login Url</strong>: [[LOGIN_URL]]<br />\r\n<strong>Username </strong>: [[USERNAME]]<br />\r\n<strong>Password </strong>: [[PASSWORD]]<br />\r\n<br />\r\nRegards,<br />\r\n[[SITENAME]]', 'email', NULL, 1, '2021-07-18', '2021-07-18 02:00:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
CREATE TABLE IF NOT EXISTS `modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `group_id` int NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `display_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'glyphicon glyphicon-th',
  `status` int NOT NULL DEFAULT '1',
  `menu_visible` int NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '999',
  `dashboard_visible` int NOT NULL DEFAULT '0',
  `edited_date` date DEFAULT NULL,
  `created_date` date DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `sort_order`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`) VALUES
(1, 8, 'CMS', 'CMS', 'admin_cms', 'glyphicon glyphicon-th', 1, 0, 999, 1, '2024-04-25', NULL, 1, 7),
(2, 8, 'Custom', 'Custom HTML', 'admin_custom', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2021-07-18', 1, 7),
(7, 8, 'Testimonials', 'Testimonials', 'admin_testimonial', 'glyphicon glyphicon-th', 1, 1, 15, 0, '2024-04-25', NULL, 1, 7),
(16, 8, 'PDF Uploads', 'PDF Uploads', 'admin_uploads', 'glyphicon glyphicon-th', 1, 1, 13, 0, '2024-04-25', '2021-11-24', 1, 7),
(20, 8, 'Success Story', 'Success Story', 'admin_success_story', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2021-12-15', 1, 7),
(25, 8, 'Post', 'Recent Activity', 'admin_post', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2021-12-16', 1, 7),
(31, 8, 'Gallery', 'Gallery', 'admin_gallery', 'glyphicon glyphicon-th', 1, 1, 10, 0, '2024-04-25', '2022-06-03', 1, 7),
(33, 8, 'Awards', 'Awards', 'admin_awards', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2022-06-03', 1, 7),
(36, 8, 'Links', 'Links', 'admin_links', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2024-01-21', 1, 7),
(37, 8, 'Announcement', 'Announcement', 'admin_announcement', 'glyphicon glyphicon-th', 1, 1, 3, 0, '2024-04-25', '2024-01-21', 1, 7),
(39, 8, 'IQAC', 'IQAC', 'admin_iqac', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2024-01-23', 1, 7),
(40, 8, 'Department', 'Department', 'admin_department', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2024-01-23', 1, 7),
(41, 8, 'Contact', 'Management & Staff', 'admin_contact', 'glyphicon glyphicon-th', 1, 1, 11, 0, '2024-04-25', '2024-01-23', 1, 7),
(42, 8, 'Top Faculty', 'Top Faculty', 'admin_top_faculty', 'glyphicon glyphicon-th', 0, 1, 999, 0, '2024-04-25', '2024-01-24', 1, 7),
(43, 8, 'Banner', 'Banner', 'admin_banner', 'glyphicon glyphicon-th', 1, 1, 4, 0, '2024-04-20', '2024-04-20', 7, NULL),
(44, 8, 'TC', 'TC', 'admin_tc', 'glyphicon glyphicon-th', 1, 1, 14, 0, '2024-04-25', '2024-04-25', 7, NULL),
(45, 8, 'Download', 'Download', 'admin_download', 'glyphicon glyphicon-th', 1, 1, 8, 0, '2024-04-25', '2024-04-25', 7, NULL),
(46, 8, 'Achievements', 'Achievements', 'admin_achievements', 'glyphicon glyphicon-th', 1, 1, 1, 0, '2024-04-25', '2024-04-25', 7, 7),
(47, 8, 'Facilities', 'Campus Review', 'admin_facilities', 'glyphicon glyphicon-th', 1, 1, 6, 0, '2024-04-25', '2024-04-25', 7, NULL),
(48, 8, 'Events', 'Events', 'admin_events', 'glyphicon glyphicon-th', 1, 1, 9, 0, '2025-12-27', '2025-12-27', 7, NULL),
(49, 8, 'Current Openings', 'Current Openings', 'admin_current_openings', 'glyphicon glyphicon-th', 1, 1, 7, 1, '2025-12-29', '2025-12-29', 7, NULL),
(50, 8, 'Activities', 'Activities', 'admin_activities', 'fa fa-trophy', 1, 1, 2, 0, NULL, '2026-09-15', NULL, NULL),
(51, 8, 'Life_at_gis', 'Life at GIS', 'admin_life_at_gis', 'fa fa-heart', 1, 1, 12, 0, NULL, '2026-09-15', NULL, NULL),
(52, 8, 'Blogs', 'Blogs', 'admin_blogs', 'fa fa-pencil-square-o', 1, 1, 5, 0, NULL, '2026-09-15', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `module_group`
--

DROP TABLE IF EXISTS `module_group`;
CREATE TABLE IF NOT EXISTS `module_group` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `selected_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sequence_no` int NOT NULL DEFAULT '1',
  `created_date` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `edited_date` datetime DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `module_group`
--

INSERT INTO `module_group` (`id`, `title`, `selected_id`, `icon`, `sequence_no`, `created_date`, `created_by`, `edited_date`, `edited_by`) VALUES
(8, 'Modules', 'modules', 'glyphicon glyphicon-dashboard', 4, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscriber`
--

DROP TABLE IF EXISTS `subscriber`;
CREATE TABLE IF NOT EXISTS `subscriber` (
  `subscriber_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`subscriber_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

DROP TABLE IF EXISTS `uploads`;
CREATE TABLE IF NOT EXISTS `uploads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `module` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'iqac',
  `file_name` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `category` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `class` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `edited_date` datetime NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_class_category` (`class`,`category`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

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
(20, 'academic_calendar', 'CifUnsigned_24_01_12_(1).pdf', 'academic_calendar', NULL, 'Academic Calendar 2015-16', '2024-01-13 06:59:10', '2024-01-13 06:59:10', 1, NULL),
(21, 'naac', 'printExternalShippingLabel.pdf', 'self_study_report', NULL, 'test', '2024-01-13 10:32:09', '2024-01-13 10:32:09', 1, NULL),
(22, 'academic_calendar', 'CifUnsigned_24_01_12_(1)1_(2).pdf', 'academic_calendar', NULL, '111', '2024-01-27 09:50:12', '2024-01-27 09:50:12', 1, NULL),
(23, 'iqac', 'test.pdf', 'iqac_composition', NULL, 'IQAC Composition 2020', '2024-02-08 15:25:53', '2024-02-08 15:25:53', 1, NULL),
(24, 'examination', 'dummy-pdf_2.pdf', 'exam_time_table', 'play_group', 'Test', '2025-12-29 11:09:19', '2025-12-29 11:09:19', 7, NULL),
(25, 'examination', 'Receipt-2285-6943.pdf', 'exam_time_table', 'play_group', 'Test2', '2025-12-29 11:11:19', '2025-12-29 11:11:19', 7, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL COMMENT 'User role id',
  `name` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(192) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  `photo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `quote` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_date` date DEFAULT NULL,
  `edited_date` date DEFAULT NULL,
  `created_by` int NOT NULL,
  `edited_by` datetime DEFAULT NULL,
  `sequence_no` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `role_id`, `name`, `mobile`, `email`, `password`, `status`, `photo`, `quote`, `created_date`, `edited_date`, `created_by`, `edited_by`, `sequence_no`) VALUES
(1, 0, 'SuperAdmin', '7828796979', 'spitechtesting@gmail.com', '1ab7bc8a726cd0f7137d190e474cdde7', 1, '', '', '0000-00-00', '2021-07-04', 1, '0000-00-00 00:00:00', 1),
(7, 1, 'Admin', '', 'superadmin@pronero.in', 'Meta@190712', 1, '', '', NULL, NULL, 0, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_permission`
--

DROP TABLE IF EXISTS `user_permission`;
CREATE TABLE IF NOT EXISTS `user_permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `module_id` int NOT NULL,
  `add_permission` int NOT NULL DEFAULT '0',
  `edit_permission` int NOT NULL DEFAULT '0',
  `delete_permission` int NOT NULL DEFAULT '0',
  `company_id` int NOT NULL DEFAULT '1',
  `view_permission` int NOT NULL DEFAULT '0',
  `export_permission` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `user_permission`
--

INSERT INTO `user_permission` (`id`, `user_id`, `module_id`, `add_permission`, `edit_permission`, `delete_permission`, `company_id`, `view_permission`, `export_permission`) VALUES
(1, 1, 1, 0, 0, 0, 1, 0, 0),
(2, 1, 2, 0, 0, 0, 1, 0, 0),
(3, 1, 7, 0, 0, 0, 1, 0, 0),
(4, 1, 16, 0, 0, 0, 1, 0, 0),
(5, 1, 20, 0, 0, 0, 1, 0, 0),
(6, 1, 25, 0, 0, 0, 1, 0, 0),
(7, 1, 31, 0, 0, 0, 1, 0, 0),
(8, 1, 33, 0, 0, 0, 1, 0, 0),
(9, 1, 36, 0, 0, 0, 1, 0, 0),
(10, 1, 37, 0, 0, 0, 1, 0, 0),
(11, 1, 39, 0, 0, 0, 1, 0, 0),
(12, 1, 40, 0, 0, 0, 1, 0, 0),
(13, 1, 41, 0, 0, 0, 1, 0, 0),
(14, 1, 42, 0, 0, 0, 1, 0, 0),
(15, 1, 43, 0, 0, 0, 1, 0, 0),
(16, 1, 44, 0, 0, 0, 1, 0, 0),
(17, 1, 45, 0, 0, 0, 1, 0, 0),
(18, 1, 46, 0, 0, 0, 1, 0, 0),
(19, 1, 47, 0, 0, 0, 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_role`
--

DROP TABLE IF EXISTS `user_role`;
CREATE TABLE IF NOT EXISTS `user_role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `edited_date` datetime DEFAULT NULL,
  `created_by` int NOT NULL DEFAULT '0',
  `edited_by` datetime DEFAULT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`role_id`, `role`, `created_date`, `edited_date`, `created_by`, `edited_by`) VALUES
(0, 'Super Admin', '2017-07-23 00:00:00', '2017-08-01 00:00:00', 1, NULL),
(1, 'Admin', NULL, NULL, 0, NULL),
(2, 'Operator', NULL, '2017-07-23 00:00:00', 1, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
