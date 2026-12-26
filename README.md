# Employee Management System

A local PHP and MySQL application for managing employees, attendance, payroll, and business transactions. It was built for Internet/Web Programming II using procedural PHP, MySQLi, HTML, CSS, and a small amount of JavaScript.

## What the system does

- Manage employee profiles and employment status.
- Record daily regular and overtime hours.
- Create payroll records and mark pending payments as paid.
- Record income and operating expenses and review monthly cash flow.
- Show role-specific pages for administrators, managers, and employees.

Monthly salary on an employee profile is a reference amount. Payroll records represent actual amounts due or paid. Paid payroll is subtracted from income in the finance summary, so do not also enter it as an operating expense.

## Roles and demo accounts

| Role | Main access |
| --- | --- |
| Administrator | Overview, employees, attendance, payroll, and finance entry and reports |
| Manager | Overview, employees, attendance, payroll, and finance reports |
| Employee | Own profile, attendance, payroll, and time entry |

| Username | Password | Role |
| --- | --- | --- |
| `admin` | `admin` | Administrator |
| `manager` | `manager123` | Manager |
| `employee` | `employee123` | Employee |

These accounts are for a local classroom demo. Use different credentials before storing real employee information. The employee demo account is linked to employee record 1; administrators can link another account through `admin.employee_id`.

## Project files

| File or folder | Responsibility |
| --- | --- |
| `app.php` | Starts the session and provides access checks, CSRF, escaping, validation, and redirect helpers |
| `db_connect.php` | Opens the MySQL connection and configures its character set |
| `login.php`, `login_process.php`, `logout.php` | Display sign-in, authenticate credentials, and end the session |
| `index.php`, `dashboard.php`, `sidebar.php` | Overview page, legacy overview redirect, and shared navigation |
| `add.php`, `save.php` | Display and process the employee creation form |
| `view.php`, `search.php` | Employee directory and search/filter request handling |
| `update.php`, `update_process.php`, `delete.php` | Edit, update, and delete employee records |
| `attendance.php`, `attendance_save.php` | Review and record work hours |
| `payroll.php`, `payroll_save.php` | Review payroll, add records, and mark payments paid |
| `finance.php`, `finance_save.php` | Review the ledger and add transactions |
| `create_admin.php` | Optional command-line utility for creating an administrator account |
| `test.php` | Command-line database and demo-data check |
| `employee_db.sql` | Fresh database schema and demo data |
| `upgrade_employee_db.sql` | Migration for an existing project database |
| `assets/app.css`, `assets/icons/`, `assets/team-at-work.jpg` | Shared styles, navigation icons, and local photograph |

Small compatibility files such as `employees.php`, `add_employee.php`, and `edit_employee.php` redirect to the current employee pages. `README.txt` and `Readme.txt,` are older text notes; this Markdown file is the maintained setup guide.

## Request flow

1. A page loads shared helpers from `app.php` and opens the database through `db_connect.php` when it needs data.
2. Protected pages call a role check before showing private information or accepting changes.
3. Forms send POST requests to their matching `*_save.php` or `*_process.php` handler.
4. Handlers verify the CSRF token, validate the submitted fields, write to MySQL, and redirect back to a page.

This keeps page display, shared helpers, and form processing easy to locate while leaving each feature in its own files.

## XAMPP setup

1. Place the project at `C:\xampp\htdocs\studyphp\Employee-management`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `employee_db.sql` into a fresh database. For an existing project database, select `employee_db` and import `upgrade_employee_db.sql`; the migration adds tables and columns without deleting existing employee rows.
5. Open `http://localhost/studyphp/Employee-management/login.php`.

The default connection is `127.0.0.1`, user `root`, an empty password, and database `employee_db`. `db_connect.php` also accepts `DB_HOST`, `DB_USER`, `DB_PASSWORD`, and `DB_NAME` environment variables.

## Database tables

| Table | Purpose |
| --- | --- |
| `admin` | Usernames, password hashes, roles, activation state, and employee links |
| `main_table` | Employee profiles and status |
| `attendance` | Regular and overtime hours by employee and date |
| `payroll` | Pay periods, amounts, payment state, and paid date |
| `finance_transactions` | Income and operating expense entries |

## Manual review checklist

- Sign in with each demo role and check the navigation and page access.
- Add, edit, search, and filter an employee.
- Record work hours and confirm employee accounts only see their own records.
- Create a pending payroll record, mark it paid, and review the totals.
- Add income and expense transactions and review the net cash flow.
- Confirm guests are redirected to sign in and GET requests cannot trigger delete or logout.

The login and overview pages use a locally stored team photograph from [Unsplash](https://unsplash.com/photos/people-sitting-down-near-table-with-assorted-laptop-computers-2FPjlAyMQTA).

## Project group

| Student | Student ID |
| --- | --- |
| Mohamed Mowlid Mohamed | To be supplied |
| Abdifataax Omar Gahayr | To be supplied |
| Sadiiq Naasir Muxumed | To be supplied |
| Abdirahmaan Mohamed Yuusuf | To be supplied |
| Abdirashiid Cawil Cali | To be supplied |
