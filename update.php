<?php
require_once 'app.php';
require_roles(['admin', 'manager']);
$employeeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$employeeId || $employeeId < 1) {
    http_response_code(400);
    exit('A valid employee ID is required.');
}
require 'db_connect.php';
$stmt = mysqli_prepare($conn, 'SELECT id, name, email, phone, position, department, salary, status, hired_on FROM main_table WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $employeeId);
mysqli_stmt_execute($stmt);
$employee = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$employee) {
    http_response_code(404);
    exit('Employee record not found.');
}
$values = $_SESSION['employee_edit_values'] ?? $employee;
$error = $_SESSION['employee_edit_error'] ?? '';
unset($_SESSION['employee_edit_values'], $_SESSION['employee_edit_error']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Edit employee | EMS
        </title>
        <link rel="stylesheet" href="assets/app.css">
    </head>
    <body>
        <div class="app-shell">
<?php include 'sidebar.php'; ?>
            <main class="main-content">
                <header class="page-header">
                    <div>
                        <p class="eyebrow">
                            People directory
                        </p>
                        <h1>
                            Edit employee
                        </h1>
                        <p class="muted">
                            Update employee details and employment status.
                        </p>
                    </div>
                    <div class="page-actions">
                        <a class="button secondary" href="view.php">
                            ← Back to employees
                        </a>
                    </div>
                </header>
<?php if ($error !== ''): ?>
                <div class="notice error" role="alert">
    <?php echo escape($error); ?>
                </div>
<?php endif; ?>
                <section class="panel">
                    <form action="update_process.php" method="POST">
<input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
<input type="hidden" name="id" value="<?php echo (int)$employeeId; ?>">
                        <div class="form-grid">
                            <div class="field">
                                <label for="name">
                                    Full name
                                </label>
<input id="name" name="name" maxlength="100" value="<?php echo escape((string)$values['name']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="email">
                                    Email address
                                </label>
<input id="email" name="email" type="email" maxlength="100" value="<?php echo escape((string)$values['email']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="phone">
                                    Phone
                                </label>
<input id="phone" name="phone" maxlength="20" value="<?php echo escape((string)($values['phone'] ?? '')); ?>">
                            </div>
                            <div class="field">
                                <label for="position">
                                    Position
                                </label>
<input id="position" name="position" maxlength="100" value="<?php echo escape($values['position']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="department">
                                    Department
                                </label>
<input id="department" name="department" maxlength="100" value="<?php echo escape($values['department']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="salary">
                                    Monthly salary
                                </label>
<input id="salary" name="salary" type="number" min="0" max="99999999.99" step="0.01" value="<?php echo escape((string)$values['salary']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="status">
                                    Employment status
                                </label>
                                <select id="status" name="status">
<option value="Active" <?php echo $values['status'] === 'Active' ? 'selected' : ''; ?>>Active
                                    </option>
<option value="Inactive" <?php echo $values['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive
                                    </option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="hired_on">
                                    Hire date
                                </label>
<input id="hired_on" name="hired_on" type="date" value="<?php echo escape((string)($values['hired_on'] ?? '')); ?>">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">
                                Save changes
                            </button>
                            <a class="button secondary" href="view.php">
                                Cancel
                            </a>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </body>
</html>
