<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface $currentStaff
 * @var string $roleLabel
 * @var array $reports
 * @var int $totalInterns
 * @var int $totalEntries
 * @var float $totalHours
 * @var int $approvedEntries
 * @var int $pendingEntries
 * @var int $revisionEntries
 * @var float $maxInternHours
 * @var int $maxInternEntries
 * @var array $weeklyTotals
 * @var string $semesterSession
 * @var bool $isPdf
 */
$isPdf = $isPdf ?? false;
$reports = $reports ?? [];
$weeklyTotals = $weeklyTotals ?? [];
$logoPath = WWW_ROOT . 'img' . DS . 'uitm-logo.png';
$colors = ['#263f6c', '#3d622d', '#a7a7a7', '#c59a2d', '#4f77bb', '#70ad47', '#c9612b', '#404040', '#7c3aed', '#0891b2'];
$formatDate = function ($value): string {
    if (empty($value)) {
        return '-';
    }
    if (is_object($value) && method_exists($value, 'format')) {
        return $value->format('d M Y');
    }

    return (string)$value;
};
$percent = function (float $value, float $total): float {
    return $total > 0 ? round(($value / $total) * 100, 1) : 0.0;
};
$evaluationLabels = [
    'technical_skills' => 'Technical',
    'communication' => 'Communication',
    'punctuality' => 'Punctuality',
    'teamwork' => 'Teamwork',
    'problem_solving' => 'Problem Solving',
];
$piePath = function (float $cx, float $cy, float $r, float $startPercent, float $endPercent): string {
    $startAngle = ($startPercent * 3.6) - 90;
    $endAngle = ($endPercent * 3.6) - 90;
    $startRad = deg2rad($startAngle);
    $endRad = deg2rad($endAngle);
    $x1 = $cx + ($r * cos($startRad));
    $y1 = $cy + ($r * sin($startRad));
    $x2 = $cx + ($r * cos($endRad));
    $y2 = $cy + ($r * sin($endRad));
    $largeArc = ($endPercent - $startPercent) > 50 ? 1 : 0;

    return sprintf('M %.2f %.2f L %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f Z', $cx, $cy, $x1, $y1, $r, $r, $largeArc, $x2, $y2);
};
$linePoints = function (array $values): string {
    if (empty($values)) {
        return '';
    }
    $max = max(1, max($values));
    $count = max(1, count($values) - 1);
    $points = [];
    $i = 0;
    foreach ($values as $value) {
        $x = 22 + (($i / $count) * 296);
        $y = 128 - (((float)$value / $max) * 98);
        $points[] = round($x, 2) . ',' . round($y, 2);
        $i++;
    }

    return implode(' ', $points);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InternLog Staff Summary Report</title>
    <style>
        @page { size: A4 portrait; margin: 14mm 12mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #ffffff;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            line-height: 1.35;
        }
        body.preview-mode { background: #e5e7eb; }
        .preview-bar {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 10px 18px;
            background: #3c1763;
            color: #ffffff;
            display: table;
            width: 100%;
        }
        .preview-copy, .preview-actions { display: table-cell; vertical-align: middle; }
        .preview-actions { text-align: right; }
        .preview-bar strong { display: block; font-size: 13px; }
        .preview-bar span { color: rgba(255,255,255,.78); font-size: 11px; }
        .preview-button {
            min-height: 32px;
            padding: 8px 13px;
            margin-left: 6px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 4px;
            background: #ffffff;
            color: #3c1763;
            font-weight: 700;
            text-decoration: none;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 14mm;
            background: #ffffff;
        }
        body.preview-mode .sheet { margin: 18px auto; box-shadow: 0 10px 30px rgba(15,23,42,.18); }
        body.pdf-mode { background: #ffffff; }
        body.pdf-mode .sheet { width: 100%; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        .top-header { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .top-header td { border: 0; vertical-align: top; }
        .logo { width: 46px; height: 46px; object-fit: contain; }
        .report-title {
            margin: 0;
            color: #3f3f3f;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .system-name { margin-top: 3px; color: #5f6368; font-size: 10px; font-weight: 700; }
        .info-grid { width: 100%; margin: 0 0 14px; border-collapse: separate; border-spacing: 0 7px; table-layout: fixed; }
        .info-grid td { border: 0; padding-right: 8px; vertical-align: top; }
        .info-grid td:last-child { padding-right: 0; }
        .info-label { margin-bottom: 3px; color: #5f6368; font-size: 10px; text-transform: uppercase; }
        .info-value { padding: 7px 9px; background: #e4f0dc; min-height: 26px; color: #4b5563; font-weight: 700; font-size: 9px; }
        .section-title {
            padding: 8px;
            background: #3d3d3d;
            color: #ffffff;
            text-align: center;
            font-size: 12px;
            letter-spacing: .4px;
            text-transform: uppercase;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        .summary-table { margin-bottom: 16px; table-layout: fixed; }
        .summary-table th, .summary-table td {
            border: 1px solid #b9b9b9;
            padding: 3px 4px;
            text-align: center;
            vertical-align: middle;
        }
        .summary-table th {
            background: #3d3d3d;
            color: #ffffff;
            font-size: 7px;
            text-transform: uppercase;
        }
        .summary-table td { font-size: 7.6px; }
        .summary-table .left { text-align: left; }
        .summary-table .strong { font-weight: 800; }
        .breakdown-table { margin: 0 0 18px; table-layout: fixed; }
        .breakdown-table th, .breakdown-table td { border: 1px solid #c6c6c6; padding: 4px; text-align: center; font-size: 7.8px; }
        .breakdown-table th { color: #ffffff; font-size: 7px; text-transform: uppercase; }
        .breakdown-table .row-head { width: 96px; background: #3d3d3d; color: #ffffff; text-align: left; font-weight: 800; }
        .chart-card { margin: 0 0 16px; page-break-inside: avoid; }
        .bar-chart {
            height: 218px;
            padding: 12px 8px 8px;
            border-top: 1px solid #d8d8d8;
            border-bottom: 1px solid #d8d8d8;
        }
        .bars { display: table; width: 100%; height: 188px; table-layout: fixed; border-top: 1px solid #dedede; border-bottom: 2px solid #3d3d3d; }
        .bar-cell { display: table-cell; height: 188px; vertical-align: bottom; text-align: center; padding: 0 8px 7px; border-top: 1px solid #eeeeee; }
        .bar {
            display: inline-block;
            width: 30px;
            vertical-align: bottom;
        }
        .bar-label { margin-top: 6px; font-size: 8px; color: #555555; white-space: nowrap; }
        .bar-value { margin-bottom: 3px; font-size: 8px; font-weight: 800; color: #333333; }
        .lower-charts { width: 100%; border-collapse: separate; border-spacing: 16px 0; margin-top: 8px; }
        .lower-charts td { width: 50%; border: 0; vertical-align: top; }
        .chart-heading { margin: 0 0 8px; color: #333333; font-size: 15px; font-weight: 500; text-transform: uppercase; }
        .chart-list { width: 100%; border-collapse: collapse; }
        .chart-list td { border: 0; padding: 3px 0; font-size: 8px; vertical-align: middle; }
        .legend-dot { display: inline-block; width: 7px; height: 7px; margin-right: 5px; vertical-align: middle; }
        .list-label { width: 64%; }
        .list-value { width: 36%; text-align: right; font-weight: 800; }
        .intern-section { page-break-inside: avoid; margin-top: 18px; border-top: 2px solid #3d3d3d; padding-top: 10px; }
        .intern-head { width: 100%; margin-bottom: 8px; border-collapse: collapse; }
        .intern-head td { border: 0; padding: 0 8px 0 0; vertical-align: top; }
        .intern-name { margin: 0; font-size: 13px; font-weight: 800; }
        .mini-chart { width: 100%; border-collapse: collapse; }
        .mini-chart td { border: 0; padding: 3px 0; vertical-align: middle; }
        .mini-label { width: 60px; font-weight: 700; }
        .mini-track { height: 12px; background: #eeeeee; border: 1px solid #d4d4d4; }
        .mini-fill { display: block; height: 10px; background: #4b1f73; }
        .mini-hours { width: 46px; text-align: right; font-weight: 700; }
        .evaluation-table { margin: 8px 0 10px; table-layout: fixed; }
        .evaluation-table th,
        .evaluation-table td {
            border: 1px solid #c6c6c6;
            padding: 4px;
            text-align: center;
            font-size: 7.8px;
            vertical-align: middle;
        }
        .evaluation-table th {
            background: #efefef;
            color: #333333;
            font-size: 7px;
            text-transform: uppercase;
        }
        .evaluation-comment {
            margin: 6px 0 10px;
            padding: 6px 8px;
            border: 1px solid #d6d6d6;
            background: #f7f7f7;
            font-size: 8px;
        }
        .evaluation-comment strong { display: block; margin-bottom: 3px; }
        .footer { margin-top: 16px; color: #64748b; font-size: 8px; }
        @media print { .preview-bar { display: none; } .sheet { width: 100%; min-height: auto; margin: 0 auto; padding: 0; box-shadow: none; } }
    </style>
</head>
<body class="<?= $isPdf ? 'pdf-mode' : 'preview-mode' ?>">
    <?php if (!$isPdf): ?>
        <div class="preview-bar">
            <div class="preview-copy">
                <strong>Staff Summary Report Preview</strong>
                <span>Review the layout, then download the PDF.</span>
            </div>
            <div class="preview-actions">
                <button class="preview-button" type="button" onclick="window.print()">Print / Save</button>
                <a class="preview-button" href="<?= $this->Url->build(['controller' => 'DailyLogs', 'action' => 'staffSummaryReport']) ?>">Download PDF</a>
            </div>
        </div>
    <?php endif; ?>

    <main class="sheet">
        <table class="top-header">
            <tr>
                <td style="width:58px;">
                    <?php if ($isPdf): ?>
                        <img class="logo" src="<?= h($logoPath) ?>" alt="UiTM Logo">
                    <?php else: ?>
                        <?= $this->Html->image('uitm-logo.png', ['class' => 'logo', 'fullBase' => true, 'alt' => 'UiTM Logo']) ?>
                    <?php endif; ?>
                </td>
                <td>
                    <h1 class="report-title">Internship Logbook Summary Report</h1>
                    <div class="system-name">InternLog - Universiti Teknologi MARA</div>
                </td>
            </tr>
        </table>

        <table class="info-grid">
            <tr>
                <td>
                    <div class="info-label">Report Owner</div>
                    <div class="info-value"><?= h($currentStaff->name ?? $currentStaff->email ?? '-') ?></div>
                </td>
                <td>
                    <div class="info-label">Role</div>
                    <div class="info-value"><?= h($roleLabel) ?></div>
                </td>
                <td>
                    <div class="info-label">Semester / Session</div>
                    <div class="info-value"><?= h($semesterSession) ?></div>
                </td>
                <td>
                    <div class="info-label">Generated</div>
                    <div class="info-value"><?= h(date('d M Y')) ?></div>
                </td>
            </tr>
        </table>

        <div class="section-title">Intern Logbook Summary</div>
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Intern</th>
                    <th>Company</th>
                    <th>Entries</th>
                    <th>Total Hours</th>
                    <th>Approved</th>
                    <th>Pending</th>
                    <th>Revision</th>
                    <th>Evaluation</th>
                    <th>Last Submitted</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reports)): ?>
                    <tr><td colspan="9">No interns available for this report.</td></tr>
                <?php else: ?>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td class="left strong"><?= h($report['name']) ?><br><span style="font-weight:400;"><?= h($report['student_id']) ?></span></td>
                            <td class="left"><?= h($report['company']) ?></td>
                            <td><?= h((string)$report['entries']) ?></td>
                            <td><?= h(number_format((float)$report['hours'], 1)) ?>h</td>
                            <td><?= h((string)$report['approved']) ?></td>
                            <td><?= h((string)$report['pending']) ?></td>
                            <td><?= h((string)$report['revision']) ?></td>
                            <td>
                                <?php if (!empty($report['evaluation'])): ?>
                                    <?= h(number_format((float)$report['evaluation']['overall_rating'], 1)) ?>/10
                                <?php else: ?>
                                    Not evaluated
                                <?php endif; ?>
                            </td>
                            <td><?= h($formatDate($report['last_submitted'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="section-title">Report Breakdown</div>
        <table class="breakdown-table">
            <tr>
                <td class="row-head">Metric</td>
                <?php foreach ($reports as $index => $report): ?>
                    <th style="background: <?= h($colors[$index % count($colors)]) ?>;"><?= h('Intern ' . ($index + 1)) ?></th>
                <?php endforeach; ?>
                <th style="background:#d9d9d9;color:#333333;">All</th>
            </tr>
            <tr>
                <td class="row-head">Total Hours</td>
                <?php foreach ($reports as $report): ?>
                    <td><?= h(number_format((float)$report['hours'], 1)) ?>h</td>
                <?php endforeach; ?>
                <td><?= h(number_format((float)$totalHours, 1)) ?>h</td>
            </tr>
            <tr>
                <td class="row-head">Percentage</td>
                <?php foreach ($reports as $report): ?>
                    <td><?= h(number_format($percent((float)$report['hours'], (float)$totalHours), 0)) ?>%</td>
                <?php endforeach; ?>
                <td>100%</td>
            </tr>
        </table>

        <section class="chart-card">
            <div class="section-title">Total Hours by Intern</div>
            <div class="bar-chart">
                <div class="bars">
                    <?php foreach ($reports as $index => $report): ?>
                        <?php $height = (float)$report['hours'] > 0 ? max(2, round(((float)$report['hours'] / max(1, (float)$maxInternHours)) * 150)) : 0; ?>
                        <div class="bar-cell">
                            <div class="bar-value"><?= h(number_format((float)$report['hours'], 1)) ?>h</div>
                            <span class="bar" style="height: <?= h((string)$height) ?>px; background: <?= h($colors[$index % count($colors)]) ?>;"></span>
                            <div class="bar-label"><?= h('Intern ' . ($index + 1)) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <table class="lower-charts">
            <tr>
                <td>
                    <h2 class="chart-heading">Hours Breakdown</h2>
                    <table class="chart-list">
                        <?php foreach ($reports as $index => $report): ?>
                            <tr>
                                <td class="list-label">
                                    <span class="legend-dot" style="background: <?= h($colors[$index % count($colors)]) ?>;"></span>
                                    <?= h('Intern ' . ($index + 1)) ?>
                                </td>
                                <td class="list-value">
                                    <?= h(number_format((float)$report['hours'], 1)) ?>h
                                    (<?= h(number_format($percent((float)$report['hours'], (float)$totalHours), 0)) ?>%)
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </td>
                <td>
                    <h2 class="chart-heading">Review Status Summary</h2>
                    <table class="chart-list">
                        <tr>
                            <td class="list-label">Approved</td>
                            <td class="list-value"><?= h((string)$approvedEntries) ?></td>
                        </tr>
                        <tr>
                            <td class="list-label">Pending</td>
                            <td class="list-value"><?= h((string)$pendingEntries) ?></td>
                        </tr>
                        <tr>
                            <td class="list-label">Revision</td>
                            <td class="list-value"><?= h((string)$revisionEntries) ?></td>
                        </tr>
                        <tr>
                            <td class="list-label">Total Entries</td>
                            <td class="list-value"><?= h((string)$totalEntries) ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <?php foreach ($reports as $index => $report): ?>
            <?php $maxWeekly = !empty($report['weekly']) ? max(1, max($report['weekly'])) : 1; ?>
            <section class="intern-section">
                <table class="intern-head">
                    <tr>
                        <td>
                            <h2 class="intern-name"><?= h($report['name']) ?></h2>
                            <div><?= h($report['company']) ?> - <?= h($report['semester_session']) ?></div>
                        </td>
                        <td style="text-align:right;">
                            <?= h((string)$report['entries']) ?> entries - <?= h(number_format((float)$report['hours'], 1)) ?>h<br>
                            Approved <?= h((string)$report['approved']) ?>, Pending <?= h((string)$report['pending']) ?>, Revision <?= h((string)$report['revision']) ?><br>
                            Evaluation:
                            <?php if (!empty($report['evaluation'])): ?>
                                <?= h(number_format((float)$report['evaluation']['overall_rating'], 1)) ?>/10
                            <?php else: ?>
                                Not evaluated
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
                <table class="evaluation-table">
                    <tr>
                        <?php foreach ($evaluationLabels as $label): ?>
                            <th><?= h($label) ?></th>
                        <?php endforeach; ?>
                        <th>Overall</th>
                        <th>Updated</th>
                    </tr>
                    <?php if (!empty($report['evaluation'])): ?>
                        <tr>
                            <?php foreach (array_keys($evaluationLabels) as $field): ?>
                                <td><?= h((string)$report['evaluation'][$field]) ?>/10</td>
                            <?php endforeach; ?>
                            <td><strong><?= h(number_format((float)$report['evaluation']['overall_rating'], 1)) ?>/10</strong></td>
                            <td><?= h($formatDate($report['evaluation']['modified_at'])) ?></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="7">No evaluation submitted yet.</td></tr>
                    <?php endif; ?>
                </table>
                <?php if (!empty($report['evaluation']) && trim((string)$report['evaluation']['comments']) !== ''): ?>
                    <div class="evaluation-comment">
                        <strong>Evaluator Comments</strong>
                        <?= h($report['evaluation']['comments']) ?>
                    </div>
                <?php endif; ?>
                <table class="mini-chart">
                    <?php if (empty($report['weekly'])): ?>
                        <tr><td>No weekly activity recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach ($report['weekly'] as $weekNumber => $hours): ?>
                            <?php $barWidth = max(6, round(((float)$hours / (float)$maxWeekly) * 100)); ?>
                            <tr>
                                <td class="mini-label"><?= h($weekNumber > 0 ? 'Week ' . $weekNumber : 'No Week') ?></td>
                                <td><div class="mini-track"><span class="mini-fill" style="width: <?= h((string)$barWidth) ?>%;"></span></div></td>
                                <td class="mini-hours"><?= h(number_format((float)$hours, 1)) ?>h</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </section>
        <?php endforeach; ?>

        <div class="footer">Generated by InternLog - Universiti Teknologi MARA</div>
    </main>
</body>
</html>
