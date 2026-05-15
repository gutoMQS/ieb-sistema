<?php
declare(strict_types=1);

function handleLogin(): string
{
    $username = trim((string) ($_POST['usuario'] ?? ''));
    $password = (string) ($_POST['senha'] ?? '');

    if ($username === '' || $password === '') {
        return 'Informe usuário e senha para entrar.';
    }

    try {
        $stmt = db()->prepare('SELECT usuario, nome, email, senha, permissao FROM usuarios WHERE usuario = :usuario LIMIT 1');
        $stmt->execute(['usuario' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'login' => $user['usuario'],
                'nome' => $user['nome'],
                'email' => $user['email'],
                'permissao' => $user['permissao'],
            ];

            redirect('index.php');
        }

        return 'Usuário ou senha inválidos.';
    } catch (Throwable $exception) {
        return 'Não foi possível conectar ao banco de dados.';
    }
}

function handleForgotPassword(): string
{
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Informe um email válido para recuperação.';
    }

    try {
        $stmt = db()->prepare('SELECT usuario, nome, email FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            createPasswordResetAndNotify($user);
        }
    } catch (Throwable $exception) {
        return 'Não foi possível processar a solicitação agora.';
    }

    return 'Se o email estiver cadastrado, enviaremos um link de recuperação.';
}

function createPasswordResetAndNotify(array $user): void
{
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);

    $stmt = db()->prepare('INSERT INTO recuperacoes_senha (usuario, token_hash, expira_em) VALUES (:usuario, :token_hash, DATE_ADD(NOW(), INTERVAL 1 HOUR))');
    $stmt->execute([
        'usuario' => $user['usuario'],
        'token_hash' => $tokenHash,
    ]);

    $link = appUrl('index.php?page=redefinir_senha&token=' . urlencode($token));
    $message = "Olá, {$user['nome']}.\n\nRecebemos uma solicitação para redefinir sua senha no Sistema IEB.\n\nAcesse o link abaixo para criar uma nova senha. Ele expira em 1 hora:\n{$link}\n\nSe você não solicitou esta recuperação, ignore este email.";

    sendSystemEmail($user['email'], 'Recuperação de senha - Sistema IEB', $message);
}

function findValidPasswordReset(string $token): ?array
{
    if ($token === '') {
        return null;
    }

    $stmt = db()->prepare('SELECT r.id, r.usuario, u.nome FROM recuperacoes_senha r INNER JOIN usuarios u ON u.usuario = r.usuario WHERE r.token_hash = :token_hash AND r.usado_em IS NULL AND r.expira_em > NOW() LIMIT 1');
    $stmt->execute(['token_hash' => hash('sha256', $token)]);

    return $stmt->fetch() ?: null;
}

function handleResetPassword(string $token): string
{
    $password = (string) ($_POST['senha'] ?? '');
    $confirmation = (string) ($_POST['confirmacao_senha'] ?? '');
    $reset = findValidPasswordReset($token);

    if (!$reset) {
        return 'Link de recuperação inválido ou expirado.';
    }

    if (mb_strlen($password) < 6) {
        return 'A nova senha deve ter pelo menos 6 caracteres.';
    }

    if ($password !== $confirmation) {
        return 'A confirmação de senha não confere.';
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $updateUser = $pdo->prepare('UPDATE usuarios SET senha = :senha WHERE usuario = :usuario');
        $updateUser->execute([
            'senha' => password_hash($password, PASSWORD_DEFAULT),
            'usuario' => $reset['usuario'],
        ]);

        $updateReset = $pdo->prepare('UPDATE recuperacoes_senha SET usado_em = NOW() WHERE id = :id');
        $updateReset->execute(['id' => $reset['id']]);
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        return 'Não foi possível redefinir a senha agora.';
    }

    flash('Senha redefinida com sucesso. Entre com a nova senha.');
    redirect('index.php');
}

function handleChangeOwnPassword(array $loggedUser): void
{
    $currentPassword = (string) ($_POST['senha_atual'] ?? '');
    $newPassword = (string) ($_POST['nova_senha'] ?? '');
    $confirmation = (string) ($_POST['confirmacao_senha'] ?? '');
    $redirectTo = safeRedirectTarget((string) ($_POST['redirect_to'] ?? 'index.php'));

    if ($currentPassword === '' || $newPassword === '' || $confirmation === '') {
        flash('Preencha a senha atual, a nova senha e a confirmação.', 'error');
        redirect($redirectTo);
    }

    if (mb_strlen($newPassword) < 6) {
        flash('A nova senha deve ter pelo menos 6 caracteres.', 'error');
        redirect($redirectTo);
    }

    if ($newPassword !== $confirmation) {
        flash('A confirmação da nova senha não confere.', 'error');
        redirect($redirectTo);
    }

    $stmt = db()->prepare('SELECT senha FROM usuarios WHERE usuario = :usuario LIMIT 1');
    $stmt->execute(['usuario' => $loggedUser['login'] ?? '']);
    $user = $stmt->fetch();

    if (!$user || !password_verify($currentPassword, $user['senha'])) {
        flash('Senha atual inválida.', 'error');
        redirect($redirectTo);
    }

    $update = db()->prepare('UPDATE usuarios SET senha = :senha WHERE usuario = :usuario');
    $update->execute([
        'senha' => password_hash($newPassword, PASSWORD_DEFAULT),
        'usuario' => $loggedUser['login'],
    ]);

    flash('Senha alterada com sucesso.');
    redirect($redirectTo);
}
