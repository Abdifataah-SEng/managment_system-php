EMPLOYEE MANAGEMENT SYSTEM

Project Information

Project Name: Employee Management System

Database Name: employee_db

Technology Used:

- HTML
- CSS
- PHP
- MySQL
- JavaScript
- XAMPP

Main Features

1. Admin Login and Logout
2. Dashboard
3. Add Employee
4. View Employees
5. Update Employee
6. Delete Employee
7. Search Employees
8. Filter Employees by Status (Active/Inactive)
9. Dashboard Statistics

Installation Instructions

1. Install XAMPP and copy this folder into `C:\xampp\htdocs\employee-management-updated`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `employee_db` and import `employee_db.sql`.
5. Visit `http://localhost/employee-management-updated/login.php`.

The default database connection uses 127.0.0.1, user root, no password, and
database employee_db. Set DB_HOST, DB_USER, DB_PASSWORD, and DB_NAME in the
Apache environment to use different credentials.

The bundled admin account is admin / admin123. Change it after setup by running
from a terminal in this folder: php create_admin.php <username> <new-password>
This setup script is CLI-only.

The `test.php` diagnostic is command-line only. Run `php test.php` from the
project folder to confirm the database connection.

Database

Database Name: employee_db

SQL File: employee_db.sql

This project was developed by:

1. Mohamed Mowlid Mohamed
2. Abdifataax Omar Gahayr
3. Sadiiq Naasir Muxumed
4. Abdirahmaan Mohamed Yuusuf
5. Abdirashiid Cawil Cali
