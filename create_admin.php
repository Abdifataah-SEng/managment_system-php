<?php
// Run from the command line only after importing employee_db.sql.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require 'db_connect.php';
$username = trim($argv[1] ?? '');
$password = $argv[2] ?? '';
if ($username === '' || $password === '') {
    fwrite(STDERR, "Usage: php create_admin.php <username> <password>\n");
    exit(1);
}
$sql = "INSERT INTO admin (id, username, password) VALUES (1, ?, ?) ON DUPLICATE KEY UPDATE username=VALUES(username), password=VALUES(password)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
echo "Admin account created or updated.\n";
?>
