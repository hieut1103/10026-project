<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();
ensure_jobs_tables($conn);

$searchQuery = trim((string)($_GET['q'] ?? ''));
$results = [];

if ($searchQuery !== '') {
    $like = '%' . $searchQuery . '%';
    $sql = "SELECT * FROM jobs
            WHERE is_active = 1
              AND (job_reference LIKE ? OR job_title LIKE ? OR category LIKE ? OR location LIKE ?)
            ORDER BY job_id ASC";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssss', $like, $like, $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();
    }

    if (empty($results)) {
        $fallbackSql = "SELECT DISTINCT j.*
                        FROM jobs j
                        LEFT JOIN job_requirements jr ON j.job_id = jr.job_id
                        LEFT JOIN job_responsibilities jresp ON j.job_id = jresp.job_id
                        WHERE j.is_active = 1
                          AND (
                            j.short_description LIKE ?
                            OR j.description LIKE ?
                            OR jr.requirement LIKE ?
                            OR jresp.responsibility LIKE ?
                          )
                        ORDER BY j.job_id ASC";
        $fallbackStmt = $conn->prepare($fallbackSql);
        if ($fallbackStmt) {
            $fallbackStmt->bind_param('ssss', $like, $like, $like, $like);
            $fallbackStmt->execute();
            $fallbackRes = $fallbackStmt->get_result();
            while ($row = $fallbackRes->fetch_assoc()) {
                $results[] = $row;
            }
            $fallbackStmt->close();
        }
    }
} else {
    $res = $conn->query("SELECT * FROM jobs WHERE is_active = 1 ORDER BY job_id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        $res->free();
    }
}
$conn->close();

$pageTitle       = 'Search Positions | Chin-su Clinic';
$pageDescription = 'Search open healthcare technology positions at Chin-su Clinic.';
$pageAuthor      = 'Tran Truong Hieu';
$activePage      = 'jobs';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="page-shell-section">
        <div class="manage-container">
            <div class="label-and-description-placed-center">
                <p class="label">JOB SEARCH</p>
                <h2>Search Open Positions</h2>
                <p class="section-description">
                    Search across job titles, reference numbers, categories, locations, skills, and requirements.
                </p>

                <div class="jobs-search-wrapper">
                    <form action="search.php" method="GET" class="jobs-search-form" novalidate>
                        <input
                            type="text"
                            name="q"
                            class="jobs-search-input"
                            placeholder="Enter keyword or job reference (e.g. FE102, Backend, Hybrid)..."
                            value="<?= e($searchQuery) ?>">
                        <button type="submit" class="jobs-search-btn">
                            <i class="fa-solid fa-magnifying-glass"></i> Search
                        </button>
                        <?php if ($searchQuery !== ''): ?>
                            <a href="search.php" class="jobs-search-reset">Show All</a>
                        <?php endif; ?>
                    </form>
                    <p class="jobs-search-status">
                        <?php if ($searchQuery !== ''): ?>
                            Found <strong><?= count($results) ?></strong> result<?= count($results) === 1 ? '' : 's' ?> for "<strong><?= e($searchQuery) ?></strong>".
                        <?php else: ?>
                            Showing all <strong><?= count($results) ?></strong> active positions.
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <?php if (empty($results)): ?>
                <div class="jobs-empty-state">
                    <h3>No Positions Found</h3>
                    <p>We could not find any open roles matching "<strong><?= e($searchQuery) ?></strong>".</p>
                    <div class="action-row" style="justify-content: center;">
                        <a href="jobs.php" class="btn-teal">Browse All Careers &rarr;</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="label-and-description-placed-center">
                    <div class="cards-container search-results-grid" style="margin: 40px auto 0 auto;">
                        <?php foreach ($results as $job): ?>
                            <article class="job-card">
                                <div>
                                    <div class="wrap">
                                        <img src="images/<?= e($job['image_filename']) ?>"
                                             alt="<?= e($job['image_alt'] ?: $job['job_title']) ?>"
                                             class="job-card-image">
                                    </div>
                                    <div class="job-card-content">
                                        <span class="job-badge"><?= e($job['category']) ?> &bull; <?= e($job['job_reference']) ?></span>
                                        <h3><?= e($job['job_title']) ?></h3>
                                        <div class="job-meta">
                                            <span><i class="fa-solid fa-location-dot"></i> <?= e($job['location']) ?></span>
                                            <span><i class="fa-solid fa-clock"></i> <?= e($job['employment_type']) ?></span>
                                        </div>
                                        <p><?= e($job['short_description']) ?></p>
                                    </div>
                                </div>
                                <div class="card-action-wrap" style="display: flex; flex-direction: column; gap: 10px;">
                                    <a href="jobs.php#job-<?= e($job['job_reference']) ?>" class="primary-button view-detail">View Details &rarr;</a>
                                    <a href="apply.php?ref=<?= urlencode($job['job_reference']) ?>" class="btn-outline" style="justify-content: center;">Apply (<?= e($job['job_reference']) ?>)</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
