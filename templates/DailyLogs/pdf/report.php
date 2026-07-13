<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface $currentUser
 * @var array $dailyLogs
 * @var string $companyName
 * @var float $totalHours
 * @var array $weeklySummary
 * @var string $semesterSession
 * @var bool $isPdf
 */
$isPdf = $isPdf ?? false;
$weeklySummary = $weeklySummary ?? [];
$semesterSession = $semesterSession ?? '-';
$logoPath = WWW_ROOT . 'img' . DS . 'uitm-logo.png';
$formatDate = function ($value): string {
    if (empty($value)) {
        return '-';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('d/m/Y');
    }

    return (string)$value;
};
$formatTime = function ($value): string {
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
$timeRange = function ($start, $end) use ($formatTime): string {
    $startText = $formatTime($start);
    $endText = $formatTime($end);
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
$statusLabel = function (?string $status): string {
    if ($status === 'approved') {
        return 'Approved';
    }
    if ($status === 'needs_revision') {
        return 'Needs Revision';
    }

    return 'Pending';
};
$overallStatus = function ($dailyLog): string {
    if (($dailyLog->supervisor_status ?? '') === 'needs_revision' || ($dailyLog->lecturer_status ?? '') === 'needs_revision') {
        return 'Needs Revision';
    }
    if (($dailyLog->supervisor_status ?? '') === 'approved' && ($dailyLog->lecturer_status ?? '') === 'approved') {
        return 'Approved';
    }

    return 'Pending Review';
};
$attachmentDetails = function ($dailyLog) use ($isPdf): ?array {
    if (empty($dailyLog->attachment_path)) {
        return null;
    }

    $path = ltrim((string)$dailyLog->attachment_path, '/\\');
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    $absolutePath = WWW_ROOT . str_replace(['/', '\\'], DS, $path);
    if ($isPdf && !is_file($absolutePath)) {
        return [
            'source' => null,
            'name' => basename($path),
            'isImage' => false,
        ];
    }

    $source = null;
    if ($isImage) {
        $source = $isPdf ? $absolutePath : $this->Url->build('/' . $path);
    }

    return [
        'source' => $source,
        'name' => basename($path),
        'isImage' => $isImage,
    ];
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UiTM Logbook Report Preview</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 11mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ffffff;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.35;
        }

        body.preview-mode {
            background: #e5e7eb;
        }

        .preview-bar {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 10px 18px;
            background: #3c1763;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .preview-bar strong {
            display: block;
            font-size: 13px;
        }

        .preview-bar span {
            color: rgba(255, 255, 255, 0.78);
            font-size: 11px;
        }

        .preview-actions {
            display: flex;
            gap: 8px;
        }

        .preview-button {
            min-height: 34px;
            padding: 0 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            background: #ffffff;
            color: #3c1763;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 18mm 14mm;
            background: #ffffff;
            box-shadow: none;
        }

        body.preview-mode .sheet {
            margin: 18px auto;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.18);
        }

        body.pdf-mode {
            background: #ffffff;
        }

        body.pdf-mode .sheet {
            width: 100%;
            min-height: auto;
            margin: 0;
            padding: 0;
            box-shadow: none;
        }

        .header {
            text-align: center;
            margin-bottom: 18px;
        }

        .logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            display: block;
            margin: 0 auto 8px;
        }

        .university {
            margin: 0;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .system-name {
            margin: 2px 0 0;
            font-size: 10px;
            font-weight: 700;
        }

        .report-title {
            margin: 8px 0 0;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            margin: 16px 0 20px;
            border-top: 1px solid #111827;
            border-bottom: 1px solid #111827;
            border-collapse: collapse;
        }

        .meta-table td {
            width: 50%;
            padding: 10px 0;
            border: 0;
            vertical-align: top;
        }

        .meta-title {
            margin-bottom: 6px;
            font-weight: 800;
        }

        .meta-row {
            width: 100%;
            margin-bottom: 3px;
            border-collapse: collapse;
            table-layout: auto;
        }

        .meta-row td {
            padding: 0;
            border: 0;
            font-size: 11px;
            line-height: 1.35;
        }

        .meta-label {
            width: 74px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table tr {
            page-break-inside: avoid;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #111827;
            padding: 5px 4px;
            vertical-align: top;
            text-align: left;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: anywhere;
            white-space: normal;
            line-height: 1.3;
        }

        .report-table th {
            background: #f3f4f6;
            text-align: center;
            font-size: 8.2px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .report-table td {
            font-size: 8.6px;
        }

        .date-col {
            width: 10%;
            text-align: center;
        }

        .time-col {
            width: 12%;
            text-align: center;
        }

        .task-col {
            width: 35%;
        }

        .approval-col {
            width: 15%;
        }

        .status-col {
            width: 13%;
            text-align: center;
        }

        .chart-section {
            margin: 0 0 18px;
            border: 1px solid #111827;
        }

        .chart-title {
            padding: 6px 8px;
            border-bottom: 1px solid #111827;
            background: #f3f4f6;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .chart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .chart-table td {
            padding: 5px 8px;
            border: 0;
            font-size: 9px;
            vertical-align: middle;
        }

        .chart-label {
            width: 58px;
            font-weight: 700;
            white-space: nowrap;
        }

        .chart-bar {
            height: 12px;
            background: #eee8f6;
            border: 1px solid #d8cde7;
        }

        .chart-fill {
            display: block;
            height: 10px;
            background: #4b1f73;
        }

        .chart-hours {
            width: 46px;
            text-align: right;
            white-space: nowrap;
            font-weight: 700;
        }

        .cell-label {
            font-weight: 700;
        }

        .attachment-box {
            display: block;
            width: 100%;
            margin-top: 6px;
            padding-top: 4px;
            border-top: 1px solid #d1d5db;
            page-break-inside: avoid;
        }

        .attachment-label {
            display: block;
            margin-bottom: 3px;
            font-weight: 700;
            text-align: left;
        }

        .attachment-table,
        .attachment-table td {
            border: 0;
            padding: 0;
            margin: 0;
            text-align: center;
            vertical-align: middle;
        }

        .attachment-thumb {
            display: block;
            width: 28mm;
            height: auto;
            max-height: 24mm;
            margin: 0 auto;
            border: 1px solid #111827;
            object-fit: cover;
        }

        .attachment-name {
            display: block;
            margin-top: 4px;
            color: #475569;
            font-size: 7.2px;
            line-height: 1.15;
            text-align: center;
            word-break: break-word;
        }

        .empty-row {
            height: 72px;
            text-align: center;
            vertical-align: middle;
            color: #64748b;
        }

        .footer {
            margin-top: 18px;
            width: 100%;
            border-collapse: collapse;
            color: #475569;
            font-size: 9px;
        }

        .footer td {
            padding: 0;
            border: 0;
            color: #475569;
            font-size: 9px;
        }

        .footer .right {
            text-align: right;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .preview-bar {
                display: none;
            }

            .sheet {
                width: 100%;
                min-height: auto;
                margin: 0 auto;
                padding: 0;
                box-shadow: none;
            }

            .report-table {
                width: 100%;
                max-width: 100%;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body class="<?= $isPdf ? 'pdf-mode' : 'preview-mode' ?>">
    <?php if (!$isPdf): ?>
        <div class="preview-bar">
            <div>
                <strong>Logbook PDF Preview</strong>
                <span>Check the layout first, then export the official PDF.</span>
            </div>
            <div class="preview-actions">
                <button class="preview-button" type="button" onclick="window.print()">Print / Save</button>
                <a class="preview-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'report']) ?>">Download PDF</a>
            </div>
        </div>
    <?php endif; ?>

    <main class="sheet">
        <header class="header">
            <?php if ($isPdf): ?>
                <img class="logo" src="<?= h($logoPath) ?>" alt="UiTM Logo">
            <?php else: ?>
                <?= $this->Html->image('uitm-logo.png', ['class' => 'logo', 'fullBase' => true, 'alt' => 'UiTM Logo']) ?>
            <?php endif; ?>
            <p class="university">Universiti Teknologi MARA</p>
            <p class="system-name">UiTM Intern Logbook System</p>
            <h1 class="report-title">Internship Logbook Report</h1>
        </header>

        <table class="meta-table" aria-label="Intern report details">
            <tr>
                <td>
                    <div class="meta-title">Intern Details</div>
                    <table class="meta-row">
                        <tr>
                            <td class="meta-label">Name</td>
                            <td>: <?= h($currentUser->name ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Email</td>
                            <td>: <?= h($currentUser->email ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Company</td>
                            <td>: <?= h($companyName) ?></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Session</td>
                            <td>: <?= h($semesterSession) ?></td>
                        </tr>
                    </table>
                </td>
                <td>
                    <div class="meta-title">Report Summary</div>
                    <table class="meta-row">
                        <tr>
                            <td class="meta-label">Generated</td>
                            <td>: <?= h(date('d M Y, g:i A')) ?></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Entries</td>
                            <td>: <?= h((string)count($dailyLogs)) ?></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Total Hours</td>
                            <td>: <?= h(number_format($totalHours, 1)) ?>h</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <section class="chart-section" aria-label="Intern log chart">
            <div class="chart-title">Intern Log Chart - Hours by Week</div>
            <table class="chart-table">
                <?php if (empty($weeklySummary)): ?>
                    <tr>
                        <td>No weekly activity recorded.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($weeklySummary as $week): ?>
                        <tr>
                            <td class="chart-label"><?= h($week['label']) ?></td>
                            <td>
                                <div class="chart-bar">
                                    <span class="chart-fill" style="width: <?= h((string)$week['percent']) ?>%;"></span>
                                </div>
                            </td>
                            <td class="chart-hours"><?= h(number_format((float)$week['hours'], 1)) ?>h</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </section>

        <table class="report-table" aria-label="Logbook entries">
            <colgroup>
                <col class="date-col">
                <col class="time-col">
                <col class="task-col">
                <col class="approval-col">
                <col class="approval-col">
                <col class="status-col">
            </colgroup>
            <thead>
                <tr>
                    <th class="date-col">Date</th>
                    <th class="time-col">Time</th>
                    <th class="task-col">Task Details</th>
                    <th class="approval-col">Supervisor Approval / Note</th>
                    <th class="approval-col">Lecturer Approval / Note</th>
                    <th class="status-col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($dailyLogs)): ?>
                    <tr>
                        <td class="empty-row" colspan="6">No logbook entries recorded.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dailyLogs as $dailyLog): ?>
                        <tr>
                            <td class="date-col"><?= h($formatDate($dailyLog->log_date ?? null)) ?></td>
                            <td class="time-col"><?= h($timeRange($dailyLog->start_time ?? null, $dailyLog->end_time ?? null)) ?></td>
                            <td class="task-col">
                                <?= nl2br(h($dailyLog->task_description ?: '-')) ?>
                                <?php if (!empty($dailyLog->activity_details)): ?>
                                    <br><br><span class="cell-label">Activity:</span>
                                    <?= nl2br(h($dailyLog->activity_details)) ?>
                                <?php endif; ?>
                                <?php $attachment = $attachmentDetails($dailyLog); ?>
                                <?php if ($attachment !== null): ?>
                                    <div class="attachment-box">
                                        <span class="attachment-label">Attachment:</span>
                                        <?php if (!empty($attachment['isImage']) && !empty($attachment['source'])): ?>
                                            <table class="attachment-table">
                                                <tr>
                                                    <td>
                                                        <img class="attachment-thumb" src="<?= h($attachment['source']) ?>" alt="Logbook attachment" width="106">
                                                    </td>
                                                </tr>
                                            </table>
                                        <?php endif; ?>
                                        <span class="attachment-name"><?= h($attachment['name']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="approval-col">
                                <span class="cell-label">Approval:</span> <?= h($statusLabel($dailyLog->supervisor_status ?? null)) ?>
                                <?php if (!empty($dailyLog->supervisor_comment)): ?>
                                    <br><span class="cell-label">Note:</span> <?= nl2br(h($dailyLog->supervisor_comment)) ?>
                                <?php endif; ?>
                            </td>
                            <td class="approval-col">
                                <span class="cell-label">Approval:</span> <?= h($statusLabel($dailyLog->lecturer_status ?? null)) ?>
                                <?php if (!empty($dailyLog->lecturer_comment)): ?>
                                    <br><span class="cell-label">Note:</span> <?= nl2br(h($dailyLog->lecturer_comment)) ?>
                                <?php endif; ?>
                            </td>
                            <td class="status-col"><?= h($overallStatus($dailyLog)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="footer">
            <tr>
                <td>Generated by UiTM Intern Logbook System</td>
                <td class="right">Universiti Teknologi MARA</td>
            </tr>
        </table>
    </main>
</body>
</html>
