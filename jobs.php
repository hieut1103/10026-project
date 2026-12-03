<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();
ensure_jobs_tables($conn);

$searchQuery = trim((string)($_GET['q'] ?? ''));
$categoryFilter = trim((string)($_GET['category'] ?? ''));

$categories = [];
$catRes = $conn->query("SELECT DISTINCT category FROM jobs WHERE is_active = 1 ORDER BY category ASC");
if ($catRes) {
    while ($catRow = $catRes->fetch_assoc()) {
        $categories[] = $catRow['category'];
    }
    $catRes->free();
}

$sql = "SELECT * FROM jobs WHERE is_active = 1";
$params = [];
$types = '';
$like = '%' . $searchQuery . '%';
$validCategoryFilter = $categoryFilter !== '' && in_array($categoryFilter, $categories, true);

if ($searchQuery !== '') {
    $sql .= " AND (job_title LIKE ? OR job_reference LIKE ? OR category LIKE ? OR location LIKE ?)";
    array_push($params, $like, $like, $like, $like);
    $types .= 'ssss';
}

if ($validCategoryFilter) {
    $sql .= " AND category = ?";
    $params[] = $categoryFilter;
    $types .= 's';
}

$sql .= " ORDER BY job_id ASC";

$stmt = $conn->prepare($sql);
$jobs = [];
if ($stmt) {
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $row['responsibilities'] = [];
        $row['essential'] = [];
        $row['preferable'] = [];
        $jobs[(int)$row['job_id']] = $row;
    }
    $stmt->close();
}

if ($searchQuery !== '' && empty($jobs)) {
    $fallbackSql = "SELECT * FROM jobs WHERE is_active = 1 AND (short_description LIKE ? OR description LIKE ?)";
    $fallbackParams = [$like, $like];
    $fallbackTypes = 'ss';
    if ($validCategoryFilter) {
        $fallbackSql .= " AND category = ?";
        $fallbackParams[] = $categoryFilter;
        $fallbackTypes .= 's';
    }
    $fallbackSql .= " ORDER BY job_id ASC";

    $fallbackStmt = $conn->prepare($fallbackSql);
    if ($fallbackStmt) {
        $fallbackStmt->bind_param($fallbackTypes, ...$fallbackParams);
        $fallbackStmt->execute();
        $fallbackRes = $fallbackStmt->get_result();
        while ($row = $fallbackRes->fetch_assoc()) {
            $row['responsibilities'] = [];
            $row['essential'] = [];
            $row['preferable'] = [];
            $jobs[(int)$row['job_id']] = $row;
        }
        $fallbackStmt->close();
    }
}

if (!empty($jobs)) {
    $jobIds = array_keys($jobs);
    $placeholders = implode(',', array_fill(0, count($jobIds), '?'));
    $idTypes = str_repeat('i', count($jobIds));

    $respStmt = $conn->prepare("SELECT job_id, responsibility FROM job_responsibilities WHERE job_id IN ($placeholders) ORDER BY responsibility_id ASC");
    if ($respStmt) {
        $respStmt->bind_param($idTypes, ...$jobIds);
        $respStmt->execute();
        $respRes = $respStmt->get_result();
        while ($r = $respRes->fetch_assoc()) {
            $jobs[(int)$r['job_id']]['responsibilities'][] = $r['responsibility'];
        }
        $respStmt->close();
    }

    $reqStmt = $conn->prepare("SELECT job_id, requirement_type, requirement FROM job_requirements WHERE job_id IN ($placeholders) ORDER BY requirement_id ASC");
    if ($reqStmt) {
        $reqStmt->bind_param($idTypes, ...$jobIds);
        $reqStmt->execute();
        $reqRes = $reqStmt->get_result();
        while ($r = $reqRes->fetch_assoc()) {
            if ($r['requirement_type'] === 'Essential') {
                $jobs[(int)$r['job_id']]['essential'][] = $r['requirement'];
            } else {
                $jobs[(int)$r['job_id']]['preferable'][] = $r['requirement'];
            }
        }
        $reqStmt->close();
    }
}

$conn->close();

$pageTitle       = 'Career Opportunities & Open Positions | Healthcare Technology';
$pageDescription = 'Explore open career opportunities and job openings in healthcare technology, web development, content creation, and IT support.';
$pageKeywords    = 'careers, job openings, healthcare tech, medical software, hiring, software engineer, UI UX designer, healthcare careers';
$pageAuthor      = 'Tran Truong Hieu';
$activePage      = 'jobs';
$footerEmail     = '106919610@student.swin.edu.au';
$inlineStyle     = '.page-intro-badge { display: inline-block; padding: 6px 16px; background-color: rgba(20, 184, 166, 0.2); border-radius: 20px; margin-bottom: 15px; }';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="hero-section hero-short">
        <div class="hero-content">
            <h1>Explore Careers</h1>
            <p>
                Discover meaningful career opportunities where innovation, technology,<br>
                and healthcare come together to improve lives.
            </p>
        </div>
    </section>

    <hr>

    <section class="jobs-page-section">
        <div class="label-and-description-placed-center">
            <span class="page-intro-badge" style="color: #14B8A6; font-weight: bold;">OPEN POSITIONS</span>

            <h2>Join Our Innovation Team</h2>
            <p class="section-description">
                Find the role where you can make a direct impact on healthcare digital transformation.
            </p>

            <div class="jobs-search-wrapper">
                <form action="jobs.php" method="GET" class="jobs-search-form" novalidate>
                    <input
                        type="text"
                        name="q"
                        class="jobs-search-input"
                        placeholder="Search by title, reference (e.g. FE102), location, or keyword..."
                        value="<?= e($searchQuery) ?>">
                    <select name="category" class="jobs-search-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= $categoryFilter === $cat ? 'selected' : '' ?>>
                                <?= e($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="jobs-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i> Search Jobs
                    </button>
                    <?php if ($searchQuery !== '' || $categoryFilter !== ''): ?>
                        <a href="jobs.php" class="jobs-search-reset">Clear</a>
                    <?php endif; ?>
                </form>

                <?php if ($searchQuery !== '' || $categoryFilter !== ''): ?>
                    <p class="jobs-search-status">
                        Showing <?= count($jobs) ?> matching position<?= count($jobs) === 1 ? '' : 's' ?>
                        <?php if ($searchQuery !== ''): ?> for "<strong><?= e($searchQuery) ?></strong>"<?php endif; ?>
                        <?php if ($categoryFilter !== ''): ?> in <strong><?= e($categoryFilter) ?></strong><?php endif; ?>.
                    </p>
                <?php endif; ?>
            </div>

            <?php if (empty($jobs)): ?>
                <div class="jobs-empty-state">
                    <h3>No Matching Positions Found</h3>
                    <p>No jobs matched your search criteria. Try a different keyword or clear the filter to view all open positions.</p>
                    <div style="margin-top: 18px;">
                        <a href="jobs.php" class="primary-button view-detail">View All Jobs &rarr;</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="cards-container">
                    <?php foreach ($jobs as $job): ?>
                        <article class="job-card">
                            <div>
                                <div class="wrap">
                                    <img src="images/<?= e($job['image_filename']) ?>"
                                         alt="<?= e($job['image_alt'] ?: $job['job_title']) ?>"
                                         class="job-card-image">
                                </div>
                                <div class="job-card-content">
                                    <span class="job-badge"><?= e($job['category']) ?></span>
                                    <h3><?= e($job['job_title']) ?></h3>
                                    <div class="job-meta">
                                        <span><i class="fa-solid fa-location-dot"></i> <?= e($job['location']) ?></span>
                                        <span><i class="fa-solid fa-clock"></i> <?= e($job['employment_type']) ?></span>
                                    </div>
                                    <p><?= e($job['short_description']) ?></p>
                                </div>
                            </div>
                            <div class="card-action-wrap">
                                <a href="#job-<?= e($job['job_reference']) ?>" class="primary-button view-detail">View Details &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <hr>

    <section class="jobs-page-section jobs-detail-section">
        <div class="label-and-description-placed-center">
            <p class="label">POSITION SPECIFICATIONS</p>
            <h2>Detailed Job Roles</h2>
        </div>

        <div class="job-details-wrapper">
            <aside class="job-aside">
                <h3><i class="fa-solid fa-circle-info"></i> Application Tip &amp; Benefits</h3>
                <p>When applying, please make sure to reference the exact 5-character Reference Number in your application form. All full-time employees enjoy flexible hybrid work arrangements, annual learning stipends, and comprehensive health cover.</p>
            </aside>

            <div class="job-details-container">
                <?php if (empty($jobs)): ?>
                    <article class="job-card job-detail-card">
                        <h3>No Detailed Specifications Available</h3>
                        <p>Adjust your search above or <a href="jobs.php" style="color: #5EEAD4;">reset filters</a> to view all available positions.</p>
                    </article>
                <?php else: ?>
                    <?php foreach ($jobs as $job): ?>
                        <?php
                        $salaryMin = '$' . number_format((float)$job['salary_min'], 0);
                        $salaryMax = '$' . number_format((float)$job['salary_max'], 0);
                        ?>
                        <article id="job-<?= e($job['job_reference']) ?>" class="job-card job-detail-card">
                            <h3><?= e($job['job_title']) ?></h3>
                            <p class="job-ref">Ref Number: <?= e($job['job_reference']) ?></p>
                            <p><?= e($job['description']) ?></p>

                            <div class="job-info-grid">
                                <p><strong>Salary Range:</strong> <?= e($salaryMin) ?> - <?= e($salaryMax) ?> <?= e($job['currency']) ?> per annum</p>
                                <p><strong>Reporting Line:</strong> <?= e($job['reporting_line']) ?></p>
                            </div>

                            <?php if (!empty($job['responsibilities'])): ?>
                                <h4>Key Responsibilities</h4>
                                <ol class="job-spec-list">
                                    <?php foreach ($job['responsibilities'] as $resp): ?>
                                        <li><?= e($resp) ?></li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>

                            <h4>Requirements</h4>
                            <?php if (!empty($job['essential'])): ?>
                                <p><strong>Essential Requirements:</strong></p>
                                <ul class="job-spec-list">
                                    <?php foreach ($job['essential'] as $req): ?>
                                        <li><?= e($req) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if (!empty($job['preferable'])): ?>
                                <p><strong>Preferable Requirements:</strong></p>
                                <ul class="job-spec-list">
                                    <?php foreach ($job['preferable'] as $req): ?>
                                        <li><?= e($req) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <div class="apply-action-wrap">
                                <a href="apply.php?ref=<?= urlencode($job['job_reference']) ?>" class="primary-button">Apply For This Role &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
