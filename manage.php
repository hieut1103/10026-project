<?php
require_once __DIR__ . '/db.php';
start_secure_session();

if (empty($_SESSION['hr_logged_in']) || !in_array($_SESSION['hr_role'] ?? '', ['admin', 'manager'], true)) {
    header('Location: login.php');
    exit();
}

$conn = get_db_connection();
ensure_users_table($conn);
ensure_jobs_tables($conn);
ensure_eoi_table($conn);

$feedbackMsg  = '';
$feedbackType = 'success';
$passwordChangeOpen = false;
$validStatuses = get_eoi_statuses();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? null;
    if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
        $feedbackMsg  = 'Invalid security token. Please refresh and try again.';
        $feedbackType = 'error';
    } else {
        $action = (string)($_POST['manage_action'] ?? '');

        if ($action === 'logout') {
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
            $conn->close();
            header('Location: login.php?logged_out=1');
            exit();
        } elseif ($action === 'change_password') {
            $passwordChangeOpen = true;
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['confirm_password'] ?? '');
            if ($newPassword !== $confirmPassword) {
                $feedbackMsg = 'The new password and confirmation do not match.';
                $feedbackType = 'error';
            } else {
                $res = change_user_password(
                    $conn,
                    (int)($_SESSION['hr_user_id'] ?? 0),
                    (string)($_POST['current_password'] ?? ''),
                    $newPassword
                );
                $feedbackMsg = $res['message'];
                $feedbackType = $res['ok'] ? 'success' : 'error';
                if ($res['ok']) {
                    session_regenerate_id(true);
                }
            }
        } elseif ($action === 'update_status') {
            $res = update_eoi_status($conn, (int)($_POST['eoi_number'] ?? 0), trim((string)($_POST['new_status'] ?? '')));
            $feedbackMsg  = $res['message'];
            $feedbackType = $res['ok'] ? 'success' : 'error';
        } elseif ($action === 'delete_by_ref') {
            $res = delete_eois_by_reference($conn, (string)($_POST['delete_job_ref'] ?? ''));
            $feedbackMsg  = $res['message'];
            $feedbackType = $res['ok'] ? 'success' : 'error';
        }
    }
}

$jobRefs = get_eoi_job_references($conn);
$eoiData = query_eoi_records($conn, $_GET);
$conn->close();

$eoiRows             = $eoiData['rows'];
$activeFilterSummary = $eoiData['summary'];
$viewMode            = $eoiData['viewMode'];
$filterRef           = $eoiData['filterRef'];
$applicantName       = $eoiData['applicantName'];
$sortField           = $eoiData['sortField'];
$sortDir             = $eoiData['sortDir'];

$csrfToken = get_csrf_token();

$pageTitle       = 'Manage EOIs | Chin-su Clinic HR Portal';
$pageDescription = 'HR manager portal to list, filter, sort, update, and delete Expressions of Interest.';
$pageAuthor      = 'Tran Truong Hieu';
$footerEmail     = '106919610@student.swin.edu.au';
$activePage      = 'manage';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="page-shell-section">
        <div class="manage-container">
            <div class="manage-header">
                <div>
                    <p class="label" style="margin-bottom: 6px;">HR MANAGEMENT PORTAL</p>
                    <h1>Expressions of Interest</h1>
                    <p class="manage-subtitle">
                        Signed in as <strong><?= e((string)($_SESSION['hr_full_name'] ?? $_SESSION['hr_username'])) ?></strong>
                        (<?= e((string)$_SESSION['hr_username']) ?>)
                    </p>
                </div>

                <div class="manage-header-actions">
                    <details class="password-reset-panel manage-password-panel" <?= $passwordChangeOpen ? 'open' : '' ?>>
                        <summary class="btn-outline portal-mini-btn">Change Password</summary>
                        <form action="manage.php" method="POST" class="password-reset-form" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="manage_action" value="change_password">
                            <label for="manage_current_password">Current password</label>
                            <input type="password" id="manage_current_password" name="current_password" autocomplete="current-password" required>
                            <label for="manage_new_password">New password (at least 12 characters)</label>
                            <input type="password" id="manage_new_password" name="new_password" autocomplete="new-password" minlength="12" required>
                            <label for="manage_confirm_password">Confirm new password</label>
                            <input type="password" id="manage_confirm_password" name="confirm_password" autocomplete="new-password" minlength="12" required>
                            <button type="submit" class="btn-teal portal-mini-btn">Update Password</button>
                        </form>
                    </details>
                    <form action="manage.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="manage_action" value="logout">
                        <button type="submit" class="btn-outline portal-mini-btn">
                            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>

            <?php if ($feedbackMsg !== ''): ?>
                <div class="alert-box <?= $feedbackType === 'error' ? 'alert-error' : 'alert-success' ?>">
                    <?= e($feedbackMsg) ?>
                </div>
            <?php endif; ?>

            <div class="manage-grid">
                <div class="manage-panel">
                    <h2><i class="fa-solid fa-list"></i> List All &amp; Sort</h2>
                    <form action="manage.php" method="GET" novalidate>
                        <input type="hidden" name="mode" value="all">
                        <div class="portal-field">
                            <label for="sort_by_all">Sort Field</label>
                            <select id="sort_by_all" name="sort_by">
                                <option value="EOInumber" <?= $sortField === 'EOInumber' ? 'selected' : '' ?>>EOI Number</option>
                                <option value="job_reference" <?= $sortField === 'job_reference' ? 'selected' : '' ?>>Job Reference</option>
                                <option value="first_name" <?= $sortField === 'first_name' ? 'selected' : '' ?>>First Name</option>
                                <option value="last_name" <?= $sortField === 'last_name' ? 'selected' : '' ?>>Last Name</option>
                                <option value="status" <?= $sortField === 'status' ? 'selected' : '' ?>>Status</option>
                                <option value="created_at" <?= $sortField === 'created_at' ? 'selected' : '' ?>>Submitted Date</option>
                            </select>
                        </div>
                        <div class="portal-field">
                            <label for="sort_dir_all">Sort Order</label>
                            <select id="sort_dir_all" name="sort_dir">
                                <option value="ASC" <?= $sortDir === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                                <option value="DESC" <?= $sortDir === 'DESC' ? 'selected' : '' ?>>Descending</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-teal" style="width: 100%;">List All EOIs</button>
                    </form>
                </div>

                <div class="manage-panel">
                    <h2><i class="fa-solid fa-briefcase"></i> List by Job Reference</h2>
                    <form action="manage.php" method="GET" novalidate>
                        <input type="hidden" name="mode" value="by_ref">
                        <input type="hidden" name="sort_by" value="<?= e($sortField) ?>">
                        <input type="hidden" name="sort_dir" value="<?= e($sortDir) ?>">
                        <div class="portal-field">
                            <label for="filter_job_ref">Job Reference</label>
                            <select id="filter_job_ref" name="job_ref">
                                <option value="">-- Select Job Reference --</option>
                                <?php foreach ($jobRefs as $ref): ?>
                                    <option value="<?= e($ref) ?>" <?= $filterRef === $ref ? 'selected' : '' ?>>
                                        <?= e($ref) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-teal" style="width: 100%;">Filter by Reference</button>
                    </form>
                </div>

                <div class="manage-panel">
                    <h2><i class="fa-solid fa-user-magnifying-glass"></i> List by Applicant Name</h2>
                    <form action="manage.php" method="GET" novalidate>
                        <input type="hidden" name="mode" value="by_name">
                        <input type="hidden" name="sort_by" value="<?= e($sortField) ?>">
                        <input type="hidden" name="sort_dir" value="<?= e($sortDir) ?>">
                        <div class="portal-field">
                            <label for="search_applicant_name">Full Name</label>
                            <input type="text" id="search_applicant_name" name="applicant_name" placeholder="Applicant full name" value="<?= e($applicantName) ?>">
                        </div>
                        <button type="submit" class="btn-teal" style="width: 100%;">Search Name</button>
                    </form>
                </div>

                <div class="manage-panel">
                    <h2><i class="fa-solid fa-trash-can"></i> Delete EOIs by Reference</h2>
                    <form action="manage.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="manage_action" value="delete_by_ref">
                        <div class="portal-field">
                            <label for="delete_job_ref">Job Reference to Purge</label>
                            <select id="delete_job_ref" name="delete_job_ref">
                                <option value="">-- Select Job Reference --</option>
                                <?php foreach ($jobRefs as $ref): ?>
                                    <option value="<?= e($ref) ?>"><?= e($ref) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p style="font-size: 13px; color: #CBD5E1; margin-bottom: 14px;">
                            Permanently removes all EOI rows matching the selected job reference.
                        </p>
                        <button type="submit" class="btn-danger" style="width: 100%;">
                            Delete All Matching EOIs
                        </button>
                    </form>
                </div>
            </div>

            <div class="eoi-table-wrap">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <h2 style="color: #FFFFFF; font-size: 20px;">EOI Records (<?= count($eoiRows) ?>)</h2>
                        <p style="color: #CBD5E1; font-size: 14px;">
                            <?= e($activeFilterSummary) ?> &bull; Sorted by <strong><?= e($sortField) ?></strong> (<?= e($sortDir) ?>)
                        </p>
                    </div>
                    <?php if ($viewMode !== 'all'): ?>
                        <a href="manage.php" class="btn-outline" style="padding: 8px 16px; font-size: 14px;">Reset Filter</a>
                    <?php endif; ?>
                </div>

                <?php if (empty($eoiRows)): ?>
                    <p style="color: #CBD5E1; padding: 20px 0;">No Expression of Interest records matched your current query.</p>
                <?php else: ?>
                    <table class="eoi-table">
                        <thead>
                            <tr>
                                <th>EOI #</th>
                                <th>Job Ref</th>
                                <th>Applicant</th>
                                <th>DOB / Gender</th>
                                <th>Location</th>
                                <th>Contact</th>
                                <th>Skills</th>
                                <th>Status</th>
                                <th>Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eoiRows as $row): ?>
                                <tr>
                                    <td><strong>#<?= e((string)$row['EOInumber']) ?></strong></td>
                                    <td><?= e($row['job_reference']) ?></td>
                                    <td><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
                                    <td>
                                        <?= e($row['date_of_birth']) ?><br>
                                        <small style="color: #94A3B8;"><?= e(ucfirst($row['gender'])) ?></small>
                                    </td>
                                    <td>
                                        <?= e($row['street_address']) ?><br>
                                        <small style="color: #94A3B8;"><?= e($row['suburb_town'] . ', ' . $row['state'] . ' ' . $row['postcode']) ?></small>
                                    </td>
                                    <td>
                                        <?= e($row['email']) ?><br>
                                        <small style="color: #94A3B8;"><?= e($row['phone_number']) ?></small>
                                    </td>
                                    <td>
                                        <?= $row['skills'] !== '' ? e($row['skills']) : '<em>None</em>' ?>
                                        <?php if (!empty($row['other_skills'])): ?>
                                            <br><small style="color: #94A3B8;">Other: <?= e($row['other_skills']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-pill status-<?= e($row['status']) ?>"><?= e($row['status']) ?></span>
                                    </td>
                                    <td>
                                        <form action="manage.php?mode=<?= urlencode($viewMode) ?>&job_ref=<?= urlencode($filterRef) ?>&applicant_name=<?= urlencode($applicantName) ?>&sort_by=<?= urlencode($sortField) ?>&sort_dir=<?= urlencode($sortDir) ?>" method="POST" class="inline-status-form" novalidate>
                                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                            <input type="hidden" name="manage_action" value="update_status">
                                            <input type="hidden" name="eoi_number" value="<?= e((string)$row['EOInumber']) ?>">
                                            <select name="new_status">
                                                <?php foreach ($validStatuses as $st): ?>
                                                    <option value="<?= e($st) ?>" <?= $row['status'] === $st ? 'selected' : '' ?>>
                                                        <?= e($st) ?>
                                                    </option>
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
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
