<?php
declare(strict_types=1);

function handlePersonForm(array $loggedUser): void
{
    requireManagePeople($loggedUser);

    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            deletePerson($id);
            flash('Pessoa excluída com sucesso.');
            redirect('index.php?page=pessoas');
        }

        $payload = personPayloadFromPost();
        validatePersonPayload($payload, $id);

        if ($action === 'create') {
            createPerson($payload);
            flash('Pessoa criada com sucesso.');
            redirect('index.php?page=pessoas');
        }

        if ($action === 'update') {
            updatePerson($id, $payload);
            flash('Pessoa atualizada com sucesso.');
            redirect('index.php?page=pessoas');
        }
    } catch (PDOException $exception) {
        $message = $exception->getCode() === '23000'
            ? 'Não foi possível salvar por causa de um vínculo existente no cadastro.'
            : 'Não foi possível salvar a pessoa.';
        flash($message, 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }

    flash('Ação inválida para pessoas.', 'error');
    redirect('index.php?page=pessoas');
}

function personPayloadFromPost(): array
{
    return [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'filiacao' => nullIfEmpty($_POST['filiacao'] ?? null),
        'data_nascimento' => nullIfEmpty($_POST['data_nascimento'] ?? null),
        'rg' => nullIfEmpty($_POST['rg'] ?? null),
        'orgao_expedidor_rg' => nullIfEmpty($_POST['orgao_expedidor_rg'] ?? null),
        'cpf' => nullIfEmpty($_POST['cpf'] ?? null),
        'nacionalidade' => nullIfEmpty($_POST['nacionalidade'] ?? null),
        'estado_civil' => nullIfEmpty($_POST['estado_civil'] ?? null),
        'profissao' => nullIfEmpty($_POST['profissao'] ?? null),
        'endereco' => nullIfEmpty($_POST['endereco'] ?? null),
        'bairro' => nullIfEmpty($_POST['bairro'] ?? null),
        'cep' => nullIfEmpty($_POST['cep'] ?? null),
        'cidade' => nullIfEmpty($_POST['cidade'] ?? null),
        'uf' => upperNullIfEmpty($_POST['uf'] ?? null),
        'telefone' => nullIfEmpty($_POST['telefone'] ?? null),
        'celular' => nullIfEmpty($_POST['celular'] ?? null),
        'email' => nullIfEmpty($_POST['email'] ?? null),
        'assistente_legal_id' => intOrNull($_POST['assistente_legal_id'] ?? null),
        'vinculo' => nullIfEmpty($_POST['vinculo'] ?? null),
        'tipo_id' => intOrNull($_POST['tipo_id'] ?? null),
        'ativo' => isset($_POST['ativo']) ? 1 : 0,
        'atividades' => array_values(array_filter(array_map('intval', (array) ($_POST['atividades'] ?? [])))),
    ];
}

function nullIfEmpty(mixed $value): ?string
{
    $value = trim((string) $value);

    return $value === '' ? null : $value;
}

function upperNullIfEmpty(mixed $value): ?string
{
    $value = nullIfEmpty($value);

    return $value === null ? null : strtoupper($value);
}

function intOrNull(mixed $value): ?int
{
    $value = (int) $value;

    return $value > 0 ? $value : null;
}

function validatePersonPayload(array $payload, int $id): void
{
    if ($payload['nome'] === '') {
        flash('Informe o nome da pessoa.', 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if ($payload['cpf'] !== null && !isValidCpf($payload['cpf'])) {
        flash('Informe um CPF válido.', 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if ($payload['email'] !== null && !filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
        flash('Informe um email válido.', 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if ($payload['estado_civil'] !== null && !in_array($payload['estado_civil'], maritalStatusOptions(), true)) {
        flash('Selecione um estado civil válido.', 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }

    if ($payload['uf'] !== null && mb_strlen($payload['uf']) !== 2) {
        flash('UF deve ter 2 caracteres.', 'error');
        redirect('index.php?page=pessoas' . ($id > 0 ? '&edit=' . $id : ''));
    }
}

function maritalStatusOptions(): array
{
    return ['Solteiro', 'Casado', 'Divorciado', 'Viúvo', 'União estável'];
}

function digitsOnly(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

function isValidCpf(string $cpf): bool
{
    $digits = digitsOnly($cpf);

    if (strlen($digits) !== 11 || preg_match('/^(\d)\1{10}$/', $digits)) {
        return false;
    }

    for ($position = 9; $position < 11; $position++) {
        $sum = 0;

        for ($index = 0; $index < $position; $index++) {
            $sum += (int) $digits[$index] * (($position + 1) - $index);
        }

        $checkDigit = ($sum * 10) % 11;
        $checkDigit = $checkDigit === 10 ? 0 : $checkDigit;

        if ($checkDigit !== (int) $digits[$position]) {
            return false;
        }
    }

    return true;
}

function createPerson(array $payload): void
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(personInsertSql());
        $stmt->execute(personSqlParams($payload));
        syncPersonActivities($pdo, (int) $pdo->lastInsertId(), $payload['atividades']);
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function updatePerson(int $id, array $payload): void
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $params = personSqlParams($payload);
        $params['id'] = $id;
        $stmt = $pdo->prepare(personUpdateSql());
        $stmt->execute($params);
        syncPersonActivities($pdo, $id, $payload['atividades']);
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function deletePerson(int $id): void
{
    $stmt = db()->prepare('DELETE FROM pessoas WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function syncPersonActivities(PDO $pdo, int $personId, array $activityIds): void
{
    $delete = $pdo->prepare('DELETE FROM pessoas_atividades WHERE pessoa_id = :pessoa_id');
    $delete->execute(['pessoa_id' => $personId]);

    $insert = $pdo->prepare('INSERT INTO pessoas_atividades (pessoa_id, atividade_id) VALUES (:pessoa_id, :atividade_id)');

    foreach (array_unique($activityIds) as $activityId) {
        $insert->execute(['pessoa_id' => $personId, 'atividade_id' => $activityId]);
    }
}

function personInsertSql(): string
{
    return 'INSERT INTO pessoas (nome, filiacao, data_nascimento, rg, orgao_expedidor_rg, cpf, nacionalidade, estado_civil, profissao, endereco, bairro, cep, cidade, uf, telefone, celular, email, assistente_legal_id, vinculo, tipo_id, ativo)
        VALUES (:nome, :filiacao, :data_nascimento, :rg, :orgao_expedidor_rg, :cpf, :nacionalidade, :estado_civil, :profissao, :endereco, :bairro, :cep, :cidade, :uf, :telefone, :celular, :email, :assistente_legal_id, :vinculo, :tipo_id, :ativo)';
}

function personUpdateSql(): string
{
    return 'UPDATE pessoas SET nome = :nome, filiacao = :filiacao, data_nascimento = :data_nascimento, rg = :rg, orgao_expedidor_rg = :orgao_expedidor_rg, cpf = :cpf, nacionalidade = :nacionalidade, estado_civil = :estado_civil, profissao = :profissao, endereco = :endereco, bairro = :bairro, cep = :cep, cidade = :cidade, uf = :uf, telefone = :telefone, celular = :celular, email = :email, assistente_legal_id = :assistente_legal_id, vinculo = :vinculo, tipo_id = :tipo_id, ativo = :ativo WHERE id = :id';
}

function personSqlParams(array $payload): array
{
    return [
        'nome' => $payload['nome'],
        'filiacao' => $payload['filiacao'],
        'data_nascimento' => $payload['data_nascimento'],
        'rg' => $payload['rg'],
        'orgao_expedidor_rg' => $payload['orgao_expedidor_rg'],
        'cpf' => $payload['cpf'],
        'nacionalidade' => $payload['nacionalidade'],
        'estado_civil' => $payload['estado_civil'],
        'profissao' => $payload['profissao'],
        'endereco' => $payload['endereco'],
        'bairro' => $payload['bairro'],
        'cep' => $payload['cep'],
        'cidade' => $payload['cidade'],
        'uf' => $payload['uf'],
        'telefone' => $payload['telefone'],
        'celular' => $payload['celular'],
        'email' => $payload['email'],
        'assistente_legal_id' => $payload['assistente_legal_id'],
        'vinculo' => $payload['vinculo'],
        'tipo_id' => $payload['tipo_id'],
        'ativo' => $payload['ativo'],
    ];
}

function listPeople(): array
{
    return db()->query("SELECT p.id, p.nome, p.email, p.celular, p.ativo, tp.nome AS tipo_nome, GROUP_CONCAT(a.nome ORDER BY a.nome SEPARATOR ', ') AS atividades
        FROM pessoas p
        LEFT JOIN tipos_pessoa tp ON tp.id = p.tipo_id
        LEFT JOIN pessoas_atividades pa ON pa.pessoa_id = p.id
        LEFT JOIN atividades a ON a.id = pa.atividade_id
        GROUP BY p.id, p.nome, p.email, p.celular, p.ativo, tp.nome
        ORDER BY p.nome")->fetchAll();
}

function listPeopleLookup(?int $ignoreId = null): array
{
    if ($ignoreId === null) {
        return db()->query('SELECT id, nome FROM pessoas ORDER BY nome')->fetchAll();
    }

    $stmt = db()->prepare('SELECT id, nome FROM pessoas WHERE id <> :id ORDER BY nome');
    $stmt->execute(['id' => $ignoreId]);

    return $stmt->fetchAll();
}

function findPerson(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM pessoas WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $person = $stmt->fetch();

    if (!$person) {
        return null;
    }

    $person['atividades'] = listPersonActivityIds($id);

    return $person;
}

function listPersonActivityIds(int $personId): array
{
    $stmt = db()->prepare('SELECT atividade_id FROM pessoas_atividades WHERE pessoa_id = :pessoa_id');
    $stmt->execute(['pessoa_id' => $personId]);

    return array_map('intval', array_column($stmt->fetchAll(), 'atividade_id'));
}

function emptyPerson(): array
{
    return [
        'id' => '',
        'nome' => '',
        'filiacao' => '',
        'data_nascimento' => '',
        'rg' => '',
        'orgao_expedidor_rg' => '',
        'cpf' => '',
        'nacionalidade' => '',
        'estado_civil' => '',
        'profissao' => '',
        'endereco' => '',
        'bairro' => '',
        'cep' => '',
        'cidade' => '',
        'uf' => '',
        'telefone' => '',
        'celular' => '',
        'email' => '',
        'assistente_legal_id' => '',
        'vinculo' => '',
        'tipo_id' => '',
        'ativo' => 1,
        'atividades' => [],
    ];
}
