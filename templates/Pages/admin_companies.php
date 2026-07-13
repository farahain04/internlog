<?php
/**
 * @var \App\View\AppView $this
 * @var array $companies
 * @var string $search
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$adminName = $currentUser->name ?? $currentUser->email ?? 'Admin';
$adminEmail = $currentUser->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard'],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook'],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns'],
    ['label' => 'Companies', 'icon' => 'fa-building', 'url' => '/admin/companies', 'active' => true],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/admin/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/admin/profile'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Companies - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/admin_companies') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-building"></i> Companies</div>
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

            <main class="main">
                <div class="main-inner">
                    <section class="page-heading">
                        <h1>Companies</h1>
                        <p>Internship company details for your assigned interns.</p>
                    </section>

                    <section class="card search-card">
                        <?= $this->Form->create(null, ['type' => 'get']) ?>
                        <div class="search-row">
                            <div class="input-wrap">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input name="search" value="<?= h($search) ?>" placeholder="Search by intern name, company, or address...">
                            </div>
                            <?php if ($search !== ''): ?>
                                <a class="clear-button" href="<?= $this->Url->build('/admin/companies') ?>">
                                    <i class="fa-solid fa-xmark"></i>
                                    Clear
                                </a>
                            <?php endif; ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </section>

                    <section class="card table-card">
                        <div class="table-header">
                            <h2><?= count($companies) ?> <?= count($companies) === 1 ? 'Intern' : 'Interns' ?></h2>
                        </div>
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Intern Name</th>
                                        <th>Company Name</th>
                                        <th>Company Address</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($companies)): ?>
                                        <tr class="empty-row">
                                            <td colspan="5">
                                                <i class="fa-regular fa-building"></i>
                                                <p><?= $search !== '' ? 'No interns match your search.' : 'No interns assigned yet.' ?></p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($companies as $index => $company): ?>
                                            <tr>
                                                <td class="mono"><?= h((string)($index + 1)) ?></td>
                                                <td>
                                                    <span class="intern-name">
                                                        <strong><?= h($company['name']) ?></strong>
                                                        <span><?= h($company['email']) ?></span>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if (!empty($company['company'])): ?>
                                                        <?= h($company['company']) ?>
                                                    <?php else: ?>
                                                        <span class="not-set">Not set</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($company['company_address'])): ?>
                                                        <span class="address"><?= h($company['company_address']) ?></span>
                                                    <?php else: ?>
                                                        <span class="not-set">Not set</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($company['company_id'])): ?>
                                                        <a class="action-button" href="<?= $this->Url->build(['controller' => 'Companies', 'action' => 'edit', $company['company_id']]) ?>">
                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                            Edit
                                                        </a>
                                                    <?php else: ?>
                                                        <a class="action-button" href="<?= $this->Url->build(['controller' => 'Companies', 'action' => 'add']) ?>">
                                                            <i class="fa-solid fa-plus"></i>
                                                            Add
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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





