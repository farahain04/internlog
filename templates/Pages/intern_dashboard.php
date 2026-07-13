<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface $currentUser
 * @var array $dailyLogs
 * @var float $totalHours
 * @var array $entriesThisMonth
 * @var array $statusCounts
 * @var string|null $companyName
 * @var array $weeklyActivity
 * @var array $recentLogs
 * @var float $maxWeeklyHours
 */
$this->disableAutoLayout();
$internName = $currentUser->name ?? $currentUser->email ?? 'Intern';
$internEmail = $currentUser->email ?? '';
$internInitial = strtoupper(substr((string)$internName, 0, 1));
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/intern/dashboard', 'active' => true],
    ['label' => 'My Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/intern/logbook'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/intern/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/intern/profile'],
];
$statusMeta = function ($dailyLog): array {
    if ($dailyLog->supervisor_status === 'needs_revision' || $dailyLog->lecturer_status === 'needs_revision') {
        return ['label' => 'Needs Revision', 'icon' => 'fa-triangle-exclamation', 'class' => 'revision'];
    }
    if ($dailyLog->supervisor_status === 'approved' && $dailyLog->lecturer_status === 'approved') {
        return ['label' => 'Approved', 'icon' => 'fa-circle-check', 'class' => 'approved'];
    }

    return ['label' => 'Pending Review', 'icon' => 'fa-clock', 'class' => 'pending'];
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Intern Dashboard - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/intern_dashboard') ?>
    <?= $this->Html->css('pages/mobile_sidebar') ?>
    <style>
        .topbar-title::before { content: none !important; display: none !important; }
        .topbar-title { display: inline-flex !important; align-items: center !important; gap: 10px !important; }
        .nav-item { gap: 12px !important; }
        @media (max-width: 980px) {
            .sidebar { display: flex !important; flex-direction: column !important; }
            .sidebar .sidebar-nav { display: grid !important; grid-template-columns: 1fr !important; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="sidebar-brand" href="<?= $this->Url->build('/intern/dashboard') ?>">
                <span class="brand-icon"><i class="fa-regular fa-map"></i></span>
                <span class="brand-title">
                    <strong>InternLog</strong>
                    <span>Intern Portal</span>
                </span>
            </a>

            <nav class="sidebar-nav" aria-label="Intern navigation">
                <?php foreach ($navItems as $item): ?>
                    <a class="nav-item <?= !empty($item['active']) ? 'active' : '' ?>" href="<?= $this->Url->build($item['url']) ?>">
                        <i class="fa-solid <?= h($item['icon']) ?>"></i>
                        <span><?= h($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="content-shell">
            <header class="topbar">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Open sidebar" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
                <div class="topbar-title"><i class="fa-solid fa-chart-pie"></i> Dashboard</div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fa-regular fa-moon"></i></button>
                    <div class="topbar-menu">
                        <?= $this->element('notifications_dropdown') ?>
                    </div>
                    <div class="topbar-menu">
                        <?= $this->element('topbar_avatar') ?>
                        <div class="dropdown" data-menu="profile">
                            <div class="dropdown-head">
                                <strong><?= h($internName) ?></strong>
                                <span><?= h($internEmail) ?></span>
                            </div>
                            <?php if ($currentUser): ?>
                                <a class="dropdown-link" href="<?= $this->Url->build('/intern/profile') ?>"><i class="fa-regular fa-user"></i> My Profile</a>
                            <?php endif; ?>
                            <a class="dropdown-link danger" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main">
                <div class="dashboard-inner">
                    <section class="heading-row">
                        <div class="page-heading">
                            <h1>Welcome, <?= h($internName) ?></h1>
                            <p><?= $companyName ? 'Interning at ' . h($companyName) : 'Track your internship activities below.' ?></p>
                        </div>
                        <a class="primary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'add']) ?>">
                            <i class="fa-solid fa-plus"></i>
                            New Entry
                        </a>
                    </section>

                    <section class="stats-grid" aria-label="Intern dashboard metrics">
                        <article class="card stat-card">
                            <i class="fa-solid fa-book stat-icon primary"></i>
                            <div class="stat-value"><?= count($dailyLogs) ?></div>
                            <div class="stat-label">Total Entries</div>
                        </article>
                        <article class="card stat-card">
                            <i class="fa-regular fa-clock stat-icon green"></i>
                            <div class="stat-value"><?= h(number_format($totalHours, 1)) ?>h</div>
                            <div class="stat-label">Total Hours Logged</div>
                        </article>
                        <article class="card stat-card">
                            <i class="fa-regular fa-calendar stat-icon cyan"></i>
                            <div class="stat-value"><?= count($entriesThisMonth) ?></div>
                            <div class="stat-label">This Month</div>
                        </article>
                        <article class="card stat-card">
                            <div class="status-lines">
                                <div class="status-line"><i class="fa-solid fa-circle-check" style="color: var(--green);"></i><span>Approved</span><strong><?= h((string)$statusCounts['approved']) ?></strong></div>
                                <div class="status-line"><i class="fa-regular fa-clock"></i><span>Pending</span><strong><?= h((string)$statusCounts['pending']) ?></strong></div>
                                <div class="status-line"><i class="fa-solid fa-triangle-exclamation" style="color: var(--amber);"></i><span>Revision</span><strong><?= h((string)$statusCounts['needs_revision']) ?></strong></div>
                            </div>
                        </article>
                    </section>

                    <section class="card">
                        <div class="section-head">
                            <h2>Weekly Activity - Hours Logged</h2>
                            <p>Last 8 weeks</p>
                        </div>
                        <div class="chart-body">
                            <?php foreach ($weeklyActivity as $week): ?>
                                <?php $height = max(2, ($week['hours'] / $maxWeeklyHours) * 100); ?>
                                <div class="bar-item">
                                    <div class="bar-track">
                                        <div class="bar" style="height: <?= h((string)$height) ?>%;"></div>
                                    </div>
                                    <div class="bar-label"><?= h($week['label']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="card">
                        <div class="entries-head">
                            <h2>Recent Entries</h2>
                            <a class="view-link" href="<?= $this->Url->build('/intern/logbook') ?>">View All</a>
                        </div>
                        <?php if (empty($recentLogs)): ?>
                            <div class="empty-state">
                                <i class="fa-regular fa-book"></i>
                                <p>No entries yet.</p>
                                <a class="primary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'add']) ?>" style="margin-top: 16px;">
                                    <i class="fa-solid fa-plus"></i>
                                    Create Your First Entry
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="entries-list">
                                <?php foreach ($recentLogs as $dailyLog): ?>
                                    <?php $meta = $statusMeta($dailyLog); ?>
                                    <article class="entry-row">
                                        <div>
                                            <p class="entry-title"><?= h($dailyLog->task_description) ?></p>
                                            <div class="entry-date"><?= h($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') ?></div>
                                        </div>
                                        <div class="entry-meta">
                                            <span class="status <?= h($meta['class']) ?>">
                                                <i class="fa-solid <?= h($meta['icon']) ?>"></i>
                                                <?= h($meta['label']) ?>
                                            </span>
                                            <span class="hours-pill"><?= h((string)$dailyLog->hours_worked) ?>h</span>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </main>
        </div>
    </div>

    <script>
        (function () {
            var body = document.body;
            var themeButton = document.querySelector('[data-theme-toggle]');
            var savedTheme = localStorage.getItem('admin-theme');

            function setTheme(theme) {
                var isDark = theme === 'dark';
                body.classList.toggle('dark-theme', isDark);
                if (themeButton) {
                    themeButton.classList.toggle('active', isDark);
                    themeButton.innerHTML = isDark ? '<i class="fa-regular fa-sun"></i>' : '<i class="fa-regular fa-moon"></i>';
                }
                localStorage.setItem('admin-theme', theme);
            }

            setTheme(savedTheme === 'dark' ? 'dark' : 'light');

            if (themeButton) {
                themeButton.addEventListener('click', function () {
                    setTheme(body.classList.contains('dark-theme') ? 'light' : 'dark');
                });
            }

            document.querySelectorAll('[data-menu-toggle]').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    var menuName = button.getAttribute('data-menu-toggle');
                    var menu = document.querySelector('[data-menu="' + menuName + '"]');
                    var isOpen = menu && menu.classList.contains('open');
                    document.querySelectorAll('.dropdown.open').forEach(function (openMenu) {
                        openMenu.classList.remove('open');
                    });
                    document.querySelectorAll('[data-menu-toggle]').forEach(function (toggle) {
                        toggle.classList.remove('active');
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                    if (menu && !isOpen) {
                        menu.classList.add('open');
                        button.classList.add('active');
                        button.setAttribute('aria-expanded', 'true');
                    }
                    event.stopPropagation();
                });
            });

            document.addEventListener('click', function () {
                document.querySelectorAll('.dropdown.open').forEach(function (menu) {
                    menu.classList.remove('open');
                });
                document.querySelectorAll('[data-menu-toggle]').forEach(function (button) {
                    button.classList.remove('active');
                    button.setAttribute('aria-expanded', 'false');
                });
            });
        }());
    </script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





