<?php
declare(strict_types=1);

function dashboardActivePeopleCount(): int
{
    return (int) db()->query('SELECT COUNT(*) AS total FROM pessoas WHERE ativo = 1')->fetch()['total'];
}

function dashboardInactivePeopleCount(): int
{
    return (int) db()->query('SELECT COUNT(*) AS total FROM pessoas WHERE ativo <> 1')->fetch()['total'];
}

function dashboardStudentActivityDistribution(): array
{
    $sql = "SELECT COALESCE(a.nome, 'Sem atividade') AS nome, COUNT(DISTINCT p.id) AS total
        FROM pessoas p
        INNER JOIN tipos_pessoa tp ON tp.id = p.tipo_id
        LEFT JOIN pessoas_atividades pa ON pa.pessoa_id = p.id
        LEFT JOIN atividades a ON a.id = pa.atividade_id
        WHERE tp.nome = 'Aluno' AND p.ativo = 1
        GROUP BY COALESCE(a.nome, 'Sem atividade')
        ORDER BY total DESC, nome";

    return db()->query($sql)->fetchAll();
}

function pieSegments(array $rows): array
{
    $total = array_sum(array_map(static fn (array $row): int => (int) $row['total'], $rows));

    if ($total === 0) {
        return [];
    }

    $colors = ['#087fa4', '#c6283b', '#6d9f38', '#f0a33b', '#5a6f82', '#8b5cf6'];
    $segments = [];
    $offset = 25;

    foreach ($rows as $index => $row) {
        $value = (int) $row['total'];
        $percent = round(($value / $total) * 100, 2);
        $segments[] = [
            'nome' => $row['nome'],
            'total' => $value,
            'percentual' => $percent,
            'cor' => $colors[$index % count($colors)],
            'dasharray' => $percent . ' ' . (100 - $percent),
            'dashoffset' => $offset,
        ];
        $offset -= $percent;
    }

    return $segments;
}
