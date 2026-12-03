<?php
require_once __DIR__ . '/db.php';

// Block direct URL access: require POST and expected form fields
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['job_reference'], $_POST['first_name'], $_POST['last_name'], $_POST['email'])
) {
    header('Location: apply.php');
    exit();
}

function is_valid_postcode_for_state(string $state, string $postcode): bool
{
    $code = (int)$postcode;
    switch ($state) {
        case 'VIC':
            return ($code >= 3000 && $code <= 3999) || ($code >= 8000 && $code <= 8999);
        case 'NSW':
            return ($code >= 1000 && $code <= 2599) || ($code >= 2619 && $code <= 2899) || ($code >= 2921 && $code <= 2999);
        case 'ACT':
            return ($code >= 200 && $code <= 299) || ($code >= 2600 && $code <= 2618) || ($code >= 2900 && $code <= 2920);
        case 'QLD':
            return ($code >= 4000 && $code <= 4999) || ($code >= 9000 && $code <= 9999);
        case 'SA':
            return ($code >= 5000 && $code <= 5999);
        case 'WA':
            return ($code >= 6000 && $code <= 6999);
        case 'TAS':
            return ($code >= 7000 && $code <= 7999);
        case 'NT':
            return ($code >= 800 && $code <= 999);
        default:
            return false;
    }
}

$conn = get_db_connection();
ensure_jobs_tables($conn);
ensure_eoi_table($conn);

// Sanitise inputs (trim, stripslashes, htmlspecialchars) 
// Please don't put random things in, my sanity is already ded found in a ditch *pray emoji*
// strtoupper to make sure if user input lowercase => convert to uppercase
$jobReference   = strtoupper(sanitise_input((string)($_POST['job_reference'] ?? '')));
$firstName      = sanitise_input((string)($_POST['first_name'] ?? ''));
$lastName       = sanitise_input((string)($_POST['last_name'] ?? ''));
$dobInput       = sanitise_input((string)($_POST['date_of_birth'] ?? ''));
$gender         = strtolower(sanitise_input((string)($_POST['gender'] ?? '')));
$streetRaw      = trim(stripslashes((string)($_POST['street_address'] ?? '')));
$streetAddress  = htmlspecialchars($streetRaw, ENT_QUOTES, 'UTF-8');
$suburbRaw      = trim(stripslashes((string)($_POST['suburb_town'] ?? '')));
$suburbTown     = htmlspecialchars($suburbRaw, ENT_QUOTES, 'UTF-8');
$state          = strtoupper(sanitise_input((string)($_POST['state'] ?? '')));
$postcode       = sanitise_input((string)($_POST['postcode'] ?? ''));
$emailRaw       = trim(stripslashes((string)($_POST['email'] ?? '')));
$email          = htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8');
$phoneRaw       = sanitise_input((string)($_POST['phone_number'] ?? ''));
$phoneClean     = preg_replace('/\s+/', '', $phoneRaw);
$otherSkillsRaw = trim(stripslashes((string)($_POST['other_skills'] ?? '')));
$otherSkills    = htmlspecialchars($otherSkillsRaw, ENT_QUOTES, 'UTF-8');

$allowedSkills = [
    'html-css'   => 'HTML / CSS',
    'javascript' => 'JavaScript / programming',
    'ui-ux'      => 'UI/UX design',
    'testing'    => 'Software testing / QA',
    'it-support' => 'IT support / networking',
    'healthcare' => 'Healthcare technology',
];

$selectedSkills = [];
if (isset($_POST['skills']) && is_array($_POST['skills'])) {
    foreach ($_POST['skills'] as $skillItem) {
        $cleanSkill = sanitise_input((string)$skillItem);
        if (array_key_exists($cleanSkill, $allowedSkills)) {
            $selectedSkills[] = $cleanSkill;
        }
    }
}
$skillsCsv = implode(', ', $selectedSkills);

// Server-side validation
$errors = [];

if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobReference)) {
    $errors[] = 'Job reference number must be exactly 5 alphanumeric characters.';
} else {
    $jobCheck = $conn->prepare("SELECT job_id FROM jobs WHERE job_reference = ? AND is_active = 1");
    if ($jobCheck) {
        $jobCheck->bind_param('s', $jobReference);
        $jobCheck->execute();
        $jobRes = $jobCheck->get_result();
        if (!$jobRes || $jobRes->num_rows === 0) {
            $errors[] = 'The specified job reference number does not match an active open position.';
        }
        $jobCheck->close();
    }
}

if (!preg_match('/^[A-Za-z]{1,20}$/', $firstName)) {
    $errors[] = 'First name is required and must contain 1 to 20 alphabetical characters only.';
}

if (!preg_match('/^[A-Za-z]{1,20}$/', $lastName)) {
    $errors[] = 'Last name is required and must contain 1 to 20 alphabetical characters only.';
}

$dobDb = '';
if (!preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dobInput, $dobMatches)) {
    $errors[] = 'Date of birth must be in dd/mm/yyyy format.';
} else {
    $day   = (int)$dobMatches[1];
    $month = (int)$dobMatches[2];
    $year  = (int)$dobMatches[3];
    if (!checkdate($month, $day, $year)) {
        $errors[] = 'Date of birth is not a valid calendar date.';
    } else {
        $dobDate = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-%02d', $year, $month, $day));
        $today   = new DateTime('today');
        if (!$dobDate || $dobDate > $today) {
            $errors[] = 'Date of birth cannot be in the future.';
        } else {
            $age = $dobDate->diff($today)->y;
            if ($age < 15 || $age > 80) {
                $errors[] = 'Applicant age must be between 15 and 80 years old.';
            } else {
                $dobDb = $dobDate->format('Y-m-d');
            }
        }
    }
}

if (!in_array($gender, ['male', 'female', 'other'], true)) {
    $errors[] = 'Please select a valid gender option.';
}

if ($streetRaw === '' || mb_strlen($streetRaw) > 40) {
    $errors[] = 'Street address is required and must be 40 characters or fewer.';
}

if ($suburbRaw === '' || mb_strlen($suburbRaw) > 40) {
    $errors[] = 'Suburb/Town is required and must be 40 characters or fewer.';
}

$validStates = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];
if (!in_array($state, $validStates, true)) {
    $errors[] = 'Please select a valid Australian state or territory.';
}

if (!preg_match('/^\d{4}$/', $postcode)) {
    $errors[] = 'Postcode must be exactly 4 digits.';
} elseif (in_array($state, $validStates, true) && !is_valid_postcode_for_state($state, $postcode)) {
    $errors[] = "Postcode {$postcode} does not match the selected state ({$state}).";
}

if ($emailRaw === '' || strlen($emailRaw) > 150 || !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}

if (!preg_match('/^\d{8,12}$/', $phoneClean)) {
    $errors[] = 'Phone number must contain between 8 and 12 digits.';
}

if (mb_strlen($otherSkillsRaw) > 500) {
    $errors[] = 'Other skills description must be 500 characters or fewer.';
}

$eoiNumber = null;
if (empty($errors)) {
    $status = 'New';
    $stmt = $conn->prepare(
        "INSERT INTO eoi (job_reference, first_name, last_name, date_of_birth, gender, street_address, suburb_town, state, postcode, email, phone_number, skills, other_skills, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if ($stmt) {
        $stmt->bind_param(
            'ssssssssssssss',
            $jobReference,
            $firstName,
            $lastName,
            $dobDb,
            $gender,
            $streetAddress,
            $suburbTown,
            $state,
            $postcode,
            $email,
            $phoneClean,
            $skillsCsv,
            $otherSkills,
            $status
        );
        if ($stmt->execute()) {
            $eoiNumber = $stmt->insert_id;
        } else {
            $errors[] = 'Unable to save your application right now. Please try again.';
        }
        $stmt->close();
    } else {
        $errors[] = 'Database error while preparing application record.';
    }
}

$conn->close();

$pageTitle       = empty($errors) ? 'Application Confirmed | Chin-su Clinic' : 'Application Error | Chin-su Clinic';
$pageDescription = 'Expression of Interest processing result.';
$pageAuthor      = 'Nguyen Hoang An';
$activePage      = 'apply';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="page-shell-section">
        <div class="status-card">
            <?php if (!empty($errors)): ?>
                <div class="alert-box alert-error">
                    <h1><i class="fa-solid fa-circle-exclamation"></i> Application Could Not Be Submitted</h1>
                    <p>Please review and fix the following validation issues on your application form:</p>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="action-row">
                    <a href="apply.php<?= $jobReference !== '' ? '?ref=' . urlencode($jobReference) : '' ?>" class="btn-teal">
                        &larr; Return to Application Form
                    </a>
                    <a href="jobs.php" class="btn-outline">View Open Positions</a>
                </div>
            <?php else: ?>
                <div class="alert-box alert-success">
                    <h1><i class="fa-solid fa-circle-check"></i> Expression of Interest Submitted!</h1>
                    <p>Thank you, <strong><?= e($firstName . ' ' . $lastName) ?></strong>. Your application has been recorded in our system.</p>
                </div>

                <div class="eoi-number-banner">
                    <div>
                        <span style="display: block; font-size: 13px; color: #CBD5E1;">Your Auto-Generated Reference</span>
                        <strong style="font-size: 18px; color: #FFFFFF;">Expression of Interest Number</strong>
                    </div>
                    <div class="eoi-number-value">EOI #<?= e((string)$eoiNumber) ?></div>
                </div>

                <div class="summary-list">
                    <div class="summary-item">
                        <span>Job Reference</span>
                        <strong><?= e($jobReference) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Applicant Name</span>
                        <strong><?= e($firstName . ' ' . $lastName) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Date of Birth</span>
                        <strong><?= e($dobInput) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Gender</span>
                        <strong><?= e(ucfirst($gender)) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Address</span>
                        <strong><?= e($streetAddress . ', ' . $suburbTown . ', ' . $state . ' ' . $postcode) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Contact</span>
                        <strong><?= e($email . ' | ' . $phoneClean) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Selected Skills</span>
                        <strong><?= $skillsCsv !== '' ? e($skillsCsv) : 'None selected' ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Application Status</span>
                        <strong>New</strong>
                    </div>
                </div>

                <div class="action-row">
                    <a href="jobs.php" class="btn-teal">Explore More Careers &rarr;</a>
                    <a href="index.php" class="btn-outline">Back to Home</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
