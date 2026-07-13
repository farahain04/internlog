<?php
/**
 * @var \App\View\AppView $this
 * @var array $interns
 * @var array $dailyLogs
 * @var float $totalHours
 * @var array $entriesThisMonth
 * @var array $activeInterns
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$adminName = $currentUser->name ?? $currentUser->email ?? 'Admin';
$adminEmail = $currentUser->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$adminRole = strtolower((string)($currentUser->role ?? 'admin'));
$dashboardSubtitle = $adminRole === 'admin'
    ? "Overview of all interns' logbook activity."
    : "Overview of your assigned interns' logbook activity.";
$stats = [
    ['label' => 'My Interns', 'value' => count($interns), 'icon' => 'fa-users', 'tone' => 'primary'],
    ['label' => 'Total Log Entries', 'value' => count($dailyLogs), 'icon' => 'fa-clipboard-list', 'tone' => 'green'],
    ['label' => 'Total Hours', 'value' => number_format($totalHours, 0) . 'h', 'icon' => 'fa-clock', 'tone' => 'amber'],
    ['label' => 'Entries This Month', 'value' => count($entriesThisMonth), 'icon' => 'fa-calendar-days', 'tone' => 'rose'],
];
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard', 'active' => true],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook'],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns'],
    ['label' => 'Companies', 'icon' => 'fa-building', 'url' => '/admin/companies'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/admin/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/admin/profile'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/admin_dashboard') ?>
    <?= $this->Html->css('pages/mobile_sidebar') ?>
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="sidebar-brand" href="<?= $this->Url->build('/admin/dashboard') ?>">
                <span class="brand-icon"><i class="fa-regular fa-map"></i></span>
                <span class="brand-title">
                    <strong>InternLog</strong>
                    <span>Admin Portal</span>
                </span>
            </a>

            <nav class="sidebar-nav" aria-label="Admin navigation">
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
                                <strong><?= h($adminName) ?></strong>
                                <span><?= h($adminEmail) ?></span>
                            </div>
                            <?php if ($currentUser): ?>
                                <a class="dropdown-link" href="<?= $this->Url->build('/admin/profile') ?>"><i class="fa-regular fa-user"></i> View Profile</a>
                            <?php endif; ?>
                            <a class="dropdown-link danger" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dashboard-main">
                <div class="dashboard-inner">
                    <section class="page-heading report-heading">
                        <div>
                            <h1>Welcome, <?= h($adminName) ?></h1>
                            <p><?= h($dashboardSubtitle) ?></p>
                        </div>
                    </section>

                    <section class="stats-grid" aria-label="Admin dashboard metrics">
                        <?php foreach ($stats as $stat): ?>
                            <article class="card stat-card">
                                <span class="stat-icon tone-<?= h($stat['tone']) ?>"><i class="fa-solid <?= h($stat['icon']) ?>"></i></span>
                                <div class="stat-value"><?= h((string)$stat['value']) ?></div>
                                <div class="stat-label"><?= h($stat['label']) ?></div>
                            </article>
                        <?php endforeach; ?>
                    </section>

                    <section class="card">
                        <div class="panel-header">
                            <h2>Most Active Interns</h2>
                        </div>

                        <?php if (empty($activeInterns)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-users"></i>
                                <p><?= count($interns) === 0 ? 'No interns assigned yet. Go to Interns to assign.' : 'No entries logged yet by your interns.' ?></p>
                            </div>
                        <?php else: ?>
                            <div class="active-list">
                                <?php foreach ($activeInterns as $index => $intern): ?>
                                    <div class="active-row">
                                        <div class="intern-rank">
                                            <span class="rank">#<?= $index + 1 ?></span>
                                            <span class="intern-name">
                                                <strong><?= h($intern['name']) ?></strong>
                                                <span><?= h((string)$intern['entries']) ?> entries</span>
                                            </span>
                                        </div>
                                        <span class="hours"><?= h(number_format($intern['hours'], 1)) ?>h</span>
                                    </div>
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





