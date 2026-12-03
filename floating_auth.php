<?php
require_once __DIR__ . '/db.php';
start_secure_session();

$currentPage = basename($_SERVER['PHP_SELF'] ?: 'index.php');
$authMessage = '';
$authMessageType = 'success';
$authOpen = isset($_GET['auth_open']) && $_GET['auth_open'] === '1';
$activeTab = (isset($_GET['auth_tab']) && $_GET['auth_tab'] === 'signup') ? 'signup' : 'signin';

$conn = get_db_connection();
ensure_users_table($conn);
ensure_jobs_tables($conn);
ensure_eoi_table($conn);

$isHrLoggedIn = !empty($_SESSION['hr_logged_in']) && in_array($_SESSION['hr_role'] ?? '', ['admin', 'manager'], true);
$isEmployee = !$isHrLoggedIn && ($_SESSION['auth_role'] ?? '') === 'employee';
$passwordChangeOpen = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    $action = (string)$_POST['auth_action'];
    $csrf = $_POST['csrf_token'] ?? null;

    if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
        $authOpen = true;
        $authMessage = 'Security token expired. Please try again.';
        $authMessageType = 'error';
    } elseif ($action === 'logout') {
        unset(
            $_SESSION['auth_user'],
            $_SESSION['auth_user_id'],
            $_SESSION['auth_email'],
            $_SESSION['auth_role'],
            $_SESSION['hr_logged_in'],
            $_SESSION['hr_user_id'],
            $_SESSION['hr_username'],
            $_SESSION['hr_full_name'],
            $_SESSION['hr_role']
        );
        $isHrLoggedIn = false;
        $isEmployee = false;
        $authMessage = 'You have signed out.';
        $authOpen = false;
    } elseif ($action === 'signin') {
        $authOpen = true;
        $activeTab = 'signin';
        $identifier = trim(stripslashes((string)($_POST['signin_email'] ?? '')));
        $password = (string)($_POST['signin_password'] ?? '');

        if ($identifier === '' || $password === '') {
            $authMessage = 'Please enter both username/email and password.';
            $authMessageType = 'error';
        } else {
            $user = authenticate_user($conn, $identifier, $password);
            if ($user) {
                $displayName = explode('@', $user['username'])[0];
                $_SESSION['auth_user']  = $displayName;
                $_SESSION['auth_user_id'] = (int)$user['user_id'];
                $_SESSION['auth_email'] = $user['email'];
                $_SESSION['auth_role']  = $user['role'];

                if (in_array($user['role'], ['admin', 'manager'], true)) {
                    $_SESSION['hr_logged_in'] = true;
                    $_SESSION['hr_user_id']   = (int)$user['user_id'];
                    $_SESSION['hr_username']  = $user['username'];
                    $_SESSION['hr_full_name'] = $user['full_name'];
                    $_SESSION['hr_role']      = $user['role'];
                    $isHrLoggedIn = true;
                }
                $isEmployee = !$isHrLoggedIn && $user['role'] === 'employee';
                $authMessage = 'Signed in successfully!';
                if ($user['role'] === 'employee' || $isHrLoggedIn) {
                    $authOpen = false;
                }
            } else {
                $authMessage = 'Invalid username/email or password.';
                $authMessageType = 'error';
            }
        }
    } elseif ($action === 'signup') {
        $authOpen = true;
        $activeTab = 'signup';
        $fullName = trim(stripslashes((string)($_POST['signup_name'] ?? '')));
        $email    = trim(stripslashes((string)($_POST['signup_email'] ?? '')));
        $password = (string)($_POST['signup_password'] ?? '');

        if ($fullName === '' || mb_strlen($fullName) > 100) {
            $authMessage = 'Please enter your full name (max 100 characters).';
            $authMessageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $authMessage = 'Please enter a valid email address.';
            $authMessageType = 'error';
        } elseif (mb_strlen($password, 'UTF-8') < 12) {
            $authMessage = 'Password must be at least 12 characters long.';
            $authMessageType = 'error';
        } else {
            $dup = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ? LIMIT 1");
            $exists = false;
            if ($dup) {
                $dup->bind_param('ss', $email, $email);
                $dup->execute();
                $dupRes = $dup->get_result();
                $exists = ($dupRes && $dupRes->num_rows > 0);
                $dup->close();
            }

            if ($exists) {
                $authMessage = 'An account with this email already exists.';
                $authMessageType = 'error';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $username = substr($email, 0, 50);
                $role = 'candidate';
                $ins = $conn->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
                if ($ins) {
                    $ins->bind_param('sssss', $username, $fullName, $email, $hash, $role);
                    if ($ins->execute()) {
                        $firstName = explode(' ', $fullName)[0];
                        $_SESSION['auth_user']  = $firstName;
                        $_SESSION['auth_user_id'] = (int)$ins->insert_id;
                        $_SESSION['auth_email'] = $email;
                        $_SESSION['auth_role']  = 'candidate';
                        $authMessage = 'Account created! Welcome, ' . $_SESSION['auth_user'] . '.';
                    } else {
                        $authMessage = 'Could not create account. Please try again.';
                        $authMessageType = 'error';
                    }
                    $ins->close();
                }
            }
        }
    } elseif ($action === 'change_password') {
        $authOpen = true;
        $passwordChangeOpen = true;
        if (!$isHrLoggedIn && !$isEmployee) {
            $authMessage = 'You must be signed in as an employee or manager to change your password.';
            $authMessageType = 'error';
        } else {
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['confirm_password'] ?? '');
            if ($newPassword !== $confirmPassword) {
                $authMessage = 'The new password and confirmation do not match.';
                $authMessageType = 'error';
            } else {
                $userId = (int)($_SESSION['auth_user_id'] ?? $_SESSION['hr_user_id'] ?? 0);
                $result = change_user_password(
                    $conn,
                    $userId,
                    (string)($_POST['current_password'] ?? ''),
                    $newPassword
                );
                $authMessage = $result['message'];
                $authMessageType = $result['ok'] ? 'success' : 'error';
                if ($result['ok']) {
                    session_regenerate_id(true);
                }
            }
        }
    } elseif ($action === 'portal_update_status' && $isHrLoggedIn) {
        $authOpen = true;
        $res = update_eoi_status($conn, (int)($_POST['eoi_number'] ?? 0), trim((string)($_POST['new_status'] ?? '')));
        $authMessage = $res['message'];
        $authMessageType = $res['ok'] ? 'success' : 'error';
    } elseif ($action === 'portal_delete_by_ref' && $isHrLoggedIn) {
        $authOpen = true;
        $res = delete_eois_by_reference($conn, (string)($_POST['delete_job_ref'] ?? ''));
        $authMessage = $res['message'];
        $authMessageType = $res['ok'] ? 'success' : 'error';
    }
}

$baseQuery = $_GET;
unset($baseQuery['auth_open'], $baseQuery['auth_tab']);

$buildRelativeUrl = static function (string $page, array $params): string {
    $queryString = http_build_query($params);
    return $queryString !== '' ? ($page . '?' . $queryString) : $page;
};

$toggleQuery = $baseQuery;
$toggleQuery['auth_open'] = $authOpen ? '0' : '1';
$toggleQuery['auth_tab'] = $activeTab;
$toggleUrl = $buildRelativeUrl($currentPage, $toggleQuery);

$closeQuery = $baseQuery;
$closeQuery['auth_open'] = '0';
$closeUrl = $buildRelativeUrl($currentPage, $closeQuery);

$signinQuery = $baseQuery;
$signinQuery['auth_open'] = '1';
$signinQuery['auth_tab'] = 'signin';
$signinTabUrl = $buildRelativeUrl($currentPage, $signinQuery);

$signupQuery = $baseQuery;
$signupQuery['auth_open'] = '1';
$signupQuery['auth_tab'] = 'signup';
$signupTabUrl = $buildRelativeUrl($currentPage, $signupQuery);

$signedInUser = $_SESSION['auth_user'] ?? ($isHrLoggedIn ? explode('@', (string)$_SESSION['hr_username'])[0] : null);
$csrfToken = get_csrf_token();

// Load database contents only when the signed-in overlay is open
$portalJobRefs = [];
$portalEoiData = null;
$candidateEois = [];
$employeePosition = null;
$activeJobs = [];

if ($authOpen && $signedInUser) {
    if ($isHrLoggedIn) {
        $portalJobRefs = get_eoi_job_references($conn);
        $portalFilters = [
            'mode'       => $_GET['portal_mode'] ?? 'all',
            'job_ref'    => $_GET['portal_job_ref'] ?? '',
            'applicant_name' => $_GET['portal_applicant_name'] ?? '',
            'sort_by'    => $_GET['portal_sort_by'] ?? 'EOInumber',
            'sort_dir'   => $_GET['portal_sort_dir'] ?? 'ASC',
        ];
        $portalEoiData = query_eoi_records($conn, $portalFilters);
    } elseif ($isEmployee) {
        $employeePosition = get_employee_position($conn, (int)($_SESSION['auth_user_id'] ?? 0));
    } else {
        $userEmail = (string)($_SESSION['auth_email'] ?? '');
        if ($userEmail !== '') {
            $cStmt = $conn->prepare("SELECT EOInumber, job_reference, first_name, last_name, status, created_at FROM eoi WHERE email = ? ORDER BY EOInumber DESC");
            if ($cStmt) {
                $cStmt->bind_param('s', $userEmail);
                $cStmt->execute();
                $cRes = $cStmt->get_result();
                while ($r = $cRes->fetch_assoc()) {
                    $candidateEois[] = $r;
                }
                $cStmt->close();
            }
        }
        $jRes = $conn->query("SELECT job_reference, job_title, category, location, salary_min, salary_max, currency FROM jobs WHERE is_active = 1 ORDER BY job_id ASC");
        if ($jRes) {
            while ($r = $jRes->fetch_assoc()) {
                $activeJobs[] = $r;
            }
            $jRes->free();
        }
    }
}

$conn->close();

// Preserve current page query inputs as hidden fields inside GET filter forms
$preservedParams = $baseQuery;
unset(
    $preservedParams['portal_mode'],
    $preservedParams['portal_job_ref'],
    $preservedParams['portal_applicant_name'],
    $preservedParams['portal_sort_by'],
    $preservedParams['portal_sort_dir']
);
$validStatuses = get_eoi_statuses();
?>

<div class="floating-auth-wrapper">
    <?php if ($authOpen && $signedInUser): ?>
        <div class="portal-overlay-backdrop">
            <a href="<?= e($closeUrl) ?>" class="portal-overlay-dismiss"></a>
            <div class="portal-overlay-modal">
                <div class="portal-overlay-header">
                    <div>
                        <span class="portal-role-badge">
                            <i class="fa-solid fa-database"></i>
                            <?= $isHrLoggedIn ? 'ADMIN DATABASE PORTAL' : ($isEmployee ? 'EMPLOYEE PORTAL' : 'CANDIDATE DATABASE PORTAL') ?>
                        </span>
                        <h3>
                            <?= $isHrLoggedIn ? 'Expressions of Interest (EOI) Database' : ($isEmployee ? 'My Position' : 'My Applications &amp; Open Roles') ?>
                        </h3>
                        <p class="portal-overlay-sub">
                            Signed in as <strong><?= e((string)$signedInUser) ?></strong>
                            <?php if (!empty($_SESSION['auth_email'])): ?>
                                (<?= e((string)$_SESSION['auth_email']) ?>)
                            <?php endif; ?>
                        </p>
                        <?php if ($isEmployee): ?>
                            <p class="portal-overlay-sub" style="font-size: 0.8em; opacity: 0.8; margin-top: 4px;">
                                <i class="fa-solid fa-calendar-day"></i> Your salary is paid on the 4th day of each month.
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="portal-overlay-actions">
                        <?php if ($isHrLoggedIn): ?>
                            <a href="manage.php" class="btn-outline portal-mini-btn">
                                <i class="fa-solid fa-up-right-from-square"></i> Full Page
                            </a>
                        <?php endif; ?>
                        <?php if ($isHrLoggedIn || $isEmployee): ?>
                            <details class="password-reset-panel portal-password-panel" <?= $passwordChangeOpen ? 'open' : '' ?>>
                                <summary class="btn-outline portal-mini-btn">Change Password</summary>
                                <form method="POST" action="<?= e($currentPage) ?>" class="password-reset-form" novalidate>
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="auth_action" value="change_password">
                                    <label for="portal_current_password">Current password</label>
                                    <input type="password" id="portal_current_password" name="current_password" autocomplete="current-password" required>
                                    <label for="portal_new_password">New password (at least 12 characters)</label>
                                    <input type="password" id="portal_new_password" name="new_password" autocomplete="new-password" minlength="12" required>
                                    <label for="portal_confirm_password">Confirm new password</label>
                                    <input type="password" id="portal_confirm_password" name="confirm_password" autocomplete="new-password" minlength="12" required>
                                    <button type="submit" class="btn-teal portal-mini-btn">Update Password</button>
                                </form>
                            </details>
                        <?php endif; ?>
                        <form method="POST" action="<?= e($currentPage) ?>" novalidate style="margin: 0;">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="auth_action" value="logout">
                            <button type="submit" class="btn-outline portal-mini-btn">Sign Out</button>
                        </form>
                        <a href="<?= e($closeUrl) ?>" class="auth-close-link portal-close-btn">&times;</a>
                    </div>
                </div>

                <?php if ($authMessage !== ''): ?>
                    <div class="alert-box <?= $authMessageType === 'error' ? 'alert-error' : 'alert-success' ?>" style="margin-bottom: 16px;">
                        <?= e($authMessage) ?>
                    </div>
                <?php endif; ?>

                <div class="portal-overlay-body">
                    <?php if ($isHrLoggedIn && $portalEoiData !== null): ?>
                        <?php
                        $pRows      = $portalEoiData['rows'];
                        $pSummary   = $portalEoiData['summary'];
                        $pMode      = $portalEoiData['viewMode'];
                        $pRef       = $portalEoiData['filterRef'];
                        $pApplicantName = $portalEoiData['applicantName'];
                        $pSortBy    = $portalEoiData['sortField'];
                        $pSortDir   = $portalEoiData['sortDir'];
                        $overlayActionUrl = $buildRelativeUrl($currentPage, array_merge($baseQuery, ['auth_open' => '1']));
                        ?>
                        <div class="portal-controls-grid">
                            <!-- List All & Sort -->
                            <form action="<?= e($currentPage) ?>" method="GET" class="portal-control-card" novalidate>
                                <input type="hidden" name="auth_open" value="1">
                                <input type="hidden" name="portal_mode" value="all">
                                <?php foreach ($preservedParams as $k => $v): ?>
                                    <?php if (!is_array($v)): ?>
                                        <input type="hidden" name="<?= e((string)$k) ?>" value="<?= e((string)$v) ?>">
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <h4>List All &amp; Sort</h4>
                                <select name="portal_sort_by">
                                    <option value="EOInumber" <?= $pSortBy === 'EOInumber' ? 'selected' : '' ?>>Sort: EOI Number</option>
                                    <option value="job_reference" <?= $pSortBy === 'job_reference' ? 'selected' : '' ?>>Sort: Job Ref</option>
                                    <option value="first_name" <?= $pSortBy === 'first_name' ? 'selected' : '' ?>>Sort: First Name</option>
                                    <option value="last_name" <?= $pSortBy === 'last_name' ? 'selected' : '' ?>>Sort: Last Name</option>
                                    <option value="status" <?= $pSortBy === 'status' ? 'selected' : '' ?>>Sort: Status</option>
                                    <option value="created_at" <?= $pSortBy === 'created_at' ? 'selected' : '' ?>>Sort: Submitted</option>
                                </select>
                                <select name="portal_sort_dir">
                                    <option value="ASC" <?= $pSortDir === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                                    <option value="DESC" <?= $pSortDir === 'DESC' ? 'selected' : '' ?>>Descending</option>
                                </select>
                                <button type="submit" class="btn-teal portal-control-btn">Apply Sort / List All</button>
                            </form>

                            <!-- Filter by Job Reference -->
                            <form action="<?= e($currentPage) ?>" method="GET" class="portal-control-card" novalidate>
                                <input type="hidden" name="auth_open" value="1">
                                <input type="hidden" name="portal_mode" value="by_ref">
                                <input type="hidden" name="portal_sort_by" value="<?= e($pSortBy) ?>">
                                <input type="hidden" name="portal_sort_dir" value="<?= e($pSortDir) ?>">
                                <?php foreach ($preservedParams as $k => $v): ?>
                                    <?php if (!is_array($v)): ?>
                                        <input type="hidden" name="<?= e((string)$k) ?>" value="<?= e((string)$v) ?>">
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <h4>Filter by Job Ref</h4>
                                <select name="portal_job_ref">
                                    <option value="">-- All References --</option>
                                    <?php foreach ($portalJobRefs as $ref): ?>
                                        <option value="<?= e($ref) ?>" <?= $pRef === $ref ? 'selected' : '' ?>><?= e($ref) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn-teal portal-control-btn">Filter Reference</button>
                            </form>

                            <!-- Filter by Applicant Name -->
                            <form action="<?= e($currentPage) ?>" method="GET" class="portal-control-card" novalidate>
                                <input type="hidden" name="auth_open" value="1">
                                <input type="hidden" name="portal_mode" value="by_name">
                                <input type="hidden" name="portal_sort_by" value="<?= e($pSortBy) ?>">
                                <input type="hidden" name="portal_sort_dir" value="<?= e($pSortDir) ?>">
                                <?php foreach ($preservedParams as $k => $v): ?>
                                    <?php if (!is_array($v)): ?>
                                        <input type="hidden" name="<?= e((string)$k) ?>" value="<?= e((string)$v) ?>">
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <h4>Filter by Applicant</h4>
                                <input type="text" name="portal_applicant_name" placeholder="Full name" value="<?= e($pApplicantName) ?>">
                                <button type="submit" class="btn-teal portal-control-btn">Search Name</button>
                            </form>

                            <!-- Delete by Job Reference -->
                            <form action="<?= e($overlayActionUrl) ?>" method="POST" class="portal-control-card" novalidate>
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="auth_action" value="portal_delete_by_ref">
                                <h4>Delete by Job Ref</h4>
                                <select name="delete_job_ref">
                                    <option value="">-- Select Job Ref --</option>
                                    <?php foreach ($portalJobRefs as $ref): ?>
                                        <option value="<?= e($ref) ?>"><?= e($ref) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn-danger portal-control-btn">Delete All Matching</button>
                            </form>
                        </div>

                        <div class="portal-table-meta">
                            <span><strong><?= count($pRows) ?></strong> EOI record(s) &bull; <?= e($pSummary) ?> (<?= e($pSortBy) ?> <?= e($pSortDir) ?>)</span>
                            <?php if ($pMode !== 'all'): ?>
                                <a href="<?= e($buildRelativeUrl($currentPage, array_merge($preservedParams, ['auth_open' => '1']))) ?>" class="btn-outline portal-mini-btn">Reset Filters</a>
                            <?php endif; ?>
                        </div>

                        <div class="portal-table-scroll">
                            <?php if (empty($pRows)): ?>
                                <p style="color: #CBD5E1; padding: 16px 0;">No EOI records found in the database for this query.</p>
                            <?php else: ?>
                                <table class="eoi-table">
                                    <thead>
                                        <tr>
                                            <th>EOI #</th>
                                            <th>Job Ref</th>
                                            <th>Applicant</th>
                                            <th>Location</th>
                                            <th>Contact</th>
                                            <th>Skills</th>
                                            <th>Status</th>
                                            <th>Update Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pRows as $row): ?>
                                            <tr>
                                                <td><strong>#<?= e((string)$row['EOInumber']) ?></strong></td>
                                                <td><?= e($row['job_reference']) ?></td>
                                                <td>
                                                    <?= e($row['first_name'] . ' ' . $row['last_name']) ?><br>
                                                    <small style="color: #94A3B8;"><?= e($row['date_of_birth']) ?> &bull; <?= e(ucfirst($row['gender'])) ?></small>
                                                </td>
                                                <td>
                                                    <?= e($row['suburb_town'] . ', ' . $row['state'] . ' ' . $row['postcode']) ?><br>
                                                    <small style="color: #94A3B8;"><?= e($row['street_address']) ?></small>
                                                </td>
                                                <td>
                                                    <?= e($row['email']) ?><br>
                                                    <small style="color: #94A3B8;"><?= e($row['phone_number']) ?></small>
                                                </td>
                                                <td>
                                                    <?= $row['skills'] !== '' ? e($row['skills']) : '<em>None</em>' ?>
                                                    <?php if (!empty($row['other_skills'])): ?>
                                                        <br><small style="color: #94A3B8;"><?= e($row['other_skills']) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><span class="status-pill status-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                                                <td>
                                                    <form action="<?= e($overlayActionUrl) ?>" method="POST" class="inline-status-form" novalidate>
                                                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                                        <input type="hidden" name="auth_action" value="portal_update_status">
                                                        <input type="hidden" name="eoi_number" value="<?= e((string)$row['EOInumber']) ?>">
                                                        <select name="new_status">
                                                            <?php foreach ($validStatuses as $st): ?>
                                                                <option value="<?= e($st) ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <button type="submit">Save</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($isEmployee): ?>
                        <h4 style="color: #5EEAD4; margin-bottom: 10px;">Current Position</h4>
                        <div class="portal-table-scroll">
                            <?php if ($employeePosition === null): ?>
                                <p style="color: #CBD5E1;">No position has been assigned to your account yet. Please contact HR.</p>
                            <?php else: ?>
                                <table class="eoi-table employee-position-table">
                                    <tbody>
                                        <tr><th>Position</th><td><?= e($employeePosition['job_title']) ?> (<?= e($employeePosition['job_reference']) ?>)</td></tr>
                                        <tr><th>Salary range</th><td>$<?= number_format((float)$employeePosition['salary_min'], 0) ?> - $<?= number_format((float)$employeePosition['salary_max'], 0) ?> <?= e($employeePosition['currency']) ?></td></tr>
                                        <tr><th>Category</th><td><?= e($employeePosition['category']) ?></td></tr>
                                        <tr><th>Employment type</th><td><?= e($employeePosition['employment_type']) ?></td></tr>
                                        <tr><th>Location</th><td><?= e($employeePosition['location']) ?></td></tr>
                                        <tr><th>Reports to</th><td><?= e(preg_replace('/^Reports directly to\s+/i', '', $employeePosition['reporting_line'])) ?></td></tr>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="portal-table-scroll" style="margin-bottom: 22px;">
                            <?php if (empty($candidateEois)): ?>
                                <p style="color: #CBD5E1;">No EOIs found for <strong><?= e((string)($_SESSION['auth_email'] ?? '')) ?></strong>. <a href="apply.php" style="color: #5EEAD4;">Apply now</a>.</p>
                            <?php else: ?>
                                <table class="eoi-table">
                                    <thead>
                                        <tr>
                                            <th>EOI #</th>
                                            <th>Job Reference</th>
                                            <th>Applicant</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($candidateEois as $cRow): ?>
                                            <tr>
                                                <td><strong>#<?= e((string)$cRow['EOInumber']) ?></strong></td>
                                                <td><?= e($cRow['job_reference']) ?></td>
                                                <td><?= e($cRow['first_name'] . ' ' . $cRow['last_name']) ?></td>
                                                <td><span class="status-pill status-<?= e(eoi_status_class($cRow['status'])) ?>"><?= e(eoi_status_label($cRow['status'])) ?></span></td>
                                                <td><?= e((string)$cRow['created_at']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>

                        <h4 style="color: #5EEAD4; margin-bottom: 10px;">Active Jobs in Database</h4>
                        <div class="portal-table-scroll">
                            <table class="eoi-table">
                                <thead>
                                    <tr>
                                        <th>Ref</th>
                                        <th>Role</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Salary</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($activeJobs as $jRow): ?>
                                        <tr>
                                            <td><strong><?= e($jRow['job_reference']) ?></strong></td>
                                            <td><?= e($jRow['job_title']) ?></td>
                                            <td><?= e($jRow['category']) ?></td>
                                            <td><?= e($jRow['location']) ?></td>
                                            <td>$<?= number_format((float)$jRow['salary_min'], 0) ?> - $<?= number_format((float)$jRow['salary_max'], 0) ?> <?= e($jRow['currency']) ?></td>
                                            <td><a href="apply.php?ref=<?= urlencode($jRow['job_reference']) ?>" class="btn-teal portal-mini-btn">Apply</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php elseif ($authOpen): ?>
        <div class="floating-auth-card">
            <div class="auth-card-header">
                <h4><i class="fa-solid fa-user-shield" style="color: #14B8A6; margin-right: 6px;"></i>Account Portal</h4>
                <a href="<?= e($closeUrl) ?>" class="auth-close-link">&times;</a>
            </div>

            <div class="auth-tabs">
                <a href="<?= e($signinTabUrl) ?>"
                   class="auth-tab-link <?= $activeTab === 'signin' ? 'active' : '' ?>">Sign In</a>
                <a href="<?= e($signupTabUrl) ?>"
                   class="auth-tab-link <?= $activeTab === 'signup' ? 'active' : '' ?>">Sign Up</a>
            </div>

            <?php if ($activeTab === 'signin'): ?>
                <form class="auth-form" method="POST" action="<?= e($signinTabUrl) ?>" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="auth_action" value="signin">
                    <div class="auth-input-group">
                        <label for="signin_email">Username or Email</label>
                        <input type="text" id="signin_email" name="signin_email" placeholder="admin or you@example.com">
                    </div>
                    <div class="auth-input-group">
                        <label for="signin_password">Password</label>
                        <input type="password" id="signin_password" name="signin_password" placeholder="Enter your password">
                    </div>
                    <button type="submit" class="auth-submit-btn">Sign In &rarr;</button>
                </form>
            <?php else: ?>
                <form class="auth-form" method="POST" action="<?= e($signupTabUrl) ?>" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="auth_action" value="signup">
                    <div class="auth-input-group">
                        <label for="signup_name">Full Name</label>
                        <input type="text" id="signup_name" name="signup_name" placeholder="Tran Truong Hieu">
                    </div>
                    <div class="auth-input-group">
                        <label for="signup_email">Email Address</label>
                        <input type="text" id="signup_email" name="signup_email" placeholder="you@example.com">
                    </div>
                    <div class="auth-input-group">
                        <label for="signup_password">Create Password</label>
                        <input type="password" id="signup_password" name="signup_password" minlength="12" placeholder="Min. 12 characters">
                    </div>
                    <button type="submit" class="auth-submit-btn">Create Account &rarr;</button>
                </form>
            <?php endif; ?>

            <?php if ($authMessage !== ''): ?>
                <p class="auth-feedback" style="<?= $authMessageType === 'error' ? 'color: #FCA5A5;' : '' ?>"><?= e($authMessage) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a href="<?= e($toggleUrl) ?>" class="floating-auth-pill">
        <span><?= $isHrLoggedIn ? 'Admin Portal' : ($isEmployee ? 'Employee Portal' : ($signedInUser ? 'Hi, ' . e((string)$signedInUser) : 'Sign In / Sign Up')) ?></span>
    </a>
</div>
