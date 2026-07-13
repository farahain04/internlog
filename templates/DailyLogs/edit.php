<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DailyLog $dailyLog
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$isAdminArea = $currentUser && in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true);
$backUrl = $isAdminArea ? '/admin/logbook' : '/intern/logbook';
$statusOptions = [
    'pending' => 'Pending Review',
    'approved' => 'Approved',
    'needs_revision' => 'Needs Revision',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Logbook Entry - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?= $this->Html->css('pages/dailylogs_edit') ?>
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
                <h1>Edit Logbook Entry</h1>
                <p class="subtle">Update the intern log details, company placement, and review notes.</p>
            </div>
            <a class="button" href="<?= $this->Url->build(['action' => 'view', $dailyLog->id]) ?>"><i class="fa-regular fa-eye"></i> View Entry</a>
        </section>

        <section class="card">
            <div class="card-head">Entry Information</div>
            <div class="card-body">
                <?php if (!$isAdminArea): ?>
                    <p class="readonly-note">Only pending entries should be edited by interns. Approved entries may be locked by your supervisor or lecturer.</p>
                <?php endif; ?>

                <?= $this->Form->create($dailyLog, ['type' => 'file']) ?>
                    <div class="form-grid">
                        <?php if ($isAdminArea): ?>
                            <div>
                                <?= $this->Form->control('user_id', [
                                    'label' => 'Intern',
                                    'options' => $users,
                                    'empty' => false,
                                ]) ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <?= $this->Form->control('company_id', [
                                'label' => 'Company',
                                'options' => $companies,
                                'empty' => false,
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->control('log_date', [
                                'label' => 'Log Date',
                                'type' => 'date',
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->control('start_time', [
                                'label' => 'Start Time',
                                'type' => 'time',
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->control('end_time', [
                                'label' => 'End Time',
                                'type' => 'time',
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->control('week_number', [
                                'label' => 'Week Number',
                                'type' => 'number',
                                'min' => 1,
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->control('hours_worked', [
                                'label' => 'Hours Worked',
                                'type' => 'number',
                                'min' => 0,
                                'step' => 0.25,
                                'readonly' => true,
                                'placeholder' => 'Filled from start and end time',
                            ]) ?>
                        </div>
                        <div class="wide">
                            <?= $this->Form->control('task_description', [
                                'label' => 'Task Description',
                                'type' => 'textarea',
                                'rows' => 3,
                            ]) ?>
                        </div>
                        <div class="wide">
                            <?= $this->Form->control('activity_details', [
                                'label' => 'Activity Details',
                                'type' => 'textarea',
                                'rows' => 4,
                            ]) ?>
                        </div>
                        <div class="wide">
                            <?= $this->Form->control('attachment_upload', [
                                'type' => 'file',
                                'mapped' => false,
                                'label' => 'Attachment Picture',
                                'accept' => 'image/jpeg,image/png,image/gif,image/webp',
                            ]) ?>
                            <?php if (!empty($dailyLog->attachment_path)): ?>
                                <p class="readonly-note">
                                    Current attachment:
                                    <a href="<?= $this->Url->build('/' . $dailyLog->attachment_path) ?>" target="_blank" rel="noopener">View picture</a>
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if ($isAdminArea): ?>
                            <div>
                                <?= $this->Form->control('supervisor_status', [
                                    'label' => 'Supervisor Status',
                                    'options' => $statusOptions,
                                ]) ?>
                            </div>
                            <div>
                                <?= $this->Form->control('lecturer_status', [
                                    'label' => 'Lecturer Status',
                                    'options' => $statusOptions,
                                ]) ?>
                            </div>
                            <div class="wide">
                                <?= $this->Form->control('supervisor_comment', [
                                    'label' => 'Supervisor Note',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ]) ?>
                            </div>
                            <div class="wide">
                                <?= $this->Form->control('lecturer_comment', [
                                    'label' => 'Lecturer Note',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ]) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <div class="actions-right">
                            <a class="button" href="<?= $this->Url->build($backUrl) ?>">Cancel</a>
                            <?= $this->Form->button('<i class="fa-regular fa-floppy-disk"></i> Save Changes', [
                                'class' => 'button primary',
                                'escapeTitle' => false,
                            ]) ?>
                        </div>
                    </div>
                <?= $this->Form->end() ?>
            </div>
        </section>
    </main>
    <script>
        (() => {
            const start = document.querySelector('[name="start_time"]');
            const end = document.querySelector('[name="end_time"]');
            const hours = document.querySelector('[name="hours_worked"]');
            const toMinutes = (value) => {
                if (!value || !value.includes(':')) return null;
                const [hour, minute] = value.split(':').map(Number);
                if (Number.isNaN(hour) || Number.isNaN(minute)) return null;
                return hour * 60 + minute;
            };
            const calculate = () => {
                if (!start || !end || !hours) return;
                let startMinutes = toMinutes(start.value);
                let endMinutes = toMinutes(end.value);
                if (startMinutes === null || endMinutes === null) {
                    hours.value = '';
                    return;
                }
                if (endMinutes <= startMinutes) {
                    endMinutes += 24 * 60;
                }
                const value = (endMinutes - startMinutes) / 60;
                hours.value = Number.isInteger(value) ? String(value) : value.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
            };
            start?.addEventListener('input', calculate);
            end?.addEventListener('input', calculate);
            calculate();
        })();
    </script>
</body>
</html>





