<?php
// Authentication handler: verify credentials and establish the signed-in session.
require_once 'app.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('login.php');
}
verify_csrf();
require 'db_connect.php';
$username = post_text('username');
$password = $_POST['password'] ?? '';
$password = is_string($password) ? $password : '';
$stmt = mysqli_prepare($conn, 'SELECT id, username, password, role, employee_id, is_active FROM admin WHERE username = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
if (!$user || (int)$user['is_active'] !== 1 || !password_verify($password, $user['password'])) {
    redirect_to('login.php?error=1');
}
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['employee_id'] = $user['employee_id'] === null ? null : (int)$user['employee_id'];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
redirect_to('index.php');
