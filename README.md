# Citra Susu HRIS - Enterprise Edition

A comprehensive HR Information System built with PHP Native, MySQL, TailwindCSS, and Vanilla JS. This system includes employee management, attendance tracking, canteen management, and sales reporting features.

## Features

### Core Features
- **Employee Management**: User registration, login, and role-based access control
- **Attendance System**: QR code-based check-in system with late/early arrival tracking
- **Canteen Management**: Employee can purchase items using a credit system
- **Financial Tracking**: Bon (credit) tracking for employees

### New Features Added
- **User Management**: Admin can add, delete, and manage users
- **Role-based Access**: Three roles - admin, staff, store_admin
- **Daily Sales Reports**: Store admin can view and send sales reports to admin
- **Store Admin Functionality**: Dedicated interface for store management
- **Sales Tracking**: Detailed sales records with product tracking

### Roles
1. **Admin**: Full access to all features, user management, and reports
2. **Staff**: Basic features - attendance, canteen, finance, profile
3. **Store Admin**: Sales reports and canteen management

## Login Credentials

- **Admin**: username: `admin`, password: `admin123`
- **Staff**: username: `putri`, password: `staff123`
- **Store Admin**: username: `toko`, password: `store123`

## Database Schema

The system uses the following tables:
- `wpvh_users`: User information and roles
- `wpvh_attendance`: Attendance records
- `wpvh_products`: Canteen products
- `wpvh_transactions`: Purchase transactions
- `wpvh_sales_reports`: Daily sales reports

## API Endpoints

### Authentication
- `POST /hris.php?action=login` - User login
- `GET /hris.php?action=logout` - User logout

### User Management (Admin only)
- `GET /hris.php?action=get_user_data` - Get current user data
- `GET /hris.php?action=get_users` - Get all users
- `POST /hris.php?action=add_user` - Add new user
- `POST /hris.php?action=delete_user` - Delete user

### Attendance
- `POST /hris.php?action=checkin` - Attendance check-in

### Canteen
- `GET /hris.php?action=get_products` - Get available products
- `POST /hris.php?action=checkout` - Process purchase

### Sales Reports (Store Admin)
- `GET /hris.php?action=get_daily_sales` - Get daily sales report
- `POST /hris.php?action=send_sales_report` - Send report to admin

### Admin Dashboard
- `GET /hris.php?action=admin_stats` - Get admin dashboard statistics

## Installation

1. Make sure you have PHP 8.0+ and MySQL installed
2. Create a MySQL database and user with appropriate permissions
3. Update the database credentials in the `hris.php` file:
   - `$dbHost`, `$dbName`, `$dbUser`, `$dbPass`
4. The application will automatically create the required tables on first run
5. Access the application through your web server

## Security Features

- Password hashing using `password_hash()` with BCRYPT
- Session management with proper logout
- Role-based access control
- Input validation and sanitization
- Prepared statements to prevent SQL injection

## Technical Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS (TailwindCSS), JavaScript (Vanilla)
- **Icons**: Lucide Icons (CDN)

## Development Notes

The application follows a single-file architecture where both the backend API and frontend are contained in one PHP file. The frontend uses a state management system to handle different views and user interactions.

## Future Enhancements

- Email notifications for sales reports
- Advanced reporting and analytics
- Mobile app compatibility improvements
- Inventory management for canteen
- Payroll integration
- Advanced attendance analytics