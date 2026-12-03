<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function canModifyArticle(array $article): bool
{
    $user = currentUser();
    if (!$user) {
        return false;
    }
    return $user['role'] === 'admin' || (int) $user['id'] === (int) $article['user_id'];
}

function formatDateIndo(string $datetime): string
{
    $timestamp = strtotime($datetime);
    return $timestamp ? date('d M Y, H:i', $timestamp) : $datetime;
}
