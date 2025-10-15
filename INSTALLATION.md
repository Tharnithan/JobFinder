# JobFinder - Installation & Testing Guide

## Quick Installation

### 1. Install Prerequisites
Make sure you have the following installed:
- **XAMPP** (or LAMP/WAMP/MAMP) which includes:
  - Apache Web Server
  - MySQL Database
  - PHP 7.4 or higher

### 2. Setup Database

1. Start Apache and MySQL in XAMPP Control Panel

2. Open phpMyAdmin (http://localhost/phpmyadmin)

3. Create the database by running the schema:
   - Click "SQL" tab
   - Copy contents of `database/schema.sql`
   - Click "Go"

4. (Optional) Load sample test data:
   - Click "SQL" tab
   - Copy contents of `database/sample_data.sql`
   - Click "Go"

### 3. Configure Application

1. Copy project to web server directory:
   - For XAMPP: Copy to `C:\xampp\htdocs\JobFinder`
   - For LAMP: Copy to `/var/www/html/JobFinder`

2. Update database configuration in `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');          // Default XAMPP user
   define('DB_PASS', '');               // Default XAMPP password is empty
   define('DB_NAME', 'jobfinder');
   ```

3. Set folder permissions (Linux/Mac):
   ```bash
   chmod 755 uploads/nic
   chmod 755 uploads/profile
   ```

### 4. Access the Application

Open your browser and navigate to:
```
http://localhost/JobFinder
```

## Test Accounts

If you loaded the sample data, you can use these test accounts:

### Student Accounts
- **Username:** john_student
- **Password:** password
- **Features:** Verified NIC and Bank, can apply for jobs

- **Username:** jane_student
- **Password:** password
- **Features:** Verified NIC and Bank, located in Kandy

### Employer Accounts
- **Username:** abc_company
- **Password:** password
- **Features:** Posted 3 jobs in Colombo

- **Username:** xyz_corp
- **Password:** password
- **Features:** Posted 2 jobs in Kandy

## Testing Workflow

### As a Student

1. **Register/Login:**
   - Go to http://localhost/JobFinder
   - Click "Register" and create a student account
   - Or login with: `john_student` / `password`

2. **Complete Profile:**
   - Navigate to "Profile"
   - Fill in university, student ID, year of study, and area
   - Click "Update Profile"

3. **NIC Verification:**
   - Go to "Dashboard"
   - Click "Submit NIC"
   - Enter NIC number in valid format:
     - New format: 12 digits (e.g., 199912345678)
     - Old format: 9 digits + V/X (e.g., 123456789V)
   - Upload front and back images (any JPG/PNG)
   - Submit for verification

4. **Bank Verification:**
   - Go to "Dashboard"
   - Click "Submit Bank Details"
   - Select bank, enter account details
   - Submit for verification

5. **Browse & Apply for Jobs:**
   - Click "Browse Jobs"
   - Filter by area or search
   - Click "View & Apply" on any job
   - Submit application with optional cover letter

6. **Track Applications:**
   - Go to "My Applications"
   - See status of all applications

### As an Employer

1. **Register/Login:**
   - Register as an employer
   - Or login with: `abc_company` / `password`

2. **Post a Job:**
   - Click "Post Job"
   - Fill in job details:
     - Job title
     - Description
     - Location/Area
     - Salary and payment type
     - Requirements
   - Click "Post Job"

3. **View Posted Jobs:**
   - Go to "My Jobs"
   - See all posted jobs and their status

4. **Review Applications:**
   - Click "View Applications" on any job
   - See student details, university info, and cover letters
   - View contact information to reach out

## Features to Test

### Security Features
- ✅ Password hashing (cannot see plain passwords in database)
- ✅ Input sanitization (try entering `<script>` tags - they should be escaped)
- ✅ SQL injection prevention (try `' OR '1'='1` in login)
- ✅ File upload validation (try uploading non-image files to NIC verification)

### Verification System
- ✅ Students cannot apply without NIC and Bank verification
- ✅ Verification status displayed on dashboard
- ✅ Multiple verification submissions allowed (pending status)

### Job Search
- ✅ Browse all jobs
- ✅ Filter by area
- ✅ Search by keywords
- ✅ Location-based job recommendations on student dashboard

### Application System
- ✅ Students can apply with cover letter
- ✅ Cannot apply twice to same job
- ✅ Application tracking with status
- ✅ Employers see all applicant details

## Common Issues & Solutions

### Issue: Database connection failed
**Solution:** 
- Check MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure `jobfinder` database exists

### Issue: File upload errors
**Solution:**
- Check folder permissions: `chmod 755 uploads/nic uploads/profile`
- Verify PHP upload settings in `php.ini`:
  ```ini
  upload_max_filesize = 10M
  post_max_size = 10M
  ```

### Issue: Cannot login
**Solution:**
- Check username and password
- Verify user exists in database
- Clear browser cookies/cache

### Issue: Pages not loading
**Solution:**
- Check Apache is running
- Verify correct URL (http://localhost/JobFinder)
- Check PHP error logs

## Database Management

### View all users:
```sql
SELECT user_id, username, email, user_type, is_verified FROM users;
```

### View jobs with employer names:
```sql
SELECT j.job_title, j.area, j.salary, u.full_name as employer 
FROM jobs j 
JOIN users u ON j.employer_id = u.user_id;
```

### View applications with details:
```sql
SELECT 
    u.full_name as student,
    j.job_title,
    ja.status,
    ja.applied_at
FROM job_applications ja
JOIN users u ON ja.student_id = u.user_id
JOIN jobs j ON ja.job_id = j.job_id;
```

### Manually verify NIC:
```sql
UPDATE nic_verification 
SET verification_status = 'verified', verified_at = NOW() 
WHERE user_id = 1;
```

### Manually verify Bank:
```sql
UPDATE bank_details 
SET verification_status = 'verified', verified_at = NOW() 
WHERE user_id = 1;
```

## Development Tips

### Enable PHP error display for debugging:
Add to top of PHP files during development:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Check database queries:
Add before `$stmt->execute()`:
```php
echo $stmt->sqlstate;
```

### Debug session issues:
```php
session_start();
var_dump($_SESSION);
```

## Next Steps

1. **Customize Design:** Modify `css/style.css` for your branding
2. **Add Email Notifications:** Integrate PHPMailer for application updates
3. **Payment Integration:** Add payment gateway for transactions
4. **Admin Panel:** Create admin interface for verification approval
5. **Mobile Optimization:** Further enhance responsive design

## Support

For issues or questions:
- Check the main README.md for project overview
- Review code comments in PHP files
- Inspect browser console for JavaScript errors
- Check Apache error logs for PHP errors

Happy Testing! 🚀
