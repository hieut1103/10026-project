<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();
ensure_about_table($conn);

$members = [];
$res = $conn->query("SELECT * FROM about ORDER BY display_order ASC, member_id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $members[] = $row;
    }
    $res->free();
}
$conn->close();

$pageTitle       = 'About Us | Healthcare Technology';
$pageDescription = 'Learn about our company, core values, and project team members.';
$pageAuthor      = 'Nguyen Tran Anh Minh';
$bodyClass       = 'about-page';
$activePage      = 'about';
$footerEmail     = 'anhminh2606080@gmail.com';
$inlineStyle     = '.fun-facts-table tr:hover td { background-color: #F8FAFC; }';

include __DIR__ . '/header.inc';
?>

<main>
    <section class="hero-section">
        <div class="hero-content">
            <h1>About Us</h1>
            <p>
                Transforming healthcare through digital solutions.<br>
                Connecting people with meaningful career opportunities in health tech.
            </p>
        </div>
    </section>

    <hr>

    <section class="about-page-section">
        <div class="about-content-block">
            <h2>Project Group Details</h2>
            <ul class="nested-info-list">
                <li>Group Name: G01
                    <ul class="sub-list">
                        <li>Class Day: Friday</li>
                        <li>Class Time: 09:00 &ndash; 12:00</li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="about-content-block">
            <h2>Our Team</h2>
            <figure class="group-figure">
                <img src="images/GP.jpg" alt="Chin-su Clinic development team working together" class="group-photo">
                <figcaption>Chin-su Clinic Project Development Team (G01)</figcaption>
            </figure>
        </div>

        <div class="about-content-block">
            <h2>Member Contributions &amp; Personal Quotes</h2>
            <dl class="contributions-dl">
                <?php foreach ($members as $member): ?>
                    <dt><?= e($member['member_name']) ?></dt>
                    <dd>
                        <div class="contribution-phases">
                            <div class="contribution-phase-card">
                                <span class="phase-badge">Project Part 1</span>
                                <p><?= e($member['part1_contribution']) ?></p>
                            </div>
                            <div class="contribution-phase-card">
                                <span class="phase-badge phase-two">Project Part 2</span>
                                <p><?= e($member['part2_contribution']) ?></p>
                            </div>
                        </div>
                        <div class="quote-box">
                            <?= e($member['quote']) ?>
                            <span class="quote-translation"><?= e($member['quote_translation']) ?></span>
                        </div>
                    </dd>
                <?php endforeach; ?>
            </dl>
        </div>

        <div class="about-content-block">
            <h2>Team Fun Facts</h2>
            <div class="table-responsive">
                <table class="fun-facts-table">
                    <caption>Table 1: Team Member Hometowns, Fun Facts, and Coding Snacks</caption>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Hometown</th>
                            <th>Fun Fact</th>
                            <th>Favorite Coding Snack</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?= e($member['member_name']) ?></td>
                                <td><?= e($member['hometown']) ?></td>
                                <td><?= e($member['fun_fact']) ?></td>
                                <td><?= e($member['favorite_snack']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="about-content-block">
            <h2>Company Background</h2>
            <div class="about-copy">
                <p>
                    Our company is dedicated to connecting people with
                    <span class="company-highlight">meaningful career opportunities</span> while
                    helping businesses find the <span class="company-highlight">right talent</span>. We aim to create a
                    professional and supportive environment where job seekers can
                    <span class="company-highlight">develop their skills</span>, explore new possibilities, and
                    build <span class="company-highlight">successful careers</span>. Through our commitment to
                    <span class="company-highlight">quality service</span> and strong relationships,
                    we strive to make the recruitment process easier and more effective for everyone.
                </p>
            </div>
        </div>

        <div class="about-content-block">
            <h2>Our Core Values</h2>
            <ol class="about-values">
                <li>
                    <h3>Integrity</h3>
                    <p>We believe in honesty, transparency, and treating everyone with fairness and respect.</p>
                </li>
                <li>
                    <h3>Collaboration</h3>
                    <p>We value teamwork and strong relationships between our employees, clients, and job seekers.</p>
                </li>
                <li>
                    <h3>Innovation</h3>
                    <p>We continuously look for better ways to improve our services and adapt to changing needs.</p>
                </li>
                <li>
                    <h3>Excellence</h3>
                    <p>We are committed to delivering high-quality service and achieving the best possible results.</p>
                </li>
                <li>
                    <h3>Growth</h3>
                    <p>We encourage continuous learning and development, helping individuals and businesses reach their full potential.</p>
                </li>
            </ol>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.inc'; ?>
