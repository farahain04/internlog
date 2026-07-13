<?php
/**
 * @var \App\View\AppView $this
 * @var string|null $resetLink
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/users_login') ?>
</head>
<body>
    <main class="auth-page">
        <aside class="brand-panel">
            <a class="brand-lockup" href="<?= $this->Url->build('/') ?>">
                <span class="brand-icon"><i class="fa-regular fa-map"></i></span>
                <span class="brand-name">InternLog</span>
            </a>

            <section class="panel-copy" aria-label="System benefits">
                <h1>Reset Your Access</h1>
                <p>Recover your account and return to your internship logbook, reviews, and evaluations.</p>
            </section>

            <div class="copyright">&copy; 2026 Universiti Teknologi MARA</div>
        </aside>

        <section class="form-panel">
            <div class="auth-wrap">
                <nav class="tabs" aria-label="Authentication options">
                    <?= $this->Html->link(__('Login'), ['action' => 'login'], ['class' => 'tab']) ?>
                    <?= $this->Html->link(__('Register'), ['action' => 'add'], ['class' => 'tab']) ?>
                </nav>

                <div class="auth-card">
                    <h2>Forgot password</h2>
                    <p class="subtitle">Enter your account email to create a password reset link.</p>

                    <?= $this->Flash->render() ?>

                    <?php if (!empty($resetLink)): ?>
                        <div class="reset-link-box">
                            <strong>Demo reset link</strong>
                            <a href="<?= h($resetLink) ?>"><?= h($resetLink) ?></a>
                        </div>
                    <?php endif; ?>

                    <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <?= $this->Form->control('email', [
                            'required' => true,
                            'type' => 'email',
                            'label' => 'Email',
                            'placeholder' => 'e.g. supervisor@company.com',
                            'class' => 'auth-input',
                        ]) ?>
                    </fieldset>
                    <?= $this->Form->button(__('Create Reset Link'), ['class' => 'submit-button']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
