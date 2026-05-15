<section class="summary-grid dashboard-summary" aria-label="Resumo do sistema">
  <article class="metric">
    <span class="metric-label">Cadastros ativos</span>
    <strong><?= h((string) $activePeopleCount) ?></strong>
    <small>Pessoas com cadastro ativo</small>
  </article>
  <article class="metric">
    <span class="metric-label">Cadastros inativos</span>
    <strong><?= h((string) $inactivePeopleCount) ?></strong>
    <small>Pessoas com cadastro inativo</small>
  </article>
</section>

<section class="dashboard-grid">
  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Cadastros</p>
        <h2>Acesso rápido</h2>
      </div>
      <?php if ($canManagePeople): ?>
        <a class="secondary-link" href="index.php?page=pessoas">Novo cadastro</a>
      <?php endif; ?>
    </div>

    <div class="quick-actions">
      <?php if (canViewPeople($loggedUser)): ?>
        <a href="index.php?page=pessoas"><?= $canManagePeople ? 'Cadastrar pessoa' : 'Consultar pessoas' ?></a>
      <?php endif; ?>
      <?php if ($canViewPersonTypes): ?>
        <a href="index.php?page=tipos_pessoa">Tipos de pessoa</a>
      <?php endif; ?>
      <?php if ($canManageActivities): ?>
        <a href="index.php?page=atividades">Atividades</a>
      <?php endif; ?>
      <?php if ($canManageUsers): ?>
        <a href="index.php?page=usuarios">Usuários</a>
      <?php endif; ?>
    </div>
  </article>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Alunos x atividade</p>
        <h2>Distribuição por atividade</h2>
      </div>
      <span class="status-pill"><?= h((string) $studentActivityTotal) ?> aluno<?= $studentActivityTotal === 1 ? '' : 's' ?></span>
    </div>

    <?php if (count($studentActivitySegments) === 0): ?>
      <p class="panel-copy">Ainda não há alunos ativos vinculados a atividades.</p>
      <div class="report-placeholder">
        <span></span>
        <span></span>
        <span></span>
      </div>
    <?php else: ?>
      <div class="pie-panel">
        <svg class="pie-chart" viewBox="0 0 42 42" role="img" aria-label="Distribuição de alunos por atividade">
          <circle class="pie-chart-base" cx="21" cy="21" r="15.9155"></circle>
          <?php foreach ($studentActivitySegments as $segment): ?>
            <circle
              class="pie-chart-slice"
              cx="21"
              cy="21"
              r="15.9155"
              stroke="<?= h($segment['cor']) ?>"
              stroke-dasharray="<?= h($segment['dasharray']) ?>"
              stroke-dashoffset="<?= h((string) $segment['dashoffset']) ?>"
            ></circle>
          <?php endforeach; ?>
        </svg>

        <div class="chart-legend">
          <?php foreach ($studentActivitySegments as $segment): ?>
            <div class="legend-item">
              <span class="legend-color" style="background: <?= h($segment['cor']) ?>"></span>
              <strong><?= h($segment['nome']) ?></strong>
              <small><?= h((string) $segment['total']) ?> aluno<?= $segment['total'] === 1 ? '' : 's' ?> · <?= h((string) $segment['percentual']) ?>%</small>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </article>
</section>
