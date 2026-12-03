<?php
$footerEmail = $footerEmail ?? '106376354@student.swin.edu.au';
?>
<footer id="contact">
    <div class="footer-container">
        <div class="footer-about">
            <span class="logo">
                <a href="index.php">
                    <img src="images/logo.png" alt="company logo">
                </a>
            </span>
            <p>Healthcare Technology Careers</p>
        </div>

        <div class="footer-links">
            <h3 style="color: black;">Quick links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="jobs.php">Career</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h3 style="color: black;">Contact Us</h3>
            <p>Email: <?= e($footerEmail) ?></p>
            <p>Digital Health &amp; Jobs</p>
        </div>

        <div class="footer-project">
            <h3 style="color: black;">Our Project</h3>
            <ul>
                <li>
                    <a href="https://github.com/hieut1103/10026-project.git" target="_blank" rel="noopener noreferrer">GitHub</a>
                </li>
                <li>
                    <a href="https://hieut1103.github.io/10026-project/" target="_blank" rel="noopener noreferrer">Project Live Site</a>
                </li>
                <li>
                    <a href="https://brandonaceofspades.atlassian.net/jira/software/projects/SCRUM/boards/1/backlog?atlOrigin=eyJpIjoiZjhiMDE4YjY3NzdmNDhkOGFhZDk2YzhlNWFlYTMxMTQiLCJwIjoiaiJ9" target="_blank" rel="noopener noreferrer">Jira</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Chin-su Clinic. All rights reserved.</p>
        <p>G01 Digital Health &amp; Wellness Provider</p>
    </div>
</footer>
<?php include __DIR__ . '/floating_auth.php'; ?>
</body>
</html>
