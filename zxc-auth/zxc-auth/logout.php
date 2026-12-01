<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    // Sign out only; keep registered accounts so you can sign back in.
    unset($_SESSION['user_email']);
    session_regenerate_id(true);
}
redirect('login.php');
