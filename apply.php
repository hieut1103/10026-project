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
    <meta name="description" content="Apply for a career opportunity with our digital healthcare technology team.">
    <title>Apply for a Role | Healthcare Technology</title>

    <link rel="stylesheet" href="style/index.css">
    <link rel="stylesheet" href="style/apply.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <style> /*fixed by Tran Truong Hieu, this make sure that the radio buttons don't turn American*/
        .form-field input[type="radio"] {
            display: inline-block;
            width: 18px;
            height: 18px;
            min-height: unset;
            padding: 0;
            margin-right: 6px;
            accent-color: #14B8A6;
            vertical-align: middle;
        }
    </style>
</head>

<body class="apply-page">
    <header>
        <nav class="nav-bar">
            <span class="logo">
                <a href="index.php">
                    <img src="images/logo.png" alt="Healthcare Technology home">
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
        <section class="hero-section apply-hero">
            <div class="hero-content">
                <p class="apply-eyebrow">YOUR NEXT CHAPTER STARTS HERE</p>
                <h1 id="apply-heading">Apply to Join<br>Our Team</h1>
                <p>
                    Tell us about yourself and the role you would like to make an impact in.
                    Help us build more accessible digital healthcare experiences.
                </p>
            </div>
        </section>

        <section class="apply-section">
            <div class="apply-intro">
                <p class="label">JOB APPLICATION</p>
                <h2 id="form-title">Application Form</h2>
                <p class="apply-description">
                    Complete the required fields below.
                    Fields marked with <span>*</span> are mandatory.
                </p>
            </div>

            <form class="application-form" action="https://mercury.swin.edu.au/it000000/formtest.php" method="POST">
                <fieldset class="form-group">
                    <legend>
                        <span class="step-number">01</span>
                        Position Reference
                    </legend>

                    <div class="form-grid">
                        <div class="form-field form-field-full">
                            <label for="reference">Job reference number <span>*</span></label>
                            <input
                                type="text"
                                id="reference"
                                name="job_reference"
                                pattern="[A-Za-z0-9]{5}"
                                maxlength="5"
                                placeholder="Exactly 5 alphanumeric characters (e.g. FE102)"
                                required>
                            <small>
                                Must be exactly 5 alphanumeric characters.
                            </small>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-group">
                    <legend>
                        <span class="step-number">02</span>
                        Personal Information
                    </legend>

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="first-name">First name <span>*</span></label>
                            <input
                                type="text"
                                id="first-name"
                                name="first_name"
                                pattern="[A-Za-z]{1,20}"
                                maxlength="20"
                                autocomplete="given-name"
                                placeholder="Max 20 alpha characters"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="last-name">Last name <span>*</span></label>
                            <input
                                type="text"
                                id="last-name"
                                name="last_name"
                                pattern="[A-Za-z]{1,20}"
                                maxlength="20"
                                autocomplete="family-name"
                                placeholder="Max 20 alpha characters"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="dob">Date of birth <span>*</span></label>
                            <input
                                type="text"
                                id="dob"
                                name="date_of_birth"
                                placeholder="dd/mm/yyyy"
                                pattern="\d{2}/\d{2}/\d{4}"
                                required>
                            <small>Format: dd/mm/yyyy</small>
                        </div>

                        <div class="form-field">
                            <fieldset class="gender-fieldset" style="border:none; padding:0; margin:0;">
                                <legend style="font-size: 15px; font-weight: 600; color: #EAF4F8; margin-bottom: 9px; padding:0;">
                                    Gender <span>*</span>
                                </legend>
                                <div style="display: flex; gap: 20px; align-items: center; min-height: 48px;">
                                    <label class="choice-label"><input type="radio" name="gender" value="male" required> Male</label>
                                    <label class="choice-label"><input type="radio" name="gender" value="female" required> Female</label>
                                    <label class="choice-label"><input type="radio" name="gender" value="other" required> Other</label>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-group">
                    <legend>
                        <span class="step-number">03</span>
                        Address &amp; Contact
                    </legend>

                    <div class="form-grid">
                        <div class="form-field form-field-full">
                            <label for="street-address">Street Address <span>*</span></label>
                            <input
                                type="text"
                                id="street-address"
                                name="street_address"
                                maxlength="40"
                                placeholder="Max 40 characters"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="suburb">Suburb/Town <span>*</span></label>
                            <input
                                type="text"
                                id="suburb"
                                name="suburb_town"
                                maxlength="40"
                                placeholder="Max 40 characters"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="state">State <span>*</span></label>
                            <select id="state" name="state" required>
                                <option value="" selected disabled>Please select state</option>
                                <option value="VIC">VIC</option>
                                <option value="NSW">NSW</option>
                                <option value="QLD">QLD</option>
                                <option value="NT">NT</option>
                                <option value="WA">WA</option>
                                <option value="SA">SA</option>
                                <option value="TAS">TAS</option>
                                <option value="ACT">ACT</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="postcode">Postcode <span>*</span></label>
                            <input
                                type="text"
                                id="postcode"
                                name="postcode"
                                pattern="\d{4}"
                                maxlength="4"
                                placeholder="Exactly 4 digits"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="email">Email address <span>*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                autocomplete="email"
                                placeholder="you@example.com"
                                required>
                        </div>

                        <div class="form-field form-field-full">
                            <label for="phone">Phone number <span>*</span></label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone_number"
                                pattern="\d{8,12}"
                                minlength="8"
                                maxlength="12"
                                placeholder="8–12 digits"
                                required>
                            <small>Must be between 8 and 12 digits.</small>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-group">
                    <legend>
                        <span class="step-number">04</span>
                        Skills &amp; Experience
                    </legend>

                    <div class="form-grid">
                        <div class="form-field form-field-full">
                            <p class="field-label" id="skills-label">
                                Skill list (select all that apply)
                            </p>

                            <div class="checkbox-grid">
                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="html-css">
                                    HTML / CSS
                                </label>

                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="javascript">
                                    JavaScript / programming
                                </label>

                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="ui-ux">
                                    UI/UX design
                                </label>

                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="testing">
                                    Software testing / QA
                                </label>

                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="it-support">
                                    IT support / networking
                                </label>

                                <label class="choice-label">
                                    <input type="checkbox" name="skills[]" value="healthcare">
                                    Healthcare technology
                                </label>
                            </div>
                        </div>

                        <div class="form-field form-field-full">
                            <label for="other-skills">
                                Other skills
                            </label>
                            <textarea
                                id="other-skills"
                                name="other_skills"
                                rows="4"
                                maxlength="500"
                                placeholder="Describe any other relevant skills or qualifications..."></textarea>
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button type="reset" class="reset-button">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset Form
                    </button>

                    <button type="submit" class="submit-button">
                        Submit Application <span>&rarr;</span>
                    </button>
                </div>
            </form>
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
                <p>Email: 106377328@student.swin.edu.au</p>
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
