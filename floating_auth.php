<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$authMessage = '';
$authOpen = isset($_GET['auth_open']) && $_GET['auth_open'] === '1';
$activeTab = (isset($_GET['auth_tab']) && $_GET['auth_tab'] === 'signup') ? 'signup' : 'signin';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    $authOpen = true;

    if ($_POST['auth_action'] === 'logout') {
        unset($_SESSION['auth_user']);
        $authMessage = 'You have signed out.';
        $authOpen = false;
    } elseif ($_POST['auth_action'] === 'signin') {
        $activeTab = 'signin';
        $email = trim($_POST['signin_email'] ?? '');
        if ($email !== '') {
            $namePart = explode('@', $email)[0];
            $_SESSION['auth_user'] = htmlspecialchars($namePart, ENT_QUOTES, 'UTF-8');
            $authMessage = 'Signed in successfully!';
        }
    } elseif ($_POST['auth_action'] === 'signup') {
        $activeTab = 'signup';
        $fullName = trim($_POST['signup_name'] ?? '');
        if ($fullName !== '') {
            $firstName = explode(' ', $fullName)[0];
            $_SESSION['auth_user'] = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
            $authMessage = 'Account created! Welcome, ' . $_SESSION['auth_user'] . '.';
        }
    }
}

$baseQuery = $_GET;
unset($baseQuery['auth_open'], $baseQuery['auth_tab']);

$toggleQuery = $baseQuery;
$toggleQuery['auth_open'] = $authOpen ? '0' : '1';
$toggleQuery['auth_tab'] = $activeTab;
$toggleUrl = $currentPath . '?' . http_build_query($toggleQuery);

$closeQuery = $baseQuery;
$closeQuery['auth_open'] = '0';
$closeUrl = $currentPath . '?' . http_build_query($closeQuery);

$signinQuery = $baseQuery;
$signinQuery['auth_open'] = '1';
$signinQuery['auth_tab'] = 'signin';
$signinTabUrl = $currentPath . '?' . http_build_query($signinQuery);

$signupQuery = $baseQuery;
$signupQuery['auth_open'] = '1';
$signupQuery['auth_tab'] = 'signup';
$signupTabUrl = $currentPath . '?' . http_build_query($signupQuery);

$signedInUser = $_SESSION['auth_user'] ?? null;
?>

<div class="floating-auth-wrapper">
    <?php if ($authOpen): ?>
        <div class="floating-auth-card">
            <div class="auth-card-header">
                <h4><i class="fa-solid fa-user-shield" style="color: #14B8A6; margin-right: 6px;"></i>Candidate Portal</h4>
                <a href="<?= htmlspecialchars($closeUrl, ENT_QUOTES, 'UTF-8') ?>" class="auth-close-link" aria-label="Close portal">&times;</a>
            </div>

            <?php if ($signedInUser): ?>
                <div class="auth-signed-in-box">
                    <p>Signed in as <strong><?= $signedInUser ?></strong></p>
                    <form method="POST" action="<?= htmlspecialchars($currentPath, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="auth_action" value="logout">
                        <button type="submit" class="auth-submit-btn">Sign Out</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="auth-tabs">
                    <a href="<?= htmlspecialchars($signinTabUrl, ENT_QUOTES, 'UTF-8') ?>"
                       class="auth-tab-link <?= $activeTab === 'signin' ? 'active' : '' ?>">Sign In</a>
                    <a href="<?= htmlspecialchars($signupTabUrl, ENT_QUOTES, 'UTF-8') ?>"
                       class="auth-tab-link <?= $activeTab === 'signup' ? 'active' : '' ?>">Sign Up</a>
                </div>

                <?php if ($activeTab === 'signin'): ?>
                    <form class="auth-form" method="POST" action="<?= htmlspecialchars($signinTabUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="auth_action" value="signin">
                        <div class="auth-input-group">
                            <label for="signin_email">Email Address</label>
                            <input type="email" id="signin_email" name="signin_email" placeholder="you@example.com" required>
                        </div>
                        <div class="auth-input-group">
                            <label for="signin_password">Password</label>
                            <input type="password" id="signin_password" name="signin_password" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="auth-submit-btn">Sign In &rarr;</button>
                    </form>
                <?php else: ?>
                    <form class="auth-form" method="POST" action="<?= htmlspecialchars($signupTabUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="auth_action" value="signup">
                        <div class="auth-input-group">
                            <label for="signup_name">Full Name</label>
                            <input type="text" id="signup_name" name="signup_name" placeholder="Tran Truong Hieu" required>
                        </div>
                        <div class="auth-input-group">
                            <label for="signup_email">Email Address</label>
                            <input type="email" id="signup_email" name="signup_email" placeholder="you@example.com" required>
                        </div>
                        <div class="auth-input-group">
                            <label for="signup_password">Create Password</label>
                            <input type="password" id="signup_password" name="signup_password" minlength="6" placeholder="Min. 6 characters" required>
                        </div>
                        <button type="submit" class="auth-submit-btn">Create Account &rarr;</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($authMessage !== ''): ?>
                <p class="auth-feedback"><?= htmlspecialchars($authMessage, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a href="<?= htmlspecialchars($toggleUrl, ENT_QUOTES, 'UTF-8') ?>" class="floating-auth-pill">
        <i class="fa-solid fa-user"></i>
        <span><?= $signedInUser ? 'Hi, ' . $signedInUser : 'Sign In / Sign Up' ?></span>
    </a>
</div>