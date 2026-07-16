<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$adminName = $user->name ?? $user->email ?? 'Admin';
$adminEmail = $user->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$adminRole = (string)($user->role ?? $currentUser->role ?? 'admin');
$isSupervisor = $adminRole === 'supervisor';
$companyName = $user->company->company_name ?? '';
$profileZoom = (float)($user->profile_picture_zoom ?? 1);
$profileX = (int)($user->profile_picture_x ?? 50);
$profileY = (int)($user->profile_picture_y ?? 35);
$profileStyle = sprintf('--avatar-scale: %.2f; --avatar-x: %d%%; --avatar-y: %d%%;', $profileZoom, $profileX, $profileY);
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard'],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook'],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns'],
    ['label' => 'Companies', 'icon' => 'fa-building', 'url' => '/admin/companies'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/admin/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/admin/profile', 'active' => true],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Profile - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/admin_profile') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-user"></i> Profile</div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fa-regular fa-moon"></i></button>
                    <div class="topbar-menu">
                        <?= $this->element('notifications_dropdown') ?>
                    </div>
                    <div class="topbar-menu">
                        <?= $this->element('topbar_avatar', ['avatarUser' => $user, 'avatarName' => $adminName]) ?>
                        <div class="dropdown" data-menu="profile">
                            <div class="dropdown-head">
                                <strong><?= h($adminName) ?></strong>
                                <span><?= h($adminEmail) ?></span>
                            </div>
                            <a class="dropdown-link" href="<?= $this->Url->build('/admin/profile') ?>"><i class="fa-regular fa-user"></i> View Profile</a>
                            <a class="dropdown-link danger" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main">
                <div class="main-inner">
                    <section class="page-heading">
                        <h1>My Profile</h1>
                        <p>Manage your account information.</p>
                    </section>

                    <?= $this->Flash->render() ?>

                    <?= $this->Form->create($user, [
                        'type' => 'file',
                        'data-avatar-upload' => true,
                        'data-avatar-upload-url' => $this->Url->build(['controller' => 'Users', 'action' => 'uploadAvatar']),
                    ]) ?>
                    <section class="card">
                        <div class="card-head">
                            <h2 class="card-title"><i class="fa-regular fa-user"></i> Account Information</h2>
                            <p class="card-subtitle">Your login email cannot be changed.</p>
                        </div>
                        <div class="card-body">
                            <div class="profile-picture-row">
                                <button class="profile-picture-uploader" type="button" data-profile-trigger>
                                    <span class="profile-picture-preview <?= !empty($user->profile_picture) ? 'has-image' : '' ?>" data-profile-preview-frame>
                                        <?php if (!empty($user->profile_picture)): ?>
                                            <img src="<?= h($this->Url->build('/' . ltrim($user->profile_picture, '/'))) ?>" alt="<?= h($adminName) ?>" style="<?= h($profileStyle) ?>" data-profile-preview-image>
                                        <?php else: ?>
                                            <span><?= h($adminInitial) ?></span>
                                        <?php endif; ?>
                                    </span>
                                </button>
                                <div class="profile-picture-copy">Click photo to change</div>
                                <div class="profile-picture-note">JPEG, PNG, WEBP</div>
                                <?php if (!empty($user->profile_picture)): ?>
                                    <button class="remove-photo-button" type="submit" name="remove_profile_picture" value="1" formnovalidate>
                                        <i class="fa-regular fa-trash-can"></i>
                                        <span>Remove photo</span>
                                    </button>
                                <?php endif; ?>
                                <input class="profile-picture-file" type="file" accept="image/jpeg,image/png,image/webp,image/gif,image/avif" data-profile-file>
                            </div>
                            <div class="field">
                                <label>Email</label>
                                <input type="email" value="<?= h($user->email) ?>" disabled>
                            </div>
                            <div class="field">
                                <label>Role</label>
                                <input type="text" value="<?= h(ucfirst($adminRole)) ?>" disabled>
                            </div>
                            <div class="field">
                                <label for="admin-fullname">Full Name *</label>
                                <input id="admin-fullname" name="name" value="<?= h($user->name) ?>" placeholder="e.g. Dr. Siti binti Ahmad" required>
                            </div>
                        </div>
                    </section>

                    <?php if ($isSupervisor): ?>
                        <section class="card">
                            <div class="card-head">
                                <h2 class="card-title"><i class="fa-regular fa-building"></i> Company</h2>
                                <p class="card-subtitle">The company connected to your supervisor account.</p>
                            </div>
                            <div class="card-body">
                                <div class="field">
                                    <label for="company-name">Company Name</label>
                                    <input id="company-name" name="company_name" value="<?= h($companyName) ?>" placeholder="e.g. Petronas Sdn Bhd">
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>

                        <section class="card">
                            <div class="card-head">
                                <h2 class="card-title"><i class="fa-regular fa-building"></i> Department</h2>
                                <p class="card-subtitle"><?= $isSupervisor ? 'Your company department or faculty information.' : 'Your faculty or department at UiTM.' ?></p>
                            </div>
                            <div class="card-body">
                                <div class="field">
                                    <label for="department">Department / Faculty</label>
                                    <input id="department" name="department_name" value="<?= h($user->department_name ?? '') ?>" placeholder="<?= $isSupervisor ? 'e.g. Human Resource Department' : 'e.g. Faculty of Computer and Mathematical Sciences' ?>">
                                </div>
                            </div>
                        </section>

                    <?= $this->Form->button(__('Save Changes'), ['class' => 'submit-button']) ?>
                    <div class="photo-modal" data-photo-modal aria-hidden="true">
                        <div class="photo-modal-backdrop" data-photo-cancel></div>
                        <section class="photo-modal-card" role="dialog" aria-modal="true" aria-labelledby="photo-modal-title">
                            <div class="photo-modal-head">
                                <h2 id="photo-modal-title">Adjust Profile Picture</h2>
                                <button type="button" class="photo-modal-close" data-photo-cancel aria-label="Close">&times;</button>
                            </div>
                            <div class="photo-stage">
                                <div class="photo-stage-inner" data-photo-stage-inner>
                                    <img alt="Profile picture preview" data-photo-modal-image>
                                    <div class="photo-crop-circle" data-photo-crop>
                                        <span class="crop-handle crop-handle-nw" data-handle="nw"></span>
                                        <span class="crop-handle crop-handle-ne" data-handle="ne"></span>
                                        <span class="crop-handle crop-handle-sw" data-handle="sw"></span>
                                        <span class="crop-handle crop-handle-se" data-handle="se"></span>
                                    </div>
                                </div>
                            </div>
                            <p class="photo-modal-help">Drag the circle to reposition · drag edges to resize</p>
                            <div class="photo-modal-actions">
                                <button type="button" class="button-light" data-photo-cancel>Cancel</button>
                                <button type="button" class="submit-button" data-photo-save>Crop &amp; Upload</button>
                            </div>
                        </section>
                    </div>
                    <?= $this->Form->end() ?>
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
    <script src="<?= $this->Url->build('/js/avatar_upload.js') ?>?v=<?= h((string)filemtime(WWW_ROOT . 'js' . DS . 'avatar_upload.js')) ?>"></script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>







