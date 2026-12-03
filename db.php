<?php
/**
 * Shared database connection, schema bootstrap(To my group memebers, this is dabase initialisation), 
 * and security/sanitisation helpers.
 * Uses settings.php for all MySQL connection parameters.
 */

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) { /* Session active => I sleep, session inactive => here we go */
        ini_set('session.use_only_cookies', '1'); /* force PHP to store session ID only in cookies */
        ini_set('session.use_strict_mode', '1'); /* force PHP to reject uninitialised session IDs */
        /* Who is PHP and why are we forcing bro */
        $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
        session_set_cookie_params([
            'lifetime' => 0, /* create temp session cookie => 9/11 when browser ded */
            'path' => '/', /* cookie available on domain */
            'secure' => $isHttps, /* send cookies over secured HTTPS connections */
            'httponly' => true, /* insert XSS bouncer */
            'samesite' => 'Lax', /* restrict cross-site cookie sending, but allow top-level navigation */
                                /* Lax cause it's good balance, Strict is too strict, None is too loose */
                                /* insert CSRF bouncer */
        ]);
        session_start();
    }
}

function get_db_connection(): mysqli /* make sure it only returns a mysqli object */
{
    require __DIR__ . '/settings.php'; /* requiring settings.php, I hope I don't need to explain again */

    mysqli_report(MYSQLI_REPORT_OFF); /* disable mysqli warnings, we raw dog it */
    $conn = @new mysqli($host, $user, $pwd); /* mysqli connection using the settings.php */
    if ($conn->connect_error) {
        die('Database connection failed. Please try again later.');
    }

    $conn->set_charset('utf8mb4'); /* proper unicode support, cause I want emojis */

    if (!$conn->select_db($sql_db)) {
        $safeDb = preg_replace('/[^A-Za-z0-9_]/', '', $sql_db);
        $conn->query("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        if (!$conn->select_db($safeDb)) {
            die('Database selection failed.');
        }
    }

    return $conn;
}

function ensure_eoi_table(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS `eoi` (
        `EOInumber` int(11) NOT NULL AUTO_INCREMENT,
        `job_reference` char(5) NOT NULL,
        `first_name` varchar(20) NOT NULL,
        `last_name` varchar(20) NOT NULL,
        `date_of_birth` date NOT NULL,
        `gender` enum('male','female','other') NOT NULL,
        `street_address` varchar(40) NOT NULL,
        `suburb_town` varchar(40) NOT NULL,
        `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
        `postcode` char(4) NOT NULL,
        `email` varchar(150) NOT NULL,
        `phone_number` varchar(12) NOT NULL,
        `skills` varchar(255) DEFAULT '',
        `other_skills` varchar(500) DEFAULT '',
        `status` enum('New','Current','Final') NOT NULL DEFAULT 'New',
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`EOInumber`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conn->query($sql);

    /* Normalize legacy terminal statuses before restricting the enum. */
    $col = $conn->query("SHOW COLUMNS FROM `eoi` LIKE 'status'");
    $def = $col ? $col->fetch_assoc() : null;
    if ($def && (strpos((string)$def['Type'], "'Accepted'") !== false || strpos((string)$def['Type'], "'Rejected'") !== false)) {
        $conn->query("UPDATE `eoi` SET `status` = 'Final' WHERE `status` IN ('Accepted', 'Rejected')");
        $conn->query("ALTER TABLE `eoi` MODIFY `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'");
    }
}

function get_eoi_statuses(): array
{
    return ['New', 'Current', 'Final'];
}

function eoi_status_label(string $status): string
{
    return $status;
}

function eoi_status_class(string $status): string
{
    return $status;
}

function ensure_users_table(mysqli $conn): void
{
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `user_id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `full_name` varchar(100) NOT NULL,
        `email` varchar(150) DEFAULT NULL,
        `password` varchar(255) NOT NULL,
        `role` enum('admin','manager','employee','candidate') NOT NULL DEFAULT 'manager',
        `job_reference` char(5) DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`user_id`),
        UNIQUE KEY `username` (`username`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conn->query($sql);

    /* Upgrade databases created before the employee role / job link existed */
    $col = $conn->query("SHOW COLUMNS FROM `users` LIKE 'role'");
    $def = $col ? $col->fetch_assoc() : null;
    if ($def && strpos((string)$def['Type'], "'employee'") === false) {
        $conn->query("ALTER TABLE `users` MODIFY `role` enum('admin','manager','employee','candidate') NOT NULL DEFAULT 'manager'");
    }
    $col = $conn->query("SHOW COLUMNS FROM `users` LIKE 'job_reference'");
    if ($col && $col->num_rows === 0) {
        $conn->query("ALTER TABLE `users` ADD COLUMN `job_reference` char(5) DEFAULT NULL AFTER `role`");
    }
}

function get_employee_position(mysqli $conn, int $userId): ?array
{
    $stmt = $conn->prepare("SELECT j.job_reference, j.job_title, j.category, j.location, j.employment_type, j.salary_min, j.salary_max, j.currency, j.reporting_line
        FROM users u INNER JOIN jobs j ON j.job_reference = u.job_reference
        WHERE u.user_id = ? LIMIT 1");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    return $row ?: null;
}

function ensure_jobs_tables(mysqli $conn): void
{
    $conn->query("CREATE TABLE IF NOT EXISTS `jobs` (
        `job_id` int(11) NOT NULL AUTO_INCREMENT,
        `job_reference` char(5) NOT NULL,
        `job_title` varchar(150) NOT NULL,
        `category` varchar(100) NOT NULL,
        `location` varchar(100) NOT NULL,
        `employment_type` varchar(50) NOT NULL,
        `short_description` text NOT NULL,
        `description` text NOT NULL,
        `salary_min` decimal(12,2) NOT NULL,
        `salary_max` decimal(12,2) NOT NULL,
        `currency` char(3) NOT NULL DEFAULT 'AUD',
        `reporting_line` varchar(150) NOT NULL,
        `image_filename` varchar(255) NOT NULL,
        `image_alt` varchar(255) DEFAULT NULL,
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`job_id`),
        UNIQUE KEY `job_reference` (`job_reference`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $conn->query("CREATE TABLE IF NOT EXISTS `job_requirements` (
        `requirement_id` int(11) NOT NULL AUTO_INCREMENT,
        `job_id` int(11) NOT NULL,
        `requirement_type` enum('Essential','Preferable') NOT NULL,
        `requirement` text NOT NULL,
        PRIMARY KEY (`requirement_id`),
        KEY `job_id` (`job_id`),
        CONSTRAINT `job_requirements_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $conn->query("CREATE TABLE IF NOT EXISTS `job_responsibilities` (
        `responsibility_id` int(11) NOT NULL AUTO_INCREMENT,
        `job_id` int(11) NOT NULL,
        `responsibility` text NOT NULL,
        PRIMARY KEY (`responsibility_id`),
        KEY `job_id` (`job_id`),
        CONSTRAINT `job_responsibilities_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

function ensure_about_table(mysqli $conn): void
{
    $conn->query("CREATE TABLE IF NOT EXISTS `about` (
        `member_id` int(11) NOT NULL AUTO_INCREMENT,
        `member_name` varchar(100) NOT NULL,
        `email` varchar(150) NOT NULL,
        `role_title` varchar(150) NOT NULL,
        `image_filename` varchar(255) NOT NULL,
        `hometown` varchar(100) NOT NULL,
        `fun_fact` varchar(255) NOT NULL,
        `favorite_snack` varchar(100) NOT NULL,
        `part1_contribution` text NOT NULL,
        `part2_contribution` text NOT NULL,
        `quote` text NOT NULL,
        `quote_translation` text NOT NULL,
        `display_order` int(11) NOT NULL DEFAULT 0,
        PRIMARY KEY (`member_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

function sanitise_input(string $data): string
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);
}

function get_csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    start_secure_session();
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function authenticate_user(mysqli $conn, string $identifier, string $password): ?array
{
    $stmt = $conn->prepare("SELECT user_id, username, full_name, email, password, role FROM users WHERE username = ? OR email = ? LIMIT 1");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('ss', $identifier, $identifier);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return null;
}

function change_user_password(mysqli $conn, int $userId, string $currentPassword, string $newPassword): array
{
    if ($userId <= 0) {
        return ['ok' => false, 'message' => 'Unable to identify your account. Please sign in again.'];
    }
    if (mb_strlen($newPassword, 'UTF-8') < 12) {
        return ['ok' => false, 'message' => 'Your new password must be at least 12 characters long.'];
    }

    $select = $conn->prepare("SELECT password FROM users WHERE user_id = ? LIMIT 1");
    if (!$select) {
        return ['ok' => false, 'message' => 'Unable to verify your account password right now.'];
    }
    $select->bind_param('i', $userId);
    if (!$select->execute()) {
        $select->close();
        return ['ok' => false, 'message' => 'Unable to verify your account password right now.'];
    }
    $result = $select->get_result();
    if (!$result) {
        $select->close();
        return ['ok' => false, 'message' => 'Unable to verify your account password right now.'];
    }
    $user = $result->fetch_assoc();
    $select->close();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['ok' => false, 'message' => 'Your current password is incorrect.'];
    }

    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    if ($passwordHash === false) {
        return ['ok' => false, 'message' => 'Unable to secure your new password right now.'];
    }

    $update = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    if (!$update) {
        return ['ok' => false, 'message' => 'Unable to prepare the password update.'];
    }
    $update->bind_param('si', $passwordHash, $userId);
    $ok = $update->execute();
    $update->close();

    if (!$ok) {
        return ['ok' => false, 'message' => 'Unable to update your password right now.'];
    }
    return ['ok' => true, 'message' => 'Your password has been updated.'];
}

function get_eoi_job_references(mysqli $conn): array
{
    $jobRefs = [];
    $refRes = $conn->query("SELECT DISTINCT job_reference FROM jobs UNION SELECT DISTINCT job_reference FROM eoi ORDER BY job_reference ASC");
    if ($refRes) {
        while ($r = $refRes->fetch_assoc()) {
            $jobRefs[] = $r['job_reference'];
        }
        $refRes->free();
    }
    return $jobRefs;
}

function update_eoi_status(mysqli $conn, int $eoiId, string $newStatus): array
{
    if ($eoiId <= 0 || !in_array($newStatus, get_eoi_statuses(), true)) {
        return ['ok' => false, 'message' => 'Invalid EOI number or status value.'];
    }
    $upd = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
    if (!$upd) {
        return ['ok' => false, 'message' => 'Unable to prepare status update.'];
    }
    $upd->bind_param('si', $newStatus, $eoiId);
    $upd->execute();
    $affected = $upd->affected_rows;
    $upd->close();

    if ($affected > 0) {
        return ['ok' => true, 'message' => "Updated EOI #{$eoiId} status to {$newStatus}."];
    }
    return ['ok' => true, 'message' => "EOI #{$eoiId} status is already {$newStatus} (or record was not found)."];
}

function delete_eois_by_reference(mysqli $conn, string $jobRef): array
{
    $delRef = strtoupper(trim(stripslashes($jobRef)));
    if (!preg_match('/^[A-Za-z0-9]{5}$/', $delRef)) {
        return ['ok' => false, 'message' => 'Please enter or select a valid 5-character job reference to delete.'];
    }
    $del = $conn->prepare("DELETE FROM eoi WHERE job_reference = ?");
    if (!$del) {
        return ['ok' => false, 'message' => 'Unable to prepare deletion query.'];
    }
    $del->bind_param('s', $delRef);
    $del->execute();
    $deletedCount = $del->affected_rows;
    $del->close();

    if ($deletedCount > 0) {
        return ['ok' => true, 'message' => "Deleted {$deletedCount} EOI record(s) for job reference {$delRef}."];
    }
    return ['ok' => false, 'message' => "No EOI records found for job reference {$delRef}."];
}

function query_eoi_records(mysqli $conn, array $filters): array
{
    $viewMode  = trim((string)($filters['mode'] ?? 'all'));
    $filterRef = strtoupper(trim(stripslashes((string)($filters['job_ref'] ?? ''))));
    $applicantName = trim(stripslashes((string)($filters['applicant_name'] ?? '')));
    $firstName = trim(stripslashes((string)($filters['first_name'] ?? '')));
    $lastName  = trim(stripslashes((string)($filters['last_name'] ?? '')));

    $allowedSortColumns = [
        'EOInumber'     => 'EOInumber',
        'job_reference' => 'job_reference',
        'first_name'    => 'first_name',
        'last_name'     => 'last_name',
        'status'        => 'status',
        'created_at'    => 'created_at',
    ];

    $sortField = (string)($filters['sort_by'] ?? 'EOInumber');
    if (!array_key_exists($sortField, $allowedSortColumns)) {
        $sortField = 'EOInumber';
    }
    $sortColSql = $allowedSortColumns[$sortField];

    $sortDir = strtoupper((string)($filters['sort_dir'] ?? 'ASC'));
    if ($sortDir !== 'DESC') {
        $sortDir = 'ASC';
    }

    $sql = "SELECT * FROM eoi WHERE 1=1";
    $params = [];
    $types  = '';
    $summary = 'Showing all EOIs';

    if ($viewMode === 'by_ref' && $filterRef !== '') {
        $sql .= " AND job_reference = ?";
        $params[] = $filterRef;
        $types   .= 's';
        $summary = "Filtered by Job Reference: {$filterRef}";
    } elseif ($viewMode === 'by_name' && $applicantName !== '') {
        $sql .= " AND CONCAT(first_name, ' ', last_name) LIKE ?";
        $params[] = '%' . $applicantName . '%';
        $types .= 's';
        $summary = "Filtered by Applicant Name: \"{$applicantName}\"";
    } elseif ($viewMode === 'by_name' && ($firstName !== '' || $lastName !== '')) {
        $parts = [];
        if ($firstName !== '') {
            $sql .= " AND first_name LIKE ?";
            $params[] = '%' . $firstName . '%';
            $types   .= 's';
            $parts[]  = "First Name: \"{$firstName}\"";
        }
        if ($lastName !== '') {
            $sql .= " AND last_name LIKE ?";
            $params[] = '%' . $lastName . '%';
            $types   .= 's';
            $parts[]  = "Last Name: \"{$lastName}\"";
        }
        $summary = 'Filtered by Applicant (' . implode(', ', $parts) . ')';
    }

    $sql .= " ORDER BY {$sortColSql} {$sortDir}";

    $rows = [];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
    }

    return [
        'rows'       => $rows,
        'summary'    => $summary,
        'viewMode'   => $viewMode,
        'filterRef'  => $filterRef,
        'applicantName' => $applicantName,
        'firstName'  => $firstName,
        'lastName'   => $lastName,
        'sortField'  => $sortField,
        'sortDir'    => $sortDir,
    ];
}
?>
