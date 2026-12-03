<?php
require_once __DIR__ . '/db.php';
start_secure_session();

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    unset(
        $_SESSION['hr_logged_in'],
        $_SESSION['hr_user_id'],
        $_SESSION['hr_username'],
        $_SESSION['hr_full_name'],
        $_SESSION['hr_role'],
        $_SESSION['auth_user'],
        $_SESSION['auth_user_id'],
        $_SESSION['auth_email'],
        $_SESSION['auth_role']
    );
    session_regenerate_id(true);
    header('Location: login.php?logged_out=1');
    exit();
}

if (!empty($_SESSION['hr_logged_in']) && in_array($_SESSION['hr_role'] ?? '', ['admin', 'manager'], true)) {
    header('Location: manage.php');
    exit();
}

$conn = get_db_connection();
ensure_users_table($conn);

$errorMsg = '';
$infoMsg  = isset($_GET['logged_out']) ? 'You have been signed out safely.' : '';
$enteredUsername = '';

$maxAttempts = 5;
$lockoutSeconds = 60;
$lockoutUntil = (int)($_SESSION['hr_lockout_until'] ?? 0);
$now = time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? null;
    if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
        $errorMsg = 'Invalid security token. Please refresh the page and try again.';
    } elseif ($lockoutUntil > $now) {
        $remaining = $lockoutUntil - $now;
        $errorMsg = "Too many failed login attempts. Please wait {$remaining} seconds before trying again.";
    } else {
        $enteredUsername = trim(stripslashes((string)($_POST['username'] ?? '')));
        $password = (string)($_POST['password'] ?? '');

        if ($enteredUsername === '' || $password === '') {
            $errorMsg = 'Please enter both username/email and password.';
        } else {
            $user = authenticate_user($conn, $enteredUsername, $password);
            if ($user && in_array($user['role'], ['admin', 'manager'], true)) {
                session_regenerate_id(true);
                unset($_SESSION['hr_login_attempts'], $_SESSION['hr_lockout_until']);
                $_SESSION['hr_logged_in'] = true;
                $_SESSION['hr_user_id']   = (int)$user['user_id'];
                $_SESSION['hr_username']  = $user['username'];
                $_SESSION['hr_full_name'] = $user['full_name'];
                $_SESSION['hr_role']      = $user['role'];
                $_SESSION['auth_user']    = explode('@', $user['username'])[0];
                $_SESSION['auth_email']   = $user['email'];
                $_SESSION['auth_role']    = $user['role'];

                $conn->close();
                header('Location: manage.php');
                exit();
            }

            $attempts = (int)($_SESSION['hr_login_attempts'] ?? 0) + 1;
            $_SESSION['hr_login_attempts'] = $attempts;
            if ($attempts >= $maxAttempts) {
                $_SESSION['hr_lockout_until'] = time() + $lockoutSeconds;
                $_SESSION['hr_login_attempts'] = 0;
                $errorMsg = "Too many failed login attempts. Login temporarily locked for {$lockoutSeconds} seconds.";
            } else {
                $left = $maxAttempts - $attempts;
                $errorMsg = "Invalid credentials. ({$left} attempt" . ($left === 1 ? '' : 's') . " remaining)";
            }
        }
    }
}

$conn->close();
$csrfToken = get_csrf_token();

$pageTitle       = 'HR Manager Login | Chin-su Clinic';
$pageDescription = 'Sign in to the Chin-su Clinic HR Manager Portal to manage Expressions of Interest.';
$pageAuthor      = 'Nguyen Tran Anh Minh';
$activePage      = 'manage';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="page-shell-section">
        <div class="login-card">
            <p class="label" style="margin-bottom: 8px;">HR PORTAL</p>
            <h1>Manager Sign In</h1>
            <p class="login-subtitle">Authenticate with your HR manager credentials to access EOI management.</p>

            <?php if ($infoMsg !== ''): ?>
                <div class="alert-box alert-success"><?= e($infoMsg) ?></div>
            <?php endif; ?>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert-box alert-error"><?= e($errorMsg) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="portal-field">
                    <label for="username">Username or Email</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        autocomplete="username"
                        placeholder="Enter username or email"
                        value="<?= e($enteredUsername) ?>">
                </div>

                <div class="portal-field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Enter password">
                </div>

                <button type="submit" class="btn-teal" style="width: 100%; margin-top: 6px;">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In to Manage EOIs
                </button>
            </form>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
