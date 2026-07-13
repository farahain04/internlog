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
    <title>Privacy Policy - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?= $this->Html->css('pages/legal') ?>
</head>
<body>
    <main class="legal-page">
        <article class="legal-card">
            <a class="back-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'add']) ?>">Back to Register</a>
            <h1>Privacy Policy</h1>
            <p class="updated">InternLog internship logbook system</p>

            <section>
                <h2>1. Information Collected</h2>
                <p>InternLog stores information such as name, email, role, student ID, company details, internship dates, profile picture, logbook entries, attachments, approvals, comments, evaluations, and notifications.</p>
            </section>

            <section>
                <h2>2. Purpose of Use</h2>
                <p>The information is used to manage internship logbooks, assign interns to staff, review daily activities, approve or request revisions, evaluate intern performance, and generate reports.</p>
            </section>

            <section>
                <h2>3. Access Control</h2>
                <p>Access is controlled by user role. Interns can view their own records, while supervisors, lecturers, and administrators can access records based on their assignment and responsibility.</p>
            </section>

            <section>
                <h2>4. Attachments and Profile Photos</h2>
                <p>Uploaded files and profile photos are used only to support internship records and user identification inside the system.</p>
            </section>

            <section>
                <h2>5. Data Protection</h2>
                <p>Users should keep their account secure and log out after use, especially on shared computers. System data should not be copied, shared, or edited without authorisation.</p>
            </section>
        </article>
    </main>
</body>
</html>
