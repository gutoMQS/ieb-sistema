<?php
declare(strict_types=1);

function handleUserForm(array $loggedUser): void
{
    requireManageUsers($loggedUser);

    $action = (string) ($_POST['action'] ?? '');
    $originalUser = trim((string) ($_POST['original_usuario'] ?? ''));
    $username = trim((string) ($_POST['usuario'] ?? ''));
    $name = trim((string) ($_POST['nome'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $permission = normalizePermission((string) ($_POST['permissao'] ?? 'Somente leitura'));
    $password = (string) ($_POST['senha'] ?? '');

    try {
        if ($action === 'delete') {
            deleteUser($originalUser, $loggedUser);
            flash('Usuário excluído com sucesso.');
            redirect('index.php?page=usuarios');
        }

        validateUserPayload($username, $name, $email, $originalUser);

        if ($action === 'create') {
            createUser($username, $name, $email, $permission, $password);
            flash('Usuário criado com sucesso.');
            redirect('index.php?page=usuarios');
        }

        if ($action === 'update') {
            updateUser($originalUser, $username, $name, $email, $permission, $password, $loggedUser);
            flash('Usuário atualizado com sucesso.');
            redirect('index.php?page=usuarios');
        }
    } catch (PDOException $exception) {
        $message = $exception->getCode() === '23000'
            ? 'Já existe um usuário com esse login.'
            : 'Não foi possível salvar o usuário.';
        flash($message, 'error');
        redirect('index.php?page=usuarios' . ($originalUser !== '' ? '&edit=' . urlencode($originalUser) : ''));
    }

    flash('Ação inválida para usuários.', 'error');
    redirect('index.php?page=usuarios');
}

function normalizePermission(string $permission): string
{
    return in_array($permission, ['Super Usuário', 'Administrador', 'Somente leitura'], true)
        ? $permission
        : 'Somente leitura';
}

function validateUserPayload(string $username, string $name, string $email, string $originalUser): void
{
    if ($username === '' || $name === '' || $email === '') {
        flash('Preencha usuário, nome e email.', 'error');
        redirect('index.php?page=usuarios' . ($originalUser !== '' ? '&edit=' . urlencode($originalUser) : ''));
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('Informe um email válido.', 'error');
        redirect('index.php?page=usuarios' . ($originalUser !== '' ? '&edit=' . urlencode($originalUser) : ''));
    }
}

function createUser(string $username, string $name, string $email, string $permission, string $password): void
{
    if ($password === '') {
        flash('Informe uma senha para o novo usuário.', 'error');
        redirect('index.php?page=usuarios');
    }

    $stmt = db()->prepare('INSERT INTO usuarios (usuario, nome, email, senha, permissao) VALUES (:usuario, :nome, :email, :senha, :permissao)');
    $stmt->execute([
        'usuario' => $username,
        'nome' => $name,
        'email' => $email,
        'senha' => password_hash($password, PASSWORD_DEFAULT),
        'permissao' => $permission,
    ]);
}

function updateUser(string $originalUser, string $username, string $name, string $email, string $permission, string $password, array $loggedUser): void
{
    $params = [
        'usuario' => $username,
        'nome' => $name,
        'email' => $email,
        'permissao' => $permission,
        'original_usuario' => $originalUser,
    ];
    $passwordSql = '';

    if ($password !== '') {
        $passwordSql = ', senha = :senha';
        $params['senha'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $stmt = db()->prepare("UPDATE usuarios SET usuario = :usuario, nome = :nome, email = :email, permissao = :permissao{$passwordSql} WHERE usuario = :original_usuario");
    $stmt->execute($params);

    if ($originalUser === ($loggedUser['login'] ?? '')) {
        $_SESSION['usuario'] = [
            'login' => $username,
            'nome' => $name,
            'email' => $email,
            'permissao' => $permission,
        ];
    }
}

function deleteUser(string $username, array $loggedUser): void
{
    if ($username === ($loggedUser['login'] ?? '')) {
        flash('Você não pode excluir o próprio usuário logado.', 'error');
        redirect('index.php?page=usuarios');
    }

    $stmt = db()->prepare('DELETE FROM usuarios WHERE usuario = :usuario');
    $stmt->execute(['usuario' => $username]);
}

function listUsers(): array
{
    return db()->query('SELECT usuario, nome, email, permissao FROM usuarios ORDER BY nome')->fetchAll();
}

function findUser(string $username): ?array
{
    $stmt = db()->prepare('SELECT usuario, nome, email, permissao FROM usuarios WHERE usuario = :usuario LIMIT 1');
    $stmt->execute(['usuario' => $username]);

    return $stmt->fetch() ?: null;
}
