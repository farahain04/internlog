<?php
/**
 * @var \App\View\AppView $this
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/home_page') ?>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="<?= $this->Url->build('/') ?>">
                    <span class="brand-mark"><i class="fa-solid fa-graduation-cap"></i></span>
                    <span>InternLog</span>
                </a>
                <nav class="nav-actions" aria-label="Primary">
                    <button class="icon-button" type="button" aria-label="Toggle dark mode" onclick="toggleTheme()">
                        <i class="fa-regular fa-moon"></i>
                    </button>
                    <?= $this->Html->link(__('Log In'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'button button-outline button-small']) ?>
                </nav>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-inner">
                    <div class="system-pill">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Universiti Teknologi MARA &middot; Internship System</span>
                    </div>

                    <h1>Your Internship Logbook, <span>Simplified</span></h1>
                    <p class="hero-copy">
                        A digital platform for UiTM interns to log activities, receive supervisor and lecturer feedback,
                        and generate official logbook reports &mdash; all in one place.
                    </p>

                    <div class="hero-actions">
                        <?= $this->Html->link(__('Get Started <i class="fa-solid fa-arrow-right"></i>'), ['controller' => 'Users', 'action' => 'login'], ['escape' => false, 'class' => 'button button-primary']) ?>
                        <a class="button button-outline" href="#features">Learn More</a>
                    </div>
                </div>
            </section>

            <section id="features" class="section-muted">
                <div class="container">
                    <div class="section-heading">
                        <h2>Everything you need</h2>
                        <p>Built for interns, supervisors, and lecturers alike.</p>
                    </div>

                    <div class="features-grid">
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-regular fa-clipboard"></i></div>
                            <h3>Digital Logbook</h3>
                            <p>Interns log daily tasks, hours worked, and activity details &mdash; all in one place.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-solid fa-check-double"></i></div>
                            <h3>Dual Approval Flow</h3>
                            <p>Entries are reviewed independently by both supervisor and lecturer for full transparency.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-solid fa-users"></i></div>
                            <h3>Intern Management</h3>
                            <p>Admins can view, filter, and manage all assigned interns and their company details.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h3>Performance Evaluation</h3>
                            <p>Radar charts give a clear visual breakdown of each intern's performance across 5 criteria.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <h3>Role-based Access</h3>
                            <p>Interns, supervisors, and lecturers each see only what's relevant to their role.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <h3>UiTM Standard</h3>
                            <p>Built specifically for UiTM internship requirements &mdash; structured, compliant, and easy to use.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="section-heading">
                        <h2>How it works</h2>
                        <p>Four simple steps from start to submission.</p>
                    </div>

                    <div class="steps">
                        <article class="step">
                            <div class="step-number">1</div>
                            <h3>Register or log in</h3>
                            <p>Use your UiTM email to sign in.</p>
                        </article>
                        <article class="step">
                            <div class="step-number">2</div>
                            <h3>Log daily activities</h3>
                            <p>Fill in tasks, hours, and details every working day.</p>
                        </article>
                        <article class="step">
                            <div class="step-number">3</div>
                            <h3>Get reviewed</h3>
                            <p>Supervisor and lecturer review and approve your entries.</p>
                        </article>
                        <article class="step">
                            <div class="step-number">4</div>
                            <h3>Export &amp; submit</h3>
                            <p>Download your completed logbook as a PDF for submission.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="final-cta">
                <div class="container">
                    <h2>Ready to start logging?</h2>
                    <p>Sign in with your UiTM account and manage your entire internship journey digitally.</p>
                    <?= $this->Html->link(__('Log In Now <i class="fa-solid fa-arrow-right"></i>'), ['controller' => 'Users', 'action' => 'login'], ['escape' => false, 'class' => 'button button-outline']) ?>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="footer-inner">
                <strong>InternLog</strong>
                <span>&copy; 2026 Universiti Teknologi MARA. All rights reserved.</span>
            </div>
        </footer>
    </div>

    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark');
        }
    </script>
</body>
</html>





