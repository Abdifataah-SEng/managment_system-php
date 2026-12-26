<?php
// Attendance handler: validate hours and insert or update the employee's daily entry.
require_once 'app.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Submit the hours form to save attendance.');
}
verify_csrf();
$employeeId = $_SESSION['role'] === 'employee' ? (int)($_SESSION['employee_id'] ?? 0) : (int)filter_var($_POST['employee_id'] ?? 0, FILTER_VALIDATE_INT);
$workDate = post_text('work_date');
$regular = post_text('regular_hours');
$overtime = post_text('overtime_hours');
$notes = post_text('notes');
$hoursValid = is_numeric($regular) && is_numeric($overtime) && (float)$regular >= 0 && (float)$overtime >= 0 && (float)$regular <= 24 && (float)$overtime <= 24 && (float)$regular + (float)$overtime <= 24 && (float)$regular + (float)$overtime > 0;
if ($employeeId < 1 || !valid_date($workDate) || $workDate === '' || $workDate > date('Y-m-d') || !$hoursValid || strlen($notes) > 255) {
    $_SESSION['attendance_error'] = 'Choose an employee and valid work date. Total regular plus overtime hours must be greater than 0 and no more than 24.';
    redirect_to('attendance.php');
}
require 'db_connect.php';
$stmt = mysqli_prepare($conn, 'INSERT INTO attendance (employee_id, work_date, regular_hours, overtime_hours, notes, recorded_by) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE regular_hours=VALUES(regular_hours), overtime_hours=VALUES(overtime_hours), notes=VALUES(notes), recorded_by=VALUES(recorded_by)');
$userId = (int)$_SESSION['user_id'];
mysqli_stmt_bind_param($stmt, 'isddsi', $employeeId, $workDate, $regular, $overtime, $notes, $userId);
mysqli_stmt_execute($stmt);
redirect_to('attendance.php?month=' . substr($workDate, 0, 7));
