<?php
require_once 'app.php';
require_roles(['admin', 'manager']);
$values = $_SESSION['employee_form_values'] ?? ['name' => '', 'email' => '', 'phone' => '', 'position' => '', 'department' => '', 'salary' => '', 'status' => 'Active', 'hired_on' => ''];
$error = $_SESSION['employee_form_error'] ?? '';
unset($_SESSION['employee_form_values'], $_SESSION['employee_form_error']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Add employee | EMS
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
                            Add employee
                        </h1>
                        <p class="muted">
                            Create an employee record with role, salary, and status information.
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
                    <form action="save.php" method="POST">
<input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                        <div class="form-grid">
                            <div class="field">
                                <label for="name">
                                    Full name
                                </label>
<input id="name" name="name" maxlength="100" value="<?php echo escape($values['name']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="email">
                                    Email address
                                </label>
<input id="email" name="email" type="email" maxlength="100" value="<?php echo escape($values['email']); ?>" required>
                            </div>
                            <div class="field">
                                <label for="phone">
                                    Phone
                                </label>
<input id="phone" name="phone" maxlength="20" value="<?php echo escape($values['phone']); ?>">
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
<input id="hired_on" name="hired_on" type="date" value="<?php echo escape($values['hired_on']); ?>">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">
                                Save employee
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
