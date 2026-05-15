<?php
declare(strict_types=1);

function handlePersonTypeForm(array $loggedUser): void
{
    requireManagePersonTypes($loggedUser);

    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim((string) ($_POST['nome'] ?? ''));

    try {
        if ($action === 'delete') {
            deletePersonType($id);
            flash('Tipo de pessoa excluído com sucesso.');
            redirect('index.php?page=tipos_pessoa');
        }

        validatePersonTypePayload($name, $id);

        if ($action === 'create') {
            createPersonType($name);
            flash('Tipo de pessoa criado com sucesso.');
            redirect('index.php?page=tipos_pessoa');
        }

        if ($action === 'update') {
            updatePersonType($id, $name);
            flash('Tipo de pessoa atualizado com sucesso.');
            redirect('index.php?page=tipos_pessoa');
        }
    } catch (PDOException $exception) {
        $message = $exception->getCode() === '23000'
            ? 'Já existe um tipo de pessoa com esse nome.'
            : 'Não foi possível salvar o tipo de pessoa.';
        flash($message, 'error');
        redirect('index.php?page=tipos_pessoa' . ($id > 0 ? '&edit=' . $id : ''));
    }

    flash('Ação inválida para tipos de pessoa.', 'error');
    redirect('index.php?page=tipos_pessoa');
}

function validatePersonTypePayload(string $name, int $id): void
{
    if ($name === '') {
        flash('Informe o nome do tipo de pessoa.', 'error');
        redirect('index.php?page=tipos_pessoa' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if (mb_strlen($name) > 50) {
        flash('O nome deve ter no máximo 50 caracteres.', 'error');
        redirect('index.php?page=tipos_pessoa' . ($id > 0 ? '&edit=' . $id : ''));
    }
}

function createPersonType(string $name): void
{
    $stmt = db()->prepare('INSERT INTO tipos_pessoa (nome) VALUES (:nome)');
    $stmt->execute(['nome' => $name]);
}

function updatePersonType(int $id, string $name): void
{
    $stmt = db()->prepare('UPDATE tipos_pessoa SET nome = :nome WHERE id = :id');
    $stmt->execute(['id' => $id, 'nome' => $name]);
}

function deletePersonType(int $id): void
{
    $stmt = db()->prepare('DELETE FROM tipos_pessoa WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function listPersonTypes(): array
{
    return db()->query('SELECT id, nome FROM tipos_pessoa ORDER BY nome')->fetchAll();
}

function findPersonType(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, nome FROM tipos_pessoa WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);

    return $stmt->fetch() ?: null;
}
