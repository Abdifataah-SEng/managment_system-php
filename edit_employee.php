<?php
$employeeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$employeeId || $employeeId < 1) {
    http_response_code(400);
    exit('A valid employee ID is required.');
}
header('Location: update.php?id=' . $employeeId);
exit;
