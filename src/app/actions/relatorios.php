<?php
declare(strict_types=1);

function reportPeopleFiltersFromQuery(array $query): array
{
    return [
        'tipo_id' => intOrNull($query['tipo_id'] ?? null),
        'atividades' => array_values(array_filter(array_map('intval', (array) ($query['atividades'] ?? [])))),
        'nascimento_de' => validDateOrNull($query['nascimento_de'] ?? null),
        'nascimento_ate' => validDateOrNull($query['nascimento_ate'] ?? null),
        'ativo' => in_array((string) ($query['ativo'] ?? ''), ['1', '0'], true) ? (string) $query['ativo'] : '',
    ];
}

function validDateOrNull(mixed $value): ?string
{
    $value = trim((string) $value);

    if ($value === '') {
        return null;
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);

    return $date && $date->format('Y-m-d') === $value ? $value : null;
}

function listPeopleReport(array $filters): array
{
    $where = [];
    $params = [];

    if ($filters['tipo_id'] !== null) {
        $where[] = 'p.tipo_id = :tipo_id';
        $params['tipo_id'] = $filters['tipo_id'];
    }

    if ($filters['nascimento_de'] !== null) {
        $where[] = 'p.data_nascimento >= :nascimento_de';
        $params['nascimento_de'] = $filters['nascimento_de'];
    }

    if ($filters['nascimento_ate'] !== null) {
        $where[] = 'p.data_nascimento <= :nascimento_ate';
        $params['nascimento_ate'] = $filters['nascimento_ate'];
    }

    if ($filters['ativo'] !== '') {
        $where[] = 'p.ativo = :ativo';
        $params['ativo'] = (int) $filters['ativo'];
    }

    foreach ($filters['atividades'] as $index => $activityId) {
        $placeholder = 'atividade_' . $index;
        $params[$placeholder] = $activityId;
    }

    if (count($filters['atividades']) > 0) {
        $placeholders = implode(', ', array_map(static fn (int $index): string => ':atividade_' . $index, array_keys($filters['atividades'])));
        $where[] = "EXISTS (
            SELECT 1
            FROM pessoas_atividades paf
            WHERE paf.pessoa_id = p.id
              AND paf.atividade_id IN ({$placeholders})
        )";
    }

    $whereSql = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

    $stmt = db()->prepare("SELECT p.id, p.nome, p.data_nascimento, p.cpf, p.celular, p.email, p.ativo, tp.nome AS tipo_nome,
            GROUP_CONCAT(DISTINCT a.nome ORDER BY a.nome SEPARATOR ', ') AS atividades
        FROM pessoas p
        LEFT JOIN tipos_pessoa tp ON tp.id = p.tipo_id
        LEFT JOIN pessoas_atividades pa ON pa.pessoa_id = p.id
        LEFT JOIN atividades a ON a.id = pa.atividade_id
        {$whereSql}
        GROUP BY p.id, p.nome, p.data_nascimento, p.cpf, p.celular, p.email, p.ativo, tp.nome
        ORDER BY p.nome");
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function reportPeoplePrintQuery(array $filters): string
{
    $query = [
        'page' => 'relatorio_pessoas_imprimir',
        'tipo_id' => $filters['tipo_id'],
        'nascimento_de' => $filters['nascimento_de'],
        'nascimento_ate' => $filters['nascimento_ate'],
        'ativo' => $filters['ativo'],
        'atividades' => $filters['atividades'],
    ];

    return http_build_query(array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []));
}

function reportPeopleHasFilters(array $filters): bool
{
    return $filters['tipo_id'] !== null
        || count($filters['atividades']) > 0
        || $filters['nascimento_de'] !== null
        || $filters['nascimento_ate'] !== null
        || $filters['ativo'] !== '';
}

function formatDateBr(?string $date): string
{
    if ($date === null || $date === '') {
        return '';
    }

    $parsed = DateTime::createFromFormat('Y-m-d', $date);

    return $parsed ? $parsed->format('d/m/Y') : $date;
}

function listProposalPeopleLookup(): array
{
    return db()->query('SELECT id, nome, cpf, email FROM pessoas ORDER BY nome')->fetchAll();
}

function findProposalPerson(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM pessoas WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $person = $stmt->fetch();

    if (!$person) {
        return null;
    }

    $person['assistente_legal'] = null;

    if (!empty($person['assistente_legal_id'])) {
        $assistant = db()->prepare('SELECT * FROM pessoas WHERE id = :id LIMIT 1');
        $assistant->execute(['id' => (int) $person['assistente_legal_id']]);
        $person['assistente_legal'] = $assistant->fetch() ?: null;
    }

    return $person;
}

function proposalPrintQuery(?array $person): string
{
    if (!$person) {
        return '';
    }

    return http_build_query([
        'page' => 'relatorio_proposta_associado_imprimir',
        'pessoa_id' => (int) $person['id'],
        'numero' => trim((string) ($_GET['numero'] ?? '')),
    ]);
}

function personDocumentPrintQuery(?array $person, string $page): string
{
    if (!$person) {
        return '';
    }

    return http_build_query([
        'page' => $page,
        'pessoa_id' => (int) $person['id'],
    ]);
}

function formatCityUf(?string $city, ?string $uf): string
{
    $city = trim((string) $city);
    $uf = trim((string) $uf);

    if ($city === '') {
        return $uf;
    }

    return $uf === '' ? $city : $city . '/' . $uf;
}

function proposalLongDate(?DateTime $date = null): string
{
    $date ??= new DateTime();
    $months = [
        1 => 'janeiro',
        2 => 'fevereiro',
        3 => 'março',
        4 => 'abril',
        5 => 'maio',
        6 => 'junho',
        7 => 'julho',
        8 => 'agosto',
        9 => 'setembro',
        10 => 'outubro',
        11 => 'novembro',
        12 => 'dezembro',
    ];

    return $date->format('d') . ' de ' . $months[(int) $date->format('n')] . ' de ' . $date->format('Y');
}
