<?php
// Employee creation handler: validate the form, insert the record, and return to the directory.
require_once 'app.php';
require_roles(['admin', 'manager']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Submit the employee form to save a record.');
}
verify_csrf();
$values = ['name' => post_text('name'), 'email' => post_text('email'), 'phone' => post_text('phone'), 'position' => post_text('position'), 'department' => post_text('department'), 'salary' => post_text('salary'), 'status' => post_text('status'), 'hired_on' => post_text('hired_on')];
$dateValid = valid_date($values['hired_on']);
if ($values['name'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL) || $values['position'] === '' || $values['department'] === '' || !is_numeric($values['salary']) || (float)$values['salary'] < 0 || (float)$values['salary'] > 99999999.99 || !in_array($values['status'], ['Active', 'Inactive'], true) || !$dateValid) {
    $_SESSION['employee_form_values'] = $values;
    $_SESSION['employee_form_error'] = 'Check the required fields, email, salary, and hire date, then try again.';
    redirect_to('add.php');
}
require 'db_connect.php';
$stmt = mysqli_prepare($conn, 'INSERT INTO main_table (name, email, phone, position, department, salary, status, hired_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
$hireDate = $values['hired_on'] !== '' ? $values['hired_on'] : null;
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'sssssdss', $values['name'], $values['email'], $values['phone'], $values['position'], $values['department'], $values['salary'], $values['status'], $hireDate) || !mysqli_stmt_execute($stmt)) {
    error_log('Employee save failed: ' . mysqli_error($conn));
    $_SESSION['employee_form_values'] = $values;
    $_SESSION['employee_form_error'] = 'Could not save this employee. Check the database and try again.';
    redirect_to('add.php');
}
$_SESSION['employee_flash'] = 'Employee added successfully.';
redirect_to('view.php');
