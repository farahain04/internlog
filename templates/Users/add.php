<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->disableAutoLayout();
$now = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?= $this->Html->css('pages/users_add') ?>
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
                <p>A centralised platform for UiTM students to log daily tasks and for lecturers and supervisors to monitor intern progress.</p>

                <div class="benefits">
                    <div class="benefit">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <div>
                            <strong>For Interns</strong>
                            <span>Log daily tasks, track hours, and build your internship record.</span>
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
                    <?= $this->Html->link(__('Login'), ['action' => 'login'], ['class' => 'tab']) ?>
                    <span class="tab tab-active">Register</span>
                </nav>

                <div class="auth-card">
                    <h2>Create account</h2>
                    <p class="subtitle">Your role is detected automatically from your email address.</p>

                    <?= $this->Flash->render() ?>

                    <?= $this->Form->create($user, ['class' => 'register-form', 'type' => 'file']) ?>
                    <fieldset>
                        <?= $this->Form->control('name', [
                            'required' => true,
                            'label' => 'Full Name',
                            'placeholder' => 'e.g. AHMAD BIN ALI',
                            'class' => 'auth-input',
                            'pattern' => '[^a-z]+',
                            'title' => 'Please use CAPITAL LETTERS only.',
                            'style' => 'text-transform: uppercase;',
                        ]) ?>
                        <?= $this->Form->control('email', [
                            'required' => true,
                            'type' => 'email',
                            'label' => 'Email',
                            'placeholder' => 'e.g. 2025143537@student.uitm.edu.my',
                            'class' => 'auth-input',
                        ]) ?>
                        <?= $this->Form->control('profile_picture_upload', [
                            'type' => 'file',
                            'mapped' => false,
                            'label' => 'Profile Picture',
                            'accept' => 'image/jpeg,image/png,image/gif,image/webp',
                            'class' => 'auth-input file-input',
                        ]) ?>
                        <?= $this->Form->control('password', [
                            'required' => true,
                            'type' => 'password',
                            'label' => 'Password',
                            'placeholder' => 'Min. 8 characters',
                            'class' => 'auth-input',
                        ]) ?>
                        <?= $this->Form->control('confirm_password', [
                            'type' => 'password',
                            'mapped' => false,
                            'label' => 'Confirm Password',
                            'placeholder' => 'Re-enter password',
                            'class' => 'auth-input',
                        ]) ?>

                        <label class="terms-row">
                            <input type="checkbox" name="terms" value="1" required>
                            <span>
                                I agree to the
                                <?= $this->Html->link('User Agreement', '/user-agreement', ['target' => '_blank', 'rel' => 'noopener']) ?>
                                and
                                <?= $this->Html->link('Privacy Policy', '/privacy-policy', ['target' => '_blank', 'rel' => 'noopener']) ?>.
                            </span>
                        </label>

                        <?= $this->Form->hidden('created_at', ['value' => $now]) ?>
                        <?= $this->Form->hidden('modified_at', ['value' => $now]) ?>
                    </fieldset>

                    <?= $this->Form->button(__('Create Account'), ['class' => 'submit-button']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </section>
    </main>
    <script>
        (function () {
            var nameInput = document.querySelector('input[name="name"]');
            if (nameInput) {
                nameInput.addEventListener('input', function () {
                    var cursorStart = nameInput.selectionStart;
                    var cursorEnd = nameInput.selectionEnd;
                    nameInput.value = nameInput.value.toUpperCase();
                    nameInput.setSelectionRange(cursorStart, cursorEnd);
                });
            }
        }());
    </script>
</body>
</html>





