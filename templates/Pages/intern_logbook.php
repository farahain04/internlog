<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface $currentUser
 * @var array $dailyLogs
 * @var array $companies
 * @var int|null $defaultCompanyId
 * @var string|null $profileCompanyName
 * @var string $search
 * @var string $sort
 * @var string $dateFrom
 * @var string $dateTo
 * @var float $totalHours
 * @var array $statusCounts
 */
$this->disableAutoLayout();
$internName = $currentUser->name ?? $currentUser->email ?? 'Intern';
$internEmail = $currentUser->email ?? '';
$internInitial = strtoupper(substr((string)$internName, 0, 1));
$profileCompanyName = $profileCompanyName ?? null;
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/intern/dashboard'],
    ['label' => 'My Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/intern/logbook', 'active' => true],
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
$reviewerMeta = function (?string $status): array {
    if ($status === 'approved') {
        return ['label' => 'Approved', 'class' => 'approved'];
    }
    if ($status === 'needs_revision') {
        return ['label' => 'Revision', 'class' => 'revision'];
    }

    return ['label' => 'Pending', 'class' => 'pending'];
};
$timeInputValue = function ($value): string {
    if (empty($value)) {
        return '';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('H:i');
    }

    return substr((string)$value, 0, 5);
};
$timeDisplayValue = function ($value): string {
    if (empty($value)) {
        return '-';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('g:i A');
    }

    $parts = explode(':', (string)$value);
    if (count($parts) >= 2) {
        $hour = (int)$parts[0];
        $minute = (int)$parts[1];
        $period = $hour >= 12 ? 'PM' : 'AM';
        $hour = $hour % 12;
        $hour = $hour === 0 ? 12 : $hour;

        return sprintf('%d:%02d %s', $hour, $minute, $period);
    }

    return (string)$value;
};
$timeRangeValue = function ($start, $end) use ($timeDisplayValue): string {
    $startText = $timeDisplayValue($start);
    $endText = $timeDisplayValue($end);
    if ($startText !== '-' && $endText !== '-') {
        return $startText . ' - ' . $endText;
    }
    if ($startText !== '-') {
        return $startText;
    }
    if ($endText !== '-') {
        return $endText;
    }

    return '-';
};
$entryPayloads = [];
foreach ($dailyLogs as $dailyLog) {
    $meta = $statusMeta($dailyLog);
    $timeRange = $timeRangeValue($dailyLog->start_time ?? null, $dailyLog->end_time ?? null);
    $entryPayloads[(string)$dailyLog->id] = [
        'date' => !empty($dailyLog->log_date) ? $dailyLog->log_date->format('d M Y') : '-',
        'logDate' => !empty($dailyLog->log_date) ? $dailyLog->log_date->format('Y-m-d') : '',
        'time' => $timeRange,
        'startTime' => $timeInputValue($dailyLog->start_time ?? null),
        'endTime' => $timeInputValue($dailyLog->end_time ?? null),
        'week' => !empty($dailyLog->week_number) ? 'Week ' . $dailyLog->week_number : '-',
        'weekNumber' => $dailyLog->week_number ?: 1,
        'hours' => number_format((float)$dailyLog->hours_worked, 1) . 'h',
        'hoursWorked' => (string)$dailyLog->hours_worked,
        'status' => $meta['label'],
        'statusClass' => $meta['class'],
        'company' => $dailyLog->company->company_name ?? $profileCompanyName ?? '-',
        'companyId' => $dailyLog->company_id ?: $defaultCompanyId,
        'task' => $dailyLog->task_description ?: '-',
        'activity' => $dailyLog->activity_details ?: '-',
        'supervisor' => $dailyLog->supervisor_status ?: 'pending',
        'lecturer' => $dailyLog->lecturer_status ?: 'pending',
        'supervisorComment' => $dailyLog->supervisor_comment ?: '-',
        'lecturerComment' => $dailyLog->lecturer_comment ?: '-',
        'created' => !empty($dailyLog->created_at) ? $dailyLog->created_at->format('d M Y, g:i A') : '-',
        'modified' => !empty($dailyLog->modified_at) ? $dailyLog->modified_at->format('d M Y, g:i A') : '-',
        'editUrl' => $this->Url->build(['controller' => 'DailyLogs', 'action' => 'edit', $dailyLog->id]),
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Logbook - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/intern_logbook') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-clipboard-list"></i> My Logbook</div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-dark-toggle aria-label="Toggle dark mode">
                        <i class="fa-regular fa-moon"></i>
                    </button>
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
                <section class="page-head">
                    <div>
                        <h1>My Logbook</h1>
                        <p class="subtitle"><?= count($dailyLogs) ?> entries recorded</p>
                    </div>
                    <div class="page-actions">
                        <a class="secondary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'preview']) ?>" target="_blank" rel="noopener">
                            <i class="fa-regular fa-eye"></i>
                            Preview PDF
                        </a>
                        <a class="secondary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'report']) ?>">
                            <i class="fa-regular fa-file-pdf"></i>
                            Export PDF
                        </a>
                        <a class="primary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'add']) ?>">
                            <i class="fa-solid fa-plus"></i>
                            New Entry
                        </a>
                    </div>
                </section>

                <section class="toolbar-card" aria-label="Logbook filters">
                    <form class="toolbar-form" method="get" action="<?= $this->Url->build('/intern/logbook') ?>">
                        <div class="filter-field">
                            <label for="logbook-search">Search</label>
                            <div class="search-wrap">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input id="logbook-search" class="form-input" type="search" name="search" value="<?= h($search) ?>" placeholder="Search task or activity...">
                            </div>
                        </div>
                        <div class="filter-field">
                            <label for="date-from">From</label>
                            <input id="date-from" class="form-input" type="date" name="date_from" value="<?= h($dateFrom) ?>" onchange="this.form.submit()">
                        </div>
                        <div class="filter-field">
                            <label for="date-to">To</label>
                            <input id="date-to" class="form-input" type="date" name="date_to" value="<?= h($dateTo) ?>" onchange="this.form.submit()">
                        </div>
                    </form>
                </section>

                <section class="table-card" aria-label="Logbook entries">
                    <div class="table-head">
                        <strong>All Entries</strong>
                    </div>

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Company</th>
                                    <th>Log Date</th>
                                    <th>Time</th>
                                    <th>Week</th>
                                    <th>Hours</th>
                                    <th>Supervisor</th>
                                    <th>Lecturer</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Modified</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($dailyLogs) === 0): ?>
                                    <tr>
                                        <td colspan="13">
                                            <div class="empty-state">
                                                <i class="fa-regular fa-book-open"></i>
                                                <h2>No logbook entries yet.</h2>
                                                <a class="primary-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'add']) ?>">
                                                    <i class="fa-solid fa-plus"></i>
                                                    Create First Entry
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($dailyLogs as $index => $dailyLog): ?>
                                        <?php
                                        $overall = $statusMeta($dailyLog);
                                        $supervisor = $reviewerMeta($dailyLog->supervisor_status);
                                        $lecturer = $reviewerMeta($dailyLog->lecturer_status);
                                        $isApproved = $overall['class'] === 'approved';
                                        ?>
                                        <tr>
                                            <td class="number-cell">#<?= h((string)($index + 1)) ?></td>
                                            <td><?= h($internName) ?></td>
                                            <td><?= h($dailyLog->company->company_name ?? $profileCompanyName ?? '-') ?></td>
                                            <td><?= h(!empty($dailyLog->log_date) ? $dailyLog->log_date->format('d M Y') : '-') ?></td>
                                            <td><?= h($timeRangeValue($dailyLog->start_time ?? null, $dailyLog->end_time ?? null)) ?></td>
                                            <td><?= h(!empty($dailyLog->week_number) ? 'Week ' . $dailyLog->week_number : '-') ?></td>
                                            <td><strong><?= h(number_format((float)$dailyLog->hours_worked, 1)) ?>h</strong></td>
                                            <td><span class="badge <?= h($supervisor['class']) ?>"><?= h($supervisor['label']) ?></span></td>
                                            <td><span class="badge <?= h($lecturer['class']) ?>"><?= h($lecturer['label']) ?></span></td>
                                            <td>
                                                <span class="badge <?= h($overall['class']) ?>">
                                                    <i class="fa-solid <?= h($overall['icon']) ?>"></i>
                                                    <?= h($overall['label']) ?>
                                                </span>
                                            </td>
                                            <td><?= h(!empty($dailyLog->created_at) ? $dailyLog->created_at->format('d M Y') : '-') ?></td>
                                            <td><?= h(!empty($dailyLog->modified_at) ? $dailyLog->modified_at->format('d M Y') : '-') ?></td>
                                            <td>
                                                <span class="row-actions">
                                                    <a class="action-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'view', $dailyLog->id]) ?>" title="View details">
                                                        <i class="fa-regular fa-eye"></i>
                                                    </a>
                                                    <?php if (!$isApproved): ?>
                                                        <a class="action-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'edit', $dailyLog->id]) ?>" title="Edit entry">
                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                        </a>
                                                        <span class="postlink-wrap">
                                                            <?= $this->Form->postLink(
                                                                '<i class="fa-regular fa-trash-can"></i>',
                                                                ['controller' => 'DailyLogs', 'action' => 'delete', $dailyLog->id],
                                                                ['escape' => false, 'class' => 'action-button', 'title' => 'Delete entry', 'confirm' => __('Delete this logbook entry?')]
                                                            ) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <div class="modal-backdrop" data-entry-form-modal aria-hidden="true">
        <article class="modal-card entry-modal-card" role="dialog" aria-modal="true" aria-labelledby="entry-form-title">
            <?= $this->Form->create(null, [
                'url' => ['controller' => 'DailyLogs', 'action' => 'add'],
                'type' => 'file',
                'class' => 'entry-form',
                'id' => 'entry-form',
                'data-add-url' => $this->Url->build(['controller' => 'DailyLogs', 'action' => 'add']),
                'data-edit-template' => $this->Url->build(['controller' => 'DailyLogs', 'action' => 'edit', '__ID__']),
            ]) ?>
                <div class="modal-head">
                    <h2 id="entry-form-title">New Logbook Entry</h2>
                    <button class="icon-button" type="button" data-entry-form-close aria-label="Close form">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="company_id" data-entry-field="company_id" value="<?= h((string)$defaultCompanyId) ?>">
                    <input type="hidden" name="week_number" data-entry-field="week_number" value="1">

                    <div class="entry-form-grid">
                        <label class="field-group">
                            <span class="field-label">Date *</span>
                            <input class="entry-input" type="date" name="log_date" data-entry-field="log_date" required>
                        </label>
                        <label class="field-group">
                            <span class="field-label">Hours Worked *</span>
                            <input class="entry-input" type="number" name="hours_worked" data-entry-field="hours_worked" min="0" step="0.25" placeholder="Filled from start and end time" readonly required>
                        </label>
                        <label class="field-group">
                            <span class="field-label">Start Time</span>
                            <input class="entry-input" type="time" name="start_time" data-entry-field="start_time">
                        </label>
                        <label class="field-group">
                            <span class="field-label">End Time</span>
                            <input class="entry-input" type="time" name="end_time" data-entry-field="end_time">
                        </label>
                        <label class="field-group full-width">
                            <span class="field-label">Task Description *</span>
                            <input class="entry-input" type="text" name="task_description" data-entry-field="task_description" placeholder="Brief summary of tasks performed" required>
                        </label>
                        <label class="field-group full-width">
                            <span class="field-label">Activity Details</span>
                            <textarea class="entry-textarea" name="activity_details" data-entry-field="activity_details" placeholder="Detailed description of activities, learnings, and outcomes"></textarea>
                        </label>
                    </div>

                    <div class="attachment-row">
                        <div>
                            <div class="attachment-title"><i class="fa-solid fa-paperclip"></i> Attachments</div>
                            <p class="attachment-help">No attachments yet. Upload photos or PDF documents.</p>
                        </div>
                        <label class="file-button">
                            <i class="fa-solid fa-upload"></i>
                            Add files
                            <input type="file" name="attachment_upload" accept="image/jpeg,image/png,image/webp,image/gif,.pdf">
                        </label>
                    </div>

                    <div class="modal-actions">
                        <button class="secondary-button" type="button" data-entry-form-close>Cancel</button>
                        <button class="primary-button" type="submit" data-entry-submit-label>Create Entry</button>
                    </div>
                </div>
            <?= $this->Form->end() ?>
        </article>
    </div>

    <div class="modal-backdrop" data-entry-modal aria-hidden="true">
        <article class="modal-card" role="dialog" aria-modal="true" aria-labelledby="entry-modal-title">
            <div class="modal-head">
                <h2 id="entry-modal-title">Logbook Entry Details</h2>
                <button class="icon-button" type="button" data-entry-close aria-label="Close details">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Date</div>
                        <div class="detail-value" data-detail="date">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Time</div>
                        <div class="detail-value" data-detail="time">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Hours</div>
                        <div class="detail-value" data-detail="hours">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Week</div>
                        <div class="detail-value" data-detail="week">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value" data-detail="status">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Company</div>
                        <div class="detail-value" data-detail="company">-</div>
                    </div>
                </div>

                <div class="detail-block">
                    <div class="detail-label">Task Description</div>
                    <p data-detail="task">-</p>
                </div>
                <div class="detail-block">
                    <div class="detail-label">Activity Details</div>
                    <p data-detail="activity">-</p>
                </div>
                <div class="detail-block">
                    <div class="detail-label">Reviewer Note</div>
                    <p><strong>Supervisor:</strong> <span data-detail="supervisorComment">-</span></p>
                    <p><strong>Lecturer:</strong> <span data-detail="lecturerComment">-</span></p>
                </div>
                <div class="detail-grid" style="margin-top: 16px;">
                    <div class="detail-item">
                        <div class="detail-label">Created</div>
                        <div class="detail-value" data-detail="created">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Updated</div>
                        <div class="detail-value" data-detail="modified">-</div>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <script>
        const entries = <?= json_encode($entryPayloads, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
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

        const formModal = document.querySelector('[data-entry-form-modal]');
        const form = document.querySelector('[data-entry-form-modal] form');
        const formTitle = document.querySelector('#entry-form-title');
        const formSubmitLabel = document.querySelector('[data-entry-submit-label]');
        const defaultCompanyId = <?= json_encode((string)$defaultCompanyId) ?>;
        const today = new Date().toISOString().slice(0, 10);

        const setField = (name, value) => {
            const field = form?.querySelector(`[data-entry-field="${name}"]`);
            if (field) {
                field.value = value ?? '';
            }
        };

        const toMinutes = (value) => {
            if (!value || !value.includes(':')) {
                return null;
            }
            const [hour, minute] = value.split(':').map(Number);
            if (Number.isNaN(hour) || Number.isNaN(minute)) {
                return null;
            }

            return hour * 60 + minute;
        };

        const formatHours = (value) => {
            return Number.isInteger(value) ? String(value) : value.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
        };

        const calculateEntryHours = () => {
            if (!form) {
                return;
            }
            const startField = form.querySelector('[data-entry-field="start_time"]');
            const endField = form.querySelector('[data-entry-field="end_time"]');
            const hoursField = form.querySelector('[data-entry-field="hours_worked"]');
            if (!startField || !endField || !hoursField) {
                return;
            }

            let startMinutes = toMinutes(startField.value);
            let endMinutes = toMinutes(endField.value);
            if (startMinutes === null || endMinutes === null) {
                hoursField.value = '';
                return;
            }
            if (endMinutes <= startMinutes) {
                endMinutes += 24 * 60;
            }

            hoursField.value = formatHours((endMinutes - startMinutes) / 60);
        };

        form?.querySelector('[data-entry-field="start_time"]')?.addEventListener('input', calculateEntryHours);
        form?.querySelector('[data-entry-field="end_time"]')?.addEventListener('input', calculateEntryHours);

        const openFormModal = (mode, entry = null) => {
            if (!form || !formModal) {
                return;
            }

            form.reset();
            setField('start_time', '');
            setField('end_time', '');

            if (mode === 'edit' && entry) {
                form.action = entry.editUrl;
                if (formTitle) {
                    formTitle.textContent = 'Edit Entry';
                }
                if (formSubmitLabel) {
                    formSubmitLabel.textContent = 'Save Changes';
                }
                setField('log_date', entry.logDate);
                setField('hours_worked', entry.hoursWorked);
                setField('company_id', entry.companyId || defaultCompanyId);
                setField('week_number', entry.weekNumber || 1);
                setField('start_time', entry.startTime || '');
                setField('end_time', entry.endTime || '');
                calculateEntryHours();
                setField('task_description', entry.task === '-' ? '' : entry.task);
                setField('activity_details', entry.activity === '-' ? '' : entry.activity);
            } else {
                form.action = form.getAttribute('data-add-url');
                if (formTitle) {
                    formTitle.textContent = 'New Logbook Entry';
                }
                if (formSubmitLabel) {
                    formSubmitLabel.textContent = 'Create Entry';
                }
                setField('log_date', today);
                setField('hours_worked', '');
                setField('company_id', defaultCompanyId);
                setField('week_number', 1);
                setField('start_time', '');
                setField('end_time', '');
                calculateEntryHours();
                setField('task_description', '');
                setField('activity_details', '');
            }

            formModal.classList.add('open');
            formModal.setAttribute('aria-hidden', 'false');
        };

        const closeFormModal = () => {
            formModal?.classList.remove('open');
            formModal?.setAttribute('aria-hidden', 'true');
        };

        document.querySelectorAll('[data-entry-form-open="add"]').forEach((button) => {
            button.addEventListener('click', () => openFormModal('add'));
        });

        if (window.location.hash === '#new-entry') {
            window.location.href = <?= json_encode($this->Url->build(['controller' => 'DailyLogs', 'action' => 'add'])) ?>;
        }

        document.querySelectorAll('[data-entry-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                const entry = entries[button.getAttribute('data-entry-edit')];
                openFormModal('edit', entry);
            });
        });

        document.querySelectorAll('[data-entry-form-close]').forEach((button) => {
            button.addEventListener('click', closeFormModal);
        });

        formModal?.addEventListener('click', (event) => {
            if (event.target === formModal) {
                closeFormModal();
            }
        });

        const detailsModal = document.querySelector('[data-entry-modal]');
        const closeDetailsModal = () => {
            detailsModal?.classList.remove('open');
            detailsModal?.setAttribute('aria-hidden', 'true');
        };

        document.querySelectorAll('[data-entry-view]').forEach((button) => {
            button.addEventListener('click', () => {
                const entry = entries[button.getAttribute('data-entry-view')];
                if (!entry || !detailsModal) {
                    return;
                }
                detailsModal.querySelectorAll('[data-detail]').forEach((target) => {
                    const key = target.getAttribute('data-detail');
                    target.textContent = entry[key] || '-';
                });
                detailsModal.classList.add('open');
                detailsModal.setAttribute('aria-hidden', 'false');
            });
        });

        document.querySelector('[data-entry-close]')?.addEventListener('click', closeDetailsModal);
        detailsModal?.addEventListener('click', (event) => {
            if (event.target === detailsModal) {
                closeDetailsModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeFormModal();
                closeDetailsModal();
            }
        });
    </script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





