<?php
include 'data.php';
include 'header.php';
?>

<!-- HERO -->
<section class="hero" id="intro">
    <div class="container hero-container">
        <div class="hero-text">
            <h1><?php echo $name; ?></h1>
            <span><?php echo $course; ?></span>
            <p><?php echo $intro; ?></p>
        </div>

        <div class="hero-image">
            <img src="photos/hero.png">
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
    <div class="container">
        <h2>About Me</h2>

        <div class="about-card">
            <div class="about-info">
                <h3>Personal Information</h3>
                <div class="info-grid">
                    <?php foreach ($about as $label => $value): ?>
                        <div class="info-label"><?php echo $label; ?>:</div>
                        <div class="info-value"><?php echo $value; ?></div>
                    <?php endforeach; ?>
                </div>
            </div>

            <img src="photos/about.png">
        </div>

        <!-- Educational Attainment -->
        <div class="education-section">
            <h2>Educational Attainment</h2>
            <div class="timeline">
                <?php foreach ($education as $edu): ?>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h3><?php echo $edu['school']; ?></h3>
                            <p class="timeline-level"><?php echo $edu['level']; ?> : <?php echo $edu['course']; ?></p>
                            <span class="timeline-year"><?php echo $edu['year']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Likes (Moved inside About) -->
        <div id="likes" style="margin-top: 60px;">
            <h2>Likes</h2>
            <div class="cards">
                <?php foreach ($likes as $title => $data): ?>
                    <div class="card">
                        <div class="image-wrapper">
                            <img src="<?php echo $data['image']; ?>" alt="<?php echo $title; ?>">
                        </div>
                        <div class="card-content">
                            <h3><?php echo $title; ?></h3>
                            <ul>
                                <?php foreach ($data['items'] as $item): ?>
                                    <li><?php echo $item; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS -->
<section class="skills" id="skills">
    <div class="container">
        <h2>Skills</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
                <div class="skill-card">
                    <div class="skill-icon">
                        <i class="<?php echo $skill['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $skill['title']; ?></h3>
                    <p class="skill-desc"><?php echo $skill['description']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Technical Proficiency -->
        <div class="tech-skills-container">
            <h3>Tools & Technologies</h3>
            <?php foreach ($tech_skills as $category => $items): ?>
                <h4 class="skill-category"><?php echo $category; ?></h4>
                <div class="skills-bars">
                    <?php foreach ($items as $tool => $percent): ?>
                        <div class="skill-bar-item">
                            <div class="skill-info">
                                <span><?php echo $tool; ?></span>
                                <span><?php echo $percent; ?>%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress" style="width: <?php echo $percent; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section class="projects" id="projects">
    <div class="container">
        <h2>Current Projects</h2>
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <div class="project-image">
                        <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
                    </div>
                    <div class="project-info">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo $project['description']; ?></p>
                        <div class="project-tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                                <span class="tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="contact-section" id="contact">
    <div class="container">
        <h2>Contact Me</h2>
        <div class="social-icons">
            <?php foreach ($socials as $name => $data): ?>
                <?php 
                $isEmail = ($name === 'Gmail');
                $extraClass = $isEmail ? 'with-text' : '';
                ?>
                <a href="<?php echo $data['link']; ?>" target="_blank" class="social-icon <?php echo $extraClass; ?>"
                    title="<?php echo $name; ?>">
                    <i class="<?php echo $data['icon']; ?>"></i>
                    <?php if ($isEmail): ?>
                        <span><?php echo str_replace('mailto:', '', $data['link']); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>