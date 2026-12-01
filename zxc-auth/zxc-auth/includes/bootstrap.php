<?php
declare(strict_types=1);

session_start();

/** Registered accounts live in the session: $_SESSION['users'][email] = [...] */
function find_user(string $email): ?array
{
    return $_SESSION['users'][strtolower($email)] ?? null;
}

function create_user(string $fullName, string $email, string $password): void
{
    $email = strtolower($email);
    $_SESSION['users'][$email] = [
        'full_name'     => $fullName,
        'email'         => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'status'        => 'Active',
    ];
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/** Store a one-time message (e.g. "Account created successfully"). */
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function pull_flash(): ?string
{
    $msg = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $msg;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

function current_user(): ?array
{
    $email = $_SESSION['user_email'] ?? null;
    return $email ? find_user($email) : null;
}
