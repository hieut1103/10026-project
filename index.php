<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();
ensure_jobs_tables($conn);

$featuredJobs = [];
$res = $conn->query("SELECT job_reference, job_title, short_description, image_filename, image_alt FROM jobs WHERE is_active = 1 ORDER BY job_id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $featuredJobs[] = $row;
    }
    $res->free();
}
$conn->close();

$pageTitle       = 'Chin-su Clinic | Healthcare Technology Careers';
$pageDescription = 'Explore career opportunities at Chin-su Clinic, a digital healthcare technology company developing patient platforms, appointment systems, and health information websites.';
$pageKeywords    = 'apply,job,hospital,doctor,nurse,available,vacancies,health,technologies,technology,software engineer,frontend developer, health content specialist';
$pageAuthor      = 'Truong Viet Dung';
$activePage      = 'home';
$footerEmail     = '106376354@student.swin.edu.au';
$inlineStyle     = '.secondary-button:hover { transform: translate(2px,-3px); }';

include __DIR__ . '/header.inc';
?>

<main class="home-page">
    <section class="hero-section">
        <div class="hero-content">
            <h1>Build Your<br>Future With Us</h1>
            <p>
                Join our team to create innovative healthcare
                technology solutions.<br>
                Discover meaningful career opportunities where
                innovation, technology, <br> and healthcare come together
                to improve lives.
            </p>
            <br>
            <div>
                <a href="jobs.php" class="primary-button">Explore Careers &rarr;</a>
                <a href="about.php" class="secondary-button">Learn About Us</a>
            </div>
        </div>
    </section>
    <hr>

    <section class="jobs-brief">
        <div class="label-and-description-placed-center">
            <p class="label">CAREER OPPORTUNITIES</p>
            <h2>Explore Our Featured Jobs</h2>
            <p class="section-description">
                Discover opportunities to build digital solutions
                that improve healthcare.<br>Your next career move starts here.
            </p>

            <div>
                <a href="jobs.php" class="primary-button view-all-jobs">
                    View all jobs &rarr;
                </a>
            </div>

            <div class="cards-container">
                <?php foreach ($featuredJobs as $job): ?>
                    <article class="job-card">
                        <div class="wrap">
                            <img src="images/<?= e($job['image_filename']) ?>"
                                 alt="<?= e($job['image_alt'] ?: $job['job_title']) ?>"
                                 class="job-card-image">
                        </div>
                        <div class="job-card-content">
                            <h3><?= e($job['job_title']) ?></h3>
                            <p><?= e($job['short_description']) ?></p>
                            <a href="jobs.php#job-<?= e($job['job_reference']) ?>" class="primary-button view-detail">View Details &rarr;</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <hr>

    <section>
        <div class="benefit-container">
            <div class="label-and-description-placed-left">
                <h2>Just a Few Benefits of <br> Being Part of Our Team</h2>
            </div>

            <div class="benefits-grid">
                <article class="benefit-card">
                    <i class="fa-solid fa-chart-line benefit-icon"></i>
                    <h3>Career Development</h3>
                    <p>
                        Gain practical experience in
                        healthcare technology, web development, and digital service delivery
                        while building your professional career.
                    </p>
                </article>

                <article class="benefit-card">
                    <i class="fa-solid fa-heart-pulse benefit-icon"></i>
                    <h3>Meaningful Impact</h3>
                    <p>
                        Help improve access to health information
                        and create smoother digital experiences for patients and healthcare professionals.
                    </p>
                </article>

                <article class="benefit-card">
                    <i class="fa-solid fa-people-group benefit-icon"></i>
                    <h3>Collaborative Environment</h3>
                    <p>
                        Work alongside developers, designers, testers, and digital content specialists
                        to build reliable and user-friendly healthcare services.
                    </p>
                </article>

                <article class="benefit-card">
                    <i class="fa-solid fa-lightbulb benefit-icon"></i>
                    <h3>Innovation &amp; Learning</h3>
                    <p>
                        Explore new approaches to improve online
                        patient platforms, appointment systems, and healthcare websites.
                    </p>
                </article>
            </div>
        </div>
    </section>
    <hr>

    <section class="about-section">
        <div class="about-content">
            <span class="about-label">ABOUT US</span>

            <h2>Transforming Healthcare Through Technology</h2>

            <p class="about-description">
                MediFlow is a digital health technology company
                dedicated to improving healthcare experiences through
                innovative digital solutions.
            </p>

            <p class="about-description">
                We build reliable online patient platforms, appointment
                systems, and health information services that help connect
                people with better healthcare.
            </p>

            <a href="about.php" class="about-button">
                Learn More About Us
            </a>
        </div>

        <div class="about-visual">
            <div class="about-card">
                <span class="about-icon">&#10010;</span>
                <h3>Technology Meets Healthcare</h3>
                <p>
                    Creating simpler, more accessible digital healthcare
                    experiences for everyone.
                </p>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
