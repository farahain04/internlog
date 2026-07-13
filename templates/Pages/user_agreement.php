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
    <title>User Agreement - InternLog</title>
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
            <h1>User Agreement</h1>
            <p class="updated">InternLog internship logbook system</p>

            <section>
                <h2>1. Acceptance of Terms</h2>
                <p>By creating an InternLog account, you agree to use this system for internship logbook, evaluation, supervision, and reporting purposes only.</p>
            </section>

            <section>
                <h2>2. Account Responsibility</h2>
                <p>Users are responsible for keeping their login information secure. Interns, supervisors, lecturers, and administrators must only access records related to their assigned role.</p>
            </section>

            <section>
                <h2>3. Accurate Information</h2>
                <p>Users must provide accurate profile, company, internship, logbook, approval, and evaluation information. False or misleading information may affect internship monitoring and reporting.</p>
            </section>

            <section>
                <h2>4. Acceptable Use</h2>
                <p>The system must not be used to upload harmful files, share unrelated content, access another user's data without permission, or perform actions that disrupt the application.</p>
            </section>

            <section>
                <h2>5. System Records</h2>
                <p>Logbook entries, comments, approvals, revisions, evaluations, notifications, and reports may be stored and reviewed by authorised users for academic and internship management purposes.</p>
            </section>
        </article>
    </main>
</body>
</html>
