<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DailyLog $dailyLog
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$isAdminArea = $currentUser && in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true);
$backUrl = $isAdminArea ? '/admin/logbook' : '/intern/logbook';
$formatDate = function ($value): string {
    return !empty($value) && is_object($value) && method_exists($value, 'format') ? $value->format('d M Y') : '-';
};
$formatDateTime = function ($value): string {
    return !empty($value) && is_object($value) && method_exists($value, 'format') ? $value->format('d M Y, g:i A') : '-';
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
$statusMeta = function (?string $status): array {
    return match ($status) {
        'approved' => ['Approved', 'approved', 'fa-check'],
        'needs_revision' => ['Needs Revision', 'revision', 'fa-triangle-exclamation'],
        default => ['Pending Review', 'pending', 'fa-clock'],
    };
};
$overallStatus = function ($dailyLog): string {
    if ($dailyLog->supervisor_status === 'needs_revision' || $dailyLog->lecturer_status === 'needs_revision') {
        return 'needs_revision';
    }
    if ($dailyLog->supervisor_status === 'approved' && $dailyLog->lecturer_status === 'approved') {
        return 'approved';
    }

    return 'pending';
};
[$supervisorLabel, $supervisorClass, $supervisorIcon] = $statusMeta($dailyLog->supervisor_status);
[$lecturerLabel, $lecturerClass, $lecturerIcon] = $statusMeta($dailyLog->lecturer_status);
[$overallLabel, $overallClass, $overallIcon] = $statusMeta($overallStatus($dailyLog));
$isInternUser = $currentUser && in_array($currentUser->role, ['intern', 'student'], true);
$isFullyApproved = $overallStatus($dailyLog) === 'approved';
$canShowEdit = !$isInternUser || !$isFullyApproved;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Logbook Entry - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?= $this->Html->css('pages/dailylogs_view') ?>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="brand-icon"><i class="fa-regular fa-map"></i></span>
            <span>InternLog</span>
        </div>
        <a class="button" href="<?= $this->Url->build($backUrl) ?>"><i class="fa-solid fa-arrow-left"></i> Back to Logbook</a>
    </header>
    <main class="page">
        <section class="heading">
            <div>
                <h1><?= h($dailyLog->task_description ?: 'Logbook Entry') ?></h1>
                <p class="subtle"><?= h($formatDate($dailyLog->log_date)) ?> &middot; Week <?= h((string)($dailyLog->week_number ?? '-')) ?> &middot; <?= h((string)$dailyLog->hours_worked) ?>h</p>
            </div>
            <?php if ($canShowEdit): ?>
                <div class="actions">
                    <a class="button primary" href="<?= $this->Url->build(['action' => 'edit', $dailyLog->id]) ?>"><i class="fa-regular fa-pen-to-square"></i> Edit Entry</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="grid">
            <div class="stack">
                <article class="card">
                    <div class="card-head">Entry Details</div>
                    <div class="card-body detail-grid">
                        <div>
                            <div class="field-label">Intern</div>
                            <div class="field-value"><?= h($dailyLog->user->name ?? '-') ?></div>
                        </div>
                        <div>
                            <div class="field-label">Company</div>
                            <div class="field-value"><?= h($dailyLog->company->company_name ?? '-') ?></div>
                        </div>
                        <div>
                            <div class="field-label">Date</div>
                            <div class="field-value"><?= h($formatDate($dailyLog->log_date)) ?></div>
                        </div>
                        <div>
                            <div class="field-label">Time</div>
                            <div class="field-value"><?= h($formatTime($dailyLog->start_time)) ?> - <?= h($formatTime($dailyLog->end_time)) ?></div>
                        </div>
                        <div>
                            <div class="field-label">Week</div>
                            <div class="field-value"><?= h((string)($dailyLog->week_number ?? '-')) ?></div>
                        </div>
                        <div>
                            <div class="field-label">Hours Worked</div>
                            <div class="field-value"><?= h((string)$dailyLog->hours_worked) ?>h</div>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="card-head">Activity</div>
                    <div class="card-body stack">
                        <div>
                            <div class="field-label">Task Description</div>
                            <div class="text-block"><?= h($dailyLog->task_description ?: '-') ?></div>
                        </div>
                        <div>
                            <div class="field-label">Activity Details</div>
                            <div class="text-block"><?= h($dailyLog->activity_details ?: '-') ?></div>
                        </div>
                    </div>
                </article>
            </div>

            <aside class="stack">
                <article class="card">
                    <div class="card-head">Review Status</div>
                    <div class="card-body stack">
                        <div>
                            <div class="field-label">Overall Status</div>
                            <span class="status <?= h($overallClass) ?>"><i class="fa-solid <?= h($overallIcon) ?>"></i><?= h($overallLabel) ?></span>
                        </div>
                        <div>
                            <div class="field-label">Supervisor</div>
                            <span class="status <?= h($supervisorClass) ?>"><i class="fa-solid <?= h($supervisorIcon) ?>"></i><?= h($supervisorLabel) ?></span>
                        </div>
                        <div>
                            <div class="field-label">Supervisor Note</div>
                            <div class="text-block"><?= h($dailyLog->supervisor_comment ?: '-') ?></div>
                        </div>
                        <div>
                            <div class="field-label">Lecturer</div>
                            <span class="status <?= h($lecturerClass) ?>"><i class="fa-solid <?= h($lecturerIcon) ?>"></i><?= h($lecturerLabel) ?></span>
                        </div>
                        <div>
                            <div class="field-label">Lecturer Note</div>
                            <div class="text-block"><?= h($dailyLog->lecturer_comment ?: '-') ?></div>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <div class="card-head">Record</div>
                    <div class="card-body detail-grid">
                        <div>
                            <div class="field-label">Created</div>
                            <div class="field-value"><?= h($formatDateTime($dailyLog->created_at)) ?></div>
                        </div>
                        <div>
                            <div class="field-label">Modified</div>
                            <div class="field-value"><?= h($formatDateTime($dailyLog->modified_at)) ?></div>
                        </div>
                    </div>
                </article>
            </aside>
        </section>
    </main>
</body>
</html>





