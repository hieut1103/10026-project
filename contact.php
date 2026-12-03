<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();
ensure_about_table($conn);

$members = [];
$res = $conn->query("SELECT member_name, email, role_title, image_filename FROM about ORDER BY display_order ASC, member_id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $members[] = $row;
    }
    $res->free();
}
$conn->close();

$pageTitle       = 'Contact Us | Healthcare Technology';
$pageDescription = 'Get in touch with our team members and healthcare technology project contributors.';
$pageAuthor      = 'Tran Truong Hieu';
$bodyClass       = 'contact-page';
$activePage      = 'contact';
$footerEmail     = '106919610@student.swin.edu.au';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="hero-section">
        <div class="hero-content">
            <h1>Contact Our Team</h1>
            <p>
                Have questions about our project or career opportunities?<br>
                Reach out directly to any of our team members below.
            </p>
        </div>
    </section>

    <hr>

    <section class="contact-page-section">
        <div class="contact-intro">
            <p class="label" style="color: #14B8A6; font-weight: 700; letter-spacing: 2px; font-size: 13px; margin-bottom: 10px;">GET IN TOUCH</p>
            <h2>Team Member Directory</h2>
            <p>
                Feel free to contact the respective contributor responsible for each section of our digital healthcare project.
            </p>
        </div>

        <div class="contact-grid">
            <?php foreach ($members as $member): ?>
                <article class="contact-card">
                    <img class="contact-photo" src="images/<?= e($member['image_filename']) ?>" alt="<?= e($member['member_name']) ?>">
                    <h3 class="contact-name"><?= e($member['member_name']) ?></h3>
                    <p class="contact-role"><?= e($member['role_title']) ?></p>
                    <a href="mailto:<?= e($member['email']) ?>" class="contact-email-link">
                        <i class="fa-solid fa-envelope"></i> Email Contributor
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
