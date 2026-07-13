<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var string $companyName
 * @var string $companyAddress
 * @var string $assignedLecturerName
 * @var string $assignedSupervisorName
 */
$this->disableAutoLayout();
$internName = $user->name ?? $user->email ?? 'Intern';
$internEmail = $user->email ?? '';
$internInitial = strtoupper(substr((string)$internName, 0, 1));
$profileZoom = (float)($user->profile_picture_zoom ?? 1);
$profileX = (int)($user->profile_picture_x ?? 50);
$profileY = (int)($user->profile_picture_y ?? 35);
$profileStyle = sprintf('--avatar-scale: %.2f; --avatar-x: %d%%; --avatar-y: %d%%;', $profileZoom, $profileX, $profileY);
$dateValue = function ($value): string {
    if (empty($value)) {
        return '';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('Y-m-d');
    }

    return (string)$value;
};
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/intern/dashboard'],
    ['label' => 'My Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/intern/logbook'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/intern/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/intern/profile', 'active' => true],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?= $this->Html->css('pages/intern_profile') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-user"></i> Profile</div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-dark-toggle aria-label="Toggle dark mode">
                        <i class="fa-regular fa-moon"></i>
                    </button>
                    <div class="topbar-menu">
                        <?= $this->element('notifications_dropdown') ?>
                    </div>
                    <div class="topbar-menu">
                        <?= $this->element('topbar_avatar', ['avatarUser' => $user, 'avatarName' => $internName]) ?>
                        <div class="dropdown" data-menu="profile">
                            <div class="dropdown-head">
                                <strong><?= h($internName) ?></strong>
                                <span><?= h($internEmail) ?></span>
                            </div>
                            <a class="dropdown-link" href="<?= $this->Url->build('/intern/profile') ?>">
                                <i class="fa-regular fa-user"></i> Profile
                            </a>
                            <a class="dropdown-link" href="<?= $this->Url->build('/users/logout') ?>">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main>
                <div class="profile-wrap">
                    <section>
                        <h1>My Profile</h1>
                        <p class="subtitle">Manage your personal and internship information.</p>
                    </section>

                    <?= $this->Form->create($user, [
                        'url' => $this->Url->build('/intern/profile'),
                        'class' => 'profile-form',
                        'type' => 'file',
                        'data-avatar-upload' => true,
                        'data-avatar-upload-url' => $this->Url->build(['controller' => 'Users', 'action' => 'uploadAvatar']),
                    ]) ?>
                        <section class="card">
                            <div class="card-head">
                                <h2 class="card-title"><i class="fa-regular fa-user"></i> Account Information</h2>
                                <p class="card-desc">Your login username cannot be changed.</p>
                            </div>
                            <div class="card-body">
                                <div class="profile-picture-row">
                                    <button class="profile-picture-uploader" type="button" data-profile-trigger>
                                        <span class="profile-picture-preview <?= !empty($user->profile_picture) ? 'has-image' : '' ?>" data-profile-preview-frame>
                                            <?php if (!empty($user->profile_picture)): ?>
                                                <img src="<?= h($this->Url->build('/' . ltrim($user->profile_picture, '/'))) ?>" alt="<?= h($internName) ?>" style="<?= h($profileStyle) ?>" data-profile-preview-image>
                                            <?php else: ?>
                                                <span><?= h($internInitial) ?></span>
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
                                <label class="field-group">
                                    <span class="field-label">Username</span>
                                    <input class="input" type="text" value="<?= h($internEmail) ?>" disabled>
                                </label>
                                <label class="field-group">
                                    <span class="field-label">Full Name *</span>
                                    <input class="input" type="text" name="name" value="<?= h($user->name) ?>" placeholder="e.g. Ahmad bin Ali" required>
                                </label>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-head">
                        <h2 class="card-title"><i class="fa-solid fa-user-tie"></i> Assigned Supervisor</h2>
                                <p class="card-desc">Assigned automatically by admin from the database.</p>
                            </div>
                            <div class="card-body">
                                <div class="field-row">
                                    <label class="field-group">
                                        <span class="field-label">Supervisor Name</span>
                                        <input class="input" type="text" value="<?= h($assignedSupervisorName ?: ($user->supervisor_name ?? 'Not assigned')) ?>" disabled>
                                    </label>
                                    <label class="field-group">
                                        <span class="field-label">Supervisor Phone</span>
                                        <input class="input" type="text" name="supervisor_phone" value="<?= h($user->supervisor_phone ?? '') ?>" placeholder="e.g. 012-3456789">
                                    </label>
                                </div>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-head">
                                <h2 class="card-title"><i class="fa-regular fa-building"></i> Internship Details</h2>
                                <p class="card-desc">Fill in your internship placement information.</p>
                            </div>
                            <div class="card-body">
                                <label class="field-group">
                                    <span class="field-label"><i class="fa-regular fa-id-card"></i> Student ID</span>
                                    <input class="input" type="text" name="student_id" value="<?= h($user->student_id ?? '') ?>" placeholder="e.g. 2022123456">
                                </label>
                                <label class="field-group">
                                    <span class="field-label">Degree Programme</span>
                                    <input class="input" type="text" name="degree_programme" value="<?= h($user->degree_programme ?? '') ?>" placeholder="e.g. Bachelor of Information Systems">
                                </label>
                                <label class="field-group">
                                    <span class="field-label">Semester / Session</span>
                                    <input class="input" type="text" name="semester_session" value="<?= h($user->semester_session ?? '') ?>" placeholder="e.g. 2026/1">
                                </label>
                                <label class="field-group">
                                    <span class="field-label">Company / Organisation</span>
                                    <input class="input" type="text" name="company_name" value="<?= h($companyName) ?>" placeholder="e.g. Petronas Sdn Bhd">
                                </label>
                                <label class="field-group">
                                    <span class="field-label">Company Address</span>
                                    <input class="input" type="text" name="company_address" value="<?= h($companyAddress ?? '') ?>" placeholder="e.g. Kuala Lumpur">
                                </label>
                                <div class="field-row">
                                    <label class="field-group">
                                        <span class="field-label">Department</span>
                                        <input class="input" type="text" name="department_name" value="<?= h($user->department_name ?? '') ?>" placeholder="e.g. IT Department">
                                    </label>
                                    <label class="field-group">
                                        <span class="field-label">Faculty Advisor</span>
                                        <input class="input" type="text" value="<?= h($assignedLecturerName ?: ($user->faculty_advisor_name ?? 'Not assigned')) ?>" disabled>
                                    </label>
                                </div>
                                <div class="field-row">
                                    <label class="field-group">
                                        <span class="field-label"><i class="fa-regular fa-calendar"></i> Start Date</span>
                                        <input class="input" type="date" name="internship_start_date" value="<?= h($dateValue($user->internship_start_date ?? null)) ?>">
                                    </label>
                                    <label class="field-group">
                                        <span class="field-label">End Date</span>
                                        <input class="input" type="date" name="internship_end_date" value="<?= h($dateValue($user->internship_end_date ?? null)) ?>">
                                    </label>
                                </div>
                            </div>
                        </section>

                        <div class="save-row">
                            <button class="primary-button" type="submit">Save Changes</button>
                        </div>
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
                                    <button type="button" class="primary-button" data-photo-save>Crop &amp; Upload</button>
                                </div>
                            </section>
                        </div>
                    <?= $this->Form->end() ?>
                </div>
            </main>
        </div>
    </div>

    <script>
        const body = document.body;
        const darkToggle = document.querySelector('[data-dark-toggle]');
        const storedTheme = localStorage.getItem('uitm-theme');

        if (storedTheme === 'dark') {
            body.classList.add('dark-mode');
            darkToggle?.querySelector('i')?.classList.replace('fa-moon', 'fa-sun');
        }

        darkToggle?.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('uitm-theme', isDark ? 'dark' : 'light');
            const icon = darkToggle.querySelector('i');
            icon?.classList.toggle('fa-moon', !isDark);
            icon?.classList.toggle('fa-sun', isDark);
        });

        document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                const name = button.getAttribute('data-menu-toggle');
                document.querySelectorAll('.dropdown').forEach((dropdown) => {
                    if (dropdown.getAttribute('data-menu') !== name) {
                        dropdown.classList.remove('open');
                    }
                });
                document.querySelector(`[data-menu="${name}"]`)?.classList.toggle('open');
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.dropdown').forEach((dropdown) => dropdown.classList.remove('open'));
        });

    </script>
    <script src="<?= $this->Url->build('/js/avatar_upload.js') ?>?v=<?= h((string)filemtime(WWW_ROOT . 'js' . DS . 'avatar_upload.js')) ?>"></script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





