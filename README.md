# JobFinder
Part-Time Job Portal for University Students

## Overview
JobFinder is a web platform that enables students to discover part-time jobs by area. The platform incorporates secure registration with bank and NIC (National Identity Card) verification for secure transactions.

## Features

### For Students
- **User Registration & Login** with secure authentication
- **NIC Verification** - Upload and verify National Identity Card for identity confirmation
- **Bank Account Verification** - Secure bank details submission for payment processing
- **Job Search by Area** - Browse part-time jobs filtered by location
- **Job Applications** - Apply for jobs with optional cover letter
- **Application Tracking** - Monitor application status (pending, accepted, rejected)
- **Profile Management** - Update personal and academic information

### For Employers
- **User Registration & Login** as employer
- **Post Job Listings** - Create detailed job postings with location and salary information
- **Manage Jobs** - View and manage all posted jobs
- **Review Applications** - See applications with student details and cover letters
- **Applicant Information** - View student profiles, university details, and contact information

### Security Features
- Password hashing using PHP's password_hash()
- CSRF token protection functions
- Input sanitization to prevent XSS attacks
- Secure file upload handling with type and size validation
- SQL injection prevention using prepared statements

## Technologies Used
- **HTML** - Structure and content
- **CSS** - Styling and responsive design
- **PHP** - Server-side logic and business logic
- **MySQL** - Database management

## Database Schema
The application uses the following main tables:
- `users` - Store user accounts (students and employers)
- `student_details` - Additional student information
- `nic_verification` - NIC verification records with images
- `bank_details` - Secure bank account information
- `jobs` - Job listings posted by employers
- `job_applications` - Student applications to jobs
- `transactions` - Payment transaction records

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PHP extensions: mysqli, fileinfo

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/Tharnithan/JobFinder.git
   cd JobFinder
   ```

2. **Create the database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. **Configure database connection**
   - Update `config/database.php` with your database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'jobfinder');
   ```

4. **Set up file permissions**
   ```bash
   chmod 755 uploads/nic
   chmod 755 uploads/profile
   ```

5. **Configure web server**
   - Point document root to the project directory
   - Ensure mod_rewrite is enabled (for Apache)

6. **Access the application**
   - Open browser and navigate to `http://localhost/JobFinder`
   - Register as a student or employer
   - Complete verification process (students)
   - Start posting or applying for jobs!

## Project Structure
```
JobFinder/
├── config/              # Configuration files
│   └── database.php     # Database connection
├── css/                 # Stylesheets
│   └── style.css        # Main stylesheet
├── database/            # Database scripts
│   └── schema.sql       # Database schema
├── employer/            # Employer-specific pages
│   ├── dashboard.php
│   ├── post_job.php
│   ├── my_jobs.php
│   └── view_applications.php
├── includes/            # Shared PHP files
│   └── functions.php    # Helper functions
├── student/             # Student-specific pages
│   ├── dashboard.php
│   ├── browse_jobs.php
│   ├── job_details.php
│   ├── my_applications.php
│   ├── profile.php
│   ├── verify_nic.php
│   └── verify_bank.php
├── uploads/             # File uploads
│   ├── nic/            # NIC verification images
│   └── profile/        # Profile images
├── index.php           # Landing page
├── login.php           # Login page
├── register.php        # Registration page
├── jobs.php            # Public job listings
└── logout.php          # Logout handler
```

## Usage

### As a Student
1. Register an account selecting "Student" as user type
2. Login and complete your profile
3. Submit NIC verification (upload front and back images)
4. Submit bank account details for payments
5. Browse jobs by area
6. Apply for jobs with optional cover letter
7. Track application status in "My Applications"

### As an Employer
1. Register an account selecting "Employer" as user type
2. Login to employer dashboard
3. Post job listings with details and location
4. View and manage posted jobs
5. Review student applications
6. Contact students directly via provided information

## Security Considerations
- All passwords are hashed before storage
- User input is sanitized to prevent XSS
- SQL queries use prepared statements
- File uploads are validated for type and size
- CSRF tokens can be implemented for forms
- Uploaded files are stored with unique names

## Future Enhancements
- Payment gateway integration
- Email notifications
- Advanced search filters
- Rating and review system
- Real-time chat between students and employers
- Mobile application
- Admin panel for verification approval
- Automated NIC verification using OCR

## License
This project is created for educational purposes.

## Contact
For questions or support, please contact the development team.
