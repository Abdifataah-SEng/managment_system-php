<?php
// Load monthly attendance totals and rows for the selected month.
require_once 'app.php';
require_login();
require 'db_connect.php';
$role = $_SESSION['role'];
$employeeOnly = $role === 'employee';
$month = $_GET['month'] ?? date('Y-m');
if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    $month = date('Y-m');
}
$monthStart = $month . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));
$employeeId = $employeeOnly ? (int)($_SESSION['employee_id'] ?? 0) : 0;
if ($employeeOnly && $employeeId < 1) {
    http_response_code(403);
    exit('This account is not linked to an employee record.');
}
if ($employeeOnly) {
    $stmt = mysqli_prepare($conn, 'SELECT COALESCE(SUM(regular_hours),0) AS regular_total, COALESCE(SUM(overtime_hours),0) AS overtime_total, COUNT(*) AS days FROM attendance WHERE employee_id=? AND work_date BETWEEN ? AND ?');
    mysqli_stmt_bind_param($stmt, 'iss', $employeeId, $monthStart, $monthEnd);
} else {
    $stmt = mysqli_prepare($conn, 'SELECT COALESCE(SUM(regular_hours),0) AS regular_total, COALESCE(SUM(overtime_hours),0) AS overtime_total, COUNT(DISTINCT employee_id) AS people FROM attendance WHERE work_date BETWEEN ? AND ?');
    mysqli_stmt_bind_param($stmt, 'ss', $monthStart, $monthEnd);
}
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if ($employeeOnly) {
    $stmt = mysqli_prepare($conn, 'SELECT a.work_date, a.regular_hours, a.overtime_hours, a.notes, e.name FROM attendance a JOIN main_table e ON e.id=a.employee_id WHERE a.employee_id=? AND a.work_date BETWEEN ? AND ? ORDER BY a.work_date DESC');
    mysqli_stmt_bind_param($stmt, 'iss', $employeeId, $monthStart, $monthEnd);
} else {
    $stmt = mysqli_prepare($conn, 'SELECT a.id, a.work_date, a.regular_hours, a.overtime_hours, a.notes, e.name, e.department FROM attendance a JOIN main_table e ON e.id=a.employee_id WHERE a.work_date BETWEEN ? AND ? ORDER BY a.work_date DESC, e.name');
    mysqli_stmt_bind_param($stmt, 'ss', $monthStart, $monthEnd);
}
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
$employees = [];
if (!$employeeOnly) {
    $employeeResult = mysqli_query($conn, "SELECT id, name FROM main_table WHERE status='Active' ORDER BY name");
    $employees = mysqli_fetch_all($employeeResult, MYSQLI_ASSOC);
}
$formError = $_SESSION['attendance_error'] ?? '';
unset($_SESSION['attendance_error']);
?>
<!-- Attendance page: monthly totals, entry form, and records table. -->
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Attendance &amp; hours | EMS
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
                            Time tracking
                        </p>
                        <h1>
                            Attendance &amp; hours
                        </h1>
                        <p class="muted">
                            Review regular hours and overtime recorded for each workday.
                        </p>
                    </div>
                    <div class="page-actions">
                        <a class="button secondary" href="index.php">
                            ← Back to overview
                        </a>
                    </div>
                </header>
<?php if ($formError !== ''): ?>
                <div class="notice error" role="alert">
    <?php echo escape($formError); ?>
                </div>
<?php endif; ?>
                <section class="stats-grid">
                    <article class="stat-card green">
                        <span>
                            Regular hours
                        </span>
                        <strong>
<?php echo money((float)$summary['regular_total']); ?>
                        </strong>
                        <span class="stat-note">
<?php echo escape($month); ?>
                        </span>
                    </article>
                    <article class="stat-card gold">
                        <span>
                            Overtime hours
                        </span>
                        <strong>
<?php echo money((float)$summary['overtime_total']); ?>
                        </strong>
                        <span class="stat-note">
<?php echo escape($month); ?>
                        </span>
                    </article>
                    <article class="stat-card">
                        <span>
<?php echo $employeeOnly ? 'Days recorded' : 'Employees with hours'; ?>
                        </span>
                        <strong>
<?php echo (int)($employeeOnly ? $summary['days'] : $summary['people']); ?>
                        </strong>
                        <span class="stat-note">
                            In selected month
                        </span>
                    </article>
                </section>
                <section class="panel" style="margin-bottom:18px">
                    <form class="toolbar" method="GET">
                        <div class="field">
                            <label for="month">
                                Month
                            </label>
<input id="month" name="month" type="month" value="<?php echo escape($month); ?>">
                        </div>
                        <button type="submit">
                            Show month
                        </button>
                    </form>
                </section>
                <section class="panel" style="margin-bottom:18px">
                    <h2>
<?php echo $employeeOnly ? 'Record my hours' : 'Record employee hours'; ?>
                    </h2>
                    <p class="muted">
                        Enter one record per employee and workday. Saving again updates that day's hours.
                    </p>
                    <form action="attendance_save.php" method="POST">
<input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                        <div class="form-grid">
<?php if (!$employeeOnly): ?>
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
                                    </option>
    <?php endforeach; ?>
                                </select>
                            </div>
<?php endif; ?>
                            <div class="field">
                                <label for="work_date">
                                    Work date
                                </label>
<input id="work_date" name="work_date" type="date" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="field">
                                <label for="regular_hours">
                                    Regular hours
                                </label>
                                <input id="regular_hours" name="regular_hours" type="number" min="0" max="24" step="0.25" value="8" required>
                            </div>
                            <div class="field">
                                <label for="overtime_hours">
                                    Overtime hours
                                </label>
                                <input id="overtime_hours" name="overtime_hours" type="number" min="0" max="24" step="0.25" value="0" required>
                            </div>
                            <div class="field span-2">
                                <label for="notes">
                                    Notes
                                </label>
                                <input id="notes" name="notes" maxlength="255" placeholder="Optional note about the shift">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">
                                Save hours
                            </button>
                        </div>
                    </form>
                </section>
                <section class="panel table-panel">
                    <div class="table-wrap">
<?php if (!$rows): ?>
                        <div class="empty-state">
                            No attendance records found for this month.
                        </div>
    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
        <?php if (!$employeeOnly): ?>
                                    <th>
                                        Employee
                                    </th>
                                    <th>
                                        Department
                                    </th>
        <?php endif; ?>
                                    <th>
                                        Work date
                                    </th>
                                    <th>
                                        Regular hours
                                    </th>
                                    <th>
                                        Overtime
                                    </th>
                                    <th>
                                        Total
                                    </th>
                                    <th>
                                        Notes
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
        <?php foreach ($rows as $row): ?>
                                <tr>
            <?php if (!$employeeOnly): ?>
                                    <td>
                <?php echo escape($row['name']); ?>
                                    </td>
                                    <td>
                <?php echo escape($row['department']); ?>
                                    </td>
            <?php endif; ?>
                                    <td>
            <?php echo escape($row['work_date']); ?>
                                    </td>
                                    <td>
            <?php echo money((float)$row['regular_hours']); ?>
                                    </td>
                                    <td>
            <?php echo money((float)$row['overtime_hours']); ?>
                                    </td>
                                    <td>
                                        <strong>
            <?php echo money((float)$row['regular_hours'] + (float)$row['overtime_hours']); ?>
                                        </strong>
                                    </td>
                                    <td>
            <?php echo escape($row['notes'] ?? ''); ?>
                                    </td>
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
