<?php
// Employee deletion handler: accept a CSRF-protected POST and remove one record.
require_once 'app.php';
require_roles(['admin', 'manager']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Use the delete button in the employee directory.');
}
verify_csrf();
$employeeId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$employeeId || $employeeId < 1) {
    http_response_code(400);
    exit('A valid employee ID is required.');
}
require 'db_connect.php';
$stmt = mysqli_prepare($conn, 'DELETE FROM main_table WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $employeeId);
mysqli_stmt_execute($stmt);
$_SESSION['employee_flash'] = mysqli_stmt_affected_rows($stmt) ? 'Employee and linked attendance/payroll records deleted.' : 'No employee record matched that ID.';
redirect_to('view.php');
