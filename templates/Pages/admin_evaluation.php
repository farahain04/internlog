<?php
/**
 * @var \App\View\AppView $this
 * @var array $pendingInterns
 * @var array $evaluatedInterns
 * @var float|null $averageRating
 * @var bool $canEvaluate
 * @var bool $isLecturerView
 */
$this->disableAutoLayout();
$currentUser = $this->getRequest()->getAttribute('identity');
$canEvaluate = $canEvaluate ?? false;
$isLecturerView = $isLecturerView ?? false;
$adminName = $currentUser->name ?? $currentUser->email ?? 'Admin';
$adminEmail = $currentUser->email ?? 'admin@uitm.edu.my';
$adminInitial = strtoupper(substr((string)$adminName, 0, 1));
$criteria = [
    'technical_skills' => 'Technical Skills',
    'communication' => 'Communication',
    'punctuality' => 'Punctuality',
    'teamwork' => 'Teamwork',
    'problem_solving' => 'Problem Solving',
];
$navItems = [
    ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/admin/dashboard'],
    ['label' => 'Logbook', 'icon' => 'fa-clipboard-list', 'url' => '/admin/logbook'],
    ['label' => 'Interns', 'icon' => 'fa-users', 'url' => '/admin/interns'],
    ['label' => 'Companies', 'icon' => 'fa-building', 'url' => '/admin/companies'],
    ['label' => 'Evaluation', 'icon' => 'fa-chart-line', 'url' => '/admin/evaluation', 'active' => true],
    ['label' => 'Profile', 'icon' => 'fa-user', 'url' => '/admin/profile'],
];
$defaultScores = array_fill_keys(array_keys($criteria), 5);
$scoreJson = function (array $scores) use ($defaultScores): string {
    return h(json_encode(array_merge($defaultScores, $scores)));
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Evaluation - InternLog</title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?= $this->Html->css('pages/admin_evaluation') ?>
    <?= $this->Html->css('pages/mobile_sidebar') ?>
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="sidebar-brand" href="<?= $this->Url->build('/admin/dashboard') ?>">
                <span class="brand-icon"><i class="fa-regular fa-map"></i></span>
                <span class="brand-title"><strong>InternLog</strong><span>Admin Portal</span></span>
            </a>
            <nav class="sidebar-nav" aria-label="Admin navigation">
                <?php foreach ($navItems as $item): ?>
                    <a class="nav-item <?= !empty($item['active']) ? 'active' : '' ?>" href="<?= $this->Url->build($item['url']) ?>">
                        <i class="fa-solid <?= h($item['icon']) ?>"></i><span><?= h($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="content-shell">
            <header class="topbar">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Open sidebar" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
                <div class="topbar-title"><i class="fa-solid fa-graduation-cap"></i> Evaluation</div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fa-regular fa-moon"></i></button>
                    <div class="topbar-menu">
                        <?= $this->element('notifications_dropdown') ?>
                    </div>
                    <div class="topbar-menu">
                        <?= $this->element('topbar_avatar') ?>
                        <div class="dropdown" data-menu="profile">
                            <div class="dropdown-head"><strong><?= h($adminName) ?></strong><span><?= h($adminEmail) ?></span></div>
                            <a class="dropdown-link" href="<?= $this->Url->build('/admin/profile') ?>"><i class="fa-regular fa-user"></i> View Profile</a>
                            <a class="dropdown-link danger" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main">
                <div class="main-inner">
                    <section class="page-heading">
                        <h1>Intern Evaluation</h1>
                        <p><?= $canEvaluate ? 'Rate each intern across 5 performance criteria.' : 'View supervisor evaluations for your assigned interns.' ?></p>
                    </section>

                    <?= $this->Flash->render() ?>

                    <section class="stats-grid">
                        <div class="card stat-card"><p class="stat-label">Total Interns</p><p class="stat-value"><?= count($pendingInterns) + count($evaluatedInterns) ?></p></div>
                        <div class="card stat-card"><p class="stat-label">Evaluated</p><p class="stat-value primary"><?= count($evaluatedInterns) ?></p></div>
                        <div class="card stat-card"><p class="stat-label">Avg Rating</p><p class="stat-value"><?= $averageRating === null ? '&mdash;' : h((string)$averageRating) . '/10' ?></p></div>
                    </section>

                    <?php if (!empty($evaluatedInterns)): ?>
                        <section class="card">
                            <div class="section-head"><h2>Evaluated Interns</h2></div>
                            <div class="table-scroll">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Intern</th>
                                            <?php foreach ($criteria as $label): ?>
                                                <th><?= h($label) ?></th>
                                            <?php endforeach; ?>
                                            <th>Overall</th>
                                            <th>Updated</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($evaluatedInterns as $intern): ?>
                                            <tr>
                                                <td><strong><?= h($intern['name']) ?></strong><br><span class="muted"><?= h($intern['email']) ?></span></td>
                                                <?php foreach (array_keys($criteria) as $key): ?>
                                                    <td class="score"><?= h((string)$intern['scores'][$key]) ?><span>/10</span></td>
                                                <?php endforeach; ?>
                                                <td class="overall"><?= h((string)round((float)$intern['overall_rating'], 1)) ?><span>/10</span></td>
                                                <td class="muted"><?= h($intern['updated']) ?></td>
                                                <td>
                                                    <span class="row-actions">
                                                        <button class="text-button" type="button"
                                                            data-eval-open="view"
                                                            data-id="<?= h((string)$intern['id']) ?>"
                                                            data-name="<?= h($intern['name']) ?>"
                                                            data-email="<?= h($intern['email']) ?>"
                                                            data-company="<?= h((string)$intern['company']) ?>"
                                                            data-comments="<?= h($intern['comments']) ?>"
                                                            data-updated="<?= h($intern['updated']) ?>"
                                                            data-scores="<?= $scoreJson($intern['scores']) ?>">
                                                            <i class="fa-regular fa-clipboard-list"></i> View
                                                        </button>
                                                        <?php if ($canEvaluate): ?>
                                                            <button class="text-button" type="button"
                                                                data-eval-open="edit"
                                                                data-id="<?= h((string)$intern['id']) ?>"
                                                                data-name="<?= h($intern['name']) ?>"
                                                                data-email="<?= h($intern['email']) ?>"
                                                                data-company="<?= h((string)$intern['company']) ?>"
                                                                data-comments="<?= h($intern['comments']) ?>"
                                                                data-updated="<?= h($intern['updated']) ?>"
                                                                data-scores="<?= $scoreJson($intern['scores']) ?>">
                                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                                            </button>
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if ($canEvaluate): ?>
                        <section class="card">
                            <div class="section-head"><h2><?= count($pendingInterns) > 0 ? 'Pending Evaluation (' . count($pendingInterns) . ')' : 'All Interns Evaluated' ?></h2></div>
                            <?php if (empty($pendingInterns)): ?>
                                <div class="empty-state"><i class="fa-regular fa-clipboard"></i><p>All assigned interns have been evaluated.</p></div>
                            <?php else: ?>
                                <div class="pending-list">
                                    <?php foreach ($pendingInterns as $intern): ?>
                                        <div class="pending-row">
                                            <span class="intern-name"><strong><?= h($intern['name']) ?></strong><span><?= h($intern['email']) ?><?= $intern['company'] ? ' &middot; ' . h($intern['company']) : '' ?></span></span>
                                            <button class="action-button" type="button"
                                                data-eval-open="edit"
                                                data-id="<?= h((string)$intern['id']) ?>"
                                                data-name="<?= h($intern['name']) ?>"
                                                data-email="<?= h($intern['email']) ?>"
                                                data-company="<?= h((string)$intern['company']) ?>"
                                                data-comments=""
                                                data-updated="-"
                                                data-scores="<?= $scoreJson([]) ?>">
                                                <i class="fa-solid fa-chart-line"></i> Evaluate
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>
                    <?php elseif (empty($evaluatedInterns)): ?>
                        <section class="card">
                            <div class="empty-state"><i class="fa-regular fa-clipboard"></i><p>No supervisor evaluations are available for your assigned interns yet.</p></div>
                        </section>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <div class="modal-backdrop" data-evaluation-modal aria-hidden="true">
        <section class="modal" role="dialog" aria-modal="true" aria-labelledby="evaluation-title">
            <?= $this->Form->create(null, ['url' => '/admin/evaluation', 'id' => 'evaluation-form']) ?>
                <div class="modal-head">
                    <h3 id="evaluation-title">Evaluation</h3>
                    <button class="modal-close" type="button" data-modal-close aria-label="Close">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="intern_id" data-field="intern_id">
                    <div class="radar-panel">
                        <svg width="430" height="230" viewBox="0 0 430 230" data-radar aria-label="Evaluation radar chart"></svg>
                    </div>

                    <div data-view-panel>
                        <div class="score-grid" data-score-grid></div>
                        <div class="overall-box"><span>Overall Rating</span><strong data-overall>0</strong><small>/10</small></div>
                        <div><p class="muted">Comments</p><div class="modal-comments" data-view-comments>-</div></div>
                        <p class="muted" style="text-align:right">Last updated: <span data-updated>-</span></p>
                    </div>

                    <div data-edit-panel hidden>
                        <?php foreach ($criteria as $key => $label): ?>
                            <div class="rating-row">
                                <label for="rating-<?= h($key) ?>"><?= h($label) ?></label>
                                <input id="rating-<?= h($key) ?>" name="<?= h($key) ?>" type="range" min="1" max="10" value="5" data-rating="<?= h($key) ?>">
                                <span class="rating-value" data-rating-value="<?= h($key) ?>">5</span>
                            </div>
                        <?php endforeach; ?>
                        <div class="overall-box"><span>Overall Rating</span><strong data-edit-overall>5</strong><small>/10</small></div>
                        <label for="evaluation-comments">Comments (optional)</label>
                        <textarea id="evaluation-comments" name="comments" data-field="comments" placeholder="Feedback for the intern..."></textarea>
                    </div>

                    <div class="modal-foot">
                        <button class="action-button ghost" type="button" data-modal-close data-cancel-button>Close</button>
                        <?php if ($canEvaluate): ?>
                            <button class="action-button" type="button" data-switch-edit><i class="fa-regular fa-pen-to-square"></i> Edit</button>
                            <button class="action-button" type="submit" data-save-button hidden>Save Evaluation</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?= $this->Form->end() ?>
        </section>
    </div>

    <script>
        (function () {
            var labels = <?= json_encode(array_values($criteria)) ?>;
            var keys = <?= json_encode(array_keys($criteria)) ?>;
            var canEvaluate = <?= json_encode((bool)$canEvaluate) ?>;
            var body = document.body;
            var themeButton = document.querySelector('[data-theme-toggle]');
            var modal = document.querySelector('[data-evaluation-modal]');
            var form = document.getElementById('evaluation-form');
            var title = document.getElementById('evaluation-title');
            var viewPanel = document.querySelector('[data-view-panel]');
            var editPanel = document.querySelector('[data-edit-panel]');
            var scoreGrid = document.querySelector('[data-score-grid]');
            var comments = document.querySelector('[data-field="comments"]');
            var viewComments = document.querySelector('[data-view-comments]');
            var updated = document.querySelector('[data-updated]');
            var overall = document.querySelector('[data-overall]');
            var editOverall = document.querySelector('[data-edit-overall]');
            var switchEdit = document.querySelector('[data-switch-edit]');
            var saveButton = document.querySelector('[data-save-button]');
            var cancelButton = document.querySelector('[data-cancel-button]');
            var currentData = null;

            function safeThemeGet() {
                try { return localStorage.getItem('admin-theme') || 'light'; } catch (error) { return 'light'; }
            }
            function setTheme(theme) {
                var isDark = theme === 'dark';
                body.classList.toggle('dark-theme', isDark);
                if (themeButton) {
                    themeButton.classList.toggle('active', isDark);
                    themeButton.innerHTML = isDark ? '<i class="fa-regular fa-sun"></i>' : '<i class="fa-regular fa-moon"></i>';
                }
                try { localStorage.setItem('admin-theme', theme); } catch (error) {}
            }
            setTheme(safeThemeGet() === 'dark' ? 'dark' : 'light');
            if (themeButton) {
                themeButton.addEventListener('click', function () {
                    setTheme(body.classList.contains('dark-theme') ? 'light' : 'dark');
                });
            }

            function centerPoints(values) {
                var cx = 215;
                var cy = 116;
                var radius = 78;
                return values.map(function (value, index) {
                    var angle = (-90 + index * 72) * Math.PI / 180;
                    var size = radius * (Number(value) / 10);
                    return [cx + Math.cos(angle) * size, cy + Math.sin(angle) * size];
                });
            }
            function outerPoints(scale) {
                return centerPoints([scale, scale, scale, scale, scale]);
            }
            function pointsAttr(points) {
                return points.map(function (point) { return point[0].toFixed(1) + ',' + point[1].toFixed(1); }).join(' ');
            }
            function drawRadar(scores) {
                var svg = document.querySelector('[data-radar]');
                if (!svg) { return; }
                var values = keys.map(function (key) { return scores[key] || 5; });
                var html = '';
                [2, 4, 6, 8, 10].forEach(function (scale) {
                    html += '<polygon class="radar-grid" points="' + pointsAttr(outerPoints(scale)) + '"></polygon>';
                });
                outerPoints(10).forEach(function (point) {
                    html += '<line class="radar-axis" x1="215" y1="116" x2="' + point[0].toFixed(1) + '" y2="' + point[1].toFixed(1) + '"></line>';
                });
                html += '<polygon class="radar-shape" points="' + pointsAttr(centerPoints(values)) + '"></polygon>';
                labels.forEach(function (label, index) {
                    var point = outerPoints(11.7)[index];
                    html += '<text class="radar-label" x="' + point[0].toFixed(1) + '" y="' + point[1].toFixed(1) + '" text-anchor="middle">' + label + '</text>';
                });
                [0, 2, 4, 6, 8, 10].forEach(function (tick) {
                    var y = 116 - (78 * tick / 10);
                    html += '<text class="radar-label" x="220" y="' + y.toFixed(1) + '">' + tick + '</text>';
                });
                svg.innerHTML = html;
            }
            function getScoresFromInputs() {
                var scores = {};
                keys.forEach(function (key) {
                    var input = document.querySelector('[data-rating="' + key + '"]');
                    scores[key] = input ? Number(input.value) : 5;
                });
                return scores;
            }
            function average(scores) {
                return (keys.reduce(function (sum, key) { return sum + Number(scores[key] || 0); }, 0) / keys.length).toFixed(1).replace('.0', '');
            }
            function renderView(data) {
                scoreGrid.innerHTML = '';
                keys.forEach(function (key, index) {
                    var score = Number(data.scores[key] || 5);
                    var stars = Array(score + 1).join('&#9733;');
                    scoreGrid.innerHTML += '<div class="score-card"><label>' + labels[index] + '</label><span class="stars">' + stars + '</span><span class="score-number">' + score + '/10</span></div>';
                });
                overall.textContent = average(data.scores);
                viewComments.textContent = data.comments || '-';
                updated.textContent = data.updated || '-';
                drawRadar(data.scores);
            }
            function setMode(mode) {
                if (!canEvaluate) {
                    mode = 'view';
                }
                var isEdit = mode === 'edit';
                viewPanel.hidden = isEdit;
                editPanel.hidden = !isEdit;
                if (switchEdit) {
                    switchEdit.hidden = isEdit || !canEvaluate;
                }
                if (saveButton) {
                    saveButton.hidden = !isEdit || !canEvaluate;
                }
                cancelButton.textContent = isEdit ? 'Cancel' : 'Close';
                title.textContent = (isEdit ? 'Evaluate: ' : '') + (currentData ? currentData.name : 'Evaluation');
                if (isEdit && currentData) {
                    keys.forEach(function (key) {
                        var input = document.querySelector('[data-rating="' + key + '"]');
                        var value = document.querySelector('[data-rating-value="' + key + '"]');
                        var score = currentData.scores[key] || 5;
                        if (input) { input.value = score; }
                        if (value) { value.textContent = score; }
                    });
                    comments.value = currentData.comments || '';
                    editOverall.textContent = average(currentData.scores);
                    drawRadar(currentData.scores);
                }
            }
            function openModal(button) {
                currentData = {
                    id: button.getAttribute('data-id'),
                    name: button.getAttribute('data-name') || 'Intern',
                    email: button.getAttribute('data-email') || '',
                    company: button.getAttribute('data-company') || '',
                    comments: button.getAttribute('data-comments') || '',
                    updated: button.getAttribute('data-updated') || '-',
                    scores: JSON.parse(button.getAttribute('data-scores') || '{}')
                };
                form.querySelector('[data-field="intern_id"]').value = currentData.id;
                renderView(currentData);
                setMode(button.getAttribute('data-eval-open') === 'view' ? 'view' : 'edit');
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
            }

            if (form) {
                form.addEventListener('submit', function () {
                    if (currentData) {
                        form.querySelector('[data-field="intern_id"]').value = currentData.id;
                    }
                    var scores = getScoresFromInputs();
                    keys.forEach(function (key) {
                        var input = document.querySelector('[data-rating="' + key + '"]');
                        if (input) {
                            input.value = scores[key];
                        }
                    });
                    if (saveButton) {
                        saveButton.disabled = true;
                        saveButton.textContent = 'Saving...';
                    }
                });
            }

            document.addEventListener('click', function (event) {
                var evalButton = event.target.closest('[data-eval-open]');
                if (evalButton) {
                    event.preventDefault();
                    openModal(evalButton);
                    return;
                }
                var menuButton = event.target.closest('[data-menu-toggle]');
                if (menuButton) {
                    var menuName = menuButton.getAttribute('data-menu-toggle');
                    var menu = document.querySelector('[data-menu="' + menuName + '"]');
                    var isOpen = menu && menu.classList.contains('open');
                    document.querySelectorAll('.dropdown.open').forEach(function (openMenu) { openMenu.classList.remove('open'); });
                    document.querySelectorAll('[data-menu-toggle]').forEach(function (toggle) {
                        toggle.classList.remove('active');
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                    if (menu && !isOpen) {
                        menu.classList.add('open');
                        menuButton.classList.add('active');
                        menuButton.setAttribute('aria-expanded', 'true');
                    }
                    event.stopPropagation();
                    return;
                }
                if (event.target.closest('[data-modal-close]')) {
                    modal.classList.remove('open');
                    modal.setAttribute('aria-hidden', 'true');
                    return;
                }
                if (event.target.closest('[data-switch-edit]')) {
                    setMode('edit');
                    return;
                }
                document.querySelectorAll('.dropdown.open').forEach(function (menu) { menu.classList.remove('open'); });
            });
            document.querySelectorAll('[data-rating]').forEach(function (input) {
                input.addEventListener('input', function () {
                    var value = document.querySelector('[data-rating-value="' + input.getAttribute('data-rating') + '"]');
                    if (value) { value.textContent = input.value; }
                    var scores = getScoresFromInputs();
                    editOverall.textContent = average(scores);
                    drawRadar(scores);
                });
            });
        }());
    </script>
    <?= $this->Html->script('mobile_sidebar') ?>
</body>
</html>





