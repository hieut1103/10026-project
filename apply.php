<?php
require_once __DIR__ . '/db.php';

$prefillRef = strtoupper(trim((string)($_GET['ref'] ?? '')));

$pageTitle       = 'Apply for a Role | Healthcare Technology';
$pageDescription = 'Apply for a career opportunity with our digital healthcare technology team.';
$pageAuthor      = 'Nguyen Hoang An';
$bodyClass       = 'apply-page';
$activePage      = 'apply';
$footerEmail     = '106377328@student.swin.edu.au';
$inlineStyle     = '.form-field input[type="radio"] { display: inline-block; width: 18px; height: 18px; min-height: unset; padding: 0; margin-right: 6px; accent-color: #14B8A6; vertical-align: middle; }';

include __DIR__ . '/header.inc';
?>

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

    <hr>

    <section class="apply-section">
        <div class="apply-intro">
            <p class="label">JOB APPLICATION</p>
            <h2 id="form-title">Application Form</h2>
            <p class="apply-description">
                Complete the required fields below.
                Fields marked with <span>*</span> are mandatory.
            </p>
        </div>

        <form class="application-form" action="process_eoi.php" method="POST" novalidate>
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
                            value="<?= e($prefillRef) ?>"
                            placeholder="Exactly 5 alphanumeric characters (e.g. FE102)">
                        <small>
                            Must be exactly 5 alphanumeric characters matching an open position (e.g. FE102, UX204, BE306, IT408, HC510, QA612).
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
                            autocomplete="given-name"
                            placeholder="Max 20 alpha characters">
                    </div>

                    <div class="form-field">
                        <label for="last-name">Last name <span>*</span></label>
                        <input
                            type="text"
                            id="last-name"
                            name="last_name"
                            autocomplete="family-name"
                            placeholder="Max 20 alpha characters">
                    </div>

                    <div class="form-field">
                        <label for="dob">Date of birth <span>*</span></label>
                        <input
                            type="text"
                            id="dob"
                            name="date_of_birth"
                            placeholder="dd/mm/yyyy">
                        <small>Format: dd/mm/yyyy (Age 15 to 80)</small>
                    </div>

                    <div class="form-field">
                        <fieldset class="gender-fieldset" style="border:none; padding:0; margin:0;">
                            <legend style="font-size: 15px; font-weight: 600; color: #EAF4F8; margin-bottom: 9px; padding:0;">
                                Gender <span>*</span>
                            </legend>
                            <div style="display: flex; gap: 20px; align-items: center; min-height: 48px;">
                                <label class="choice-label"><input type="radio" name="gender" value="male"> Male</label>
                                <label class="choice-label"><input type="radio" name="gender" value="female"> Female</label>
                                <label class="choice-label"><input type="radio" name="gender" value="other"> Other</label>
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
                            placeholder="Max 40 characters">
                    </div>

                    <div class="form-field">
                        <label for="suburb">Suburb/Town <span>*</span></label>
                        <input
                            type="text"
                            id="suburb"
                            name="suburb_town"
                            placeholder="Max 40 characters">
                    </div>

                    <div class="form-field">
                        <label for="state">State <span>*</span></label>
                        <select id="state" name="state">
                            <option value="" selected>Please select state</option>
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
                            placeholder="Exactly 4 digits">
                    </div>

                    <div class="form-field">
                        <label for="email">Email address <span>*</span></label>
                        <input
                            type="text"
                            id="email"
                            name="email"
                            autocomplete="email"
                            placeholder="you@example.com">
                    </div>

                    <div class="form-field form-field-full">
                        <label for="phone">Phone number <span>*</span></label>
                        <input
                            type="text"
                            id="phone"
                            name="phone_number"
                            placeholder="8–12 digits">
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

<?php include __DIR__ . '/footer.inc'; ?>
