<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$user = current_user();
if (!$user) {
    redirect('login.php');
}

$notice = pull_flash();
$firstName = explode(' ', trim($user['full_name']))[0];

layout_start('Dashboard');
?>
            <span class="eyebrow">Dashboard</span>
            <h1>Welcome, <?= e($firstName) ?>!</h1>
            <p class="subtitle">You're signed in. It's good to have you here.</p>

            <?php if ($notice): ?>
                <div class="alert alert-success" role="status"><?= e($notice) ?></div>
            <?php endif; ?>

            <section class="card">
                <h2>Your account</h2>
                <dl>
                    <div>
                        <dt>Full name</dt>
                        <dd><?= e($user['full_name']) ?></dd>
                    </div>
                    <div>
                        <dt>Email address</dt>
                        <dd><?= e($user['email']) ?></dd>
                    </div>
                    <div>
                        <dt>Account status</dt>
                        <dd class="status"><?= e($user['status']) ?></dd>
                    </div>
                </dl>
            </section>

            <form method="post" action="logout.php">
                <?= csrf_field() ?>
                <button type="submit" class="btn">Sign out</button>
            </form>

            <p class="footnote">You can safely sign out when you're finished.</p>
<?php layout_end();
