<?php
// Shared session, access-control, form-token, and output helpers.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Require an authenticated session before protected pages continue.
function require_login(): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header('Location: login.php');
        exit;
    }
}

// Enforce role-based access after confirming the user is signed in.
function require_roles(array $allowed): void
{
    require_login();
    if (!in_array($_SESSION['role'], $allowed, true)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
}

// Shortcut for pages that only administrators can use.
function require_admin(): void
{
    require_roles(['admin']);
}

// Create the token used to protect state-changing forms.
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Reject POST requests that do not include the current session token.
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('This form expired. Return to the page and try again.');
    }
}

// Escape text before placing it in HTML output.
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Read and trim a text field from a submitted form.
function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Check an optional or required date in YYYY-MM-DD format.
function valid_date(string $value): bool
{
    if ($value === '') {
        return true;
    }
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts)) {
        return false;
    }
    return checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
}

// Display monetary and hour totals with two decimal places.
function money(float $amount): string
{
    return number_format($amount, 2);
}

// Redirect to another local page and stop the current request.
function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}
