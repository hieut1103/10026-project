<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about our company, core values, and project team members.">
    <title>About Us | Healthcare Technology</title>
    
    <link rel="stylesheet" href="style/index.css">
    <link rel="stylesheet" href="style/about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <style> /*Fixed by Tran Truong Hieu, this means that whenever user hover their mouse on any row of the table, the background shift colour to highlight which row you are on*/
        .fun-facts-table tr:hover td {
            background-color: #F8FAFC;
        }
    </style>

</head>

<body class="about-page">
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
                <h1>About Us</h1>
                <p>
                    Transforming healthcare through digital solutions.<br>
                    Connecting people with meaningful career opportunities in health tech.
                </p>
            </div>
        </section>

        <section class="about-page-section">
            <div class="about-content-block">
                <h2>Company Background</h2>
                <div class="about-copy">
                    <p>
                        Chin-su Clinic is a healthcare technology careers project dedicated to connecting people with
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
                        <p>For this project, that meant dividing work across the homepage and navigation, job listings, application form, and company information.</p>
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

            <div class="about-content-block">
                <h2>Project Group Details</h2>
                <ul class="nested-info-list">
                    <li>Group Name: G01
                        <ul class="sub-list">
                            <li>Class Day: Friday</li>
                            <li>Class Time: 09:00 – 12:00</li>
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
                <h2>Meet the Members</h2>
                <div class="member-grid">
                    <article class="member-card">
                        <img src="images/truong-hieu.png" alt="Tran Truong Hieu" class="member-photo" loading="lazy" decoding="async">
                        <div class="member-card-content">
                            <h3>Tran Truong Hieu</h3>
                            <p><strong>Contribution:</strong> Position Descriptions, job reference codes, detailed job specifications, salary, benefits, and application links.</p>
                            <blockquote class="quote-box">
                                "Học hỏi không bao giờ là muộn, quan trọng là sự kiên trì."
                                <span class="quote-translation">Translation: "It's never too late to learn; perseverance is what matters most."</span>
                            </blockquote>
                        </div>
                    </article>

                    <article class="member-card">
                        <img src="images/dung-truong.png" alt="Truong Viet Dung" class="member-photo" loading="lazy" decoding="async">
                        <div class="member-card-content">
                            <h3>Truong Viet Dung</h3>
                            <p><strong>Contribution:</strong> Homepage layout, core architecture, global header/navigation bar, and global footer structure.</p>
                            <blockquote class="quote-box">
                                "Làm việc nhóm tốt là chìa khóa dẫn đến thành công."
                                <span class="quote-translation">Translation: "Good teamwork is the key that leads to success."</span>
                            </blockquote>
                        </div>
                    </article>

                    <article class="member-card">
                        <img src="images/hoang-an.png" alt="Nguyen Hoang An" class="member-photo" loading="lazy" decoding="async">
                        <div class="member-card-content">
                            <h3>Nguyen Hoang An</h3>
                            <p><strong>Contribution:</strong> Job Application Form including text input fields, selection dropdowns, radio buttons, checkboxes, text areas, and validation rules.</p>
                            <blockquote class="quote-box">
                                "Chi tiết nhỏ tạo nên sự hoàn hảo lớn."
                                <span class="quote-translation">Translation: "Small details create great perfection."</span>
                            </blockquote>
                        </div>
                    </article>

                    <article class="member-card">
                        <img src="images/anh-minh.png" alt="Nguyen Tran Anh Minh" class="member-photo" loading="lazy" decoding="async">
                        <div class="member-card-content">
                            <h3>Nguyen Tran Anh Minh</h3>
                            <p><strong>Contribution:</strong> Company background narrative, team member profile sections, and core values layout.</p>
                            <blockquote class="quote-box">
                                "Sáng tạo là khi bạn thấy những gì người khác không thấy."
                                <span class="quote-translation">Translation: "Creativity is seeing what others do not see."</span>
                            </blockquote>
                        </div>
                    </article>
                </div>
            </div>

            <div class="about-content-block">
                <h2>Team Fun Facts</h2>
                <div class="table-responsive">
                    <table class="fun-facts-table">
                        <caption>Table 1: Team Member Hometowns, Dream Jobs, and Coding Snacks</caption>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Hometown</th>
                                <th>Fun Fact</th>
                                <th>Favorite Coding Snack</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Tran Truong Hieu</td>
                                <td>Hanoi, Vietnam</td>
                                <td>GOAT in competitive shooter</td>
                                <td>Red Bull</td>
                            </tr>
                            <tr>
                                <td>Truong Viet Dung</td>
                                <td>Hanoi, Vietnam</td>
                                <td>is Batman</td>
                                <td>Potato Chips</td>
                            </tr>
                            <tr>
                                <td>Nguyen Hoang An</td>
                                <td>Hanoi, Vietnam</td>
                                <td>Forgot his charger</td>
                                <td>Chocolate Cookies</td>
                            </tr>
                            <tr>
                                <td>Nguyen Tran Anh Minh</td>
                                <td>Hai Phong, Vietnam</td>
                                <td>Plays bass while in call</td>
                                <td>Cream Puffs</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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
                <p>Email: anhminh2606080@gmail.com</p>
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
