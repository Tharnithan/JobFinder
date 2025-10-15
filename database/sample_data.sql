-- Sample test data for JobFinder database
-- Run this after creating the database schema
-- NOTE: All test accounts use the same password hash for convenience in testing
-- In production, each user should have unique password hashes

USE jobfinder;

-- Insert sample students
INSERT INTO users (username, email, password, user_type, full_name, phone, is_verified) VALUES
('john_student', 'john@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'John Doe', '0771234567', 1),
('jane_student', 'jane@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Jane Smith', '0777654321', 1);
-- Password for both test accounts: password

-- Insert sample employers
INSERT INTO users (username, email, password, user_type, full_name, phone, is_verified) VALUES
('abc_company', 'contact@abc.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer', 'ABC Company Ltd', '0112345678', 1),
('xyz_corp', 'hr@xyz.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer', 'XYZ Corporation', '0112223333', 1);
-- Password for both: password

-- Insert student details
INSERT INTO student_details (user_id, university, student_id_number, year_of_study, area) VALUES
(1, 'University of Colombo', 'UOC/2021/001', 2, 'Colombo'),
(2, 'University of Peradeniya', 'UOP/2020/050', 3, 'Kandy');

-- Insert NIC verifications (marked as verified for testing)
INSERT INTO nic_verification (user_id, nic_number, nic_front_image, nic_back_image, verification_status, verified_at) VALUES
(1, '199912345678', 'sample_front.jpg', 'sample_back.jpg', 'verified', NOW()),
(2, '200012345678', 'sample_front2.jpg', 'sample_back2.jpg', 'verified', NOW());

-- Insert bank details (marked as verified for testing)
INSERT INTO bank_details (user_id, bank_name, account_number, account_holder_name, branch_code, verification_status, verified_at) VALUES
(1, 'Bank of Ceylon', '123456789', 'John Doe', '001', 'verified', NOW()),
(2, 'Commercial Bank', '987654321', 'Jane Smith', '002', 'verified', NOW());

-- Insert sample jobs
INSERT INTO jobs (employer_id, job_title, job_description, area, salary, job_type, requirements, status) VALUES
(3, 'Data Entry Clerk', 'We are looking for a reliable data entry clerk to help with our administrative tasks. The role involves entering customer information into our database system.\n\nResponsibilities:\n- Enter data from source documents\n- Verify data accuracy\n- Maintain confidentiality\n\nThis is a part-time position suitable for students.', 'Colombo', 500.00, 'hourly', '- Good typing speed\n- Attention to detail\n- Basic computer skills\n- Available for at least 15 hours per week', 'active'),

(3, 'Customer Service Representative', 'Join our team as a part-time customer service representative. Handle customer inquiries via phone and email.\n\nYou will:\n- Answer customer questions\n- Process orders\n- Resolve complaints\n- Maintain customer records', 'Colombo', 600.00, 'hourly', '- Good communication skills\n- Fluent in English and Sinhala\n- Basic computer knowledge\n- Friendly and patient personality', 'active'),

(4, 'Social Media Assistant', 'Help manage our social media presence! Create content, respond to messages, and engage with followers.\n\nDuties:\n- Create and schedule social media posts\n- Respond to comments and messages\n- Track engagement metrics\n- Assist with content creation', 'Kandy', 15000.00, 'monthly', '- Familiar with Facebook, Instagram, Twitter\n- Creative writing skills\n- Knowledge of photo editing (Canva, Photoshop)\n- Available for flexible hours', 'active'),

(4, 'Tutoring Assistant', 'We need a tutoring assistant to help students with their homework and exam preparation in Mathematics and Science subjects.', 'Kandy', 800.00, 'hourly', '- Strong in Mathematics and Science\n- Patient and good at explaining concepts\n- Previous tutoring experience preferred\n- Available evenings and weekends', 'active'),

(3, 'Weekend Cashier', 'Looking for a responsible cashier to work on weekends at our retail store in Colombo.', 'Colombo', 5000.00, 'weekly', '- Previous cashier experience preferred\n- Good with numbers\n- Honest and reliable\n- Available Saturday and Sunday', 'active');

-- Insert sample applications
INSERT INTO job_applications (job_id, student_id, cover_letter, status) VALUES
(1, 1, 'I am very interested in this data entry position. I have excellent typing skills and attention to detail. I am available to work 20 hours per week and can start immediately.', 'pending'),
(2, 1, 'I would like to apply for the Customer Service Representative position. I have good communication skills in both English and Sinhala, and I enjoy helping people solve their problems.', 'accepted'),
(3, 2, 'I am a creative person with experience managing social media for my university club. I would love to bring my skills to your company and help grow your online presence.', 'pending');

-- Insert sample transaction (for demonstration)
INSERT INTO transactions (job_id, student_id, employer_id, amount, transaction_type, status) VALUES
(2, 1, 3, 4800.00, 'payment', 'completed');
