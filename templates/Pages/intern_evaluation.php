<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface $currentUser
 * @var array|null $evaluation
 * @var array $criteria
 */
$this->disableAutoLayout();
$internName = $currentUser->name ?? $currentUser->email ?? 'Intern';
$internEmail = $currentUser->email ?? '';
$internInitial = strtoupper(substr((string)$internName, 0, 1));
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/intern/dashboard'],
    ['label' => 'My Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/intern/logbook'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/intern/evaluation', 'active' => true],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/intern/profile'],
];
$renderStars = function (int $score, ?string $display = null): string {
    $score = max(0, min(10, $score));
    $html = '<span class="stars">';
    for ($i = 1; $i <= 10; $i++) {
        $html .= '<i class="fa-solid fa-star ' . ($i <= $score ? 'filled' : '') . '"></i>';
    }
    $html .= '<strong>' . h($display ?? ((string)$score . '/10')) . '</strong></span>';

    return $html;
};
$radarPoints = [];
$radarGridPoints = [];
$radarAxes = [];
$radarLabels = [];
$radarTicks = [];
if ($evaluation) {
    $centerX = 220;
    $centerY = 116;
    $radius = 78;
    $scores = array_map(function (array $criterion) use ($evaluation): int {
        return (int)($evaluation[$criterion['key']] ?? 0);
    }, $criteria);
    $pointFor = function (int $index, float $value) use ($centerX, $centerY, $radius): array {
        $angle = deg2rad(-90 + ($index * 72));
        $distance = $radius * ($value / 10);

        return [
            round($centerX + cos($angle) * $distance, 1),
            round($centerY + sin($angle) * $distance, 1),
        ];
    };
    $formatPoints = function (array $points): string {
        return implode(' ', array_map(function (array $point): string {
            return $point[0] . ',' . $point[1];
        }, $points));
    };
    foreach ([2, 4, 6, 8, 10] as $scale) {
        $points = [];
        foreach (array_keys($criteria) as $index) {
            $points[] = $pointFor((int)$index, (float)$scale);
        }
        $radarGridPoints[] = $formatPoints($points);
    }
    foreach (array_keys($criteria) as $index) {
        $axisEnd = $pointFor((int)$index, 10);
        $labelPoint = $pointFor((int)$index, 11.6);
        $radarAxes[] = $axisEnd;
        $radarLabels[] = [
            'label' => $criteria[$index]['label'],
            'x' => $labelPoint[0],
            'y' => $labelPoint[1],
        ];
    }
    $scorePoints = [];
    foreach ($scores as $index => $score) {
        $scorePoints[] = $pointFor((int)$index, (float)$score);
    }
    $radarPoints = $formatPoints($scorePoints);
    foreach ([0, 2, 4, 6, 8, 10] as $tick) {
        $radarTicks[] = [
            'value' => $tick,
            'x' => $centerX + 5,
            'y' => round($centerY - ($radius * ($tick / 10)), 1),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Evaluation - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?= $this->Html->css('pages/intern_evaluation') ?>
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
                <div class="topbar-title"><i class="fa-solid fa-chart-line"></i> Evaluation</div>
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
                        <h1>My Evaluation</h1>
                        <p class="subtitle">View your performance evaluation submitted by your supervisor or lecturer.</p>
                    </div>
                </section>

                <?php if ($evaluation): ?>
                    <section class="overall-card card">
                        <div>
                            <div class="overall-label">Overall Rating</div>
                            <div class="overall-score"><?= h((string)$evaluation['overall_rating']) ?><span>/10</span></div>
                        </div>
                        <div class="updated-box">
                            <div class="updated-label">Last updated</div>
                            <div class="updated-value"><?= h($evaluation['updated_at'] ?? '-') ?></div>
                        </div>
                    </section>

                    <div class="content-grid">
                        <section class="card">
                            <div class="card-head"><h2>Performance Radar</h2></div>
                            <div class="card-body radar-wrap">
                                <svg class="radar-chart" viewBox="0 0 440 250" role="img" aria-label="Performance radar chart">
                                    <?php foreach ($radarGridPoints as $points): ?>
                                        <polygon class="radar-grid" points="<?= h($points) ?>"></polygon>
                                    <?php endforeach; ?>
                                    <?php foreach ($radarAxes as $axis): ?>
                                        <line class="radar-axis" x1="220" y1="116" x2="<?= h((string)$axis[0]) ?>" y2="<?= h((string)$axis[1]) ?>"></line>
                                    <?php endforeach; ?>
                                    <?php if ($radarPoints): ?>
                                        <polygon class="radar-shape" points="<?= h($radarPoints) ?>"></polygon>
                                    <?php endif; ?>
                                    <?php foreach ($radarLabels as $label): ?>
                                        <text class="radar-label" x="<?= h((string)$label['x']) ?>" y="<?= h((string)$label['y']) ?>" text-anchor="middle"><?= h($label['label']) ?></text>
                                    <?php endforeach; ?>
                                    <?php foreach ($radarTicks as $tick): ?>
                                        <text class="radar-tick" x="<?= h((string)$tick['x']) ?>" y="<?= h((string)$tick['y']) ?>"><?= h((string)$tick['value']) ?></text>
                                    <?php endforeach; ?>
                                </svg>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-head"><h2>Criteria Breakdown</h2></div>
                            <div class="card-body">
                                <div class="criteria-grid">
                                    <?php foreach ($criteria as $criterion): ?>
                                        <div class="criterion">
                                            <p class="criterion-label"><?= h($criterion['label']) ?></p>
                                            <?= $renderStars((int)($evaluation[$criterion['key']] ?? 0)) ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="criterion overall">
                                        <p class="criterion-label">Overall Rating</p>
                                        <?= $renderStars((int)round((float)$evaluation['overall_rating']), (string)$evaluation['overall_rating'] . '/10') ?>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-head"><h2>Evaluator Comments</h2></div>
                            <div class="card-body">
                                <p class="comments"><?= h($evaluation['comments'] !== '' ? $evaluation['comments'] : 'No comments provided.') ?></p>
                            </div>
                        </section>
                    </div>
                <?php else: ?>
                    <section class="card empty-card">
                        <i class="fa-solid fa-chart-line"></i>
                        <strong>No evaluation yet</strong>
                        <p>Your supervisor or lecturer has not submitted an evaluation for you yet. Check back later.</p>
                    </section>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script>
        const body = document.body;
        const darkToggle = document.querySelector('[data-dark-toggle]');
        let storedTheme = 'light';

        try {
            storedTheme = localStorage.getItem('uitm-theme') || 'light';
        } catch (error) {
            storedTheme = 'light';
        }

        if (storedTheme === 'dark') {
            body.classList.add('dark-mode');
            darkToggle?.querySelector('i')?.classList.replace('fa-moon', 'fa-sun');
        }

        darkToggle?.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            try {
                localStorage.setItem('uitm-theme', isDark ? 'dark' : 'light');
            } catch (error) {}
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
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





