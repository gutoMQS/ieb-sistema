<?php
declare(strict_types=1);

function handleActivityForm(array $loggedUser): void
{
    requireManageActivities($loggedUser);

    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim((string) ($_POST['nome'] ?? ''));

    try {
        if ($action === 'delete') {
            deleteActivity($id);
            flash('Atividade excluída com sucesso.');
            redirect('index.php?page=atividades');
        }

        validateActivityPayload($name, $id);

        if ($action === 'create') {
            createActivity($name);
            flash('Atividade criada com sucesso.');
            redirect('index.php?page=atividades');
        }

        if ($action === 'update') {
            updateActivity($id, $name);
            flash('Atividade atualizada com sucesso.');
            redirect('index.php?page=atividades');
        }
    } catch (PDOException $exception) {
        $message = $exception->getCode() === '23000'
            ? 'Já existe uma atividade com esse nome.'
            : 'Não foi possível salvar a atividade.';
        flash($message, 'error');
        redirect('index.php?page=atividades' . ($id > 0 ? '&edit=' . $id : ''));
    }

    flash('Ação inválida para atividades.', 'error');
    redirect('index.php?page=atividades');
}

function validateActivityPayload(string $name, int $id): void
{
    if ($name === '') {
        flash('Informe o nome da atividade.', 'error');
        redirect('index.php?page=atividades' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if (mb_strlen($name) > 150) {
        flash('O nome deve ter no máximo 150 caracteres.', 'error');
        redirect('index.php?page=atividades' . ($id > 0 ? '&edit=' . $id : ''));
    }
}

function createActivity(string $name): void
{
    $stmt = db()->prepare('INSERT INTO atividades (nome) VALUES (:nome)');
    $stmt->execute(['nome' => $name]);
}

function updateActivity(int $id, string $name): void
{
    $stmt = db()->prepare('UPDATE atividades SET nome = :nome WHERE id = :id');
    $stmt->execute(['id' => $id, 'nome' => $name]);
}

function deleteActivity(int $id): void
{
    $stmt = db()->prepare('DELETE FROM atividades WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function listActivities(): array
{
    return db()->query('SELECT id, nome FROM atividades ORDER BY nome')->fetchAll();
}

function findActivity(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, nome FROM atividades WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);

    return $stmt->fetch() ?: null;
}
