<?php
// Finance handler: validate and save one income or expense transaction.
require_once 'app.php';
require_roles(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Submit the finance form to save a transaction.');
}
verify_csrf();
$type = post_text('type');
$category = post_text('category');
$description = post_text('description');
$amount = post_text('amount');
$transactionDate = post_text('transaction_date');
$relatedEmployee = $_POST['employee_id'] ?? '';
$employeeId = $relatedEmployee === '' ? null : filter_var($relatedEmployee, FILTER_VALIDATE_INT);
if (!in_array($type, ['Income', 'Expense'], true) || $category === '' || strlen($category) > 80 || $description === '' || strlen($description) > 255 || !is_numeric($amount) || (float)$amount <= 0 || (float)$amount > 99999999.99 || !valid_date($transactionDate) || $transactionDate === '' || ($relatedEmployee !== '' && (!$employeeId || $employeeId < 1))) {
    $_SESSION['finance_error'] = 'Check the transaction type, category, description, amount, date, and employee.';
    redirect_to('finance.php');
}
require 'db_connect.php';
$userId = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'INSERT INTO finance_transactions (type, category, description, amount, transaction_date, employee_id, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sssdsii', $type, $category, $description, $amount, $transactionDate, $employeeId, $userId);
mysqli_stmt_execute($stmt);
redirect_to('finance.php');
