<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PasswordReset $reset
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - InternLog</title>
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
                <h1>Create A New Password</h1>
                <p>Choose a secure password to continue using InternLog.</p>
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
                    <h2>Reset password</h2>
                    <p class="subtitle">Updating password for <?= h($reset->email) ?>.</p>

                    <?= $this->Flash->render() ?>

                    <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <?= $this->Form->control('password', [
                            'required' => true,
                            'type' => 'password',
                            'label' => 'New Password',
                            'placeholder' => 'Min. 8 characters',
                            'class' => 'auth-input',
                        ]) ?>
                        <?= $this->Form->control('confirm_password', [
                            'required' => true,
                            'type' => 'password',
                            'label' => 'Confirm Password',
                            'placeholder' => 'Re-enter password',
                            'class' => 'auth-input',
                        ]) ?>
                    </fieldset>
                    <?= $this->Form->button(__('Update Password'), ['class' => 'submit-button']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
