# Hostel Database Management System

## Overview
This is a Hostel Database Management System built using PHP and MySQL. It provides functionalities for managing students, admins, rooms, complaints, fees, and visitors in a hostel environment.

## Features
- **Admin Dashboard**: Manage admins, students, rooms, and complaints.
- **Student Dashboard**: View personal information, submit complaints, and check fees.
- **User Management**: Add, edit, and delete students and admins.
- **Complaint System**: Submit and manage complaints with different types.
- **Fees Management**: Track and manage student fees.
- **Room Allocation**: Manage hostel rooms and assignments.
- **Visitor Logs**: Record and view visitor information.
- **Authentication**: Secure login and password change functionality.

## Technologies Used
- **Frontend**: HTML, CSS (style.css)
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (or any PHP-compatible server)

## Installation Instructions

### Prerequisites
- PHP 7.0 or higher
- MySQL 5.7 or higher
- Apache server (or equivalent)
- Web browser

### Steps
1. **Clone or Download the Project**:
   - Place the project files in your web server's root directory (e.g., `htdocs` for XAMPP).

2. **Database Setup**:
   - Import the `hostel_db.sql` file into your MySQL database.
   - Update the database connection details in `connect.php` if necessary.

3. **Configuration**:
   - Ensure your web server is running.
   - Access the application via `http://localhost/your-project-folder/index.php`.

4. **Default Login**:
   - Admin credentials: Check the database or contact the developer.
   - Student credentials: Based on added students.

## Usage
- **Login**: Use the index.php page to log in as admin or student.
- **Admin Functions**: From admin_dashboard.php, manage various aspects of the hostel.
- **Student Functions**: From student_dashboard.php, view information and submit complaints.

## File Structure
- `index.php`: Login page
- `admin_dashboard.php`: Admin main dashboard
- `student_dashboard.php`: Student main dashboard
- `add_student.php`, `edit_student.php`, `delete_student.php`: Student management
- `add_admin.php`, `manage_admins.php`: Admin management
- `rooms.php`: Room management
- `fees.php`: Fees management
- `complaint_add.php`, `complaints_admin.php`: Complaint system
- `visitors.php`: Visitor logs
- `connect.php`: Database connection
- `functions.php`: Utility functions
- `style.css`: Styling
- `hostel_db.sql`: Database schema

## Contributing
This is a 4th semester DBMS project. For improvements or bug fixes, please contact the developer.

## License
This project is for educational purposes only.
