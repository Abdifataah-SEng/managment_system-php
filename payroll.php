<?php
// Load monthly payroll totals and records for the selected month.
require_once 'app.php';
require_login();
require 'db_connect.php';
$role = $_SESSION['role'];
$employeeOnly = $role === 'employee';
$employeeId = $employeeOnly ? (int)($_SESSION['employee_id'] ?? 0) : 0;
$month = $_GET['month'] ?? date('Y-m');
if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    $month = date('Y-m');
}
$monthStart = $month . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));
if ($employeeOnly) {
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(CASE WHEN status='Paid' THEN amount ELSE 0 END),0) AS paid, COALESCE(SUM(CASE WHEN status='Pending' THEN amount ELSE 0 END),0) AS pending, COUNT(*) AS records FROM payroll WHERE employee_id=? AND period_start <= ? AND period_end >= ?");
    mysqli_stmt_bind_param($stmt, 'iss', $employeeId, $monthEnd, $monthStart);
} else {
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(CASE WHEN status='Paid' THEN amount ELSE 0 END),0) AS paid, COALESCE(SUM(CASE WHEN status='Pending' THEN amount ELSE 0 END),0) AS pending, COUNT(*) AS records FROM payroll WHERE period_start <= ? AND period_end >= ?");
    mysqli_stmt_bind_param($stmt, 'ss', $monthEnd, $monthStart);
}
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if ($employeeOnly) {
    $stmt = mysqli_prepare($conn, 'SELECT p.id, p.period_start, p.period_end, p.amount, p.status, p.paid_at, p.notes, e.name FROM payroll p JOIN main_table e ON e.id=p.employee_id WHERE p.employee_id=? AND p.period_start <= ? AND p.period_end >= ? ORDER BY p.period_start DESC');
    mysqli_stmt_bind_param($stmt, 'iss', $employeeId, $monthEnd, $monthStart);
} else {
    $stmt = mysqli_prepare($conn, 'SELECT p.id, p.period_start, p.period_end, p.amount, p.status, p.paid_at, p.notes, e.name FROM payroll p JOIN main_table e ON e.id=p.employee_id WHERE p.period_start <= ? AND p.period_end >= ? ORDER BY p.period_start DESC, e.name');
    mysqli_stmt_bind_param($stmt, 'ss', $monthEnd, $monthStart);
}
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
$employees = [];
if (!$employeeOnly) {
    $employees = mysqli_fetch_all(mysqli_query($conn, "SELECT id, name, salary FROM main_table WHERE status='Active' ORDER BY name"), MYSQLI_ASSOC);
}
$error = $_SESSION['payroll_error'] ?? '';
unset($_SESSION['payroll_error']);
?>
<!-- Payroll page: totals, payroll entry form, and payment history. -->
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Payroll | EMS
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
                            Compensation
                        </p>
                        <h1>
                            Payroll
                        </h1>
                        <p class="muted">
                            Track payroll by pay period and payment status.
                        </p>
                    </div>
                    <div class="page-actions">
                        <a class="button secondary" href="index.php">
                            ← Back to overview
                        </a>
                    </div>
                </header>
<?php if ($error !== ''): ?>
                <div class="notice error" role="alert">
    <?php echo escape($error); ?>
                </div>
<?php endif; ?>
                <section class="stats-grid">
                    <article class="stat-card green">
                        <span>
                            Paid payroll
                        </span>
                        <strong>
<?php echo money((float)$summary['paid']); ?>
                        </strong>
                        <span class="stat-note">
<?php echo escape($month); ?>
                        </span>
                    </article>
                    <article class="stat-card gold">
                        <span>
                            Pending payroll
                        </span>
                        <strong>
<?php echo money((float)$summary['pending']); ?>
                        </strong>
                        <span class="stat-note">
<?php echo escape($month); ?>
                        </span>
                    </article>
                    <article class="stat-card">
                        <span>
                            Payroll records
                        </span>
                        <strong>
<?php echo (int)$summary['records']; ?>
                        </strong>
                        <span class="stat-note">
                            Pay periods overlapping this month
                        </span>
                    </article>
                </section>
                <section class="panel" style="margin-bottom:18px">
                    <form class="toolbar" method="GET">
                        <div class="field">
                            <label for="month">
                                Pay month
                            </label>
<input id="month" name="month" type="month" value="<?php echo escape($month); ?>">
                        </div>
                        <button type="submit">
                            Show month
                        </button>
                    </form>
                </section>
<?php if (!$employeeOnly): ?>
                <section class="panel" style="margin-bottom:18px">
                    <h2>
                        Create payroll record
                    </h2>
                    <p class="muted">
                        Record a pay period and amount. Paid payroll is included in the finance outflow.
                    </p>
                    <form action="payroll_save.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                        <div class="form-grid">
                            <div class="field">
                                <label for="employee_id">
                                    Employee
                                </label>
                                <select id="employee_id" name="employee_id" required>
                                    <option value="">
                                        Select employee
                                    </option>
    <?php foreach ($employees as $employee): ?>
        <option value="<?php echo (int)$employee['id']; ?>">
        <?php echo escape($employee['name']); ?>
                                        —
        <?php echo money((float)$employee['salary']); ?>
                                        /month
                                    </option>
    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="amount">
                                    Amount
                                </label>
                                <input id="amount" name="amount" type="number" min="0.01" max="99999999.99" step="0.01" required>
                            </div>
                            <div class="field">
                                <label for="period_start">
                                    Period start
                                </label>
                                <input id="period_start" name="period_start" type="date" required>
                            </div>
                            <div class="field">
                                <label for="period_end">
                                    Period end
                                </label>
                                <input id="period_end" name="period_end" type="date" required>
                            </div>
                            <div class="field">
                                <label for="status">
                                    Payment status
                                </label>
                                <select id="status" name="status">
                                    <option>
                                        Pending
                                    </option>
                                    <option>
                                        Paid
                                    </option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="paid_at">
                                    Payment date (when paid)
                                </label>
                                <input id="paid_at" name="paid_at" type="date">
                            </div>
                            <div class="field span-2">
                                <label for="notes">
                                    Notes
                                </label>
                                <input id="notes" name="notes" maxlength="255">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">
                                Save payroll record
                            </button>
                        </div>
                    </form>
                </section>
<?php endif; ?>
                <section class="panel table-panel">
                    <div class="table-wrap">
<?php if (!$rows): ?>
                        <div class="empty-state">
                            No payroll records for this period.
                        </div>
    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
        <?php if (!$employeeOnly): ?>
                                    <th>
                                        Employee
                                    </th>
        <?php endif; ?>
                                    <th>
                                        Period
                                    </th>
                                    <th>
                                        Amount
                                    </th>
                                    <th>
                                        Status
                                    </th>
                                    <th>
                                        Paid on
                                    </th>
                                    <th>
                                        Notes
                                    </th>
        <?php if (!$employeeOnly): ?>
                                    <th>
                                        Action
                                    </th>
        <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
        <?php foreach ($rows as $row): ?>
                                <tr>
            <?php if (!$employeeOnly): ?>
                                    <td>
                <?php echo escape($row['name']); ?>
                                    </td>
            <?php endif; ?>
                                    <td>
            <?php echo escape($row['period_start'] . ' to ' . $row['period_end']); ?>
                                    </td>
                                    <td>
            <?php echo money((float)$row['amount']); ?>
                                    </td>
                                    <td>
            <span class="badge <?php echo $row['status'] === 'Pending' ? 'pending' : ''; ?>">
            <?php echo escape($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
            <?php echo escape($row['paid_at'] ?? '—'); ?>
                                    </td>
                                    <td>
            <?php echo escape($row['notes'] ?? ''); ?>
                                    </td>
            <?php if (!$employeeOnly): ?>
                                    <td>
                <?php if ($row['status'] === 'Pending'): ?>
                                        <form action="payroll_save.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <input type="hidden" name="action" value="mark_paid">
                                            <button class="small-button" type="submit">
                                                Mark paid
                                            </button>
                                        </form>
                    <?php else: ?>
                                        <span class="muted">
                                            Complete
                                        </span>
                    <?php endif; ?>
                                    </td>
                <?php endif; ?>
                                </tr>
            <?php endforeach; ?>
                            </tbody>
                        </table>
        <?php endif; ?>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
