<?php
/**
 * @var \App\View\AppView $this
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - InternLog</title>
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
                <h1>Track Your Internship Journey</h1>
                <p>A centralized platform for UiTM students to log daily tasks and for lecturers and supervisors to monitor intern progress.</p>

                <div class="benefits">
                    <div class="benefit">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <div>
                            <strong>For Interns</strong>
                            <span>Log daily tasks, track hours, and bootstrap learning records.</span>
                        </div>
                    </div>
                    <div class="benefit">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <strong>For Lecturers &amp; Supervisors</strong>
                            <span>Review logbooks, monitor progress, and generate reports.</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="copyright">&copy; 2026 Universiti Teknologi MARA</div>
        </aside>

        <section class="form-panel">
            <div class="auth-wrap">
                <nav class="tabs" aria-label="Authentication options">
                    <span class="tab tab-active">Login</span>
                    <?= $this->Html->link(__('Register'), ['action' => 'add'], ['class' => 'tab']) ?>
                </nav>

                <div class="auth-card">
                    <h2>Welcome back</h2>
                    <p class="subtitle">Enter your credentials to access the system.</p>

                    <?= $this->Flash->render() ?>

                    <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <?= $this->Form->control('email', [
                            'required' => true,
                            'type' => 'email',
                            'label' => 'Email',
                            'placeholder' => 'e.g. student@uitm.edu.my',
                            'class' => 'auth-input',
                        ]) ?>
                        <?= $this->Form->control('password', [
                            'required' => true,
                            'type' => 'password',
                            'label' => 'Password',
                            'placeholder' => '••••••••',
                            'class' => 'auth-input',
                        ]) ?>
                    </fieldset>
                    <div class="form-footer">
                        <?= $this->Html->link(__('Forgot password?'), ['action' => 'forgotPassword']) ?>
                    </div>
                    <?= $this->Form->button(__('Sign In'), ['class' => 'submit-button']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>





