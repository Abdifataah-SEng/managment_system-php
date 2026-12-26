<?php
// Gather the monthly summary and recent activity for the signed-in user.
require_once 'app.php';
require_login();
require 'db_connect.php';
$role = $_SESSION['role'];
$isEmployee = $role === 'employee';
$monthLabel = date('F Y');
if ($isEmployee) {
    $employeeId = (int)($_SESSION['employee_id'] ?? 0);
    $stmt = mysqli_prepare($conn, 'SELECT id, name, position, department, salary, status FROM main_table WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $employeeId);
    mysqli_stmt_execute($stmt);
    $employee = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$employee) {
        http_response_code(403);
        exit('This employee account is not linked to an employee record. Contact an administrator.');
    }
    $stmt = mysqli_prepare($conn, 'SELECT COALESCE(SUM(regular_hours + overtime_hours), 0) AS hours FROM attendance WHERE employee_id = ? AND work_date >= DATE_FORMAT(CURDATE(), "%Y-%m-01")');
    mysqli_stmt_bind_param($stmt, 'i', $employeeId);
    mysqli_stmt_execute($stmt);
    $hours = (float)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['hours'];
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount), 0) AS paid FROM payroll WHERE employee_id = ? AND status = 'Paid' AND period_start >= DATE_FORMAT(CURDATE(), '%Y-%m-01')");
    mysqli_stmt_bind_param($stmt, 'i', $employeeId);
    mysqli_stmt_execute($stmt);
    $paid = (float)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['paid'];
    $cards = [
    ['Monthly salary', money((float)$employee['salary']), 'green'],
    ['Hours recorded this month', money($hours), 'gold'],
    ['Payroll paid this month', money($paid), 'green'],
    ['Employment status', $employee['status'], $employee['status'] === 'Active' ? 'green' : 'red']
    ];
    $pageTitle = 'My overview';
} else {
    $total = (int)mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM main_table'))['total'];
    $active = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM main_table WHERE status='Active'"))['total'];
    $inactive = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM main_table WHERE status='Inactive'"))['total'];
    $hours = (float)mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COALESCE(SUM(regular_hours + overtime_hours), 0) AS total FROM attendance WHERE work_date >= DATE_FORMAT(CURDATE(), "%Y-%m-01")'))['total'];
    $paid = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM payroll WHERE status='Paid' AND period_start >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"))['total'];
    $income = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM finance_transactions WHERE type='Income' AND transaction_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"))['total'];
    $expenses = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM finance_transactions WHERE type='Expense' AND transaction_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"))['total'];
    $cards = [
    ['Employees', (string)$total, 'green'],
    ['Hours this month', money($hours), 'gold'],
    ['Payroll paid', money($paid), 'red'],
    ['Net cash flow', money($income - $expenses - $paid), 'green']
    ];
    $pageTitle = 'Business overview';
}
$recent = [];
if ($isEmployee) {
    $stmt = mysqli_prepare($conn, 'SELECT work_date, regular_hours, overtime_hours, notes FROM attendance WHERE employee_id = ? ORDER BY work_date DESC, id DESC LIMIT 5');
    mysqli_stmt_bind_param($stmt, 'i', $employeeId);
    mysqli_stmt_execute($stmt);
    $recent = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
} else {
    $result = mysqli_query($conn, 'SELECT id, name, position, department, status FROM main_table ORDER BY id DESC LIMIT 5');
    $recent = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!-- Dashboard layout: summary cards and recent activity. -->
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
<?php echo escape($pageTitle); ?>
            | EMS
        </title>
        <link rel="stylesheet" href="assets/app.css">
    </head>
    <body>
        <div class="app-shell">
<?php include 'sidebar.php'; ?>
            <main class="main-content">
                <header class="page-header">
                    <div>
                        <p class="eyebrow">
<?php echo escape($monthLabel); ?>
                        </p>
                        <h1>
<?php echo escape($pageTitle); ?>
                        </h1>
                    </div>
                    <div class="page-actions">
                        <span class="badge role">
<?php echo escape($role); ?>
                        </span>
                    </div>
                </header>
<?php if ($isEmployee): ?>
                <div class="panel" style="margin-bottom:20px">
                    <p class="eyebrow">
                        Personal record
                    </p>
                    <h2 style="margin-bottom:5px">
    <?php echo escape($employee['name']); ?>
                    </h2>
                    <p class="muted" style="margin:0">
    <?php echo escape($employee['position'] . ' · ' . $employee['department']); ?>
                    </p>
                </div>
    <?php else: ?>
                <section class="hero-photo" style="margin-bottom:20px">
                    <img src="assets/team-at-work.jpg" alt="Colleagues planning work together">
                    <div class="hero-copy">
                        <p class="eyebrow" style="color:#e7c878">
                            People and operations
                        </p>
                        <h2>
                            One clear view of the work behind your business.
                        </h2>
                        <p>
                            Track your team, recorded hours, payroll, and cash movement.
                        </p>
                    </div>
                </section>
    <?php endif; ?>
                <section class="stats-grid" aria-label="Monthly summary">
    <?php foreach ($cards as $card): ?>
        <article class="stat-card <?php echo escape($card[2]); ?>">
                        <span>
        <?php echo escape($card[0]); ?>
                        </span>
                        <strong>
        <?php echo escape($card[1]); ?>
                        </strong>
                        <span class="stat-note">
        <?php echo $isEmployee ? 'Current month' : escape($monthLabel); ?>
                        </span>
                    </article>
    <?php endforeach; ?>
                </section>
    <?php if (!$isEmployee): ?>
                <div class="dashboard-grid">
                    <section class="panel">
                        <div class="section-row">
                            <h2>
                                Recent employees
                            </h2>
                            <a href="view.php">
                                Open directory
                            </a>
                        </div>
                        <div class="activity-list">
        <?php foreach ($recent as $row): ?>
                            <div class="activity-row">
                                <div>
                                    <strong>
            <?php echo escape($row['name']); ?>
                                    </strong>
                                    <small>
            <?php echo escape($row['position'] . ' · ' . $row['department']); ?>
                                    </small>
                                </div>
            <span class="employee-status <?php echo $row['status'] === 'Inactive' ? 'inactive' : 'active'; ?>">
                                    <span class="status-dot" aria-hidden="true">
                                    </span>
            <?php echo escape($row['status']); ?>
                                </span>
                            </div>
        <?php endforeach; ?>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="section-row">
                            <h2>
                                Quick actions
                            </h2>
                        </div>
                        <div class="activity-list">
                            <a class="button secondary" href="add.php">
                                Add an employee
                            </a>
                            <a class="button secondary" href="attendance.php">
                                Record team hours
                            </a>
                            <a class="button secondary" href="payroll.php">
                                Review payroll
                            </a>
        <?php if ($role === 'admin'): ?>
                            <a class="button secondary" href="finance.php">
                                Open finance ledger
                            </a>
        <?php endif; ?>
                        </div>
                    </section>
                </div>
        <?php else: ?>
                <section class="panel">
                    <div class="section-row">
                        <h2>
                            Recent work hours
                        </h2>
                        <a href="attendance.php">
                            View my attendance
                        </a>
                    </div>
            <?php if (!$recent): ?>
                    <div class="empty-state">
                        No work hours have been recorded yet.
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        Date
                                    </th>
                                    <th>
                                        Regular hours
                                    </th>
                                    <th>
                                        Overtime
                                    </th>
                                    <th>
                                        Notes
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php foreach ($recent as $row): ?>
                                <tr>
                                    <td>
                        <?php echo escape($row['work_date']); ?>
                                    </td>
                                    <td>
                        <?php echo escape((string)$row['regular_hours']); ?>
                                    </td>
                                    <td>
                        <?php echo escape((string)$row['overtime_hours']); ?>
                                    </td>
                                    <td>
                        <?php echo escape($row['notes'] ?? ''); ?>
                                    </td>
                                </tr>
                    <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                </section>
            <?php endif; ?>
            </main>
        </div>
    </body>
</html>
