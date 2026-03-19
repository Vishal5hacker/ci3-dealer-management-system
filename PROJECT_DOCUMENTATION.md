# CodeIgniter Assignment - User Registration & Dealer Management System

##  Project Overview

This is a complete CodeIgniter 3.x web application that implements user registration, login, and dealer profile management system with the following features:

- **User Registration & Authentication**
- **Dealer Profile Completion**
- **Dealer Listing with Zip Code Filtering**
- **Dealer Profile Editing**
- **AJAX Validation**
- **Pagination**
- **Session Management**

##  Technologies Used

- **Framework:** CodeIgniter 3.x
- **Frontend:** Bootstrap 5.3.0, jQuery 3.6.0, jQuery Validation Plugin
- **Backend:** PHP 8.x, MySQL 8.x
- **Server:** XAMPP (Apache + MySQL)

##  Project Structure

```
ci-assignment/
├── application/
│   ├── config/
│   │   ├── config.php          # Main configuration
│   │   ├── database.php        # Database settings
│   │   ├── autoload.php        # Auto-load libraries
│   │   └── routes.php          # URL routing
│   ├── controllers/
│   │   ├── Auth.php            # Authentication (Register/Login)
│   │   └── Dealer.php          # Dealer management
│   ├── models/
│   │   └── User_model.php      # Database operations
│   ├── views/
│   │   ├── register.html       # Registration form
│   │   ├── login.html          # Login form
│   │   ├── dealer_profile.html # Profile completion
│   │   ├── dealer_list.html    # Dealer listing
│   │   └── welcome_message.php # Welcome page
│   └── logs/                   # Application logs
├── system/                     # CodeIgniter core files
├── database_setup.sql          # Database schema
├── setup_database.php          # Database setup script
├── composer.json               # Dependencies
└── index.php                   # Entry point
```

##  Installation & Setup

### Prerequisites
- XAMPP installed
- PHP 8.x
- MySQL 8.x
- Composer (optional)

### Step 1: Database Setup
1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Create database: `ci_assignment`
5. Import `database_setup.sql` or run the setup script:
   ```bash
   cd /path/to/project
   php setup_database.php
   ```

### Step 2: Project Setup
1. Place project in XAMPP htdocs:
   ```
   C:\xampp\htdocs\ci-assignment\
   ```
2. Update database config in `application/config/database.php`:
   ```php
   $db['default'] = array(
       'hostname' => '127.0.0.1:3307', // XAMPP MySQL port
       'username' => 'root',
       'password' => '',
       'database' => 'ci_assignment',
   );
   ```

### Step 3: Access Application
- Main URL: `http://localhost/ci-assignment/`
- With index.php: `http://localhost/ci-assignment/index.php/`

##  User Roles & Features

### 1. Employee User
- Can register/login
- Directly access dealer list after login
- Can view all dealers
- Can filter dealers by zip code
- Can edit dealer profiles

### 2. Dealer User
- Can register/login
- Must complete profile (city/state/zip) after first login
- Can access dealer list after profile completion
- Can filter dealers by zip code
- Cannot edit other dealers (only employees can)

##  Application Flow

### Registration Flow
```
User visits site
    ↓
Clicks "Register"
    ↓
Fills registration form (Name, Email, Password, User Type)
    ↓
AJAX email validation (checks if email exists)
    ↓
Form submission → Database save
    ↓
Auto-login → Redirect based on user type
```

### Login Flow
```
User visits site
    ↓
Clicks "Login"
    ↓
Fills login form (Email, Password)
    ↓
AJAX authentication
    ↓
Success → Redirect based on user type and profile status
```

### Dealer Profile Completion Flow
```
Dealer Login
    ↓
Check: is_profile_complete = 0?
    ↓
YES → Show profile completion form
    ↓
Dealer fills: City, State, Zip Code
    ↓
AJAX save → Update database
    ↓
is_profile_complete = 1
    ↓
Redirect to dealer list
```

### Dealer Listing Flow
```
User accesses /dealer/list
    ↓
Optional: Zip code filter
    ↓
Load dealers from database (paginated)
    ↓
Display in table format
    ↓
Employees can edit any dealer
    ↓
Dealers can only view
```

##  Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('employee', 'dealer') NOT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    zip VARCHAR(20) NULL,
    is_profile_complete TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Sample Data
```sql
-- Employee (profile always complete)
INSERT INTO users (first_name, last_name, email, password, user_type, is_profile_complete)
VALUES ('John', 'Doe', 'john@example.com', '$2y$10$hash', 'employee', 1);

-- Dealer (needs profile completion)
INSERT INTO users (first_name, last_name, email, password, user_type, is_profile_complete)
VALUES ('Jane', 'Smith', 'jane@example.com', '$2y$10$hash', 'dealer', 0);
```

##  Key Features Implementation

### 1. AJAX Email Validation
- Real-time email availability check
- Prevents duplicate registrations
- Client-side validation with jQuery

### 2. Profile Completion Logic
- Automatic redirect for incomplete profiles
- Server-side validation
- Session management

### 3. Zip Code Filtering
- GET parameter based filtering
- Pagination support
- Clear filter option

### 4. Security Features
- Password hashing (bcrypt)
- XSS protection
- CSRF protection
- Input sanitization
- Session security

### 5. Responsive Design
- Bootstrap 5 framework
- Mobile-friendly interface
- Clean, professional UI

##  Configuration Files

### Routes (`application/config/routes.php`)
```php
$route['default_controller'] = 'welcome';
$route['register'] = 'auth/register';
$route['login'] = 'auth/login';
$route['auth/saveUser'] = 'auth/saveUser';
$route['auth/loginUser'] = 'auth/loginUser';
$route['dealer/profile'] = 'dealer/profile';
$route['dealer/saveProfile'] = 'dealer/saveProfile';
$route['dealer/list'] = 'dealer/list';
```

### Autoload (`application/config/autoload.php`)
```php
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['helper'] = array('url', 'form');
```

##  Testing the Application

### Test Case 1: Employee Registration & Access
1. Register as Employee
2. Login → Should go to dealer list
3. Test zip filtering
4. Test dealer editing

### Test Case 2: Dealer Registration & Profile Completion
1. Register as Dealer
2. Login → Should go to profile completion
3. Fill city/state/zip
4. Save → Should go to dealer list
5. Logout & login again → Should go directly to dealer list

### Test Case 3: Validation Testing
1. Try registering with existing email
2. Try incomplete profile submission
3. Try invalid zip codes
4. Test session expiry

##  Common Issues & Solutions

### Issue: MySQL Connection Failed
**Solution:**
- Ensure MySQL is running in XAMPP
- Check port (default: 3307 for XAMPP)
- Verify database name: `ci_assignment`

### Issue: Page Not Found (404)
**Solution:**
- Ensure `index.php` is included in URLs
- Check `.htaccess` for URL rewriting
- Verify routes in `routes.php`

### Issue: Profile Not Saving
**Solution:**
- Check database connection
- Verify table columns exist
- Check PHP error logs
- Ensure session is active

### Issue: AJAX Not Working
**Solution:**
- Check browser console for errors
- Verify jQuery is loaded
- Check baseURL in JavaScript
- Ensure CSRF token if enabled

## 📝 Code Quality Features

- **MVC Architecture** - Proper separation of concerns
- **Input Validation** - Both client and server-side
- **Error Handling** - Try-catch blocks and logging
- **Security** - XSS, CSRF protection
- **Performance** - Pagination, indexed database queries
- **Maintainability** - Clean code, comments, documentation

## 🎓 Learning Outcomes

This project demonstrates:
- Full-stack web development
- Framework usage (CodeIgniter)
- Database design and queries
- AJAX implementation
- Session management
- User authentication
- Form validation
- Responsive design
- Security best practices

## 📞 Support

For any issues:
1. Check PHP error logs: `application/logs/`
2. Check MySQL error logs
3. Verify XAMPP services are running
4. Test database connection manually

---

**Project Completed By:** [Your Name]
**Date:** March 18, 2026
**Framework:** CodeIgniter 3.x
**Status:** ✅ Complete & Functional</content>
<parameter name="filePath">c:\xampp\htdocs\Projects\ci-assignment\README.md