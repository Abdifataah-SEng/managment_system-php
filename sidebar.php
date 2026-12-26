<?php
require_once 'app.php';
require_login();
$activePage = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'];
?>
<aside class="sidebar">
    <a class="brand" href="index.php">
        <span class="brand-mark">
            EMS
        </span>
        <span>
            Employee
            <br>
            Management
        </span>
    </a>
    <p class="nav-caption">
        WORKSPACE
    </p>
    <nav class="nav-links" aria-label="Main navigation">
<a class="<?php echo $activePage === 'index.php' ? 'active' : ''; ?>" href="index.php">
            <img src="assets/icons/overview.svg" alt="" aria-hidden="true">
            Overview
        </a>
<a class="<?php echo in_array($activePage, ['view.php', 'employees.php', 'add.php', 'add_employee.php', 'update.php', 'edit_employee.php'], true) ? 'active' : ''; ?>" href="view.php">
            <img src="assets/icons/employees.svg" alt="" aria-hidden="true">
            Employees
        </a>
<a class="<?php echo in_array($activePage, ['attendance.php', 'attendance_save.php'], true) ? 'active' : ''; ?>" href="attendance.php">
            <img src="assets/icons/attendance.svg" alt="" aria-hidden="true">
            Attendance &amp; hours
        </a>
<a class="<?php echo in_array($activePage, ['payroll.php', 'payroll_save.php'], true) ? 'active' : ''; ?>" href="payroll.php">
            <img src="assets/icons/payroll.svg" alt="" aria-hidden="true">
            Payroll
        </a>
<?php if (in_array($role, ['admin', 'manager'], true)): ?>
    <a class="<?php echo in_array($activePage, ['finance.php', 'finance_save.php'], true) ? 'active' : ''; ?>" href="finance.php">
            <img src="assets/icons/finance.svg" alt="" aria-hidden="true">
            Finance ledger
        </a>
<?php endif; ?>
    </nav>
    <div class="sidebar-bottom">
        <div class="signed-in">
            <strong>
<?php echo escape($_SESSION['username']); ?>
            </strong>
        </div>
        <form action="logout.php" method="POST">
<input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
            <button class="nav-logout" type="submit">
                Sign out
            </button>
        </form>
    </div>
</aside>
