# Quick Reference Guide

## Project Overview
CodeIgniter 3 Registration & Dealer Management System with Bootstrap 5 Frontend

## Quick Start (5 Minutes)

### 1. Import Database
```bash
mysql -u root < database.sql
```

### 2. Update Database Config
File: `application/config/database.php`
```php
'username' => 'root',
'password' => '',
'database' => 'ci_assignment',
```

### 3. Start Application
- Visit: `http://localhost/Projects/ci-assignment/`
- Register: `http://localhost/Projects/ci-assignment/auth/register`
- Login: `http://localhost/Projects/ci-assignment/auth/login`

## Test Credentials

| Account | Email | Password | Type |
|---------|-------|----------|------|
| Employee | john@example.com | password123 | Employee |
| Dealer | jane@example.com | password123 | Dealer |

## File Organization

### Controllers (Business Logic)
```
application/controllers/
├── Auth.php          ← Registration, Login, Logout
├── Dealer.php        ← Dealer Profile, List, Edit
└── Welcome.php
```

### Models (Database)
```
application/models/
└── User_model.php    ← All database operations
```

### Views (UI)
```
application/views/
├── register.html          ← Registration form
├── login.html             ← Login form
├── dealer_profile.html    ← Dealer profile completion
├── dealer_list.html       ← Dealer list & edit modal
└── welcome_message.php
```

## Key Functions Reference

### Auth Controller

**Register View**
```php
Auth::register()
// Shows registration form
```

**Save User**
```php
Auth::saveUser()
// POST /auth/saveUser
// Saves new user with validation
```

**Check Email AJAX**
```php
Auth::checkEmailAjax()
// POST /auth/checkEmailAjax
// Checks if email exists (for registration)
```

**Login View**
```php
Auth::login()
// Shows login form
```

**Login User**
```php
Auth::loginUser()
// POST /auth/loginUser
// Authenticates user and sets session
```

**Logout**
```php
Auth::logout()
// GET /auth/logout
// Destroys session
```

### Dealer Controller

**Profile Form**
```php
Dealer::profile()
// Shows dealer profile completion form
// Restricted to dealers only
```

**Save Profile**
```php
Dealer::saveProfile()
// POST /dealer/saveProfile
// Saves dealer city, state, zip
```

**List Dealers**
```php
Dealer::listDealers()
// GET /dealer/list
// GET /dealer/list/:page
// Shows paginated dealer list with optional zip filter
```

**Edit Dealer**
```php
Dealer::edit($id)
// GET /dealer/edit/:id
// Returns dealer data as JSON (AJAX)
```

**Update Dealer**
```php
Dealer::update($id)
// POST /dealer/update/:id
// Updates dealer profile with validation
```

### User Model

**Insert User**
```php
User_model::insertUser($data)
// Inserts new user into database
```

**Check Email**
```php
User_model::checkEmail($email)
// Returns user if email exists, null otherwise
```

**Login User**
```php
User_model::loginUser($email, $password)
// Verifies password and returns user if valid
```

**Get User By ID**
```php
User_model::getUserById($id)
// Returns user object by ID
```

**Get Dealers**
```php
User_model::getDealers($limit, $start, $zip)
// Returns paginated dealer list, optionally filtered by zip
```

**Count Dealers**
```php
User_model::countDealers($zip)
// Returns total dealer count, optionally filtered by zip
```

**Update Dealer**
```php
User_model->updateDealer($id, $data)
// Updates dealer profile data
```

**Get Dealer By ID**
```php
User_model::getDealerById($id)
// Returns specific dealer
```

## Validation Rules

### Registration Rules
```
first_name:      required, alpha_spaces, min 2, max 100
last_name:       required, alpha_spaces, min 2, max 100
email:           required, valid email, unique
password:        required, min 6 chars
confirm_password: required, must match password
user_type:       required, employee or dealer
```

### Dealer Profile Rules
```
city:   required, alpha_spaces, min 2, max 100
state:  required, alpha_spaces, min 2, max 100
zip:    required, numeric, exactly 5 digits
```

### Login Rules
```
email:    required, valid email
password: required, min 6 chars
```

## Session Variables

After login, the following session data is available:

```php
$this->session->userdata('user')        // Full user object
$this->session->userdata('user_id')     // User ID
$this->session->userdata('user_type')   // 'employee' or 'dealer'
```

In views:
```php
<?php echo $this->session->userdata('user')->first_name; ?>
```

## AJAX Calls from Forms

All forms use AJAX with jQuery:

```javascript
$.ajax({
    url: "<?php echo base_url('controller/method'); ?>",
    type: "POST",
    data: $('#formId').serialize(),
    dataType: 'json',
    success: function(response) {
        if (response.status === 'success') {
            // Handle success
        } else {
            // Handle error
        }
    }
});
```

## Pagination Configuration

Located in: `Dealer::listDealers()`

```php
$config['base_url'] = base_url('dealer/listDealers');
$config['total_rows'] = $total_dealers;
$config['per_page'] = 10;  // Items per page
$config['uri_segment'] = 3; // Page number position in URL
```

## External CDN Resources

All loaded from CDN for easy deployment:

- Bootstrap 5.3.0 - UI Framework
- jQuery 3.6.0 - AJAX & DOM
- jQuery Validation - Form Validation
- Font Awesome 6.0.0 - Icons

## Common Tasks

### Add New Form Field to Registration
1. Add `<input>` in `register.html`
2. Add validation rule in `Auth::saveUser()`
3. Add database column to `users` table
4. Update `User_model::insertUser()` if needed

### Add New Validation Rule
1. Define rule in `Auth::*` or `Dealer::*` method:
```php
$this->form_validation->set_rules('field', 'Label', 'required|custom_rule');
```

### Add Custom Email Validation
In `register.html` or anywhere:
```javascript
$.ajax({
    url: "<?php echo base_url('auth/checkEmailAjax'); ?>",
    type: "POST",
    data: { email: 'test@example.com' }
});
```

### Modify Pagination Style
Edit `Dealer::listDealers()`:
```php
$config['full_tag_open'] = '';    // HTML before pagination
$config['num_tag_open'] = '';     // HTML before page number
// etc.
```

### Check User Permission
In controller:
```php
$user_type = $this->session->userdata('user_type');
if ($user_type != 'employee') {
    show_error('Unauthorized', 403);
}
```

## Common Issues & Solutions

### Can't connect to database
- Check credentials in `application/config/database.php`
- Verify MySQL server is running
- Confirm `ci_assignment` database exists

### Session not persisting
- Check `/application/cache/` folder permissions
- Verify session config in `application/config/config.php`
- Check browser cookies are enabled

### AJAX not working
- Check jQuery is loaded (F12 console)
- Verify form ID exists and matches JavaScript
- Check browser console for JavaScript errors

### Form not validating
- Ensure jQuery Validation plugin is loaded
- Check form has `id="formId"` attribute
- Verify validation rules are correct syntax

### Pagination not working
- Check `uri_segment` matches URL structure
- Verify `base_url` is correct
- Ensure query builder library is loaded

## Security Best Practices Implemented

✓ Password hashing with bcrypt
✓ Session-based authentication
✓ Input sanitization (XSS prevention)
✓ SQL injection prevention (parameterized queries)
✓ Email validation
✓ Permission checks (role-based access)
✓ Server-side form validation

## Performance Tips

- Database has indexes on: email, user_type, zip
- Pagination limits queries to 10 results
- AJAX prevents full page reloads
- CSS/JS loaded from CDN

## Useful Commands

```bash
# Import database
mysql -u root ci_assignment < database.sql

# View logs
tail -f application/logs/log-*.php

# Clear cache
rm -rf application/cache/*

# Check file permissions
ls -la application/cache/
```

## Documentation Files

- `README_SETUP.md` - Complete setup guide
- `TESTING_GUIDE.md` - Comprehensive testing checklist
- `QUICK_REFERENCE.md` - This file

## Support URLs

- CodeIgniter Docs: https://codeigniter.com/userguide3/
- Bootstrap Docs: https://getbootstrap.com/docs/5.3/
- jQuery Docs: https://api.jquery.com/
- jQuery Validation: https://jquery.validate.com/

---

**Quick Tip**: Use your IDE's find function (Ctrl+F) to quickly locate functions across files.

**Version**: 1.0
**Last Updated**: 2024
