# CodeIgniter Assignment - User Registration and Dealer Management System

## Assignment Requirements

### Step 1 – Setup CI on your Machine
✅ CodeIgniter 3.1.13 is installed and configured

### Step 2 – Create a Database and link it to CI
✅ Database configuration is set in `application/config/database.php`
- Database: `ci_assignment`
- Host: `localhost`
- Username: `root`
- Password: (empty)

### Step 3 – Registration and Login Module
✅ **Registration Fields:**
- First Name ✅
- Last Name ✅
- Email ✅
- Password ✅
- User Type (Employee/Dealer) ✅

✅ **Login:** Email and Password authentication

### Step 4 – Dealer Profile Setup
✅ If User type is Dealer, first login prompts for City, State, and Zip code

### Step 5 – Dealer List and Filtering
✅ Employee can view dealer list and filter/search by Zip code

### Step 6 – Edit Dealer Information
✅ Both Employee and Dealer can edit Dealer's City, State, and Zip

## Technical Requirements Met

✅ **JavaScript validation** for forms
✅ **Controller form validation** using CodeIgniter's Form Validation
✅ **AJAX email uniqueness check** during registration
✅ **AJAX form submission** for all forms
✅ **.html extension** for view files (not .php)
✅ **No incomplete email addresses** (validation prevents synkrama@gmail)
✅ **Success/Fail alerts** using Bootstrap alerts
✅ **Valid variable names** throughout the codebase
✅ **Server-side pagination** for dealer list

## Database Setup Instructions

1. **Start XAMPP/MySQL Server**
   - Start Apache and MySQL from XAMPP control panel

2. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create database: `ci_assignment`

3. **Create Users Table**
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

4. **Import Sample Data**
   - Or run the SQL commands from `database_setup.sql`

## 📊 **Database Table Structure:**

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary Key, Auto Increment |
| `first_name` | VARCHAR(50) | User's first name |
| `last_name` | VARCHAR(50) | User's last name |
| `email` | VARCHAR(100) | Unique email address |
| `password` | VARCHAR(255) | Hashed password |
| `user_type` | ENUM('employee', 'dealer') | User role |
| `city` | VARCHAR(100) | Dealer's city |
| `state` | VARCHAR(100) | Dealer's state |
| `zip` | VARCHAR(20) | Dealer's zip code |
| `is_profile_complete` | TINYINT(1) | Profile completion status (0/1) |
| `created_at` | TIMESTAMP | Registration timestamp |
| `updated_at` | TIMESTAMP | Last update timestamp |

## Application URLs

- **Home/Welcome:** `http://localhost/Projects/ci-assignment/`
- **Registration:** `http://localhost/Projects/ci-assignment/index.php/register` or `http://localhost/Projects/ci-assignment/index.php/auth/register`
- **Login:** `http://localhost/Projects/ci-assignment/index.php/login` or `http://localhost/Projects/ci-assignment/index.php/auth/login`
- **Dealer Profile:** `http://localhost/Projects/ci-assignment/index.php/dealer/profile`
- **Dealer List:** `http://localhost/Projects/ci-assignment/index.php/dealer/list`

## Test Accounts

**Employee Account:**
- Email: `john@example.com`
- Password: `password`

**Dealer Accounts:**
- Email: `jane@example.com` (has profile data)
- Email: `bob@example.com` (has profile data)
- Email: `alice@example.com` (has profile data)
- Email: `charlie@example.com` (has profile data)
- Password: `password` (for all accounts)

## Features Implemented

### User Registration
- Form validation (client-side and server-side)
- Email uniqueness check via AJAX
- Password confirmation
- User type selection (Employee/Dealer)
- Success/error messaging

### User Login
- Email/password authentication
- Session management
- Redirect based on user type
- Dealer profile completion check

### Dealer Profile Management
- First-time login profile setup for dealers
- Profile editing for dealers and employees
- Form validation and AJAX submission

### Dealer List (Employee Only)
- Paginated dealer list
- Zip code filtering
- Edit functionality for each dealer
- Responsive Bootstrap design

### Security Features
- Password hashing with bcrypt
- Session-based authentication
- CSRF protection
- Input validation and sanitization

### Technical Features
- MVC architecture
- AJAX-powered interactions
- Bootstrap 5 responsive design
- jQuery validation
- Server-side pagination
- MySQL database with proper indexing

## File Structure

```
application/
├── config/
│   ├── database.php      # Database configuration
│   └── routes.php        # URL routing
├── controllers/
│   ├── Auth.php          # Authentication controller
│   └── Dealer.php        # Dealer management controller
├── models/
│   └── User_model.php    # User data model
└── views/
    ├── login.html        # Login page
    ├── register.html     # Registration page
    ├── dealer_profile.html   # Dealer profile page
    └── dealer_list.html      # Dealer list page
```

## Technologies Used

- **Backend:** CodeIgniter 3.1.13 (PHP Framework)
- **Frontend:** Bootstrap 5.3.0, jQuery 3.6.0
- **Database:** MySQL 8.0
- **Server:** XAMPP (Apache, MySQL, PHP)
- **Validation:** jQuery Validation Plugin
- **Icons:** Font Awesome 6.0

## Development Notes

- All view files use `.html` extension as required
- JavaScript handles URL construction dynamically
- AJAX calls use relative paths for flexibility
- Form validation includes both client and server-side checks
- Pagination is implemented server-side for performance
- Passwords are properly hashed using PHP's password_hash()

## Running the Application

1. Start XAMPP (Apache + MySQL)
2. Import `database_setup.sql` into `ci_assignment` database
3. Access: `http://localhost/Projects/ci-assignment/`
4. Register a new account or use test accounts above

The application fully meets all assignment requirements with additional features for better user experience and security.
