<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Tran Truong Hieu">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Get in touch with our team members and healthcare technology project contributors.">
    <title>Contact Us | Healthcare Technology</title>
    
    <link rel="stylesheet" href="style/index.css">
    <link rel="stylesheet" href="style/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>

<body class="contact-page">
    <header>
        <nav class="nav-bar">
            <span class="logo">
                <a href="index.php">
                    <img src="images/logo.png" alt="company logo">
                </a>
            </span>

            <input type="checkbox" id="menu-checkbox">
            <label for="menu-checkbox" class="menu-toggle">☰</label>

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="jobs.php">Career</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>

            <form action="" id="search-box">
                <input
                    type="search"
                    id="search-text"
                    placeholder="Search"
                    required
                >
                <button id="search-button" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <button class="apply-button">   
                <a href="apply.php">Apply now</a>
            </button> 
        </nav>
    </header>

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

        <section class="contact-page-section">
            <div class="contact-intro">
                <p class="label" style="color: #14B8A6; font-weight: 700; letter-spacing: 2px; font-size: 13px; margin-bottom: 10px;">GET IN TOUCH</p>
                <h2>Team Member Directory</h2>
                <p>
                    Feel free to contact the respective contributor responsible for each section of our digital healthcare project.
                </p>
            </div>

            <div class="contact-grid">
                <article class="contact-card">
                    <img class="contact-photo" src="images/truong-hieu.png" alt="Tran Truong Hieu">
                    <h3 class="contact-name">Tran Truong Hieu</h3>
                    <p class="contact-role">Position Descriptions &amp; Job Specs</p>
                    <a href="mailto:106919610@student.swin.edu.au" class="contact-email-link">
                        <i class="fa-solid fa-envelope"></i> Email Contributor
                    </a>
                </article>

                <article class="contact-card">
                    <img class="contact-photo" src="images/dung-truong.png" alt="Truong Viet Dung">
                    <h3 class="contact-name">Truong Viet Dung</h3>
                    <p class="contact-role">Homepage, Global Header &amp; Footer</p>
                    <a href="mailto:106376354@student.swin.edu.au" class="contact-email-link">
                        <i class="fa-solid fa-envelope"></i> Email Contributor
                    </a>
                </article>

                <article class="contact-card">
                    <img class="contact-photo" src="images/hoang-an.png" alt="Nguyen Hoang An">
                    <h3 class="contact-name">Nguyen Hoang An</h3>
                    <p class="contact-role">Job Application Form &amp; Validation</p>
                    <a href="mailto:106377328@student.swin.edu.au" class="contact-email-link">
                        <i class="fa-solid fa-envelope"></i> Email Contributor
                    </a>
                </article>

                <article class="contact-card">
                    <img class="contact-photo" src="images/anh-minh.png" alt="Nguyen Tran Anh Minh">
                    <h3 class="contact-name">Nguyen Tran Anh Minh</h3>
                    <p class="contact-role">Company Background &amp; Core Values</p>
                    <a href="mailto:anhminh2606080@gmail.com" class="contact-email-link">
                        <i class="fa-solid fa-envelope"></i> Email Contributor
                    </a>
                </article>
            </div>
        </section>
    </main>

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
                <p>Email: 106919610@student.swin.edu.au</p>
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
    <?php include 'floating_auth.php'; ?>
</body>
</html>
