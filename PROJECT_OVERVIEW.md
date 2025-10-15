# JobFinder - Project Overview

## Project Summary
A web-based part-time job portal designed for university students to discover employment opportunities by area, with secure registration incorporating bank and NIC verification for safe transactions.

## Key Technologies
- **Frontend:** HTML5, CSS3
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Architecture:** MVC-inspired structure

## Core Features Implemented

### 1. User Management
- Dual user types: Students and Employers
- Secure registration and authentication
- Password hashing with PHP's `password_hash()`
- Session management for logged-in users

### 2. Student Features
- **Profile Management:** Personal and academic information
- **NIC Verification:** Upload and verify National Identity Card
  - Accepts old format: 9 digits + V/X (e.g., 123456789V)
  - Accepts new format: 12 digits (e.g., 199912345678)
  - File upload with validation (JPG, PNG, PDF)
  - Verification status tracking (pending, verified, rejected)
- **Bank Verification:** Secure bank account details submission
  - Support for major Sri Lankan banks
  - Account verification workflow
  - Required for job applications
- **Job Discovery:**
  - Browse jobs by area/location
  - Search functionality
  - Filter by area
  - View detailed job descriptions
- **Job Applications:**
  - Apply with optional cover letter
  - Application status tracking
  - View application history

### 3. Employer Features
- **Job Posting:** Create detailed job listings
  - Job title and description
  - Location/area specification
  - Salary with payment type (hourly, daily, weekly, monthly)
  - Requirements section
- **Job Management:**
  - View all posted jobs
  - Track job status (active, closed, filled)
  - Manage job listings
- **Application Review:**
  - View all applicants
  - Access student profiles
  - Read cover letters
  - Student contact information

### 4. Security Features
- **Password Security:** Bcrypt hashing algorithm
- **Input Sanitization:** XSS prevention with `htmlspecialchars()`
- **SQL Injection Prevention:** Prepared statements with parameter binding
- **File Upload Security:**
  - Type validation (only images and PDFs)
  - Size limits (max 5MB)
  - Unique filename generation
- **CSRF Protection:** Token generation and verification functions
- **Session Security:** Secure session handling

### 5. Database Design
Seven interconnected tables:
1. **users** - Core user accounts
2. **student_details** - Student-specific information
3. **nic_verification** - NIC verification records
4. **bank_details** - Bank account information
5. **jobs** - Job listings
6. **job_applications** - Application submissions
7. **transactions** - Payment tracking

## Project Structure

```
JobFinder/
├── config/             # Configuration files
├── css/                # Stylesheets
├── database/           # Database schemas and sample data
├── employer/           # Employer-specific pages
├── includes/           # Shared PHP functions
├── student/            # Student-specific pages
├── uploads/            # User uploads (NIC images)
├── index.php           # Landing page
├── login.php           # Login page
├── register.php        # Registration page
├── jobs.php            # Public job listings
└── logout.php          # Logout handler
```

## Design Patterns & Best Practices

### Security Best Practices
✅ Never store plain-text passwords
✅ Use prepared statements for all database queries
✅ Sanitize all user input
✅ Validate file uploads
✅ Implement proper session management

### Code Organization
✅ Separation of concerns (student/employer directories)
✅ Reusable functions in includes/functions.php
✅ Consistent naming conventions
✅ Database connection abstraction

### User Experience
✅ Responsive design for mobile devices
✅ Clear navigation menus
✅ Helpful error messages
✅ Success confirmations
✅ Intuitive workflows

## Workflow Examples

### Student Journey
1. Register → 2. Complete Profile → 3. Verify NIC → 4. Verify Bank → 5. Browse Jobs → 6. Apply → 7. Track Applications

### Employer Journey
1. Register → 2. Login → 3. Post Job → 4. Review Applications → 5. Contact Students

## Verification System

### NIC Verification
- Students upload front and back images
- System validates NIC number format
- Status: not_submitted → pending → verified/rejected
- Required before applying for jobs

### Bank Verification
- Students submit bank account details
- Supports major Sri Lankan banks
- Status: not_submitted → pending → verified/rejected
- Required for payment processing

## Areas for Enhancement

### Immediate Improvements
- Email notification system
- Password reset functionality
- Profile picture uploads
- Advanced search filters

### Future Features
- Payment gateway integration
- Admin approval panel for verifications
- Rating and review system
- Real-time messaging
- Mobile application
- Automated NIC verification (OCR)

## Technical Specifications

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PHP extensions: mysqli, fileinfo

### Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

### Database Size Estimates
- Small deployment: <100MB
- Medium deployment: 100MB-1GB
- Large deployment: >1GB

## Performance Considerations
- Database indexing on frequently queried fields
- Prepared statement caching
- Session data optimization
- File storage organization

## Deployment Checklist
- [ ] Set up web server (Apache/Nginx)
- [ ] Install PHP and MySQL
- [ ] Create database and run schema
- [ ] Configure database credentials
- [ ] Set file upload permissions
- [ ] Test all user flows
- [ ] Enable SSL/HTTPS
- [ ] Configure backup system
- [ ] Set up monitoring

## Maintenance Tasks
- Regular database backups
- Monitor disk space (uploads folder)
- Review error logs
- Update dependencies
- Security patches

## Credits
Built with HTML, CSS, PHP, and MySQL as a comprehensive job portal solution for university students.
