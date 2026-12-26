<?php
// Employee update handler: validate submitted fields and save the selected record.
require_once 'app.php';
require_roles(['admin', 'manager']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Submit the employee form to update a record.');
}
verify_csrf();
$employeeId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$employeeId || $employeeId < 1) {
    http_response_code(400);
    exit('A valid employee ID is required.');
}
$values = ['name' => post_text('name'), 'email' => post_text('email'), 'phone' => post_text('phone'), 'position' => post_text('position'), 'department' => post_text('department'), 'salary' => post_text('salary'), 'status' => post_text('status'), 'hired_on' => post_text('hired_on')];
if ($values['name'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL) || $values['position'] === '' || $values['department'] === '' || !is_numeric($values['salary']) || (float)$values['salary'] < 0 || (float)$values['salary'] > 99999999.99 || !in_array($values['status'], ['Active', 'Inactive'], true) || !valid_date($values['hired_on'])) {
    $_SESSION['employee_edit_values'] = $values;
    $_SESSION['employee_edit_error'] = 'Check the required fields, email, salary, status, and hire date.';
    redirect_to('update.php?id=' . $employeeId);
}
require 'db_connect.php';
$hireDate = $values['hired_on'] !== '' ? $values['hired_on'] : null;
$stmt = mysqli_prepare($conn, 'UPDATE main_table SET name=?, email=?, phone=?, position=?, department=?, salary=?, status=?, hired_on=? WHERE id=?');
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'sssssdssi', $values['name'], $values['email'], $values['phone'], $values['position'], $values['department'], $values['salary'], $values['status'], $hireDate, $employeeId) || !mysqli_stmt_execute($stmt)) {
    error_log('Employee update failed: ' . mysqli_error($conn));
    $_SESSION['employee_edit_values'] = $values;
    $_SESSION['employee_edit_error'] = 'Could not update this employee. Check the database and try again.';
    redirect_to('update.php?id=' . $employeeId);
}
$_SESSION['employee_flash'] = 'Employee details updated.';
redirect_to('view.php');
