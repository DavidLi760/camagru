<?php

declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);

    ob_start();
    try {
        require __DIR__ . "/views/$name.php";
    } finally {
        $content = ob_get_clean();
    }

    require __DIR__ . '/views/layout.php';
}

function redirect(string $path): never
{
    header("Location: $path", true, 303);
    exit;
}

function input(string $name): string
{
    $value = $_POST[$name] ?? '';

    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : '';
}

function queryInt(string $name): int
{
    $value = $_GET[$name] ?? '';

    return is_string($value) ? (int) $value : 0;
}

function formatDate(string $date): string
{
    return (new DateTimeImmutable($date, new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Europe/Paris'))
        ->format('d/m/Y à H:i');
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function takeFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrfIsValid(): bool
{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], input('csrf'));
}

function currentUser(): ?array
{
    static $user = false;

    if ($user === false) {
        $user = isset($_SESSION['user_id']) ? User::findById($_SESSION['user_id']) : null;

        if ($user !== null && !hash_equals(sessionKey($user), $_SESSION['key'] ?? '')) {
            $user = null;
        }
    }

    return $user;
}

function sessionKey(array $user): string
{
    return hash('sha256', $user['password_hash']);
}

function requireUser(): array
{
    $user = currentUser();

    if ($user === null) {
        flash('Connecte-toi pour accéder à cette page.');
        redirect('/login');
    }

    return $user;
}

function sendMail(string $to, string $subject, string $text): bool
{
    return mail($to, mb_encode_mimeheader($subject, 'UTF-8'), chunk_split(base64_encode($text)), [
        'From' => 'Camagru <no-reply@camagru.local>',
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ]);
}
