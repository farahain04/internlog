<?php
/**
 * @var \App\View\AppView $this
 * @var array $interns
 * @var array $dailyLogs
 * @var int $pendingCount
 * @var array $filters
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$adminName = $currentUser->name ?? $currentUser->email ?? 'Admin';
$adminEmail = $currentUser->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$currentRole = $currentUser->role ?? '';
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard'],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook', 'active' => true],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns'],
    ['label' => 'Companies', 'icon' => 'fa-building', 'url' => '/admin/companies'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/admin/evaluation'],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/admin/profile'],
];
$headers = ['#', 'User', 'Company', 'Log Date', 'Time', 'Week', 'Hours', 'Supervisor', 'Lecturer', 'Status', 'Created', 'Modified', 'Actions'];
$statusMeta = function (?string $status): array {
    return match ($status) {
        'approved' => ['label' => 'Approved', 'class' => 'approved', 'icon' => 'fa-check'],
        'needs_revision' => ['label' => 'Needs Revision', 'class' => 'revision', 'icon' => 'fa-triangle-exclamation'],
        default => ['label' => 'Pending Review', 'class' => 'pending', 'icon' => 'fa-clock'],
    };
};
$overallStatus = function ($dailyLog) {
    if ($dailyLog->supervisor_status === 'needs_revision' || $dailyLog->lecturer_status === 'needs_revision') {
        return 'needs_revision';
    }
    if ($dailyLog->supervisor_status === 'approved' && $dailyLog->lecturer_status === 'approved') {
        return 'approved';
    }

    return 'pending';
};
$shortId = function ($value): string {
    return strtoupper(substr((string)$value, 0, 8));
};
$canReview = function (string $reviewer) use ($currentRole): bool {
    return $currentRole === 'admin' || $currentRole === $reviewer;
};
$formatTime = function ($value): string {
    if (empty($value)) {
        return '-';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('H:i');
    }

    return substr((string)$value, 0, 5);
};
$timeRange = function ($dailyLog) use ($formatTime): string {
    $start = $formatTime($dailyLog->start_time ?? null);
    $end = $formatTime($dailyLog->end_time ?? null);
    if ($start !== '-' && $end !== '-') {
        return $start . '-' . $end;
    }
    if ($start !== '-') {
        return $start;
    }
    if ($end !== '-') {
        return $end;
    }

    return '-';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Logbook - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/admin_logbook') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-clipboard-list"></i> Logbook</div>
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
                    <section class="heading-row">
                        <div class="page-heading">
                            <h1>Logbook Reports</h1>
                            <p>View and review all intern logbook entries.</p>
                        </div>
                        <div class="heading-actions">
                            <a class="report-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'staffSummaryPreview']) ?>" target="_blank" rel="noopener"><i class="fa-regular fa-eye"></i> Preview Report</a>
                            <a class="report-button primary" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'staffSummaryReport']) ?>"><i class="fa-regular fa-file-pdf"></i> Export PDF</a>
                            <?php if ($pendingCount > 0): ?>
                                <a class="pending-button" href="<?= $this->Url->build('/admin/logbook?status=pending') ?>">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <?= h((string)$pendingCount) ?> pending review
                                </a>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="card filter-card">
                        <?= $this->Form->create(null, ['type' => 'get']) ?>
                        <div class="filter-grid">
                            <div class="field">
                                <label for="search">Search</label>
                                <div class="input-wrap">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input id="search" name="search" value="<?= h($filters['search']) ?>" placeholder="Search task or intern name...">
                                </div>
                            </div>
                            <div class="field">
                                <label for="intern-id">Intern</label>
                                <select id="intern-id" name="intern_id">
                                    <option value="all">All Interns</option>
                                    <?php foreach ($interns as $intern): ?>
                                        <option value="<?= h((string)$intern->id) ?>" <?= (string)$filters['internId'] === (string)$intern->id ? 'selected' : '' ?>>
                                            <?= h($intern->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="status">Overall Status</label>
                                <select id="status" name="status">
                                    <?php foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'needs_revision' => 'Needs Revision'] as $value => $label): ?>
                                        <option value="<?= h($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= h($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="date-from">From</label>
                                <input id="date-from" type="date" name="date_from" value="<?= h($filters['dateFrom']) ?>">
                            </div>
                            <div class="field">
                                <label for="date-to">To</label>
                                <input id="date-to" type="date" name="date_to" value="<?= h($filters['dateTo']) ?>">
                            </div>
                            <div class="field">
                                <button class="clear-button" type="submit">
                                    <i class="fa-solid fa-filter"></i>
                                    Apply
                                </button>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                    </section>

                    <section class="card table-card">
                        <div class="table-header">
                            <h2><?= count($dailyLogs) ?> <?= count($dailyLogs) === 1 ? 'Entry' : 'Entries' ?></h2>
                        </div>
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <?php foreach ($headers as $header): ?>
                                            <th><?= h($header) ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($dailyLogs)): ?>
                                        <tr class="empty-row">
                                            <td colspan="<?= count($headers) ?>">
                                                <i class="fa-regular fa-clipboard"></i>
                                                <p>No logbook entries match your filters.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($dailyLogs as $dailyLog): ?>
                                            <?php
                                            $supervisor = $statusMeta($dailyLog->supervisor_status);
                                            $lecturer = $statusMeta($dailyLog->lecturer_status);
                                            $overall = $statusMeta($overallStatus($dailyLog));
                                            ?>
                                            <tr>
                                                <td class="mono"><?= h($shortId($dailyLog->id)) ?></td>
                                                <td><?= h($dailyLog->user->name ?? '-') ?></td>
                                                <td class="muted"><?= h($dailyLog->company->company_name ?? '-') ?></td>
                                                <td class="muted"><?= h($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') ?></td>
                                                <td class="muted"><?= h($timeRange($dailyLog)) ?></td>
                                                <td><?= h((string)($dailyLog->week_number ?? '-')) ?></td>
                                                <td><strong><?= h((string)$dailyLog->hours_worked) ?>h</strong></td>
                                                <td>
                                                    <span class="status <?= h($supervisor['class']) ?>"><i class="fa-solid <?= h($supervisor['icon']) ?>"></i><?= h($supervisor['label']) ?></span>
                                                    <?php if ($canReview('supervisor') && $dailyLog->supervisor_status !== 'approved'): ?>
                                                        <span class="review-actions">
                                                            <button class="review-button" type="button"
                                                                data-review-open
                                                                data-reviewer="supervisor"
                                                                data-decision="approved"
                                                                data-id="<?= h((string)$dailyLog->id) ?>"
                                                                data-task="<?= h($dailyLog->task_description ?? '-') ?>"
                                                                data-meta="<?= h(($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') . ' - ' . (string)$dailyLog->hours_worked . 'h - Week ' . (string)($dailyLog->week_number ?? '-')) ?>"
                                                                data-intern="<?= h($dailyLog->user->name ?? '-') ?>">&#10003; Approve</button>
                                                            <button class="review-button revise" type="button"
                                                                data-review-open
                                                                data-reviewer="supervisor"
                                                                data-decision="needs_revision"
                                                                data-id="<?= h((string)$dailyLog->id) ?>"
                                                                data-task="<?= h($dailyLog->task_description ?? '-') ?>"
                                                                data-meta="<?= h(($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') . ' - ' . (string)$dailyLog->hours_worked . 'h - Week ' . (string)($dailyLog->week_number ?? '-')) ?>"
                                                                data-intern="<?= h($dailyLog->user->name ?? '-') ?>">&#9888; Revise</button>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="status <?= h($lecturer['class']) ?>"><i class="fa-solid <?= h($lecturer['icon']) ?>"></i><?= h($lecturer['label']) ?></span>
                                                    <?php if ($canReview('lecturer') && $dailyLog->lecturer_status !== 'approved'): ?>
                                                        <span class="review-actions">
                                                            <button class="review-button" type="button"
                                                                data-review-open
                                                                data-reviewer="lecturer"
                                                                data-decision="approved"
                                                                data-id="<?= h((string)$dailyLog->id) ?>"
                                                                data-task="<?= h($dailyLog->task_description ?? '-') ?>"
                                                                data-meta="<?= h(($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') . ' - ' . (string)$dailyLog->hours_worked . 'h - Week ' . (string)($dailyLog->week_number ?? '-')) ?>"
                                                                data-intern="<?= h($dailyLog->user->name ?? '-') ?>">&#10003; Approve</button>
                                                            <button class="review-button revise" type="button"
                                                                data-review-open
                                                                data-reviewer="lecturer"
                                                                data-decision="needs_revision"
                                                                data-id="<?= h((string)$dailyLog->id) ?>"
                                                                data-task="<?= h($dailyLog->task_description ?? '-') ?>"
                                                                data-meta="<?= h(($dailyLog->log_date ? $dailyLog->log_date->format('d M Y') : '-') . ' - ' . (string)$dailyLog->hours_worked . 'h - Week ' . (string)($dailyLog->week_number ?? '-')) ?>"
                                                                data-intern="<?= h($dailyLog->user->name ?? '-') ?>">&#9888; Revise</button>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><span class="status <?= h($overall['class']) ?>"><i class="fa-solid <?= h($overall['icon']) ?>"></i><?= h($overall['label']) ?></span></td>
                                                <td class="muted"><?= h($dailyLog->created_at ? $dailyLog->created_at->format('d M Y') : '-') ?></td>
                                                <td class="muted"><?= h($dailyLog->modified_at ? $dailyLog->modified_at->format('d M Y') : '-') ?></td>
                                                <td>
                                                    <span class="actions">
                                                        <a class="action-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'view', $dailyLog->id]) ?>" title="View details">
                                                            <i class="fa-regular fa-eye"></i>
                                                        </a>
                                                        <a class="action-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'edit', $dailyLog->id]) ?>" title="Edit">
                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                        </a>
                                                    </span>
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
    <div class="modal-backdrop" data-review-modal aria-hidden="true">
        <article class="review-modal" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
            <?= $this->Form->create(null, [
                'id' => 'review-form',
                'url' => ['controller' => 'DailyLogs', 'action' => 'review', 0],
                'data-action-template' => $this->Url->build(['controller' => 'DailyLogs', 'action' => 'review', '__ID__']),
            ]) ?>
                <div class="modal-head">
                    <h2 class="modal-title" id="review-modal-title">Approve Entry</h2>
                    <button class="modal-close" type="button" data-review-close aria-label="Close review dialog">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="entry-summary">
                        <strong data-review-task>-</strong>
                        <span data-review-meta>-</span>
                        <span data-review-intern>-</span>
                    </div>

                    <input type="hidden" name="reviewer" data-review-field="reviewer">
                    <input type="hidden" name="decision" data-review-field="decision">

                    <label class="review-label" for="review-comment" data-review-comment-label>Comment</label>
                    <textarea class="review-textarea" id="review-comment" name="comment" data-review-field="comment" placeholder="Feedback for the intern..."></textarea>

                    <div class="modal-actions">
                        <button class="modal-button" type="button" data-review-close>Cancel</button>
                        <button class="modal-button primary" type="submit" data-review-submit>Approve</button>
                    </div>
                </div>
            <?= $this->Form->end() ?>
        </article>
    </div>
    <script>
        (function () {
            var body = document.body;
            var themeButton = document.querySelector('[data-theme-toggle]');
            var savedTheme = 'light';

            try {
                savedTheme = localStorage.getItem('admin-theme') || 'light';
            } catch (error) {
                savedTheme = 'light';
            }

            function setTheme(theme) {
                var isDark = theme === 'dark';
                body.classList.toggle('dark-theme', isDark);
                if (themeButton) {
                    themeButton.classList.toggle('active', isDark);
                    themeButton.innerHTML = isDark ? '<i class="fa-regular fa-sun"></i>' : '<i class="fa-regular fa-moon"></i>';
                }
                try {
                    localStorage.setItem('admin-theme', theme);
                } catch (error) {
                    return;
                }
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

            var reviewModal = document.querySelector('[data-review-modal]');
            var reviewForm = document.querySelector('#review-form');
            var reviewTitle = document.querySelector('#review-modal-title');
            var reviewComment = document.querySelector('[data-review-field="comment"]');
            var reviewSubmit = document.querySelector('[data-review-submit]');
            var reviewCommentLabel = document.querySelector('[data-review-comment-label]');
            var reviewTask = document.querySelector('[data-review-task]');
            var reviewMeta = document.querySelector('[data-review-meta]');
            var reviewIntern = document.querySelector('[data-review-intern]');
            var reviewReviewerField = document.querySelector('[data-review-field="reviewer"]');
            var reviewDecisionField = document.querySelector('[data-review-field="decision"]');
            var reviewTemplate = reviewForm ? reviewForm.getAttribute('data-action-template') : '';

            function closeReviewModal() {
                if (!reviewModal) {
                    return;
                }
                reviewModal.classList.remove('open');
                reviewModal.setAttribute('aria-hidden', 'true');
            }

            document.addEventListener('click', function (event) {
                var button = event.target && event.target.closest ? event.target.closest('[data-review-open]') : null;
                if (!button) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();

                if (!reviewModal || !reviewForm) {
                    return;
                }

                var id = button.getAttribute('data-id') || '';
                var reviewer = button.getAttribute('data-reviewer') || '';
                var decision = button.getAttribute('data-decision') || '';
                var isRevision = decision === 'needs_revision';
                var reviewerLabel = reviewer === 'lecturer' ? 'Lecturer' : 'Supervisor';

                if (reviewTemplate) {
                    reviewForm.action = reviewTemplate.replace('__ID__', id);
                }
                if (reviewReviewerField) {
                    reviewReviewerField.value = reviewer;
                }
                if (reviewDecisionField) {
                    reviewDecisionField.value = decision;
                }
                if (reviewTask) {
                    reviewTask.textContent = button.getAttribute('data-task') || '-';
                }
                if (reviewMeta) {
                    reviewMeta.textContent = button.getAttribute('data-meta') || '-';
                }
                if (reviewIntern) {
                    reviewIntern.textContent = button.getAttribute('data-intern') || '-';
                }

                if (reviewTitle) {
                    reviewTitle.innerHTML = (isRevision ? '<i class="fa-solid fa-triangle-exclamation"></i>Request Revision ' : '<i class="fa-solid fa-check"></i>Approve Entry ') + '<small>(' + reviewerLabel + ')</small>';
                    reviewTitle.classList.toggle('revise', isRevision);
                }
                if (reviewComment) {
                    reviewComment.value = '';
                    reviewComment.required = isRevision;
                    reviewComment.placeholder = isRevision ? 'Explain what needs to be corrected...' : 'Feedback for the intern...';
                }
                if (reviewCommentLabel) {
                    reviewCommentLabel.textContent = isRevision ? 'Revision Note (required)' : 'Comment';
                }
                if (reviewSubmit) {
                    reviewSubmit.textContent = isRevision ? 'Request Revision' : 'Approve';
                    reviewSubmit.classList.toggle('revise', isRevision);
                }

                reviewModal.classList.add('open');
                reviewModal.setAttribute('aria-hidden', 'false');
                if (reviewComment) {
                    reviewComment.focus();
                }
            });

            document.querySelectorAll('[data-review-close]').forEach(function (button) {
                button.addEventListener('click', closeReviewModal);
            });

            if (reviewModal) {
                reviewModal.addEventListener('click', function (event) {
                    if (event.target === reviewModal) {
                        closeReviewModal();
                    }
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeReviewModal();
                }
            });
        }());
    </script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





