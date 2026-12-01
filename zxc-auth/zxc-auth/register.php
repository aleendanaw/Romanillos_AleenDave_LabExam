<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

if (current_user()) {
    redirect('dashboard.php');
}

$errors = [];
$old = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim((string) ($_POST['full_name'] ?? ''));
    $old['email']     = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password         = (string) ($_POST['password'] ?? '');
    $confirm          = (string) ($_POST['confirm_password'] ?? '');

    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }
    if ($old['full_name'] === '') {
        $errors['full_name'] = 'Please enter your full name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Use 8+ characters with a letter and a number.';
    }
    if ($confirm !== $password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if (!$errors) {
        if (find_user($old['email'])) {
            $errors['email'] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        create_user($old['full_name'], $old['email'], $password);
        flash('Account created successfully! Please sign in.');
        redirect('login.php');
    }
}

/** Renders the red inline error under a field. */
function field_error(array $errors, string $key): void
{
    if (isset($errors[$key])) {
        echo '<p class="error-text">' . e($errors[$key]) . '</p>';
    }
}

layout_start('Create account');
?>
            <h1>Create account</h1>
            <p class="subtitle">Fill in the details below to get started.</p>

            <?php if (isset($errors['form'])): ?>
                <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <?= csrf_field() ?>

                <div class="field">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Juan Dela Cruz"
                           value="<?= e($old['full_name']) ?>" autocomplete="name"
                           class="<?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" required>
                    <?php field_error($errors, 'full_name'); ?>
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= e($old['email']) ?>" autocomplete="email"
                           class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>" required>
                    <?php field_error($errors, 'email'); ?>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 8 characters"
                           autocomplete="new-password"
                           class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errors['password'])): ?>
                        <?php field_error($errors, 'password'); ?>
                    <?php else: ?>
                        <p class="hint">Use 8+ characters with a letter and a number</p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="confirm_password">Confirm password</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                           placeholder="Re-enter your password" autocomplete="new-password"
                           class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" required>
                    <?php field_error($errors, 'confirm_password'); ?>
                </div>

                <button type="submit" class="btn">Create account</button>
            </form>

            <p class="footnote">Already have an account? <a href="login.php" class="link strong">Sign in</a></p>
<?php layout_end();
