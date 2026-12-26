<?php
// Run from a terminal to check the local database and required modules.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require 'db_connect.php';
$requiredTables = ['admin', 'main_table', 'attendance', 'payroll', 'finance_transactions'];
foreach ($requiredTables as $table) {
    $safeTable = mysqli_real_escape_string($conn, $table);
    $result = mysqli_query($conn, "SHOW TABLES LIKE '{$safeTable}'");
    if (!$result || mysqli_num_rows($result) !== 1) {
        fwrite(STDERR, "Missing database table: {$table}\n");
        exit(1);
    }
}
$result = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM main_table');
$employeeCount = (int)mysqli_fetch_assoc($result)['total'];
$result = mysqli_query($conn, "SELECT COUNT(DISTINCT role) AS total FROM admin WHERE is_active=1 AND role IN ('admin','manager','employee')");
$roleCount = (int)mysqli_fetch_assoc($result)['total'];
if ($employeeCount < 1 || $roleCount !== 3) {
    fwrite(STDERR, "Database content check failed: employee rows or demo roles are missing.\n");
    exit(1);
}
echo "Database connection: OK\n";
echo "Required tables: OK\n";
echo "Employee records: {$employeeCount}\n";
echo "Active demo roles: {$roleCount}\n";
