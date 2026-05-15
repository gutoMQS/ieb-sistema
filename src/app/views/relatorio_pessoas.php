<section class="report-layout">
  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Relatórios</p>
        <h2>Pessoas</h2>
      </div>
      <a class="secondary-link" href="index.php?<?= h($reportPeoplePrintQuery) ?>" target="_blank" rel="noopener">Imprimir</a>
    </div>

    <form class="user-form" method="get" action="index.php">
      <input type="hidden" name="page" value="relatorio_pessoas" />

      <div class="form-grid report-filter-grid">
        <div class="field">
          <label for="report-person-type">Tipo de pessoa</label>
          <select id="report-person-type" name="tipo_id">
            <option value="">Todos</option>
            <?php foreach ($personTypeOptions as $type): ?>
              <option value="<?= (int) $type['id'] ?>" <?= $reportPeopleFilters['tipo_id'] === (int) $type['id'] ? 'selected' : '' ?>><?= h($type['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="report-active">Situação</label>
          <select id="report-active" name="ativo">
            <option value="" <?= $reportPeopleFilters['ativo'] === '' ? 'selected' : '' ?>>Todos</option>
            <option value="1" <?= $reportPeopleFilters['ativo'] === '1' ? 'selected' : '' ?>>Ativo</option>
            <option value="0" <?= $reportPeopleFilters['ativo'] === '0' ? 'selected' : '' ?>>Inativo</option>
          </select>
        </div>

        <div class="field">
          <label for="report-birth-from">Dt. nascimento inicial</label>
          <input id="report-birth-from" name="nascimento_de" type="date" value="<?= h($reportPeopleFilters['nascimento_de']) ?>" />
        </div>

        <div class="field">
          <label for="report-birth-to">Dt. nascimento final</label>
          <input id="report-birth-to" name="nascimento_ate" type="date" value="<?= h($reportPeopleFilters['nascimento_ate']) ?>" />
        </div>

        <div class="field form-grid-wide report-activity-field">
          <label>Atividades</label>
          <div class="report-check-group">
            <?php foreach ($activityOptions as $activity): ?>
              <label class="report-check-option">
                <input type="checkbox" name="atividades[]" value="<?= (int) $activity['id'] ?>" <?= in_array((int) $activity['id'], $reportPeopleFilters['atividades'], true) ? 'checked' : '' ?> />
                <span><?= h($activity['nome']) ?></span>
              </label>
            <?php endforeach; ?>
            <?php if (count($activityOptions) === 0): ?>
              <p class="empty-note">Nenhuma atividade cadastrada.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="report-actions">
        <button class="primary-button" type="submit">Filtrar</button>
        <a class="secondary-button text-button" href="index.php?page=relatorio_pessoas">Limpar</a>
      </div>
    </form>
  </article>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Resultado</p>
        <h2>Pessoas encontradas</h2>
      </div>
      <span class="status-pill"><?= count($reportPeopleRows) ?> registro<?= count($reportPeopleRows) === 1 ? '' : 's' ?></span>
    </div>

    <div class="table-wrap">
      <table class="data-table report-table">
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
          <?php foreach ($reportPeopleRows as $person): ?>
            <tr>
              <td><?= h($person['nome']) ?></td>
              <td><?= h($person['tipo_nome'] ?? '') ?></td>
              <td><?= h(formatDateBr($person['data_nascimento'] ?? null)) ?></td>
              <td>
                <span><?= h($person['email'] ?? '') ?></span>
                <?php if (!empty($person['celular'])): ?>
                  <small><?= h($person['celular']) ?></small>
                <?php endif; ?>
              </td>
              <td><?= h($person['atividades'] ?? '') ?></td>
              <td><span class="permission-pill"><?= (int) $person['ativo'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>

<?php if ($reportPeopleHasFilters && count($reportPeopleRows) === 0): ?>
  <dialog class="info-dialog" id="report-empty-dialog" data-auto-open-dialog aria-labelledby="report-empty-title">
    <form method="dialog" class="info-dialog-panel">
      <div class="info-dialog-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8h.01" /><path d="M11 12h1v4h1" /></svg>
      </div>
      <div>
        <h2 id="report-empty-title">Nenhum registro encontrado</h2>
        <p>Não encontramos pessoas para os critérios informados. Ajuste os filtros e tente novamente.</p>
      </div>
      <div class="info-dialog-actions">
        <button class="primary-button" value="ok" type="submit">Entendi</button>
      </div>
    </form>
  </dialog>
<?php endif; ?>
