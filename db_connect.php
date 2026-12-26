<?php
// Set DB_HOST, DB_USER, DB_PASSWORD and DB_NAME in the web server environment
// when the local defaults do not match your MySQL installation.
if (!extension_loaded('mysqli')) {
    http_response_code(500);
    exit('The PHP MySQLi extension is required. Enable it in php.ini and restart Apache.');
}
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect(
    getenv('DB_HOST') ?: '127.0.0.1',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: '',
    getenv('DB_NAME') ?: 'employee_db'
);
if (!$conn) {
    error_log('Employee Management database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Could not connect to the employee database. Check that MySQL is running and employee_db is imported.');
}
if (!mysqli_set_charset($conn, 'utf8mb4')) {
    error_log('Could not set the database connection character set: ' . mysqli_error($conn));
    http_response_code(500);
    exit('Could not configure the employee database connection.');
}
