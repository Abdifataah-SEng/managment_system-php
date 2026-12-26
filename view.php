<?php
// Employee directory section: read search and status filters, then load matching rows.
require_once 'app.php';
require_login();
require 'db_connect.php';
$role = $_SESSION['role'];
$search = $_GET['q'] ?? '';
$search = is_string($search) ? trim(substr($search, 0, 100)) : '';
$status = $_GET['status'] ?? '';
$status = is_string($status) && in_array($status, ['Active', 'Inactive'], true) ? $status : '';
$where = [];
$types = '';
$params = [];
if ($role === 'employee') {
    $where[] = 'id = ?';
    $types .= 'i';
    $params[] = (int)($_SESSION['employee_id'] ?? 0);
} else {
    if ($search !== '') {
        $where[] = '(name LIKE ? OR email LIKE ? OR position LIKE ? OR department LIKE ?)';
        $pattern = '%' . $search . '%';
        $types .= 'ssss';
        array_push($params, $pattern, $pattern, $pattern, $pattern);
    }
    if ($status !== '') {
        $where[] = 'status = ?';
        $types .= 's';
        $params[] = $status;
    }
}
$sql = 'SELECT id, name, email, phone, position, department, salary, status, hired_on FROM main_table';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY name ASC';
$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$employees = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
$flash = $_SESSION['employee_flash'] ?? '';
unset($_SESSION['employee_flash']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Employees | EMS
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
<?php echo $role === 'employee' ? 'My employee record' : 'Employees'; ?>
                        </h1>
                        <p class="muted">
                            Employee details, departments, salary, and current status.
                        </p>
                    </div>
                    <div class="page-actions">
                        <a class="button secondary" href="index.php">
                            ← Back to overview
                        </a>
<?php if ($role !== 'employee'): ?>
                        <a class="button" href="add.php">
                            Add employee
                        </a>
<?php endif; ?>
                    </div>
                </header>
<?php if ($flash !== ''): ?>
                <div class="notice success" role="status">
    <?php echo escape($flash); ?>
                </div>
<?php endif; ?>
<?php if ($role !== 'employee'): ?>
                <form class="toolbar" action="search.php" method="GET">
                    <div class="field search-field">
                        <label for="q">
                            Search employees
                        </label>
    <input id="q" name="q" value="<?php echo escape($search); ?>" placeholder="Name, email, position, or department">
                    </div>
                    <div class="field">
                        <label for="status">
                            Status
                        </label>
                        <select id="status" name="status">
                            <option value="">
                                All statuses
                            </option>
    <option value="Active" <?php echo $status === 'Active' ? 'selected' : ''; ?>>Active
                            </option>
    <option value="Inactive" <?php echo $status === 'Inactive' ? 'selected' : ''; ?>>Inactive
                            </option>
                        </select>
                    </div>
                    <button type="submit">
                        Search
                    </button>
                    <a class="button secondary" href="view.php">
                        Clear
                    </a>
                </form>
<?php endif; ?>
                <section class="panel table-panel">
                    <div class="table-wrap">
<?php if (!$employees): ?>
                        <div class="empty-state">
                            No employee records match this search.
                        </div>
    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        ID
                                    </th>
                                    <th>
                                        Name
                                    </th>
                                    <th>
                                        Department
                                    </th>
                                    <th>
                                        Position
                                    </th>
                                    <th>
                                        Email
                                    </th>
                                    <th>
                                        Salary / month
                                    </th>
                                    <th>
                                        Status
                                    </th>
        <?php if ($role !== 'employee'): ?>
                                    <th>
                                        Actions
                                    </th>
        <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
        <?php foreach ($employees as $employee): ?>
                                <tr>
                                    <td>
            <?php echo (int)$employee['id']; ?>
                                    </td>
                                    <td>
                                        <strong>
            <?php echo escape($employee['name']); ?>
                                        </strong>
                                    </td>
                                    <td>
            <?php echo escape($employee['department']); ?>
                                    </td>
                                    <td>
            <?php echo escape($employee['position']); ?>
                                    </td>
                                    <td>
            <?php echo escape($employee['email']); ?>
                                    </td>
                                    <td>
            <?php echo money((float)$employee['salary']); ?>
                                    </td>
                                    <td>
            <span class="badge <?php echo $employee['status'] === 'Inactive' ? 'inactive' : ''; ?>">
            <?php echo escape($employee['status']); ?>
                                        </span>
                                    </td>
            <?php if ($role !== 'employee'): ?>
                                    <td>
                                        <div class="row-actions">
                <a class="button secondary small" href="update.php?id=<?php echo (int)$employee['id']; ?>">Edit
                                            </a>
                                            <form class="inline-form" action="delete.php" method="POST" onsubmit="return confirm('Delete this employee and their linked attendance and payroll records?')">
                <input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                <input type="hidden" name="id" value="<?php echo (int)$employee['id']; ?>">
                                                <button class="danger-button small-button" type="submit">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
            <?php endif; ?>
                                </tr>
        <?php endforeach; ?>
                            </tbody>
                        </table>
    <?php endif; ?>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
