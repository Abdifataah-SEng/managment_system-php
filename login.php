<?php
require_once 'app.php';
if (!empty($_SESSION['user_id'])) {
    redirect_to('index.php');
}
$loginError = isset($_GET['error']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Sign in | Employee Management
        </title>
        <link rel="stylesheet" href="assets/app.css">
    </head>
    <body>
        <main class="login-page">
            <section class="login-image" aria-label="Team at work">
                <img src="assets/team-at-work.jpg" alt="Colleagues working together at a table">
                <div class="login-caption">
                    <h1>
                        Good work starts with a clear view.
                    </h1>
                    <p>
                        People, time, payroll, and company finances in one organized workspace.
                    </p>
                    <div class="photo-credit">
                        Photo:
                        <a href="https://unsplash.com/photos/people-sitting-down-near-table-with-assorted-laptop-computers-2FPjlAyMQTA" rel="noreferrer" target="_blank">
                            Unsplash
                        </a>
                    </div>
                </div>
            </section>
            <section class="login-card">
                <a class="brand" href="login.php">
                    <span class="brand-mark">
                        EMS
                    </span>
                    <span>
                        Employee
                        <br>
                        Management
                    </span>
                </a>
                <p class="eyebrow">
                    Secure workspace
                </p>
                <h2>
                    Sign in
                </h2>
                <p class="muted">
                    Use your account to continue.
                </p>
<?php if ($loginError): ?>
                <div class="notice error" role="alert">
                    The username or password is incorrect, or this account is inactive.
                </div>
<?php endif; ?>
                <form action="login_process.php" method="POST">
<input type="hidden" name="csrf_token" value="<?php echo escape(csrf_token()); ?>">
                    <div class="field">
                        <label for="username">
                            Username
                        </label>
                        <input id="username" name="username" type="text" autocomplete="username" maxlength="50" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password">
                            Password
                        </label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                    <button type="submit">
                        Sign in
                    </button>
                </form>
                <p class="login-note">
                    Access is based on your assigned role. Contact an administrator if you need help.
                </p>
            </section>
        </main>
    </body>
</html>
