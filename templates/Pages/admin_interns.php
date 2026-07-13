<?php
/**
 * @var \App\View\AppView $this
 * @var array $interns
 * @var array $assignedInterns
 * @var \Cake\Collection\CollectionInterface|array $lecturers
 * @var \Cake\Collection\CollectionInterface|array $supervisors
 */
$this->disableAutoLayout();
$assignedInterns = $assignedInterns ?? [];
$lecturerOptions = isset($lecturers) && is_object($lecturers) && method_exists($lecturers, 'toArray') ? $lecturers->toArray() : (array)($lecturers ?? []);
$supervisorOptions = isset($supervisors) && is_object($supervisors) && method_exists($supervisors, 'toArray') ? $supervisors->toArray() : (array)($supervisors ?? []);
$currentUser = $this->getRequest()->getAttribute('identity');
$isAdminUser = $currentUser && ($currentUser->role ?? null) === 'admin';
$adminName = $currentUser->name ?? $currentUser->email ?? 'Admin';
$adminEmail = $currentUser->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard'],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook'],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns', 'active' => true],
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
    <title>Admin Interns - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/admin_interns') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-users"></i> Interns</div>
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
                        <h1>Interns</h1>
                        <p><?= $isAdminUser ? count($interns) . ' interns registered' : count($interns) . ' assigned interns' ?></p>
                    </section>

                    <section class="intern-list-section">
                        <?php if (empty($interns)): ?>
                            <div class="empty-card">
                                <i class="fa-solid fa-users"></i>
                                <p><?= $isAdminUser ? 'No interns registered yet.' : 'No interns assigned to your account yet.' ?></p>
                            </div>
                        <?php else: ?>
                            <div class="card-grid">
                                <?php foreach ($interns as $intern): ?>
                                    <article class="intern-card">
                                        <div class="card-head">
                                            <div class="intern-name">
                                                <strong><?= h($intern['name']) ?></strong>
                                                <span><?= h($intern['email']) ?></span>
                                            </div>
                                            <div class="badges">
                                                <span class="badge"><?= h($intern['dateLabel']) ?></span>
                                                <?php if ($intern['assigned'] || !empty($intern['assignedToOther'])): ?>
                                                    <span class="badge mine">Assigned</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="meta">
                                                <div class="meta-row">
                                                    <i class="fa-solid fa-building"></i>
                                                    <span><?= h($intern['company'] ?: 'No company assigned') ?></span>
                                                </div>
                                                <div class="meta-row">
                                                    <i class="fa-regular fa-calendar"></i>
                                                    <span><?= h($intern['dateLabel']) ?></span>
                                                </div>
                                            </div>

                                            <div class="card-foot">
                                                <div class="metrics">
                                                    <div class="metric">
                                                        <strong><?= h((string)$intern['entries']) ?></strong>
                                                        <span>Entries</span>
                                                    </div>
                                                    <div class="metric">
                                                        <strong><?= h(number_format($intern['hours'], 1)) ?>h</strong>
                                                        <span>Hours</span>
                                                    </div>
                                                </div>
                                                <div class="card-actions">
                                                    <a class="report-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'staffReport', $intern['id']]) ?>">
                                                        <i class="fa-solid fa-file-pdf"></i>
                                                        Export PDF
                                                    </a>
                                                    <?php if ($isAdminUser): ?>
                                                        <?= $this->Form->create(null, ['url' => '/admin/interns', 'class' => 'assignment-form staff-assignment-form']) ?>
                                                            <input type="hidden" name="intern_id" value="<?= h((string)$intern['id']) ?>">
                                                            <input type="hidden" name="assignment_action" value="assign_staff">
                                                            <div class="assignment-selects">
                                                                <label>
                                                                    <span>Lecturer</span>
                                                                    <select name="assigned_lecturer_id">
                                                                        <option value="">Not assigned</option>
                                                                        <?php foreach ($lecturerOptions as $id => $name): ?>
                                                                            <option value="<?= h((string)$id) ?>" <?= (int)$intern['assigned_lecturer_id'] === (int)$id ? 'selected' : '' ?>><?= h($name) ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </label>
                                                                <label>
                                                                    <span>Supervisor</span>
                                                                    <select name="assigned_supervisor_id">
                                                                        <option value="">Not assigned</option>
                                                                        <?php foreach ($supervisorOptions as $id => $name): ?>
                                                                            <option value="<?= h((string)$id) ?>" <?= (int)$intern['assigned_supervisor_id'] === (int)$id ? 'selected' : '' ?>><?= h($name) ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </label>
                                                            </div>
                                                            <button class="assign-button assign" type="submit">
                                                                <i class="fa-solid fa-floppy-disk"></i>
                                                                Save
                                                            </button>
                                                        <?= $this->Form->end() ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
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





