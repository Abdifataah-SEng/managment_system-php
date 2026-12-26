<?php
require_once 'app.php';
require_login();
$query = $_GET['q'] ?? '';
$status = $_GET['status'] ?? '';
$parts = [];
if (is_string($query) && $query !== '') {
    $parts['q'] = substr($query, 0, 100);
}
if (is_string($status) && in_array($status, ['Active', 'Inactive'], true)) {
    $parts['status'] = $status;
}
redirect_to('view.php' . ($parts ? '?' . http_build_query($parts) : ''));
