# ELIXBEAUTY - Sign In System

This project includes a complete sign-in system with PHP and MySQL for the ELIXBEAUTY cosmetic website.

## Features

- User registration (sign up)
- User authentication (sign in)
- Session management
- Secure password hashing
- Database storage
- Responsive design

## Setup Instructions

### 1. Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the `database_setup.sql` file or run the SQL commands manually
3. The database `cosmetic_db` and `users` table will be created automatically

### 2. Database Configuration

Update the database connection details in `db_connect.php`:
- Host: localhost (default)
- Database: elixbeauty
- Username: root (default for XAMPP)
- Password: (leave empty for default XAMPP setup)

### 3. File Structure

- `index.php` - Home page with sign-in/logout functionality
- `signin.html` - Sign-in form
- `login.html` - Registration form
- `signin_handler.php` - Handles sign-in authentication
- `signup_handler.php` - Handles user registration
- `logout.php` - Handles user logout
- `db_connect.php` - Database connection
- `database_setup.sql` - Database setup script

### 4. Testing

1. Start XAMPP (Apache and MySQL)
2. Navigate to `http://localhost/cosmetic/`
3. Click "SIGN IN" button
4. Use test account:
   - Email: test@example.com
   - Password: test123

### 5. User Flow

1. **New User**: Click "SIGN IN" → "Sign up Now!" → Fill registration form → Redirected to sign-in
2. **Existing User**: Click "SIGN IN" → Enter credentials → Redirected to home page
3. **Logged In User**: See email ID and logout button on right side
4. **Logout**: Click logout → Session destroyed → Redirected to home page

## Security Features

- Password hashing using PHP's built-in `password_hash()`
- Prepared statements to prevent SQL injection
- Session management
- Input validation and sanitization

## Notes

- Make sure XAMPP is running with Apache and MySQL services
- The system automatically creates sessions and manages user authentication
- After successful login, users are redirected to the home page
- The home page displays the user's email ID and logout option when logged in
