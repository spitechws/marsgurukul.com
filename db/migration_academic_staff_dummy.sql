-- Dummy data for Academic Staff page
-- Run this SQL in your database to see the design

INSERT INTO `contact` (`department`, `designation`, `qualification`, `name`, `photo`, `title`, `mobile`, `edited_date`, `created_date`, `created_by`, `message`, `subject`) VALUES
-- HODs
('english', 'hod', 'MA, B.Ed', 'Mrs. Sunita Sharma', '', 'Mrs', '9876543210', NOW(), NOW(), 1, 'English Department focuses on developing communication skills and literary appreciation.', 'English'),
('hindi', 'hod', 'MA, B.Ed', 'Mr. Ramesh Verma', '', 'Mr', '9876543211', NOW(), NOW(), 1, 'Hindi Department promotes Hindi literature and language skills.', 'Hindi'),
('mathematics', 'hod', 'MSc, B.Ed', 'Mr. Ajay Patel', '', 'Mr', '9876543212', NOW(), NOW(), 1, 'Mathematics Department builds strong analytical and problem-solving skills.', 'Mathematics'),
('science', 'hod', 'MSc, B.Ed', 'Dr. Priya Singh', '', 'Dr', '9876543213', NOW(), NOW(), 1, 'Science Department encourages scientific temper and hands-on learning.', 'Science'),
('social_science', 'hod', 'MA, B.Ed', 'Mr. Suresh Kumar', '', 'Mr', '9876543214', NOW(), NOW(), 1, 'Social Science Department develops awareness about society and history.', 'Social Science'),

-- Teachers
('english', 'teacher', 'MA English', 'Mrs. Anita Gupta', '', 'Mrs', '9876543220', NOW(), NOW(), 1, NULL, 'English'),
('english', 'teacher', 'MA, B.Ed', 'Mr. Vikram Rathore', '', 'Mr', '9876543221', NOW(), NOW(), 1, NULL, 'English'),
('hindi', 'teacher', 'MA Hindi', 'Mrs. Kavita Joshi', '', 'Mrs', '9876543222', NOW(), NOW(), 1, NULL, 'Hindi'),
('hindi', 'teacher', 'MA, B.Ed', 'Mr. Deepak Sahu', '', 'Mr', '9876543223', NOW(), NOW(), 1, NULL, 'Hindi'),
('mathematics', 'teacher', 'MSc Maths', 'Mr. Manoj Tiwari', '', 'Mr', '9876543224', NOW(), NOW(), 1, NULL, 'Mathematics'),
('mathematics', 'teacher', 'MSc, B.Ed', 'Mrs. Neha Pandey', '', 'Mrs', '9876543225', NOW(), NOW(), 1, NULL, 'Mathematics'),
('science', 'teacher', 'MSc Physics', 'Mr. Arvind Mishra', '', 'Mr', '9876543226', NOW(), NOW(), 1, NULL, 'Science'),
('science', 'teacher', 'MSc Chemistry', 'Mrs. Pooja Dewangan', '', 'Mrs', '9876543227', NOW(), NOW(), 1, NULL, 'Science'),
('science', 'teacher', 'MSc Biology', 'Mr. Sanjay Yadav', '', 'Mr', '9876543228', NOW(), NOW(), 1, NULL, 'Science'),
('social_science', 'teacher', 'MA History', 'Mrs. Sarita Bhatt', '', 'Mrs', '9876543229', NOW(), NOW(), 1, NULL, 'Social Science'),
('social_science', 'teacher', 'MA Geography', 'Mr. Rakesh Agrawal', '', 'Mr', '9876543230', NOW(), NOW(), 1, NULL, 'Social Science'),
('computer_science', 'teacher', 'MCA', 'Mr. Amit Kumar', '', 'Mr', '9876543231', NOW(), NOW(), 1, NULL, 'Computer Science'),
('sanskrit', 'teacher', 'MA Sanskrit', 'Pandit Hariom Shukla', '', 'Pandit', '9876543232', NOW(), NOW(), 1, NULL, 'Sanskrit'),

-- Admin Staff
('0', 'administrator', '', 'Mr. Rajendra Singh', '', 'Mr', '9876543200', NOW(), NOW(), 1, 'Welcome to Gurukul International School. Our admin team is committed to ensuring smooth operations and a supportive environment for every student and staff member.', NULL),
('0', 'teacher', '', 'Mrs. Meena Patel', '', 'Mrs', '9876543240', NOW(), NOW(), 1, NULL, 'Office Superintendent'),
('0', 'teacher', '', 'Mr. Kamal Nath', '', 'Mr', '9876543241', NOW(), NOW(), 1, NULL, 'Accountant'),
('0', 'teacher', '', 'Mrs. Suman Verma', '', 'Mrs', '9876543242', NOW(), NOW(), 1, NULL, 'Receptionist'),
('0', 'teacher', '', 'Mr. Gopal Krishna', '', 'Mr', '9876543243', NOW(), NOW(), 1, NULL, 'Librarian');
