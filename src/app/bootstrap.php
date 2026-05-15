<?php
declare(strict_types=1);

session_start();

const DB_HOST = 'db';
const DB_NAME = 'ieb';
const DB_USER = 'ieb_user';
const DB_PASS = 'ieb_pass';
const APP_URL = 'http://127.0.0.1:8080';
const MAIL_FROM = 'nao-responda@ieb.local';
const MAIL_FROM_NAME = 'Sistema IEB';

function db(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';

    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $first = mb_substr($parts[0] ?? 'U', 0, 1);
    $second = mb_substr($parts[1] ?? '', 0, 1);

    return mb_strtoupper($first . $second);
}

function redirect(string $target = 'index.php'): void
{
    header('Location: ' . $target);
    exit;
}

function safeRedirectTarget(string $target): string
{
    $target = trim($target);

    if ($target === '' || str_starts_with($target, 'http') || str_starts_with($target, '//') || str_contains($target, "\n") || str_contains($target, "\r")) {
        return 'index.php';
    }

    return $target;
}

function currentUser(): ?array
{
    static $currentUser = null;

    if (!isset($_SESSION['usuario'])) {
        $currentUser = null;
        return null;
    }

    if ($currentUser !== null) {
        return $currentUser;
    }

    $login = (string) ($_SESSION['usuario']['login'] ?? '');

    if ($login === '') {
        return $_SESSION['usuario'];
    }

    try {
        $stmt = db()->prepare('SELECT usuario, nome, email, permissao FROM usuarios WHERE usuario = :usuario LIMIT 1');
        $stmt->execute(['usuario' => $login]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['usuario'] = [
                'login' => $user['usuario'],
                'nome' => $user['nome'],
                'email' => $user['email'],
                'permissao' => $user['permissao'],
            ];
        }
    } catch (Throwable $exception) {
    }

    $currentUser = $_SESSION['usuario'];

    return $currentUser;
}

function userPermission(?array $user): string
{
    return (string) ($user['permissao'] ?? '');
}

function isSuperUser(?array $user): bool
{
    return userPermission($user) === 'Super Usuário';
}

function isAdmin(?array $user): bool
{
    return userPermission($user) === 'Administrador';
}

function canViewPeople(?array $user): bool
{
    return in_array(userPermission($user), ['Super Usuário', 'Administrador', 'Somente leitura'], true);
}

function canManagePeople(?array $user): bool
{
    return in_array(userPermission($user), ['Super Usuário', 'Administrador'], true);
}

function canManageActivities(?array $user): bool
{
    return in_array(userPermission($user), ['Super Usuário', 'Administrador'], true);
}

function canViewPersonTypes(?array $user): bool
{
    return in_array(userPermission($user), ['Super Usuário', 'Somente leitura'], true);
}

function canManagePersonTypes(?array $user): bool
{
    return isSuperUser($user);
}

function canManageUsers(?array $user): bool
{
    return isSuperUser($user);
}

function canViewReports(?array $user): bool
{
    return in_array(userPermission($user), ['Super Usuário', 'Administrador', 'Somente leitura'], true);
}

function requireAccess(bool $allowed, string $message = 'Você não tem permissão para acessar esta área.'): void
{
    if (!$allowed) {
        flash($message, 'error');
        redirect('index.php');
    }
}

function requireManagePeople(?array $user): void
{
    requireAccess(canManagePeople($user), 'Você não tem permissão para alterar pessoas.');
}

function requireManageActivities(?array $user): void
{
    requireAccess(canManageActivities($user), 'Você não tem permissão para alterar atividades.');
}

function requireManagePersonTypes(?array $user): void
{
    requireAccess(canManagePersonTypes($user), 'Você não tem permissão para alterar tipos de pessoa.');
}

function requireManageUsers(?array $user): void
{
    requireAccess(canManageUsers($user), 'Acesso permitido apenas para Super Usuário.');
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function consumeFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
    redirect('index.php');
}

function appUrl(string $path = 'index.php'): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

function sendSystemEmail(string $to, string $subject, string $message): bool
{
    $headers = [
        'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM . '>',
        'Reply-To: ' . MAIL_FROM,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    if (function_exists('mail') && @mail($to, $subject, $message, implode("\r\n", $headers))) {
        return true;
    }

    $storagePath = __DIR__ . '/../storage';
    if (!is_dir($storagePath)) {
        mkdir($storagePath, 0775, true);
    }

    $log = sprintf(
        "[%s]\nTo: %s\nSubject: %s\n%s\n\n",
        date('Y-m-d H:i:s'),
        $to,
        $subject,
        $message
    );

    file_put_contents($storagePath . '/mail.log', $log, FILE_APPEND);

    return false;
}
