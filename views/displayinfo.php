<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Maker - Create Your Resume</title>
    <link rel="stylesheet" href="./assets/css/index.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>CV Maker</h1>
            <p>Create your professional resume</p>
        </header>

        <main class="main-content">
            <div class="form-wrapper">
                <form method="POST" enctype="multipart/form-data" class="cv-form">
                    <fieldset class="form-section">
                        <legend>Personal Information</legend>
                        
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Jude Andrade" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="job_title">Job Title *</label>
                                <input type="text" id="job_title" name="job_title" value="<?php echo htmlspecialchars($job_title); ?>" placeholder="Senior Developer" required>
                            </div>
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="Ormoc, Philippines">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Jude@example.com" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="+63 912 345 6789" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="profile_image">Profile Picture</label>
                            <input type="file" id="profile_image" name="profile_image" accept="image/*">
                            <small>Upload a profile photo (JPEG, PNG, GIF, WebP)</small>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Professional Information</legend>
                        
                        <div class="form-group">
                            <label for="profile">Professional Summary</label>
                            <textarea id="profile" name="profile" placeholder="Write a brief summary about yourself..." rows="4"><?php echo htmlspecialchars($profile); ?></textarea>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Work Experience</legend>
                        
                        <div class="form-group">
                            <label for="experience">Work Experience</label>
                            <textarea id="experience" name="experience" placeholder="Job Title | Company | Duration | Description..." rows="5"><?php echo htmlspecialchars($experience); ?></textarea>
                            <small>Format: Job Title | Company Name | Duration | Your achievements</small>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Education</legend>
                        
                        <div class="form-group">
                            <label for="education">Education</label>
                            <textarea id="education" name="education" placeholder="Degree | University | Graduation Year..." rows="4"><?php echo htmlspecialchars($education); ?></textarea>
                            <small>Format: Degree | School/University | Year</small>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Skills & Expertise</legend>
                        
                        <div class="form-group">
                            <label for="skills">Skills</label>
                            <textarea id="skills" name="skills" placeholder="PHP, JavaScript, React, MySQL, Docker..." rows="3"><?php echo htmlspecialchars($skills); ?></textarea>
                            <small>Separate skills with commas</small>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Projects & Achievements</legend>
                        
                        <div class="form-group">
                            <label for="projects">Projects</label>
                            <textarea id="projects" name="projects" placeholder="Project Name | Description | Technologies Used..." rows="4"><?php echo htmlspecialchars($projects); ?></textarea>
                            <small>Format: Project Name | Description | Technologies</small>
                        </div>

                        <div class="form-group">
                            <label for="certifications">Certifications</label>
                            <textarea id="certifications" name="certifications" placeholder="Certification Name | Issuing Organization | Year..." rows="3"><?php echo htmlspecialchars($certifications); ?></textarea>
                            <small>List your certifications and credentials</small>
                        </div>

                        <div class="form-group">
                            <label for="achievements">Achievements</label>
                            <textarea id="achievements" name="achievements" placeholder="Your notable achievements and awards..." rows="3"><?php echo htmlspecialchars($achievements); ?></textarea>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary">Clear Form</button>
                        <button type="submit" class="btn btn-primary">Generate CV</button>
                    </div>
                </form>
            </div>

            <div class="cv-preview-wrapper">
                <div class="cv-actions">
                    <button onclick="window.print()" class="btn btn-small">Print CV</button>
                    <button onclick="downloadCV()" class="btn btn-small">Download PDF</button>
                </div>

                <article class="cv-output" id="cvContent">
                    <?php if (!$name || !$email || !$phone || !$job_title): ?>
                    <div style="color: #999; text-align: center; padding: 60px 20px; display: flex; align-items: center; justify-content: center; height: 100%;">
                        <div>
                            <p style="font-size: 16px; margin-bottom: 10px; font-weight: 600;">Your CV Preview</p>
                            <p style="font-size: 13px; color: #999;">Start filling the form to see your CV</p>
                        </div>
                    </div>
                    <?php else: ?>
                    <header class="cv-header">
                        <?php if ($profile_image): ?>
                            <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Picture" class="cv-photo">
                        <?php endif; ?>
                        <div class="cv-header-content">
                            <h1 class="cv-name"><?php echo htmlspecialchars($name); ?></h1>
                            <p class="cv-title"><?php echo htmlspecialchars($job_title); ?></p>
                            <div class="cv-contact">
                                <span>📧 <?php echo htmlspecialchars($email); ?></span>
                                <span>📱 <?php echo htmlspecialchars($phone); ?></span>
                                <?php if ($location): ?>
                                    <span>📍 <?php echo htmlspecialchars($location); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </header>

                    <?php if ($profile): ?>
                    <section class="cv-section">
                        <h2>Professional Summary</h2>
                        <p><?php echo nl2br(htmlspecialchars($profile)); ?></p>
                    </section>
                    <?php endif; ?>

                    <?php if ($experience): ?>
                    <section class="cv-section">
                        <h2>Work Experience</h2>
                        <div class="cv-content">
                            <?php echo nl2br(htmlspecialchars($experience)); ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if ($education): ?>
                    <section class="cv-section">
                        <h2>Education</h2>
                        <div class="cv-content">
                            <?php echo nl2br(htmlspecialchars($education)); ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if ($skills): ?>
                    <section class="cv-section">
                        <h2>Skills</h2>
                        <div class="skills-list">
                            <?php 
                                $skills_array = array_map('trim', explode(',', $skills));
                                foreach ($skills_array as $skill) {
                                    if ($skill) {
                                        echo '<span class="skill-tag">' . htmlspecialchars($skill) . '</span>';
                                    }
                                }
                            ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if ($projects): ?>
                    <section class="cv-section">
                        <h2>Projects</h2>
                        <div class="cv-content">
                            <?php echo nl2br(htmlspecialchars($projects)); ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if ($certifications): ?>
                    <section class="cv-section">
                        <h2>Certifications</h2>
                        <div class="cv-content">
                            <?php echo nl2br(htmlspecialchars($certifications)); ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if ($achievements): ?>
                    <section class="cv-section">
                        <h2>Achievements</h2>
                        <div class="cv-content">
                            <?php echo nl2br(htmlspecialchars($achievements)); ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    <?php endif; ?>
                </article>
            </div>
        </main>
    </div>

    <script src="./assets/js/index.js"></script>
</body>
</html>