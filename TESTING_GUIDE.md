# CodeIgniter Assignment - Testing & API Guide

## Complete Testing Checklist

### Phase 1: Database & Setup

- [ ] Database created (`ci_assignment`)
- [ ] All tables created with proper structure
- [ ] Database credentials configured in `application/config/database.php`
- [ ] Sample data inserted successfully
- [ ] Database connection test successful

**Test Command (via terminal):**
```bash
# Navigate to project root
cd c:\xampp\htdocs\Projects\ci-assignment

# Test database import
mysql -u root ci_assignment < database.sql
```

### Phase 2: Registration Module Testing

#### Test 2.1: Valid Registration
1. Navigate to `http://localhost/Projects/ci-assignment/auth/register`
2. Fill form with valid data:
   - First Name: John
   - Last Name: Doe
   - Email: john.doe@example.com
   - Password: TestPass123
   - Confirm Password: TestPass123
   - User Type: Employee
3. Click Register
4. **Expected**: Success message, redirect to login after 2 seconds
5. **Verify**: Check database for new user record

#### Test 2.2: Email Already Exists
1. Attempt to register with existing email (john@example.com)
2. **Expected**: Error alert "Email already registered!"
3. Verify email field shows red border

#### Test 2.3: Password Mismatch
1. Register with:
   - Password: TestPass123
   - Confirm Password: DifferentPass
2. **Expected**: Blue validation error "Passwords do not match"
3. Form should not submit

#### Test 2.4: Incomplete Email Validation
1. Attempt to register with email: `test@gmail`
2. **Expected**: Error "Please enter a valid email address"
3. Form validation should prevent submission

#### Test 2.5: Missing Required Fields
1. Leave First Name empty and try to register
2. **Expected**: Error message "First name is required"
3. Repeat for other required fields

#### Test 2.6: Client-Side Email Check
1. Enter email: (existing email)
2. Tab out of email field
3. **Expected**: After ~500ms, message "Email already registered" appears
4. Email field highlighted in red

#### Test 2.7: Ajax Validation
1. Fill form with valid data
2. Open browser console (F12)
3. Submit form
4. **Expected**: AJAX request to `/auth/saveUser` is made
5. Success response received and processed

### Phase 3: Login Module Testing

#### Test 3.1: Valid Employee Login
1. Navigate to `http://localhost/Projects/ci-assignment/auth/login`
2. Email: john@example.com
3. Password: password123
4. **Expected**: Success message, redirect to `/dealer/list`
5. Verify session is created

#### Test 3.2: Valid Dealer Login (Incomplete Profile)
1. Email: jane@example.com
2. Password: password123
3. **Expected**: Success message, redirect to `/dealer/profile`
4. Dealer form displayed

#### Test 3.3: Invalid Password
1. Email: john@example.com
2. Password: wrongpassword
3. **Expected**: Error message "Invalid email or password"
4. Should not create session

#### Test 3.4: Non-Existent Email
1. Email: notexist@example.com
2. Password: password123
3. **Expected**: Error message "Invalid email or password"

#### Test 3.5: Empty Fields
1. Leave email or password empty
2. Try to submit
3. **Expected**: Client-side validation prevents submission
4. Red error messages displayed

#### Test 3.6: Login redirect
1. Already logged in
2. Navigate to `/auth/login`
3. **Expected**: Auto-redirect to appropriate dashboard

### Phase 4: Dealer Profile Completion

#### Test 4.1: Complete Dealer Profile
1. Login as dealer (jane@example.com / password123)
2. Fill dealer profile:
   - City: New York
   - State: New York
   - Zip: 10001
3. Click "Complete Profile"
4. **Expected**: Success message, redirect to dealer list
5. **Verify**: Database updated with profile data

#### Test 4.2: Invalid Zip Code
1. Enter zip: ABC12 (non-numeric)
2. Try to submit
3. **Expected**: Error "Zip code must contain only numbers"

#### Test 4.3: Incomplete Zip Code
1. Enter zip: 123 (less than 5 digits)
2. Try to submit
3. **Expected**: Error "Zip code must be exactly 5 digits"

#### Test 4.4: Profile Completion Prevention
1. Logout
2. Login as new dealer user
3. **Expected**: Redirect to profile completion form

### Phase 5: Dealer List & Search

#### Test 5.1: View Dealer List
1. Login as employee
2. **Expected**: Dealer list displayed with pagination
3. 10 dealers per page (if available)
4. All columns visible: ID, Name, Email, City, State, Zip

#### Test 5.2: Pagination
1. On dealer list page
2. Click next page
3. **Expected**: New set of dealers displayed
4. Page URL updates with pagination segment
5. Previous page button becomes active

#### Test 5.3: Search by Zip Code
1. Enter zip: 10001
2. Click "Search"
3. **Expected**: Dealers filtered by zip code
4. "Showing results for Zip Code: 10001" message appears
5. Clear button available

#### Test 5.4: Clear Filter
1. With zip filter applied
2. Click "Clear" button
3. **Expected**: Filter cleared, all dealers displayed

#### Test 5.5: Pagination with Filter
1. Apply zip filter
2. Navigate to page 2
3. **Expected**: Zip filter maintained in URL
4. Results paginated within filtered set

### Phase 6: Edit Dealer Profile

#### Test 6.1: Employee Edit Dealer
1. Login as employee
2. In dealer list, click "Edit" button
3. Modal opens with dealer info
4. Edit City: "Los Angeles"
5. Click "Save Changes"
6. **Expected**: Success message, data saved
7. **Verify**: List refreshed with updated data

#### Test 6.2: Dealer Edit Own Profile
1. Login as dealer
2. View own profile in dealer list
3. Click "Edit"
4. Modify State: "California"
5. Click "Save Changes"
6. **Expected**: Profile updated successfully

#### Test 6.3: Validation on Edit
1. Open edit modal
2. Clear City field
3. Try to save
4. **Expected**: Client-side and server-side validation errors

#### Test 6.4: Edit Modal Validation
1. Enter invalid zip: ABCDE
2. Try to save
3. **Expected**: Error shown in modal
4. Modal stays open for correction

#### Test 6.5: Invalid Edit Attempt
1. Dealer A tries to edit Dealer B's zip
2. **Expected**: Error "You do not have permission to edit this profile"

### Phase 7: Session & Security

#### Test 7.1: Session Timeout
1. Login successfully
2. Close browser/clear cookies
3. Navigate to dealer list
4. **Expected**: Redirect to login

#### Test 7.2: Direct URL Access
1. Logged out
2. Try to access `/dealer/list` directly
3. **Expected**: Redirect to login

#### Test 7.3: User Type Detection
1. Employee logged in
2. Verify can access dealer list
3. **Expected**: Employee dashboard shown

#### Test 7.4: Dealer First Login Redirect
1. New dealer first login
2. **Expected**: Redirect to profile completion form
3. Cannot skip to dealer list

#### Test 7.5: Logout Functionality
1. Login as any user
2. Click "Logout" button
3. **Expected**: Session destroyed, redirect to login
4. Browser back button should not restore session

### Phase 8: Form Validation

#### Test 8.1: JavaScript Validation
1. Open registration form
2. Open browser console (F12)
3. Have no JavaScript errors
4. Form validation library loads
5. **Expected**: No console errors

#### Test 8.2: Server-Side Validation
1. Bypass client-side validation using browser console
2. Submit form with invalid data
3. **Expected**: Server-side validation catches error

#### Test 8.3: Multiple Validation Rules
1. Register with:
   - First Name: A (less than 2 chars)
   - Password: 12345 (less than 6 chars)
2. **Expected**: Multiple error messages shown

#### Test 8.4: SQL Injection Attempt
1. Try to register with email: `test@test.com' OR '1'='1`
2. **Expected**: Input sanitized, treated as literal string
3. No SQL injection

### Phase 9: Responsive Design

#### Test 9.1: Mobile View (320px)
1. Open registration form on mobile width
2. **Expected**: Form responsive, readable on small screens
3. Buttons full width
4. No horizontal scroll

#### Test 9.2: Tablet View (768px)
1. Open dealer list on tablet width
2. **Expected**: Table responsive, scrollable if needed
3. Pagination clear and usable

#### Test 9.3: Desktop View (1920px)
1. Open all forms on large desktop
2. **Expected**: Layout optimized, not stretched
3. Max-width constraint applied

### Phase 10: Browser Console

#### Test 10.1: No JavaScript Errors
1. Open all pages
2. Check browser console (F12)
3. **Expected**: No error messages in console

#### Test 10.2: AJAX Success Logs
1. Submit form via AJAX
2. Check console network tab
3. **Expected**: AJAX request succeeds (200 OK)
4. JSON response valid

## API Endpoints Documentation

### Authentication Endpoints

#### POST `/auth/saveUser`
Register new user

**Request**:
```json
{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "password": "securepass",
    "confirm_password": "securepass",
    "user_type": "employee"
}
```

**Response (Success)**:
```json
{
    "status": "success",
    "message": "Registration successful! Please login."
}
```

**Response (Error)**:
```json
{
    "status": "error",
    "message": "Email already registered!"
}
```

#### POST `/auth/checkEmailAjax`
Check email availability

**Request**:
```json
{
    "email": "test@example.com"
}
```

**Response**:
```json
{
    "exists": false,
    "message": "Email is available"
}
```

#### POST `/auth/loginUser`
Login user

**Request**:
```json
{
    "email": "john@example.com",
    "password": "securepass"
}
```

**Response (Success)**:
```json
{
    "status": "success",
    "message": "Login successful",
    "redirect": "dealer/list"
}
```

#### GET `/auth/logout`
Logout user (redirects to login)

### Dealer Endpoints

#### POST `/dealer/saveProfile`
Save dealer profile after registration

**Request**:
```json
{
    "city": "New York",
    "state": "New York",
    "zip": "10001"
}
```

**Response**:
```json
{
    "status": "success",
    "message": "Profile completed successfully!"
}
```

#### GET `/dealer/list`
Get dealer list with pagination

**Query Parameters**:
- `zip`: Filter by zip code
- Page number as URL segment: `/dealer/list/2`

**Response**: HTML page with dealer table

#### GET `/dealer/edit/:id`
Get dealer information (AJAX)

**Response**:
```json
{
    "status": "success",
    "dealer": {
        "id": 1,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john@example.com",
        "city": "New York",
        "state": "New York",
        "zip": "10001"
    }
}
```

#### POST `/dealer/update/:id`
Update dealer profile

**Request**:
```json
{
    "city": "Los Angeles",
    "state": "California",
    "zip": "90001"
}
```

**Response**:
```json
{
    "status": "success",
    "message": "Profile updated successfully!"
}
```

## Test Data

### Employee Test Account
```
Email: john@example.com
Password: password123
Type: Employee
Profile: Complete
```

### Dealer Test Account
```
Email: jane@example.com
Password: password123
Type: Dealer
Profile: Incomplete (needs completion on first login)
City: -
State: -
Zip: -
```

## Performance Testing

### Page Load Times (target < 2 seconds)
- [ ] Registration page
- [ ] Login page
- [ ] Dealer list page
- [ ] Edit modal open

### AJAX Response Times (target < 500ms)
- [ ] Email check
- [ ] Login
- [ ] Save dealer profile
- [ ] Edit dealer

### Database Queries
- [ ] Registration: 1 query (INSERT)
- [ ] Login: 1 query (SELECT)
- [ ] Dealer list: 2 queries (SELECT count + SELECT limit)
- [ ] Edit: 1 query (UPDATE)

## Cleanup & Maintenance

### After Testing
1. Clear test records from database
2. Reset sample data
3. Check error logs for issues
4. Verify session cleanup

### Regular Maintenance
1. Check `/application/logs/` for errors
2. Monitor database size
3. Review form validation rules
4. Update jQuery/Bootstrap versions annually

---

**Version**: 1.0
**Last Updated**: 2024
**Status**: Ready for Production
