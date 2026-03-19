# CodeIgniter Registration & Dealer Management System

This is a complete CodeIgniter-based application for managing user registration, login, and dealer profiles with Bootstrap frontend.

## Features

- **User Registration**: Register as Employee or Dealer with email validation
- **User Login**: Secure login with email and password
- **Dealer Profile**: Dealers must complete their profile (City, State, Zip) on first login
- **Dealer List**: Employees can view and manage dealer information
- **Search & Filter**: Filter dealers by zip code with pagination
- **Edit Dealer**: Both Employees and Dealers can edit dealer profiles
- **Form Validation**: Client-side and server-side validation
- **AJAX Integration**: All forms use AJAX for seamless user experience
- **Bootstrap UI**: Responsive and modern Bootstrap 5 interface

## Setup Instructions

### Step 1: Database Setup

1. Open phpMyAdmin or your MySQL client
2. Run the following SQL command or import the `database.sql` file from the project root:

```sql
CREATE DATABASE IF NOT EXISTS ci_assignment;
USE ci_assignment;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('employee', 'dealer') NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    profile_completion TINYINT DEFAULT 0 COMMENT '0 = incomplete, 1 = complete',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type),
    INDEX idx_zip (zip)
);

INSERT INTO users (first_name, last_name, email, password, user_type, profile_completion) VALUES
('John', 'Doe', 'john@example.com', '$2y$10$KIXQoKjEpx.fL7BQYZ.tOubFDwI/yJxIXGaJLvnCXNf3D7.nNQgW.', 'employee', 1),
('Jane', 'Smith', 'jane@example.com', '$2y$10$KIXQoKjEpx.fL7BQYZ.tOubFDwI/yJxIXGaJLvnCXNf3D7.nNQgW.', 'dealer', 0);
```

**Note**: The sample passwords are for "password123" (hashed with bcrypt).

### Step 2: Configure Database Connection

Edit `application/config/database.php` and set your database credentials:

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'ci_assignment',
    'dbdriver' => 'mysqli',
    // ... other config
);
```

### Step 3: Access the Application

1. Start your Apache and MySQL servers (via XAMPP)
2. Navigate to your application URL (e.g., `http://localhost/Projects/ci-assignment/`)
3. You can now register new users or login with existing credentials

## User Workflows

### Employee Workflow
1. **Register** as Employee
2. **Login** with email and password
3. **View Dealer List** with pagination
4. **Search/Filter** dealers by Zip code
5. **Edit** dealer profiles (City, State, Zip)

### Dealer Workflow
1. **Register** as Dealer
2. **Login** with email and password
3. **Complete Profile** on first login (City, State, Zip required)
4. **View Dealer List** after profile completion
5. **Edit Own Profile** or view other dealers

## File Structure

```
application/
├── controllers/
│   ├── Auth.php              # Registration & Login
│   ├── Dealer.php            # Dealer management
│   └── Welcome.php
├── models/
│   └── User_model.php        # Database operations
├── views/
│   ├── register.html         # Registration form
│   ├── login.html            # Login form
│   ├── dealer_profile.html   # Dealer profile completion
│   ├── dealer_list.html      # Dealer list with edit modal
│   └── welcome_message.php
└── config/
    ├── database.php          # Database configuration
    └── routes.php            # Route configuration

database.sql                   # Database setup script
```

## Key Features Implementation

### 1. Form Validation
- **Client-side**: jQuery Validation Plugin
- **Server-side**: CodeIgniter Form Validation Library
- Email format validation (prevents incomplete emails like `test@gmail`)
- Password confirmation matching

### 2. Email Validation
- AJAX call to check if email is already registered
- Real-time feedback during registration
- Prevents duplicate email registration

### 3. Password Security
- Uses `password_hash()` with bcrypt algorithm
- Server-side password verification with `password_verify()`

### 4. Pagination
- Bootstrap-styled pagination
- Server-side pagination (10 dealers per page)
- Maintains filter parameters when paginating

### 5. Session Management
- User authentication via CodeIgniter sessions
- Auto-redirect to login if not authenticated
- Different dashboards for Employee and Dealer

### 6. AJAX Integration
- All forms submitted via AJAX
- No page reload for form submission
- Real-time validation feedback
- Success/failure alerts

## User Accounts (For Testing)

### Employee Account
- **Email**: john@example.com
- **Password**: password123

### Dealer Account
- **Email**: jane@example.com
- **Password**: password123
- Note: Complete profile on first login

## Route Mapping

| Route | Controller | Method | Description |
|-------|-----------|--------|-------------|
| `/auth/register` | Auth | register | Show registration form |
| `/auth/saveUser` | Auth | saveUser | Save new user (AJAX) |
| `/auth/checkEmailAjax` | Auth | checkEmailAjax | Check email availability (AJAX) |
| `/auth/login` | Auth | login | Show login form |
| `/auth/loginUser` | Auth | loginUser | Process login (AJAX) |
| `/auth/logout` | Auth | logout | Logout user |
| `/dealer/profile` | Dealer | profile | Show dealer profile form |
| `/dealer/saveProfile` | Dealer | saveProfile | Save dealer profile (AJAX) |
| `/dealer/list` | Dealer | list | Show dealer list (paginated) |
| `/dealer/edit/:id` | Dealer | edit | Get dealer details (AJAX) |
| `/dealer/update/:id` | Dealer | update | Update dealer (AJAX) |

## Security Measures

1. **SQL Injection Prevention**: Using CodeIgniter's query builder with parameterized queries
2. **Password Security**: Bcrypt hashing with password verification
3. **CSRF Protection**: CodeIgniter's built-in CSRF protection (can be enabled)
4. **Input Sanitization**: Using `$this->input->post('field', TRUE)` for XSS prevention
5. **Session Security**: Proper session management with user authentication checks

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Dependencies

- CodeIgniter 3.x
- Bootstrap 5.3.0 (via CDN)
- jQuery 3.6.0 (via CDN)
- jQuery Validation Plugin 1.19.5 (via CDN)
- Font Awesome 6.0.0 (via CDN)

## Notes

- All external libraries are loaded via CDN for ease of deployment
- Javascript validation is done on the client-side and server-side validations are also in place
- Database queries use CodeIgniter's Query Builder for security
- The application redirect users appropriately based on their login status and user type

## Troubleshooting

### Issue: Database connection error
- Check `application/config/database.php` credentials
- Ensure MySQL server is running
- Verify the database `ci_assignment` exists

### Issue: Session not working
- Check `application/config/config.php` for session configuration
- Ensure `/application/cache/` folder has write permissions

### Issue: Forms not submitting
- Check browser console for JavaScript errors
- Verify jQuery is loading correctly
- Check CodeIgniter logs in `/application/logs/`

## Future Enhancements

- Email verification during registration
- Password reset functionality
- User profile update (edit name, email, password)
- Admin panel for user management
- Transaction logging
- Export dealer list to CSV/Excel
- Multi-language support

---

**Created**: Assignment Implementation
**Last Updated**: 2024
