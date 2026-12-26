<?php
// Payroll handler: create a pay record or mark an existing pending record as paid.
require_once 'app.php';
require_roles(['admin', 'manager']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Submit the payroll form to save a record.');
}
verify_csrf();
require 'db_connect.php';
$recordId = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
if ($recordId && post_text('action') === 'mark_paid') {
    $paidAt = date('Y-m-d');
    $stmt = mysqli_prepare($conn, "UPDATE payroll SET status='Paid', paid_at=? WHERE id=? AND status='Pending'");
    mysqli_stmt_bind_param($stmt, 'si', $paidAt, $recordId);
    mysqli_stmt_execute($stmt);
    redirect_to('payroll.php');
}
$employeeId = filter_var($_POST['employee_id'] ?? 0, FILTER_VALIDATE_INT);
$periodStart = post_text('period_start');
$periodEnd = post_text('period_end');
$amount = post_text('amount');
$status = post_text('status');
$paidAt = post_text('paid_at');
$notes = post_text('notes');
$valid = $employeeId > 0 && valid_date($periodStart) && valid_date($periodEnd) && $periodStart !== '' && $periodEnd !== '' && $periodStart <= $periodEnd && is_numeric($amount) && (float)$amount > 0 && (float)$amount <= 99999999.99 && in_array($status, ['Pending', 'Paid'], true) && ($paidAt === '' || valid_date($paidAt)) && ($status !== 'Paid' || $paidAt !== '');
if (!$valid) {
    $_SESSION['payroll_error'] = 'Check the employee, pay period, amount, and payment date.';
    redirect_to('payroll.php');
}
$paidDate = $paidAt !== '' ? $paidAt : null;
$createdBy = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'INSERT INTO payroll (employee_id, period_start, period_end, amount, status, paid_at, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'issdsssi', $employeeId, $periodStart, $periodEnd, $amount, $status, $paidDate, $notes, $createdBy);
mysqli_stmt_execute($stmt);
redirect_to('payroll.php');
