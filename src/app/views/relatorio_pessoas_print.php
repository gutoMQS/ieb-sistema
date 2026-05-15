<?php
$reportPages = array_chunk($reportPeopleRows, 22);
if (count($reportPages) === 0) {
    $reportPages = [[]];
}
$totalPages = count($reportPages);
?>
<main class="print-report-shell">
  <div class="print-toolbar">
    <a class="secondary-link" href="index.php?page=relatorio_pessoas">Voltar</a>
    <button class="primary-button" type="button" onclick="window.print()">Imprimir / salvar PDF</button>
  </div>

  <?php foreach ($reportPages as $pageIndex => $pageRows): ?>
    <section class="print-page">
      <header class="print-report-header">
        <img src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
        <div>
          <strong>Instituto Eurípedes Barsanulfo</strong>
          <span>Relatório de Pessoas</span>
        </div>
      </header>

      <div class="print-report-meta">
        <span>Emitido em <?= h(date('d/m/Y H:i')) ?></span>
        <span><?= count($reportPeopleRows) ?> registro<?= count($reportPeopleRows) === 1 ? '' : 's' ?></span>
      </div>

      <table class="print-report-table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Nascimento</th>
            <th>Contato</th>
            <th>Atividades</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pageRows as $person): ?>
            <tr>
              <td><?= h($person['nome']) ?></td>
              <td><?= h($person['tipo_nome'] ?? '') ?></td>
              <td><?= h(formatDateBr($person['data_nascimento'] ?? null)) ?></td>
              <td>
                <?= h($person['email'] ?? '') ?>
                <?php if (!empty($person['celular'])): ?>
                  <br /><small><?= h($person['celular']) ?></small>
                <?php endif; ?>
              </td>
              <td><?= h($person['atividades'] ?? '') ?></td>
              <td><?= (int) $person['ativo'] === 1 ? 'Ativo' : 'Inativo' ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (count($pageRows) === 0): ?>
            <tr>
              <td colspan="6">Nenhuma pessoa encontrada para os filtros informados.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <footer class="print-report-footer">
        Página <?= $pageIndex + 1 ?> de <?= $totalPages ?>
      </footer>
    </section>
  <?php endforeach; ?>
</main>
