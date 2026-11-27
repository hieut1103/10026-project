<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="author" content="Truong Viet Dung">
        <meta name="keywords" content="apply,job,hospital,doctor,nurse,available,vacancies,health,technologies,technology,software engineer,frontend developer, health content specialist">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chin-su Clinic | Healthcare Technology Careers</title>
        <meta name="description" content="Explore career opportunities at Chin-su Clinic, a digital healthcare technology company developing patient platforms, appointment systems, and health information websites.">
        <link href="style/index.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
        
        <style>
            .secondary-button:hover{
                transform: translate(2px,-3px)
            }
        </style>
    </head>
    <body>
        <header>
            <nav class="nav-bar">
                <span class="logo">
                    <a href="index.php"> 
                        <img src="images/logo.png" alt="company logo">
                    </a>
                </span>
                
                <!-- Mobile hamburger menu -->
                <input type="checkbox" id="menu-checkbox">
                <label for="menu-checkbox" class="menu-toggle">☰</label>

                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="jobs.php">Career</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>

                <!-- Search stays visible outside the hamburger menu -->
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
                        <article class="job-card">
                            <div class="wrap"><img src="images/Frontend.jpg" alt="Frontend Developer" class="job-card-image"></div>
                            <div class="job-card-content">
                                <h3>Frontend Developer</h3>
                                <p>Build accessible and user-friendly healthcare websites.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>

                        <article class="job-card">
                            <div class="wrap"><img src="images/UIUX Designer.jpg" alt="UI/UX Designer" class="job-card-image"></div>
                            <div class="job-card-content">
                                <h3>UI/UX Designer</h3>
                                <p>Design intuitive digital experiences for patients and healthcare teams.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>

                        <article class="job-card">
                            <div class="wrap"><img src="images/Backend Developer.jpg" alt="Backend Developer" class="job-card-image"></div>
                            <div class="job-card-content">
                                <h3>Backend Developer</h3>
                                <p>Develop reliable systems for appointments and patient platforms.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>

                        <article class="job-card">
                            <div class="wrap"><img src="images/IT Support Specialist.jpg" alt="IT Support Specialist" class="job-card-image"></div>
                            <div class="job-card-content"> 
                                <h3>IT Support Specialist</h3>
                                <p>Provide technical support and maintain reliable IT systems for healthcare staff.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>

                        <article class="job-card">
                            <div class="wrap"><img src="images/Digital Health Content Specialist.jpg" alt="Digital Health Content Specialist" class="job-card-image"></div>
                            <div class="job-card-content">
                                <h3>Digital Health Content Specialist</h3>
                                <p>Create clear, accurate, and accessible health information for digital platforms.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>

                        <article class="job-card">
                            <div class="wrap"><img src="images/QA Tester.jpg" alt="QA Tester" class="job-card-image"></div>
                            <div class="job-card-content">
                                <h3>QA Tester</h3>
                                <p>Test digital healthcare applications to identify bugs and ensure software quality.</p>
                                <a href="jobs.php" class="primary-button view-detail">View Details →</a>
                            </div>
                        </article>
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
                            <h3>Innovation & Learning</h3>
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
                        <span class="about-icon">✚</span>
                        <h3>Technology Meets Healthcare</h3>
                        <p>
                            Creating simpler, more accessible digital healthcare
                            experiences for everyone.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <footer>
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
                    <p>Email: 106376354@student.swin.edu.au</p>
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
