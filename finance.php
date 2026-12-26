<?php
// Load finance totals and transactions for the selected date range.
require_once 'app.php';
require_roles(['admin', 'manager']);
require 'db_connect.php';
$month = $_GET['month'] ?? date('Y-m');
if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    $month = date('Y-m');
}
$monthStart = $month . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(CASE WHEN type='Income' THEN amount ELSE 0 END),0) AS income, COALESCE(SUM(CASE WHEN type='Expense' THEN amount ELSE 0 END),0) AS expenses FROM finance_transactions WHERE transaction_date BETWEEN ? AND ?");
mysqli_stmt_bind_param($stmt, 'ss', $monthStart, $monthEnd);
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) AS paid_payroll FROM payroll WHERE status='Paid' AND paid_at BETWEEN ? AND ?");
mysqli_stmt_bind_param($stmt, 'ss', $monthStart, $monthEnd);
mysqli_stmt_execute($stmt);
$paidPayroll = (float)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['paid_payroll'];
$stmt = mysqli_prepare($conn, 'SELECT f.id, f.type, f.category, f.description, f.amount, f.transaction_date, e.name AS employee_name FROM finance_transactions f LEFT JOIN main_table e ON e.id=f.employee_id WHERE f.transaction_date BETWEEN ? AND ? ORDER BY f.transaction_date DESC, f.id DESC');
mysqli_stmt_bind_param($stmt, 'ss', $monthStart, $monthEnd);
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
$employees = mysqli_fetch_all(mysqli_query($conn, "SELECT id, name FROM main_table WHERE status='Active' ORDER BY name"), MYSQLI_ASSOC);
$error = $_SESSION['finance_error'] ?? '';
unset($_SESSION['finance_error']);
$income = (float)$summary['income'];
$expenses = (float)$summary['expenses'];
?>
<!-- Finance page: income and expense totals, entry form, and ledger. -->
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Finance ledger | EMS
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
                            Cash movement
                        </p>
                        <h1>
                            Finance ledger
                        </h1>
                        <p class="muted">
                            Compare recorded income with expenses and paid payroll.
                        </p>
                    </div>
                    <div class="page-actions">
                        <a class="button secondary" href="index.php">
                            ← Back to overview
                        </a>
                    </div>
                </header>
<?php if ($error !== ''): ?>
                <div class="notice error" role="alert">
    <?php echo escape($error); ?>
                </div>
<?php endif; ?>
                <section class="stats-grid">
                    <article class="stat-card green">
                        <span>
                            Income received
                        </span>
                        <strong>
<?php echo money($income); ?>
                        </strong>
                        <span class="stat-note">
<?php echo escape($month); ?>
                        </span>
                    </article>
                    <article class="stat-card red">
                        <span>
                            Operating expenses
                        </span>
                        <strong>
<?php echo money($expenses); ?>
                        </strong>
                        <span class="stat-note">
                            Excludes payroll below
                        </span>
                    </article>
                    <article class="stat-card gold">
                        <span>
                            Payroll paid
                        </span>
                        <strong>
<?php echo money($paidPayroll); ?>
                        </strong>
                        <span class="stat-note">
                            By payment date
                        </span>
                    </article>
<article class="stat-card <?php echo ($income - $expenses - $paidPayroll) < 0 ? 'red' : 'green'; ?>">
                        <span>
                            Net cash flow
                        </span>
                        <strong>
<?php echo money($income - $expenses - $paidPayroll); ?>
                        </strong>
                        <span class="stat-note">
                            Income − expenses − paid payroll
                        </span>
                    </article>
                </section>
                <section class="panel" style="margin-bottom:18px">
                    <form class="toolbar" method="GET">
                        <div class="field">
                            <label for="month">
                                Ledger month
                            </label>
<input id="month" name="month" type="month" value="<?php echo escape($month); ?>">
                        </div>
                        <button type="submit">
                            Show month
                        </button>
                    </form>
                </section>
<?php if ($_SESSION['role'] === 'admin'): ?>
                <section class="panel" style="margin-bottom:18px">
                    <h2>
                        Record income or expense
                    </h2>
                    <p class="muted">
                        Record payroll in the Payroll section; paid payroll is included separately in net cash flow.
                    </p>
                    <form action="finance_save.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                        <div class="form-grid">
                            <div class="field">
                                <label for="type">
                                    Transaction type
                                </label>
                                <select id="type" name="type">
                                    <option>
                                        Income
                                    </option>
                                    <option>
                                        Expense
                                    </option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="category">
                                    Category
                                </label>
                                <input id="category" name="category" maxlength="80" required placeholder="Client revenue, rent, supplies">
                            </div>
                            <div class="field">
                                <label for="amount">
                                    Amount
                                </label>
                                <input id="amount" name="amount" type="number" min="0.01" max="99999999.99" step="0.01" required>
                            </div>
                            <div class="field">
                                <label for="transaction_date">
                                    Date received or paid
                                </label>
                                <input id="transaction_date" name="transaction_date" type="date" required>
                            </div>
                            <div class="field span-2">
                                <label for="description">
                                    Description
                                </label>
                                <input id="description" name="description" maxlength="255" required>
                            </div>
                            <div class="field">
                                <label for="employee_id">
                                    Related employee (optional)
                                </label>
                                <select id="employee_id" name="employee_id">
                                    <option value="">
                                        No employee
                                    </option>
    <?php foreach ($employees as $employee): ?>
        <option value="<?php echo (int)$employee['id']; ?>">
        <?php echo escape($employee['name']); ?>
                                    </option>
    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">
                                Save transaction
                            </button>
                        </div>
                    </form>
                </section>
<?php endif; ?>
                <section class="panel table-panel">
                    <div class="table-wrap">
<?php if (!$rows): ?>
                        <div class="empty-state">
                            No ledger transactions for this month.
                        </div>
    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        Date
                                    </th>
                                    <th>
                                        Type
                                    </th>
                                    <th>
                                        Category
                                    </th>
                                    <th>
                                        Description
                                    </th>
                                    <th>
                                        Employee
                                    </th>
                                    <th>
                                        Amount
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
        <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td>
            <?php echo escape($row['transaction_date']); ?>
                                    </td>
                                    <td>
            <span class="badge <?php echo $row['type'] === 'Expense' ? 'expense' : ''; ?>">
            <?php echo escape($row['type']); ?>
                                        </span>
                                    </td>
                                    <td>
            <?php echo escape($row['category']); ?>
                                    </td>
                                    <td>
            <?php echo escape($row['description']); ?>
                                    </td>
                                    <td>
            <?php echo escape($row['employee_name'] ?? '—'); ?>
                                    </td>
            <td class="<?php echo $row['type'] === 'Expense' ? 'money-negative' : 'money-positive'; ?>">
            <?php echo $row['type'] === 'Expense' ? '−' : '+'; ?>
            <?php echo money((float)$row['amount']); ?>
                                    </td>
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
